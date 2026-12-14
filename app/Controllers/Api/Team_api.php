<?php

namespace App\Controllers\Api;

use App\Controllers\ApiBaseController;
use App\Libraries\TeamInvitationService;
use Config\Database;

class Team_api extends ApiBaseController
{
    public $requireVersion = false;

    private $roles = array(
        'team_admin' => 'Team Admin',
        'chapter_leader' => 'Chapter Leader',
        'deputy_leader' => 'Deputy Leader',
        'forum_leader' => 'Forum Leader',
        'member' => 'Member'
    );

    private $permissions = array(
        'full_access' => 'Full Access',
        'billing_management' => 'Billing & Management',
        'standard_member' => 'Standard Member',
        'view_audit' => 'View & Audit'
    );

    public function teams_get()
    {
        $db = Database::connect();
        $id = (int) $this->system_user_id;
        $teamIds = array($id);
        $rows = $db->table('company_team_members')
            ->select('owner_user_id')->where('member_user_id', $id)
            ->where('status', 'active')->get()->getResultArray();
        foreach ($rows as $row) {
            $teamIds[] = (int) $row['owner_user_id'];
        }
        $teamIds = array_values(array_unique($teamIds));
        $owners = $db->table('login_master')
            ->select('id, first_name, last_name, company_name')
            ->whereIn('id', $teamIds)->where('is_deleted', 0)
            ->get()->getResultArray();
        $teams = array();
        foreach ($owners as $owner) {
            $teams[] = array(
                'team_id' => (int) $owner['id'],
                'name' => $owner['company_name'] ?: trim($owner['first_name'].' '.$owner['last_name']).' Team',
                'is_owner' => (int) $owner['id'] === $id
            );
        }
        return $this->ok('Teams fetched successfully.', array('teams' => $teams));
    }

    public function members_get()
    {
        $team = $this->team(false);
        $tab = strtolower(trim((string) ($this->input->get('tab') ?: 'all')));
        if (!in_array($tab, array('all', 'active', 'pending', 'inactive', 'admins'), true)) {
            return $this->teamError('Invalid tab.');
        }
        $search = trim((string) ($this->input->get('q') ?: ''));
        $role = trim((string) ($this->input->get('role') ?: ''));
        $permission = trim((string) ($this->input->get('permission') ?: ''));
        if ($role !== '' && !isset($this->roles[$role])) {
            return $this->teamError('Invalid role filter.');
        }
        if ($permission !== '' && !isset($this->permissions[$permission])) {
            return $this->teamError('Invalid permission filter.');
        }
        $page = $this->pageNumber($this->input->get('page') ?: 1, 'page', 100000);
        $perPage = $this->pageNumber($this->input->get('per_page') ?: 20, 'per_page', 100);
        $db = Database::connect();
        $owner = $db->table('login_master')
            ->select('id, first_name, last_name, email, profession, company_name, profile_photo')
            ->where('id', $team['owner_user_id'])->get()->getRowArray();
        $members = $db->table('company_team_members as tm')
            ->select('tm.*, lm.profile_photo, lm.company_name, lm.profession')
            ->join('login_master as lm', 'lm.id = tm.member_user_id', 'left')
            ->where('tm.owner_user_id', $team['owner_user_id'])
            ->whereIn('tm.status', array('active', 'pending', 'inactive'))
            ->orderBy('tm.created_at', 'DESC')->get()->getResultArray();

        $items = array();
        $items[] = array(
            'id' => 0, 'user_id' => (int) $owner['id'], 'team_id' => (int) $owner['id'],
            'name' => trim($owner['first_name'].' '.$owner['last_name']), 'email' => $owner['email'],
            'job_title' => $owner['profession'] ?: null, 'company_name' => $owner['company_name'] ?: null,
            'photo_url' => $this->photoUrl($owner['profile_photo']),
            'role' => 'owner', 'role_label' => 'Owner', 'permission' => 'full_access',
            'permission_label' => 'Full Access', 'status' => 'active',
            'invited_at' => null, 'accepted_at' => null, 'invite_expires_at' => null,
            'invite_delivery' => null, 'is_owner' => true
        );
        $counts = array('all' => 1, 'active' => 1, 'pending' => 0, 'inactive' => 0, 'admins' => 1);
        foreach ($members as $member) {
            $item = $this->formatMember($member);
            $items[] = $item;
            $counts['all']++;
            $counts[$item['status']]++;
            if ($item['status'] === 'active' && $item['permission'] === 'full_access') {
                $counts['admins']++;
            }
        }
        $filtered = array();
        foreach ($items as $item) {
            if ($tab !== 'all' && ($tab === 'admins'
                ? !($item['status'] === 'active' && $item['permission'] === 'full_access')
                : $item['status'] !== $tab)) {
                continue;
            }
            if ($role !== '' && $item['role'] !== $role) continue;
            if ($permission !== '' && $item['permission'] !== $permission) continue;
            if ($search !== '' && stripos($item['name'].' '.$item['email'].' '.$item['role_label'].' '.($item['job_title'] ?: ''), $search) === false) continue;
            $filtered[] = $item;
        }
        $total = count($filtered);
        return $this->ok('Team members fetched successfully.', array(
            'team' => $team, 'counts' => $counts,
            'tabs' => array(
                array('key' => 'all', 'label' => 'All', 'count' => $counts['all']),
                array('key' => 'active', 'label' => 'Active', 'count' => $counts['active']),
                array('key' => 'pending', 'label' => 'Pending', 'count' => $counts['pending']),
                array('key' => 'admins', 'label' => 'Admins', 'count' => $counts['admins']),
                array('key' => 'inactive', 'label' => 'Inactive', 'count' => $counts['inactive'])
            ),
            'items' => array_slice($filtered, ($page - 1) * $perPage, $perPage),
            'pagination' => array('page' => $page, 'per_page' => $perPage, 'total' => $total,
                'total_pages' => (int) ceil($total / $perPage), 'has_more' => $page * $perPage < $total)
        ));
    }

    public function invite_options_get()
    {
        $team = $this->team(true);
        return $this->ok('Invite options fetched successfully.', array(
            'team' => $team, 'roles' => $this->optionList($this->roles),
            'permissions' => $this->optionList($this->permissions),
            'defaults' => array('role' => 'member', 'permission' => 'standard_member'),
            'delivery_mode' => 'automatic'
        ));
    }

    public function invite_post()
    {
        $team = $this->team(true);
        $data = $this->requestData();
        $name = trim((string) ($data['name'] ?? ''));
        $email = strtolower(trim((string) ($data['email'] ?? '')));
        $title = trim((string) ($data['job_title'] ?? ''));
        $role = (string) ($data['role'] ?? 'member');
        $permission = (string) ($data['permission'] ?? 'standard_member');
        if ($name === '' || strlen($name) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190 || strlen($title) > 150) {
            return $this->teamError('Provide a valid name, email and job title.');
        }
        if (!isset($this->roles[$role]) || !isset($this->permissions[$permission])) {
            return $this->teamError('Invalid role or permission.');
        }
        $db = Database::connect();
        $owner = $db->table('login_master')->select('email')->where('id', $team['owner_user_id'])->get()->getRowArray();
        if (strcasecmp($email, $owner['email']) === 0) return $this->teamError('The team owner is already a member.', 409);
        $exists = $db->table('company_team_members')->where('owner_user_id', $team['owner_user_id'])
            ->where('email', $email)->get()->getRowArray();
        if ($exists && !in_array($exists['status'], array('declined', 'revoked'), true)) {
            return $this->teamError('This email is already in the team. Use resend for a pending invitation.', 409);
        }
        $token = bin2hex(random_bytes(32));
        $now = date('Y-m-d H:i:s');
        $expires = date('Y-m-d H:i:s', time() + 7 * 86400);
        $fields = array(
            'owner_user_id' => $team['owner_user_id'], 'invited_by_user_id' => (int) $this->system_user_id,
            'member_user_id' => null,
            'full_name' => $name, 'email' => $email, 'job_title' => $title,
            'team_role' => $role, 'permission_level' => $permission,
            'status' => 'pending', 'invite_token_hash' => hash('sha256', $token),
            'invite_expires_at' => $expires, 'invite_sent_at' => $now,
            'invite_delivery' => 'pending', 'invite_read_at' => null,
            'invite_handled_at' => null, 'invite_accept_source' => null,
            'invite_auto_accept' => 0, 'accepted_at' => null, 'updated_at' => $now
        );
        if ($exists) {
            $id = (int) $exists['id'];
            $db->table('company_team_members')->where('id', $id)->update($fields);
        } else {
            $fields['created_at'] = $now;
            $db->table('company_team_members')->insert($fields);
            $id = (int) $db->insertID();
        }
        $delivery = (new TeamInvitationService())->deliver($id, $token, $team['name']);
        return $this->response(array('success' => true, 'status' => 201,
            'message' => $this->deliveryMessage($delivery),
            'data' => array('id' => $id, 'team_id' => $team['owner_user_id'], 'email' => $email,
                'status' => 'pending', 'expires_at' => $expires, 'delivery' => $delivery)
        ), 201);
    }

    public function resend_post()
    {
        $team = $this->team(true);
        $data = $this->requestData();
        $member = $this->member($team['owner_user_id'], $data['member_id'] ?? null);
        if ($member['status'] !== 'pending') return $this->teamError('Only pending invitations can be resent.', 409);
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', time() + 7 * 86400);
        $now = date('Y-m-d H:i:s');
        $db = Database::connect();
        $db->table('company_team_members')->where('id', $member['id'])->update(array(
            'invite_token_hash' => hash('sha256', $token), 'invite_expires_at' => $expires,
            'invite_sent_at' => $now, 'invite_delivery' => 'pending',
            'invite_read_at' => null, 'updated_at' => $now
        ));
        $delivery = (new TeamInvitationService())->deliver((int) $member['id'], $token, $team['name']);
        return $this->ok($this->deliveryMessage($delivery), array(
            'id' => (int) $member['id'], 'expires_at' => $expires, 'delivery' => $delivery
        ));
    }

    public function accept_post()
    {
        $data = $this->requestData();
        return $this->respondToInvitation($data, 'accept');
    }

    public function decline_post()
    {
        $data = $this->requestData();
        return $this->respondToInvitation($data, 'decline');
    }

    private function respondToInvitation($data, $action)
    {
        $db = Database::connect();
        $source = 'notification';
        if (isset($data['invitation_id'])) {
            $id = filter_var($data['invitation_id'], FILTER_VALIDATE_INT);
            if (!$id || $id < 1) return $this->teamError('Provide a valid invitation_id.');
        } else {
            $token = trim((string) ($data['invite_token'] ?? ''));
            if (!preg_match('/^[a-f0-9]{64}$/', $token)) return $this->teamError('Provide invitation_id or a valid invite link.');
            $member = $db->table('company_team_members')->select('id')
                ->where('invite_token_hash', hash('sha256', $token))->get()->getRowArray();
            if (!$member) return $this->teamError('Invitation not found.', 404);
            $id = (int) $member['id'];
            $source = 'email';
        }
        $result = (new TeamInvitationService())->respond($id, (int) $this->system_user_id, $action, $source);
        return $this->response($result, $result['status']);
    }

    public function revoke_post()
    {
        $team = $this->team(true);
        $data = $this->requestData();
        $member = $this->member($team['owner_user_id'], $data['member_id'] ?? null);
        if ($member['status'] !== 'pending') return $this->teamError('Only pending invitations can be revoked.', 409);
        $db = Database::connect();
        $db->table('company_team_members')->where('id', $member['id'])->where('status', 'pending')
            ->update(array('status' => 'revoked', 'invite_auto_accept' => 0,
                'invite_handled_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')));
        if ($db->affectedRows() !== 1) return $this->teamError('Invitation was already handled.', 409);
        return $this->ok('Invitation revoked.', array('member_id' => (int) $member['id']));
    }

    public function update_post()
    {
        $team = $this->team(true);
        $data = $this->requestData();
        $member = $this->member($team['owner_user_id'], $data['member_id'] ?? null);
        $changes = array();
        if (array_key_exists('name', $data)) {
            $name = trim((string) $data['name']);
            if ($name === '' || strlen($name) > 150) return $this->teamError('Invalid name.');
            $changes['full_name'] = $name;
        }
        if (array_key_exists('job_title', $data)) {
            $title = trim((string) $data['job_title']);
            if (strlen($title) > 150) return $this->teamError('Invalid job title.');
            $changes['job_title'] = $title;
        }
        if (array_key_exists('role', $data)) {
            if (!isset($this->roles[$data['role']])) return $this->teamError('Invalid team role.');
            $changes['team_role'] = $data['role'];
        }
        if (array_key_exists('permission', $data)) {
            if (!isset($this->permissions[$data['permission']])) return $this->teamError('Invalid permission.');
            $changes['permission_level'] = $data['permission'];
        }
        if (array_key_exists('status', $data)) {
            if (!in_array($data['status'], array('active', 'inactive'), true) || $member['status'] === 'pending') {
                return $this->teamError('Only accepted members can be activated or deactivated.');
            }
            $changes['status'] = $data['status'];
        }
        if (!$changes) return $this->teamError('Provide a field to update.');
        $changes['updated_at'] = date('Y-m-d H:i:s');
        Database::connect()->table('company_team_members')->where('id', $member['id'])->update($changes);
        return $this->ok('Team member updated.', array('member_id' => (int) $member['id']));
    }

    public function export_get()
    {
        $team = $this->team(true);
        $rows = Database::connect()->table('company_team_members')
            ->where('owner_user_id', $team['owner_user_id'])->orderBy('id', 'ASC')->get()->getResultArray();
        $owner = Database::connect()->table('login_master')->select('first_name, last_name, email, profession')
            ->where('id', $team['owner_user_id'])->get()->getRowArray();
        $stream = fopen('php://temp', 'w+');
        fputcsv($stream, array('Name', 'Email', 'Job title', 'Team role', 'Permission', 'Status', 'Invited at', 'Accepted at'));
        fputcsv($stream, array(trim($owner['first_name'].' '.$owner['last_name']), $owner['email'], $owner['profession'], 'Owner', 'Full Access', 'Active', '', ''));
        foreach ($rows as $row) {
            fputcsv($stream, array($row['full_name'], $row['email'], $row['job_title'],
                $this->roles[$row['team_role']] ?? $row['team_role'],
                $this->permissions[$row['permission_level']] ?? $row['permission_level'],
                ucfirst($row['status']), $row['invite_sent_at'], $row['accepted_at']));
        }
        rewind($stream);
        $csv = stream_get_contents($stream);
        fclose($stream);
        return $this->response->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="team-roster-'.$team['owner_user_id'].'.csv"')
            ->setBody($csv);
    }

    private function team($needsManagement)
    {
        $db = Database::connect();
        $teamId = $this->pageNumber($this->input->get_post('team_id') ?: $this->system_user_id, 'team_id', PHP_INT_MAX);
        $userId = (int) $this->system_user_id;
        $member = null;
        if ($teamId !== $userId) {
            $member = $db->table('company_team_members')->where('owner_user_id', $teamId)
                ->where('member_user_id', $userId)->where('status', 'active')->get()->getRowArray();
            if (!$member) $this->teamError('Team not found or access denied.', 403);
        }
        if ($needsManagement && $teamId !== $userId && $member['permission_level'] !== 'full_access') {
            $this->teamError('Full Access is required to manage this team.', 403);
        }
        $owner = $db->table('login_master')->select('id, first_name, last_name, company_name, is_deleted')
            ->where('id', $teamId)->get()->getRowArray();
        if (!$owner || (int) $owner['is_deleted'] !== 0) $this->teamError('Team not found.', 404);
        return array('owner_user_id' => $teamId,
            'name' => $owner['company_name'] ?: trim($owner['first_name'].' '.$owner['last_name']).' Team',
            'can_manage' => $teamId === $userId || $member['permission_level'] === 'full_access');
    }

    private function member($teamId, $memberId)
    {
        $id = $this->pageNumber($memberId, 'member_id', PHP_INT_MAX);
        $member = Database::connect()->table('company_team_members')->where('id', $id)
            ->where('owner_user_id', $teamId)->get()->getRowArray();
        if (!$member) $this->teamError('Team member not found.', 404);
        return $member;
    }

    private function formatMember($row)
    {
        return array('id' => (int) $row['id'], 'user_id' => $row['member_user_id'] ? (int) $row['member_user_id'] : null,
            'team_id' => (int) $row['owner_user_id'], 'name' => $row['full_name'], 'email' => $row['email'],
            'job_title' => $row['job_title'] ?: ($row['profession'] ?: null), 'company_name' => $row['company_name'] ?: null,
            'photo_url' => $this->photoUrl($row['profile_photo']),
            'role' => $row['team_role'], 'role_label' => $this->roles[$row['team_role']] ?? $row['team_role'],
            'permission' => $row['permission_level'], 'permission_label' => $this->permissions[$row['permission_level']] ?? $row['permission_level'],
            'status' => $row['status'], 'invited_at' => $row['invite_sent_at'], 'accepted_at' => $row['accepted_at'],
            'invite_expires_at' => $row['status'] === 'pending' ? $row['invite_expires_at'] : null,
            'invite_delivery' => $row['invite_delivery'], 'is_owner' => false);
    }

    private function photoUrl($photo)
    {
        return $photo ? $this->config->item('user_pic_thumb_url').$photo : null;
    }

    private function deliveryMessage($delivery)
    {
        if ($delivery === 'notification') return 'Invitation added to the member notifications.';
        if ($delivery === 'email') return 'Invitation email sent.';
        return 'Invitation saved, but the email could not be sent. Please retry delivery.';
    }

    private function requestData()
    {
        if (stripos($this->request->getHeaderLine('Content-Type'), 'application/json') !== false) {
            $data = json_decode($this->request->getBody(), true);
            if (!is_array($data) || json_last_error() !== JSON_ERROR_NONE) $this->teamError('Provide a valid JSON object.');
            return $data;
        }
        return $this->request->getPost();
    }

    private function optionList($values)
    {
        $options = array();
        foreach ($values as $key => $label) $options[] = array('value' => $key, 'label' => $label);
        return $options;
    }

    private function pageNumber($value, $field, $max)
    {
        if (filter_var($value, FILTER_VALIDATE_INT) === false || (int) $value < 1 || (int) $value > $max) {
            $this->teamError($field.' must be a positive whole number.');
        }
        return (int) $value;
    }

    private function ok($message, $data)
    {
        return $this->response(array('success' => true, 'status' => 200, 'message' => $message, 'data' => $data), 200);
    }

    private function teamError($message, $status = 400)
    {
        return $this->response(array('success' => false, 'status' => $status, 'message' => $message, 'data' => array()), $status);
    }
}
