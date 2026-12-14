<?php
namespace App\Controllers\Api;
use App\Controllers\ApiBaseController;
use App\Libraries\MemberNotification;
use App\Libraries\ParticipationBooking;
/*
    @Description : Workshop controller
    @Author 	 : Rahul Jhaveri
    @Date  		 : 18-10-2019
*/

//require_once APPPATH . 'third_party/PaypalPayouts/PaypalPayouts.php';

class Workshop_api extends ApiBaseController {

  function __construct()
  {
        parent::__construct();
		$this->table_name = 'workshop_management';
  }

  /*
  Description : Add Workshop
  Author name : Rahul Jhaveri
  Input Parameter :
  Date : 18-10-2019
  */
  public function add_workshop_post()
	{
    $is_approve = 0;
    if($this->system_user_role == 2){
        $is_approve = 1;
    }
    
		$insert_data['user_id'] = $this->system_user_id;
		$insert_data['name']  = $this->input->post("name");
		$insert_data['description'] = $this->input->post("description");
		$image = $this->input->post("workshop_image");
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
        $image_name = "workshop_image_".$random_str.".jpg";
        $image_name = strtolower($image_name);
        $image_path = $this->config->item("workshop_pic_big_path").$image_name;
        $res = base64_to_jpeg($image,$image_path);

        //create thumb images
        $this->load->model('Imageupload_model');
        $thumb_path = $this->config->item("workshop_pic_thumb_path");
        $width = $this->config->item("workshop_thumb_image_width");
        $height = $this->config->item("workshop_thumb_image_height");
        $this->Imageupload_model->uploadSmallImage($image_path,$thumb_path,$image_name,$width,$height);
        $insert_data["image"] =  $image_name;
    }

    if(!empty($insert_data['name'])){

          if(empty($id)){
            $workshop_id = $this->Common_function_model->insert($this->table_name,$insert_data);
            if ($workshop_id && $is_approve === 1) (new MemberNotification())->publishWorkshop((int) $workshop_id);
          }
          else{
            $condition = $this->workshopOwnerCondition($id);
            $this->Common_function_model->update($this->table_name,$insert_data,$condition);
          }
		      $con = array();
          /* Start :  Send Pushnotification*/
          if(empty($id)){

              /*$condition = "lm.id =".$this->system_user_id;
              $get_user_detail = $this->Common_function_model->getmultiple_tables_records("login_master as lm",array("lm.id as id","lm.first_name","lm.last_name"),"","","",$condition);

              $condition = "lm.is_deleted = 0 and lm.role_type = 2";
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
              $message = "Workshop - ".$cname." has added workshop on ".$address." from ".$from." to ".$end;

              $token = array_unique(array_column($workshop_user_list,"device_token"));
              $all_user_id = array_unique(array_column($workshop_user_list,"id"));

              $module_id = 5;
              $this->Common_function_model->sendPushNotificationAndroid($token,$title,$message,$module_id, related_id: $workshop_id);

              $user_push = array();
              if(!empty($all_user_id)){
                foreach($all_user_id as $u_id){

                  //pr($u_id);
                  $user_push[] = array(
                    "user_id" =>  $u_id,
                    "message" =>  $message,
                    "workshop_id"  =>  $workshop_id,
                    "module_id" => 5,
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
            "message" =>   empty($id) ? $this->lang->line('workshop_added') : $this->lang->line('workshop_upated'),
            "data"  =>  array()
          );
    }
    else{
      $status_code = 400;
      $response = array(
        "success" =>  false,
        "status"  =>  $status_code,
        "message" =>  $this->lang->line('provide_workshop_name'),
        "data"  =>  array()
      );
    }
    $this->response($response,$status_code);
  }

    /*
    Description : list of Workshop
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */
  public function workshop_list_get()
	{
      $user_id = $this->system_user_id;
	    $id = $this->input->get('id');
      $page_id = $this->input->get('page_id');
      $limit = $this->config->item("perpage");

      $offset = 0;
      if(!empty($page_id) && $page_id != 1){
        $offset = ($page_id - 1)*$limit;
      }

      $workshop_image = $this->config->item("workshop_pic_big_url");

      $fields = array(
		  "wm.id ",
		  "concat_ws(' ',lmt.first_name,lmt.last_name) as user_name",
		  "wm.name",
		  "wm.description",
      "case when wm.image is not null and wm.image != '' then concat('".$workshop_image."',wm.image) else '' end as image",
		  "DATE_FORMAT(wm.start_date,'%e-%m-%Y') as start_date",
		  "DATE_FORMAT(wm.end_date,'%e-%m-%Y') as end_date",
      "TIME_FORMAT(wm.start_time,'%h:%i %p') as start_time",
      "TIME_FORMAT(wm.end_time,'%h:%i %p') as end_time",
      "wm.address",
      "wm.registration_fees",
		  "wm.address",
      "crm.country_name",
      "wm.country_id",     
		  "sm.state_name",
      "wm.state_id",
		  "cm.city_name",
      "wm.city_id",
		  "am.area_name",
      "wm.area_id",
		  "wm.zipcode",
		  "wm.is_approve",
      "case when wm.is_approve = 0 then 'Pending' when wm.is_approve = 1 then 'Approved' when wm.is_approve = 2 then 'rejected' end as workshop_status",
      "case when wm.created_by = ".$this->system_user_id." and wm.is_approve = 0 then 1 else  0 end as is_edit",
      "case when wm.created_by = ".$this->system_user_id." and wm.is_approve = 0 then 1 else  0 end as is_delete",
      
		  // "wm.longitude"
	  );

    $condition = "wm.is_deleted = 0";
    if(!empty($id))
	  {
		  $condition .= " AND wm.id = ".$id;
	  }

    if($this->system_user_role == 1 || $this->system_user_role == 2){
      //  $condition .= "";
    }
    else {
      $condition .= " AND ((wm.created_by = ".$this->system_user_id." and  `wm`.`is_approve` = 0 and wm.status=1) or (wm.created_by != ".$this->system_user_id." and `wm`.`is_approve` = 1 and wm.status=1))";
      $condition .= ' AND '.ParticipationBooking::audienceCondition('wm', $this->system_user_id);
    }
    
	  $join_table = array(
        "country_master as crm" =>  "crm.id = wm.country_id",
    		"state_master as sm"	=>	"sm.id = wm.state_id",
    		"city_management as cm"	=>	"cm.id = wm.city_id",
    		"area_management as am"	=>	"am.id = wm.area_id",
    		"login_master as lmt"  =>    "lmt.id = wm.user_id"
		);

    $response_data = $this->Common_function_model->getmultiple_tables_records($this->table_name." as wm",$fields,$join_table,"left","",$condition,"",$limit,$offset,"wm.id","desc","");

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
    Description : Edit Workshop
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */

  public function edit_workshop_post()
	{
		$edit_data['id'] = $this->input->post("id");
		$edit_data['user_id'] = $this->input->post("user_id");
		$edit_data['name']  = $this->input->post("name");
		$edit_data['description'] = $this->input->post("description");
		$image = $this->input->post("workshop_image");
		$edit_data['start_date'] = date("Y-m-d",strtotime($this->input->post("start_date")));
		$edit_data['end_date'] = date("Y-m-d",strtotime($this->input->post("end_date")));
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
		// $edit_data['latitude'] = $this->input->post("latitude");
		// $edit_data['longitude'] = $this->input->post("longitude");
		$edit_data["modified_by"]    =  $this->system_user_id;
		$edit_data["modified_date"]  =  date("Y-m-d H:i:s");

    if(!empty($image)){

          // upload main image
          $random_str = substr($this->Common_function_model->randr(),0,10);
          $image_name = "workshop_image_".$random_str.".jpg";
          $image_name = strtolower($image_name);
          $image_path = $this->config->item("workshop_pic_big_path").$image_name;
          $res = base64_to_jpeg($image,$image_path);

          //create thumb images
          $this->load->model('Imageupload_model');
          $thumb_path = $this->config->item("workshop_pic_thumb_path");
          $width = $this->config->item("workshop_thumb_image_width");
          $height = $this->config->item("workshop_thumb_image_height");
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

		//pr($check); exit;

      if(!empty($check))
		  {
          $this->Common_function_model->update($this->table_name,$edit_data,$condition);

          $status_code = 200;
          $response = array(
            "success" =>  true,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('workshop_upated'),
            "data"  =>  array()
          );
        }
        else{
          $status_code = 202;
          $response = array(
            "success" =>  false,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('workshop_not_exist'),
            "data"  =>  array()
          );
        }
      }
      else{
        $status_code = 400;
        $response = array(
          "success" =>  false,
          "status"  =>  $status_code,
          "message" =>  $this->lang->line('workshop_not_exist'),
          "data"  =>  array()
        );
      }
      $this->response($response,$status_code);
    }

	/*
    Description : Change Workshop status
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */

    public function change_workshop_status_post()
	  {
	    $edit_data['id'] = $this->input->post("id");
      $edit_data['status'] = $this->input->post("status");

      if(!empty($edit_data['id']))
	    {
        $condition = $this->workshopOwnerCondition($edit_data['id']);
        $check = $this->Common_function_model->getmultiple_tables_records($this->table_name,array("id"),"","","",$condition);

        if(!empty($check))
		    {
          $this->Common_function_model->update($this->table_name,$edit_data,$condition);
          if ((int) $edit_data['status'] === 1) (new MemberNotification())->publishWorkshop((int) $edit_data['id']);

          $status_code = 200;
          $response = array(
            "success" =>  true,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('workshop_status_updated'),
            "data"  =>  array()
          );
        }
        else{
          $status_code = 202;
          $response = array(
            "success" =>  false,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('workshop_not_exist'),
            "data"  =>  array()
          );
        }
      }
      else{
        $status_code = 400;
        $response = array(
          "success" =>  false,
          "status"  =>  $status_code,
          "message" =>  $this->lang->line('workshop_not_exist'),
          "data"  =>  array()
        );
      }
      $this->response($response,$status_code);
    }

	/*
    Description : To delete Workshop
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */

    public function delete_workshop_post()
	  {
      $workshop_id = $this->input->post("id");

	  $condition = $this->workshopOwnerCondition($workshop_id);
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
        "message" =>  $this->lang->line('workshop_deleted'),
        "data"  =>  array()
      );

      $this->response($response,$status_code);
    }

    public function approve_reject_workshop_post(){

        if (!\Config\Database::connect()->table('login_master')->where('id', (int) $this->system_user_id)
            ->whereIn('role_type', array(1, 2))->where('status', 1)->where('is_deleted', 0)->countAllResults()) {
          return $this->response(array('success' => false, 'status' => 403, 'message' => 'Admin access required.', 'data' => array()), 403);
        }
        $id = (int) $this->input->post('id');
        $is_approved = $this->input->post('is_approved');
        $reason = $this->input->post("reason");

        if(!empty($id)){

          $condition = "id = ".$id." and is_deleted = 0";
          $get_workshop_ownner = $this->Common_function_model->getmultiple_tables_records("workshop_management",array("name","created_by"),"","","",$condition);
          if (!$get_workshop_ownner) {
              return $this->response(array('success' => false, 'status' => 404, 'message' => 'Workshop not found.', 'data' => array()), 404);
          }
          $get_workshop_ownner_id = $get_workshop_ownner[0]["created_by"];
          $workshop_name = $get_workshop_ownner[0]["name"];

          if($is_approved == 1){

              $wdata = array("is_approve" =>  1);
              $this->Common_function_model->update($this->table_name, $wdata, array('id' => $id, 'is_deleted' => 0));

              (new MemberNotification())->publishWorkshop($id);
          }
          else if ($is_approved == 2){

              $wdata = array("is_approve" =>  2,"reason" => $reason);
              $this->Common_function_model->update($this->table_name, $wdata, array('id' => $id, 'is_deleted' => 0));

              $join_tables = array(
                  "user_login_token as ult" =>  "ult.user_id = lm.id"
              );

              $condition = "lm.id = ".$get_workshop_ownner_id;
              $get_user_token = $this->Common_function_model->getmultiple_tables_records("login_master as lm",array("lm.id as id","ult.device_token as token"),$join_tables,"left","",$condition,"","","","","","lm.id");

              $message = "Your workshop request is rejected by admin due to ".$reason;
          }

          if(!empty($get_user_token) && !empty($message)){

              $token = array_column($get_user_token,"token");
              $user_id = array_column($get_user_token,"id");

              $title = $workshop_name;
              $token = array_unique($token);
              $all_user_id = array_unique($user_id);

              $module_id = 5;
              $this->Common_function_model->sendPushNotificationAndroid($token,$title,$message,$module_id, related_id: $id);

              $user_push = array();
                if(!empty($all_user_id)){
                  foreach($all_user_id as $u_id){

                    $user_push[] = array(
                      "user_id" =>  $u_id,
                      "message" =>  $message,
                      "workshop_id"  =>  $id,
                      "module_id" => 5,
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
            "message" =>  ($is_approved == 1) ? $this->lang->line('workshop_approved') : $this->lang->line('workshop_rejected'),
            "data"  =>  array()
          );
        }
        else{

          $status_code = 400;
          $response = array(
            "success" =>  false,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('workshop_id_and_user_id_require'),
            "data"  =>  array()
          );
      }

      $this->response($response,$status_code);
    }

    private function workshopOwnerCondition($id)
    {
        $condition = array('id' => (int) $id, 'is_deleted' => 0);
        if (!in_array((int) $this->system_user_role, array(1, 2), true)) {
            $condition['created_by'] = (int) $this->system_user_id;
        }
        return $condition;
    }

    /********************************* End Workshop APIs ****************************************/
}

