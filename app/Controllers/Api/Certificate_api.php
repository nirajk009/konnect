<?php
namespace App\Controllers\Api;
use App\Controllers\ApiBaseController;
/*
    @Description : Certificate controller
    @Author 	 : Rahul Jhaveri
    @Date  		 : 18-10-2019
*/

//require_once APPPATH . 'third_party/PaypalPayouts/PaypalPayouts.php';

class Certificate_api extends ApiBaseController {

  function __construct()
  {
        parent::__construct();
		$this->table_name = 'certificate_management';
  }
    /*
    Description : Add Certificate
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */
    public function add_certificate_post()
	  {
    		$insert_data['user_id'] = $this->input->post("user_id");
    		$insert_data['certificate_id']  = $this->input->post("certificate_id");
    		$insert_data['month']  = $this->input->post("month");
    		$insert_data['year'] = $this->input->post("year");
    		$insert_data['created_by'] = $this->system_user_id;
    		$insert_data['created_date'] = date("Y-m-d H:i:s");
        $insert_data['status'] = 1;

      if(!empty($insert_data['certificate_id'])){
          $this->Common_function_model->insert($this->table_name,$insert_data);
          $status_code = 200;
          $response = array(
            "success" =>  true,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('certificate_added'),
            "data"  =>  array()
          );
        }
      else{
        $status_code = 400;
        $response = array(
          "success" =>  false,
          "status"  =>  $status_code,
          "message" =>  $this->lang->line('provide_certificate_name'),
          "data"  =>  array()
        );
      }
      $this->response($response,$status_code);
    }

    /*
    Description : List of Certificate
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */
    public function certificate_list_get()
	  {
	    $id = $this->input->get('certificate_id');
      $page_id = $this->input->get('page_id');
      $limit = $this->config->item("perpage");

      $offset = 0;
      if(!empty($page_id) && $page_id != 1){
        $offset = ($page_id - 1)*$limit;
      }

      $fields = array(
  		  "id as certificate_id",
  		  "title",
		  );

	  $condition = array("status"  =>  1);
	   // Select record by id
	  if(!empty($id))
	  {
		    $condition["id"]  =  $id;
	  }

	  $join_table = array();
    $response_data = $this->Common_function_model->getmultiple_tables_records($this->table_name,$fields,$join_table,"left","",$condition,"",$limit,$offset,"id","desc","");

	 // echo $this->db->last_query(); exit;
	  if(!empty($response_data)){

          $status_code = 200;
          $response["success"]  =  true;
          $response["status"]   =  $status_code;
          $response["message"]  = $this->lang->line('common_success');
          $response["data"]		= $response_data;
        }
        else{
          $status_code = 400;
          $response["success"] =  false;
          $response["status"]  =  $status_code;
          $response["message"]  = $this->lang->line('common_no_record_found');
          $response["data"] = array();
        }

      $this->response($response,$status_code);
    }
}

