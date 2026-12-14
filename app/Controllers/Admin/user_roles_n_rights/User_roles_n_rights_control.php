<?php
namespace App\Controllers\Admin\user_roles_n_rights;
use App\Controllers\AdminBaseController;

/*
  @Description: User roles n rights
  @Author: Rahul Jhaveri
  @Input:
  @Output:
  @Date: 22-11-2019
 */

class User_roles_n_rights_control extends AdminBaseController {

    function __construct() {
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        $this->message_session = $this->session->flashdata('message_session');
        check_admin_login();
        $this->viewname   = $this->router->uri->segments[2];
        $this->user_type  = 'admin';
        $this->table_name = 'user_roles_n_rights';
        $this->page_title = $this->lang->line('user_roles_n_rights_long');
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
            $this->session->unset_userdata('user_roles_n_righs_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $config = config_pagination();
        $searchsort_session = $this->session->userdata('user_roles_n_righs_sortsearchpage_data');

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
        $fields = array('ur.id', 'ur.name as user_role');
        $where = 'ur.id != 1 and ur.id != 2 and ur.id != 8';
        if (!empty($searchtext)) {
            $searchkeyword = mysqli_real_escape_string($this->db->conn_id, (trim(stripslashes($searchtext))));
            $where = '(ur.name LIKE "%' . $searchkeyword . '%") ';
        }        
        $q_data_all = array(
            "table" => 'user_role as ur',
            "fields" => $fields,
            "num" => $config['per_page'],
            "offset" => $uri_segment,
            "orderby" => $sortfield,
            "sort" => "asc",
            "wherestring" => $where
        );
        $data['datalist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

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
        $data["title"] = "User Roles and Rights";
        $data["add_link"] = $this->config->item("admin_base_url")."user_roles_n_rights/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        $user_roles_n_righs_sortsearchpage_data = array(
            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']);
        $this->session->set_userdata('user_roles_n_righs_sortsearchpage_data', $user_roles_n_righs_sortsearchpage_data);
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
      @Author: Rahul Jhaveri
      @Input: -
      @Output: - Load Form for add User details
      @Date: 4-7-2018
     */

    public function add_record_get() {
    //echo "123"; exit;
        $data["title"] = "Add User Roles and Rights";
	    $data["viewname"] = $this->viewname;
        $condition = "id != 1 and id != 2 and id != 8";
        $data["user_role"] = $this->Common_function_model->getmultiple_tables_records("user_role",array("id","name"),"","","",$condition);
        $data["module_list"] = $this->Common_function_model->getmultiple_tables_records("module_name_management",array("id","name"),"","","");

        //prd($data["module_list"]);
        $data['main_content'] = "admin/" . $this->viewname . "/add";
        $data['footer_content'] = "admin/" . $this->viewname . "/add_js";
        $this->load->view('admin/include/template', $data);
		
	}

    /*
      @Description: Function for Insert New user
      @Author: Rahul Jhaveri
      @Input: - Details of new User which is inserted into DB
      @Output: - List of User with new inserted records
      @Date: 4-7-2018
     */

    public function insert_data_post() {
        
        if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') === 'submitForm') {

            $this->form_validation->set_rules('role_type', 'Role Type', 'trim');
            // $this->form_validation->set_rules('module_id', 'Module Name', 'trim');
			
            if ($this->form_validation->run() == FALSE) {
				
		        $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
				$data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
                $this->load->view($this->user_type.'/include/template', $data);
            }
            else
			{   
                $role_type = $this->input->post('role_type'); 
                $module_name = $this->input->post('module_id');            
                $list_module = $this->input->post('list_module');
                $view_module = $this->input->post('view_module');
                $edit_module = $this->input->post('edit_module');
                $add_module = $this->input->post('add_module');
                $delete_module = $this->input->post('delete_module');
                $change_status = $this->input->post('change_status');
                $data["module_list"] = $this->Common_function_model->getmultiple_tables_records("module_name_management",array("name"),"","","");
                
                $total = count($data["module_list"]); 
                // echo $data; 
                for($i=0; $i<$total; $i++)
                {
                    $data = array(
                        "role_type" => $role_type,
                        "module_name" => $module_name[$i],
                        "list_module" => !empty($list_module[$i])?$list_module[$i]:0,
                        "view_module" => !empty($view_module[$i])?$view_module[$i]:0,
                        "add_module" => !empty($add_module[$i])?$add_module[$i]:0,
                        "edit_module" => !empty($edit_module[$i])?$edit_module[$i]:0,
                        "delete_module" => !empty($delete_module[$i])?$delete_module[$i]:0,
                        "change_status" => !empty($change_status[$i])?$change_status[$i]:0,
    					"created_at" => date('Y-m-d H:i:s'),
                        "created_by" => $this->admin_session['id'],
                        "status" => 1,
                    );
    				
                    $inserted_data = $this->Common_function_model->insert($this->table_name, $data);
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
    }

    /*
      @Description: Get Details of Edit user
      @Author: Rahul Jhaveri
      @Input: - Id of User member whose details want to change
      @Output: - Details of user which id is selected for update
      @Date: 25-11-2016
     */

    public function edit_record_get() {
       // prd($_POST);
        $id = $this->uri->segment(4);
        $match = array('urnr.role_type' => $id);
        $join_tables = array(
              "user_role as ur"  =>  "urnr.role_type =ur.name", 
            );
    	$fields = array(
          'urnr.id', 
          'urnr.role_type',
          'urnr.module_name',
          'urnr.list_module',
          'urnr.view_module',
          'urnr.add_module',
          'urnr.edit_module',
          'urnr.delete_module',
          'urnr.change_status'
    	  );
        
        $sq_data_all = array(
            "table" => $this->table_name.' as urnr',
            "fields"  =>  $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "condition" => $match 
        );
            
        $result = $this->Common_function_model->getmultiple_tables($sq_data_all);
	    $condition = "id != 1 and id != 2 and id != 8";
        $data["user_role"] = $this->Common_function_model->getmultiple_tables_records("user_role",array("id","name"),"","","",$condition);
        $data["module_list"] = $this->Common_function_model->getmultiple_tables_records("module_name_management",array("id","name"),"","","");
		//prd($result);
        if(empty($result))
        {
            redirect($this->user_type.'/' . $this->viewname);
        }
		$condition = "id != 1 and id != 2 and id != 8";
        $data["user_role"] = $this->Common_function_model->getmultiple_tables_records("user_role",array("id","name"),"","","",$condition);
        $data['editRecord'] = $result;
        $data['title'] = "Edit User Roles and Rights";
        $data['main_content'] = $this->user_type .'/'. $this->viewname . "/add";
        $data['footer_content'] = $this->user_type .'/'. $this->viewname . "/add_js";
        $this->load->view($this->user_type.'/include/template', $data);
    }

    public function update_data_post() {
        //prd($_POST);
        $this->load->library('form_validation');
        $cdata['id'] = $this->input->post('id');
        $match = array('id' => $cdata['id']);
        $sq_data_all = array
        (
            "table" => $this->table_name,
            "condition" => $match
        );
        $result = $this->Common_function_model->getmultiple_tables($sq_data_all);    
        //prd($result);
        if (empty($result)) {
            $response = array(
                "status" => $this->lang->line('message_type_failed'),
                "message" => $this->lang->line('common_error_msg')
            );
            $this->session->set_flashdata('response', $response);
            redirect($this->user_type.'/' . $this->viewname);
        }

        if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') === 'submitForm') {

            $this->form_validation->set_rules('role_type', 'Role Type', 'trim|required');

                if ($this->form_validation->run() == FALSE) {
                    $data['editRecord'] = $result;
					
					 $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
					$data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
                    $this->load->view($this->user_type . '/include/template', $data);
                } else 
                {   
                    $role_type = $this->input->post('role_type'); 
                    $module_name = $this->input->post('module_id');            
                    $list_module = $this->input->post('list_module');
                    $view_module = $this->input->post('view_module');
                    $edit_module = $this->input->post('edit_module');
                    $add_module = $this->input->post('add_module');
                    $delete_module = $this->input->post('delete_module');
                    $change_status = $this->input->post('change_status');
                     $data["module_list"] = $this->Common_function_model->getmultiple_tables_records("module_name_management",array("name"),"","","");
                
                    $total = count($data["module_list"]); 
                     //echo $total; exit; 
                    for($i=0; $i<$total; $i++)
                    {
                    
                    $cdata['role_type'] = $role_type;
					$cdata['module_name'] =  $module_name[$i];
                    $cdata['list_module'] =   $list_module[$i];
                    $cdata['view_module'] =  $view_module[$i];
                    $cdata['add_module'] =  $add_module[$i];
                    $cdata['edit_module'] =  $edit_module[$i];
                    $cdata['delete_module'] = $delete_module[$i];
                    $cdata['change_status'] =  $change_status[$i];
				    $cdata['modified_at'] = date('Y-m-d H:i:s');
					$cdata['modified_by'] = $this->admin_session['id'];
					
                    $this->Common_function_model->update($this->table_name, $cdata, array('id' => $cdata['id']));
                    $cdata['id']++;
                    }
                    $response = array(
                        "status" => $this->lang->line('message_type_success'),
                        "message" => $this->lang->line('common_edit_success_msg')
                    );
                    $searchsort_session = $this->session->userdata('user_roles_n_righs_sortsearchpage_data');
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

        $searchsort_session = $this->session->userdata('user_roles_n_righs_sortsearchpage_data');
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
        $searchsort_session = $this->session->userdata('user_roles_n_righs_sortsearchpage_data');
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
        $searchsort_session = $this->session->userdata('user_roles_n_righs_sortsearchpage_data');
        echo $pagingid = !empty($searchsort_session['uri_segment']) ? $searchsort_session['uri_segment'] : 0;
    }

    public function check_role_type_post(){
        $role_type = $this->input->post("role_type");

        $condition = "role_type = ".$role_type;
        $check = $this->Common_function_model->getmultiple_tables_records($this->table_name,array("id"),"","","",$condition);

        $msg = 0;
        if(!empty($check)){
            $msg = 1;
        }

        echo $msg;
    }

}

?>

