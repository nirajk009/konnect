<?php
namespace App\Controllers\Api;
use App\Controllers\ApiBaseController;
/*
    @Description : Promotion controller
    @Author 	 : Rahul Jhaveri
    @Date  		 : 18-10-2019
*/

//require_once APPPATH . 'third_party/PaypalPayouts/PaypalPayouts.php';

class Promotion_api extends ApiBaseController {

  function __construct()
  {
        parent::__construct();
		$this->table_name = 'promotion_management';
  }
    /*
    Description : Add Promotion
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */
    public function add_promotion_post()
	  {
  		$insert_data['user_id'] = $this->system_user_id;
  		$insert_data['title']  = $this->input->post("title");
		$image = $this->input->post("promotion_image");
  		$insert_data['description'] = $this->input->post("description");
  		$insert_data['from_date'] = $this->input->post("from_date");
  		$insert_data['to_date'] = $this->input->post("to_date");
  		$insert_data['amount'] = $this->input->post("amount");
  		$insert_data['created_by'] = $this->system_user_id;
		$insert_data['created_date'] = date("Y-m-d H:i:s");
		$insert_data['status'] = 1;

		if(!empty($image)){

          // upload main image
          $random_str = substr($this->Common_function_model->randr(),0,10);
          $image_name = "promotion_image_".$random_str.".jpg";
          $image_name = strtolower($image_name);
          $image_path = $this->config->item("promotion_pic_big_path").$image_name;
          $res = base64_to_jpeg($image,$image_path);

          //create thumb images
          $this->load->model('Imageupload_model');
          $thumb_path = $this->config->item("promotion_pic_thumb_path");
          $width = $this->config->item("promotion_thumb_image_width");
          $height = $this->config->item("promotion_thumb_image_height");
          $this->Imageupload_model->uploadSmallImage($image_path,$thumb_path,$image_name,$width,$height);
		  $insert_data["image"] =  $image_name;
      }

      if(!empty($insert_data['title'])){
          $this->Common_function_model->insert($this->table_name,$insert_data);
	  $status_code = 200;
          $response = array(
            "success" =>  true,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('promotion_added'),
            "data"  =>  array()
          );
        }
        else{
          $status_code = 400;
          $response = array(
            "success" =>  false,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('provide_promotion_name'),
            "data"  =>  array()
          );
      }
      $this->response($response,$status_code);
    }

    /*
    Description : list of Promotion
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */
    public function promotion_list_get()
	  {
	     $id = $this->input->get('id');
       $page_id = $this->input->get('page_id');
       $limit = $this->config->item("perpage");

      $offset = 0;
      if(!empty($page_id) && $page_id != 1){
          $offset = ($page_id - 1)*$limit;
      }

      $fields = array(
		  "pm.id ",
		  "concat_ws(' ',lmt.first_name,lmt.last_name) as user_name",
		  "pm.title",
		  "pm.image",
		  "pm.description",
		  "DATE_FORMAT(pm.from_date,'%e-%m-%Y') as from_date",
		  "DATE_FORMAT(pm.to_date,'%e-%m-%Y') as to_date",
		  "pm.amount"
		  );

	  $condition = array(
				"pm.status"  =>  1
		  );

	   // Select record by id

	  if(!empty($id))
	  {
		  $condition["pm.id"] = $id;
	  }
	  $join_table = array(
		"login_master as lmt"  =>    "lmt.id = pm.user_id"
		);

     $response_data = $this->Common_function_model->getmultiple_tables_records($this->table_name." as pm",$fields,$join_table,"left","",$condition,"",$limit,$offset,"pm.id","desc","");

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

    /*
    Description : Edit Promotion
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */

    public function edit_promotion_post()
	{
		$edit_data['id'] = $this->input->post("id");
		$edit_data['user_id'] = $this->input->post("user_id");
		$edit_data['title']  = $this->input->post("title");
		$image = $this->input->post("promotion_image");
		$edit_data['description'] = $this->input->post("description");
		$edit_data['from_date'] = date("Y-m-d",strtotime(str_replace("/","-",$this->input->post("from_date"))));
		$edit_data['to_date'] = date("Y-m-d",strtotime(str_replace("/","-",$this->input->post("to_date"))));
		$edit_data['amount'] = $this->input->post("amount");
		$edit_data["modified_by"]    =  $this->system_user_id;
		$edit_data["modified_date"]  =  date("Y-m-d H:i:s");

		if(!empty($image)){

          // upload main image
          $random_str = substr($this->Common_function_model->randr(),0,10);
          $image_name = "promotion_image_".$random_str.".jpg";
          $image_name = strtolower($image_name);
          $image_path = $this->config->item("promotion_pic_big_path").$image_name;
          $res = base64_to_jpeg($image,$image_path);

          //create thumb images
          $this->load->model('Imageupload_model');
          $thumb_path = $this->config->item("promotion_pic_thumb_path");
          $width = $this->config->item("promotion_thumb_image_width");
          $height = $this->config->item("promotion_thumb_image_height");
          $this->Imageupload_model->uploadSmallImage($image_path,$thumb_path,$image_name,$width,$height);
          $edit_data["image"] =  $image_name;
      }

      if(!empty($edit_data['id']))
	  {
        $condition = array(
			"id"  =>  $edit_data['id']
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
            "message" =>  $this->lang->line('promotion_upated'),
            "data"  =>  array()
          );
        }
        else{
          $status_code = 202;
          $response = array(
            "success" =>  false,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('promotion_not_exist'),
            "data"  =>  array()
          );
        }
      }
      else{
        $status_code = 400;
        $response = array(
          "success" =>  false,
          "status"  =>  $status_code,
          "message" =>  $this->lang->line('promotion_not_exist'),
          "data"  =>  array()
        );
      }
      $this->response($response,$status_code);
    }

	/*
    Description : Change Promotion status
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */

    public function change_promotion_status_post()
	{
	  $edit_data['id'] = $this->input->post("id");
      $edit_data['status'] = $this->input->post("status");

      if(!empty($edit_data['id']))
	  {
        $condition = array(
			"id"  =>  $edit_data['id']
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
            "message" =>  $this->lang->line('promotion_status_updated'),
            "data"  =>  array()
          );
        }
        else{
          $status_code = 202;
          $response = array(
            "success" =>  false,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('promotion_not_exist'),
            "data"  =>  array()
          );
        }
      }
      else{
        $status_code = 400;
        $response = array(
          "success" =>  false,
          "status"  =>  $status_code,
          "message" =>  $this->lang->line('promotion_not_exist'),
          "data"  =>  array()
        );
      }
      $this->response($response,$status_code);
    }

	/*
    Description : To Delete Promotion
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */

    public function delete_promotion_post()
	{
      $promotion_id = $this->input->post("id");

	  $condition = array(
			"id"  =>  $promotion_id
		  );

      $this->Common_function_model->delete($this->table_name,$condition);

      $status_code = 200;
      $response = array(
        "success" =>  true,
        "status"  =>  $status_code,
        "message" =>  $this->lang->line('promotion_deleted'),
        "data"  =>  array()
      );

      $this->response($response,$status_code);
    }

    /********************************* End chapter APIs ****************************************/
}

