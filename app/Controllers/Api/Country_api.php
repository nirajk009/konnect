<?php
namespace App\Controllers\Api;
use App\Controllers\ApiBaseController;
/*
    @Description        :Entity WS controller
    @Author             :Samkit Kanadia
    @Date               :23-06-2018
*/

//require_once APPPATH . 'third_party/PaypalPayouts/PaypalPayouts.php';

class Country_api extends ApiBaseController {
  public $requireToken = false;

  function __construct() {
        parent::__construct();
        set_time_limit(0);
    }

    /*
    Description : This api is use to list all the countries in system.
    Author name : Samkit Kanadia
    Input Parameter :
    Date : 28-09-2019
    */
    public function get_countries_get(){

      $fields = array("id","country_name as name");
      $condition = "status = 1 AND is_deleted = 0";
      $states = $this->Common_function_model->getmultiple_tables_records("country_master",$fields,"","","",$condition);

      $status_code = 200;
      $response = array(
        "success" =>  true,
        "status"  =>  $status_code,
        "message" =>  $this->lang->line('common_success'),
        "data"  =>  $states
      );

      $this->response($response,$status_code);
    }

    public function get_countries_post(){
      $this->get_countries_get();
    }

}

