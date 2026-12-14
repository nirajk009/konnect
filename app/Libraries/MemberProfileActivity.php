<?php

namespace App\Libraries;

class MemberProfileActivity
{
    public static function queries($db, $viewerId, $memberId)
    {
        $direction = 'CASE WHEN bpt.from_user_id = '.(int) $viewerId." THEN 'given' ELSE 'received' END";
        $fields = 'bpt.id, '.$direction.' AS direction';
        $business = ClosedBusiness::query($db, $viewerId, 'all')
            ->select($fields.", 'business' AS type, bpt.created_date AS activity_at, bbt.deal_title AS title, "
                .'bbt.is_approved, bpt.amount', false);
        $meetings = $db->table('business_payment_transaction as bpt')
            ->join('business_eyetoeye_transaction as bet', 'bet.business_payment_id = bpt.id')
            ->where('bpt.business_type', 3)->where('bpt.status', 1)->where('bpt.is_deleted', 0)
            ->where('bet.status', 1)->where('bet.is_deleted', 0)
            ->groupStart()->where('bpt.from_user_id', $viewerId)->orWhere('bpt.to_user_id', $viewerId)->groupEnd()
            ->select($fields.", 'eye_to_eye' AS type, bpt.created_date AS activity_at, bet.meeting_title AS title, "
                .'bet.is_approved, NULL AS amount', false);
        $referrals = $db->newQuery()->fromSubquery(BusinessReferral::forMember($db, $viewerId), 'bpt')
            ->select($fields.", 'referral_request' AS type, bpt.created_date AS activity_at, NULL AS title, "
                .'bpt.is_approved, NULL AS amount', false);
        $queries = array('business' => $business, 'eye_to_eye' => $meetings, 'referral_request' => $referrals);
        if ($memberId !== $viewerId) {
            foreach ($queries as $query) {
                $query->groupStart()->where('bpt.from_user_id', $memberId)->orWhere('bpt.to_user_id', $memberId)->groupEnd();
            }
        }
        return $queries;
    }

    public static function history($db, $queries, $type = 'all')
    {
        if ($type !== 'all') return $db->newQuery()->fromSubquery($queries[$type], 'activity');
        $first = clone array_shift($queries);
        foreach ($queries as $query) $first->unionAll($query);
        return $db->newQuery()->fromSubquery($first, 'activity');
    }

    public static function summary($db, $queries)
    {
        $counts = array('business' => 0, 'eye_to_eye' => 0, 'referral_request' => 0);
        $stats = array('business_closed' => 0.0, 'eye_to_eye_count' => 0, 'referrals_given' => 0, 'referrals_received' => 0);
        $rows = self::history($db, $queries)->select('type, direction, is_approved, COUNT(*) AS total, SUM(amount) AS amount', false)
            ->groupBy(array('type', 'direction', 'is_approved'))->get()->getResultArray();
        foreach ($rows as $row) {
            $type = $row['type'];
            $count = (int) $row['total'];
            $counts[$type] += $count;
            if ($type === 'business' && (int) $row['is_approved'] === 2) $stats['business_closed'] += (float) $row['amount'];
            if ($type === 'eye_to_eye' && (int) $row['is_approved'] === 2) $stats['eye_to_eye_count'] += $count;
            if ($type === 'referral_request') $stats['referrals_'.$row['direction']] += $count;
        }
        $stats['business_closed'] = round($stats['business_closed'], 2);
        $counts['all'] = array_sum($counts);
        return $stats + array('activity_counts' => $counts);
    }
}
