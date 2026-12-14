<?php

namespace App\Controllers;

use Config\Database;

class TeamInvite extends BaseController
{
    public function show($token)
    {
        if (!preg_match('/^[a-f0-9]{64}$/', (string) $token)) {
            return $this->response->setStatusCode(404)->setBody('Invitation not found.');
        }
        $member = Database::connect()->table('company_team_members')
            ->select('owner_user_id, full_name, email, status, invite_expires_at')
            ->where('invite_token_hash', hash('sha256', $token))->get()->getRowArray();
        if (!$member) return $this->response->setStatusCode(404)->setBody('Invitation not found.');
        $owner = Database::connect()->table('login_master')
            ->select('first_name, last_name, company_name')->where('id', $member['owner_user_id'])
            ->where('is_deleted', 0)->get()->getRowArray();
        if (!$owner) return $this->response->setStatusCode(404)->setBody('Team not found.');
        $status = $member['status'];
        if ($status === 'pending' && strtotime($member['invite_expires_at']) < time()) $status = 'expired';
        if ($status === 'active' || $status === 'inactive') $status = 'accepted';
        return $this->response->setHeader('X-Robots-Tag', 'noindex, nofollow')
            ->setBody(view('team_invite', array(
                'team_name' => $owner['company_name'] ?: trim($owner['first_name'].' '.$owner['last_name']).' Team',
                'email' => $member['email'], 'app_url' => 'konnectpartner://team-invite/'.$token,
                'status' => $status, 'expires_at' => $member['invite_expires_at']
            )));
    }
}
