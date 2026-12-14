<?php
namespace App\Controllers\Admin\exhibition_management;
use App\Controllers\AdminBaseController;

/*
  @Description: Exhibition Management
  @Author: Amee Savaliya
  @Input:
  @Output:
  @Date: 25-11-2019
 */

class Exhibition_management_control extends AdminBaseController {

    function __construct() {
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        $this->message_session = $this->session->flashdata('message_session');
        check_admin_login();
        $this->viewname   = $this->router->uri->segments[2];
        $this->user_type  = 'admin';
        $this->table_name = 'exhibition_management';
        $this->page_title = $this->lang->line('exhibition_long');
    }

    /*
      @Description: Function for Get All Exhibition List
      @Author: Amee Savaliya
      @Input: - Search value or null
      @Output: - all Exhibition list
      @Date: 25-11-2019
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
            $this->session->unset_userdata('exhibition_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $config = config_pagination();
        $searchsort_session = $this->session->userdata('exhibition_sortsearchpage_data');

		    // Sorting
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
                $sortfield = 'id';
                $sortby = 'desc';
            }
        }
		     // Searching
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

		    // Pagination settings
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

		    // Get fields from tables
        $fields = array(
          'em.id',
          'concat_ws(" ",lm.first_name,lm.last_name) as username',
          'em.user_id',
          'em.name',
          'em.image',
          'em.description',
		  'em.start_date',
		  'em.end_date',
		  'em.address',
		  'em.zipcode',         
		  'em.status',
          'em.is_approve',
          'lm.mobile_primary as from_user_number'		  
        );

		    // Join table
        $join_tables = array(
			"login_master as lm"  =>  "lm.id = em.user_id",
        );

        $where = 'em.is_deleted = 0';
        if (!empty($searchtext)) {
            $searchkeyword = mysqli_real_escape_string($this->db->conn_id, (trim(stripslashes($searchtext))));
            $where .= ' AND ((concat_ws(" ",lm.first_name,lm.last_name) LIKE "%' . $searchkeyword . '%") OR
			(em.name LIKE "%' . $searchkeyword . '%") OR
            (em.description LIKE "%' . $searchkeyword . '%") OR			
			(em.start_date LIKE "%' . $searchkeyword . '%") OR
			(em.end_date LIKE "%' . $searchkeyword . '%"))' ;

        }

        $q_data_all = array(
            "table" => $this->table_name.' as em',
            "fields" => $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "num" => $config['per_page'],
            "offset" => $uri_segment,
            "orderby" => $sortfield,
            "sort" => $sortby,
            "wherestring" => $where,
			"group_by"  =>  "em.id"
        );

        $data['datalist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

        $condition = "lm.id = ".$this->admin_session['id'];

        $data['user_role'] = $this->Common_function_model->getmultiple_tables_records("login_master as lm",array("lm.id","lm.role_type"),"","","",$condition);
       // echo $this->db->last_query(); exit;
		    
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
       
        $data["title"] = "Exhibition Management";
        $data["add_link"] = $this->config->item("admin_base_url")."exhibition_management/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        $exhibition_sortsearchpage_data = array(
            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']);
        $this->session->set_userdata('exhibition_sortsearchpage_data', $exhibition_sortsearchpage_data);
        $data['uri_segment'] = $uri_segment;

        if ($this->input->post('result_type') == 'ajax') {
            $this->load->view($this->user_type . '/' . $this->viewname . '/ajax_list', $data);
        } else {
            $data['main_content'] = $this->user_type . '/' . $this->viewname . "/list";
            $data['footer_content'] = $this->user_type . '/' . $this->viewname . "/list_js";
            $this->load->view('admin/include/template', $data);
        }
    }

    /*
      @Description: Function Add New Exhibition details
      @Author: Amee Savaliya
      @Input: -
      @Output: - Load Form for add Exhibition details
      @Date: 25-11-2019
     */

    public function add_record_get() {

        if($this->exhibition['add_module'] == 1) {
            $data["title"] = "Add Exhibition";
    	    $data["viewname"] = $this->viewname;

    	    $fields = array("id", "concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as name");
            $condition = "status = 1 and role_type != 8 and is_deleted = 0";
            $data['to_user'] = $this->Common_function_model->getmultiple_tables_records("login_master", $fields, "", "", "", $condition, "", "", "", "id", "desc");
            $data['userlist'] = $data['to_user'];

    		$q_data_all = array(
             "table" => "state_master",
            );
            $data['state_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);

           $data['main_content'] = "admin/" . $this->viewname . "/add";
           $data['footer_content'] = "admin/" . $this->viewname . "/add_js";

           $this->load->view('admin/include/template', $data);
        }
    }

    /*
      @Description: Function for Insert Exhibition
      @Author: Amee Savaliya
      @Input: - Details of new exhibition which we need to insert
      @Output: - List of exhibitions added into system
      @Date: 25-11-2019
     */

    public function insert_data_post() 
    {	  
        if($this->exhibition['add_module'] == 1) {
            if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') == 'submitForm')
    		{
                $this->form_validation->set_rules('name', 'Name', 'trim|required');
                $this->form_validation->set_rules('description', 'Description', 'trim');
    			$this->form_validation->set_rules('address', 'address', 'trim|required');
				$this->form_validation->set_rules('zipcode', 'Zip code', 'trim|required|numeric|exact_length[6]');
				$this->form_validation->set_rules('start_date', 'Start Date', 'trim|required|callback_valid_exhibition_start_date');
				$this->form_validation->set_rules('end_date', 'End Date', 'trim|required|callback_valid_exhibition_end_date');
                $this->form_validation->set_message('check_title', 'Title already exists');
				$this->form_validation->set_message('numeric', 'Zip code must contain only numbers.');
				$this->form_validation->set_message('exact_length', 'Zip code must be exactly 6 digits.');
				$this->form_validation->set_message('valid_exhibition_start_date', 'Start date must be today or a future date.');
				$this->form_validation->set_message('valid_exhibition_end_date', 'End date must be the same as or after the start date.');

                if($this->form_validation->run() == FALSE)
    			{
    			  
                    $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
    				$data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";

                    $this->load->view($this->user_type.'/include/template', $data);
                }
    			else
    			{
    				// Insert value in exhibition_management table
    				$start_date = $this->input->post('start_date');
    				$end_date = $this->input->post('end_date');
                    $start_time = $this->input->post('start_time');
                    $end_time = $this->input->post('end_time');

                    $thumb_dir = $this->config->item('exhibition_pic_thumb_path');
                    $bgImgPath = $this->config->item('exhibition_pic_big_path');
                    $profile_pic = '';
                    $this->load->model('Imageupload_model');
                    if (!empty($_FILES['image']['name'])) {
                        $uploadFile = 'image';
                        $thumb = "thumb";
                        $hiddenImage = '';
                        $small_image_size = array(
                        array(
                            'imagepath' => $thumb_dir,
                            'width' => 100,
                            'Height' => 100
                            ));
                        $image_name = $this->Imageupload_model->uploadBigImage($uploadFile, $bgImgPath, $thumb, $hiddenImage, $small_image_size, TRUE);
                        if (!empty($image_name)) {
                            $profile_pic = $image_name;
                        }
                    }

                    $user_id = $this->input->post('user_id');
                    $get_user_role = array();
                    if(!empty($user_id)){
                        $condition = "lm.id = ".$user_id;
                        $get_user_role = $this->Common_function_model->getmultiple_tables_records("login_master as lm",array("lm.id","lm.role_type"),"","","",$condition);
                    }

                    $is_approve = 0;
                    if(!empty($get_user_role) && isset($get_user_role[0]['role_type']) && $get_user_role[0]['role_type'] == 2){
                        $is_approve = 1;
                    }

                    $data = array
                        (
    						"name" => $this->input->post('name'),
                            "user_id" =>  $this->input->post('user_id'),
                            "description" => $this->input->post('description'),
    						"start_date" => (!empty($start_date)?date('Y-m-d',strtotime($start_date)):NULL),
    						"end_date" => (!empty($end_date)?date('Y-m-d',strtotime($end_date)):NULL),
                            "start_time" => (!empty($start_time)?date('H:i A',strtotime($start_time)):NULL),
                            "end_time" => (!empty($end_time)?date('H:i A',strtotime($end_time)):NULL),
                            "address" => $this->input->post('address'),
    						"state_id" => $this->input->post('state_id'),
                            "city_id" => $this->input->post('city_id'),
                            "area_id" => $this->input->post('area_id'),
                		    "zipcode" => $this->input->post('zipcode'),
                            "registration_fees" => $this->input->post('registration_fees'),
                            "is_approve" => $is_approve,
                            "created_date" => date('Y-m-d H:i:s'),
                            "created_by" => $this->admin_session['id'],
                            "status" => 1,
                        );

                    if(!empty($profile_pic)){
                      $data["image"] = $profile_pic;
                    }
                    //pr($data); exit;
                    $exhibition_id = $this->Common_function_model->insert($this->table_name, $data);
                    $is_approve = $this->input->post('is_approved');
                    if(!empty($is_approve) && $is_approve == '1')
                    {
                         $join_tables = array(
                                "(select max(id) as max_id,user_id from user_login_token group by user_id) c_max" =>  "c_max.user_id = lm.id",
                                 "user_login_token as ult" =>  "ult.id = c_max.max_id"
                            );
                        
                            //$condition = "lm.role_type = 2";
                             $condition = "lm.is_deleted = 0 and (lm.role_type = 3 or lm.role_type = 4 or lm.role_type = 5 or lm.role_type = 6 or lm.role_type = 7)";
                            $get_user_token = $this->Common_function_model->getmultiple_tables_records("login_master as lm",array("lm.id as id","ult.device_token as token"),$join_tables,"","",$condition,"","","","","","lm.id");
                        
                        if(!empty($get_user_token)){                        

                            $token = array_column($get_user_token,"token");
                            $user_id = array_column($get_user_token,"id");

                            $condition = "lm.id =".$this->input->post('user_id');

                            $get_user_detail = $this->Common_function_model->getmultiple_tables_records("login_master as lm",array("lm.id as id","lm.first_name","lm.last_name"),"","","",$condition);
                            
                            if(!empty($get_user_detail)){
                                $user_firstname = $get_user_detail[0]["first_name"];
                                $user_lastname = $get_user_detail[0]["last_name"];
                            }
                              
                            $title = $this->input->post('name');
                            $message = "Exhibition - ".$this->input->post('name')." from ".$user_firstname." ".$user_lastname." at ".date("d-m-Y H:i A");

                            $token = array_unique($token);
                            $all_user_id = array_unique($user_id);
                           
                            $module_id = 6;
                            $this->Common_function_model->sendPushNotificationAndroid($token,$title,$message,$module_id, related_id: $exhibition_id);
                            $user_push = array();
                                if(!empty($all_user_id)){
                                  foreach($all_user_id as $u_id){
                                   // pr($u_id);
                                    $user_push[] = array(
                                      "user_id" =>  $u_id,
                                      "message" =>  $message,
                                      "exhibition_id"  =>  $exhibition_id,
                                      "module_id" => $module_id,
                                      "created_at"  =>  date("Y-m-d H:i:s"),
                                      "created_by"  =>  $this->admin_session['id']
                                    );
                                  }
                                }
                                //pr($user_push); exit;
                                if(!empty($user_push)){
                              $this->Common_function_model->insert_batch("push_notification",$user_push);
                                }
                    }
                    if(!empty($get_user_role) && isset($get_user_role[0]['role_type']) && $get_user_role[0]['role_type'] != 2){

                            $user_push = array();
                              if(!empty($all_user_id)){
                                foreach($all_user_id as $u_id){
                                  
                                  $user_push[] = array(
                                    "user_id" =>  $u_id,
                                    "message" =>  $message,
                                    "exhibition_id"  =>  $exhibition_id,
                                    "module_id" => 6,
                                    "created_at"  =>  date("Y-m-d H:i:s"),
                                    "created_by"  =>  $this->admin_session['id']
                                  );
                                }
                              }
                              //pr($user_push); exit;
                            if(!empty($user_push)){
                              $this->Common_function_model->insert_batch("push_notification",$user_push);
                            }
                        }
                    }

                    if (!empty($exhibition_id)) {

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
            }
    		else
    		{

                $response = array(
                    "status" => $this->lang->line('message_type_failed'),
                    "message" => $this->lang->line('common_error_msg')
                );
                $this->session->set_flashdata('response', $response);
                redirect($this->user_type.'/'.$this->viewname);
            }
        }
    }

	/*
      @Description: Function for checking title already exist or not
      @Author: Amee Savaliya
      @Input: - Email and id
      @Date: 25-11-2019
     */

	public function valid_date_format($date = '') {
		$d = \DateTime::createFromFormat('d-m-Y', $date);
		return ($d && $d->format('d-m-Y') === $date);
	}

	public function valid_exhibition_start_date($start_date = '') {
		$start = \DateTime::createFromFormat('d-m-Y', $start_date);
		if (!$start || $start->format('d-m-Y') !== $start_date) {
			return FALSE;
		}

		$today = new \DateTime('today');
		return $start >= $today;
	}

	public function valid_exhibition_end_date($end_date = '') {
		$start_date = $this->input->post('start_date');
		$start = \DateTime::createFromFormat('d-m-Y', $start_date);
		$end = \DateTime::createFromFormat('d-m-Y', $end_date);

		if (!$start || $start->format('d-m-Y') !== $start_date) {
			return FALSE;
		}

		if (!$end || $end->format('d-m-Y') !== $end_date) {
			return FALSE;
		}

		return $end >= $start;
	}

	public function check_title($title = '', $user_id = '') {
        if (!empty($title) && $title != '' && !empty($user_id) && $user_id != '') {
            echo $title = $title;
            echo $user_id = $user_id;
            $boolean = 'yes';
        } else {
            $title = $this->input->get('title');
            $user_id = $this->input->get('id');
            $boolean = 'no';
        }
        $where_str = '';
        $message = '';

        if (!empty($title)) {
            if (!empty($user_id) && !empty($title)) {
                $where_str = ' id != ' . $user_id . ' AND name = "' . $title . '"';
            } else if (!empty($title)) {
                $where_str = ' name = "' . $title . '"';
            }
           $field = array('id', 'name', 'status');
           $sq_data_all = array
            (
            "table" => 'meetings',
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

    /*
      @Description: Get Details of Edit exhibition
      @Author: Amee Savaliya
      @Input: - Id of exhibition whose details want to change
      @Output: - Details of exhibition which id is selected for update
      @Date: 25-11-2016
     */

    public function edit_record_get() {

        if($this->exhibition['edit_module'] == 1){

            $id = $this->uri->segment(4);
            /*$data['smenu_title'] = $this->lang->line('user_left_menu15');
            $data['submodule'] = $this->lang->line('user_left_ssclient');*/

            $match = array('em.id' => $id, 'em.is_deleted' => 0);

            $fields = array(
                'em.id',
                'user_id',
                'em.name',
                'em.image',
                'em.description',
        	    'em.start_date',
        	    'em.end_date',
                'em.start_time',
                'em.end_time',
        		'em.address',
        		'em.state_id',
                'em.city_id',
                'em.area_id',
    		    'em.zipcode',
				'em.is_approve',
				'em.reason',
                'em.registration_fees'    		  
            );

    		$sq_data_all = array(
                "table" => $this->table_name.' as em',
                "fields"  =>  $fields,            
                "condition" => $match,
                "group_by"  =>  "em.id"
            );

            $result = $this->Common_function_model->getmultiple_tables($sq_data_all);

    		    if(empty($result))
            {
                redirect($this->user_type.'/' . $this->viewname);
            }

    		$q_data_all1 = array
            (
                "table" => "login_master",
            );
            $this->db->order_by("id", "desc");
            $data['userlist'] = $this->Common_function_model->getmultiple_tables($q_data_all1);

    		$q_data_all = array(
                "table" => "state_master",
            );
            $data['state_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);

    	    $q_data_all1 = array(
    			"table" => "city_management",
    		);
    		$data['citylist'] = $this->Common_function_model->getmultiple_tables($q_data_all1);

            $q_data_all = array(
                "table" => "area_management",
            );
            $data['arealist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

            $data["to_user"] = array();
            if(!empty($result[0]['user_id'])){

                $fields = array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as name");
                $condition = "status = 1 and role_type != 8 and id = ".$result[0]['user_id'];
                
                $data["to_user"] = $this->common_function_model->getmultiple_tables_records("login_master",$fields,"","","",$condition,"","","","id","desc");
            }

            $data['editRecord'] = $result; //pr($result); exit;
            $data['title'] = "Edit Exhibition";
            $data['main_content'] = $this->user_type .'/'. $this->viewname . "/add";
            $data['footer_content'] = $this->user_type .'/'. $this->viewname . "/add_js";
            $this->load->view($this->user_type.'/include/template', $data);
        }
	}

    /*
      @Description: Function for Update exhibition detail
      @Author: Amee Savaliya
      @Input: - Update details of exhibition
      @Output: - List with updated exhibition details
      @Date: 25-11-2019
     */

	public function update_data_post() {

        if($this->exhibition['edit_module'] == 1){

            $this->load->library('form_validation');

            $cdata['id'] = $this->input->post('id');
            $match = array('id' => $cdata['id'], 'is_deleted' => 0);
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

            if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') === 'submitForm') {

                $this->form_validation->set_rules('name', 'Name', 'trim|required');
                $this->form_validation->set_rules('description', 'Description', 'trim');
                $this->form_validation->set_rules('address', 'Address', 'trim|required');
				$this->form_validation->set_rules('zipcode', 'Zip code', 'trim|required|numeric|exact_length[6]');
				$this->form_validation->set_rules('start_date', 'Start Date', 'trim|required|callback_valid_date_format');
				$this->form_validation->set_rules('end_date', 'End Date', 'trim|required|callback_valid_exhibition_end_date');
    			$this->form_validation->set_message('check_title', 'Title already exists');
				$this->form_validation->set_message('numeric', 'Zip code must contain only numbers.');
				$this->form_validation->set_message('exact_length', 'Zip code must be exactly 6 digits.');
				$this->form_validation->set_message('valid_date_format', 'Please enter a valid start date.');
				$this->form_validation->set_message('valid_exhibition_end_date', 'End date must be the same as or after the start date.');

                if ($this->form_validation->run() == FALSE)
    			{
    				$data['editRecord'] = $result;
                    $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
    				$data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
    				$this->load->view($this->user_type . '/include/template', $data);
    			}
    			else
    			{

                    $thumb_dir = $this->config->item('exhibition_pic_thumb_path');
                    $bgImgPath = $this->config->item('exhibition_pic_big_path');
                    $profile_pic = '';
                    $this->load->model('Imageupload_model');
                    if (!empty($_FILES['image']['name'])) {
                    $uploadFile = 'image';
                    $thumb = "thumb";
                    $hiddenImage = '';
                    $small_image_size = array(
                    array(
                       'imagepath' => $thumb_dir,
                       'width' => 100,
                       'Height' => 100
                    ));
                    $image_name = $this->Imageupload_model->uploadBigImage($uploadFile, $bgImgPath, $thumb, $hiddenImage, $small_image_size, TRUE);
                    if (!empty($image_name)) {
                       $profile_pic = $image_name;
                        }
                    }

    				$cdata['user_id'] = $this->input->post('user_id');
    				$cdata['name'] = $this->input->post('name');
    				$cdata['description'] = $this->input->post('description');
    				$cdata['start_date'] = date('Y-m-d',strtotime($this->input->post('start_date')));
    				$cdata['end_date'] = date('Y-m-d',strtotime($this->input->post('end_date')));
                    $cdata['start_time'] = date('H:i A',strtotime($this->input->post('start_time')));
                    $cdata['end_time'] = date('H:i A',strtotime($this->input->post('end_time')));
    				$cdata['address'] = $this->input->post('address');
    				$cdata['state_id'] = $this->input->post('state_id');
    				$cdata['city_id'] = $this->input->post('city_id');
    				$cdata['area_id'] = $this->input->post('area_id');
    				$cdata['zipcode'] = $this->input->post('zipcode');
    				$cdata['registration_fees'] = $this->input->post('registration_fees');
					
					$cdata['is_approve'] = $this->input->post('is_approved');
					$cdata['reason'] = $this->input->post('reason');
					
    				$cdata['modified_date'] = date('Y-m-d H:i:s');
    				$cdata['modified_by'] = $this->admin_session['id'];

                    if(!empty($profile_pic)){
                        $cdata["image"] = $profile_pic;
                    }

				$this->Common_function_model->update($this->table_name, $cdata, array('id' => $cdata['id'], 'is_deleted' => 0));
                    $exhibition_id = $cdata['id'];
                    if(!empty($cdata['is_approve']) && $cdata['is_approve'] == '1')
                    {
                       
                            $join_tables = array(
                                "(select max(id) as max_id,user_id from user_login_token group by user_id) c_max" =>  "c_max.user_id = lm.id",
                                 "user_login_token as ult" =>  "ult.id = c_max.max_id"
                            );
                        
                            //$condition = "lm.role_type = 2";
                             $condition = "lm.is_deleted = 0 and (lm.role_type = 3 or lm.role_type = 4 or lm.role_type = 5 or lm.role_type = 6 or lm.role_type = 7)";
                            $get_user_token = $this->Common_function_model->getmultiple_tables_records("login_master as lm",array("lm.id as id","ult.device_token as token"),$join_tables,"","",$condition,"","","","","","lm.id");
                            if(!empty($get_user_token)){                        

                                $token = array_column($get_user_token,"token");
                                $user_id = array_column($get_user_token,"id");

                                $condition = "lm.id =".$this->input->post('user_id');

                                $get_user_detail = $this->Common_function_model->getmultiple_tables_records("login_master as lm",array("lm.id as id","lm.first_name","lm.last_name"),"","","",$condition);
                                
                                if(!empty($get_user_detail)){
                                    $user_firstname = $get_user_detail[0]["first_name"];
                                    $user_lastname = $get_user_detail[0]["last_name"];
                                }
                                  
                                $title = $this->input->post('name');
                                $message = "Exhibition - ".$this->input->post('name')." from ".$user_firstname." ".$user_lastname." at ".date("d-m-Y H:i A");

                                $token = array_unique($token);
                                $all_user_id = array_unique($user_id);
                               
                                $module_id = 6;
                                $this->Common_function_model->sendPushNotificationAndroid($token,$title,$message,$module_id, related_id: $exhibition_id);
                                $user_push = array();
                                    if(!empty($all_user_id)){
                                      foreach($all_user_id as $u_id){
                                        $user_push[] = array(
                                          "user_id" =>  $u_id,
                                          "message" =>  $message,
                                          "exhibition_id"  =>  $exhibition_id,
                                          "module_id" => $module_id,
                                          "created_at"  =>  date("Y-m-d H:i:s"),
                                          "created_by"  =>  $this->admin_session['id']
                                        );
                                      }
                                    }
                                    //pr($user_push); exit;
                                    if(!empty($user_push)){
                                  $this->Common_function_model->insert_batch("push_notification",$user_push);
                                    }
                        }
                    }
    				$response = array(
    					"status" => $this->lang->line('message_type_success'),
    					"message" => $this->lang->line('common_edit_success_msg')
    				);
    				$searchsort_session = $this->session->userdata('exhibition_sortsearchpage_data');
    				$pagingid = $searchsort_session['uri_segment'];
    				$this->session->set_flashdata('response', $response);
    				redirect($this->user_type .'/'. $this->viewname . '/' . $pagingid);

    			}

            } else {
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

    public function remove_image_post() {
        if(empty($this->exhibition['edit_module']) || $this->exhibition['edit_module'] != 1) {
            return $this->response->setStatusCode(403)->setJSON(array(
                'success' => false,
                'message' => 'Permission denied.'
            ));
        }

        $id = (int) $this->input->post('id');
        if($id <= 0) {
            return $this->response->setStatusCode(400)->setJSON(array(
                'success' => false,
                'message' => 'Invalid exhibition.'
            ));
        }

        $updated = $this->Common_function_model->update(
            $this->table_name,
            array(
                'image' => NULL,
                'modified_by' => $this->admin_session['id'],
                'modified_date' => date('Y-m-d H:i:s'),
            ),
            array('id' => $id, 'is_deleted' => 0)
        );

        if(!$updated) {
            return $this->response->setStatusCode(500)->setJSON(array(
                'success' => false,
                'message' => 'Image could not be removed. Please try again.'
            ));
        }

        return $this->response->setJSON(array(
            'success' => true,
            'message' => 'Image removed successfully.'
        ));
    }

    public function remove_image_get() {
        return $this->remove_image_post();
    }

    /*
      @Description: Function for Active and Inactive By Admin
      @Author: Amee Savaliya
      @Date: 25-11-2019
     */

    public function status_update_post() {
        if (!empty($this->exhibition['change_status']) && $this->exhibition['change_status'] == 1) {
            $id = $this->uri->segment(4);

            $status = (int) $this->input->post('status');
            if (!in_array($status, array(0, 1), true)) {
                return $this->response->setStatusCode(400)->setJSON(array('success' => false));
            }

            $cdata['status'] = $status;
            $updated = $this->Common_function_model->update($this->table_name, $cdata, array('id' => $id, 'is_deleted' => 0));

            if (!$updated) {
                return $this->response->setStatusCode(500)->setJSON(array('success' => false));
            }

            return $this->response->setJSON(array(
                'success' => true,
                'status' => $status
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
      @Description: Function for Bulk action to delete exhibition
      @Author: Amee Savaliya
      @Date: 25-11-2019
     */
    public function ajax_delete_all_post() {
        if (empty($this->exhibition['delete_module']) || $this->exhibition['delete_module'] != 1) {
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
            return $this->response->setJSON(array('success' => true, 'deleted_id' => (int) $id));
        }

        $array_data = $this->input->post('myarray');
        if (!empty($array_data)) {
            for ($i = 0; $i < count($array_data); $i++) {
                if (!empty($array_data[$i])) {
                    $this->Common_function_model->update($this->table_name, $delete_data, array('id' => $array_data[$i], 'is_deleted' => 0));
                }
            }
            return $this->response->setJSON(array('success' => true));
        }

        return $this->response->setJSON(array('success' => false, 'message' => 'No record specified.'));
    }

    public function delete_record_get() {
        $id = $this->uri->segment(4);
        if (!empty($id) && !empty($this->exhibition['delete_module']) && $this->exhibition['delete_module'] == 1) {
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
                'message' => 'Exhibition deleted successfully.'
            ));
        }
        redirect($this->user_type . '/' . $this->viewname);
    }

    public function delete_record_post() {
        return $this->delete_record_get();
    }

    public function ajax_status_all_post() {
        if (!empty($this->exhibition['change_status']) && $this->exhibition['change_status'] == 1) {
            $array_data = $this->input->post('myarray');
            $cdata['status'] = $this->input->post('status');

            for ($i = 0; $i < count($array_data); $i++) {
                if (!empty($array_data[$i])) {
                    $this->Common_function_model->update($this->table_name, $cdata, array('id' => $array_data[$i], 'is_deleted' => 0));
                }
            }
            $searchsort_session = $this->session->userdata('exhibition_sortsearchpage_data');
            echo $pagingid = !empty($searchsort_session['uri_segment']) ? $searchsort_session['uri_segment'] : 0;
        }
    }

    public function get_cities_post(){
      $state_id = $this->input->post("state_id");
      $field = array("id","city_name");
      $where_str = "state_id = ".$state_id;
      $sq_data_all = array(
       "table" => 'city_management',
       "fields" => $field,
       "wherestring" =>$where_str
      );
      $cities = $this->common_function_model->getmultiple_tables($sq_data_all);

      $html = '<option value="">Select City</option>';
      if(!empty($cities)){
        foreach($cities as $val){
            $html .= "<option value='".$val['id']."'>".ucwords($val['city_name'])."</option>";
        }
      }
      echo $html;
    }

    public function get_area_post(){
      $city_id = $this->input->post("city_id");
      $field = array("id","area_name");
      $where_str = "city_id = ".$city_id;
      $sq_data_all = array(
       "table" => 'area_management',
       "fields" => $field,
       "wherestring" =>$where_str,
       "group_by"=>'id'
      );
      $cities = $this->common_function_model->getmultiple_tables($sq_data_all);

      $html = '<option value="">Select Area</option>';
      if(!empty($cities)){
        foreach($cities as $val){
            $html .= "<option value='".$val['id']."'>".ucwords($val['area_name'])."</option>";
        }
      }
      echo $html;
    }

    public function get_user_get(){
      $term = $this->input->get("data");
      $term = $term["q"];
      $condition = "(first_name like '%".$term."%' OR last_name like '%".$term."%' OR mobile_primary like '%".$term."%' OR concat_ws(' ',first_name,last_name,'(',mobile_primary,')') like '%".$term."%') and role_type != 8 and role_type != 1 and status = 1 and is_deleted = 0";
      $user_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as text"),"","","",$condition);

      echo json_encode(array('q' => $term, 'results' => $user_list));
    }

    public function approve_exhibition_post(){

        $id = $this->input->post('id'); //exit;
        $wdata['is_approve'] = 1;
        $this->Common_function_model->update($this->table_name, $wdata, array('id' => $id, 'is_deleted' => 0));

        $exhibition_user_id = $this->input->post('user_id');
         $join_tables = array(
            "(select max(id) as max_id,user_id from user_login_token group by user_id) c_max" =>  "c_max.user_id = lm.id",
             "user_login_token as ult" =>  "ult.id = c_max.max_id"
        );
         $condition = "lm.is_deleted = 0 and (lm.role_type = 3 or lm.role_type = 4 or lm.role_type = 5 or lm.role_type = 6 or lm.role_type = 7)";
        $get_user_token = $this->Common_function_model->getmultiple_tables_records("login_master as lm",array("lm.id as id","ult.device_token as token"),$join_tables,"","",$condition,"","","","","","lm.id");
        //pr($get_user_token); exit;

        if(!empty($get_user_token)){                        

            $token = array_column($get_user_token,"token");
            $user_id = array_column($get_user_token,"id");

            $condition = "lm.id =".$exhibition_user_id;

            $get_user_detail = $this->Common_function_model->getmultiple_tables_records("login_master as lm",array("lm.id as id","lm.first_name","lm.last_name"),"","","",$condition);
            
            if(!empty($get_user_detail)){
                $user_firstname = $get_user_detail[0]["first_name"];
                $user_lastname = $get_user_detail[0]["last_name"];
            }
              
            $title = $this->input->post('name');
            $message = "Exhibition - ".$this->input->post('name')." from ".$user_firstname." ".$user_lastname." at ".date("d-m-Y h:i A");
            //exit;
            $token = array_unique($token);
            $all_user_id = array_unique($user_id);
           
            $module_id = 6;
            $this->Common_function_model->sendPushNotificationAndroid($token,$title,$message,$module_id, related_id: $id);

            $user_push = array();
              if(!empty($all_user_id)){
                foreach($all_user_id as $u_id){
                  
                  $user_push[] = array(
                    "user_id" =>  $u_id,
                    "message" =>  $message,
                    "exhibition_id"  =>  $id,
                    "module_id" => 6,
                    "created_at"  =>  date("Y-m-d H:i:s"),
                    "created_by"  =>  $this->admin_session['id'],
                  );
                }
              }
              //pr($user_push); exit;
            if(!empty($user_push)){
              $this->Common_function_model->insert_batch("push_notification",$user_push);
            }
        }
        
        //redirect($this->user_type.'/'.$this->viewname);
    }

    public function reject_exhibition_post(){

        $id = $this->input->post('id'); //exit;
        $wdata['is_approve'] = 2;
        $this->Common_function_model->update($this->table_name, $wdata, array('id' => $id, 'is_deleted' => 0));
        
        //redirect($this->user_type.'/'.$this->viewname);
    }

}

?>

