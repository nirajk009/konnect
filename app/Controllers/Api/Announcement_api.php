<?php
namespace App\Controllers\Api;
use App\Controllers\ApiBaseController;
/*
    @Description : Announcement controller
    @Author 	 : Amee Savaliya
    @Date  		 : 6-3-2020
*/

//require_once APPPATH . 'third_party/PaypalPayouts/PaypalPayouts.php';

class Announcement_api extends ApiBaseController {

  function __construct()
  {
        parent::__construct();
		    $this->table_name = 'announcement_management';
  }

  /*
  Description : Add announcement
  Author name : Amee Savaliya
  Input Parameter :
  Date : 6-3-2020
  */
  public function add_announcement_post()
	{
		$insert_data['user_id'] = $this->system_user_id;
		$insert_data['title']  = $this->input->post("title");
		$insert_data['description'] = $this->input->post("description");
		$image = $this->input->post("announcement_image");
		$insert_data['created_by'] = $this->system_user_id;
		$insert_data['created_date'] = date("Y-m-d H:i:s");
		$insert_data['status'] = 0;
		$id = $this->input->post("id");

		if(!empty($image)){

			// upload main image
			$random_str = substr($this->Common_function_model->randr(),0,10);
			$image_name = "announcement_image_".$random_str.".jpg";
			$image_name = strtolower($image_name);
			$image_path = $this->config->item("announcement_pic_big_path").$image_name;
			$res = base64_to_jpeg($image,$image_path);

			//create thumb images
			$this->load->model('Imageupload_model');
			$thumb_path = $this->config->item("announcement_pic_thumb_path");
			$width = $this->config->item("announcement_thumb_image_width");
			$height = $this->config->item("announcement_thumb_image_height");
			$this->Imageupload_model->uploadSmallImage($image_path,$thumb_path,$image_name,$width,$height);
			$insert_data["image"] =  $image_name;
		}
		 // pr($insert_data); exit;
		if(!empty($insert_data['title'])){

			if(empty($id)){
			  $announcement_id = $this->Common_function_model->insert($this->table_name,$insert_data);
			}
			else{
			  $condition = "id = ".$id." and is_deleted = 0";
			  $check = $this->Common_function_model->getmultiple_tables_records($this->table_name,array("id"),"","","",$condition);

			  $this->Common_function_model->update($this->table_name,$insert_data,$condition);
			  $announcement_id = $id;
			}
			//lq(); exit;
			/* Start :  Send Pushnotification*/
			if(empty($id)){
			  $join_tables = array(
				"user_login_token as ult" =>  "ult.user_id = lm.id"
			  );
			  $condition = "lm.id != ".$this->system_user_id." and ult.device_token != ''";
        //$condition = "lm.is_deleted = 0 and (lm.role_type = 3 or lm.role_type = 4 or lm.role_type = 5 or lm.role_type = 6 or lm.role_type = 7)";
			  $fields = array(
				"ult.device_token as token",
				"lm.id as user_id"
			  );
			  $get_user_token = $this->Common_function_model->getmultiple_tables_records("login_master as lm",$fields,$join_tables,"left","",$condition);

			  if(!empty($get_user_token)){

				$token = array_column($get_user_token,"token");
				$user_id = array_column($get_user_token,"user_id");

				$title = $insert_data['title'];
				$message = "Announcement - ".$insert_data['title'];

				$token = array_unique($token);
				$all_user_id = array_unique($user_id);
				//pr($token);
				$module_id = 4;
				//$this->Common_function_model->sendPushNotificationAndroid($token,$title,$message,$module_id);

				$user_push = array();
				if(!empty($all_user_id)){
				  foreach($all_user_id as $u_id){
				   // pr($u_id);
					$user_push[] = array(
					  "user_id" =>  $u_id,
					  "message" =>  $message,
					  "announcement_id"  =>  $announcement_id,
					  "module_id" => 4,
					  "created_at"  =>  date("Y-m-d H:i:s"),
					  "created_by"  =>  $this->system_user_id
					);
				  }
				}
				//pr($user_push); exit;
				if(!empty($user_push)){
			//	  $this->Common_function_model->insert_batch("push_notification",$user_push);
				}
			  }
			}
			/* END :  Send Pushnotification*/
			//exit;
			$status_code = 200;
			$response = array(
			  "success" =>  true,
			  "status"  =>  $status_code,
			  "message" =>  !empty($id) ? $this->lang->line('announcement_upated') : $this->lang->line('announcement_added'),
			  "data"  =>  array()
			);
		  }
		  else{
			$status_code = 400;
			$response = array(
			  "success" =>  false,
			  "status"  =>  $status_code,
			  "message" =>  $this->lang->line('provide_announcement_name'),
			  "data"  =>  array()
			);
      }

		  $this->response($response,$status_code);
  }

  /*
  Description : list of announcement
  Author name : Amee Savaliya
  Input Parameter :
  Date : 6-3-2020
  */
  public function announcement_list_get()
	{
	    $id = $this->input->get('id');
      $page_id = $this->input->get('page_id');
      $limit = $this->config->item("perpage");

      $offset = 0;
      if(!empty($page_id) && $page_id != 1){
        $offset = ($page_id - 1)*$limit;
      }

      $announcement_image = $this->config->item("announcement_pic_thumb_url");

      $fields = array(
  		  "am.id ",
  		  "concat_ws(' ',lmt.first_name,lmt.last_name) as user_name",
  		  "am.title",
  		  "am.description",
        "case when am.image is not null and am.image != '' then concat('".$announcement_image."',am.image) else '' end as image",
        "case when am.created_by = ".$this->system_user_id." then 1 else  0 end as is_edit",
        "case when am.created_by = ".$this->system_user_id." then 1 else  0 end as is_delete",
  	  );

      $condition = "am.is_deleted = 0 and (am.status = 1 or am.created_by =".$this->system_user_id.")";

  	  if(!empty($id))
  	  {
  		  $condition .= " and am.id = ".$id;
  	  }
  	  $join_table = array(
      		"login_master as lmt"  =>    "lmt.id = am.user_id"
  		);

      $response_data = $this->Common_function_model->getmultiple_tables_records($this->table_name." as am",$fields,$join_table,"left","",$condition,"",$limit,$offset,"am.id","desc","");
	  
	    //echo $this->db->last_query(); exit;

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
    Description : Edit announcement
    Author name : Amee Savaliya
    Input Parameter :
    Date : 6-3-2020
    */

    public function edit_announcement_old_post()
  	{
  		$edit_data['id'] = $this->input->post("id");
  		$edit_data['user_id'] = $this->system_user_id;
  		$edit_data['title']  = $this->input->post("title");
  		$edit_data['description'] = $this->input->post("description");
      $image = $this->input->post("announcement_image");

      if(!empty($image)){

          // upload main image
          $random_str = substr($this->Common_function_model->randr(),0,10);
          $image_name = "announcement_image_".$random_str.".jpg";
          $image_name = strtolower($image_name);
          $image_path = $this->config->item("announcement_pic_big_path").$image_name;
          $res = base64_to_jpeg($image,$image_path);

          //create thumb images
          $this->load->model('Imageupload_model');
          $thumb_path = $this->config->item("announcement_pic_thumb_path");
          $width = $this->config->item("announcement_thumb_image_width");
          $height = $this->config->item("announcement_thumb_image_height");
          $this->Imageupload_model->uploadSmallImage($image_path,$thumb_path,$image_name,$width,$height);
          $edit_data["image"] =  $image_name;
      }

      if(!empty($edit_data['id']))
  	  {
        $condition = array(
			     "id"  =>  $edit_data['id'],
             "is_deleted" => 0
		  );

        $check = $this->Common_function_model->getmultiple_tables_records($this->table_name,array("id"),"","","",$condition);

        if(!empty($check))
  		  {
            $this->Common_function_model->update($this->table_name,$edit_data,$condition);
            $status_code = 200;
            $response = array(
              "success" =>  true,
              "status"  =>  $status_code,
              "message" =>  $this->lang->line('announcement_upated'),
              "data"  =>  array()
            );
        }
        else{
          $status_code = 202;
          $response = array(
            "success" =>  false,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('announcement_not_exist'),
            "data"  =>  array()
          );
        }
      }
      else{
        $status_code = 400;
        $response = array(
          "success" =>  false,
          "status"  =>  $status_code,
          "message" =>  $this->lang->line('announcement_not_exist'),
          "data"  =>  array()
        );
      }
        $this->response($response,$status_code);
    }

	/*
    Description : Change announcement status
    Author name : Amee Savaliya
    Input Parameter :
    Date : 6-3-2020
    */

  public function change_announcement_status_post()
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
        if(!empty($check))
  		  {
          $this->Common_function_model->update($this->table_name,$edit_data,$condition);

          $status_code = 200;
          $response = array(
            "success" =>  true,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('announcement_status_updated'),
            "data"  =>  array()
          );
        }
        else{
          $status_code = 202;
          $response = array(
            "success" =>  false,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('announcement_not_exist'),
            "data"  =>  array()
          );
        }
    }
    else{
      $status_code = 400;
      $response = array(
        "success" =>  false,
        "status"  =>  $status_code,
        "message" =>  $this->lang->line('announcement_not_exist'),
        "data"  =>  array()
      );
    }
      $this->response($response,$status_code);
  }

	/*
    Description : To delete announcement
    Author name : Amee Savaliya
    Input Parameter :
    Date : 6-3-2020
    */

  public function delete_announcement_post()
	{
      $announcement_id = $this->input->post("id");

      $condition = array('id' => $announcement_id, 'is_deleted' => 0);
      $delete_data = array(
        'is_deleted' => 1,
        'status' => 0,
        'deleted_by' => $this->system_user_id,
        'deleted_at' => date('Y-m-d H:i:s'),
        'modified_by' => $this->system_user_id,
        'modified_date' => date('Y-m-d H:i:s'),
      );
      $this->Common_function_model->update($this->table_name, $delete_data, $condition);

      $status_code = 200;
      $response = array(
        "success" =>  true,
        "status"  =>  $status_code,
        "message" =>  $this->lang->line('announcement_deleted'),
        "data"  =>  array()
      );

      $this->response($response,$status_code);
  }

  public function send_announcement_notification_post()
  {
      $id = filter_var($this->input->post('announcement_id'), FILTER_VALIDATE_INT);
      $userId = (int) $this->system_user_id;
      $row = \Config\Database::connect()->table('announcement_management')->select('id, title')
          ->where('id', $id ?: 0)->where('user_id', $userId)
          ->where('status', 1)->where('is_deleted', 0)->get()->getRowArray();
      if (!$row) return $this->response(array('success' => false, 'status' => 404,
          'message' => 'Published announcement not found.', 'data' => array()), 404);

      (new \App\Libraries\MemberNotification())->broadcast('announcement_published', 'New announcement',
          $row['title'], (int) $row['id']);
      return $this->response(array('success' => true, 'status' => 200,
          'message' => 'Announcement notification saved.', 'data' => array()), 200);
  }

    /********************************* End Announcement APIs ****************************************/
}

