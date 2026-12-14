<?php
namespace App\Controllers\Api;
use App\Controllers\ApiBaseController;
/*
    @Description : Business page controller
    @Author 	 : Tushar Solanki
    @Date  		 : 13-10-2019
*/

//require_once APPPATH . 'third_party/PaypalPayouts/PaypalPayouts.php';

class Business_page_api extends ApiBaseController {

  function __construct() {
        parent::__construct();
		$this->table_name = 'user_business_management';
    }
    /*
    Description : This api is use to add business page in system
    Author name : Tushar Solanki
    Input Parameter :
    Date : 13-10-2019
    */
    public function add_business_post()
	  {
      //echo "here"; exit;
  		$insert_data['user_id'] = $this->system_user_id;
  		$insert_data['category_id']  = $this->input->post("category_id");
  		$insert_data['name']  = $this->input->post("name");
      $insert_data['description'] = $this->input->post("description");      
      $insert_data['contact_person'] = $this->input->post("contact_person");
      $insert_data['mobile_number'] = $this->input->post("mobile_number");
      $insert_data['facebook_link'] = $this->input->post("facebook_link");
      $insert_data['instagram_link'] = $this->input->post("instagram_link");
      $insert_data['whatsapp_link'] = $this->input->post("whatsapp_link");
      $insert_data['youtube_link'] = $this->input->post("youtube_link");
  		//$insert_data['business_type'] = $this->input->post("business_type");
  		$insert_data['website'] = $this->input->post("website");
  		$image = $this->input->post("business_photo");
      //list($image) = $this->input->post("business_photo");
  		$insert_data['created_by'] = $this->system_user_id;
      $insert_data['created_date'] = date("Y-m-d H:i:s");
      $insert_data['modified_by'] = $this->system_user_id;
  		$insert_data['modified_date'] = date("Y-m-d H:i:s");
      $insert_data['status'] = 1;
      $insert_data['address'] = $this->input->post("address");
      $insert_data['state_id'] = $this->input->post("state_id");
      $insert_data['city_id'] = $this->input->post("city_id");
      $insert_data['postcode'] = $this->input->post("postcode");
      $tags = $this->input->post("tags");
      $business_photo = $this->input->post("business_photo");

      $image_count = 0;
      if(!empty($_FILES) && !empty($_FILES["business_photo"]["name"])){
          $image_count = count($_FILES["business_photo"]["name"]);
      }

      $condition = "user_id = ".$this->system_user_id;
      $check = $this->Common_function_model->getmultiple_tables_records($this->table_name,array("id"),"","","",$condition);

      $condition = "id = ".$this->system_user_id;
      $user_badge = $this->Common_function_model->getmultiple_tables_records("login_master",array("user_badge"),"","","",$condition);

      // Phase 2 Code

     // echo $this->db->last_query(); exit;
      //pr($user_badge);

      /*$user_badge_count = $user_badge[0]['user_badge'];

      $user_role = $this->system_user_role;

      $image_upload_count = "";

	  //$$ - 24 March 2020 - START
	  //Commented the below lines
	  /*
      if($user_role == 2 || $user_role == 3 || $user_role == 4){
          $image_upload_count = 5;
      }
      else if($user_role == 5 || $user_role == 6){
          $image_upload_count = 2;
      }
      else if($user_role == 7){
        if($user_badge_count == 1){
          $image_upload_count = 2;
        }
        else if ($user_badge_count == 2){
          $image_upload_count = 3;
        }
        else if ($user_badge_count == 3){
          $image_upload_count = 5;
        }
        else{
            $image_upload_count = 1;
        }
      }
      else {
         $image_upload_count = 5;
      }	  */
	  //$$ - 24 March 2020 - END

	  //$$ - 24 March 2020 - START
    //To fetch image_upload_count dynamically
    
    //echo $user_role; exit;

  //  prd($check); 

  /*
		if($user_role==7)
		{
			if(isset($user_badge_count) && (!empty($user_badge_count)))
			{
				$condition = "id = $user_badge_count";
			}
			else
			{
				$condition = "id = 8";
			}
			$user_role_badge = $this->Common_function_model->getmultiple_tables_records("user_badges",array("id","name","max_upload_images"),"","","",$condition);

			$max_upload_images=$user_role_badge[0]['max_upload_images'];

			$image_upload_count=(isset($max_upload_images))?$max_upload_images:'';
		}
		else
		{
			$condition = "role_type = $user_role";
			$user_role_badge = $this->Common_function_model->getmultiple_tables_records("user_badges",array("id","name","max_upload_images"),"","","",$condition);

			if(!empty($user_role_badge))
			{
				$max_upload_images=$user_role_badge[0]['max_upload_images'];
				$image_upload_count=(isset($max_upload_images))?$max_upload_images:'';
			}
			else
			{
				$condition = "id = 8";
        $user_role_badge = $this->Common_function_model->getmultiple_tables_records("user_badges",array("id","name","max_upload_images"),"","","",$condition);
        
        //echo $this->db->last_query(); exit;

				$max_upload_images=$user_role_badge[0]['max_upload_images'];

				$image_upload_count=(isset($max_upload_images))?$max_upload_images:'';

			}
		}
      //$$ - 24 March 2020 - END

      if(count($check) < 2)
      {
        if(!empty($image_count) && $image_count <= $image_upload_count)
        {

          $business_image = array();

              $media_file = $_FILES["business_photo"];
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
                  $_FILES["business_photo"] = $obj;
    	            $ext = "jpg";

                  $configVideo['upload_path'] = $this->config->item("business_pic_big_path"); # check path is correct
                  $configVideo['max_size'] = '1024000000';
                  $configVideo['allowed_types'] = '*'; # add video extenstion on here
                  $configVideo['overwrite'] = FALSE;
                  $configVideo['remove_spaces'] = TRUE;
                  $image_name = strtolower(substr($this->Common_function_model->randr(),0,10).".".$ext);
                  $configVideo['file_name'] = $image_name;

                  $this->load->library('upload', $configVideo);
                  $this->upload->initialize($configVideo);

                  if (!$this->upload->do_upload('business_photo')) # form input field attribute
                  {
                      $error_data[] = $this->upload->display_errors();
                  }
                  else
                  {
                      $image_path = $this->config->item("business_pic_big_path").$image_name;

                      //create thumb images
                      $this->load->model('Imageupload_model');
                      $thumb_path = $this->config->item("business_pic_thumb_path");
                      $width = $this->config->item("business_thumb_image_width");
                      $height = $this->config->item("business_thumb_image_height");
                      $this->Imageupload_model->uploadSmallImage($image_path,$thumb_path,$image_name,$width,$height);

                      $business_image[]= $image_name;
                  }
                }
              }
    	       }

          $insert_data["main_photo"] = !empty($business_image[0]) ? $business_image[0] : '' ;

          if(!empty($insert_data['name'])){
              $business_id = $this->Common_function_model->insert($this->table_name,$insert_data);
              $business_tag = array();
              if(!empty($tags)){
                $tags = explode(",",$tags);
                foreach($tags as $val){
                  $business_tag[] = array(
                    "user_business_id"  =>  $business_id,
                    "tag_name"          =>  $val
                  );
                }

                if(!empty($business_tag)){
                  $this->Common_function_model->insert_batch("business_tags",$business_tag);
                }
              }

              if(!empty($business_image)){
                  foreach ($business_image as $key => $value) {
                    $image_data[] = array(
                      'user_id' => $this->system_user_id,
                      'business_id' => $business_id,
                      'photo_name' => $value,
                      'created_by' => $this->system_user_id,
                      'created_date' => date("Y-m-d H:i:s"),
                      'status' => 1,
                      'is_primary' => $key == 0 ? 1 : 0
                    );
                  }
                  $this->Common_function_model->insert_batch("user_business_photos",$image_data);
              }

              $status_code = 200;
              $response = array(
                "success" =>  true,
                "status"  =>  $status_code,
                "message" =>  $this->lang->line('business_page_added'),
                "data"  =>  array()
              );
            }
          else{
            $status_code = 400;
            $response = array(
              "success" =>  false,
              "status" => $status_code,
              "message" =>  $this->lang->line('provide_business_name'),
              "data"  =>  array()
            );
          }
        } else {
            $status_code = 202;
            $response = array(
              "success" =>  false,
              "status" => $status_code,
              "message" =>  $this->lang->line('common_max_allowed_image').' '.$image_upload_count.' '.$this->lang->line("common_photos_label"),
              "data"  =>  array()
            );
        }
      }
      else{
        $status_code = 202;
        $response = array(
          "success" =>  false,
          "status" => $status_code,
          "message" =>  $this->lang->line('common_max_allowed_business_msg'),
          "data"  =>  array()
        );
      } */
      // Phase 1 Code

      if(!empty($business_photo))
      {

        // upload main image
        $random_str = substr($this->Common_function_model->randr(),0,10);
        $image_name = "business_image_".$random_str.".jpg";
        $image_name = strtolower($image_name);
        $image_path = $this->config->item("business_pic_big_path").$image_name;
        $res = base64_to_jpeg($business_photo,$image_path);

        //create thumb images
        $this->load->model('Imageupload_model');
        $thumb_path = $this->config->item("business_pic_thumb_path");
        $width = $this->config->item("business_thumb_image_width");
        $height = $this->config->item("business_thumb_image_height");
        $this->Imageupload_model->uploadSmallImage($image_path,$thumb_path,$image_name,$width,$height);
        $insert_data["main_photo"] =  $image_name;
    }
    if(count($check) < 2)
    {
  if(!empty($insert_data['name']))
  {
      $business_id = $this->Common_function_model->insert($this->table_name,$insert_data);
      $business_tag = array();
      if(!empty($tags)){
        $tags = explode(",",$tags);
        foreach($tags as $val){
          $business_tag[] = array(
            "user_business_id"  =>  $business_id,
            "tag_name"          =>  $val
          );
        }

        if(!empty($business_tag)){
          $this->Common_function_model->insert_batch("business_tags",$business_tag);
        }
      }

      if(!empty($business_image)){
          foreach ($business_image as $key => $value) {
            $image_data[] = array(
              'user_id' => $this->system_user_id,
              'business_id' => $business_id,
              'photo_name' => $value,
              'created_by' => $this->system_user_id,
              'created_date' => date("Y-m-d H:i:s"),
              'status' => 1,
              'is_primary' => $key == 0 ? 1 : 0
            );
          }
          $this->Common_function_model->insert_batch("user_business_photos",$image_data);
      }

      $status_code = 200;
      $response = array(
        "success" =>  true,
        "status"  =>  $status_code,
        "message" =>  $this->lang->line('business_page_added'),
        "data"  =>  array()
      );
    }
  else{
    $status_code = 400;
    $response = array(
      "success" =>  false,
      "status" => $status_code,
      "message" =>  $this->lang->line('provide_business_name'),
      "data"  =>  array()
    );
  }
}
  else{
    $status_code = 202;
    $response = array(
      "success" =>  false,
      "status" => $status_code,
      "message" =>  $this->lang->line('common_max_allowed_business_msg'),
      "data"  =>  array()
    );
  }
     
      $this->response($response,$status_code);
    }

    /*
    Description : To get the list of business pages
    Author name : Tushar Solanki
    Input Parameter :
    Date : 13-10-2019
    */
    public function business_list_get()
	{
	  	$user_id = $this->system_user_id;
      $page_id = $this->input->get('page_id');
      $limit = $this->config->item("perpage");
      $category_id = $this->input->get("category_id");

      $offset = 0;
      if(!empty($page_id) && $page_id != 1){
        $offset = ($page_id - 1)*$limit;
      }

      $business_image = $this->config->item("business_pic_big_url");
      $dummy_image = $this->config->item("dummy_image");

      $fields = array(
        "ubm.id",
        "lm.id as userId",
        "ubm.category_id",
        "cam.name as category_name",
        "ubm.name",
        "ubm.description",
        "case when ubm.main_photo is not null and ubm.main_photo != '' then concat('".$business_image."',ubm.main_photo) else '' end as main_photo",
        //"case when ubp.photo_name is not null and ubp.photo_name != '' then group_concat(distinct(concat('".$business_image."',ubp.photo_name))) else '' end as business_photo",
        "bt.name as business_type",
        "ubm.contact_person",
        "ubm.mobile_number",
        "ubm.facebook_link",
        "ubm.instagram_link",
        "ubm.website",
        "ubm.address",
        "ubm.state_id",
        "sm.state_name",
        "ubm.city_id",
        "cm.city_name",
        "ubm.postcode",
        "case when but.tag_name != '' then group_concat(but.tag_name) else '' end as tags",
        //"group_concat(distinct(ubp.is_primary)) as is_primary",
      );
     	$join_tables = array(
        "business_type as bt"         =>  "bt.id = ubm.business_type",
        "user_business_photos as ubp" =>  "ubp.business_id = ubm.id",
        "state_master as sm"          =>  "sm.id = ubm.state_id",
        "city_management as cm"       =>  "cm.id = ubm.city_id",
        "business_tags as but"        =>  "but.user_business_id = ubm.id",
        "category_management as cam"  =>  "cam.id = ubm.category_id",
        "login_master as lm"        =>  "lm.id = ubm.user_id",
      );

  	  $condition = "ubm.status = 1 and ubm.user_id = ".$user_id;
      if(!empty($category_id)){
        $condition = "ubm.category_id = ".$category_id;
      }
      //echo $condition;
      $business = $this->Common_function_model->getmultiple_tables_records("user_business_management as ubm",$fields,$join_tables,"left","",$condition,"",$limit,$offset,"id","desc","ubm.id");
      //pr($business);

      //$condition = "is_primary = 0 and id=".$business[0]['id'];

      //$business_image = $this->Common_function_model->getmultiple_tables_records("user_business_photos",array('id','case when photo_name is not null and photo_name != "" then concat("'.$business_image.'",photo_name) else "" end as business_photo'),"","","",$condition);
      //pr($business_image); //exit;

	    $condition = "ubm.status = 1 and ubm.user_id = ".$user_id;
      if(!empty($category_id)){
        $condition = "ubm.category_id = ".$category_id;
      }
      $total_rows = $this->Common_function_model->getmultiple_tables_records("user_business_management as ubm",array("ubm.id"),"","","",$condition,"","","","","","ubm.id");

      $status_code = 200;
      $response = array(
        "success" =>  true,
        "status" => $status_code,
        "message" =>  $this->lang->line('common_success'),
        "data"  =>  $business,
        "total_rows" =>  count($total_rows)
      );

      $this->response($response,$status_code);
    }

    public function get_business_data_get()
	  {
        $business_page_id = $this->input->get("id");

        $condition = array(
					"ubm.id"  =>  $business_page_id
			  );

        $business_image = $this->config->item("business_pic_big_url");
        $dummy_image = $this->config->item("dummy_image");

        $fields = array(
          "ubm.id",
          "ubm.category_id",
          "cm.name as category_name",
          "ubm.name",
          "ubm.description",
          "ubm.contact_person",
          "ubm.mobile_number",
          "ubm.facebook_link",
          "ubm.instagram_link",
          "case when ubm.main_photo is not null and ubm.main_photo != '' then concat('".$business_image."',ubm.main_photo) else '' end as main_photo",
          "case when ubm.business_type = 1 then 'Premium' else 'Normal' end as business_type",
          "ubm.website",
          "ubm.address",
          "ubm.state_id",
          "sm.state_name",
          "ubm.city_id",
          "cim.city_name",
          "ubm.postcode",
          "ubm.created_date",
          "group_concat(but.tag_name) as tags",
          "timediff(NOW(), ubm.created_date) as hours_diff",
        );

        $join_tables = array(
          "category_management as cm" =>  "cm.id = ubm.category_id",
          "business_type as bt"     =>  "bt.id = ubm.business_type",
          "state_master as sm"      =>  "sm.id = ubm.state_id",
          "city_management as cim"   =>  "cim.id = ubm.city_id",
          "business_tags as but"    =>  "but.user_business_id = ubm.id"
        );
        $business_page_data = $this->Common_function_model->getmultiple_tables_records($this->table_name." as ubm",$fields,$join_tables,"left","",$condition,"","","","","","ubm.id");

        $business_page_data[0]['check_hours'] = 48;
       // $business_page_data[0]['from_insert_hours'] = round((NOW() - strtotime($business_page_data[0]['created_date']))/3600, 1);

        $condition = "business_id=".$business_page_id;

       // $business_page_data[0]['business_photo'] = $this->Common_function_model->getmultiple_tables_records("user_business_photos",array('id','case when photo_name is not null and photo_name != "" then concat("'.$business_image.'",photo_name) else "" end as url'),"","","",$condition);
        //pr($business_image); exit;

        if(!empty($business_page_data)){

          $status_code = 200;
          $response["success"] =  true;
          $response["status"]  =  200;
          $response["message"]  = $this->lang->line('common_success');
          $response["data"] = $business_page_data;
        }
        else{
          $status_code = 200;
          $response["success"] =  true;
          $response["status"]  =  200;
          $response["message"]  = $this->lang->line('common_no_record_found');
          $response["data"] = array();
        }

        $this->response($response,$status_code);
    }

    /*
    Description : To edit business page
    Author name : Tushar Solanki
    Input Parameter :
    Date : 13-10-2019
    */

    public function edit_business_page_post()
	  {
	    $edit_data['id'] = $this->input->post("id");
      $edit_data['user_id'] = $this->system_user_id;
      $edit_data['category_id']  = $this->input->post("category_id");
      $edit_data['name']  = $this->input->post("name");
      $edit_data['description'] = $this->input->post("description");
      $edit_data['contact_person'] = $this->input->post("contact_person");
      $edit_data['mobile_number'] = $this->input->post("mobile_number");
      $edit_data['facebook_link'] = $this->input->post("facebook_link");
      $edit_data['instagram_link'] = $this->input->post("instagram_link");
	   // $edit_data['business_type'] = $this->input->post("business_type");
      $edit_data['website'] = $this->input->post("website");
	    $image = $this->input->post("business_photo");
	    $edit_data["modified_by"]    =  $this->system_user_id;
      $edit_data["modified_date"]  =  date("Y-m-d H:i:s");
      $edit_data['address'] = $this->input->post("address");
      $edit_data['state_id'] = $this->input->post("state_id");
      $edit_data['city_id'] = $this->input->post("city_id");
      $edit_data['postcode'] = $this->input->post("postcode");
      $tags = $this->input->post("tags");

      //pr($image); exit;
      // Phase 1

      $business_photo = $this->input->post("business_photo");

      // Phase 1 Code

        if(!empty($business_photo))
        {

          // upload main image
          $random_str = substr($this->Common_function_model->randr(),0,10);
          $image_name = "business_image_".$random_str.".jpg";
          $image_name = strtolower($image_name);
          $image_path = $this->config->item("business_pic_big_path").$image_name;
          $res = base64_to_jpeg($business_photo,$image_path);

          //create thumb images
          $this->load->model('Imageupload_model');
          $thumb_path = $this->config->item("business_pic_thumb_path");
          $width = $this->config->item("business_thumb_image_width");
          $height = $this->config->item("business_thumb_image_height");
          $this->Imageupload_model->uploadSmallImage($image_path,$thumb_path,$image_name,$width,$height);
          $edit_data["main_photo"] =  $image_name;
      }

      // Phase 2
      /*
      $image_count = count($image);

      $condition = "id = ".$this->system_user_id;
      $user_badge = $this->Common_function_model->getmultiple_tables_records("login_master",array("user_badge"),"","","",$condition);

      $user_badge_count = $user_badge[0]['user_badge'];

      $condition = "business_id = ".$edit_data['id'];
      $business_image = $this->Common_function_model->getmultiple_tables_records("user_business_photos",array("photo_name"),"","","",$condition);
      //pr($business_image);

      $business_image_count = count($business_image);

      $total_image_count = $image_count + $business_image_count;

      $user_role = $this->system_user_role;

      $image_upload_count = "";
      if($user_role == 3 || $user_role == 4){

          $image_upload_count = 5;

      } else if($user_role == 5 || $user_role == 6) {

          $image_upload_count = 2;

      } else if($user_role == 7){

        if($user_badge_count == 1){
          $image_upload_count = 2;
        } else if ($user_badge_count == 2){
          $image_upload_count = 3;
        } else {
          $image_upload_count = 5;
        }

      } else {

         $image_upload_count = 5;
      }
      //echo $image_upload_count; //exit;
	    if(!empty($image) && $total_image_count <= $image_upload_count){
            //echo "here"; exit;
          $business_image = array();
          for($i=0; $i<$image_count; $i++){

              // upload main image
              $random_str = substr($this->Common_function_model->randr(),0,10);
              $image_name = "business_image_".$random_str.".jpg";
              $image_name = strtolower($image_name);
              $image_path = $this->config->item("business_pic_big_path").$image_name;
              $res = base64_to_jpeg($image[$i],$image_path);

              //create thumb images
              $this->load->model('Imageupload_model');
              $thumb_path = $this->config->item("business_pic_thumb_path");
              $width = $this->config->item("business_thumb_image_width");
              $height = $this->config->item("business_thumb_image_height");
              $this->Imageupload_model->uploadSmallImage($image_path,$thumb_path,$image_name,$width,$height);
              $business_image[]= $image_name;

            } */
        //pr($business_image); //exit;
          //$edit_data["main_photo"] = !empty($business_image[0]) ? $business_image[0] : '' ;

        if(!empty($edit_data['id']))
  	    {

          $condition = array(
  			       "id"  =>  $edit_data['id']
  		    );

          $check = $this->Common_function_model->getmultiple_tables_records($this->table_name,array("id"),"","","",$condition);

          if(!empty($check))
  		    {

              $this->Common_function_model->update($this->table_name,$edit_data,$condition);

              // Update category table

              $company_data["modified_date"]  =  date("Y-m-d H:i:s");
              $category_id = $this->input->post("category_id");

              $cat_condition = array(
                "id"  =>  $category_id
              );
              $this->Common_function_model->update('category_management',$company_data,$cat_condition);

              $condition = "user_business_id = ".$this->input->post("id");
              $this->Common_function_model->delete("business_tags",$condition);

              $business_tag = array();
              if(!empty($tags)){
                $tags = explode(",",$tags);
                foreach($tags as $val){
                  $business_tag[] = array(
                    "user_business_id"  =>  $this->input->post("id"),
                    "tag_name"          =>  $val
                  );
                }

                if(!empty($business_tag)){
                  $this->Common_function_model->insert_batch("business_tags",$business_tag);
                }
              }
              
              // Phase 2 - Image upload
              /*
              if(!empty($business_image)){
                  foreach ($business_image as $key => $value) {
                    $image_data[] = array(
                      'user_id' => $this->system_user_id,
                      'business_id' => $this->input->post("id"),
                      'photo_name' => $value,
                      'modified_by' => $this->system_user_id,
                      'modified_date' => date("Y-m-d H:i:s"),
                      'status' => 1,
                      'is_primary' => 0
                    );
                  }
                  $this->Common_function_model->insert_batch("user_business_photos",$image_data);
              }

              $condition = "business_id = ".$edit_data['id'];
              $business_image = $this->Common_function_model->getmultiple_tables_records("user_business_photos",array("photo_name","id"),"","","",$condition);
              //pr($business_image); exit;

              $edit_image_data['is_primary'] = 1;
              $condition = "id =".$business_image[0]['id'];
              $this->Common_function_model->update("user_business_photos",$edit_image_data,$condition);
              */
              //echo $this->db->last_query(); exit;

              $status_code = 200;
              $response = array(
                "success" =>  true,
                "status" => $status_code,
                "message" =>  $this->lang->line('business_page_upated'),
                "data"  =>  array()
              );
          }
          else
          {
            $status_code = 202;
            $response = array(
              "success" =>  false,
              "status" => $status_code,
              "message" =>  $this->lang->line('business_page_not_exist'),
              "data"  =>  array()
            );
          }
        }
        else
        {
          $status_code = 400;
          $response = array(
            "success" =>  false,
            "status" => $status_code,
            "message" =>  $this->lang->line('business_page_not_exist'),
            "data"  =>  array()
          );
        }
     
      $this->response($response,$status_code);
    }

	/*
    Description : To listing of business type
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 19-10-2019
    */

	public function listing_business_type_get()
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

      $response_data = $this->Common_function_model->getmultiple_tables_records("business_type",$fields,"","","",$condition,"",$limit,$offset,"id","desc","");

	 // echo $this->db->last_query(); exit;

	  if(!empty($response_data)){

          $status_code = 200;
          $response["success"]  = true;
          $response["status"]   = $status_code;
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
    Description : To delete business page
    Author name : Tushar Solanki
    Input Parameter :
    Date : 13-10-2019
    */

    public function delete_business_page_post()
	  {
      $business_page_id = $this->input->post("id");

  	  $condition = array(
  			"id"  =>  $business_page_id
  		 );

      $this->Common_function_model->delete($this->table_name,$condition);

      $status_code = 200;
      $response = array(
        "success" =>  true,
        "status" => $status_code,
        "message" =>  $this->lang->line('business_page_deleted'),
        "data"  =>  array()
      );

      $this->response($response,$status_code);
    }

    public function delete_business_photo_post()
    {
      $business_id = $this->input->post("business_id");
      $image_id = $this->input->post("image_id");

      $fields = array(
          "id",
          "photo_name",
          "is_primary",
        );
      if(!empty($image_id))
      {
        $condition = array(
          "id"  =>  $image_id,
        );

        $business_photos_detail = $this->Common_function_model->getmultiple_tables_records("user_business_photos",$fields,"","","",$condition);

        if(!empty($business_photos_detail)){
            $business_photo = $business_photos_detail[0]['photo_name'];
            $is_primary = $business_photos_detail[0]['is_primary'];

            $thumbImgPath = $this->config->item('business_pic_thumb_path').$business_photo;
            $bgImgPath = $this->config->item('business_pic_big_path').$business_photo;

            if(!empty($business_photo))
            {
              $condition = "id = ".$image_id;
              $this->Common_function_model->delete("user_business_photos",$condition);
              unlink($thumbImgPath);
              unlink($bgImgPath);
            }

            if($is_primary == 1){

                if(!empty($business_id)){

                  $condition = "business_id = ".$business_id;
                  $business_photo_list = $this->Common_function_model->getmultiple_tables_records("user_business_photos",array("id","is_primary","photo_name"),"","","",$condition);

                  if(!empty($business_photo_list)){
                    $condition = "id = ".$business_id;
                    $business_data['main_photo'] = $business_photo_list[0]['photo_name'];
                    $this->Common_function_model->update($this->table_name,$business_data,$condition);
                    $condition = "id = ".$business_photo_list[0]['id'];
                    $business_primary_data['is_primary'] = 1;
                    $this->Common_function_model->update("user_business_photos",$business_primary_data,$condition);
                  } else {
                    $condition = "id = ".$business_id;
                    $business_data['main_photo'] = '';
                    $this->Common_function_model->update($this->table_name,$business_data,$condition);
                  }
              }
            }

              $status_code = 200;
              $response = array(
                "success" =>  true,
                "status" => $status_code,
                "message" =>  $this->lang->line('business_photo_deleted'),
                "data"  =>  array()
              );
          } else {

              $status_code = 202;
              $response = array(
                "success" =>  true,
                "status" => $status_code,
                "message" =>  $this->lang->line('image_not_match'),
                "data"  =>  array()
            );
          }
      } else {

    		  $status_code = 400;
            $response = array(
              "success" =>  true,
              "status" => $status_code,
              "message" =>  $this->lang->line('image_id_not_get'),
              "data"  =>  array()
          );
      }

      $this->response($response,$status_code);
    }

    /********************************* End chapter APIs ****************************************/

    public function category_wise_business_get()
    {

      $search_text = $this->input->get("search_text");
      $b_cat = $category_id = $this->input->get("category_id");
      $condition = "status = 1";
      $fields = array("id","name");
      $join_tables = array();

      if(!empty($category_id)){
        $condition .= " and id = ".$category_id;
      }

      $business_category = $this->Common_function_model->getmultiple_tables_records("category_management",$fields,$join_tables,"left","",$condition,"","","","modified_date","desc");

     // echo $this->db->last_query(); exit;

      $user_category_business = array();

      if(!empty($business_category)){
        foreach($business_category as $val){
          $category_id = $val['id'];

          $url = $this->config->item("business_pic_big_url");
          $fields = array(
            "ubm.id",
            "ubm.id as business_id",
            "cm.id as category_id",
            "cm.name as category_name",
            "lm.id as userId",
            "concat_ws(' ',lm.first_name,lm.last_name) as user_name",
            "ubm.name as business_name",
            "ubm.name",
	          "ubm.short_description",
            "ubm.description",
            "ubm.address",
            "ubm.state_id",
            "sm.state_name",
            "ubm.city_id",
            "cmn.city_name",
            "ubm.postcode",
            "concat('".$url."',ubm.main_photo) as main_photo",
            "concat('".$url."',ubm.main_photo) as business_photo",
	          "ubm.business_type",
            "ubm.website",
            "ubm.created_date",
            "case when ube.id is not null then ube.id else 0 end as enquiry_id"
          );

          $join_tables = array(
            "login_master as lm"        =>  "lm.id = ubm.user_id",
            "category_management as cm" =>  "cm.id = ubm.category_id",
            "state_master as sm"        =>  "sm.id = ubm.state_id",
            "city_management as cmn"    =>  "cmn.id = ubm.city_id",
            "user_buiness_enquiry as ube" =>  "ube.business_id = ubm.id and (ube.from_user_id = ".$this->system_user_id." or ube.to_user_id = ".$this->system_user_id.")",
            //"user_business_photos as ubp" => "ubp.business_id = ubm.id"
          );
          
          $condition = "cm.id = ".$category_id." and ubm.status = 1";

	        $user_list = array();
          if(!empty($search_text)){
            $join_tables["business_tags as bt"] = "bt.user_business_id = ubm.id";

            $condition .= " and (bt.tag_name like '%".$search_text."%' or ubm.name like '%".$search_text."%')";

            $user_profile = $this->config->item("user_pic_thumb_url");
            $dummy_image = $this->config->item("dummy_user_image");
            $fld = array(
              "lm.id as userId",
              "lm.id as userId",
              "concat_ws(' ',CONCAT(UCASE(SUBSTRING(lm.first_name, 1, 1)),LCASE(SUBSTRING(lm.first_name, 2))),CONCAT(UCASE(SUBSTRING(lm.last_name, 1, 1)),LCASE(SUBSTRING(lm.last_name, 2)))) as name",
              "lm.email",
              "case when lm.role_type = 3 then 'President' when lm.role_type = 4 then 'Vice President' when lm.role_type = 5 then 'Circle Leader'
              when lm.role_type = 6 then 'Deputy Circle Leader' when lm.role_type then 'Member' end as role_type",
              "lm.mobile_primary",
              "lm.mobile_secondary",
              "lm.address",
              "case when lm.profile_photo != '' then concat('".$user_profile."',lm.profile_photo) else '".$dummy_image."' end as profile_pic",
            );
            $jon_tbl = array();
            $con = "concat_ws(' ',lm.first_name,lm.last_name) like '%".$search_text."%' or lm.mobile_primary like '%".$search_text."%' or lm.email like '%".$search_text."%'";
            $user_list = $this->Common_function_model->getmultiple_tables_records("login_master as lm",$fld,$jon_tbl,"left","",$con,"","","10","lm.first_name","asc","lm.id");
          }

          $order_by = "ubm.modified_date";
          $order_type = "desc";
          $user_business = $this->Common_function_model->getmultiple_tables_records("user_business_management as ubm",$fields,$join_tables,"left","",$condition,"","","",$order_by,$order_type,"ubm.id");
          // lq();echo "<br/><br/>";
          if(!empty($user_business)){
            $user_category_business[] = array(
              "category_id" =>  $val['id'],
              "category_name" =>  $val['name'],
              "business_list" =>  $user_business,
            );
          }
        }
      }
	  else{
		  $order_by = "ubm.id";
		  $order_type = "desc";
	  }

      $premium_business = array();
		if(empty($b_cat)){
		  $condition = "ubm.status = 1 and ubm.business_type = 1";
		  $order_by = "ubm.id";
		  $order_type = "desc";
		  $premium_business = $this->Common_function_model->getmultiple_tables_records("user_business_management as ubm",$fields,$join_tables,"left","",$condition,"","","",$order_by,$order_type,"ubm.id");

		}
        //pr($user_category_business);exit;
      $status_code = 200;
      $response = array(
        "success" =>  true,
        "status" => $status_code,
        "message" =>  $this->lang->line('common_success'),
        "premium_business"  =>  $premium_business,
        "data"  =>  $user_category_business,
      	"users" =>  !empty($user_list)?$user_list:array()
      );

	if(!empty($b_cat)){
        unset($response["premium_business"]);
      }

      $this->response($response,$status_code);
    }

 /*
    Description : To get the list of users who msg with merchant
    Author name : Amee Savaliya
    Input Parameter :
    Date : 25-11-2019
    */
    public function merchante_business_user_list_get()
    {
      $user_id = $this->system_user_id;
      $page_id = $this->input->get('page_id');
      $limit = $this->config->item("perpage");
      $category_id = $this->input->get("category_id");
      $business_id = $this->input->get("id");

      $offset = 0;
      if(!empty($page_id) && $page_id != 1){
       $offset = ($page_id - 1)*$limit;
      }

      $dummy_image = $this->config->item("dummy_user_image");
      $user_thumb = $this->config->item("user_pic_thumb_url");
      $fields = array(
        "ube.id as enquiry_id",
        "ube.business_id",
        "lm.id as user_id",
        "concat_ws(' ',lm.first_name,lm.last_name) as name",
        "case when lm.profile_photo != '' and lm.profile_photo is not null then concat('".$user_thumb."',lm.profile_photo) else '".$dummy_image."' end as profile_photo",
        "DATE_FORMAT(ube.created_at, '%d-%m-%Y %H:%i') as created_date"
      );

      $join_tables = array(
        "login_master as lm"  =>  "lm.id = ube.from_user_id",
      );

      //$condition = "ube.to_user_id = ".$user_id." and ube.business_id = ".$business_id;
	$condition = "ube.business_id = ".$business_id;
      $business = $this->Common_function_model->getmultiple_tables_records("user_buiness_enquiry as ube",$fields,$join_tables,"left","",$condition,"",$limit,$offset,"ube.id","desc","lm.id");

      $total_rows = $this->Common_function_model->getmultiple_tables_records("user_buiness_enquiry as ube",array("ube.id"),$join_tables,"","",$condition,"","","","","","lm.id");

      $status_code = 200;
      $response = array(
        "success" =>  true,
        "status" => $status_code,
        "message" =>  $this->lang->line('common_success'),
        "data"  =>  $business,
        "total_rows" =>  count($total_rows)
      );
	//pr($response);exit;
      $this->response($response,$status_code);
    }

    /*
    Description : To get the list of msg between user & merchant
    Author name : Amee Savaliya
    Input Parameter :
    Date : 25-11-2019
    */
    public function merchante_business_msg_list_get()
    {
      $user_id = $this->system_user_id;
      $page_id = $this->input->get('page_id');
      $enquiry_id = $this->input->get('enquiry_id');
      $limit = $this->config->item("perpage");
      $category_id = $this->input->get("category_id");
      $dummy_image = $this->config->item("dummy_user_image");
      $user_thumb = $this->config->item("user_pic_thumb_url");
      $business_id = $this->input->get("business_id");
      //pr($_GET);exit;
      if(empty($enquiry_id) && !empty($business_id)){

        $condition = "id = ".$business_id;
        $check_owner = $this->Common_function_model->getmultiple_tables_records("user_business_management",array("user_id"),"","","",$condition);

        if(!empty($check_owner) && $check_owner[0]["user_id"] == $this->system_user_id){
            $condition = "business_id = ".$business_id." and to_user_id = ".$this->system_user_id;
        }
        else{
            $condition = "business_id = ".$business_id." and from_user_id = ".$this->system_user_id;
        }

        $check = $this->Common_function_model->getmultiple_tables_records("user_buiness_enquiry",array("id"),"","","",$condition,"","1","","id","asc");
	    //lq();
	    //prd($check);
	    if(!empty($check)){
          $enquiry_id = $check[0]["id"];
        }
      }

      $offset = 0;
      if(!empty($page_id) && $page_id != 1){
       $offset = ($page_id - 1)*$limit;
      }
	$business = array();
	$total_rows = array();
	if(!empty($enquiry_id)){
      $fields = array(
        "ubm.id",
        "ubm.id as business_id",
        "ubm.enquiry_id",
        "ubm.message",
        "lm.id as user_id",
        "concat_ws(' ',lm.first_name,lm.last_name) as name",
        "case when lm.profile_photo != '' and lm.profile_photo is not null then concat('".$user_thumb."',lm.profile_photo) else '".$dummy_image."' end as profile_photo",
        "DATE_FORMAT(ubm.created_at, '%d-%m-%Y %H:%i') as created_date"
      );
      $join_tables = array(
        "login_master as lm"  =>  "lm.id = ubm.from_user_id",
        //"user_buiness_enquiry as ube"  =>  "ube.id = ubm.enquiry_id",
      );

      $condition = "ubm.enquiry_id = ".$enquiry_id;

      $business = $this->Common_function_model->getmultiple_tables_records("user_enquiry_message as ubm",$fields,$join_tables,"left","",$condition,"",$limit,$offset,"ubm.id","desc","ubm.id");

 	 $total_rows = $this->Common_function_model->getmultiple_tables_records("user_enquiry_message as ubm",array("ubm.id"),$join_tables,"","",$condition,"","","","","","ubm.id");
	}

      $status_code = 200;
      $response = array(
        "success" =>  true,
        "status" => $status_code,
        "message" =>  $this->lang->line('common_success'),
        "data"  =>  $business,
        "total_rows" =>  count($total_rows)
      );

      $this->response($response,$status_code);
    }

     public function add_business_enquiry_post()
     {
        $business_id = $this->input->post("business_id");
        $message = $this->input->post("message");
        $from_user_id = $this->system_user_id;
        $to_user_id = $this->input->post("to_user_id");
        $enquiry_id = $this->input->post("enquiry_id");
	//pr($_POST);exit;
	if(!empty($business_id) && empty($enquiry_id)){
	$condition = "id = ".$business_id;
        $check_business = $this->Common_function_model->getmultiple_tables_records("user_business_management",array("user_id"),"","","",$condition);

        if(!empty($check_business)){
			  if($check_business[0]["user_id"] == $this->system_user_id){
				$condition = "business_id = ".$business_id." and to_user_id = ".$this->system_user_id;
				$check = $this->Common_function_model->getmultiple_tables_records("user_buiness_enquiry",array("id","from_user_id"),"","","",$condition,"","1","","id","asc");

				if(!empty($check)){
				  $enquiry_id = $check[0]["id"];
				  $to_user_id = $check[0]["from_user_id"];
				}
				else{
				  $enquiry_id = 0;
				}
			  }
			  else{
				$condition = "business_id = ".$business_id." and from_user_id = ".$this->system_user_id;
				$check = $this->Common_function_model->getmultiple_tables_records("user_buiness_enquiry",array("id","to_user_id"),"","","",$condition,"","1","","id","asc");

				if(!empty($check)){
				  $enquiry_id = $check[0]["id"];
				  $to_user_id = $check[0]["to_user_id"];
				}
				else{
				  $enquiry_id = 0;
				}
			  }
			}
	}

	if(!empty($enquiry_id)){

		$get_business_id = $this->Common_function_model->getmultiple_tables_records("user_buiness_enquiry",array("business_id"),"","","","id = ".$enquiry_id);
		$business_id = $get_business_id[0]["business_id"];
	}

	// Get user details for from_user_id and to_user_id
	$condition = "id = ".$business_id;
        $get_to_user = $this->Common_function_model->getmultiple_tables_records("user_business_management",array("user_id"),"","","",$condition);

        if(!empty($get_to_user) && $get_to_user[0]["user_id"] != $this->system_user_id)
		{
            $to_user_id = $get_to_user[0]["user_id"];
        }
        else if(!empty($get_to_user) && $get_to_user[0]["user_id"] == $this->system_user_id)
		{
          if(!empty($enquiry_id)){

              $condition = "id = ".$enquiry_id;
              $to_user = $this->Common_function_model->getmultiple_tables_records("user_buiness_enquiry",array("from_user_id"),"","","",$condition);

              $to_user_id = $to_user[0]["from_user_id"];
          }
          else{
            $to_user_id = $to_user_id;
          }
        }
        else{
          $to_user_id = $to_user_id;
        }

        $success_message = $this->lang->line("common_enquiry_added_successfully_label");

        if(empty($enquiry_id)){
          $user_enquiry = array(
            "business_id" =>  $business_id,
            "message"   =>  $message,
            "from_user_id" =>  $this->system_user_id,
            "to_user_id" =>  $to_user_id,
            "created_at"  =>  date("Y-m-d H:i:s")
          );

          $enquiry_add_id = $this->Common_function_model->insert("user_buiness_enquiry",$user_enquiry);

        }
        else{
          $enquiry_add_id = $enquiry_id;
          $success_message = $this->lang->line("common_message_successfully_label");
        }

        $add_message = array(
          "enquiry_id"  =>  $enquiry_add_id,
          "from_user_id"     =>  $this->system_user_id,
          "to_user_id"     =>  $to_user_id,
          "message"     =>  $message,
          "created_at"  =>  date("Y-m-d H:i:s")
        );

        $enquiry_add_id = $this->Common_function_model->insert("user_enquiry_message",$add_message);

		$fields = array("enquiry_id");

		$condition = array(
				"id"  =>  $enquiry_add_id
		  );

      $enq_data = $this->Common_function_model->getmultiple_tables_records("user_enquiry_message",$fields,"","","",$condition);
	  $response_data['enquiry_id'] = $enq_data[0]['enquiry_id'];

	  // Send push notification

	  $get_name = $this->Common_function_model->getmultiple_tables_records("login_master",array("concat_ws(' ',first_name,last_name) as name"),"","","","id = ".$from_user_id);

          $user_data = array(0=>$to_user_id);
          $msg = "You have received enquiry from ";
          if(!empty($get_name)){
            $msg .= $get_name[0]["name"];
          }

		//prd($response_data);

		$this->Common_function_model->send_push_notification($user_data,$msg,0,$business_id,2,$response_data['enquiry_id']);

		//prd($response_data);
		//$response_data['enquiry_id'] = $enquiry_add_id;

        $status_code = 200;
        $response = array(
          "success"=> true,
          "message"=> $success_message,
          "status" => $status_code,
          "data"  =>  $response_data
        );

        $this->response($response,$status_code);
    }

    public function get_business_photo_limit_get(){

        $admin_role = array(3,4,5,6);
        if(in_array($this->system_user_role,$admin_role)){

          $fields = array(
            "ub.max_upload_images"
          );
          $join_tables = array();
          $condition = "ub.role_type = ".$this->system_user_role;
          $get_limit = $this->Common_function_model->getmultiple_tables_records("user_badges as ub",$fields,$join_tables,"left","",$condition);
        }
        else if($this->system_user_role == 7){

          $fields = array("ub.max_upload_images");
          $join_tables = array(
            "login_master as lm"  =>  "lm.user_badge = ub.id and ub.role_type = 7",
          );
          $condition = "lm.id = ".$this->system_user_id;
          $get_limit = $this->Common_function_model->getmultiple_tables_records("user_badge as ub",$fields,$join_tables,"left","",$condition);
        }

        $success_message = $this->lang->line("success");
        $status_code = 200;
        $response_data = array(
          "max_upload_limit"  =>  !empty($get_limit) ? $get_limit[0]["max_upload_images"] : 1
        );
        $response = array(
          "success"=> true,
          "message"=> $success_message,
          "status" => $status_code,
          "data"  =>  $response_data
        );

        $this->response($response,$status_code);
    }

}

