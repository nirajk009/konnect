<?php

namespace App\Libraries;

use Config\Database;

class TeamInvitationService
{
    public function deliver($memberId, $token, $teamName)
    {
        $db = Database::connect();
        $member = $db->table('company_team_members')->where('id', $memberId)->get()->getRowArray();
        $user = $db->table('login_master')->select('id')->where('email', $member['email'])
            ->where('is_deleted', 0)->get()->getRowArray();

        if ($user) {
            $db->table('company_team_members')->where('id', $memberId)->update(array(
                'member_user_id' => (int) $user['id'], 'invite_delivery' => 'notification'
            ));
            (new TeamInvitationPush())->send((int) $user['id'], $memberId, $teamName);
            return 'notification';
        }

        $url = site_url('team-invite/'.$token);
        $sent = $this->sendEmail($member['email'], $member['full_name'], $teamName, $url);
        $db->table('company_team_members')->where('id', $memberId)
            ->update(array('member_user_id' => null, 'invite_delivery' => $sent ? 'email' : 'email_failed'));
        return $sent ? 'email' : 'email_failed';
    }

    public function respond($memberId, $userId, $action, $source)
    {
        $db = Database::connect();
        $member = $db->table('company_team_members')->where('id', $memberId)->get()->getRowArray();
        if (!$member) return $this->result(404, 'Invitation not found.');
        $user = $db->table('login_master')->select('id, email, status, is_deleted')
            ->where('id', $userId)->get()->getRowArray();
        if (!$user || (int) $user['is_deleted'] !== 0 || strcasecmp($member['email'], $user['email']) !== 0) {
            return $this->result(403, 'This invitation was sent to another email. Switch to that account.');
        }
        if ($member['status'] === 'active' || $member['status'] === 'inactive') return $this->result(409, 'Invitation already accepted.');
        if ($member['status'] === 'declined') return $this->result(409, 'Invitation already declined.');
        if ($member['status'] === 'revoked') return $this->result(410, 'Invitation was revoked by the team.');
        if ($member['status'] !== 'pending') return $this->result(409, 'Invitation is no longer pending.');
        if (strtotime($member['invite_expires_at']) < time()) return $this->result(410, 'Invitation expired. Ask the team to resend it.');
        if ($action === 'accept' && (int) $user['status'] !== 1) {
            return $this->result(403, 'Your account is pending approval. Please contact the administrator.');
        }

        $now = date('Y-m-d H:i:s');
        if ($action === 'accept') {
            $already = $db->table('company_team_members')->where('owner_user_id', $member['owner_user_id'])
                ->where('member_user_id', $userId)->where('id !=', $memberId)
                ->whereIn('status', array('active', 'inactive'))->get()->getRowArray();
            if ($already) return $this->result(409, 'You already belong to this team.');
            $changes = array('member_user_id' => $userId, 'status' => 'active', 'accepted_at' => $now,
                'invite_accept_source' => $source, 'invite_auto_accept' => 0,
                'invite_handled_at' => $now, 'invite_read_at' => $now, 'updated_at' => $now);
        } else {
            $changes = array('status' => 'declined', 'invite_auto_accept' => 0,
                'invite_handled_at' => $now, 'invite_read_at' => $now, 'updated_at' => $now);
        }
        $db->table('company_team_members')->where('id', $memberId)->where('status', 'pending')
            ->where('invite_expires_at >=', $now)->update($changes);
        if ($db->affectedRows() !== 1) return $this->result(409, 'Invitation was already handled. Refresh notifications.');
        return $this->result(200, $action === 'accept' ? 'Invitation accepted.' : 'Invitation declined.', array(
            'invitation_id' => (int) $memberId, 'member_id' => (int) $memberId,
            'team_id' => (int) $member['owner_user_id'],
            'status' => $action === 'accept' ? 'active' : 'declined'
        ));
    }

    public function completeSignup($userId)
    {
        $db = Database::connect();
        $members = $db->table('company_team_members')->select('id')->where('member_user_id', $userId)
            ->where('invite_auto_accept', 1)->where('status', 'pending')->get()->getResultArray();
        foreach ($members as $member) {
            $result = $this->respond((int) $member['id'], $userId, 'accept', 'signup');
            if ($result['status'] === 200) return $result['data'];
            if ($result['status'] === 410 || $result['status'] === 409) {
                $db->table('company_team_members')->where('id', $member['id'])
                    ->update(array('invite_auto_accept' => 0));
            }
        }
        return null;
    }

    private function sendEmail($email, $name, $teamName, $url)
    {
        try {
            $from = trim((string) config('Email')->fromEmail);
            if (!filter_var($from, FILTER_VALIDATE_EMAIL)) return false;
            $mailer = \Config\Services::email();
            $mailer->clear(true);
            $mailer->setFrom($from, 'Konnect Partner');
            $mailer->setTo($email);
            $mailer->setSubject('Invitation to join '.$teamName);
            $mailer->setMailType('html');
            $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
            $safeTeam = htmlspecialchars($teamName, ENT_QUOTES, 'UTF-8');
            $safeUrl = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
            $mailer->setMessage('<div style="font-family:Arial,sans-serif;max-width:520px;margin:auto;color:#182237">'
                .'<h2>Join '.$safeTeam.'</h2><p>Hi '.$safeName.',</p>'
                .'<p>You have been invited to join '.$safeTeam.' on Konnect Partner.</p>'
                .'<p><a href="'.$safeUrl.'" style="display:inline-block;background:#073b72;color:#fff;padding:13px 20px;border-radius:8px;text-decoration:none">View invitation</a></p>'
                .'<p>Use this email address when signing in or signing up. If you are new, sign in once an administrator approves your account to join the team.</p>'
                .'<p>This invitation expires in 7 days.</p></div>');
            $mailer->setAltMessage('Hi '.$name.",\n\nYou have been invited to join ".$teamName." on Konnect Partner.\nOpen this link: ".$url."\n\nThis invitation expires in 7 days.");
            return $mailer->send(false);
        } catch (\Throwable $e) {
            log_message('error', 'Team invitation email failed: '.$e->getMessage());
            return false;
        }
    }

    private function result($status, $message, $data = array())
    {
        return array('success' => $status === 200, 'status' => $status,
            'message' => $message, 'data' => $data);
    }
}
