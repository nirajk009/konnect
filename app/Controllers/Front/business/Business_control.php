<?php
namespace App\Controllers\Front\business;
use App\Controllers\BaseController;

/*
@Description    : Event Management
@Author         : Tushar Solanki
@Date           : 10-05-2020
*/

class Business_control extends BaseController 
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
        $this->user_business_table = 'user_business_management';
        
        ini_set('memory_limit', '-1');
        set_time_limit(0);

        $id = $this->user_session['id'];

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
    @Description    : List of all the busienss of users
    @Author         : Tushar Solanki
    @input          : user_id
    @output         : List of all business
    @Date           : 18-06-2020
   */
    
    public function index() 
    {
        $data['user_data'] = $this->user_data;

        $data['front_data'] = array(
            "main_title" => 'Business',            
        );

        // Get list of businesses added by user

        $fields = array(
          'ubm.id',
          'ubm.name',
          'ubm.description',
          'ubm.website',
          'cm.name as category_name',
          'ubm.main_photo',
		      'ubm.status',
		      'lm.mobile_primary as from_user_number'
        );

        if(!empty($this->user_session['role_type']) && ($this->user_session['role_type']=='1' || $this->user_session['role_type']=='2'))
        {
          $where = '';
        }else{          
          $where = 'ubm.user_id ='.$this->user_session['id'];
        }
       
        $join_tables = array(
          "login_master as lm"   => "lm.id = ubm.user_id",
          "category_management as cm" =>  "cm.id = ubm.category_id"
        );

        $q_data_all = array(
            "table" => $this->user_business_table.' as ubm',
            "fields" => $fields,
            "join_tables"  =>  $join_tables,
            "join_type" =>  "left",
            "num" => 10,
            "orderby" => "id",
            "sort" => "desc",
            "wherestring" => $where,
        );
        $data['business_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);

        $data['main_content'] = $this->user_type . '/business/list'; 
        $data['profile_header'] = $this->load->view($this->user_type . '/user/profile_header', NULL, TRUE);
        $data['profile_menu'] = $this->load->view($this->user_type . '/user/profile_menu', NULL, TRUE);

        $this->load->view('front/include/template', $data);
    }

    /*
    @Description    : Edit user business
    @Author         : Tushar Solanki
    @input          : user_id, business_id
    @output         : Edit user business
    @Date           : 18-06-2020
   */
    
  public function edit_user_business() 
  {
      $data['user_data'] = $this->user_data;

      $data['front_data'] = array(
          "main_title" => 'Business',            
      );

      // Get list of business added by user

      $id = $this->uri->segment(3);
      $user_id = $this->user_session['id'];

        $match = array('id' => $id,'user_id'=>$user_id);
        
        $sq_data_all = array
        (
            "table" => "user_business_management",
            "condition" => $match
        );
        $result = $this->Common_function_model->getmultiple_tables($sq_data_all);

        if(empty($result))
        {
            redirect('user/business');
        }
  			 $sortfield = 'id';
         $sortby = 'desc';
         
         // Get a list of category
	       $q_data_all = array (
            "table" => "category_management",
            "sort" => $sortby,
            "orderby" => $sortfield,  
          );
			   $this->db->order_by("id", "desc");
        $data['catelist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

        // Get a list of states

        $fields = array("id","state_name");
        $condition = "status = 1 and country_id = 1";
        $data["state"] = $this->Common_function_model->getmultiple_tables_records("state_master",$fields,"","","",$condition,"","","","state_name","asc");
      
        // Get a list of cities
        $state_id = $result[0]['state_id'];

        if(!empty($state_id)){
          $condition = "state_id = ".$state_id;
          $data['city'] = $this->Common_function_model->getmultiple_tables_records("city_management",array("id","city_name"),"","","",$condition,"","","","city_name","asc");
        }

        // Get a list of areas
        $city_id = $result[0]['city_id'];

        if(!empty($city_id)){
          $condition = "city_id = ".$city_id;
          $data['area'] = $this->Common_function_model->getmultiple_tables_records("area_management",array("id","area_name"),"","","",$condition,"","","","area_name","asc");
        }

        $condition = "business_id =".$id;
        $data['multiple_business_photo'] = $this->Common_function_model->getmultiple_tables_records("user_business_photos",array("business_id","photo_name","is_primary"),"","","",$condition);
       // pr($data['multiple_business_photo']); exit;

        $data['edit_business'] = $result;

      // prd($data['edit_business']);
       
      $data['main_content'] = $this->user_type . '/business/add_edit_business'; 
      $data['profile_header'] = $this->load->view($this->user_type . '/user/profile_header', NULL, TRUE);
      $data['profile_menu'] = $this->load->view($this->user_type . '/user/profile_menu', NULL, TRUE);

      $this->load->view('front/include/template', $data);
  }

  /*
    @Description    : Edit user business
    @Author         : Tushar Solanki
    @input          : user_id, business_id
    @output         : Edit user business
    @Date           : 18-06-2020
   */
    
  public function add_user_business() 
  {     
      $data['user_data'] = $this->user_data;
      $user_id = $this->user_session['id'];

      $match = array('user_id'=>$user_id);
      
      $sq_data_all = array
      (
          "table" => "user_business_management",
          "condition" => $match
      );
      $business_list = $this->Common_function_model->getmultiple_tables($sq_data_all);

      if(!empty($business_list) && count($business_list)>=2)                                
      {
          redirect('user/business');
      }

        $sortfield = 'id';
         $sortby = 'desc';
         
         // Get a list of category
	       $q_data_all = array (
            "table" => "category_management",
            "sort" => $sortby,
            "orderby" => $sortfield,  
          );
			   $this->db->order_by("id", "desc");
        $data['catelist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

        // Get a list of states

        $fields = array("id","state_name");
        $condition = "status = 1 and country_id = 1";
        $data["state"] = $this->Common_function_model->getmultiple_tables_records("state_master",$fields,"","","",$condition,"","","","state_name","asc");

      $data['main_content'] = $this->user_type . '/business/add_edit_business'; 
      $data['profile_header'] = $this->load->view($this->user_type . '/user/profile_header', NULL, TRUE);
      $data['profile_menu'] = $this->load->view($this->user_type . '/user/profile_menu', NULL, TRUE);

      $this->load->view('front/include/template', $data);
  }

  /*
    @Description    : Update user business
    @Author         : Tushar Solanki
    @input          : user_id, business_id
    @output         : Update user business
    @Date           : 18-06-2020
   */
    
  public function add_update_business() 
  {
      $business_id = $this->input->post('business_id');
      
      $cdata['name'] = $this->input->post('company_name');
      $cdata['user_id'] = $this->user_session['id'];
      $cdata['description'] = $this->input->post('description');
      $cdata['category_id'] = $this->input->post('category_id');
      $cdata["website"] = $this->input->post('website');
      $cdata["address"]  =  $this->input->post('address');
      $cdata["state_id"]  =  $this->input->post('state');
      $cdata["city_id"]  =  $this->input->post('city');                   
      $cdata["area_id"]  =  $this->input->post('area_id');                   
      $cdata["postcode"]  =  $this->input->post('postcode');

      // Upload Image Start
      $old_main_photo = $this->input->post('old_main_photo');
      $thumb_dir = $this->config->item('business_pic_thumb_path');
      $bgImgPath = $this->config->item('business_pic_big_path');

      $profile_pic = '';
      $this->load->model('Imageupload_model');
      if (!empty($_FILES['main_photo']['name'])) {

        // If image is exist then delete it

        if(file_exists($bgImgPath.$old_main_photo)){
          unlink($bgImgPath.$old_main_photo);
        }
        if(file_exists($thumb_dir.$old_main_photo)){
          unlink($thumb_dir.$old_main_photo);
        }

        // Upload and update new image

         $uploadFile = 'main_photo';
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

         $cdata["main_photo"] = $header_image;
        }
      // Upload Image end

      if(!empty($business_id))
      {
        $cdata['id'] = $this->input->post('business_id');
        $cdata['modified_date'] = date('Y-m-d H:i:s');
        $cdata['modified_by'] = $this->user_session['id']; 
        $match = array('id' => $cdata['id'],'user_id' => $this->user_session['id']);
        $this->Common_function_model->update($this->user_business_table, $cdata, $match);
      }else{
        $cdata['created_date'] = date('Y-m-d H:i:s');
        $cdata['created_by'] = $this->user_session['id'];   
        $inserted_data = $this->Common_function_model->insert($this->user_business_table, $cdata);
      }

      redirect('user/business');
  }

  function delete_business()
  {
    $id = $this->uri->segment(3);
    if (!empty($id)) {
        $match = array('id' => $id, 'user_id' => $this->user_session['id']);
        $this->Common_function_model->delete($this->user_business_table,$match);
        unset($id);
    }

    redirect('user/business');
  }

}

