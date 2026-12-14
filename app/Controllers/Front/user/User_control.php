<?php
namespace App\Controllers\Front\user;
use App\Controllers\BaseController;

/*
@Description    : Event Management
@Author         : Tushar Solanki
@Date           : 10-05-2020
*/

class User_control extends BaseController 
{

    function __construct() 
    {
        parent::__construct();
        $this->user_session = $this->session->userdata('user_session');
        $this->message_session = $this->session->userdata('message_session'); 
        check_user_login();   
        $this->user_type  = 'front';
        $this->viewName = $this->uri->segment(2);
        $this->table_name = 'login_master';
        
        ini_set('memory_limit', '-1');
        set_time_limit(0);

        $id = $this->user_session['id'];
        $this->user_id = $this->user_session['id'];

        $match = array('lm.id' => $id);
        $join_tables = array(
          "user_chapter_forum_transaction as ucft"  =>  "ucft.user_id = lm.id",
          "chapter_management as cm" =>  "cm.id = ucft.chapter_id",
          "forum_management as fm" =>  "fm.id = ucft.forum_id",
          "user_role as ur" =>  "ur.id = lm.role_type"
        );

        $fields = array(
          "lm.id",
          "lm.first_name",
          "lm.last_name",
          "lm.website_slug",
          "lm.email",
          "lm.short_description",
          "lm.our_team",
          "lm.mobile_primary",
          "lm.mobile_secondary",
          "lm.address",
          "lm.country_id",
          "lm.state_id",
          "lm.city_id",
          "lm.area_id",
          "lm.postcode",
          "lm.dob",
          "lm.anniversary_date ",
		      "lm.join_date",
          "lm.expire_date",
          "lm.profile_photo",
          "lm.business_logo",
          "lm.header_image",
          "ucft.chapter_id as chapter_id",
          "ur.name as user_role",
          "cm.name as chapter_name",
          "fm.name as forum_name",
          "lm.role_type",
          "lm.user_badge",
          "ucft.forum_id as forum_id",
          "lm.facebook",
          "lm.instagram",
          "lm.twitter",
          "lm.linkedin",
        );

        $sq_data_all = array(
            "table" => $this->table_name.' as lm',
            "fields"  =>  $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "condition" => $match
        );

        $this->user_data = $this->Common_function_model->getmultiple_tables($sq_data_all);
    }

    /*
    @Description    : Event Listing Page
    @Author         : Tushar Solanki
    @input          : 
    @output         : CMS Details
    @Date           : 09-08-2017
   */
    
    public function index() 
    {
        $data['user_data'] = $this->user_data;
        $country_id = $this->user_data[0]['country_id'];
        $state_id = $this->user_data[0]['state_id'];
        $city_id = $this->user_data[0]['city_id'];

       // prd($data);

        // Get list of country name

        $fields = array("id","country_name");
        $condition = "status = 1";
        $data["country"] = $this->Common_function_model->getmultiple_tables_records("country_master",$fields,"","","",$condition,"","","","country_name","asc");

        // Get list of state name

        if(!empty($country_id))
        {
            $fields = array("id","state_name");
            $condition = "status = 1 and country_id = ".$country_id;
            $data["state"] = $this->Common_function_model->getmultiple_tables_records("state_master",$fields,"","","",$condition,"","","","state_name","asc");
        }

        if(!empty($state_id)){
          $condition = "state_id = ".$state_id;
          $data['city'] = $this->Common_function_model->getmultiple_tables_records("city_management",array("id","city_name"),"","","",$condition,"","","","city_name","asc");
        }

        if(!empty($city_id)){
          $condition = "city_id = ".$city_id;
          $data['area'] = $this->Common_function_model->getmultiple_tables_records("area_management",array("id","area_name"),"","","",$condition,"","","","area_name","asc");
        }

       // prd($this->user_session); 
        $data['front_data'] = array(
            "main_title" => 'Dashboard',            
        );

        $data['main_content'] = $this->user_type . '/user/list'; 
       // $data['profile_header'] = $this->load->view($this->user_type . '/user/profile_header', NULL, TRUE);
        $data['profile_menu'] = $this->load->view($this->user_type . '/user/profile_menu', NULL, TRUE);
        $data['footer_content'] = "front/user/add_js";

        $this->load->view('front/include/template', $data, NULL, TRUE);
    }

    /*
    @Description    : Update User Profile
    @Author         : Tushar Solanki
    @input          : 
    @output         : Update User Profile
    @Date           : 13-06-2020
   */
    
  public function update_user_profile() 
  {
       // prd($_POST);
       $this->form_validation->set_rules('website_slug', 'website_slug', 'trim|required|callback_check_title[""]');
			 $this->form_validation->set_message('check_title', 'This website is already exists');
            
			if ($this->form_validation->run() == FALSE) {

        $data['user_data'] = $this->user_data;
        $country_id = $this->user_data[0]['country_id'];
        $state_id = $this->user_data[0]['state_id'];
        $city_id = $this->user_data[0]['city_id'];

       // prd($data);

        // Get list of country name

        $fields = array("id","country_name");
        $condition = "status = 1";
        $data["country"] = $this->Common_function_model->getmultiple_tables_records("country_master",$fields,"","","",$condition,"","","","country_name","asc");

        // Get list of state name

        if(!empty($country_id))
        {
            $fields = array("id","state_name");
            $condition = "status = 1 and country_id = ".$country_id;
            $data["state"] = $this->Common_function_model->getmultiple_tables_records("state_master",$fields,"","","",$condition,"","","","state_name","asc");
        }

        if(!empty($state_id)){
          $condition = "state_id = ".$state_id;
          $data['city'] = $this->Common_function_model->getmultiple_tables_records("city_management",array("id","city_name"),"","","",$condition,"","","","city_name","asc");
        }

        if(!empty($city_id)){
          $condition = "city_id = ".$city_id;
          $data['area'] = $this->Common_function_model->getmultiple_tables_records("area_management",array("id","area_name"),"","","",$condition,"","","","area_name","asc");
        }

        $data['main_content'] = $this->user_type . '/user/list'; 
         $data['profile_menu'] = $this->load->view($this->user_type . '/user/profile_menu', NULL, TRUE);
         $data['footer_content'] = "front/user/add_js";
 
         $this->load->view('front/include/template', $data, NULL, TRUE);
      }
      else{
        $cdata['first_name'] = $this->input->post('first_name');
        $cdata['last_name'] = $this->input->post('last_name');
        $cdata['website_slug'] = $this->input->post('website_slug');
        $cdata['mobile_primary'] = $this->input->post('mobile_primary');
        $cdata['mobile_secondary'] = $this->input->post('mobile_secondary');
        $cdata['dob'] = databasedateformat($this->input->post('dob'));
        $cdata['anniversary_date'] = databasedateformat($this->input->post('anniversary_date'));
        $cdata['address'] = $this->input->post('address');
        $cdata['country_id'] = $this->input->post('country_id');
        $cdata['state_id'] = $this->input->post('state_id');
        $cdata['city_id'] = $this->input->post('city_id');
        $cdata['area_id'] = $this->input->post('area_id');

        //prd($cdata);

        $id = $this->user_session['id'];
        $match = array('id'=>$id);

        $update = $this->Common_function_model->update('login_master',$cdata,$match);

        setcookie("update_user_profile", true, time() + (60 * 1)); // 60 seconds ( 1 minute) * 1 = 1 minutes

        redirect('user/dashboard');
      }
  }

    /*
    @Description    : User Businesses
    @Author         : Tushar Solanki
    @input          : 
    @output         : List of User Businesses
    @Date           : 07-06-2020
   */
    
  public function business() 
    {
        $data['user_data'] = $this->user_data;

        $data['front_data'] = array(
            "main_title" => 'Business',            
        );

        $data['main_content'] = $this->user_type . '/user/business'; 
        $data['profile_header'] = $this->load->view($this->user_type . '/user/profile_header', NULL, TRUE);
        $data['profile_menu'] = $this->load->view($this->user_type . '/user/profile_menu', NULL, TRUE);

        $this->load->view('front/include/template', $data);
    }

    /*
    @Description    : User products
    @Author         : Tushar Solanki
    @input          : 
    @output         : List of User products
    @Date           : 07-06-2020
   */
    
  public function products() 
  {

    $data['user_data'] = $this->user_data;

      $data['front_data'] = array(
          "main_title" => 'Products',            
      );

      $data['main_content'] = $this->user_type . '/user/products'; 
      $data['profile_header'] = $this->load->view($this->user_type . '/user/profile_header', NULL, TRUE);
      $data['profile_menu'] = $this->load->view($this->user_type . '/user/profile_menu', NULL, TRUE);

      $this->load->view('front/include/template', $data);
  }

  /*
    @Description    : User Social Media
    @Author         : Tushar Solanki
    @input          : 
    @output         : List of User Social Media
    @Date           : 07-06-2020
   */
    
  public function social_media() 
  {

    $data['user_data'] = $this->user_data;

      $data['front_data'] = array(
          "main_title" => 'Social Media',            
      );

      $data['main_content'] = $this->user_type . '/user/social_media'; 
      $data['profile_menu'] = $this->load->view($this->user_type . '/user/profile_menu', NULL, TRUE);

      $this->load->view('front/include/template', $data);
  }

  /*
    @Description    : User Social Media Update
    @Author         : Tushar Solanki
    @input          : 
    @output         : Update User Social Media
    @Date           : 13-06-2020
   */
    
  public function social_media_update() 
  {
        $cdata['facebook'] = $this->input->post('facebook');
        $cdata['instagram'] = $this->input->post('instagram');
        $cdata['twitter'] = $this->input->post('twitter');
        $cdata['linkedin'] = $this->input->post('linkedin');

        $id = $this->user_session['id'];
        $match = array('id'=>$id);

        $update = $this->Common_function_model->update('login_master',$cdata,$match);

        setcookie("social_media_update", true, time() + (60 * 1)); // 60 seconds ( 1 minute) * 1 = 1 minutes

        redirect('user/social-media');
  }

  /*
    @Description    : User Change Password
    @Author         : Tushar Solanki
    @input          : 
    @output         : User Change Password
    @Date           : 07-06-2020
   */
    
  public function change_password() 
  {

      $data['user_data'] = $this->user_data;

      $data['front_data'] = array(
          "main_title" => 'Change Password',            
      );

      $data['main_content'] = $this->user_type . '/user/change_password'; 
     // $data['profile_header'] = $this->load->view($this->user_type . '/user/profile_header', NULL, TRUE);
      $data['profile_menu'] = $this->load->view($this->user_type . '/user/profile_menu', NULL, TRUE);

      $this->load->view('front/include/template', $data);
  }

  /*
    @Description    : User Update Password
    @Author         : Tushar Solanki
    @input          : 
    @output         : User Update Password
    @Date           : 10-06-2020
   */

  public function password_update() 
  {
        $this->load->library('form_validation');

       // prd($_POST);

        if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('submit') === 'Submit') 
        {
           
            $this->form_validation->set_rules('oldpassword', 'Old password', 'trim|required|callback_check_old_password');
            $this->form_validation->set_rules('password', 'password', 'trim|required|matches[cpassword]');
            $this->form_validation->set_rules('cpassword', 'confirm password', 'trim|required');

            if ($this->form_validation->run() == FALSE) 
            {
               // echo "3"; exit;
                $data['main_content'] = $this->user_type . '/user/change_password'; 
                $data['profile_menu'] = $this->load->view($this->user_type . '/user/profile_menu', NULL, TRUE);
                $this->load->view($this->user_type.'/include/template', $data);
            }
            else 
            {
               // echo "22"; exit;
                $id = $this->user_session['id'];
                $password = $this->Common_function_model->encrypt_script($this->input->post('oldpassword'));

                $fields = array('id','email');
                $match = array('id'=>$id, 'password'=>$password);
                $sq_data_all = array
                (
                "table" => 'login_master',
                "fields" => $fields,
                "condition" => $match
                );
                $result = $this->Common_function_model->getmultiple_tables($sq_data_all);

                //prd($result);

                if (!empty($result) && count($result) > 0) 
                {            
                    $cdata['password'] = $this->Common_function_model->encrypt_script($this->input->post('password'));

                    $match = array('id'=>$id);
                    $update = $this->Common_function_model->update('login_master',$cdata,$match);

                   /* $response = array(
                        "status" => $this->lang->line('message_type_success'),
                        "message" => $this->lang->line('password_change_succ')
                    );
                    $this->session->set_userdata('change_password_session', $response); */
                    setcookie("password_change_succ", true, time() + (60 * 1)); // 60 seconds ( 1 minute) * 1 = 1 minutes

                    redirect('user/change-password');
                } 
                else 
                {
                    $response = array(
                        "status" => $this->lang->line('message_type_failed'),
                        "message" => $this->lang->line('invalid_old_password')
                    );
                    $this->session->set_userdata('change_password_session', $response);

                    redirect('user/change-password');
                }
            }

        } else {

         //   echo "2"; exit;
            $response = array(
            "status" => $this->lang->line('message_type_failed'),
            "message" => $this->lang->line('common_error_msg')
            );
            $this->session->set_flashdata('change_password_session', $response);
            redirect('user/change-password');
        }
    }

    /*
    @Description    : Check user old password
    @Author         : Tushar Solanki
    @input          : 
    @output         : 
    @Date           : 10-06-2020
   */

    function check_old_password(){

        $id = $this->user_session['id'];
        $old_password = $this->input->post("oldpassword");

        $old_password = $this->Common_function_model->encrypt_script($old_password);
        
        $match = array('id'=>$id, 'password'=>$old_password);
        $fields = array('id','email');
        $sq_data_all = array
        (
        "table" => 'login_master',
        "fields" => $fields,
        "condition" => $match
        );
        $result = $this->Common_function_model->getmultiple_tables($sq_data_all);
        //echo $this->db->last_query();
       // prd($result);
        if(empty($result)){
            $this->form_validation->set_message('check_old_password', "Old password is not valid");
            return false;
        }   
        else{
            return true;
        }     
    }

    /*
    @Description    : Get list of states by country id
    @Author         : Tushar Solanki
    @input          : country_id
    @output         : List of all states of that country
    @Date           : 15-06-2020
   */

  public function get_state(){
    $country_id = $this->input->get('country_id');

    $condition = "country_id = ".$country_id;
    $state = $this->Common_function_model->getmultiple_tables_records("state_master",array("id","state_name"),"","","",$condition,"","","","state_name","asc");

    $html = '<option value="">Select State</option>';
    if(!empty($state)){
      foreach($state as $val){
        $html .= "<option value='".$val['id']."'>".ucwords($val['state_name'])."</option>";
      }
    }
    echo $html;
  }

    /*
    @Description    : Get list of cities by state id
    @Author         : Tushar Solanki
    @input          : state_id
    @output         : List of all cities of that state
    @Date           : 15-06-2020
   */

    public function get_city(){
        $state_id = $this->input->get('state_id');
  
        $condition = "state_id = ".$state_id;
        $city = $this->Common_function_model->getmultiple_tables_records("city_management",array("id","city_name"),"","","",$condition,"","","","city_name","asc");
  
        $html = '<option value="">Select City</option>';
        if(!empty($city)){
          foreach($city as $val){
            $html .= "<option value='".$val['id']."'>".ucwords($val['city_name'])."</option>";
          }
        }
        echo $html;
      }

     /*
    @Description    : Get list of areas by city id
    @Author         : Tushar Solanki
    @input          : city_id
    @output         : List of all areas of that city
    @Date           : 15-06-2020
   */

    public function get_area(){
        $city_id = $this->input->get('city_id');
  
        $condition = "city_id = ".$city_id;
        $area = $this->Common_function_model->getmultiple_tables_records("area_management",array("id","area_name"),"","","",$condition,"","","","area_name","asc");
  
        $html = '<option value="">Select Area</option>';
        if(!empty($area)){
          foreach($area as $val){
            $html .= "<option value='".$val['id']."'>".ucwords($val['area_name'])."</option>";
          }
        }
        echo $html;
      }

    /*
    @Description    : User header image
    @Author         : Tushar Solanki
    @input          : user_id
    @output         : User header image
    @Date           : 15-06-2020
   */

  public function header_image()
  {
       $data['user_data'] = $this->user_data;
        
        $data['main_content'] = $this->user_type . '/user/header_image'; 
        $data['profile_menu'] = $this->load->view($this->user_type . '/user/profile_menu', NULL, TRUE);
        $data['footer_content'] = "front/user/add_js";

        $this->load->view('front/include/template', $data, NULL, TRUE);
  }
      /*
    @Description    : Update user header image
    @Author         : Tushar Solanki
    @input          : user_id
    @output         : Update user header image
    @Date           : 15-06-2020
   */

    public function update_header_image()
    {
      //prd($_POST);

      //  echo "<pre>"; print_r($_FILES); exit;

      $this->load->model('Imageupload_model');

      // Header Image Start
      $header_image = $this->user_data[0]['header_image'];
      $thumb_dir = $this->config->item('user_header_thumb_path');
      $bgImgPath = $this->config->item('user_header_big_path');

      if (!empty($_FILES['header_image']['name'])) {

        // If image is exist then delete it

        if(file_exists($bgImgPath.$header_image)){
          unlink($bgImgPath.$header_image);
        }
        if(file_exists($thumb_dir.$header_image)){
          unlink($thumb_dir.$header_image);
        }

        // Upload and update new image

         $uploadFile = 'header_image';
         $thumb = "thumb";
         $hiddenImage = '';
         $small_image_size = array(
         array(
             'imagepath' => $thumb_dir,
             'width' => $this->config->item("user_thumb_image_width"),
             'Height' => $this->config->item("user_thumb_image_height")
         ));
         $image_name = $this->Imageupload_model->uploadBigImage($uploadFile, $bgImgPath, $thumb, $hiddenImage, $small_image_size, TRUE);
         if (!empty($image_name)) {
             $header_image = $image_name;
         }
         $data["header_image"] = $header_image;         
      }
      // Header Image End

      // Business Logo Start
      $business_logo = !empty($this->user_data[0]['business_logo'])?$this->user_data[0]['business_logo']:'';
      $thumb_dir = $this->config->item('user_business_thumb_path');
      $bgImgPath = $this->config->item('user_business_big_path');

      if (!empty($_FILES['business_logo']['name'])) {

        // If image is exist then delete it

        if(!empty($business_logo) && file_exists($bgImgPath.$business_logo)){
          @unlink($bgImgPath.$business_logo);
        }
        if(!empty($business_logo) && file_exists($thumb_dir.$business_logo)){
          @unlink($thumb_dir.$business_logo);
        }

        // Upload and update new image

         $uploadFile = 'business_logo';
         $thumb = "thumb";
         $hiddenImage = '';
         $small_image_size = array(
         array(
             'imagepath' => $thumb_dir,
             'width' => $this->config->item("user_business_logo_width"),
             'Height' => $this->config->item("user_business_logo_height")
         ));
         $image_name = $this->Imageupload_model->uploadBigImage($uploadFile, $bgImgPath, $thumb, $hiddenImage, $small_image_size, TRUE);
         if (!empty($image_name)) {
             $business_logo = $image_name;
         }
         $data["business_logo"] = $business_logo;         
      }
      // Business Logo End

      $condition = "id = ".$this->user_session['id'];
      $this->Common_function_model->update($this->table_name, $data,$condition);

      setcookie("update_header_image", true, time() + (60 * 1)); // 60 seconds ( 1 minute) * 1 = 1 minutes

      redirect('user/header_image');
    }
  
    /*
      @Description: Function for checking user already exist or not
      @Author: Samkit Kanadia
      @Input: - Email and id
      @Date: 4-7-2018
     */

    public function check_title($title = '', $user_id = '') {
      if (!empty($title) && $title != '' && !empty($user_id) && $user_id != '') {
           $title = $title;
           $user_id = $user_id;
          $boolean = 'yes';
      } else {
          $title = $this->input->get('title');
          $user_id = $this->input->get('id');
          $boolean = 'no';
      }
      $where_str = '';
      $message = '';

      if (!empty($title)) {
         
          $where_str = ' id != ' . $this->user_id . ' AND website_slug = "' . $title . '"';

         $field = array('id', 'website_slug', 'status');
         $sq_data_all = array
          (
          "table" => 'login_master',
          "fields" => $field,
          "wherestring" =>$where_str
         );
          $check_title = $this->Common_function_model->getmultiple_tables($sq_data_all);
          if (!empty($check_title)) {
              $message = "false";
          } else {
              $message = "true";
          }
      }

      if ($boolean == 'yes') {
          if ($message == 'true') {
              return TRUE;
          } else if ($message == 'false') {
              return FALSE;
          }
      } else {
          echo $message;
          exit;
      }
  }

}

