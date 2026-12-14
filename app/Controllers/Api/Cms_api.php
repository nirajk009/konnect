<?php
namespace App\Controllers\Api;
use App\Controllers\ApiBaseController;
/*
    @Description : CMS controller
    @Author 	 : Rahul Jhaveri
    @Date  		 : 18-10-2019
*/

//require_once APPPATH . 'third_party/PaypalPayouts/PaypalPayouts.php';

class Cms_api extends ApiBaseController {

  function __construct()
  {
        parent::__construct();
		$this->table_name = 'cms_management';
  }

  public function introScreens_get()
  {
    $intro_screens = array(
      array(
        "step" => 1,
        "title" => "Smart Management",
        "highlighted_title" => "*Stronger Business*",
        "description" => "Everything you need to manage your business, people, and daily operations in one place.",
        "button_text" => "Next",
        "show_skip" => true,
        "skip_text" => "Skip"
      ),
      array(
        "step" => 2,
        "title" => "Keep Your Team And",
        "highlighted_title" => "*Business* Moving Forward",
        "description" => "Everything you need to manage your business, people, and daily operations in one place.",
        "button_text" => "Next",
        "show_skip" => true,
        "skip_text" => "Skip"
      ),
      array(
        "step" => 3,
        "title" => "Growth Today",
        "highlighted_title" => "*Success Tomorrow*",
        "description" => "Everything you need to manage your business, people, and daily operations in one place.",
        "button_text" => "Get Started",
        "show_skip" => false,
        "skip_text" => ""
      )
    );

    $response = array(
      "success" => true,
      "status" => 200,
      "message" => "Intro screens fetched successfully.",
      "data" => $intro_screens
    );

    $this->response($response, 200);
  }

  public function forgotPasswordScreens_get()
  {
    $screens = array(
      array(
        "step" => 1,
        "screen" => "forgot_password",
        "title" => "Forgot Password?",
        "highlighted_text" => "Password?",
        "description" => "Enter your email address to reset your password. Use code 1234 to continue.",
        "email_placeholder" => "Enter your email"
      ),
      array(
        "step" => 2,
        "screen" => "verify_email",
        "title" => "Verify Email Address",
        "highlighted_text" => "Email Address",
        "description" => "Enter code 1234 to verify your email address."
      ),
      array(
        "step" => 3,
        "screen" => "reset_password",
        "title" => "Reset Password",
        "highlighted_text" => "Password",
        "description" => "Forgot your password? No worries. Please type in a password you'll remember.",
        "password_placeholder" => "Password",
        "confirm_password_placeholder" => "Confirm Password"
      ),
      array(
        "step" => 4,
        "screen" => "password_changed",
        "title" => "Password Changed",
        "highlighted_text" => "Changed",
        "description" => "Your password has been changed successfully."
      )
    );

    $this->response(array(
      "status" => "success",
      "code" => 200,
      "message" => "Password reset screens fetched successfully.",
      "data" => $screens,
      "success" => true
    ), 200);
  }

    /*
    Description : List of CMS
    Author name : Rahul Jhaveri
    Input Parameter :
    Date : 18-10-2019
    */
    public function cms_list_get()
	  {
	    $id = $this->input->get('cms_id');
      $page_id = $this->input->get('page_id');
      $limit = $this->config->item("perpage");

      $offset = 0;
      if(!empty($page_id) && $page_id != 1){
        $offset = ($page_id - 1)*$limit;
      }

	     $condition = array(
        "status"    =>  1,
        "cms_type"    =>  "2 or 3",
        "published" =>  2
		  );

	   // Select record by id
      $image_url = $this->config->item("cms_pic_big_url");
  	  if(!empty($id))
  	  {
  		  $condition["id"] = $id;
  	  }

      $fields = array(
        "id",
        "title",
        "description",
        "case when image is not null then concat('".$image_url."',image) else '' end as image"
      );

      $response_data1 = $this->Common_function_model->getmultiple_tables_records($this->table_name,$fields,"","","",$condition,"",$limit,$offset,"id","desc","");
       $response_data = array();
           if(!empty($response_data1))
            {
              $i = 0;
              foreach ($response_data1 as $raw) {
                foreach ($raw as $key => $value) {
                  
                  if($key == 'description')
                  {
                     $response_data[$i][$key] =  !empty($value)?strip_tags($value):'';
                  }
                  else
                  {
                     $response_data[$i][$key] = !empty($value)?$value:"";
                  }
               
              }
                $i++;
              }
            }
      //pr($fields); exit;
      $status_code = 200;
      $response["success"]  =  true;
      $response["status"]   =  $status_code;
      $response["message"]  = $this->lang->line('common_success');
      $response["data"]		= $response_data;

      $this->response($response,$status_code);
    }

    /********************************* End chapter APIs ****************************************/
}

