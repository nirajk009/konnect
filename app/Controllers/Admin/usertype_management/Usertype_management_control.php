<?php
namespace App\Controllers\Admin\usertype_management;
use App\Controllers\AdminBaseController;

/*
  @Description: User type controller
  @Author: Niral Patel
  @Input:
  @Output:
  @Date: 8-5-2021
 */

class Usertype_management_control extends AdminBaseController {

    function __construct() {
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        $this->message_session = $this->session->flashdata('message_session');
        check_admin_login();
        $this->viewname   = $this->router->uri->segments[2];
        $this->user_type  = 'admin';
        $this->table_name = 'user_type';
        $this->page_title = 'User Type';

    }

    /*
      @Description: Function for Get All User List
      @Author: Niral Patel
      @Input: - Search value or null
      @Output: - all User list
      @Date: 8-5-2021
     */

     public function index_get(){
       /* if(empty($this->user_type_management['list_module'])){ 
         $response = array(
                "status" => 'You can not access this page.',
                "message" => $this->lang->line('common_error_msg')
            );
            $this->session->set_flashdata('response', $response);
                    redirect('admin');
         }*/
         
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
            $this->session->unset_userdata('user_type_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $config = config_pagination();
        $searchsort_session = $this->session->userdata('user_type_sortsearchpage_data');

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
                $fields = array('id', 'user_type', 'subscription_amount', 'prefix','status');

        if (!empty($searchtext)) {
            $searchkeyword = mysqli_real_escape_string($this->db->conn_id, (trim(stripslashes($searchtext))));
            $where = '(user_type LIKE "%' . $searchkeyword . '%" OR prefix LIKE "%' . $searchkeyword . '%" OR subscription_amount LIKE "%' . $searchkeyword . '%" )';
            $sq_data_all = array
                (
                "table" => 'user_type',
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

            $where = '';
            $q_data_all = array
                (
                "table" => 'user_type',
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
        $data["title"] = "User Type Management";
        $data["add_link"] = $this->config->item("admin_base_url")."usertype_management/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        $user_type_sortsearchpage_data = array(
            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']);
        $this->session->set_userdata('user_type_sortsearchpage_data', $user_type_sortsearchpage_data);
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
      @Author: Niral Patel
      @Input: -
      @Output: - Load Form for add User details
      @Date: 8-5-2021
     */

    public function add_record_get() {
if(!empty($this->user_type_management['add_module']) && $this->user_type_management['add_module'] == 1){
       $data["title"] = "Add User Type";
        $data['main_content'] = "admin/" . $this->viewname . "/add";
        $data['footer_content'] = "admin/" . $this->viewname . "/add_js";
        $this->load->view('admin/include/template', $data);
    }
    }

    /*
      @Description: Function for checking user already exist or not
      @Author: Niral Patel
      @Input: - Email and id
      @Date: 8-5-2021
     */

    public function check_user_type($user_type = '', $user_id = '') {
        $is_callback = trim((string) $user_type) !== '';

        if ($is_callback) {
            $user_type = trim((string) $user_type);
            $user_id = (int) $user_id;
        } else {
            $user_type = trim((string) $this->input->get('user_type'));
            $user_id = (int) $this->input->get('id');
        }

        if ($user_type === '') {
            if ($is_callback) {
                return false;
            }
            echo 'false';
            exit;
        }

        $where_str = 'user_type = ' . $this->db->escape($user_type);
        if ($user_id > 0) {
            $where_str .= ' AND id != ' . $user_id;
        }

        $check_user_type = $this->Common_function_model->getmultiple_tables(array(
            'table' => $this->table_name,
            'fields' => array('id'),
            'wherestring' => $where_str,
        ));
        $is_available = empty($check_user_type);

        if ($is_callback) {
            return $is_available;
        }

        echo $is_available ? 'true' : 'false';
        exit;
    }

    /*
      @Description: Function for Insert New admin
      @Author: Niral Patel
      @Input: - Details of new User which is inserted into DB
      @Output: - List of User with new inserted records
      @Date: 8-5-2021
     */

    public function insert_data_post() {
      $user_type_id = $this->input->post("usertype_id");

      if (empty($user_type_id) && empty($this->user_type_management['add_module'])) {
          return $this->response->setStatusCode(403);
      }
      if (!empty($user_type_id) && empty($this->user_type_management['edit_module'])) {
          return $this->response->setStatusCode(403);
      }

        $this->load->library('form_validation');
        if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') === 'submitForm') {

            $this->form_validation->set_rules('subscription_amount', 'Subscription Amount', 'trim|max_length[10]');
            $this->form_validation->set_rules('sub_heading', 'Subheading', 'trim|max_length[255]');
            $this->form_validation->set_rules('bullet_points', 'Bullet points', 'trim|max_length[3000]');
            if(empty($user_type_id)){
                $this->form_validation->set_rules('user_type', 'User Type name', 'trim|required|callback_check_user_type');
                $this->form_validation->set_message('check_user_type', 'User Type Name already exists');
            }
            if ($this->form_validation->run() == FALSE) {
				         //print_r($data); echo"<pre>"; exit;
                 $data['main_content'] = "admin/" . $this->viewname . "/add";
                 $data['footer_content'] = "admin/" . $this->viewname . "/add_js";
				         //print_r($data); echo"<pre>"; exit;
				         $data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
                 //print_r($data); echo"<pre>"; exit;

				         $this->load->view($this->user_type.'/include/template', $data);
				         //print_r($data); echo"<pre>"; exit;
            }
            else
            {
               
                if(empty($user_type_id)){
                     $data = array(
                    "user_type" => $this->input->post('user_type'),
                    "subscription_amount" => $this->input->post('subscription_amount'),
                    "sub_heading" => trim((string) $this->input->post('sub_heading')),
                    "bullet_points" => trim((string) $this->input->post('bullet_points')),
                    "prefix" => $this->input->post('prefix'),
                    "created_date" => date('Y-m-d H:i:s'),
                    "created_by" => $this->admin_session['id'],
                    "status" => 1,
                );

                    $inserted_data = $this->Common_function_model->insert($this->table_name, $data);
                }
                else{
                     $data = array(
                        "subscription_amount" => $this->input->post('subscription_amount'),
                        "sub_heading" => trim((string) $this->input->post('sub_heading')),
                        "bullet_points" => trim((string) $this->input->post('bullet_points')),
                        "prefix" => $this->input->post('prefix'),
                        "modified_date" => date('Y-m-d H:i:s'),
                        "modified_by" => $this->admin_session['id'],
                        "status" => 1,
                    );

                  $inserted_data = $user_type_id;
                  $condition = "id = ".$user_type_id;
                  $this->Common_function_model->update($this->table_name, $data,$condition);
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
      @Description: Get Details of Edit admin
      @Author: Niral Patel
      @Input: - Id of User member whose details want to change
      @Output: - Details of country which id is selected for update
      @Date: 25-11-2016
     */

    public function edit_record_get() {
        if(!empty($this->user_type_management['edit_module']) && $this->user_type_management['edit_module'] == 1){
		$data["title"] = "Edit User Type";
        $id = $this->uri->segment(4);
        /*$data['smenu_title'] = $this->lang->line('admin_left_menu15');
        $data['submodule'] = $this->lang->line('admin_left_ssclient');*/

        $match = array('id' => $id);
        //print_r($match); echo"<pre>"; exit;
		$sq_data_all = array
        (
            "table" => $this->table_name,
            "condition" => $match
        );
        $result = $this->Common_function_model->getmultiple_tables($sq_data_all);
        //print_r($result); echo"<pre>"; exit;
        if(empty($result))
        {
            redirect($this->user_type.'/' . $this->viewname);
        }

        $data['editRecord'] = $result;
		//print_r($data); echo"<pre>"; exit;
        $data['main_content'] = $this->user_type .'/'. $this->viewname . "/add";
		$data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
        $this->load->view($this->user_type.'/include/template', $data);
		//print_r($data); echo"<pre>"; exit;
    }
    }

    /*
      @Description: Function for Update User Profile
      @Author: Niral Patel
      @Input: - Update details of User
      @Output: - List with updated User details
      @Date: 8-5-2021
     */

    public function update_data_post() {

        if (empty($this->user_type_management['edit_module'])) {
            return $this->response->setStatusCode(403);
        }

        $this->load->library('form_validation');

        $cdata['id'] = $this->input->post('id');
        $match = array('id' => $cdata['id']);
        $sq_data_all = array
        (
            "table" => $this->table_name,
            "condition" => $match
        );
        $result = $this->Common_function_model->getmultiple_tables($sq_data_all);
        //print_r($reult); echo"<pre>"; exit;
		if (empty($result)) {
            $response = array(
                "status" => $this->lang->line('message_type_failed'),
                "message" => $this->lang->line('common_error_msg')
            );
            $this->session->set_flashdata('response', $response);
            redirect($this->user_type.'/' . $this->viewname);
        }

        if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') === 'submitForm') {

            $this->form_validation->set_rules('user_type', 'User Type name', 'trim|required|callback_check_user_type['.$this->input->post('id').']');
            $this->form_validation->set_rules('subscription_amount', 'User Type code', 'trim|max_length[10]');
            $this->form_validation->set_rules('sub_heading', 'Subheading', 'trim|max_length[255]');
            $this->form_validation->set_rules('bullet_points', 'Bullet points', 'trim|max_length[3000]');
            $this->form_validation->set_message('check_user_type', 'User Type Name already exists');

                if ($this->form_validation->run() == FALSE) {
                    $data['editRecord'] = $result;
                    $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
					$data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
                    $this->load->view($this->user_type . '/include/template', $data);
                } else {

                    //$cdata['user_type'] = $this->input->post('user_type');
                    $cdata['subscription_amount'] = $this->input->post('subscription_amount');
                    $cdata['sub_heading'] = trim((string) $this->input->post('sub_heading'));
                    $cdata['bullet_points'] = trim((string) $this->input->post('bullet_points'));
                    $cdata['prefix'] = $this->input->post('prefix');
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
                    $searchsort_session = $this->session->userdata('user_type_sortsearchpage_data');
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
			$data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
            $this->load->view($this->user_type."/include/template", $data);
        }
    }
    /*
      @Description: Function for Active and Inactive By Admin
      @Author: Niral Patel
      @Date: 8-5-2021
     */

    function status_update_post() {
        if (empty($this->user_type_management['change_status'])) {
            return $this->response->setStatusCode(403)->setJSON(array('success' => false));
        }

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
      @Description: Function for Bulk action to delete admin
      @Author: Niral Patel
      @Date: 8-5-2021
     */
    public function ajax_delete_all_post() {
        if (empty($this->user_type_management['delete_module'])) {
            return $this->response->setStatusCode(403)->setJSON(array('success' => false));
        }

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

        $searchsort_session = $this->session->userdata('user_type_sortsearchpage_data');
        $pagingid = !empty($searchsort_session['uri_segment']) ? (int) $searchsort_session['uri_segment'] : 0;
        return $this->response->setJSON($pagingid);
    }

     /*
      @Description: Function for Multiple Active and Inactive By Admin
      @Author: Niral Patel
      @Date: 8-5-2021
     */
    public function ajax_status_all() {
        if (empty($this->user_type_management['change_status'])) {
            return $this->response->setStatusCode(403)->setJSON(array('success' => false));
        }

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

        $searchsort_session = $this->session->userdata('user_type_sortsearchpage_data');
        $pagingid = !empty($searchsort_session['uri_segment']) ? (int) $searchsort_session['uri_segment'] : 0;
        return $this->response->setJSON($pagingid);
    }

}

?>

