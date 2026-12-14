<?php
namespace App\Controllers\Front;
use App\Controllers\BaseController;
/*
    @Description: Deep-linking Controller
    @Author: Arun Baghel
    @Date: 27-11-2017
*/

class Invitation extends BaseController {

    function __construct() {
        parent::__construct();
        
        $this->load->model('common_function_model');
    }

    public function index() 
    {
        $this->load->view('front/include/header');
      	$this->load->view('front/home/deep_link');
        $this->load->view('front/include/footer');
    }
}

