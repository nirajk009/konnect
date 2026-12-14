<?php
namespace App\Controllers\Front\login;
use App\Controllers\BaseController;

/*
@Description    : Login
@Author         : Tushar Solanki
@Date           : 06-06-2020
*/

class Login_control extends BaseController
{

    function __construct()
    {
        parent::__construct();
        $this->user_session = $this->session->userdata('user_session');
        $this->message_session = $this->session->userdata('message_session');
        $this->user_type  = 'front';
        $this->viewName = $this->uri->segment(1);

        ini_set('memory_limit', '-1');
        set_time_limit(0);
    }

    /*
    @Description    : Login
    @Author         : Tushar Solanki
    @input          : slag
    @output         : Login page
    @Date           : 07-06-2020
   */

    public function index()
    {
        $data['main_content'] = $this->user_type . "/login/list";
        $this->load->view('front/include/template', $data);    
    }

     /*
    @Description: login function
    @Author: Tushar Solanki
    @Input:username, password
    @Output:
    @Date: 07-06-2020
    */
    public function do_login()
    {
       // prd($_POST);
        $email            = $this->input->post('email');
        $password         = $this->Common_function_model->encrypt_script($this->input->post('password'));
        //$password = $this->input->post('password');
        $forgot_password  = $this->input->post('forgot_email');

        if ($forgot_password)
        {
            $this->forgetpw_action();
        }
        else
        {
            if ($email && $password)
            {
                $email1 = '';
                $password1 = '';

                $field = array('id', 'first_name','role_type','last_name','email', 'status','profile_photo','user_login');
              //  $match = array('email' => $email, 'password' => $password,"status"  =>  1, "user_login"  =>  1,'is_deleted'=>0);
                //$where = 'email = "'.$email.'" AND password = "'.$password.'" AND is_deleted = 0 AND (user_login = 2 OR user_login = 3)';
                $where = 'email = "'.$email.'" AND password = "'.$password.'" AND is_deleted = 0';
                $sq_data_all = array(
                "table" => 'login_master',
                "fields" => $field,
                "wherestring" => $where
               );

            $udata = $this->Common_function_model->getmultiple_tables($sq_data_all);
			//echo $this->db->last_query(); exit;
 
            // echo $this->Common_function_model->decrypt_script("z0pdaeq9Xrrkfj/OT7uFNfXKNkXETiVBgztiD5y7bL4=");
            // echo $this->db->last_query();
            // pr($udata);exit;

                if (count($udata) > 0)
                {
                   
                  //  $match = array('email' => $email, 'password' => $password,"status"  =>  1, "user_login"  =>  1,'is_deleted'=>0);
                    if ($udata[0]['user_login'] == 2 || $udata[0]['user_login'] == 3)
                    {
                    if ($udata[0]['status'] == 1)
                    {
                         $field = array('id');
                        $where = 'id = "'.$udata[0]['id'].'" AND expire_date > NOW()';

                        $sq_data_all = array(
                        "table" => 'login_master',
                        "fields" => $field,
                        "wherestring" => $where
                       );

                       $checkexpaire = $this->Common_function_model->getmultiple_tables($sq_data_all);
                        if (count($checkexpaire) > 0)
                        {
                                $newdata = array(
                                    'name' => $udata[0]['first_name'].' '.$udata[0]['last_name'],
                                    'id' => $udata[0]['id'],
                                    'profile_pic' =>  $udata[0]['profile_photo'],
                                    'useremail' => $udata[0]['email'],
        							'role_type'	=>	$udata[0]['role_type'],
                                    'active' => TRUE);

                                $this->session->set_userdata($this->lang->line('user_session'), $newdata);

                                // $referred_from = $this->session->userdata('solar_portal_current_url_session');

                                //  $this->session->unset_userdata('solar_portal_current_url_session');

                                if (!empty($referred_from)) {
                                    $this->session->unset_userdata('solar_portal_current_url_session');
                                    redirect($referred_from);
                                }
                                else
                                {
                                    redirect('user/dashboard');
                                }
                        }
                        else
                        {
                            $response = array(
                              "status" => $this->lang->line('message_type_failed'),
                              "message" => $this->lang->line('expaire_account')
                            );

                            $this->session->set_flashdata('response', $response);
                            
                            $data['main_content'] = $this->user_type . "/login/list";
                             $this->load->view('front/include/template', $data);  
                        }
                    }
                    else
                    {
                        $response = array(
                              "status" => $this->lang->line('message_type_failed'),
                              "message" => $this->lang->line('inactive_account')
                            );

                            $this->session->set_flashdata('response', $response);
                            
                            $data['main_content'] = $this->user_type . "/login/list";
                             $this->load->view('front/include/template', $data); 
                        
                    }
                  }
                  else
                    {
                        $response = array(
                              "status" => $this->lang->line('message_type_failed'),
                              "message" => $this->lang->line('mobile_account')
                            );

                            $this->session->set_flashdata('response', $response);
                            
                            $data['main_content'] = $this->user_type . "/login/list";
                             $this->load->view('front/include/template', $data); 
                        
                    }
                }
                else
                {
                    $response = array(
                      "status" => $this->lang->line('message_type_failed'),
                      "message" => $this->lang->line('invalid_us_pass')
                    );
                    $this->session->set_flashdata('response', $response);
                    
                    $data['main_content'] = $this->user_type . "/login/list";
                     $this->load->view('front/include/template', $data);    
                }
            }
            else
            {
                $data['main_content'] = $this->user_type . "/login/list";
                $this->load->view('front/include/template', $data);    
            }
        }
    }

    /*
      @Description : Function to generate password and email the same to user
      @Author      : Tushar Solanki
      @Input       : email address
      @Output      : password to the email address
      @Date        : 07-06-2020
     */
    public function forgot_password_get() 
    {
        $this->load->model('User_model');
        $email   = $this->input->post('forgot_email');

        $fields  = array('id', 'name', 'email', 'password','status');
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
            if($result[0]['status'] == 1)
            {
              $password = $this->Common_function_model->decrypt_script($result[0]['password']);

              $encBlastId = uniqid();
              $reset_pass['token'] = $encBlastId;
              $this->Common_function_model->update('admin_management',$reset_pass,array('id'=>$result[0]['id']));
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
            }
            else
            {
                $msg = $this->lang->line('inactive_account');
                $status = $this->lang->line('message_type_failed');
            }
        }
        else
        {
            $msg = "Email id does not exist with us.";
            $status = $this->lang->line('message_type_failed');
        }

        $response = array(
            "status" => $status,
            "message" => $msg
        );
        $this->session->set_flashdata('response', $response);
        $data['page'] = 'forgot';
        $this->load->view('user/login',$data);
    }
}

