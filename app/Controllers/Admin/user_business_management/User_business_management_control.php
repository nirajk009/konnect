<?php
namespace App\Controllers\Admin\user_business_management;
use App\Controllers\AdminBaseController;

/*
  @Description: User controller
  @Author: Samkit Kanadia
  @Input:
  @Output:
  @Date: 4-7-2018
 */
class User_business_management_control extends AdminBaseController {

    function __construct() {
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        $this->message_session = $this->session->flashdata('message_session');
        check_admin_login();
        $this->viewname   = $this->router->uri->segments[2];
        $this->user_type  = 'admin';
        $this->table_name = 'user_business_management';
        $this->page_title = $this->lang->line('user_business_long');
    }

    /*
      @Description: Function for Get All User List
      @Author: Samkit Kanadia
      @Input: - Search value or null
      @Output: - all User list
      @Date: 4-7-2018
     */

     public function index_get(){
        $this->common_index();
      }

      public function index_post(){
        $this->common_index();
      }

      public function common_index() {
        $searchtext = '';
        $perpage = '';
        $searchtext = $this->input->post('searchtext');
        $sortfield = $this->input->post('sortfield');
        $sortby = $this->input->post('sortby');
        $perpage = $this->input->post('perpage');
        $allflag = $this->input->post('allflag');
        if (!empty($allflag) && ($allflag == 'all' || $allflag == 'changesorting' || $allflag == 'changesearch')) {
            $this->session->unset_userdata('user_business_sortsearchpage_data');
        }
        $data['sortfield'] = 'ubm.id';
        $data['sortby'] = 'desc';
        $config = config_pagination();
        $config['first_link'] = false;
        $config['last_link'] = false;
        $config['num_links'] = 2;
        $searchsort_session = $this->session->userdata('user_business_sortsearchpage_data');
        if (!empty($sortfield) && !empty($sortby)) {
            $data['sortfield'] = $sortfield;
            $data['sortby'] = $sortby;
        } else {
            if (!empty($searchsort_session['sortfield'])) {
                if (!empty($searchsort_session['sortby'])) {
                    $data['sortfield'] = $searchsort_session['sortfield'];
                    $data['sortby'] = $searchsort_session['sortby'];
                    $sortfield = $searchsort_session['sortfield'];
                    $sortby = $searchsort_session['sortby'];
                }
            } else {
                $sortfield = 'ubm.id';
                $sortby = 'desc';
            }
        }
        if (!empty($searchtext)) {
            $data['searchtext'] = $searchtext;
        } else {
            if (empty($allflag)) {
                if (!empty($searchsort_session['searchtext'])) {
                    $data['searchtext'] = $searchsort_session['searchtext'];
                    $searchtext = $data['searchtext'];
                } else {
                    $data['searchtext'] = '';
                }
            } else {
                $data['searchtext'] = '';
            }
        }
        if (!empty($perpage) && $perpage != 'null') {
            $data['perpage'] = $perpage;
            $config['per_page'] = $perpage;
        } else {
            if (!empty($searchsort_session['perpage'])) {
                $data['perpage'] = trim($searchsort_session['perpage']);
                $config['per_page'] = trim($searchsort_session['perpage']);
            } else {
                $config['per_page'] = PAGINATION_SIZE;
                $data['perpage'] = PAGINATION_SIZE;
            }
        }
        $config['base_url'] = site_url($this->user_type . '/' . $this->viewname);
        $config['is_ajax_paging'] = TRUE; // default FALSE
        $config['paging_function'] = 'ajax_paging'; // Your jQuery paging
        if (!empty($allflag) && ($allflag == 'all' || $allflag == 'changesorting' || $allflag == 'changesearch')) {
            $config['uri_segment'] = 0;
            $uri_segment = 0;
        } else {
            $config['uri_segment'] = 3;
            $uri_segment = $this->uri->segment(3);
        }
        $fields = array(
          'ubm.id',
          'ubm.name',
          'ubm.description',
          'concat_ws(" ",lm.first_name,lm.last_name) as username',
          'cm.name as category_name',
          'ubm.main_photo',
		      'ubm.status',
		      'lm.mobile_primary as from_user_number'
        );
        //prd($this->admin_session);
        if(!empty($this->admin_session['role_type']) && in_array((int) $this->admin_session['role_type'], array(1, 2), true))
        {
          $where = 'lm.is_deleted = 0 and ubm.is_deleted = 0';
        }else{
          $where = 'lm.is_deleted = 0 and ubm.is_deleted = 0 and ubm.user_id ='.$this->admin_session['id'];
        }
        $join_tables = array(
          "login_master as lm"   => "lm.id = ubm.user_id",
          "category_management as cm" =>  "cm.id = ubm.category_id"
        );
        if (!empty($searchtext)) {
            $searchkeyword = mysqli_real_escape_string($this->db->conn_id, (trim(stripslashes($searchtext))));
            $where .= ' and ((ubm.name LIKE "%' . $searchkeyword . '%") OR
            (ubm.description LIKE "%' . $searchkeyword . '%") OR
            (concat(" ",lm.first_name,lm.last_name) LIKE "%' . $searchkeyword . '%") OR (cm.name LIKE "%' . $searchkeyword . '%"))';
        }
        $q_data_all = array(
            "table" => $this->table_name.' as ubm',
            "fields" => $fields,
            "join_tables"  =>  $join_tables,
            "join_type" =>  "left",
            "num" => $config['per_page'],
            "offset" => $uri_segment,
            "orderby" => $sortfield,
            "sort" => $sortby,
            "wherestring" => $where,
        );
        $data['datalist'] = $this->Common_function_model->getmultiple_tables($q_data_all);
        //echo $this->db->last_query(); exit;
        // prd($data['datalist']);
        $q_data_all['offset'] = '';
        $q_data_all['num'] = '';
        $q_data_all['totalrow'] = '1';
        $config['total_rows'] = $this->Common_function_model->getmultiple_tables($q_data_all);
        // ******************************
        $start_no = (!empty($uri_segment) ? $uri_segment  : 0);
        $end_no = (($start_no) + $data['perpage']);
        if(!empty($config['total_rows']))
        {
            if($config['total_rows'] <= $end_no)
            {
                $data['available_record'] = "Showing ".(($start_no) + 1)." to ".$config['total_rows']." of ".$config['total_rows'];
            }
            else
            {
                $data['available_record'] = "Showing ".(($start_no) + 1)." to ".$end_no." of ".$config['total_rows'];
            }
        }
        //        echo $data['available_record'];
        // *******************************
        $data["title"] = "User Business Management";
        $data["add_link"] = $this->config->item("admin_base_url")."user_business_management/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        $user_sortsearchpage_data = array(
            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']);
        $this->session->set_userdata('user_business_sortsearchpage_data', $user_sortsearchpage_data);
        $data['uri_segment'] = $uri_segment;
        $flash_response = $this->session->flashdata('response');
        if (is_object($flash_response) && method_exists($flash_response, 'toArray')) {
            $flash_response = $flash_response->toArray();
        }
        $data['flash_response'] = $flash_response;

        if ($this->input->post('result_type') == 'ajax') {
            $this->load->view($this->user_type . '/' . $this->viewname . '/ajax_list', $data);
        } else {
            $data['main_content'] = $this->user_type . '/' . $this->viewname . "/list";
            $data['footer_content'] = $this->user_type . '/' . $this->viewname . "/list_js";
            $this->load->view('admin/include/template', $data);
        }
    }

    /*
      @Description: Function Add New User details
      @Author: Samkit Kanadia
      @Input: -
      @Output: - Load Form for add User details
      @Date: 4-7-2018
     */

    public function add_record_get() {
      if($this->business_pages['add_module'] == 1){
         $data["title"] = "Add user business";
  	     $data["viewname"] = $this->viewname;
  		   $sortfield = 'id';
         $sortby = 'desc';
         $where = 'role_type != 8';
  		   $q_data_all1 = array(
  					"table" => "login_master",
            "sort" => $sortby,
            "wherestring" => $where,
            "orderby" => $sortfield,
  			 );
  			 $data['userlist'] = $this->Common_function_model->getmultiple_tables($q_data_all1);
  	     $q_data_all = array(
           "table" => "category_management",
           "sort" => $sortby,
            "orderby" => $sortfield,
         );
         $data['catelist'] = $this->Common_function_model->getmultiple_tables($q_data_all);
         $fields = array("id","state_name");
         $condition = "status = 1";
         $data["state"] = $this->common_function_model->getmultiple_tables_records("state_master",$fields,"","","",$condition,"","","","state_name","asc");
         $data['main_content'] = "admin/" . $this->viewname . "/add";
        $data['footer_content'] = "admin/" . $this->viewname . "/add_js";
         $this->load->view('admin/include/template', $data);
      }
    }

    /*
      @Description: Function for Insert New user
      @Author: Samkit Kanadia
      @Input: - Details of new User which is inserted into DB
      @Output: - List of User with new inserted records
      @Date: 4-7-2018
     */

    public function insert_data_post() {
      if($this->business_pages['add_module'] == 1){
        $raw_user_id = $this->input->post('user_id');
        $user_id = is_array($raw_user_id) ? (int) ($raw_user_id[0] ?? 0) : (int) $raw_user_id;
        $_POST['user_id'] = $user_id;
        $count = 0;
        if ($user_id > 0) {
          $condition = "user_id = " . $user_id;
          if ($this->db->fieldExists('is_deleted', $this->table_name)) {
              $condition .= " and is_deleted = 0";
          }
          $user_business = $this->Common_function_model->getmultiple_tables_records("user_business_management",array("id","user_id"),"","","",$condition);
          $count = count($user_business);
        }
        if($count < 2)
        {
          if ($this->input->server('REQUEST_METHOD') == 'POST')
          {
              $this->form_validation->set_rules('name', 'Name', 'trim|required|min_length[2]|max_length[255]');
              $this->form_validation->set_rules('user_id', 'User', 'trim|required|integer');
              $this->form_validation->set_rules('category_id', 'Category', 'trim|required|integer');
              $this->form_validation->set_rules('state', 'State', 'trim|required|integer');
              $this->form_validation->set_rules('city', 'City', 'trim|required|integer');
              $this->form_validation->set_rules('address', 'Address', 'trim|required');
              $this->form_validation->set_rules('postcode', 'Postcode', 'trim|max_length[20]');
              $this->form_validation->set_rules('description', 'Description', 'trim');
  			      $this->form_validation->set_message('check_name', 'Name already exists');
              if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('response', array(
                    'status' => $this->lang->line('message_type_failed'),
                    'message' => strip_tags(validation_errors())
                ));
                redirect($this->user_type.'/'.$this->viewname.'/add_record');
              }
              else{
                $image_count = 0;
                $business_image = array();
                $media_file = array();
                $multiple_image_name = array_filter($_FILES["business_photo"]["name"] ?? array());
                if(!empty($_FILES) && !empty($_FILES["business_photo"]["name"])){
                    $image_count = count($multiple_image_name);
                }
                $condition = "id = " . $user_id;
                $user_role_badge = $this->Common_function_model->getmultiple_tables_records("login_master",array("role_type","user_badge"),"","","",$condition);
                $user_badge = !empty($user_role_badge) ? $user_role_badge[0]['user_badge'] : '';
                $user_role = !empty($user_role_badge) ? $user_role_badge[0]['role_type'] : '';
                $image_upload_count = 5;
                if($user_role == 2 || $user_role == 3 || $user_role == 4){
                    $image_upload_count = 5;
                }
                else if($user_role == 5 || $user_role == 6){
                    $image_upload_count = 2;
                }
                else if($user_role == 7){
                  if($user_badge == 1){
                    $image_upload_count = 2;
                  }
                  else if ($user_badge == 2){
                    $image_upload_count = 3;
                  }
                  else if ($user_badge == 3){
                    $image_upload_count = 5;
                  }
                  else{
                      $image_upload_count = 1;
                  }
                }
                if(!empty($image_count) && $image_count <= $image_upload_count){
                  $business_image = array();
                  $media_file = array_filter($_FILES["business_photo"]);
                  $bphoto = $_FILES["business_photo"];
                  if(!empty($media_file)){
                      $media_name = array_filter($media_file["name"]);
                      foreach($media_name as $key => $val){
                        $thumb_dir = $this->config->item('business_pic_thumb_path');
                        $bgImgPath = $this->config->item('business_pic_big_path');
                        $this->load->model('Imageupload_model');
                        if (!empty($media_name)) {
                           $uploadFile = 'business_photo';
                           $thumb = "thumb";
                           $hiddenImage = '';
                           $small_image_size = array(
                           array(
                               'imagepath' => $thumb_dir,
                               'width' => 100,
                               'Height' => 100
                           ));
                           $file_data = array(
                            "name"  =>  $bphoto["name"][$key],
                            "type"  =>  $bphoto["type"][$key],
                            "tmp_name"  =>  $bphoto["tmp_name"][$key],
                            "error" =>  $bphoto["error"][$key],
                            "size"  =>  $bphoto["size"][$key]
                           );
                           $_FILES["business_photo"] = $file_data;
                           $image_name = $this->Imageupload_model->uploadBigImage($uploadFile, $bgImgPath, $thumb, $hiddenImage, $small_image_size, TRUE);
                           if (!empty($image_name)) {
                               $business_image[] = $image_name;
                           }
                        }
                      }
                  }
                }
                  $data = array(
                    "name" => $this->input->post('name'),
                    "description" => $this->input->post('description'),
   					"user_id" => $user_id,
   					"category_id" => $this->input->post('category_id'),
   					"business_type" => $this->input->post('business_type'),
                    "website" => $this->input->post('website'),
                    "facebook_link" => $this->input->post('facebook_link'),
                    "instagram_link" => $this->input->post('instagram_link'),
                    "whatsapp_link" => $this->input->post('whatsapp_link'),
                    "youtube_link" => $this->input->post('youtube_link'),
                    "address"   =>  $this->input->post('address'),
                    "state_id"  =>  $this->input->post('state'),
                    "city_id"  =>  $this->input->post('city'),
                    "postcode"  =>  $this->input->post('postcode'),
                    "created_date" => date('Y-m-d H:i:s'),
                    "created_by" => $this->admin_session['id'],
                    "status" => 1,
                  );
                  if(!empty($business_image)){
                    $data["main_photo"] = $business_image[0];
                  }
                  $inserted_data = $this->Common_function_model->insert($this->table_name, $data);
                  if(!empty($business_image)){
                    $image_data = array();
                    foreach ($business_image as $key => $value) {
                      $image_data[] =  array(
                        'user_id' => $user_id,
                        'business_id' => $inserted_data,
                        'photo_name' => $value,
                        'is_primary' => $key == 0 ? 1 : 0,
                        "created_date" => date('Y-m-d H:i:s'),
                        "created_by" => $this->admin_session['id'],
                        "status" => 1,
                      );
                    }
                    $this->Common_function_model->insert_batch("user_business_photos",$image_data);
                  }
                  if (!empty($inserted_data)) {
                      $response = array(
                          "status" => $this->lang->line('message_type_success'),
                          "message" => $this->lang->line('common_add_success_msg')
                      );
                      $this->session->set_flashdata('response', $response);
                      redirect($this->user_type.'/'.$this->viewname);
                  } else {
                      $response = array(
                          "status" => $this->lang->line('message_type_failed'),
                          "message" => $this->lang->line('common_error_msg')
                      );
                      $this->session->set_flashdata('response', $response);
                      redirect($this->user_type.'/'.$this->viewname);
                  }
              }
          }else{
              $response = array(
                  "status" => $this->lang->line('message_type_failed'),
                  "message" => $this->lang->line('common_error_msg')
              );
              $this->session->set_flashdata('response', $response);
              redirect($this->user_type.'/'.$this->viewname);
          }
        } else {
              $response = array(
                  "status" => $this->lang->line('message_type_failed'),
                  "message" => $this->lang->line('common_max_allowed_business_msg')
              );
              $this->session->set_flashdata('response', $response);
              redirect($this->user_type.'/'.$this->viewname);
        }
      }
    }

	/*
      @Description: Function for checking user already exist or not
      @Author: Samkit Kanadia
      @Input: - Email and id
      @Date: 4-7-2018
     */

    public function check_name($name = '', $user_id = '') {
        if (!empty($name) && $name != '' && !empty($user_id) && $user_id != '') {
            $name = $name;
            $user_id = $user_id;
            $boolean = 'yes';
        } else {
            $name = $this->input->get('name');
            $user_id = $this->input->get('id');
            $boolean = 'no';
        }
        $where_str = '';
        $message = '';
        if (!empty($name)) {
            if (!empty($user_id) && !empty($name)) {
                $where_str = ' id != ' . $user_id . ' AND name = "' . $name . '"';
            } else if (!empty($name)) {
                $where_str = ' name = "' . $name . '"';
            }
           $field = array('id', 'name', 'status');
           $sq_data_all = array
            (
            "table" => 'user_business_management',
            "fields" => $field,
            "wherestring" =>$where_str
           );
            $check_name = $this->Common_function_model->getmultiple_tables($sq_data_all);
            if (!empty($check_name)) {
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

    /*
      @Description: Get Details of Edit user
      @Author: Samkit Kanadia
      @Input: - Id of User member whose details want to change
      @Output: - Details of user which id is selected for update
      @Date: 25-11-2016
     */

    public function edit_record_get() {
      if($this->business_pages['edit_module'] == 1){
        $id = $this->uri->segment(4);

        /*$data['smenu_title'] = $this->lang->line('user_left_menu15');
        $data['submodule'] = $this->lang->line('user_left_ssclient');*/
        $match = array('id' => $id);
        $sq_data_all = array
        (
            "table" => $this->table_name,
            "condition" => $match
        );
        $result = $this->Common_function_model->getmultiple_tables($sq_data_all);
        if(empty($result))
        {
            redirect($this->user_type.'/' . $this->viewname);
        }
  			 $sortfield = 'id';
         $sortby = 'desc';
         $where = 'role_type != 8';
         $q_data_all1 = array(
            "table" => "login_master",
            "sort" => $sortby,
            "wherestring" => $where,
            "orderby" => $sortfield,
         );
         $data['userlist'] = $this->Common_function_model->getmultiple_tables($q_data_all1);
	       $q_data_all = array (
            "table" => "category_management",
            "sort" => $sortby,
            "orderby" => $sortfield,
          );
			   $this->db->order_by("id", "desc");
        $data['catelist'] = $this->Common_function_model->getmultiple_tables($q_data_all);
        $data["to_user"] = array();
        if(!empty($result[0]['user_id'])){
            $fields = array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as name","role_type","user_badge");
            $condition = "status = 1 and role_type != 8 and id = ".$result[0]['user_id'];
            $data["to_user"] = $this->common_function_model->getmultiple_tables_records("login_master",$fields,"","","",$condition,"","","","id","desc");
        }
        $fields = array("id","state_name");
        $condition = "status = 1";
        $data["state"] = $this->common_function_model->getmultiple_tables_records("state_master",$fields,"","","",$condition,"","","","state_name","asc");
        $state_id = $result[0]['state_id'];
        $city_id = $result[0]['city_id'];
        if(!empty($state_id)){
          $condition = "state_id = ".$state_id;
          $data['city'] = $this->common_function_model->getmultiple_tables_records("city_management",array("id","city_name"),"","","",$condition,"","","","city_name","asc");
        }
        $condition = "business_id =".$id;
        $data['multiple_business_photo'] = $this->common_function_model->getmultiple_tables_records("user_business_photos",array("business_id","photo_name","is_primary"),"","","",$condition);
       // pr($data['multiple_business_photo']); exit;
        $data['editRecord'] = $result;
        $data['title'] = "Edit User";
        $data['main_content'] = $this->user_type .'/'. $this->viewname . "/add";
        $data['footer_content'] = $this->user_type .'/'. $this->viewname . "/add_js";
        $this->load->view($this->user_type.'/include/template', $data);
      }
    }

    /*
      @Description: Function for Update User Profile
      @Author: Samkit Kanadia
      @Input: - Update details of User
      @Output: - List with updated User details
      @Date: 4-7-2018
     */

    public function update_data_post() {
      if($this->business_pages['edit_module'] == 1){
        $this->load->library('form_validation');
        $cdata['id'] = $this->input->post('id');
        $match = array('id' => $cdata['id']);
        $sq_data_all = array
        (
            "table" => $this->table_name,
            "condition" => $match
        );
        $result = $this->Common_function_model->getmultiple_tables($sq_data_all);
        if (empty($result)) {
            $response = array(
                "status" => $this->lang->line('message_type_failed'),
                "message" => $this->lang->line('common_error_msg')
            );
            $this->session->set_flashdata('response', $response);
            redirect($this->user_type.'/' . $this->viewname);
        }
        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            $raw_user_id = $this->input->post('user_id');
            $user_id = is_array($raw_user_id) ? (int) ($raw_user_id[0] ?? 0) : (int) $raw_user_id;
            $_POST['user_id'] = $user_id;
            $this->form_validation->set_rules('name', 'Name', 'trim|required|min_length[2]|max_length[255]|callback_check_name['.$this->input->post('id').']');
            $this->form_validation->set_rules('user_id', 'User', 'trim|required|integer');
            $this->form_validation->set_rules('category_id', 'Category', 'trim|required|integer');
            $this->form_validation->set_rules('state', 'State', 'trim|required|integer');
            $this->form_validation->set_rules('city', 'City', 'trim|required|integer');
            $this->form_validation->set_rules('address', 'Address', 'trim|required');
            $this->form_validation->set_rules('postcode', 'Postcode', 'trim|max_length[20]');
            $this->form_validation->set_rules('description', 'Description', 'trim');
            $this->form_validation->set_message('check_name', 'Name already exists');
            if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('response', array(
                    'status' => $this->lang->line('message_type_failed'),
                    'message' => strip_tags(validation_errors())
                ));
                redirect($this->user_type.'/'.$this->viewname.'/edit_record/'.$cdata['id']);
          }
          else
          {
                $image_count = 0;
                $business_image = array();
                $media_file = array();
                $multiple_image_name = array_filter($_FILES["business_photo"]["name"] ?? array());
                if(!empty($_FILES) && !empty($_FILES["business_photo"]["name"])){
                    $image_count = count($multiple_image_name);
                }
                $condition = "id = " . $user_id;
                $user_role_badge = $this->Common_function_model->getmultiple_tables_records("login_master",array("role_type","user_badge"),"","","",$condition);
                $user_badge = !empty($user_role_badge) ? $user_role_badge[0]['user_badge'] : '';
                $user_role = !empty($user_role_badge) ? $user_role_badge[0]['role_type'] : '';
                $image_upload_count = 5;
                if($user_role == 2 || $user_role == 3 || $user_role == 4){
                    $image_upload_count = 5;
                }
                else if($user_role == 5 || $user_role == 6){
                    $image_upload_count = 2;
                }
                else if($user_role == 7){
                  if($user_badge == 1){
                    $image_upload_count = 2;
                  }
                  else if ($user_badge == 2){
                    $image_upload_count = 3;
                  }
                  else if ($user_badge == 3){
                    $image_upload_count = 5;
                  }
                  else{
                      $image_upload_count = 1;
                  }
                }//prd($_FILES);
                if(!empty($image_count) && $image_count <= $image_upload_count)
                {
                  $media_file = $_FILES["business_photo"]["name"];
                  $bphoto = $_FILES["business_photo"];
                  if(!empty($media_file))
                  {
                      //$media_name = $media_file["name"];
                      $k = 0;
                      foreach($media_file as $key => $val)
                      {
                        $thumb_dir = $this->config->item('business_pic_thumb_path');
                        $bgImgPath = $this->config->item('business_pic_big_path');
                        //$profile_pic = '';
                        $this->load->model('Imageupload_model');
                        if (!empty($media_file[$key]))
                        {
                           $uploadFile = 'business_photo';
                           $thumb = "thumb";
                           $hiddenImage = '';
                           $small_image_size = array(
                           array(
                               'imagepath' => $thumb_dir,
                               'width' => 100,
                               'Height' => 100
                           ));
                          $file_data = array(
                              "name"  =>  $bphoto["name"][$key],
                              "type"  =>  $bphoto["type"][$key],
                              "tmp_name"  =>  $bphoto["tmp_name"][$key],
                              "error" =>  $bphoto["error"][$key],
                              "size"  =>  $bphoto["size"][$key]
                          );
                         $_FILES["business_photo"] = $file_data;
                         $image_name = $this->Imageupload_model->uploadBigImage($uploadFile, $bgImgPath, $thumb, $hiddenImage, $small_image_size, TRUE);
                        // echo $image_name; exit;
                         if (!empty($image_name)) {
                               $business_image[$k] = $image_name;
                           }
                        }
                        $k++;
                      }
                  }
                }
            $cdata['name'] = $this->input->post('name');
            $cdata['description'] = $this->input->post('description');
            $cdata['user_id'] = $user_id;
            $cdata['business_type'] = $this->input->post('business_type');
            $cdata['category_id'] = $this->input->post('category_id');
            $cdata["website"] = $this->input->post('website');
            $cdata["facebook_link"] = $this->input->post('facebook_link');
            $cdata["instagram_link"] = $this->input->post('instagram_link');
            $cdata["whatsapp_link"] = $this->input->post('whatsapp_link');
            $cdata["youtube_link"] = $this->input->post('youtube_link');
            $cdata["address"]  =  $this->input->post('address');
            $cdata["city_id"]  =  $this->input->post('city');
            $cdata["postcode"]  =  $this->input->post('postcode');
            $cdata['modified_date'] = date('Y-m-d H:i:s');
			      $cdata['modified_by'] = $this->admin_session['id'];
            // pr($media_file); exit;
             if(!empty($media_file[0]) && !empty($business_image[0])){
               $cdata["main_photo"] = $business_image[0];
             }
            $this->Common_function_model->update($this->table_name, $cdata, array('id' => $cdata['id']));
            $condition = "business_id =".$cdata['id'];
            $multiple_business_photo = $this->common_function_model->getmultiple_tables_records("user_business_photos",array("id","business_id","photo_name","is_primary"),"","","",$condition);
           // pr($multiple_business_photo); exit;
            $thumb_dir = $this->config->item('business_pic_thumb_path');
            $bgImgPath = $this->config->item('business_pic_big_path');
          //  echo count($_FILES["business_photo"]["name"]); exit;
                for($i=1; $i<=count($media_file);$i++)
                {
                  if(!empty($media_file[$i]) && !empty($business_image[$i]))
                  {
                  //  echo "3"; exit;
                    if(file_exists($thumb_dir.$multiple_business_photo[$i-1]["photo_name"]))
                    {
                      unlink($bgImgPath.$multiple_business_photo[$i-1]["photo_name"]);
                      unlink($thumb_dir.$multiple_business_photo[$i-1]["photo_name"]);
                    }
                      $value = $business_image[$i];
                      $cbpdata =  array(
                        'user_id' => $user_id,
                        'business_id' => $cdata['id'],
                        'photo_name' => $value,
                        'is_primary' => 0,
                        "modified_date" => date('Y-m-d H:i:s'),
                        "modified_by" => $this->admin_session['id'],
                        "status" => 1,
                      );
                    //  prd($cbpdata); exit;
                      if(!empty($multiple_business_photo[$i-1]['id']))
                      {
                        $this->Common_function_model->update("user_business_photos", $cbpdata, array('id' => $multiple_business_photo[$i-1]['id']));
                      }
                      else{
                        $last_insert_id = $this->Common_function_model->insert('user_business_photos', $cbpdata);
                      }
                    //  echo $this->db->last_query(); exit;
                  }
                }
            $response = array(
                "status" => $this->lang->line('message_type_success'),
                "message" => $this->lang->line('common_edit_success_msg')
            );
            $searchsort_session = $this->session->userdata('user_business_sortsearchpage_data');
            $pagingid = !empty($searchsort_session['uri_segment']) ? $searchsort_session['uri_segment'] : 0;
            $this->session->set_flashdata('response', $response);
            redirect($this->user_type .'/'. $this->viewname . '/' . $pagingid);
         }
         }
         else
         {
            $response = array(
                "status" => $this->lang->line('message_type_failed'),
                "message" => $this->lang->line('common_error_msg')
            );
            $this->session->set_flashdata('response', $response);
            $data['editRecord'] = $result;
            $data['main_content'] = $this->user_type."/" . $this->viewname . "/add";
            $this->load->view($this->user_type."/include/template", $data);
        }
      }
    }

    /*
      @Description: Function for Active and Inactive By Admin
      @Author: Samkit Kanadia
      @Date: 4-7-2018
     */

    public function status_update_post() {
      if (!empty($this->business_pages['change_status']) && $this->business_pages['change_status'] == 1) {
        $id = (int) $this->uri->segment(4);
        $status = (int) $this->input->post('status');
        if (!in_array($status, array(0, 1), true)) {
            return $this->response->setStatusCode(400)->setJSON(array('success' => false, 'message' => 'Invalid status value.'));
        }
        $cdata = array(
            'status' => $status,
            'modified_by' => $this->admin_session['id'],
            'modified_date' => date('Y-m-d H:i:s')
        );
        $updated = $this->Common_function_model->update($this->table_name, $cdata, array('id' => $id, 'is_deleted' => 0));
        if (!$updated) {
            return $this->response->setStatusCode(500)->setJSON(array('success' => false, 'message' => 'Failed to update status.'));
        }
        return $this->response->setJSON(array(
            'success' => true,
            'status' => $status,
            'message' => 'User business status updated successfully.'
        ));
      }
      return $this->response->setStatusCode(403)->setJSON(array(
          'success' => false,
          'message' => 'Permission denied.'
      ));
    }

    public function status_update_get() {
        return $this->status_update_post();
    }

     /*
      @Description: Function for Bulk action to delete user
      @Author: Samkit Kanadia
      @Date: 4-7-2018
     */

    public function ajax_delete_all_post() {
      if (empty($this->business_pages['delete_module']) || $this->business_pages['delete_module'] != 1) {
          return $this->response
              ->setStatusCode(403)
              ->setJSON(array('success' => false, 'message' => 'Permission denied.'));
      }
      $delete_data = array(
          'is_deleted' => 1,
          'status' => 0,
          'deleted_by' => $this->admin_session['id'],
          'deleted_at' => date('Y-m-d H:i:s'),
          'modified_by' => $this->admin_session['id'],
          'modified_date' => date('Y-m-d H:i:s'),
      );
      $id = $this->input->post('single_remove_id');
      if (!empty($id)) {
          $this->Common_function_model->update($this->table_name, $delete_data, array('id' => $id, 'is_deleted' => 0));
          return $this->response->setJSON(array('success' => true, 'deleted_id' => (int) $id, 'message' => 'User business deleted successfully.'));
      }
      $array_data = (array) $this->input->post('myarray');
      if (!empty($array_data)) {
          foreach (array_unique(array_filter(array_map('intval', $array_data))) as $remove_id) {
              $this->Common_function_model->update($this->table_name, $delete_data, array('id' => $remove_id, 'is_deleted' => 0));
          }
          return $this->response->setJSON(array('success' => true, 'message' => 'Selected records deleted successfully.'));
      }
      return $this->response->setJSON(array('success' => false, 'message' => 'No record specified.'));
    }

    public function delete_record_get() {
        $id = $this->uri->segment(4);
        if (!empty($id) && !empty($this->business_pages['delete_module']) && $this->business_pages['delete_module'] == 1) {
            $delete_data = array(
                'is_deleted' => 1,
                'status' => 0,
                'deleted_by' => $this->admin_session['id'],
                'deleted_at' => date('Y-m-d H:i:s'),
                'modified_by' => $this->admin_session['id'],
                'modified_date' => date('Y-m-d H:i:s'),
            );
            $this->Common_function_model->update(
                $this->table_name,
                $delete_data,
                array('id' => $id, 'is_deleted' => 0)
            );
            $this->session->set_flashdata('response', array(
                'status' => $this->lang->line('message_type_success'),
                'message' => 'User business deleted successfully.'
            ));
        }
        redirect($this->user_type . '/' . $this->viewname);
    }

    public function delete_record_post() {
        return $this->delete_record_get();
    }

    /*
      @Description: Function for checking user already exist or not
      @Author: Samkit Kanadia
      @Input: - Email and id
      @Date: 4-7-2018
     */

    public function check_email($email = '', $user_id = '') {
        if(empty($user_id)){
          $user_id = $this->input->post('user_id');
        }
        if (!empty($email) && $email != '' && !empty($user_id) && $user_id != '') {
            $email = $email;
            $user_id = $user_id;
            $boolean = 'yes';
        } else {
            $email = $this->input->get('email');
            $user_id = $this->input->get('id');
            $boolean = 'no';
        }
        $where_str = '';
        $message = '';
        if (!empty($email)) {
            if (!empty($user_id) && !empty($email)) {
                $where_str = ' id != ' . $user_id . ' AND email = "' . $email . '"';
            } else if (!empty($email)) {
                $where_str = ' email = "' . $email . '"';
            }
           $field = array('id', 'first_name', 'email', 'status');
           $sq_data_all = array
            (
            "table" => 'login_master',
            "fields" => $field,
            "wherestring" =>$where_str
           );
            $check_email = $this->Common_function_model->getmultiple_tables($sq_data_all);
            if (!empty($check_email)) {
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

    public function check_userid($userid = '', $id = '') {
        if (!empty($userid) && $userid != '' && !empty($id) && $id != '') {
            $userid = $userid;
            $id = $id;
            $boolean = 'yes';
        } else {
            $userid = $this->input->get('user_id');
            $id = $this->input->get('id');
            $boolean = 'no';
        }
        $where_str = '';
        $message = '';
        if (!empty($userid)) {
            if (!empty($id) && !empty($userid)) {
                $where_str = ' id != ' . $id . ' AND user_id = "' . $userid . '"';
            } else if (!empty($userid)) {
                $where_str = ' user_id = "' . $userid . '"';
            }
           $field = array('id', 'name', 'user_id', 'status');
           $sq_data_all = array
            (
            "table" => 'login_master',
            "fields" => $field,
            "wherestring" =>$where_str
           );
            $check_userid = $this->Common_function_model->getmultiple_tables($sq_data_all);
            if (!empty($check_userid)) {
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

    /*
      @Description: Function for Multiple Active and Inactive By Admin
      @Author: Samkit Kanadia
      @Date: 4-7-2018
     */

    public function ajax_status_all_post() {
      if(!empty($this->business_pages['change_status']) && $this->business_pages['change_status'] == 1){
        $array_data = (array) $this->input->post('myarray');
        $status = (int) $this->input->post('status') === 1 ? 1 : 0;
        $cdata = array(
            'status' => $status,
            'modified_by' => $this->admin_session['id'],
            'modified_date' => date('Y-m-d H:i:s')
        );
        foreach (array_unique(array_filter(array_map('intval', $array_data))) as $id) {
            $this->Common_function_model->update($this->table_name, $cdata, array('id' => $id, 'is_deleted' => 0));
        }
        $searchsort_session = $this->session->userdata('user_business_sortsearchpage_data');
        echo $pagingid = !empty($searchsort_session['uri_segment']) ? $searchsort_session['uri_segment'] : 0;
      }
    }

    public function ajax_status_all() {
        return $this->ajax_status_all_post();
    }

    public function get_user_get(){
      $term = $this->input->get("data");
      $term = $term["q"] ?? '';
      $condition = "(first_name like '%".$term."%' OR last_name like '%".$term."%' OR mobile_primary like '%".$term."%' OR concat_ws(' ',first_name,last_name,'(',mobile_primary,')') like '%".$term."%') and role_type != 8 and role_type != 1 and status = 1 ";
      $user_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as text","role_type"),"","","",$condition);
      // echo json_encode($user_list);
      echo json_encode(array('q' => $term, 'results' => $user_list));
    }

    public function user_role_detail_post(){
      $user_id = $this->input->post('user_id');
      $condition = "lm.id =".$user_id[0];
      $fields = array(
        "lm.id",
        "lm.role_type",
        "lm.user_badge",
      );
      $data['user_role_badge_detail'] = $this->Common_function_model->getmultiple_tables_records("login_master as lm",$fields,"","","",$condition);
      //pr($data['user_role_badge_detail']);
      echo json_encode($data);
    }

    public function remove_image_get(){
      $id = $this->input->get("id");
      $condition = "business_id = ".$id;
      $business_photo = $this->Common_function_model->getmultiple_tables_records("user_business_photos",array("photo_name"),"","","",$condition);
      if(!empty($business_photo) && !empty($business_photo[0]["photo_name"])) {
        $big = $this->config->item("business_pic_big_path");
        $thumb = $this->config->item("business_pic_thumb_path");
        if(file_exists($big.$business_photo[0]["photo_name"])){
          unlink($big.$business_photo[0]["photo_name"]);
        }
        if(file_exists($thumb.$business_photo[0]["photo_name"])){
          unlink($thumb.$business_photo[0]["photo_name"]);
        }
      }
    }

    public function get_city_get(){
      $state_id = $this->input->get('state_id');
      $condition = "state_id = ".$state_id;
      $city = $this->common_function_model->getmultiple_tables_records("city_management",array("id","city_name"),"","","",$condition,"","","","city_name","asc");
      $html = '<option value="">Select City</option>';
      if(!empty($city)){
        foreach($city as $val){
          $html .= "<option value='".$val['id']."'>".ucwords($val['city_name'])."</option>";
        }
      }
      echo $html;
    }
}
?>
