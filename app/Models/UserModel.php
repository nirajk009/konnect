<?php

namespace App\Models;

use App\Models\CommonFunctionModel;

#[ \AllowDynamicProperties ]
class UserModel extends BaseModel
{
    public $table_name = 'user_master';
    public $common_function_model;

    public function __construct()
    {
        parent::__construct();
        $this->common_function_model = new CommonFunctionModel();
    }

    public function change_password($id, $password, $new_password)
    {
        $field = ['id', 'email_id', 'password'];
        $match = ['id' => $id];
        $sq_data_all = ["table" => 'user_master', "fields" => $field, "condition" => $match];
        $get_data = $this->common_function_model->getmultiple_tables($sq_data_all);

        if (!empty($get_data) && password_verify($password, $get_data[0]['password'])) {
            $cdata['password'] = password_hash($new_password, PASSWORD_BCRYPT);
            $match = ['id' => $id];
            $this->common_function_model->update('user_master', $cdata, $match);

            $response['status'] = 'SUCCESS';
            $response['msg'] = 'Password changed successfully.';
            $response['status_code'] = 200;
        } else {
            $response['status'] = 'SUCCESS';
            $response['msg'] = 'Invalid old password.';
            $response['errors'] = 'Invalid old password.';
            $response['status_code'] = 200;
        }

        return $response;
    }

    public function forgot_password($email1, $from = 0)
    {
        $sql = "SELECT id, email_id, CONCAT(first_name, ' ', last_name) as full_name FROM user_master WHERE email_id = '" . $this->db->escapeString(trim($email1)) . "' AND status = 1 LIMIT 1";
        $q = $this->db->query($sql);
        $result = $q ? $q->row() : null;

        if (!empty($result)) {
            $name = !empty($result->full_name) ? $result->full_name : '';
            $email = $result->email_id;
            $encBlastId = urlencode(base64_encode($result->id));

            $this->common_function_model->update("user_master", ['is_forgot_password' => '1'], ['id' => $result->id]);

            $response['status'] = 'SUCCESS';
            $response['msg'] = 'Reset link sent successfully.';
        } else {
            $response['status'] = 'FAILED';
            $response['msg'] = 'Incorrect email address.';
        }
        return $response;
    }

    public function get_days($flag = 'total', $is_dummy = 0)
    {
        $date = date('Y-m-d');
        $startdate = date('d-m-Y', strtotime('-30 days', strtotime($date)));
        $day = [];
        $total = "0";
        for ($i = 1; $i <= 30; $i++) {
            $day1 = [
                'day' => date('d-m-Y', strtotime('+' . $i . ' days', strtotime($startdate))),
                $flag => $total,
                'date' => date('d', strtotime('+' . $i . ' days', strtotime($startdate)))
            ];
            $day[$i] = (object)$day1;
            if ($is_dummy == 1) {
                $total = $total + 5;
            }
        }
        return $day;
    }

    public function get_month($flag = 'total', $is_dummy = 0)
    {
        $date = date('Y-m-d');
        $startdate = date('d-m-Y', strtotime('-12 months', strtotime($date)));
        $day = [];
        $total = "0";
        for ($i = 1; $i <= 12; $i++) {
            $m = date('d-m-Y', strtotime('+' . $i . ' months', strtotime($startdate)));
            $day1 = [
                'day' => $m,
                $flag => $total,
                'month' => date('m', strtotime($m))
            ];
            $day[$i] = (object)$day1;
            if ($is_dummy == 1) {
                $total = $total + 5;
            }
        }
        return $day;
    }

    public function get_week($flag = 'total', $is_dummy = 0)
    {
        $date = date('Y-m-d');
        $startdate = date('d-m-Y', strtotime('-6 months', strtotime($date)));
        $startdate = date('d-m-Y', strtotime('+15 days', strtotime($startdate)));
        $day = [];
        $total = "0";
        for ($i = 1; $i <= 24; $i++) {
            $m = date('d-m-Y', strtotime('+' . $i . ' Week', strtotime($startdate)));
            $day1 = [
                'day' => $m,
                $flag => $total,
                'week' => $i
            ];
            $day[$i] = (object)$day1;
            if ($is_dummy == 1) {
                $total = $total + 5;
            }
        }
        return $day;
    }
}
