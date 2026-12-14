<?php

namespace App\Libraries;

use Config\Database;

class MemberNotification
{
    public function send($userId, $type, $title, $message, $relatedId, $actorUserId = null, $eventKey = '')
    {
        $db = Database::connect();
        $id = $this->record($db, $userId, $type, $title, $message, $relatedId, $actorUserId, $eventKey);
        if (!$id) return false;

        $this->push($id, $userId, $type, $title, $message, $relatedId);
        return true;
    }

    public function record($db, $userId, $type, $title, $message, $relatedId, $actorUserId = null, $eventKey = '')
    {
        $row = array(
            'user_id' => (int) $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'related_id' => (int) $relatedId,
            'event_key' => $eventKey,
            'actor_user_id' => $actorUserId ? (int) $actorUserId : null,
            'created_at' => self::now()
        );
        $db->table('member_notifications')->ignore(true)->insert($row);
        return $db->affectedRows() === 1 ? (int) $db->insertID() : 0;
    }

    public function push($id, $userId, $type, $title, $message, $relatedId)
    {
        try {
            $data = array(
                'type' => $type,
                'notification_id' => (string) $id,
                'related_id' => (string) $relatedId
            );
            if ($type === 'meeting_invited') $data['meeting_id'] = (string) $relatedId;
            (new MemberPush())->send((int) $userId, $title, $message, $data);
        } catch (\Throwable $error) {
            log_message('error', 'Member push could not be sent for notification '.$id.': '.$error->getMessage());
        }
    }

    public function broadcast($type, $title, $message, $relatedId, $chapterId = null, $circleId = null)
    {
        $db = Database::connect();
        $existing = $db->table('member_notifications')
            ->where('type', $type)->where('related_id', (int) $relatedId)->where('event_key', '')->countAllResults();
        if ($existing) return;

        $recipients = 'SELECT member.id, ?, ?, ?, ?, ? FROM login_master AS member '
            .'WHERE member.is_deleted = 0 AND member.status = 1 AND member.role_type IN (3, 4, 5, 6, 7)';
        $parameters = array($type, $title, $message, (int) $relatedId, self::now());
        if ($circleId || $chapterId) {
            $group = $circleId ? 'forum_id' : 'chapter_id';
            $recipients .= ' AND EXISTS (SELECT 1 FROM user_chapter_forum_transaction AS membership '
                .'WHERE membership.user_id = member.id AND membership.status = 1 AND membership.'.$group.' = ?)';
            $parameters[] = (int) ($circleId ?: $chapterId);
        }
        $db->query('INSERT IGNORE INTO member_notifications '
            .'(user_id, type, title, message, related_id, created_at) '
            .$recipients, $parameters);
        if (!$db->affectedRows()) return;

        $recentDevices = $db->table('user_login_token')
            ->select('user_id')->where('created_date >=', date('Y-m-d H:i:s', strtotime('-90 days')))
            ->where('LENGTH(device_token) > 80', null, false)
            ->groupBy('user_id')->get()->getResultArray();
        foreach ($recentDevices as $device) {
            $userId = (int) $device['user_id'];
            $notice = $db->table('member_notifications')->select('id')
                ->where('user_id', $userId)->where('type', $type)
                ->where('related_id', (int) $relatedId)->where('event_key', '')->get()->getRowArray();
            if ($notice) $this->push($notice['id'], $userId, $type, $title, $message, $relatedId);
        }
    }

    public function publishWorkshop($id)
    {
        $workshop = Database::connect()->table('workshop_management')->select('name, chapter_id, circle_id')
            ->where('id', $id)->where('is_deleted', 0)->where('status', 1)->where('is_approve', 1)->get()->getRowArray();
        if ($workshop) $this->broadcast('workshop_published', 'New workshop', 'New workshop: '.$workshop['name'],
            $id, $workshop['chapter_id'], $workshop['circle_id']);
    }

    public function memberName($userId)
    {
        $row = Database::connect()->table('login_master')
            ->select('first_name, last_name')->where('id', (int) $userId)
            ->get()->getRowArray();
        return $row ? trim($row['first_name'].' '.$row['last_name']) : 'A member';
    }

    public static function now($offset = 'now')
    {
        return (new \DateTimeImmutable($offset, new \DateTimeZone('Asia/Kolkata')))->format('Y-m-d H:i:s');
    }
}
