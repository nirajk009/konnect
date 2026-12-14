<?php
namespace App\Controllers\Api;
use App\Controllers\ApiBaseController;
/*
    @Description        :User Business api
    @Author             :Samkit Kanadia
    @Date               :18-10-2019
*/

//require_once APPPATH . 'third_party/PaypalPayouts/PaypalPayouts.php';

class User_business_api extends ApiBaseController {
  function __construct() {
        parent::__construct();
        set_time_limit(0);
    }

    /*
    @Description        :Business add
    @Author             :Samkit Kanadia
    @INPUT              : business_type,business_transaction
    @Date               :18-10-2019
    */
    public function business_add_post(){
        $business_type = $this->input->post("business_type");
        $business_transaction = $this->input->post("business_transaction");

        if($business_type == 1){
          $this->addBusiness();
        }
        else if($business_type == 2){
          $this->referralslip();
        }
        else if($business_type == 3){
          $this->addEyeToEye();
        }
        else{
          $status_code = 202;
          $response = array(
            "success"=> false,
            "message"=> $this->lang->line('provide_business_type_name'),
            "status" => $status_code,
            "data"  =>  array()
          );
          $this->response($response,$status_code);
        }
    }

    /*
    @Description        :Referral add
    @Author             :Samkit Kanadia
    @INPUT              :chapterId,referralType,referralStatus,referral,telephone,email,userId,receiverUserId,userName,amount,month,year
    @Date               :18-10-2019
    */
    public function referralslip(){
      $chapter = $this->input->post("chapter");//ahmedabad
      $chapterId = $this->input->post("chapterId");//chapterId
      $referralType = $this->input->post("referralType");//firends/personal
      $referralStatus = $this->input->post("referralStatus");//youcancall/giveyournumber
      $referral = $this->input->post("referral");//name
      $telephone = $this->input->post("telephone");//number
      $email = $this->input->post("email");//email
      $userId = $this->input->post("userId");
      $receiverUserId = $this->input->post("receiverUserId");
      $receiverUserName = $this->input->post("receiverUserName");
      $userName = $this->input->post("userName");
      $amount = $this->input->post("amount");
      $week = $this->input->post("week");
      $month = $this->input->post("month");
      $year = $this->input->post("year");
      $business_id = $this->input->post("business_id");
      $this->checkLegacyEdit($business_id);
      $is_approved = $this->input->post("is_approved");
      $reason = $this->input->post("reason");

      if((!empty($userId) && !empty($receiverUserId) && !empty($referralType) && !empty($referralStatus)) || (!empty($business_id) && !empty($is_approved)) ) {
          $business_payment = array(
            "from_user_id"  =>  $userId,
            "to_user_id"    =>  $receiverUserId,
            "business_type" =>  2,
            "amount"        =>  $amount,
            "week"          =>  $week,
            "month"         =>  !empty($month) ? $month : date("m"),
            "year"          =>  !empty($year) ? $year : date("Y"),
            "created_by"    =>  $this->system_user_id,
            "created_date"  =>  date("Y-m-d H:i:s"),
            "status"        =>  1
          );

          if(!empty($business_id)){
              unset($business_payment["created_by"]);
              unset($business_payment["created_date"]);
              // unset($business_payment["from_user_id"]);
              // unset($business_payment["to_user_id"]);
              $business_payment["modified_by"] = $this->system_user_id;
              $business_payment["modified_date"] = date("Y-m-d H:i:s");

              $condition = "id = ".$business_id;
              $get_old_user = $this->Common_function_model->getmultiple_tables_records("business_payment_transaction",array("to_user_id","from_user_id"),"","","",$condition);
              if(!empty($get_old_user) && $get_old_user[0]["to_user_id"] != $receiverUserId && $get_old_user[0]["from_user_id"] == $userId){

                $condition = "module_id = 3 and business_id = ".$business_id." and user_id = ".$get_old_user[0]["to_user_id"];
                $this->Common_function_model->delete("push_notification",$condition);

                $get_name = $this->Common_function_model->getmultiple_tables_records("login_master",array("concat_ws(' ',first_name,last_name) as name"),"","","","id = ".$userId);
                $user_data = array(0=>$receiverUserId);
                $msg = "You have received referral from ";
                if(!empty($get_name)){
                  $msg .= ucwords($get_name[0]["name"]);
                }
                $this->Common_function_model->send_push_notification($user_data,$msg,0,$business_id,3,'',1);
              }
              if(!empty($get_old_user) && $get_old_user[0]["from_user_id"] != $userId){
                unset($business_payment["from_user_id"]);
                unset($business_payment["to_user_id"]);
              }

              $condition = "id = ".$business_id;
              $this->Common_function_model->update("business_payment_transaction",$business_payment,$condition);
              $payment_id = $business_id;
          }
          else{

              $payment_id = $this->Common_function_model->insert("business_payment_transaction",$business_payment);

              $get_name = $this->Common_function_model->getmultiple_tables_records("login_master",array("concat_ws(' ',first_name,last_name) as name"),"","","","id = ".$userId);

              $user_data = array(0=>$receiverUserId);
              $msg = "You have received referral from ";
              if(!empty($get_name)){
                $msg .= $get_name[0]["name"];
              }
              $this->Common_function_model->send_push_notification($user_data,$msg,0,$payment_id,3,'',1);
          }

          $business_refferral = array(
            "business_payment_id" =>  $payment_id,
            "referral_type"       =>  $referralType,
            "referral_status"     =>  $referralStatus,
            "referral_name"       =>  $referral,
            "referral_phone"      =>  $telephone,
            "referral_email"      =>  $email,
            "created_by"          =>  $this->system_user_id,
            "created_date"        =>  date("Y-m-d H:i:s"),
            "status"              =>  1,
	          "is_approved"	        =>	1,
          );

          if(!empty($business_id)){

            unset($business_refferral["created_by"]);
            unset($business_refferral["created_date"]);
            $business_refferral["is_approved"] = 2;
            // if($is_approved == 3){
            //   $business_refferral["reason"] = $reason;
            // }
            $business_refferral["modified_by"] = $this->system_user_id;
            $business_refferral["modified_date"] = date("Y-m-d H:i:s");
            $condition = "business_payment_id = ".$business_id;
            $this->Common_function_model->update("business_refferal_transaction",$business_refferral,$condition);
          }
          else{

              $this->Common_function_model->insert("business_refferal_transaction",$business_refferral);
                        
          }

          $status_code = 200;
          $response = array(
            "success"=> true,
            "message"=> empty($business_id) ? $this->lang->line('business_referral_added') : $this->lang->line('business_referral_updated'),
            "status" => $status_code,
            "data"  =>  array()
          );
      }
      else{
        $status_code = 202;
        $response = array(
          "success"=> false,
          "message"=> $this->lang->line('common_provide_required_parameter'),
          "status" => $status_code,
          "data"  =>  array()
        );
      }

      $this->response($response,$status_code);
    }

    /*
    @Description        :Business add
    @Author             :Samkit Kanadia
    @INPUT              :userId,giveBusinessUserId,chapterId,price,businessType,type,rating,review,userName
    @Date               :18-10-2019
    */
    public function addBusiness(){
      $userId = $this->input->post("userId");//from user id
      $giveBusinessUserId = $this->input->post("giveBusinessUserId");//to user id
      $price = $this->input->post("price");//amount
      $businessType = $this->input->post("businessType");//new/repeat
      $type = $this->input->post("type");//personal/friend/tire3+
      $rating = $this->input->post("rating");//1/2/3/4/5/
      $review = $this->input->post("review");//text
      $status = $this->input->post("status");//approve//cancel/pending
      $week = $this->input->post("week");
      $month = $this->input->post("month");
      $year = $this->input->post("year");
      $amount = $this->input->post("amount");
      $business_id = $this->input->post("business_id");
      $this->checkLegacyEdit($business_id);
      $is_approved = $this->input->post("is_approved");
      $reason = $this->input->post("reason");

      if((!empty($userId) && !empty($giveBusinessUserId) && !empty($businessType)) || (!empty($business_id) && !empty($businessType)))
	    {
        $business_payment = array(
          "from_user_id"  =>  $userId,
          "to_user_id"    =>  $giveBusinessUserId,
          "business_type" =>  1,
          "week"          =>  $week,
          "month"         =>  !empty($month) ? $month : date("m"),
          "year"          =>  !empty($year) ? $year : date("Y"),
          "amount"        =>  $price,
          "created_by"    =>  $this->system_user_id,
          "created_date"  =>  date("Y-m-d H:i:s"),
          "status"        =>  1
        );

        if(!empty($business_id)){
            $payment_id = $business_id;

            unset($business_payment["created_by"]);
            unset($business_payment["created_date"]);

            $business_payment["modified_by"] = $this->system_user_id;
            $business_payment["modified_date"] = date("Y-m-d H:i:s");

            $condition = "id = ".$business_id;
            $get_old_user = $this->Common_function_model->getmultiple_tables_records("business_payment_transaction",array("to_user_id","from_user_id"),"","","",$condition);
            if(!empty($get_old_user) && $get_old_user[0]["to_user_id"] != $giveBusinessUserId && $get_old_user[0]["from_user_id"] == $userId){

              $condition = "module_id = 3 and business_id = ".$business_id." and user_id = ".$get_old_user[0]["to_user_id"];
              $this->Common_function_model->delete("push_notification",$condition);

              $get_name = $this->Common_function_model->getmultiple_tables_records("login_master",array("concat_ws(' ',first_name,last_name) as name"),"","","","id = ".$userId);
              $user_data = array(0=>$giveBusinessUserId);
              $msg = "You have received business from ";
              if(!empty($get_name)){
                $msg .= ucwords($get_name[0]["name"]);
              }
              $this->Common_function_model->send_push_notification($user_data,$msg,0,$payment_id,3,'',2);
            }
            if(!empty($get_old_user) && $get_old_user[0]["from_user_id"] != $userId){
              unset($business_payment["from_user_id"]);
              unset($business_payment["to_user_id"]);
            }

            $condition = "id = ".$business_id;
            $this->Common_function_model->update("business_payment_transaction",$business_payment,$condition);
        }
        else{
            $payment_id = $this->Common_function_model->insert("business_payment_transaction",$business_payment);

            $get_name = $this->Common_function_model->getmultiple_tables_records("login_master",array("concat_ws(' ',first_name,last_name) as name"),"","","","id = ".$userId);

            $user_data = array(0=>$giveBusinessUserId);
            $msg = "You have received business from ";
            if(!empty($get_name)){
              $msg .= ucwords($get_name[0]["name"]);
            }
            $this->Common_function_model->send_push_notification($user_data,$msg,0,$payment_id,3,'',2);
        }

        if(strtolower($businessType) == "new"){
          $businessType = 1;
        }
        if(strtolower($businessType) == "repeat"){
          $businessType = 2;
        }

        $business_business = array(
          "business_payment_id"             =>  $payment_id,
          "business_transaction_type"       =>  $businessType,
          "contact_type"                    =>  $type,
          "ratting"                         =>  $rating,
          "reviews"                         =>  $review,
          "created_by"                      =>  $this->system_user_id,
          "created_date"                    =>  date("Y-m-d H:i:s"),
        );

        $con = "id = ".$business_id;
        $get_from_user = $this->Common_function_model->getmultiple_tables_records("business_payment_transaction",array("to_user_id"),"","","",$con);

		//prd($business_business);
		
        if(!empty($business_id)){

          unset($business_business["created_by"]);
          unset($business_business["created_date"]);
          if(!empty($get_from_user) && $get_from_user[0]["to_user_id"] == $this->system_user_id){
            $business_business["is_approved"] = 2;
          }
          // if($is_approved == 3){
          //   $business_business["reason"] = $reason;
          // }
          $business_business["modified_by"] = $this->system_user_id;
          $business_business["modified_date"] = date("Y-m-d H:i:s");
          $condition = "business_payment_id = ".$business_id;
          $this->Common_function_model->update("business_business_transaction",$business_business,$condition);
        }
        else{
          $business_business["is_approved"] =  1;
          $this->Common_function_model->insert("business_business_transaction",$business_business);
        }

        $status_code = 200;
        $response = array(
          "success"=> true,
          "message"=> empty($business_id) ? $this->lang->line('business_business_added') : $this->lang->line('business_business_updated'),
          "status" => $status_code,
          "data"  =>  array()
        );
      }
      else{
        $status_code = 202;
        $response = array(
          "success"=> false,
          "message"=> $this->lang->line('common_provide_required_parameter'),
          "status" => $status_code,
          "data"  =>  array()
        );
      }

      $this->response($response,$status_code);
    }

    /*
    @Description        :EyeToEye add
    @Author             :Samkit Kanadia
    @INPUT              :userId,giveEyeToEyeUserId,location,date,topic,userName,mobile,email,giveEyeToEyeUserName,work,month,year
    @Date               :18-10-2019
    */
    public function addEyeToEye(){

      $userId = $this->input->post("userId");
      $giveEyeToEyeUserId = $this->input->post("giveEyeToEyeUserId");
      $location = $this->input->post("location");
      $date = $this->input->post("date");
      $topic = $this->input->post("topic");
      $userName = $this->input->post("userName");
      $mobile = $this->input->post("mobile");
      $email = $this->input->post("email");
      $giveEyeToEyeUserName = $this->input->post("giveEyeToEyeUserName");
      $week = $this->input->post("week");
      $month = $this->input->post("month");
      $year = $this->input->post("year");
      $business_id = $this->input->post("business_id");
      $this->checkLegacyEdit($business_id);

      if(!empty($userId) && !empty($giveEyeToEyeUserId)){

        $business_payment = array(
          "from_user_id"  =>  $userId,
          "to_user_id"    =>  $giveEyeToEyeUserId,
          "business_type" =>  3,
          "week"          =>  $week,
          "month"         =>  !empty($month) ? $month : date("m"),
          "year"          =>  !empty($year) ? $year : date("Y"),
          "created_by"    =>  $this->system_user_id,
          "created_date"  =>  date("Y-m-d H:i:s"),
          "status"        =>  1
        );

        if(!empty($business_id)){
          $payment_id = $business_id;

          unset($business_payment["created_by"]);
          unset($business_payment["created_date"]);
          unset($business_payment["from_user_id"]);
          // unset($business_payment["to_user_id"]);
          $business_payment["modified_by"] = $this->system_user_id;
          $business_payment["modified_date"] = date("Y-m-d H:i:s");

          $condition = "id = ".$business_id;
          $this->Common_function_model->update("business_payment_transaction",$business_payment,$condition);
          // lq();exit;
        }
        else{
            $payment_id = $this->Common_function_model->insert("business_payment_transaction",$business_payment);
        }

        $business_eye = array(
          "business_payment_id" =>  $payment_id,
          "location"            =>  $location,
          "eye_to_eye_date"     =>  date("Y-m-d",strtotime(str_replace("/","-",$date))),
          "topic_of_discussion" =>  $topic,
          "name"                =>  $userName,
          "mobile"              =>  $mobile,
          "email"               =>  $email,
          "created_by"          =>  $this->system_user_id,
          "created_date"        =>  date("Y-m-d H:i:s")
        );

        if(!empty($business_id)){

          unset($business_eye["created_by"]);
          unset($business_eye["created_date"]);
          $business_eye["modified_by"] = $this->system_user_id;
          $business_eye["modified_date"] = date("Y-m-d H:i:s");
          $condition = "business_payment_id = ".$business_id;
          $this->Common_function_model->update("business_eyetoeye_transaction",$business_eye,$condition);
          // lq();exit;
        }
        else{

            $this->Common_function_model->insert("business_eyetoeye_transaction",$business_eye);
        }
        /*if(!empty($payment_id))
        {
            //eye to eye
            $this->Common_function_model->add_eye_to_eye_point($userId,$payment_id,$this->system_user_id);
            //team eye to eye
            $from_user_id = $this->input->post('userId');
            $this->Common_function_model->team_eye_to_eye_point($from_user_id,$payment_id,$this->system_user_id);
            
        }*/
        $status_code = 200;
        $response = array(
          "message"=> empty($business_id) ? $this->lang->line('business_eyetoeye_added') : $this->lang->line('business_eyetoeye_updated'),
          "success"=> true,
          "status" => $status_code,
          "data"  =>  array()
        );
      }
      else{
        $status_code = 202;
        $response = array(
          "message"=> $this->lang->line('common_provide_required_parameter'),
          "success"=> false,
          "status" => $status_code,
          "data"  =>  array()
        );
      }

      $this->response($response,$status_code);
    }

    /*
    @Description        :Business edit
    @Author             :Samkit Kanadia
    @INPUT              : business_type,business_transaction
    @Date               :25-10-2019
    */

    public function business_edit_post(){
          $this->business_add_post();
    }

    /*
    @Description        :EyeToEye add
    @Author             :Samkit Kanadia
    @INPUT              :userId,giveEyeToEyeUserId,location,date,topic,userName,mobile,email,giveEyeToEyeUserName,work,month,year
    @Date               :18-10-2019
    */

    public function getBusinessListing_get(){
      $business_type = $this->input->get("business_type");
      $business_transaction = $this->input->get("business_transaction");
      //$userId = $this->input->get("userId");
      if(empty($userId)){
        $userId = $this->system_user_id;
      }
	  
      if($business_type == 1){
          // 1 => Given,2 => Received
          $this->business_business($userId,$business_transaction);
      }
      else if($business_type == 2){
        // 1 => Given,2 => Received
        $this->getReferral($userId,$business_transaction);
      }
      else if($business_type == 3){
        $this->common_eyetoeye($userId,$business_transaction);
      }
    }

    private function getReferral($user_id,$type){
      // echo "here";exit;
      if(empty($user_id)){
        $user_id = $this->system_user_id;
      }
      $month = $this->input->get("month");
      $year = $this->input->get("year");
      $page_id = $this->input->get('page_id');
      $limit = $this->config->item("perpage");

      $offset = 0;
      if(!empty($page_id) && $page_id != 1){
        $offset = ($page_id - 1)*$limit;
      }

      $fields = array(
        "bpt.id as business_id",
        "bpt.id as business_referral_id",
        "bpt.amount",
        "case when bpt.week != 0 then bpt.week else '' end as week",
        //"MONTHNAME(STR_TO_DATE(bpt.month, '%m')) as month",
        "MONTHNAME(concat('2020-',bpt.month,'-10')) as month",
        "bpt.year",
        "bft.referral_type",
        "bft.referral_status",
        "bft.referral_phone as telephone",
        "bft.referral_email as email",
        "concat_ws(' ',CONCAT(UCASE(SUBSTRING(lm.first_name, 1, 1)),LCASE(SUBSTRING(lm.first_name, 2))),CONCAT(UCASE(SUBSTRING(lm.last_name, 1, 1)),LCASE(SUBSTRING(lm.last_name, 2)))) as referral",
        "bft.referral_name as referral",
        "bft.referral_phone as telephone",
        "bft.referral_email as email",
        "bft.is_approved as transaction_status",
		    "case when bft.is_approved = 1 then 'Pending' when bft.is_approved = 2 then 'Approved' when bft.is_approved = 3 then 'cancel' end as action_taken",
        'bft.reason',
        "bft.referral_status as referralStatus",
        "bft.referral_type as referralType",
      //  "case when bpt.from_user_id = ".$this->system_user_id." then 1 else 0 end as is_edit",
       // "case when bpt.from_user_id = ".$this->system_user_id." then 1 else 0 end as is_delete",
      );

      $join_tables = array(
        "business_payment_transaction as bpt"  =>  "bpt.id = bft.business_payment_id",
      );

      if($type == 1){
        $join_tables["login_master as lm"] = "lm.id = bpt.to_user_id";
        $condition = "bpt.from_user_id = ".$user_id." and bpt.business_type = 2";
        $fields[] = "concat_ws(' ',CONCAT(UCASE(SUBSTRING(lm.first_name, 1, 1)),LCASE(SUBSTRING(lm.first_name, 2))),CONCAT(UCASE(SUBSTRING(lm.last_name, 1, 1)),LCASE(SUBSTRING(lm.last_name, 2)))) as to_user";
        $fields[] = "lm.id as to_user_id";
		$fields[] = "case when bft.is_approved = 1 and bpt.from_user_id = ".$this->system_user_id." then 1 else 0 end as is_edit";
		$fields[] = "case when bft.is_approved = 1 and bpt.from_user_id = ".$this->system_user_id." then 1 else 0 end as is_delete";
      }
      else if($type == 2){
        $join_tables["login_master as lm"] = "lm.id = bpt.from_user_id";
        $condition = "bpt.to_user_id = ".$user_id." and bpt.business_type = 2";
        $fields[] = "concat_ws(' ',CONCAT(UCASE(SUBSTRING(lm.first_name, 1, 1)),LCASE(SUBSTRING(lm.first_name, 2))),CONCAT(UCASE(SUBSTRING(lm.last_name, 1, 1)),LCASE(SUBSTRING(lm.last_name, 2)))) as from_user";
        $fields[] = "lm.id as from_user_id";
		$fields[] = "case when bft.is_approved = 1 and bpt.to_user_id = ".$this->system_user_id." then 1 else 0 end as is_edit";
		$fields[] = "case when bft.is_approved = 1 and bpt.to_user_id = ".$this->system_user_id." then 1 else 0 end as is_delete";
      }

      if(!empty($month)){
        $condition .= " and bpt.month = ".$month;
      }
      if(!empty($year)){
        $condition .= " and bpt.year = ".$year;
      }

      $getrefferal1 = $this->Common_function_model->getmultiple_tables_records("business_refferal_transaction as bft",$fields,$join_tables,"left","",$condition,"",$limit,$offset,"bpt.id","desc","bpt.id");
      $getrefferal = array();
       if(!empty($getrefferal1))
        {
          $i = 0;
          foreach ($getrefferal1 as $raw) {
            foreach ($raw as $key => $value) {
            $getrefferal[$i][$key] = !empty($value)?$value:"";
          }
            $i++;
          }
        }
      $join_tables = array(
        "business_payment_transaction as bpt"  =>  "bpt.id = bft.business_payment_id",
      );
      $total_rows = $this->Common_function_model->getmultiple_tables_records("business_refferal_transaction as bft",array("bft.id"),$join_tables,"left","",$condition,"","","","","","bft.id");

      $status_code = 200;
      $response = array(
        "success"=> true,
        "message"=> $this->lang->line('common_success'),
        "status" => $status_code,
        "data"  =>  $getrefferal,
        "total_rows"  =>  count($total_rows),
      );

      $this->response($response,$status_code);
    }

    private function business_business($userId,$type){
				
        if(empty($userId)){
          $userId = $this->system_user_id;
        }
				
        $month = $this->input->get("month");
        $year = $this->input->get("year");
        $page_id = $this->input->get('page_id');
        $limit = $this->config->item("perpage");

        $offset = 0;
        if(!empty($page_id) && $page_id != 1){
          $offset = ($page_id - 1)*$limit;
        }

        $fields = array(
          "bpt.id as business_id",
          "concat_ws(' ',CONCAT(UCASE(SUBSTRING(lm.first_name, 1, 1)),LCASE(SUBSTRING(lm.first_name, 2))),CONCAT(UCASE(SUBSTRING(lm.last_name, 1, 1)),LCASE(SUBSTRING(lm.last_name, 2)))) as user_name",
          "lm.email",
          "lm.mobile_primary as phone",
          "bpt.amount as price",
          "bbt.ratting",
          "bbt.business_transaction_type as businessType",
          "bbt.contact_type as type",
          "bbt.ratting",
          "case when bbt.reviews = 1 then 'Best' when bbt.reviews = 2 then 'Good' when bbt.reviews = 3 then 'Fair' when bbt.reviews = 4 then 'Can Improve' end as reviews",
          "bbt.reviews as review_id",
          "case when bpt.week != 0 then bpt.week else '' end as week",
          // "MONTHNAME(STR_TO_DATE(bpt.month, '%m')) as month",
          "MONTHNAME(concat('2020-',bpt.month,'-10')) as month",
          "bpt.year",
          "bbt.is_approved as transaction_status",
          "case when bbt.is_approved = 1 then 'Pending' when bbt.is_approved = 2 then 'Approved' when bbt.is_approved = 3 then 'cancel' end as action_taken",
          'bbt.reason',
         // "case when bbt.is_approved = 1 and bpt.to_user_id = ".$this->system_user_id." then 1 else 0 end as is_edit",
         // "case when bbt.is_approved = 1 and bpt.to_user_id = ".$this->system_user_id." then 1 else 0 end as is_delete",
        );
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = bbt.business_payment_id",
        );

        if($type == 1){
          $join_tables["login_master as lm"] = "lm.id = bpt.to_user_id";
          $fields[] = "bpt.to_user_id as giveBusinessUserId";
          $fields[] = "bpt.from_user_id as userId";
		  $fields[] = "case when bbt.is_approved = 1 and bpt.from_user_id = ".$this->system_user_id." then 1 else 0 end as is_edit";
		  $fields[] = "case when bbt.is_approved = 1 and bpt.from_user_id = ".$this->system_user_id." then 1 else 0 end as is_delete";
          $condition = "bpt.from_user_id = ".$userId." and bpt.business_type = 1";
        }

        if($type == 2){
          $join_tables["login_master as lm"] = "lm.id = bpt.from_user_id";
          $fields[] = "bpt.from_user_id as fromBusinessUserId";
          $fields[] = "bpt.to_user_id as userId";
          $fields[] = "bpt.from_user_id as giveBusinessUserId";
		  $fields[] = "case when bbt.is_approved = 1 and bpt.to_user_id = ".$this->system_user_id." then 1 else 0 end as is_edit";
		  $fields[] = "case when bbt.is_approved = 1 and bpt.to_user_id = ".$this->system_user_id." then 1 else 0 end as is_delete";
          $condition = "bpt.to_user_id = ".$userId." and bpt.business_type = 1";
        }

        if(!empty($month)){
          $condition .= " and bpt.month = ".$month;
        }
        if(!empty($year)){
          $condition .= " and bpt.year = ".$year;
        }

        $user_business1 = $this->Common_function_model->getmultiple_tables_records("business_business_transaction as bbt",$fields,$join_tables,"left","",$condition,"",$limit,$offset,"bbt.id","desc");
         $user_business = array();
           if(!empty($user_business1))
            {
              $i = 0;
              foreach ($user_business1 as $raw) {
                foreach ($raw as $key => $value) {
                $user_business[$i][$key] = !empty($value)?$value:"";
              }
                $i++;
              }
            }
        // lq();prd($user_business);
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = bbt.business_payment_id",
        );
        $total_rows = $this->Common_function_model->getmultiple_tables_records("business_business_transaction as bbt",array("bbt.id"),$join_tables,"left","",$condition,"","","","","","bbt.id");

        $status_code = 200;
        $response = array(
          "message"=> $this->lang->line('common_success'),
          "success"=> true,
          "status" => $status_code,
          "data"  =>  $user_business,
          "total_rows"  =>  count($total_rows),
        );

      $this->response($response,$status_code);
    }

    private function common_eyetoeye($userId,$type){

      $month = $this->input->get("month");
      $year = $this->input->get("year");
      $page_id = $this->input->get('page_id');
      $limit = $this->config->item("perpage");

      $offset = 0;
      if(!empty($page_id) && $page_id != 1){
        $offset = ($page_id - 1)*$limit;
      }

      $fields = array(
        "bpt.id as business_id",
        "DATE_FORMAT(bet.eye_to_eye_date,'%e-%m-%Y') as eyetoeye_date",
        "case when bpt.from_user_id != ".$userId." then concat_ws(' ',CONCAT(UCASE(SUBSTRING(lm.first_name, 1, 1)),LCASE(SUBSTRING(lm.first_name, 2))),CONCAT(UCASE(SUBSTRING(lm.last_name, 1, 1)),LCASE(SUBSTRING(lm.last_name, 2)))) else concat_ws(' ',CONCAT(UCASE(SUBSTRING(lm.first_name, 1, 1)),LCASE(SUBSTRING(lm.first_name, 2))),CONCAT(UCASE(SUBSTRING(lm.last_name, 1, 1)),LCASE(SUBSTRING(lm.last_name, 2)))) end as username",
        "case when bpt.from_user_id != ".$userId." then lm.id else lm.id end as giveEyeToEyeUserId",
        "bet.location",
        "bet.topic_of_discussion",
		"bet.is_approved as transaction_status",
		 "case when bet.is_approved = 1 then 'Pending' when bet.is_approved = 2 then 'Approved' when bet.is_approved = 3 then 'cancel' end as action_taken",
		
        "case when bpt.week != 0 then bpt.week else '' end as week",
        "MONTHNAME(STR_TO_DATE(bpt.month, '%m')) as month",
        "bpt.year",
        "bet.topic_of_discussion as topic",
        "DATE_FORMAT(bet.eye_to_eye_date,'%e-%m-%Y') as date",
        "bet.name as userName",
        "bet.mobile",
        "bet.email",
        "bet.location",
        // "case when bpt.from_user_id = ".$this->system_user_id." or bpt.to_user_id = ".$this->system_user_id." then 1 else 0 end as is_edit",
        // "case when bpt.from_user_id = ".$this->system_user_id." or bpt.to_user_id = ".$this->system_user_id." then 1 else 0 end as is_delete",
       // "case when bpt.from_user_id = ".$this->system_user_id." then 1 else 0 end as is_edit",
       // "case when bpt.from_user_id = ".$this->system_user_id." then 1 else 0 end as is_delete",
      );

      $join_tables = array(
        "business_payment_transaction as bpt" =>  "bpt.id = bet.business_payment_id"
      );

      /* $join_tables["login_master as lmt"] = "lmt.id = bpt.to_user_id";
      $join_tables["login_master as lmf"] = "lmf.id = bpt.from_user_id";
      $condition = "(bpt.from_user_id = ".$userId." OR bpt.to_user_id = ".$userId.")"; */
	  
	  if($type == 1){
          $join_tables["login_master as lm"] = "lm.id = bpt.to_user_id";
          $fields[] = "bpt.to_user_id as giveEyeToEyeUserIdUserId";
          $fields[] = "bpt.from_user_id as userId";
		  $fields[] = "case when bet.is_approved = 1 and bpt.from_user_id = ".$this->system_user_id." then 1 else 0 end as is_edit";
		  $fields[] = "case when bet.is_approved = 1 and bpt.from_user_id = ".$this->system_user_id." then 1 else 0 end as is_delete";
		  
          $condition = "bpt.from_user_id = ".$userId." and bpt.business_type = 3";
        }

        if($type == 2){
          $join_tables["login_master as lm"] = "lm.id = bpt.from_user_id";
          $fields[] = "bpt.from_user_id as fromEyeToEyeUserId";
          $fields[] = "bpt.to_user_id as userId";
          $fields[] = "bpt.from_user_id as giveEyeToEyeUserIdUserId";
		  $fields[] = "case when bet.is_approved = 1 and bpt.to_user_id = ".$this->system_user_id." then 1 else 0 end as is_edit";
		  $fields[] = "case when bet.is_approved = 1 and bpt.to_user_id = ".$this->system_user_id." then 1 else 0 end as is_delete";
		  
          $condition = "bpt.to_user_id = ".$userId." and bpt.business_type = 3";

        }

      if(!empty($month)){
        $condition .= " and MONTH(bet.eye_to_eye_date) = ".$month;
      }
      if(!empty($year)){
        $condition .= " and YEAR(bet.eye_to_eye_date) = ".$year;
      }

      $get_eye_to_eye1 = $this->Common_function_model->getmultiple_tables_records("business_eyetoeye_transaction as bet",$fields,$join_tables,"left","",$condition,"",$limit,$offset,"bet.id","desc","bet.id");
	    $get_eye_to_eye = array();
           if(!empty($get_eye_to_eye1))
            {
              $i = 0;
              foreach ($get_eye_to_eye1 as $raw) {
                foreach ($raw as $key => $value) {
                $get_eye_to_eye[$i][$key] = !empty($value)?$value:"";
              }
                $i++;
              }
            }
	 // echo $this->db->last_query(); exit;
	  
      $join_tables = array(
        "business_payment_transaction as bpt" =>  "bpt.id = bet.business_payment_id"
      );
      $total_rows = $this->Common_function_model->getmultiple_tables_records("business_eyetoeye_transaction as bet",array("bet.id"),$join_tables,"left","",$condition,"","","","","","bet.id");
      //pr($get_eye_to_eye); exit;
      $status_code = 200;
      $response = array(
        "message"=> $this->lang->line('common_success'),
        "success"=> true,
        "status" => $status_code,
        "data"  =>  $get_eye_to_eye,
        "total_rows"  =>  count($total_rows),
      );

      $this->response($response,$status_code);
    }

    public function deleteBusiness_post(){
      $business_id = $this->input->post("business_id");
      $this->checkLegacyEdit($business_id);

      if(!empty($business_id)){
        $condition = "id = ".$business_id;
        $business_type = $this->Common_function_model->getmultiple_tables_records("business_payment_transaction",array("business_type"),"","","",$condition);

        $condition = "id = ".$business_id;
        $this->Common_function_model->delete("business_payment_transaction",$condition);

        if(!empty($business_type)){
          if($business_type[0]["business_type"] == 1){
            // business
            $condition = "business_payment_id = ".$business_id;
            $this->Common_function_model->delete("business_business_transaction",$condition);
          }
          else if($business_type[0]["business_type"] == 2){
            // referral
            $condition = "business_payment_id = ".$business_id;
            $this->Common_function_model->delete("business_refferal_transaction",$condition);
          }
          else if($business_type[0]["business_type"] == 3){
            //EyeToEye
            $condition = "business_payment_id = ".$business_id;
            $this->Common_function_model->delete("business_eyetoeye_transaction",$condition);
          }
        }

        $status_code = 200;
        $response = array(
          "success"=> true,
          "message"=> $this->lang->line('business_type_deleted'),
          "status" => $status_code,
          "data"  =>  array()
        );
      }
      else{
        $status_code = 400;
        $response = array(
          "success"=> false,
          "message"=> $this->lang->line('fill_out_mandatory_fields'),
          "status" => $status_code,
          "data"  =>  array()
        );
      }

      $this->response($response,$status_code);
    }

    public function transaction_detail_get(){
      $business_id = $this->input->get("business_id");
      $user_id = $this->system_user_id;
      $business_id = filter_var($business_id, FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
      if (!$business_id || (($this->isMemberDeal($business_id) || $this->isMemberMeeting($business_id)
          || $this->isMemberReferral($business_id)) && !\Config\Database::connect()
          ->table('business_payment_transaction')->where('id', $business_id)->groupStart()
          ->where('from_user_id', (int) $user_id)->orWhere('to_user_id', (int) $user_id)->groupEnd()->countAllResults())) {
        return $this->businessError('Transaction not found.', 404);
      }
      $condition = "id = ".$business_id;
      $get_transaction_type = $this->Common_function_model->getmultiple_tables_records("business_payment_transaction",array("business_type"),"","","",$condition);

      if(!empty($get_transaction_type) && $get_transaction_type[0]["business_type"] == 1){
        // Case Business
        $condition = "bbt.business_payment_id = ".$business_id;
        $fields = array(
          "bpt.id as business_id",
          "case when bpt.from_user_id != ".$user_id." then concat_ws(' ',lmf.first_name,lmf.last_name) when bpt.to_user_id != ".$user_id." then concat_ws(' ',lmt.first_name,lmt.last_name) end as name",
          "case when bpt.from_user_id != ".$user_id." then lmf.mobile_primary when bpt.to_user_id != ".$user_id." then lmt.mobile_primary end as mobile",
          "case when bpt.from_user_id != ".$user_id." then lmf.email when bpt.to_user_id != ".$user_id." then lmt.email end as email",
          "case when bpt.week != 0 then bpt.week else '' end as week",
          "MONTHNAME(concat('2020-',bpt.month,'-10')) as month",
          "bpt.year",
          "bpt.amount",
          "case when bbt.business_transaction_type = 1 then 'New' when bbt.business_transaction_type = 2 then 'Repeat' end as business_type",
          "case when bbt.contact_type = 1 then 'Konnect' when bbt.contact_type = 2 then 'Friend' else '' end as contact_type",
          "bbt.ratting",
          "case when bbt.reviews = 1 then 'Best' when bbt.reviews = 2 then 'Good' when bbt.reviews = 3 then 'Fair' when bbt.reviews = 4 then 'Can Improve' end as reviews",
          "bbt.reviews as review_id",
          "case when bbt.is_approved = 1 then 'Pending' when bbt.is_approved = 2 then 'Approved' when bbt.is_approved = 3 then 'Cancel' end as is_approved",

        );
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = bbt.business_payment_id",
          "login_master as lmf"                 =>  "lmf.id = bpt.from_user_id",
          "login_master as lmt"                 =>  "lmt.id = bpt.to_user_id"
        );
        $response = $this->Common_function_model->getmultiple_tables_records("business_business_transaction as bbt",$fields,$join_tables,"left","",$condition);

      }
      else if(!empty($get_transaction_type) && $get_transaction_type[0]["business_type"] == 2){
        // Case Referral

        $fields = array(
          "bpt.id as business_id",
          "case when bpt.from_user_id != ".$user_id." then concat_ws(' ',lmf.first_name,lmf.last_name) when bpt.to_user_id != ".$user_id." then concat_ws(' ',lmt.first_name,lmt.last_name) end as name",
          "case when bpt.from_user_id != ".$user_id." then lmf.mobile_primary when bpt.to_user_id != ".$user_id." then lmt.mobile_primary end as mobile",
          "case when bpt.from_user_id != ".$user_id." then lmf.email when bpt.to_user_id != ".$user_id." then lmt.email end as email",
          "case when bpt.week != 0 then bpt.week else '' end as week",
          "DATE_FORMAT(bpt.month,'%m') as month",
          "bpt.month as month_num",
          "bpt.year",
          "bpt.amount",
          "case when brt.referral_type = 1 then 'Konnect' when brt.referral_type = 2 then 'Friend' else '' end as referral_type",
          "case when brt.referral_status = 1 then 'You can call' when brt.referral_status = 2 then 'you can message' when brt.referral_status = 3 then 'you can email' else '' end as referral_status",
          "brt.referral_name",
          "brt.referral_phone",
          "brt.referral_email",
        );
        $condition = "brt.business_payment_id = ".$business_id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = brt.business_payment_id",
          "login_master as lmf"                 =>  "lmf.id = bpt.from_user_id",
          "login_master as lmt"                 =>  "lmt.id = bpt.to_user_id"
        );
        $response = $this->Common_function_model->getmultiple_tables_records("business_refferal_transaction as brt",$fields,$join_tables,"left","",$condition);
      }
      else if(!empty($get_transaction_type) && $get_transaction_type[0]["business_type"] == 3){
        // Case EyeToEye

        $fields = array(
          "bpt.id as business_id",
          "case when bpt.from_user_id != ".$user_id." then concat_ws(' ',lmf.first_name,lmf.last_name) when bpt.to_user_id != ".$user_id." then concat_ws(' ',lmt.first_name,lmt.last_name) end as name",
          "case when bpt.from_user_id != ".$user_id." then lmf.mobile_primary when bpt.to_user_id != ".$user_id." then lmt.mobile_primary end as mobile",
          "case when bpt.from_user_id != ".$user_id." then lmf.email when bpt.to_user_id != ".$user_id." then lmt.email end as email",
          "bet.location",
          "DATE_FORMAT(bet.eye_to_eye_date,'%e-%m-%Y') as eye_to_eye_date",
          "bet.topic_of_discussion"
        );

        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = bet.business_payment_id",
          "login_master as lmf"                 =>  "lmf.id = bpt.from_user_id",
          "login_master as lmt"                 =>  "lmt.id = bpt.to_user_id"
        );
        $condition = "bet.business_payment_id = ".$business_id;
        $response = $this->Common_function_model->getmultiple_tables_records("business_eyetoeye_transaction as bet",$fields,$join_tables,"left","",$condition);

      }

      $status_code = 200;
      $response = array(
        "success"=> true,
        "message"=> $this->lang->line('common_success'),
        "status" => $status_code,
        "data"  =>  !empty($response) ? $response[0] : array()
      );

      $this->response($response,$status_code);
    }

    public function update_business_status_post(){
      $status = $this->input->post("status");
      $business_id = $this->input->post("business_id");
      $reason = $this->input->post("reason");
      $business_type = $this->input->post("business_type");
      $business_id = filter_var($business_id, FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
      if (!$business_id) return $this->businessError('Provide a valid business_id.', 400);
      if ($this->isMemberDeal($business_id)) {
        return $this->businessError('Use user_api/activity_respond to accept or reject this deal.', 409);
      }
      if ($this->isMemberMeeting($business_id)) {
        return $this->businessError('Use user_api/activity_respond with type eye_to_eye to answer this invitation.', 409);
      }
      if ($this->isMemberReferral($business_id)) {
        return $this->businessError('Use user_api/activity_respond with type referral_request.', 409);
      }
      if (!in_array((string) $status, array('2', '3'), true)) return $this->businessError('Provide status 2 or 3.', 400);
      $recipientId = (int) $this->system_user_id;
      $payment = \Config\Database::connect()->table('business_payment_transaction')
        ->select('from_user_id, to_user_id')->where('id', $business_id)->where('business_type', (int) $business_type)
        ->where('status', 1)->where('is_deleted', 0)->where('to_user_id', $recipientId)->get()->getRowArray();
      if (!$payment) return $this->businessError('Transaction not found.', 404);

      if($business_type == 1 || $business_type == 2 || $business_type == 3){

            if($business_type == 1){
              $table = "business_business_transaction";
            }
            else if($business_type == 2){
              $table = "business_refferal_transaction";
            }
            else if($business_type == 3){
              $table = "business_eyetoeye_transaction";
            }
            $cn = "business_payment_id = ".$business_id;;
            $check = $this->Common_function_model->getmultiple_tables_records($table,array("is_approved"),"","","",$cn);

            if(!empty($check)){
              if($check[0]["is_approved"] == 1){

                $update_data = array("is_approved"=>$status);
                if($status == 3){
                  $update_data["reason"] = $reason;
                }
                $db = \Config\Database::connect();
                $db->table($table)->where('business_payment_id', $business_id)->where('is_approved', 1)->update($update_data);
                if (!$db->affectedRows()) return $this->businessError('Transaction was already answered.', 409);

                //assign points
                if($status == 2)
                {
                  $cn = "id = ".$business_id;;
                  $business_payment_data = $this->Common_function_model->getmultiple_tables_records('business_payment_transaction',array("from_user_id","to_user_id","amount"),"","","",$cn);
                  if($business_type == 2){
                    //---------------------------------------
                    //bussiness refferal given and recieved point 
                     $this->Common_function_model->add_refferal_given_received_point($business_payment_data[0]['from_user_id'],$business_payment_data[0]['to_user_id'],$business_id,$business_payment_data[0]['amount'],$this->system_user_id);
                    //--------------------------------------
                             
                    $this->Common_function_model->user_n_parent_user_points($business_payment_data[0]['from_user_id']);
                    $this->Common_function_model->user_n_parent_user_points($business_payment_data[0]['to_user_id']);
                  }
                  if($business_type == 1){
                    //---------------------------------------
                    //bussiness refferal given and recieved point 
                     $this->Common_function_model->add_business_given_received_point($business_payment_data[0]['from_user_id'],$business_payment_data[0]['to_user_id'],$business_id,$business_payment_data[0]['amount'],$this->system_user_id);
                    //--------------------------------------
                     $this->Common_function_model->user_n_parent_user_points($business_payment_data[0]['from_user_id']);
                    $this->Common_function_model->user_n_parent_user_points($business_payment_data[0]['to_user_id']);
                  }
                  if($business_type == 3){
                     //check 3 month comdition
                      $condition = "point_type_id = 1 and created_by = ".$business_payment_data[0]['from_user_id']." and user_id = ".$business_payment_data[0]['to_user_id'];
      
                      $check_3month_cond = $this->Common_function_model->getmultiple_tables_records("points_transaction_history",array("points_transaction_id","datediff(CURDATE(), created_date) as days"),"","","",$condition,"","1");
                      
                      if(!empty($check_3month_cond))
                      {
                          $days_diff = get_setting_percentage('eye_to_eye_diffrent_days');

                          if(!empty($check_3month_cond[0]['days']) && $check_3month_cond[0]['days'] >= $days_diff)
                          {
                              //eye to eye
                              $this->Common_function_model->add_eye_to_eye_point($business_payment_data[0]['to_user_id'],$business_id,$business_payment_data[0]['from_user_id']);
                              //team eye to eye
                               $this->Common_function_model->add_eye_to_eye_point($business_payment_data[0]['from_user_id'],$business_id,$business_payment_data[0]['to_user_id']);
                                  //team eye to eye
                                  //$this->Common_function_model->team_eye_to_eye_point($to_user_id,$result[0]["business_payment_id"],$this->admin_session['id']);
                                  //every 1000 points give 10 points to user and his parent
                                  $this->Common_function_model->user_n_parent_user_points($business_payment_data[0]['from_user_id']);
                                  $this->Common_function_model->user_n_parent_user_points($business_payment_data[0]['to_user_id']);
                       }

                      }
                     else
                     {
                          //eye to eye
                          $this->Common_function_model->add_eye_to_eye_point($business_payment_data[0]['to_user_id'],$business_id,$business_payment_data[0]['from_user_id']);
                          //team eye to eye
                          $this->Common_function_model->add_eye_to_eye_point($business_payment_data[0]['from_user_id'],$business_id,$business_payment_data[0]['to_user_id']);
                            //team eye to eye
                                  //$this->Common_function_model->team_eye_to_eye_point($to_user_id,$result[0]["business_payment_id"],$this->admin_session['id']);
                                  //every 1000 points give 10 points to user and his parent
                      $this->Common_function_model->user_n_parent_user_points($business_payment_data[0]['from_user_id']);
                      $this->Common_function_model->user_n_parent_user_points($business_payment_data[0]['to_user_id']);
                     }
                  }
                }
                $prefix = array(1 => 'business_deal', 2 => 'legacy_referral', 3 => 'eye_to_eye')[(int) $business_type];
                $label = array(1 => 'Business deal', 2 => 'Referral', 3 => 'Eye-to-Eye invitation')[(int) $business_type];
                $decision = $status == 2 ? 'accepted' : 'rejected';
                $notice = new \App\Libraries\MemberNotification();
                $senderId = (int) $payment['from_user_id'];
                $notice->send($senderId, $prefix.'_'.$decision, $label.' '.$decision,
                    $notice->memberName($recipientId).' '.$decision.' your '.strtolower($label).'.', $business_id, $recipientId);
                if ($senderId !== $recipientId) {
                  $notice->send($recipientId, $prefix.'_'.$decision, $label.' '.$decision,
                      'You '.$decision.' the '.strtolower($label).' from '.$notice->memberName($senderId).'.', $business_id, $recipientId);
                }
                $status_code = 200;
                $response = array(
                  "success"=> true,
                  "message"=> ($status == 2) ? $this->lang->line('transaction_approved') : $this->lang->line('transaction_canceled'),
                  "status" => $status_code,
                  "data"  =>  array()
                );
              }
              else if($check[0]["is_approved"] == 2){
                $status_code = 202;
                $response = array(
                  "success"=> false,
                  "message"=> $this->lang->line('common_transaction_approved_msg'),
                  "status" => $status_code,
                  "data"  =>  array()
                );
              }
              else if($check[0]["is_approved"] == 3){
                $status_code = 202;
                $response = array(
                  "success"=> false,
                  "message"=> $this->lang->line('common_transaction_canceled_msg'),
                  "status" => $status_code,
                  "data"  =>  array()
                );
              }
            }
            else{
              $status_code = 404;
              $response = array(
                "success"=> false,
                "message"=> $this->lang->line('common_transaction_not_found_label'),
                "status" => $status_code,
                "data"  =>  array()
              );
            }
      }
      else{
        $status_code = 202;
        $response = array(
          "success"=> false,
          "message"=> $this->lang->line('provide_business_type_name'),
          "status" => $status_code,
          "data"  =>  array()
        );
      }

      $this->response($response,$status_code);
    }

    private function checkLegacyEdit($id)
    {
      if ($id === null || $id === '' || $id === 0 || $id === '0') return;
      $id = filter_var($id, FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
      if (!$id) $this->businessError('Provide a valid business_id.', 400);
      if ($this->isMemberDeal($id)) $this->businessError('Manage this deal through the Activity API.', 409);
      if ($this->isMemberMeeting($id)) $this->businessError('Manage this invitation through the Activity API.', 409);
      if ($this->isMemberReferral($id)) $this->businessError('Manage this referral through the Activity API.', 409);
    }

    private function isMemberDeal($id)
    {
      return \Config\Database::connect()->table('business_business_transaction')
        ->where('business_payment_id', $id)->where('member_deal', 1)->countAllResults() > 0;
    }

    private function isMemberMeeting($id)
    {
      return \Config\Database::connect()->table('business_eyetoeye_transaction')
        ->where('business_payment_id', $id)->where('member_meeting', 1)->countAllResults() > 0;
    }

    private function isMemberReferral($id)
    {
      return \Config\Database::connect()->table('business_refferal_transaction')
        ->where('business_payment_id', $id)->where('member_referral', 1)->countAllResults() > 0;
    }

    private function businessError($message, $status)
    {
      return $this->response(array('success' => false, 'status' => $status, 'message' => $message, 'data' => array()), $status);
    }

    /*
    public function add_business_enquiry_post(){
      $business_id = $this->input->post("business_id");
      $topic = $this->input->post("topic");
      $message = $this->input->post("message");
      $enquiry_id = $this->input->post("enquiry_id");

      $success_message = $this->lang->line("common_enquiry_added_successfully_label");
      if(empty($enquiry_id)){
        $user_enquiry = array(
          "user_id" =>  $this->system_user_id,
          "business_id" =>  $business_id,
          "topic"   =>  $topic,
          "created_at"  =>  date("Y-m-d H:i:s"),
          "created_by"  =>  $this->system_user_id
        );

        $enquiry_add_id = $this->Common_function_model->insert("user_buiness_enquiry",$user_enquiry);
      }
      else{
        $enquiry_add_id = $enquiry_id;
        $success_message = $this->lang->line("common_message_successfully_label");
      }

      $add_message = array(
        "enquiry_id"  =>  $enquiry_add_id,
        "user_id"     =>  $this->system_user_id,
        "message"     =>  $message,
        "created_at"  =>  date("Y-m-d H:i:s")
      );

      $this->Common_function_model->insert("user_enquiry_message",$add_message);

      $status_code = 200;
      $response = array(
        "success"=> true,
        "message"=> $success_message,
        "status" => $status_code,
        "data"  =>  array()
      );

      $this->response($response,$status_code);
    }
    */
}

