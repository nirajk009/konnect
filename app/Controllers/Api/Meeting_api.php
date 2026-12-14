<?php
namespace App\Controllers\Api;
use App\Controllers\ApiBaseController;
/*
    @Description        :Entity WS controller
    @Author             :Samkit Kanadia
    @Date               :23-06-2018
*/

//require_once APPPATH . 'third_party/PaypalPayouts/PaypalPayouts.php';

class Meeting_api extends ApiBaseController {
  function __construct() {
        parent::__construct();
		$this->table_name = 'meetings';
	}

    public function add_meeting_post($flag='0'){
      
      $title = $this->input->post("title");
      $id = $this->input->post("id");
      $meeting_type = $this->input->post("meeting_type");
      $description = $this->input->post("description");
      // $meeting_date = $this->input->post("meeting_date");
      $starttime = $this->input->post("start_datetime");
      $endtime = $this->input->post("end_datetime");
      $address = $this->input->post("address");
      $state_id = $this->input->post("state_id");
      $city_id = $this->input->post("city_id");
      $area_id = $this->input->post("area_id");
      $zipcode = $this->input->post("zipcode");
      $latitude = $this->input->post("latitude");
      $longitude = $this->input->post("longitude");
      $chapter_id = $this->input->post("chapter_id");
      $forum_id = $this->input->post("forum_id");
      $user_id = $this->input->post("user_id");
      $mid = $meeting_id = $this->input->post("meeting_id");
      $meeting_user = $this->input->post("meeting_user");

      $is_error = 1;
      if($meeting_type == 3 || $meeting_type == 4)
      {
        if(empty($forum_id)){
          $is_error = 0;
        }
      }

      if(!empty($title) && !empty($meeting_type) && !empty($starttime) && !empty($endtime) &&
      !empty($state_id) && !empty($city_id) && !empty($area_id) && !empty($chapter_id) && $is_error)
      {
        $meeting_array = array(
          "meeting_type"  =>  $meeting_type,
          "title"         =>  $title,
          "description"   =>  $description,
          "start_datetime"=>  date("Y-m-d H:i:s",strtotime($starttime)),
          "end_datetime"  =>  date("Y-m-d H:i:s",strtotime($endtime)),
          "address"       =>  $address,
          "state_id"      =>  $state_id,
          "city_id"       =>  $city_id,
          "area_id"       =>  $area_id,
          "zipcode"       =>  $zipcode,
          "latitude"      =>  $latitude,
          "longitude"     =>  $longitude,
          "created_by"    =>  $this->system_user_id,
          "created_date"  =>  date("Y-m-d H:i:s")
        );

        $is_update = 0;
        $response = array();
        if(!empty($meeting_id)){
            $this->load->helper('meeting');
            $response = update_push_notification($meeting_id,$chapter_id,$forum_id);
            $condition = "id = ".$meeting_id;
            $this->Common_function_model->update($this->table_name,$meeting_array,$condition);
            $is_update = 1;
        }
        else{
            $meeting_id = $this->Common_function_model->insert($this->table_name,$meeting_array);
        }

        if(!empty($meeting_user) && !is_array($meeting_user)){

          $meeting_user = str_replace('"','',$meeting_user);
          $meeting_user = str_replace("'","",$meeting_user);
          $meeting_user = explode(",",$meeting_user);
        }

        if(!empty($chapter_id) && !is_array($chapter_id)){

          $chapter_id = str_replace('"','',$chapter_id);
          $chapter_id = str_replace("'","",$chapter_id);
          $chapter_id = explode(",",$chapter_id);
        }

        if(!empty($forum_id) && !is_array($forum_id)){

          $forum_id = str_replace('"','',$forum_id);
          $forum_id = str_replace("'","",$forum_id);
          $forum_id = explode(",",$forum_id);
        }

        if(!empty($is_update)){

            $condition = "meeting_id = ".$meeting_id;
            $this->Common_function_model->delete("chapter_forum_meeting_transaction",$condition);

            $condition = "meeting_id = ".$meeting_id;
            $this->Common_function_model->delete("meeting_invite_users",$condition);
        }

          $meeting_forum = array();
          if(!empty($forum_id)){
            foreach($forum_id as $key => $fr_id){

              $condition = "id = ".$fr_id;
              $get_chapter = $this->Common_function_model->getmultiple_tables_records("forum_management",array("chapter_id"),"","","",$condition);

              $meeting_forum[] = array(
                "meeting_id"  =>  $meeting_id,
                "chapter_id"  =>  !empty($get_chapter) ? $get_chapter[0]["chapter_id"] : 0,
                "forum_id"    =>  $fr_id,
                "created_by"  =>  $this->system_user_id,
                "created_date"  =>  date("Y-m-d H:i:s"),
                "status"    =>  1
              );
            }
          }

          if(!empty($chapter_id)){
            foreach($chapter_id as $ch_id){
              $meeting_forum[] = array(
                "meeting_id"  =>  $meeting_id,
                "chapter_id"  =>  $ch_id,
                "forum_id"    =>  0,
                "created_by"  =>  $this->system_user_id,
                "created_date"  =>  date("Y-m-d H:i:s"),
                "status"    =>  1
              );

            }
          }

          if(!empty($meeting_forum)){
              $this->Common_function_model->insert_batch("chapter_forum_meeting_transaction",$meeting_forum);
          }

          $condition = "ucfm.status = 1";
          if(!empty($chapter_id)){
            $condition .= " and (ucfm.chapter_id in (".implode(',',$chapter_id).")";
          }
          if(!empty($forum_id)){
            $condition .= " OR ucfm.forum_id in (".implode(',',$forum_id)."))";
          }
          else{
            $condition .= ")";
          }
          $join_table = array(
            "login_master as lm"  =>  "ucfm.user_id = lm.id"
          );
          $condition .= " and lm.is_deleted = 0 and ucfm.role_type != 2";
          $meeting_user = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction as ucfm",array("ucfm.user_id"),$join_table,"left","",$condition);

          $user_id_array = array();
          if(!empty($meeting_user)){
            foreach($meeting_user as $val){

              $condition = "ucfm.user_id = ".$val["user_id"];
              $join_tables = array(
                "forum_management as cfm" =>  "cfm.id = ucfm.forum_id",
              );
              $check = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction as ucfm",array("cfm.id as forum_id","cfm.chapter_id"),$join_tables,"left","",$condition);

              if(!empty($check)){
                $user_id_array[] = $val["user_id"];
                $chater_user[] = array(
                  "meeting_id"  =>  $meeting_id,
                  "user_id"     =>  $val["user_id"],
                  "created_by"  =>  $this->system_user_id,
                  "created_date"  =>  date("Y-m-d H:i:s"),
                );
              }
            }
          }

          if(!empty($chater_user)){

            if($meeting_type == 1){
              $type = "Chapter meeting";
            }
            else if($meeting_type == 2){
              $type = "Inter chapter meeting";
            }
            else if($meeting_type == 3){
              $type = "Circle meeting";
            }
            else if($meeting_type == 4){
              $type = "Inter circle meeting";
            }
	
            if(empty($mid)){
              $unique_user_id = array();
                  $unique_user_id = array_unique($user_id_array);
              $msg = "Konnect - ".$type." has been shedule on ".date('d-m-Y h:i a',strtotime($starttime))." at ".$address;
              $this->Common_function_model->send_push_notification($unique_user_id,$msg,$meeting_id,0,1);
            }

            if(!empty($response)){
              if(!empty($response["removed_push"])){
                $unique_user_id = array();
                  $unique_user_id = array_unique($response["removed_push"]);
                $this->Common_function_model->delete("meeting_invite_users","meeting_id = ".$meeting_id." and user_id in (".implode(',',$response["removed_push"]).")");
		$msg = "Konnect - ".$type." shedule on ".date('d-m-Y h:i a',strtotime($starttime))." at ".$address." has been cancelled";
                $this->Common_function_model->send_push_notification($unique_user_id,$msg,0,0,1);
              }

              if(!empty($response["send_push"])){
                $msg = "Konnect - ".$type." has been shedule on ".date('d-m-Y h:i a',strtotime($starttime))." at ".$address;
                $this->Common_function_model->send_push_notification($response["send_push"],$msg,$meeting_id,0,1);
              }

              if(!empty($response["update"])){
		$this->Common_function_model->delete("meeting_invite_users","meeting_id = ".$meeting_id." and user_id in (".implode(',',$response["update"]).")");
                $msg = "Konnect - ".$type." has been reshedule on ".date('d-m-Y h:i a',strtotime($starttime))." at ".$address;
                $unique_user_id = array();
                  $unique_user_id = array_unique($response["update"]);
                $this->Common_function_model->send_push_notification($unique_user_id,$msg,$meeting_id,0,1);
              }
            }

            $this->Common_function_model->insert_batch("meeting_invite_users",$chater_user);
          }

        if(empty($is_update)){
            $status_code = 200;
            $response = array(
              "success" =>  true,
              "status"  =>  200,
              "message" =>  $this->lang->line('meeting_added'),
              "data"  =>  array()
            );
        }
        else
        {
          $status_code = 200;
          $response = array(
            "success" =>  true,
            "status"  =>  200,
            "message" =>  "Meeting updated successfully",
            "data"  =>  array()
          );
        }
      }
      else{
        $status_code = 202;
        $response = array(
          "success" =>  false,
          "status"  =>  202,
          "message" =>  $this->lang->line('common_provide_required_parameter'),
          "data"  =>  array()
        );
      }

      $this->response($response,$status_code);
    }

    public function get_forum_meeting_get(){

    }

  /*
    Description : To get the list of Meeting
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */
    public function meeting_list_get()
	  {
  	    $id = $this->input->get('meeting_id');
        $page_id = $this->input->get('page_id');
        $limit = $this->config->item("perpage");
        $month = $this->input->get("month");
        $year = $this->input->get("year");
        $meeting_accepted = $this->input->get("meeting_accepted");

        $offset = 0;
        if(!empty($page_id) && $page_id != 1){
          $offset = ($page_id - 1)*$limit;
        }

        $fields = array(
    		  "m.id as meeting_id",
          "m.meeting_type",
          "mt.name as meetting_type_name",
    		  "CONCAT(UCASE(LEFT(m.title, 1)),
                             LCASE(SUBSTRING(m.title, 2))) as title",
    		  "m.description",
    		  "DATE_FORMAT(m.start_datetime,'%e-%m-%Y %h:%i %p') as start_datetime",
    		  "DATE_FORMAT(m.end_datetime,'%e-%m-%Y %h:%i %p') as end_datetime",
    		  "m.address",
          "sm.id as state_id",
    		  "sm.state_name",
          "cm.id as city_id",
    		  "cm.city_name",
          "am.id as area_id",
    		  "am.area_name",
          "group_concat(distinct(cfm.id)) as forum_id",
    		  "group_concat(distinct(CONCAT(UCASE(LEFT(cfm.name, 1)),
                             LCASE(SUBSTRING(cfm.name, 2))))) as forum_name",
          "group_concat(distinct(cfc.id)) as chapter_id",
    		  "group_concat(distinct(CONCAT(UCASE(LEFT(cfc.name, 1)),
                             LCASE(SUBSTRING(cfc.name, 2))))) as chapter_name",
    		  "m.zipcode",
    		  "m.latitude",
    		  "m.longitude",
          "ucfm.role_type",
          "case when ((".$this->system_user_role." < ucfm.role_type and ".$this->system_user_role." < 6) or ".$this->system_user_role." = 2 OR ".$this->system_user_role." = ucfm.role_type) then 1 else 0 end as is_edit",
          "case when ((".$this->system_user_role." < ucfm.role_type and ".$this->system_user_role." < 6) or ".$this->system_user_role." = 2 OR ".$this->system_user_role." = ucfm.role_type) then 1 else 0 end as is_delete",
          "group_concat(distinct(miu.user_id)) as meeting_user"
  	  );

  	  $condition = '';
      if($this->system_user_role != 2){
        $condition = "m.status = 1";

        if(!empty($month)){
          $condition .= " and month(m.start_datetime) = ".$month;
          //$meeting_accepted = 1;
        }
        if(!empty($year)){
          $condition .= " and year(m.start_datetime) = ".$year;
          //$meeting_accepted = 1;
        }

        if(!empty($meeting_accepted)){
          $condition .= " and miu.is_accepted = 1";
          $condition .= " and miu.user_id = ".$this->system_user_id;
        }
        else{
          $condition .= " and miu.user_id = ".$this->system_user_id;
        }
      }

      if($this->system_user_role == 2){
        if(!empty($month)){
          $condition .= "month(m.start_datetime) = '".$month."'";
          //$meeting_accepted = 1;
        }
        if(!empty($year)){
          $condition .= " and year(m.start_datetime) = '".$year."'";
          //$meeting_accepted = 1;
        }
      }

  	  $join_table = array(
    		"state_master as sm"	=>	"sm.id = m.state_id",
    		"city_management as cm"	=>	"cm.id = m.city_id",
    		"area_management as am"	=>	"am.id = m.area_id",
    		"chapter_forum_meeting_transaction as cfmt"	=>	"m.id = cfmt.meeting_id",
    		"forum_management as cfm"	=>	"cfm.id = cfmt.forum_id",
    		"chapter_management as cfc"	=>	"cfc.id = cfmt.chapter_id",
        "user_chapter_forum_transaction as ucfm"  =>  "ucfm.user_id = m.created_by",
        "meeting_invite_users as miu"  =>  "miu.meeting_id = m.id",
        "meeting_type as mt"  =>  "mt.id = m.meeting_type"
  	  );

    if(!empty($id)){
          if(!empty($condition)){
              $condition .= " and m.id = ".$id;
          }
          else{
            $condition .= " m.id = ".$id;
          }
      }

      $response_data1 = $this->Common_function_model->getmultiple_tables_records($this->table_name." as m",$fields,$join_table,"left","",$condition,"",$limit,$offset,"m.id","desc","m.id");
       $response_data = array();
           if(!empty($response_data1))
            {
              $i = 0;
              foreach ($response_data1 as $raw) {
                foreach ($raw as $key => $value) {
                 $response_data[$i][$key] = !empty($value)?$value:"";
               
              }
                $i++;
              }
            }
      //echo $this->db->last_query(); die;

      // lq();
      $join_table = array(
        "chapter_forum_meeting_transaction as cfmt"	=>	"m.id = cfmt.meeting_id",
        "meeting_invite_users as miu"  =>  "miu.meeting_id = m.id"
      );
      $total_rows = $this->Common_function_model->getmultiple_tables_records($this->table_name." as m",array("m.id"),$join_table,"left","",$condition,"","","","","","m.id");

	    if(!empty($response_data)){

          $status_code = 200;
          $response["success"]  =  true;
          $response["status"]   =  $status_code;
          $response["message"]  = $this->lang->line('common_success');
          $response["data"]		= $response_data;
          $response["total_rows"]		= count($total_rows);
      }
      else
      {
          $status_code = 200;
          $response["success"] =  true;
          $response["status"]  =  $status_code;
          $response["message"]  = $this->lang->line('common_no_record_found');
          $response["data"] = array();
      }

      $this->response($response,$status_code);
    }

    public function meeting_attendance_get(){
      $meeting_id = $this->input->get("meeting_id");

      $fields = array(
        "mu.id",
        "mu.meeting_id as meeting_id",
        "concat(CONCAT(UCASE(LEFT(lm.first_name, 1)),
                           LCASE(SUBSTRING(lm.first_name, 2))),' ',CONCAT(UCASE(LEFT(lm.last_name, 1)),
                                              LCASE(SUBSTRING(lm.last_name, 2))),' ','(',lm.mobile_primary,')') as name",
        'lm.id as userId',
        'case when mu.is_accepted = 0 then "Pending" when mu.is_accepted = 1 then "Accepted" when mu.is_accepted = 2 then "Rejected" end as is_accepted',
        "mu.is_accepted as is_accepted_flag"
      );
      $join_tables = array(
        "login_master as lm"  =>  "lm.id = mu.user_id"
      );
      $condition = "mu.meeting_id = ".$meeting_id." and lm.is_deleted = 0";
      $meeting_users = $this->Common_function_model->getmultiple_tables_records("meeting_invite_users as mu",$fields,$join_tables,"left","",$condition);

      $status_code = 200;
      $response["success"]  =  true;
      $response["status"]   =  $status_code;
      $response["message"]  = $this->lang->line('common_success');
      $response["data"]		= $meeting_users;

      $this->response($response,$status_code);
    }

   /*
    Description : To edit meeting
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */

    public function edit_meeting_post()
    {
        $this->add_meeting_post();
    }

	/*
    Description : To listing of meeting type
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */

	public function listing_meeting_type_get()
	{
	  $page_id = $this->input->get('page_id');
      $limit = $this->config->item("perpage");

      $offset = 0;
      if(!empty($page_id) && $page_id != 1){
        $offset = ($page_id - 1)*$limit;
      }

        $fields = array("*");

	  $condition = array(
				"status"  =>  1
		  );

	   // Select record by id

	  if(!empty($id))
	  {
		  $condition = array(
				"id"  =>  $id
		  );
	  }

      $response_data = $this->Common_function_model->getmultiple_tables_records("meeting_type",$fields,"","","",$condition,"",$limit,$offset,"id","asc","");

	 // echo $this->db->last_query(); exit;

	  if(!empty($response_data)){

          $status_code = 200;
          $response["success"]  =  true;
          $response["status"]   =  $status_code;
          $response["message"]  =  $this->lang->line('common_success');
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
    Description : To change meeting status
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */

    public function change_meeting_status_post()
	  {
	      $edit_data['id'] = $this->input->post("meeting_id");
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
            "message" =>  $this->lang->line('meeting_status_updated'),
            "data"  =>  array()
          );
        }
        else{
          $status_code = 202;
          $response = array(
            "success" =>  false,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('meeting_not_exist'),
            "data"  =>  array()
          );
        }
      }
      else{
        $status_code = 400;
        $response = array(
          "success" =>  false,
          "status"  =>  $status_code,
          "message" =>  $this->lang->line('meeting_not_exist'),
          "data"  =>  array()
        );
      }
      $this->response($response,$status_code);
    }

	/*
    Description : To delete Meeting
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */

    public function delete_meeting_post()
	  {
      $meeting_id = $this->input->post("meeting_id");

	    $condition = array(
			      "id"  =>  $meeting_id
		  );

      $this->Common_function_model->delete($this->table_name,$condition);
      $condition = "meeting_id = ".$meeting_id;
      $this->Common_function_model->delete("chapter_forum_meeting_transaction",$condition);
      $condition = "meeting_id = ".$meeting_id;
      $this->Common_function_model->delete("meeting_invite_users",$condition);

      $status_code = 200;
      $response = array(
        "success" =>  true,
        "status"  =>  $status_code,
        "message" =>  $this->lang->line('meeting_deleted'),
        "data"  =>  array()
      );

      $this->response($response,$status_code);
    }

    public function meeting_accept_reject_post(){
        $meeting_id = $this->input->post("meeting_id");
        $is_accepted = $this->input->post("is_accept");

        $condition = "user_id = ".$this->system_user_id." and meeting_id = ".$meeting_id;
        $this->Common_function_model->update("meeting_invite_users",array("is_accepted"=>$is_accepted),$condition);

        $status_code = 200;
        $response = array(
          "success" =>  true,
          "status"  =>  $status_code,
          "message" =>  $this->lang->line('common_meeting_attandance_update_label'),
          "data"  =>  array()
        );

        $this->response($response,$status_code);
    }
    /********************************* End chapter APIs ****************************************/
}

