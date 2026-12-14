<?php

namespace App\Libraries;

class MemberMeetings
{
    public static function validMeetUrl($url)
    {
        $parts = parse_url($url);
        return filter_var($url, FILTER_VALIDATE_URL) && strtolower($parts['scheme'] ?? '') === 'https'
            && strtolower($parts['host'] ?? '') === 'meet.google.com'
            && trim($parts['path'] ?? '', '/') !== '' && !isset($parts['user']) && !isset($parts['port']);
    }

    public static function visible($db, $userId, $includeDeclined = false)
    {
        $userId = (int) $userId;
        $latestInvite = '(SELECT i.id FROM meeting_invite_users AS i WHERE i.meeting_id = m.id '
            .'AND i.user_id = '.$userId.' AND i.status = 1 ORDER BY i.id DESC LIMIT 1)';

        $query = $db->table('meetings as m')
            ->join('meeting_invite_users as member_invite',
                'member_invite.meeting_id = m.id AND member_invite.id = '.$latestInvite, 'left', false)
            ->where('m.status', 1)->whereIn('m.is_approved', array(1, 2))
            ->groupStart()->where('m.created_by', $userId)
            ->orGroupStart()->where('member_invite.user_id', $userId);
        if (!$includeDeclined) {
            $query->groupStart()->where('member_invite.is_accepted !=', 2)
                ->orWhere('member_invite.is_accepted', null)->groupEnd();
        }
        return $query->groupEnd()->groupEnd();
    }
}
