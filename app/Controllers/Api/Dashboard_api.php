<?php
namespace App\Controllers\Api;
use App\Controllers\ApiBaseController;
/*
    @Description        :User management controller
    @Author             :Samkit Kanadia
    @Date               :19-10-2019
*/

//require_once APPPATH . 'third_party/PaypalPayouts/PaypalPayouts.php';

class Dashboard_api extends ApiBaseController {
  function __construct() {
        parent::__construct();
    }

    public function getDashboardData_get(){

      $userId = $this->input->get('userId');
	  
	 // echo $userId; exit;
	  
      if(!empty($userId)){
        $userId = $userId;
      }
	  else{
		$userId = $this->system_user_id;
	  } 
	  
      $type = $this->input->get("type");
      // $this->output->enable_profiler(true);
      if($type == 1){
        $from =  date('Y-m-d', strtotime('today - 7 days'));
      }
      else if($type == 2){
        $from =  date('Y-m-d', strtotime('today - 30 days'));
      }
      else if($type == 3){
        $from =  date('Y-m-d', strtotime('today - 90 days'));
      }
      else if($type == 4){
        $from =  '0000-00-00';
      }
      $to = date("Y-m-d");

      $this->get_report($userId,$from,$to);
    }

    public function get_report($id,$from,$to){
      if(!empty($id)){

        // ReferralsGiven
        //$condition = "brt.is_approved = 2 and DATE(brt.created_date) >='".$from."' and DATE(brt.created_date) <= '".$to."' and (bpt.from_user_id = '".$id."' or bpt.to_user_id = '".$id."')";
         $condition = "brt.is_approved = 2 and DATE(brt.created_date) >='".$from."' and DATE(brt.created_date) <= '".$to."' and (bpt.from_user_id = '".$id."' or bpt.to_user_id = '".$id."')";
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = brt.business_payment_id",
        );
        $eyetoeye = $this->Common_function_model->getmultiple_tables_records("business_eyetoeye_transaction as brt",array("count(brt.created_date) as total"),$join_tables,"left","",$condition);
        // Visitors
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and created_by = ".$id." and role_type = 8 and is_deleted = 0 and status=1";
        $visitors = $this->Common_function_model->getmultiple_tables_records("login_master",array("count(id) as total"),"","","",$condition);

        // Meetings
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and user_id = ".$id;
        $meetings = $this->Common_function_model->getmultiple_tables_records("meeting_invite_users",array("count(id) as total"),"","","",$condition);

        // ReferralsGiven
        $condition = "brt.is_approved = 2 and DATE(brt.created_date) >='".$from."' and DATE(brt.created_date) <= '".$to."' and bpt.from_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = brt.business_payment_id",
        );
        $referral_given = $this->Common_function_model->getmultiple_tables_records("business_refferal_transaction as brt",array("count(brt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);

         // ReferralsReceived
        $condition = "brt.is_approved = 2 and DATE(brt.created_date) >='".$from."' and DATE(brt.created_date) <= '".$to."' and bpt.to_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = brt.business_payment_id",
        );
        $referral_received = $this->Common_function_model->getmultiple_tables_records("business_refferal_transaction as brt",array("count(brt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);
         $referral_given_amount = explode(',', $referral_given[0]['business_amount']);
        $referral_given_sum = array_sum($referral_given_amount);

        $referral_received_amount = explode(',', $referral_received[0]['business_amount']);
        $referral_received_sum = array_sum($referral_received_amount);
        // BusinessGiven
        $condition = "bbt.is_approved = 2 and DATE(bbt.created_date) >='".$from."' and DATE(bbt.created_date) <= '".$to."' and bpt.from_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = bbt.business_payment_id",
        );
        $business_given = $this->Common_function_model->getmultiple_tables_records("business_business_transaction as bbt",array("count(bbt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);
        // BusinessReceived
        $condition = "bbt.is_approved = 2 and DATE(bbt.created_date) >='".$from."' and DATE(bbt.created_date) <= '".$to."' and bpt.to_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = bbt.business_payment_id",
        );
        $business_received = $this->Common_function_model->getmultiple_tables_records("business_business_transaction as bbt",array("count(bbt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);
        //pr($business_received); exit;

        $business_given_amount = explode(',', $business_given[0]['business_amount']);
        $business_given_sum = array_sum($business_given_amount);

        $business_received_amount = explode(',', $business_received[0]['business_amount']);
        $business_received_sum = array_sum($business_received_amount);

        //week point
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and created_by = ".$id;
        $point_sum = $this->Common_function_model->getmultiple_tables_records("points_transaction_history",array("user_id,user_points,created_date,sum(user_points) as totalpoint"),"","","",$condition,"","","","created_date","asc");
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and user_id = ".$id;
        $point_redeem = $this->Common_function_model->getmultiple_tables_records("user_point_redemption_history",array("user_id,redeem_points,created_date,sum(redeem_points) as totalpoint"),"","","",$condition,"","","","created_date","asc");

        //week income
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and created_by = ".$id;
        $earning_sum = $this->Common_function_model->getmultiple_tables_records("user_income_history",array("user_id,created_date,sum(user_income) as totalearning"),"","","",$condition,"","","","created_date","asc");

        //week income
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and user_id = ".$id;
        $received_sum = $this->Common_function_model->getmultiple_tables_records("user_income_redemption",array("user_id,created_date,sum(paid_amount) as receiveearning"),"","","",$condition,"","","","created_date","asc");

        //week wallet
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and user_id = ".$id;
        $wallet_sum = $this->Common_function_model->getmultiple_tables_records("wallat_transaction_history",array("user_id,created_date,sum(amount) as totalearning"),"","","",$condition,"","","","created_date","asc");
         //week wallet
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and user_id = ".$id;
        $wallet_used = $this->Common_function_model->getmultiple_tables_records("renew_membership_transaction_history",array("user_id,created_date,sum(used_wallet_amount) as totalearning"),"","","",$condition,"","","","created_date","asc");

        //percentage
        $condition = "user_id = ".$id;
        $user_income = $this->Common_function_model->getmultiple_tables_records("user_income",array("user_id,my_points,total_percentage,member_percentage,bonus_percentage,increase_percentage,total_income,paid_amount,outstanding_amount,renewal_wallat_amount"),"","","",$condition,"","","","created_date","asc");

        $condition = "lm.id = ".$id;
        $user_thumb = $this->config->item("user_pic_thumb_url");
        $dummy_image = $this->config->item("dummy_user_image");
        $fields = array(
          "lm.id",
          "lm.join_date",
          "lm.profession",
          "lm.role_type",
          "lm.created_date",
          "concat_ws(' ',lm.first_name,lm.last_name) as name",
          "ucfm.role_type as role_type_id",
          "case when ucfm.role_type = 2 then 'Admin' when ucfm.role_type = 3 then 'Chapter Head' when ucfm.role_type = 4 then 'Chair person' when ucfm.role_type = 5 then 'Circle Leader' when ucfm.role_type = 6 then 'Deputy Circle Leader' when ucfm.role_type = 7 then 'Member' end as role_type",
          "fm.name as forum_name",
          "fm.id as forum_id",
          "cm.name as chapter_name",
          "cm.id as chapter_id",
          "pc.designation as chapter_designation",
          "pc1.designation",
          "concat_ws(' ',lm1.first_name,lm1.last_name) as parent_name",
          "case when lm.profile_photo != '' and lm.profile_photo is not null then concat('".$user_thumb."',lm.profile_photo) else '".$dummy_image."' end as profile_photo",
          "group_concat(ubm.name) as business_name",
          "case when ub.name is not null then ub.name when ubr.name is not null then ubr.name else '".$this->default_admin_border_color."' end as badge_name",
          "case when ub.border_color is not null then ub.border_color when ubr.border_color is not null then ubr.border_color else '".$this->default_admin_border."' end as badge_border_color"
        );

        $join_table = array(
          "user_chapter_forum_transaction as ucfm"  =>  "ucfm.user_id = lm.id",
          "chapter_management as cm"         =>  "cm.id = ucfm.chapter_id",
          "forum_management as fm"        =>  "fm.id = ucfm.forum_id",
          "user_business_management as ubm"         =>  "ubm.user_id = lm.id",
          "user_badges as ub" =>  "ub.id = lm.user_badge and ucfm.role_type = 7",
          "user_badges as ubr"  =>  "ucfm.role_type = ubr.role_type and ucfm.role_type != 7",
          "percentage_chart as pc" =>  "pc.id = lm.chapter_mentor_level",
          "percentage_chart as pc1" =>  "pc1.id = lm.partnership_level",
          "login_master as lm1" =>  "lm1.id = lm.parent_user",
        );

        $check = $this->Common_function_model->getmultiple_tables_records("login_master as lm",$fields,$join_table,"left","",$condition);
          if(!empty($check[0]['chapter_designation'])) {$p_level = $check[0]['chapter_designation'];} else { $p_level = $check[0]['designation'];}
        $status_code = 200;

        $condition = "lm.id = ".$id;

        $fields = array(
          "lm.id",
          "lm.password",
          "lm.join_date",
          "lm.profession",
          "lm.role_type",
          "lm.created_date",
          "concat_ws(' ',lm.first_name,lm.last_name) as name",
          "ucfm.role_type as role_type_id",
          "case when lm.role_type = 3 then 'President' when lm.role_type = 1 then 'Super admin' when lm.role_type = 2 then 'Admin' when lm.role_type = 4 then 'vice president' when lm.role_type = 5 then 'Circle Leader'
        when lm.role_type = 6 then 'Deputy Circle Leader' when lm.role_type then 'Member' end as role_type",
          "fm.name as forum_name",
          "fm.id as forum_id",
          "cm.name as chapter_name",
          "cm.id as chapter_id",
          "case when lm.profile_photo != '' and lm.profile_photo is not null then concat('".$user_thumb."',lm.profile_photo) else '".$dummy_image."' end as profile_photo",
          "group_concat(ubm.name) as business_name"
        );

        $join_table = array(
          "user_chapter_forum_transaction as ucfm"  =>  "ucfm.user_id = lm.id",
          "chapter_management as cm"         =>  "cm.id = ucfm.chapter_id",
          "forum_management as fm"        =>  "fm.id = ucfm.forum_id",
          "user_business_management as ubm"         =>  "ubm.user_id = lm.id"
        );

        $user_list = $this->Common_function_model->getmultiple_tables_records("login_master as lm",$fields,$join_table,"left","",$condition,"","","","","","ucfm.id");

        $response = array(
          "success"=> true,
          "message"=> 'Success',
          "status" => $status_code,
          "data"  =>  array(
            "Eyetoeye"          =>  !empty($eyetoeye) ? $eyetoeye[0]['total'] : 0,
            "Visitors"          =>  !empty($visitors) ? $visitors[0]['total'] : 0,
            "Meetings"          =>  !empty($meetings) ? $meetings[0]['total'] : 0,
            "ReferralsGiven"    =>  !empty($referral_given) ? "Ã¢â€šÂ¹ " .$referral_given_sum : "Ã¢â€šÂ¹  0",
            "ReferralsReceived" =>  !empty($referral_received) ? "Ã¢â€šÂ¹ " .$referral_received_sum :"Ã¢â€šÂ¹  0",
            "BusinessGiven"     =>  !empty($business_given) ? "Ã¢â€šÂ¹ " .$business_given_sum : "Ã¢â€šÂ¹  0",
            "BusinessReceived"  =>  !empty($business_received) ? "Ã¢â€šÂ¹ " .$business_received_sum : "Ã¢â€šÂ¹ 0",
            
            "total_earning"=>  !empty($earning_sum[0]['totalearning']) ? $earning_sum[0]['totalearning'] : 0,
            "received_earning"=>  !empty($received_sum[0]['receiveearning']) ? $received_sum[0]['receiveearning'] : 0,
            "yet_to_receive"=>  round(($earning_sum[0]['totalearning']-$received_sum[0]['receiveearning']),2),
            "total_earning"=>  !empty($earning_sum[0]['totalearning']) ? $earning_sum[0]['totalearning'] : 0,
            "total_wallet" =>  !empty($wallet_sum[0]['totalearning']) ? $wallet_sum[0]['totalearning'] : 0,
            "used_wallet" =>  !empty($wallet_used[0]['totalearning']) ? $wallet_used[0]['totalearning'] : 0,
            "total_point"  =>  !empty($point_sum[0]['totalpoint']) ? $point_sum[0]['totalpoint'] : 0,
            "redeem_point"  =>  !empty($point_redeem[0]['totalpoint']) ? $point_redeem[0]['totalpoint'] : 0,
            "partner_percentage"  =>  !empty($user_income[0]['member_percentage']) ? $user_income[0]['member_percentage'] : 0,
            "bonus_percentage"  =>  !empty($user_income[0]['bonus_percentage']) ? $user_income[0]['bonus_percentage'] : 0,
            "increase_percentage"  =>  !empty($user_income[0]['increase_percentage']) ? $user_income[0]['increase_percentage'] : 0,
            
          ),
          "user_details"  =>  array(
              "id"  => $check[0]["id"],
              "role_type_id"  =>  $check[0]["role_type_id"],
              "userRole"  => $check[0]["role_type"],
              "profession"  => $check[0]["role_type"],
              "PartnershipLevel" => !empty($p_level)?$p_level:'',
              "name"  =>  ucwords($check[0]["name"]),
              "parent_name"  =>  ucwords($check[0]["parent_name"]),
              "chapter_id"  =>  $check[0]["chapter_id"],
              "member_since"  =>  (!empty($check[0]["join_date"]) && $check[0]["join_date"] != "0000-00-00") ? date("F Y",strtotime($check[0]["join_date"])) : date("F Y",strtotime($check[0]["created_date"])),
              "chapter_name"  =>  ucwords($check[0]["chapter_name"]),
              "forum_id"  =>  $check[0]["forum_id"],
              "forum_name"  =>  ucwords($check[0]["forum_name"]),
              "profile_photo" =>  $check[0]["profile_photo"],
              "badge_name"  =>  $check[0]["badge_name"],
              "badge_border_color"  =>  $check[0]["badge_border_color"],
          ),
          "user_account"  =>  $user_list
        );
      }
      else{

        $status_code = 202;
        $response = array(
          "success"=> false,
          "message"=> $this->lang->line('provide_user_name'),
          "status" => $status_code
        );
      }
      $this->response($response,$status_code);
    }
}

