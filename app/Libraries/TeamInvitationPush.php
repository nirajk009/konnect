<?php

namespace App\Libraries;

class TeamInvitationPush
{
    public function send($userId, $invitationId, $teamName)
    {
        return (new MemberPush())->send($userId, 'Team invitation',
            'You were invited to join '.$teamName,
            array('type' => 'team_invite', 'invitation_id' => (string) $invitationId));
    }
}
