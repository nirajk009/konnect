<?php
namespace App\Controllers\Admin\remove_devicetoken;
use App\Controllers\AdminBaseController;

/*
  @Description: User controller
  @Author: Samkit Kanadia
  @Input:
  @Output:
  @Date: 4-7-2018
 */

class Remove_devicetoken_control extends AdminBaseController {

    function __construct() {
        parent::__construct();
    }

    public function index_get(){

      $this->Common_function_model->delete("user_login_token",'token != ""');

      echo "Device token deleted succesfully.";
    }
}

