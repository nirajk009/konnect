<?php
namespace App\Controllers\Admin\announcement_management;
use App\Controllers\AdminBaseController;
use App\Libraries\MemberNotification;

/*
  @Description: Announcement Management
  @Author: Amee Savaliya
  @Input:
  @Output:
  @Date: 25-11-2019
 */

class Announcement_management_control extends AdminBaseController {

    function __construct() {
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        $this->message_session = $this->session->flashdata('message_session');
        check_admin_login();
        $this->viewname   = $this->router->uri->segments[2];
        $this->user_type  = 'admin';
        $this->table_name = 'announcement_management';
        $this->page_title = $this->lang->line('announcement_long');
    }

    /*
      @Description: Function for Get All announcement List
      @Author: Amee Savaliya
      @Input: - Search value or null
      @Output: - all announcement list
      @Date: 25-11-2019
     */

   public function index_get(){
      $this->common_index();
    }

    public function index_post(){
      $this->common_index();
    }

    public function common_index() {

        $flash_response = $this->session->flashdata('response');
        if (!empty($flash_response)) {
            $data['flash_response'] = $flash_response;
        }

        $searchtext = '';
        $perpage = '';
        $searchtext = $this->input->post('searchtext');
        $sortfield = $this->input->post('sortfield');
        $sortby = $this->input->post('sortby');
        $perpage = $this->input->post('perpage');
        $allflag = $this->input->post('allflag');

        if (!empty($allflag) && ($allflag == 'all' || $allflag == 'changesorting' || $allflag == 'changesearch')) {
            $this->session->unset_userdata('announcement_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $config = config_pagination();
        $config['first_link'] = '';
        $config['last_link'] = '';
        $searchsort_session = $this->session->userdata('announcement_sortsearchpage_data');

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
          'am.id',
          'concat_ws(" ",lm.first_name,lm.last_name) as username',
          'am.title',
          'am.image',
          'am.description',
          'am.status',  	
          'am.feed_category',
          'am.is_pinned',
          'am.is_archived',
        );

		    // Join table
        $join_tables = array(
			"login_master as lm"  =>  "lm.id = am.user_id",
        );

        $where = 'am.is_deleted = 0';
        if (!empty($searchtext)) {
            $searchkeyword = mysqli_real_escape_string($this->db->conn_id, (trim(stripslashes($searchtext))));
            $where .= ' AND ((concat_ws(" ",lm.first_name,lm.last_name) LIKE "%' . $searchkeyword . '%") OR
			(am.title LIKE "%' . $searchkeyword . '%") OR
            (am.description LIKE "%' . $searchkeyword . '%"))' ;

        }

        $q_data_all = array(
            "table" => $this->table_name.' as am',
            "fields" => $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "num" => $config['per_page'],
            "offset" => $uri_segment,
            "orderby" => $sortfield,
            "sort" => $sortby,
            "wherestring" => $where,
			"group_by"  =>  "am.id"
        );

        $data['datalist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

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
       
        $data["title"] = "Announcement Management";
        $data["add_link"] = $this->config->item("admin_base_url")."announcement_management/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        $announcement_sortsearchpage_data = array(
            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']);
        $this->session->set_userdata('announcement_sortsearchpage_data', $announcement_sortsearchpage_data);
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
      @Description: Function Add New announcement details
      @Author: Amee Savaliya
      @Input: -
      @Output: - Load Form for add announcement details
      @Date: 25-11-2019
     */

    public function add_record_get() {

        if($this->announcement['add_module'] == 1) {
            $data["title"] = "Add Announcement";
    	    $data["viewname"] = $this->viewname;

    	    $q_data_all1 = array(
                "table" => "login_master",
                "fields" => array("id", "concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as name"),
                "wherestring" => "role_type != 8 and role_type != 1 and status = 1 and is_deleted = 0",
            );	
    	    $this->db->order_by("id", "desc");
            $data['userlist'] = $this->Common_function_model->getmultiple_tables($q_data_all1);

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
      @Description: Function for Insert announcement
      @Author: Amee Savaliya
      @Input: - Details of new announcement which we need to insert
      @Output: - List of announcements added into system
      @Date: 25-11-2019
     */

    public function insert_data_post() 
    {	
        if($this->announcement['add_module'] == 1) {  
            
            if ($this->input->server('REQUEST_METHOD') == 'POST')
    		{
                $this->form_validation->set_rules('title', 'Title', 'trim|required');
                $this->form_validation->set_rules('description', 'Description', 'trim');			
                $this->form_validation->set_message('check_title', 'Title already exists');

                if($this->form_validation->run() == FALSE)
    			{
    			  
                    $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
    				$data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";

                    $this->load->view($this->user_type.'/include/template', $data);
                }
    			else
    			{
				// Insert value in announcement_management table
				$feedFields = $this->announcementScreenFields();
    				
                    $photo = $this->announcementPhoto('admin/announcement_management/add_record');

                    $data = array
                        (
    						"title" => $this->input->post('title'),
                            "user_id" =>  $this->input->post('user_id'),
                            "description" => $this->input->post('description'),						
                            "created_date" => date('Y-m-d H:i:s'),
                            "created_by" => $this->admin_session['id'],
                            "status" => 1,
                        );
                    $data = array_merge($data, $feedFields, $photo);
                    $announcement_id = $this->Common_function_model->insert($this->table_name, $data);			   	
                    if (!empty($announcement_id)) {
                          
                        (new MemberNotification())->broadcast('announcement_published', 'New announcement',
                            'New announcement: '.$data['title'], (int) $announcement_id);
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
      @Description: Get Details of Edit announcement
      @Author: Amee Savaliya
      @Input: - Id of announcement whose details want to change
      @Output: - Details of announcement which id is selected for update
      @Date: 25-11-2016
     */

    public function edit_record_get() {

        if($this->announcement['edit_module'] == 1) { 
            $id = $this->uri->segment(4);
            /*$data['smenu_title'] = $this->lang->line('user_left_menu15');
            $data['submodule'] = $this->lang->line('user_left_ssclient');*/

            $match = array('am.id' => $id, 'am.is_deleted' => 0);

            $fields = array(
                'am.id',
                'am.user_id',
                'am.title',
                'am.image',
                'am.description',
                'am.feed_category',
                'am.is_pinned',
                'am.is_archived',
                'am.publisher_label',
                'am.location_label',
                'am.audience_label',
                'am.attachment_name',
                'am.attachment_size',
        	       		  
            );

    		$sq_data_all = array(
                "table" => $this->table_name.' as am',
                "fields"  =>  $fields,            
                "condition" => $match,
                "group_by"  =>  "am.id"
            );

            $result = $this->Common_function_model->getmultiple_tables($sq_data_all);

    		    if(empty($result))
            {
                redirect($this->user_type.'/' . $this->viewname);
            }

    		$q_data_all1 = array
            (
                "table" => "login_master",
                "fields" => array("id", "concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as name"),
                "wherestring" => "role_type != 8 and role_type != 1 and status = 1 and is_deleted = 0",
            );
            $this->db->order_by("id", "desc");
            $data['userlist'] = $this->Common_function_model->getmultiple_tables($q_data_all1);
    		
            $data["to_user"] = array();
            if(!empty($result[0]['user_id'])){

                $fields = array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as name");
                $condition = "status = 1 and role_type != 8 and id = ".$result[0]['user_id'];
                
                $data["to_user"] = $this->common_function_model->getmultiple_tables_records("login_master",$fields,"","","",$condition,"","","","id","desc");
            }

            $data['editRecord'] = $result; //pr($result); exit;
            $data['title'] = "Edit Announcement";
            $data['main_content'] = $this->user_type .'/'. $this->viewname . "/add";
            $data['footer_content'] = $this->user_type .'/'. $this->viewname . "/add_js";
            $this->load->view($this->user_type.'/include/template', $data);
        }
	}

    /*
      @Description: Function for Update announcement detail
      @Author: Amee Savaliya
      @Input: - Update details of announcement
      @Output: - List with updated announcement details
      @Date: 25-11-2019
     */

	public function update_data_post() {
        if($this->announcement['edit_module'] == 1) { 
            $this->load->library('form_validation');

            $cdata['id'] = $this->input->post('id');
            $match = array('id' => $cdata['id'], 'is_deleted' => 0);
            $sq_data_all = array
            (
                "table" => $this->table_name,
                "fields" => array('id', 'user_id', 'title', 'description', 'image', 'feed_category',
                    'is_pinned', 'is_archived', 'publisher_label', 'location_label', 'audience_label',
                    'attachment_name', 'attachment_size'),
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

                $this->form_validation->set_rules('title', 'Title', 'trim|required');
                $this->form_validation->set_rules('description', 'Description', 'trim');            
    			$this->form_validation->set_message('check_title', 'Title already exists');

                if ($this->form_validation->run() == FALSE)
    			{
    				$data['editRecord'] = $result;
                    $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
    				$data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
    				$this->load->view($this->user_type . '/include/template', $data);
    			}
    			else
    			{

                    $feedFields = $this->announcementScreenFields($result[0]);
                    $photo = $this->announcementPhoto('admin/announcement_management/edit_record/'.(int) $cdata['id']);
                    $cdata = array_merge($cdata, $feedFields, $photo);
    				$cdata['user_id'] = $this->input->post('user_id');
    				$cdata['title'] = $this->input->post('title');
    				$cdata['description'] = $this->input->post('description');				
    				$cdata['modified_date'] = date('Y-m-d H:i:s');
    				$cdata['modified_by'] = $this->admin_session['id'];

				$this->Common_function_model->update($this->table_name, $cdata, array('id' => $cdata['id'], 'is_deleted' => 0));
    				$response = array(
    					"status" => $this->lang->line('message_type_success'),
    					"message" => $this->lang->line('common_edit_success_msg')
    				);
    				$searchsort_session = $this->session->userdata('announcement_sortsearchpage_data');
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
                $this->load->view($this->user_type."/include/template", $data);
            }
        }
    }

    public function remove_image_post() {
        if($this->announcement['edit_module'] != 1) {
            return $this->response->setStatusCode(403)->setJSON(array('success' => false));
        }

        $id = $this->input->post('id');
        $updated = $this->Common_function_model->update(
            $this->table_name,
            array(
                'image' => NULL,
                'modified_by' => $this->admin_session['id'],
                'modified_date' => date('Y-m-d H:i:s'),
            ),
            array('id' => $id, 'is_deleted' => 0)
        );

        return $this->response->setJSON(array('success' => (bool) $updated));
    }

    public function remove_image_get() {
        return $this->remove_image_post();
    }

    public function status_update_post() {
        if (!empty($this->announcement['change_status']) && $this->announcement['change_status'] == 1) { 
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

            if ($status === 1) {
                $announcement = \Config\Database::connect()->table('announcement_management')
                    ->select('id, title')->where('id', (int) $id)->where('is_deleted', 0)
                    ->get()->getRowArray();
                if ($announcement) (new MemberNotification())->broadcast('announcement_published',
                    'New announcement', 'New announcement: '.$announcement['title'], (int) $id);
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
      @Description: Function for Bulk action to delete announcement
      @Author: Amee Savaliya
      @Date: 25-11-2019
     */
    public function ajax_delete_all_post() {
        if (empty($this->announcement['delete_module']) || $this->announcement['delete_module'] != 1) { 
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
        if (!empty($id) && !empty($this->announcement['delete_module']) && $this->announcement['delete_module'] == 1) {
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
                'message' => 'Announcement deleted successfully.'
            ));
        }
        redirect($this->user_type . '/' . $this->viewname);
    }

    public function delete_record_post() {
        return $this->delete_record_get();
    }

    public function ajax_status_all_post() {
        if (!empty($this->announcement['change_status']) && $this->announcement['change_status'] == 1) { 
            $array_data = $this->input->post('myarray');
            $cdata['status'] = $this->input->post('status');

            for ($i = 0; $i < count($array_data); $i++) {
                if (!empty($array_data[$i])) {
                    $this->Common_function_model->update($this->table_name, $cdata, array('id' => $array_data[$i], 'is_deleted' => 0));
                }
            }
            $searchsort_session = $this->session->userdata('announcement_sortsearchpage_data');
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

    private function announcementScreenFields($existing = array())
    {
        $categories = array('general', 'chapter_updates', 'compliance', 'events', 'directives', 'other');
        $category = $this->input->post('feed_category');
        if ($category === null) $category = $existing['feed_category'] ?? 'general';
        if (!in_array($category, $categories, true)) $this->announcementScreenError('Choose a valid announcement category.');
        if (mb_strlen(trim((string) $this->input->post('title'))) > 150
            || strlen((string) $this->input->post('description')) > 60000) {
            $this->announcementScreenError('The title or description is too long.');
        }
        $fields = array('feed_category' => $category);
        foreach (array('is_pinned', 'is_archived') as $name) {
            $value = $this->input->post($name);
            $fields[$name] = $value === null ? (int) ($existing[$name] ?? 0) : ((string) $value === '1' ? 1 : 0);
        }
        foreach (array('publisher_label', 'location_label', 'audience_label') as $name) {
            $value = $this->input->post($name);
            if ($value === null) $value = $existing[$name] ?? '';
            $value = trim((string) $value);
            if (mb_strlen($value) > 150) $this->announcementScreenError('Publisher, location and audience must be at most 150 characters.');
            $fields[$name] = $value !== '' ? $value : null;
        }

        $file = $this->request->getFile('attachment');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (!$file->isValid() || $file->getSize() > 5 * 1024 * 1024 || $file->getSize() < 5) {
                $this->announcementScreenError('Please upload a PDF no larger than 5 MB.');
            }
            $name = basename(str_replace('\\', '/', $file->getClientName()));
            $name = preg_replace('/[\x00-\x1F\x7F]/', '', $name);
            $contents = file_get_contents($file->getTempName());
            if (strtolower(pathinfo($name, PATHINFO_EXTENSION)) !== 'pdf'
                || !in_array($file->getMimeType(), array('application/pdf', 'application/x-pdf'), true)
                || $contents === false || strncmp($contents, '%PDF-', 5) !== 0) {
                $this->announcementScreenError('The attachment must be a valid PDF.');
            }
            $fields['attachment_name'] = mb_substr($name, 0, 200);
            $fields['attachment_size'] = strlen($contents);
            $fields['attachment_data'] = $contents;
        } elseif ($this->input->post('remove_attachment') === '1') {
            $fields['attachment_name'] = null;
            $fields['attachment_size'] = null;
            $fields['attachment_data'] = null;
        }
        $hasPdf = array_key_exists('attachment_name', $fields)
            ? !empty($fields['attachment_name']) : !empty($existing['attachment_name']);
        if ($category === 'directives' && !$hasPdf) {
            $this->announcementScreenError('A directive needs a PDF attachment.');
        }
        return $fields;
    }

    private function announcementPhoto($returnTo)
    {
        $file = $this->request->getFile('image');
        if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return $this->input->post('remove_photo') === '1' ? array('image' => null) : array();
        }
        if (!$file->isValid() || $file->getSize() > 5 * 1024 * 1024) {
            $this->announcementScreenError('Choose a photo no larger than 5 MB.', $returnTo);
        }
        $size = @getimagesize($file->getTempName());
        if (!$size || !in_array($size[2], array(IMAGETYPE_JPEG, IMAGETYPE_PNG), true)
            || !in_array($file->guessExtension(), array('jpg', 'jpeg', 'png'), true)) {
            $this->announcementScreenError('Choose a valid JPG or PNG photo.', $returnTo);
        }
        if ($size[0] * $size[1] > 25000000) {
            $this->announcementScreenError('Choose a photo up to 25 megapixels.', $returnTo);
        }

        $this->load->model('Imageupload_model');
        $thumb = array('imagepath' => $this->config->item('announcement_pic_thumb_path'), 'width' => 100, 'Height' => 100);
        try {
            $name = $this->Imageupload_model->uploadBigImage('image', $this->config->item('announcement_pic_big_path'),
                'thumb', '', array($thumb), true);
        } catch (\Throwable $error) {
            log_message('error', 'Announcement photo upload failed: '.$error->getMessage());
            $this->announcementScreenError('The photo could not be saved. Try again.', $returnTo);
        }
        if (!$name) $this->announcementScreenError('The photo could not be saved. Try again.', $returnTo);
        return array('image' => $name);
    }

    private function announcementScreenError($message, $returnTo = 'admin/announcement_management')
    {
        $this->session->set_flashdata('response', array(
            'status' => $this->lang->line('message_type_failed'), 'message' => $message
        ));
        redirect($returnTo);
    }

    public function get_user_get(){
      $term = $this->input->get("data");
      $term = $term["q"];
      $condition = "(first_name like '%".$term."%' OR last_name like '%".$term."%' OR mobile_primary like '%".$term."%' OR concat_ws(' ',first_name,last_name,'(',mobile_primary,')') like '%".$term."%') and role_type != 8 and role_type != 1 and status = 1  and is_deleted = 0";
      $user_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as text"),"","","",$condition);

      echo json_encode(array('q' => $term, 'results' => $user_list));
    }

}

?>
