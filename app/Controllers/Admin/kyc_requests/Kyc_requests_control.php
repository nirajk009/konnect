<?php

namespace App\Controllers\Admin\kyc_requests;

use App\Controllers\AdminBaseController;
use App\Libraries\KycRequest;
use CodeIgniter\Exceptions\PageNotFoundException;
use Config\Database;

class Kyc_requests_control extends AdminBaseController
{
    private function checkAccess()
    {
        $admin = (int) ($this->admin_session['id'] ?? 0);
        if (!$admin || empty($this->user_module['list_module']) || empty($this->user_module['edit_module'])
            || !Database::connect()->table('login_master')->where('id', $admin)->where('status', 1)
                ->where('is_deleted', 0)->whereIn('role_type', array(1, 2))->countAllResults()) {
            throw PageNotFoundException::forPageNotFound();
        }
        $this->response->setHeader('Cache-Control', 'private, no-store');
    }

    private function requests()
    {
        return Database::connect()->table('kyc_requests as r')
            ->select('r.*, member.first_name, member.last_name, member.email')
            ->join('login_master as member', 'member.id = r.user_id')
            ->where('member.is_deleted', 0);
    }

    public function index_get()
    {
        $this->checkAccess();
        $status = $this->request->getGet('status');
        if (!in_array($status, array('approved', 'rejected'), true)) $status = 'pending';
        $page = max(1, (int) $this->request->getGet('page'));
        $rows = $this->requests()->where('r.status', $status)->orderBy('r.id', 'DESC')
            ->limit(26, ($page - 1) * 25)->get()->getResultArray();
        $this->load->view('admin/include/template', array(
            'title' => 'Re-KYC Requests', 'main_content' => 'admin/kyc_requests/list',
            'requests' => array_slice($rows, 0, 25), 'status' => $status, 'page' => $page,
            'has_more' => count($rows) > 25, 'labels' => KycRequest::LABELS,
            'notice' => session()->getFlashdata('kyc_notice'), 'error' => session()->getFlashdata('kyc_error')
        ));
    }

    private function pendingRequest()
    {
        $id = (int) $this->request->getGet('id');
        $row = $this->requests()->where('r.id', $id)->where('r.status', 'pending')->get()->getRowArray();
        if (!$row) throw PageNotFoundException::forPageNotFound();
        $row['documents'] = json_decode($row['documents'], true);
        return $row;
    }

    public function review_get()
    {
        $this->checkAccess();
        $row = $this->pendingRequest();
        if (!session()->get('kyc_review_token')) {
            session()->set('kyc_review_token', bin2hex(random_bytes(24)));
        }
        $this->load->view('admin/include/template', array(
            'title' => 'Review Re-KYC', 'main_content' => 'admin/kyc_requests/review',
            'submission' => $row, 'labels' => KycRequest::LABELS,
            'previous' => json_decode($row['previous_documents'], true),
            'form_token' => session()->get('kyc_review_token')
        ));
    }

    public function document_get()
    {
        $this->checkAccess();
        $row = $this->pendingRequest();
        $field = $this->request->getGet('field');
        if (!is_string($field) || !isset(KycRequest::LABELS[$field], $row['documents'][$field])) {
            throw PageNotFoundException::forPageNotFound();
        }
        $file = KycRequest::directory().basename($row['documents'][$field]);
        if (!is_file($file)) throw PageNotFoundException::forPageNotFound();
        return $this->response->setContentType('image/jpeg')->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody(file_get_contents($file));
    }

    public function decide_post()
    {
        $this->checkAccess();
        $token = session()->get('kyc_review_token');
        $posted = $this->request->getPost('form_token');
        if (!is_string($token) || !is_string($posted) || !hash_equals($token, $posted)) {
            return $this->response->setStatusCode(403)->setBody('Reload the review page and try again.');
        }
        $id = filter_var($this->request->getPost('id'), FILTER_VALIDATE_INT);
        $decision = $this->request->getPost('decision');
        $reason = $this->request->getPost('reason') ?? '';
        if (!$id || $id < 1 || !in_array($decision, array('approved', 'rejected'), true)
            || !is_string($reason) || mb_strlen($reason) > 500) {
            return $this->response->setStatusCode(400)->setBody('Check the request, decision and reason.');
        }
        try {
            KycRequest::decide($id, (int) $this->admin_session['id'], $decision, trim($reason));
            session()->setFlashdata('kyc_notice', 'Request #'.$id.' '.$decision.'.');
        } catch (\DomainException $error) {
            session()->setFlashdata('kyc_error', $error->getMessage());
        } catch (\Throwable $error) {
            session()->setFlashdata('kyc_error', 'Could not save the decision. Please try again.');
        }
        return redirect()->to(site_url('admin/kyc_requests'));
    }
}
