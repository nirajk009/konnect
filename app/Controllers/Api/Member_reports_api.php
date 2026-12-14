<?php

namespace App\Controllers\Api;

use App\Controllers\ApiBaseController;
use Config\Database;

class Member_reports_api extends ApiBaseController
{
    public $requireVersion = false;

    private $types = array(
        'income' => array('title' => 'Income activity', 'description' => 'Recorded income, pending amounts and payment dates.'),
        'business' => array('title' => 'Business transactions', 'description' => 'Business activity involving this member.'),
        'referrals' => array('title' => 'Referral activity', 'description' => 'Referrals sent or received and their approval status.'),
        'meetings' => array('title' => 'Meeting activity', 'description' => 'Meetings organized or invited to; attendance is not tracked.')
    );

    public function overview_get()
    {
        $period = $this->period();
        if (isset($period['error'])) return $this->error($period['error']);
        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        $reports = array();
        $query = $this->periodQuery($period);
        foreach ($this->types as $key => $definition) {
            $rows = $this->rows($db, $userId, $key, $period);
            $reports[] = array(
                'type' => $key, 'title' => $definition['title'],
                'description' => $definition['description'],
                'record_count' => count($rows), 'summary' => $this->summary($key, $rows),
                'preview_url' => '/api/member_reports_api/preview?type='.$key.'&'.$query,
                'export_url' => '/api/member_reports_api/export?type='.$key.'&format=csv&'.$query
            );
        }
        return $this->ok('Reports fetched.', array(
            'period' => $period['key'], 'period_start' => $period['start'],
            'period_end' => $period['end'], 'currency' => 'INR',
            'highlights' => array(
                'recorded_collected_income' => $reports[0]['summary']['collected'],
                'recorded_pending_income' => $reports[0]['summary']['pending'],
                'approved_business_amount' => $reports[1]['summary']['approved_amount'],
                'approved_referrals' => $reports[2]['summary']['approved_count'],
                'scheduled_meetings' => $reports[3]['summary']['meeting_count']
            ),
            'reports' => $reports,
            'export_all_url' => '/api/member_reports_api/export_all?'.$query
        ));
    }

    public function preview_get()
    {
        $type = (string) $this->input->get('type');
        if (!isset($this->types[$type])) return $this->error('type must be income, business, referrals, or meetings.');
        $period = $this->period();
        if (isset($period['error'])) return $this->error($period['error']);
        $page = filter_var($this->input->get('page') ?: 1, FILTER_VALIDATE_INT);
        $perPage = filter_var($this->input->get('per_page') ?: 20, FILTER_VALIDATE_INT);
        if (!$page || $page < 1 || !$perPage || $perPage < 1 || $perPage > 100) {
            return $this->error('Use page >= 1 and per_page 1..100.');
        }
        $rows = $this->rows(Database::connect(), (int) $this->system_user_id, $type, $period);
        $total = count($rows);
        return $this->ok('Report preview fetched.', array(
            'type' => $type, 'title' => $this->types[$type]['title'],
            'period' => $period['key'], 'period_start' => $period['start'],
            'period_end' => $period['end'], 'summary' => $this->summary($type, $rows),
            'items' => array_slice($rows, ($page - 1) * $perPage, $perPage),
            'pagination' => array('page' => (int) $page, 'per_page' => (int) $perPage,
                'total' => $total, 'total_pages' => (int) ceil($total / $perPage),
                'has_more' => $page * $perPage < $total)
        ));
    }

    public function export_get()
    {
        $type = (string) $this->input->get('type');
        if (!isset($this->types[$type])) return $this->error('type must be income, business, referrals, or meetings.');
        if (($this->input->get('format') ?: 'csv') !== 'csv') return $this->error('Only CSV export is available.');
        $period = $this->period();
        if (isset($period['error'])) return $this->error($period['error']);
        $rows = $this->rows(Database::connect(), (int) $this->system_user_id, $type, $period);
        $filename = 'konnect-'.$type.'-'.$period['start'].'-to-'.$period['end'].'.csv';
        return $this->response->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="'.$filename.'"')
            ->setHeader('Cache-Control', 'private, no-store')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody($this->csv($type, $rows));
    }

    public function export_all_get()
    {
        $period = $this->period();
        if (isset($period['error'])) return $this->error($period['error']);
        $columns = array('report_type', 'id', 'date', 'title', 'member', 'category',
            'amount', 'currency', 'status', 'invoice_number', 'payment_method',
            'starts_at', 'ends_at', 'role', 'location');
        $stream = fopen('php://temp', 'w+');
        fputcsv($stream, $columns);
        $db = Database::connect();
        foreach ($this->types as $type => $definition) {
            $rows = $this->rows($db, (int) $this->system_user_id, $type, $period);
            foreach ($rows as $row) {
                $record = array(
                    'report_type' => $type, 'id' => $row['id'],
                    'date' => $row['date'] ?? ($row['starts_at'] ?? ''),
                    'title' => $row['title'] ?? '',
                    'member' => $row['member'] ?? ($row['counterparty'] ?? ''),
                    'category' => $row['category'] ?? '', 'amount' => $row['amount'] ?? '',
                    'currency' => $row['currency'] ?? '',
                    'status' => $row['status'] ?? ($row['approval_status'] ?? ''),
                    'invoice_number' => $row['invoice_number'] ?? '',
                    'payment_method' => $row['payment_method'] ?? '',
                    'starts_at' => $row['starts_at'] ?? '', 'ends_at' => $row['ends_at'] ?? '',
                    'role' => $row['role'] ?? '', 'location' => $row['location'] ?? ''
                );
                $values = array();
                foreach ($columns as $column) $values[] = $this->safeCsvValue($record[$column]);
                fputcsv($stream, $values);
            }
        }
        rewind($stream);
        $body = stream_get_contents($stream);
        fclose($stream);
        $filename = 'konnect-reports-'.$period['start'].'-to-'.$period['end'].'.csv';
        return $this->response->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="'.$filename.'"')
            ->setHeader('Cache-Control', 'private, no-store')
            ->setHeader('X-Content-Type-Options', 'nosniff')->setBody($body);
    }

    private function period()
    {
        $key = strtolower((string) ($this->input->get('period') ?: 'ytd'));
        $today = new \DateTimeImmutable('today', new \DateTimeZone('Asia/Kolkata'));
        $year = (int) $today->format('Y');
        $end = $today->format('Y-m-d');
        if ($key === 'q3') {
            $start = $year.'-07-01';
            $end = $year.'-09-30';
        } elseif ($key === 'ytd') {
            $start = $year.'-01-01';
        } elseif ($key === 'last_year') {
            $start = ($year - 1).'-01-01';
            $end = ($year - 1).'-12-31';
        } elseif ($key === 'custom') {
            $start = (string) $this->input->get('start_date');
            $end = (string) $this->input->get('end_date');
            if (!$this->validDate($start) || !$this->validDate($end) || $end < $start
                || (strtotime($end) - strtotime($start)) > 365 * 86400) {
                return array('error' => 'Custom period needs valid start_date and end_date within 366 days.');
            }
        } else {
            return array('error' => 'period must be q3, ytd, last_year, or custom.');
        }
        return array('key' => $key, 'start' => $start, 'end' => $end);
    }

    private function validDate($date)
    {
        $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        return $parsed && $parsed->format('Y-m-d') === $date;
    }

    private function periodQuery($period)
    {
        $parameters = array('period' => $period['key']);
        if ($period['key'] === 'custom') {
            $parameters['start_date'] = $period['start'];
            $parameters['end_date'] = $period['end'];
        }
        return http_build_query($parameters);
    }

    private function rows($db, $userId, $type, $period)
    {
        if ($type === 'income') return $this->incomeRows($db, $userId, $period);
        if ($type === 'meetings') return $this->meetingRows($db, $userId, $period);
        return $this->transactionRows($db, $userId, $period, $type);
    }

    private function incomeRows($db, $userId, $period)
    {
        $query = $db->table('member_income_entries')->select('id, category, title, counterparty_name, '
            .'invoice_number, amount, status, payment_method, recorded_at, settled_at')
            ->where('user_id', $userId)->whereIn('status', array('collected', 'pending'))
            ->groupStart()
                ->groupStart()->where('status', 'collected')
                    ->where('settled_at >=', $period['start'].' 00:00:00')
                    ->where('settled_at <=', $period['end'].' 23:59:59')->groupEnd()
                ->orGroupStart()->where('status', 'pending')
                    ->where('recorded_at >=', $period['start'].' 00:00:00')
                    ->where('recorded_at <=', $period['end'].' 23:59:59')->groupEnd()
            ->groupEnd()->orderBy('recorded_at', 'DESC')->orderBy('id', 'DESC');
        $items = array();
        foreach ($query->get()->getResultArray() as $row) {
            $items[] = array(
                'id' => (int) $row['id'], 'date' => $row['status'] === 'collected' ? $row['settled_at'] : $row['recorded_at'],
                'category' => $row['category'], 'title' => $row['title'],
                'counterparty' => $row['counterparty_name'], 'invoice_number' => $row['invoice_number'],
                'amount' => (float) $row['amount'], 'currency' => 'INR', 'status' => $row['status'],
                'payment_method' => $row['payment_method']
            );
        }
        return $items;
    }

    private function transactionRows($db, $userId, $period, $type)
    {
        $child = $type === 'referrals' ? 'business_refferal_transaction' : 'business_business_transaction';
        $query = $db->table('business_payment_transaction as payment')
            ->join($child.' as item', 'item.business_payment_id = payment.id')
            ->join('login_master as sender', 'sender.id = payment.from_user_id', 'left')
            ->join('login_master as recipient', 'recipient.id = payment.to_user_id', 'left')
            ->select('payment.id, payment.from_user_id, payment.to_user_id, payment.amount, '
                .'payment.created_date, item.is_approved, sender.first_name as sender_first, '
                .'sender.last_name as sender_last, recipient.first_name as recipient_first, '
                .'recipient.last_name as recipient_last')
            ->where('payment.status', 1)->where('payment.is_deleted', 0)
            ->where('item.status', 1)
            ->where('payment.created_date >=', $period['start'].' 00:00:00')
            ->where('payment.created_date <=', $period['end'].' 23:59:59')
            ->groupStart()->where('payment.from_user_id', $userId)
                ->orWhere('payment.to_user_id', $userId)->groupEnd()
            ->orderBy('payment.created_date', 'DESC')->orderBy('payment.id', 'DESC');
        $items = array();
        foreach ($query->get()->getResultArray() as $row) {
            $outgoing = (int) $row['from_user_id'] === $userId;
            $name = $outgoing ? trim($row['recipient_first'].' '.$row['recipient_last'])
                : trim($row['sender_first'].' '.$row['sender_last']);
            $items[] = array(
                'id' => (int) $row['id'], 'date' => $row['created_date'],
                'direction' => $outgoing ? 'sent' : 'received',
                'member' => $name ?: null, 'amount' => (float) $row['amount'],
                'currency' => 'INR',
                'approval_status' => (int) $row['is_approved'] === 2 ? 'approved'
                    : ((int) $row['is_approved'] === 3 ? 'cancelled' : 'pending')
            );
        }
        return $items;
    }

    private function meetingRows($db, $userId, $period)
    {
        $query = $db->table('meetings as meeting')
            ->select('meeting.id, meeting.title, meeting.start_datetime, meeting.end_datetime, '
                .'meeting.address, meeting.meet_url, meeting.created_by')
            ->where('meeting.status', 1)->whereIn('meeting.is_approved', array(1, 2))
            ->where('meeting.start_datetime >=', $period['start'].' 00:00:00')
            ->where('meeting.start_datetime <=', $period['end'].' 23:59:59')
            ->where('(meeting.created_by = '.$userId.' OR EXISTS (SELECT 1 FROM meeting_invite_users AS invite '
                .'WHERE invite.meeting_id = meeting.id AND invite.user_id = '.$userId
                .' AND invite.status = 1 AND invite.is_accepted != 2))', null, false)
            ->orderBy('meeting.start_datetime', 'DESC')->orderBy('meeting.id', 'DESC');
        $items = array();
        foreach ($query->get()->getResultArray() as $row) {
            $items[] = array(
                'id' => (int) $row['id'], 'title' => $row['title'],
                'starts_at' => $row['start_datetime'], 'ends_at' => $row['end_datetime'],
                'role' => (int) $row['created_by'] === $userId ? 'organizer' : 'invitee',
                'location' => $row['address'] ?: null,
                'has_meet_link' => !empty($row['meet_url'])
            );
        }
        return $items;
    }

    private function summary($type, $rows)
    {
        if ($type === 'meetings') return array('meeting_count' => count($rows));
        if ($type === 'income') {
            $collected = 0.0;
            $pending = 0.0;
            foreach ($rows as $row) {
                if ($row['status'] === 'collected') $collected += $row['amount'];
                else $pending += $row['amount'];
            }
            return array('collected' => round($collected, 2), 'pending' => round($pending, 2),
                'currency' => 'INR');
        }
        $approved = 0;
        $approvedAmount = 0.0;
        foreach ($rows as $row) {
            if ($row['approval_status'] === 'approved') {
                $approved++;
                $approvedAmount += $row['amount'];
            }
        }
        if ($type === 'referrals') {
            return array('record_count' => count($rows), 'approved_count' => $approved);
        }
        return array('record_count' => count($rows), 'approved_count' => $approved,
            'approved_amount' => round($approvedAmount, 2), 'currency' => 'INR');
    }

    private function csv($type, $rows)
    {
        $columns = array(
            'income' => array('id', 'date', 'category', 'title', 'counterparty', 'invoice_number',
                'amount', 'currency', 'status', 'payment_method'),
            'business' => array('id', 'date', 'direction', 'member', 'amount', 'currency', 'approval_status'),
            'referrals' => array('id', 'date', 'direction', 'member', 'amount', 'currency', 'approval_status'),
            'meetings' => array('id', 'title', 'starts_at', 'ends_at', 'role', 'location', 'has_meet_link')
        );
        $stream = fopen('php://temp', 'w+');
        fputcsv($stream, $columns[$type]);
        foreach ($rows as $row) {
            $values = array();
            foreach ($columns[$type] as $column) {
                $values[] = $this->safeCsvValue($row[$column] ?? '');
            }
            fputcsv($stream, $values);
        }
        rewind($stream);
        $csv = stream_get_contents($stream);
        fclose($stream);
        return $csv;
    }

    private function safeCsvValue($value)
    {
        if (is_bool($value)) return $value ? 'yes' : 'no';
        if (is_string($value) && preg_match('/^\s*[=+\-@]/', $value)) return "'".$value;
        return $value;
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
