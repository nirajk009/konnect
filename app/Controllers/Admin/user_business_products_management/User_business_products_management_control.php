<?php
namespace App\Controllers\Admin\user_business_products_management;
use App\Controllers\AdminBaseController;

/*
  @Description: User controller
  @Author: Samkit Kanadia
  @Input:
  @Output:
  @Date: 4-7-2018
 */

class User_business_products_management_control extends AdminBaseController {

    function __construct() {
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        $this->message_session = $this->session->flashdata('message_session');
        check_admin_login();
        $this->viewname   = $this->router->uri->segments[2];
        $this->user_type  = 'admin';
        $this->table_name = 'user_business_products';
        $this->page_title = $this->lang->line('user_business_products_long');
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
            $this->session->unset_userdata('user_business_product_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $config = config_pagination();
        $searchsort_session = $this->session->userdata('user_business_product_sortsearchpage_data');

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
          'ubpm.id',
          'ubpm.name',
          'ubpm.description',
          'concat_ws(" ",lm.first_name,lm.last_name) as username',
          'cm.name as category_name',
          'ubm.name as business_name',
		  'ubpm.status',
		  'lm.mobile_primary as from_user_number'
        );
        $where = '';
        if (!empty($searchtext)) {
            $searchkeyword = mysqli_real_escape_string($this->db->conn_id, (trim(stripslashes($searchtext))));
            $where = '(ubpm.name LIKE "%' . $searchkeyword . '%") OR
            (ubpm.description LIKE "%' . $searchkeyword . '%") OR
            (concat_ws(" ",lm.first_name,lm.last_name) LIKE "%' . $searchkeyword . '%") OR
            (cm.name LIKE "%' . $searchkeyword . '%") OR
            (ubm.name LIKE "%' . $searchkeyword . '%")';
        }

        $join_tables = array(
          "login_master as lm" => "lm.id = ubpm.user_id",
          "category_management as cm" =>  "cm.id = ubpm.category_id",
          "user_business_management as ubm" =>  "ubm.id = ubpm.business_id"
        );

        $q_data_all = array(
            "table" => $this->table_name." as ubpm",
            "fields" => $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "num" => $config['per_page'],
            "offset" => $uri_segment,
            "orderby" => $sortfield,
            "sort" => $sortby,
            "wherestring" => $where,
        );
        $data['datalist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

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
        $data["add_link"] = $this->config->item("admin_base_url")."user_business_products_management/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        $user_sortsearchpage_data = array(
            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']);
        $this->session->set_userdata('user_business_product_sortsearchpage_data', $user_sortsearchpage_data);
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
      @Description: Function Add New User details
      @Author: Samkit Kanadia
      @Input: -
      @Output: - Load Form for add User details
      @Date: 4-7-2018
     */

    public function add_record_get() {

        $data["title"] = "Add User Business Business";
	    $data["viewname"] = $this->viewname;
        $sortfield = 'id';
        $sortby = 'desc';
        $where = 'role_type != 8';
		
        $q_data_all1 = array(
	       "table" => "user_business_management",
           "sort" => $sortby,
           "orderby" => $sortfield,  
		    );
		
	    $data['business_list'] = $this->Common_function_model->getmultiple_tables($q_data_all1);
        $q_data_all = array(
            "table" => "category_management",
            "sort" => $sortby,
            "orderby" => $sortfield,  
            );
		
        $data['category_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);

        $fields = array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as name");
        $q_data_all = array(
          "table" => "login_master",
          "fields"  =>  $fields,
          "wherestring" => $where,
          "sort" => $sortby,
          "orderby" => $sortfield, 
        );
        $data['user_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);
        // prd($data);
        $data['main_content'] = "admin/" . $this->viewname . "/add";
        $data['footer_content'] = "admin/" . $this->viewname . "/add_js";
        $this->load->view('admin/include/template', $data);
    }

    /*
      @Description: Function for Insert New user
      @Author: Samkit Kanadia
      @Input: - Details of new User which is inserted into DB
      @Output: - List of User with new inserted records
      @Date: 4-7-2018
     */

    public function insert_data_post() {
      // prd($_POST);
        if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') === 'submitForm') {

            $this->form_validation->set_rules('name', 'Name', 'trim|required|callback_check_name[""]');
            $this->form_validation->set_rules('description', 'Description', 'trim');
			      $this->form_validation->set_message('check_area_name', 'Name already exists');
            if ($this->form_validation->run() == FALSE) {

				    $q_data_all1 = array(
							"table" => "user_business_management",
						);
					  $data['userlist'] = $this->Common_function_model->getmultiple_tables($q_data_all1);
	          $q_data_all = array(
                "table" => "category_management",
            );
            $data['catelist'] = $this->Common_function_model->getmultiple_tables($q_data_all);
            $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
				    $data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
                $this->load->view($this->user_type.'/include/template', $data);
            }
            else
			      {
                $data = array(
                    "name" => $this->input->post('name'),
                    "user_id" =>  $this->input->post('user_id'),
                    "description" => $this->input->post('description'),
		            "category_id" => $this->input->post('category_id'),
		            "business_id" => $this->input->post('business_id'),
                    "created_date" => date('Y-m-d H:i:s'),
                    "created_by" => $this->admin_session['id'],
                    "status" => 1,
                );

                $inserted_data = $this->Common_function_model->insert($this->table_name, $data);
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
    }

	/*
      @Description: Function for checking user already exist or not
      @Author: Samkit Kanadia
      @Input: - Email and id
      @Date: 4-7-2018
     */

    public function check_name($name = '', $user_id = '') {
        if (!empty($name) && $name != '' && !empty($user_id) && $user_id != '') {
            echo $name = $name;
            echo $user_id = $user_id;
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
            "table" => 'user_business_products',
            "fields" => $field,
            "wherestring" =>$where_str
           );
            $check_area_name = $this->Common_function_model->getmultiple_tables($sq_data_all);
            if (!empty($check_area_name)) {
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
           "table" => "user_business_management",
           "sort" => $sortby,
           "orderby" => $sortfield,  
            );
        
        $data['business_list'] = $this->Common_function_model->getmultiple_tables($q_data_all1);
        $q_data_all = array(
            "table" => "category_management",
            "sort" => $sortby,
            "orderby" => $sortfield,  
            );
        
        $data['category_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);

        $fields = array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as name");
        $q_data_all = array(
          "table" => "login_master",
          "fields"  =>  $fields,
          "wherestring" => $where,
          "sort" => $sortby,
          "orderby" => $sortfield, 
        );
        $data['user_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);

        $data["to_user"] = array();
        if(!empty($result[0]['user_id'])){

            $fields = array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as name");
            $condition = "status = 1 and role_type != 8 and id = ".$result[0]['user_id'];
            
            $data["to_user"] = $this->common_function_model->getmultiple_tables_records("login_master",$fields,"","","",$condition,"","","","id","desc");
        }

        $data['editRecord'] = $result;
        $data['title'] = "Edit User";
        $data['main_content'] = $this->user_type .'/'. $this->viewname . "/add";
        $data['footer_content'] = $this->user_type .'/'. $this->viewname . "/add_js";
        $this->load->view($this->user_type.'/include/template', $data);
    }

    /*
      @Description: Function for Update User Profile
      @Author: Samkit Kanadia
      @Input: - Update details of User
      @Output: - List with updated User details
      @Date: 4-7-2018
     */

    public function update_data_post() {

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

        if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') === 'submitForm') {

            $this->form_validation->set_rules('name', 'name', 'trim|required|callback_check_name['.$this->input->post('id').']');
            $this->form_validation->set_rules('description', 'Description', 'trim');
            $this->form_validation->set_message('check_name', 'Name already exists');
            if ($this->form_validation->run() == FALSE) {
                $data['editRecord'] = $result;
  					$q_data_all1 = array(
  							"table" => "user_business_management",
  					);
					  $data['userlist'] = $this->Common_function_model->getmultiple_tables($q_data_all1);
	          $q_data_all = array(
                "table" => "category_management",
            );
            $data['catelist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

            $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
					  $data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
            $this->load->view($this->user_type . '/include/template', $data);
            }
            else
            {

              $cdata['name'] = $this->input->post('name');
              $cdata['description'] = $this->input->post('description');
              $cdata['user_id'] = $this->input->post('user_id');
  			      $cdata['business_id'] = $this->input->post('business_id');
  			      $cdata['category_id'] = $this->input->post('category_id');
              $cdata['modified_date'] = date('Y-m-d H:i:s');
				$cdata['modified_by'] = $this->admin_session['id'];
				
              $this->Common_function_model->update($this->table_name, $cdata, array('id' => $cdata['id']));

                  $response = array(
                      "status" => $this->lang->line('message_type_success'),
                      "message" => $this->lang->line('common_edit_success_msg')
                  );
                  $searchsort_session = $this->session->userdata('area_sortsearchpage_data');
                  $pagingid = $searchsort_session['uri_segment'];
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
    /*
      @Description: Function for Active and Inactive By Admin
      @Author: Samkit Kanadia
      @Date: 4-7-2018
     */

    function status_update_post() {
        $id = $this->uri->segment(4);

        $cdata['id'] = $id;
        $cdata['status'] = $this->input->post('status');
        $this->Common_function_model->update($this->table_name,$cdata,array('id'=>$cdata['id']));

        $searchsort_session = $this->session->userdata('user_business_product_sortsearchpage_data');
        if(!empty($searchsort_session['uri_segment']))
            $pagingid = $searchsort_session['uri_segment'];
        else
            $pagingid = 0;
        echo $pagingid;
    }

     /*
      @Description: Function for Bulk action to delete user
      @Author: Samkit Kanadia
      @Date: 4-7-2018
     */
    public function ajax_delete_all_post() {

        $id = $this->input->post('single_remove_id');
        if (!empty($id)) {
            $this->Common_function_model->delete($this->table_name,array('id' => $id));
            unset($id);
        }
        $array_data = $this->input->post('myarray');
        if(!empty($array_data))
        {
            for ($i = 0; $i < count($array_data); $i++)
            {
                if(!empty($array_data[$i]))
                {
                     $this->Common_function_model->delete($this->table_name,array('id' => $array_data[$i]));
                }

            }
        }
        $searchsort_session = $this->session->userdata('user_business_product_sortsearchpage_data');
        if(!empty($searchsort_session['uri_segment']))
             $pagingid = $searchsort_session['uri_segment'];
        else
             $pagingid = 0;

        echo $pagingid;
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
    /*
      @Description: Function for checking userid already exist or not
      @Author: Samkit Kanadia
      @Input: - userid and id
      @Date: 4-7-2018
     */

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
    public function ajax_status_all() {
        $array_data = $this->input->post('myarray');
        $cdata['status'] = $this->input->post('status');

        for ($i = 0; $i < count($array_data); $i++) {

            if(!empty($array_data[$i]))
                $this->Common_function_model->update($this->table_name,$cdata, array('id' => $array_data[$i]));
        }
        $searchsort_session = $this->session->userdata('user_business_product_sortsearchpage_data');
        echo $pagingid = !empty($searchsort_session['uri_segment']) ? $searchsort_session['uri_segment'] : 0;
    }

    public function get_user_get(){
      $term = $this->input->get("data");
      $term = $term["q"];
      $condition = "(first_name like '%".$term."%' OR last_name like '%".$term."%' OR mobile_primary like '%".$term."%' OR concat_ws(' ',first_name,last_name,'(',mobile_primary,')') like '%".$term."%') and role_type != 8 and role_type != 1 and status = 1 and is_deleted = 0";
      $user_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as text"),"","","",$condition);

      // echo json_encode($user_list);
          echo json_encode(array('q' => $term, 'results' => $user_list));
    }

}

?>

