<?php
namespace App\Controllers\Api;
use App\Controllers\ApiBaseController;
/*
    @Description        :Entity WS controller
    @Author             :Samkit Kanadia
    @Date               :23-06-2018
*/

//require_once APPPATH . 'third_party/PaypalPayouts/PaypalPayouts.php';

class Area_api extends ApiBaseController {
  public $requireToken = false;

  function __construct() {
        parent::__construct();
        set_time_limit(0);
    }

    /*
    Description : This api is use to list all the areas in system.
    Author name : Samkit Kanadia
    Input Parameter :
    Date : 28-09-2019
    */
    public function get_area_get(){
      $city_id = $this->input->get_post('city_id');

      if(!empty($city_id)){ 

        $fields = array("id","area_name as name");
        $condition = "city_id = ".$city_id." and status = 1";
        $city_list = $this->Common_function_model->getmultiple_tables_records("area_management",$fields,"","","",$condition);

        if(!empty($city_list)){
          $status_code = 200;
          $response = array(
            "success" =>  true,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('common_success'),
            "data"  =>  $city_list
          );
        }
        else{
          $status_code = 200;
          $response = array(
            "success" =>  true,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('no_area_found'),
            "data"  =>  array()
          );
        }

      }
      else{
        $status_code = 400;
        $response = array(
          "success" =>  false,
          "status"  =>  $status_code,
          "message" =>  $this->lang->line('provide_state'),
          "data"  =>  array()
        );
      }

      $this->response($response,$status_code);
    }

    public function get_area_post(){
      $this->get_area_get();
    }
}

