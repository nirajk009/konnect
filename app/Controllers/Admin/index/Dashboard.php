<?php
namespace App\Controllers\Admin\index;
use App\Controllers\AdminBaseController;

/*
  @Description: Dashboard
  @Author: Samkit Kanadia
  @Input:
  @Output:
  @Date: 25-11-2016
 */

class Dashboard extends AdminBaseController {

    function _construct() {
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        check_admin_login();
        $this->user_type = 'admin';
        $this->load->model('common_function_model');
    }

    public function index_get() {
        $this->page_title = $this->lang->line('home');
        $doc_session_array = $this->session->userdata($this->lang->line('admin_session'));
        ($doc_session_array['active'] == true) ? $this->display_dashbord() : redirect('admin/login');
    }

    /*
      @Description: Display admin dashboard
      @Author: Samkit Kanadia
      @Input:
      @Output:
      @Date: 25-11-2016
     */

    public function display_dashbord() {
            $data = array();

            $sq_data_all = array(
                "table" => "login_master",
                "fields"  =>  array("id"),
                "wherestring"=> "role_type != 8 and is_deleted = 0 and status = 1",
                "totalrow"=>'1'
            );
            $data["active_users"] = $this->common_function_model->getmultiple_tables($sq_data_all);
            $sq_data_all = array(
                "table" => "login_master",
                "fields"  =>  array("id"),
                "wherestring"=> "role_type != 8 and is_deleted = 0 and status = 2",
                "totalrow"=>'1'
            );
            $data["new_users"] = $this->common_function_model->getmultiple_tables($sq_data_all);
            $sq_data_all = array(
                "table" => "login_master",
                "fields"  =>  array("id"),
                "wherestring"=> "role_type != 8 and is_deleted = 0 and status = 0",
                "totalrow"=>'1'
            );
            $data["inactive_users"] = $this->common_function_model->getmultiple_tables($sq_data_all);
            //$data["users"] = count($data["users"]);

            $join_table = array(
              "user_chapter_forum_transaction as ucft"  =>  "ucft.user_id = lm.id",
              "chapter_management as cm"  =>  "cm.id = ucft.chapter_id",
              "forum_management as fm"  =>  "fm.id = ucft.forum_id",
              "city_management as ct" =>  "ct.id = lm.city_id",
              "area_management as am" =>  "am.id = lm.area_id"
            );
            $fields = array(
              "lm.id",
              "concat_ws(' ',lm.first_name,lm.last_name) as name",
              "lm.email",
              "cm.name as chapter_name",
              "fm.name as forum_name",
              "am.area_name",
              "lm.mobile_primary",
              "lm.join_date",
              "lm.profession"
            );
            $sq_data_all = array(
                "table" => "login_master as lm",
                "fields"  =>  $fields,
                "wherestring"=> "lm.status = 1",
                "join_tables" =>  $join_table,
                "join_type" =>  "left",
                "num" =>  5,
                "orderby"  =>  "lm.id",
                "sort"  =>  "desc"
            );
            $data["system_users"] = $this->common_function_model->getmultiple_tables($sq_data_all);

            // lq();
            // pr($data["system_users"]);
            // exit;

            $sq_data_all = array(
                "table" => "chapter_management",
                "fields"  =>  array("id"),
                "wherestring"=> "status = 1"
            );
            $data["chapter_management"] = $this->common_function_model->getmultiple_tables($sq_data_all);
            $data["chapter_management"] = count($data["chapter_management"]);

            $sq_data_all = array(
                "table" => "forum_management",
                "fields"  =>  array("id"),
                "wherestring"=> "status = 1"
            );
            $data["forum_management"] = $this->common_function_model->getmultiple_tables($sq_data_all);
            $data["forum_management"] = count($data["forum_management"]);

            $condition = "lm.id = ".$this->admin_session['id'];

            $user_role = $this->Common_function_model->getmultiple_tables_records("login_master as lm",array("lm.id","lm.role_type"),"","","",$condition);
             if($user_role[0]['role_type'] <= 2){
              //business
               $join_table = array(
              "business_business_transaction as be"  =>  "bp.id = be.business_payment_id"
            );
                 $sq_data_all = array(
                  "table" => "business_payment_transaction as bp",
                  "fields"  =>  array("sum(amount) as total_amount"),
                    "join_tables" =>  $join_table,
                     "join_type" =>  "left",
                  "wherestring"=> "bp.status = 1 and be.is_approved = 2", //.$this->admin_session['id'],
              );
              $data["business_payment"] = $this->common_function_model->getmultiple_tables($sq_data_all);

              //referal
               $join_table = array(
              "business_refferal_transaction as be"  =>  "bp.id = be.business_payment_id"
            );
               $sq_data_all = array(
                  "table" => "business_payment_transaction as bp",
                  "fields"  =>  array("sum(amount) as total_amount"),
                   "join_tables" =>  $join_table,
                  "join_type" =>  "left",
                  "wherestring"=> "bp.status = 1 and be.is_approved = 2", //.$this->admin_session['id'],
              );
              $data["refferal_payment"] = $this->common_function_model->getmultiple_tables($sq_data_all);
               
              //GET USER Trasection DATA
               $join_table = array(
              "business_eyetoeye_transaction as be"  =>  "bp.id = be.business_payment_id"
            );
              $condition = "bp.from_user_id != '' and bp.to_user_id != '' and bp.business_type = 3 and be.is_approved = 2";
              $data['eye_to_eye'] = $this->Common_function_model->getmultiple_tables_records("business_payment_transaction as bp",array("count(*) as total"),$join_table,"left","",$condition);
             }
             else
             {
                 //business
                     $join_table = array(
                    "business_business_transaction as be"  =>  "bp.id = be.business_payment_id"
                  );
                  $condition = "bp.status = 1 and be.is_approved = 2 and (bp.to_user_id =".$this->admin_session['id']." or bp.from_user_id =".$this->admin_session['id'].')';
                  $sq_data_all = array(
                          "table" => "business_payment_transaction as bp",
                          "fields"  =>  array("sum(bp.amount) as total_amount"),
                          "join_tables" =>  $join_table,
                          "join_type" =>  "left",
                          "wherestring"=> $condition, //.$this->admin_session['id'],
                      );
                      $data["business_payment"] = $this->common_function_model->getmultiple_tables($sq_data_all);
                     //referal
                     $join_table = array(
                    "business_refferal_transaction as be"  =>  "bp.id = be.business_payment_id"
                  );
                  $condition = "bp.status = 1 and be.is_approved = 1 and (bp.to_user_id =".$this->admin_session['id']." or bp.from_user_id =".$this->admin_session['id'].')';
                  $sq_data_all = array(
                          "table" => "business_payment_transaction as bp",
                          "fields"  =>  array("sum(bp.amount) as total_amount"),
                          "join_tables" =>  $join_table,
                          "join_type" =>  "left",
                          "wherestring"=> $condition, //.$this->admin_session['id'],
                      );
                      $data["refferal_payment"] = $this->common_function_model->getmultiple_tables($sq_data_all);
                //GET USER Trasection DATA
                  $join_table = array(
                    "business_eyetoeye_transaction as be"  =>  "bp.id = be.business_payment_id"
                  );
                   $condition = "(bp.from_user_id  = ".$this->admin_session['id']." or bp.to_user_id  = ".$this->admin_session['id'].") and bp.business_type = 3 and be.is_approved = '2'";
                $data['eye_to_eye'] = $this->Common_function_model->getmultiple_tables_records("business_payment_transaction as bp",array("count(*) as total"),$join_table,"left","",$condition);
                      
             }
            
            //echo lq();
            $data["title"] = "Dashboard";
            $data['main_content'] = "admin/home/dashboard";
            $data['footer_content'] = "admin/home/list_js";
            $this->load->view('admin/include/template', $data);
    }

}

