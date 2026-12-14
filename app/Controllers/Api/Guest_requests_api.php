<?php

namespace App\Controllers\Api;

use App\Controllers\ApiBaseController;
use App\Libraries\GuestRequests;
use App\Libraries\MemberNotification;
use CodeIgniter\Database\RawSql;
use Config\Database;

class Guest_requests_api extends ApiBaseController
{
    public $requireVersion = false;

    public function options_get()
    {
        $db = Database::connect();
        $items = array();
        foreach (array('event', 'workshop') as $type) {
            $rows = GuestRequests::options($db, (int) $this->system_user_id, $type)->get()->getResultArray();
            foreach ($rows as $row) $items[] = GuestRequests::formatBooking($type, $row);
        }
        usort($items, static fn ($a, $b) => strcmp($a['visit_at'], $b['visit_at'])
            ?: $a['registration_id'] <=> $b['registration_id']);
        return $this->result('Eligible bookings fetched.', array('items' => $items));
    }

    public function overview_get()
    {
        $q = $this->input->get('q') ?? '';
        $status = $this->input->get('status') ?? 'all';
        $page = $this->positiveInt($this->input->get('page') ?? 1, 100000);
        $perPage = $this->positiveInt($this->input->get('per_page') ?? 20, 50);
        if (!is_string($q) || mb_strlen($q) > 100 || !$page || !$perPage
            || !in_array($status, array('all', 'accepted', 'pending', 'rejected'), true)) {
            return $this->result('Check q, status, page and per_page (1–50).', array(), 400);
        }
        $query = GuestRequests::visitors(Database::connect(), (int) $this->system_user_id);
        $summary = array('total' => 0, 'accepted' => 0, 'pending' => 0, 'rejected' => 0);
        $counts = (clone $query)->select(GuestRequests::statusSql().' AS request_status, COUNT(*) AS total', false)
            ->groupBy(GuestRequests::statusSql(), false)->get()->getResultArray();
        foreach ($counts as $count) {
            $summary[$count['request_status']] = (int) $count['total'];
            $summary['total'] += (int) $count['total'];
        }
        if (trim($q) !== '') {
            $query->groupStart()->like(new RawSql("CONCAT_WS(' ', v.first_name, v.last_name)"), trim($q))
                ->orLike('v.profession', trim($q))->groupEnd();
        }
        if ($status !== 'all') $query->where(new RawSql(GuestRequests::statusSql()), $status);
        $total = (clone $query)->countAllResults();
        $rows = GuestRequests::fields($query)->orderBy('v.id', 'DESC')
            ->limit($perPage, ($page - 1) * $perPage)->get()->getResultArray();
        return $this->result('Guest history fetched.', array(
            'summary' => $summary, 'items' => array_map(array($this, 'formatGuest'), $rows),
            'pagination' => array('page' => $page, 'per_page' => $perPage, 'total' => $total,
                'has_more' => $page * $perPage < $total)
        ));
    }

    public function detail_get()
    {
        $id = $this->positiveInt($this->input->get('id'));
        if (!$id) return $this->result('Provide a valid guest id.', array(), 400);
        $row = $this->findGuest(Database::connect(), $id);
        if (!$row) return $this->result('Guest not found.', array(), 404);
        return $this->result('Guest fetched.', $this->formatGuest($row) + array(
            'first_name' => $row['first_name'], 'last_name' => $row['last_name'],
            'email' => $row['email'], 'mobile' => $row['mobile_primary'], 'notes' => $row['speciality']
        ));
    }

    public function submit_post()
    {
        $data = $this->request->getPost();
        if (stripos($this->request->getHeaderLine('Content-Type'), 'application/json') !== false) {
            $data = json_decode($this->request->getBody(), true);
        }
        if (!is_array($data)) return $this->result('Provide a valid guest request.', array(), 400);
        $registrationId = $this->positiveInt($data['registration_id'] ?? null);
        $fields = array();
        foreach (array('first_name' => 100, 'last_name' => 100, 'email' => 100,
                       'mobile' => 10, 'company' => 150, 'notes' => 150) as $key => $limit) {
            $value = $data[$key] ?? '';
            if (!is_string($value) || mb_strlen(trim($value)) > $limit) {
                return $this->result($key.' must be at most '.$limit.' characters.', array(), 400);
            }
            $fields[$key] = trim($value);
        }
        $email = strtolower($fields['email']);
        $mobile = $fields['mobile'];
        if (!$registrationId || $fields['first_name'] === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || !preg_match('/^[0-9]{10}$/D', $mobile)) {
            return $this->result('Provide a registration, first name, valid email and 10-digit mobile.', array(), 400);
        }
        $db = Database::connect();
        $hostId = (int) $this->system_user_id;
        $db->transBegin();
        try {
            $booking = GuestRequests::booking($db, $hostId, $registrationId);
            if (!$booking) {
                $db->transRollback();
                return $this->result('Choose an available event or workshop you are confirmed for.', array(), 404);
            }
            $appMember = $db->table('login_master')->where('is_deleted', 0)->where('role_type !=', 8)
                ->groupStart()->where('email', $email)->orWhere('mobile_primary', $mobile)->groupEnd()->countAllResults();
            $duplicate = GuestRequests::visitors($db, $hostId)->where('a.host_registration_id', $registrationId)
                ->groupStart()->where('v.email', $email)->orWhere('v.mobile_primary', $mobile)->groupEnd()->countAllResults();
            if ($appMember || $duplicate) {
                $db->transRollback();
                return $this->result($appMember ? 'Use a guest who does not have an app account.'
                    : 'You already submitted this guest for this booking.', array(), 409);
            }
            $now = MemberNotification::now();
            $db->table('login_master')->insert(array(
                'first_name' => $fields['first_name'], 'last_name' => $fields['last_name'],
                'email' => $email, 'mobile_primary' => $mobile, 'profession' => $fields['company'],
                'speciality' => $fields['notes'], 'visit_date' => substr($booking['visit_at'], 0, 10),
                'role_type' => 8, 'created_by' => $hostId, 'created_date' => $now,
                'status' => 1, 'is_deleted' => 0, 'has_seat_application' => 0
            ));
            $id = (int) $db->insertID();
            if (!$id) throw new \RuntimeException('Guest was not recorded.');
            $db->table('visitor_admissions')->insert(array(
                'visitor_id' => $id, 'host_registration_id' => $registrationId, 'request_status' => 'pending',
                'visit_at' => $booking['visit_at'], 'event_title' => mb_substr($booking['title'], 0, 180),
                'created_at' => $now, 'updated_at' => $now
            ));
            if (!$db->transStatus() || !$db->transCommit()) throw new \RuntimeException('Guest request was not saved.');
        } catch (\Throwable $error) {
            $db->transRollback();
            log_message('error', 'Guest request could not be saved: '.$error->getMessage());
            return $this->result('Guest request could not be saved. Please try again.', array(), 500);
        }
        return $this->result('Guest request submitted for admin review.', $this->formatGuest($this->findGuest($db, $id)), 201);
    }

    private function findGuest($db, $id)
    {
        return GuestRequests::fields(GuestRequests::visitors($db, (int) $this->system_user_id))
            ->where('v.id', $id)->get()->getRowArray();
    }

    private function formatGuest($row)
    {
        $name = trim($row['first_name'].' '.$row['last_name']);
        $parts = preg_split('/\s+/u', $name, -1, PREG_SPLIT_NO_EMPTY);
        return array('id' => (int) $row['id'], 'name' => $name,
            'initials' => mb_strtoupper(mb_substr($parts[0] ?? '', 0, 1).mb_substr($parts[1] ?? '', 0, 1)),
            'company' => $row['profession'], 'visit_at' => $row['visit_at'] ?: $row['visit_date'],
            'status' => $row['request_status'], 'review_reason' => $row['review_reason'], 'reviewed_at' => $row['reviewed_at'],
            'activity' => $row['host_registration_id'] ? array('type' => $row['activity_type'],
                'id' => (int) $row['activity_id'], 'title' => $row['event_title'],
                'registration_id' => (int) $row['host_registration_id']) : null,
            'created_at' => $row['created_date']);
    }

    private function positiveInt($value, $max = PHP_INT_MAX)
    {
        return filter_var($value, FILTER_VALIDATE_INT, array('options' => array('min_range' => 1, 'max_range' => $max)));
    }

    private function result($message, $data, $status = 200)
    {
        $this->response->setHeader('Cache-Control', 'private, no-store');
        return $this->response(array('success' => $status < 400, 'status' => $status,
            'message' => $message, 'data' => $data), $status);
    }
}
