<?php
namespace App\Controllers\Admin\area_management;
use App\Controllers\AdminBaseController;

/*
  @Description: User controller
  @Author: Samkit Kanadia
  @Input:
  @Output:
  @Date: 4-7-2018
 */

class Area_management_control extends AdminBaseController {

    function __construct() {
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        $this->message_session = $this->session->flashdata('message_session');
        check_admin_login();
        $this->viewname   = $this->router->uri->segments[2];
        $this->user_type  = 'admin';
        $this->table_name = 'area_management';
        $this->page_title = $this->lang->line('area_long');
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
            $this->session->unset_userdata('area_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $config = config_pagination();
        $config['first_link'] = '';
        $config['last_link'] = '';
        $searchsort_session = $this->session->userdata('area_sortsearchpage_data');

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
        $fields = array('am.id', 'am.area_name', 'am.area_code','am.status','sm.state_name','cm.city_name','dm.district_name');

        $join_tables = array(
          "state_master as sm"  =>  "sm.id = am.state_id",
          "city_management as cm"   =>  "cm.id = am.city_id",
          "district_management as dm"   =>  "dm.id = am.district_id"
        );
        $where = '';
        if (!empty($searchtext)) {
            $searchkeyword = mysqli_real_escape_string($this->db->conn_id, (trim(stripslashes($searchtext))));
            $where = '(am.area_name LIKE "%' . $searchkeyword . '%" OR am.area_code LIKE "%' . $searchkeyword . '%" OR sm.state_name LIKE "%' . $searchkeyword . '%"  OR cm.city_name LIKE "%' . $searchkeyword . '%" OR dm.district_name LIKE "%' . $searchkeyword . '%" )';
        }

        $q_data_all = array(
            "table" => 'area_management as am',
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
        $data["title"] = "Area Management";
        $data["add_link"] = $this->config->item("admin_base_url")."area_management/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        $area_sortsearchpage_data = array(
            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']);
        $this->session->set_userdata('area_sortsearchpage_data', $area_sortsearchpage_data);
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

        $data["title"] = "Add Area";
		$data["viewname"] = $this->viewname;
        $sortfield = 'city_name';
        $sortby = 'asc';
        $sortfield1 = 'state_name';
        $q_data_all = array(
          "table" => "state_master",
          "sort" => $sortby,
          "orderby" => $sortfield1,
        );
        $data['statelist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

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
		//prd($_POST);
        if($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') === 'submitForm') 
		{

            $this->form_validation->set_rules('area_name', 'Area name', 'trim|required|callback_check_area_name[""]');
            $this->form_validation->set_rules('area_code', 'Area code', 'trim|max_length[10]');
   	        $this->form_validation->set_message('check_area_name', 'Area Name already exists');
            
			if ($this->form_validation->run() == FALSE) 
			{
				$data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
				$data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
                $this->load->view($this->user_type.'/include/template', $data);
            }
			else
				{
                $data = array(
                    "state_id"  =>  $this->input->post('state_id'),
                    "city_id" =>  $this->input->post('city_id'),
                    //"district_id" =>  $this->input->post('district'),
                    "area_name" => $this->input->post('area_name'),
                    "area_code" => $this->input->post('area_code'),
                    "created_date" => date('Y-m-d H:i:s'),
                     "created_by" => $this->admin_session['id'],
                    "status" => 1,
                );

                $inserted_data = $this->Common_function_model->insert($this->table_name, $data);
				//echo $this->db->last_query(); exit;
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

    public function check_area_name($area_name = '', $user_id = '') {

		if(empty($area_name))
		{
			return TRUE;
			exit;
		}

        if (!empty($area_name) && $area_name != '' && !empty($user_id) && $user_id != '') {
            $area_name = $area_name;
            $user_id = $user_id;
            $boolean = 'yes';
        } else {
            $area_name = $this->input->get('area_name');
            $user_id = $this->input->get('id');
            $boolean = 'no';
        }
        $where_str = '';
        $message = '';

        if (!empty($area_name)) {
            if (!empty($user_id) && !empty($area_name)) {
                $where_str = ' id != ' . $user_id . ' AND area_name = "' . $area_name . '"';
            } else if (!empty($area_name)) {
                $where_str = ' area_name = "' . $area_name . '"';
            }
           $field = array('id', 'area_name', 'status');
           $sq_data_all = array
            (
            "table" => 'area_management',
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
				$this->form_validation->set_message('check_area_name', 'The %s is already taken');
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
		$sortfield = 'city_name';
        $sortby = 'asc';
        $sortfield1 = 'state_name';
        $q_data_all = array(
          "table" => "state_master",
          "sort" => $sortby,
          "orderby" => $sortfield1,
        );
        $data['statelist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

        $q_data_all = array(
          "table" => "city_management",
          "sort" => $sortby,
          "orderby" => $sortfield, 
        );
        $sortfield = 'district_name';
        $sortby = 'asc';
        $data['citylist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

        $q_data_all = array(
          "table" => "district_management",
          "sort" => $sortby,
          "orderby" => $sortfield, 
        );
        $data['districtlist'] = $this->Common_function_model->getmultiple_tables($q_data_all);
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

            $this->form_validation->set_rules('area_name', 'Area name', 'trim|required|callback_check_area_name['.$this->input->post('id').']');
            $this->form_validation->set_rules('area_code', 'Area code', 'trim|max_length[10]');
            $this->form_validation->set_message('check_area_name', 'Area Name already exists');

                if ($this->form_validation->run() == FALSE) {
                    $data['editRecord'] = $result;
					
                    $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
					$data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
                    $this->load->view($this->user_type . '/include/template', $data);
                } else {

                    $cdata['area_name'] = $this->input->post('area_name');
                    $cdata['area_code'] = $this->input->post('area_code');
					$cdata['state_id'] = $this->input->post('state_id');
					$cdata['city_id'] = $this->input->post('city_id');
                    //$cdata['district_id'] = $this->input->post('district');
                    $cdata['modified_date'] = date('Y-m-d H:i:s');
					$cdata['modified_by'] = $this->admin_session['id'];

                    $this->Common_function_model->update($this->table_name, $cdata, array('id' => $cdata['id'], 'is_deleted' => 0));

                    $response = array(
                        "status" => $this->lang->line('message_type_success'),
                        "message" => $this->lang->line('common_edit_success_msg')
                    );
                    $searchsort_session = $this->session->userdata('area_sortsearchpage_data');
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
    /*
      @Description: Function for Active and Inactive By Admin
      @Author: Samkit Kanadia
      @Date: 4-7-2018
     */

    function status_update_post() {
        $id = (int) $this->uri->segment(4);
        $status_input = $this->input->post('status');

        if ($id <= 0 || !is_scalar($status_input) || !in_array((string) $status_input, array('0', '1'), true)) {
            return $this->response->setStatusCode(400)->setJSON(array('success' => false));
        }
        $status = (int) $status_input;

        $target = $this->Common_function_model->getmultiple_tables(array(
            'table' => $this->table_name,
            'fields' => array('id'),
            'condition' => array('id' => $id),
        ));
        if (empty($target)) {
            return $this->response->setStatusCode(404)->setJSON(array('success' => false));
        }

        $updated = $this->Common_function_model->update(
            $this->table_name,
            array(
                'status' => $status,
                'modified_by' => $this->admin_session['id'],
                'modified_date' => date('Y-m-d H:i:s'),
            ),
            array('id' => $id, 'is_deleted' => 0)
        );

        if (!$updated) {
            return $this->response->setStatusCode(500)->setJSON(array('success' => false));
        }

        return $this->response->setJSON(array(
            'success' => true,
            'status' => $status,
        ));
    }

     /*
      @Description: Function for Bulk action to delete user
      @Author: Samkit Kanadia
      @Date: 4-7-2018
     */
    public function ajax_delete_all_post() {
        $id = (int) $this->input->post('single_remove_id');
        $array_data = $this->input->post('myarray');
        $ids = array();

        if ($id > 0) {
            $ids[] = $id;
        }

        if (is_array($array_data)) {
            foreach ($array_data as $record_id) {
                $record_id = (int) $record_id;
                if ($record_id > 0) {
                    $ids[] = $record_id;
                }
            }
        }

        $ids = array_unique($ids);
        if (empty($ids)) {
            return $this->response->setStatusCode(400)->setJSON(array('success' => false));
        }

        $targets = $this->Common_function_model->getmultiple_tables(array(
            'table' => $this->table_name,
            'fields' => array('id'),
            'wherestring' => 'id in (' . implode(',', $ids) . ')',
        ));
        if (count($targets) !== count($ids)) {
            return $this->response->setStatusCode(404)->setJSON(array('success' => false));
        }

        $delete_data = array(
            'is_deleted' => 1,
            'status' => 0,
            'deleted_by' => $this->admin_session['id'],
            'deleted_at' => date('Y-m-d H:i:s'),
            'modified_by' => $this->admin_session['id'],
            'modified_date' => date('Y-m-d H:i:s'),
        );

        foreach ($ids as $record_id) {
            $updated = $this->Common_function_model->update(
                $this->table_name,
                $delete_data,
                array('id' => $record_id, 'is_deleted' => 0)
            );
            if (!$updated) {
                return $this->response->setStatusCode(500)->setJSON(array('success' => false));
            }
        }

        $searchsort_session = $this->session->userdata('area_sortsearchpage_data');
        $pagingid = !empty($searchsort_session['uri_segment']) ? (int) $searchsort_session['uri_segment'] : 0;
        return $this->response->setJSON($pagingid);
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
        $status_input = $this->input->post('status');

        if (!is_array($array_data) || !is_scalar($status_input) || !in_array((string) $status_input, array('0', '1'), true)) {
            return $this->response->setStatusCode(400)->setJSON(array('success' => false));
        }

        $ids = array_values(array_unique(array_filter(array_map('intval', $array_data))));
        if (empty($ids)) {
            return $this->response->setStatusCode(400)->setJSON(array('success' => false));
        }

        $targets = $this->Common_function_model->getmultiple_tables(array(
            'table' => $this->table_name,
            'fields' => array('id'),
            'wherestring' => 'id in (' . implode(',', $ids) . ')',
        ));
        if (count($targets) !== count($ids)) {
            return $this->response->setStatusCode(404)->setJSON(array('success' => false));
        }

        $status = (int) $status_input;
        $cdata = array(
            'status' => $status,
            'modified_by' => $this->admin_session['id'],
            'modified_date' => date('Y-m-d H:i:s'),
        );

        foreach ($array_data as $record_id) {
            $record_id = (int) $record_id;
            if ($record_id > 0) {
                $this->Common_function_model->update(
                    $this->table_name,
                    $cdata,
                    array('id' => $record_id, 'is_deleted' => 0)
                );
            }
        }

        $searchsort_session = $this->session->userdata('area_sortsearchpage_data');
        $pagingid = !empty($searchsort_session['uri_segment']) ? (int) $searchsort_session['uri_segment'] : 0;
        return $this->response->setJSON($pagingid);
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

      $html = '';
      if(!empty($cities)){
         $html .= "<option value=''>Select City </option>";
        foreach($cities as $val){
            $html .= "<option value='".$val['id']."'>".ucwords($val['city_name'])."</option>";
        }
      }
      echo $html;
    }

}

?>

