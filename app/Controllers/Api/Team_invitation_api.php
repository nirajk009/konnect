<?php

namespace App\Controllers\Api;

use App\Controllers\ApiBaseController;
use Config\Database;

class Team_invitation_api extends ApiBaseController
{
    public $requireToken = false;
    public $requireVersion = false;

    public function preview_get()
    {
        $token = trim((string) $this->input->get('token'));
        if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
            return $this->reply('Invalid invitation token.', 400);
        }
        $db = Database::connect();
        $member = $db->table('company_team_members')->select('id, owner_user_id, full_name, email, job_title, team_role, permission_level, status, invite_expires_at')
            ->where('invite_token_hash', hash('sha256', $token))->get()->getRowArray();
        if (!$member) return $this->reply('Invitation not found.', 404);
        $owner = $db->table('login_master')->select('first_name, last_name, company_name')
            ->where('id', $member['owner_user_id'])->where('is_deleted', 0)->get()->getRowArray();
        if (!$owner) return $this->reply('Team not found.', 404);
        $user = $db->table('login_master')->select('id, status')->where('email', $member['email'])
            ->where('is_deleted', 0)->get()->getRowArray();
        $status = $member['status'];
        if ($status === 'pending' && strtotime($member['invite_expires_at']) < time()) $status = 'expired';
        if ($status === 'active' || $status === 'inactive') $status = 'accepted';
        $nextStep = null;
        if ($status === 'pending') {
            $nextStep = !$user ? 'signup' : ((int) $user['status'] === 1 ? 'login_or_accept' : 'pending_approval');
        }
        return $this->response(array('success' => true, 'status' => 200, 'message' => 'Invitation found.',
            'data' => array('invitation_id' => (int) $member['id'], 'team_id' => (int) $member['owner_user_id'],
                'team_name' => $owner['company_name'] ?: trim($owner['first_name'].' '.$owner['last_name']).' Team',
                'invited_name' => $member['full_name'], 'invited_email' => $member['email'],
                'role' => $member['team_role'], 'assigned_role' => $member['job_title'] ?: ucwords(str_replace('_', ' ', $member['team_role'])),
                'permission' => $member['permission_level'],
                'expires_at' => $member['invite_expires_at'], 'status' => $status,
                'can_respond' => $status === 'pending' && $nextStep !== 'pending_approval', 'registered' => (bool) $user,
                'next_step' => $nextStep)
        ), 200);
    }

    private function reply($message, $status)
    {
        return $this->response(array('success' => false, 'status' => $status, 'message' => $message, 'data' => array()), $status);
    }
}
