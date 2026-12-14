<?php

namespace App\Controllers\Admin\income_activity_management;

use App\Controllers\AdminBaseController;
use Config\Database;

class Income_activity_management_control extends AdminBaseController
{
    private $categories = array('referral_fees', 'membership_dues', 'event_royalties', 'other');

    public function index()
    {
        $this->allowed('list_module');
        $search = trim((string) $this->request->getGet('q'));
        $userId = (int) $this->request->getGet('user_id');
        $page = max(1, (int) ($this->request->getGet('page') ?: 1));
        $db = Database::connect();
        $query = $db->table('member_income_entries as income')
            ->select('income.*, user.first_name, user.last_name, user.email')
            ->join('login_master as user', 'user.id = income.user_id', 'left')
            ->where('income.status !=', 'voided');
        if ($userId > 0) $query->where('income.user_id', $userId);
        if ($search !== '') {
            $query->groupStart()->like('income.title', $search)
                ->orLike('income.counterparty_name', $search)
                ->orLike('income.invoice_number', $search)
                ->orLike('user.email', $search)->groupEnd();
        }
        $total = $query->countAllResults(false);
        $rows = $query->orderBy('income.recorded_at', 'DESC')->orderBy('income.id', 'DESC')
            ->limit(30, ($page - 1) * 30)->get()->getResultArray();
        $target = null;
        $editRow = null;
        if ($userId > 0) {
            $target = $db->table('member_income_targets')->select('monthly_target')
                ->where('user_id', $userId)->get()->getRowArray();
        }
        $editId = (int) $this->request->getGet('edit_id');
        if ($editId > 0 && !empty($this->user_module['edit_module'])) {
            $editRow = $db->table('member_income_entries')->where('id', $editId)
                ->where('status !=', 'voided')->get()->getRowArray();
        }
        $this->load->view('admin/include/template', array(
            'title' => 'Income Activity', 'main_content' => 'admin/income_activity_management/list',
            'rows' => $rows, 'total' => $total, 'page' => $page,
            'search' => $search, 'user_id' => $userId, 'target' => $target, 'edit_row' => $editRow,
            'categories' => $this->categories,
            'can_add' => !empty($this->user_module['add_module']),
            'can_edit' => !empty($this->user_module['edit_module']),
            'can_delete' => !empty($this->user_module['delete_module']),
            'notice' => $this->session->flashdata('income_notice')
        ));
    }

    public function save_post()
    {
        $id = (int) $this->request->getPost('id');
        $this->allowed($id ? 'edit_module' : 'add_module');
        $db = Database::connect();
        $old = null;
        if ($id) {
            $old = $db->table('member_income_entries')->where('id', $id)->get()->getRowArray();
            if (!$old || $old['status'] === 'voided') return $this->back('Income entry not found.');
        }
        $userId = $old ? (int) $old['user_id'] : (int) $this->request->getPost('user_id');
        $user = $db->table('login_master')->select('id')->where('id', $userId)
            ->where('is_deleted', 0)->get()->getRowArray();
        $category = (string) $this->request->getPost('category');
        $title = trim((string) $this->request->getPost('title'));
        $counterparty = trim((string) $this->request->getPost('counterparty_name'));
        $invoice = trim((string) $this->request->getPost('invoice_number'));
        $amount = trim((string) $this->request->getPost('amount'));
        $status = (string) $this->request->getPost('status');
        $method = trim((string) $this->request->getPost('payment_method'));
        $notes = trim((string) $this->request->getPost('notes'));
        $recordedAt = $this->dateTime($this->request->getPost('recorded_at'));
        $settledInput = trim((string) $this->request->getPost('settled_at'));
        $settledAt = $settledInput !== '' ? $this->dateTime($settledInput) : null;
        if (!$user || !in_array($category, $this->categories, true)
            || $title === '' || mb_strlen($title) > 180 || $counterparty === '' || mb_strlen($counterparty) > 180
            || mb_strlen($invoice) > 80 || mb_strlen($method) > 60
            || !preg_match('/^\d{1,10}(\.\d{1,2})?$/', $amount) || (float) $amount <= 0
            || !in_array($status, array('pending', 'collected'), true) || !$recordedAt
            || ($settledInput !== '' && !$settledAt)
            || ($status === 'collected' && $settledAt && $settledAt < $recordedAt)) {
            return $this->back('Check the member ID, amount, date, and income details.');
        }
        $now = date('Y-m-d H:i:s');
        if ($status === 'collected' && !$settledAt) {
            if ($old && $old['status'] === 'collected') $settledAt = $old['settled_at'];
            else $settledAt = $old ? $now : $recordedAt;
        }
        $fields = array(
            'user_id' => $userId, 'category' => $category, 'title' => $title,
            'counterparty_name' => $counterparty, 'invoice_number' => $invoice ?: null,
            'amount' => $amount, 'status' => $status,
            'payment_method' => $method ?: null, 'recorded_at' => $recordedAt,
            'settled_at' => $status === 'collected' ? $settledAt : null,
            'notes' => $notes ?: null,
            'updated_by' => (int) $this->admin_session['id'], 'updated_at' => $now
        );
        if ($old) {
            $db->table('member_income_entries')->where('id', $id)->update($fields);
        } else {
            $fields['created_by'] = (int) $this->admin_session['id'];
            $fields['created_at'] = $now;
            $db->table('member_income_entries')->insert($fields);
        }
        return $this->back($old ? 'Income entry updated.' : 'Income entry added.', $userId);
    }

    public function delete_post()
    {
        $this->allowed('delete_module');
        $id = (int) $this->request->getPost('id');
        $db = Database::connect();
        $row = $db->table('member_income_entries')->select('user_id')->where('id', $id)
            ->where('status !=', 'voided')->get()->getRowArray();
        if (!$row) return $this->back('Income entry not found.');
        $db->table('member_income_entries')->where('id', $id)
            ->where('status !=', 'voided')->delete();
        if ($db->affectedRows() !== 1) return $this->back('Income entry not found.', (int) $row['user_id']);
        return $this->back('Income entry deleted.', (int) $row['user_id']);
    }

    public function target_post()
    {
        $this->allowed('edit_module');
        $userId = (int) $this->request->getPost('user_id');
        $amount = trim((string) $this->request->getPost('monthly_target'));
        $db = Database::connect();
        $user = $db->table('login_master')->select('id')->where('id', $userId)
            ->where('is_deleted', 0)->get()->getRowArray();
        if (!$user || !preg_match('/^\d{1,10}(\.\d{1,2})?$/', $amount)) {
            return $this->back('Provide a valid member ID and monthly target.');
        }
        $db->table('member_income_targets')->replace(array(
            'user_id' => $userId, 'monthly_target' => $amount,
            'updated_by' => (int) $this->admin_session['id'],
            'updated_at' => date('Y-m-d H:i:s')
        ));
        return $this->back('Monthly income target saved.', $userId);
    }

    private function dateTime($value)
    {
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', (string) $value,
            new \DateTimeZone('Asia/Kolkata'));
        return $date && $date->format('Y-m-d\TH:i') === $value
            ? $date->format('Y-m-d H:i:s') : null;
    }

    private function allowed($right)
    {
        if (empty($this->admin_session['id']) || empty($this->user_module[$right])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }

    private function back($message, $userId = null)
    {
        $this->session->set_flashdata('income_notice', $message);
        $url = site_url('admin/income_activity_management');
        if ($userId) $url .= '?user_id='.(int) $userId;
        return redirect()->to($url);
    }
}
