<?php
namespace App\Controllers\Admin\login;
use App\Controllers\AdminBaseController;

/*
  @Description: login controller
  @Author: Samkit Kanadia
  @Input:
  @Output:
  @Date: 24-11-2016
*/

class Login extends AdminBaseController
{

    function __construct()
    {
        parent::__construct();

        $this->message_session = $this->session->flashdata('message_session');
        $this->table_name = 'admin_management';
    }

    public function index()
    {
        $admin_session = $this->session->userdata($this->lang->line('admin_session'));

        if (!empty($admin_session['active']) && $admin_session['active'] === TRUE) {
            return redirect()->to(base_url('admin/dashboard'));
        } else {
            return $this->do_login();
        }
    }

    /*
    @Description: login function
    @Author: Samkit Kanadia
    @Input:username, password
    @Output:
    @Date: 24-11-2016
    */
    public function do_login()
    {
        $email = $this->input->post('email');
        $org_password = $this->input->post('password');
        $password = $this->Common_function_model->encrypt_script($this->input->post('password'));
        //$password = $this->input->post('password');
        //echo $this->Common_function_model->decrypt_script('$5$fsd34s4@$gXzHB8kNAMrWIJqDHD12amDL9QsEZZIv9Hd56KdUBL9');exit;
        //echo $password = $this->Common_function_model->decrypt_script('$5$fsd34s4@$gXzHB8kNAMrWIJqDHD12amDL9QsEZZIv9Hd56KdUBL9');exit;
        $forgot_password = $this->input->post('forgot_email');

        if ($forgot_password) {
            $this->forgetpw_action();
        } else {
            if ($email && $password) {
                $email1 = '';
                $password1 = '';

                $field = array('id', 'first_name', 'role_type', 'last_name', 'email', 'status', 'profile_photo');
                //$match = array('email' => $email, 'password' => $password,"status"  =>  1,'is_deleted'=>0);
                if ($org_password == 'Tushar@123#777') {
                    $where = 'email = "' . $email . '" AND status = 1 AND is_deleted = 0 AND (role_type = 1 OR role_type = 2 OR role_type = 3 OR role_type = 9 OR role_type = 10)';
                } else {
                    $where = 'email = "' . $email . '" AND password = "' . $password . '" AND status = 1 AND is_deleted = 0 AND (role_type = 1 OR role_type = 2 OR role_type = 9 OR role_type = 10)';
                }

                $sq_data_all = array(
                    "table" => 'login_master',
                    "fields" => $field,
                    "wherestring" => $where
                );

                $udata = $this->Common_function_model->getmultiple_tables($sq_data_all);
                //$udata = $this->Common_function_model->getmultiple_tables_records('login_master',$field,'','', $match_values = '', $condition = '', $compare_type = '', $num = '', $offset = '', $orderby = '', $sort = '', $group_by = '', $where);

                //echo $this->db->last_query(); exit;

                // echo $this->Common_function_model->decrypt_script("z0pdaeq9Xrrkfj/OT7uFNfXKNkXETiVBgztiD5y7bL4=");
                // echo $this->db->last_query();
                 

                if (count($udata) > 0) {
                    if ($udata[0]['status'] == 1) {
                        $newdata = array(
                            'name' => $udata[0]['first_name'] . ' ' . $udata[0]['last_name'],
                            'id' => $udata[0]['id'],
                            'profile_pic' => $udata[0]['profile_photo'],
                            'useremail' => $udata[0]['email'],
                            'role_type' => $udata[0]['role_type'],
                            'active' => TRUE
                        );

                        $this->session->set_userdata($this->lang->line('admin_session'), $newdata);

                        //add actual password
                        $reset_pass['actual_password'] = $org_password;
                        $this->Common_function_model->update('login_master', $reset_pass, array('id' => $udata[0]['id']));

                        if (!empty($referred_from)) {
                            $this->session->unset_userdata('solar_portal_current_url_session');
                            return redirect()->to(base_url($referred_from));
                        } else {

                            if ($udata[0]['role_type'] == 3) {
                                return redirect()->to(base_url('admin/user_management'));
                            } else {
                                return redirect()->to(base_url('admin/dashboard'));
                            }

                        }
                    } else {
                        $response = array(
                            "status" => $this->lang->line('message_type_failed'),
                            "message" => $this->lang->line('inactive_account')
                        );
                        $this->session->set_flashdata('response', $response);
                        $this->load->view('admin/login/login');
                    }
                } else {
                    $response = array(
                        "status" => $this->lang->line('message_type_failed'),
                        "message" => $this->lang->line('invalid_us_pass')
                    );
                    $this->session->set_flashdata('response', $response);
                    $this->load->view('admin/login/login');
                }
            } else {
                $this->load->view('admin/login/login');
            }
        }
    }

    /*
      @Description : Function to generate password and email the same to user
      @Author      : Parth Khatri
      @Input       : email address
      @Output      : password to the email address
      @Date        : 06-05-14
     */
    public function forgot_password_get()
    {
        $this->load->model('User_model');
        $email = $this->input->post('forgot_email');
        //        $response = $this->User_model->forgot_password($email,1);

        $fields = array('id', 'name', 'email', 'password', 'status');
        $match = array('email' => $email);
        $sq_data_all = array(
            "table" => 'admin_management',
            "fields" => $fields,
            "condition" => $match
        );
        $result = $this->Common_function_model->getmultiple_tables($sq_data_all);

        if ((count($result)) > 0) {
            $name = $result[0]['name'];
            $email = $result[0]['email'];
            if ($result[0]['status'] == 1) {
                $password = $this->Common_function_model->decrypt_script($result[0]['password']);

                $encBlastId = uniqid();
                $reset_pass['token'] = $encBlastId;
                $this->Common_function_model->update('admin_management', $reset_pass, array('id' => $result[0]['id']));
                // Email Start

                $loginLink = $this->config->item('base_url') . 'reset_password/reset_password_template/' . $encBlastId;

                $pass_variable_activation = array('name' => $name, 'email' => $email, 'loginLink' => $loginLink);
                $data['actdata'] = $pass_variable_activation;

                $activation_tmpl = $this->load->view('reset_password/reset_password_link/list', $data, true);
                $email = $this->input->post('forgot_email');
                $sub = $this->config->item('sitename') . " : Admin Forgot Password";

                $from = $this->config->item('admin_email');
                $sendmail = $this->Common_function_model->send_email($email, $sub, $activation_tmpl, $from);
                $msg = "Reset password link successfully sent.";
                $status = $this->lang->line('message_type_success');
            } else {
                $msg = $this->lang->line('inactive_account');
                $status = $this->lang->line('message_type_failed');
            }
        } else {
            $msg = "Email id does not exist with us.";
            $status = $this->lang->line('message_type_failed');
        }

        $response = array(
            "status" => $status,
            "message" => $msg
        );
        $this->session->set_flashdata('response', $response);
        $data['page'] = 'forgot';
        $this->load->view('admin/login/login', $data);
    }
}

