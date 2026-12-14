<?php

namespace App\Controllers\Admin\team_management;

use App\Controllers\AdminBaseController;
use App\Libraries\TeamInvitationService;
use Config\Database;

class Team_management_control extends AdminBaseController
{
    private $roles = array('team_admin', 'chapter_leader', 'deputy_leader', 'forum_leader', 'member');
    private $permissions = array('full_access', 'billing_management', 'standard_member', 'view_audit');

    public function index()
    {
        $this->allowed('list_module');
        $search = trim((string) $this->request->getGet('q'));
        $status = trim((string) $this->request->getGet('status'));
        $page = max(1, (int) ($this->request->getGet('page') ?: 1));
        $db = Database::connect();
        $query = $db->table('company_team_members as tm')
            ->select('tm.*, owner.first_name as owner_first_name, owner.last_name as owner_last_name, owner.company_name as owner_company')
            ->join('login_master as owner', 'owner.id = tm.owner_user_id', 'left');
        if ($search !== '') {
            $query->groupStart()->like('tm.full_name', $search)->orLike('tm.email', $search)
                ->orLike('owner.company_name', $search)->groupEnd();
        }
        if (in_array($status, array('active', 'pending', 'inactive', 'declined', 'revoked'), true)) $query->where('tm.status', $status);
        $total = $query->countAllResults(false);
        $rows = $query->orderBy('tm.id', 'DESC')->limit(50, ($page - 1) * 50)->get()->getResultArray();
        $this->load->view('admin/include/template', array(
            'title' => 'Team & Users', 'main_content' => 'admin/team_management/list',
            'rows' => $rows, 'roles' => $this->roles, 'permissions' => $this->permissions,
            'search' => $search, 'status_filter' => $status, 'page' => $page,
            'total' => $total, 'notice' => $this->session->flashdata('team_notice'),
            'can_add' => !empty($this->user_module['add_module']),
            'can_edit' => !empty($this->user_module['edit_module']),
            'can_revoke' => !empty($this->user_module['delete_module'])
        ));
    }

    public function invite_post()
    {
        $this->allowed('add_module');
        $ownerId = (int) $this->request->getPost('owner_user_id');
        $name = trim((string) $this->request->getPost('name'));
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $title = trim((string) $this->request->getPost('job_title'));
        $role = (string) $this->request->getPost('role');
        $permission = (string) $this->request->getPost('permission');
        $db = Database::connect();
        $owner = $db->table('login_master')->select('id, email, first_name, last_name, company_name')->where('id', $ownerId)
            ->where('is_deleted', 0)->get()->getRowArray();
        if (!$owner || $name === '' || strlen($name) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || strlen($email) > 190 || strlen($title) > 150 || !in_array($role, $this->roles, true)
            || !in_array($permission, $this->permissions, true) || strcasecmp($email, $owner['email']) === 0) {
            return $this->back('Check the owner ID and invitation details.');
        }
        $exists = $db->table('company_team_members')->where('owner_user_id', $ownerId)
            ->where('email', $email)->get()->getRowArray();
        if ($exists && !in_array($exists['status'], array('declined', 'revoked'), true)) {
            return $this->back('This email is already in that team. Use resend for a pending invitation.');
        }
        $token = bin2hex(random_bytes(32));
        $now = date('Y-m-d H:i:s');
        $fields = array(
            'owner_user_id' => $ownerId, 'invited_by_user_id' => $ownerId,
            'member_user_id' => null, 'full_name' => $name, 'email' => $email,
            'job_title' => $title, 'team_role' => $role, 'permission_level' => $permission,
            'status' => 'pending', 'invite_token_hash' => hash('sha256', $token),
            'invite_expires_at' => date('Y-m-d H:i:s', time() + 7 * 86400),
            'invite_sent_at' => $now, 'invite_delivery' => 'pending',
            'invite_read_at' => null, 'invite_handled_at' => null,
            'invite_accept_source' => null, 'invite_auto_accept' => 0,
            'accepted_at' => null, 'updated_at' => $now
        );
        if ($exists) {
            $id = (int) $exists['id'];
            $db->table('company_team_members')->where('id', $id)->update($fields);
        } else {
            $fields['created_at'] = $now;
            $db->table('company_team_members')->insert($fields);
            $id = (int) $db->insertID();
        }
        $teamName = $owner['company_name'] ?: trim($owner['first_name'].' '.$owner['last_name']).' Team';
        $delivery = (new TeamInvitationService())->deliver($id, $token, $teamName);
        return $this->back($this->deliveryMessage($delivery));
    }

    public function update_post()
    {
        $this->allowed('edit_module');
        $id = (int) $this->request->getPost('member_id');
        $role = (string) $this->request->getPost('role');
        $permission = (string) $this->request->getPost('permission');
        $status = (string) $this->request->getPost('status');
        $name = trim((string) $this->request->getPost('name'));
        $title = trim((string) $this->request->getPost('job_title'));
        $db = Database::connect();
        $member = $db->table('company_team_members')->where('id', $id)->get()->getRowArray();
        if (!$member || !in_array($role, $this->roles, true) || !in_array($permission, $this->permissions, true)
            || $name === '' || strlen($name) > 150 || strlen($title) > 150) {
            return $this->back('Invalid team member details.');
        }
        if ($member['status'] === 'pending' && $status !== 'pending') return $this->back('Pending invitations must be accepted or revoked.');
        if ($member['status'] !== 'pending' && !in_array($member['status'], array('active', 'inactive'), true)) return $this->back('This invitation can no longer be edited.');
        if ($member['status'] !== 'pending' && !in_array($status, array('active', 'inactive'), true)) return $this->back('Invalid member status.');
        $db->table('company_team_members')->where('id', $id)->update(array(
            'full_name' => $name, 'job_title' => $title, 'team_role' => $role,
            'permission_level' => $permission, 'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ));
        return $this->back('Team member updated.');
    }

    public function resend_post()
    {
        $this->allowed('edit_module');
        $id = (int) $this->request->getPost('member_id');
        $db = Database::connect();
        $member = $db->table('company_team_members')->where('id', $id)->where('status', 'pending')->get()->getRowArray();
        if (!$member) return $this->back('Pending invitation not found.');
        $token = bin2hex(random_bytes(32));
        $db->table('company_team_members')->where('id', $id)->update(array(
            'invite_token_hash' => hash('sha256', $token),
            'invite_expires_at' => date('Y-m-d H:i:s', time() + 7 * 86400),
            'invite_sent_at' => date('Y-m-d H:i:s'), 'invite_delivery' => 'pending',
            'invite_read_at' => null,
            'updated_at' => date('Y-m-d H:i:s')
        ));
        $owner = $db->table('login_master')->select('first_name, last_name, company_name')
            ->where('id', $member['owner_user_id'])->get()->getRowArray();
        $teamName = $owner['company_name'] ?: trim($owner['first_name'].' '.$owner['last_name']).' Team';
        $delivery = (new TeamInvitationService())->deliver($id, $token, $teamName);
        return $this->back($this->deliveryMessage($delivery));
    }

    public function revoke_post()
    {
        $this->allowed('delete_module');
        $id = (int) $this->request->getPost('member_id');
        $db = Database::connect();
        $db->table('company_team_members')->where('id', $id)->where('status', 'pending')
            ->update(array('status' => 'revoked', 'invite_auto_accept' => 0,
                'invite_handled_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')));
        return $this->back($db->affectedRows() ? 'Pending invitation revoked.' : 'Pending invitation not found.');
    }

    private function deliveryMessage($delivery)
    {
        if ($delivery === 'notification') return 'Invitation added to the member notifications.';
        if ($delivery === 'email') return 'Invitation email sent.';
        return 'Invitation saved, but the email could not be sent. Use resend to retry.';
    }

    private function allowed($right)
    {
        if (empty($this->admin_session['id']) || empty($this->user_module[$right])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }

    private function back($message, $url = null)
    {
        $this->session->set_flashdata('team_notice', array('message' => $message, 'url' => $url));
        return redirect()->to(site_url('admin/team_management'));
    }
}
