<?php

namespace App\Controllers\Api;

use App\Controllers\ApiBaseController;
use App\Libraries\BusinessReferral;
use App\Libraries\ClosedBusiness;
use App\Libraries\GuestRequests;
use App\Libraries\MemberMeetings;
use App\Libraries\MemberNotification;
use CodeIgniter\Database\RawSql;
use Config\Database;

class Activity_api extends ApiBaseController
{
    public $requireVersion = false;

    public function members_get()
    {
        return $this->memberOptions(false);
    }

    public function connected_members_get()
    {
        return $this->memberOptions(true);
    }

    private function memberOptions(bool $connectedOnly)
    {
        $search = $this->optionalText($this->input->get('q'), 100, 'q');
        $page = $this->number($this->input->get('page') ?? 1, 1, 1000000, 'page');
        $perPage = $this->number($this->input->get('per_page') ?? 20, 1, 50, 'per_page');
        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        $query = $this->eligibleMembers($db)->where('id !=', $userId);
        if ($connectedOnly) {
            $connectedMembers = $db->table('member_network_connections')
                ->select('CASE WHEN user_one_id = '.$userId.' THEN user_two_id ELSE user_one_id END', false)
                ->where('status', 'accepted')
                ->groupStart()->where('user_one_id', $userId)->orWhere('user_two_id', $userId)->groupEnd();
            $query->whereIn('id', $connectedMembers);
        }
        if ($search !== null) {
            $query->groupStart()->like(new RawSql("CONCAT_WS(' ', first_name, last_name)"), $search)
                ->orLike('company_name', $search)->groupEnd();
        }
        $rows = $query->select('id, first_name, last_name, company_name, profession')
            ->orderBy('first_name')->orderBy('last_name')->orderBy('id')
            ->limit($perPage + 1, ($page - 1) * $perPage)->get()->getResultArray();
        $items = array();
        foreach (array_slice($rows, 0, $perPage) as $row) {
            $items[] = array('id' => (int) $row['id'], 'name' => trim($row['first_name'].' '.$row['last_name']),
                'company' => $row['company_name'] ?: '', 'profession' => $row['profession'] ?: '');
        }
        return $this->response(array('success' => true, 'status' => 200, 'message' => 'Members fetched.',
            'data' => array('items' => $items, 'pagination' => array('page' => $page, 'per_page' => $perPage,
                'has_more' => count($rows) > $perPage))), 200);
    }

    private function eligibleMembers($db)
    {
        return BusinessReferral::members($db);
    }

    public function activity_get()
    {
        $type = $this->input->get('type') ?: 'referral';
        $direction = $this->input->get('direction') ?: 'given';
        $today = new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata'));
        $month = $this->number($this->input->get('month') ?? $today->format('n'), 1, 12, 'month');
        $year = $this->number($this->input->get('year') ?? $today->format('Y'), 2000, 2100, 'year');
        $page = $this->number($this->input->get('page') ?? 1, 1, 1000000, 'page');
        $perPage = $this->number($this->input->get('per_page') ?? 20, 1, 50, 'per_page');
        if ($type === 'referral_request') return $this->referralRequests($direction, $month, $year, $page, $perPage);
        $this->validateType($type);
        if (!in_array($direction, array('given', 'received'), true)) {
            $this->error('direction must be given or received.');
        }

        $db = Database::connect();
        $start = sprintf('%04d-%02d-01', $year, $month);
        $end = (new \DateTimeImmutable($start))->modify('+1 month')->format('Y-m-d');
        $counts = array();
        $tabs = array();
        foreach (array('referral' => 'Referral', 'eye_to_eye' => 'Eye-to-Eye', 'business' => 'Business', 'guest' => 'Guest') as $key => $label) {
            $given = $this->activityQuery($db, $key, 'given', $start, $end)->countAllResults();
            $received = $this->activityQuery($db, $key, 'received', $start, $end)->countAllResults();
            $counts[$key] = array('given' => $given, 'received' => $received, 'total' => $given + $received);
            $tabs[] = array('key' => $key, 'label' => $label, 'count' => $given + $received);
        }

        $query = $this->activityQuery($db, $type, $direction, $start, $end);
        $rows = $this->selectActivity($query, $type)
            ->orderBy('activity_at', 'DESC')->orderBy('id', 'DESC')
            ->limit($perPage, ($page - 1) * $perPage)->get()->getResultArray();
        $members = $this->memberProfiles($db, $rows);
        $items = array();
        foreach ($rows as $row) {
            $items[] = $this->formatActivity($row, $type, $members);
        }

        $user = $db->table('login_master')->select('unique_code, created_date')
            ->where('id', (int) $this->system_user_id)->get()->getRowArray();
        $firstYear = max(2000, min($year, (int) $today->format('Y'), (int) substr($user['created_date'], 0, 4)));
        $lastYear = max($year, (int) $today->format('Y'));
        $dateColumns = array(
            'referral' => 'r.created_date',
            'business' => 'bpt.created_date',
            'eye_to_eye' => "COALESCE(NULLIF(bet.eye_to_eye_date, '0000-00-00'), DATE(bpt.created_date))",
            'guest' => 'COALESCE(ad.visit_at, guest.visit_date)'
        );
        foreach ($dateColumns as $key => $column) {
            $dates = $this->activityQuery($db, $key, 'all')
                ->select('MIN('.$column.') as first_date, MAX('.$column.') as last_date', false)
                ->get()->getRowArray();
            if (!empty($dates['first_date'])) {
                $firstYear = max(2000, min($firstYear, (int) substr($dates['first_date'], 0, 4)));
                $lastYear = min(2100, max($lastYear, (int) substr($dates['last_date'], 0, 4)));
            }
        }
        $years = range($lastYear, $firstYear);
        $months = array();
        for ($i = 1; $i <= 12; $i++) {
            $months[] = array('value' => $i, 'label' => date('F', mktime(0, 0, 0, $i, 1, 2024)));
        }
        $total = $counts[$type][$direction];
        return $this->response(array(
            'success' => true,
            'status' => 200,
            'message' => 'Activities retrieved successfully.',
            'data' => array(
                'filters' => array('type' => $type, 'direction' => $direction, 'month' => $month, 'year' => $year),
                'tabs' => $tabs,
                'counts' => $counts,
                'month_options' => $months,
                'year_options' => $years,
                'referral_code' => $user['unique_code'] ?: null,
                'summary' => $this->businessSummary($db, $start, $end),
                'create_action' => $type === 'referral'
                    ? array('method' => 'POST', 'endpoint' => '/api/user_api/signup', 'referral_field' => 'referral_code')
                    : array('method' => 'POST', 'endpoint' => $type === 'guest'
                        ? '/api/visitor_fees_api/register' : '/api/user_api/activity'),
                'items' => $items,
                'pagination' => array(
                    'page' => $page, 'per_page' => $perPage, 'total' => $total, 'total_items' => $total,
                    'total_pages' => (int) ceil($total / $perPage),
                    'has_more' => $page * $perPage < $total
                )
            )
        ), 200);
    }

    public function business_overview_get()
    {
        $today = new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata'));
        $month = $this->number($this->input->get('month') ?? $today->format('n'), 1, 12, 'month');
        $year = $this->number($this->input->get('year') ?? $today->format('Y'), 2000, 2100, 'year');
        $perPage = $this->number($this->input->get('per_page') ?? 20, 1, 50, 'per_page');
        $pages = array();
        foreach (array('given', 'received', 'pending') as $list) {
            $parameter = $list.'_page';
            $pages[$list] = $this->number($this->input->get($parameter) ?? 1, 1, 1000000, $parameter);
        }
        $start = sprintf('%04d-%02d-01', $year, $month);
        $end = (new \DateTimeImmutable($start))->modify('+1 month')->format('Y-m-d');
        $db = Database::connect();

        // Keep counts, amounts and lists on the same view of the deals during approval.
        $db->transStart();
        $sections = array();
        $rowsByList = array();
        foreach ($pages as $list => $page) {
            $direction = $list === 'given' ? 'given' : 'received';
            $query = $this->activityQuery($db, 'business', $direction, $start, $end);
            if ($list === 'pending') {
                $query->where('bbt.member_deal', 1)->where('bbt.is_approved', 1);
            }
            $total = $query->countAllResults(false);
            $rowsByList[$list] = $this->selectActivity($query, 'business')
                ->orderBy('activity_at', 'DESC')->orderBy('id', 'DESC')
                ->limit($perPage, ($page - 1) * $perPage)->get()->getResultArray();
            $sections[$list] = array('items' => array(), 'pagination' => array(
                'page' => $page, 'per_page' => $perPage, 'total' => $total,
                'total_pages' => (int) ceil($total / $perPage), 'has_more' => $page * $perPage < $total
            ));
        }
        $members = $this->memberProfiles($db, array_merge($rowsByList['given'], $rowsByList['received'], $rowsByList['pending']));
        foreach ($rowsByList as $list => $rows) {
            foreach ($rows as $row) {
                $sections[$list]['items'][] = $this->formatActivity($row, 'business', $members);
            }
        }
        $summary = $this->businessSummary($db, $start, $end);
        if (!$db->transComplete()) return $this->error('Could not load business deals.', 500);

        $given = $sections['given']['pagination']['total'];
        $received = $sections['received']['pagination']['total'];
        return $this->response(array(
            'success' => true, 'status' => 200, 'message' => 'Business deals retrieved successfully.',
            'data' => array(
                'filters' => array('month' => $month, 'year' => $year),
                'summary' => $summary,
                'counts' => array('business' => array('given' => $given, 'received' => $received,
                    'total' => $given + $received, 'pending_received' => $sections['pending']['pagination']['total'])),
                'given' => $sections['given'], 'received' => $sections['received'], 'pending_received' => $sections['pending']
            )
        ), 200);
    }

    private function businessSummary($db, $start, $end)
    {
        $summary = ClosedBusiness::totals($db, (int) $this->system_user_id, $start, $end);
        $given = $summary['given']['volume'];
        $received = $summary['received']['volume'];
        return array('total_business_volume' => round($given + $received, 2),
            'given_business_volume' => round($given, 2), 'received_business_volume' => round($received, 2),
            'total_deals' => (int) $summary['given']['deals'] + (int) $summary['received']['deals']);
    }

    public function eye_to_eye_overview_get()
    {
        $month = $this->input->get('month');
        $year = $this->input->get('year');
        $start = $end = null;
        if ($month !== null || $year !== null) {
            if ($month === null || $year === null) return $this->error('Provide both month and year, or omit both.');
            $month = $this->number($month, 1, 12, 'month');
            $year = $this->number($year, 2000, 2100, 'year');
            $start = sprintf('%04d-%02d-01', $year, $month);
            $end = (new \DateTimeImmutable($start))->modify('+1 month')->format('Y-m-d');
        }
        $search = $this->optionalText($this->input->get('q'), 100, 'q');
        $perPage = $this->number($this->input->get('per_page') ?? 20, 1, 50, 'per_page');
        $pages = array();
        foreach (array('hosted', 'invited', 'pending') as $list) {
            $parameter = $list.'_page';
            $pages[$list] = $this->number($this->input->get($parameter) ?? 1, 1, 1000000, $parameter);
        }

        $db = Database::connect();
        $db->transStart();
        $summary = array('total' => 0, 'hosted' => 0, 'invited' => 0, 'accepted' => 0, 'pending' => 0);
        $sections = $rowsByList = array();
        foreach ($pages as $list => $page) {
            $direction = $list === 'hosted' ? 'given' : 'received';
            $query = $this->activityQuery($db, 'eye_to_eye', $direction, $start, $end);
            if ($list === 'pending') {
                $query->where('bet.member_meeting', 1)->where('bet.is_approved', 1);
            } else {
                $counts = (clone $query)->select('COUNT(*) as total, SUM(bet.is_approved = 2) as accepted, '
                    .'SUM(bet.is_approved = 1) as pending', false)->get()->getRowArray();
                $summary[$list] = (int) $counts['total'];
                $summary['total'] += (int) $counts['total'];
                $summary['accepted'] += (int) $counts['accepted'];
                $summary['pending'] += (int) $counts['pending'];
                if ($search !== null) {
                    $memberField = $list === 'hosted' ? 'bpt.to_user_id' : 'bpt.from_user_id';
                    $query->join('login_master as participant', 'participant.id = '.$memberField, 'left')
                        ->groupStart()->like(new RawSql("CONCAT_WS(' ', participant.first_name, participant.last_name)"), $search)
                        ->orLike('bet.meeting_title', $search)->orLike('bet.topic_of_discussion', $search)->groupEnd();
                }
            }
            $total = $query->countAllResults(false);
            $rowsByList[$list] = $this->selectActivity($query, 'eye_to_eye')->orderBy('activity_at', 'DESC')
                ->orderBy('bet.meeting_time', 'DESC')->orderBy('bpt.id', 'DESC')
                ->limit($perPage, ($page - 1) * $perPage)->get()->getResultArray();
            $sections[$list] = array('items' => array(), 'pagination' => array(
                'page' => $page, 'per_page' => $perPage, 'total' => $total,
                'total_pages' => (int) ceil($total / $perPage), 'has_more' => $page * $perPage < $total
            ));
        }
        $summary['pending_invitations'] = $sections['pending']['pagination']['total'];
        $members = $this->memberProfiles($db, array_merge($rowsByList['hosted'], $rowsByList['invited'], $rowsByList['pending']));
        foreach ($rowsByList as $list => $rows) {
            foreach ($rows as $row) {
                $sections[$list]['items'][] = $this->formatActivity($row, 'eye_to_eye', $members);
            }
        }
        if (!$db->transComplete()) return $this->error('Could not load Eye-to-Eye meetings.', 500);

        return $this->response(array('success' => true, 'status' => 200, 'message' => 'Eye-to-Eye meetings retrieved.',
            'data' => array('filters' => array('month' => $month, 'year' => $year, 'q' => $search),
                'summary' => $summary, 'hosted' => $sections['hosted'], 'invited' => $sections['invited'],
                'pending_invitations' => $sections['pending'])), 200);
    }

    public function detail_get()
    {
        $type = $this->input->get('type');
        if ($type !== 'referral_request') $this->validateType($type);
        $id = $this->number($this->input->get('id'), 1, PHP_INT_MAX, 'id');
        return $this->response(array(
            'success' => true, 'status' => 200, 'message' => 'Activity details fetched successfully.',
            'data' => $this->getDetail(Database::connect(), $type, $id)
        ), 200);
    }

    public function activity_post()
    {
        $data = $this->request->getPost();
        if (stripos($this->request->getHeaderLine('Content-Type'), 'application/json') !== false) {
            $data = json_decode($this->request->getBody(), true);
            if (!is_array($data) || json_last_error() !== JSON_ERROR_NONE) {
                $this->error('Provide a valid JSON object.');
            }
        }
        $type = $data['type'] ?? '';
        if ($type !== 'referral_request') $this->validateType($type);
        if ($type === 'referral' || $type === 'referral_request') {
            return $this->createReferralRequest($data);
        }
        if ($type === 'guest') {
            $this->error('Create guests with visitor_fees_api/register.');
        }
        $direction = $data['direction'] ?? 'given';
        if (!in_array($direction, array('given', 'received'), true)) {
            $this->error('direction must be given or received.');
        }
        $memberId = $this->number($data['member_id'] ?? null, 1, PHP_INT_MAX, 'member_id');
        $userId = (int) $this->system_user_id;
        if ($memberId === $userId) {
            $this->error('Select another member.');
        }
        $db = Database::connect();
        $member = $this->eligibleMembers($db)->select('id')->where('id', $memberId)->get()->getRowArray();
        if (empty($member)) {
            $this->error('Selected member is not available.');
        }
        $today = new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata'));
        $activityDate = $today;
        $amount = null;
        $memberMeeting = $type === 'eye_to_eye' && $direction === 'given';
        if ($type === 'business') {
            if ($direction !== 'given') return $this->error('Only the giver can submit a business deal.');
            $amountValue = $data['amount'] ?? '';
            if (!is_scalar($amountValue) || !preg_match('/^\d+(\.\d{1,2})?$/', (string) $amountValue)
                || (float) $amountValue <= 0 || (float) $amountValue > 9999999999.99) {
                $this->error('amount must be positive with at most two decimal places.');
            }
            $amount = (float) $amountValue;
            $transactionType = $data['transaction_type'] ?? 'new';
            if (!in_array($transactionType, array('new', 'repeat'), true)) {
                $this->error('transaction_type must be new or repeat.');
            }
            $relation = $data['relation'] ?? null;
            if ($relation !== null && (!is_string($relation) || mb_strlen(trim($relation)) > 150)) {
                $this->error('relation must be at most 150 characters.');
            }
            $detail = array(
                'member_deal' => 1,
                'deal_title' => $this->optionalText($data['title'] ?? null, 180, 'title'),
                'deal_notes' => $this->optionalText($data['notes'] ?? null, 1000, 'notes'),
                'business_transaction_type' => $transactionType === 'new' ? 1 : 2,
                'contact_type' => $this->number($data['contact_type'] ?? 1, 1, 3, 'contact_type'),
                'relation' => $relation === null ? null : trim($relation),
                'ratting' => isset($data['rating']) ? $this->number($data['rating'], 1, 5, 'rating') : null,
                'reviews' => isset($data['review']) ? $this->number($data['review'], 1, 4, 'review') : null
            );
            $table = 'business_business_transaction';
        } else {
            $date = $data['date'] ?? '';
            $time = $data['time'] ?? null;
            if (is_string($date) && preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $date)) {
                $time = $time ?? substr($date, 11);
                $date = substr($date, 0, 10);
            }
            $activityDate = is_string($date) ? \DateTimeImmutable::createFromFormat('!Y-m-d', $date, new \DateTimeZone('Asia/Kolkata')) : false;
            if (!$activityDate || $activityDate->format('Y-m-d') !== $date || (int) $activityDate->format('Y') < 2000 || (int) $activityDate->format('Y') > 2100) {
                $this->error('date must be a valid date in YYYY-MM-DD format.');
            }
            $location = $data['location'] ?? '';
            $topic = $data['topic'] ?? '';
            if (!is_string($location) || trim($location) === '' || mb_strlen($location) > 255) {
                $this->error('location is required and must be at most 255 characters.');
            }
            if (!is_string($topic) || trim($topic) === '' || mb_strlen($topic) > 5000) {
                $this->error('topic is required and must be at most 5000 characters.');
            }
            $detail = array('location' => trim($location), 'topic_of_discussion' => trim($topic), 'eye_to_eye_date' => $date);
            $detail['member_meeting'] = $memberMeeting ? 1 : 0;
            $detail['meeting_title'] = $this->optionalText($data['title'] ?? null, 180, 'title');
            $detail['meeting_time'] = $this->meetingTime($time);
            $detail['meet_url'] = $this->meetingUrl($data['meet_url'] ?? null);
            $table = 'business_eyetoeye_transaction';
        }

        $noticeId = 0;
        $db->transBegin();
        try {
            $db->table('business_payment_transaction')->insert(array(
                'from_user_id' => $direction === 'given' ? $userId : $memberId,
                'to_user_id' => $direction === 'given' ? $memberId : $userId,
                'business_type' => $type === 'business' ? 1 : 3,
                'month' => (int) $activityDate->format('n'), 'year' => (int) $activityDate->format('Y'),
                'amount' => $amount, 'status' => 1, 'is_deleted' => 0,
                'created_by' => $userId, 'created_date' => $today->format('Y-m-d H:i:s')
            ));
            $id = (int) $db->insertID();
            $detail['business_payment_id'] = $id;
            $detail['is_approved'] = 1;
            $detail['reason'] = '';
            $detail['status'] = 1;
            $detail['created_by'] = $userId;
            $detail['created_date'] = $today->format('Y-m-d');
            $db->table($table)->insert($detail);
            if (($type === 'business' || $memberMeeting) && $id > 0) {
                $notice = new MemberNotification();
                if ($memberMeeting) {
                    $noticeType = 'eye_to_eye_invited';
                    $noticeTitle = 'Eye-to-Eye invitation';
                    $message = $notice->memberName($userId).' invited you to an Eye-to-Eye meeting.';
                } else {
                    $noticeType = 'business_deal_received';
                    $noticeTitle = $transactionType === 'repeat' ? 'Repeat business deal' : 'New business deal';
                    $message = $notice->memberName($userId).' sent you a deal to review.';
                }
                $noticeId = $notice->record($db, $memberId, $noticeType, $noticeTitle, $message, $id, $userId);
                if (!$noticeId) throw new \RuntimeException('Activity notification was not saved.');
            }
            if (!$db->transStatus() || !$id || !$db->transCommit()) {
                throw new \RuntimeException('Activity transaction failed.');
            }
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Activity creation failed: '.$e->getMessage());
            $this->error('Activity could not be saved. Please try again.', 500);
        }
        if ($noticeId) $notice->push($noticeId, $memberId, $noticeType, $noticeTitle, $message, $id);

        return $this->response(array(
            'success' => true, 'status' => 201, 'message' => 'Activity saved. Pending confirmation.',
            'data' => $this->getDetail($db, $type, $id)
        ), 201);
    }

    public function respond_post()
    {
        $data = $this->postData();
        $type = $data['type'] ?? 'business';
        if ($type === 'referral') $type = 'referral_request';
        $types = array(
            'business' => array('business_business_transaction', 'member_deal', 1, 'Business deal', 'business_deal_'),
            'referral_request' => array('business_refferal_transaction', 'member_referral', 2, 'Referral request', 'referral_'),
            'eye_to_eye' => array('business_eyetoeye_transaction', 'member_meeting', 3, 'Eye-to-Eye invitation', 'eye_to_eye_')
        );
        if (!is_string($type) || !isset($types[$type])) return $this->error('type must be business, referral_request or eye_to_eye.');
        list($table, $memberColumn, $businessType, $label, $prefix) = $types[$type];
        $id = $this->number($data['id'] ?? null, 1, PHP_INT_MAX, 'id');
        $action = $data['action'] ?? '';
        if (!in_array($action, array('accept', 'reject'), true)) return $this->error('action must be accept or reject.');
        $reason = $this->optionalText($data['reason'] ?? null, 255, 'reason');
        $approval = $action === 'accept' ? 2 : 3;
        $userId = (int) $this->system_user_id;
        $db = Database::connect();
        $db->transBegin();
        try {
            $active = $type === 'eye_to_eye' ? ' AND status = 1 AND is_deleted = 0' : '';
            if ($type === 'referral_request') $active = ' AND status = 1';
            $record = $db->query('SELECT id, is_approved, responded_at FROM '.$table
                .' WHERE business_payment_id = ? AND '.$memberColumn.' = 1'.$active.' FOR UPDATE', array($id))->getRowArray();
            $payment = $record ? $db->query('SELECT from_user_id, to_user_id, amount FROM business_payment_transaction '
                .'WHERE id = ? AND business_type = ? AND status = 1 AND is_deleted = 0 FOR UPDATE',
                array($id, $businessType))->getRowArray() : null;
            if (!$payment || (int) $payment['to_user_id'] !== $userId) {
                $db->transRollback();
                return $this->error($label.' not found.', 404);
            }
            if ((int) $record['is_approved'] !== 1) {
                $db->transRollback();
                if ((int) $record['is_approved'] === $approval && $record['responded_at']) {
                    return $this->activityResponse($db, $id, $type, $label, $action);
                }
                return $this->error($label.' is no longer pending.', 409);
            }

            $now = $this->now();
            $db->table($table)->where('id', $record['id'])->update(array(
                'is_approved' => $approval, 'reason' => $action === 'reject' ? ($reason ?? '') : '',
                'responded_at' => $now, 'modified_by' => $userId, 'modified_date' => substr($now, 0, 10)
            ));
            $giverId = (int) $payment['from_user_id'];
            if ($type === 'business' && $action === 'accept') {
                $db->query('SELECT id FROM login_master WHERE id IN (?, ?) ORDER BY id FOR UPDATE', array($giverId, $userId));
                $this->Common_function_model->add_business_given_received_point($giverId, $userId, $id, $payment['amount'], $userId);
                $this->Common_function_model->user_n_parent_user_points($giverId);
                $this->Common_function_model->user_n_parent_user_points($userId);
            }
            $notice = new MemberNotification();
            $decision = $action === 'accept' ? 'accepted' : 'rejected';
            $kind = $prefix.$decision;
            $title = $label.' '.$decision;
            $itemName = strtolower($label);
            $giverMessage = $notice->memberName($userId).' '.$decision.' your '.$itemName.'.';
            $recipientMessage = 'You '.$decision.' the '.$itemName.' from '
                .$notice->memberName($giverId).'.';
            $giverNotice = $notice->record($db, $giverId, $kind, $title, $giverMessage, $id, $userId);
            $recipientNotice = $notice->record($db, $userId, $kind, $title, $recipientMessage, $id, $userId);
            if (!$giverNotice || !$recipientNotice || !$db->transStatus() || !$db->transCommit()) {
                throw new \RuntimeException('Activity response transaction failed.');
            }
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Could not respond to activity: '.$e->getMessage());
            return $this->error('The response could not be saved. Please try again.', 500);
        }
        $notice->push($giverNotice, $giverId, $kind, $title, $giverMessage, $id);
        $notice->push($recipientNotice, $userId, $kind, $title, $recipientMessage, $id);
        return $this->activityResponse($db, $id, $type, $label, $action);
    }

    private function activityResponse($db, $id, $type, $label, $action)
    {
        return $this->response(array('success' => true, 'status' => 200,
            'message' => $label.($action === 'accept' ? ' accepted.' : ' rejected.'),
            'data' => $this->getDetail($db, $type, $id)), 200);
    }

    public function update_post()
    {
        $data = $this->postData();
        $type = $data['type'] ?? '';
        $this->validateType($type);
        if ($type === 'referral') $this->error('Signup referrals cannot be edited here.');
        $id = $this->number($data['id'] ?? null, 1, PHP_INT_MAX, 'id');
        $db = Database::connect();
        $row = $this->ownedRecord($db, $type, $id);
        if (!$row) $this->error('Activity record not found.', 404);
        if ($type === 'guest') {
            if ($row['host_registration_id']) $this->error('Submitted guest requests are reviewed in Visitors.', 409);
            $this->updateGuest($db, $row, $data);
        } else {
            if ((int) $row['is_approved'] !== 1) {
                $this->error('Only pending slips can be edited.', 409);
            }
            $this->updateSlip($db, $type, $row, $data);
        }
        return $this->response(array('success' => true, 'status' => 200,
            'message' => 'Activity record updated successfully.',
            'data' => $this->getDetail($db, $type, $id)), 200);
    }

    public function delete_post()
    {
        $data = $this->postData();
        $type = $data['type'] ?? '';
        $this->validateType($type);
        if ($type === 'referral') $this->error('Signup referrals cannot be deleted here.');
        $id = $this->number($data['id'] ?? null, 1, PHP_INT_MAX, 'id');
        $db = Database::connect();
        $row = $this->ownedRecord($db, $type, $id);
        if (!$row) $this->error('Activity record not found.', 404);
        $now = $this->now();
        if ($type === 'business' && (int) $row['member_deal'] === 1) {
            return $this->error('Use activity_cancel to withdraw a pending deal.', 409);
        }
        if ($type === 'eye_to_eye' && (int) $row['member_meeting'] === 1) {
            return $this->error('Use activity_cancel to withdraw a pending invitation.', 409);
        }
        if ($type === 'guest') {
            if ($row['host_registration_id']) $this->error('Submitted guest requests are reviewed in Visitors.', 409);
            if ($row['fee_status'] === 'paid') $this->error('A paid guest record cannot be deleted.', 409);
            $db->table('login_master')->where('id', $id)->update(array('is_deleted' => 1,
                'modified_by' => (int) $this->system_user_id, 'modified_at' => $now));
        } else {
            if ((int) $row['is_approved'] === 2) $this->error('A confirmed slip cannot be deleted.', 409);
            $db->transBegin();
            $db->table('business_payment_transaction')->where('id', $id)->update(array(
                'is_deleted' => 1, 'deleted_by' => (int) $this->system_user_id, 'deleted_at' => $now));
            if ($type === 'eye_to_eye') {
                $db->table('business_eyetoeye_transaction')->where('business_payment_id', $id)
                    ->update(array('is_deleted' => 1, 'deleted_by' => (int) $this->system_user_id,
                        'deleted_at' => $now));
            }
            if (!$db->transStatus()) {
                $db->transRollback();
                $this->error('Activity could not be deleted.', 500);
            }
            $db->transCommit();
        }
        return $this->response(array('success' => true, 'status' => 200,
            'message' => 'Activity record deleted successfully.', 'data' => array('id' => $id, 'type' => $type)), 200);
    }

    public function cancel_post()
    {
        $data = $this->postData();
        $type = $data['type'] ?? '';
        if (!in_array($type, array('eye_to_eye', 'business'), true)) {
            $this->error('type must be eye_to_eye or business.');
        }
        $id = $this->number($data['id'] ?? null, 1, PHP_INT_MAX, 'id');
        $db = Database::connect();
        $row = $this->ownedRecord($db, $type, $id);
        if (!$row) $this->error('Activity record not found.', 404);
        if ((int) $row['is_approved'] !== 1) $this->error('Only pending slips can be cancelled.', 409);
        $isMeeting = $type === 'eye_to_eye';
        $table = $isMeeting ? 'business_eyetoeye_transaction' : 'business_business_transaction';
        $isMemberRequest = (int) $row[$isMeeting ? 'member_meeting' : 'member_deal'] === 1;
        $userId = (int) $this->system_user_id;
        $noticeId = 0;
        $db->transBegin();
        try {
            $db->table($table)->where('id', $row['detail_id'])->where('is_approved', 1)
                ->update(array('is_approved' => 3, 'modified_by' => $userId,
                    'modified_date' => substr($this->now(), 0, 10)));
            if (!$db->transStatus()) throw new \RuntimeException('Activity cancellation failed.');
            if ($db->affectedRows() !== 1) {
                $db->transRollback();
                return $this->error('Slip was already changed.', 409);
            }
            if ($isMemberRequest) {
                $notice = new MemberNotification();
                $recipientId = (int) $row['to_user_id'];
                $kind = $isMeeting ? 'eye_to_eye_cancelled' : 'business_deal_cancelled';
                $title = $isMeeting ? 'Eye-to-Eye invitation withdrawn' : 'Business deal withdrawn';
                $message = $notice->memberName($userId).($isMeeting ? ' withdrew their meeting invitation.' : ' withdrew their deal.');
                $noticeId = $notice->record($db, $recipientId, $kind, $title, $message, $id, $userId);
                if (!$noticeId) throw new \RuntimeException('Activity cancellation notification was not saved.');
            }
            if (!$db->transStatus() || !$db->transCommit()) {
                throw new \RuntimeException('Activity cancellation transaction failed.');
            }
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Could not cancel activity: '.$e->getMessage());
            return $this->error('The slip could not be cancelled. Please try again.', 500);
        }
        if ($noticeId) $notice->push($noticeId, $recipientId, $kind, $title, $message, $id);
        return $this->response(array('success' => true, 'status' => 200,
            'message' => 'Activity slip cancelled.', 'data' => $this->getDetail($db, $type, $id)), 200);
    }

    public function download_get()
    {
        $type = $this->input->get('type');
        if (!in_array($type, array('eye_to_eye', 'business', 'guest'), true)) {
            $this->error('type must be eye_to_eye, business, or guest.');
        }
        $id = $this->number($this->input->get('id'), 1, PHP_INT_MAX, 'id');
        $item = $this->getDetail(Database::connect(), $type, $id);
        $member = $item['member']['name'] ?? 'Unknown member';
        $lines = array($item['title'], 'Record ID: '.$id, 'Status: '.$item['status_label'],
            'Direction: '.ucfirst($item['direction']), 'Member: '.$member,
            'Activity date: '.$item['activity_at']);
        if ($type === 'business') {
            $lines[] = 'Amount: INR '.number_format((float) $item['amount'], 2);
            $lines[] = 'Transaction: '.ucfirst($item['transaction_type']);
            $lines[] = 'Relationship: '.($item['relation'] ?: '-');
        } elseif ($type === 'eye_to_eye') {
            $lines[] = 'Location: '.$item['location'];
            $lines[] = 'Topic: '.$item['topic'];
        } elseif ($type === 'guest') {
            $lines[] = 'Email: '.$item['email'];
            $lines[] = 'Mobile: '.$item['mobile'];
            $lines[] = 'Company: '.$item['company'];
        }
        $pdf = $this->simplePdf($lines);
        return $this->response->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="activity-'.$type.'-'.$id.'.pdf"')
            ->setHeader('Cache-Control', 'private, no-store')->setBody($pdf);
    }

    private function postData()
    {
        if (stripos($this->request->getHeaderLine('Content-Type'), 'application/json') !== false) {
            $data = json_decode($this->request->getBody(), true);
            if (!is_array($data) || json_last_error() !== JSON_ERROR_NONE) $this->error('Provide a valid JSON object.');
            return $data;
        }
        return $this->request->getPost();
    }

    private function ownedRecord($db, $type, $id)
    {
        $userId = (int) $this->system_user_id;
        if ($type === 'guest') {
            return $db->table('login_master as guest')->select('guest.*, ad.id as admission_id, ad.fee_status, ad.visit_at, ad.host_registration_id')
                ->join('visitor_admissions as ad', 'ad.visitor_id = guest.id', 'left')
                ->where('guest.id', $id)->where('guest.role_type', 8)
                ->where('guest.created_by', $userId)->where('guest.is_deleted', 0)->get()->getRowArray();
        }
        $table = $type === 'business' ? 'business_business_transaction' : 'business_eyetoeye_transaction';
        $memberColumn = $type === 'business' ? ', detail.member_deal' : ', detail.member_meeting';
        return $db->table('business_payment_transaction as bpt')
            ->select('bpt.*, detail.id as detail_id, detail.is_approved, detail.business_payment_id'.$memberColumn)
            ->join($table.' as detail', 'detail.business_payment_id = bpt.id')
            ->where('bpt.id', $id)->where('bpt.created_by', $userId)
            ->where('bpt.business_type', $type === 'business' ? 1 : 3)
            ->where('bpt.status', 1)->where('bpt.is_deleted', 0)->get()->getRowArray();
    }

    private function now()
    {
        return (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata')))->format('Y-m-d H:i:s');
    }

    private function updateSlip($db, $type, $row, $data)
    {
        $userId = (int) $this->system_user_id;
        $given = (int) $row['from_user_id'] === $userId;
        $direction = $data['direction'] ?? ($given ? 'given' : 'received');
        if (!in_array($direction, array('given', 'received'), true)) $this->error('direction must be given or received.');
        $memberId = isset($data['member_id'])
            ? $this->number($data['member_id'], 1, PHP_INT_MAX, 'member_id')
            : (int) ($given ? $row['to_user_id'] : $row['from_user_id']);
        if ($type === 'business' && (int) $row['member_deal'] === 1
            && ($direction !== 'given' || $memberId !== (int) $row['to_user_id'])) {
            $this->error('The recipient cannot be changed. Cancel the deal and send a new one.', 409);
        }
        if ($type === 'eye_to_eye' && (int) $row['member_meeting'] === 1
            && ($direction !== 'given' || $memberId !== (int) $row['to_user_id'])) {
            $this->error('The invitee cannot be changed. Cancel the meeting and send a new invitation.', 409);
        }
        if ($memberId === $userId || !$this->eligibleMembers($db)->where('id', $memberId)->countAllResults()) {
            $this->error('Selected member is not available.');
        }
        $parent = array('from_user_id' => $direction === 'given' ? $userId : $memberId,
            'to_user_id' => $direction === 'given' ? $memberId : $userId,
            'modified_by' => $userId, 'modified_date' => $this->now());
        $detail = array('modified_by' => $userId, 'modified_date' => substr($this->now(), 0, 10));
        $table = $type === 'business' ? 'business_business_transaction' : 'business_eyetoeye_transaction';
        if ($type === 'business') {
            $current = $db->table($table)->where('id', $row['detail_id'])->get()->getRowArray();
            $amount = $data['amount'] ?? $row['amount'];
            if (!is_scalar($amount) || !preg_match('/^\d+(\.\d{1,2})?$/', (string) $amount)
                || (float) $amount <= 0 || (float) $amount > 9999999999.99) {
                $this->error('amount must be positive with at most two decimal places.');
            }
            $transaction = $data['transaction_type'] ?? ((int) $current['business_transaction_type'] === 2 ? 'repeat' : 'new');
            if (!in_array($transaction, array('new', 'repeat'), true)) $this->error('transaction_type must be new or repeat.');
            $relation = $data['relation'] ?? $current['relation'];
            if ($relation !== null && (!is_string($relation) || mb_strlen(trim($relation)) > 150)) {
                $this->error('relation must be at most 150 characters.');
            }
            $parent['amount'] = (float) $amount;
            $detail['business_transaction_type'] = $transaction === 'repeat' ? 2 : 1;
            $detail['relation'] = $relation === null ? null : trim($relation);
            $detail['contact_type'] = $this->number($data['contact_type'] ?? $current['contact_type'] ?? 1, 1, 3, 'contact_type');
            $detail['ratting'] = isset($data['rating']) ? $this->number($data['rating'], 1, 5, 'rating') : $current['ratting'];
            $detail['reviews'] = isset($data['review']) ? $this->number($data['review'], 1, 4, 'review') : $current['reviews'];
            if ((int) $row['member_deal'] === 1) {
                if (array_key_exists('title', $data)) $detail['deal_title'] = $this->optionalText($data['title'], 180, 'title');
                if (array_key_exists('notes', $data)) $detail['deal_notes'] = $this->optionalText($data['notes'], 1000, 'notes');
            }
        } else {
            $current = $db->table($table)->where('id', $row['detail_id'])->get()->getRowArray();
            $date = $data['date'] ?? $current['eye_to_eye_date'];
            if (is_string($date) && preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $date)) $date = substr($date, 0, 10);
            $valid = is_string($date) ? \DateTimeImmutable::createFromFormat('!Y-m-d', $date) : false;
            if (!$valid || $valid->format('Y-m-d') !== $date
                || (int) $valid->format('Y') < 2000 || (int) $valid->format('Y') > 2100) {
                $this->error('date must be a valid YYYY-MM-DD date from 2000 to 2100.');
            }
            $location = $data['location'] ?? $current['location'];
            $topic = $data['topic'] ?? $current['topic_of_discussion'];
            if (!is_string($location) || trim($location) === '' || mb_strlen($location) > 255
                || !is_string($topic) || trim($topic) === '' || mb_strlen($topic) > 5000) {
                $this->error('Provide location (up to 255) and topic (up to 5000).');
            }
            $parent['month'] = (int) $valid->format('n');
            $parent['year'] = (int) $valid->format('Y');
            $detail['eye_to_eye_date'] = $date;
            $detail['location'] = trim($location);
            $detail['topic_of_discussion'] = trim($topic);
            if (array_key_exists('title', $data)) $detail['meeting_title'] = $this->optionalText($data['title'], 180, 'title');
            if (array_key_exists('time', $data)) $detail['meeting_time'] = $this->meetingTime($data['time']);
            if (array_key_exists('meet_url', $data)) $detail['meet_url'] = $this->meetingUrl($data['meet_url']);
        }
        $db->transBegin();
        $currentApproval = $db->query('SELECT is_approved FROM '.$table.' WHERE id = ? FOR UPDATE',
            array($row['detail_id']))->getRow('is_approved');
        if ((int) $currentApproval !== 1) {
            $db->transRollback();
            $this->error('Only pending slips can be edited.', 409);
        }
        $db->table('business_payment_transaction')->where('id', $row['id'])->update($parent);
        $db->table($table)->where('id', $row['detail_id'])->where('is_approved', 1)->update($detail);
        if (!$db->transStatus()) {
            $db->transRollback();
            $this->error('Activity could not be updated.', 500);
        }
        $db->transCommit();
    }

    private function updateGuest($db, $row, $data)
    {
        if ($row['fee_status'] === 'paid') $this->error('A paid guest record cannot be edited.', 409);
        if (isset($data['invited_by_member_id']) && (int) $data['invited_by_member_id'] !== (int) $this->system_user_id) {
            $this->error('invited_by_member_id must match your account.');
        }
        $first = trim((string) ($data['first_name'] ?? $row['first_name']));
        $last = trim((string) ($data['last_name'] ?? $row['last_name']));
        $email = strtolower(trim((string) ($data['email'] ?? $row['email'])));
        $mobile = trim((string) ($data['mobile'] ?? $row['mobile_primary']));
        $company = trim((string) ($data['company'] ?? $data['company_name'] ?? $row['profession']));
        $notes = trim((string) ($data['notes_profession'] ?? $row['speciality']));
        $visit = $data['visit_date'] ?? ($row['visit_date'] ?: substr((string) $row['visit_at'], 0, 10));
        if (isset($data['event_title']) && (!is_string($data['event_title']) || mb_strlen($data['event_title']) > 180)) {
            $this->error('event_title must be at most 180 characters.');
        }
        $valid = is_string($visit) ? \DateTimeImmutable::createFromFormat('!Y-m-d', $visit) : false;
        if ($first === '' || mb_strlen($first) > 100 || $last === '' || mb_strlen($last) > 100
            || ($email !== '' && (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100))
            || !preg_match('/^[0-9]{10,20}$/', $mobile) || mb_strlen($company) > 150
            || mb_strlen($notes) > 150 || !$valid || $valid->format('Y-m-d') !== $visit) {
            $this->error('Provide valid guest name, email, mobile, company, notes and visit_date (YYYY-MM-DD).');
        }
        if ($email !== '' && $db->table('login_master')->where('email', $email)->where('id !=', $row['id'])
            ->where('is_deleted', 0)->countAllResults()) $this->error('This email is already registered.', 409);
        $db->transBegin();
        $db->table('login_master')->where('id', $row['id'])->update(array(
            'first_name' => $first, 'last_name' => $last, 'email' => $email,
            'mobile_primary' => $mobile, 'profession' => $company, 'speciality' => $notes,
            'visit_date' => $visit, 'modified_by' => (int) $this->system_user_id,
            'modified_at' => $this->now()));
        $visitAt = isset($data['visit_date']) ? $visit.' 00:00:00' : ($row['visit_at'] ?: $visit.' 00:00:00');
        $admission = array('visit_at' => $visitAt, 'updated_at' => $this->now(),
            'updated_by' => (int) $this->system_user_id);
        if (isset($data['event_title'])) {
            $admission['event_title'] = trim($data['event_title']);
        }
        if ($row['admission_id']) {
            $db->table('visitor_admissions')->where('id', $row['admission_id'])->update($admission);
        } else {
            $admission['visitor_id'] = (int) $row['id'];
            $admission['admission_status'] = 'registered';
            $admission['created_at'] = $this->now();
            $db->table('visitor_admissions')->insert($admission);
        }
        if (!$db->transStatus()) {
            $db->transRollback();
            $this->error('Guest could not be updated.', 500);
        }
        $db->transCommit();
    }

    private function simplePdf($lines)
    {
        $content = "BT\n/F1 12 Tf\n";
        $y = 770;
        foreach ($lines as $line) {
            $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', (string) $line);
            $ascii = preg_replace('/[^\x20-\x7E]/', ' ', $ascii === false ? '' : $ascii);
            $ascii = substr($ascii, 0, 95);
            $ascii = str_replace(array('\\', '(', ')'), array('\\\\', '\\(', '\\)'), $ascii);
            $content .= "1 0 0 1 50 ".$y." Tm (".$ascii.") Tj\n";
            $y -= 26;
        }
        $content .= "ET\n";
        $objects = array(
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
            '<< /Length '.strlen($content).' >>' . "\nstream\n".$content."endstream"
        );
        $pdf = "%PDF-1.4\n";
        $offsets = array(0);
        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($index + 1)." 0 obj\n".$object."\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 6\n0000000000 65535 f \n";
        foreach (array_slice($offsets, 1) as $offset) $pdf .= sprintf('%010d 00000 n ', $offset)."\n";
        $pdf .= "trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n".$xref."\n%%EOF";
        return $pdf;
    }

    private function activityQuery($db, $type, $direction, $start = null, $end = null)
    {
        $userId = (int) $this->system_user_id;
        if ($type === 'referral') {
            $query = $db->table('login_master as r')
                ->join('login_master as p', 'p.id = r.parent_user')
                ->where('r.is_deleted', 0)->where('p.is_deleted', 0)
                ->whereNotIn('r.role_type', array(1, 2, 8));
            if ($direction === 'given') {
                $query->where('r.parent_user', $userId);
            } elseif ($direction === 'received') {
                $query->where('r.id', $userId);
            } else {
                $query->groupStart()->where('r.parent_user', $userId)->orWhere('r.id', $userId)->groupEnd();
            }
            $dateColumn = 'r.created_date';
        } elseif ($type === 'guest') {
            $query = $db->table('login_master as guest')
                ->join('visitor_admissions as ad', 'ad.visitor_id = guest.id', 'left')
                ->where('guest.role_type', 8)->where('guest.created_by', $userId)
                ->where('guest.is_deleted', 0)->where('guest.status', 1);
            if ($direction === 'received') $query->where('guest.id', 0);
            $dateColumn = 'COALESCE(ad.visit_at, guest.visit_date)';
        } elseif ($type === 'business') {
            return ClosedBusiness::query($db, $userId, $direction, $start, $end);
        } else {
            $query = $db->table('business_payment_transaction as bpt')
                ->where('bpt.status', 1)->where('bpt.is_deleted', 0)
                ->join('business_eyetoeye_transaction as bet', 'bet.business_payment_id = bpt.id')
                ->where('bpt.business_type', 3)->where('bet.status', 1)->where('bet.is_deleted', 0);
            $dateColumn = "COALESCE(NULLIF(bet.eye_to_eye_date, '0000-00-00'), DATE(bpt.created_date))";
            if ($direction === 'given') {
                $query->where('bpt.from_user_id', $userId);
            } elseif ($direction === 'received') {
                $query->where('bpt.to_user_id', $userId);
            } else {
                $query->groupStart()->where('bpt.from_user_id', $userId)->orWhere('bpt.to_user_id', $userId)->groupEnd();
            }
        }
        if ($start !== null) {
            $query->where($dateColumn.' >= '.$db->escape($start), null, false)
                ->where($dateColumn.' < '.$db->escape($end), null, false);
        }
        return $query;
    }

    private function selectActivity($query, $type)
    {
        if ($type === 'referral') {
            return $query->select('r.id, r.parent_user as from_user_id, r.id as to_user_id, r.created_date as activity_at, r.created_date, r.join_date, r.status as member_status, r.type_of_user as plan_id, r.expire_date');
        }
        if ($type === 'guest') {
            return $query->select('guest.id, guest.created_by as from_user_id, guest.id as to_user_id, '
                .'COALESCE(ad.visit_at, guest.visit_date) as activity_at, guest.created_date, '
                .'guest.first_name, guest.last_name, guest.email, guest.mobile_primary, '
                .'guest.profession as company_name, guest.speciality as notes_profession, '
                .'ad.admission_status, ad.fee_status, ad.fee_amount, ad.event_title, ad.request_status');
        }
        $query->select('bpt.id, bpt.from_user_id, bpt.to_user_id, bpt.created_date, bpt.amount');
        if ($type === 'business') {
            return $query->select('bpt.created_date as activity_at, bbt.is_approved, bbt.reason, bbt.business_transaction_type, bbt.contact_type, bbt.ratting, bbt.reviews, bbt.relation, bbt.member_deal, bbt.deal_title, bbt.deal_notes, bbt.responded_at');
        }
        return $query->select("COALESCE(NULLIF(bet.eye_to_eye_date, '0000-00-00'), DATE(bpt.created_date)) as activity_at", false)
            ->select('bet.is_approved, bet.reason, bet.location, bet.eye_to_eye_date, bet.topic_of_discussion, bet.member_meeting, bet.meeting_title, bet.meeting_time, bet.meet_url, bet.responded_at');
    }

    private function getDetail($db, $type, $id)
    {
        if ($type === 'referral_request') {
            $row = $this->referralRequestQuery($db)->where('bpt.id', $id)->get()->getRowArray();
            if (!$row) return $this->error('Referral request not found.', 404);
            $this->response->setHeader('Cache-Control', 'private, no-store');
            return $this->formatReferralRequest($row, $this->memberProfiles($db, array($row)));
        }
        $query = $this->activityQuery($db, $type, 'all');
        $query->where($type === 'referral' ? 'r.id' : ($type === 'guest' ? 'guest.id' : 'bpt.id'), $id);
        $rows = $this->selectActivity($query, $type)->limit(1)->get()->getResultArray();
        if (empty($rows)) {
            $this->error('Activity not found.', 404);
        }
        return $this->formatActivity($rows[0], $type, $this->memberProfiles($db, $rows), true);
    }

    private function createReferralRequest($data)
    {
        $userId = (int) $this->system_user_id;
        $recipient = $this->number($data['member_id'] ?? null, 1, PHP_INT_MAX, 'member_id');
        if (($data['direction'] ?? 'given') !== 'given') return $this->error('Only the sender can submit a referral.');
        $db = Database::connect();
        try {
            $contact = BusinessReferral::contactFields($db, $data, $recipient);
            $id = BusinessReferral::create($db, $userId, $recipient, $userId, $contact);
        } catch (\InvalidArgumentException $error) {
            return $this->error($error->getMessage());
        } catch (\Throwable $error) {
            log_message('error', 'Could not save referral request: '.$error->getMessage());
            return $this->error('Referral could not be saved.', 500);
        }
        return $this->response(array('success' => true, 'status' => 201, 'message' => 'Referral request sent.',
            'data' => $this->getDetail($db, 'referral_request', $id)), 201);
    }

    private function referralRequestQuery($db)
    {
        return BusinessReferral::forMember($db, (int) $this->system_user_id);
    }

    public function referral_overview_get()
    {
        $direction = $this->input->get('direction') ?? 'given';
        if (!in_array($direction, array('given', 'received'), true)) return $this->error('direction must be given or received.');
        $status = $this->input->get('status') ?? 'all';
        $approval = array_search($status, BusinessReferral::STATUSES, true);
        if ($status !== 'all' && $approval === false) return $this->error('Use status=all, accepted, pending or rejected.');
        $search = $this->optionalText($this->input->get('q'), 100, 'q') ?? '';
        $page = $this->number($this->input->get('page') ?? 1, 1, 1000000, 'page');
        $pendingPage = $this->number($this->input->get('pending_page') ?? 1, 1, 1000000, 'pending_page');
        $perPage = $this->number($this->input->get('per_page') ?? 20, 1, 50, 'per_page');
        $range = $this->monthRange(false);
        $db = Database::connect();
        $given = $this->referralPeriodQuery($db, 'given', $range);
        $received = $this->referralPeriodQuery($db, 'received', $range);
        $history = BusinessReferral::search(clone ($direction === 'given' ? $given : $received), $search);
        $givenCount = (clone $given)->countAllResults();
        $receivedCount = (clone $received)->countAllResults();
        $tabs = array();
        $counts = (clone $history)->select('brt.is_approved, COUNT(*) AS total', false)
            ->groupBy('brt.is_approved')->get()->getResultArray();
        $counts = array_map('intval', array_column($counts, 'total', 'is_approved'));
        $tabs[] = array('key' => 'all', 'label' => 'All', 'count' => array_sum($counts));
        foreach (array(2, 1, 3) as $key) {
            $name = BusinessReferral::STATUSES[$key];
            $tabs[] = array('key' => $name, 'label' => ucfirst($name), 'count' => $counts[$key] ?? 0);
        }
        if ($approval !== false) $history->where('brt.is_approved', $approval);
        return $this->screenResponse('Referrals fetched.', array(
            'filters' => array('month' => $range['month'], 'year' => $range['year'], 'direction' => $direction,
                'status' => $status, 'q' => $search),
            'counts' => array('given' => $givenCount, 'received' => $receivedCount, 'total' => $givenCount + $receivedCount),
            'tabs' => $tabs,
            'pending_given' => $this->referralPage($db, $given->where('brt.is_approved', 1), $pendingPage, $perPage),
            'pending_received' => $this->referralPage($db, $received->where('brt.is_approved', 1), $pendingPage, $perPage),
            'history' => $this->referralPage($db, $history, $page, $perPage)
        ));
    }

    public function overview_get()
    {
        $range = $this->monthRange(true);
        $section = $this->input->get('section') ?? 'all';
        if (!in_array($section, array('all', 'close_business', 'referrals', 'guest'), true)) {
            return $this->error('Use section=all, close_business, referrals or guest.');
        }
        $db = Database::connect();
        $data = array('filters' => array('month' => $range['month'], 'year' => $range['year'], 'section' => $section,
            'start_date' => $range['start'], 'end_date' => date('Y-m-d', strtotime($range['end'].' -1 day'))));
        if ($section === 'all' || $section === 'close_business') $data['close_business'] = $this->closeBusinessCard($db, $range);
        if ($section === 'all' || $section === 'referrals') $data['referrals'] = $this->referralsCard($db, $range);
        if ($section === 'all' || $section === 'guest') $data['guest'] = $this->guestCard($db, $range);
        return $this->screenResponse('Activity overview fetched.', $data);
    }

    private function monthRange($defaultCurrent)
    {
        $month = $this->input->get('month');
        $year = $this->input->get('year');
        if (($month === null) !== ($year === null)) $this->error('Provide both month and year, or omit both.');
        if ($month === null && !$defaultCurrent) return array('month' => null, 'year' => null, 'start' => null, 'end' => null);
        $today = new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata'));
        $month = $this->number($month ?? $today->format('n'), 1, 12, 'month');
        $year = $this->number($year ?? $today->format('Y'), 2000, 2100, 'year');
        $start = sprintf('%04d-%02d-01', $year, $month);
        return array('month' => $month, 'year' => $year, 'start' => $start,
            'end' => (new \DateTimeImmutable($start))->modify('+1 month')->format('Y-m-d'));
    }

    private function closeBusinessCard($db, $range)
    {
        $userId = (int) $this->system_user_id;
        $weeks = array();
        $firstDay = new \DateTimeImmutable($range['start'], new \DateTimeZone('Asia/Kolkata'));
        $weekdayOffset = (int) $firstDay->format('w'); // Sunday is the first day of a calendar week.
        $daysInMonth = (int) $firstDay->format('t');
        $weekCount = (int) ceil(($weekdayOffset + $daysInMonth) / 7);
        for ($week = 1; $week <= $weekCount; $week++) {
            $startDay = max(1, ($week - 1) * 7 - $weekdayOffset + 1);
            $endDay = min($daysInMonth, $week * 7 - $weekdayOffset);
            $weeks[$week] = array(
                'label' => 'W'.$week,
                'start_date' => $firstDay->setDate($range['year'], $range['month'], $startDay)->format('Y-m-d'),
                'end_date' => $firstDay->setDate($range['year'], $range['month'], $endDay)->format('Y-m-d'),
                'given' => 0, 'received' => 0
            );
        }
        $totals = array();
        $meetings = array();
        foreach (array('given', 'received') as $direction) {
            $weekly = ClosedBusiness::query($db, $userId, $direction, $range['start'], $range['end'])
                ->where('bbt.is_approved', 2)
                ->select('FLOOR((DAY(bpt.created_date) + '.$weekdayOffset.' - 1) / 7) + 1 AS week_index, '
                    .'SUM(bpt.amount) AS volume, COUNT(*) AS deals', false)
                ->groupBy('week_index')->get()->getResultArray();
            $volume = 0;
            $count = 0;
            foreach ($weekly as $row) {
                $amount = round((float) $row['volume'], 2);
                $weeks[(int) $row['week_index']][$direction] = $amount;
                $volume += $amount;
                $count += (int) $row['deals'];
            }
            $totals[$direction] = array('volume' => round($volume, 2), 'deals' => $count);
            $meetings[$direction] = $this->activityQuery($db, 'eye_to_eye', $direction, $range['start'], $range['end'])
                ->select('COUNT(*) AS total, SUM(bet.is_approved = 2) AS accepted', false)->get()->getRowArray();
        }
        $recent = array();
        foreach (array('business', 'eye_to_eye') as $type) {
            $query = $this->activityQuery($db, $type, 'all', $range['start'], $range['end']);
            $rows = $this->selectActivity($query, $type)->orderBy('activity_at', 'DESC')
                ->orderBy('bpt.id', 'DESC')->limit(5)->get()->getResultArray();
            $members = $this->memberProfiles($db, $rows);
            foreach ($rows as $row) $recent[] = $this->formatActivity($row, $type, $members);
        }
        usort($recent, static fn ($left, $right) => strcmp($right['activity_at'], $left['activity_at'])
            ?: $right['id'] <=> $left['id']);
        return $totals + array('currency' => 'INR', 'total_volume' => round($totals['given']['volume'] + $totals['received']['volume'], 2),
            'total_deals' => $totals['given']['deals'] + $totals['received']['deals'], 'weekly' => array_values($weeks),
            'recent' => array_slice($recent, 0, 5),
            'eye_to_eye' => array('hosted' => (int) $meetings['given']['total'], 'invited' => (int) $meetings['received']['total'],
                'accepted' => (int) $meetings['given']['accepted'] + (int) $meetings['received']['accepted']),
            'deals_endpoint' => '/api/user_api/activity_business?month='.$range['month'].'&year='.$range['year'],
            'meetings_endpoint' => '/api/user_api/activity_eye_to_eye?month='.$range['month'].'&year='.$range['year']);
    }

    private function referralsCard($db, $range)
    {
        $data = array('total' => 0);
        foreach (array('given', 'received') as $direction) {
            $list = $this->referralPage($db, $this->referralPeriodQuery($db, $direction, $range), 1, 3);
            $recent = array();
            foreach ($list['items'] as $item) {
                $recent[] = array('id' => $item['id'], 'name' => $item['name'], 'status' => $item['status'],
                    'member' => $item['member'], 'detail_endpoint' => $item['detail_endpoint']);
            }
            $total = $list['pagination']['total'];
            $data[$direction] = array('total' => $total, 'recent' => $recent);
            $data['total'] += $total;
        }
        return $data + array('endpoint' => '/api/user_api/activity_referrals?month='.$range['month'].'&year='.$range['year']);
    }

    private function guestCard($db, $range)
    {
        $today = new \DateTimeImmutable('today', new \DateTimeZone('Asia/Kolkata'));
        $weekStart = $today->modify('-'.(int) $today->format('w').' days');
        $weekEnd = $weekStart->modify('+7 days');
        $weekFrom = $db->escape($weekStart->format('Y-m-d'));
        $weekUntil = $db->escape($weekEnd->format('Y-m-d'));
        $monthFrom = $db->escape($range['start']);
        $monthUntil = $db->escape($range['end']);

        $guests = GuestRequests::visitors($db, (int) $this->system_user_id);
        $counts = (clone $guests)->select('COUNT(*) AS total, '
            .'COUNT(CASE WHEN v.created_date >= '.$monthFrom.' AND v.created_date < '.$monthUntil.' THEN 1 END) AS this_month, '
            .'COUNT(CASE WHEN v.created_date >= '.$weekFrom.' AND v.created_date < '.$weekUntil.' THEN 1 END) AS this_week, '
            ."COUNT(CASE WHEN a.admission_status = 'admitted' THEN 1 END) AS attended", false)->get()->getRowArray();
        $rows = $guests->select('v.id, v.first_name, v.last_name, v.profession, v.created_date, v.visit_date, a.visit_at')
            ->select(GuestRequests::statusSql().' AS request_status', false)
            ->orderBy('v.created_date', 'DESC')->orderBy('v.id', 'DESC')->limit(3)->get()->getResultArray();

        $recent = array();
        foreach ($rows as $row) {
            $firstName = trim((string) $row['first_name']);
            $lastName = trim((string) $row['last_name']);
            $recent[] = array('id' => (int) $row['id'], 'name' => trim($firstName.' '.$lastName),
                'initials' => mb_strtoupper(mb_substr($firstName, 0, 1).mb_substr($lastName, 0, 1)),
                'company' => $row['profession'], 'status' => $row['request_status'], 'created_at' => $row['created_date'],
                'visit_at' => $row['visit_at'] ?: $row['visit_date'],
                'detail_endpoint' => '/api/guest_requests_api/detail?id='.$row['id']);
        }

        return array('total' => (int) $counts['total'], 'this_week' => (int) $counts['this_week'],
            'this_month' => (int) $counts['this_month'], 'attended' => (int) $counts['attended'],
            'recent' => $recent, 'endpoint' => '/api/guest_requests_api/overview');
    }

    private function referralPeriodQuery($db, $direction, $range)
    {
        $query = BusinessReferral::forMember($db, (int) $this->system_user_id, $direction);
        if ($range['start'] !== null) $query->where('bpt.created_date >=', $range['start'])->where('bpt.created_date <', $range['end']);
        return $query;
    }

    private function referralPage($db, $query, $page, $perPage)
    {
        $total = (clone $query)->countAllResults();
        $rows = $query->orderBy('bpt.created_date', 'DESC')->orderBy('bpt.id', 'DESC')
            ->limit($perPage, ($page - 1) * $perPage)->get()->getResultArray();
        $members = $this->memberProfiles($db, $rows);
        $items = array();
        foreach ($rows as $row) $items[] = $this->formatReferralRequest($row, $members);
        return array('items' => $items, 'pagination' => array('page' => $page, 'per_page' => $perPage, 'total' => $total,
            'total_pages' => (int) ceil($total / $perPage), 'has_more' => $page * $perPage < $total));
    }

    private function screenResponse($message, $data)
    {
        $this->response->setHeader('Cache-Control', 'private, no-store');
        return $this->response(array('success' => true, 'status' => 200, 'message' => $message, 'data' => $data), 200);
    }

    private function referralRequests($direction, $month, $year, $page, $perPage)
    {
        if (!in_array($direction, array('given', 'received'), true)) return $this->error('direction must be given or received.');
        $start = sprintf('%04d-%02d-01', $year, $month);
        $db = Database::connect();
        $query = $this->referralRequestQuery($db)
            ->where($direction === 'given' ? 'bpt.from_user_id' : 'bpt.to_user_id', (int) $this->system_user_id)
            ->where('bpt.created_date >=', $start)
            ->where('bpt.created_date <', (new \DateTimeImmutable($start))->modify('+1 month')->format('Y-m-d'));
        return $this->screenResponse('Referral requests fetched.', $this->referralPage($db, $query, $page, $perPage));
    }

    private function formatReferralRequest($row, $members)
    {
        $id = (int) $row['id'];
        $received = (int) $row['to_user_id'] === (int) $this->system_user_id;
        $memberId = (int) ($received ? $row['from_user_id'] : $row['to_user_id']);
        $status = BusinessReferral::STATUSES[(int) $row['is_approved']] ?? 'pending';
        $lead = BusinessReferral::details($row);
        return array_merge($lead, array(
            'id' => $id, 'type' => 'referral_request', 'direction' => $received ? 'received' : 'given',
            'member' => $members[$memberId] ?? null,
            'status' => $status, 'status_label' => ucfirst($status), 'can_respond' => $received && $status === 'pending',
            'tag' => $lead['category'] ?? 'Referral', 'description' => $lead['notes'] ?? '',
            'name' => $row['referral_name'], 'email' => $row['referral_email'], 'phone' => $row['referral_phone'],
            'created_at' => $row['created_date'], 'activity_at' => $row['created_date'],
            'responded_at' => $row['responded_at'], 'reason' => $row['reason'],
            'detail_endpoint' => '/api/user_api/activity_detail?type=referral_request&id='.$id));
    }

    private function memberProfiles($db, $rows)
    {
        $ids = array();
        foreach ($rows as $row) {
            $ids[] = (int) $row['from_user_id'] === (int) $this->system_user_id ? (int) $row['to_user_id'] : (int) $row['from_user_id'];
        }
        if (empty($ids)) {
            return array();
        }
        $profiles = $db->table('login_master')->select('id, first_name, last_name, company_name, profession, profile_photo, is_approved')
            ->whereIn('id', array_unique($ids))->where('is_deleted', 0)->get()->getResultArray();
        $businesses = $db->table('user_business_management')->select('user_id, name')
            ->whereIn('user_id', array_unique($ids))->where('is_deleted', 0)->where('status', 1)
            ->orderBy('id', 'ASC')->get()->getResultArray();
        $companies = array();
        foreach ($businesses as $business) {
            if (empty($companies[$business['user_id']])) {
                $companies[$business['user_id']] = $business['name'];
            }
        }
        $members = array();
        foreach ($profiles as $profile) {
            $members[$profile['id']] = array(
                'id' => (int) $profile['id'],
                'name' => trim($profile['first_name'].' '.$profile['last_name']),
                'initials' => mb_strtoupper(mb_substr($profile['first_name'], 0, 1).mb_substr($profile['last_name'], 0, 1)),
                'company' => $profile['company_name'] ?: ($companies[$profile['id']] ?? ''),
                'profession' => $profile['profession'] ?: '',
                'profile_photo' => $profile['profile_photo'] ? $this->config->item('user_pic_thumb_url').$profile['profile_photo'] : base_url('assets/images/small/user_image.jpg'),
                'is_verified' => (int) $profile['is_approved'] === 1
            );
        }
        return $members;
    }

    private function formatActivity($row, $type, $members, $includeDetails = false)
    {
        $today = (new \DateTimeImmutable('today', new \DateTimeZone('Asia/Kolkata')))->format('Y-m-d');
        $given = (int) $row['from_user_id'] === (int) $this->system_user_id;
        $memberId = (int) ($given ? $row['to_user_id'] : $row['from_user_id']);
        $amount = null;
        if ($type === 'referral') {
            $tag = 'Signup Referral';
            $description = $given ? 'Joined using your referral.' : 'Referred you at signup.';
            $status = 'active';
            $statusLabel = 'Member Joined';
            if ((int) $row['member_status'] === 0) {
                $status = 'inactive'; $statusLabel = 'Inactive';
            } elseif ((int) $row['member_status'] === 2 || empty($row['plan_id'])) {
                $status = 'pending_plan'; $statusLabel = 'Plan Pending';
            } elseif (!empty($row['expire_date']) && $row['expire_date'] !== '0000-00-00' && $row['expire_date'] < $today) {
                $status = 'expired'; $statusLabel = 'Membership Expired';
            }
            $details = array(
                'referrer_id' => (int) $row['from_user_id'],
                'referred_user_id' => (int) $row['to_user_id'],
                'join_date' => $row['join_date'],
                'plan_id' => $row['plan_id'] ? (int) $row['plan_id'] : null
            );
        } elseif ($type === 'guest') {
            $tag = 'Guest Invitation';
            $description = trim($row['first_name'].' '.$row['last_name']).' invited for a visit.';
            $status = $row['request_status'] ?: ($row['admission_status'] ?: 'registered');
            $statusLabel = ucwords(str_replace('_', ' ', $status));
            $details = array('first_name' => $row['first_name'], 'last_name' => $row['last_name'],
                'email' => $row['email'], 'mobile' => $row['mobile_primary'],
                'company' => $row['company_name'], 'visit_date' => substr((string) $row['activity_at'], 0, 10),
                'notes_profession' => $row['notes_profession'], 'event_title' => $row['event_title'],
                'fee_status' => $row['fee_status'] ?: 'unrecorded');
            $members[$memberId] = array('id' => $memberId,
                'name' => trim($row['first_name'].' '.$row['last_name']),
                'first_name' => $row['first_name'], 'last_name' => $row['last_name'],
                'company' => $row['company_name'], 'profession' => $row['notes_profession'],
                'email' => $row['email'], 'mobile' => $row['mobile_primary'],
                'initials' => mb_strtoupper(mb_substr($row['first_name'], 0, 1).mb_substr($row['last_name'], 0, 1)),
                'profile_photo' => null, 'is_verified' => false);
        } else {
            $approval = (int) $row['is_approved'];
            $status = 'pending';
            $statusLabel = 'Pending Confirmation';
            if ($approval === 2) {
                $status = $type === 'business' ? 'completed' : 'confirmed';
                $statusLabel = $type === 'business' ? 'Completed' : 'Confirmed';
            } elseif ($approval === 3) {
                $status = 'cancelled';
                $statusLabel = 'Cancelled';
            }
            if ($type === 'business') {
                $memberDeal = (int) $row['member_deal'] === 1;
                if ($memberDeal && $row['responded_at']) {
                    $status = $approval === 2 ? 'accepted' : 'rejected';
                    $statusLabel = ucfirst($status);
                }
                $tag = (int) $row['business_transaction_type'] === 2 ? 'Repeat Business' : 'New Business';
                $description = $row['deal_notes'] ?: ($row['deal_title'] ?: ($row['relation'] ?: $tag.' recorded.'));
                $amount = $row['amount'] !== null ? (float) $row['amount'] : null;
                $details = array(
                    'transaction_type' => (int) $row['business_transaction_type'] === 2 ? 'repeat' : 'new',
                    'contact_type' => (int) $row['contact_type'],
                    'relation' => $row['relation'] ?: null,
                    'rating' => $row['ratting'] !== null ? (int) $row['ratting'] : null,
                    'review' => $row['reviews'] !== null ? (int) $row['reviews'] : null,
                    'reason' => $row['reason'] ?: ''
                );
            } else {
                $tag = 'Eye-to-Eye';
                $description = $row['topic_of_discussion'] ?: 'Eye-to-Eye meeting';
                if ((int) $row['member_meeting'] === 1 && $row['responded_at']) {
                    $status = $approval === 2 ? 'accepted' : 'rejected';
                    $statusLabel = ucfirst($status);
                }
                $details = array(
                    'date' => $row['eye_to_eye_date'], 'location' => $row['location'] ?: '',
                    'topic' => $row['topic_of_discussion'] ?: '', 'reason' => $row['reason'] ?: '',
                    'time' => $row['meeting_time'], 'meet_url' => $row['meet_url']
                );
            }
        }
        $item = array(
            'id' => (int) $row['id'], 'type' => $type, 'direction' => $given ? 'given' : 'received',
            'member' => $members[$memberId] ?? null,
            'tag' => $tag, 'description' => $description,
            'amount' => $amount, 'currency' => $amount !== null ? 'INR' : null,
            'status' => $status, 'status_label' => $statusLabel,
            'activity_at' => $row['activity_at'], 'created_at' => $row['created_date'],
            'detail_endpoint' => '/api/user_api/activity_detail?type='.$type.'&id='.(int) $row['id']
        );
        if ($type === 'business') {
            $item['title'] = $row['deal_title'] ?: 'Closed Business Slip';
            $item['notes'] = $row['deal_notes'];
            $item['transaction_type'] = $details['transaction_type'];
            $item['responded_at'] = $row['responded_at'];
            $item['can_respond'] = $memberDeal && !$given && $approval === 1;
        } elseif ($type === 'eye_to_eye') {
            $item['title'] = $row['meeting_title'] ?: 'Eye-to-Eye Meeting Slip';
            $item['date'] = $details['date'];
            $item['time'] = $details['time'];
            $item['meet_url'] = $details['meet_url'];
            $item['location'] = $details['location'];
            $item['topic'] = $details['topic'];
            $item['responded_at'] = $row['responded_at'];
            $item['can_respond'] = (int) $row['member_meeting'] === 1 && !$given && $approval === 1;
        }
        if ($includeDetails) {
            $item['details'] = $details;
            $item['title'] = $item['title'] ?? ($type === 'eye_to_eye' ? 'Eye-to-Eye Meeting Slip'
                : ($type === 'guest' ? 'Guest Invitation' : 'Signup Referral'));
            foreach ($details as $key => $value) $item[$key] = $value;
        }
        return $item;
    }

    private function meetingTime($value)
    {
        if ($value === null || $value === '') return null;
        if (!is_string($value) || !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/D', $value)) {
            $this->error('time must be a valid 24-hour time in HH:mm or HH:mm:ss format.');
        }
        return strlen($value) === 5 ? $value.':00' : $value;
    }

    private function meetingUrl($value)
    {
        $url = $this->optionalText($value, 500, 'meet_url');
        if ($url !== null && !MemberMeetings::validMeetUrl($url)) {
            $this->error('meet_url must be an HTTPS Google Meet link.');
        }
        return $url;
    }

    private function optionalText($value, $max, $field)
    {
        if ($value === null) return null;
        if (!is_string($value) || mb_strlen(trim($value)) > $max) {
            $this->error($field.' must be at most '.$max.' characters.');
        }
        $value = trim($value);
        return $value === '' ? null : $value;
    }

    private function validateType($type)
    {
        if (!in_array($type, array('referral', 'eye_to_eye', 'business', 'guest'), true)) {
            $this->error('type must be referral, eye_to_eye, business, or guest.');
        }
    }

    private function number($value, $min, $max, $field)
    {
        $number = filter_var($value, FILTER_VALIDATE_INT);
        if ($number === false || $number < $min || $number > $max) {
            $this->error($field.' must be a whole number between '.$min.' and '.$max.'.');
        }
        return $number;
    }

    private function error($message, $status = 400)
    {
        return $this->response(array('success' => false, 'status' => $status, 'message' => $message, 'data' => array()), $status);
    }
}
