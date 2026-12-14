<?php
namespace App\Controllers\Api;
use App\Controllers\ApiBaseController;
/*
    @Description        :Entity WS controller
    @Author             :Samkit Kanadia
    @Date               :23-06-2018
*/

//require_once APPPATH . 'third_party/PaypalPayouts/PaypalPayouts.php';

class State_api extends ApiBaseController {
  public $requireToken = false;

  function __construct() {
        parent::__construct();
        set_time_limit(0);
    }
	
    /*
    Description : This api is use to list all the States in system.
    Author name : Samkit Kanadia
    Input Parameter :
    Date : 28-09-2019
    */
    public function get_state_get(){ 
      $country_id = filter_var($this->input->get_post("country_id"),
        FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));

      if(!empty($country_id)){

        $fields = array("id","state_name as name");
        $condition = "country_id = ".$country_id." and status = 1 and is_deleted = 0";
        $states = $this->Common_function_model->getmultiple_tables_records("state_master",$fields,"","","",$condition);

        if(!empty($states)){
          $status_code = 200;
          $response = array(
            "success" =>  true,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('common_success'),
            "data"  =>  $states
          );
        }
        else{
          $status_code = 200;
          $response = array(
            "success" =>  true,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('no_states_found'),
            "data"  =>  array()
          );
        }
      }
      else{
        $status_code = 400;
        $response = array(
          "success" =>  false,
          "status"  =>  $status_code,
          "message" =>  $this->lang->line('provide_country'),
          "data"  =>  array()
        );
      }

      $this->response($response,$status_code);
    }

    public function get_state_post(){
      $this->get_state_get();
    }
}

