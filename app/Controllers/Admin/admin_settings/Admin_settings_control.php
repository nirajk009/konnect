<?php
namespace App\Controllers\Admin\admin_settings;
use App\Controllers\AdminBaseController; 
/*
    @Description: Function to view the system settings
    @Author: Parag Joshi
    @Date: 20-04-2017
*/

class Admin_settings_control extends AdminBaseController
{	
    function __construct()
    {
        parent::__construct();
        $this->admin_session = $this->session->userdata('admin_session');
        $this->message_session = $this->session->flashdata('message_session');
        check_admin_login();
        $this->load->model('Common_function_model');
        ini_set('memory_limit', '-1');
        set_time_limit(0);

        $this->viewName   = $this->router->uri->segments[2];
        $this->user_type  = 'admin';
        $this->table_name = 'settings_master';
        $this->page_title = $this->lang->line('system_configuration');
    }
    /*
        @Description: Function to edit the system settings
        @Author: Parag Joshi
        @Date: 20-04-2017
    */
    public function index()
    {
        $params = array
                (
                    "table" => $this->table_name
                );
        $data['editRecord'] = $this->Common_function_model->getmultiple_tables($params);    
        if(!empty($data['editRecord'][0]['smtp_pass']))
        {
            $data['editRecord'][0]['smtp_pass'] = $this->Common_function_model->decrypt_script($data['editRecord'][0]['smtp_pass']);
        }
        $data['main_content'] = "admin/".$this->viewName."/add";
        $this->load->view('admin/include/template', $data);
    }
    /*
        @Description: Function to update system settings
        @Author: Parag Joshi
        @Date: 20-04-2017
    */
    public function update_data()
    {
        /*$this->db->truncate('settings_master_new');

        $post_array = $_POST;
        if(!empty($post_array))
        {
            unset($post_array['id']);
            foreach ($post_array as $key => $value) {
                $cdata['field_name']     = $key;
                $cdata['field_value']    = $value;

                $this->Common_function_model->insert('settings_master_new', $cdata);
            }
        }*/

        $id = $this->input->post('id');
        
        $cdata['sitename']                  = trim($this->input->post('sitename'));
        $cdata['address1']                  = trim($this->input->post('address1'));
        $cdata['address2']                  = trim($this->input->post('address2'));
        $cdata['contact_number']            = trim($this->input->post('contact_number'));
        $cdata['contact_email']             = trim($this->input->post('contact_email'));
        $cdata['admin_email']               = trim($this->input->post('admin_email'));
        $cdata['smtp_host']                 = trim($this->input->post('smtp_host'));
        $cdata['smtp_user']                 = trim($this->input->post('smtp_user'));
        $cdata['protocol']                  = trim($this->input->post('protocol'));
        $cdata['smtp_port']                 = trim($this->input->post('smtp_port'));
        $cdata['smtp_timeout']              = trim($this->input->post('smtp_timeout'));
        $cdata['smtp_pass']                 = $this->Common_function_model->encrypt_script(trim($this->input->post('smtp_pass')));
        $cdata['current_version']           = trim($this->input->post('current_version'));
        
        $this->Common_function_model->update('settings_master', $cdata, array('id' => $id));
        //$msg = $this->lang->line('common_edit_success_msg');
        //$this->session->set_flashdata('message_session', $msg);

        $response = array(
            "status" => $this->lang->line('message_type_success'),
            "message" => $this->lang->line('common_edit_success_msg')
        );
        $this->session->set_flashdata('message_session', $response);
        
        redirect('admin/'.$this->viewName);
    }

}

