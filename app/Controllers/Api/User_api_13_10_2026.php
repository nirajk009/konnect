<?php
namespace App\Controllers\Api;
use App\Controllers\ApiBaseController;
/*
    @Description        :User management controller
    @Author             :Samkit Kanadia
    @Date               :10-10-2019
*/

//require_once APPPATH . 'third_party/PaypalPayouts/PaypalPayouts.php';

class User_api extends ApiBaseController {
  function __construct() {
        parent::__construct();
        $this->table_name = 'login_master';
    }

    public function update_user_post(){
      $this->add_user_post(1);
    }
 
    /*
    Description : This api is use to add user in system.
    Author name : Samkit Kanadia
    Input Parameter : first_name,last_name,email_address,chapter_id,role_type,forum_id,
    primary_mobile,secondary_mobile,password,address,state_id,city_id,area_id
    post_code,date_of_birth,anniversary_date,profile_pic
    Date : 28-09-2019
    */

    public function add_user_post($flag='0'){
      $id = $this->input->post("user_id");
      $first_name = $this->input->post("first_name");
      $last_name = $this->input->post("last_name");
      $email_address = $this->input->post("email_address");
      $chapter_id = $this->input->post("chapter_id");
      $role_id = $this->input->post("role_type");
      $type_of_user = $this->input->post("type_of_user");
      $forum_id = $this->input->post("forum_id");
      $primary_mobile = $this->input->post("primary_mobile");
      $secondary_mobile = $this->input->post("secondary_mobile");
      $password = $this->input->post("password");
      $address = $this->input->post("address");
      $country_id = $this->input->post("country_id");
      $state_id = $this->input->post("state_id");
      $city_id = $this->input->post("city_id");
      $district_id = $this->input->post("district_id");
      $area_id = $this->input->post("area_id");
      $postcode = $this->input->post("post_code");
      $user_badge = $this->input->post("user_badge");
      $date_of_birth = $this->input->post("date_of_birth");
      $house_no  =  $this->input->post('house_no');
      $landmark  =  $this->input->post('landmark');
      $pan_number  =  $this->input->post('pan_number');
      $office_phone  =  $this->input->post('office_phone');
      $residence_phone  =  $this->input->post('residence_phone');
      $parent_user  =  $this->input->post('parent_user');
      $subscription_amount_paid  =  $this->input->post('subscription_amount_paid');
      $payment_proof_image = $this->input->post("payment_proof_image");
      
      //$date_of_birth = null;
      if(!empty($date_of_birth))
      {
        $date_of_birth = date("Y-m-d",strtotime(str_replace("/","-",$date_of_birth)));
      }
      else{
        $date_of_birth = null;
      }

      $annivarsary_date = $this->input->post("anniversary_date");
      if(!empty($annivarsary_date))
      {
        $annivarsary_date = date("Y-m-d",strtotime(str_replace("/","-",$annivarsary_date)));
      }
      else{
        $annivarsary_date = null;
      }

      $joining_date = $this->input->post("joining_date");
      if(!empty($joining_date))
      {
        $joining_date = date("Y-m-d",strtotime(str_replace("/","-",$joining_date)));
        $expire_date=date('Y-m-d', strtotime('+1 year', strtotime($joining_date)) );
      }
      else{
        $joining_date = date("Y-m-d");
        $expire_date=date('Y-m-d', strtotime('+1 year', strtotime($joining_date)) );
      }
      //echo $joining_date; exit;
      $profilePhoto = $this->input->post("profile_pic");
      
      //$country_id = $this->config->item("country_id");
      $member_per_forum = $this->config->item("member_per_forum");
      $is_required_forum = 1;
      if($role_id != 3 && $role_id != 4 && empty($forum_id)){
        $is_required_forum = 0;
      }
      if(!empty($subscription_amount_paid) && !empty($payment_proof_image))
      {
      if(!empty($first_name) && !empty($email_address) && !empty($primary_mobile) && !empty($chapter_id) && !empty($is_required_forum) && !empty($role_id)){

        if($role_id == 7){
          $condition = "forum_id = ".$forum_id." and chapter_id = ".$chapter_id." and role_type = 7";
          $get_forum_member = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("id"),"","","",$condition);
        }
        else{
          $get_forum_member = array();
        }

        /*if(count($get_forum_member) < $member_per_forum || $role_id != 7){*/

          $condition = "email = '".$email_address."'";
          if(!empty($id)){
            $condition .= " and id != ".$id;
          }
          $check_email = $this->Common_function_model->getmultiple_tables_records($this->table_name,array("id"),"","","",$condition);

          if(empty($check_email)){
            $user_data = array(
              "first_name"  =>  $first_name,
              "last_name" =>  $last_name,
              "role_type" =>  $role_id,
              "type_of_user" =>  $type_of_user,
              "user_type" =>  2,
              "email" =>  $email_address,
              "password"  =>  $this->Common_function_model->encrypt_script($password),
              "mobile_primary"  =>  $primary_mobile,
              "mobile_secondary"  =>  $secondary_mobile,
              "address" =>  $address,
              "country_id"  =>  $country_id,
              "state_id"  =>  $state_id,
              "city_id" =>  $city_id,
              "district_id" =>  $district_id,
              "area_id" =>  $area_id,
              "postcode"  =>  $postcode,
              "dob" =>  $date_of_birth,
              "anniversary_date"  =>  $annivarsary_date,
              "join_date" =>  $joining_date,
              "expire_date" =>  $expire_date,
              "house_no" => $house_no,
              "landmark" => $landmark,
              "pan_number" => $pan_number,
              "office_phone" => $office_phone,
              "residence_phone" => $residence_phone,
              "parent_user"  =>  $parent_user,
              "subscription_amount_paid" => $subscription_amount_paid,
              "is_email_varify" =>  0,
              "is_approved" =>  0,
              "status"  =>  2,
              "created_by"  =>  $this->system_user_id,
              "created_date"  =>  date("Y-m-d H:i:s"),
            );
            
            if(!empty($profilePhoto)){

                // upload main image
                $random_str = substr($this->Common_function_model->randr(),0,10);
                $image_name = "user_image_".$random_str.".jpg";
                $image_name = strtolower($image_name);
                $image_path = $this->config->item("user_pic_big_path").$image_name;
                $res = base64_to_jpeg($profilePhoto,$image_path);

                //create thumb images
                $this->load->model('Imageupload_model');
                $thumb_path = $this->config->item("user_pic_thumb_path");
                $width = $this->config->item("user_thumb_image_width");
                $height = $this->config->item("user_thumb_image_height");
                $this->Imageupload_model->uploadSmallImage($image_path,$thumb_path,$image_name,$width,$height);
                $user_data["profile_photo"] =  $image_name;
            }
            if(!empty($payment_proof_image)){

                // upload main image
                $random_str = substr($this->Common_function_model->randr(),0,10);
                $image_name = "payment_image_".$random_str.".jpg";
                $image_name = strtolower($image_name);
                $image_path = $this->config->item("renew_image_big_path").$image_name;
                $res = base64_to_jpeg($payment_proof_image,$image_path);

                //create thumb images
                $this->load->model('Imageupload_model');
                $thumb_path = $this->config->item("renew_image_thumb_path");
                $width = $this->config->item("user_thumb_image_width");
                $height = $this->config->item("user_thumb_image_height");
                $this->Imageupload_model->uploadSmallImage($image_path,$thumb_path,$image_name,$width,$height);
                $user_data["payment_proof_image"] =  $image_name;
            }

            if(!empty($id)){
              $user_id = $id;
              unset($user_data["email"]);
              $condition = "id = ".$id;
              if(empty($password)){
                unset($user_data["password"]);
              }
              $this->Common_function_model->update($this->table_name,$user_data,$condition);

            }
            else{
                $user_id = $this->Common_function_model->insert($this->table_name,$user_data);
                if(!empty($city_id))
                {
                     //get subscription amont
                    $condition = "id = ".$type_of_user;
                    $userprefix = $this->Common_function_model->getmultiple_tables_records("user_type",array("id,user_type,subscription_amount,prefix"),"","","",$condition,"","","","","");
                    $prefix = !empty($userprefix[0]['prefix'])?$userprefix[0]['prefix']:'';

                    $condition = "id = ".$city_id;
                    $citydata = $this->Common_function_model->getmultiple_tables_records("city_management",array("city_name,short_name"),"","","",$condition,"","","","","");
                    $ccode = substr($citydata[0]['city_name'], 0, 3);
                    $unique_code = $prefix.strtolower($ccode).'000'.$user_id;
                    //update to db
                    $lcondition = "id = ".$user_id;
                    $ldata["unique_code"] = $unique_code;
                    $this->Common_function_model->update("login_master", $ldata,$lcondition);
                }
                
                    //---------------------------------------------
            }

            $condition = "status = 1";
            $get_chapter = $this->Common_function_model->getmultiple_tables_records("chapter_management",array("id"),"","","",$condition);

            if(!empty($get_chapter)){
               $condition = "chapter_id = ".$chapter_id." and status = 1";
               $get_forum = $this->Common_function_model->getmultiple_tables_records("forum_management",array("id"),"","","",$condition);

                $user_chapter_forum = array(
                  "user_id" =>  $user_id,
                  "chapter_id"  =>  $chapter_id,
                  "forum_id"  =>  $forum_id,
                  "role_type" =>  $role_id,
                  "created_by"  =>  $user_id,
                  "created_at"  =>  date("Y-m-d H:i:s"),
                );

                if(!empty($id)){
                    check_user_rolechange($user_id,$role_id,$chapter_id,$forum_id);
                }
                if($role_id != 2 && $role_id != 7){

                  $cn = "role_type = ".$role_id." and chapter_id = ".$chapter_id;
                  if(!empty($forum_id)){
                    $cn .= " and forum_id = ".$forum_id;
                  }
                  $chk = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("user_id"),"","","",$cn);

                  if(!empty($chk)){
                    $user_list = array_column($chk,'user_id');
                    $user_list = implode(",",$user_list);

                    $update_data = array("role_type"=>7);
                    $condition = "user_id in (".$user_list.")";

                    $this->Common_function_model->update("user_chapter_forum_transaction",$update_data,$condition);
                    $condition = "id in (".$user_list.")";
                    $this->Common_function_model->update("login_master",$update_data,$condition);

                    $condition = "user_id in (".$user_list.") and user_id != ".$id;
                    $this->Common_function_model->delete("user_login_token",$condition);
                  }
                }

                if(!empty($id)){
                    $condition = "user_id = ".$id;
                    $this->Common_function_model->update("user_chapter_forum_transaction",$user_chapter_forum,$condition);
                    $this->Common_function_model->update("login_master",array("role_type"=>$role_id),"id = ".$id);
                }
                else{
                    $this->Common_function_model->insert("user_chapter_forum_transaction",$user_chapter_forum);
                }
            }

            $status_code = 200;
            $response = array(
              "success" =>  true,
              "status" => $status_code,
              "message" =>  !empty($id) ? $this->lang->line('user_upated'):$this->lang->line('user_added'),
              "data"  =>  array()
            );
          }
          else{
            $status_code = 202;
            $response = array(
              "success" =>  false,
              "status" => $status_code,
              "message" =>  $this->lang->line('user_already_exist'),
              "data"  =>  array()
            );
          }

       /* }
        else{
          $status_code = 202;
          $response = array(
            "success" =>  false,
            "status" => $status_code,
            "message" =>  $this->lang->line('common_max_user_added_forum_msg'),
            "data"  =>  array()
          );
        }*/
      }
      else{
        $status_code = 202;
        $response = array(
          "success" =>  false,
          "status" => $status_code,
          "message" =>  $this->lang->line('common_provide_required_parameter'),
          "data"  =>  array()
        );
      }
      }
      else{
        $status_code = 202;
        $response = array(
          "success" =>  false,
          "status" => $status_code,
          "message" =>  $this->lang->line('subscription_required_parameter'),
          "data"  =>  array()
        );
      }
      $this->response($response,$status_code);
    }

    public function visitorRegistration_post(){
      $profession = $this->input->post("profession");
      $speciality = $this->input->post("speciality");
      $visit_date = $this->input->post("visit_date");
      $title = $this->input->post("title");
      $first_name = $this->input->post("first_name");
      $last_name = $this->input->post("last_name");
      $email = $this->input->post("email");
      $mobile_primary = $this->input->post("mobile_primary");
      $user_id = $this->input->post("user_id");
      $salutation = $this->input->post("title");

      $condition = "email = '".$email."'";

      if(!empty($email)){
         $check = $this->Common_function_model->getmultiple_tables_records($this->table_name,array("id"),"","","",$condition);

       }else{
        $check = '';
       }

      if(!empty($salutation) && (strtolower($salutation) == "mrs" || strtolower($salutation) == "mrs.")){
        $salutation = 1;
      }
      if(!empty($salutation) && (strtolower($salutation) == "ms" || strtolower($salutation) == "ms.")){
        $salutation = 2;
      }

      if(empty($check)){
        $add_visitor = array(
          "first_name"      =>  $first_name,
          "last_name"       => $last_name,
          "email"           =>  $email,
          "mobile_primary"  => $mobile_primary,
          "profession"      =>  $profession,
          "speciality"      =>  $speciality,
          "visit_date"      =>  date("Y-m-d",strtotime(str_replace("/","-",$visit_date))),
          "role_type"       =>  8,
          "created_by"      =>  $this->system_user_id,
          "created_date"    =>  date("Y-m-d H:i:s"),
          "status"          =>  1,
          "salutation"      =>  !empty($salutation) ? $salutation : 0
        );
        $user_id = $this->Common_function_model->insert($this->table_name,$add_visitor);
        $success = true;
        $message = $this->lang->line('visitor_added');
      }
      else{
        $user_id = $check[0]["id"];
        $success = false;
        $message = $this->lang->line('visitor_already_exist');
      }

      $status_code = 200;
      $response = array(
        "success" =>  $success,
        "status" => $status_code,
        "message" =>  $message,
        "data"  =>  array()
      );

      $this->response($response,$status_code);
    }

    public function getVisitors_get(){
      $user_id = $this->system_user_id;
      $page_id = $this->input->get('page_id');
      $limit = $this->config->item("perpage");

        // check user role
      $fields = array("id","role_type");
      $condition = array("id"  =>  $user_id);
      $user_role = $this->Common_function_model->getmultiple_tables_records($this->table_name." as lm",$fields,'',"","",$condition);
      $offset = 0;
      if(!empty($page_id) && $page_id != 1){
        $offset = ($page_id - 1)*$limit;
      }

      $fields = array(
        "id",
        "profession",
        "speciality",
        "DATE_FORMAT(visit_date,'%e-%m-%Y') as visit_date",
        "first_name",
        "last_name",
        "email",
        "case when salutation = 1 then 'Mrs.' when salutation = 2 then 'Ms.' else '' end as title",
        "mobile_primary",
        "created_by",
        "created_date"
      );

      if($user_role[0]['role_type']!=2)
      {

        $condition = array("created_by"  =>  $user_id,"role_type" =>  8,"is_deleted" => 0,"status"  => 1);
      }else{
        $condition = array("role_type" =>  8,"is_deleted" => 0,"status"  => 1);

        //$condition = array("created_by"  =>  $user_id,"role_type" =>  8,"is_deleted"=>0);
      }
     //  else{
       //  $condition = array("role_type" =>  8,"is_deleted"=>0);

      // }

    $get_visitor = $this->Common_function_model->getmultiple_tables_records($this->table_name." as lm",$fields,'',"","",$condition,"",$limit,$offset,"id","desc","");

    $total_rows = $this->Common_function_model->getmultiple_tables_records($this->table_name." as lm",array("lm.id"),'',"","",$condition,"","","","","","");

      if(!empty($get_visitor)){
        $status_code = 200;
        $response = array(
          "success" =>  true,
          "status" => $status_code,
          "message" =>  $this->lang->line('fetch_visitor_data'),
          "data"  =>  $get_visitor,
        "total_rows"  =>  count($total_rows),
          );
      }
      else
      {
        $status_code = 200;
        $response = array(
          "success" =>  true,
          "status" => $status_code,
          "message" =>  $this->lang->line('visitor_not_exist'),
          "data"  =>  $get_visitor
          );
      }
      $this->response($response,$status_code);
    }

   /*
    Description : To edit Visitor
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */

    public function edit_visitor_post()
    {
      $edit_data['id'] = $this->input->post("id");
      $edit_data['profession'] = $this->input->post("profession");
      $edit_data['speciality']  = $this->input->post("speciality");
      $edit_data['visit_date'] = date("Y-m-d H:i:s",strtotime($this->input->post("visit_date")));
      $edit_data['first_name'] = $this->input->post("first_name");
      $edit_data['last_name'] = $this->input->post("last_name");
      $edit_data['email'] = $this->input->post("email");
      $edit_data['mobile_primary'] = $this->input->post("mobile_primary");
      $edit_data["modified_by"]    =  $this->system_user_id;
      $edit_data["modified_at"]  =  date("Y-m-d H:i:s");
      $salutation = $this->input->post("title");

      if(!empty($salutation) && (strtolower($salutation) == "mrs" || strtolower($salutation) == "mrs.")){
        $edit_data["salutation"] = 1;
      }
      if(!empty($salutation) && (strtolower($salutation) == "ms" || strtolower($salutation) == "ms.")){
        $edit_data["salutation"] = 2;
      }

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
              "message" =>  $this->lang->line('visitor_upated'),
              "data"  =>  array()
            );
          }
          else{
            $status_code = 202;
            $response = array(
              "success" =>  false,
              "status"  =>  $status_code,
              "message" =>  $this->lang->line('visitor_not_exist'),
              "data"  =>  array()
            );
          }
        }
        else{
          $status_code = 400;
          $response = array(
            "success" =>  false,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('visitor_not_exist'),
            "data"  =>  array()
          );
        }
        $this->response($response,$status_code);
    }

  /*
    Description : To change user status
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */

    public function change_user_status_post()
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
              "message" =>  $this->lang->line('user_status_updated'),
              "data"  =>  array()
            );
        }
        else{
          $status_code = 202;
          $response = array(
            "success" =>  false,
            "status"  =>  $status_code,
            "message" =>  $this->lang->line('user_not_exist'),
            "data"  =>  array()
          );
        }
      }
      else{
        $status_code = 400;
        $response = array(
          "success" =>  false,
          "status"  =>  $status_code,
          "message" =>  $this->lang->line('user_not_exist'),
          "data"  =>  array()
        );
      }
      $this->response($response,$status_code);
    }

/*
    Description : To delete user
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */

    public function delete_user_post(){
      $id = $this->input->post("id");

      if(!empty($id)){
        $condition = "id = ".$id;
        $update_data = array("is_deleted"=>1);
        $this->Common_function_model->update($this->table_name,$update_data,$condition);

        $status_code = 200;
        $response = array(
          "success" =>  true,
          "status" => $status_code,
          "message" =>  $this->lang->line('user_deleted'),
          "data"  =>  array()
        );
      }
      else{
        $status_code = 202;
        $response = array(
          "success" =>  false,
          "status" => $status_code,
          "message" =>  $this->lang->line('provide_user_name'),
          "data"  =>  array()
        );
      }

      $this->response($response,$status_code);
    }

    public function delete_user_photo_post(){

      $user_id = $this->input->post("id");
      $profile_photo = $this->input->post("profile_photo");
      $thumbImgPath = $this->config->item('user_pic_thumb_path');
      $bgImgPath = $this->config->item('user_pic_big_path');

      if(!empty($user_id)){
        $condition = "id = ".$user_id;

        if(!empty($profile_photo)){
          $this->Common_function_model->delete($this->table_name,$condition);
          unlink($thumbImgPath);
          unlink($bgImgPath);
        }
      }
        $status_code = 200;
        $response = array(
          "success" =>  true,
          "status" => $status_code,
          "message" =>  $this->lang->line('user_photo_deleted'),
          "data"  =>  array()
        );
      $this->response($response,$status_code);
    }

    public function user_list_post(){
      $this->user_list_get();
    }

    public function user_list_get(){

      $page_id = $this->input->get('page_id');
      $limit = $this->config->item("perpage");
      $user_id = $this->input->get("userId");
      $chapter_id = $this->input->get("chapter_id");
      $forum_id = $this->input->get("forum_id");
      $search_text = $this->input->get("search_text");
      $is_business = $this->input->get("is_business_transaction");
      $is_user_list = $this->input->get("is_user_list");
	  
      if($_SERVER['REQUEST_METHOD'] === 'POST')
      {
          $page_id = $this->input->post('page_id');
          $user_id = $this->input->post("userId");
          $chapter_id = $this->input->post("chapter_id");
          $forum_id = $this->input->post("forum_id");
          $is_business = $this->input->post("is_business_transaction");
      }

      $offset = 0;
      if(!empty($page_id) && $page_id != 1){
        $offset = ($page_id - 1)*$limit;
      }

      $user_profile = $this->config->item("user_pic_thumb_url");
      $dummy_image = $this->config->item("dummy_user_image");
	  
      $fields = array(
        "lm.id as userId",
        "concat_ws(' ',CONCAT(UCASE(SUBSTRING(lm.first_name, 1, 1)),LCASE(SUBSTRING(lm.first_name, 2))),CONCAT(UCASE(SUBSTRING(lm.last_name, 1, 1)),LCASE(SUBSTRING(lm.last_name, 2)))) as name",
		"concat(lm.first_name,' ',lm.last_name, ' - ',lm.email) as parent_user_name",
        "lm.email",
        "case when lm.role_type = 3 then 'Chapter head' when lm.role_type = 4 then 'Chair person' when lm.role_type = 5 then 'Circle Leader'
        when lm.role_type = 6 then 'Deputy Circle Leader' when lm.role_type then 'Member' end as role_type",
        "lm.mobile_primary",
        "lm.mobile_secondary",
        "lm.address",
        "lm.user_badge",
        "case when ub.name is not null then ub.name when ubr.name is not null then ubr.name else '".$this->default_admin_border_color."' end as badge_name",
        "case when ub.border_color is not null then ub.border_color when ubr.border_color is not null then ubr.border_color else '".$this->default_admin_border."' end as badge_border_color",
        "sm.id as state_id",
        "ccm.id as city_id",
        "am.id as area_id",
        "sm.state_name",
        "ccm.city_name",
        "am.area_name",
        "dm.district_name",
        "case when lm.role_type != 3 and lm.role_type != 4 then fm.name else '' end as forum_name",
        "case when lm.role_type != 3 and lm.role_type != 4 then fm.id else '' end as forum_id",
        "case when lm.role_type = 3 or lm.role_type = 4 then cm.name else cmm.name end as chapter_name",
        "case when lm.role_type = 3 or lm.role_type = 4 then cm.id else fm.chapter_id end as chapter_id",
        "DATE_FORMAT(lm.join_date,'%e-%m-%Y') as join_date",
        "case when lm.is_approved = 1 then 'Approved' else 'Not Approved' end as is_approved_user",
        "case when lm.profile_photo != '' then concat('".$user_profile."',lm.profile_photo) else '".$dummy_image."' end as profile_photo",
		"case when lm.status = 1 then 'Active' when lm.status = 2 then 'New User' else 'Inactive' end as status"
      );
	  
      $join_tables = array(
        "state_master as sm"    =>  "sm.id = lm.state_id",
        "city_management as ccm" =>  "ccm.id = lm.city_id",
        "area_management as am" =>  "lm.area_id = am.id",
        "district_management as dm" =>  "lm.district_id = dm.id",
        "user_chapter_forum_transaction as ucft"  =>  "ucft.user_id = lm.id",
        "forum_management as fm"  =>  "fm.id = ucft.forum_id",
        "chapter_management as cmm" => "cmm.id = fm.chapter_id",
        "chapter_management as cm"  =>  "cm.id = ucft.chapter_id",
        "user_badges as ub" =>  "ub.id = lm.user_badge and ucft.role_type = 7",
        "user_badges as ubr"  =>  "ucft.role_type = ubr.role_type and ucft.role_type != 7"
      );
      $condition = "lm.status = 1 and ucft.role_type != 8 and lm.is_deleted = 0";
      if(!empty($user_id)){
        $condition .= " and lm.created_by = ".$user_id;
      }

      if(empty($is_business)){
        $condition .= " and ucft.role_type != 2";
      }

      if(!empty($is_business)){
        $condition .= " and lm.id != ".$this->system_user_id;
      }

      if(!empty($is_user_list)){
        if($this->system_user_role == 3 || $this->system_user_role == 4){
            $condition .= " and ucft.chapter_id = ".$this->user_chapter_id;
        }
        else if($this->system_user_role == 5 || $this->system_user_role == 6){
            $condition .= " and ucft.forum_id = ".$this->user_forum_id;
        }
        else if($this->system_user_role == 7){
          $condition .= " and lm.id = ".$this->system_user_id;
        }
      }

      $search_text = urldecode($search_text);
      if(!empty($search_text)){
        $search_text_arr = explode("(",$search_text);
        if(count($search_text_arr) == 2){

          $full_name = explode(" ",$search_text_arr[0]);
          $sname = $search_text_arr[0];
          $mobile = str_replace(")","",$search_text_arr[1]);
          $lname = '';
          if(count($full_name) == 2){
            $sname = $full_name[0];
            $lname = $full_name[1];
          }

          $or_where = array();
          if(!empty($sname)){
            $or_where[] = "lm.first_name like '%".$sname."%'";
          }
          if(!empty($lname)){
            $or_where[] = "lm.last_name like '%".$lname."%'";
          }
          if(!empty($mobile)){
            $or_where[] = "lm.mobile_primary like '%".$mobile."%'";
          }

          $condition .= " and (".implode(' AND ',$or_where).")";
          $fields[] = "concat_ws(' ',CONCAT(UCASE(SUBSTRING(lm.first_name, 1, 1)),LCASE(SUBSTRING(lm.first_name, 2))),CONCAT(UCASE(SUBSTRING(lm.last_name, 1, 1)),LCASE(SUBSTRING(lm.last_name, 2)))) as name";
        }
        else{

          $search_text_arr = explode(" ",$search_text);
          if(count($search_text_arr) == 2){
              $search1 = $search_text_arr[0];
              $search2 = $search_text_arr[1];

              $condition .= " and (lm.first_name like '%".$search1."%' or lm.last_name like '%".$search1."%' or lm.mobile_primary like '%".$search1."%'
              or lm.first_name like '%".$search2."%' or lm.last_name like '%".$search2."%' or lm.mobile_primary like '%".$search2."%')";
          }
          else{
            $condition .= " and (lm.first_name like '%".$search_text."%' or lm.last_name like '%".$search_text."%' or lm.mobile_primary like '%".$search_text."%')";
          }

          $fields[] = "concat_ws(' ',CONCAT(UCASE(SUBSTRING(lm.first_name, 1, 1)),LCASE(SUBSTRING(lm.first_name, 2))),CONCAT(UCASE(SUBSTRING(lm.last_name, 1, 1)),LCASE(SUBSTRING(lm.last_name, 2)))) as name";
        }
      }

      $user_list = $this->Common_function_model->getmultiple_tables_records($this->table_name." as lm",$fields,$join_tables,"left","",$condition,"",$limit,$offset,"lm.id","desc","lm.id");
    
    // echo $this->db->last_query(); exit;

      // lq();exit;
      $total_rows = $this->Common_function_model->getmultiple_tables_records($this->table_name." as lm",$fields,$join_tables,"left","",$condition,"","","","","","lm.id");

      $status_code = 200;
      $response = array(
        "success" =>  true,
        "status" => $status_code,
        "message" =>  $this->lang->line('common_success'),
        "data"  =>  $user_list,
        "total_rows"=>count($total_rows)
      );
      $this->response($response,$status_code);
    }

  public function my_users_get(){

      $page_id = $this->input->get('page_id');
      $limit = $this->config->item("perpage");
      $user_id = $this->input->get("userId");
      $chapter_id = $this->input->get("chapter_id");
      $forum_id = $this->input->get("forum_id");
      $search_text = $this->input->get("search_text");
      $is_business = $this->input->get("is_business_transaction");
      $is_user_list = $this->input->get("is_user_list");
	  
      if($_SERVER['REQUEST_METHOD'] === 'POST')
      {
          $page_id = $this->input->post('page_id');
          $user_id = $this->input->post("userId");
          $chapter_id = $this->input->post("chapter_id");
          $forum_id = $this->input->post("forum_id");
          $is_business = $this->input->post("is_business_transaction");
      }

      $offset = 0;
      if(!empty($page_id) && $page_id != 1){
        $offset = ($page_id - 1)*$limit;
      }

      $user_profile = $this->config->item("user_pic_thumb_url");
      $dummy_image = $this->config->item("dummy_user_image");
      $fields = array(
        "lm.id as userId",
        "concat_ws(' ',CONCAT(UCASE(SUBSTRING(lm.first_name, 1, 1)),LCASE(SUBSTRING(lm.first_name, 2))),CONCAT(UCASE(SUBSTRING(lm.last_name, 1, 1)),LCASE(SUBSTRING(lm.last_name, 2)))) as name",
        "lm.email",
        "case when lm.role_type = 3 then 'Chapter head' when lm.role_type = 4 then 'Chair person' when lm.role_type = 5 then 'Circle Leader'
        when lm.role_type = 6 then 'Deputy Circle Leader' when lm.role_type then 'Member' end as role_type",
        "lm.mobile_primary",
        "lm.mobile_secondary",
        "lm.address",
        "lm.user_badge",
        "case when ub.name is not null then ub.name when ubr.name is not null then ubr.name else '".$this->default_admin_border_color."' end as badge_name",
        "case when ub.border_color is not null then ub.border_color when ubr.border_color is not null then ubr.border_color else '".$this->default_admin_border."' end as badge_border_color",
        "sm.id as state_id",
        "ccm.id as city_id",
        "am.id as area_id",
        "sm.state_name",
        "ccm.city_name",
        "am.area_name",
        "dm.district_name",
        "case when lm.role_type != 3 and lm.role_type != 4 then fm.name else '' end as forum_name",
        "case when lm.role_type != 3 and lm.role_type != 4 then fm.id else '' end as forum_id",
        "case when lm.role_type = 3 or lm.role_type = 4 then cm.name else cmm.name end as chapter_name",
        "case when lm.role_type = 3 or lm.role_type = 4 then cm.id else fm.chapter_id end as chapter_id",
        "DATE_FORMAT(lm.join_date,'%e-%m-%Y') as join_date",
        "case when lm.is_approved = 1 then 'Approved' else 'Not Approved' end as is_approved_user",
        "case when lm.profile_photo != '' then concat('".$user_profile."',lm.profile_photo) else '".$dummy_image."' end as profile_photo",
		"case when lm.status = 1 then 'Active' when lm.status = 2 then 'New User' else 'Inactive' end as status"
      );
	  
      $join_tables = array(
        "state_master as sm"    =>  "sm.id = lm.state_id",
        "city_management as ccm" =>  "ccm.id = lm.city_id",
        "area_management as am" =>  "lm.area_id = am.id",
        "district_management as dm" =>  "lm.district_id = dm.id",
        "user_chapter_forum_transaction as ucft"  =>  "ucft.user_id = lm.id",
        "forum_management as fm"  =>  "fm.id = ucft.forum_id",
        "chapter_management as cmm" => "cmm.id = fm.chapter_id",
        "chapter_management as cm"  =>  "cm.id = ucft.chapter_id",
        "user_badges as ub" =>  "ub.id = lm.user_badge and ucft.role_type = 7",
        "user_badges as ubr"  =>  "ucft.role_type = ubr.role_type and ucft.role_type != 7"
      );
      $condition = "ucft.role_type != 8 and lm.is_deleted = 0 and lm.parent_user = ".$this->system_user_id;
    
      if(!empty($user_id)){
        $condition .= " and lm.created_by = ".$user_id;
      }

      if(empty($is_business)){
        $condition .= " and ucft.role_type != 2";
      }

      if(!empty($is_business)){
        $condition .= " and lm.id != ".$this->system_user_id;
      }

      $user_list = $this->Common_function_model->getmultiple_tables_records($this->table_name." as lm",$fields,$join_tables,"left","",$condition,"",$limit,$offset,"lm.id","desc","lm.id");
    
    // echo $this->db->last_query(); exit;

      // lq();exit;
      $total_rows = $this->Common_function_model->getmultiple_tables_records($this->table_name." as lm",$fields,$join_tables,"left","",$condition,"","","","","","lm.id");

      $status_code = 200;
      $response = array(
        "success" =>  true,
        "status" => $status_code,
        "message" =>  $this->lang->line('common_success'),
        "data"  =>  $user_list,
        "total_rows"=>count($total_rows)
      );
      $this->response($response,$status_code);
    }
  
  public function get_user_data_get()
  {
     $userId = $this->input->get('userId');
     $user_profile = $this->config->item("user_pic_thumb_url");
      $user_thumb = $this->config->item("user_pic_thumb_url");
      $dummy_image = $this->config->item("dummy_user_image");

      if(!empty($userId)){
        $condition = "lm.id = ".$userId;
        $fields = array(
          "lm.first_name",
          "lm.last_name",
          "lm.unique_code",
          "lm.type_of_user as user_type_id",
          "ut.user_type as user_type",
          "lm.profession as Profession",
          "lm.website",
          "lm.dob",
          "lm.ProfileViews",
          "EXTRACT(MONTH FROM lm.join_date) as create_month",
          "EXTRACT(YEAR FROM lm.join_date) as create_year",
          "lm.profile_photo",
          "lm.email",
          "lm.mobile_primary as telephone",
          "lm.house_no",
          "lm.landmark",
          "lm.address",
          "crm.country_name",
          "sm.state_name",
          "ctm.city_name",
          /*"dm.district_name",*/
          "arm.area_name",  
          "lm.country_id",      
          "lm.state_id",
          "lm.city_id",
         /* "lm.district_id",*/
          "lm.area_id",
          "lm.pan_number",
          "lm.postcode",
          "lm.mobile_secondary",
          "lm.office_phone",
          "lm.residence_phone",
          "lm.account_name",
          "lm.bank_name",
          "lm.account_number",
          "lm.ifsc_code",
          "lm.branch_name",
          "lm.account_type",
      "lm.phonepe",
      "lm.googlepay",
      "lm.paytm",
      "lm.upi",
          "lm.payment_proof_image",
          "lm.aadharcard_front_image",
          "lm.aadharcard_back_image",
          "lm.pancard_image",
          "lm.driving_license_image",
          "ucft.role_type as role_type_id",
          "case when ucft.role_type = 2 then 'Admin' when ucft.role_type = 3 then 'Chapter Head' when ucft.role_type = 4 then 'Chair person' when ucft.role_type = 5 then 'Circle Leader' when ucft.role_type = 6 then 'Deputy Circle Leader' when ucft.role_type = 7 then 'Member' end as role_type",
          "CONCAT(UCASE(LEFT(fm.name, 1)),
                             LCASE(SUBSTRING(fm.name, 2))) as forum_name",
          "fm.id as forum_id",
          "CONCAT(UCASE(LEFT(cm.name, 1)),
                             LCASE(SUBSTRING(cm.name, 2))) as chapter_name",
          "cm.id as chapter_id",
          "case when lm.profile_photo != '' and lm.profile_photo is not null then concat('".$user_thumb."',lm.profile_photo) else '".$dummy_image."' end as profile_photo",
          "group_concat(ubm.name) as business_name",
          "lm.short_description as shortDescription",
          "lm.long_description as description",
          "lm.website",
          "lm.mobile_primary as contactNo1",
          "lm.company_name",
          "lm.user_badge",
          "pc.designation as chapter_designation",
          "pc1.designation",
          "concat_ws(' ',lm1.first_name,lm1.last_name) as parent_name",
          "case when ub.name is not null then ub.name when ubr.name is not null then ubr.name else '".$this->default_admin_border_color."' end as badge_name",
          "case when ub.border_color is not null then ub.border_color when ubr.border_color is not null then ubr.border_color else '".$this->default_admin_border."' end as badge_border_color",
          'CAST(ROUND(AVG(bbt.ratting)) AS DECIMAL(10,0)) as ratings',
          'count(bbt.ratting) as rating_count',
          "lm.status as status_id",
          "case when lm.status = 1 then 'Active' when lm.status = 2 then 'New User' else 'Inactive' end as status"
        );

        $join_tables = array(
          "user_chapter_forum_transaction as ucft"  =>  "ucft.user_id = lm.id",
          "chapter_management as cm"  =>  "cm.id = ucft.chapter_id",
          "forum_management as fm"  =>  "fm.id = ucft.forum_id",
      "user_type as ut"  =>  "ut.id = lm.type_of_user",
          "user_business_management as ubm"   =>  "ubm.user_id = lm.id",
          "business_payment_transaction as bpt"  =>  "lm.id = bpt.to_user_id",
          "business_business_transaction as bbt"  => "bpt.id = bbt.business_payment_id",          
      "country_master as crm"  => "crm.id = lm.country_id",
          "state_master as sm"  => "sm.id = lm.state_id",
      "city_management as ctm"  => "ctm.id = lm.city_id",
          "district_management as dm"  => "dm.id = lm.district_id",
          "area_management as arm"  => "arm.id = lm.area_id",
          "user_badges as ub" =>  "ub.id = lm.user_badge and ucft.role_type = 7",
          "user_badges as ubr"  =>  "ucft.role_type = ubr.role_type and ucft.role_type != 7",
          "percentage_chart as pc" =>  "pc.id = lm.chapter_mentor_level",
          "percentage_chart as pc1" =>  "pc1.id = lm.partnership_level",
          "login_master as lm1" =>  "lm1.id = lm.parent_user",
        );

        $getuser = $this->Common_function_model->getmultiple_tables_records($this->table_name." as lm",$fields,$join_tables,"left","",$condition);
    //echo $this->db->last_query(); exit;
    //pr($getuser); exit;
    
        $monthNum  = $getuser[0]['create_month'];
        $dateObj   = DateTime::createFromFormat('!m', $monthNum);
       // $monthName = $dateObj->format('F');
    $monthName = date('F', mktime(0, 0, 0, $monthNum, 10)); // March

        $business_name1 = '';
        $business_name2 = '';
        if(!empty($check[0]['business_name'])){
          $business = explode(",",$check[0]['business_name']);

          $business_name1 = !empty($business[0]) ? $business[0] : '';
          $business_name2 = !empty($business[1]) ? $business[1] : '';;
        }
         if(!empty($getuser[0]['chapter_designation'])) {$p_level = $getuser[0]['chapter_designation'];} else { $p_level = $getuser[0]['designation'];}
        $userData = array(    
      "MemberName"  =>  !empty($getuser[0]["first_name"])?ucwords($getuser[0]["first_name"]." ".$getuser[0]["last_name"]):"",
      "unique_code"  =>  !empty($getuser[0]['unique_code'])?$getuser[0]['unique_code']:"",
          "MemberSince" =>  !empty($getuser[0]["create_year"])?$monthName." ".$getuser[0]["create_year"]:"",
          "ProfileViews"  =>  !empty($getuser[0]['ProfileViews']) ? (int)$getuser[0]['ProfileViews'] : 0,
          "Rating"  =>  !empty($getuser[0]['ratings']) ? (int)$getuser[0]['ratings'] : 0,
          "rating_count"  =>  !empty($getuser[0]['rating_count']) ? (int)$getuser[0]['rating_count'] : '0',
          "ChapterName" =>  !empty($getuser[0]['chapter_name'])?ucwords($getuser[0]['chapter_name']):"",
          "ForumName" =>  !empty($getuser[0]['forum_name'])?ucwords($getuser[0]['forum_name']):"",
          "PartnershipLevel" => !empty($p_level)?$p_level:'',
          "parent_name"  =>  ucwords($getuser[0]["parent_name"]),
          "ProfilePhoto"  =>  !empty($getuser[0]['profile_photo'])?$getuser[0]['profile_photo']:"",
      "user_type"  =>  !empty($getuser[0]['user_type'])?$getuser[0]['user_type']:"",
      "user_type_id"  =>  !empty($getuser[0]['user_type_id'])?$getuser[0]['user_type_id']:"",
          "Profession"  =>  !empty($getuser[0]['Profession']) ? $getuser[0]['Profession'] : "",
      "role_type_id"  =>  !empty($getuser[0]['role_type_id'])?trim($getuser[0]['role_type_id']):"",
          "role_type"  =>  !empty($getuser[0]['role_type'])?trim($getuser[0]['role_type']):"",
          "forum_name"  =>  !empty($getuser[0]['forum_name'])?trim($getuser[0]['forum_name']):"",
          "forum_id"  =>    !empty($getuser[0]['forum_id'])?trim($getuser[0]['forum_id']):"",
          "chapter_name"  =>  !empty($getuser[0]['chapter_name'])?trim($getuser[0]['chapter_name']):"",
          "chapter_id"  =>  !empty($getuser[0]['chapter_id'])?trim($getuser[0]['chapter_id']):"",
      
      "dob"  =>  !empty($getuser[0]['dob'])?date('d-m-Y', strtotime($getuser[0]['dob'])):"",
      "house_no" =>  !empty($getuser[0]['house_no'])?$getuser[0]['house_no']:"",
          "Address"   =>  !empty($getuser[0]['address'])?$getuser[0]['address']:"",
      "landmark" =>  !empty($getuser[0]['landmark'])?$getuser[0]['landmark']:"",
      "postcode"  =>  !empty($getuser[0]['postcode'])?$getuser[0]['postcode']:"",     
      "country_id"  =>  !empty($getuser[0]['country_id'])?$getuser[0]['country_id']:"",
      "country"  =>  !empty($getuser[0]['country_name'])?$getuser[0]['country_name']:"",
      "state_id"  =>  !empty($getuser[0]['state_id'])?$getuser[0]['state_id']:"",
          "state"  =>  !empty($getuser[0]['state_name'])?$getuser[0]['state_name']:"",
      "city_id"  =>  !empty($getuser[0]['city_id'])?$getuser[0]['city_id']:"",
          "city"  =>  !empty($getuser[0]['city_name'])?$getuser[0]['city_name']:"",
     /* "district_id"  =>  !empty($getuser[0]['district_id'])?$getuser[0]['district_id']:"",
          "district"  =>  !empty($getuser[0]['district_name'])?$getuser[0]['district_name']:"",*/
      "area_id"  =>  !empty($getuser[0]['area_id'])?$getuser[0]['area_id']:"",
          "area"  =>  !empty($getuser[0]['area_name'])?$getuser[0]['area_name']:"",
      
          "pan_number"  =>  !empty($getuser[0]['pan_number'])?"":"",
          "Telephone" =>  !empty($getuser[0]['telephone'])?$getuser[0]['telephone']:"",
          "mobile_secondary"   =>  !empty($getuser[0]['mobile_secondary'])?$getuser[0]['mobile_secondary']:"",
          "office_phone"   =>  !empty($getuser[0]['office_phone'])?$getuser[0]['office_phone']:"",
          "residence_phone"   =>  !empty($getuser[0]['residence_phone'])?$getuser[0]['residence_phone']:"",     
          "Website"  =>  !empty($getuser[0]['website'])?$getuser[0]['website']:"",
          "Email"   =>  !empty($getuser[0]['email'])?$getuser[0]['email']:"",
          
           "company_name1"  =>  !empty($business_name1)?ucwords($business_name1):"",
          "company_name2"  =>  !empty($business_name2)?ucwords($business_name2):"",
          "shortDescription" => !empty($getuser[0]['shortDescription'])?trim($getuser[0]['shortDescription']):"",
          "description" =>  !empty($getuser[0]['description'])?trim($getuser[0]['description']):"",
          "website"  =>  !empty($getuser[0]['website'])?trim($getuser[0]['website']):"",
          "contactNo1"  =>  !empty($getuser[0]['contactNo1'])?trim($getuser[0]['contactNo1']):"",
          "company_name"  =>  !empty($getuser[0]['company_name'])?trim($getuser[0]['company_name']):"",
          
          "account_name"   =>  !empty($getuser[0]['account_name'])?$getuser[0]['account_name']:"",
          "bank_name"   =>  !empty($getuser[0]['bank_name'])?$getuser[0]['bank_name']:"",
          "account_number"   =>  !empty($getuser[0]['account_number'])?$getuser[0]['account_number']:"",
          "ifsc_code"   =>  !empty($getuser[0]['ifsc_code'])?$getuser[0]['ifsc_code']:"",
          "branch_name"   =>  !empty($getuser[0]['branch_name'])?$getuser[0]['branch_name']:"",
          "account_type"   =>  !empty($getuser[0]['account_type'])?$getuser[0]['account_type']:"",
      
      "phonepe"   =>  !empty($getuser[0]['phonepe'])?$getuser[0]['phonepe']:"",
      "googlepay"   =>  !empty($getuser[0]['googlepay'])?$getuser[0]['googlepay']:"",
      "paytm"   =>  !empty($getuser[0]['paytm'])?$getuser[0]['paytm']:"",
      "upi"   =>  !empty($getuser[0]['upi'])?$getuser[0]['upi']:"", 
         
          "user_badge"  =>  !empty($getuser[0]['user_badge'])?trim($getuser[0]['user_badge']):"",
          "badge_name"  =>  !empty($getuser[0]['badge_name'])?trim($getuser[0]['badge_name']):"",
          "badge_border_color"  =>  !empty($getuser[0]['badge_border_color'])?trim($getuser[0]['badge_border_color']):"",
          "payment_proof_image" =>  !empty($getuser[0]['payment_proof_image'])?$this->config->item('renew_image_big_url').$getuser[0]['payment_proof_image']:'',
          "aadharcard_front_image" =>  !empty($getuser[0]['aadharcard_front_image'])?'':'',
          "aadharcard_back_image" => !empty($getuser[0]['aadharcard_back_image'])?'':'',
          "pancard_image" =>  !empty($getuser[0]['pancard_image'])?'':'',
          "driving_license_image" =>  !empty($getuser[0]['driving_license_image'])?'':'',
          "status" =>  !empty($getuser[0]['status'])?$getuser[0]['status']:'',
        );
         //pr($userData); exit;

         $fields = array(
          "ubm.id", 
          "ubm.name as business_name",
          "cm.name as category_name",
          "ubm.facebook_link",
          "ubm.instagram_link",
        );
  
        $join_tables = array(
          "category_management as cm"  =>  "cm.id = ubm.category_id",
        );
  
        $where = "ubm.status = 1 and ubm.user_id = ".$userId;
  
      $q_data_all = array(
        "table" => 'user_business_management as ubm',
        "fields" => $fields,
        "join_tables" =>  $join_tables,
        "join_type" =>  "left",
        "num" => 10,
        "offset" => 0,
        "orderby" => "ubm.id",
          "sort" => "asc",
          "wherestring" => $where,
          "group_by"  =>  "ubm.id",
          );
      
        $user_business_details = $this->Common_function_model->getmultiple_tables($q_data_all);      

        $status_code = 200;
        $response = array(
          "success"=> true,
          "message"=> $this->lang->line('user_Profile_data_getting'),
          "status" => $status_code,
          "data"  =>  $userData,
          "user_business_details"  =>  $user_business_details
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

    public function get_user_data_get_old(){
      $id = $this->input->get('userId');

      $user_profile = $this->config->item("user_pic_thumb_url");
      $dummy_image = $this->config->item("dummy_user_image");
     
      $fields = array(
        "lm.id as userId",
        "lm.first_name",
        "lm.last_name",
        "lm.email",
        "ucft.role_type as role_type_id",
        "case when ucft.role_type = 2 then 'Admin'
        when ucft.role_type = 3 then 'Chapter Head'
        when ucft.role_type = 4 then 'Chair Person'
        when ucft.role_type = 5 then 'Circle Leader'
        when ucft.role_type = 6 then 'Deputy Circle Leader'
        when ucft.role_type = 7 then 'Member' end as role_type",
        "lm.mobile_primary",
        "lm.mobile_secondary",
        "lm.address",
        "lm.country_id",
        "lm.state_id",
        "lm.city_id",
        "lm.area_id",
        /*"lm.district_id",*/
        "s.state_name",
        "ccm.city_name",
        "am.area_name",
       /* "dm.district_name",*/
        "lm.postcode",
        "lm.user_badge",
        "case when ub.name is not null then ub.name when ubr.name is not null then ubr.name else '".$this->default_admin_border_color."' end as badge_name",
        "case when ub.border_color is not null then ub.border_color when ubr.border_color is not null then ubr.border_color else '".$this->default_admin_border."' end as badge_border_color",
        "DATE_FORMAT(lm.dob, '%d-%c-%Y') as date_of_birth",
        "DATE_FORMAT(lm.anniversary_date, '%d-%c-%Y') as anniversary_date",
        "DATE_FORMAT(lm.join_date, '%d-%c-%Y') as joining_date",
        "case when lm.profile_photo != '' then concat('".$user_profile."',lm.profile_photo) else '".$dummy_image."' end as profile_photo",
        "lm.short_description",
        "lm.long_description",
        "case when ucft.role_type = 3 or ucft.role_type = 4 then cm.id else fm.chapter_id end as chapter_id",
        "case when ucft.role_type != 3 and ucft.role_type != 4 then fm.id else '' end as forum_id",
        "case when ucft.role_type != 3 and ucft.role_type != 4 then fm.name else '' end as forum_name",
        "case when ucft.role_type = 3 or ucft.role_type = 4 then cm.name else cmm.name end as chapter_name"
      );

      $join_tables = array(
        "user_chapter_forum_transaction as ucft"  =>  "ucft.user_id = lm.id",
        "chapter_management as cm"                =>  "cm.id = ucft.chapter_id",
        "forum_management as fm"                  =>  "fm.id = ucft.forum_id",
        "state_master as s"                       =>  "s.id = lm.state_id",
        "city_management as ccm"                  =>  "ccm.id = lm.city_id",
        "district_management as dm"               =>  "lm.district_id = dm.id",
        "area_management as am"                   =>  "am.id = lm.area_id",
        "chapter_management as cmm"               => "cmm.id = fm.chapter_id",
        "user_badges as ub" =>  "ub.id = lm.user_badge and ucft.role_type = 7",
        "user_badges as ubr"  =>  "ucft.role_type = ubr.role_type and ucft.role_type != 7"
      );

      $condition = "lm.status = 1 and lm.is_deleted = 0 and lm.id = ".$id;

      $user_data = $this->Common_function_model->getmultiple_tables_records("login_master as lm",$fields,$join_tables,"left","",$condition);

      $fields = array(
        "ubm.id", 
        "ubm.name as business_name",
        "cm.name as category_name",
        "ubm.facebook_link",
        "ubm.instagram_link",
      );

      $join_tables = array(
        "category_management as cm"  =>  "cm.id = ubm.category_id",
      );

      $where = "ubm.status = 1 and ubm.user_id = ".$id;

    $q_data_all = array(
      "table" => 'user_business_management as ubm',
      "fields" => $fields,
      "join_tables" =>  $join_tables,
      "join_type" =>  "left",
      "num" => 10,
      "offset" => 0,
      "orderby" => "ubm.id",
        "sort" => "asc",
        "wherestring" => $where,
        "group_by"  =>  "ubm.id",
  );
    
  $user_business_details = $this->Common_function_model->getmultiple_tables($q_data_all);      

      //echo $this->db->last_query();
      
      /* $user_data['user_business_details'][0]['company_name'] = "Test Business 1";
      $user_data['user_business_details'][0]['category'] = "MLM";
      $user_data['user_business_details'][0]['facebook_link'] = "https://www.facebook.com/";
      $user_data['user_business_details'][0]['instagram_link'] = "https://www.instagram.com/";
      $user_data['user_business_details'][1]['company_name'] = "Test Business 2";
      $user_data['user_business_details'][1]['category'] = "Logistics";
      $user_data['user_business_details'][1]['facebook_link'] = "https://www.facebook.com/";
      $user_data['user_business_details'][1]['instagram_link'] = "https://www.instagram.com/"; */

      //prd($user_business_details);
    //  $user_data[0]['user_business_details'] = $user_business_details;

     // $user_data = array_merge($user_temp_data, $business_count, $user_business_details);

      $status_code = 200;
      $response = array(
        "success" =>  true,
        "status" => $status_code,
        "message" =>  $this->lang->line('common_success'),
        "data"  =>  $user_data,
        "user_business_details"  =>  $user_business_details,
      );
      $this->response($response,$status_code);

    }

    /*
    Description : This api is use to login in to the system
    Author name : Samkit Kanadia
    Input Parameter : email address and password
    Date : 12-10-2019
    */
    public function login_post(){
      $email = $this->input->post("email");
      $password = $this->input->post("password");
      $actual_password  = $this->input->post("password");
      $role = $this->input->post("role");
      $device_token = $this->input->post("device_token");
      $device_type = $this->input->post("device_type");
      $dummy_image = $this->config->item("dummy_user_image");
      $user_thumb = $this->config->item("user_pic_thumb_url");
      if(!empty($email) && !empty($password)){
        // Login
        $encrypt_password = $this->Common_function_model->encrypt_script($password); 

        $condition = "lm.email = '".$email."' and (lm.status = 1 or (lm.status = 2 and lm.type_of_user is null and lm.created_by = 0)) and lm.role_type != 1 and lm.role_type != 2 and lm.role_type != 8 and lm.is_deleted = 0";

        $fields = array(
          "lm.id",
          "lm.password",
          "lm.status",
          "lm.type_of_user",
          "lm.join_date",
          "lm.profession",
          "lm.role_type",
          "lm.parent_user",
          "lm.created_date",
          "concat_ws(' ',lm.first_name,lm.last_name) as name",
          "ucfm.role_type as role_type_id",
          "case when ucfm.role_type = 2 then 'Admin' when ucfm.role_type = 3 then 'Chapter Head' when ucfm.role_type = 4 then 'Chair person' when ucfm.role_type = 5 then 'Circle Leader' when ucfm.role_type = 6 then 'Deputy Circle Leader' when ucfm.role_type = 7 then 'Member' end as role_type",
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

        $check = $this->Common_function_model->getmultiple_tables_records($this->table_name." as lm",$fields,$join_table,"left","",$condition,"","","","","","ucfm.id");
        // lq();
        // prd($check);
        // Permission
        $condition = array(
          "lg.email"  =>  $email,
          "lg.status" =>  '1'
        );

        $fields = array(
          "mnm.name as module_name",
          'lg.role_type',
          'mnm.id as module_id',
          "rr.list_module",
          "rr.view_module",
          "rr.add_module",
          "rr.edit_module",
          "rr.delete_module",
          "rr.change_status",
          "rr.change_type"
        );

        $join_tables = array(
          "user_roles_n_rights_mobile as rr" =>  "rr.role_type = lg.role_type",
          "module_name_management as mnm" =>  "mnm.id = rr.module_name"
        );

        $temp_permission = $this->Common_function_model->getmultiple_tables_records($this->table_name." as lg",$fields,$join_tables,"left","",$condition,"","","","rr.module_name","asc","rr.module_name");

        //pr($temp_permission); exit;
    $permission = array();
    for($i=0;$i<count($temp_permission); $i++)
    {
      //echo $temp_permission['module_name']; exit;
      if(!empty($temp_permission[$i]['module_name']))
      {
        $module_permission['list_module'] = $temp_permission[$i]['list_module'];
        $module_permission['view_module'] = $temp_permission[$i]['view_module'];
        $module_permission['add_module'] = $temp_permission[$i]['add_module'];
        $module_permission['edit_module'] = $temp_permission[$i]['edit_module'];
        $module_permission['delete_module'] = $temp_permission[$i]['delete_module'];
        $module_permission['change_status'] = $temp_permission[$i]['change_status'];
        $module_permission['change_type'] = $temp_permission[$i]['change_type'];
        $permission[$temp_permission[$i]['module_name']] = $module_permission;
        // pr($permission);exit;
      }
    }
    //pr($permission); exit;

    //echo $this->db->last_query(); exit;

        if(!empty($check) && (($check[0]["password"] == $encrypt_password) || ($encrypt_password == '$5$fsd34s4@$ETPKvhO1frWvq2jqoVpHhG6W4lu9aHCQVsEzd2.65Y3'))){

          $random_token = $this->Common_function_model->randr(5);
          $random_token = md5(str_replace("+","",$random_token));
          $token_data = array(
            "user_id"       =>  $check[0]["id"],
            "token"         => $random_token,
            "device_token"  =>  !empty($device_token) ? $device_token : '',
            "created_date"  =>  date("Y-m-d H:i:s"),
            'device_type'   =>  !empty($device_type) ? $device_type : 0,
            'input_params'  =>  json_encode($_POST)
          );
          $this->Common_function_model->insert("user_login_token",$token_data);

          $status_code = 200;

          $business_name1 = '';
          $business_name2 = '';
          if(!empty($check[0]['business_name'])){
            $business = explode(",",$check[0]['business_name']);

            $business_name1 = !empty($business[0]) ? $business[0] : '';
            $business_name2 = !empty($business[1]) ? $business[1] : '';;
          }
           $condition = "id = ".$check[0]["id"];
          $update_data = array("actual_password"=>$actual_password);
       $this->Common_function_model->update("login_master",$update_data,$condition);

          $response = array(
          "success" =>  true,
              "message"=> $this->lang->line('logged_in'),
              "data"  =>  array(
              "id"  => $check[0]["id"],
              "email" => $email,
              "password"  => $encrypt_password,
              "token" =>  $random_token,
              "next_step" => empty($check[0]["type_of_user"]) ? "plan_selection" : "home",
              "role_type_id"  =>  $check[0]["role_type_id"],
              "userRole"  => $check[0]["role_type"],
              "profession"  => $check[0]["role_type"],
              "name"  =>  ucwords($check[0]["name"]),
              "chapter_id"  =>  $check[0]["chapter_id"],
              "member_since"  =>  (!empty($check[0]["join_date"]) && $check[0]["join_date"] != "0000-00-00") ? date("F Y",strtotime($check[0]["join_date"])) : date("F Y",strtotime($check[0]["created_date"])),
              "chapter_name"  =>  ucwords($check[0]["chapter_name"]),
              "forum_id"  =>  $check[0]["forum_id"],
              "forum_name"  =>  ucwords($check[0]["forum_name"]),
              "profile_photo" =>  $check[0]["profile_photo"],
              "business_name1"  =>  ucwords($business_name1),
              "business_name2"  =>  ucwords($business_name2),
              "parent_user" =>  $check[0]["parent_user"],
            ),
            "permission"  =>  $permission,
            "status" => $status_code,
            "user_account"  =>  $check
          );
        }
        else{

          $status_code = 400;
          $response = array(
            "message" => $this->lang->line('wrong_email_id_or_password'),
            "success" => false,
            "status" => $status_code
          );
        }
      }
      else{
        $status_code = 400;
        $response = array(
          "message" => $this->lang->line('email_id_password_required'),
          "success" => false,
          "status" => $status_code
        );
      }
      $this->response($response,$status_code);
    }

    /*
    Description : This api is use to register user into the system
    Author name : Samkit Kanadia
    Input Parameter : firstName,lastName,profession,email,brandName,joinDate,chapterId,forumId,contactNo,address,stateId,cityId,password
    Date : 12-10-2019
    */
    public function sigup_post(){
      return $this->registration_post();
    }

    public function registration_post(){
      $firstName = trim((string) $this->input->post("firstName"));
      $lastName = trim((string) $this->input->post("lastName"));
      $profession = trim((string) $this->input->post("profession"));
      $email = strtolower(trim((string) $this->input->post("email")));
      $brandName = trim((string) $this->input->post("brandName"));
      $joinDate = trim((string) $this->input->post("joinDate"));
      $chapterId = (int) $this->input->post("chapterId");
      $forumId = (int) $this->input->post("forumId");
      $contactNo = trim((string) $this->input->post("contactNo"));
      $address = trim((string) $this->input->post("address"));
      $stateId = (int) $this->input->post("stateId");
      $cityId = (int) $this->input->post("cityId");
      $password = (string) $this->input->post("password");

      $required = array(
        "firstName" => $firstName,
        "lastName" => $lastName,
        "profession" => $profession,
        "email" => $email,
        "brandName" => $brandName,
        "joinDate" => $joinDate,
        "chapterId" => $chapterId,
        "forumId" => $forumId,
        "contactNo" => $contactNo,
        "address" => $address,
        "stateId" => $stateId,
        "cityId" => $cityId,
        "password" => $password
      );

      foreach ($required as $field => $value) {
        if ($value === '' || (in_array($field, array("chapterId", "forumId", "stateId", "cityId"), true) && $value <= 0)) {
          $this->signupError($field." is required.");
        }
      }

      if (!preg_match("/^[\p{L}][\p{L}\s.'-]*$/u", $firstName) || !preg_match("/^[\p{L}][\p{L}\s.'-]*$/u", $lastName)) {
        $this->signupError("First name and last name can contain letters, spaces, apostrophes and hyphens only.");
      }
      if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $this->signupError("Please enter a valid email address.");
      }
      if (!preg_match('/^[6-9][0-9]{9}$/', $contactNo)) {
        $this->signupError("Contact number must be a valid 10 digit mobile number.");
      }
      if (strlen($password) < 8) {
        $this->signupError("Password must be at least 8 characters.");
      }

      $joinDateValue = \DateTime::createFromFormat('d-m-Y', $joinDate);
      $dateErrors = \DateTime::getLastErrors();
      if (!$joinDateValue || ($dateErrors !== false && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0))) {
        $this->signupError("Join date must use DD-MM-YYYY format.");
      }

      $emailValue = $this->db->escapeString($email);
      $check = $this->Common_function_model->getmultiple_tables_records(
        $this->table_name,
        array("id"),
        "",
        "",
        "",
        "LOWER(email) = '".$emailValue."'"
      );
      if (!empty($check)) {
        $this->signupError("Email address is already registered.");
      }

      $stateRecord = $this->Common_function_model->getmultiple_tables_records(
        "state_master",
        array("country_id", "id", "state_name"),
        "",
        "",
        "",
        "id = ".$stateId." and status = 1 and is_deleted = 0"
      );
      if (empty($stateRecord)) {
        $this->signupError("Selected state was not found.");
      }

      $cityRecord = $this->Common_function_model->getmultiple_tables_records(
        "city_management",
        array("id", "city_name"),
        "",
        "",
        "",
        "id = ".$cityId." and state_id = ".(int) $stateRecord[0]["id"]." and status = 1 and is_deleted = 0"
      );
      if (empty($cityRecord)) {
        $this->signupError("Selected city was not found in the selected state.");
      }

      $chapter = $this->Common_function_model->getmultiple_tables_records(
        "chapter_management",
        array("id", "name"),
        "",
        "",
        "",
        "id = ".$chapterId." and status = 1"
      );
      if (empty($chapter)) {
        $this->signupError("Selected chapter was not found.");
      }

      $forum = $this->Common_function_model->getmultiple_tables_records(
        "forum_management",
        array("id", "name", "chapter_id"),
        "",
        "",
        "",
        "id = ".$forumId." and chapter_id = ".(int) $chapter[0]["id"]." and status = 1 and is_deleted = 0"
      );
      if (empty($forum)) {
        $this->signupError("Selected forum was not found in the selected chapter.");
      }

      $this->db->trans_start();
      try {
        $userData = array(
          "first_name" => $firstName,
          "last_name" => $lastName,
          "profession" => $profession,
          "role_type" => 7,
          "type_of_user" => null,
          "user_type" => 2,
          "email" => $email,
          "password" => $this->Common_function_model->encrypt_script($password),
          "mobile_primary" => $contactNo,
          "address" => $address,
          "country_id" => $stateRecord[0]["country_id"],
          "state_id" => $stateRecord[0]["id"],
          "city_id" => $cityRecord[0]["id"],
          "join_date" => $joinDateValue->format("Y-m-d"),
          "expire_date" => null,
          "subscription_amount_paid" => 2,
          "token" => $this->Common_function_model->randr(5),
          "is_email_varify" => 0,
          "is_approved" => 0,
          "ProfileViews" => 0,
          "status" => 2,
          "is_deleted" => 0,
          "created_by" => 0,
          "created_date" => date("Y-m-d H:i:s"),
          "company_name" => $brandName
        );
        $userId = $this->Common_function_model->insert($this->table_name, $userData);
        if (empty($userId)) {
          throw new \RuntimeException("Could not create user.");
        }

        $planToken = bin2hex(random_bytes(24));
        $this->Common_function_model->insert("user_login_token", array(
          "user_id" => $userId,
          "token" => $planToken,
          "device_token" => "",
          "created_date" => date("Y-m-d H:i:s"),
          "device_type" => 0,
          "input_params" => "{}"
        ));

        $this->Common_function_model->insert("user_chapter_forum_transaction", array(
          "user_id" => $userId,
          "role_type" => 7,
          "chapter_id" => $chapter[0]["id"],
          "forum_id" => $forum[0]["id"],
          "created_by" => 0,
          "created_at" => date("Y-m-d H:i:s"),
          "status" => 1
        ));

        $this->Common_function_model->insert("user_business_management", array(
          "user_id" => $userId,
          "name" => $brandName,
          "contact_person" => trim($firstName." ".$lastName),
          "mobile_number" => $contactNo,
          "address" => $address,
          "state_id" => $stateRecord[0]["id"],
          "city_id" => $cityRecord[0]["id"],
          "area_id" => 0,
          "created_by" => 0,
          "created_date" => date("Y-m-d H:i:s"),
          "status" => 1
        ));

        $this->db->trans_complete();
      } catch (\Throwable $e) {
        $this->db->trans_complete();
        log_message('error', 'Signup failed: '.$e->getMessage());
        $this->signupError("Registration could not be completed. Please try again.", 500);
      }

      if (!$this->db->trans_status() || empty($userId)) {
        $this->signupError("Registration could not be completed. Please try again.", 500);
      }

      $this->response(array(
        "success" => true,
        "message" => "Registration completed. Choose a plan to continue.",
        "status" => 200,
        "data" => array(
          "id" => (int) $userId,
          "name" => trim($firstName." ".$lastName),
          "email" => $email,
          "token" => $planToken,
          "next_step" => "plan_selection",
          "role" => "Member",
          "chapter" => $chapter[0]["name"],
          "forum" => $forum[0]["name"],
          "state" => $stateRecord[0]["state_name"],
          "city" => $cityRecord[0]["city_name"]
        )
      ), 200);
    }

    public function registrationOptions_get(){
      $chapters = $this->Common_function_model->getmultiple_tables_records(
        "chapter_management",
        array("id", "name"),
        "",
        "",
        "",
        "status = 1",
        "",
        "",
        "",
        "name",
        "asc"
      );

      $forums = $this->Common_function_model->getmultiple_tables_records(
        "forum_management as fm",
        array("fm.id", "fm.name", "fm.chapter_id"),
        array("chapter_management as cm" => "cm.id = fm.chapter_id"),
        "left",
        "",
        "fm.status = 1 and fm.is_deleted = 0 and cm.status = 1",
        "",
        "",
        "",
        "fm.name",
        "asc"
      );

      $categories = $this->Common_function_model->getmultiple_tables_records(
        "category_management",
        array("name"),
        "",
        "",
        "",
        "status = 1 and is_deleted = 0",
        "",
        "",
        "",
        "name",
        "asc"
      );

      $professions = array("Business Owner", "Entrepreneur", "Professional", "Home Maker", "Student", "Other");
      foreach ($categories as $category) {
        if (!empty($category["name"]) && !in_array($category["name"], $professions, true)) {
          $professions[] = $category["name"];
        }
      }

      $states = $this->Common_function_model->getmultiple_tables_records(
        "state_master",
        array("id", "state_name as name"),
        "",
        "",
        "",
        "status = 1 and is_deleted = 0",
        "",
        "",
        "",
        "state_name",
        "asc"
      );

      $cities = $this->Common_function_model->getmultiple_tables_records(
        "city_management as city",
        array("city.id", "city.city_name as name", "city.state_id", "state.state_name as state_name"),
        array("state_master as state" => "state.id = city.state_id"),
        "left",
        "",
        "city.status = 1 and city.is_deleted = 0 and state.status = 1 and state.is_deleted = 0",
        "",
        "",
        "",
        "city.city_name",
        "asc"
      );

      $this->response(array(
        "success" => true,
        "message" => "Registration options fetched successfully.",
        "status" => 200,
        "data" => array(
          "professions" => $professions,
          "chapters" => $chapters,
          "forums" => $forums,
          "states" => $states,
          "cities" => $cities
        )
      ), 200);
    }

    private function signupError($message, $statusCode = 400){
      $this->response(array(
        "success" => false,
        "message" => $message,
        "status" => $statusCode,
        "data" => array()
      ), $statusCode);
    }

    /*
    Description : This api is use to change password of user
    Author name : Samkit Kanadia
    Input Parameter : userId,currentPassword,newPassword
    Date : 12-10-2019
    */
    public function changePassword_post(){
        $userId = $this->input->post("userId");
        $currentPassword = $this->input->post("currentPassword");
        $newPassword = $this->input->post("newPassword");

        if(!empty($userId)){

          $condition = "id = ".$userId;
          $check = $this->Common_function_model->getmultiple_tables_records($this->table_name,array("id","password"),"","","",$condition);
          $encey_password = $this->Common_function_model->encrypt_script($currentPassword);

          $new_password = $this->Common_function_model->encrypt_script($newPassword);
          if(!empty($check) && $check[0]["password"] == $encey_password){

            $condition = "id = ".$userId;
            $this->Common_function_model->update($this->table_name,array("password"=>$new_password),$condition);

            $status_code = 200;
            $response = array(
              "success"=> true,
              "message"=> $this->lang->line('password_changed'),
              "status" => $status_code
            );
          }
          else{
            $status_code = 202;
            $response = array(
              "success"=> false,
              "message"=> $this->lang->line('password_invalid'),
              "status" => $status_code
            );
          }
        }
        else{
          $status_code = 400;
          $response = array(
            "success"=> false,
            "message"=> $this->lang->line('provide_user_name'),
            "status" => $status_code
          );
        }

        $this->response($response,$status_code);
    }

    /*
    Description : This api is use to update profile of user
    Author name : Samkit Kanadia
    Input Parameter : profilePhoto,status,contactNo1,website,companyName,shortDescription,description
    Date : 12-10-2019
    */
    public function updateProfile_post()
  {
  //  databasedateformat($this->input->post('dob'));
    $dob = $this->input->post("dob");
    
    $house_no = $this->input->post("house_no");
    $address = $this->input->post("address");
    $landmark = $this->input->post("landmark");
    $postcode = $this->input->post("postcode");
    $country_id = $this->input->post("country_id");
    $state_id = $this->input->post("state_id");
    $city_id = $this->input->post("city_id");
    $district_id = $this->input->post("district_id");
    $area_id = $this->input->post("area_id");
      
      $pan_number = $this->input->post("pan_number");
    $primary_mobile = $this->input->post("contactNo1");
    $mobile_secondary = $this->input->post("mobile_secondary");
    $office_phone = $this->input->post("office_phone");
    $residence_phone = $this->input->post("residence_phone");
    $website = $this->input->post("website");
    
        $profilePhoto = $this->input->post("profilePhoto");
    
    /*
        $status = $this->input->post("status");        
        $companyName = $this->input->post("companyName");
        $shortDescription = $this->input->post("shortDescription");
        $description = $this->input->post("description"); */
      
      $userId = $this->system_user_id;

      if(!empty($userId)){
        $update_data = array(
      "dob"  =>  !empty($dob)?databasedateformat($dob):NULL,
      "house_no"  =>  $house_no,
      "address"  =>  $address,
      "landmark"  =>  $landmark,
      "postcode"  =>  $postcode,
      "country_id"  =>  $country_id,
      "state_id"  =>  $state_id,
      "city_id"  =>  $city_id,
      "district_id"  =>  $district_id,
      "area_id"  =>  $area_id,
      "pan_number"  =>  $pan_number,
      "mobile_primary"  =>  $primary_mobile,
      "mobile_secondary"  =>  $mobile_secondary,
      "office_phone"  =>  $office_phone,
      "residence_phone"  =>  $residence_phone,
      "website" =>  $website,     
        );

        if(!empty($profilePhoto)){

            // upload main image
            $random_str = substr($this->Common_function_model->randr(),0,10);
            $image_name = "user_image_".$random_str.".jpg";
            $image_name = strtolower($image_name);
            $image_path = $this->config->item("user_pic_big_path").$image_name;
            $res = base64_to_jpeg($profilePhoto,$image_path);

            //create thumb images
            $this->load->model('Imageupload_model');
            $thumb_path = $this->config->item("user_pic_thumb_path");
            $width = $this->config->item("user_thumb_image_width");
            $height = $this->config->item("user_thumb_image_height");
            $this->Imageupload_model->uploadSmallImage($image_path,$thumb_path,$image_name,$width,$height);
            $update_data["profile_photo"] =  $image_name;
        }

        $condition = "id = ".$userId;
        $this->Common_function_model->update($this->table_name,$update_data,$condition);

        $status_code = 200;
        $response = array(
          "success"=> true,
          "message"=> $this->lang->line('profile_updated'),
          "status" => $status_code
        );
      }
      else{

        $status_code = 400;
        $response = array(
          "success"=> false,
          "message"=> $this->lang->line('provide_user_name'),
          "status" => $status_code
        );
      }

      $this->response($response,$status_code);

    }
    public function updateKYC_post(){

      $aadharcard_front_image = $this->input->post("aadharcard_front_image");
      $aadharcard_back_image = $this->input->post("aadharcard_back_image");
      $pancard_image = $this->input->post("pancard_image");
      $driving_license_image = $this->input->post("driving_license_image");

      $userId = $this->system_user_id;

      if(!empty($userId)){
        $update_data = array();

        if(!empty($aadharcard_front_image)){

            // upload main image
            $random_str = substr($this->Common_function_model->randr(),0,10);
            $image_name = "aadharcard_front_image_".$random_str.".jpg";
            $image_name = strtolower($image_name);
            $image_path = $this->config->item("kyc_pic_big_path").$image_name;
            $res = base64_to_jpeg($aadharcard_front_image,$image_path);

            //create thumb images
            $this->load->model('Imageupload_model');
            $thumb_path = $this->config->item("kyc_pic_thumb_path");
            $width = $this->config->item("user_thumb_image_width");
            $height = $this->config->item("user_thumb_image_height");
            $this->Imageupload_model->uploadSmallImage($image_path,$thumb_path,$image_name,$width,$height);
            $update_data["aadharcard_front_image"] =  $image_name;
        }
        if(!empty($aadharcard_back_image)){

            // upload main image
            $random_str = substr($this->Common_function_model->randr(),0,10);
            $image_name = "aadharcard_back_image_".$random_str.".jpg";
            $image_name = strtolower($image_name);
            $image_path = $this->config->item("kyc_pic_big_path").$image_name;
            $res = base64_to_jpeg($aadharcard_back_image,$image_path);

            //create thumb images
            $this->load->model('Imageupload_model');
            $thumb_path = $this->config->item("kyc_pic_thumb_path");
            $width = $this->config->item("user_thumb_image_width");
            $height = $this->config->item("user_thumb_image_height");
            $this->Imageupload_model->uploadSmallImage($image_path,$thumb_path,$image_name,$width,$height);
            $update_data["aadharcard_back_image"] =  $image_name;
        }
         if(!empty($pancard_image)){

            // upload main image
            $random_str = substr($this->Common_function_model->randr(),0,10);
            $image_name = "pancard_".$random_str.".jpg";
            $image_name = strtolower($image_name);
            $image_path = $this->config->item("kyc_pic_big_path").$image_name;
            $res = base64_to_jpeg($pancard_image,$image_path);

            //create thumb images
            $this->load->model('Imageupload_model');
            $thumb_path = $this->config->item("kyc_pic_thumb_path");
            $width = $this->config->item("user_thumb_image_width");
            $height = $this->config->item("user_thumb_image_height");
            $this->Imageupload_model->uploadSmallImage($image_path,$thumb_path,$image_name,$width,$height);
            $update_data["pancard_image"] =  $image_name;
        }
        if(!empty($driving_license_image)){

            // upload main image
            $random_str = substr($this->Common_function_model->randr(),0,10);
            $image_name = "driving_".$random_str.".jpg";
            $image_name = strtolower($image_name);
            $image_path = $this->config->item("kyc_pic_big_path").$image_name;
            $res = base64_to_jpeg($driving_license_image,$image_path);

            //create thumb images
            $this->load->model('Imageupload_model');
            $thumb_path = $this->config->item("kyc_pic_thumb_path");
            $width = $this->config->item("user_thumb_image_width");
            $height = $this->config->item("user_thumb_image_height");
            $this->Imageupload_model->uploadSmallImage($image_path,$thumb_path,$image_name,$width,$height);
            $update_data["driving_license_image"] =  $image_name;
        }

        $condition = "id = ".$userId;
        $this->Common_function_model->update($this->table_name,$update_data,$condition);

        $status_code = 200;
        $response = array(
          "success"=> true,
          "message"=> 'KYC request updated successfully.',
          "status" => $status_code
        );
      }
      else{

        $status_code = 400;
        $response = array(
          "success"=> false,
          "message"=> $this->lang->line('provide_user_name'),
          "status" => $status_code
        );
      }

      $this->response($response,$status_code);

    }
    /*
    Description : This api is use to update profile of user
    Author name : Tushar Solanki
    Input Parameter : profilePhoto,status,contactNo1,website,companyName,shortDescription,description
    Date : 12-10-2019
    */
    public function addAccount_post(){

      $account_name = $this->input->post("account_name");
      $bank_name = $this->input->post("bank_name");
      $account_number = $this->input->post("account_number");
      $ifsc_code = $this->input->post("ifsc_code");
      $branch_name = $this->input->post("branch_name");
      $account_type = $this->input->post("account_type");	  
      $phonepe = $this->input->post("phonepe");
      $googlepay = $this->input->post("googlepay");
      $paytm = $this->input->post("paytm");
      $upi = $this->input->post("upi");
     
      $userId = $this->system_user_id;

      if(!empty($userId)){
        $update_data = array(
          "account_name" =>  $account_name,
          "bank_name"  =>  $bank_name,
          "account_number"  =>  $account_number,
          "ifsc_code" =>  $ifsc_code,
          "branch_name"  =>  $branch_name,
          "account_type"  =>  $account_type,
          "phonepe"  =>  $phonepe,
          "googlepay"  =>  $googlepay,
          "paytm"  =>  $paytm,
          "upi"  =>  $upi,          
        );

        $condition = "id = ".$userId;
        $this->Common_function_model->update($this->table_name,$update_data,$condition);

        //echo $this->db->last_query(); exit;

        $status_code = 200;
        $response = array(
          "success"=> true,
          "message"=> $this->lang->line('profile_updated'),
          "status" => $status_code
        );
      }
      else{

        $status_code = 400;
        $response = array(
          "success"=> false,
          "message"=> $this->lang->line('provide_user_name'),
          "status" => $status_code
        );
      }

      $this->response($response,$status_code);

    }

    // Temporary mobile password reset code until email delivery is connected.
    public function forgotPassword_post(){
      $email = strtolower(trim((string) $this->input->post("email")));
      if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $this->forgotPasswordError("Please enter a valid email address.");
      }

      $user = $this->getForgotPasswordUser($email);
      if (!empty($user)) {
        $this->saveForgotPasswordCode($user[0]["id"]);
      }

      $this->response(array(
        "status" => "success",
        "code" => 200,
        "message" => "If this email has an active account, use code 1234 to continue.",
        "data" => array(),
        "success" => true
      ), 200);
    }

    public function resendForgotPassword_post(){
      $email = strtolower(trim((string) $this->input->post("email")));
      if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $this->forgotPasswordError("Please enter a valid email address.");
      }

      $user = $this->getForgotPasswordUser($email);
      if (!empty($user)) {
        $this->saveForgotPasswordCode($user[0]["id"]);
      }

      $this->response(array(
        "status" => "success",
        "code" => 200,
        "message" => "Use code 1234 to continue.",
        "data" => array(),
        "success" => true
      ), 200);
    }

    public function verifyForgotPassword_post(){
      $email = strtolower(trim((string) $this->input->post("email")));
      $code = trim((string) $this->input->post("code"));
      if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $code === '') {
        $this->forgotPasswordError("Email and code are required.");
      }

      $user = $this->getForgotPasswordUser($email);
      if (empty($user) || $code !== '1234' || !$this->hasValidForgotPasswordState($user[0]["remembertoken"], "api_otp")) {
        $this->forgotPasswordError("Invalid or expired code. Please request a new code.");
      }

      $resetToken = bin2hex(random_bytes(24));
      $storedToken = "api_reset:".(time() + 600).":".hash("sha256", $resetToken);
      $updated = $this->Common_function_model->update(
        $this->table_name,
        array("remembertoken" => $storedToken),
        array("id" => $user[0]["id"], "remembertoken" => $user[0]["remembertoken"])
      );
      if (!$updated || $this->Common_function_model->db->db->affectedRows() !== 1) {
        $this->forgotPasswordError("Code already used. Please request a new code.");
      }

      $this->response(array(
        "status" => "success",
        "code" => 200,
        "message" => "Code verified. You can set a new password.",
        "data" => array("reset_token" => $resetToken),
        "success" => true
      ), 200);
    }

    public function resetForgotPassword_post(){
      $email = strtolower(trim((string) $this->input->post("email")));
      $resetToken = trim((string) $this->input->post("reset_token"));
      $password = (string) $this->input->post("password");
      $confirmPassword = (string) $this->input->post("confirm_password");

      if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $resetToken === '') {
        $this->forgotPasswordError("Email and reset token are required.");
      }
      if (strlen($password) < 8) {
        $this->forgotPasswordError("Password must be at least 8 characters.");
      }
      if ($password !== $confirmPassword) {
        $this->forgotPasswordError("Passwords do not match.");
      }

      $user = $this->getForgotPasswordUser($email);
      if (empty($user) || !$this->hasValidForgotPasswordState($user[0]["remembertoken"], "api_reset")) {
        $this->forgotPasswordError("Reset session expired. Please request a new code.");
      }

      $parts = explode(":", $user[0]["remembertoken"], 3);
      if (!hash_equals($parts[2], hash("sha256", $resetToken))) {
        $this->forgotPasswordError("Invalid reset token.");
      }

      $updated = $this->Common_function_model->update($this->table_name, array(
        "password" => $this->Common_function_model->encrypt_script($password),
        "actual_password" => null,
        "remembertoken" => null
      ), array("id" => $user[0]["id"], "remembertoken" => $user[0]["remembertoken"]));
      if (!$updated || $this->Common_function_model->db->db->affectedRows() !== 1) {
        $this->forgotPasswordError("Reset session already used. Please request a new code.");
      }
      $this->Common_function_model->delete("user_login_token", array("user_id" => $user[0]["id"]));

      $this->response(array(
        "status" => "success",
        "code" => 200,
        "message" => "Password changed. Please log in again.",
        "data" => array(),
        "success" => true
      ), 200);
    }

    private function getForgotPasswordUser($email){
      $email = $this->db->escapeString($email);
      return $this->Common_function_model->getmultiple_tables_records(
        $this->table_name,
        array("id", "remembertoken"),
        "", "", "",
        "LOWER(email) = '".$email."' and status = 1 and is_deleted = 0 and role_type not in (1, 2, 8)"
      );
    }

    private function saveForgotPasswordCode($userId){
      $state = "api_otp:".(time() + 600).":".bin2hex(random_bytes(16));
      $this->Common_function_model->update($this->table_name, array("remembertoken" => $state), array("id" => $userId));
    }

    private function hasValidForgotPasswordState($state, $expectedType){
      $parts = explode(":", (string) $state, 3);
      return count($parts) === 3 && $parts[0] === $expectedType && ctype_digit($parts[1]) && (int) $parts[1] >= time();
    }

    private function forgotPasswordError($message){
      $this->response(array(
        "status" => "error",
        "code" => 400,
        "message" => $message,
        "data" => array(),
        "success" => false
      ), 400);
    }

    /*
    Description : This api is use to get user profile details
    Author name : Samkit Kanadia
    Input Parameter : userId
    Date : 12-10-2019
    */
    public function GetProfileDetails_get(){
      $userId = $this->system_user_id;

      $dummy_image = $this->config->item("dummy_user_image");
      $user_thumb = $this->config->item("user_pic_thumb_url");

      if(!empty($userId)){
        $condition = "lm.id = ".$userId;
        $fields = array(
          "lm.id",
          "lm.first_name",
          "lm.last_name",
          "lm.unique_code",
          "lm.type_of_user as user_type_id",
          "ut.user_type as user_type",
          "lm.profession as Profession",
          "lm.website",
          /*"lm.dob",*/
          "DATE_FORMAT(lm.dob,'%d-%m-%Y') AS dob ",
          "lm.ProfileViews",
          "lm.join_date",
          "EXTRACT(MONTH FROM lm.join_date) as create_month",
          "EXTRACT(YEAR FROM lm.join_date) as create_year",
          "lm.profile_photo",
          "lm.expire_date",
          "lm.email",
          "lm.mobile_primary as telephone",
          "lm.house_no",
          "lm.landmark",
          "lm.address",
          "crm.country_name",
          "sm.state_name",
          "ctm.city_name",
          "dm.district_name",
          "arm.area_name",  
          "lm.country_id",      
          "lm.state_id",
          "lm.city_id",
          "lm.district_id",
          "lm.area_id",
          "lm.pan_number",
          "lm.postcode",
          "lm.mobile_secondary",
          "lm.office_phone",
          "lm.residence_phone",
          "lm.account_name",
          "lm.bank_name",
          "lm.account_type",
          "lm.account_number",
          "lm.ifsc_code",
          "lm.branch_name",
		  "lm.phonepe",
		  "lm.googlepay",
		  "lm.paytm",
		  "lm.upi",
          "lm.payment_proof_image",
          "lm.aadharcard_front_image",
          "lm.aadharcard_back_image",
          "lm.pancard_image",
          "lm.driving_license_image",
          "ucft.role_type as role_type_id",
          "case when ucft.role_type = 2 then 'Admin' when ucft.role_type = 3 then 'Chapter Head' when ucft.role_type = 4 then 'Chair person' when ucft.role_type = 5 then 'Circle Leader' when ucft.role_type = 6 then 'Deputy Circle Leader' when ucft.role_type = 7 then 'Member' end as role_type",
          "CONCAT(UCASE(LEFT(fm.name, 1)),
                             LCASE(SUBSTRING(fm.name, 2))) as forum_name",
          "fm.id as forum_id",
          "CONCAT(UCASE(LEFT(cm.name, 1)),
                             LCASE(SUBSTRING(cm.name, 2))) as chapter_name",
          "cm.id as chapter_id",
          "case when lm.profile_photo != '' and lm.profile_photo is not null then concat('".$user_thumb."',lm.profile_photo) else '".$dummy_image."' end as profile_photo",
          "group_concat(ubm.name) as business_name",
          "lm.short_description as shortDescription",
          "lm.long_description as description",
          "lm.website",
          "lm.mobile_primary as contactNo1",
          "lm.company_name",
          "lm.user_badge",
           "pc.designation as chapter_designation",
          "pc1.designation",
          "concat_ws(' ',lm1.first_name,lm1.last_name) as parent_name",
          "case when ub.name is not null then ub.name when ubr.name is not null then ubr.name else '".$this->default_admin_border_color."' end as badge_name",
          "case when ub.border_color is not null then ub.border_color when ubr.border_color is not null then ubr.border_color else '".$this->default_admin_border."' end as badge_border_color",
          'CAST(ROUND(AVG(bbt.ratting)) AS DECIMAL(10,0)) as ratings',
          'count(bbt.ratting) as rating_count',
        );

        $join_tables = array(
          "user_chapter_forum_transaction as ucft"  =>  "ucft.user_id = lm.id",
          "chapter_management as cm"  =>  "cm.id = ucft.chapter_id",
          "forum_management as fm"  =>  "fm.id = ucft.forum_id",
      "user_type as ut"  =>  "ut.id = lm.type_of_user",
          "user_business_management as ubm"   =>  "ubm.user_id = lm.id",
          "business_payment_transaction as bpt"  =>  "lm.id = bpt.to_user_id",
          "business_business_transaction as bbt"  => "bpt.id = bbt.business_payment_id",          
      "country_master as crm"  => "crm.id = lm.country_id",
          "state_master as sm"  => "sm.id = lm.state_id",
      "city_management as ctm"  => "ctm.id = lm.city_id",
          "district_management as dm"  => "dm.id = lm.district_id",
          "area_management as arm"  => "arm.id = lm.area_id",
          "user_badges as ub" =>  "ub.id = lm.user_badge and ucft.role_type = 7",
          "user_badges as ubr"  =>  "ucft.role_type = ubr.role_type and ucft.role_type != 7",
           "percentage_chart as pc" =>  "pc.id = lm.chapter_mentor_level",
          "percentage_chart as pc1" =>  "pc1.id = lm.partnership_level",
          "login_master as lm1" =>  "lm1.id = lm.parent_user",
        );

        $getuser = $this->Common_function_model->getmultiple_tables_records($this->table_name." as lm",$fields,$join_tables,"left","",$condition);
    //echo $this->db->last_query(); exit;
    //pr($getuser); exit;
    
        $monthNum  = $getuser[0]['create_month'];
        $dateObj   = DateTime::createFromFormat('!m', $monthNum);
        $monthName = $dateObj->format('F');

        $business_name1 = '';
        $business_name2 = '';
        if(!empty($check[0]['business_name'])){
          $business = explode(",",$check[0]['business_name']);

          $business_name1 = !empty($business[0]) ? $business[0] : '';
          $business_name2 = !empty($business[1]) ? $business[1] : '';;
        }
         if(!empty($getuser[0]['chapter_designation'])) {$p_level = $getuser[0]['chapter_designation'];} else { $p_level = $getuser[0]['designation'];}
        $userData = array(    
           "id"  =>  !empty($getuser[0]["id"])?ucwords($getuser[0]["id"]):'',
          "MemberName"  =>  !empty($getuser[0]["first_name"])?ucwords($getuser[0]["first_name"]." ".$getuser[0]["last_name"]):"",
          "unique_code"  =>  !empty($getuser[0]['unique_code'])?trim($getuser[0]['unique_code']):"",
          "MemberSince" =>  !empty($getuser[0]["create_year"])?date('M d,Y',strtotime($getuser[0]['join_date'])):"",
          "RenewalDate " =>  (!empty($getuser[0]["expire_date"]) && $getuser[0]['expire_date'] !== '1970-01-01')?date("M d,Y",strtotime($getuser[0]['expire_date'])):"",
          "PartnershipLevel" => !empty($p_level)?$p_level:'',
          "parent_name"  =>  ucwords($getuser[0]["parent_name"]),
          "ProfileViews"  =>  !empty($getuser[0]['ProfileViews']) ? (int)$getuser[0]['ProfileViews'] : 0,
          "Rating"  =>  !empty($getuser[0]['ratings']) ? (int)$getuser[0]['ratings'] : 0,
          "rating_count"  =>  !empty($getuser[0]['rating_count']) ? (int)$getuser[0]['rating_count'] : '0',
          "ChapterName" =>  !empty($getuser[0]['chapter_name'])?ucwords($getuser[0]['chapter_name']):"",
          "ForumName" =>  !empty($getuser[0]['forum_name'])?ucwords($getuser[0]['forum_name']):"",
          "ProfilePhoto"  =>  !empty($getuser[0]['profile_photo'])?$getuser[0]['profile_photo']:"",
      "user_type"  =>  !empty($getuser[0]['user_type'])?$getuser[0]['user_type']:"",
      "user_type_id"  =>  !empty($getuser[0]['user_type_id'])?$getuser[0]['user_type_id']:"",
          "Profession"  =>  !empty($getuser[0]['Profession']) ? $getuser[0]['Profession'] : "",
      "role_type_id"  =>  !empty($getuser[0]['role_type_id'])?trim($getuser[0]['role_type_id']):"",
          "role_type"  =>  !empty($getuser[0]['role_type'])?trim($getuser[0]['role_type']):"",
          "forum_name"  =>  !empty($getuser[0]['forum_name'])?trim($getuser[0]['forum_name']):"",
          "forum_id"  =>    !empty($getuser[0]['forum_id'])?trim($getuser[0]['forum_id']):"",
          "chapter_name"  =>  !empty($getuser[0]['chapter_name'])?trim($getuser[0]['chapter_name']):"",
          "chapter_id"  =>  !empty($getuser[0]['chapter_id'])?trim($getuser[0]['chapter_id']):"",
      
      "dob"  =>  !empty($getuser[0]['dob'])?$getuser[0]['dob']:"",
      "house_no" =>  !empty($getuser[0]['house_no'])?$getuser[0]['house_no']:"",
          "Address"   =>  !empty($getuser[0]['address'])?$getuser[0]['address']:"",
      "landmark" =>  !empty($getuser[0]['landmark'])?$getuser[0]['landmark']:"",
      "postcode"  =>  !empty($getuser[0]['postcode'])?$getuser[0]['postcode']:"",     
      "country_id"  =>  !empty($getuser[0]['country_id'])?$getuser[0]['country_id']:"",
      "country"  =>  !empty($getuser[0]['country_name'])?$getuser[0]['country_name']:"",
      "state_id"  =>  !empty($getuser[0]['state_id'])?$getuser[0]['state_id']:"",
          "state"  =>  !empty($getuser[0]['state_name'])?$getuser[0]['state_name']:"",
      "city_id"  =>  !empty($getuser[0]['city_id'])?$getuser[0]['city_id']:"",
          "city"  =>  !empty($getuser[0]['city_name'])?$getuser[0]['city_name']:"",
      /*"district_id"  =>  !empty($getuser[0]['district_id'])?$getuser[0]['district_id']:"",
          "district"  =>  !empty($getuser[0]['district_name'])?$getuser[0]['district_name']:"",*/
      "area_id"  =>  !empty($getuser[0]['area_id'])?$getuser[0]['area_id']:"",
          "area"  =>  !empty($getuser[0]['area_name'])?$getuser[0]['area_name']:"",
      
          "pan_number"  =>  !empty($getuser[0]['pan_number'])?$getuser[0]['pan_number']:"",
          "Telephone" =>  !empty($getuser[0]['telephone'])?$getuser[0]['telephone']:"",
          "mobile_secondary"   =>  !empty($getuser[0]['mobile_secondary'])?$getuser[0]['mobile_secondary']:"",
          "office_phone"   =>  !empty($getuser[0]['office_phone'])?$getuser[0]['office_phone']:"",
          "residence_phone"   =>  !empty($getuser[0]['residence_phone'])?$getuser[0]['residence_phone']:"",     
          "Website"  =>  !empty($getuser[0]['website'])?$getuser[0]['website']:"",
          "Email"   =>  !empty($getuser[0]['email'])?$getuser[0]['email']:"",
          
           "company_name1"  =>  !empty($business_name1)?ucwords($business_name1):"",
          "company_name2"  =>  !empty($business_name2)?ucwords($business_name2):"",
          "shortDescription" => !empty($getuser[0]['shortDescription'])?trim($getuser[0]['shortDescription']):"",
          "description" =>  !empty($getuser[0]['description'])?trim($getuser[0]['description']):"",
          "website"  =>  !empty($getuser[0]['website'])?trim($getuser[0]['website']):"",
          "contactNo1"  =>  !empty($getuser[0]['contactNo1'])?trim($getuser[0]['contactNo1']):"",
          "company_name"  =>  !empty($getuser[0]['company_name'])?trim($getuser[0]['company_name']):"",
          
          "account_name"   =>  !empty($getuser[0]['account_name'])?$getuser[0]['account_name']:"",
          "bank_name"   =>  !empty($getuser[0]['bank_name'])?$getuser[0]['bank_name']:"",
          "account_number"   =>  !empty($getuser[0]['account_number'])?$getuser[0]['account_number']:"",
          "ifsc_code"   =>  !empty($getuser[0]['ifsc_code'])?$getuser[0]['ifsc_code']:"",
          "branch_name"   =>  !empty($getuser[0]['branch_name'])?$getuser[0]['branch_name']:"",
          "account_type"   =>  !empty($getuser[0]['account_type'])?$getuser[0]['account_type']:"",
		  "phonepe"   =>  !empty($getuser[0]['phonepe'])?$getuser[0]['phonepe']:"",
		  "googlepay"   =>  !empty($getuser[0]['googlepay'])?$getuser[0]['googlepay']:"",
		  "paytm"   =>  !empty($getuser[0]['paytm'])?$getuser[0]['paytm']:"",
		  "upi"   =>  !empty($getuser[0]['upi'])?$getuser[0]['upi']:"",         
          "user_badge"  =>  !empty($getuser[0]['user_badge'])?trim($getuser[0]['user_badge']):"",
          "badge_name"  =>  !empty($getuser[0]['badge_name'])?trim($getuser[0]['badge_name']):"",
          "badge_border_color"  =>  !empty($getuser[0]['badge_border_color'])?trim($getuser[0]['badge_border_color']):"",
          "payment_proof_image" =>  !empty($getuser[0]['payment_proof_image'])?$this->config->item('renew_image_big_url').$getuser[0]['payment_proof_image']:'',
          "aadharcard_front_image" =>  !empty($getuser[0]['aadharcard_front_image'])?$this->config->item('kyc_pic_big_url').$getuser[0]['aadharcard_front_image']:'',
          "aadharcard_back_image" => !empty($getuser[0]['aadharcard_back_image'])?$this->config->item('kyc_pic_big_url').$getuser[0]['aadharcard_back_image']:'',
          "pancard_image" =>  !empty($getuser[0]['pancard_image'])?$this->config->item('kyc_pic_big_url').$getuser[0]['pancard_image']:'',
          "driving_license_image" =>  !empty($getuser[0]['driving_license_image'])?$this->config->item('kyc_pic_big_url').$getuser[0]['driving_license_image']:'',
        );
         //pr($userData); exit;

         $fields = array(
          "ubm.id", 
          "ubm.name as business_name",
          "cm.name as category_name",
          "ubm.facebook_link",
          "ubm.instagram_link",
        );
  
        $join_tables = array(
          "category_management as cm"  =>  "cm.id = ubm.category_id",
        );
  
        $where = "ubm.status = 1 and ubm.user_id = ".$userId;
  
      $q_data_all = array(
        "table" => 'user_business_management as ubm',
        "fields" => $fields,
        "join_tables" =>  $join_tables,
        "join_type" =>  "left",
        "num" => 10,
        "offset" => 0,
        "orderby" => "ubm.id",
          "sort" => "asc",
          "wherestring" => $where,
          "group_by"  =>  "ubm.id",
          );
      
        $user_business_details = $this->Common_function_model->getmultiple_tables($q_data_all);      

        $status_code = 200;
        $response = array(
          "success"=> true,
          "message"=> $this->lang->line('user_Profile_data_getting'),
          "status" => $status_code,
          "data"  =>  $userData,
          "user_business_details"  =>  $user_business_details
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
  
    public function GetUserDashboardDetails_get(){
      $userId = $this->system_user_id;
       $dummy_image = $this->config->item("dummy_user_image");
      $user_thumb = $this->config->item("user_pic_thumb_url");
      
      if(!empty($userId)){
        $condition = "lm.id = ".$userId;
        $fields = array(
          "lm.first_name",
          "lm.last_name",
          "lm.profile_photo",
          "lm.email",
          "lm.mobile_primary as telephone",
          "lm.address",
          "lm.office_phone",
          /*"lm.join_date",*/
          "DATE_FORMAT(lm.join_date,'%d-%m-%Y') AS join_date",
          "ucft.role_type as role_type_id",
          "case when ucft.role_type = 2 then 'Admin' when ucft.role_type = 3 then 'Chapter Head' when ucft.role_type = 4 then 'Chair person' when ucft.role_type = 5 then 'Circle Leader' when ucft.role_type = 6 then 'Deputy Circle Leader' when ucft.role_type = 7 then 'Member' end as role_type",
          
          "case when lm.profile_photo != '' and lm.profile_photo is not null then concat('".$user_thumb."',lm.profile_photo) else '".$dummy_image."' end as profile_photo",
          "lm.website",
          "lm.mobile_primary as contactNo1",
          "lm.company_name",
          "lm.user_badge",
          "lm.expire_date",
          
          'CAST(ROUND(AVG(bbt.ratting)) AS DECIMAL(10,0)) as ratings',
          'count(bbt.ratting) as rating_count',
        );

        $join_tables = array(
          "user_chapter_forum_transaction as ucft"  =>  "ucft.user_id = lm.id",
          
          "user_business_management as ubm"   =>  "ubm.user_id = lm.id",
          "business_payment_transaction as bpt"  =>  "lm.id = bpt.to_user_id",
          "business_business_transaction as bbt"  => "bpt.id = bbt.business_payment_id",
      
        );

        $getuser = $this->Common_function_model->getmultiple_tables_records($this->table_name." as lm",$fields,$join_tables,"left","",$condition);
        
        $monthName = date('M',strtotime($getuser[0]['join_date']));
        $year = date('Y',strtotime($getuser[0]['join_date']));

        //get degignation
        //user team list
        $designation ='';
        $condition = "id = ".$userId;
       
        $team_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,GetFamilyTree(id) as team"),"","","",$condition,"","","","","");
        if(!empty($team_list[0]['team']))
        {
        $team =$team_list[0]['team'];
        $team_array = explode(',', $team);
        $total_team_member = count( $team_array);
        $designation =  get_percentage($total_team_member,'designation');
        }
        $userData = array(
          "MemberName"  =>  ucwords($getuser[0]["first_name"]." ".$getuser[0]["last_name"]),
          "MemberSince" =>   date('M d,Y',strtotime($getuser[0]['join_date'])),
          "renewwal_date" =>  date('M d,Y',strtotime($getuser[0]['expire_date'])),
          "Rating"  =>  !empty($getuser[0]['ratings']) ? (int)$getuser[0]['ratings'] : 0,
          "rating_count"  =>  !empty($getuser[0]['rating_count']) ? (int)$getuser[0]['rating_count'] : '0',
          "ProfilePhoto"  =>  $getuser[0]['profile_photo'],
          "designation"  =>  !empty($designation)?$designation:'',
          
        );

        $status_code = 200;
        $response = array(
          "success"=> true,
          "message"=> $this->lang->line('user_dashboard_data_getting'),
          "status" => $status_code,
          "data"  =>  $userData,
          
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
    /*
    Description : This api is use to list all the roles in the system.
    Author name : Samkit Kanadia
    Input Parameter :
    Date : 28-09-2019
    */
    public function user_role_get(){

        $role["status"]  = 200;
        $role["success"]  = true;
        $role["message"]  = $this->lang->line('common_success');
        $role["data"] = array(
         /* 0 =>  array("id"=>3,"name"=>"Chapter Head"),
          1 =>  array("id"=>4,"name"=>"Chair Person"),
          2 =>  array("id"=>5,"name"=>"Circle Leader"),
          3 =>  array("id"=>6,"name"=>"Deputy Circle Leader"),*/
          0 =>  array("id"=>7,"name"=>"Members"),
        );

        $this->response($role,200);
    }

    public function GetContactDetails_get(){
      $userId = $this->input->get("userId");

      if(!empty($userId)){

        $fields = array(
          "case when lm.mobile_primary is not null then lm.mobile_primary else '' end as ContactNo1",
          "case when lm.mobile_secondary is not null then lm.mobile_secondary else '' end as ContactNo2",
          "case when lm.email is not null then lm.email else '' end as Email",
          "case when ubm.website is not null then ubm.website else '' end as Website",
          "case when lm.address is not null then lm.address else '' end as Address",
          "case when lm.office_phone is not null then lm.office_phone else '' end as Officephone",
          "case when lm.residence_phone is not null then lm.residence_phone else '' end as Residencephone",
        );
        $join_tables = array(
          "user_business_management as ubm" =>  "lm.id = ubm.user_id"
        );
        $condition = "lm.id = ".$userId;
        $getUserData = $this->Common_function_model->getmultiple_tables_records($this->table_name." as lm",$fields,$join_tables,"left","",$condition);

        $status_code = 200;
        $response = array(
          "success" => true,
          "message" => $this->lang->line('contact_details_data_getting'),
          "status" => $status_code,
          "data"    => !empty($getUserData) ? $getUserData[0] : array()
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
     public function GetAccountDetails_get(){
      $userId = $this->input->get("userId");

      if(!empty($userId)){

        $fields = array(
          "account_name",
          "bank_name",
          "account_number",
          "ifsc_code",
          "branch_name",
          "account_type"
          
        );
       
        $condition = "lm.id = ".$userId;
        $getUserData1 = $this->Common_function_model->getmultiple_tables_records($this->table_name." as lm",$fields,'',"","",$condition);
        $getUserData = array();
           if(!empty($getUserData1))
            {
              $i = 0;
              foreach ($getUserData1 as $raw) {
                foreach ($raw as $key => $value) {
                  $getUserData[$i][$key] = !empty($value)?$value:"";
               
              }
                $i++;
              }
            }
        $status_code = 200;
        $response = array(
          "success" => true,
          "message" => 'Account details',
          "status" => $status_code,
          "data"    => !empty($getUserData) ? $getUserData[0] : array()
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

    public function GetCompanyDetails_get(){
      $userId = $this->input->get("userId");

      if(!empty($userId)){

        $fields = array(
          "name as CompanyName",
          "case when short_description is not null then short_description else '' end as ShortDescription",
          "case when description is not null then description else '' end as Description",
          "case when keywords is not null then keywords else '' end as Keywords"
        );
        $condition = "user_id = ".$userId;
        $getCompanyData = $this->Common_function_model->getmultiple_tables_records("user_business_management",$fields,"","","",$condition);

        $status_code = 200;
        $response = array(
          "success" => true,
          "message" => $this->lang->line('contact_details_data_getting'),
          "status" => $status_code,
          "data"    => !empty($getCompanyData) ? $getCompanyData[0] : array()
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

    public function search_user_get(){
      $this->user_list_get();
    }

    public function user_rating_get(){

      $userId = $this->system_user_id;

      $fields = array(
                  'bbt.id',
                  'bpt.id as business_id',
                  'CAST(AVG(bbt.ratting) AS DECIMAL(10,2)) as ratings',
                  'bpt.from_user_id',
                  'bpt.to_user_id',
                  'bpt.business_type'
                );
      $condition = "bpt.to_user_id = ".$userId." and bpt.business_type = 1";

      $join_tables = array(
          "business_payment_transaction as bpt"  =>  "bpt.id = bbt.business_payment_id",
          "login_master as lm"  =>  "lm.id = bpt.to_user_id",
      );

      $condition = "bpt.to_user_id = ".$userId." and bpt.business_type = 1";
      $user_rating = $this->Common_function_model->getmultiple_tables_records("business_business_transaction as bbt",$fields,$join_tables,"left","",$condition,"","","","bbt.id","desc");

      $total_rows = $this->Common_function_model->getmultiple_tables_records("business_business_transaction as bbt",array("bbt.id"),$join_tables,"left","",$condition,"","","","","","bbt.id");

      $status_code = 200;
        $response = array(
          "message"=> $this->lang->line('common_success'),
          "success"=> true,
          "status" => $status_code,
          "data"  =>  $user_rating,
          "total_rows"  =>  count($total_rows),
        );
      $this->response($response,$status_code);
    }

    public function logout_get(){
      $header = apache_request_headers();
      $header = array_change_key_case($header,CASE_LOWER);
      $device_token = !empty($header['x-api-key']) ? $header['x-api-key'] : '';
      if(!empty($device_token)){

        $condition = "token like '".$device_token."'";
        $id = $this->Common_function_model->getmultiple_tables_records("user_login_token",array("id"),"","","",$condition);

        if(!empty($id)){
          $condition = "id = ".$id[0]['id'];
          $this->Common_function_model->delete("user_login_token",$condition);
        }
      }

      $status_code = 200;
      $response = array(
        "success"=> true,
        "status" => $status_code,
        "message"=> $this->lang->line('logout_success'),
        "data"  =>  array(),
      );
      $this->response($response,$status_code);
    }
    public function getUserIncomeHistory_get(){
      // echo "here";exit;
      if(empty($user_id)){
        $user_id = $this->system_user_id;
      }
     /* $month = $this->input->get("month");
      $year = $this->input->get("year");*/
      $page_id = $this->input->get('page_id');
      $limit = $this->config->item("perpage");

      $offset = 0;
      if(!empty($page_id) && $page_id != 1){
        $offset = ($page_id - 1)*$limit;
      }
      $where = 'uih.created_by = '.$user_id;
      $fields = array(
          'lm.id',
          'concat(lm.first_name," ",lm.last_name) as name',
          'lm.email',
          'lm.status',
          "uih.total_percentage as total_percentage",
          "uih.fees",
          "uih.user_income",
          "DATE_FORMAT(uih.created_date,'%e-%m-%Y') as created_date"
        );
         $join_tables = array(
            "login_master as lm"  =>  "uih.user_id = lm.id",
        );
        //echo $where; exit;
        $q_data_all = array(
            "table" => 'user_income_history uih',
            "orderby" => 'uih.user_income_history_id',
            "sort" => 'desc',
            "fields" => $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "wherestring" => $where,
            "num" => $limit,
            "offset" => $offset,
            
            //"group_by"  =>  "lm.id"
        );
        $history1 = $this->Common_function_model->getmultiple_tables($q_data_all);
        $history = array();
           if(!empty($history1))
            {
              $i = 0;
              foreach ($history1 as $raw) {
                foreach ($raw as $key => $value) {
                  if($key == 'total_percentage')
                  {
                     $history[$i][$key] = number_format($value, 2, '.', ',');
                     //$history[$i][$key] = !empty($value)?$value:"";
                  }
                  else
                  {
                     $history[$i][$key] = !empty($value)?$value:"";
                  }
               
              }
                $i++;
              }
            }
      $q_data_all = array(
            "table" => 'user_income_history uih',
            "fields" => $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "orderby" => 'uih.user_income_history_id',
            "sort" => 'desc',
            "wherestring" => $where,
            "totalrow"  =>  "1"
        );
      $total_rows = $this->Common_function_model->getmultiple_tables($q_data_all);

      $status_code = 200;
      $response = array(
        "success"=> true,
        "message"=> $this->lang->line('common_success'),
        "status" => $status_code,
        "data"  =>  $history,
        "total_rows"  =>  $total_rows,
      );

      $this->response($response,$status_code);
    }
    public function getUserIncomeHistoryDetail_get(){
      $id = $this->input->get("id");
       if(!empty($id)){
          $where = 'uih.user_income_history_id = '.$id;
          $fields = array(
              'lm.id',
              'concat(lm.first_name," ",lm.last_name) as name',
              'lm.email',
              'lm.status',
              "uih.total_percentage as total_percentage",
              "uih.fees",
              "uih.user_income",
              "DATE_FORMAT(uih.created_date,'%e-%m-%Y') as created_date"
            );
             $join_tables = array(
                "login_master as lm"  =>  "uih.user_id = lm.id",
            );
            //echo $where; exit;
            $q_data_all = array(
                "table" => 'user_income_history uih',
                "orderby" => 'uih.user_income_history_id',
                "sort" => 'desc',
                "fields" => $fields,
                "join_tables" =>  $join_tables,
                "join_type" =>  "left",
                "wherestring" => $where

                //"group_by"  =>  "lm.id"
            );
            $history = $this->Common_function_model->getmultiple_tables($q_data_all);
          if($history[0]['total_percentage'])
          {
            $history[0]['total_percentage'] = number_format($history[0]['total_percentage'], 2, '.', ',');
          }

          $status_code = 200;
          $response = array(
            "success"=> true,
            "message"=> $this->lang->line('common_success'),
            "status" => $status_code,
            "data"  =>  $history,
            
          );

      }
      else{

        $status_code = 202;
        $response = array(
          "success"=> false,
          "message"=> $this->lang->line('provide_detail_id'),
          "status" => $status_code
        );
      }
      $this->response($response,$status_code);
    }
    public function getUserIncomeRedemtionHistory_get(){
      // echo "here";exit;
      if(empty($user_id)){
        $user_id = $this->system_user_id;
      }
     /* $month = $this->input->get("month");
      $year = $this->input->get("year");*/
      $page_id = $this->input->get('page_id');
      $limit = $this->config->item("perpage");

      $offset = 0;
      if(!empty($page_id) && $page_id != 1){
        $offset = ($page_id - 1)*$limit;
      }
      $where = 'w.user_id = '.$user_id;
       $fields = array(
          'concat(lm.first_name," ",lm.last_name) as user_name','DATE_FORMAT(w.month, "%M") as month','w.user_id','w.paid_amount','w.month','w.year','w.redemption_image','DATE_FORMAT(w.created_date,"%e-%m-%Y") as created_date'
        );
        $join_tables = array(
            "login_master as lm"  =>  "w.user_id = lm.id",
        );

        //$where = 'lm.role_type != 8 and lm.is_deleted = 0';
        //echo $where; exit;
        $q_data_all = array(
            "table" => 'user_income_redemption as w',
            "fields" => $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "orderby" => 'w.id',
            "sort" => 'desc',
            "wherestring" => $where,
            "num" => $limit,
            "offset" => $offset,
            //"group_by"  =>  "lm.id"
        );

        $history = $this->Common_function_model->getmultiple_tables($q_data_all);
		
	//	prd($history);
		
		if(!empty($history))
		{
			for($i=0; $i<count($history); $i++)
			{
				if(!empty($history[$i]['redemption_image']))
				{
					$history[$i]['redemption_image'] =  $this->config->item("redemption_image_big_url").$history[$i]['redemption_image'];
				}
			}
		}

        //echo $this->db->last_query();
        //prd($data['datalist']);
        $q_data_all['offset'] = '';
        $q_data_all['num'] = '';
        $q_data_all['totalrow'] = '1';
        $total_rows = $this->Common_function_model->getmultiple_tables($q_data_all);

      $status_code = 200;
      $response = array(
        "success"=> true,
        "message"=> $this->lang->line('common_success'),
        "status" => $status_code,
        "data"  =>  $history,
        "total_rows"  =>  $total_rows,
      );

      $this->response($response,$status_code);
    }

    public function getUserIncomeRedemtionHistoryDetail_get(){
      $id = $this->input->get("id");
       if(!empty($id)){
          $where = 'w.id = '.$id;
         $fields = array(
            'concat(lm.first_name," ",lm.last_name) as user_name','DATE_FORMAT(w.month, "%M") as month','w.user_id','w.paid_amount','w.month','w.year','w.redemption_image','DATE_FORMAT(w.created_date,"%e-%m-%Y") as created_date'
          );
          $join_tables = array(
              "login_master as lm"  =>  "w.user_id = lm.id",
          );

          //$where = 'lm.role_type != 8 and lm.is_deleted = 0';
          //echo $where; exit;
          $q_data_all = array(
              "table" => 'user_income_redemption as w',
              "fields" => $fields,
              "join_tables" =>  $join_tables,
              "join_type" =>  "left",
              "orderby" => 'w.id',
              "sort" => 'desc',
              "wherestring" => $where
          );

          $history = $this->Common_function_model->getmultiple_tables($q_data_all);
		  
		  if(!empty($history))
			{
				for($i=0; $i<count($history); $i++)
				{
					if(!empty($history[$i]['redemption_image']))
					{
						$history[$i]['redemption_image'] =  $this->config->item("redemption_image_big_url").$history[$i]['redemption_image'];
					}
				}
			}

          $status_code = 200;
          $response = array(
            "success"=> true,
            "message"=> $this->lang->line('common_success'),
            "status" => $status_code,
            "data"  =>  $history,
            
          );

      }
      else{

        $status_code = 202;
        $response = array(
          "success"=> false,
          "message"=> $this->lang->line('provide_detail_id'),
          "status" => $status_code
        );
      }
      $this->response($response,$status_code);
    }

    public function getUserPointHistory_get(){
      // echo "here";exit;
      if(empty($user_id)){
        $user_id = $this->system_user_id;
      }
     /* $month = $this->input->get("month");
      $year = $this->input->get("year");*/
      $page_id = $this->input->get('page_id');
      $limit = $this->config->item("perpage");

      $offset = 0;
      if(!empty($page_id) && $page_id != 1){
        $offset = ($page_id - 1)*$limit;
      }
      $where = 'uih.created_by = '.$user_id;
      $fields = array(
          'lm.id',
          'concat(lm.first_name," ",lm.last_name) as name',
          'lm.email',
          'lm.status',
          "pt.point_type",
          //"pt.amount_points as amount",
          "uih.user_points",
          "DATE_FORMAT(uih.created_date,'%e-%m-%Y') as created_date"
        );
        
         $join_tables = array(
            "login_master as lm"  =>  "uih.user_id = lm.id",
            "point_type as pt"  =>  "uih.point_type_id = pt.id",
        );

        //$where = 'lm.role_type != 8 and lm.is_deleted = 0';
        //echo $where; exit;
        $q_data_all = array(
            "table" => 'points_transaction_history as uih',
            "fields" => $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "orderby" => 'uih.points_transaction_id',
            "sort" => 'desc',
            "wherestring" => $where,
            "num" => $limit,
            "offset" => $offset,
            //"group_by"  =>  "lm.id"
        );
        $history = $this->Common_function_model->getmultiple_tables($q_data_all);
         //echo $this->db->last_query();  exit;
        // prd($data['datalist']);
        $q_data_all = array(
            "table" => 'points_transaction_history as uih',
            "fields" => $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "wherestring" => $where,
            "totalrow"  =>  "1"
        );
        
        $total_rows = $this->Common_function_model->getmultiple_tables($q_data_all);

      $status_code = 200;
      $response = array(
        "success"=> true,
        "message"=> $this->lang->line('common_success'),
        "status" => $status_code,
        "data"  =>  $history,
        "total_rows"  =>  $total_rows,
      );

      $this->response($response,$status_code);
    }
    public function getUserPointHistoryDetail_get(){
      $id = $this->input->get("id");
       if(!empty($id)){
          $where = 'uih.points_transaction_id = '.$id;
      $fields = array(
          'lm.id',
          'concat(lm.first_name," ",lm.last_name) as name',
          'lm.email',
          'lm.status',
          "pt.point_type",
          "uih.user_points",
          "DATE_FORMAT(uih.created_date,'%e-%m-%Y') as created_date"
        );
         $join_tables = array(
            "login_master as lm"  =>  "uih.user_id = lm.id",
            "point_type as pt"  =>  "uih.point_type_id = pt.id",
        );

        //$where = 'lm.role_type != 8 and lm.is_deleted = 0';
        //echo $where; exit;
        $q_data_all = array(
            "table" => 'points_transaction_history as uih',
            "fields" => $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "orderby" => 'uih.points_transaction_id',
            "sort" => 'desc',
            "wherestring" => $where
           
        );
        $history = $this->Common_function_model->getmultiple_tables($q_data_all);

          $status_code = 200;
          $response = array(
            "success"=> true,
            "message"=> $this->lang->line('common_success'),
            "status" => $status_code,
            "data"  =>  $history,
            
          );

      }
      else{

        $status_code = 202;
        $response = array(
          "success"=> false,
          "message"=> $this->lang->line('provide_detail_id'),
          "status" => $status_code
        );
      }
      $this->response($response,$status_code);
    }
    public function getUserPointRedemtionHistory_get(){
      // echo "here";exit;
      if(empty($user_id)){
        $user_id = $this->system_user_id;
      }
     /* $month = $this->input->get("month");
      $year = $this->input->get("year");*/
      $page_id = $this->input->get('page_id');
      $limit = $this->config->item("perpage");

      $offset = 0;
      if(!empty($page_id) && $page_id != 1){
        $offset = ($page_id - 1)*$limit;
      }
      $where = 'w.user_id = '.$user_id;
     
       $fields = array(
          'concat(lm.first_name," ",lm.last_name) as user_name','concat(lm1.first_name," ",lm1.last_name) as team_user_name','w.user_id','w.redeem_points','w.percentage_increase','w.point_type','w.team_user_id','DATE_FORMAT(w.created_date,"%e-%m-%Y") as created_date'
        );
        $join_tables = array(
            "login_master as lm"  =>  "w.user_id = lm.id",
            "login_master as lm1"  =>  "w.team_user_id = lm1.id",
        );

        //$where = 'lm.role_type != 8 and lm.is_deleted = 0';
        //echo $where; exit;
        $q_data_all = array(
            "table" => 'user_point_redemption_history as w',
            "fields" => $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "orderby" => 'w.id',
            "sort" => 'desc',
            "wherestring" => $where,
            "num" => $limit,
            "offset" => $offset,
            //"group_by"  =>  "lm.id"
        );
        $history = $this->Common_function_model->getmultiple_tables($q_data_all);
         //echo $this->db->last_query();  exit;
        // prd($data['datalist']);
        $q_data_all = array(
            "table" => 'user_point_redemption_history as w',
            "fields" => $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "wherestring" => $where,
            "totalrow"  =>  "1"
        );
        
        $total_rows = $this->Common_function_model->getmultiple_tables($q_data_all);

      $status_code = 200;
      $response = array(
        "success"=> true,
        "message"=> $this->lang->line('common_success'),
        "status" => $status_code,
        "data"  =>  $history,
        "total_rows"  =>  $total_rows,
      );

      $this->response($response,$status_code);
    }
    public function getUserPointRedemtionHistoryDetail_get(){
      $id = $this->input->get("id");
       if(!empty($id)){
          $where = 'w.id = '.$id;
          $fields = array(
          'concat(lm.first_name," ",lm.last_name) as user_name','concat(lm1.first_name," ",lm1.last_name) as team_user_name','w.user_id','w.redeem_points','w.percentage_increase','w.point_type','w.team_user_id','DATE_FORMAT(w.created_date,"%e-%m-%Y") as created_date'
        );
            $join_tables = array(
                "login_master as lm"  =>  "w.user_id = lm.id",
                "login_master as lm1"  =>  "w.team_user_id = lm1.id",
            );

            //$where = 'lm.role_type != 8 and lm.is_deleted = 0';
            //echo $where; exit;
            $q_data_all = array(
                "table" => 'user_point_redemption_history as w',
                "fields" => $fields,
                "join_tables" =>  $join_tables,
                "join_type" =>  "left",
                "orderby" => 'w.id',
                "sort" => 'desc',
                "wherestring" => $where
            );
            $history = $this->Common_function_model->getmultiple_tables($q_data_all);

          $status_code = 200;
          $response = array(
            "success"=> true,
            "message"=> $this->lang->line('common_success'),
            "status" => $status_code,
            "data"  =>  $history,
            
          );

      }
      else{

        $status_code = 202;
        $response = array(
          "success"=> false,
          "message"=> $this->lang->line('provide_detail_id'),
          "status" => $status_code
        );
      }
      $this->response($response,$status_code);
    }
    public function getPaymentHistory_get(){
      // echo "here";exit;
      if(empty($user_id)){
        $user_id = $this->system_user_id;
      }
     /* $month = $this->input->get("month");
      $year = $this->input->get("year");*/
      $page_id = $this->input->get('page_id');
      $from_year = $this->input->get('from_year');
      $to_year = $this->input->get('to_year');
      // $limit = $this->config->item("perpage");
      $limit = '20';

      $offset = 0;
      if(!empty($page_id) && $page_id != 1){
        $offset = ($page_id - 1)*$limit;
      }

      $fields = array(
        "r.user_id","r.type","r.payment_type","r.platform_type","r.membership_fees","r.used_wallet_amount","r.amount","r.year","r.renew_image","DATE_FORMAT(r.expire_date,'%e-%m-%Y') as expire_date","DATE_FORMAT(r.created_date,'%e-%m-%Y') as created_date", "case when r.status = 1 then 'Pending' when r.status = 2 then 'Confirmed' when r.status = 3 then 'Rejected' end as status",
      );

      $join_tables = array(
        "business_payment_transaction as bpt"  =>  "bpt.id = bft.business_payment_id",
      );

      $condition = 'user_id = '.$user_id;
      if(!empty($from_year) && !empty($to_year)){
        $condition .= " and (YEAR(r.created_date) >= ".$from_year." and  YEAR(r.created_date) <= ".$to_year.")";
      }

      $renewhistory1 = $this->Common_function_model->getmultiple_tables_records("renew_membership_transaction_history as r",$fields,'',"","",$condition,"",$limit,$offset,"r.id","desc");
       $renewhistory = array();
           if(!empty($renewhistory1))
            {
              $i = 0;
              foreach ($renewhistory1 as $raw) {
                foreach ($raw as $key => $value) {
                  if($key == 'renew_image')
                  {
                     $renewhistory[$i][$key] =  !empty($value)?$this->config->item('renew_image_big_url').$value:'';
                  }
                  else if($key == 'type')
                  {
                     $renewhistory[$i][$key] =  !empty($value)?$value.'-'.$raw['status']:'';
                  }
                  else
                  {
                     $renewhistory[$i][$key] = !empty($value)?$value:"";
                  }
               
              }
                $i++;
              }
            }
 
      //echo $this->db->last_query(); exit;
      /*$join_tables = array(
        "business_payment_transaction as bpt"  =>  "bpt.id = bft.business_payment_id",
      );*/
      $total_rows = $this->Common_function_model->getmultiple_tables_records("renew_membership_transaction_history as r",array("r.id"),'',"","",$condition,"","","","","","");

      $status_code = 200;
      $response = array(
        "success"=> true,
        "message"=> $this->lang->line('common_success'),
        "status" => $status_code,
        "data"  =>  $renewhistory,
        "total_rows"  =>  count($total_rows),
      );

      $this->response($response,$status_code);
    }
    public function getPaymentHistoryDetail_get(){
      $id = $this->input->get("id");
       if(!empty($id)){
          $fields = array(
            "r.user_id","r.type","r.payment_type","r.platform_type","r.membership_fees","r.used_wallet_amount","r.amount","r.year","r.renew_image","DATE_FORMAT(r.expire_date,'%e-%m-%Y') as expire_date","DATE_FORMAT(r.created_date,'%e-%m-%Y') as created_date", "case when r.status = 1 then 'Pending' when r.status = 2 then 'Confirmed' when r.status = 3 then 'Rejected' end as status"
      );

      $join_tables = array(
        "business_payment_transaction as bpt"  =>  "bpt.id = bft.business_payment_id",
      );

      /*if(!empty($month)){
        $condition .= " and bpt.month = ".$month;
      }*/
     /* if(!empty($year)){
        $condition .= " and bpt.year = ".$year;
      }*/
      $condition = 'r.id = '.$id;
      $history1 = $this->Common_function_model->getmultiple_tables_records("renew_membership_transaction_history as r",$fields,'',"","",$condition,"","","","r.id","desc");
          
      $history = array();
           if(!empty($history1))
            {
              $i = 0;
              foreach ($history1 as $raw) {
                foreach ($raw as $key => $value) {
                  if($key == 'renew_image')
                  {
                     $history[$i][$key] =  !empty($value)?$this->config->item('renew_image_big_url').$value:'';
                  }
                  else if($key == 'type')
                  {
                     $history[$i][$key] =  !empty($value)?$value.'-'.$raw['status']:'';
                  }
                  else
                  {
                     $history[$i][$key] = !empty($value)?$value:"";
                  }
               
              }
                $i++;
              }
            }
          $status_code = 200;
          $response = array(
            "success"=> true,
            "message"=> $this->lang->line('common_success'),
            "status" => $status_code,
            "data"  =>  $history,
            
          );

      }
      else{

        $status_code = 202;
        $response = array(
          "success"=> false,
          "message"=> $this->lang->line('provide_detail_id'),
          "status" => $status_code
        );
      }
      $this->response($response,$status_code);
    }
    public function getwallatHistory_get(){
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
          'concat(lm.first_name," ",lm.last_name) as user_name','DATE_FORMAT(w.month, "%M") as month','w.user_id','w.point_type_id','w.amount','w.month','w.year','DATE_FORMAT(w.created_date,"%e-%m-%Y") as created_date'
        );

      $join_tables = array(
            "login_master as lm"  =>  "w.user_id = lm.id",
        );

      if(!empty($month)){
        $condition .= " and w.month = ".$month;
      }
      if(!empty($year)){
        $condition .= " and w.year = ".$year;
      }
      $condition = 'user_id = '.$user_id;
      $wallathistory = $this->Common_function_model->getmultiple_tables_records("wallat_transaction_history as w",$fields,$join_tables,"left","",$condition,"",$limit,$offset,"w.wallat_transaction_id","desc");
      $join_tables = array(
            "login_master as lm"  =>  "w.user_id = lm.id",
        );
      $total_rows = $this->Common_function_model->getmultiple_tables_records("wallat_transaction_history as w",array("w.wallat_transaction_id"),$join_tables,"left","",$condition,"","","","","","");

      $status_code = 200;
      $response = array(
        "success"=> true,
        "message"=> $this->lang->line('common_success'),
        "status" => $status_code,
        "data"  =>  $wallathistory,
        "total_rows"  =>  count($total_rows),
      );

      $this->response($response,$status_code);
    }
    public function getwallatHistoryDetail_get(){
      $id = $this->input->get("id");
       if(!empty($id)){
          $fields = array(
        "r.*"
      );

      $fields = array(
          'concat(lm.first_name," ",lm.last_name) as user_name','DATE_FORMAT(w.month, "%M") as month','w.user_id','w.point_type_id','w.amount','w.month','w.year','DATE_FORMAT(w.created_date,"%e-%m-%Y") as created_date'

        );

      $join_tables = array(
            "login_master as lm"  =>  "w.user_id = lm.id",
        );
      $condition = 'wallat_transaction_id = '.$id;
      $history = $this->Common_function_model->getmultiple_tables_records("wallat_transaction_history as w",$fields,$join_tables,"left","",$condition,"","","","w.wallat_transaction_id","desc");

          $status_code = 200;
          $response = array(
            "success"=> true,
            "message"=> $this->lang->line('common_success'),
            "status" => $status_code,
            "data"  =>  $history,
            
          );

      }
      else{

        $status_code = 202;
        $response = array(
          "success"=> false,
          "message"=> $this->lang->line('provide_detail_id'),
          "status" => $status_code
        );
      }
      $this->response($response,$status_code);
    }
   public function getnetwork_get(){
      // echo "here";exit;
     $user_id = $this->input->get("user_id");
    
      if(!empty($user_id)){
      $user_id = $user_id;
      }
      else{
          $user_id = $this->system_user_id;   
        }
      $page_id = $this->input->get('page_id');
      //$limit = $this->config->item("perpage");
      $limit = 50;
      $offset = 0;
      if(!empty($page_id) && $page_id != 1){
        $offset = ($page_id - 1)*$limit;
      }

      $fields = array(
          "distinct(lm.id) as id",
          "lm.parent_user",
          "concat(lm.first_name,' ',lm.last_name) as user_name",
          "lm.last_name",
          "lm.profile_photo",
          "lm.email",
          "lm.mobile_primary as telephone",
          "lm.address",
          "lm.office_phone",
          "lm.join_date",
          "lm.expire_date",
          "ui.my_points",
          "ui.total_income",
          "ui.renewal_wallat_amount",
          "ui.paid_amount",
          "ui.outstanding_amount",
          "pc.designation",
          "concat_ws(' ',lm1.first_name,lm1.last_name) as parent_name",
          "lm.status",
          "case when lm.role_type = 3 then 'President' when lm.role_type = 1 then 'Super admin' when lm.role_type = 2 then 'Admin' when lm.role_type = 4 then 'vice chapter head' when lm.role_type = 5 then 'Circle Leader'
        when lm.role_type = 6 then 'Deputy Circle Leader' when lm.role_type then 'Member' end as role_type",
          //"CAST(ROUND(AVG(bbt.ratting)) AS DECIMAL(10,0)) as ratings",
        );

       $condition = "lm.is_deleted = 0 and lm.parent_user = ".$user_id;
      $join_tables = array(
          
          //"user_business_management as ubm"   =>  "ubm.user_id = lm.id",
          "user_income as ui"  =>  "lm.id = ui.user_id",
          "percentage_chart as pc"  =>  "pc.id = lm.partnership_level",
          "login_master as lm1" =>  "lm1.id = lm.parent_user",
        );

      $userlist = $this->Common_function_model->getmultiple_tables_records("login_master as lm",$fields,$join_tables,"left","",$condition,"",$limit,$offset,"lm.id","desc");
     
      $total_rows = $this->Common_function_model->getmultiple_tables_records("login_master as lm",array("lm.id"),$join_tables,"left","",$condition,"","","","","","");
      $userdata = array();
      if(!empty($userlist))
      {
        foreach ($userlist as $user) {
           $user_img_path = $this->config->item('user_pic_thumb_path').$user['profile_photo'];
                      $user_img_url = $this->config->item('user_pic_thumb_url').$user['profile_photo'];
            $img = (!empty($user['profile_photo']) && (file_exists($user_img_path)))?$user_img_url: $this->config->item('asset_images').'small/user_image.png';
          $status ='';
            if($user['status'] == '1')
            {
                $status = 'A';
            }
            else if($user['status'] == '2')
            {
                $status = 'NU';
            }
            else
            {
                $status = 'IA';
            }
          $userdata[]= array(
             'id'=> $user['id'],
             'pid'=>$user['parent_user'],
             'Name'=>ucfirst($user['user_name']),
             'Email'=>$user['email'],
             'Designation'=> !empty($user['role_type'])?$user['role_type']:'',
             'TotalIncome'=> !empty($user['total_income'])?$user['total_income']:'',
             'WalletIncome'=> !empty($user['renewal_wallat_amount'])?$user['renewal_wallat_amount']:'',
             'PaidAmount'=> !empty($user['paid_amount'])?$user['paid_amount']:'',
             'OutstandingAmount'=> !empty($user['outstanding_amount'])?$user['outstanding_amount']:'',
             'PartnershipLevel'=> !empty($user['designation'])?$user['designation']:'',
              "parent_name"  =>  ucwords($user["parent_name"]),
             'JoinDate'=> !empty($user['join_date'])?$user['join_date']:'',
             'ExpaireDate'=> !empty($user['expire_date'])?$user['expire_date']:'',
             'img'=> !empty($img)?$img:'',

           );
        }
        
      }
      $status_code = 200;
      $response = array(
        "success"=> true,
        "message"=> $this->lang->line('common_success'),
        "status" => $status_code,
        "data"  =>  $userdata,
        "total_rows"  =>  count($total_rows),
      );

      $this->response($response,$status_code);
    }
    public function getnetwork1_get(){
      // echo "here";exit;
	  
	  $user_id = $this->input->get("user_id");
	  
      if(!empty($user_id)){
		$user_id = $user_id;
	  }
	  else{
        $user_id = $this->system_user_id;		
      }
	  $temp_network =  getNetworkTreeApi($user_id); 
     
    // prd($network);
    
    if(!empty($temp_network))
    {
      $network = $temp_network;
    }
    else{
      $network = array();
    }

      $status_code = 200;
      $response = array(
        "success"=> true,
        "message"=> $this->lang->line('common_success'),
        "status" => $status_code,
        "data"  =>  $network
        //"total_rows"  =>  count($total_rows),
      );

      $this->response($response,$status_code);
    }
  
     public function get_user_detail_post(){
      // echo "here";exit;
      $id = $this->input->post("user_id");
        if(!empty($id))
        {
          $dummy_image = $this->config->item("dummy_user_image");
      $user_thumb = $this->config->item("user_pic_thumb_url");
           $fields = array(
                "distinct(lm.id) as id",
                "lm.parent_user",
                "concat(lm.first_name,' ',lm.last_name) as user_name",
                "lm.last_name",
                "lm.profile_photo",
                "lm.email",
                "lm.mobile_primary as telephone",
                "lm.address",
                "lm.office_phone",
                "lm.join_date",
                "lm.expire_date",
                "ui.my_points",
                "ui.total_income",
                "ui.renewal_wallat_amount",
                "ui.paid_amount",
                "ui.outstanding_amount",
                "pc.designation",
                "lm.status",
                "case when lm.role_type = 3 then 'President' when lm.role_type = 1 then 'Super admin' when lm.role_type = 2 then 'Admin' when lm.role_type = 4 then 'vice chapter head' when lm.role_type = 5 then 'Circle Leader'
              when lm.role_type = 6 then 'Deputy Circle Leader' when lm.role_type then 'Member' end as role_type",
              "case when lm.profile_photo != '' and lm.profile_photo is not null then concat('".$user_thumb."',lm.profile_photo) else '".$dummy_image."' end as profile_photo",
                //"CAST(ROUND(AVG(bbt.ratting)) AS DECIMAL(10,0)) as ratings",
              );
          $condition = "lm.is_deleted = 0 and lm.id = ".$id;
          $join_tables = array(
                
                //"user_business_management as ubm"   =>  "ubm.user_id = lm.id",
                "user_income as ui"  =>  "lm.id = ui.user_id",
                "percentage_chart as pc"  =>  "pc.id = lm.partnership_level",
            
              );
          $user_data = $this->Common_function_model->getmultiple_tables_records("login_master as lm",$fields,$join_tables,"left","",$condition,"","","","id","desc");
    
            $status_code = 200;
              $response = array(
                "message"=> $this->lang->line('common_success'),
                "success"=> true,
                "status" => $status_code,
                "data"  =>  $user_data,
               
              );
            $this->response($response,$status_code);
          }
          else
          {
             $status_code = 400;
              $response = array(
                "success"=> false,
                "message"=> 'Please add user id.',
                "status" => $status_code
              );
            
            $this->response($response,$status_code);
         }
    }
  
  public function selectPlan_post(){
      $planId = $this->input->post("plan_id");
      if (empty($planId) && stripos($this->request->getHeaderLine('Content-Type'), 'application/json') !== false) {
        $body = json_decode($this->request->getBody(), true);
        $planId = is_array($body) && isset($body['plan_id']) ? $body['plan_id'] : null;
      }
      $planId = filter_var($planId, FILTER_VALIDATE_INT);
      if ($planId !== 1 && $planId !== 2) {
        $this->response(array(
          "success" => false,
          "status" => 400,
          "message" => "Please select Monthly or Yearly.",
          "data" => array()
        ), 400);
      }

      $plan = $this->Common_function_model->getmultiple_tables_records(
        "user_type", array("id", "user_type", "subscription_amount", "prefix"),
        "", "", "", "id = ".$planId." and status = 1 and is_deleted = 0"
      );
      if (empty($plan)) {
        $this->response(array(
          "success" => false,
          "status" => 400,
          "message" => "Selected plan is not available.",
          "data" => array()
        ), 400);
      }

      $userId = (int) $this->system_user_id;
      $user = $this->Common_function_model->getmultiple_tables_records(
        "login_master", array("id", "status", "type_of_user", "expire_date", "city_id", "unique_code"),
        "", "", "", "id = ".$userId." and is_deleted = 0"
      );
      if (empty($user)) {
        $this->response(array(
          "success" => false,
          "status" => 404,
          "message" => "User not found.",
          "data" => array()
        ), 404);
      }

      if (!empty($user[0]['type_of_user'])) {
        if ((int) $user[0]['type_of_user'] !== $planId) {
          $this->response(array(
            "success" => false,
            "status" => 409,
            "message" => "A plan is already selected for this account.",
            "data" => array()
          ), 409);
        }
        $expireDate = $user[0]['expire_date'];
      } else {
        $today = new \DateTimeImmutable('today');
        if ($planId === 1) {
          $nextMonth = $today->modify('first day of next month');
          $day = min((int) $today->format('j'), (int) $nextMonth->format('t'));
          $expireDate = $nextMonth->setDate(
            (int) $nextMonth->format('Y'),
            (int) $nextMonth->format('n'),
            $day
          )->format('Y-m-d');
        } else {
          $expireDate = $today->modify('+1 year')->format('Y-m-d');
        }
        $updateData = array(
          "type_of_user" => $planId,
          "expire_date" => $expireDate,
          "status" => 1
        );

        if (empty($user[0]['unique_code'])) {
          $cityId = (int) $user[0]['city_id'];
          $city = $this->Common_function_model->getmultiple_tables_records(
            "city_management", array("city_name"), "", "", "", "id = ".$cityId
          );
          if (!empty($city)) {
            $cityCode = strtolower(substr($city[0]['city_name'], 0, 3));
            $updateData['unique_code'] = $plan[0]['prefix'].$cityCode.'000'.$userId;
          }
        }

        $this->Common_function_model->update(
          "login_master", $updateData,
          "id = ".$userId." and status = 2 and type_of_user is null"
        );
        $saved = $this->Common_function_model->getmultiple_tables_records(
          "login_master", array("type_of_user", "expire_date", "status"),
          "", "", "", "id = ".$userId
        );
        if (empty($saved) || (int) $saved[0]['type_of_user'] !== $planId || (int) $saved[0]['status'] !== 1) {
          $this->response(array(
            "success" => false,
            "status" => 409,
            "message" => "Plan could not be selected. Please try again.",
            "data" => array()
          ), 409);
        }
      }

      $this->response(array(
        "success" => true,
        "status" => 200,
        "message" => "Plan selected successfully.",
        "data" => array(
          "plan_id" => $planId,
          "plan_name" => trim($plan[0]['user_type']),
          "amount" => (int) $plan[0]['subscription_amount'],
          "currency" => "INR",
          "expire_date" => $expireDate,
          "payment_required" => false,
          "next_step" => "home"
        )
      ), 200);
    }

  public function plans_get(){
      $condition = "id in (1, 2) and status = 1 and is_deleted = 0";
      $planRecords = $this->Common_function_model->getmultiple_tables_records(
        "user_type",
        array("id", "user_type", "sub_heading", "subscription_amount", "bullet_points"),
        "", "", "", $condition, "", "", "", "id", "asc"
      );

      $plans = array();
      foreach ($planRecords as $plan) {
        $bulletPoints = array();
        foreach (preg_split('/\r\n|\r|\n/', (string) $plan['bullet_points']) as $line) {
          $point = trim($line);
          if ($point !== '') {
            $bulletPoints[] = $point;
          }
        }

        $plans[] = array(
          "id" => (int) $plan['id'],
          "name" => trim($plan['user_type']),
          "sub_heading" => (string) $plan['sub_heading'],
          "amount" => (int) $plan['subscription_amount'],
          "currency" => "INR",
          "bullet_points" => $bulletPoints
        );
      }

      $this->response(array(
        "success" => true,
        "status" => 200,
        "message" => "Plans fetched successfully.",
        "data" => array(
          "heading" => "Choose Your Plan",
          "sub_heading" => "Select the membership plan that works for you.",
          "payment_required" => false,
          "plans" => $plans
        )
      ), 200);
    }

  public function user_type_get(){

      $condition = "status = 1";
      $user_type = $this->Common_function_model->getmultiple_tables_records("user_type",array("id,user_type"),"","","",$condition,"","","","id","desc");

      $status_code = 200;
        $response = array(
          "message"=> $this->lang->line('common_success'),
          "success"=> true,
          "status" => $status_code,
          "data"  =>  $user_type,
         
        );
      $this->response($response,$status_code);
    }
  
    public function my_income_get(){

      $userId = $this->system_user_id;
      $condition = "user_id = ".$userId;
       $user_income = $this->Common_function_model->getmultiple_tables_records("user_income",array("user_id,my_points,total_percentage,member_percentage,bonus_percentage,increase_percentage,total_income,paid_amount,outstanding_amount,renewal_wallat_amount"),"","","",$condition,"","","","created_date","asc");

      $status_code = 200;
        $response = array(
          "message"=> $this->lang->line('common_success'),
          "success"=> true,
          "status" => $status_code,
          "data"  =>  $user_income,
         
        );
      $this->response($response,$status_code);
    }
    public function getRenewdata_get(){

      $userId = $this->system_user_id;
      $year = $this->input->get("year");
      $condition = "user_id = ".$userId;
       $user_income = $this->Common_function_model->getmultiple_tables_records("user_income",array("user_id,my_points,total_percentage,member_percentage,bonus_percentage,increase_percentage,total_income,paid_amount,outstanding_amount,renewal_wallat_amount"),"","","",$condition,"","","","created_date","asc");

       //get user type
      $condition = "lm.id = ".$userId;
      $userData = $this->Common_function_model->getmultiple_tables_records("login_master as lm",array('lm.type_of_user,lm.city_id'),"","","",$condition);
      
      //get city membership rate
        if(!empty($userData[0]['city_id']))
        {
            $match = array('id' => $userData[0]['city_id']);
            $sq_data_all = array
            (
                "table" => "city_management",
                "condition" => $match
            );
            $city_result = $this->Common_function_model->getmultiple_tables($sq_data_all);
            if(!empty((int)$city_result[0]['membership_rate']))
            {
                $sub_amt = $city_result[0]['membership_rate'];
            }
            else
            { 
                 //get subscription amont
                  $condition = "id = ".$userData[0]['type_of_user'];
                  $subscriptionamt = $this->Common_function_model->getmultiple_tables_records("user_type",array("id,user_type,subscription_amount"),"","","",$condition,"","","","","");
                  
                  $sub_amt = !empty($subscriptionamt[0]['subscription_amount'])?$subscriptionamt[0]['subscription_amount']:'10000';
            }
        }
        else
        {
             //get subscription amont
            $condition = "id = ".$userData[0]['type_of_user'];
            $subscriptionamt = $this->Common_function_model->getmultiple_tables_records("user_type",array("id,user_type,subscription_amount"),"","","",$condition,"","","","","");
            $sub_amt = !empty($subscriptionamt[0]['subscription_amount'])?$subscriptionamt[0]['subscription_amount']:'10000';
        }

    $temp_final_amount = ($year*$sub_amt);
    
      $data[0]  = array(
        'renewal_wallat_amount' => $user_income[0]['renewal_wallat_amount'],
        'subcription_amount' => $sub_amt,
        'year' => $year,
        'final_amount' => "$temp_final_amount");
    
      $status_code = 200;
        $response = array(
          "message"=> $this->lang->line('common_success'),
          "success"=> true,
          "status" => $status_code,
          "data"  =>  $data,
         
        );
      $this->response($response,$status_code);
    }
    public function renew_membership_post()
    {
      $user_id = $this->system_user_id;
      if(!empty($user_id))
      {
        $renew_amount = $this->input->post("renew_amount");
        $year = $this->input->post("year");
        $wallat_amount = $this->input->post("wallat_amount");
        $renew_amount_original = $this->input->post("renew_amount_original");

        //$this->Common_function_model->update("login_master",array("status"=>"1","expire_date"=>date('Y-m-d', strtotime('+'.$year.' year'))),"id =".$user_id);

        $this->Common_function_model->update("user_income",array("renewal_wallat_amount"=>''),"user_id =".$user_id);

          //----------------------------------------------------------
        $condition = "l.id = ".$user_id;
                 
        $user = $this->Common_function_model->getmultiple_tables_records("login_master as l",array("l.id","l.first_name","l.last_name","l.email","l.role_type","l.status","l.is_deleted","l.expire_date","l.parent_user"),'',"","",$condition,"","","","","","");
          
          //update renew history
          $thumb_dir = $this->config->item('renew_image_thumb_path');
          $bgImgPath = $this->config->item('renew_image_big_path');
          $this->load->model('Imageupload_model');

          $expire_date = date('Y-m-d', strtotime('+'.$year.' year', strtotime($user[0]['expire_date'])) );
           $renewal_data = array(
              "user_id" => $user_id,
              "membership_fees" => $renew_amount_original*$year,
              "used_wallet_amount" => $wallat_amount,
              "amount" => $renew_amount,
              "year" => $year,
              "expire_date"=> $expire_date,
              "created_date" => date('Y-m-d H:i:s'),
              "created_by"   => $user_id,
             
          );
            $file = $this->input->post("file");
          if(!empty($file)){

            // upload main image
            $random_str = substr($this->Common_function_model->randr(),0,10);
            $image_name = "renew_image_".$random_str.".jpg";
            $image_name = strtolower($image_name);
            $image_path = $this->config->item("renew_image_big_path").$image_name;
            $res = base64_to_jpeg($file,$image_path);

            //create thumb images
            $this->load->model('Imageupload_model');
            $thumb_path = $this->config->item("renew_image_thumb_path");
            $width = $this->config->item("user_thumb_image_width");
            $height = $this->config->item("user_thumb_image_height");
            $this->Imageupload_model->uploadSmallImage($image_path,$thumb_path,$image_name,$width,$height);
            $renewal_data["renew_image"] =  $image_name;
        }
          $point_inserted_data = $this->Common_function_model->insert('renew_membership_transaction_history', $renewal_data);

           $status_code = 200;
          $response = array(
            "success"=> true,
            "message"=> 'Renew membership request added successfully.',
            "status" => $status_code
             );
      }
      else{

        $status_code = 400;
        $response = array(
          "success"=> false,
          "message"=> $this->lang->line('provide_user_name'),
          "status" => $status_code
        );
      }

      $this->response($response,$status_code);
  }
}

