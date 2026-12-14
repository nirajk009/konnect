<?php
namespace App\Controllers\Admin\user_certificate_management;
use App\Controllers\AdminBaseController;
use App\Libraries\MemberCertificate;
use Config\Database;

/*
  @Description: User controller
  @Author: Samkit Kanadia
  @Input:
  @Output:
  @Date: 4-7-2018
 */

class User_certificate_management_control extends AdminBaseController {

    function __construct() {
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        $this->message_session = $this->session->flashdata('message_session');
        check_admin_login();
        $this->viewname   = $this->router->uri->segments[2];
        $this->user_type  = 'admin';
        $this->table_name = 'user_certificate_management';
        $this->page_title = $this->lang->line('user_certificate_long');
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
        $username_sort = strtolower((string) $this->input->post('username_sort'));
        $title_sort = strtolower((string) $this->input->post('title_sort'));
        $month_sort = strtolower((string) $this->input->post('month_sort'));
        $year_sort = strtolower((string) $this->input->post('year_sort'));
        $sort_priority = (string) $this->input->post('sort_priority');

        if (!empty($allflag) && ($allflag == 'all' || $allflag == 'changesearch' || $allflag == 'changefilter')) {
            $this->session->unset_userdata('user_certificate_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $config = config_pagination();
        $searchsort_session = $this->session->userdata('user_certificate_sortsearchpage_data');

        if (empty($username_sort) && !empty($searchsort_session['username_sort'])) {
            $username_sort = $searchsort_session['username_sort'];
        }
        if (empty($title_sort) && !empty($searchsort_session['title_sort'])) {
            $title_sort = $searchsort_session['title_sort'];
        }
        if (empty($month_sort) && !empty($searchsort_session['month_sort'])) {
            $month_sort = $searchsort_session['month_sort'];
        }
        if (empty($year_sort) && !empty($searchsort_session['year_sort'])) {
            $year_sort = $searchsort_session['year_sort'];
        }
        if (empty($sort_priority) && !empty($searchsort_session['sort_priority'])) {
            $sort_priority = $searchsort_session['sort_priority'];
        }

        $username_sort = in_array($username_sort, array('asc', 'desc')) ? $username_sort : '';
        $title_sort = in_array($title_sort, array('asc', 'desc')) ? $title_sort : '';
        $month_sort = in_array($month_sort, array('asc', 'desc')) ? $month_sort : '';
        $year_sort = in_array($year_sort, array('asc', 'desc')) ? $year_sort : '';
        $data['username_sort'] = $username_sort;
        $data['title_sort'] = $title_sort;
        $data['month_sort'] = $month_sort;
        $data['year_sort'] = $year_sort;

        $allowed_sort_fields = array('username', 'title', 'month', 'year');
        $priority_fields = explode(',', $sort_priority);
        $sort_priority = array();
        foreach ($priority_fields as $field) {
            if (in_array($field, $allowed_sort_fields) && !in_array($field, $sort_priority)) {
                $sort_priority[] = $field;
            }
        }
        $data['sort_priority'] = implode(',', $sort_priority);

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
        if (!empty($allflag) && ($allflag == 'all' || $allflag == 'changesorting' || $allflag == 'changesearch' || $allflag == 'changefilter')) {
            $config['uri_segment'] = 0;
            $uri_segment = 0;
        } else {
            $config['uri_segment'] = 3;
            $uri_segment = $this->uri->segment(3);
        }
        $fields = array('ucm.id', 'concat_ws(" ",lm.first_name,lm.last_name) as username','crm.title as title','ucm.month','ucm.year','ucm.status','lm.mobile_primary as from_user_number');
        $where_conditions = array();
        if (!empty($searchtext)) {
            $searchkeyword = mysqli_real_escape_string($this->db->conn_id, (trim(stripslashes($searchtext))));
            $where_conditions[] = '(concat_ws(" ",lm.first_name,lm.last_name) LIKE "%' . $searchkeyword . '%" OR crm.title LIKE "%' . $searchkeyword . '%" OR ucm.month LIKE "%' . $searchkeyword . '%" OR ucm.year LIKE "%' . $searchkeyword . '%" )';
        }

        $where = implode(' AND ', $where_conditions);

        $join_tables = array(
          "login_master as lm"  =>  "lm.id = ucm.user_id",
		  "certificate_management as crm" => "crm.id = ucm.certificate_id"
        );

        $sort_directions = array(
            'username' => $username_sort,
            'title' => $title_sort,
            'month' => $month_sort,
            'year' => $year_sort
        );
        $database_sort_fields = array(
            'username' => 'username',
            'title' => 'title',
            'month' => 'ucm.month',
            'year' => 'ucm.year'
        );

        $order_fields = array();
        foreach ($sort_priority as $field) {
            if (!empty($sort_directions[$field])) {
                $order_fields[$database_sort_fields[$field]] = $sort_directions[$field];
            }
        }
        foreach ($sort_directions as $field => $direction) {
            if (!empty($direction) && !isset($order_fields[$database_sort_fields[$field]])) {
                $order_fields[$database_sort_fields[$field]] = $direction;
            }
        }

        $q_data_all = array(
            "table" => 'user_certificate_management as ucm',
            "fields" => $fields,
            "join_tables"  =>  $join_tables,
            "join_type" =>  "left",
            "num" => $config['per_page'],
            "offset" => $uri_segment,
            "orderby" => !empty($order_fields) ? $order_fields : $sortfield,
            "sort" => !empty($order_fields) ? '' : $sortby,
            "wherestring" => $where,
        );
        $data['datalist'] = $this->Common_function_model->getmultiple_tables($q_data_all);
        //echo lq();
        // pr($data['datalist']);exit;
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
        $data["title"] = "User Certificate Management";
        $data["add_link"] = $this->config->item("admin_base_url")."user_certificate_management/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        $user_certificate_sortsearchpage_data = array(
            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows'],
            'username_sort' => $username_sort,
            'title_sort' => $title_sort,
            'month_sort' => $month_sort,
            'year_sort' => $year_sort,
            'sort_priority' => $data['sort_priority']);
        $this->session->set_userdata('user_certificate_sortsearchpage_data', $user_certificate_sortsearchpage_data);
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
    //echo "123"; exit;
        if($this->certificate['add_module'] == 1){
            $data["title"] = "Add User Certificate";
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
    			
    		$q_data_all1 = array(
    		  			"table" => "certificate_management",
                        "sort" => $sortby,
                        "orderby" => $sortfield,
    			         );
    		$data['certificatelist'] = $this->Common_function_model->getmultiple_tables($q_data_all1);	
            $data['main_content'] = "admin/" . $this->viewname . "/add";
            $data['footer_content'] = "admin/" . $this->viewname . "/add_js";
            $this->load->view('admin/include/template', $data);
//		    print_r($data['main_content']);echo "<pre>" ; exit;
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
        if($this->certificate['add_module'] == 1){
        if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') === 'submitForm') {
			
			$this->form_validation->set_rules('user_id', 'User Name', 'required');
			$this->form_validation->set_rules('certificate_id', 'Certificate Name', 'required');
			$this->form_validation->set_rules('month', 'Month Year', 'trim|required');
			
            if ($this->form_validation->run() == FALSE) {
				
				$q_data_all1 = array(
					      "table" => "login_master",
				      );
				$data['userlist'] = $this->Common_function_model->getmultiple_tables($q_data_all1);		
				$q_data_all1 = array(
					      "table" => "certificate_management",
				      );
				$data['certificatelist'] = $this->Common_function_model->getmultiple_tables($q_data_all1);		
                $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
				$data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
                $this->load->view($this->user_type.'/include/template', $data);
            }
            else
			{
				$document = $this->certificateDetailsFromForm();
				if (isset($document['error'])) {
					$this->session->set_flashdata('response', array(
						'status' => $this->lang->line('message_type_failed'),
						'message' => $document['error']
					));
					redirect($this->user_type.'/'.$this->viewname.'/add_record');
					return;
				}
				
                $data = array(
                    "user_id" =>  $this->input->post('user_id'),
                    "certificate_id" => $this->input->post('certificate_id'),
                    "created_date" => date('Y-m-d H:i:s'),
                    "created_by" => $this->admin_session['id'],
                    "status" => 1,
                );
				$data = array_merge($data, $document);
				  
                    $inserted_data = $this->Common_function_model->insert($this->table_name, $data);
                
                if (!empty($inserted_data)) {
                    $this->notifyAssignment((int) $inserted_data);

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
    }

	/*
      @Description: Function for checking user already exist or not
      @Author: Samkit Kanadia
      @Input: - Email and id
      @Date: 4-7-2018
     */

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
                $where_str = ' id != ' . $user_id . ' AND title = "' . $title . '"';
            } else if (!empty($title)) {
                $where_str = ' title = "' . $title . '"';
            }
           $field = array('id', 'title', 'status');
           $sq_data_all = array
            (
            "table" => 'user_certificate_management',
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
      @Description: Get Details of Edit user
      @Author: Samkit Kanadia
      @Input: - Id of User member whose details want to change
      @Output: - Details of user which id is selected for update
      @Date: 25-11-2016
     */

    public function edit_record_get() {
        if($this->certificate['edit_module'] == 1){
            $id = $this->uri->segment(4);
            /*$data['smenu_title'] = $this->lang->line('user_left_menu15');
            $data['submodule'] = $this->lang->line('user_left_ssclient');*/

            $match = array('id' => $id);
    		$fields = array(
              "id",
              "user_id",
              "certificate_id",
              "month",
		  "year",
		  "issued_on",
		  "expires_on",
		  "document_name",
		  "document_size"
            );
            $sq_data_all = array
            (
              "table" => $this->table_name,
                "fields"  =>  $fields,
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
                
            $q_data_all1 = array(
                        "table" => "certificate_management",
                        "sort" => $sortby,
                        "orderby" => $sortfield,
                         );
            $data['certificatelist'] = $this->Common_function_model->getmultiple_tables($q_data_all1);

            $data["to_user"] = array();
            if(!empty($result[0]['user_id'])){

                $fields = array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as name");
                $condition = "status = 1 and role_type != 8 and id = ".$result[0]['user_id'];
                
                $data["to_user"] = $this->common_function_model->getmultiple_tables_records("login_master",$fields,"","","",$condition,"","","","id","desc");
            }

            $data['editRecord'] = $result;
            $data['title'] = "Edit User Certificate";
    		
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

        if($this->certificate['edit_module'] == 1){
            $this->load->library('form_validation');

            $cdata['id'] = $this->input->post('id');
            $match = array('id' => $cdata['id']);
            $sq_data_all = array
            (
                "table" => $this->table_name,
                "fields" => array('id', 'user_id', 'certificate_id', 'month', 'year', 'issued_on',
                    'expires_on', 'document_name', 'document_size'),
                "condition" => $match
            );
            $result = $this->Common_function_model->getmultiple_tables($sq_data_all);
    		//echo $this->db->last_query(); exit;
            if (empty($result)) {
                $response = array(
                    "status" => $this->lang->line('message_type_failed'),
                    "message" => $this->lang->line('common_error_msg')
                );
                $this->session->set_flashdata('response', $response);
                redirect($this->user_type.'/' . $this->viewname);
            }

            if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') === 'submitForm') 
    		{

				$this->form_validation->set_rules('user_id', 'User Name', 'required');
				$this->form_validation->set_rules('certificate_id', 'Certificate Name', 'required');
				$this->form_validation->set_rules('month', 'Month Year', 'trim|required');

    			if ($this->form_validation->run() == FALSE) 
    			{
    				$data['editRecord'] = $result;
    				$q_data_all1 = array
    				(
    					"table" => "login_master",
    				);
    				$data['userlist'] = $this->Common_function_model->getmultiple_tables($q_data_all1);

    				$q_data_all1 = array
    				(
    					"table" => "certificate_management",
    				);
    				$data['certificatelist'] = $this->Common_function_model->getmultiple_tables($q_data_all1);
    				$data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
    				$data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
    				$this->load->view($this->user_type . '/include/template', $data);
    			} 
    			else 
    			{	 
				$document = $this->certificateDetailsFromForm();
				if (isset($document['error'])) {
					$this->session->set_flashdata('response', array(
						'status' => $this->lang->line('message_type_failed'),
						'message' => $document['error']
					));
					redirect($this->user_type.'/'.$this->viewname.'/edit_record/'.$cdata['id']);
					return;
				}
    				$cdata['user_id'] = $this->input->post('user_id');
    				$cdata['certificate_id'] =  $this->input->post('certificate_id');
    				$cdata['modified_date'] = date('Y-m-d H:i:s');
    				$cdata['modified_by'] = $this->admin_session['id'];
				$assignmentChanged = (int) $cdata['user_id'] !== (int) $result[0]['user_id']
					|| (int) $cdata['certificate_id'] !== (int) $result[0]['certificate_id'];
				if ($assignmentChanged && !isset($document['document_data'])) {
					$document['document_name'] = null;
					$document['document_size'] = null;
					$document['document_data'] = null;
				}
				$cdata = array_merge($cdata, $document);

					$db = Database::connect();
					$updated = $db->table($this->table_name)->where(array(
						'id' => $cdata['id'], 'user_id' => $result[0]['user_id'], 'certificate_id' => $result[0]['certificate_id']
					))->update($cdata);
					$changed = $db->affectedRows() > 0;
					if ($updated && $changed && $assignmentChanged) {
						$this->notifyAssignment((int) $cdata['id']);
					}

    				$response = array(
                            "status" => $this->lang->line($updated && $changed ? 'message_type_success' : 'message_type_failed'),
                            "message" => $updated && $changed ? $this->lang->line('common_edit_success_msg')
                                : 'No changes were saved. Reopen the assignment to see its current details.'
    						);
    				$searchsort_session = $this->session->userdata('user_certificate_sortsearchpage_data');
                    $pagingid = $searchsort_session['uri_segment'] ?? '';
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

    function status_update_post() {
        if($this->certificate['change_status'] == 1){
            $id = $this->uri->segment(4);

            $status = (int) $this->input->post('status');
            if (!in_array($status, array(0, 1), true)) {
                return $this->response->setStatusCode(400)->setJSON(array('success' => false));
            }

            $cdata['status'] = $status;
            $updated = $this->Common_function_model->update($this->table_name,$cdata,array('id' => $id));

            if (!$updated) {
                return $this->response->setStatusCode(500)->setJSON(array('success' => false));
            }
            if ($status === 1) $this->notifyAssignment((int) $id);

            return $this->response->setJSON(array(
                'success' => true,
                'status' => $status,
            ));
        }
    }

     /*
      @Description: Function for Bulk action to delete user
      @Author: Samkit Kanadia
      @Date: 4-7-2018
     */
    public function ajax_delete_all_post() {
        if(empty($this->certificate['delete_module']) || $this->certificate['delete_module'] != 1){
            return $this->response
                ->setStatusCode(403)
                ->setJSON(array('success' => false, 'message' => 'Permission denied.'));
        }

        $id = (int) $this->input->post('single_remove_id');
        if($id <= 0){
            return $this->response
                ->setStatusCode(400)
                ->setJSON(array('success' => false, 'message' => 'Invalid certificate record.'));
        }

        $deleted = $this->Common_function_model->delete($this->table_name, array('id' => $id));
        if(!$deleted){
            return $this->response
                ->setStatusCode(500)
                ->setJSON(array('success' => false, 'message' => 'Certificate could not be deleted.'));
        }

        return $this->response->setJSON(array(
            'success' => true,
            'deleted_id' => $id
        ));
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
        if($this->certificate['change_status'] == 1){
            $array_data = $this->input->post('myarray');
            $cdata['status'] = $this->input->post('status');

            for ($i = 0; $i < count($array_data); $i++) {

                if (!empty($array_data[$i])
                    && $this->Common_function_model->update($this->table_name, $cdata, array('id' => $array_data[$i]))
                    && (int) $cdata['status'] === 1) {
                    $this->notifyAssignment((int) $array_data[$i]);
                }
            }
            $searchsort_session = $this->session->userdata('user_certificate_sortsearchpage_data');
            echo $pagingid = !empty($searchsort_session['uri_segment']) ? $searchsort_session['uri_segment'] : 0;
        }
    }

    public function document_get($id)
    {
        if (empty($this->admin_session['id']) || empty($this->certificate['edit_module'])) {
            return $this->response->setStatusCode(403);
        }
        $row = Database::connect()->table($this->table_name)->select('document_name, document_data')
            ->where('id', (int) $id)->get()->getRowArray();
        if (empty($row['document_data'])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        return MemberCertificate::pdfResponse($this->response, $row['document_data'], $row['document_name'], false);
    }

    private function notifyAssignment($id)
    {
        $row = \Config\Database::connect()->table('user_certificate_management as a')
            ->select('a.user_id, c.id as certificate_id, c.title')
            ->join('certificate_management as c', 'c.id = a.certificate_id')
            ->where('a.id', $id)->where('a.status', 1)->where('c.status', 1)->get()->getRowArray();
        if (!$row) return;
        (new \App\Libraries\MemberNotification())->send($row['user_id'], 'certificate_assigned',
            'Certificate assigned', 'You received '.$row['title'].'.', $id, $this->admin_session['id'],
            'certificate:'.$row['certificate_id']);
    }

    private function certificateDetailsFromForm()
    {
        $period = trim((string) $this->input->post('month'));
        $month = \DateTimeImmutable::createFromFormat('!F Y', $period);
        if (!$month || $month->format('F Y') !== $period) {
            return array('error' => 'Select a valid issue month and year.');
        }
        $issued = trim((string) $this->input->post('issued_on'));
        $expires = trim((string) $this->input->post('expires_on'));
        foreach (array($issued, $expires) as $date) {
            if ($date !== '') {
                $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
                if (!$parsed || $parsed->format('Y-m-d') !== $date) {
                    return array('error' => 'Enter a valid issue and expiry date.');
                }
            }
        }
        if ($issued !== '' && $expires !== '' && $expires < $issued) {
            return array('error' => 'Expiry date must be on or after the issue date.');
        }

        $fields = array('month' => (int) $month->format('n'), 'year' => (int) $month->format('Y'),
            'issued_on' => $issued ?: null, 'expires_on' => $expires ?: null);
        if ($this->input->post('remove_document') === '1') {
            $fields['document_name'] = null;
            $fields['document_size'] = null;
            $fields['document_data'] = null;
        }

        $file = $this->request->getFile('document');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (!$file->isValid() || $file->getSize() > 2 * 1024 * 1024) {
                return array('error' => 'Certificate PDF must be 2 MB or smaller.');
            }
            $data = file_get_contents($file->getTempName());
            if ($data === false || strncmp($data, '%PDF-', 5) !== 0
                || (new \finfo(FILEINFO_MIME_TYPE))->buffer($data) !== 'application/pdf') {
                return array('error' => 'Upload a valid PDF document.');
            }
            $fields['document_name'] = MemberCertificate::pdfName($file->getClientName());
            $fields['document_size'] = strlen($data);
            $fields['document_data'] = $data;
        }
        return $fields;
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

