<?php
namespace App\Controllers\Admin\chapter_management;
use App\Controllers\AdminBaseController;

/*
  @Description: User controller
  @Author: Samkit Kanadia
  @Input:
  @Output:
  @Date: 4-7-2018
 */

class Chapter_management_control extends AdminBaseController {

    function __construct() {
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        $this->message_session = $this->session->flashdata('message_session');
        check_admin_login();
        $this->viewname   = $this->router->uri->segments[2];
        $this->user_type  = 'admin';
        $this->table_name = 'chapter_management';
        $this->page_title = $this->lang->line('Chapter_long');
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

     public function common_index()
     {

        $searchtext = '';
        $perpage = '';
        $searchtext = $this->input->post('searchtext');
        $sortfield = $this->input->post('sortfield');
        $sortby = $this->input->post('sortby');
        $perpage = $this->input->post('perpage');
        $allflag = $this->input->post('allflag');

        if (!empty($allflag) && ($allflag == 'all' || $allflag == 'changesorting' || $allflag == 'changesearch')) {
            $this->session->unset_userdata('chapter_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $searchsort_session = $this->session->userdata('chapter_sortsearchpage_data');
        $config = config_pagination();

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
          'chap.id',
		      'chap.name',
          'chap.description',
		      'sm.state_name',
          'cm.city_name',
		      'chap.status',
          'concat_ws(" ",lmp.first_name,lmp.last_name) as president',
          'concat_ws(" ",lmvp.first_name,lmvp.last_name) as vice_president',
          'lmp.mobile_primary as president_number',
          'lmvp.mobile_primary as vice_president_number',
          'count(distinct uc1.chapter_id) as is_chapter_assign'
          //"group_concat(concat(lm.first_name,' ',lm.last_name,'(',lm.mobile_primary,')','~',ucfm.role_type)) as user_role",
        );

    		$join_tables = array(
              "state_master as sm"  =>  "sm.id = chap.state_id",
              "city_management as cm" =>  "cm.id = chap.city_id",
              "user_chapter_forum_transaction as ucft" =>  "ucft.chapter_id = chap.id and ucft.role_type = 3",
              "login_master as lmp" => "lmp.id = ucft.user_id",
              "user_chapter_forum_transaction as ucftvp" =>  "ucftvp.chapter_id = chap.id and ucftvp.role_type = 4",
              "user_chapter_forum_transaction as uc1" =>  "uc1.chapter_id = chap.id and (uc1.role_type in (3,4) or uc1.forum_id > 0)",
              "login_master as lmvp" => "lmvp.id = ucftvp.user_id",
        );

		     $where = "";
         if (!empty($searchtext)) {
            $searchkeyword = mysqli_real_escape_string($this->db->conn_id, (trim(stripslashes($searchtext))));
            $where = '((chap.name LIKE "%' . $searchkeyword . '%") OR
            (concat_ws(" ",lmvp.first_name,lmvp.last_name) LIKE "%' . $searchkeyword . '%") OR
            (concat_ws(" ",lmp.first_name,lmp.last_name) LIKE "%' . $searchkeyword . '%") OR
            (chap.description LIKE "%' . $searchkeyword . '%") OR
            (sm.state_name LIKE "%' . $searchkeyword . '%") OR
            (cm.city_name LIKE "%' . $searchkeyword . '%"))';
		     }
            $sq_data_all = array(
                "table" => $this->table_name.' as chap',
        				"fields" => $fields,
        				"join_tables" =>  $join_tables,
        				"join_type" =>  "left",
                "num" => $config['per_page'],
                "offset" => $uri_segment,
                "orderby" => $sortfield,
                "sort" => $sortby,
                "group_by"  =>  "chap.id",
                "wherestring" => $where
            );

            $data['datalist'] = $this->Common_function_model->getmultiple_tables($sq_data_all);

            //lq();
           // prd($data['datalist']);
            $sq_data_all['offset'] = '';
            $sq_data_all['num'] = '';
            $sq_data_all['totalrow'] = '1';
            $config['total_rows'] = $this->Common_function_model->getmultiple_tables($sq_data_all);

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
        $data["title"] = "Chapter Management";
        $data["add_link"] = $this->config->item("admin_base_url")."chapter_management/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        $chapter_sortsearchpage_data = array(
            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']);
        $this->session->set_userdata('chapter_sortsearchpage_data', $chapter_sortsearchpage_data);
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
      if($this->chapters['add_module'] == 1){
        $data["title"] = "Add Chapter";
	      $data["viewname"] = $this->viewname;

	      $q_data_all = array(
          "table" => "state_master",
        );
        $data['statelist'] = $this->Common_function_model->getmultiple_tables($q_data_all);
        $sortfield = 'id';
        $sortby = 'desc';
        $where = 'role_type != 8 and role_type != 1 and role_type != 2';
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
      if($this->chapters['add_module'] == 1){
        $this->load->library('form_validation');

        $chapter_id = $this->input->post("id");
        $president_id = $this->input->post("president_id");
        $vice_president_id = $this->input->post("vice_president_id");

        if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') === 'submitForm') {

            $this->form_validation->set_rules('name', 'Chapter name', 'trim|required|alpha_spaces');
            $this->form_validation->set_rules('state', 'State', 'required');
            $this->form_validation->set_rules('city', 'City', 'required');
            $this->form_validation->set_rules('description', 'Description', 'trim');
            $this->form_validation->set_message('alpha_spaces', 'Chapter name can contain only letters and spaces.');
            if ($this->form_validation->run() == FALSE) {
				    $q_data_all = array(
							"table" => "state_master",
						);
					  $data['statelist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

				    $q_data_all = array(
							"table" => "city_management",
						);
					  $data['citylist'] = $this->Common_function_model->getmultiple_tables($q_data_all);
            $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
				    $data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
                $this->load->view($this->user_type.'/include/template', $data);
            }
            else
			      {
                $data = array(
                    "name" => $this->input->post('name'),
                    "description" => $this->input->post('description'),
				            "state_id" => $this->input->post('state'),
				            "city_id" => $this->input->post('city'),
				            "created_by" => $this->admin_session['id'],
                    "created_at" => date('Y-m-d H:i:s'),
                    "status" => 1,
                );

                $chapter_id = $this->Common_function_model->insert($this->table_name, $data);
                if(!empty($president_id) || !empty($vice_president_id)){
                  $this->update_president_vice($chapter_id,$president_id,$vice_president_id);
                }

                if (!empty($chapter_id)) {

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
            "table" => 'chapter_management',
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
                $this->form_validation->set_message('check_name', 'The %s is already taken');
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
      if($this->chapters['edit_module'] == 1){
        $id = $this->uri->segment(4);
        /*$data['smenu_title'] = $this->lang->line('user_left_menu15');
        $data['submodule'] = $this->lang->line('user_left_ssclient');*/

        $match = array('chap.id' => $id);

        $fields = array(
          'chap.id',
          'chap.name',
          'chap.description',
          'sm.id as state_id',
          'sm.state_name',
          'cm.city_name',
          'chap.status',
          'concat_ws(" ",lmp.first_name,lmp.last_name) as president',
          'concat_ws(" ",lmvp.first_name,lmvp.last_name) as vice_president',
          'case when ucft.role_type = 3 then ucft.user_id end as president_id',
          'case when ucftvp.role_type = 4 then ucftvp.user_id end as vice_president_id',
        );

        $join_tables = array(
            "state_master as sm"  =>  "sm.id = chap.state_id",
            "city_management as cm" =>  "cm.id = chap.city_id",
            "user_chapter_forum_transaction as ucft" =>  "ucft.chapter_id = chap.id and ucft.role_type = 3",
            "login_master as lmp" => "lmp.id = ucft.user_id",
            "user_chapter_forum_transaction as ucftvp" =>  "ucftvp.chapter_id = chap.id and ucftvp.role_type = 4",
            "login_master as lmvp" => "lmvp.id = ucftvp.user_id",
            );

        $sq_data_all = array
        (
            "table" => $this->table_name.' as chap',
            "fields"  =>  $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "condition" => $match
        );

        $result = $this->Common_function_model->getmultiple_tables($sq_data_all);
         //echo $this->db->last_query(); exit;

       //prd($result);

		  $q_data_all = array(
			"table" => "state_master",
			);
  		$data['statelist'] = $this->Common_function_model->getmultiple_tables($q_data_all);
      $state_id = !empty($result[0]['state_id'])?$result[0]['state_id']:'';

		// $q_data_all = array(
		// 	"table" => "city_management",
		// 	);
		// $data['citylist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

        $sortfield = 'id';
        $sortby = 'desc';
        $where = 'role_type != 8 and role_type != 1 and role_type != 2';
        $fields = array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as name");
        $q_data_all = array(
          "table" => "login_master",
          "fields"  =>  $fields,
          "wherestring" => $where,
          "sort" => $sortby,
          "orderby" => $sortfield,
        );
        $data['user_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);
        //pr($data['user_list']);

        $data["president"] = array();
        if(!empty($result[0]['president_id'])){

            $fields = array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as name");
            $condition = "status = 1 and role_type != 8 and id = ".$result[0]['president_id'];
            
            $data["president"] = $this->common_function_model->getmultiple_tables_records("login_master",$fields,"","","",$condition,"","","","id","desc");
        }

        $data["vice_president"] = array();
        if(!empty($result[0]['vice_president_id'])){

            $fields = array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as name");
            $condition = "status = 1 and role_type != 8 and id = ".$result[0]['vice_president_id'];
            
            $data["vice_president"] = $this->common_function_model->getmultiple_tables_records("login_master",$fields,"","","",$condition,"","","","id","desc");
        }       

        if(!empty($state_id)){
          $condition = "state_id = ".$state_id;
          $data['citylist'] = $this->common_function_model->getmultiple_tables_records("city_management",array("id","city_name"),"","","",$condition,"","","","city_name","asc");
        }
        // prd($result);
        $data['editRecord'] = $result;
        $data['title'] = "Edit Chapter";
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

    public function update_data_post()
    {
      if($this->chapters['edit_module'] == 1){
       // prd($_POST);
        $this->load->library('form_validation');

        $chapter_id = $this->input->post("id");
        $president_id = $this->input->post("president_id");
        $vice_president_id = $this->input->post("vice_president_id");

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

            $this->form_validation->set_rules('name', 'Chapter name', 'trim|required|alpha_spaces|callback_check_name['.$this->input->post('id').']');
            $this->form_validation->set_rules('description', 'Description', 'trim');
            $this->form_validation->set_message('alpha_spaces', 'Chapter name can contain only letters and spaces.');
            $this->form_validation->set_message('check_name', 'Name already exists');

                if ($this->form_validation->run() == FALSE) {
                    $data['editRecord'] = $result;

    					$q_data_all = array
    							(
    							"table" => "state_management",
    						);

    					$q_data_all = array
    							(
    							"table" => "city_management",
    						);
    					$data['citylist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

              $q_data_all = array
                  (
                  "table" => "login_master",
                );
              $data['userlist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

              $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
    					$data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
                    $this->load->view($this->user_type . '/include/template', $data);
                } else {

                    $cdata['name'] = $this->input->post('name');
                    $cdata['description'] = $this->input->post('description');
					          $cdata['state_id'] = $this->input->post('state');
					          $cdata['city_id'] = $this->input->post('city');
                    $cdata['modified_at'] = date('Y-m-d H:i:s');
					          $cdata['modified_by'] = $this->admin_session['id'];

                    $this->Common_function_model->update($this->table_name, $cdata, array('id' => $cdata['id']));

                    /*echo $this->db->last_query()."<br/>";
                    echo $chapter_id."<br/>";
                    echo $president_id."<br/>";
                    echo $vice_president_id."<br/>";
                    exit;  */
                    $this->update_president_vice($chapter_id,$president_id,$vice_president_id);

                    $response = array(
                        "status" => $this->lang->line('message_type_success'),
                        "message" => $this->lang->line('common_edit_success_msg')
                    );
                    $searchsort_session = $this->session->userdata('chapter_sortsearchpage_data');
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
      if(empty($this->chapters['change_status']) || $this->chapters['change_status'] != 1){
        return $this->response
          ->setStatusCode(403)
          ->setJSON(array('success' => false, 'message' => 'Permission denied.'));
      }

      $id = (int) $this->uri->segment(4);
      $status = (int) $this->input->post('status');

      if($id <= 0 || !in_array($status, array(0, 1), true)){
        return $this->response
          ->setStatusCode(400)
          ->setJSON(array('success' => false, 'message' => 'Invalid chapter status.'));
      }

      $updated = $this->Common_function_model->update(
        $this->table_name,
        array('status' => $status),
        array('id' => $id)
      );

      if(!$updated){
        return $this->response
          ->setStatusCode(500)
          ->setJSON(array('success' => false, 'message' => 'Chapter status could not be updated.'));
      }

      return $this->response->setJSON(array(
        'success' => true,
        'status' => $status,
        'message' => $status === 1 ? 'Chapter activated successfully.' : 'Chapter inactivated successfully.'
      ));
    }

     /*
      @Description: Function for Bulk action to delete user
      @Author: Samkit Kanadia
      @Date: 4-7-2018
     */
    public function ajax_delete_all_post() {
      if(empty($this->chapters['delete_module']) || $this->chapters['delete_module'] != 1){
        return $this->response
          ->setStatusCode(403)
          ->setJSON(array('success' => false, 'message' => 'Permission denied.'));
      }

      $id = (int) $this->input->post('single_remove_id');
      if($id <= 0){
        return $this->response
          ->setStatusCode(400)
          ->setJSON(array('success' => false, 'message' => 'Invalid chapter record.'));
      }

      $assigned_users = $this->Common_function_model->getmultiple_tables_records(
        "user_chapter_forum_transaction",
        array("id"),
        "",
        "",
        "",
        "chapter_id = ".$id." and (role_type in (3,4) or forum_id > 0)"
      );

      if(!empty($assigned_users)){
        return $this->response
          ->setStatusCode(409)
          ->setJSON(array('success' => false, 'message' => 'Chapter is assigned to a user and cannot be deleted.'));
      }

      $this->Common_function_model->delete(
        "user_chapter_forum_transaction",
        array('chapter_id' => $id, 'role_type' => 7, 'forum_id' => 0)
      );
      $this->Common_function_model->delete(
        "user_chapter_forum_transaction",
        array('chapter_id' => $id, 'role_type' => 7, 'forum_id' => null)
      );

      $deleted = $this->Common_function_model->delete($this->table_name, array('id' => $id));
      if(!$deleted){
        return $this->response
          ->setStatusCode(500)
          ->setJSON(array('success' => false, 'message' => 'Chapter could not be deleted.'));
      }

      return $this->response->setJSON(array(
        'success' => true,
        'deleted_id' => $id,
        'message' => 'Chapter deleted successfully.'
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
    public function ajax_status_all() {
      if($this->chapters['change_status'] == 1){
        $array_data = $this->input->post('myarray');
        $cdata['status'] = $this->input->post('status');

        for ($i = 0; $i < count($array_data); $i++) {

            if(!empty($array_data[$i]))
                $this->Common_function_model->update($this->table_name,$cdata, array('id' => $array_data[$i]));
        }
        $searchsort_session = $this->session->userdata('chapter_sortsearchpage_data');
        echo $pagingid = !empty($searchsort_session['uri_segment']) ? $searchsort_session['uri_segment'] : 0;
      }
    }

    private function update_president_vice($chapter_id,$president_id,$vice_president_id){

        $chapter_id = (int) $chapter_id;
        $president_id = (int) $president_id;
        $vice_president_id = (int) $vice_president_id;

        $condition = "chapter_id = ".$chapter_id." and role_type in (3,4)";
        $get_old_president = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("id,user_id"),"","","",$condition);

        if(!empty($get_old_president)){

            $update_data = array(
              "role_type" => 7,
              "chapter_id" => 0,
              "forum_id" => 0,
              "modified_at" => date("Y-m-d H:i:s"),
              "modified_by" => $this->admin_session['id']
            );
            $condition = "chapter_id = ".$chapter_id." and role_type in (3,4)";
            $this->Common_function_model->update("user_chapter_forum_transaction",$update_data,$condition);

            $get_old_president = array_column($get_old_president, "user_id");
            $condition = "id in (".implode(",", $get_old_president).")";
            $this->Common_function_model->update("login_master",array("role_type"=>7),$condition);
        }

        if($president_id > 0){
          $president_chapter = array(
            "role_type"  => 3,
            "chapter_id" => $chapter_id,
            "forum_id"   => 0,
            "user_id"    => $president_id,
          );

          $condition = "user_id = ".$president_id;
          $check = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("id"),"","","",$condition);

          if(!empty($check)){
            $president_chapter["modified_by"] = $this->admin_session['id'];
            $president_chapter["modified_at"] = date("Y-m-d H:i:s");
            $condition = "id = ".$check[0]["id"];
            $this->Common_function_model->update("user_chapter_forum_transaction",$president_chapter,$condition);
          }
          else{
            $president_chapter["created_by"] = $this->admin_session['id'];
            $president_chapter["created_at"] = date("Y-m-d H:i:s");
            $this->Common_function_model->insert("user_chapter_forum_transaction",$president_chapter);
          }

          $this->Common_function_model->update("login_master",array("role_type"=>3),"id = ".$president_id);
        }

        if($vice_president_id > 0){
          $vice_president_chapter = array(
            "role_type"  => 4,
            "chapter_id" => $chapter_id,
            "forum_id"   => 0,
            "user_id"    => $vice_president_id,
          );

          $condition = "user_id = ".$vice_president_id;
          $check = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("id"),"","","",$condition);

          if(!empty($check)){
            $vice_president_chapter["modified_by"] = $this->admin_session['id'];
            $vice_president_chapter["modified_at"] = date("Y-m-d H:i:s");
            $condition = "id = ".$check[0]["id"];
            $this->Common_function_model->update("user_chapter_forum_transaction",$vice_president_chapter,$condition);
          }
          else{
            $vice_president_chapter["created_by"] = $this->admin_session['id'];
            $vice_president_chapter["created_at"] = date("Y-m-d H:i:s");
            $this->Common_function_model->insert("user_chapter_forum_transaction",$vice_president_chapter);
          }

          $this->Common_function_model->update("login_master",array("role_type"=>4),"id = ".$vice_president_id);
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

      $html = '<option>Select City</option>';
      if(!empty($cities)){
        foreach($cities as $val){
            $html .= "<option value='".$val['id']."'>".ucwords($val['city_name'])."</option>";
        }
      }
      echo $html;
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

