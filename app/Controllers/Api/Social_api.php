<?php
namespace App\Controllers\Api;
use App\Controllers\ApiBaseController;
/*
    @Description        :Entity WS controller
    @Author             :Samkit Kanadia
    @Date               :23-06-2018
*/

//require_once APPPATH . 'third_party/PaypalPayouts/PaypalPayouts.php';

class Social_api extends ApiBaseController {
  function __construct() {
        parent::__construct();
        set_time_limit(0);
    }

}

