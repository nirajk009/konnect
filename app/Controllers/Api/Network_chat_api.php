<?php

namespace App\Controllers\Api;

use App\Controllers\ApiBaseController;
use App\Libraries\MemberPush;
use Config\Database;

class Network_chat_api extends ApiBaseController
{
    public $requireVersion = false;

    public function conversations_get()
    {
        $tab = (string) ($this->input->get('tab') ?: 'all');
        $search = trim((string) ($this->input->get('q') ?: ''));
        $page = $this->number($this->input->get('page') ?: 1, 100000);
        $perPage = $this->number($this->input->get('per_page') ?: 20, 50);
        if (!in_array($tab, array('all', 'unread', 'mentors'), true)
            || mb_strlen($search) > 100 || !$page || !$perPage) {
            return $this->failChat('Use tab=all|unread|mentors, q up to 100 characters, page>=1 and per_page=1..50.');
        }

        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        $links = $this->acceptedConnections($db, $userId);
        $connectionIds = array_column($links, 'id');
        $peerIds = array();
        foreach ($links as $link) $peerIds[] = $this->peerId($link, $userId);

        $peers = array();
        if ($peerIds) {
            $rows = $db->table('login_master')
                ->select('id, first_name, last_name, company_name, profession, profile_photo, chapter_mentor')
                ->whereIn('id', $peerIds)->where('status', 1)->where('is_deleted', 0)
                ->get()->getResultArray();
            foreach ($rows as $row) $peers[(int) $row['id']] = $row;
        }

        $unread = $this->unreadByConnection($db, $userId, $connectionIds);
        $latest = $this->latestMessages($db, $connectionIds);
        $items = array();
        $counts = array('all' => 0, 'unread' => 0, 'mentors' => 0);
        $totalUnread = 0;
        foreach ($links as $link) {
            $peerId = $this->peerId($link, $userId);
            if (!isset($peers[$peerId])) continue;
            $peer = $peers[$peerId];
            $connectionId = (int) $link['id'];
            $unreadCount = (int) ($unread[$connectionId] ?? 0);
            $isMentor = (int) $peer['chapter_mentor'] === 1;
            $counts['all']++;
            if ($unreadCount) $counts['unread']++;
            if ($isMentor) $counts['mentors']++;
            $totalUnread += $unreadCount;
            if ($tab === 'unread' && !$unreadCount) continue;
            if ($tab === 'mentors' && !$isMentor) continue;
            $name = trim($peer['first_name'].' '.$peer['last_name']);
            if ($search !== '' && mb_stripos($name.' '.$peer['company_name'].' '.$peer['profession'], $search) === false) continue;
            $message = $latest[$connectionId] ?? null;
            $items[] = array(
                'connection_id' => $connectionId,
                'user_id' => $peerId,
                'name' => $name,
                'company' => $peer['company_name'] ?: null,
                'headline' => $peer['profession'] ?: null,
                'photo_url' => $peer['profile_photo']
                    ? $this->config->item('user_pic_thumb_url').$peer['profile_photo'] : null,
                'is_mentor' => $isMentor,
                'unread_count' => $unreadCount,
                'last_message' => $message ? $this->formatMessage($message, $userId) : null,
                'connected_at' => $link['accepted_at'],
                'is_blocked' => $this->isBlocked($db, $userId, $peerId),
                'is_muted' => $this->isMuted($db, $userId, $peerId)
            );
        }
        usort($items, function ($a, $b) {
            $aDate = $a['last_message']['created_at'] ?? $a['connected_at'];
            $bDate = $b['last_message']['created_at'] ?? $b['connected_at'];
            return strcmp((string) $bDate, (string) $aDate)
                ?: ($b['last_message']['id'] ?? $b['connection_id'])
                    <=> ($a['last_message']['id'] ?? $a['connection_id']);
        });
        $total = count($items);
        return $this->okChat('Conversations fetched.', array(
            'tabs' => array(
                array('key' => 'all', 'count' => $counts['all']),
                array('key' => 'unread', 'count' => $counts['unread']),
                array('key' => 'mentors', 'count' => $counts['mentors'])
            ),
            'total_unread_messages' => $totalUnread,
            'items' => array_slice($items, ($page - 1) * $perPage, $perPage),
            'pagination' => $this->pagination($page, $perPage, $total),
            'poll_after_seconds' => 20
        ));
    }

    public function unread_get()
    {
        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        $ids = array_column($this->acceptedConnections($db, $userId), 'id');
        $counts = $this->unreadByConnection($db, $userId, $ids);
        return $this->okChat('Unread count fetched.', array(
            'total_unread_messages' => array_sum($counts),
            'unread_conversations' => count($counts),
            'poll_after_seconds' => 20
        ));
    }

    public function messages_get()
    {
        $peerId = $this->number($this->input->get('user_id'));
        $afterValue = $this->input->get('after_id');
        $beforeValue = $this->input->get('before_id');
        $afterProvided = $afterValue !== null && $afterValue !== '';
        $beforeProvided = $beforeValue !== null && $beforeValue !== '';
        $after = $this->cursor($afterValue);
        $before = $this->cursor($beforeValue);
        $limit = $this->number($this->input->get('limit') ?: 50, 100);
        if (!$peerId || $after === false || $before === false || !$limit
            || ($afterProvided && $beforeProvided)) {
            return $this->failChat('Use user_id, optional after_id or before_id, and limit=1..100.');
        }
        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        $link = $this->acceptedConnection($db, $userId, $peerId);
        if (!$link) return $this->failChat('Accepted connection not found.', 404);
        // Capture the cursor first so a concurrent edit is picked up on the next poll.
        $lastChangeId = $this->lastChangeId($db, (int) $link['id']);
        $query = $db->table('member_network_chat_messages')
            ->select($this->messageColumns())
            ->where('connection_id', $link['id']);
        if ($afterProvided) $query->where('id >', $after);
        if ($beforeProvided) $query->where('id <', $before);
        $ascending = $afterProvided;
        $rows = $query->orderBy('id', $ascending ? 'ASC' : 'DESC')
            ->limit($limit + 1)->get()->getResultArray();
        $hasMore = count($rows) > $limit;
        if ($hasMore) array_pop($rows);
        if (!$ascending) $rows = array_reverse($rows);
        $items = array();
        foreach ($rows as $row) $items[] = $this->formatMessage($row, $userId);
        return $this->okChat('Messages fetched.', array(
            'connection_id' => (int) $link['id'],
            'user_id' => $peerId,
            'items' => $items,
            'next_after_id' => $items ? $items[count($items) - 1]['id'] : $after,
            'next_before_id' => $items ? $items[0]['id'] : $before,
            'has_more' => $hasMore,
            'last_change_id' => $lastChangeId,
            'unread_count' => $this->unreadForConnection($db, $userId, (int) $link['id']),
            'poll_after_seconds' => 20
        ));
    }

    public function send_post()
    {
        $data = $this->postData();
        if ($data === null) return $this->failChat('Provide a valid JSON object.');
        $peerId = $this->number($data['user_id'] ?? null);
        $body = $data['text'] ?? null;
        $clientId = $data['client_message_id'] ?? null;
        if (!$peerId || !is_string($body) || trim($body) === ''
            || mb_strlen($body) > 2000 || strpos($body, "\0") !== false) {
            return $this->failChat('Provide user_id and text of 1..2000 characters.');
        }
        if ($clientId !== null && (!is_string($clientId)
            || !preg_match('/^[A-Za-z0-9_-]{1,64}$/', $clientId))) {
            return $this->failChat('client_message_id must be 1..64 letters, numbers, hyphens or underscores.');
        }
        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        $link = $this->acceptedConnection($db, $userId, $peerId);
        if (!$link) return $this->failChat('Accepted connection required to send messages.', 403);
        if ($this->isBlocked($db, $userId, $peerId) || $this->isBlocked($db, $peerId, $userId)) {
            return $this->failChat('Chat is blocked for this connection.', 403);
        }
        $mentions = $this->mentions($data['mentioned_user_ids'] ?? array(), $peerId);
        if ($mentions === null) return $this->failChat('Only the recipient can be mentioned in this chat.');
        $connectionId = (int) $link['id'];
        $body = trim($body);
        if ($clientId !== null) {
            $existing = $this->clientMessage($db, $userId, $clientId);
            if ($existing) return $this->duplicateResult($existing, $connectionId, $peerId, $body, $userId);
        }
        try {
            $db->table('member_network_chat_messages')->insert(array(
                'connection_id' => $connectionId,
                'sender_id' => $userId,
                'recipient_id' => $peerId,
                'message_text' => $body,
                'mentions_recipient' => $mentions ? 1 : 0,
                'client_message_id' => $clientId,
                'created_at' => $this->now()
            ));
        } catch (\Throwable $error) {
            if ($clientId !== null) {
                $existing = $this->clientMessage($db, $userId, $clientId);
                if ($existing) return $this->duplicateResult($existing, $connectionId, $peerId, $body, $userId);
            }
            log_message('error', 'Network message save failed: '.$error->getMessage());
            return $this->failChat('Message could not be sent. Refresh the connection and try again.', 409);
        }
        $id = (int) $db->insertID();
        $row = $db->table('member_network_chat_messages')->select($this->messageColumns())->where('id', $id)->get()->getRowArray();
        $this->sendChatPush($db, $userId, $peerId, $id, 'text', $mentions);
        return $this->okChat('Message sent.', array(
            'message' => $this->formatMessage($row, $userId),
            'duplicate' => false
        ), 201);
    }

    public function edit_post() { return $this->changeMessage(false); }
    public function delete_post() { return $this->changeMessage(true); }

    private function changeMessage($delete)
    {
        $data = $this->postData();
        $id = $this->number($data['message_id'] ?? null);
        if (!$id) return $this->failChat('Provide message_id.');
        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        $row = $db->table('member_network_chat_messages')
            ->select('connection_id, '.$this->messageColumns())
            ->where('id', $id)->where('sender_id', $userId)->get()->getRowArray();
        if (!$row) return $this->failChat('Message not found or not sent by you.', 404);
        $peerId = (int) $row['recipient_id'];
        $link = $this->acceptedConnection($db, $userId, $peerId);
        if (!$link || (int) $link['id'] !== (int) $row['connection_id']) {
            return $this->failChat('Accepted connection not found.', 404);
        }
        if (!$delete && ($this->isBlocked($db, $userId, $peerId) || $this->isBlocked($db, $peerId, $userId))) {
            return $this->failChat('Chat is blocked for this connection.', 403);
        }
        if (!$delete) {
            $text = $data['text'] ?? null;
            if (!is_string($text) || mb_strlen($text) > 2000 || strpos($text, "\0") !== false
                || ($row['message_type'] === 'text' && trim($text) === '')) {
                return $this->failChat('Provide text up to 2000 characters; text messages cannot be empty.');
            }
            $text = trim($text);
            $mentions = $this->mentions($data['mentioned_user_ids'] ?? array(), $peerId);
            if ($mentions === null) return $this->failChat('Only the recipient can be mentioned in this chat.');
        }

        $db->transBegin();
        try {
            // Serialize changes per conversation so cursor order matches commit order.
            $locked = $db->query("SELECT id FROM member_network_connections WHERE id = ? AND status = 'accepted' FOR UPDATE",
                array((int) $link['id']))->getRowArray();
            if (!$locked) {
                $db->transRollback();
                return $this->failChat('Accepted connection not found.', 404);
            }
            $row = $db->table('member_network_chat_messages')->select($this->messageColumns())
                ->where('id', $id)->where('sender_id', $userId)->get()->getRowArray();
            if (!$row) {
                $db->transRollback();
                return $this->failChat('Message not found or not sent by you.', 404);
            }
            if (!$delete && (int) $row['is_deleted'] === 1) {
                $db->transRollback();
                return $this->failChat('Deleted messages cannot be edited.', 409);
            }
            $changed = $delete ? (int) $row['is_deleted'] === 0
                : ($row['message_text'] !== $text || (int) $row['mentions_recipient'] !== (int) $mentions);
            if ($changed) {
                $now = $this->now();
                $values = $delete ? array('is_deleted' => 1, 'deleted_at' => $now)
                    : array('message_text' => $text, 'mentions_recipient' => (int) $mentions, 'edited_at' => $now);
                $db->table('member_network_chat_messages')->where('id', $id)->update($values);
                $db->table('member_network_chat_message_changes')->insert(array(
                    'connection_id' => (int) $link['id'], 'message_id' => $id, 'changed_at' => $now
                ));
            }
            if ($db->transStatus() === false) throw new \RuntimeException('Chat change transaction failed.');
            $db->transCommit();
        } catch (\Throwable $error) {
            $db->transRollback();
            log_message('error', 'Chat message change failed: '.$error->getMessage());
            return $this->failChat('Message could not be updated. Please try again.', 500);
        }
        $row = $db->table('member_network_chat_messages')->select($this->messageColumns())
            ->where('id', $id)->get()->getRowArray();
        return $this->okChat($delete ? 'Message deleted for everyone.' : 'Message updated.', array(
            'message' => $this->formatMessage($row, $userId)
        ));
    }

    public function changes_get()
    {
        $peerId = $this->number($this->input->get('user_id'));
        $after = $this->cursor($this->input->get('after_change_id'));
        $limitValue = $this->input->get('limit');
        $limit = $this->number($limitValue === null || $limitValue === '' ? 50 : $limitValue, 100);
        if (!$peerId || $after === false || !$limit) {
            return $this->failChat('Use user_id, after_change_id >= 0, and limit=1..100.');
        }
        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        $link = $this->acceptedConnection($db, $userId, $peerId);
        if (!$link) return $this->failChat('Accepted connection not found.', 404);
        $changes = $db->table('member_network_chat_message_changes')
            ->where('connection_id', $link['id'])->where('id >', $after)
            ->orderBy('id', 'ASC')->limit($limit + 1)->get()->getResultArray();
        $hasMore = count($changes) > $limit;
        if ($hasMore) array_pop($changes);
        $items = array();
        if ($changes) {
            $rows = $db->table('member_network_chat_messages')->select($this->messageColumns())
                ->where('connection_id', $link['id'])->whereIn('id', array_column($changes, 'message_id'))
                ->orderBy('id', 'ASC')->get()->getResultArray();
            foreach ($rows as $row) $items[] = $this->formatMessage($row, $userId);
        }
        return $this->okChat('Message changes fetched.', array(
            'connection_id' => (int) $link['id'], 'user_id' => $peerId, 'items' => $items,
            'next_change_id' => $changes ? (int) $changes[count($changes) - 1]['id'] : $after,
            'has_more' => $hasMore,
            'unread_count' => $this->unreadForConnection($db, $userId, (int) $link['id']),
            'poll_after_seconds' => 20
        ));
    }

    private function lastChangeId($db, $connectionId)
    {
        $row = $db->table('member_network_chat_message_changes')->selectMax('id')
            ->where('connection_id', $connectionId)->get()->getRowArray();
        return (int) ($row['id'] ?? 0);
    }

    public function read_post()
    {
        $data = $this->postData();
        if ($data === null) return $this->failChat('Provide a valid JSON object.');
        $peerId = $this->number($data['user_id'] ?? null);
        $throughId = $this->number($data['through_id'] ?? null);
        if (!$peerId || !$throughId) return $this->failChat('Provide user_id and through_id.');
        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        $link = $this->acceptedConnection($db, $userId, $peerId);
        if (!$link) return $this->failChat('Accepted connection not found.', 404);
        $connectionId = (int) $link['id'];
        $exists = $db->table('member_network_chat_messages')
            ->where('connection_id', $connectionId)->where('id', $throughId)
            ->countAllResults();
        if (!$exists) return $this->failChat('Message not found in this conversation.', 404);
        $db->table('member_network_chat_messages')
            ->where('connection_id', $connectionId)->where('recipient_id', $userId)
            ->where('id <=', $throughId)->where('is_deleted', 0)->where('read_at', null)
            ->update(array('read_at' => $this->now()));
        return $this->okChat('Messages marked read.', array(
            'user_id' => $peerId,
            'through_id' => $throughId,
            'marked_read' => $db->affectedRows(),
            'unread_count' => $this->unreadForConnection($db, $userId, $connectionId)
        ));
    }

    public function preferences_get()
    {
        $peerId = $this->number($this->input->get('user_id'));
        $userId = (int) $this->system_user_id;
        $db = Database::connect();
        if (!$peerId || !$this->acceptedConnection($db, $userId, $peerId)) return $this->failChat('Accepted connection not found.', 404);
        return $this->okChat('Chat preferences fetched.', array('user_id' => $peerId,
            'is_blocked' => $this->isBlocked($db, $userId, $peerId),
            'is_blocked_by_member' => $this->isBlocked($db, $peerId, $userId),
            'is_muted' => $this->isMuted($db, $userId, $peerId)));
    }

    public function mention_suggestions_get()
    {
        $peerId = $this->number($this->input->get('user_id'));
        $query = $this->input->get('q');
        if (!$peerId || ($query !== null && !is_string($query))) {
            return $this->failChat('Provide user_id and optional q up to 100 characters.');
        }
        $query = trim((string) $query);
        if (substr($query, 0, 1) === '@') $query = substr($query, 1);
        if (mb_strlen($query) > 100) return $this->failChat('q must be at most 100 characters.');

        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        if (!$this->acceptedConnection($db, $userId, $peerId)) {
            return $this->failChat('Accepted connection not found.', 404);
        }
        if ($this->isBlocked($db, $userId, $peerId) || $this->isBlocked($db, $peerId, $userId)) {
            return $this->failChat('Chat is blocked for this connection.', 403);
        }

        $peer = $db->table('login_master')
            ->select('first_name, last_name, company_name, profile_photo')
            ->where('id', $peerId)->get()->getRowArray();
        if (!$peer) return $this->failChat('Accepted connection not found.', 404);
        $name = trim($peer['first_name'].' '.$peer['last_name']);
        if ($name === '') $name = trim((string) $peer['company_name']);
        if ($name === '') $name = 'Member';

        $items = array();
        if ($query === '' || mb_stripos($name, $query) !== false) {
            $items[] = array(
                'user_id' => $peerId,
                'name' => $name,
                'mention_text' => '@'.$name,
                'photo_url' => $peer['profile_photo']
                    ? $this->config->item('user_pic_thumb_url').$peer['profile_photo'] : null
            );
        }
        return $this->okChat('Mention suggestions fetched.', array(
            'user_id' => $peerId, 'q' => $query, 'items' => $items
        ));
    }

    public function block_post() { return $this->setPreference('blocked_at', true); }
    public function unblock_post() { return $this->setPreference('blocked_at', false); }
    public function mute_post() { return $this->setPreference('muted_at', true); }
    public function unmute_post() { return $this->setPreference('muted_at', false); }

    private function setPreference($field, $enabled)
    {
        $data = $this->postData();
        $peerId = $this->number($data['user_id'] ?? null);
        $userId = (int) $this->system_user_id;
        $db = Database::connect();
        if (!$peerId || !$this->acceptedConnection($db, $userId, $peerId)) return $this->failChat('Accepted connection not found.', 404);
        $table = $db->table('member_network_chat_preferences');
        $row = $table->where('user_id', $userId)->where('other_user_id', $peerId)->get()->getRowArray();
        $value = $enabled ? $this->now() : null;
        if ($row) $db->table('member_network_chat_preferences')->where('user_id', $userId)
            ->where('other_user_id', $peerId)->update(array($field => $value));
        else $db->table('member_network_chat_preferences')->insert(array('user_id' => $userId,
            'other_user_id' => $peerId, $field => $value));
        return $this->preferences_get_for($db, $userId, $peerId);
    }

    private function preferences_get_for($db, $userId, $peerId)
    {
        return $this->okChat('Chat preferences updated.', array('user_id' => $peerId,
            'is_blocked' => $this->isBlocked($db, $userId, $peerId),
            'is_muted' => $this->isMuted($db, $userId, $peerId)));
    }

    public function send_media_post()
    {
        $peerId = $this->number($this->request->getPost('user_id'));
        $type = (string) $this->request->getPost('type');
        $text = trim((string) $this->request->getPost('text'));
        if (!$peerId || !in_array($type, array('image', 'file', 'audio'), true)
            || mb_strlen($text) > 2000) return $this->failChat('Provide user_id, type=image|file|audio and optional text up to 2000 characters.');
        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        $link = $this->acceptedConnection($db, $userId, $peerId);
        if (!$link) return $this->failChat('Accepted connection required to send messages.', 403);
        if ($this->isBlocked($db, $userId, $peerId) || $this->isBlocked($db, $peerId, $userId)) return $this->failChat('Chat is blocked for this connection.', 403);
        $file = $this->request->getFile('media');
        if (!$file || !$file->isValid() || $file->getSize() < 1 || $file->getSize() > 5 * 1024 * 1024) {
            return $this->failChat('Upload a media file up to 5 MB.');
        }
        $allowed = array('image' => array('image/jpeg', 'image/png', 'image/webp'),
            'file' => array('application/pdf', 'text/plain', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'),
            'audio' => array('audio/mpeg', 'audio/mp4', 'audio/ogg', 'audio/webm', 'audio/wav', 'audio/x-wav'));
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file->getTempName());
        $extension = strtolower(pathinfo($file->getClientName(), PATHINFO_EXTENSION));
        if ($type === 'file' && $mime === 'application/zip' && in_array($extension, array('docx', 'xlsx'), true)) {
            $zip = new \ZipArchive();
            if ($zip->open($file->getTempName()) === true) {
                $document = $extension === 'docx' ? 'word/document.xml' : 'xl/workbook.xml';
                if ($zip->locateName('[Content_Types].xml') !== false
                    && $zip->locateName($document) !== false) {
                    $mime = $extension === 'docx'
                        ? 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
                        : 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
                }
                $zip->close();
            }
        }
        if (!in_array($mime, $allowed[$type], true)) return $this->failChat('This file type is not supported.');
        $name = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($file->getClientName()));
        $name = substr($name ?: 'attachment', 0, 200);
        $contents = file_get_contents($file->getTempName());
        if ($contents === false) return $this->failChat('Could not read the upload.');
        $mentions = $this->mentions($this->request->getPost('mentioned_user_ids') ?: array(), $peerId);
        if ($mentions === null) return $this->failChat('Only the recipient can be mentioned in this chat.');
        $db->table('member_network_chat_messages')->insert(array('connection_id' => (int) $link['id'],
            'sender_id' => $userId, 'recipient_id' => $peerId, 'message_text' => $text,
            'message_type' => $type, 'mentions_recipient' => $mentions ? 1 : 0,
            'media_name' => $name, 'media_mime' => $mime, 'media_size' => strlen($contents),
            'media_data' => $contents, 'created_at' => $this->now()));
        $id = (int) $db->insertID();
        $row = $db->table('member_network_chat_messages')->select($this->messageColumns())->where('id', $id)->get()->getRowArray();
        $this->sendChatPush($db, $userId, $peerId, $id, $type, $mentions);
        return $this->okChat('Media message sent.', array('message' => $this->formatMessage($row, $userId)), 201);
    }

    public function send_images_post()
    {
        $peerId = $this->number($this->request->getPost('user_id'));
        $text = trim((string) $this->request->getPost('text'));
        $clientId = $this->request->getPost('client_message_id');
        $files = $this->request->getFileMultiple('images');
        if (!$peerId || mb_strlen($text) > 2000 || !is_array($files) || count($files) < 2 || count($files) > 10) {
            return $this->failChat('Provide user_id and 2..10 images; text can be up to 2000 characters.');
        }
        if ($clientId !== null && (!is_string($clientId)
            || !preg_match('/^[A-Za-z0-9_-]{1,64}$/', $clientId))) {
            return $this->failChat('client_message_id must be 1..64 letters, numbers, hyphens or underscores.');
        }
        $images = array();
        $totalSize = 0;
        foreach ($files as $file) {
            if (!$file || !$file->isValid() || $file->getSize() < 1 || $file->getSize() > 5 * 1024 * 1024) {
                return $this->failChat('Each image must be between 1 byte and 5 MB.');
            }
            $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file->getTempName());
            if (!in_array($mime, array('image/jpeg', 'image/png', 'image/webp'), true)) {
                return $this->failChat('Only JPEG, PNG, and WebP images are supported.');
            }
            $contents = file_get_contents($file->getTempName());
            if ($contents === false) return $this->failChat('Could not read an image.');
            $totalSize += strlen($contents);
            if ($totalSize > 20 * 1024 * 1024) return $this->failChat('Images must total at most 20 MB.');
            $name = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($file->getClientName()));
            $images[] = array('media_name' => substr($name ?: 'image', 0, 200),
                'media_mime' => $mime, 'media_size' => strlen($contents), 'media_data' => $contents);
        }
        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        $link = $this->acceptedConnection($db, $userId, $peerId);
        if (!$link) return $this->failChat('Accepted connection required to send messages.', 403);
        if ($this->isBlocked($db, $userId, $peerId) || $this->isBlocked($db, $peerId, $userId)) {
            return $this->failChat('Chat is blocked for this connection.', 403);
        }
        $mentions = $this->mentions($this->request->getPost('mentioned_user_ids') ?: array(), $peerId);
        if ($mentions === null) return $this->failChat('Only the recipient can be mentioned in this chat.');
        if ($clientId !== null) {
            $existing = $this->clientMessage($db, $userId, $clientId);
            if ($existing) {
                if ((int) $existing['recipient_id'] !== $peerId || $existing['message_type'] !== 'image'
                    || $existing['media_name'] !== null || $existing['message_text'] !== $text) {
                    return $this->failChat('client_message_id was already used for another message.', 409);
                }
                return $this->okChat('Media message already sent.', array(
                    'message' => $this->formatMessage($existing, $userId), 'duplicate' => true));
            }
        }
        $db->transBegin();
        try {
            $db->table('member_network_chat_messages')->insert(array(
                'connection_id' => (int) $link['id'], 'sender_id' => $userId,
                'recipient_id' => $peerId, 'message_text' => $text, 'message_type' => 'image',
                'mentions_recipient' => $mentions ? 1 : 0, 'client_message_id' => $clientId,
                'created_at' => $this->now()
            ));
            $messageId = (int) $db->insertID();
            foreach ($images as $position => $image) {
                $image['message_id'] = $messageId;
                $image['position'] = $position;
                $db->table('member_network_chat_images')->insert($image);
            }
            if (!$messageId || !$db->transStatus()) throw new \RuntimeException('Image batch transaction failed.');
            $db->transCommit();
        } catch (\Throwable $error) {
            $db->transRollback();
            log_message('error', 'Image batch send failed: '.$error->getMessage());
            return $this->failChat('Images could not be sent. Please try again.', 500);
        }
        $row = $db->table('member_network_chat_messages')->select($this->messageColumns())
            ->where('id', $messageId)->get()->getRowArray();
        $this->sendChatPush($db, $userId, $peerId, $messageId, 'image', $mentions);
        return $this->okChat('Media message sent.', array(
            'message' => $this->formatMessage($row, $userId), 'duplicate' => false), 201);
    }

    private function sendChatPush($db, $senderId, $recipientId, $messageId, $type, $mentions)
    {
        if ($this->isMuted($db, $recipientId, $senderId)) return;
        $sender = $db->table('login_master')->select('first_name, last_name')
            ->where('id', $senderId)->get()->getRowArray();
        $name = trim(($sender['first_name'] ?? '').' '.($sender['last_name'] ?? ''));
        $noticeType = $mentions ? 'chat_mention'
            : ($type === 'text' ? 'chat_message' : ($type === 'audio' ? 'chat_audio' : 'chat_media'));
        $body = $mentions ? $name.' mentioned you'
            : ($type === 'text' ? 'New message from '.$name : 'New attachment from '.$name);
        try {
            (new MemberPush())->send($recipientId, 'Konnect Partner', $body, array(
                'type' => $noticeType,
                'message_id' => (string) $messageId,
                'sender_id' => (string) $senderId
            ));
        } catch (\Throwable $error) {
            log_message('error', 'Chat push failed: '.$error->getMessage());
        }
    }

    public function download_get()
    {
        $imageValue = $this->input->get('image_id');
        $messageValue = $this->input->get('message_id');
        $imageId = $imageValue === null ? null : $this->number($imageValue);
        $id = $messageValue === null ? null : $this->number($messageValue);
        if (($imageId === null && $id === null) || ($imageId !== null && $id !== null)
            || ($imageId !== null && !$imageId) || ($id !== null && !$id)) {
            return $this->failChat('Provide either message_id or image_id.');
        }
        $db = Database::connect();
        $image = null;
        if ($imageId !== null) {
            $image = $db->table('member_network_chat_images')->where('id', $imageId)->get()->getRowArray();
            if (!$image) return $this->failChat('Attachment not found.', 404);
            $id = (int) $image['message_id'];
        }
        $row = $db->table('member_network_chat_messages')->where('id', $id)->get()->getRowArray();
        $userId = (int) $this->system_user_id;
        if (!$row || !in_array($userId, array((int) $row['sender_id'], (int) $row['recipient_id']), true)
            || (int) $row['is_deleted'] === 1 || (!$image && !$row['media_data'])) {
            return $this->failChat('Attachment not found.', 404);
        }
        $peerId = (int) $row['sender_id'] === $userId ? (int) $row['recipient_id'] : (int) $row['sender_id'];
        $link = $this->acceptedConnection($db, $userId, $peerId);
        if (!$link || (int) $link['id'] !== (int) $row['connection_id']) return $this->failChat('Attachment not found.', 404);
        $media = $image ?: $row;
        $name = str_replace('"', '', (string) $media['media_name']);
        return $this->response->setHeader('Content-Type', $media['media_mime'])
            ->setHeader('Content-Disposition', ($row['message_type'] === 'file' ? 'attachment' : 'inline').'; filename="'.$name.'"')
            ->setHeader('Cache-Control', 'private, no-store')->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody($media['media_data']);
    }

    private function acceptedConnections($db, $userId)
    {
        $links = $db->table('member_network_connections')
            ->select('id, user_one_id, user_two_id, accepted_at')
            ->where('status', 'accepted')
            ->groupStart()->where('user_one_id', $userId)->orWhere('user_two_id', $userId)->groupEnd()
            ->get()->getResultArray();
        if (!$links) return array();
        $peerIds = array();
        foreach ($links as $link) $peerIds[] = $this->peerId($link, $userId);
        $peers = $db->table('login_master')->select('id')
            ->whereIn('id', $peerIds)->where('status', 1)->where('is_deleted', 0)
            ->whereNotIn('role_type', array(1, 2, 8))
            ->get()->getResultArray();
        $active = array_fill_keys(array_map('intval', array_column($peers, 'id')), true);
        return array_values(array_filter($links, function ($link) use ($userId, $active) {
            return isset($active[$this->peerId($link, $userId)]);
        }));
    }

    private function acceptedConnection($db, $userId, $peerId)
    {
        if ($peerId === $userId) return null;
        $peer = $db->table('login_master')->select('id')
            ->where('id', $peerId)->where('status', 1)->where('is_deleted', 0)
            ->whereNotIn('role_type', array(1, 2, 8))
            ->get()->getRowArray();
        if (!$peer) return null;
        return $db->table('member_network_connections')
            ->select('id')->where('user_one_id', min($userId, $peerId))
            ->where('user_two_id', max($userId, $peerId))->where('status', 'accepted')
            ->get()->getRowArray();
    }

    private function peerId($link, $userId)
    {
        return (int) ((int) $link['user_one_id'] === $userId
            ? $link['user_two_id'] : $link['user_one_id']);
    }

    private function unreadByConnection($db, $userId, $ids)
    {
        if (!$ids) return array();
        $rows = $db->table('member_network_chat_messages')
            ->select('connection_id, COUNT(*) AS unread_count')
            ->whereIn('connection_id', $ids)->where('recipient_id', $userId)
            ->where('is_deleted', 0)->where('read_at', null)->groupBy('connection_id')
            ->get()->getResultArray();
        $counts = array();
        foreach ($rows as $row) $counts[(int) $row['connection_id']] = (int) $row['unread_count'];
        return $counts;
    }

    private function unreadForConnection($db, $userId, $connectionId)
    {
        return (int) $db->table('member_network_chat_messages')
            ->where('connection_id', $connectionId)->where('recipient_id', $userId)
            ->where('is_deleted', 0)->where('read_at', null)->countAllResults();
    }

    private function latestMessages($db, $ids)
    {
        if (!$ids) return array();
        $rows = $db->table('member_network_chat_messages')
            ->select('connection_id, MAX(id) AS message_id')
            ->whereIn('connection_id', $ids)->groupBy('connection_id')
            ->get()->getResultArray();
        if (!$rows) return array();
        $messages = $db->table('member_network_chat_messages')
            ->select('connection_id, '.$this->messageColumns())
            ->whereIn('id', array_column($rows, 'message_id'))->get()->getResultArray();
        $latest = array();
        foreach ($messages as $message) $latest[(int) $message['connection_id']] = $message;
        return $latest;
    }

    private function clientMessage($db, $userId, $clientId)
    {
        return $db->table('member_network_chat_messages')
            ->select('connection_id, client_message_id, '.$this->messageColumns())
            ->where('sender_id', $userId)->where('client_message_id', $clientId)
            ->get()->getRowArray();
    }

    private function duplicateResult($existing, $connectionId, $peerId, $body, $userId)
    {
        if ((int) $existing['connection_id'] !== $connectionId
            || (int) $existing['recipient_id'] !== $peerId
            || $existing['message_text'] !== $body || $existing['message_type'] !== 'text') {
            return $this->failChat('client_message_id was already used for another message.', 409);
        }
        return $this->okChat('Message already sent.', array(
            'message' => $this->formatMessage($existing, $userId),
            'duplicate' => true
        ));
    }

    private function formatMessage($row, $userId)
    {
        $type = $row['message_type'] ?? 'text';
        $deleted = (int) $row['is_deleted'] === 1;
        $mine = (int) $row['sender_id'] === $userId;
        $attachments = array();
        if (!$deleted && $type !== 'text') {
            if ($type === 'image' && $row['media_name'] === null) {
                $images = Database::connect()->table('member_network_chat_images')
                    ->select('id, media_name, media_mime, media_size')
                    ->where('message_id', $row['id'])->orderBy('position', 'ASC')->get()->getResultArray();
                foreach ($images as $image) {
                    $attachments[] = array('name' => $image['media_name'],
                        'mime_type' => $image['media_mime'], 'size_bytes' => (int) $image['media_size'],
                        'download_url' => site_url('api/network_chat_api/download?image_id='.(int) $image['id']));
                }
            } else {
                $attachments[] = array('name' => $row['media_name'],
                    'mime_type' => $row['media_mime'], 'size_bytes' => (int) $row['media_size'],
                    'download_url' => site_url('api/network_chat_api/download?message_id='.(int) $row['id']));
            }
        }
        return array(
            'id' => (int) $row['id'],
            'sender_id' => (int) $row['sender_id'],
            'recipient_id' => (int) $row['recipient_id'],
            'text' => $deleted ? 'This message was deleted.' : $row['message_text'],
            'message_type' => $type,
            'mentioned_user_ids' => !$deleted && !empty($row['mentions_recipient']) ? array((int) $row['recipient_id']) : array(),
            'attachment' => $attachments[0] ?? null,
            'attachments' => $attachments,
            'created_at' => $row['created_at'],
            'is_mine' => $mine,
            'is_edited' => !empty($row['edited_at']),
            'edited_at' => $row['edited_at'],
            'is_deleted' => $deleted,
            'deleted_at' => $row['deleted_at'],
            'read_at' => $row['read_at']
        );
    }

    private function messageColumns()
    {
        return 'id, sender_id, recipient_id, message_text, message_type, mentions_recipient, '
            .'media_name, media_mime, media_size, created_at, read_at, is_deleted, edited_at, deleted_at';
    }

    private function mentions($ids, $peerId)
    {
        if (is_string($ids)) $ids = array_filter(explode(',', $ids));
        if (!is_array($ids)) return null;
        if (!$ids) return false;
        return count($ids) === 1 && $this->number(reset($ids)) === $peerId ? true : null;
    }

    private function isBlocked($db, $userId, $peerId)
    {
        return $this->hasPreference($db, $userId, $peerId, 'blocked_at');
    }

    private function isMuted($db, $userId, $peerId)
    {
        return $this->hasPreference($db, $userId, $peerId, 'muted_at');
    }

    private function hasPreference($db, $userId, $peerId, $field)
    {
        return $db->table('member_network_chat_preferences')->where('user_id', $userId)
            ->where('other_user_id', $peerId)->where($field.' IS NOT NULL', null, false)
            ->countAllResults() > 0;
    }

    private function postData()
    {
        if (stripos($this->request->getHeaderLine('Content-Type'), 'application/json') !== false) {
            try {
                $data = json_decode($this->request->getBody(), true);
            } catch (\Throwable $error) {
                return null;
            }
            return is_array($data) && json_last_error() === JSON_ERROR_NONE ? $data : null;
        }
        return $this->request->getPost();
    }

    private function number($value, $max = PHP_INT_MAX)
    {
        $number = filter_var($value, FILTER_VALIDATE_INT);
        return $number && $number > 0 && $number <= $max ? (int) $number : null;
    }

    private function cursor($value)
    {
        if ($value === null || $value === '') return 0;
        if ($value === '0' || $value === 0) return 0;
        return $this->number($value) ?: false;
    }

    private function pagination($page, $perPage, $total)
    {
        return array('page' => $page, 'per_page' => $perPage, 'total' => $total,
            'total_pages' => (int) ceil($total / $perPage),
            'has_more' => $page * $perPage < $total);
    }

    private function now()
    {
        return (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata')))
            ->format('Y-m-d H:i:s');
    }

    private function okChat($message, $data, $status = 200)
    {
        $this->response->setHeader('Cache-Control', 'private, no-store');
        return $this->response(array('success' => true, 'status' => $status,
            'message' => $message, 'data' => $data), $status);
    }

    private function failChat($message, $status = 400)
    {
        $this->response->setHeader('Cache-Control', 'private, no-store');
        return $this->response(array('success' => false, 'status' => $status,
            'message' => $message, 'data' => array()), $status);
    }
}
