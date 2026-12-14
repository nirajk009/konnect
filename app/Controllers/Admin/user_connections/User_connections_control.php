<?php

namespace App\Controllers\Admin\user_connections;

use App\Controllers\AdminBaseController;
use Config\Database;

class User_connections_control extends AdminBaseController
{
    public function view_get($userId)
    {
        $userId = (int) $userId;
        if (!$this->canView()) return $this->denied();
        if (!$this->canAccessMember($userId)) return $this->denied();

        $db = Database::connect();
        $member = $this->member($db, $userId);
        if (!$member) return $this->response->setStatusCode(404)->setBody('Member not found.');

        $connections = $db->table('member_network_connections')
            ->groupStart()->where('user_one_id', $userId)->orWhere('user_two_id', $userId)->groupEnd()
            ->orderBy('requested_at', 'DESC')->get()->getResultArray();
        $bookmarks = $db->table('member_network_bookmarks')
            ->where('user_id', $userId)->orderBy('created_at', 'DESC')->get()->getResultArray();

        $otherIds = array();
        foreach ($connections as $connection) {
            $otherIds[] = (int) ($connection['user_one_id'] == $userId
                ? $connection['user_two_id'] : $connection['user_one_id']);
        }
        foreach ($bookmarks as $bookmark) $otherIds[] = (int) $bookmark['saved_user_id'];
        $people = array();
        if ($otherIds) {
            $rows = $db->table('login_master')
                ->select('id, first_name, last_name, email, network_category, status, is_deleted')
                ->whereIn('id', array_unique($otherIds))->get()->getResultArray();
            foreach ($rows as $row) $people[(int) $row['id']] = $row;
        }

        $counts = array('accepted' => 0, 'incoming' => 0, 'outgoing' => 0);
        foreach ($connections as $connection) {
            if ($connection['status'] === 'accepted') $counts['accepted']++;
            elseif ((int) $connection['requested_by_user_id'] === $userId) $counts['outgoing']++;
            else $counts['incoming']++;
        }

        $token = session()->get('member_connections_csrf');
        if (!$token) {
            $token = bin2hex(random_bytes(32));
            session()->set('member_connections_csrf', $token);
        }

        $data = array(
            'title' => 'Member Connections',
            'main_content' => 'admin/user_connections/view',
            'member' => $member,
            'connections' => $connections,
            'bookmarks' => $bookmarks,
            'people' => $people,
            'counts' => $counts,
            'can_edit_connections' => !empty($this->user_module['edit_module']),
            'form_token' => $token,
            'notice' => session()->getFlashdata('member_connection_notice')
        );
        return $this->load->view('admin/include/template', $data);
    }

    public function update_post($userId)
    {
        $userId = (int) $userId;
        if (empty($this->user_module['edit_module'])) return $this->denied();
        if (!$this->canAccessMember($userId)) return $this->denied();

        $token = (string) session()->get('member_connections_csrf');
        $postedToken = (string) $this->request->getPost('form_token');
        if (!$token || !hash_equals($token, $postedToken)) return $this->denied();

        $db = Database::connect();
        $member = $this->member($db, $userId);
        if (!$member) return $this->response->setStatusCode(404)->setBody('Member not found.');

        $action = (string) $this->request->getPost('action');
        $message = 'Nothing changed.';
        $type = 'warning';

        if ($action === 'add') {
            $input = trim((string) $this->request->getPost('other_member'));
            $query = $db->table('login_master');
            if (ctype_digit($input) && (int) $input > 0) $query->where('id', (int) $input);
            elseif (filter_var($input, FILTER_VALIDATE_EMAIL)) $query->where('email', $input);
            else $query->where('id', 0);
            $other = $query->get()->getRowArray();

            if (!$other || !$this->isActiveMember($member) || !$this->isActiveMember($other)
                || (int) $other['id'] === $userId || !$this->canAccessMember((int) $other['id'])) {
                $message = 'Choose a different active member using their email or ID.';
            } else {
                $otherId = (int) $other['id'];
                $existing = $db->table('member_network_connections')
                    ->where('user_one_id', min($userId, $otherId))
                    ->where('user_two_id', max($userId, $otherId))->get()->getRowArray();
                if ($existing) {
                    $message = 'A connection or request already exists between these members.';
                } else {
                    try {
                        $now = $this->now();
                        $saved = $db->table('member_network_connections')->insert(array(
                            'user_one_id' => min($userId, $otherId),
                            'user_two_id' => max($userId, $otherId),
                            'requested_by_user_id' => $userId,
                            'status' => 'accepted',
                            'requested_at' => $now,
                            'accepted_at' => $now
                        ));
                        if ($saved && $db->affectedRows() === 1) {
                            $message = 'Connection added for both members.';
                            $type = 'success';
                        } else $message = 'Connection could not be added. It may already exist.';
                    } catch (\Throwable $error) {
                        $message = 'Connection could not be added. It may already exist.';
                    }
                }
            }
        } elseif (in_array($action, array('accept', 'decline', 'remove'), true)) {
            $connectionId = filter_var($this->request->getPost('connection_id'), FILTER_VALIDATE_INT);
            $connection = $connectionId ? $db->table('member_network_connections')
                ->where('id', $connectionId)
                ->groupStart()->where('user_one_id', $userId)->orWhere('user_two_id', $userId)->groupEnd()
                ->get()->getRowArray() : null;
            if (!$connection) {
                $message = 'Connection or request was not found.';
            } elseif ($action !== 'remove' && ($connection['status'] !== 'pending'
                || (int) $connection['requested_by_user_id'] === $userId)) {
                $message = 'Only an incoming request can be accepted or declined here.';
            } elseif ($action === 'accept') {
                $db->table('member_network_connections')->where('id', $connectionId)
                    ->where('status', 'pending')->update(array(
                        'status' => 'accepted', 'accepted_at' => $this->now()
                    ));
                if ($db->affectedRows() === 1) {
                    $message = 'Request accepted. Both members are now connected.';
                    $type = 'success';
                } else $message = 'This request has already changed.';
            } else {
                $db->table('member_network_connections')->where('id', $connectionId)
                    ->where('status', $connection['status'])->delete();
                if ($db->affectedRows() === 1) {
                    $message = $action === 'decline' ? 'Request declined.' : 'Connection or request removed.';
                    $type = 'success';
                } else $message = 'This connection has already changed.';
            }
        }

        if ($type === 'success') {
            log_message('info', 'Admin '.$this->admin_session['id'].' changed member connection for user '.$userId.': '.$action);
        }
        session()->setFlashdata('member_connection_notice', array('type' => $type, 'message' => $message));
        return redirect()->to($this->config->item('admin_base_url').'user_connections/view/'.$userId);
    }

    private function canView()
    {
        return !empty($this->user_module['list_module']) || !empty($this->user_module['view_module'])
            || !empty($this->user_module['edit_module']);
    }

    private function denied()
    {
        return $this->response->setStatusCode(403)->setBody('Access denied.');
    }

    private function member($db, $userId)
    {
        if ($userId <= 0) return null;
        return $db->table('login_master')
            ->select('id, first_name, last_name, email, network_category, status, is_deleted, role_type')
            ->where('id', $userId)->where('is_deleted', 0)
            ->whereNotIn('role_type', array(1, 2, 8))->get()->getRowArray();
    }

    private function isActiveMember($member)
    {
        return (int) $member['status'] === 1 && (int) $member['is_deleted'] === 0
            && !in_array((int) $member['role_type'], array(1, 2, 8), true);
    }

    private function now()
    {
        return (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata')))
            ->format('Y-m-d H:i:s');
    }

    private function canAccessMember($memberId)
    {
        if ($memberId <= 0 || empty($this->admin_session['id'])) return false;
        $adminId = (int) $this->admin_session['id'];
        $db = Database::connect();
        $admin = $db->table('login_master')->select('role_type, chapter_mentor')
            ->where('id', $adminId)->get()->getRowArray();
        if (!$admin) return false;

        $role = (int) $admin['role_type'];
        if ($role === 1 || $role === 2) return true;
        if ($role === 7) return $memberId === $adminId;

        if ($role === 3 && (int) $admin['chapter_mentor'] === 1) {
            $assignment = $db->table('chapter_mentor_assignments')->select('chapter_id')
                ->where('user_id', $adminId)->get()->getRowArray();
            $chapterIds = array_filter(array_map('intval', explode(',', $assignment['chapter_id'] ?? '')));
            if (!$chapterIds) return false;
            return $db->table('user_chapter_forum_transaction')->where('user_id', $memberId)
                ->where('status', 1)->whereIn('chapter_id', $chapterIds)->countAllResults() > 0;
        }

        $adminMemberships = $db->table('user_chapter_forum_transaction')
            ->select('chapter_id, forum_id')->where('user_id', $adminId)
            ->where('status', 1)->get()->getResultArray();
        if (!$adminMemberships) return false;
        $column = in_array($role, array(3, 4), true) ? 'chapter_id' : 'forum_id';
        if (!in_array($role, array(3, 4, 5, 6), true)) return false;
        $allowedIds = array_unique(array_filter(array_map('intval', array_column($adminMemberships, $column))));
        if (!$allowedIds) return false;
        return $db->table('user_chapter_forum_transaction')->where('user_id', $memberId)
            ->where('status', 1)->whereIn($column, $allowedIds)->countAllResults() > 0;
    }
}
