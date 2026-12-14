<?php
namespace App\Controllers\Api;
use App\Controllers\ApiBaseController;
/*
    @Description : Certificate role controller
    @Author 	 : Rahul Jhaveri
    @Date  		 : 18-10-2019
*/

//require_once APPPATH . 'third_party/PaypalPayouts/PaypalPayouts.php';

class Certificate_role_api extends ApiBaseController {

  function __construct()
  {
        parent::__construct();
		    $this->table_name = 'user_certificate_management';
  }

	/*
    Description : List of Certificate role
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */

	public function certificate_role_list_get()
	{
	    $id = $this->input->get('user_certificate_id');
      $page_id = $this->input->get('page_id');
      $limit = $this->config->item("perpage");
      $month = $this->input->get("month");
      $year = $this->input->get("year");
      $certificate_id = $this->input->get("certificate_id");

      $offset = 0;
      if(!empty($page_id) && $page_id != 1){
        $offset = ($page_id - 1)*$limit;
      }

      $certificate_image = $this->config->item("certificate_pic_big_url");
      $fields = array(
        "ucm.id as user_certificate_id",
        "cm.id as certificate_id",
        "cm.title",
        "cm.description",
        "case when cm.image != '' then concat('".$certificate_image."',cm.image) else '' end as image",
        "ucm.month",
        "ucm.year",
        "concat(lm.first_name,' ',lm.last_name) as user_name",
        "lm.id as userId"
      );

	    $condition = array("ucm.status"  =>  1);
	   // Select record by id
  	  if(!empty($id))
  	  {
  		  $condition["ucm.id"] = $id;
  	  }

      if(!empty($month)){
        $condition["ucm.month"] = $month;
      }

      if(!empty($year)){
        $condition["ucm.year"] = $year;
      }

      if(!empty($certificate_id)){
        $condition["ucm.certificate_id"] = $certificate_id;
      }

     $join_tables = array(
        "certificate_management as cm"  =>  "cm.id = ucm.certificate_id",
        "login_master as lm"            =>  "lm.id = ucm.user_id"
      );

      $response_data = $this->Common_function_model->getmultiple_tables_records($this->table_name." as ucm",$fields,$join_tables,"left","",$condition,"",$limit,$offset,"ucm.id","desc","ucm.id");
      $total_rows = $this->Common_function_model->getmultiple_tables_records($this->table_name." as ucm",array("id"),"","","",$condition,"","","","","","ucm.id");
	    //echo $this->db->last_query(); exit;

      //pr($response_data);exit;
	       if(!empty($response_data)){

          $status_code = 200;
          $response["success"]  =  true;
          $response["status"]   =  $status_code;
          $response["message"]  = $this->lang->line('common_success');
          $response["data"]		= !empty($id) ? $response_data[0] : $response_data;
          $response["total_rows"] = count($total_rows);
        }
        else{
          $status_code = 200;
          $response["success"] =  true;
          $response["status"]  =  $status_code;
          $response["message"]  = $this->lang->line('common_no_record_found');
          $response["data"] = array();
        }

      $this->response($response,$status_code);
    }

    public function add_user_certificate_post(){
      $month = $this->input->post("month");
      $year = $this->input->post("year");
      $certificate_id = $this->input->post("certificate_id");
      $user_id = $this->input->post("userId");
      $user_certificate_id = $this->input->post("user_certificate_id");

      $condition = "month = ".$month." and year = ".$year." and certificate_id = ".$certificate_id;
      if(!empty($user_certificate_id)){
        $condition .= " and id != ".$user_certificate_id;
      }
      $check = $this->Common_function_model->getmultiple_tables_records("user_certificate_management",array("id"),"","","",$condition);

      $user_certificate = array(
        "user_id" =>  $user_id,
        "certificate_id"  =>  $certificate_id,
        "month"     =>  $month,
        "year"      =>  $year
      );

      if(!empty($user_certificate_id) && empty($check)){

          $user_certificate["modified_by"] = $this->system_user_id;
          $user_certificate["modified_date"] = date("Y-m-d H:i:s");
          $condition = "id = ".$user_certificate_id;
          $this->Common_function_model->update("user_certificate_management",$user_certificate,$condition);

          $status_code = 200;
          $response["success"]  =  true;
          $response["status"]   =  $status_code;
          $response["message"]  = $this->lang->line("certificate_upated");
          $response["data"]		= array();
      }
      else if(empty($check) && empty($user_certificate_id)){

          $user_certificate["created_by"] = $this->system_user_id;
          $user_certificate["created_date"] = date("Y-m-d H:i:s");
          $this->Common_function_model->insert("user_certificate_management",$user_certificate);

          $status_code = 200;
          $response["success"]  =  true;
          $response["status"]   =  $status_code;
          $response["message"]  = $this->lang->line('certificate_added');
          $response["data"]		= array();
      }
      else{
        $status_code = 202;
        $response["success"]  =  false;
        $response["status"]   =  $status_code;
        $response["message"]  = $this->lang->line('common_certificate_assigned_label');
        $response["data"]		= array();
      }

      $this->response($response,$status_code);
    }

    public function edit_user_certificate_post(){
        $this->add_user_certificate_post();
    }

    public function delete_certificate_post(){
      $certificate_id = $this->input->post("certificate_id");

      if(!empty($certificate_id)){
        $condition = "id = ".$certificate_id;
        $this->Common_function_model->delete("user_certificate_management",$condition);

        $status_code = 200;
        $response["success"]  =  true;
        $response["status"]   =  $status_code;
        $response["message"]  = $this->lang->line('common_certificate_deleted');
        $response["data"]		= array();
      }
      else{
        $status_code = 202;
        $response["success"]  =  false;
        $response["status"]   =  $status_code;
        $response["message"]  = $this->lang->line('common_provide_certificate_id');
        $response["data"]		= array();
      }

      $this->response($response,$status_code);
    }
}

