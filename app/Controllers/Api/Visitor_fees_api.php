<?php

namespace App\Controllers\Api;

use App\Libraries\MemberNotification;

use App\Controllers\ApiBaseController;
use Config\Database;

class Visitor_fees_api extends ApiBaseController
{
    public $requireVersion = false;

    public function overview_get()
    {
        $filters = $this->filters();
        if (isset($filters['error'])) return $this->error($filters['error']);

        $rows = $this->visitorRows();
        $visible = array();
        $counts = array('all' => 0, 'pending' => 0, 'paid' => 0, 'exempt' => 0, 'unrecorded' => 0);
        $collected = 0.0;
        $pendingAmount = 0.0;
        $admitted = 0;
        foreach ($rows as $row) {
            if (!$this->matches($row, $filters)) continue;
            $visible[] = $row;
            $status = $row['fee_status'] ?: 'unrecorded';
            $counts['all']++;
            $counts[$status]++;
            if ($status === 'paid') $collected += (float) $row['fee_amount'];
            if ($status === 'pending') $pendingAmount += (float) $row['fee_amount'];
            if ($row['admission_status'] === 'admitted') $admitted++;
        }

        $selected = array();
        foreach ($visible as $row) {
            if ($filters['status'] === 'all' || ($row['fee_status'] ?: 'unrecorded') === $filters['status']) {
                $selected[] = $row;
            }
        }
        usort($selected, function ($a, $b) {
            return strcmp($b['visit_at'] ?: $b['visit_date'], $a['visit_at'] ?: $a['visit_date'])
                ?: ((int) $b['id'] <=> (int) $a['id']);
        });
        $total = count($selected);
        $pageRows = array_slice($selected, ($filters['page'] - 1) * $filters['per_page'], $filters['per_page']);
        $items = array();
        foreach ($pageRows as $row) $items[] = $this->formatVisitor($row);

        $tabs = array();
        foreach (array('all' => 'All', 'pending' => 'Pending Fee', 'paid' => 'Paid',
                       'exempt' => 'Exempt', 'unrecorded' => 'Not Set') as $key => $label) {
            $tabs[] = array('key' => $key, 'label' => $label, 'count' => $counts[$key]);
        }
        return $this->ok('Visitors and fees fetched.', array(
            'chapter' => $this->chapter(),
            'filters' => $filters,
            'summary' => array(
                'currency' => 'INR', 'total_fees_collected' => round($collected, 2),
                'pending_amount' => round($pendingAmount, 2), 'pending_dues' => $counts['pending'],
                'admitted_visitors' => $admitted,
                'month_over_month_percent' => $this->monthChange($rows)
            ),
            'tabs' => $tabs, 'items' => $items,
            'pagination' => array('page' => $filters['page'], 'per_page' => $filters['per_page'],
                'total' => $total, 'total_pages' => (int) ceil($total / $filters['per_page']),
                'has_more' => $filters['page'] * $filters['per_page'] < $total)
        ));
    }

    public function detail_get()
    {
        $id = filter_var($this->input->get('id'), FILTER_VALIDATE_INT);
        if (!$id || $id < 1) return $this->error('Provide a valid visitor id.');
        $row = $this->findVisitor($id);
        if (!$row) return $this->error('Visitor not found.', 404);
        $item = $this->formatVisitor($row);
        $item['email'] = $row['email'];
        $item['mobile_primary'] = $row['mobile_primary'];
        return $this->ok('Visitor fetched.', $item);
    }

    public function register_post()
    {
        $data = $this->request->getPost();
        if (stripos($this->request->getHeaderLine('Content-Type'), 'application/json') !== false) {
            $data = json_decode($this->request->getBody(), true);
            if (!is_array($data) || json_last_error() !== JSON_ERROR_NONE) {
                return $this->error('Provide a valid JSON object.');
            }
        }
        $hostId = (int) $this->system_user_id;
        if (isset($data['invited_by_member_id']) && (int) $data['invited_by_member_id'] !== $hostId) {
            return $this->error('invited_by_member_id must match your account.');
        }
        $first = trim((string) ($data['first_name'] ?? ''));
        $last = trim((string) ($data['last_name'] ?? ''));
        $company = trim((string) ($data['company'] ?? $data['company_name'] ?? ''));
        $role = trim((string) ($data['notes_profession'] ?? $data['profession'] ?? ''));
        $email = strtolower(trim((string) ($data['email'] ?? '')));
        $mobile = trim((string) ($data['mobile'] ?? $data['mobile_primary'] ?? ''));
        $event = trim((string) ($data['event_title'] ?? ''));
        $visit = $this->dateTime($data['visit_at'] ?? '');
        if (!$visit && isset($data['visit_date']) && is_string($data['visit_date'])) {
            $visit = $this->dateTime($data['visit_date'].' 00:00:00');
        }
        if (isset($data['visit_date']) && ($email === '' || !preg_match('/^[0-9]{10}$/', $mobile))) {
            return $this->error('email and a 10-digit mobile number are required with visit_date.');
        }
        if ($first === '' || mb_strlen($first) > 100 || $last === '' || mb_strlen($last) > 100
            || mb_strlen($company) > 150 || mb_strlen($role) > 150 || mb_strlen($event) > 180
            || ($email !== '' && (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100))
            || !preg_match('/^[0-9]{10,20}$/', $mobile) || !$visit) {
            return $this->error('Provide first and last name, a 10-20 digit mobile number, and visit_at (YYYY-MM-DD HH:MM:SS).');
        }
        $db = Database::connect();
        if ($email !== '' && $db->table('login_master')->where('email', $email)
            ->where('is_deleted', 0)->countAllResults()) {
            return $this->error('This email is already registered.', 409);
        }
        $now = $this->now();
        $db->transStart();
        $db->table('login_master')->insert(array(
            'first_name' => $first, 'last_name' => $last, 'email' => $email,
            'mobile_primary' => $mobile, 'profession' => $company, 'speciality' => $role,
            'visit_date' => substr($visit, 0, 10), 'role_type' => 8,
            'created_by' => $hostId, 'created_date' => $now,
            'status' => 1, 'is_deleted' => 0, 'has_seat_application' => 0
        ));
        $visitorId = $db->insertID();
        $notice = new MemberNotification();
        $noticeId = 0;
        $title = 'Guest request submitted';
        $message = 'Your guest invitation was submitted for admission review.';
        if ($visitorId) {
            $db->table('visitor_admissions')->insert(array(
                'visitor_id' => $visitorId, 'visit_at' => $visit,
                'event_title' => $event ?: null, 'admission_status' => 'registered',
                'fee_amount' => 0, 'fee_status' => 'unrecorded',
                'created_at' => $now, 'updated_at' => $now
            ));
            $noticeId = $notice->record($db, $hostId, 'guest_requested', $title, $message, $visitorId, $hostId);
        }
        if (!$noticeId) {
            $db->transRollback();
            return $this->error('Visitor could not be registered.', 500);
        }
        if (!$db->transComplete()) return $this->error('Visitor could not be registered.', 500);
        $notice->push($noticeId, $hostId, 'guest_requested', $title, $message, $visitorId);
        return $this->response(array('success' => true, 'status' => 201,
            'message' => 'Visitor registered. Admin can set the admission fee.',
            'data' => array('visitor_id' => (int) $visitorId, 'fee_status' => 'unrecorded',
                'activity_detail_endpoint' => '/api/user_api/activity_detail?type=guest&id='.(int) $visitorId)
        ), 201);
    }

    public function payment_link_get()
    {
        $id = filter_var($this->input->get('id'), FILTER_VALIDATE_INT);
        if (!$id || $id < 1) return $this->error('Provide a valid visitor id.');
        $row = $this->findVisitor($id);
        if (!$row) return $this->error('Visitor not found.', 404);
        if ($row['fee_status'] !== 'pending' || !$row['payment_url']) {
            return $this->error('No payment link is configured for this pending fee.', 409);
        }
        return $this->ok('Payment link ready to share.', array(
            'visitor_id' => (int) $row['id'], 'name' => trim($row['first_name'].' '.$row['last_name']),
            'mobile_primary' => $row['mobile_primary'], 'amount' => (float) $row['fee_amount'],
            'currency' => 'INR', 'payment_url' => $row['payment_url'], 'sent' => false
        ));
    }

    public function receipt_get()
    {
        $id = filter_var($this->input->get('id'), FILTER_VALIDATE_INT);
        if (!$id || $id < 1) return $this->error('Provide a valid visitor id.');
        $row = $this->findVisitor($id);
        if (!$row) return $this->error('Visitor not found.', 404);
        if ($row['fee_status'] !== 'paid') return $this->error('Receipt is available for paid fees only.', 409);
        return $this->ok('Recorded payment details fetched.', array(
            'visitor_id' => (int) $row['id'], 'visitor_name' => trim($row['first_name'].' '.$row['last_name']),
            'invoice_number' => $row['invoice_number'], 'amount' => (float) $row['fee_amount'],
            'currency' => 'INR', 'payment_method' => $row['payment_method'],
            'paid_at' => $row['paid_at'], 'event_title' => $row['event_title'],
            'note' => 'Payment was recorded by an admin; this is not a gateway confirmation.'
        ));
    }

    public function export_get()
    {
        $filters = $this->filters();
        if (isset($filters['error'])) return $this->error($filters['error']);
        $stream = fopen('php://temp', 'w+');
        fputcsv($stream, array('Visitor ID', 'Visitor', 'Company', 'Profession', 'Visit at',
            'Event', 'Host', 'Admission', 'Amount INR', 'Fee status', 'Payment method', 'Invoice', 'Paid at'));
        foreach ($this->visitorRows() as $row) {
            if (!$this->matches($row, $filters)
                || ($filters['status'] !== 'all' && ($row['fee_status'] ?: 'unrecorded') !== $filters['status'])) continue;
            fputcsv($stream, array((int) $row['id'], $this->csvText(trim($row['first_name'].' '.$row['last_name'])),
                $this->csvText($row['profession']), $this->csvText($row['speciality']),
                $row['visit_at'] ?: $row['visit_date'], $this->csvText($row['event_title']),
                $this->csvText(trim($row['host_first'].' '.$row['host_last'])),
                $row['admission_status'] ?: 'registered', (float) $row['fee_amount'],
                $row['fee_status'] ?: 'unrecorded', $this->csvText($row['payment_method']),
                $this->csvText($row['invoice_number']), $row['paid_at']));
        }
        rewind($stream);
        $body = stream_get_contents($stream);
        fclose($stream);
        return $this->response->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="visitor-fees.csv"')
            ->setHeader('Cache-Control', 'private, no-store')->setBody($body);
    }

    private function visitorRows()
    {
        return Database::connect()->table('login_master as visitor')
            ->select('visitor.id, visitor.first_name, visitor.last_name, visitor.email, visitor.mobile_primary, '
                .'visitor.profession, visitor.speciality, visitor.profile_photo, visitor.visit_date, '
                .'visitor.created_by, host.first_name as host_first, host.last_name as host_last, '
                .'ad.visit_at, ad.event_title, ad.admission_status, ad.fee_amount, ad.fee_status, '
                .'ad.payment_method, ad.payment_url, ad.invoice_number, ad.paid_at')
            ->join('visitor_admissions as ad', 'ad.visitor_id = visitor.id', 'left')
            ->join('login_master as host', 'host.id = visitor.created_by', 'left')
            ->where('visitor.role_type', 8)->where('visitor.created_by', (int) $this->system_user_id)
            ->where('visitor.is_deleted', 0)->where('visitor.status', 1)
            ->orderBy('visitor.id', 'DESC')->get()->getResultArray();
    }

    private function findVisitor($id)
    {
        foreach ($this->visitorRows() as $row) if ((int) $row['id'] === (int) $id) return $row;
        return null;
    }

    private function formatVisitor($row)
    {
        return array(
            'id' => (int) $row['id'], 'name' => trim($row['first_name'].' '.$row['last_name']),
            'company' => $row['profession'], 'profession' => $row['speciality'],
            'photo_url' => $row['profile_photo'] ? $this->config->item('user_pic_thumb_url').$row['profile_photo'] : null,
            'visit_at' => $row['visit_at'] ?: ($row['visit_date'] ? $row['visit_date'].' 00:00:00' : null),
            'event_title' => $row['event_title'],
            'host' => array('id' => (int) $row['created_by'], 'name' => trim($row['host_first'].' '.$row['host_last'])),
            'admission_status' => $row['admission_status'] ?: 'registered',
            'fee' => array('amount' => (float) $row['fee_amount'], 'currency' => 'INR',
                'status' => $row['fee_status'] ?: 'unrecorded', 'payment_method' => $row['payment_method'],
                'invoice_number' => $row['invoice_number'], 'paid_at' => $row['paid_at'],
                'has_payment_link' => $row['fee_status'] === 'pending' && !empty($row['payment_url']),
                'has_receipt' => $row['fee_status'] === 'paid')
        );
    }

    private function filters()
    {
        $status = strtolower(trim((string) ($this->input->get('status') ?: 'all')));
        $month = trim((string) ($this->input->get('month') ?: ''));
        $search = trim((string) ($this->input->get('q') ?: ''));
        $page = filter_var($this->input->get('page') ?: 1, FILTER_VALIDATE_INT);
        $perPage = filter_var($this->input->get('per_page') ?: 20, FILTER_VALIDATE_INT);
        if (!in_array($status, array('all', 'pending', 'paid', 'exempt', 'unrecorded'), true))
            return array('error' => 'Invalid status.');
        if ($month !== '' && (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month) || substr($month, 0, 4) < 2000))
            return array('error' => 'month must be YYYY-MM.');
        if (mb_strlen($search) > 100) return array('error' => 'Search must be at most 100 characters.');
        if (!$page || $page < 1 || !$perPage || $perPage < 1 || $perPage > 100)
            return array('error' => 'page and per_page must be positive; per_page may be at most 100.');
        return array('status' => $status, 'month' => $month, 'q' => $search,
            'page' => $page, 'per_page' => $perPage);
    }

    private function matches($row, $filters)
    {
        $visit = $row['visit_at'] ?: $row['visit_date'];
        if ($filters['month'] !== '' && substr((string) $visit, 0, 7) !== $filters['month']) return false;
        if ($filters['q'] === '') return true;
        $text = implode(' ', array($row['first_name'], $row['last_name'], $row['profession'],
            $row['speciality'], $row['event_title'], $row['host_first'], $row['host_last']));
        return mb_stripos($text, $filters['q']) !== false;
    }

    private function monthChange($rows)
    {
        $today = new \DateTimeImmutable('today', new \DateTimeZone('Asia/Kolkata'));
        $current = $today->format('Y-m');
        $previous = $today->modify('-1 month')->format('Y-m');
        $currentAmount = 0.0;
        $previousAmount = 0.0;
        foreach ($rows as $row) {
            if ($row['fee_status'] !== 'paid') continue;
            $month = substr((string) ($row['visit_at'] ?: $row['visit_date']), 0, 7);
            if ($month === $current) $currentAmount += (float) $row['fee_amount'];
            if ($month === $previous) $previousAmount += (float) $row['fee_amount'];
        }
        return $previousAmount > 0 ? round(($currentAmount - $previousAmount) / $previousAmount * 100, 1) : null;
    }

    private function chapter()
    {
        $row = Database::connect()->table('user_chapter_forum_transaction as member')
            ->select('chapter.id, chapter.name')->join('chapter_management as chapter', 'chapter.id = member.chapter_id', 'left')
            ->where('member.user_id', (int) $this->system_user_id)->where('member.status', 1)
            ->orderBy('member.id', 'DESC')->get(1)->getRowArray();
        return $row ? array('id' => (int) $row['id'], 'name' => $row['name']) : null;
    }

    private function dateTime($value)
    {
        $value = trim((string) $value);
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $value, new \DateTimeZone('Asia/Kolkata'));
        return $date && $date->format('Y-m-d H:i:s') === $value ? $value : null;
    }

    private function now()
    {
        return (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata')))->format('Y-m-d H:i:s');
    }

    private function csvText($value)
    {
        $value = (string) $value;
        return preg_match('/^[\s]*[=+@-]/u', $value) ? "'".$value : $value;
    }

    private function ok($message, $data)
    {
        $this->response->setHeader('Cache-Control', 'private, no-store');
        return $this->response(array('success' => true, 'status' => 200,
            'message' => $message, 'data' => $data), 200);
    }

    private function error($message, $status = 400)
    {
        $this->response->setHeader('Cache-Control', 'private, no-store');
        return $this->response(array('success' => false, 'status' => $status,
            'message' => $message, 'data' => array()), $status);
    }
}
