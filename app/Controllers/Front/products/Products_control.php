<?php
namespace App\Controllers\Front\products;
use App\Controllers\BaseController;

/*
@Description    : Event Management
@Author         : Tushar Solanki
@Date           : 10-05-2020
*/

class Products_control extends BaseController 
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
        $this->user_product_table = 'user_business_products';
        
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
            "main_title" => 'Products',            
        );

        // Get list of products added by user

        $fields = array(
          'ubpm.id',
          'ubpm.name',
          'ubpp.photo_name',
          'ubpm.description',
          'ubpm.price',
          'cm.name as category_name',
          'ubm.name as business_name',
          'ubpm.status',
        );
        $where = 'ubpm.user_id = '.$this->user_session['id'];

        $join_tables = array(
          "user_business_products_photos as ubpp" => "ubpp.product_id = ubpm.id",
          "category_management as cm" =>  "cm.id = ubpm.category_id",
          "user_business_management as ubm" =>  "ubm.id = ubpm.business_id"
        );

        $sortfield = 'id';
        $sortby = 'desc';

        $q_data_all = array(
            "table" => $this->user_product_table." as ubpm",
            "fields" => $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "num" => 10,
            "orderby" => $sortfield,
            "sort" => $sortby,
            "wherestring" => $where,
        );
        $data['product_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);

       // echo $this->db->last_query();

       // prd($data['product_list']);

        $data['main_content'] = $this->user_type . '/products/list'; 
        $data['profile_header'] = $this->load->view($this->user_type . '/user/profile_header', NULL, TRUE);
        $data['profile_menu'] = $this->load->view($this->user_type . '/user/profile_menu', NULL, TRUE);

        $this->load->view('front/include/template', $data);
    }

    /*
    @Description    : Edit Product
    @Author         : Tushar Solanki
    @input          : user_id, product_id
    @output         : Edit Product
    @Date           : 18-06-2020
   */
    
  public function edit_user_product() 
  {
      $data['user_data'] = $this->user_data;

      $data['front_data'] = array(
          "main_title" => 'Product',            
      );

      // Get list of business added by user

      $id = $this->uri->segment(3);
      $user_id = $this->user_session['id'];
        
        $fields = array(
          'ubpm.id',
          'ubpm.name',
          'ubpp.photo_name',
          'ubpm.description',
          'ubpm.price',
          'ubpm.business_id',
          'ubpm.category_id',
          'cm.name as category_name',
          'ubm.name as business_name',
          'ubpm.status'
        );
        $where = array('ubpm.id' => $id,'ubpm.user_id'=>$user_id);

        $join_tables = array(
          "user_business_products_photos as ubpp" => "ubpp.product_id = ubpm.id",
          "category_management as cm" =>  "cm.id = ubpm.category_id",
          "user_business_management as ubm" =>  "ubm.id = ubpm.business_id"
        );

        $sortfield = 'id';
        $sortby = 'desc';

        $q_data_all = array(
            "table" => $this->user_product_table." as ubpm",
            "fields" => $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "num" => 10,
            "orderby" => $sortfield,
            "sort" => $sortby,
            "wherestring" => $where,
        );
        $result = $this->Common_function_model->getmultiple_tables($q_data_all);

      //  $result = $this->Common_function_model->getmultiple_tables($sq_data_all);

       // prd($result); 

        if(empty($result))
        {
            redirect('user/products');
        }
       
         // Get a list of user business
         $match = array('user_id'=>$user_id);
         $sortfield = 'id';
         $sortby = 'desc';
         
         $sq_data_all = array
         (
             "table" => "user_business_management",
             "sort" => $sortby,
             "orderby" => $sortfield,  
             "condition" => $match
         );
         $data['business_list']  = $this->Common_function_model->getmultiple_tables($sq_data_all);

        // Get list of categories

        $sortfield = 'id';
        $sortby = 'desc';      
        
        $q_data_all = array(
            "table" => "category_management",
            "sort" => $sortby,
            "orderby" => $sortfield,  
            );
        
        $data['category_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);

        $data['edit_product'] = $result;

      // prd($result);
       
      $data['main_content'] = $this->user_type . '/products/add_edit_product'; 
      $data['profile_header'] = $this->load->view($this->user_type . '/user/profile_header', NULL, TRUE);
      $data['profile_menu'] = $this->load->view($this->user_type . '/user/profile_menu', NULL, TRUE);

      $this->load->view('front/include/template', $data);
  }

  /*
    @Description    : Add product
    @Author         : Tushar Solanki
    @input          : id
    @output         : Add product
    @Date           : 18-06-2020
   */
    
  public function add_user_product() 
  {     
        $data['user_data'] = $this->user_data;

        $sortfield = 'id';
         $sortby = 'desc';

         // Get a list of user business
        $user_id = $this->user_session['id'];
	      $match = array('user_id'=>$user_id);
        
        $sq_data_all = array
        (
            "table" => "user_business_management",
            "sort" => $sortby,
            "orderby" => $sortfield,  
            "condition" => $match
        );
        $data['business_list']  = $this->Common_function_model->getmultiple_tables($sq_data_all);
         
         // Get a list of category
	       $q_data_all = array (
            "table" => "category_management",
            "sort" => $sortby,
            "orderby" => $sortfield,  
          );
			   $this->db->order_by("id", "desc");
        $data['category_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);
       
      $data['main_content'] = $this->user_type . '/products/add_edit_product'; 
      $data['profile_header'] = $this->load->view($this->user_type . '/user/profile_header', NULL, TRUE);
      $data['profile_menu'] = $this->load->view($this->user_type . '/user/profile_menu', NULL, TRUE);

      $this->load->view('front/include/template', $data);
  }

  /*
    @Description    : Add / Update user products
    @Author         : Tushar Solanki
    @input          : id
    @output         : Add / Update user products
    @Date           : 18-06-2020
   */
    
  public function add_update_product() 
  {
     // prd($_POST);
      $product_id = $this->input->post('product_id');
      
      $cdata['name'] = $this->input->post('product_name');
      $cdata['user_id'] = $this->user_session['id'];
      $cdata['business_id'] = $this->input->post('business_id');
      $cdata['description'] = $this->input->post('description');
      $cdata['category_id'] = $this->input->post('category_id');
      $cdata["price"] = $this->input->post('price');

      // Upload Image Start
      $old_photo_name = $this->input->post('old_photo_name');
      $thumb_dir = $this->config->item('product_pic_thumb_path');
      $bgImgPath = $this->config->item('product_pic_big_path');

      $this->load->model('Imageupload_model');
      if (!empty($_FILES['photo_name']['name'])) {

        // If image is exist then delete it

        if(!empty($old_photo_name) && file_exists($bgImgPath.$old_photo_name)){
          unlink($bgImgPath.$old_photo_name);
        }
        if(!empty($old_photo_name) && file_exists($thumb_dir.$old_photo_name)){
          unlink($thumb_dir.$old_photo_name);
        }

        // Upload and update new image

         $uploadFile = 'photo_name';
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
             $photo_name = $image_name;
         }

         $cbpp_data["photo_name"] = $photo_name;
        
        }
      // Upload Image end

      if(!empty($product_id))
      {
        $cdata['id'] = $product_id;
        $cdata['modified_date'] = date('Y-m-d H:i:s');
        $cdata['modified_by'] = $this->user_session['id']; 
        $match = array('id' => $cdata['id'],'user_id' => $this->user_session['id']);
        $this->Common_function_model->update($this->user_product_table, $cdata, $match);

        // Update product photo table start

      if (!empty($_FILES['photo_name']['name'])) 
      {
          
          $sortfield = 'id';
          $sortby = 'desc';

          $match = array('product_id'=>$product_id);
          
          $sq_data_all = array
          (
              "table" => "user_business_products_photos",
              "sort" => $sortby,
              "orderby" => $sortfield,  
              "condition" => $match
          );
          $photo_list  = $this->Common_function_model->getmultiple_tables($sq_data_all);

         // prd($photo_list);

          if(!empty($photo_list))
          {
            $cbpp_data['product_id'] = $product_id;
            $cbpp_data['modified_date'] = date('Y-m-d H:i:s');
            $cbpp_data['modified_by'] = $this->user_session['id']; 
            $match = array('id' => $photo_list[0]['id']);
            $this->Common_function_model->update('user_business_products_photos', $cbpp_data, $match);

          }
          else
          {
            $cbpp_data['product_id'] = $product_id;
            $cbpp_data['created_date'] = date('Y-m-d H:i:s');
            $cbpp_data['created_by'] = $this->user_session['id'];   
            $inserted_data = $this->Common_function_model->insert('user_business_products_photos', $cbpp_data);

          }
      }

    // Update product photo table end

       // echo $this->db->last_query(); exit;
      }else{
        $cdata['created_date'] = date('Y-m-d H:i:s');
        $cdata['created_by'] = $this->user_session['id'];   
        $last_product_id = $this->Common_function_model->insert($this->user_product_table, $cdata);

        $cbpp_data['product_id'] = $last_product_id;
        $cbpp_data['created_date'] = date('Y-m-d H:i:s');
        $cbpp_data['created_by'] = $this->user_session['id'];   
        $inserted_data = $this->Common_function_model->insert('user_business_products_photos', $cbpp_data);
      }      

      redirect('user/products');
  }

  function delete_product()
  {
    $id = $this->uri->segment(3);
    if (!empty($id)) {
        $match = array('id' => $id, 'user_id' => $this->user_session['id']);
        $this->Common_function_model->delete($this->user_product_table,$match);
        unset($id);
    }

    redirect('user/products');
  }

}

