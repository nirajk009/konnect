<?php
namespace App\Controllers\Api;
use App\Controllers\ApiBaseController;
/*
    @Description : Exhibition controller
    @Author 	 : Rahul Jhaveri
    @Date  		 : 18-10-2019
*/

//require_once APPPATH . 'third_party/PaypalPayouts/PaypalPayouts.php';

class Exhibition_api extends ApiBaseController {

  function __construct()
  {
        parent::__construct();
		$this->table_name = 'exhibition_management';
  }
    /*
    Description : Add Exhibition
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */
    public function add_exhibition_post()
	  {

        $is_approve = 0;
        if($this->system_user_role == 2){
            $is_approve = 1;
        }

		$insert_data['user_id'] = $this->system_user_id;
		$insert_data['name']  = $this->input->post("name");
		$image = $this->input->post("exhibition_image");
		$insert_data['description'] = $this->input->post("description");
		$insert_data['start_date'] = date("Y-m-d",strtotime($this->input->post("start_date")));
		$insert_data['end_date'] = date("Y-m-d",strtotime($this->input->post("end_date")));
        $insert_data['start_time'] = $this->input->post("start_time");
        $insert_data['end_time'] = $this->input->post("end_time");
        $insert_data['registration_fees'] = $this->input->post("registration_fees");
		$insert_data['address'] = $this->input->post("address");
		$insert_data['country_id'] = $this->input->post("country_id");
		$insert_data['state_id'] = $this->input->post("state_id");
		$insert_data['city_id'] = $this->input->post("city_id");
		//$insert_data['district_id'] = $this->input->post("district_id");
		$insert_data['area_id'] = $this->input->post("area_id");
		$insert_data['zipcode'] = $this->input->post("zipcode");
        $insert_data['is_approve'] = $is_approve;
		$insert_data['created_by'] = $this->system_user_id;
		$insert_data['created_date'] = date("Y-m-d H:i:s");
		$insert_data['status'] = 1;
		
        $id = $this->input->post("id");
        $chapter_id = $this->input->post("chapter_id");
        $forum_id = $this->input->post("forum_id");

    		if(!empty($image)){

            // upload main image
          $random_str = substr($this->Common_function_model->randr(),0,10);
          $image_name = "exhibition_image_".$random_str.".jpg";
          $image_name = strtolower($image_name);
          $image_path = $this->config->item("exhibition_pic_big_path").$image_name;
          $res = base64_to_jpeg($image,$image_path);

          //create thumb images
          $this->load->model('Imageupload_model');
          $thumb_path = $this->config->item("exhibition_pic_thumb_path");
          $width = $this->config->item("exhibition_thumb_image_width");
          $height = $this->config->item("exhibition_thumb_image_height");
          $this->Imageupload_model->uploadSmallImage($image_path,$thumb_path,$image_name,$width,$height);
          $insert_data["image"] =  $image_name;
      }
     // pr($insert_data); exit;

      if(!empty($insert_data['name'])){

          if(empty($id)){
            $exhibition_id = $this->Common_function_model->insert($this->table_name,$insert_data);
          }
          else{
            $condition = "id = ".$id." and is_deleted = 0";

            $this->Common_function_model->update($this->table_name,$insert_data,$condition);
            $announcement_id = $id;
          }

          /* Start :  Send Pushnotification*/
          if(empty($id)){

             /* $condition = "lm.id =".$this->system_user_id;
              $get_user_detail = $this->Common_function_model->getmultiple_tables_records("login_master as lm",array("lm.id as id","lm.first_name","lm.last_name"),"","","",$condition);

              //$condition = "lm.is_deleted = 0 and lm.role_type = 2";
              //$condition = "lm.is_deleted = 0 and (lm.role_type = 3 or lm.role_type = 4 or lm.role_type = 5 or lm.role_type = 6 or lm.role_type = 7)";
              $join_table = array(
                "user_login_token as ult" =>  "ult.user_id = lm.id"
              );

              $workshop_user_list = $this->Common_function_model->getmultiple_tables_records("login_master as lm",array("lm.id","ult.device_token"),$join_table,"left","",$condition);

              $title = $insert_data['name'];
              $cname = $get_user_detail[0]['first_name'].' '.$get_user_detail[0]['last_name'];
              $address = $insert_data['address'];
              $from = date("d-m-Y h:i a",strtotime($insert_data['start_date'].' '.$insert_data['start_time']));
              $end = date("d-m-Y h:i a",strtotime($insert_data['end_date'].' '.$insert_data['end_time']));
              $message = "Exhibition - ".$cname." has added exhibition on ".$address." from ".$from." to ".$end;

              $token = array_unique(array_column($workshop_user_list,"device_token"));
              $all_user_id = array_unique(array_column($workshop_user_list,"id"));

              $module_id = 6;
              $this->Common_function_model->sendPushNotificationAndroid($token,$title,$message,$module_id, related_id: $exhibition_id);

              $user_push = array();
              if(!empty($all_user_id)){
                foreach($all_user_id as $u_id){

                  //pr($u_id);
                  $user_push[] = array(
                    "user_id" =>  $u_id,
                    "message" =>  $message,
                    "exhibition_id"  =>  $exhibition_id,
                    "module_id" => 6,
                    "created_at"  =>  date("Y-m-d H:i:s"),
                    "created_by"  =>  $this->system_user_id
                  );
                }
              }

              if(!empty($user_push)){
                $this->Common_function_model->insert_batch("push_notification",$user_push);
              }*/
          }

           /* END :  Send Pushnotification*/
          //exit;
          $status_code = 200;
          $response = array(
            "success" =>  true,
            "status"  =>  $status_code,
            "message" =>  empty($id) ? $this->lang->line('exhibition_added') : $this->lang->line('exhibition_upated'),
            "data"  =>  array()
          );
      }
      else{
        $status_code = 400;
        $response = array(
          "success" =>  false,
          "status"  =>  $status_code,
          "message" =>  $this->lang->line('provide_exhibition_name'),
          "data"  =>  array()
        );
      }
      $this->response($response,$status_code);
    }

    /*
    Description : list of Exhibition
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */
    public function exhibition_list_get()
	{
	    $id = $this->input->get('id');
      $page_id = $this->input->get('page_id');
      $limit = $this->config->item("perpage");

      $offset = 0;
      if(!empty($page_id) && $page_id != 1){
        $offset = ($page_id - 1)*$limit;
      }

      $exhibition_image = $this->config->item("exhibition_pic_big_url");

      $fields = array(
		  "ex.id ",
		  "concat_ws(' ',lmt.first_name,lmt.last_name) as user_name",
		  "ex.name",
		  "case when ex.image is not null and ex.image != '' then concat('".$exhibition_image."',ex.image) else '' end as image",
		  "ex.description",
		  "DATE_FORMAT(ex.start_date,'%e-%m-%Y') as start_date",
		  "DATE_FORMAT(ex.end_date,'%e-%m-%Y') as end_date",
		  "ex.start_time",
          "ex.end_time",
		  "ex.address",
          "ex.registration_fees",		  
		  "crm.country_name",
          "ex.country_id",		  
		  "sm.state_name",
          "ex.state_id",
		  "cm.city_name",
          "ex.city_id",		  
		  //"ds.district_name",
       //   "ex.district_id",		  
		  "am.area_name",
          "ex.area_id",
		  "ex.zipcode",
		  "ex.is_approve",
      "case when ex.is_approve = 0 then 'Pending' when ex.is_approve = 1 then 'Approved' when ex.is_approve = 2 then 'rejected' end as exhibition_status",
      "case when ex.created_by = ".$this->system_user_id." and ex.is_approve = 0 then 1 else  0 end as is_edit",
      "case when ex.created_by = ".$this->system_user_id." and ex.is_approve = 0 then 1 else  0 end as is_delete",
		  // "ex.longitude"
	  );

    $condition = "ex.is_deleted = 0";
    if(!empty($id))
	  {
		  $condition .= " AND ex.id = ".$id;
	  }

    if($this->system_user_role == 1 || $this->system_user_role == 2){
      //  $condition .= "";
    }
    else {
      $condition .= " AND ((ex.created_by = ".$this->system_user_id." and  `ex`.`is_approve` = 0 and ex.status=1) or (ex.created_by != ".$this->system_user_id." and `ex`.`is_approve` = 1 and ex.status=1))";
    }

    // pr($condition);0
	  $join_table = array(
	    "country_master as crm"	=>	"crm.id = ex.country_id",
  		"state_master as sm"	=>	"sm.id = ex.state_id",
  		"city_management as cm"	=>	"cm.id = ex.city_id",
		//"district_management as ds"	=>	"ds.id = ex.district_id",
  		"area_management as am"	=>	"am.id = ex.area_id",
  		"login_master as lmt"  =>    "lmt.id = ex.user_id"
		);

     $response_data = $this->Common_function_model->getmultiple_tables_records($this->table_name." as ex",$fields,$join_table,"left","",$condition,"",$limit,$offset,"ex.id","desc","");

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
    Description : Edit Exhibition
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */

    public function edit_exhibition_post()
	  {
  		$edit_data['id'] = $this->input->post("id");
  		$edit_data['user_id'] = $this->input->post("user_id");
  		$edit_data['name']  = $this->input->post("name");
  		$image = $this->input->post("exhibition_image");
  		$edit_data['description'] = $this->input->post("description");
  		$edit_data['start_date'] = $this->input->post("start_date");
  		$edit_data['end_date'] =$this->input->post("end_date");
		  $edit_data['start_time'] = $this->input->post("start_time");
		  $edit_data['end_time'] = $this->input->post("end_time");
		  $edit_data['registration_fees'] = $this->input->post("registration_fees");
  		$edit_data['address'] = $this->input->post("address");
		$edit_data['country_id'] = $this->input->post("country_id");
  		$edit_data['state_id'] = $this->input->post("state_id");
  		$edit_data['city_id'] = $this->input->post("city_id");
		//$edit_data['district_id'] = $this->input->post("district_id");
  		$edit_data['area_id'] = $this->input->post("area_id");
  		$edit_data['zipcode'] = $this->input->post("zipcode");
  		$edit_data['latitude'] = $this->input->post("latitude");
  		$edit_data['longitude'] = $this->input->post("longitude");
		  $edit_data["modified_by"]    =  $this->system_user_id;
		  $edit_data["modified_date"]  =  date("Y-m-d H:i:s");
		  
		  // prd($edit_data); exit;

		  if(!empty($image)){

            // upload main image
            $random_str = substr($this->Common_function_model->randr(),0,10);
            $image_name = "exhibition_image_".$random_str.".jpg";
            $image_name = strtolower($image_name);
            $image_path = $this->config->item("exhibition_pic_big_path").$image_name;
            $res = base64_to_jpeg($image,$image_path);

            //create thumb images
            $this->load->model('Imageupload_model');
            $thumb_path = $this->config->item("exhibition_pic_thumb_path");
            $width = $this->config->item("exhibition_thumb_image_width");
            $height = $this->config->item("exhibition_thumb_image_height");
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
            "message" =>  $this->lang->line('exhibition_upated'),
            "data"  =>  array()
          );
        }
        else{
          $status_code = 400;
          $response = array(
            "success" =>  false,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('exhibition_not_exist'),
            "data"  =>  array()
          );
        }
      }
      else{
        $status_code = 400;
        $response = array(
          "success" =>  false,
          "status"  =>  $status_code,
          "message" =>  $this->lang->line('provide_exhibition_name'),
          "data"  =>  array()
        );
      }
      $this->response($response,$status_code);
    }

	/*
    Description : Change Exhibition status
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */

    public function change_exhibition_status_post()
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
            "message" =>  $this->lang->line('exhibition_status_updated'),
            "data"  =>  array()
          );
        }
        else{
          $status_code = 202;
          $response = array(
            "success" =>  false,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('exhibition_not_exist'),
            "data"  =>  array()
          );
        }
      }
      else{
        $status_code = 400;
        $response = array(
          "success" =>  false,
          "status"  =>  $status_code,
          "message" =>  $this->lang->line('exhibition_not_exist'),
          "data"  =>  array()
        );
      }
      $this->response($response,$status_code);
    }

	/*
    Description : To delete exhibition
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */

    public function delete_exhibition_post()
	{
      $exhibition_id = $this->input->post("id");

	    $condition = array('id' => $exhibition_id, 'is_deleted' => 0);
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
        "message" =>  $this->lang->line('exhibition_deleted'),
        "data"  =>  array()
      );

      $this->response($response,$status_code);
    }

    public function approve_reject_exhibition_post(){

        if (!\Config\Database::connect()->table('login_master')->where('id', (int) $this->system_user_id)
            ->whereIn('role_type', array(1, 2))->where('status', 1)->where('is_deleted', 0)->countAllResults()) {
          return $this->response(array('success' => false, 'status' => 403, 'message' => 'Admin access required.', 'data' => array()), 403);
        }
        $id = (int) $this->input->post('id');
        $is_approved = $this->input->post('is_approved');
        $reason = $this->input->post("reason");

        if(!empty($id)){

          $condition = "id = ".$id." and is_deleted = 0";
          $get_workshop_ownner = $this->Common_function_model->getmultiple_tables_records("exhibition_management",array("name","created_by","created_date","address"),"","","",$condition);
          $get_workshop_ownner_id = $get_workshop_ownner[0]["created_by"];
          $workshop_name = $get_workshop_ownner[0]["name"];

          $workshop_date = date("d-m-Y H:i:s",strtotime($get_workshop_ownner[0]["created_date"]));
          $workshop_address = $get_workshop_ownner[0]["address"];

          if($is_approved == 1){

              $wdata = array("is_approve" =>  1);
              $this->Common_function_model->update($this->table_name, $wdata, array('id' => $id, 'is_deleted' => 0));

              $join_tables = array(
                  "user_login_token as ult" =>  "ult.user_id = lm.id"
              );

              $condition = "lm.role_type != 2";
              $get_user_token = $this->Common_function_model->getmultiple_tables_records("login_master as lm",array("lm.id as id","ult.device_token as token"),$join_tables,"left","",$condition,"","","","","","lm.id");

              $condition = "lm.id =".$get_workshop_ownner_id;
              $get_user_detail = $this->Common_function_model->getmultiple_tables_records("login_master as lm",array("lm.id as id","lm.first_name","lm.last_name"),"","","",$condition);

              if(!empty($get_user_detail)){
                  $user_firstname = $get_user_detail[0]["first_name"];
                  $user_lastname = $get_user_detail[0]["last_name"];
              }

              $message = "Exhibition is organized by ".$user_firstname." ".$user_lastname." on ".$workshop_date." at ".$workshop_address;
          }
          else if ($is_approved == 2){

              $wdata = array("is_approve" =>  2,"reason" => $reason);
              $this->Common_function_model->update($this->table_name, $wdata, array('id' => $id, 'is_deleted' => 0));

              $join_tables = array(
                  "user_login_token as ult" =>  "ult.user_id = lm.id"
              );

              $condition = "lm.id = ".$get_workshop_ownner_id;
              $get_user_token = $this->Common_function_model->getmultiple_tables_records("login_master as lm",array("lm.id as id","ult.device_token as token"),$join_tables,"left","",$condition,"","","","","","lm.id");

              $message = "Your exhibition request is rejected by admin due to ".$reason;
          }

        //  pr($get_user_token); exit;

          if(!empty($get_user_token) && !empty($message)){
              
              $token = array_column($get_user_token,"token");
              $user_id = array_column($get_user_token,"id");

              $title = $workshop_name;
              $token = array_unique($token);
              $all_user_id = array_unique($user_id);

              $module_id = 6;
              $this->Common_function_model->sendPushNotificationAndroid($token,$title,$message,$module_id, related_id: $id);

              $user_push = array();
                if(!empty($all_user_id)){
                  foreach($all_user_id as $u_id){

                    $user_push[] = array(
                      "user_id" =>  $u_id,
                      "message" =>  $message,
                      "exhibition_id"  =>  $id,
                      "module_id" => 6,
                      "created_at"  =>  date("Y-m-d H:i:s"),
                      "created_by"  =>  $this->system_user_id,
                    );
                  }
                }
                //pr($user_push); exit;
              if(!empty($user_push)){
                $this->Common_function_model->insert_batch("push_notification",$user_push);
              }
          }

          $status_code = 200;
          $response = array(
            "success" =>  true,
            "status"  =>  $status_code,
            "message" =>  ($is_approved == 1) ? $this->lang->line('exhibition_approved') : $this->lang->line('exhibition_rejected'),
            "data"  =>  array()
          );
        }
        else{

          $status_code = 400;
          $response = array(
            "success" =>  false,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('exhibition_id_and_user_id_require'),
            "data"  =>  array()
          );
      }

      $this->response($response,$status_code);
    }

    /********************************* End Exhibition APIs ****************************************/
}

