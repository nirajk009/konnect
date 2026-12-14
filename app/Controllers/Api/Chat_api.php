<?php
namespace App\Controllers\Api;
use App\Controllers\ApiBaseController;
/*
    @Description        :Entity WS controller
    @Author             :Samkit Kanadia
    @Date               :23-06-2018
*/

class Chat_api extends ApiBaseController {
  function __construct() {
        parent::__construct();
		    $this->table_name = 'chapter_management';
    }

    public function get_group_list_get(){

      $is_desable = $this->check_chat_status();
      $chapter_forum = array();
      $total = 0;
      if(!$is_desable){
        $fields = array("cm.id","cm.name");
        $search_group = $this->input->get("search_text");
        $join_table = array(
          "user_chapter_forum_transaction as ucfm"  =>  "ucfm.chapter_id = cm.id",
        );
        $perpage = $this->config->item("perpage");
        $page_id = $this->input->get("page_id");
        $offset = 0;
        if(!empty($page_id)){
          $offset = ($page_id - 1) * $perpage;
        }

        $condition = "ucfm.user_id = ".$this->system_user_id." and cm.status = 1";
        if($this->system_user_role == 2){
            $condition = "cm.status = 1";
        }
        else{
            $condition = "cm.status = 1 and cm.id = ".$this->user_chapter_id;
        }
        if(!empty($search_group)){
          $join_table["forum_management as fm"] = "fm.chapter_id = cm.id";
          // $condition .= " and fm.name like '%".$search_group."%'";
          $condition .= " and ( cm.name like '%".$search_group."%' or fm.name like '%".$search_group."%')";
        }
        $get_chapter = $this->Common_function_model->getmultiple_tables_records("chapter_management as cm",$fields,$join_table,"left","",$condition,"","","","cm.id","desc","cm.id");

        $fields = array("cm.id");
        $join_table = array(
          "user_chapter_forum_transaction as ucfm"  =>  "ucfm.chapter_id = cm.id",
        );
        $condition .= " and ucfm.user_id is not null";
        if(!empty($search_group)){
          $join_table["forum_management as fm"] = "fm.chapter_id = cm.id";
          //$condition .= " and fm.name like '%".$search_group."%'";
           $condition .= " and ( cm.name like '%".$search_group."%' or fm.name like '%".$search_group."%')";
        }

        $total_chapter = $this->Common_function_model->getmultiple_tables_records("chapter_management as cm",$fields,$join_table,"left","",$condition,"","","","","","cm.id");
        $total = count($total_chapter);

        $chapter_forum = array();
        if(!empty($get_chapter)){
          foreach($get_chapter as $val){

            $fields = array(
              "fm.id as forum_id",
              "fm.name as forum_name",
              "ucfm.user_id",
              "count(distinct(ucfm.user_id)) as total_user"
            );
            $join_table = array(
              "user_chapter_forum_transaction as ucfm"  =>  "ucfm.forum_id = fm.id",
            );
            $condition = "fm.chapter_id = ".$val['id']." and ucfm.user_id = ".$this->system_user_id." and fm.status = 1";
            if($this->system_user_role == 2 || $this->system_user_role == 3 || $this->system_user_role == 4){
                $condition = "fm.status = 1 and fm.chapter_id = ".$val["id"];
            }
            else{
              $condition = "fm.status = 1 and fm.id = ".$this->user_forum_id." and fm.chapter_id = ".$val["id"];
            }
            $condition .= " and ucfm.user_id is not null";
            if(!empty($search_group)){
              //$condition .= " and fm.name like '%".$search_group."%'";
               $join_table["chapter_management as cm"] = "cm.id = fm.chapter_id";
               $condition .= " and ( cm.name like '%".$search_group."%' or fm.name like '%".$search_group."%')";
            }
            $user_forum = $this->Common_function_model->getmultiple_tables_records("forum_management as fm",$fields,$join_table,"left","",$condition,"","","","fm.id","desc","fm.id");

            if(!empty($user_forum)){
              $chapter_forum[] = array(
                "chapter_id"  =>  $val["id"],
                "chapter_name"  =>  $val["name"],
                "total_forum" =>  count($user_forum),
                "chapter_forum" =>  $user_forum
              );
            }
          }
        }
      }

      $status_code = 200;
      $response = array(
        "success" =>  true,
        "status"  =>  $status_code,
        "message" =>  $this->lang->line('common_success'),
        "data"  =>  $chapter_forum,
        "total_record"  =>  $total,
        "isDisabled"  =>  $is_desable ? "Yes" : "No"
      );

      $this->response($response,$status_code);
    }

    public function user_contact_get(){
      $user_pic = $this->config->item("user_pic_thumb_url");
      $search_text = $this->input->get("search_text");

      $is_desable = $this->check_chat_status();
      $special_users = array();
      $users = array();
      $total_record = 0;
      if(!$is_desable){
        $fields = array(
          "lm.id",
          "concat_ws(' ',lm.first_name,lm.last_name) as name",
          "ucfm.chapter_id",
          "ucfm.forum_id",
          "case when lm.profile_photo != '' then concat('".$user_pic."',lm.profile_photo) else '' end as profile_photo"
        );
        $join_table = array(
          "login_master as lm"  =>  "ucfm.user_id = lm.id",
        );

        $perpage = 100;
        $page_id = $this->input->get("page_id");
        $offset = 0;
        if(!empty($page_id)){
          $offset = ($page_id - 1) * $perpage;
        }

        $condition = "lm.status = 1 and lm.is_deleted = 0 and lm.role_type != 8 and lm.id != ".$this->system_user_id;
        if($this->system_user_role == 3 || $this->system_user_role == 4){
            $condition .= " and ucfm.chapter_id = ".$this->user_chapter_id;
        }
        else if($this->system_user_role == 5 || $this->system_user_role == 6){
            $condition .= " and ucfm.forum_id = ".$this->user_forum_id." and ucfm.role_type not in (3,4)";
        }
        else if($this->system_user_role == 7){
          $condition .= " and ucfm.forum_id = ".$this->user_forum_id." and ucfm.role_type not in (3,4,5,6)";
        }
        if(!empty($search_text)){
          $fullname = explode(" ",$search_text);
          $first_name = $search_text;
          $last_name = '';
          if(count($fullname) == 2){
            $first_name = $fullname[0];
            $last_name = $fullname[1];
            $condition .= " and (lm.first_name like '%".$first_name."%' or lm.last_name like '%".$last_name."%' or lm.mobile_primary like '%".$search_text."%' or lm.email like '%".$search_text."%')";
          }
          else{
            $condition .= " and (lm.first_name like '%".$first_name."%' or lm.mobile_primary like '%".$search_text."%' or lm.email like '%".$search_text."%')";
          }
        }
        $users = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction as ucfm",$fields,$join_table,"left","",$condition,"",$perpage,$offset,"lm.first_name,lm.last_name","asc","lm.id");
        // lq();
        $total = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction as ucfm",$fields,$join_table,"left","",$condition,"","","","","","lm.id");
        $total_record = count($total);

        $special_users = array();
        if($this->system_user_role != 2){
          $user_pic = $this->config->item("user_pic_thumb_url");
          $condition = "lm.role_type = 2";
          if($this->system_user_role == 5 || $this->system_user_role == 6){
            $condition .= " or (ucft.chapter_id = ".$this->user_chapter_id." and lm.role_type in (3,4))";
          }
          else if($this->system_user_role == 7){
            $condition .= " or (ucft.forum_id = ".$this->user_forum_id." and lm.role_type in (5,6)) or (ucft.chapter_id = ".$this->user_chapter_id." and lm.role_type in (3,4))";
          }

          if(!empty($search_text)){
            $fullname = explode(" ",$search_text);
            $first_name = $search_text;
            $last_name = '';
            if(count($fullname) == 2){
              $first_name = $fullname[0];
              $last_name = $fullname[1];
              $condition .= " and (lm.first_name like '%".$first_name."%' or lm.last_name like '%".$last_name."%' or lm.mobile_primary like '%".$search_text."%' or lm.email like '%".$search_text."%')";
            }
            else{
              $condition .= " and (lm.first_name like '%".$first_name."%' or lm.mobile_primary like '%".$search_text."%' or lm.email like '%".$search_text."%')";
            }
          }
          $fields = array(
            "lm.id",
            "concat_ws(' ',lm.first_name,lm.last_name) as name",
            "case when profile_photo != '' then concat('".$user_pic."',profile_photo) else '' end as profile_photo",
            "lm.role_type",
            "ucft.chapter_id",
          );
          $join_table = array(
            "user_chapter_forum_transaction as ucft"  =>  "ucft.user_id = lm.id"
          );
          $special_users = $this->Common_function_model->getmultiple_tables_records("login_master as lm",$fields,$join_table,"left","",$condition);
        }
      }

      $status_code = 200;
      $response = array(
        "success" =>  true,
        "status"  =>  $status_code,
        "message" =>  $this->lang->line('common_success'),
        "data"  =>  array("special_user"=>$special_users,"normal_user"=>$users),
        "total_record"  =>  $total_record,
        "isDisabled"  =>  $is_desable ? "Yes" : "No"
      );

      $this->response($response,$status_code);
    }

    public function upload_media_file_post(){

        $media_data =  $this->input->post("media_data");
        $upload_url = array();
        $error_data = array();

      	$log = array(
      		"post_data"	=>	json_encode($_POST),
      		"file_data"	=>	json_encode($_FILES)
      	);
      	$this->Common_function_model->insert("chat_log",$log);
      	$ptype = $this->input->post("type");

        if(!empty($_FILES)){
          $media_file = $_FILES["media_file"];
          if(!empty($media_file)){
            foreach($media_file["name"] as $key => $val){
              if(!empty($media_file["name"][$key])){
	            $obj = array(
                "name"      =>  $media_file["name"][$key],
                "type"      =>  $media_file["type"][$key],
                "tmp_name"  =>  $media_file["tmp_name"][$key],
                "error"     =>  $media_file["error"][$key],
                "size"      =>  $media_file["size"][$key],
              );

              $ext = '';
              if(!empty($obj["type"])){
                list(,$ext) = explode(".",$obj["name"]);
              }
              $_FILES = array();
              $_FILES["media_file"] = $obj;

	            if($ptype == 1){
                $ext = "jpg";
              }
              else if($ptype == 2){
                $ext = "mp3";
              }
              else if($ptype == 3){
                $ext = "mp4";
              }
              $configVideo['upload_path'] = $this->config->item("chat_media_big_path"); # check path is correct
              $configVideo['max_size'] = '1024000000';
              $configVideo['allowed_types'] = '*'; # add video extenstion on here
              $configVideo['overwrite'] = FALSE;
              $configVideo['remove_spaces'] = TRUE;
              $video_name = strtolower(substr($this->Common_function_model->randr(),0,10).".".$ext);
              $configVideo['file_name'] = $video_name;

              $this->load->library('upload', $configVideo);
              $this->upload->initialize($configVideo);

              if (!$this->upload->do_upload('media_file')) # form input field attribute
              {
                  $error_data[] = $this->upload->display_errors();
              }
              else
              {
                  $upload_url[] = $this->config->item("chat_media_big_url").$video_name;
              }
            }
          }
	       }
          $status_code = 200;
          $response = array(
            "success" =>  true,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('common_success'),
            "error_files" =>  $error_data,
            "data"  =>  array("media_url" =>  $upload_url),
          );
        }
        else{
            $status_code = 400;
            $response = array(
              "success" =>  false,
              "status"  =>  $status_code,
              "message" =>  $this->lang->line('common_select_file_added'),
              "data"  =>  ''
            );
        }
        $this->response($response,$status_code);
    }

    public function special_persons_get(){

      $user_pic = $this->config->item("user_pic_thumb_url");
      $condition = "lm.role_type in (2,3,4)";
      $fields = array(
        "lm.id",
        "concat_ws(' ',lm.first_name,lm.last_name) as name",
        "case when profile_photo != '' then concat('".$user_pic."',profile_photo) else '' end as profile_photo",
        "lm.role_type",
        "ucft.chapter_id",
      );
      $join_table = array(
        "user_chapter_forum_transaction as ucft"  =>  "ucft.user_id = lm.id"
      );
      $users = $this->Common_function_model->getmultiple_tables_records("login_master as lm",$fields,$join_table,"left","",$condition);

      $status_code = 200;
      $response = array(
        "success" =>  true,
        "status"  =>  $status_code,
        "message" =>  $this->lang->line('common_success'),
        "data"  =>  $users,
      );
      $this->response($response,$status_code);
    }

    public function send_user_notification_post(){
      $receiver_id = implode(',', array_filter(array_map('intval', explode(',', (string) $this->input->post('receiver_id')))));
      $sender_id = (int) $this->system_user_id;
      $message = $this->input->post("send_message");
      $user_pic = $this->config->item("user_pic_thumb_url");

      $is_desable = $this->check_chat_status();
      if(!empty($receiver_id) && !empty($sender_id) && !empty($message)){
        $join_tables = array(
          "user_login_token as ult" =>  "ult.user_id = lm.id"
        );
        $receiver_array = explode(",",$receiver_id);
        $receiver_array = array_filter($receiver_array);
        $receiver_id = implode(",",$receiver_array);
        $condition = "lm.id in (".$receiver_id.")";

        $get_user_token = $this->Common_function_model->getmultiple_tables_records("login_master as lm",array("concat_ws(' ',lm.first_name,lm.last_name) as name","group_concat(ult.device_token) as token","case when profile_photo != '' then concat('".$user_pic."',profile_photo) else '' end as profile_photo"),$join_tables,"left","",$condition);

        $sender_name = $this->Common_function_model->getmultiple_tables_records("login_master",array("concat_ws(' ',first_name,last_name) as name","case when profile_photo != '' then concat('".$user_pic."',profile_photo) else '' end as profile_photo"),"","","","id = ".$sender_id);

        if(!empty($get_user_token)){
          $receiver_name = $name = $get_user_token[0]["name"];
          $token = $get_user_token[0]["token"];
          $receiver_photo = $get_user_token[0]["profile_photo"];

          $sender_nam = '';
          if(!empty($sender_name)){
            $sender_nam = $name = $sender_name[0]["name"];
            $sender_photo = $sender_name[0]["profile_photo"];
          }

          $token = explode(",",$token);
          $token = array_unique($token);
          $this->Common_function_model->sendPushNotificationAndroid($token,$name,$message,"","","","","","","","","","1",$sender_id,$receiver_id,$sender_nam,$sender_photo,$receiver_name,$receiver_photo);

          $status_code = 200;
          $response = array(
            "success" =>  true,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('common_success'),
            "data"  =>  array(),
            "isDisabled"  =>  $is_desable ? "Yes" : "No"
          );
        }
        else{
          $status_code = 400;
          $response = array(
            "success" =>  false,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('something_wrong'),
            "data"  =>  array(),
            "isDisabled"  =>  $is_desable ? "Yes" : "No"
          );
        }
      }
      else{
        $status_code = 400;
        $response = array(
          "success" =>  false,
          "status"  =>  $status_code,
          "message" =>  $this->lang->line('common_sender_receiver_required'),
          "data"  =>  array(),
          "isDisabled"  =>  $is_desable ? "Yes" : "No"
        );
      }
      $this->response($response,$status_code);
    }

    public function send_group_notification_post(){

      // $sender_id = $this->input->post("sender_id");
      $sender_id = $this->system_user_id;
      $group_id = (int) $this->input->post('group_id');
      $chapter_id = (int) $this->input->post('chapter_id');
      $message = $this->input->post("send_message");
      $user_pic = $this->config->item("user_pic_thumb_url");

      $membership = \Config\Database::connect()->table('user_chapter_forum_transaction')
        ->where('user_id', (int) $sender_id)->where('status', 1);
      if ($group_id > 0) $membership->where('forum_id', $group_id);
      if ($chapter_id > 0) $membership->where('chapter_id', $chapter_id);
      if ((!$group_id && !$chapter_id) || !$membership->countAllResults()) {
        return $this->response(array('success' => false, 'status' => 403,
            'message' => 'You are not a member of that chat group.', 'data' => array()), 403);
      }

      if(!empty($group_id)){
        $join_tables = array(
          "user_chapter_forum_transaction as ucft"  =>  "ucft.forum_id = fm.id",
          "login_master as lm" => "lm.id = ucft.user_id",
          "user_login_token as ult" =>  "ult.user_id = lm.id",
        );

        $fields = array(
          "fm.name as group_name",
          "fm.id as group_id",
          'ucft.forum_id',
          'ucft.chapter_id',
          "ult.device_token as token",
          "case when profile_photo != '' then concat('".$user_pic."',profile_photo) else '' end as profile_photo"
        );
        $condition = "ucft.forum_id IN ('".$group_id."') and lm.id != ".$sender_id;

        $push_type = 2;
        $get_user_token = $this->Common_function_model->getmultiple_tables_records("forum_management as fm",$fields,$join_tables,"left","",$condition);

        $join_tbl = array(
          "user_chapter_forum_transaction as ucft"  =>  "ucft.chapter_id = fm.chapter_id",
          "user_login_token as ult" =>  "ult.user_id = ucft.user_id"
        );
        $con = "ucft.role_type in (3,4) and fm.id in (".$group_id.") and ucft.user_id != ".$sender_id;
        $fld = array("ult.device_token");
        $forum_president_vice_president = $this->Common_function_model->getmultiple_tables_records("forum_management as fm",$fld,$join_tbl,"left","",$con);

        if(!empty($forum_president_vice_president)){
          $forum_president_vice_president = array_column($forum_president_vice_president,"device_token");
        }
      }

      if(!empty($chapter_id)){

        $join_tables = array(
          "user_chapter_forum_transaction as ucft"  =>  "ucft.chapter_id = cm.id",
          "login_master as lm" => "lm.id = ucft.user_id",
          "user_login_token as ult" =>  "ult.user_id = lm.id",
        );

        $fields = array(
          "cm.name as group_name",
          "cm.id as group_id",
          'ucft.chapter_id',
          'ucft.forum_id',
          "ult.device_token as token",
          "case when profile_photo != '' then concat('".$user_pic."',profile_photo) else '' end as profile_photo"
        );

        $condition = "ucft.chapter_id IN ('".$chapter_id."') and lm.id != ".$sender_id;
        $push_type = 3;

        $get_user_token = $this->Common_function_model->getmultiple_tables_records("chapter_management as cm",$fields,$join_tables,"left","",$condition);

        //pr($get_user_token); //exit;
        //echo $this->db->last_query(); exit;
      }

      $condition = "id = ".$sender_id;
      $user_name = $this->Common_function_model->getmultiple_tables_records("login_master",array("concat_ws(' ',first_name,last_name) as name"),"","","",$condition);

      $is_desable = $this->check_chat_status();
      if(!empty($get_user_token)){
        $group_name = $get_user_token[0]["group_name"];

	      $sender_nam = $name = $user_name[0]["name"];
        $token = array_column($get_user_token,"token");
        if(!empty($forum_president_vice_president)){
          $token = array_merge($token,$forum_president_vice_president);
        }

        $token = implode(",",$token);
        $chapter_id = $get_user_token[0]["chapter_id"];
        $forum_id = $get_user_token[0]["forum_id"];
        $sender_photo = $get_user_token[0]["profile_photo"];

        $token = explode(",",$token);
        $token = array_unique($token);
        $this->Common_function_model->sendPushNotificationAndroid($token,ucwords(strtolower($sender_nam." in ".$group_name)),$message,"","","","","","",$chapter_id,$forum_id,$group_name,$push_type,$sender_id,"",$sender_nam,$sender_photo,'','',$name);

        $status_code = 200;
        $response = array(
          "success" =>  true,
          "status"  =>  $status_code,
          "message" =>  $this->lang->line('common_success'),
          "data"  =>  array(),
          "isDisabled"  =>  $is_desable ? "Yes" : "No"
        );
      }
      else{
        $status_code = 400;
        $response = array(
          "success" =>  false,
          "status"  =>  $status_code,
          "message" =>  $this->lang->line('something_wrong'),
          "data"  =>  array(),
          "isDisabled"  =>  $is_desable ? "Yes" : "No"
        );
      }

      $this->response($response,$status_code);
    }

    public function check_chat_status(){

      $chat_shutdown = $this->Common_function_model->getmultiple_tables_records("chat_shutdowntime",array("start_time","end_time"));
      $currenct_hour = strtotime(date("H:i"));
      $start_time = strtotime($chat_shutdown[0]["start_time"]);
      $end_time = strtotime($chat_shutdown[0]["end_time"]);
      // exit;
      $is_desable = 0;
      if($currenct_hour < $start_time || $currenct_hour >= $end_time){
        $is_desable = 1;
      }
      return $is_desable;
    }

    public function check_currencttime_get(){

      $chat_shutdown = $this->Common_function_model->getmultiple_tables_records("chat_shutdowntime",array("start_time","end_time"));

      $currenct_hour = date("H");
      $start_time = date("H",strtotime($chat_shutdown[0]["start_time"]));
      $end_time = date("H",strtotime($chat_shutdown[0]["end_time"]));
      $is_desable = "no";
      if($currenct_hour < $start_time || $currenct_hour >= $end_time){
        $is_desable = "Yes";
      }

      $status_code = 200;
      $response = array(
        "success" =>  false,
        "status"  =>  $status_code,
        "message" =>  $this->lang->line('common_success'),
        "data"  =>  array(),
        "isDesable" =>  $is_desable
      );

      $this->response($response,$status_code);
    }

  }

