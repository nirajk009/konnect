<?php

namespace App\Libraries;

use Config\Database;

class LegacyNotifications
{
    public function toMembers($ids, $title, $message, $module, $meeting, $business, $enquiry, $transaction, $actor)
    {
        $db = Database::connect();
        $rows = array();
        foreach ($ids as $id) {
            $rows[] = array('user_id' => $id, 'message' => $message, 'meeting_id' => (int) $meeting,
                'business_id' => (int) $business, 'enquiry_id' => (int) $enquiry, 'event_id' => 0,
                'module_id' => (int) $module, 'created_at' => MemberNotification::now(), 'created_by' => $actor);
        }
        // The old client still reads its legacy list. The member inbox handles delivery.
        try {
            $db->table('push_notification')->insertBatch($rows);
        } catch (\Throwable $error) {
            log_message('error', 'Could not mirror notification to the legacy list: '.$error->getMessage());
        }
        return $this->deliver($ids, $title, $message, $module, $meeting, $business, $enquiry, $transaction, $actor, false, 0);
    }

    public function toDevices($tokens, $title, $message, $module, $meeting, $business, $enquiry, $transaction, $actor, $chat, $relatedId)
    {
        $tokens = array_values(array_unique(array_filter($tokens)));
        if (!$tokens) return false;
        $rows = Database::connect()->table('user_login_token')->select('user_id, device_token')
            ->whereIn('device_token', $tokens)->orderBy('id', 'DESC')->get()->getResultArray();
        $owners = array();
        foreach ($rows as $row) {
            if (!isset($owners[$row['device_token']])) $owners[$row['device_token']] = (int) $row['user_id'];
        }
        return $this->deliver(array_unique(array_values($owners)), $title, $message, $module, $meeting,
            $business, $enquiry, $transaction, $actor, $chat, $relatedId);
    }

    private function deliver($ids, $title, $message, $module, $meeting, $business, $enquiry, $transaction, $actor, $chat, $relatedId)
    {
        if (!$ids || trim((string) $message) === '') return false;
        list($type, $defaultTitle, $target) = match ((int) $module) {
            1 => array('meeting_notification', 'Meeting update', $meeting),
            2 => array('business_inquiry', 'Business inquiry', $enquiry ?: $business),
            3 => $transaction == 1 ? array('legacy_referral_received', 'Referral received', $business)
                : array('legacy_business_received', 'Business received', $business),
            4 => array('admin_message', 'Announcement', $relatedId),
            5 => array('workshop_notification', 'Workshop update', $relatedId),
            6 => array('exhibition_notification', 'Exhibition update', $relatedId),
            default => array('legacy_notification', 'Notification', $relatedId)
        };
        if ($chat) $type = 'legacy_chat_message';
        $members = Database::connect()->table('login_master')->select('id')->whereIn('id', $ids)
            ->where('is_deleted', 0)->where('status', 1)->where('role_type !=', 8)->get()->getResultArray();
        $event = 'legacy:'.bin2hex(random_bytes(12));
        $notice = new MemberNotification();
        $saved = false;
        foreach ($members as $member) {
            if ($notice->send($member['id'], $type, mb_substr($title ?: $defaultTitle, 0, 255),
                trim(strip_tags((string) $message)), (int) $target, $actor, $event)) {
                $saved = true;
            }
        }
        return $saved;
    }
}
