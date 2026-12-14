<?php
namespace App\Controllers\Admin\visitors;
use App\Controllers\AdminBaseController;
use App\Libraries\GuestRequests;
use Config\Database;

/*
  @Description: User controller
  @Author: Rahul Jhaveri
  @Input:
  @Output:
  @Date: 18-11-2019
 */

class Visitors_control extends AdminBaseController {

    function __construct() {
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        $this->message_session = $this->session->flashdata('message_session');
        check_admin_login();
        $this->viewname   = $this->router->uri->segments[2];
        $this->user_type  = 'admin';
        $this->table_name = 'login_master';
        $this->page_title = $this->lang->line('visitor_long');
    }

    /*
      @Description: Function for Get All Visitors List
      @Author: Rahul Jhaveri
      @Input: - Search value or null
      @Output: - all User list
      @Date: 18-11-2019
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
            $this->session->unset_userdata('visitors_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $config = config_pagination();
        $searchsort_session = $this->session->userdata('visitors_sortsearchpage_data');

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
        $config['first_link'] = false;
        $config['last_link'] = false;
        $config['num_links'] = 2;
        if (!empty($allflag) && ($allflag == 'all' || $allflag == 'changesorting' || $allflag == 'changesearch')) {
            $config['uri_segment'] = 0;
            $uri_segment = 0;
        } else {
            $config['uri_segment'] = 3;
            $uri_segment = $this->uri->segment(3);
        }

        $condition = "lm.id = ".$this->admin_session['id'];

        $user_role = $this->Common_function_model->getmultiple_tables_records("login_master as lm",array("lm.id","lm.role_type"),"","","",$condition);

        $fields = array(
    		  'lm.id',
    		  'lm.first_name',
    		  'lm.last_name',
    		  'lm.email',
    		  'lm.mobile_primary',
    		  'lm.profession',
    		  'lm.speciality',  
    		  'lm.salutation',
          'lm.has_seat_application',
    		  'lm.status',
    		  'concat_ws(" ",lmn.first_name,lmn.last_name) as created_by',
          'lmn.mobile_primary as from_user_number',
          'ad.event_title', 'ad.request_status', 'r.activity_type'
    		);
       $where = 'lm.role_type = 8 and lm.is_deleted = 0';

       if($user_role[0]['role_type'] >= 2){
        //  $where .= ' and lm.created_by='.$this->admin_session['id'];
       }

       if (!empty($searchtext)) 
       {
            $searchkeyword = mysqli_real_escape_string($this->db->conn_id, (trim(stripslashes($searchtext))));
            $where .=  ' and (concat_ws(" ",lm.first_name,lm.last_name) LIKE "%' . $searchkeyword . '%" OR lm.profession LIKE "%' . $searchkeyword . '%"  OR lm.speciality LIKE "%' . $searchkeyword . '%" OR  lm.mobile_primary LIKE "%' . $searchkeyword . '%" OR lm.email LIKE "%' . $searchkeyword . '%" OR concat_ws(" ",lmn.first_name,lmn.last_name) LIKE "%' . $searchkeyword . '%") ';
       }
	      $join_tables = array(
          "login_master as lmn" => "lmn.id = lm.created_by",
          "visitor_admissions as ad" => "ad.visitor_id = lm.id",
          "member_activity_registrations as r" => "r.id = ad.host_registration_id"
        );
        $q_data_all = array(
            "table" => $this->table_name." as lm",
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
        $data["title"] = "Visitors";
        $data["add_link"] = $this->config->item("admin_base_url")."visitors/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        $visitors_sortsearchpage_data = array(
            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']);
        $this->session->set_userdata('visitors_sortsearchpage_data', $visitors_sortsearchpage_data);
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
      @Description: Function Add New Visitors details
      @Author: Rahul Jhaveri
      @Input: -
      @Output: - Load Form for add User details
      @Date: 18-11-2019
     */

    public function add_record_get() {
    //echo "123"; exit;
      if($this->visitors['add_module'] == 1){
        $data["title"] = "Add Visitors";
		    $data["viewname"] = $this->viewname;
        $sortfield = 'id';
        $sortby = 'desc';
        $where = 'role_type != 8';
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
      @Description: Function for Insert New Visitors
      @Author: Rahul Jhaveri
      @Input: - Details of new User which is inserted into DB
      @Output: - List of User with new inserted records
      @Date: 18-11-2019
     */

    public function insert_data_post() {
      if($this->visitors['add_module'] == 1){
        if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') === 'submitForm') 
        {
		  $this->set_visitor_validation();
			
          if ($this->form_validation->run() == FALSE)
           {
                return $this->visitor_form_error(strip_tags(validation_errors()));
           }
           else
			     {
                $data = array(
                    "first_name" => $this->input->post('first_name'),
                    "last_name" =>  $this->input->post('last_name'),
                    "email" => $this->input->post('email'),
					          "mobile_primary" => $this->input->post('mobile_primary'),
            				"visit_date"=> date('Y-m-d',strtotime($this->input->post('visit_date'))),
            				"profession" => $this->input->post('profession'),
            				"speciality" => $this->input->post('speciality'),
            				"salutation" => $this->input->post('salutation'),
                    "has_seat_application" => (int) $this->input->post('has_seat_application'),
            				"role_type"  =>  8,
                    "created_date" => date('Y-m-d H:i:s'),
                    "created_by" => $this->input->post('user_id'),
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
    }

    /*
      @Description: Get Details of Edit Visitors
      @Author: Rahul Jhaveri
      @Input: - Id of User member whose details want to change
      @Output: - Details of user which id is selected for update
      @Date: 18-11-2019
     */

    public function edit_record_get() {
      if($this->visitors['edit_module'] == 1){
        $id = $this->uri->segment(4);
        
        $match = array('id' => $id, 'role_type' => 8, 'is_deleted' => 0);
		    $fields = array(
          "id",
          "first_name",
          "last_name",
          "email",
          "mobile_primary",
		      "profession",
		      "speciality",
          "profile_photo",
          "visit_date",
		      "salutation",
	      "has_seat_application",
		      "created_by"
        );
        $sq_data_all = array
        (
          "table" => $this->table_name,
            "fields"  =>  $fields,
            "condition" => $match
        );
        $result = $this->Common_function_model->getmultiple_tables($sq_data_all);
        //pr($result);
        if(empty($result))
        {
            redirect($this->user_type.'/' . $this->viewname);
        }
        $db = Database::connect();
        $request = GuestRequests::fields(GuestRequests::visitors($db, (int) $result[0]['created_by'], false))
            ->where('v.id', $id)->where('a.host_registration_id IS NOT NULL', null, false)->get()->getRowArray();
        if ($request) {
            $token = session()->get('guest_review_token');
            if (!$token) {
                $token = bin2hex(random_bytes(24));
                session()->set('guest_review_token', $token);
            }
            $host = $db->table('login_master')->select('first_name, last_name')
                ->where('id', $result[0]['created_by'])->get()->getRowArray();
            return $this->load->view('admin/include/template', array(
                'title' => 'Review Guest Request', 'main_content' => 'admin/visitors/review',
                'guest' => $request, 'host' => trim(($host['first_name'] ?? '').' '.($host['last_name'] ?? '')),
                'form_token' => $token, 'notice' => session()->getFlashdata('guest_review_notice')
            ));
        }
	     	$sortfield = 'id';
        $sortby = 'desc';
        $where = 'role_type != 8';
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
        if(!empty($result[0]['created_by'])){

            $fields = array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as name");
            $condition = "status = 1 and role_type != 8 and id = ".$result[0]['created_by'];
            
            $data["to_user"] = $this->common_function_model->getmultiple_tables_records("login_master",$fields,"","","",$condition,"","","","id","desc");
        }
        // pr($data["to_user"]);
        // echo $this->db->last_query(); exit;

	      $data['editRecord'] = $result;
        $data['title'] = "Edit Visitors";
        $data['main_content'] = $this->user_type .'/'. $this->viewname . "/add";
        $data['footer_content'] = $this->user_type .'/'. $this->viewname . "/add_js";
        $this->load->view($this->user_type.'/include/template', $data);
      }
    }

    /*
      @Description: Function for Update Visitors Profile
      @Author: Rahul Jhaveri
      @Input: - Update details of User
      @Output: - List with updated User details
      @Date: 18-11-2018
     */

    public function update_data_post() {
      if($this->visitors['edit_module'] == 1){
        $this->load->library('form_validation');

        $cdata['id'] = $this->input->post('id');
        $match = array('id' => $cdata['id'], 'role_type' => 8, 'is_deleted' => 0);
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

        if (Database::connect()->table('visitor_admissions')->where('visitor_id', (int) $cdata['id'])
            ->where('host_registration_id IS NOT NULL', null, false)->countAllResults()) {
            return redirect()->to(site_url('admin/visitors/edit_record/'.(int) $cdata['id']));
        }

        if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') === 'submitForm') {

            $this->set_visitor_validation();

          if ($this->form_validation->run() == FALSE) {
          return $this->visitor_form_error(strip_tags(validation_errors()), $cdata['id']);
         
          } else {

          $cdata['first_name'] = $this->input->post('first_name');
          $cdata['last_name'] = $this->input->post('last_name');
					$cdata['email'] =  $this->input->post('email');
					$cdata['mobile_primary'] =  $this->input->post('mobile_primary');
					$cdata['visit_date'] =  date('Y-m-d',strtotime($this->input->post('visit_date')));
					$cdata['profession'] =  $this->input->post('profession');
					$cdata['speciality'] =  $this->input->post('speciality');
					$cdata['salutation'] =  $this->input->post('salutation');
					$cdata['has_seat_application'] = (int) $this->input->post('has_seat_application');
          $cdata['modified_at'] = date('Y-m-d H:i:s');
					$cdata['created_by'] = $this->input->post('user_id');

					$this->Common_function_model->update($this->table_name, $cdata, array('id' => $cdata['id']));

          $response = array(
              "status" => $this->lang->line('message_type_success'),
              "message" => $this->lang->line('common_edit_success_msg')
          );
          $searchsort_session = $this->session->userdata('visitors_sortsearchpage_data');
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
      @Author: Rahul Jhaveri
      @Date: 18-11-2019
     */

    public function review_guest_post()
    {
        $token = session()->get('guest_review_token');
        $postedToken = $this->request->getPost('form_token');
        if (empty($this->visitors['edit_module']) || empty($this->admin_session['id'])
            || !$token || !is_string($postedToken) || !hash_equals($token, $postedToken)) {
            return $this->response->setStatusCode(403)->setBody('Permission denied.');
        }
        $id = filter_var($this->request->getPost('visitor_id'), FILTER_VALIDATE_INT);
        $decision = $this->request->getPost('decision');
        $reason = $this->request->getPost('reason') ?? '';
        if (!$id || $id < 1 || !in_array($decision, array('accepted', 'rejected'), true)
            || !is_string($reason) || mb_strlen(trim($reason)) > 500) {
            return $this->response->setStatusCode(400)->setBody('Check the decision and review reason.');
        }
        try {
            GuestRequests::review(Database::connect(), $id, (int) $this->admin_session['id'], $decision, trim($reason));
            $message = 'Guest request '.$decision.'.';
        } catch (\DomainException $error) {
            $message = $error->getMessage();
        } catch (\Throwable $error) {
            log_message('error', 'Guest review failed: '.$error->getMessage());
            $message = 'The decision could not be saved. Please try again.';
        }
        session()->setFlashdata('guest_review_notice', $message);
        return redirect()->to(site_url('admin/visitors/edit_record/'.$id));
    }

    public function status_update_post() {
      if($this->visitors['change_status'] == 1){
        $id = (int) $this->uri->segment(4);
        $status = (int) $this->input->post('status');
        if ($id < 1 || !in_array($status, array(0, 1), true)) {
          return $this->response->setStatusCode(400)->setJSON(array(
            'success' => false,
            'message' => 'Invalid visitor status.'
          ));
        }

        $updated = $this->Common_function_model->update($this->table_name, array(
          'status' => $status,
          'modified_by' => $this->admin_session['id'],
          'modified_at' => date('Y-m-d H:i:s')
        ), array('id' => $id, 'role_type' => 8, 'is_deleted' => 0));

        if (!$updated) {
          return $this->response->setStatusCode(500)->setJSON(array(
            'success' => false,
            'message' => 'Visitor status could not be updated.'
          ));
        }

        return $this->response->setJSON(array(
          'success' => true,
          'status' => $status,
          'message' => $status === 1 ? 'Visitor activated successfully.' : 'Visitor inactivated successfully.'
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
      @Description: Function for Bulk action to delete Visitors
      @Author: Rahul Jhaveri
      @Date: 18-11-2019
     */
    public function ajax_delete_all_post() {
      if($this->visitors['delete_module'] != 1){
        return $this->response->setStatusCode(403)->setJSON(array(
          'success' => false,
          'message' => 'Permission denied.'
        ));
      }

      $ids = (array) $this->input->post('myarray');
      $single_id = (int) $this->input->post('single_remove_id');
      if ($single_id > 0) {
        $ids[] = $single_id;
      }

      $ids = array_unique(array_filter(array_map('intval', $ids)));
      if (empty($ids)) {
        return $this->response->setStatusCode(400)->setJSON(array(
          'success' => false,
          'message' => 'Please select a visitor to delete.'
        ));
      }

      $deleted_ids = array();
      foreach ($ids as $id) {
        $deleted = $this->Common_function_model->update($this->table_name, array(
          'is_deleted' => 1,
          'status' => 0,
          'modified_by' => $this->admin_session['id'],
          'modified_at' => date('Y-m-d H:i:s')
        ), array('id' => $id, 'role_type' => 8, 'is_deleted' => 0));

        if ($deleted) {
          $deleted_ids[] = $id;
        }
      }

      if (empty($deleted_ids)) {
        return $this->response->setStatusCode(500)->setJSON(array(
          'success' => false,
          'message' => 'Visitor could not be deleted.'
        ));
      }

      return $this->response->setJSON(array(
        'success' => true,
        'deleted_ids' => $deleted_ids,
        'message' => count($deleted_ids) > 1 ? 'Visitors deleted successfully.' : 'Visitor deleted successfully.'
      ));
    }

    /*
      @Description: Function for checking user already exist or not
      @Author: Rahul Jhaveri
      @Input: - Email and id
      @Date: 18-11-2019
     */

    private function set_visitor_validation()
    {
      $this->form_validation->set_rules('first_name', 'First Name', 'trim|required|alpha_spaces|min_length[2]|max_length[100]');
      $this->form_validation->set_rules('last_name', 'Last Name', 'trim|required|alpha_spaces|min_length[2]|max_length[100]');
      $this->form_validation->set_rules('profession', 'Company Name', 'trim|required|alpha_numeric_spaces|min_length[2]|max_length[150]');
      $this->form_validation->set_rules('speciality', 'Category', 'trim|required|alpha_numeric_spaces|min_length[2]|max_length[150]');
      $this->form_validation->set_rules('email', 'Email', 'trim|valid_email|max_length[100]');
      $this->form_validation->set_rules('mobile_primary', 'Mobile Number', 'trim|required|numeric|exact_length[10]');
      $this->form_validation->set_rules('visit_date', 'Visiting Date', 'trim|required');
      $this->form_validation->set_rules('has_seat_application', 'Seat Application', 'required|in_list[0,1]');
    }

    private function visitor_form_error($message, $visitor_id = 0)
    {
      $this->session->set_flashdata('response', array(
        'status' => $this->lang->line('message_type_failed'),
        'message' => $message
      ));

      $url = $this->config->item('admin_base_url').'visitors/add_record';
      if ($visitor_id) {
        $url = $this->config->item('admin_base_url').'visitors/edit_record/'.$visitor_id;
      }

      return redirect()->to($url);
    }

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
      @Author: Rahul Jhaveri
      @Input: - userid and id
      @Date: 18-11-2019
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
      @Author: Rahul Jhaveri
      @Date: 18-11-2019
     */
    public function ajax_status_all_post() {
      if($this->visitors['change_status'] == 1){
        $array_data = $this->input->post('myarray');
        $cdata['status'] = $this->input->post('status');

        for ($i = 0; $i < count($array_data); $i++) {

            if(!empty($array_data[$i]))
                $this->Common_function_model->update($this->table_name,$cdata, array('id' => $array_data[$i]));
        }
        $searchsort_session = $this->session->userdata('visitors_sortsearchpage_data');
        echo $pagingid = !empty($searchsort_session['uri_segment']) ? $searchsort_session['uri_segment'] : 0;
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

