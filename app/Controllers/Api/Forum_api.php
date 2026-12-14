<?php
namespace App\Controllers\Api;
use App\Controllers\ApiBaseController;
/*
    @Description        :Entity WS controller
    @Author             :Samkit Kanadia
    @Date               :23-06-2018
*/

//require_once APPPATH . 'third_party/PaypalPayouts/PaypalPayouts.php';

class Forum_api extends ApiBaseController {
  function __construct() {
        parent::__construct();
		$this->table_name = 'forum_management';
	   set_time_limit(0);
    }

    /*
    Description : This api is use to add forum in system
    Author name : Samkit Kanadia
    Input Parameter :
    Date : 02-10-2019
    */
    public function add_forum_post(){

      $chapter_id = $this->input->post("chapter_id");
      $name = $this->input->post("name");
      $description = $this->input->post("description");
      $forum_leader = $this->input->post("forum_leader");
      $deputy_forum_leader = $this->input->post("deputy_forum_leader");

      if(!empty($name)){

        $condition = "name like '".$name."' and is_deleted = 0";
        $check = $this->Common_function_model->getmultiple_tables_records($this->table_name,array("id"),"","","",$condition);

        if(empty($check)){
          $chpater_data = array(
            "name"  =>  $name,
            "chapter_id" =>  $chapter_id,
            "description" =>  $description,
      			"created_by"    =>  $this->system_user_id,
      			"created_at"  =>  date("Y-m-d H:i:s"),
          );

          $forum_id = $this->Common_function_model->insert($this->table_name,$chpater_data);

          $condition = "user_id = ".$forum_leader;
          $check = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("id"),"","","",$condition);

          $forum_leader_data = array(
            "role_type"   =>  5,
            "chapter_id"  =>  $chapter_id,
            "forum_id"    =>  $forum_id,
            "user_id"     =>  $forum_leader,
          );

          if(!empty($check))
          {
              $forum_leader_data["modified_by"] = $this->system_user_id;
              $forum_leader_data["modified_at"] = date("Y-m-d H:i:s");
              $condition = "id = ".$check[0]["id"];
              $this->Common_function_model->update("user_chapter_forum_transaction",$forum_leader_data,$condition);
          }
          else
          {
              $forum_leader_data["created_by"] = $this->system_user_id;
              $forum_leader_data["created_at"] = date("Y-m-d H:i:s");
              $this->Common_function_model->insert("user_chapter_forum_transaction",$forum_leader_data);
          }

          $this->Common_function_model->update("login_master",array("role_type"=>5),"id = ".$forum_leader);

          $condition = "user_id = ".$deputy_forum_leader;
          $check = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("id"),"","","",$condition);

          $forum_leader_data = array(
            "role_type"    =>  6,
            "chapter_id"   =>  $chapter_id,
            "forum_id"     =>  $forum_id,
            "user_id"      =>  $deputy_forum_leader,
          );

          if(!empty($check))
          {
              $forum_leader_data["modified_by"] = $this->system_user_id;
              $forum_leader_data["modified_at"] = date("Y-m-d H:i:s");
              $condition = "id = ".$check[0]["id"];
              $this->Common_function_model->update("user_chapter_forum_transaction",$forum_leader_data,$condition);
          }
          else
          {
            $forum_leader_data["created_by"] = $this->system_user_id;
            $forum_leader_data["created_at"] = date("Y-m-d H:i:s");
            $this->Common_function_model->insert("user_chapter_forum_transaction",$forum_leader_data);
          }
          $this->Common_function_model->update("login_master",array("role_type"=>6),"id = ".$deputy_forum_leader);

          $status_code = 200;
          $response = array(
            "success" =>  true,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('forum_added'),
            "data"  =>  array()
          );
        }
        else
        {
            $status_code = 202;
            $response = array(
              "success" =>  false,
              "status"  =>  $status_code,
              "message" =>  $this->lang->line('forum_already_exist'),
              "data"  =>  array()
            );
        }
      }
      else
      {
          $msg = $this->lang->line('provide_forum_name');
          if(empty($forum_leader)){
              $msg = $this->lang->line("provide_forum_leader");
          }

          if(empty($deputy_forum_leader)){
              $msg = $this->lang->line("provide_forum_deputy_leader");
          }

          $status_code = 400;
          $response = array(
            "success" =>  false,
            "status"  =>  $status_code,
            "message" =>  $msg,
            "data"  =>  array()
          );
      }
      $this->response($response,$status_code);
    }

    /*
    Description : This api is use to list chapter in system
    Author name : Samkit Kanadia
    Input Parameter :
    Date : 02-10-2019
    */
    public function forum_list_get(){

      $forum_id = $this->input->get("forum_id");
      $page_id = $this->input->get('page_id');
      $limit = $this->config->item("perpage");
      $chapter_id = $this->input->get("chapter_id");
      $chapter_id = str_replace("%252C",",",$chapter_id);
      $chapter_id = str_replace("%2C",",",$chapter_id);

      $offset = 0;
      if(!empty($page_id) && $page_id != 1){
        $offset = ($page_id - 1)*$limit;
      }

      $fields = array(
        "fm.id as forum_id",
        "fm.chapter_id as chapter_id",
        "fm.name",
        "fm.description",
        "cm.name as chapter_name",
        "group_concat(concat(lm.first_name,' ',lm.last_name,'(',lm.mobile_primary,')','~',usf.role_type,'~',lm.id)) as user_role",
      );

      $condition = "fm.status = 1 and fm.is_deleted = 0";
      if(!empty($forum_id)){
        $condition .= " and fm.id = ".$forum_id;
      }
      if($this->system_user_role == 3 || $this->system_user_role == 4){
        $condition .= " and fm.chapter_id = ".$this->user_chapter_id;
      }
      else if($this->system_user_role != 2){
       // $condition .= " and fm.id = ".$this->user_forum_id;
      }

      if(!empty($chapter_id)){

        $chapter_id = str_replace('"','',$chapter_id);
        $chapter_id = str_replace("'","",$chapter_id);
        $condition .= " and fm.chapter_id in (".$chapter_id.")";
      }

      $join_tables = array(
        "chapter_management as cm" => "cm.id = fm.chapter_id",
        "user_chapter_forum_transaction as usf" =>  "usf.forum_id = fm.id and usf.role_type in (5,6)",
        "login_master as lm"                     => "lm.id = usf.user_id",
      );
      $forum = $this->Common_function_model->getmultiple_tables_records($this->table_name." as fm",$fields,$join_tables,"left","",$condition,"",$limit,$offset,"fm.id","desc","fm.id");
      $total_rows = $this->Common_function_model->getmultiple_tables_records($this->table_name." as fm",array("fm.id"),"","","",$condition,"","","","","","fm.id");

      $forum_list = array();
      if(!empty($forum)){
        foreach($forum as $val){
          $chapter_forum = $val["user_role"];
          $forum_leader = '';
          $deputy_forum_leader = '';
          $forum_leader_id = '';
          $deputy_forum_leader_id = '';

          if(!empty($chapter_forum)){
            $chapter_forum = explode(",",$chapter_forum);
            foreach($chapter_forum as $cf){
              $cf = explode("~",$cf);
              if($cf[1] == 5){
                $forum_leader = $cf[0];
                $forum_leader_id = $cf[2];
              }
              if($cf[1] == 6){
                $deputy_forum_leader = $cf[0];
                $deputy_forum_leader_id = $cf[2];
              }
            }
          }

          $val['forum_leader'] = $forum_leader;
          $val['deputy_forum_leader'] = $deputy_forum_leader;
          $val['forum_leader_id'] = $forum_leader_id;
          $val['deputy_forum_leader_id'] = $deputy_forum_leader_id;
          unset($val["user_role"]);
          $forum_list[] = $val;

        }
      }

      $status_code = 200;
      $response = array(
        "success" =>  true,
        "status"  =>  $status_code,
        "message" =>  $this->lang->line('common_success'),
        "data"  =>  !empty($forum_id) ? $forum_list[0]: $forum_list,
        "total_rows"  =>  count($total_rows)
      );
      $this->response($response,$status_code);
    }

    public function get_forum_data_get(){
       $this->forum_list_get();
    }

    /*
    Description : This api is use to edit Forum in system
    Author name : Samkit Kanadia
    Input Parameter :
    Date : 02-10-2019
    */
    public function edit_forum_post(){
      $forum_id = $this->input->post("forum_id");
      $chapter_id = $this->input->post("chapter_id");
      $name = $this->input->post("name");
      $description = $this->input->post("description");
      $forum_leader_id = $this->input->post("forum_leader_id");
      $deputy_forum_leader_id = $this->input->post("deputy_forum_leader_id");

      if(!empty($name))
      {

        $condition = "name like '".$name."' and id != ".$forum_id." and is_deleted = 0";
        $check = $this->Common_function_model->getmultiple_tables_records($this->table_name,array("id"),"","","",$condition);

        if(empty($check)){
          $forum_data = array(
            "name"  =>  $name,
            "chapter_id" =>  $chapter_id,
            "description" =>  $description,
            "modified_by"    =>  $this->system_user_id,
      			"modified_at"  =>  date("Y-m-d H:i:s"),
          );

          $condition = "id = ".$forum_id." and is_deleted = 0";
          $this->Common_function_model->update($this->table_name,$forum_data,$condition);

          check_forum_rolechange($chapter_id,$forum_id,$forum_leader_id,$deputy_forum_leader_id);
          $this->update_forum_leader($chapter_id,$forum_id,$forum_leader_id,$deputy_forum_leader_id);
          //echo $this->db->last_query(); exit;

          $status_code = 200;
          $response = array(
            "success" =>  true,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('forum_upated'),
            "data"  =>  array()
          );
        }
        else{
          $status_code = 400;
          $response = array(
            "success" =>  false,
            "status"  =>  $status_code,
            "message" =>  "forum name is already exist",
            "data"  =>  array()
          );
        }
      }
      else
      {
        $status_code = 400;
        $response = array(
          "success" =>  false,
          "status"  =>  $status_code,
          "message" =>  $this->lang->line('provide_forum_name'),
          "data"  =>  array()
        );
      }

      $this->response($response,$status_code);
    }

    public function update_forum_leader($chapter_id,$forum_id,$forum_leader_id,$deputy_forum_leader_id){

        $condition = "forum_id = ".$forum_id." and role_type in (5,6)";
        $get_old_leader = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("id,user_id"),"","","",$condition);

        if(!empty($get_old_leader)){

            $update_data = array("role_type"=>7,"modified_at"=>date("Y-m-d H:i:s"),"modified_by"=>$this->system_user_id);
            $condition = "forum_id = ".$forum_id." and role_type in (5,6)";
            $this->Common_function_model->update("user_chapter_forum_transaction",$update_data,$condition);

            $get_old_leader = array_column($get_old_leader, "user_id");

            $condition = "id in (".implode(",", $get_old_leader).")";
            $this->Common_function_model->update("login_master",array("role_type"=>7),$condition);
        }

          $forum_leader_data = array(
            "role_type"         =>  5,
            "chapter_id"        =>  $chapter_id,
            "forum_id"          =>  $forum_id,
            "user_id"           =>  $forum_leader_id,
          );

          $condition = "user_id = ".$forum_leader_id;
          $check = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("id"),"","","",$condition);

          if(!empty($check))
          {
              $forum_leader_data["modified_by"] = $this->system_user_id;
              $forum_leader_data["modified_at"] = date("Y-m-d H:i:s");
              $condition = "id = ".$check[0]["id"];
              $this->Common_function_model->update("user_chapter_forum_transaction",$forum_leader_data,$condition);
              $this->Common_function_model->update("login_master",array("role_type"=>5),"id = ".$forum_leader_id);
          }
          else
          {
              $forum_leader_data["created_by"] = $this->system_user_id;
              $forum_leader_data["created_at"] = date("Y-m-d H:i:s");
              $this->Common_function_model->insert("user_chapter_forum_transaction",$forum_leader_data);
              $this->Common_function_model->update("login_master",array("role_type"=>5),"id = ".$forum_leader_id);
          }

          $condition = "user_id = ".$deputy_forum_leader_id;
          $check = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("id"),"","","",$condition);

          $forum_leader_data = array(
            "role_type"         =>  6,
            "chapter_id"        =>  $chapter_id,
            "forum_id"          =>  $forum_id,
            "user_id"           =>  $deputy_forum_leader_id,
          );

          if(!empty($check))
          {
              $forum_leader_data["modified_by"] = $this->system_user_id;
              $forum_leader_data["modified_at"] = date("Y-m-d H:i:s");
              $condition = "id = ".$check[0]["id"];
              $this->Common_function_model->update("user_chapter_forum_transaction",$forum_leader_data,$condition);
               $this->Common_function_model->update("login_master",array("role_type"=>6),"id = ".$deputy_forum_leader_id);
          }
          else
          {
            $forum_leader_data["created_by"] = $this->system_user_id;
            $forum_leader_data["created_at"] = date("Y-m-d H:i:s");
            $this->Common_function_model->insert("user_chapter_forum_transaction",$forum_leader_data);
             $this->Common_function_model->update("login_master",array("role_type"=>6),"id = ".$deputy_forum_leader_id);
          }
    }
/*
    Description : To change forum status
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */

    public function change_forum_status_post()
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
            "message" =>  $this->lang->line('forum_status_updated'),
            "data"  =>  array()
          );
        }
        else{
          $status_code = 202;
          $response = array(
            "success" =>  false,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('forum_not_exist'),
            "data"  =>  array()
          );
        }
      }
      else{
        $status_code = 400;
        $response = array(
          "success" =>  false,
          "status"  =>  $status_code,
          "message" =>  $this->lang->line('forum_not_exist'),
          "data"  =>  array()
        );
      }
      $this->response($response,$status_code);
    }

    public function delete_forum_post(){
      $forum_id = $this->input->post("forum_id");

      $delete_data = array(
        "is_deleted" => 1,
        "status" => 0,
        "deleted_by" => $this->system_user_id,
        "deleted_at" => date("Y-m-d H:i:s"),
        "modified_by" => $this->system_user_id,
        "modified_at" => date("Y-m-d H:i:s"),
      );
      $condition = array(
        "id" => $forum_id,
        "is_deleted" => 0,
      );
      $this->Common_function_model->update($this->table_name,$delete_data,$condition);

      $status_code = 200;
      $response = array(
        "success" =>  true,
        "status"  =>  $status_code,
        "message" =>  $this->lang->line('forum_deleted'),
        "data"  =>  array()
      );

      $this->response($response,$status_code);
    }

    private function update_president_vice($forum_id,$chapter_id,$forum_leader,$deputy_forum_leader){

        $condition = "forum_id = ".$forum_id." and chapter_id = ".$chapter_id." and role_type in (5,6)";
        $get_old_leader = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("id,user_id"),"","","",$condition);

        if(!empty($get_old_leader)){

            $update_data = array("role_type"=>7,"modified_at"=>date("Y-m-d H:i:s"),"modified_by"=>$this->system_user_id);
            $condition = "forum_id = ".$forum_id." and chapter_id = ".$chapter_id." and role_type in (5,6)";
            $this->Common_function_model->update("user_chapter_forum_transaction",$update_data,$condition);

            $get_old_leader = array_column($get_old_leader, "user_id");

           // pr(implode(",", $get_old_president));
            $condition = "id in (".implode(",", $get_old_leader).")";
            $this->Common_function_model->update("login_master",array("role_type"=>7),$condition);

        }
          $forum_leader_data = array(
            "role_type"         =>  5,
            "forum_id"  =>  $forum_id,
            "chapter_id"  =>  $chapter_id,
            "user_id"           =>  $forum_leader,
          );
          $condition = "user_id = ".$forum_leader;
          $check = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("id"),"","","",$condition);

          if(!empty($check))
          {
              $forum_leader_data["modified_by"] = $this->system_user_id;
              $forum_leader_data["modified_at"] = date("Y-m-d H:i:s");
              $condition = "id = ".$check[0]["id"];
              $this->Common_function_model->update("user_chapter_forum_transaction",$forum_leader_data,$condition);
              $this->Common_function_model->update("login_master",array("role_type"=>5),"id = ".$forum_leader);
          }
          else
          {
              $forum_leader_data["created_by"] = $this->system_user_id;
              $forum_leader_data["created_at"] = date("Y-m-d H:i:s");
              $this->Common_function_model->insert("user_chapter_forum_transaction",$forum_leader_data);
          }

          $forum_leader_data = array(
            "role_type"         =>  6,
            "forum_id"  =>  $forum_id,
            "chapter_id"  =>  $chapter_id,
            "user_id"           =>  $deputy_forum_leader,
          );
          $condition = "user_id = ".$deputy_forum_leader;
          $check = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("id"),"","","",$condition);
          if(!empty($check))
          {
              $forum_leader_data["modified_by"] = $this->system_user_id;
              $forum_leader_data["modified_at"] = date("Y-m-d H:i:s");
              $condition = "id = ".$check[0]["id"];
              $this->Common_function_model->update("user_chapter_forum_transaction",$forum_leader_data,$condition);
               $this->Common_function_model->update("login_master",array("role_type"=>6),"id = ".$deputy_forum_leader);
          }
          else
          {
            $forum_leader_data["created_by"] = $this->system_user_id;
            $forum_leader_data["created_at"] = date("Y-m-d H:i:s");
            $this->Common_function_model->insert("user_chapter_forum_transaction",$forum_leader_data);
          }
        }

   }

