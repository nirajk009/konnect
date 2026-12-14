<?php
namespace App\Controllers\Admin\events;
use App\Controllers\AdminBaseController;

/*
  @Description: User controller
  @Author: Samkit Kanadia
  @Input:
  @Output:
  @Date: 4-7-2018
 */

class Event_management_control extends AdminBaseController {

    function __construct() {
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        $this->message_session = $this->session->flashdata('message_session');
        check_admin_login();
        $this->viewname   = $this->router->uri->segments[2];
        $this->user_type  = 'admin';
        $this->table_name = 'event_management';
        $this->page_title = $this->lang->line('event_long');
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
            $this->session->unset_userdata('event_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $config = config_pagination();
        $searchsort_session = $this->session->userdata('event_sortsearchpage_data');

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
          'et.id',
		  'et.select_id',
          'et.name',
          'et.description',
		  'et.from_time',
		  'et.to_time',
		  'et.venue',
          'sm.state_name',
          'cm.city_name',
          'am.area_name',
		  'et.zip_code',
		  'et.status'
        );

        $join_tables = array(
          "state_master as sm"  =>  "sm.id = et.state_id",
          "city_management as cm" =>  "cm.id = et.city_id",
          "area_management as am" =>  "am.id = et.area_id",
          "event_type as etype" =>  "etype.id = et.select_id"
        );
        $where = '';
        if (!empty($searchtext)) {
            $searchkeyword = mysqli_real_escape_string($this->db->conn_id, (trim(stripslashes($searchtext))));
            $where = '(et.select_id LIKE "%' . $searchkeyword . '%") OR
			(et.name LIKE "%' . $searchkeyword . '%") OR
            (etype.name LIKE "%' . $searchkeyword . '%") OR
            (et.description LIKE "%' . $searchkeyword . '%") OR
			(et.from_time LIKE "%' . $searchkeyword . '%") OR
			(et.to_time LIKE "%' . $searchkeyword . '%")';
        }

        $q_data_all = array(
            "table" => $this->table_name.' as et',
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
        $data["title"] = "Event Management";
        $data["add_link"] = $this->config->item("admin_base_url")."event_management/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        $event_sortsearchpage_data = array(
            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']);
        $this->session->set_userdata('event_sortsearchpage_data', $event_sortsearchpage_data);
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

        $data["title"] = "Add Event";
	    $data["viewname"] = $this->viewname;

        $sortfield = 'city_name';
        $sortby = 'asc';
        $sortfield1 = 'state_name';
        $fields = array("id","state_name");
        $condition = "status = 1";
        $data["state"] = $this->common_function_model->getmultiple_tables_records("state_master",$fields,"","","",$condition,"","","","state_name","asc");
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
         $this->load->library('form_validation');

        if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') === 'submitForm') {

            $this->form_validation->set_rules('name', 'Name', 'trim|required|callback_check_name[""]');
			$this->form_validation->set_rules('select_id', 'Select', 'trim|required');
            $this->form_validation->set_rules('description', 'Description', 'trim');
			$this->form_validation->set_rules('venue', 'venue', 'trim|required');
			$this->form_validation->set_rules('zip_code', 'Zip code', 'trim');
			$this->form_validation->set_message('check_name', 'Name already exists');

            if ($this->form_validation->run() == FALSE) {

					$q_data_all = array
							(
							"table" => "area_management",
						);
					$data['arealist'] = $this->Common_function_model->getmultiple_tables($q_data_all);
                $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
				$data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";

                $this->load->view($this->user_type.'/include/template', $data);
            } else
			{

                $data = array
                    (
                        "select_id" => $this->input->post('select_id'),
						"name" => $this->input->post('name'),
                        "description" => $this->input->post('description'),
						//"date" => date('Y-m-d',strtotime($this->input->post('date'))),
						"from_time" => date('Y-m-d H:i A',strtotime($this->input->post('from_time'))),
						"to_time" => date('Y-m-d H:i A',strtotime($this->input->post('to_time'))),
                        "venue" => $this->input->post('venue'),
						"state_id" => $this->input->post('state'),
                        "city_id" => $this->input->post('city'),
                        "area_id" => $this->input->post('area'),
            		    "zip_code" => $this->input->post('zip_code'),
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

		if(empty($name))
		{
			return TRUE;
			exit;
		}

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
            "table" => 'event_management',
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
			     
        $sortfield = 'city_name';
        $sortby = 'asc';
        $sortfield1 = 'state_name';
        $fields = array("id","state_name");
        $condition = "status = 1";
        $data["state"] = $this->common_function_model->getmultiple_tables_records("state_master",$fields,"","","",$condition,"","","","state_name","asc");

        $state_id = $result[0]['state_id'];
        $city_id = $result[0]['city_id'];

        if(!empty($state_id)){
          $condition = "state_id = ".$state_id;
          $data['city'] = $this->common_function_model->getmultiple_tables_records("city_management",array("id","city_name"),"","","",$condition,"","","","city_name","asc");
        }

        if(!empty($city_id)){
          $condition = "city_id = ".$city_id;
          $data['area'] = $this->common_function_model->getmultiple_tables_records("area_management",array("id","area_name"),"","","",$condition,"","","","area_name","asc");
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
            $this->form_validation->set_rules('select_id', 'Select', 'trim|required');
			$this->form_validation->set_rules('description', 'Description', 'trim');
			$this->form_validation->set_rules('venue', 'Venue', 'trim|required');
			$this->form_validation->set_rules('zip_code', 'Zip code', 'trim');
            $this->form_validation->set_message('check_name', 'Name already exists');

                if ($this->form_validation->run() == FALSE) {
                    $data['editRecord'] = $result;

				$q_data_all = array(
						"table" => "state_master",
					  );
					  $data['state_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);

				$q_data_all = array
							(
							"table" => "city_management",
						);
					$data['citylist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

				$q_data_all = array
						(
						"table" => "area_management",
					);
					$data['arealist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

                    $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
					$data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
                    $this->load->view($this->user_type . '/include/template', $data);
                } else {

                    $cdata['select_id'] = $this->input->post('select_id');
					$cdata['name'] = $this->input->post('name');
                    $cdata['description'] = $this->input->post('description');
					//$cdata['date'] = date('Y-m-d',strtotime($this->input->post('date')));
					$cdata['from_time'] = date('Y-m-d H:i A',strtotime($this->input->post('from_time')));
					$cdata['to_time'] = date('Y-m-d H:i A',strtotime($this->input->post('to_time')));
					$cdata['venue'] = $this->input->post('venue');
                    $cdata['state_id'] = $this->input->post('state');
                    $cdata['city_id'] = $this->input->post('city');
					$cdata['area_id'] = $this->input->post('area');
					$cdata['zip_code'] = $this->input->post('zip_code');
                    $cdata['modified_date'] = date('Y-m-d H:i:s');
					$cdata['modified_by'] = $this->admin_session['id'];

                    $this->Common_function_model->update($this->table_name, $cdata, array('id' => $cdata['id']));

                    $response = array(
                        "status" => $this->lang->line('message_type_success'),
                        "message" => $this->lang->line('common_edit_success_msg')
                    );
                    $searchsort_session = $this->session->userdata('event_sortsearchpage_data');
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
        $id = $this->uri->segment(4);

        $cdata['id'] = $id;
        $cdata['status'] = $this->input->post('status');
        $this->Common_function_model->update($this->table_name,$cdata,array('id'=>$cdata['id']));

        $searchsort_session = $this->session->userdata('event_sortsearchpage_data');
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
        $searchsort_session = $this->session->userdata('event_sortsearchpage_data');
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
    public function ajax_status_all_post() {
        $array_data = $this->input->post('myarray');
        $cdata['status'] = $this->input->post('status');

        for ($i = 0; $i < count($array_data); $i++) {

            if(!empty($array_data[$i]))
                $this->Common_function_model->update($this->table_name,$cdata, array('id' => $array_data[$i]));
        }
        $searchsort_session = $this->session->userdata('event_sortsearchpage_data');
        echo $pagingid = !empty($searchsort_session['uri_segment']) ? $searchsort_session['uri_segment'] : 0;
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

    public function get_area_get(){
      $state_id = $this->input->get('city_id');

      $condition = "city_id = ".$state_id;
      $city = $this->common_function_model->getmultiple_tables_records("area_management",array("id","area_name"),"","","",$condition,"","","","area_name","asc");

      $html = '<option value="">Select Area</option>';
      if(!empty($city)){
        foreach($city as $val){
          $html .= "<option value='".$val['id']."'>".ucwords($val['area_name'])."</option>";
        }
      }
      echo $html;
    }

}

?>

