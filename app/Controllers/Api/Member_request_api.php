<?php

namespace App\Controllers\Api;

use App\Controllers\ApiBaseController;
use App\Libraries\BusinessReferral;
use App\Libraries\MemberRequest;
use Config\Database;

class Member_request_api extends ApiBaseController
{
    public $requireVersion = false;

    public function create_post()
    {
        $db = Database::connect();
        $inviter = (int) $this->system_user_id;
        if (!BusinessReferral::members($db)->where('id', $inviter)->countAllResults()) {
            return $this->reply(403, 'Only active members can submit a request.');
        }

        $input = $this->input->post();
        $fields = array();
        foreach (array('first_name' => 50, 'last_name' => 50, 'email' => 100, 'mobile_number' => 10,
            'company_name' => 255, 'business_category' => 255, 'designation' => 255) as $key => $limit) {
            $value = $input[$key] ?? '';
            if (!is_string($value) || mb_strlen(trim($value)) > $limit || preg_match('/[<>"\x00-\x1f]/', $value)) {
                return $this->reply(400, 'Invalid '.$key.'.');
            }
            $fields[$key] = trim($value);
        }
        if (!preg_match('/^[\p{L}\p{M} .\'-]+$/u', $fields['first_name'])
            || !preg_match('/\p{L}/u', $fields['first_name'])
            || ($fields['last_name'] !== '' && !preg_match('/^[\p{L}\p{M} .\'-]+$/u', $fields['last_name']))) {
            return $this->reply(400, 'Enter a valid first name and check the last name.');
        }
        $email = strtolower($fields['email']);
        $mobile = $fields['mobile_number'];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^[0-9]{10}$/D', $mobile)) {
            return $this->reply(400, 'Enter a valid email and a 10-digit mobile number.');
        }

        // Serialize concurrent submissions so two requests cannot claim the same contact.
        $lock = $db->query("SELECT GET_LOCK('konnect_member_request', 5) AS acquired")->getRowArray();
        if (empty($lock['acquired'])) return $this->reply(503, 'Please try again shortly.');
        try {
            $duplicate = MemberRequest::contactInUse($db, $email, $mobile);
            if (!$duplicate) {
                $saved = $db->table('login_master')->insert(array(
                    'first_name' => $fields['first_name'], 'last_name' => $fields['last_name'],
                    'email' => $email, 'mobile_primary' => $mobile, 'company_name' => $fields['company_name'],
                    'profession' => $fields['designation'], 'speciality' => $fields['business_category'],
                    'parent_user' => $inviter, 'member_inviter_id' => $inviter, 'created_by' => $inviter,
                    'role_type' => 7, 'status' => 2, 'is_approved' => 0, 'is_deleted' => 0,
                    'type_of_user' => null, 'subscription_amount_paid' => 2, 'is_lead' => 2,
                    'password' => $this->Common_function_model->encrypt_script(bin2hex(random_bytes(32))),
                    'website_slug' => '', 'our_team' => 0, 'business_logo' => '', 'header_image' => '',
                    'facebook' => '', 'instagram' => '', 'twitter' => '', 'linkedin' => '', 'pinterest' => '',
                    'bank_name' => '', 'account_number' => '', 'ifsc_code' => '', 'branch_name' => ''
                ));
                $id = (int) $db->insertID();
            }
        } finally {
            $db->query("SELECT RELEASE_LOCK('konnect_member_request')");
        }
        if ($duplicate) return $this->reply(409, 'This email or mobile number is already registered or pending.');
        if (!$saved || !$id) return $this->reply(500, 'Could not save the request.');
        return $this->reply(201, 'Member submitted for admin approval.', array(
            'member_id' => $id, 'status' => 'pending', 'can_select' => false
        ));
    }

    public function mine_get()
    {
        $db = Database::connect();
        $inviter = (int) $this->system_user_id;
        $page = filter_var($this->input->get('page') ?? 1, FILTER_VALIDATE_INT);
        if (!$page || $page < 1 || $page > 1000000) return $this->reply(400, 'Invalid page.');
        $rows = $db->table('login_master')->select('id, first_name, last_name, status, created_date')
            ->where('member_inviter_id', $inviter)->where('is_deleted', 0)
            ->orderBy('id', 'DESC')->limit(21, ($page - 1) * 20)->get()->getResultArray();
        $items = array();
        foreach (array_slice($rows, 0, 20) as $row) {
            $items[] = array('member_id' => (int) $row['id'],
                'name' => trim($row['first_name'].' '.$row['last_name']),
                'status' => array(0 => 'inactive', 1 => 'active', 2 => 'pending')[$row['status']] ?? 'inactive',
                'submitted_at' => $row['created_date']);
        }
        return $this->reply(200, 'Member requests fetched.', array('items' => $items,
            'pagination' => array('page' => $page, 'per_page' => 20, 'has_more' => count($rows) > 20)));
    }

    private function reply($status, $message, $data = array())
    {
        $this->response->setHeader('Cache-Control', 'private, no-store');
        return $this->response(array('success' => $status < 400, 'status' => $status,
            'message' => $message, 'data' => $data), $status);
    }
}
