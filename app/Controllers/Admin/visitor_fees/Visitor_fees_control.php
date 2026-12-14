<?php

namespace App\Controllers\Admin\visitor_fees;

use App\Controllers\AdminBaseController;
use Config\Database;

class Visitor_fees_control extends AdminBaseController
{
    public function __construct()
    {
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        check_admin_login();
    }

    public function index_get()
    {
        $this->allowed('list_module');
        $db = Database::connect();
        $search = trim((string) $this->request->getGet('q'));
        $editId = (int) $this->request->getGet('visitor_id');
        $query = $db->table('login_master as visitor')
            ->select('visitor.id, visitor.first_name, visitor.last_name, visitor.email, '
                .'visitor.profession, visitor.visit_date, visitor.created_by, '
                .'ad.visit_at, ad.event_title, ad.admission_status, ad.fee_amount, ad.fee_status, '
                .'ad.payment_method, ad.payment_url, ad.invoice_number, ad.paid_at, ad.host_registration_id, '
                .'host.first_name as host_first, host.last_name as host_last')
            ->join('visitor_admissions as ad', 'ad.visitor_id = visitor.id', 'left')
            ->join('login_master as host', 'host.id = visitor.created_by', 'left')
            ->where('visitor.role_type', 8)->where('visitor.is_deleted', 0);
        if ($search !== '') {
            $query->groupStart()->like('visitor.first_name', $search)
                ->orLike('visitor.last_name', $search)->orLike('visitor.email', $search)
                ->orLike('visitor.profession', $search)->orLike('ad.invoice_number', $search)
                ->groupEnd();
        }
        $rows = $query->orderBy('visitor.id', 'DESC')->limit(50)->get()->getResultArray();
        $edit = null;
        if ($editId > 0) {
            foreach ($rows as $row) if ((int) $row['id'] === $editId) $edit = $row;
            if (!$edit) {
                $edit = $db->table('login_master as visitor')
                    ->select('visitor.id, visitor.first_name, visitor.last_name, visitor.visit_date, '
                        .'ad.visit_at, ad.event_title, ad.admission_status, ad.fee_amount, ad.fee_status, '
                        .'ad.payment_method, ad.payment_url, ad.invoice_number, ad.paid_at, ad.host_registration_id')
                    ->join('visitor_admissions as ad', 'ad.visitor_id = visitor.id', 'left')
                    ->where('visitor.id', $editId)->where('visitor.role_type', 8)
                    ->where('visitor.is_deleted', 0)->get()->getRowArray();
            }
        }
        $this->load->view('admin/include/template', array(
            'title' => 'Visitor Fees', 'main_content' => 'admin/visitor_fees/list',
            'rows' => $rows, 'edit' => $edit, 'search' => $search,
            'can_edit' => !empty($this->visitors['edit_module']),
            'notice' => $this->session->flashdata('visitor_fee_notice')
        ));
    }

    public function save_post()
    {
        $this->allowed('edit_module');
        $id = (int) $this->request->getPost('visitor_id');
        $db = Database::connect();
        $visitor = $db->table('login_master')->select('id, visit_date, created_by')
            ->where('id', $id)->where('role_type', 8)->where('is_deleted', 0)
            ->get()->getRowArray();
        if (!$visitor) return $this->back('Visitor not found.');

        $amount = trim((string) $this->request->getPost('fee_amount'));
        $status = strtolower(trim((string) $this->request->getPost('fee_status')));
        $admission = strtolower(trim((string) $this->request->getPost('admission_status')));
        $event = trim((string) $this->request->getPost('event_title'));
        $method = trim((string) $this->request->getPost('payment_method'));
        $invoice = trim((string) $this->request->getPost('invoice_number'));
        $url = trim((string) $this->request->getPost('payment_url'));
        $visitInput = trim((string) $this->request->getPost('visit_at'));
        $visit = $visitInput !== '' ? $this->dateTime($visitInput) : null;
        $paidInput = trim((string) $this->request->getPost('paid_at'));
        $paid = $paidInput !== '' ? $this->dateTime($paidInput) : null;
        if (!preg_match('/^\d{1,10}(\.\d{1,2})?$/', $amount)
            || !in_array($status, array('unrecorded', 'pending', 'paid', 'exempt'), true)
            || !in_array($admission, array('registered', 'admitted', 'rejected'), true)
            || mb_strlen($event) > 180 || mb_strlen($method) > 60 || mb_strlen($invoice) > 80
            || mb_strlen($url) > 500 || ($url !== '' && (!$this->validPaymentUrl($url)))
            || ($visitInput !== '' && !$visit) || ($paidInput !== '' && !$paid)
            || (in_array($status, array('pending', 'paid'), true) && (float) $amount <= 0)
            || (in_array($status, array('unrecorded', 'exempt'), true) && (float) $amount != 0)
            || ($status === 'paid' && $method === '')) {
            return $this->back('Check the amount, status, visit date and payment details.', $id);
        }
        $db->transStart();
        $old = $db->query('SELECT * FROM visitor_admissions WHERE visitor_id = ? FOR UPDATE', array($id))->getRowArray();
        if (!empty($old['host_registration_id']) && $admission === 'admitted' && $old['request_status'] !== 'accepted') {
            $db->transRollback();
            return $this->back('Approve the guest request in Visitors before marking the guest admitted.', $id);
        }
        $now = (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata')))->format('Y-m-d H:i:s');
        if ($status === 'paid' && !$paid) $paid = $old && $old['fee_status'] === 'paid' ? $old['paid_at'] : $now;
        $fields = array(
            'visitor_id' => $id, 'visit_at' => $visit ?: $visitor['visit_date'].' 00:00:00',
            'event_title' => $event ?: null, 'admission_status' => $admission,
            'fee_amount' => $amount, 'fee_status' => $status,
            'payment_method' => $status === 'paid' ? $method : null,
            'payment_url' => $status === 'pending' && $url !== '' ? $url : null,
            'invoice_number' => $invoice ?: null,
            'paid_at' => $status === 'paid' ? $paid : null,
            'updated_at' => $now, 'updated_by' => (int) $this->admin_session['id']
        );
        if (!empty($old['host_registration_id'])) {
            unset($fields['visit_at'], $fields['event_title']);
        }
        if ($old) $db->table('visitor_admissions')->where('visitor_id', $id)->update($fields);
        else {
            $fields['created_at'] = $now;
            $db->table('visitor_admissions')->insert($fields);
        }
        $noticeId = 0;
        $hostId = (int) $visitor['created_by'];
        if (empty($old['host_registration_id']) && $hostId && $admission !== 'registered' && $admission !== ($old['admission_status'] ?? null)) {
            $notice = new \App\Libraries\MemberNotification();
            $decision = $admission === 'admitted' ? 'accepted' : 'rejected';
            $kind = 'guest_'.$decision;
            $title = 'Guest request '.$decision;
            $message = 'Your guest invitation was '.$decision.'.';
            $noticeId = $notice->record($db, $hostId, $kind, $title, $message, $id, $fields['updated_by'],
                'admission:'.bin2hex(random_bytes(8)));
        }
        if (!$db->transComplete()) return $this->back('Visitor admission could not be saved.', $id);
        if ($noticeId) $notice->push($noticeId, $hostId, $kind, $title, $message, $id);
        return $this->back('Visitor admission and fee saved.', $id);
    }

    private function dateTime($value)
    {
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', (string) $value,
            new \DateTimeZone('Asia/Kolkata'));
        return $date && $date->format('Y-m-d\TH:i') === $value
            ? $date->format('Y-m-d H:i:s') : null;
    }

    private function validPaymentUrl($url)
    {
        return filter_var($url, FILTER_VALIDATE_URL) && strtolower((string) parse_url($url, PHP_URL_SCHEME)) === 'https';
    }

    private function allowed($right)
    {
        if (empty($this->admin_session['id']) || empty($this->visitors[$right])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }

    private function back($message, $id = 0)
    {
        $this->session->set_flashdata('visitor_fee_notice', $message);
        $url = site_url('admin/visitor_fees');
        if ($id) $url .= '?visitor_id='.$id;
        return redirect()->to($url);
    }
}
