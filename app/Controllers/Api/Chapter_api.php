<?php
namespace App\Controllers\Api;
use App\Controllers\ApiBaseController;
/*
    @Description        :Entity WS controller
    @Author             :Samkit Kanadia
    @Date               :23-06-2018
*/

//require_once APPPATH . 'third_party/PaypalPayouts/PaypalPayouts.php';

class Chapter_api extends ApiBaseController {
  function __construct() {
        parent::__construct();
		$this->table_name = 'chapter_management';
    }

    /*
    Description : This api is use to add chapter in system
    Author name : Samkit Kanadia
    Input Parameter :
    Date : 02-10-2019
    */
    public function add_chapter_post(){
      $name = $this->input->post("name");
      $description = $this->input->post("description");
      $state_id = $this->input->post("state_id");
      $city_id = $this->input->post("city_id");
      $president_id = $this->input->post("president_id");
      $vice_predident_id = $this->input->post("vice_president_id");
      $limit_chapter = $this->config->item("user_chapter_limit");

      if(!empty($name)){

        $condition = "created_by = ".$this->system_user_id;
        $check = $this->Common_function_model->getmultiple_tables_records("chapter_management",array("id"),"","","",$condition);

            $condition = "name like '".$name."'";
            $check = $this->Common_function_model->getmultiple_tables_records($this->table_name,array("id"),"","","",$condition);

            if(empty($check)){
              $chpater_data = array(
                "name"  =>  $name,
                "description" =>  $description,
                "state_id"  =>  $state_id,
                "city_id"   =>  $city_id,
                "created_by"    =>  $this->system_user_id,
                "created_at"  =>  date("Y-m-d H:i:s")
              );

              $chapter_id = $this->Common_function_model->insert($this->table_name,$chpater_data);
	
	check_chapter_rolechange($chapter_id,$president_id,$vice_predident_id);
              $this->update_president_vice($chapter_id,$president_id,$vice_predident_id);

              $status_code = 200;
              $response = array(
                "success" =>  true,
                "status"  =>  $status_code,
                "message" =>  $this->lang->line('chapter_added'),
                "data"  =>  array()
              );
            }
            else{
              $status_code = 202;
              $response = array(
                "success" =>  false,
                "status"  =>  $status_code,
                "message" =>  $this->lang->line('chapter_already_exist'),
                "data"  =>  array()
              );
            }

      }
      else{

        $msg = $this->lang->line('provide_valid_chapter_name');
        if(empty($president_id)){
            $msg = $this->lang->line("provide_chapter_president");
        }
        if(empty($vice_predident_id)){
            $msg = $this->lang->line("provide_vice_chapter_president");
        }

        $status_code = 400;
        $response = array(
          "success" =>  false,
          "status"  =>  $status_code,
          "message" =>  $this->lang->line('provide_valid_chapter_name'),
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
    public function chapter_list_get(){

      $page_id = $this->input->get('page_id');
      if(!empty($page_id))
      {
        $limit = $this->config->item("perpage");
      }else{
        $limit = "";
      }

      $chapter_id = $this->input->get("chapter_id");
      $offset = 0;
      if(!empty($page_id) && $page_id != 1){
        $offset = ($page_id - 1)*$limit;
      }

      $fields = array("cm.id as chapter_id","cm.name","cm.state_id","sm.state_name","cm.city_id","ccm.city_name","cm.description",
        "group_concat(concat(lm.first_name,' ',lm.last_name,'(',lm.mobile_primary,')','~',ucfm.role_type,'~',lm.id)) as user_role",
      );

      $condition = "cm.status = 1";
      if(!empty($chapter_id)){
        $condition .= " and cm.id = ".$chapter_id;
      }
      if($this->system_user_role != 2){
       // $condition .= " and cm.id = ".$this->user_chapter_id;
      }

      $join_tables = array(
        "state_master as sm"  =>  "sm.id = cm.state_id",
        "city_management as ccm" =>  "ccm.id = cm.city_id",
        "user_chapter_forum_transaction as ucfm" =>  "ucfm.chapter_id = cm.id",
        "login_master as lm"                     => "lm.id = ucfm.user_id",
      );

      $chapter = $this->Common_function_model->getmultiple_tables_records("chapter_management as cm",$fields,$join_tables,"left","",$condition,"",$limit,$offset,"cm.id","desc","cm.id");

      $total_chapter = $this->Common_function_model->getmultiple_tables_records("chapter_management as cm",array("id"),"","","",$condition,"","","","","","cm.id");

      $chapter_list = array();
      if(!empty($chapter)){
        foreach($chapter as $val){
          $chapter_forum = $val["user_role"];
          $chapter_forum = explode(",",$chapter_forum);
          $president = '';
          $vice_president = '';
          $president_id = '';
          $vice_president_id = '';

          if(!empty($chapter_forum)){
            foreach($chapter_forum as $cf){
              if(!empty($cf)){
                $cf = explode("~",$cf);
                if(!empty($cf[1]) && $cf[1] == 3){
                  $president = $cf[0];
                  $president_id = $cf[2];
                }
                if(!empty($cf[1]) && $cf[1] == 4){
                  $vice_president = $cf[0];
                  $vice_president_id = $cf[2];
                }
              }
            }
          }

          $val['president'] = $president;
          $val['vice_president'] = $vice_president;
          $val['president_id'] = $president_id;
          $val['vice_president_id'] = $vice_president_id;
          unset($val["user_role"]);
          $chapter_list[] = $val;
        }
      }

      $status_code = 200;
      $response = array(
        "success" =>  true,
        "status"  =>  $status_code,
        "message" =>  $this->lang->line('common_success'),
        "data"  =>  !empty($chapter_id) ? $chapter_list[0] : $chapter_list,
        "total_rows"  => count($total_chapter)
      );
      $this->response($response,$status_code);
    }

    public function get_chapter_data_get(){
        $this->chapter_list_get();
    }

    /*
    Description : This api is use to edit chapter in system
    Author name : Samkit Kanadia
    Input Parameter :
    Date : 02-10-2019
    */
    public function edit_chapter_post(){
      $chapter_id = $this->input->post("chapter_id");
      $name = $this->input->post("name");
      $description = $this->input->post("description");
      $state_id = $this->input->post("state_id");
      $city_id = $this->input->post("city_id");
      $president_id = $this->input->post("president_id");
      $vice_president_id = $this->input->post("vice_president_id");

      if(!empty($name)){

        $condition = "name like '".$name."' and id != ".$chapter_id;
        $check = $this->Common_function_model->getmultiple_tables_records($this->table_name,array("id"),"","","",$condition);

        if(empty($check)){
          $chpater_data = array(
            "name"  =>  $name,
            "description" =>  $description,
            "state_id"  =>  $state_id,
            "city_id"   =>  $city_id,
      			"modified_by"    =>  $this->system_user_id,
      			"modified_at"  =>  date("Y-m-d H:i:s")
          );
          $condition = "id = ".$chapter_id;
          $this->Common_function_model->update($this->table_name,$chpater_data,$condition);

          $condition = "role_type in (3,4) and chapter_id = ".$chapter_id;
          $get_chapter_president_vice_president = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("user_id"),"","","",$condition);

          if(!empty($get_chapter_president_vice_president)){
              $user_id = array_column($get_chapter_president_vice_president,"user_id");

              $user_id = array_filter($user_id);

              if(!empty($user_id)){
                $condition = "id in (".implode(',',$user_id).")";
                $this->Common_function_model->update("login_master",array("role_type"=>7),$condition);

                $condition = "user_id in (".implode(',',$user_id).")";
                $this->Common_function_model->update("user_chapter_forum_transaction",array("role_type"=>7),$condition);
              }
          }
          
          check_chapter_rolechange($chapter_id,$president_id,$vice_president_id);
          $this->update_president_vice($chapter_id,$president_id,$vice_president_id);

          $status_code = 200;
          $response = array(
            "success" =>  true,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('chapter_upated'),
            "data"  =>  array()
          );
        }
        else
        {
          $status_code = 202;
          $response = array(
            "success" =>  false,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('chapter_already_exist'),
            "data"  =>  array()
          );
        }
      }
      else{

        $msg = $this->lang->line('provide_valid_chapter_name');
        if(empty($president_id)){
            $msg = $this->lang->line("provide_chapter_president");
        }
        if(empty($vice_predident_id)){
            $msg = $this->lang->line("provide_vice_chapter_president");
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

    private function update_president_vice($chapter_id,$president_id,$vice_predident_id){

        $condition = "chapter_id = ".$chapter_id." and role_type in (3,4)";
        $get_old_leader = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("id,user_id"),"","","",$condition);

        if(!empty($get_old_leader)){

            $update_data = array("role_type"=>7,"modified_at"=>date("Y-m-d H:i:s"),"modified_by"=>$this->system_user_id);
            $condition = "chapter_id = ".$chapter_id." and role_type in (3,4)";
            $this->Common_function_model->update("user_chapter_forum_transaction",$update_data,$condition);

            $get_old_leader = array_column($get_old_leader, "user_id");

           // pr(implode(",", $get_old_president));
            $condition = "id in (".implode(",", $get_old_leader).")";
            $this->Common_function_model->update("login_master",array("role_type"=>7),$condition);

        }
        $president_chapter = array(
          "role_type"   =>  3,
          "chapter_id"  =>  $chapter_id,
          "forum_id"    =>  0,
          "user_id"     =>  $president_id,
        );

        $condition = "user_id = ".$president_id;
        $check = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("id"),"","","",$condition);

        if(!empty($check)){

          $president_chapter["modified_by"] =  $this->system_user_id;
          $president_chapter["modified_at"] =  date("Y-m-d H:i:s");
          $condition = "id = ".$check[0]["id"];
          $this->Common_function_model->update("user_chapter_forum_transaction",$president_chapter,$condition);

          $this->Common_function_model->update("login_master",array("role_type"=>3),"id = ".$president_id);
        }
        else{

          $president_chapter["created_by"] =  $this->system_user_id;
          $president_chapter["created_at"] =  date("Y-m-d H:i:s");
          $this->Common_function_model->insert("user_chapter_forum_transaction",$president_chapter);
        }

        $president_chapter = array(
          "role_type"   =>  4,
          "chapter_id"  =>  $chapter_id,
          "forum_id"    =>  0,
          "user_id"     =>  $vice_predident_id,
        );

        $condition = "user_id = ".$vice_predident_id;
        $check = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("id"),"","","",$condition);

        if(!empty($check)){

          $president_chapter["modified_by"] =  $this->system_user_id;
          $president_chapter["modified_at"] =  date("Y-m-d H:i:s");
          $condition = "id = ".$check[0]["id"];
          $this->Common_function_model->update("user_chapter_forum_transaction",$president_chapter,$condition);

          $this->Common_function_model->update("login_master",array("role_type"=>4),"id = ".$vice_predident_id);
        }
        else{

          $president_chapter["created_by"] =  $this->system_user_id;
          $president_chapter["created_at"] =  date("Y-m-d H:i:s");
          $this->Common_function_model->insert("user_chapter_forum_transaction",$president_chapter);
        }
    }

/*
    Description : To change chapter status
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */

    public function change_chapter_status_post()
	  {
	     $edit_data['id'] = $this->input->post("id");
       $edit_data['status'] = $this->input->post("status");

      if(!empty($edit_data['id']))
	    {
        $condition = array(
			       "id"  =>  $edit_data['id']
		    );

        $check = $this->Common_function_model->getmultiple_tables_records($this->table_name,array("id"),"","","",$condition);

        if(!empty($check))
		    {
          $this->Common_function_model->update($this->table_name,$edit_data,$condition);

          $status_code = 200;
          $response = array(
            "success" =>  true,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('chapter_status_updated'),
            "data"  =>  array()
          );
        }
        else{
          $status_code = 202;
          $response = array(
            "success" =>  false,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('chapter_not_exist'),
            "data"  =>  array()
          );
        }
      }
      else{
        $status_code = 400;
        $response = array(
          "success" =>  false,
          "status"  =>  $status_code,
          "message" =>  $this->lang->line('chapter_not_exist'),
          "data"  =>  array()
        );
      }
      $this->response($response,$status_code);
    }

    public function delete_chapter_post(){
      $chapter_id = $this->input->post("chapter_id");

      $condition = "id = ".$chapter_id;
      $this->Common_function_model->delete($this->table_name,$condition);

      $condition = "id = ".$chapter_id;
      $this->Common_function_model->delete("user_chapter_forum_transaction",$condition);

      $status_code = 200;
      $response = array(
        "success" =>  true,
        "status"  =>  $status_code,
        "message" =>  $this->lang->line('chapter_deleted'),
        "data"  =>  array()
      );

      $this->response($response,$status_code);
    }
}

