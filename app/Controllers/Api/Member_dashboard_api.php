<?php

namespace App\Controllers\Api;

use App\Controllers\ApiBaseController;
use App\Libraries\ClosedBusiness;
use App\Libraries\MemberMeetings;
use App\Libraries\MemberPlanAccess;
use Config\Database;

class Member_dashboard_api extends ApiBaseController
{
    public $requireVersion = false;

    public function dashboard_get()
    {
        $period = $this->input->get('period') ?: 'lifetime';
        $periods = array(
            'last_week' => 7,
            'last_month' => 30,
            'three_months' => 90,
            'lifetime' => 0,
            'custom' => 0
        );

        if (!array_key_exists($period, $periods)) {
            $this->response(array(
                'success' => false,
                'status' => 400,
                'message' => 'Use last_week, last_month, three_months, lifetime, or custom for period.',
                'data' => array()
            ), 400);
        }

        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        $user = $db->table('login_master as lm')
            ->select('lm.id, lm.first_name, lm.last_name, lm.join_date, lm.created_date, lm.profile_photo, lm.role_type, lm.user_badge, lm.monthly_business_given_target, lm.monthly_business_received_target, ur.name as role_name, ub.name as badge_name')
            ->join('user_role as ur', 'ur.id = lm.role_type', 'left')
            ->join('user_badges as ub', 'ub.id = lm.user_badge', 'left')
            ->where('lm.id', $userId)
            ->where('lm.is_deleted', 0)
            ->get()
            ->getRowArray();

        if (empty($user)) {
            $this->response(array(
                'success' => false,
                'status' => 404,
                'message' => 'User not found.',
                'data' => array()
            ), 404);
        }

        $today = new \DateTimeImmutable('today', new \DateTimeZone('Asia/Kolkata'));
        $end = $today->format('Y-m-d');
        $start = $periods[$period] ? $today->modify('-'.($periods[$period] - 1).' days')->format('Y-m-d') : null;
        if ($period === 'custom') {
            $start = $this->validDate($this->input->get('start_date'));
            $end = $this->validDate($this->input->get('end_date'));
            if ($start === null || $end === null || $start > $end) {
                $this->response(array('success' => false, 'status' => 400,
                    'message' => 'Provide valid start_date and end_date (YYYY-MM-DD), with start_date on or before end_date.',
                    'data' => array()), 400);
            }
        }
        $joined = !empty($user['join_date']) && $user['join_date'] !== '0000-00-00'
            ? $user['join_date'] : substr($user['created_date'], 0, 10);
        $months = $period === 'custom' ? max(1 / 30, ((strtotime($end) - strtotime($start)) / 86400 + 1) / 30)
            : ($periods[$period] ? $periods[$period] / 30 : $this->monthsSince($joined, $today));

        $givenReferrals = $this->referralSummary($db, $userId, $start, $end, 'given');
        $receivedReferrals = $this->referralSummary($db, $userId, $start, $end, 'received');
        $newStart = $today->modify('-6 days')->format('Y-m-d');
        if ($start !== null && $start > $newStart) {
            $newStart = $start;
        }
        $newReferrals = $this->referralSummary($db, $userId, $newStart, $end, 'given');
        $periodEnd = (new \DateTimeImmutable($end))->modify('+1 day')->format('Y-m-d');
        $business = ClosedBusiness::totals($db, $userId, $start ?: '1000-01-01', $periodEnd);
        $monthStart = $today->modify('first day of this month');
        $closedBusiness = ClosedBusiness::totals($db, $userId, $monthStart->format('Y-m-d'),
            $monthStart->modify('+1 month')->format('Y-m-d'));
        $eyeToEye = $this->eyeToEyeCount($db, $userId, $start, $end);
        $visitors = $this->visitorSummary($db, $userId, $start, $end);
        $referralRate = $this->Common_function_model->referral_earning_rate($userId);
        $incomeQuery = $db->table('user_income_history')
            ->selectSum('user_income', 'amount')->where('created_by', $userId);
        if ($start !== null) $incomeQuery->where('DATE(created_date) >=', $start);
        $incomeQuery->where('DATE(created_date) <=', $end);
        $incomeRow = $incomeQuery->get()->getRowArray();

        $role = $user['role_type'] == 7 && !empty($user['badge_name'])
            ? $user['badge_name'] : $user['role_name'];
        $photo = !empty($user['profile_photo'])
            ? $this->config->item('user_pic_thumb_url').$user['profile_photo']
            : base_url('assets/images/small/user_image.jpg');
        $plan = (new MemberPlanAccess())->getStatus($db, $userId, $today->format('Y-m-d'));

        $this->response(array(
            'success' => true,
            'status' => 200,
            'message' => 'Dashboard fetched successfully.',
            'data' => array(
                'period' => $period,
                'period_start' => $start,
                'period_end' => $end,
                'profile' => array(
                    'id' => $userId,
                    'name' => trim($user['first_name'].' '.$user['last_name']),
                    'role' => $role ?: 'Member',
                    'member_since' => date('M Y', strtotime($joined)),
                    'profile_photo' => $photo,
                    'has_active_plan' => (bool) ($plan['has_active_plan'] ?? false),
                    'unread_notifications_count' => $this->unreadNotifications($db, $userId)
                ),
                'referrals' => array(
                    'given' => array(
                        'total' => $givenReferrals['total'],
                        'new_last_7_days' => $newReferrals['total']
                    ),
                    'received' => array(
                        'total' => $receivedReferrals['total'],
                        'verified' => $receivedReferrals['verified']
                    ),
                    'month_over_month_percent' => $this->referralMonthChange($db, $userId, $today)
                ),
                'business' => array(
                    'status_label' => 'Verified',
                    'given' => $this->businessWithTarget($business['given'], $user['monthly_business_given_target'], $months),
                    'received' => $this->businessWithTarget($business['received'], $user['monthly_business_received_target'], $months),
                    'combined_network_impact' => round($business['given']['volume'] + $business['received']['volume'], 2)
                ),
                'closed_business' => array(
                    'month' => (int) $monthStart->format('n'),
                    'year' => (int) $monthStart->format('Y'),
                    'currency' => 'INR',
                    'given' => $closedBusiness['given'],
                    'received' => $closedBusiness['received'],
                    'total_volume' => round($closedBusiness['given']['volume'] + $closedBusiness['received']['volume'], 2)
                ),
                'statistics' => array(
                    'eye_to_eye' => array(
                        'total' => $eyeToEye,
                        'average_per_month' => round($eyeToEye / $months, 1)
                    ),
                    'visitors' => $visitors
                ),
                'recent_collaborators' => $this->recentCollaborators($db, $userId),
                'upcoming_meeting' => $this->upcomingMeeting($db, $userId),
                'referral_earnings' => array(
                    'earned_in_period' => round((float)($incomeRow['amount'] ?? 0), 2),
                    'currency' => 'INR',
                    'direct_member_count' => $referralRate['direct_member_count'],
                    'direct_referral_rate_percent' => $referralRate['direct_referral_rate_percent'],
                    'details_endpoint' => '/api/referral_earnings_api/overview'
                )
            )
        ), 200);
    }

    private function validDate($value)
    {
        if (!is_string($value)) return null;
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $date && $date->format('Y-m-d') === $value ? $value : null;
    }

    private function unreadNotifications($db, $userId)
    {
        $email = $db->table('login_master')->select('email')->where('id', $userId)->get()->getRow('email');
        $invites = $db->table('company_team_members')->where('email', $email)
            ->where('invite_sent_at IS NOT NULL', null, false)->where('invite_read_at', null)->countAllResults();
        $chat = $db->table('member_network_chat_messages as m')
            ->join('member_network_connections as c', 'c.id = m.connection_id')
            ->where('m.recipient_id', $userId)->where('m.read_at', null)
            ->where('m.is_deleted', 0)->where('c.status', 'accepted')->countAllResults();
        $notices = $db->table('member_notifications')->where('user_id', $userId)
            ->where('read_at', null)->countAllResults();
        return (int) ($invites + $chat + $notices);
    }

    private function upcomingMeeting($db, $userId)
    {
        $now = (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata')))->format('Y-m-d H:i:s');
        $row = MemberMeetings::visible($db, $userId)
            ->select('m.id, m.title, m.description, m.meeting_type, mt.name as meeting_type_label, '
                .'m.start_datetime, m.end_datetime, m.address, m.meet_url, m.created_by, member_invite.is_accepted')
            ->join('meeting_type as mt', 'mt.id = m.meeting_type', 'left')
            ->where('m.start_datetime IS NOT NULL', null, false)->where('m.end_datetime >=', $now)
            ->orderBy('m.start_datetime', 'ASC')->orderBy('m.id', 'ASC')->limit(1)->get()->getRowArray();
        if (!$row) return null;
        $accepted = (int) $row['created_by'] === $userId || (int) $row['is_accepted'] === 1;
        $isLive = $row['start_datetime'] <= $now;
        return array('id' => (int) $row['id'], 'title' => $row['title'],
            'description' => trim(strip_tags((string) $row['description'])),
            'meeting_type' => (int) $row['meeting_type'], 'meeting_type_label' => $row['meeting_type_label'],
            'scope' => in_array((int) $row['meeting_type'], array(3, 4), true) ? 'circle' : 'chapter',
            'start_datetime' => $row['start_datetime'], 'end_datetime' => $row['end_datetime'],
            'date' => substr($row['start_datetime'], 0, 10),
            'time' => date('h:i A', strtotime($row['start_datetime'])),
            'location' => $row['address'] ?: null, 'meet_url' => $row['meet_url'] ?: null,
            'is_live' => $isLive, 'join_enabled' => $isLive && $accepted && !empty($row['meet_url']),
            'status' => $accepted ? 'confirmed' : 'scheduled', 'my_response' => $accepted ? 'accepted' : 'pending',
            'rsvp_status' => $accepted ? 'Attending' : 'Pending');
    }

    private function referralSummary($db, $userId, $start, $end, $side)
    {
        $query = $db->table('business_refferal_transaction as brt')
            ->select('COUNT(brt.id) as total, SUM(CASE WHEN brt.is_approved = 2 THEN 1 ELSE 0 END) as verified', false)
            ->join('business_payment_transaction as bpt', 'bpt.id = brt.business_payment_id')
            ->where('bpt.business_type', 2)
            ->where('bpt.status', 1)
            ->where('bpt.is_deleted', 0)
            ->where('brt.status', 1)
            ->whereIn('brt.is_approved', array(1, 2))
            ->where('bpt.created_date >=', ($start ?: '1000-01-01').' 00:00:00')
            ->where('bpt.created_date <=', $end.' 23:59:59');

        if ($side === 'given') {
            $query->where('bpt.from_user_id', $userId);
        } elseif ($side === 'received') {
            $query->where('bpt.to_user_id', $userId);
        } else {
            $query->groupStart()->where('bpt.from_user_id', $userId)->orWhere('bpt.to_user_id', $userId)->groupEnd();
        }

        $row = $query->get()->getRowArray();
        return array('total' => (int) $row['total'], 'verified' => (int) $row['verified']);
    }

    private function businessWithTarget($business, $monthlyTarget, $months)
    {
        $monthlyTarget = (float) $monthlyTarget;
        $periodTarget = round($monthlyTarget * $months, 2);
        $business['monthly_target'] = $monthlyTarget;
        $business['period_target'] = $periodTarget;
        $business['target_progress_percent'] = $periodTarget > 0
            ? round($business['volume'] / $periodTarget * 100, 1) : null;
        $business['vs_target_percent'] = $periodTarget > 0
            ? round(($business['volume'] - $periodTarget) / $periodTarget * 100, 1) : null;
        return $business;
    }

    private function eyeToEyeCount($db, $userId, $start, $end)
    {
        $query = $db->table('business_eyetoeye_transaction as bet')
            ->join('business_payment_transaction as bpt', 'bpt.id = bet.business_payment_id')
            ->where('bpt.business_type', 3)
            ->where('bpt.status', 1)
            ->where('bpt.is_deleted', 0)
            ->where('bet.is_deleted', 0)
            ->where('bet.status', 1)
            ->where('bet.is_approved', 2)
            ->where('bet.eye_to_eye_date <=', $end)
            ->groupStart()->where('bpt.from_user_id', $userId)->orWhere('bpt.to_user_id', $userId)->groupEnd();

        if ($start !== null) {
            $query->where('bet.eye_to_eye_date >=', $start);
        }
        return $query->countAllResults();
    }

    private function visitorSummary($db, $userId, $start, $end)
    {
        $query = $db->table('login_master')
            ->select('COUNT(id) as total, SUM(CASE WHEN has_seat_application = 1 THEN 1 ELSE 0 END) as applied_for_seats', false)
            ->where('role_type', 8)
            ->where('created_by', $userId)
            ->where('status', 1)
            ->where('is_deleted', 0)
            ->where('visit_date <=', $end);
        if ($start !== null) {
            $query->where('visit_date >=', $start);
        }
        $row = $query->get()->getRowArray();
        return array('total' => (int) $row['total'], 'applied_for_seats' => (int) $row['applied_for_seats']);
    }

    private function referralMonthChange($db, $userId, $today)
    {
        $monthStart = $today->modify('first day of this month');
        $previousStart = $monthStart->modify('-1 month');
        $previousEnd = $previousStart->modify('+'.min((int) $today->format('j') - 1, (int) $previousStart->format('t') - 1).' days');
        $current = $this->referralSummary($db, $userId, $monthStart->format('Y-m-d'), $today->format('Y-m-d'), 'all');
        $previous = $this->referralSummary($db, $userId, $previousStart->format('Y-m-d'), $previousEnd->format('Y-m-d'), 'all');
        return $previous['total'] > 0
            ? round(($current['total'] - $previous['total']) / $previous['total'] * 100, 1) : null;
    }

    private function monthsSince($joined, $today)
    {
        $joinedDate = new \DateTimeImmutable($joined, new \DateTimeZone('Asia/Kolkata'));
        $months = ((int) $today->format('Y') - (int) $joinedDate->format('Y')) * 12;
        $months += (int) $today->format('n') - (int) $joinedDate->format('n') + 1;
        return max(1, $months);
    }

    private function recentCollaborators($db, $userId)
    {
        $rows = $db->table('business_payment_transaction as bpt')
            ->select('CASE WHEN bpt.from_user_id = '.$userId.' THEN bpt.to_user_id ELSE bpt.from_user_id END as partner_id, MAX(bpt.created_date) as last_collaboration_at', false)
            ->join('business_business_transaction as bbt', 'bbt.business_payment_id = bpt.id', 'left')
            ->join('business_refferal_transaction as brt', 'brt.business_payment_id = bpt.id', 'left')
            ->join('business_eyetoeye_transaction as bet', 'bet.business_payment_id = bpt.id', 'left')
            ->where('bpt.status', 1)
            ->where('bpt.is_deleted', 0)
            ->groupStart()->where('bpt.from_user_id', $userId)->orWhere('bpt.to_user_id', $userId)->groupEnd()
            ->groupStart()
                ->groupStart()->where('bpt.business_type', 1)->where('bbt.is_approved', 2)->groupEnd()
                ->orGroupStart()->where('bpt.business_type', 2)->where('brt.is_approved', 2)->groupEnd()
                ->orGroupStart()->where('bpt.business_type', 3)->where('bet.is_approved', 2)->groupEnd()
            ->groupEnd()
            ->groupBy('partner_id')
            ->orderBy('last_collaboration_at', 'DESC')
            ->get()
            ->getResultArray();

        $ids = array();
        foreach ($rows as $row) {
            if ((int) $row['partner_id'] > 0) {
                $ids[] = (int) $row['partner_id'];
            }
            if (count($ids) === 5) {
                break;
            }
        }
        if (empty($ids)) {
            return array('total' => count($rows), 'users' => array());
        }

        $users = $db->table('login_master')
            ->select('id, first_name, last_name, profile_photo')
            ->whereIn('id', $ids)
            ->where('status', 1)
            ->where('is_deleted', 0)
            ->get()
            ->getResultArray();
        $byId = array();
        foreach ($users as $user) {
            $byId[$user['id']] = $user;
        }
        $collaborators = array();
        foreach ($ids as $id) {
            if (!isset($byId[$id])) {
                continue;
            }
            $user = $byId[$id];
            $collaborators[] = array(
                'id' => $id,
                'name' => trim($user['first_name'].' '.$user['last_name']),
                'profile_photo' => !empty($user['profile_photo'])
                    ? $this->config->item('user_pic_thumb_url').$user['profile_photo']
                    : base_url('assets/images/small/user_image.jpg')
            );
        }
        return array('total' => count($rows), 'users' => $collaborators);
    }
}
