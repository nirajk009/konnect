<?php
namespace App\Controllers\Admin\change_password;
use App\Controllers\AdminBaseController;

/*
  @Description: tips controller
  @Author: Parag Joshi
  @Date: 14-04-17
 */

class Change_password_control extends AdminBaseController 
{
    function __construct() 
    {        
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        $this->load->model('Common_function_model');
        $this->user_type  = 'admin';
        $this->viewName = $this->router->uri->segments[2];
        $this->page_title = $this->lang->line('cg_pwd');
    }

    /*
      @Description: Function for Get password
      @Author: Parag Joshi
      @Date: 14-04-17
     */

    public function index_get() 
    {
        $id = $this->session->userdata($this->lang->line('admin_session'));
        $data["title"] = "Change Password";
        $data['main_content'] = "admin/" . $this->viewName . "/change_password";
        $data['footer_content'] = "admin/" . $this->viewName . "/change_password_js";
        $this->load->view('admin/include/template', $data);
    }

    /*
      @Description: Function for Update password
      @Author: Parag Joshi
      @Input: - Update details of password
      @Output: - List with updated password details
      @Date: 14-04-2017
     */

    public function admin_change_password_post() 
    {
        $this->load->library('form_validation');
        if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') === 'submitForm') 
        {

            $this->form_validation->set_rules('oldpassword', 'Old password', 'trim|required|callback_check_old_password');
            $this->form_validation->set_rules('password', 'Password', 'trim|required|matches[cpassword]');
            $this->form_validation->set_rules('cpassword', 'Confirm password', 'trim|required');

            if ($this->form_validation->run() == FALSE) 
            {
                $data['main_content'] = $this->user_type . '/' . $this->viewName . "/change_password";
                $data['footer_content'] = $this->user_type . '/' . $this->viewName . "/change_password_js";
                $this->load->view($this->user_type.'/include/template', $data);
            }
            else 
            {
                $id = $this->admin_session['id'];
                $password = $this->Common_function_model->encrypt_script($this->input->post('oldpassword'));

                $fields = array('id','email');
                $match = array('id'=>$id, 'password'=>$password);
                $sq_data_all = array
                (
                "table" => 'login_master',
                "fields" => $fields,
                "condition" => $match
                );
                $result = $this->Common_function_model->getmultiple_tables($sq_data_all);

                if (!empty($result) && count($result) > 0) 
                {            
                    $cdata['password'] = $this->Common_function_model->encrypt_script($this->input->post('password'));

                    $match = array('id'=>$id);
                    $update = $this->Common_function_model->update('login_master',$cdata,$match);

                    //$this->session->set_userdata('change_password_session', $this->lang->line('password_change_succ'));
                    $response = array(
                        "status" => $this->lang->line('message_type_success'),
                        "message" => $this->lang->line('password_change_succ')
                    );
                    $this->session->set_userdata('change_password_session', $response);
                    redirect('admin/' . $this->viewName);
                } 
                else 
                {
                    //$this->session->set_userdata('change_password_session', $this->lang->line('invalid_old_password'));
                    $response = array(
                        "status" => $this->lang->line('message_type_failed'),
                        "message" => $this->lang->line('invalid_old_password')
                    );
                    $this->session->set_userdata('change_password_session', $response);

                    //$this->session->userdata('change_password_session');
                    //print_r($session_data);exit;
                    redirect('admin/' . $this->viewName);
                }
            }

        } else {
            $response = array(
            "status" => $this->lang->line('message_type_failed'),
            "message" => $this->lang->line('common_error_msg')
            );
            $this->session->set_flashdata('change_password_session', $response);
            redirect($this->user_type.'/'.$this->viewName);
        }
    }

    function check_old_password(){

        $id = $this->admin_session['id'];
        $old_password = $this->input->post("oldpassword");
        $old_password = $this->Common_function_model->encrypt_script($old_password);
        
        $match = array('id'=>$id, 'password'=>$old_password);
        $fields = array('id','email');
        $sq_data_all = array
        (
        "table" => 'login_master',
        "fields" => $fields,
        "condition" => $match
        );
        $result = $this->Common_function_model->getmultiple_tables($sq_data_all);

        if(empty($result)){
            $this->form_validation->set_message('check_old_password', "Old password is not valid");
            return false;
        }   
        else{
            return true;
        }     
    }
}

