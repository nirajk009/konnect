<?php

namespace App\Controllers\Admin\referral_management;

use App\Controllers\AdminBaseController;
use App\Libraries\BusinessReferral;
use App\Libraries\MemberNotification;
use CodeIgniter\Exceptions\PageNotFoundException;
use Config\Database;

class Referral_management_control extends AdminBaseController
{
    public function index_get()
    {
        if (!$this->allowed('list_module')) return $this->denied();
        $search = $this->request->getGet('q');
        $search = is_string($search) ? mb_substr(trim($search), 0, 100) : '';
        $status = $this->request->getGet('status');
        $approval = array_search($status, BusinessReferral::STATUSES, true);
        $query = BusinessReferral::search($this->query(), $search);
        if ($approval !== false) $query->where('brt.is_approved', $approval);
        $total = (clone $query)->countAllResults();
        $pages = max(1, (int) ceil($total / 30));
        $page = min($pages, BusinessReferral::id($this->request->getGet('page')) ?: 1);
        $rows = $query->orderBy('bpt.id', 'DESC')->limit(30, ($page - 1) * 30)->get()->getResultArray();
        return $this->load->view('admin/include/template', array(
            'title' => 'Business Referrals', 'main_content' => 'admin/referral_management/list', 'rows' => $rows,
            'search' => $search, 'status' => $approval === false ? '' : $status, 'page' => $page, 'pages' => $pages,
            'can_add' => $this->allowed('add_module'), 'can_edit' => $this->allowed('edit_module'),
            'can_delete' => $this->allowed('delete_module'), 'form_token' => $this->formToken(),
            'notice' => session()->getFlashdata('referral_notice')
        ));
    }

    public function form_get()
    {
        $id = $this->request->getGet('id');
        if (!$this->allowed($id === null ? 'add_module' : 'list_module')) return $this->denied();
        $row = $id === null ? array() : $this->find(BusinessReferral::id($id));
        return $this->showForm($row);
    }

    public function save_post()
    {
        $input = $this->request->getPost();
        $id = $input['id'] ?? null;
        if (!$this->allowed($id === null ? 'add_module' : 'edit_module') || !$this->validToken()) return $this->denied();
        $db = Database::connect();
        $row = $id === null ? array() : $this->find(BusinessReferral::id($id));
        $sender = (int) ($row['from_user_id'] ?? BusinessReferral::id($input['from_user_id'] ?? null));
        $recipient = (int) ($row['to_user_id'] ?? BusinessReferral::id($input['to_user_id'] ?? null));
        if (!$row && empty($input['referred_member_id'])) $input['new_contact'] = $input;
        try {
            if ($row && (int) $row['is_approved'] !== 1) {
                throw new \InvalidArgumentException('Only pending referrals can be edited.');
            }
            $contact = BusinessReferral::contactFields($db, $input, $recipient);
            $actor = (int) $this->admin_session['id'];
            if (!$row) {
                BusinessReferral::create($db, $sender, $recipient, $actor, $contact);
            } else {
                $updated = $this->pendingRow($db, (int) $id)->update($contact + array(
                    'modified_by' => $actor, 'modified_date' => MemberNotification::now()
                ));
                if (!$updated) throw new \RuntimeException('Referral update failed.');
                if (!$db->affectedRows() && !$this->pendingRow($db, (int) $id)->countAllResults()) {
                    throw new \InvalidArgumentException('This referral is no longer pending.');
                }
            }
        } catch (\InvalidArgumentException $error) {
            return $this->showForm($row, $input, $error->getMessage());
        } catch (\Throwable $error) {
            log_message('error', 'Could not save referral: '.$error->getMessage());
            return $this->showForm($row, $input, 'The referral could not be saved.');
        }
        return $this->back('Referral saved.');
    }

    public function delete_post()
    {
        if (!$this->allowed('delete_module') || !$this->validToken()) return $this->denied();
        $row = $this->find(BusinessReferral::id($this->request->getPost('id')));
        $id = (int) $row['id'];
        $db = Database::connect();
        $db->transBegin();
        try {
            $this->pendingRow($db, $id)->update(array('status' => 0));
            if ($db->affectedRows() !== 1) {
                $db->transRollback();
                return $this->back('Only pending referrals can be deleted.');
            }
            $db->table('business_payment_transaction')->where('id', $id)->update(array(
                'status' => 0, 'is_deleted' => 1, 'deleted_by' => (int) $this->admin_session['id'],
                'deleted_at' => MemberNotification::now()
            ));
            if (!$db->transStatus() || !$db->transCommit()) throw new \RuntimeException('Referral delete failed.');
        } catch (\Throwable $error) {
            $db->transRollback();
            log_message('error', 'Could not delete referral: '.$error->getMessage());
            return $this->back('The referral could not be deleted.');
        }
        return $this->back('Referral deleted.');
    }

    private function query()
    {
        return BusinessReferral::query(Database::connect())
            ->select("CONCAT_WS(' ', giver.first_name, giver.last_name) AS giver_name, "
                ."CONCAT_WS(' ', recipient.first_name, recipient.last_name) AS recipient_name", false)
            ->join('login_master as giver', 'giver.id = bpt.from_user_id', 'left')
            ->join('login_master as recipient', 'recipient.id = bpt.to_user_id', 'left');
    }

    private function find($id)
    {
        $row = $id ? $this->query()->where('bpt.id', $id)->get()->getRowArray() : null;
        if (!$row) throw PageNotFoundException::forPageNotFound();
        return $row;
    }

    private function pendingRow($db, $id)
    {
        return $db->table('business_refferal_transaction')->where('business_payment_id', $id)
            ->where('member_referral', 1)->where('is_approved', 1)->where('status', 1);
    }

    private function showForm($row, $input = array(), $error = null)
    {
        $fields = $row ? BusinessReferral::details($row) + array('email' => $row['referral_email'], 'phone' => $row['referral_phone'],
            'first_name' => $row['referral_name'], 'from_user_id' => $row['from_user_id'], 'to_user_id' => $row['to_user_id']) : array();
        $editable = !$row || ((int) $row['is_approved'] === 1 && $this->allowed('edit_module'));
        $members = $editable ? BusinessReferral::members(Database::connect())->select('id, first_name, last_name, company_name')
            ->orderBy('first_name')->orderBy('last_name')->get()->getResultArray() : array();
        if ($error) $this->response->setStatusCode(400);
        return $this->load->view('admin/include/template', array(
            'title' => 'Business Referrals', 'main_content' => 'admin/referral_management/form',
            'referral' => $row, 'fields' => $input + $fields, 'members' => $members, 'editable' => $editable,
            'error' => $error, 'form_token' => $this->formToken()
        ));
    }

    private function allowed($action)
    {
        return in_array((int) ($this->admin_session['role_type'] ?? 0), array(1, 2), true)
            && !empty($this->business_transaction[$action]);
    }

    private function denied()
    {
        return $this->response->setStatusCode(403)->setBody('Access denied.');
    }

    private function back($message)
    {
        session()->setFlashdata('referral_notice', $message);
        return redirect()->to(site_url('admin/referral_management'));
    }

    private function formToken()
    {
        $token = session()->get('referral_form_token');
        if (!$token) {
            $token = bin2hex(random_bytes(24));
            session()->set('referral_form_token', $token);
        }
        return $token;
    }

    private function validToken()
    {
        $token = $this->request->getPost('form_token');
        return is_string($token) && hash_equals($this->formToken(), $token);
    }
}
