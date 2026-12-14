<?php
namespace App\Controllers\Api;
use App\Controllers\ApiBaseController;
/*
    @Description : Report controller
    @Author    : Samkit Kanadia
    @Date      : 07-03-2020
*/

//require_once APPPATH . 'third_party/PaypalPayouts/PaypalPayouts.php';

class Report_api extends ApiBaseController {

  function __construct()
  {
        parent::__construct();
  }

  /*
  Description : Generate report
  Author name : Samkit Kanadia
  Input Parameter :
  Date : 07-03-2020
  */
  public function get_report_get(){
    $chapter_id = $this->input->get("chapter_id");
    $forum_id = $this->input->get("forum_id");
    $start_date = $this->input->get("start_date");
    $end_date = $this->input->get("end_date");

    if(!empty($start_date)){
      $start_date = date("Y-m-d",strtotime($start_date));
    }

    if(!empty($end_date)){
      $end_date = date("Y-m-d",strtotime($end_date));
    }

    $inside_chapter = 0;
    $outside_chapter = 0;
    $chapter_highest_giver = array();
    $chapter_highest_receiver = array();
    $chpter_highest_friend_ref = array();
    $chapter_highest_ref_giver = array();
    $chapter_highest_ref_receiver = array();

    $inside_forum = 0;
    $outside_forum = 0;
    $circle_highest_giver = array(
      "total_payment" =>  0,
      "user_name" =>  ''
    );
    $circle_highest_receiver = array(
      "total_payment" =>  0,
      "user_name" =>  ''
    );
    $circle_highest_ref_giver = array(
      "total_payment" =>  0,
      "user_name" =>  ''
    );
    $circle_highest_ref_receiver = array(
      "total_payment" =>  0,
      "user_name" =>  ''
    );
    $forum_highest_friend_ref = array(
      "total_payment" =>  0,
      "user_name" =>  ''
    );

    if(!empty($chapter_id)){
      $inside_chapter = $this->get_inside_chapter_forum($chapter_id,'',$start_date,$end_date);
      $outside_chapter =  $this->get_outside_chapter_forum($chapter_id,'',$start_date,$end_date);
      $chapter_highest_giver = $this->get_highest_given_chapter_forum($chapter_id,'',$start_date,$end_date);
      $chapter_highest_receiver = $this->get_highest_receiver_chapter_forum($chapter_id,'',$start_date,$end_date);
      $chpter_highest_friend_ref = $this->get_highest_given_chapter_forum($chapter_id,'',$start_date,$end_date,1);
      $chapter_highest_ref_giver = $this->get_highest_referral_chapter_forum($chapter_id,'',$start_date,$end_date);
      $chapter_highest_ref_receiver = $this->get_highest_referral_receiver_chapter_forum($chapter_id,'',$start_date,$end_date);
    }

    if(!empty($forum_id)){
      $inside_forum = $this->get_inside_chapter_forum('',$forum_id,$start_date,$end_date);
      $outside_forum =  $this->get_outside_chapter_forum('',$forum_id,$start_date,$end_date);
      $circle_highest_giver = $this->get_highest_given_chapter_forum('',$forum_id,$start_date,$end_date);
      $circle_highest_receiver = $this->get_highest_receiver_chapter_forum('',$forum_id,$start_date,$end_date);
      $circle_highest_friend_ref = $this->get_highest_given_chapter_forum('',$forum_id,$start_date,$end_date,1);
      $circle_highest_ref_giver = $this->get_highest_referral_chapter_forum('',$forum_id,$start_date,$end_date);
      $circle_highest_ref_receiver = $this->get_highest_referral_receiver_chapter_forum('',$forum_id,$start_date,$end_date);

    }

    if(empty($chapter_id) && empty($forum_id)){
      $chapter_highest_giver = $this->get_highest_given_chapter_forum('','',$start_date,$end_date);
      $chapter_highest_receiver = $this->get_highest_receiver_chapter_forum('','',$start_date,$end_date);
      $chpter_highest_friend_ref = $this->get_highest_given_chapter_forum('','',$start_date,$end_date,1);
      $chapter_highest_ref_giver = $this->get_highest_referral_chapter_forum('','',$start_date,$end_date);
      $chapter_highest_ref_receiver = $this->get_highest_referral_receiver_chapter_forum('','',$start_date,$end_date);

      $circle_highest_giver = $this->get_highest_given_chapter_forum('','',$start_date,$end_date);
      $circle_highest_receiver = $this->get_highest_receiver_chapter_forum('','',$start_date,$end_date);
      $circle_highest_friend_ref = $this->get_highest_given_chapter_forum('','',$start_date,$end_date,1);
      $circle_highest_ref_giver = $this->get_highest_referral_chapter_forum('','',$start_date,$end_date);
      $circle_highest_ref_receiver = $this->get_highest_referral_receiver_chapter_forum('','',$start_date,$end_date);
    }

    $eyetoeye = $this->get_eyetoeye($start_date,$end_date);
    $my_business_given = $this->get_admin_business($start_date,$end_date);
    $my_business_received = $this->get_my_business_received($start_date,$end_date);

    $inside_chapter_lbl = $this->lang->line("inside_chapter_label");
    $outside_chapter_lbl = $this->lang->line("outside_chapter_label");
    $chapter_highest_giver_lbl = $this->lang->line("chapter_highest_giver");
    $chapter_highest_business_receiver_lbl = $this->lang->line("chapter_highest_business_receiver");
    $chapter_highest_ref_giver_lbl = $this->lang->line("chapter_highest_ref_giver");
    $chapter_highest_ref_receiver_lbl = $this->lang->line("chapter_highest_ref_receiver");

    $inside_forum_lbl = $this->lang->line("inside_forum_label");
    $outside_forum_lbl = $this->lang->line("outside_forum_label");
    $circle_highest_giver_lbl = $this->lang->line("circle_highest_giver");
    $circle_highest_business_receiver_lbl = $this->lang->line("circle_highest_business_receiver");
    $circle_highest_ref_giver_lbl = $this->lang->line("circle_highest_ref_giver");
    $circle_highest_ref_receiver_lbl = $this->lang->line("circle_highest_ref_receiver");

    $user_eyetoeye = $this->lang->line("user_eyetoeye_label");
    $my_business_giv_lbl = $this->lang->line("my_business_give_label");
    $my_business_rec_lbl = $this->lang->line("my_business_received_label");

    $res = array(
      array("title"=>$inside_chapter_lbl,"value"=>$this->getcurrency($inside_chapter),'user'=>''),
      array("title"=>$outside_chapter_lbl,"value"=>$this->getcurrency($outside_chapter),'user'=>''),
      
      array("title"=>$chapter_highest_giver_lbl,"value"=>$this->getcurrency($chapter_highest_giver["total_payment"]),'user'=>$chapter_highest_giver["user_name"]),
      array("title"=>$chapter_highest_business_receiver_lbl,"value"=>$this->getcurrency($chapter_highest_receiver["total_payment"]),'user'=>$chapter_highest_receiver["user_name"]),
      array("title"=>$chapter_highest_ref_giver_lbl,"value"=>$this->getcurrency($chapter_highest_ref_giver["total_payment"]),'user'=>$chapter_highest_ref_giver["user_name"]),
       array("title"=>$chapter_highest_ref_receiver_lbl,"value"=>$this->getcurrency($chapter_highest_ref_receiver["total_payment"]),'user'=>$chapter_highest_ref_receiver["user_name"]),
      
      array("title"=>$circle_highest_giver_lbl,"value"=>$this->getcurrency($circle_highest_giver["total_payment"]),'user'=>$circle_highest_giver["user_name"]),
      array("title"=>$circle_highest_business_receiver_lbl,"value"=>$this->getcurrency($circle_highest_receiver["total_payment"]),'user'=>$circle_highest_receiver["user_name"]),
      array("title"=>$circle_highest_ref_giver_lbl,"value"=>$this->getcurrency($circle_highest_ref_giver["total_payment"]),'user'=>$circle_highest_ref_giver["user_name"]),
       array("title"=>$circle_highest_ref_receiver_lbl,"value"=>$this->getcurrency($circle_highest_ref_receiver["total_payment"]),'user'=>$circle_highest_ref_receiver["user_name"]),

      array("title"=>$inside_forum_lbl,"value"=>$this->getcurrency($inside_forum),'user'=>''),
      array("title"=>$outside_forum_lbl,"value"=>$this->getcurrency($outside_forum),'user'=>''),
      
      array("title"=>$user_eyetoeye,"value"=>$eyetoeye,'user'=>''),
      array("title"=>$my_business_giv_lbl,"value"=>$this->getcurrency($my_business_given),'user'=>''),
      array("title"=>$my_business_rec_lbl,"value"=>$this->getcurrency($my_business_received),'user'=>''),
    );

    /*
    $res = array(
      "inside_chapter_business"  =>  array("title"=>$inside_chapter,"value"=>$inside_chapter),
      "outside_chapter_business"  =>  $outside_chapter,
      "chapter_highest_giver" =>  $chapter_highest_giver,
      "chapter_highest_referral_business" =>  $chpter_highest_friend_ref,
      "chapter_highest_referral"  =>  $chapter_referral_given,
      "inside_forum_business" =>  $inside_forum,
      "outside_forum_business"  =>  $outside_forum,
      "forum_highest_giver" =>  $forum_highest_giver,
      "forum_highest_referral_business" =>  $forum_highest_friend_ref,
      "forum_highest_referral"  =>  $forum_high_reff,
      "user_eyetoeye" =>  $eyetoeye,
      "my_business_given" =>  $my_business_given,
      "my_business_received"  =>  $my_business_received
    );
    */

    $status_code = 200;
    $response = array(
      "success" =>  true,
      "status"  =>  $status_code,
      "message" =>  $this->lang->line('common_success'),
      "data"  =>  $res
    );

    $this->response($response,$status_code);
  }

  private function getcurrency($amount){
    return "Ã¢â€šÂ¹ ".$amount;
  }

  /*
  Description : Get inside chapter business
  Author name : Samkit Kanadia
  Input Parameter : chapter id
  Date : 07-03-2020
  */
  private function get_inside_chapter_forum($chapter_id='0',$forum_id='0',$start_date,$end_date){

    $join_table = array(
      "user_chapter_forum_transaction as ucft"  =>  "ucft.user_id = bpt.from_user_id",
      "user_chapter_forum_transaction as ucftt"  =>  "ucftt.user_id = bpt.to_user_id",
      "business_business_transaction as bbt"  => "bpt.id = bbt.business_payment_id", 
    );

    $fields = array("bpt.amount as total_business");
    $condition = '';
    if(!empty($chapter_id)){
        $condition = "bbt.is_approved = 2 and ucftt.chapter_id = ".$chapter_id." and bpt.business_type = 1 and ucft.chapter_id = ".$chapter_id;
    }
    else if(!empty($forum_id)){
        $condition = "bbt.is_approved = 2 and ucftt.forum_id = ".$forum_id." and bpt.business_type = 1 and ucft.forum_id = ".$forum_id." and business_type = 1";
    }

    $condition = $this->common_condition($condition,$start_date,$end_date);

    $inside_chapter_business = $this->Common_function_model->getmultiple_tables_records("business_payment_transaction as bpt",$fields,$join_table,"left","",$condition,"","","","","","bpt.id");

    $inside_chapter_business = array_column($inside_chapter_business,"total_business");
    $inside_chapter = array_sum($inside_chapter_business);
    return $inside_chapter;
  }

  /*
  Description : Get outside chapter business
  Author name : Samkit Kanadia
  Input Parameter : chapter id
  Date : 07-03-2020
  */
  private function get_outside_chapter_forum($chapter_id='0',$forum_id='0',$start_date,$end_date){
    $join_table = array(
      "user_chapter_forum_transaction as ucft"  =>  "ucft.user_id = bpt.from_user_id",
      "user_chapter_forum_transaction as ucftt"  =>  "ucftt.user_id = bpt.to_user_id",
      "business_business_transaction as bbt"  => "bpt.id = bbt.business_payment_id", 
    );

    $fields = array("bpt.amount as total_business");
    $condition = '';
    if(!empty($chapter_id)){
        $condition = "bbt.is_approved = 2 and ucft.chapter_id != ucftt.chapter_id and bpt.business_type = 1 and ucft.chapter_id = ".$chapter_id;
    }
    else if(!empty($forum_id)){
        $condition = "bbt.is_approved = 2 and ucft.forum_id != ucftt.forum_id and bpt.business_type = 1 and ucft.forum_id = ".$forum_id;
    }

    $condition = $this->common_condition($condition,$start_date,$end_date);
    $inside_chapter_business = $this->Common_function_model->getmultiple_tables_records("business_payment_transaction as bpt",$fields,$join_table,"left","",$condition,"","","","","","bpt.id");
    $inside_chapter_business = array_column($inside_chapter_business,"total_business");
    $outside_chapter = array_sum($inside_chapter_business);
    return $outside_chapter;
  }

  /*
  Description : Get highest chapter business giver
  Author name : Samkit Kanadia
  Input Parameter : chapter id
  Date : 07-03-2020
  */
  private function get_highest_given_chapter_forum($chapter_id='0',$forum_id='',$start_date,$end_date,$is_friend=''){

      $condition = '';
      if(!empty($chapter_id)){
          $condition = "bbt.is_approved = 2 and ucft.chapter_id = ".$chapter_id." and bpt.business_type = 1 and lm.status = 1";
      }
      else if(!empty($forum_id)){
          $condition = "bbt.is_approved = 2 and ucft.forum_id = ".$forum_id." and bpt.business_type = 1 and lm.status = 1";
      }
      $join_table = array(
        "user_chapter_forum_transaction as ucft"  =>  "ucft.user_id = bpt.from_user_id",
        "login_master as lm" => "lm.id = ucft.user_id"
      );

      if(!empty($is_friend)){
        $join_table["business_business_transaction as bbt"] = "bbt.business_payment_id = bpt.id";
        if(!empty($condition)){
          $condition .= " and bbt.is_approved = 2 and bbt.contact_type = 2 and lm.status = 1";
        }
        else{
          $condition = "bbt.is_approved = 2 and bbt.contact_type = 2 and lm.status = 1";
        }
      }
      else
      {
         $join_table["business_business_transaction as bbt"] = "bbt.business_payment_id = bpt.id";
        if(!empty($condition)){
          $condition .= " and bbt.is_approved = 2 and bpt.business_type = 1 and lm.status = 1";
        }
        else{
          $condition = "bbt.is_approved = 2 and bpt.business_type = 1 and lm.status = 1";
        }
      }
      $condition = $this->common_condition($condition,$start_date,$end_date);
      $fields = array("sum(bpt.amount) as total_payment","concat_ws(' ',lm.first_name,lm.last_name) as user_name","lm.id as user_id");
      $highest_giver = $this->Common_function_model->getmultiple_tables_records("business_payment_transaction as bpt",$fields,$join_table,"left","",$condition,"","1","","total_payment","desc","bpt.from_user_id");
     
      if(!empty($highest_giver)){
          return $highest_giver[0];
      }
      else{
        return array(
          'total_payment' =>  0,
          'user_name' =>  '',
          'user_id' =>  ''
        );
      }
  }
  private function get_highest_receiver_chapter_forum($chapter_id='0',$forum_id='',$start_date,$end_date,$is_friend=''){

      $condition = '';
      if(!empty($chapter_id)){
          $condition = "bbt.is_approved = 2 and ucft.chapter_id = ".$chapter_id." and bpt.business_type = 1 and lm.status = 1";
      }
      else if(!empty($forum_id)){
          $condition = "bbt.is_approved = 2 and ucft.forum_id = ".$forum_id." and bpt.business_type = 1 and lm.status = 1";
      }
      $join_table = array(
        "user_chapter_forum_transaction as ucft"  =>  "ucft.user_id = bpt.to_user_id",
        "login_master as lm" => "lm.id = ucft.user_id"
      );

      if(!empty($is_friend)){
        $join_table["business_business_transaction as bbt"] = "bbt.business_payment_id = bpt.id";
        if(!empty($condition)){
          $condition .= " and bbt.is_approved = 2 and bbt.contact_type = 2 and lm.status = 1";
        }
        else{
          $condition = "bbt.is_approved = 2 and bbt.contact_type = 2 and lm.status = 1";
        }
      }
      else
      {
         $join_table["business_business_transaction as bbt"] = "bbt.business_payment_id = bpt.id";
        if(!empty($condition)){
          $condition .= " and bbt.is_approved = 2 and bpt.business_type = 1 and lm.status = 1";
        }
        else{
          $condition = "bbt.is_approved = 2 and bpt.business_type = 1 and lm.status = 1";
        }
      }
      $condition = $this->common_condition($condition,$start_date,$end_date);
      $fields = array("sum(bpt.amount) as total_payment","concat_ws(' ',lm.first_name,lm.last_name) as user_name","lm.id as user_id");
      $highest_giver = $this->Common_function_model->getmultiple_tables_records("business_payment_transaction as bpt",$fields,$join_table,"left","",$condition,"","1","","total_payment","desc","bpt.to_user_id");
     
      if(!empty($highest_giver)){
          return $highest_giver[0];
      }
      else{
        return array(
          'total_payment' =>  0,
          'user_name' =>  '',
          'user_id' =>  ''
        );
      }
  }
  /*
  Description : Get highest chapter referral
  Author name : Samkit Kanadia
  Input Parameter : chapter id
  Date : 07-03-2020
  */
  private function get_highest_referral_chapter_forum($chapter_id='0',$forum_id='',$start_date,$end_date,$is_friend=''){

      $condition = '';
      if(!empty($chapter_id)){
          $condition = "ucft.chapter_id = ".$chapter_id." and bpt.business_type = 2 and lm.status = 1";
      }
      else if(!empty($forum_id)){
          $condition = "ucft.forum_id = ".$forum_id." and bpt.business_type = 2 and lm.status = 1";
      }
      $join_table = array(
        "user_chapter_forum_transaction as ucft"  =>  "ucft.user_id = bpt.from_user_id",
        "login_master as lm" => "lm.id = ucft.user_id"
      );

      $join_table["business_refferal_transaction as bbt"] = "bbt.business_payment_id = bpt.id";
        if(!empty($condition)){
          $condition .= " and bbt.is_approved = 2  and bpt.business_type = 2 and lm.status = 1";
        }
        else{
          $condition = "bbt.is_approved = 2  and bpt.business_type = 2 and lm.status = 1";
        }
      $condition = $this->common_condition($condition,$start_date,$end_date);
      $fields = array("sum(bpt.amount) as total_payment","concat_ws(' ',lm.first_name,lm.last_name) as user_name","lm.id as user_id");
      $highest_giver = $this->Common_function_model->getmultiple_tables_records("business_payment_transaction as bpt",$fields,$join_table,"left","",$condition,"","1","","total_payment","desc","bpt.from_user_id");
      //echo $this->db->last_query();exit;
      if(!empty($highest_giver)){
          return $highest_giver[0];
      }
      else{
        return array(
          'total_payment' =>  0,
          'user_name' =>  '',
          'user_id' =>  ''
        );
      }
  }
  private function get_highest_referral_receiver_chapter_forum($chapter_id='0',$forum_id='',$start_date,$end_date,$is_friend=''){

      $condition = '';
      if(!empty($chapter_id)){
          $condition = "ucft.chapter_id = ".$chapter_id." and bpt.business_type = 2 and lm.status = 1";
      }
      else if(!empty($forum_id)){
          $condition = "ucft.forum_id = ".$forum_id." and bpt.business_type = 2 and lm.status = 1";
      }
      $join_table = array(
        "user_chapter_forum_transaction as ucft"  =>  "ucft.user_id = bpt.to_user_id",
        "login_master as lm" => "lm.id = ucft.user_id"
      );

      $join_table["business_refferal_transaction as bbt"] = "bbt.business_payment_id = bpt.id";
        if(!empty($condition)){
          $condition .= " and bbt.is_approved = 2 and bpt.business_type = 2 and lm.status = 1";
        }
        else{
          $condition = "bbt.is_approved = 2 and bpt.business_type = 2 and lm.status = 1";
        }
      $condition = $this->common_condition($condition,$start_date,$end_date);
      $fields = array("sum(bpt.amount) as total_payment","concat_ws(' ',lm.first_name,lm.last_name) as user_name","lm.id as user_id");
      $highest_giver = $this->Common_function_model->getmultiple_tables_records("business_payment_transaction as bpt",$fields,$join_table,"left","",$condition,"","1","","total_payment","desc","bpt.to_user_id");
      if(!empty($highest_giver)){
          return $highest_giver[0];
      }
      else{
        return array(
          'total_payment' =>  0,
          'user_name' =>  '',
          'user_id' =>  ''
        );
      }
  }
  private function get_highest_referral_chapter_forum1($chapter_id='0',$forum_id='0',$start_date,$end_date){

      $fields = array("count(bpt.id) as total_referral","concat_ws(' ',lm.first_name,lm.last_name) as user_name","lm.id as user_id");
      $join_table = array(
        "user_chapter_forum_transaction as ucft"  =>  "ucft.user_id = bpt.from_user_id",
        "login_master as lm"  =>  "lm.id = bpt.from_user_id",
        "business_refferal_transaction as bbt"  => "bpt.id = bbt.business_payment_id", 
      );
      $condition = '';
      if(!empty($chapter_id)){
          $condition = "bbt.is_approved = 2 and bpt.business_type = 2 and ucft.chapter_id = ".$chapter_id;
      }
      else if(!empty($forum_id)){
          $condition = "bbt.is_approved = 2 and bpt.business_type = 2 and ucft.forum_id = ".$forum_id;
      }
      $condition = $this->common_condition($condition,$start_date,$end_date);
      $highest_referral = $this->Common_function_model->getmultiple_tables_records("business_payment_transaction as bpt",$fields,$join_table,"left","",$condition,"","1","","total_referral","desc","bpt.from_user_id");

      if(!empty($highest_referral)){
          return $highest_referral[0];
      }
      else{
        return array(
          'total_referral' =>  0,
          'user_name' =>  '',
          'user_id' =>  ''
        );
      }
  }

  private function get_eyetoeye($start_date,$end_date){

    $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = brt.business_payment_id",
        );
    $fields = array("count(bpt.id) as total");
    $condition = "brt.is_approved = 2 and bpt.business_type = 3 and (bpt.from_user_id = '".$this->system_user_id."' or bpt.to_user_id = '".$this->system_user_id."')";
    $condition = $this->common_condition($condition,$start_date,$end_date);
     $get_eyetoeye = $this->Common_function_model->getmultiple_tables_records("business_eyetoeye_transaction as brt",array("count(brt.created_date) as total"),$join_tables,"left","",$condition);

    return $get_eyetoeye[0]["total"];

    /*$join_table = array();
    $fields = array("count(bpt.id) as total");
    $condition = "bpt.business_type = 3 and bpt.from_user_id = ".$this->system_user_id;
    $condition = $this->common_condition($condition,$start_date,$end_date);
    $get_eyetoeye = $this->Common_function_model->getmultiple_tables_records("business_payment_transaction as bpt",$fields,$join_table,"left","",$condition);

    return $get_eyetoeye[0]["total"];*/
  }

  private function get_admin_business($start_date,$end_date){

   /* $join_table = array();
    $fields = array("sum(bpt.amount) as total_business_given");
    $condition = "bpt.from_user_id = ".$this->system_user_id;
    $condition = $this->common_condition($condition,$start_date,$end_date);
    $admin_business = $this->Common_function_model->getmultiple_tables_records("business_payment_transaction as bpt",$fields,$join_table,"left","",$condition);*/
    // BusinessGiven
    $condition = "bbt.is_approved = 2 and bpt.from_user_id = ".$this->system_user_id;
    $condition = $this->common_condition($condition,$start_date,$end_date);
    $join_tables = array(
      "business_payment_transaction as bpt" =>  "bpt.id = bbt.business_payment_id",
    );
    $admin_business = $this->Common_function_model->getmultiple_tables_records("business_business_transaction as bbt",array("count(bbt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);
    $business_given = 0;
    if(!empty($admin_business) && !empty($admin_business[0]["business_amount"])){
       $business_received_amount = explode(',', $admin_business[0]['business_amount']);
       $business_given = array_sum($business_received_amount);
    }
    return $business_given;
  }

  private function get_my_business_received($start_date,$end_date){

    $join_table = array();
    $fields = array("sum(bpt.amount) as total_business_given");
    $condition = "bpt.to_user_id = ".$this->system_user_id;
    $condition = $this->common_condition($condition,$start_date,$end_date);
    $admin_business = $this->Common_function_model->getmultiple_tables_records("business_payment_transaction as bpt",$fields,$join_table,"left","",$condition);

    // BusinessReceived
    $condition = "bbt.is_approved = 2 and bpt.to_user_id = ".$this->system_user_id;
    $condition = $this->common_condition($condition,$start_date,$end_date);
    $join_tables = array(
      "business_payment_transaction as bpt" =>  "bpt.id = bbt.business_payment_id",
    );
    $business_received = $this->Common_function_model->getmultiple_tables_records("business_business_transaction as bbt",array("count(bbt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);

    $business_given = 0;
    if(!empty($business_received) && !empty($business_received[0]["business_amount"])){
      $business_given = $admin_business[0]["total_business_given"];
      $business_received_amount = explode(',', $business_received[0]['business_amount']);
      $business_given = array_sum($business_received_amount);
    }
    return $business_given;
  }

  private function common_condition($condition,$start_date,$end_date){
      if(!empty($condition)){
        if(!empty($start_date)){
            $condition .= " and date(bpt.created_date) >= '".$start_date."'";
        }
        if(!empty($end_date)){
            $condition .= " and date(bpt.created_date) <= '".$end_date."'";
        }
      }
      else{
        if(!empty($start_date)){
            $condition = " date(bpt.created_date) >= '".$start_date."'";
        }
        if(!empty($end_date) && !empty($condition)){
            $condition .= " and date(bpt.created_date) <= '".$end_date."'";
        }
        else if(!empty($end_date)){
            $condition = " date(bpt.created_date) <= '".$end_date."'";
        }
      }

      return $condition;
  }
}

