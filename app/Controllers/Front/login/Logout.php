<?php
namespace App\Controllers\Front\login;
use App\Controllers\BaseController; 

/*
  @Description: Logut controller
  @Author: Samkit Kanadia   
  @Date: 24-11-2016
*/
	
	class Logout extends BaseController
	{
            public function index()
            {
                $user_session = $this->session->userdata($this->lang->line('user_session'));
                
                if($user_session['active']==TRUE)
                {
                    $this->session->unset_userdata($this->lang->line('user_session'));
                    $this->session->unset_userdata('name');
                    $this->session->unset_userdata('id');
                    $this->session->unset_userdata('useremail');
                    $this->session->unset_userdata('active');
                    $this->session->unset_userdata($this->lang->line('user_session'));
                    redirect('user/login');
                }
                else
                    redirect('user/login');
            }
	}

