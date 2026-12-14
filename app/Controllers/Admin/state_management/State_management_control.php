<?php
namespace App\Controllers\Admin\state_management;
use App\Controllers\AdminBaseController;

/*
  @Description: User controller
  @Author: Samkit Kanadia
  @Input:
  @Output:
  @Date: 4-7-2018
 */

class State_management_control extends AdminBaseController {
    function __construct() {
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        $this->message_session = $this->session->flashdata('message_session');
        check_admin_login();
        $this->viewname   = $this->router->uri->segments[2];
        $this->user_type  = 'admin';
        $this->table_name = 'state_master';
        $this->page_title = $this->lang->line('state_long');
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
            $this->session->unset_userdata('state_master_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $searchsort_session = $this->session->userdata('state_master_sortsearchpage_data');
        $config = config_pagination();
        $config['first_link'] = '';
        $config['last_link'] = '';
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
                $fields = array('sm.id', 'sm.state_name', 'sm.state_code','sm.status','cm.country_name');

        if (!empty($searchtext)) {
            $searchkeyword = mysqli_real_escape_string($this->db->conn_id, (trim(stripslashes($searchtext))));
            $where = 'sm.is_deleted = 0 AND (sm.state_name LIKE "%' . $searchkeyword . '%" OR sm.state_code LIKE "%' . $searchkeyword . '%" OR cm.country_name LIKE "%' . $searchkeyword . '%")';
            $sq_data_all = array
                (
                "table" => 'state_master sm',
                "join_tables" => array('country_master cm'=>'cm.id=sm.country_id'),
                "join_type" => "LEFT",
                "fields" => $fields,
                "num" => $config['per_page'],
                "offset" => $uri_segment,
                "orderby" => $sortfield,
                "sort" => $sortby,
                "wherestring" => $where
            );

            $data['datalist'] = $this->Common_function_model->getmultiple_tables($sq_data_all);

            $sq_data_all['offset'] = '';
            $sq_data_all['num'] = '';
            $sq_data_all['totalrow'] = '1';
            $config['total_rows'] = $this->Common_function_model->getmultiple_tables($sq_data_all);
        } else {

            $where = 'sm.is_deleted = 0';
            $q_data_all = array
                (
                "table" => 'state_master sm',
                "join_tables" => array('country_master cm'=>'cm.id=sm.country_id'),
                "join_type" => "LEFT",
                "fields" => $fields,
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
        }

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
		$data["title"] = "State Management";
        $data["add_link"] = $this->config->item("admin_base_url")."state_management/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        $state_master_sortsearchpage_data = array(
            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']);
        $this->session->set_userdata('state_master_sortsearchpage_data', $state_master_sortsearchpage_data);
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

		$data["title"] = "Add State";
        $user_data_all = array
            (
                "table" => 'country_master',
                "fields" => array('id,country_name,country_code'),
                "orderby" => 'country_name',
                "sort" => 'ASC',
                "wherestring" => array('status' => '1', 'is_deleted' => 0),
            );
        $data['countryList'] = $this->Common_function_model->getmultiple_tables($user_data_all);

        $data['main_content'] = "admin/" . $this->viewname . "/add";
		$data['footer_content'] = "admin/" . $this->viewname . "/add_js";
        $this->load->view('admin/include/template', $data);
    }

    /*
      @Description: Function for checking user already exist or not
      @Author: Samkit Kanadia
      @Input: - Email and id
      @Date: 4-7-2018
     */

    public function check_country_name($country_name = '', $values = '') {

		if(empty($country_name))
		{
			return TRUE;
			exit;
		}

        $explode_val = explode("||",$values);
        $user_id = !empty($explode_val[0]) ? $explode_val[0] : '""';
        $country_id = $explode_val[1];
        if (!empty($country_name) && $country_name != '' && !empty($user_id) && $user_id != '' && !empty($country_id) && $country_id != '') {
            $country_name = $country_name;
            $user_id = $user_id;
            $country_id = $country_id;
            $boolean = 'yes';
        } else {
            $country_name = $this->input->get('state_name');
            $user_id = $this->input->get('id');
            $country_id = $this->input->get('country_id');
            $boolean = 'no';
        }
        $where_str = '';
        $message = '';
//        die($country_name);
        if (!empty($country_name)) {
            if (!empty($country_name)) {
                $where_str .= ' is_deleted = 0 AND state_name = "' . $country_name . '"';
            }
            if (!empty($user_id)) {
                $where_str .= ' AND id != ' . $user_id ;
            }
            if (!empty($country_id)) {
                $where_str .= ' AND country_id = "' . $country_id . '"';
            }
            $field = array('id', 'state_name', 'status');
           $sq_data_all = array
            (
            "table" => 'state_master',
            "fields" => $field,
            "wherestring" =>$where_str
           );
            $check_country_name = $this->Common_function_model->getmultiple_tables($sq_data_all);
            if (!empty($check_country_name)) {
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
      @Description: Function for Insert New admin
      @Author: Samkit Kanadia
      @Input: - Details of new User which is inserted into DB
      @Output: - List of User with new inserted records
      @Date: 4-7-2018
     */

    public function insert_data_post() {

        $this->load->library('form_validation');
        if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') === 'submitForm') {

            $this->form_validation->set_rules('country_id', 'Country Name', 'trim|required');

            $this->form_validation->set_rules('state_name', 'State name', 'trim|required|callback_check_country_name[""||'.$this->input->post('country_id').']');

            $this->form_validation->set_rules('state_code', 'state code', 'trim|max_length[100]');
            $this->form_validation->set_message('check_country_name', 'State name exists or country wise state name exists');

            if ($this->form_validation->run() == FALSE) {

                $user_data_all = array
                    (
                        "table" => 'country_master',
                        "fields" => array('id,country_name,country_code'),
                        "orderby" => 'country_name',
                        "sort" => 'ASC',
                        "wherestring" => array('status' => '1', 'is_deleted' => 0),
                    );
                $data['countryList'] = $this->Common_function_model->getmultiple_tables($user_data_all);

                $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
				$data['footer_content'] = $this->user_type . '/' . $this->viewname . "/list_js";
                $this->load->view($this->user_type.'/include/template', $data);
            } else {

                $data = array
                    (
                        "country_id" => $this->input->post('country_id'),
                        "state_name" => $this->input->post('state_name'),
                        "state_code" => $this->input->post('state_code'),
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
      @Description: Get Details of Edit admin
      @Author: Samkit Kanadia
      @Input: - Id of User member whose details want to change
      @Output: - Details of state which id is selected for update
      @Date: 25-11-2016
     */

    public function edit_record_get() {
        $id = $this->uri->segment(4);
        /*$data['smenu_title'] = $this->lang->line('admin_left_menu15');
        $data['submodule'] = $this->lang->line('admin_left_ssclient');*/

        $match = array('id' => $id, 'is_deleted' => 0);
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

        $user_data_all = array
            (
                "table" => 'country_master',
                "fields" => array('id,country_name,country_code'),
                "orderby" => 'country_name',
                "sort" => 'ASC',
                "wherestring" => array('status' => '1', 'is_deleted' => 0),
            );
        $data['countryList'] = $this->Common_function_model->getmultiple_tables($user_data_all);
        $data["title"] = "Edit State";
        $data['editRecord'] = $result;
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

        $password = $this->input->post('password');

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

            $this->form_validation->set_rules('state_name', 'State name', 'trim|required|callback_check_country_name['.$this->input->post('id').'||'.$this->input->post('country_id').']');

            $this->form_validation->set_rules('state_code', 'state code', 'trim|max_length[100]');
            $this->form_validation->set_message('check_country_name', 'State name exists or country wise state name exists');

            if (!empty($password) && !empty($password)) {
                    $this->form_validation->set_rules('password', 'Password', 'trim|required|matches[npassword]');
                    $this->form_validation->set_rules('npassword', 'Password confirmation', 'trim|required');
                }

                if ($this->form_validation->run() == FALSE) {

                    $data['editRecord'] = $result;

                    $user_data_all = array
                        (
                            "table" => 'country_master',
                            "fields" => array('id,country_name,country_code'),
                            "orderby" => 'country_name',
                            "sort" => 'ASC',
                            "wherestring" => array('status' => '1', 'is_deleted' => 0),
                        );
                    $data['countryList'] = $this->Common_function_model->getmultiple_tables($user_data_all);

                    $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
					$data['footer_content'] = $this->user_type .'/'. $this->viewname . "/add_js";
                    $this->load->view($this->user_type . '/include/template', $data);
                } else {

                    $cdata['country_id'] = $this->input->post('country_id');
                    $cdata['state_name'] = $this->input->post('state_name');
                    $cdata['state_code'] = $this->input->post('state_code');
                    $cdata['modified_date'] = date('Y-m-d H:i:s');
					$cdata['modified_by'] = $this->admin_session['id'];
//                $oldcontactimg = $this->input->post('oldfile');
//                $oldfile1 = $this->input->post('oldfile1');
//                $bgImgPath = $this->config->item('admin_pic_big_path');
//
//                //Upload image
//                if (!empty($_FILES['profile_pic']['name'])) {
//                    $uploadFile = 'profile_pic';
//                    $thumb = "thumb";
//                    $hiddenImage = !empty($oldcontactimg) ? $oldcontactimg : '';
//                    $small_image_size = array(
//                        array
//                            (
//                            'imagepath' => $this->config->item('admin_pic_small_path'),
//                            'width' => 50,
//                            'Height' => 50
//                        ),
//                        array
//                            (
//                            'imagepath' => $this->config->item('admin_pic_thumb_path'),
//                            'width' => 350,
//                            'Height' => 150
//                        )
//                    );
//                     $this->load->model('Imageupload_model');
//                    $image_name = $this->Imageupload_model->uploadBigImage($uploadFile, $bgImgPath, $thumb, $hiddenImage, $small_image_size, TRUE);
//                    if (!empty($image_name)) {
//                        $cdata += array("profile_pic" => $image_name);
//                    }
//                } elseif ($oldfile1 == '' && !empty($oldcontactimg)) {
//                    $image = $this->input->post('oldfile');
//
//                    if (file_exists($this->config->item('admin_pic_big_path') . $image))
//                        unlink($this->config->item('admin_pic_big_path') . $image);
//
//                    if (file_exists($this->config->item('admin_pic_small_path') . $image))
//                        unlink($this->config->item('admin_pic_small_path') . $image);
//
//                    if (file_exists($this->config->item('admin_pic_thumb_path') . $image))
//                        unlink($this->config->item('admin_pic_thumb_path') . $image);
//
//                    $cdata += array("profile_pic" => '');
//                }
//                elseif (!empty($oldcontactimg)) {
//                    $cdata += array("profile_pic" => $oldcontactimg);
//                }
                //END

                    $this->Common_function_model->update($this->table_name, $cdata, array('id' => $cdata['id'], 'is_deleted' => 0));

                    $response = array(
                        "status" => $this->lang->line('message_type_success'),
                        "message" => $this->lang->line('common_edit_success_msg')
                    );
                    $searchsort_session = $this->session->userdata('state_master_sortsearchpage_data');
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

                    $response = array(
                        "status" => $this->lang->line('message_type_success'),
                        "message" => $this->lang->line('common_edit_success_msg')
                    );
                    $searchsort_session = $this->session->userdata('state_master_sortsearchpage_data');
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

    public function status_update_post() {
        $id = (int) $this->uri->segment(4);
        $status = (int) $this->input->post('status');

        if ($id <= 0 || !in_array($status, array(0, 1), true)) {
            return $this->response->setStatusCode(400)->setJSON(array('success' => false));
        }

        $updated = $this->Common_function_model->update(
            $this->table_name,
            array(
                'status' => $status,
                'modified_by' => !empty($this->admin_session['id']) ? $this->admin_session['id'] : NULL,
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
            'message' => 'State status updated successfully.'
        ));
    }

    public function status_update_get() {
        return $this->status_update_post();
    }

    public function delete_record_get() {
        return $this->delete_record_post();
    }

    public function delete_record_post() {
        $id = $this->input->post('id') ? $this->input->post('id') : $this->uri->segment(4);
        if (empty($id)) {
            return $this->response->setStatusCode(400)->setJSON(array('success' => false, 'message' => 'Invalid request.'));
        }

        $delete_data = array(
            'is_deleted' => 1,
            'status' => 0,
            'deleted_by' => !empty($this->admin_session['id']) ? $this->admin_session['id'] : NULL,
            'deleted_at' => date('Y-m-d H:i:s'),
        );

        $updated = $this->Common_function_model->update($this->table_name, $delete_data, array('id' => $id));
        if ($updated) {
            return $this->response->setJSON(array('success' => true, 'message' => 'State deleted successfully.'));
        }

        return $this->response->setStatusCode(500)->setJSON(array('success' => false, 'message' => 'Failed to delete record.'));
    }

    public function ajax_delete_all_post() {
        $delete_data = array(
            'is_deleted' => 1,
            'status' => 0,
            'deleted_by' => !empty($this->admin_session['id']) ? $this->admin_session['id'] : NULL,
            'deleted_at' => date('Y-m-d H:i:s'),
        );

        $id = (int) $this->input->post('single_remove_id');
        $array_data = $this->input->post('myarray');

        if (!empty($id)) {
            $this->Common_function_model->update($this->table_name, $delete_data, array('id' => $id));
            return $this->response->setJSON(array(
                'success' => true,
                'message' => 'State deleted successfully.'
            ));
        } elseif (!empty($array_data) && is_array($array_data)) {
            for ($i = 0; $i < count($array_data); $i++) {
                $record_id = (int) $array_data[$i];
                if ($record_id > 0) {
                    $this->Common_function_model->update($this->table_name, $delete_data, array('id' => $record_id));
                }
            }
            return $this->response->setJSON(array(
                'success' => true,
                'message' => 'Selected states deleted successfully.'
            ));
        }

        return $this->response->setStatusCode(400)->setJSON(array('success' => false, 'message' => 'Invalid request.'));
    }

    public function ajax_status_all_post() {
        $array_data = $this->input->post('myarray');
        $status = (int) $this->input->post('status');

        if (!is_array($array_data) || !in_array($status, array(0, 1), true)) {
            return $this->response->setStatusCode(400)->setJSON(array('success' => false));
        }

        $cdata = array(
            'status' => $status,
            'modified_by' => !empty($this->admin_session['id']) ? $this->admin_session['id'] : NULL,
            'modified_date' => date('Y-m-d H:i:s'),
        );

        foreach ($array_data as $record_id) {
            $record_id = (int) $record_id;
            if ($record_id > 0) {
                $this->Common_function_model->update($this->table_name, $cdata, array('id' => $record_id, 'is_deleted' => 0));
            }
        }

        $searchsort_session = $this->session->userdata('state_master_sortsearchpage_data');
        $pagingid = !empty($searchsort_session['uri_segment']) ? $searchsort_session['uri_segment'] : 0;
        return $this->response->setJSON($pagingid);
    }

}

?>
