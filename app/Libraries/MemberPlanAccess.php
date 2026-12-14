<?php

namespace App\Libraries;

class MemberPlanAccess
{
    public function availablePlans($db)
    {
        return $db->table('user_type')
            ->select('id, user_type, sub_heading, subscription_amount, bullet_points, prefix')
            ->whereIn('id', array(1, 2))
            ->where('status', 1)
            ->where('is_deleted', 0)
            ->orderBy('id', 'asc')
            ->get()
            ->getResultArray();
    }

    public function expiryDate($planId, \DateTimeImmutable $startDate)
    {
        if ($planId === 1) {
            $nextMonth = $startDate->modify('first day of next month');
            $day = min((int) $startDate->format('j'), (int) $nextMonth->format('t'));
            return $nextMonth->setDate((int) $nextMonth->format('Y'), (int) $nextMonth->format('n'), $day)->format('Y-m-d');
        }

        return $startDate->modify('+1 year')->format('Y-m-d');
    }

    public function getStatus($db, $userId, $today)
    {
        $user = $db->table('login_master as member')
            ->select('member.id, member.status, member.type_of_user, member.expire_date, plan.user_type as plan_name')
            ->join('user_type as plan', 'plan.id = member.type_of_user', 'left')
            ->where('member.id', $userId)
            ->where('member.is_deleted', 0)
            ->get()
            ->getRowArray();

        if (empty($user)) {
            return null;
        }

        return $this->statusFromRow($user, $today);
    }

    public function statusFromRow($user, $today)
    {
        $planId = (int) $user['type_of_user'];
        $planSelected = in_array($planId, array(1, 2), true);
        $expiresOn = !empty($user['expire_date']) && $user['expire_date'] !== '0000-00-00'
            ? substr((string) $user['expire_date'], 0, 10)
            : null;

        $hasActivePlan = $planSelected
            && (int) $user['status'] === 1
            && $expiresOn !== null
            && $expiresOn >= $today;

        $reason = 'active';
        if (!$planSelected) {
            $reason = 'no_plan';
        } elseif ((int) $user['status'] !== 1) {
            $reason = 'inactive_account';
        } elseif ($expiresOn === null || $expiresOn < $today) {
            $reason = 'expired';
        }

        return array(
            'plan_selected' => $planSelected,
            'has_purchased_plan' => $planSelected,
            'has_active_plan' => $hasActivePlan,
            'can_continue' => (int) $user['status'] === 1,
            'home_mode' => (int) $user['status'] === 1 ? 'full' : 'events_only',
            'reason' => $reason,
            'plan' => array(
                'id' => $planSelected ? $planId : null,
                'name' => $planSelected ? (string) $user['plan_name'] : null,
                'expires_on' => $expiresOn
            )
        );
    }
}
