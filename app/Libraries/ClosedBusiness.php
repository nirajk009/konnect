<?php

namespace App\Libraries;

class ClosedBusiness
{
    public static function query($db, $userId, $direction, $start = null, $end = null)
    {
        $query = $db->table('business_payment_transaction as bpt')
            ->join('business_business_transaction as bbt', 'bbt.business_payment_id = bpt.id')
            ->where('bpt.business_type', 1)->where('bpt.status', 1)->where('bpt.is_deleted', 0);

        if ($direction === 'given') {
            $query->where('bpt.from_user_id', $userId);
        } elseif ($direction === 'received') {
            $query->where('bpt.to_user_id', $userId);
        } else {
            $query->groupStart()->where('bpt.from_user_id', $userId)->orWhere('bpt.to_user_id', $userId)->groupEnd();
        }
        if ($start !== null) $query->where('bpt.created_date >=', $start);
        if ($end !== null) $query->where('bpt.created_date <', $end);
        return $query;
    }

    public static function totals($db, $userId, $start, $end)
    {
        $userId = (int) $userId;
        $given = 'bpt.from_user_id = '.$userId;
        $received = 'bpt.to_user_id = '.$userId;
        $row = self::query($db, $userId, 'all', $start, $end)->where('bbt.is_approved', 2)
            ->select('SUM(CASE WHEN '.$given.' THEN bpt.amount ELSE 0 END) as given_volume, '
                .'COUNT(CASE WHEN '.$given.' THEN 1 END) as given_deals, '
                .'SUM(CASE WHEN '.$received.' THEN bpt.amount ELSE 0 END) as received_volume, '
                .'COUNT(CASE WHEN '.$received.' THEN 1 END) as received_deals', false)
            ->get()->getRowArray();

        return array(
            'given' => array('volume' => round((float) $row['given_volume'], 2), 'deals' => (int) $row['given_deals']),
            'received' => array('volume' => round((float) $row['received_volume'], 2), 'deals' => (int) $row['received_deals'])
        );
    }
}
