<?php

namespace App\Controllers\Api;

use App\Controllers\ApiBaseController;
use App\Libraries\MemberNotification;
use Config\Database;

class Notification_api extends ApiBaseController
{
    private const EVENT_TYPES = array('event_published', 'workshop_published', 'workshop_notification', 'exhibition_notification');
    private const ANNOUNCEMENT_TYPES = array('announcement_published', 'admin_message', 'test_message');
    private const CERTIFICATE_TYPES = array('certificate_assigned');
    private const LEGACY_CHAT = 'legacy_chat_message';

    public $requireVersion = false;

    public function notification_list_get()
    {
        $tab = strtolower(trim((string) ($this->input->get('tab') ?: 'all')));
        if (!in_array($tab, array('all', 'team_invites', 'chats', 'mentions', 'media', 'events', 'network', 'announcements', 'certificates'), true)) return $this->error('Invalid tab.');
        $search = trim((string) ($this->input->get('q') ?: ''));
        $page = max(1, (int) ($this->input->get('page') ?: 1));
        $perPage = min(100, max(1, (int) ($this->input->get('per_page') ?: 20)));
        $rows = $this->invitationQuery()->orderBy('tm.invite_sent_at', 'DESC')->get()->getResultArray();
        $chats = array_map(array($this, 'formatChat'), $this->chatRows());

        $items = array();
        $unread = 0;
        foreach ($rows as $row) {
            $item = $this->formatInvitation($row);
            if (!$item['is_read']) $unread++;
            if ($tab !== 'all' && $tab !== 'team_invites') continue;
            if ($search !== '' && stripos($item['team_name'].' '.$item['inviter_name'].' '.$item['role_label'], $search) === false) continue;
            $items[] = $item;
        }
        $noticeRows = Database::connect()->table('member_notifications as n')
            ->select('n.*, actor.first_name, actor.last_name, actor.profile_photo')
            ->join('login_master as actor', 'actor.id = n.actor_user_id', 'left')
            ->where('n.user_id', (int) $this->system_user_id)->orderBy('n.id', 'DESC')->get()->getResultArray();
        $noticeCounts = array('events' => 0, 'network' => 0, 'announcements' => 0, 'certificates' => 0);
        foreach ($noticeRows as $row) {
            $item = $this->formatNotice($row);
            if ($item['type'] === self::LEGACY_CHAT) {
                $item['sender_id'] = $item['actor_user_id'];
                $item['sender_name'] = trim($row['first_name'].' '.$row['last_name']);
                $item['sender_photo_url'] = $row['profile_photo']
                    ? $this->config->item('user_pic_thumb_url').$row['profile_photo'] : null;
                $item['text'] = $item['message'];
                $item['is_mention'] = false;
                $item['attachment'] = null;
                $chats[] = $item;
                continue;
            }
            $group = $this->noticeGroup($item['type']);
            $noticeCounts[$group]++;
            if (!$item['is_read']) $unread++;
            if ($tab !== 'all' && $tab !== $group) continue;
            if ($search !== '' && stripos($item['title'].' '.$item['message'], $search) === false) continue;
            $items[] = $item;
        }
        $chatGroups = array('chats' => array(), 'mentions' => array(), 'media' => array());
        $chatItems = array();
        foreach ($chats as $item) {
            $sender = $item['sender_id'] ?: 'notification_'.$item['notification_id'];
            $chatGroups['chats'][$sender] = true;
            if ($item['is_mention']) $chatGroups['mentions'][$sender] = true;
            if ($item['attachment']) $chatGroups['media'][$sender] = true;
            if (!$item['is_read']) $unread++;
            if (!in_array($tab, array('all', 'chats', 'mentions', 'media'), true)
                || ($tab === 'mentions' && !$item['is_mention']) || ($tab === 'media' && !$item['attachment'])) continue;
            if (!isset($chatItems[$sender])) {
                $chatItems[$sender] = array('latest' => $item, 'unread' => 0, 'matches' => $search === '');
            }
            if (!$item['is_read']) $chatItems[$sender]['unread']++;
            $latest = $chatItems[$sender]['latest'];
            if ($item['sent_at'] > $latest['sent_at']
                || ($item['sent_at'] === $latest['sent_at'] && !$item['is_read'] && $latest['is_read'])) {
                $chatItems[$sender]['latest'] = $item;
            }
            if ($search !== '' && stripos($item['sender_name'].' '.$item['text'], $search) !== false) {
                $chatItems[$sender]['matches'] = true;
            }
        }
        foreach ($chatItems as $chat) {
            if (!$chat['matches']) continue;
            $item = $chat['latest'];
            $item['unread_count'] = $chat['unread'];
            $item['is_read'] = $chat['unread'] === 0;
            $item['description'] = $item['message'] = $chat['unread'] > 1 ? $chat['unread'].' unread messages' : $item['text'];
            $item['text'] = $item['message'];
            $items[] = $item;
        }
        $chatCounts = array_map('count', $chatGroups);
        usort($items, function ($a, $b) { return strcmp($b['sent_at'], $a['sent_at']); });
        $total = count($items);
        $counts = array('all' => count($rows) + $chatCounts['chats'] + array_sum($noticeCounts), 'team_invites' => count($rows),
            'chats' => $chatCounts['chats'], 'mentions' => $chatCounts['mentions'],
            'media' => $chatCounts['media'], 'events' => $noticeCounts['events'],
            'network' => $noticeCounts['network'], 'announcements' => $noticeCounts['announcements'],
            'certificates' => $noticeCounts['certificates'],
            'unread' => $unread);
        return $this->ok('Notifications fetched.', array(
            'counts' => $counts,
            'tabs' => array(array('key' => 'all', 'label' => 'All', 'count' => $counts['all']),
                array('key' => 'team_invites', 'label' => 'Team Invites', 'count' => $counts['team_invites']),
                array('key' => 'chats', 'label' => 'Chats', 'count' => $counts['chats']),
                array('key' => 'mentions', 'label' => 'Mentions', 'count' => $counts['mentions']),
                array('key' => 'media', 'label' => 'Media', 'count' => $counts['media']),
                array('key' => 'events', 'label' => 'Events', 'count' => $counts['events']),
                array('key' => 'network', 'label' => 'My Network', 'count' => $counts['network']),
                array('key' => 'announcements', 'label' => 'Announcements', 'count' => $counts['announcements']),
                array('key' => 'certificates', 'label' => 'Certificates', 'count' => $counts['certificates'])),
            'items' => array_slice($items, ($page - 1) * $perPage, $perPage),
            'poll_after_seconds' => 20,
            'pagination' => array('page' => $page, 'per_page' => $perPage, 'total' => $total,
                'total_pages' => (int) ceil($total / $perPage), 'has_more' => $page * $perPage < $total)
        ));
    }

    public function detail_get()
    {
        $id = filter_var($this->input->get('invitation_id'), FILTER_VALIDATE_INT);
        if (!$id || $id < 1) return $this->error('Provide a valid invitation_id.');
        $row = $this->invitationQuery()->where('tm.id', $id)->get()->getRowArray();
        if (!$row) return $this->error('Invitation not found.', 404);
        $now = date('Y-m-d H:i:s');
        Database::connect()->table('company_team_members')->where('id', $id)
            ->where('invite_read_at', null)->update(array('invite_read_at' => $now));
        $row['invite_read_at'] = $row['invite_read_at'] ?: $now;
        return $this->ok('Invitation details fetched.', $this->formatInvitation($row));
    }

    public function mark_read_post()
    {
        $data = $this->postData();
        $sender = filter_var($data['sender_id'] ?? null, FILTER_VALIDATE_INT);
        if ($sender && $sender > 0) {
            $db = Database::connect();
            return $this->ok('Sender notifications marked as read.', array('sender_id' => $sender,
                'updated' => $this->markChatsRead($db, 'chats', $sender)));
        }
        $noticeId = filter_var($data['notification_id'] ?? null, FILTER_VALIDATE_INT);
        if ($noticeId && $noticeId > 0) {
            $db = Database::connect();
            $row = $db->table('member_notifications')->select('id')
                ->where('id', $noticeId)->where('user_id', (int) $this->system_user_id)->get()->getRowArray();
            if (!$row) return $this->error('Notification not found.', 404);
            $db->table('member_notifications')->where('id', $noticeId)->where('read_at', null)
                ->update(array('read_at' => MemberNotification::now()));
            return $this->ok('Notification marked as read.', array('notification_id' => (int) $noticeId));
        }
        $messageId = filter_var($data['message_id'] ?? null, FILTER_VALIDATE_INT);
        if ($messageId && $messageId > 0) {
            $db = Database::connect();
            $row = $db->table('member_network_chat_messages')->select('id')
                ->where('id', $messageId)->where('recipient_id', (int) $this->system_user_id)
                ->where('is_deleted', 0)
                ->get()->getRowArray();
            if (!$row) return $this->error('Message not found.', 404);
            $db->table('member_network_chat_messages')->where('id', $messageId)->where('is_deleted', 0)->where('read_at', null)
                ->update(array('read_at' => MemberNotification::now()));
            return $this->ok('Message marked as read.', array('message_id' => (int) $messageId));
        }
        $id = filter_var($data['invitation_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id < 1) return $this->error('Provide a valid invitation_id, message_id or notification_id.');
        $row = $this->invitationQuery()->where('tm.id', $id)->get()->getRowArray();
        if (!$row) return $this->error('Invitation not found.', 404);
        Database::connect()->table('company_team_members')->where('id', $id)->where('invite_read_at', null)
            ->update(array('invite_read_at' => date('Y-m-d H:i:s')));
        return $this->ok('Invitation marked as read.', array('invitation_id' => $id));
    }

    public function mark_all_read_post()
    {
        $data = $this->postData();
        $tab = strtolower(trim((string) (($data['tab'] ?? null) ?: 'all')));
        if (!in_array($tab, array('all', 'team_invites', 'chats', 'mentions', 'media', 'events', 'network', 'announcements', 'certificates'), true)) return $this->error('Invalid tab.');
        $user = $this->user();
        $db = Database::connect();
        $updated = 0;
        if ($tab === 'all' || $tab === 'team_invites') {
            $db->table('company_team_members')->where('email', $user['email'])
                ->where('invite_sent_at IS NOT NULL', null, false)->where('invite_read_at', null)
                ->update(array('invite_read_at' => date('Y-m-d H:i:s')));
            $updated += $db->affectedRows();
        }
        if (in_array($tab, array('all', 'chats', 'mentions', 'media'), true)) {
            $updated += $this->markChatsRead($db, $tab);
        }
        if (in_array($tab, array('all', 'events', 'network', 'announcements', 'certificates'), true)) {
            $query = $db->table('member_notifications')->where('user_id', (int) $this->system_user_id)
                ->where('read_at', null);
            if ($tab === 'events') $query->whereIn('type', self::EVENT_TYPES);
            if ($tab === 'announcements') $query->whereIn('type', self::ANNOUNCEMENT_TYPES);
            if ($tab === 'certificates') $query->whereIn('type', self::CERTIFICATE_TYPES);
            if ($tab === 'all') $query->where('type !=', self::LEGACY_CHAT);
            if ($tab === 'network') $query->whereNotIn('type', array_merge(self::EVENT_TYPES, self::ANNOUNCEMENT_TYPES,
                self::CERTIFICATE_TYPES, array(self::LEGACY_CHAT)));
            $query->update(array('read_at' => MemberNotification::now()));
            $updated += $db->affectedRows();
        }
        return $this->ok('Notifications marked as read.', array('updated' => $updated));
    }

    private function markChatsRead($db, $tab, $sender = null)
    {
        $userId = (int) $this->system_user_id;
        $now = MemberNotification::now();
        $messages = $db->table('member_network_chat_messages')->where('recipient_id', $userId)
            ->where('is_deleted', 0)->where('read_at', null);
        if ($sender) $messages->where('sender_id', $sender);
        if ($tab === 'mentions') $messages->where('mentions_recipient', 1);
        if ($tab === 'media') $messages->where('message_type !=', 'text');
        $messages->update(array('read_at' => $now));
        $updated = $db->affectedRows();
        if ($tab === 'all' || $tab === 'chats') {
            $legacy = $db->table('member_notifications')->where('user_id', $userId)
                ->where('type', self::LEGACY_CHAT)->where('read_at', null);
            if ($sender) $legacy->where('actor_user_id', $sender);
            $legacy->update(array('read_at' => $now));
            $updated += $db->affectedRows();
        }
        return $updated;
    }

    private function chatRows()
    {
        $userId = (int) $this->system_user_id;
        return Database::connect()->table('member_network_chat_messages as m')
            ->select('m.id, m.sender_id, m.recipient_id, m.message_text, m.message_type, m.mentions_recipient, '
                .'m.media_name, m.created_at, m.read_at, m.edited_at, sender.first_name, sender.last_name, sender.profile_photo')
            ->join('login_master as sender', 'sender.id = m.sender_id')
            ->join('member_network_connections as c', 'c.id = m.connection_id')
            ->where('m.recipient_id', $userId)->where('c.status', 'accepted')
            ->where('m.is_deleted', 0)
            ->where('sender.is_deleted', 0)
            ->orderBy('m.id', 'DESC')->get()->getResultArray();
    }

    private function noticeGroup($type)
    {
        if (in_array($type, self::EVENT_TYPES, true)) return 'events';
        if (in_array($type, self::ANNOUNCEMENT_TYPES, true)) return 'announcements';
        if (in_array($type, self::CERTIFICATE_TYPES, true)) return 'certificates';
        if ($type === self::LEGACY_CHAT) return 'chats';
        return 'network';
    }

    private function formatNotice($row)
    {
        return array('id' => 'notification_'.$row['id'], 'notification_id' => (int) $row['id'], 'type' => $row['type'],
            'category' => $this->noticeGroup($row['type']), 'title' => $row['title'], 'message' => $row['message'],
            'description' => $row['message'],
            'related_id' => (int) $row['related_id'],
            'detail_endpoint' => $this->detailEndpoint($row['type'], (int) $row['related_id']),
            'actor_user_id' => $row['actor_user_id'] ? (int) $row['actor_user_id'] : null,
            'is_read' => !empty($row['read_at']), 'sent_at' => $row['created_at']);
    }

    private function detailEndpoint($type, $id)
    {
        if (!$id) return null;
        foreach (array('business_deal_' => 'business', 'eye_to_eye_' => 'eye_to_eye',
            'referral_' => 'referral_request', 'guest_' => 'guest') as $prefix => $activity) {
            if (strpos($type, $prefix) === 0) return '/api/user_api/activity_detail?type='.$activity.'&id='.$id;
        }
        if (in_array($type, array('meeting_invited', 'meeting_notification'), true)) {
            return '/api/meeting_screen_api/detail?meeting_id='.$id;
        }
        if ($type === 'certificate_assigned') return '/api/member_certificates_api/detail?assignment_id='.$id;
        if ($type === 'event_published') return '/api/participation_api/event?event_id='.$id;
        if ($type === 'workshop_published') return '/api/participation_api/workshop?workshop_id='.$id;
        if ($type === 'announcement_published') return '/api/announcement_feed_api/detail?id='.$id;
        return null;
    }

    private function postData()
    {
        if (stripos($this->request->getHeaderLine('Content-Type'), 'application/json') !== false) {
            $data = json_decode($this->request->getBody(), true);
            return is_array($data) ? $data : array();
        }
        return $this->request->getPost();
    }

    private function formatChat($row)
    {
        $type = $row['message_type'];
        $name = trim($row['first_name'].' '.$row['last_name']);
        $attachment = $type !== 'text' ? array('name' => $row['media_name'],
            'download_url' => site_url('api/network_chat_api/download?message_id='.(int) $row['id'])) : null;
        return array('type' => !empty($row['mentions_recipient']) ? 'chat_mention'
                : ($type === 'text' ? 'chat_message' : ($type === 'audio' ? 'chat_audio' : 'chat_media')),
            'message_id' => (int) $row['id'], 'sender_id' => (int) $row['sender_id'],
            'sender_name' => $name, 'category' => 'chats', 'title' => 'Message from '.$name,
            'sender_photo_url' => $row['profile_photo'] ? $this->config->item('user_pic_thumb_url').$row['profile_photo'] : null,
            'text' => $row['message_text'], 'message_type' => $type,
            'is_edited' => !empty($row['edited_at']), 'edited_at' => $row['edited_at'],
            'is_mention' => !empty($row['mentions_recipient']), 'attachment' => $attachment,
            'is_read' => !empty($row['read_at']), 'sent_at' => $row['created_at']);
    }

    private function invitationQuery()
    {
        $user = $this->user();
        return Database::connect()->table('company_team_members as tm')
            ->select('tm.id, tm.owner_user_id, tm.job_title, tm.team_role, tm.status, tm.invite_sent_at, tm.invite_expires_at, tm.invite_read_at, tm.accepted_at, tm.invite_handled_at, owner.first_name as owner_first_name, owner.last_name as owner_last_name, owner.company_name as team_name, inviter.first_name as inviter_first_name, inviter.last_name as inviter_last_name, inviter.profile_photo as inviter_photo')
            ->join('login_master as owner', 'owner.id = tm.owner_user_id', 'left')
            ->join('login_master as inviter', 'inviter.id = tm.invited_by_user_id', 'left')
            ->where('tm.email', $user['email'])->where('owner.is_deleted', 0)
            ->where('tm.invite_sent_at IS NOT NULL', null, false);
    }

    private function formatInvitation($row)
    {
        $teamName = $row['team_name'] ?: trim($row['owner_first_name'].' '.$row['owner_last_name']).' Team';
        $inviterName = trim(($row['inviter_first_name'] ?: $row['owner_first_name']).' '.($row['inviter_last_name'] ?: $row['owner_last_name']));
        $status = $row['status'];
        if ($status === 'pending' && strtotime($row['invite_expires_at']) < time()) $status = 'expired';
        if ($status === 'active' || $status === 'inactive') $status = 'accepted';
        $roleLabel = ucwords(str_replace('_', ' ', $row['team_role']));
        return array(
            'invitation_id' => (int) $row['id'], 'type' => 'team_invite',
            'team_id' => (int) $row['owner_user_id'], 'team_name' => $teamName,
            'inviter_name' => $inviterName,
            'inviter_photo_url' => $row['inviter_photo'] ? $this->config->item('user_pic_thumb_url').$row['inviter_photo'] : null,
            'role' => $row['team_role'], 'role_label' => $roleLabel,
            'job_title' => $row['job_title'], 'assigned_role' => $row['job_title'] ?: $roleLabel,
            'status' => $status,
            'is_read' => !empty($row['invite_read_at']), 'can_respond' => $status === 'pending',
            'sent_at' => $row['invite_sent_at'], 'expires_at' => $row['invite_expires_at'],
            'accepted_at' => $row['accepted_at'], 'handled_at' => $row['invite_handled_at']
        );
    }

    private function user()
    {
        return Database::connect()->table('login_master')->select('email')
            ->where('id', (int) $this->system_user_id)->get()->getRowArray();
    }

    private function ok($message, $data)
    {
        return $this->response(array('success' => true, 'status' => 200, 'message' => $message, 'data' => $data), 200);
    }

    private function error($message, $status = 400)
    {
        return $this->response(array('success' => false, 'status' => $status, 'message' => $message, 'data' => array()), $status);
    }
}
