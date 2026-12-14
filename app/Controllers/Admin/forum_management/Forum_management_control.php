<?php
namespace App\Controllers\Admin\forum_management;
use App\Controllers\AdminBaseController;

/*
  @Description: User controller
  @Author: Samkit Kanadia
  @Input:
  @Output:
  @Date: 4-7-2018
 */

class Forum_management_control extends AdminBaseController {

    function __construct() {
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        $this->message_session = $this->session->flashdata('message_session');
        check_admin_login();
        $this->viewname   = $this->router->uri->segments[2];
        $this->user_type  = 'admin';
        $this->table_name = 'forum_management';
        $this->page_title = $this->lang->line('forum_long');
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
            $this->session->unset_userdata('forum_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $config = config_pagination();
        $config['first_link'] = '';
        $config['last_link'] = '';
        $config['prev_link'] = false;
        $config['next_link'] = false;
        $searchsort_session = $this->session->userdata('forum_sortsearchpage_data');

        if (!empty($sortfield) && !empty($sortby)) {
            $data['sortfield'] = $sortfield;
            $data['sortby'] = $sortby;
        } else {
            if (!empty($searchsort_session['sortfield'])) {
                if (!empty($searchsort_session['sortby'])) 
                {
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
          'fm.id',
		      'cm.name as parent_name',
          'fm.name',
          'fm.description',
		      'fm.status',
          'concat_ws(" ",lml.first_name,lml.last_name) as forum_leader',
          'concat_ws(" ",lmdl.first_name,lmdl.last_name) as deputy_forum_leader',
          'lml.mobile_primary as forum_leader_number',
          'lmdl.mobile_primary as deputy_forum_leader_number',
          'count(distinct uc1.forum_id) as is_forum_assign'
          // "group_concat(concat(lm.first_name,' ',lm.last_name,'(',lm.mobile_primary,')','~',ucfm.role_type)) as user_role",
        );

        $join_tables = array(
		  "chapter_management as cm" => "cm.id = fm.chapter_id",
          "user_chapter_forum_transaction as ucftl" =>  "ucftl.forum_id = fm.id and ucftl.role_type = 5",
          "login_master as lml" => "lml.id = ucftl.user_id",
          "user_chapter_forum_transaction as ucftdl" =>  "ucftdl.forum_id = fm.id and ucftdl.role_type = 6",
          "login_master as lmdl" => "lmdl.id = ucftdl.user_id",
          "user_chapter_forum_transaction as uc1" =>  "uc1.forum_id = fm.id",
        );
        $where = "fm.is_deleted = 0";
        if (!empty($searchtext)) {
            $searchkeyword = mysqli_real_escape_string($this->db->conn_id, (trim(stripslashes($searchtext))));
            $where .= ' AND ((fm.name LIKE "%' . $searchkeyword . '%") OR
            (fm.description LIKE "%' . $searchkeyword . '%") OR 
            (concat_ws(" ",lml.first_name,lml.last_name) LIKE "%' . $searchkeyword . '%") OR 
            (concat_ws(" ",lmdl.first_name,lmdl.last_name) LIKE "%' . $searchkeyword . '%") OR 
            (cm.name LIKE "%' . $searchkeyword . '%")) ';
        }

        $q_data_all = array(
            "table" => $this->table_name.' as fm',
            "fields" => $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "num" => $config['per_page'],
            "offset" => $uri_segment,
            "orderby" => $sortfield,
            "group_by"  =>  "fm.id",
            "sort" => $sortby,
            "wherestring" => $where,
        );
        $data['datalist'] = $this->Common_function_model->getmultiple_tables($q_data_all);
        // lq();
         //prd($data['datalist']); exit;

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
        $data["title"] = "Circle Management";
        $data["add_link"] = $this->config->item("admin_base_url")."forum_management/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        $forum_sortsearchpage_data = array(
            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']);
        $this->session->set_userdata('forum_sortsearchpage_data', $forum_sortsearchpage_data);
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
      if($this->forums['add_module'] == 1){
         $data["title"] = "Add Circle";
  	     $data["viewname"] = $this->viewname;
         $sortfield = 'id';
         $sortby = 'desc';
         $q_data_all = array(
           "table" => "chapter_management",
           "sort" => $sortby,
           "orderby" => $sortfield,
         );
        $data['chapter_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);
          $where = 'role_type != 8 and role_type != 1 and status = 1 and is_deleted = 0';
          $fields = array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as name");
          $q_data_all = array(
            "table" => "login_master",
            "fields"  =>  $fields,
            "wherestring" => $where,
            "sort" => $sortby,
            "orderby" => $sortfield,
          );
          $data['user_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);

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
      if($this->forums['add_module'] == 1){
          $this->load->library('form_validation');
          $chapter_id = $this->input->post("chapter_id");
          $forum_leader_id = $this->input->post("forum_leader_id");
          $deputy_forum_leader_id = $this->input->post("deputy_forum_leader_id");

        if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') === 'submitForm') {

            $this->form_validation->set_rules('name', 'Circle Name', 'trim|required|alpha_numeric_spaces|callback_check_name[""]');
            $this->form_validation->set_rules('forum_leader_id', 'Circle Leader Name', 'required');
            $this->form_validation->set_rules('deputy_forum_leader_id', 'Deputy Circle Leader Name', 'required');
            $this->form_validation->set_rules('description', 'Description', 'trim');
			      $this->form_validation->set_message('check_name', 'Name already exists');
            $this->form_validation->set_message('alpha_numeric_spaces', 'Circle name can contain only letters, numbers and spaces.');

            if ($this->form_validation->run() == FALSE) {

        				$q_data_all = array(
        						"table" => "forum_management",
        				);
        				$data['chapter_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);

                $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
        				$data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
                $this->load->view($this->user_type.'/include/template', $data);
            }
            else
			      {
                $data = array(
                    "name" => $this->input->post('name'),
                    "description" => $this->input->post('description'),
                    "chapter_id" => $this->input->post('chapter_id'),
			              "created_by" => $this->admin_session['id'],
        	          "created_at" => date('Y-m-d H:i:s'),
                    "status" => 1,
                );

                $inserted_data = $this->Common_function_model->insert($this->table_name, $data);

                $forum_id = $inserted_data;
                if(!empty($forum_leader_id) || !empty($deputy_forum_leader_id))
                {
				        $this->update_leader_deputy($forum_id,$chapter_id,$forum_leader_id,$deputy_forum_leader_id);
                }
                if (!empty($forum_id)) {

                    $response = array(
                        "status" => $this->lang->line('message_type_success'),
                        "message" => $this->lang->line('common_add_success_msg')
                    );
                    $this->session->set_flashdata('response', $response);
                    redirect($this->user_type.'/'.$this->viewname);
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
                $where_str = ' is_deleted = 0 AND id != ' . $user_id . ' AND name = "' . $name . '"';
            } else if (!empty($name)) {
                $where_str = ' is_deleted = 0 AND name = "' . $name . '"';
            }
           $field = array('id', 'name', 'status');
           $sq_data_all = array(
              "table" => 'forum_management',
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
      if($this->forums['edit_module'] == 1){
        $id = $this->uri->segment(4);
        /*$data['smenu_title'] = $this->lang->line('user_left_menu15');
        $data['submodule'] = $this->lang->line('user_left_ssclient');*/

        $match = array(
            'fm.id' => $id,
            'fm.is_deleted' => 0,
        );

        $fields = array(
          'fm.id',
          'fm.name',
          'fm.chapter_id',
          'fm.description',
          'fm.status',
          'concat_ws(" ",lml.first_name,lml.last_name) as forum_leader',
          'concat_ws(" ",lmdl.first_name,lmdl.last_name) as deputy_forum_leader',
          'case when ucftl.role_type = 5 then ucftl.user_id end as forum_leader_id',
          'case when ucftdl.role_type = 6 then ucftdl.user_id end as deputy_forum_leader_id',
        );
        $join_tables = array(
            "user_chapter_forum_transaction as ucftl" =>  "ucftl.forum_id = fm.id and ucftl.role_type = 5",
            "login_master as lml" => "lml.id = ucftl.user_id",
            "user_chapter_forum_transaction as ucftdl" =>  "ucftdl.forum_id = fm.id and ucftdl.role_type = 6",
            "login_master as lmdl" => "lmdl.id = ucftdl.user_id",
            );
        $sq_data_all = array(
            "table" => $this->table_name.' as fm',
            "fields"  =>  $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "condition" => $match
        );

        $result = $this->Common_function_model->getmultiple_tables($sq_data_all);
        //pr($result);
        if(empty($result))
        {
            redirect($this->user_type.'/' . $this->viewname);
        }
        $sortfield = 'id';
        $sortby = 'desc';
		    $q_data_all = array(
						"table" => "chapter_management",
            "sort" => $sortby,
            "orderby" => $sortfield,
				);
		    $data['chapter_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);
        $where = 'role_type != 8 and role_type != 1 and status = 1 and is_deleted = 0';
        $fields = array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as name");
        $q_data_all = array(
          "table" => "login_master",
          "fields"  =>  $fields,
          "wherestring" => $where,
          "sort" => $sortby,
          "orderby" => $sortfield,
        );
        $data['user_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);

        $data["forum_leader"] = array();
        if(!empty($result[0]['forum_leader_id'])){

            $fields = array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as name");
            $condition = "status = 1 and role_type != 8 and id = ".$result[0]['forum_leader_id'];
            
            $data["forum_leader"] = $this->common_function_model->getmultiple_tables_records("login_master",$fields,"","","",$condition,"","","","id","desc");
        }
        $data["deputy_forum_leader"] = array();
        if(!empty($result[0]['deputy_forum_leader_id'])){

            $fields = array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as name");
            $condition = "status = 1 and role_type != 8 and id = ".$result[0]['deputy_forum_leader_id'];
            
            $data["deputy_forum_leader"] = $this->common_function_model->getmultiple_tables_records("login_master",$fields,"","","",$condition,"","","","id","desc");
        }

         $data['editRecord'] = $result;
         // prd($data);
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
      if($this->forums['edit_module'] == 1){
        $this->load->library('form_validation');
        $forum_id = $this->input->post("id");
        $chapter_id = $this->input->post("chapter_id");
        $forum_leader_id = $this->input->post("forum_leader_id");
        $deputy_forum_leader_id = $this->input->post("deputy_forum_leader_id");

        $cdata['id'] = $this->input->post('id');
        $match = array(
            'id' => $cdata['id'],
            'is_deleted' => 0,
        );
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

            $this->form_validation->set_rules('name', 'Circle Name', 'trim|required|alpha_numeric_spaces|callback_check_name['.$this->input->post('id').']');
            $this->form_validation->set_rules('forum_leader_id', 'Circle Leader Name', 'required');
            $this->form_validation->set_rules('deputy_forum_leader_id', 'Deputy Circle Leader Name', 'required');
            $this->form_validation->set_rules('description', 'Description', 'trim');
            $this->form_validation->set_message('check_name', 'Name already exists');
            $this->form_validation->set_message('alpha_numeric_spaces', 'Circle name can contain only letters, numbers and spaces.');

                if ($this->form_validation->run() == FALSE) {
                    $data['editRecord'] = $result;

					$q_data_all = array(
						);
				$data['chapter_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);

                    $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
					$data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
                    $this->load->view($this->user_type . '/include/template', $data);
                } else {

                    $cdata['name'] = $this->input->post('name');
                    $cdata['description'] = $this->input->post('description');
                    $cdata['chapter_id'] = $this->input->post('chapter_id');
                    $cdata['modified_at'] = date('Y-m-d H:i:s');
					          $cdata['modified_by'] = $this->admin_session['id'];

                    $this->Common_function_model->update(
                      $this->table_name,
                      $cdata,
                      array('id' => $cdata['id'], 'is_deleted' => 0)
                    );
                     if(!empty($forum_leader_id) || !empty($deputy_forum_leader_id))
                    {
                    $this->update_leader_deputy($forum_id,$chapter_id,$forum_leader_id,$deputy_forum_leader_id);
                    }
                    // $condition = "chapter_forum_id = ".$forum_id." and role_type = 5";
                    // $get_old_leader = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("user_id"),"","","",$condition);

                    // if(!empty($get_old_leader)){
                    //     $this->Common_function_model->update("user_chapter_forum_transaction",array("role_type"=>7),"user_id = ".$get_old_leader[0]["user_id"]);
                    //     $this->Common_function_model->update("login_master",array("role_type"=>7),"id = ".$get_old_leader[0]["user_id"]);
                    // }

                    // $condition = "user_id = ".$forum_leader_id;
                    // $check = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("id"),"","","",$condition);

                    /*echo $this->db->last_query()."<br/>";
                    echo $forum_id."<br/>";
                    echo $forum_leader_id."<br/>";
                    echo $deputy_forum_leader_id."<br/>";
                    exit;*/

                    $response = array(
                        "status" => $this->lang->line('message_type_success'),
                        "message" => $this->lang->line('common_edit_success_msg')
                    );
                    $searchsort_session = $this->session->userdata('forum_sortsearchpage_data');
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
    /*
      @Description: Function for Active and Inactive By Admin
      @Author: Samkit Kanadia
      @Date: 4-7-2018
     */

    function status_update_post() {
      if(empty($this->forums['change_status']) || $this->forums['change_status'] != 1){
        return $this->response
          ->setStatusCode(403)
          ->setJSON(array('success' => false, 'message' => 'Permission denied.'));
      }

      $id = (int) $this->uri->segment(4);
      $status_input = $this->input->post('status');

      if($id <= 0 || !is_scalar($status_input) || !in_array((string) $status_input, array('0', '1'), true)){
        return $this->response
          ->setStatusCode(400)
          ->setJSON(array('success' => false, 'message' => 'Invalid status request.'));
      }

      $status = (int) $status_input;
      $updated = $this->Common_function_model->update(
        $this->table_name,
        array(
          'status' => $status,
          'modified_by' => $this->admin_session['id'],
          'modified_at' => date('Y-m-d H:i:s')
        ),
        array('id' => $id, 'is_deleted' => 0)
      );

      if(!$updated){
        return $this->response
          ->setStatusCode(500)
          ->setJSON(array('success' => false, 'message' => 'Status could not be updated.'));
      }

      return $this->response->setJSON(array(
        'success' => true,
        'status' => $status
      ));
    }

     /*
      @Description: Function for Bulk action to delete user
      @Author: Samkit Kanadia
      @Date: 4-7-2018
     */
    public function ajax_delete_all_post() {
      if(empty($this->forums['delete_module']) || $this->forums['delete_module'] != 1){
        return $this->response
          ->setStatusCode(403)
          ->setJSON(array('success' => false, 'message' => 'Permission denied.'));
      }

      $id = (int) $this->input->post('single_remove_id');
      if($id <= 0){
        return $this->response
          ->setStatusCode(400)
          ->setJSON(array('success' => false, 'message' => 'Invalid circle record.'));
      }

      $delete_data = array(
        'is_deleted' => 1,
        'status' => 0,
        'deleted_by' => $this->admin_session['id'],
        'deleted_at' => date('Y-m-d H:i:s'),
        'modified_by' => $this->admin_session['id'],
        'modified_at' => date('Y-m-d H:i:s')
      );

      $deleted = $this->Common_function_model->update(
        $this->table_name,
        $delete_data,
        array('id' => $id, 'is_deleted' => 0)
      );

      if(!$deleted){
        return $this->response
          ->setStatusCode(500)
          ->setJSON(array('success' => false, 'message' => 'Circle could not be deleted.'));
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
      if($this->forums['change_staus'] == 1){
        $array_data = $this->input->post('myarray');
        $cdata['status'] = $this->input->post('status');

        for ($i = 0; $i < count($array_data); $i++) {

            if(!empty($array_data[$i]))
                $this->Common_function_model->update(
                  $this->table_name,
                  $cdata,
                  array('id' => $array_data[$i], 'is_deleted' => 0)
                );
        }
        $searchsort_session = $this->session->userdata('forum_sortsearchpage_data');
        echo $pagingid = !empty($searchsort_session['uri_segment']) ? $searchsort_session['uri_segment'] : 0;
      }
    }

    public function update_leader_deputy($forum_id,$chapter_id,$forum_leader_id,$deputy_forum_leader_id){

        $condition = "forum_id = ".$forum_id." and chapter_id =".$chapter_id." and role_type in (5,6)";
        $get_old_president = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("id,user_id"),"","","",$condition);

        if(!empty($get_old_president)){
            //echo "123";
            //prd($get_old_president);
            $update_data = array("role_type"=>7,"modified_at"=>date("Y-m-d H:i:s"),"modified_by"=>$this->admin_session['id']);
            $condition = "forum_id = ".$forum_id." and chapter_id =".$chapter_id." and role_type in (5,6)";
            $this->Common_function_model->update("user_chapter_forum_transaction",$update_data,$condition);

            $get_old_president = array_column($get_old_president, "user_id");

           // pr(implode(",", $get_old_president));
            $condition = "id in (".implode(",", $get_old_president).")";
            $this->Common_function_model->update("login_master",array("role_type"=>7),$condition);
            //lq();
            //echo "45"; exit;
        }

          $forum_leader_data = array(
            "role_type"         =>  5,
            "chapter_id"        =>  $chapter_id,
            "forum_id"          =>  $forum_id,
            "user_id"           =>  $forum_leader_id,
          );
           $condition = "user_id = ".$forum_leader_id;
            $check = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("id"),"","","",$condition);

          if(!empty($check))
          {
              $forum_leader_data["modified_by"] = $this->admin_session['id'];
              $forum_leader_data["modified_at"] = date("Y-m-d H:i:s");
              $condition = "id = ".$check[0]["id"];
              $this->Common_function_model->update("user_chapter_forum_transaction",$forum_leader_data,$condition);
              $this->Common_function_model->update("login_master",array("role_type"=>5),"id = ".$forum_leader_id);
          }
          else
          {
              $forum_leader_data["created_by"] = $this->admin_session['id'];
              $forum_leader_data["created_at"] = date("Y-m-d H:i:s");
              $this->Common_function_model->insert("user_chapter_forum_transaction",$forum_leader_data);
              $this->Common_function_model->update("login_master",array("role_type"=>5),"id = ".$forum_leader_id);
          }

          $condition = "user_id = ".$deputy_forum_leader_id;
          $check = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("id"),"","","",$condition);

          $forum_leader_data = array(
            "role_type"         =>  6,
            "chapter_id"        =>  $chapter_id,
            "forum_id"          =>  $forum_id,
            "user_id"           =>  $deputy_forum_leader_id,
          );

          if(!empty($check))
          {
              $forum_leader_data["modified_by"] = $this->admin_session['id'];
              $forum_leader_data["modified_at"] = date("Y-m-d H:i:s");
              $condition = "id = ".$check[0]["id"];
              $this->Common_function_model->update("user_chapter_forum_transaction",$forum_leader_data,$condition);
               $this->Common_function_model->update("login_master",array("role_type"=>6),"id = ".$deputy_forum_leader_id);
          }
          else
          {
            $forum_leader_data["created_by"] = $this->admin_session['id'];
            $forum_leader_data["created_at"] = date("Y-m-d H:i:s");
            $this->Common_function_model->insert("user_chapter_forum_transaction",$forum_leader_data);
             $this->Common_function_model->update("login_master",array("role_type"=>6),"id = ".$deputy_forum_leader_id);
          }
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

