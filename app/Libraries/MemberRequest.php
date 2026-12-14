<?php

namespace App\Libraries;

class MemberRequest
{
    public static function contactInUse($db, $email, $mobile, $exceptId = 0)
    {
        $emailMatch = $db->table('login_master')->where('id !=', $exceptId)
            ->where('email', $email)->countAllResults();
        if ($emailMatch) return true;

        // Match the formats accepted by mobile login, including India prefixes.
        $match = $db->query("SELECT id FROM login_master
            WHERE id != ? AND is_deleted = 0 AND role_type NOT IN (1, 2, 8)
            AND REGEXP_REPLACE(mobile_primary, '[[:space:]().-]+', '') IN (?, ?, ?) LIMIT 1",
            array($exceptId, $mobile, '91'.$mobile, '+91'.$mobile))->getRowArray();
        return !empty($match);
    }
}
