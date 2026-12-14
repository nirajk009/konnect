<?php
namespace App\Controllers\Front\profile;
use App\Controllers\BaseController;

/*
@Description    : User Profile
@Author         : Tushar Solanki
@Date           : 18-06-2020
*/

class Profile_control extends BaseController 
{

    function __construct() 
    {
        parent::__construct();
        $this->user_session = $this->session->userdata('user_session');
        $this->message_session = $this->session->userdata('message_session'); 
        //check_user_login();   
        $this->user_type  = 'front';
        $this->viewName = $this->uri->segment(2);
        $this->table_name = 'login_master';
        
        ini_set('memory_limit', '-1');
        set_time_limit(0);

        $website_slug  = $this->session->userdata('website_slug');

        if(!empty($website_slug))
        {
          $match = array('lm.website_slug' => $website_slug);
        }
        else{
          $id = $this->uri->segment(3);
           $match = array('lm.id' => $id);
        }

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
          "lm.website",
          "lm.dob",
          "lm.anniversary_date ",
		      "lm.join_date",
          "lm.expire_date",
          "lm.profile_photo",
          "lm.header_image",
          "ucft.chapter_id as chapter_id",
          "ur.name as user_role",
          "cm.name as chapter_name",
          "fm.name as forum_name",
          "lm.role_type",
          "ur.name as role",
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

      //  prd($this->user_data);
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

        //prd($data['user_data']);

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

        $data['main_content'] = $this->user_type . '/profile/list'; 

        $this->load->view('front/include/template', $data, NULL, TRUE);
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

        // Get list of businesses added by user

        $user_id = $this->user_data[0]['id'];

        $fields = array(
          'ubm.id',
          'ubm.name',
          'ubm.description',
          'ubm.website',
          'ubm.address',
          'cm.name as category_name',
          'ubm.main_photo',
		      'ubm.status',
		      'lm.mobile_primary as from_user_number'
        );

        if(!empty($this->user_session['role_type']) && ($this->user_session['role_type']=='1' || $this->user_session['role_type']=='2'))
        {
          $where = '';
        }else{          
          $where = 'ubm.user_id ='.$user_id;
        }
       
        $join_tables = array(
          "login_master as lm"   => "lm.id = ubm.user_id",
          "category_management as cm" =>  "cm.id = ubm.category_id"
        );

        $q_data_all = array(
            "table" => 'user_business_management as ubm',
            "fields" => $fields,
            "join_tables"  =>  $join_tables,
            "join_type" =>  "left",
            "num" => 10,
            "orderby" => "id",
            "sort" => "desc",
            "wherestring" => $where,
        );
        $data['business_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);

        //prd($data['business_list']);

        $data['main_content'] = $this->user_type . '/profile/business'; 

        $this->load->view('front/include/template', $data);
    }

     /*
    @Description    : User Business details
    @Author         : Tushar Solanki
    @input          : 
    @output         : User Business details
    @Date           : 07-06-2020
   */
    
  public function business_detail() 
  {
      $data['user_data'] = $this->user_data;

      $data['front_data'] = array(
          "main_title" => 'Business Detail',            
      );

      // Get list of businesses added by user

      $user_id = $this->user_session['id'];
      $business_id = $this->uri->segment(2);

      $fields = array(
        'ubm.id',
        'ubm.user_id',
        'ubm.name',
        'ubm.description',
        'ubm.website',
        'ubm.address',
        'cm.name as category_name',
        'ubm.main_photo',
        'ubm.status',
        'lm.mobile_primary as from_user_number'
      );

      if(!empty($this->user_session['role_type']) && ($this->user_session['role_type']=='1' || $this->user_session['role_type']=='2'))
      {
        $where = '';
      }else{          
        $where = 'ubm.status = 1 and ubm.id ='.$business_id;
      }
     
      $join_tables = array(
        "login_master as lm"   => "lm.id = ubm.user_id",
        "category_management as cm" =>  "cm.id = ubm.category_id"
      );

      $q_data_all = array(
          "table" => 'user_business_management as ubm',
          "fields" => $fields,
          "join_tables"  =>  $join_tables,
          "join_type" =>  "left",
          "num" => 10,
          "orderby" => "id",
          "sort" => "desc",
          "wherestring" => $where,
      );
      $data['datalist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

      //prd($data['business_list']);

      $data['main_content'] = $this->user_type . '/profile/business_detail'; 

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

        // Get list of products added by user
        $user_id = $this->user_data[0]['id'];

        $fields = array(
          'ubpm.id',
          'ubpm.name',
          'ubpp.photo_name',
          'ubpm.description',
          'ubpm.price',
          'cm.name as category_name',
          'ubm.name as business_name',
          'ubpm.status'
        );
        $where = 'ubpm.user_id = '.$user_id;
        
        $join_tables = array(
          "user_business_products_photos as ubpp" => "ubpp.product_id = ubpm.id",
          "category_management as cm" =>  "cm.id = ubpm.category_id",
          "user_business_management as ubm" =>  "ubm.id = ubpm.business_id"
        );

        $sortfield = 'id';
        $sortby = 'desc';

        $q_data_all = array(
            "table" => "user_business_products as ubpm",
            "fields" => $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "num" => 10,
            "orderby" => $sortfield,
            "sort" => $sortby,
            "wherestring" => $where,
        );

      $data['datalist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

      // prd($data['datalist']);

      $data['main_content'] = $this->user_type . '/profile/products'; 

      $this->load->view('front/include/template', $data);
  }

  /*
    @Description    : User products
    @Author         : Tushar Solanki
    @input          : 
    @output         : List of User products
    @Date           : 07-06-2020
   */
    
  public function product_detail() 
  {
      $data['front_data'] = array(
          "main_title" => 'Product Detail',            
      );
      
        // Get list of products added by user
        $product_id = $this->uri->segment(2);

        $fields = array(
          'ubpm.id',
          'ubpm.user_id',
          'ubpm.name',
          'ubpp.photo_name',
          'ubpm.description',
          'ubpm.price',
          'concat_ws(" ",lm.first_name,lm.last_name) as username',
          'cm.name as category_name',
          'ubm.name as business_name',
          'ubpm.status',
          'lm.mobile_primary as from_user_number'
        );
        $where = 'ubpm.id = '.$product_id;
        
        $join_tables = array(
          "login_master as lm" => "lm.id = ubpm.user_id",
          "user_business_products_photos as ubpp" => "ubpp.product_id = ubpm.id",
          "category_management as cm" =>  "cm.id = ubpm.category_id",
          "user_business_management as ubm" =>  "ubm.id = ubpm.business_id"
        );

        $sortfield = 'id';
        $sortby = 'desc';

        $q_data_all = array(
            "table" => "user_business_products as ubpm",
            "fields" => $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "num" => 10,
            "orderby" => $sortfield,
            "sort" => $sortby,
            "wherestring" => $where,
        );

      $data['datalist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

      // Other Products

      $user_id = $data['datalist'][0]['user_id'];

      $fields = array(
        'ubpm.id',
        'ubpm.name',
        'ubpp.photo_name',
        'ubpm.description',
        'ubpm.price',
        'concat_ws(" ",lm.first_name,lm.last_name) as username',
        'cm.name as category_name',
        'ubm.name as business_name',
        'ubpm.status',
        'lm.mobile_primary as from_user_number'
      );
      $where = 'lm.status = 1 and ubpm.id!='.$product_id.' and ubpm.status = 1 and ubpm.user_id = '.$user_id;
      
      $join_tables = array(
        "login_master as lm" => "lm.id = ubpm.user_id",
        "category_management as cm" =>  "cm.id = ubpm.category_id",
        "user_business_products_photos as ubpp" => "ubpp.product_id = ubpm.id",
        "user_business_management as ubm" =>  "ubm.id = ubpm.business_id"
      );

      $sortfield = 'id';
      $sortby = 'desc';

      $q_data_all = array(
          "table" => "user_business_products as ubpm",
          "fields" => $fields,
          "join_tables" =>  $join_tables,
          "join_type" =>  "left",
          "num" => 4,
          "orderby" => $sortfield,
          "sort" => $sortby,
          "wherestring" => $where,
      );

    $data['other_products'] = $this->Common_function_model->getmultiple_tables($q_data_all);

     // prd($data['other_products']);

      $data['main_content'] = $this->user_type . '/profile/product_detail'; 

      $this->load->view('front/include/template', $data);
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

      $header_image = $this->user_data[0]['header_image'];
      $thumb_dir = $this->config->item('user_header_thumb_path');
      $bgImgPath = $this->config->item('user_header_big_path');

      $profile_pic = '';
      $this->load->model('Imageupload_model');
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
         $condition = "id = ".$this->user_session['id'];
         $this->Common_function_model->update($this->table_name, $data,$condition);
      }
      
      setcookie("update_header_image", true, time() + (60 * 1)); // 60 seconds ( 1 minute) * 1 = 1 minutes

      redirect('user/header_image');
    }

}

