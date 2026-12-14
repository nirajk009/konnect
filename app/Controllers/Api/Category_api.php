<?php
namespace App\Controllers\Api;
use App\Controllers\ApiBaseController;
/*
    @Description : Category controller
    @Author 	 : Rahul Jhaveri
    @Date  		 : 18-10-2019
*/

//require_once APPPATH . 'third_party/PaypalPayouts/PaypalPayouts.php';

class Category_api extends ApiBaseController {

  function __construct() 
  {
        parent::__construct();
		$this->table_name = 'category_management';
  }
    /*
    Description : This api is use to add Category in system
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */
    public function add_category_post()
	{
	  	$insert_data['parent_id'] = $this->input->post("parent_id");
		$insert_data['name']  = $this->input->post("name");
		$insert_data['description'] = $this->input->post("description");
		$insert_data['photos'] = $this->input->post("photos");
		$insert_data['created_by'] = $this->system_user_id;
		$insert_data['created_date'] = date("Y-m-d H:i:s");
        $insert_data['status'] = 1;

      if(!empty($insert_data['name'])){
          $this->Common_function_model->insert($this->table_name,$insert_data);
          $status_code = 200;
          $response = array(
            "success" =>  true,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('category_added'),
            "data" 	  =>  array()
          );
        }
      else{
        $status_code = 400;
        $response = array(
          "success" =>  false,
          "status"  =>  $status_code,
          "message" =>  $this->lang->line('provide_category_name'),
          "data"  =>  array()
        );
      }
      $this->response($response,$status_code);
    }

    /*
    Description : To get the list of Categorys
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */
    public function category_list_get()
	{
	  $id = $this->input->get('category_id');
      $page_id = $this->input->get('page_id');
      if(!empty($page_id))
      {
        $limit = $this->config->item("perpage");  
      }else{
        $limit = "";
      }      

      $offset = 0;
      if(!empty($page_id) && $page_id != 1){
        $offset = ($page_id - 1)*$limit;
      }

      $fields = array("*");
	  
	  $condition = array(
				"status"  =>  1,
				"is_deleted" => 0
		  );
	   
	   // Select record by id
	   
	  if(!empty($id))
	  {
		  $condition = array(
				"id"  =>  $id,
				"is_deleted" => 0
		  );
	  }

      $response_data = $this->Common_function_model->getmultiple_tables_records($this->table_name,$fields,"","","",$condition,"",$limit,$offset,"id","desc","");
	  
	 // echo $this->db->last_query(); exit;
	  	  
	  if(!empty($response_data)){

          $status_code = 200;
          $response["success"]  =  true;
          $response["status"]   =  $status_code;
          $response["message"]  =  $this->lang->line('common_success');
          $response["data"]		=  $response_data;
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

    /*
    Description : To edit category
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */
	
    public function edit_category_post()
	{
	  $edit_data['id'] = $this->input->post("id");
      $edit_data['parent_id'] = $this->input->post("parent_id");
	  $edit_data['name']  = $this->input->post("name");
	  $edit_data['description'] = $this->input->post("description");
	  $edit_data['photos'] = $this->input->post("photos");
	  $edit_data["modified_by"]    =  $this->system_user_id;
      $edit_data["modified_date"]  =  date("Y-m-d H:i:s");	

      if(!empty($edit_data['id']))
	  {
        $condition = array(
			"id"  =>  $edit_data['id'],
			"is_deleted" => 0
		  );
		  
        $check = $this->Common_function_model->getmultiple_tables_records($this->table_name,array("id"),"","","",$condition);
		
		//pr($check); exit;

        if(!empty($check))
		{          
          $this->Common_function_model->update($this->table_name,$edit_data,$condition);

          $status_code = 200;
          $response = array(
            "success" =>  true,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('category_upated'),
            "data"    =>  array()
          );
        }
        else{
          $status_code = 202;
          $response = array(
            "success" =>  false,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('category_not_exist'),
            "data"  =>  array()
          );
        }
      }
      else{
        $status_code = 400;
        $response = array(
          "success" =>  false,
          "status"  =>  $status_code,
          "message" =>  $this->lang->line('category_not_exist'),
          "data"  =>  array()
        );
      }
      $this->response($response,$status_code);
    }
	
	/*
    Description : To change category status
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */
	
    public function change_category_status_post()
	{
	  $edit_data['id'] = $this->input->post("id");
      $edit_data['status'] = $this->input->post("status");

      if(!empty($edit_data['id']))
	  {
        $condition = array(
			"id"  =>  $edit_data['id'],
			"is_deleted" => 0
		  );
		  
        $check = $this->Common_function_model->getmultiple_tables_records($this->table_name,array("id"),"","","",$condition);
		
		//pr($check); exit;

        if(!empty($check))
		{          
          $this->Common_function_model->update($this->table_name,$edit_data,$condition);

          $status_code = 200;
          $response = array(
            "success" =>  true,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('category_status_updated'),
            "data"  =>  array()
          );
        }
        else{
          $status_code = 202;
          $response = array(
            "success" =>  false,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('category_not_exist'),
            "data"  =>  array()
          );
        }
      }
      else{
        $status_code = 400;
        $response = array(
          "success" =>  false,
          "status"  =>  $status_code,
          "message" =>  $this->lang->line('category_not_exist'),
          "data"  =>  array()
        );
      }
      $this->response($response,$status_code);
    }
	
	/*
    Description : To delete Category
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */

    public function delete_category_page_post()
	{
      $category_id = $this->input->post("id");
	  
	  $condition = array(
			"id"  =>  $category_id,
			"is_deleted" => 0
		  );

      $delete_data = array(
        "is_deleted" => 1,
        "status" => 0,
        "deleted_by" => $this->system_user_id,
        "deleted_at" => date("Y-m-d H:i:s"),
        "modified_by" => $this->system_user_id,
        "modified_date" => date("Y-m-d H:i:s"),
      );
      $this->Common_function_model->update($this->table_name, $delete_data, $condition);

      $status_code = 200;
      $response = array(
        "success" =>  true,
        "status"  =>  $status_code,
        "message" =>  $this->lang->line('category_deleted'),
        "data"  =>  array()
      );

      $this->response($response,$status_code);
    }

    /********************************* End chapter APIs ****************************************/
}

