<?php
namespace App\Controllers\Admin\login;
use App\Controllers\AdminBaseController; 

/*
  @Description: Logut controller
  @Author: Samkit Kanadia   
  @Date: 24-11-2016
*/
	
class Logout extends AdminBaseController
{
    public function index()
    {
        $sessionKey = 'admin_session';
        if (function_exists('lang') && $this->lang) {
            $sessionKey = $this->lang->line('admin_session') ?: 'admin_session';
        }
        
        $this->session->unset_userdata($sessionKey);
        $this->session->unset_userdata('admin_session');
        $this->session->unset_userdata('name');
        $this->session->unset_userdata('id');
        $this->session->unset_userdata('useremail');
        $this->session->unset_userdata('active');
        
        if (method_exists($this->session, 'sess_destroy')) {
            $this->session->sess_destroy();
        }
        
        return redirect()->to(base_url('admin/login'));
    }
}

