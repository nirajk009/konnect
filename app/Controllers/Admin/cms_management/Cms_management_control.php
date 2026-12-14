<?php
namespace App\Controllers\Admin\cms_management;
use App\Controllers\AdminBaseController;

/*
  @Description: User controller
  @Author: Samkit Kanadia
  @Input:
  @Output:
  @Date: 4-7-2018
 */

class Cms_management_control extends AdminBaseController {

    function __construct() {
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        $this->message_session = $this->session->flashdata('message_session');
        check_admin_login();
        $this->viewname   = $this->router->uri->segments[2];
        $this->user_type  = 'admin';
        $this->table_name = 'cms_management';
        $this->page_title = $this->lang->line('cms_long');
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
            $this->session->unset_userdata('cms_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $config = config_pagination();
        $config['first_link'] = '';
        $config['last_link'] = '';
        $searchsort_session = $this->session->userdata('cms_sortsearchpage_data');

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
        $fields = array('id', 'cms_type', 'title', 'description','image','published','status');
        $where = '';
        if (!empty($searchtext)) {
            $searchkeyword = mysqli_real_escape_string($this->db->conn_id, (trim(stripslashes($searchtext))));
            $where = '(title LIKE "%' . $searchkeyword . '%" OR description LIKE "%' . $searchkeyword . '%" OR published LIKE "%' . $searchkeyword . '%") ';
        }

        $q_data_all = array(
            "table" => 'cms_management',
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
        $data["title"] = "Cms Management";
        $data["add_link"] = $this->config->item("admin_base_url")."cms_management/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        $cms_sortsearchpage_data = array(
            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']);
        $this->session->set_userdata('cms_sortsearchpage_data', $cms_sortsearchpage_data);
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
        if(!empty($this->cms['add_module']) && $this->cms['add_module'] == 1){
            $data["title"] = "Add Cms";
            $data["viewname"] = $this->viewname;

            $data['main_content'] = "admin/" . $this->viewname . "/add";
            $data['footer_content'] = "admin/" . $this->viewname . "/add_js";
            $this->load->view('admin/include/template', $data);
        } else {
            redirect($this->user_type . '/' . $this->viewname);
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
        if(!empty($this->cms['add_module']) && $this->cms['add_module'] == 1){
            if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') === 'submitForm') {

                $this->form_validation->set_rules('title', 'Title', 'trim|required|callback_check_title[""]');
                $this->form_validation->set_rules('description', 'Description', 'trim');
                $this->form_validation->set_message('check_title', 'Title already exists');

                if ($this->form_validation->run() == FALSE) {
                    $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
                    $data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
                    $this->load->view($this->user_type.'/include/template', $data);
                }
                else
                {
                    $thumb_dir = $this->config->item('cms_pic_thumb_path');
                    $bgImgPath = $this->config->item('cms_pic_big_path');
                    $profile_pic = '';
                    $this->load->model('Imageupload_model');
                    if (!empty($_FILES['image']['name'])) {
                        $uploadFile = 'image';
                        $thumb = "thumb";
                        $hiddenImage = '';
                        $small_image_size = array(
                            array(
                                'imagepath' => $thumb_dir,
                                'width' => 100,
                                'Height' => 100
                            )
                        );
                        $image_name = $this->Imageupload_model->uploadBigImage($uploadFile, $bgImgPath, $thumb, $hiddenImage, $small_image_size, TRUE);
                        if (!empty($image_name)) {
                            $profile_pic = $image_name;
                        }
                    }

                    $data = array(
                        "title" => trim($this->input->post('title')),
                        "slug" => $this->input->post('slug'),
                        "cms_type" => $this->input->post('cms_type'),
                        "description" => $this->input->post('description'),
                        "meta_title" => $this->input->post('meta_title'),
                        "meta_description" => $this->input->post('meta_description'),
                        "meta_keywords" => $this->input->post('meta_keywords'),
                        "published" => $this->input->post('published'),
                        "created_date" => date('Y-m-d H:i:s'),
                        "created_by" => $this->admin_session['id'],
                        "status" => 1,
                    );
                    if(!empty($profile_pic)){
                        $data["image"] = $profile_pic;
                    }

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
            $sq_data_all = array(
                "table" => 'cms_management',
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
        if(!empty($this->cms['edit_module']) && $this->cms['edit_module'] == 1){
            $id = $this->uri->segment(4);

            $match = array('id' => $id);
            $fields = array(
                "id",
                "slug",
                "cms_type",
                "title",
                "description",
                "image",
                "meta_title",
                "meta_description",
                "meta_keywords",
                "published"
            );
            $sq_data_all = array(
                "table" => $this->table_name,
                "fields"  =>  $fields,
                "condition" => $match
            );
            $result = $this->Common_function_model->getmultiple_tables($sq_data_all);

            if(empty($result))
            {
                redirect($this->user_type.'/' . $this->viewname);
            }

            $data['editRecord'] = $result;
            $data['title'] = "Edit Cms";
            $data['main_content'] = $this->user_type .'/'. $this->viewname . "/add";
            $data['footer_content'] = $this->user_type .'/'. $this->viewname . "/add_js";
            $this->load->view($this->user_type.'/include/template', $data);
        } else {
            redirect($this->user_type . '/' . $this->viewname);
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
        if(!empty($this->cms['edit_module']) && $this->cms['edit_module'] == 1){
            $this->load->library('form_validation');

            $cdata['id'] = $this->input->post('id');
            $match = array('id' => $cdata['id']);
            $sq_data_all = array(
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

                $this->form_validation->set_rules('title', 'title', 'trim|required|callback_check_title['.$this->input->post('id').']');
                $this->form_validation->set_rules('description', 'Description', 'trim');
                $this->form_validation->set_message('check_title', 'Title already exists');

                if ($this->form_validation->run() == FALSE) {
                    $data['editRecord'] = $result;
                    $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
                    $data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
                    $this->load->view($this->user_type . '/include/template', $data);
                } else {
                    $thumb_dir = $this->config->item('cms_pic_thumb_path');
                    $bgImgPath = $this->config->item('cms_pic_big_path');
                    $profile_pic = '';
                    $this->load->model('Imageupload_model');
                    if (!empty($_FILES['image']['name'])) {
                        $uploadFile = 'image';
                        $thumb = "thumb";
                        $hiddenImage = '';
                        $small_image_size = array(
                            array(
                                'imagepath' => $thumb_dir,
                                'width' => 100,
                                'Height' => 100
                            )
                        );
                        $image_name = $this->Imageupload_model->uploadBigImage($uploadFile, $bgImgPath, $thumb, $hiddenImage, $small_image_size, TRUE);
                        if (!empty($image_name)) {
                            $profile_pic = $image_name;
                        }
                    }
                    $cdata['title'] = trim($this->input->post('title'));
                    $cdata['slug'] = $this->input->post('slug');
                    $cdata['cms_type'] = $this->input->post('cms_type');
                    $cdata['description'] =  $this->input->post('description');
                    $cdata['meta_title'] =  $this->input->post('meta_title');
                    $cdata['meta_description'] =  $this->input->post('meta_description');
                    $cdata['meta_keywords'] =  $this->input->post('meta_keywords');
                    $cdata['published'] = $this->input->post('published');
                    $cdata['modified_date'] = date('Y-m-d H:i:s');
                    $cdata['modified_by'] = $this->admin_session['id'];
                    if(!empty($profile_pic)){
                        $cdata['image'] = $profile_pic;
                    }

                    $this->Common_function_model->update($this->table_name, $cdata, array('id' => $cdata['id']));

                    $response = array(
                        "status" => $this->lang->line('message_type_success'),
                        "message" => $this->lang->line('common_edit_success_msg')
                    );
                    $searchsort_session = $this->session->userdata('cms_sortsearchpage_data');
                    $pagingid = !empty($searchsort_session['uri_segment']) ? $searchsort_session['uri_segment'] : 0;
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

    public function remove_image_post() {
        if (!empty($this->cms['edit_module']) && $this->cms['edit_module'] != 1) {
            return $this->response->setStatusCode(403)->setJSON(array('success' => false));
        }

        $id = (int) $this->input->post('id');
        if ($id <= 0) {
            return $this->response->setStatusCode(400)->setJSON(array('success' => false));
        }

        $cms = $this->Common_function_model->getmultiple_tables(array(
            'table' => $this->table_name,
            'fields' => array('id', 'image'),
            'condition' => array('id' => $id, 'is_deleted' => 0),
        ));

        if (empty($cms)) {
            return $this->response->setStatusCode(404)->setJSON(array('success' => false));
        }

        $updated = $this->Common_function_model->update(
            $this->table_name,
            array(
                'image' => NULL,
                'modified_by' => $this->admin_session['id'],
                'modified_date' => date('Y-m-d H:i:s'),
            ),
            array('id' => $id, 'is_deleted' => 0)
        );

        if (!$updated) {
            return $this->response->setStatusCode(500)->setJSON(array('success' => false));
        }

        return $this->response->setJSON(array('success' => true));
    }

    public function remove_image_get() {
        return $this->remove_image_post();
    }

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
            'message' => 'Status updated successfully.'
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
            return $this->response->setJSON(array('success' => true, 'message' => 'CMS deleted successfully.'));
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
                'message' => 'CMS deleted successfully.'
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
                'message' => 'Selected CMS deleted successfully.'
            ));
        }

        return $this->response->setStatusCode(400)->setJSON(array('success' => false, 'message' => 'Invalid request.'));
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
            $sq_data_all = array(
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
            $sq_data_all = array(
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
        if($this->cms['change_status'] != 1){
            return $this->response->setStatusCode(403)->setJSON(array('success' => false));
        }

        $array_data = $this->input->post('myarray');
        $status = (int) $this->input->post('status');

        if (!is_array($array_data) || !in_array($status, array(0, 1), true)) {
            return $this->response->setStatusCode(400)->setJSON(array('success' => false));
        }

        $cdata = array(
            'status' => $status,
            'modified_by' => $this->admin_session['id'],
            'modified_date' => date('Y-m-d H:i:s'),
        );

        foreach ($array_data as $record_id) {
            $record_id = (int) $record_id;
            if ($record_id > 0) {
                $this->Common_function_model->update($this->table_name, $cdata, array('id' => $record_id, 'is_deleted' => 0));
            }
        }

        $searchsort_session = $this->session->userdata('cms_sortsearchpage_data');
        $pagingid = !empty($searchsort_session['uri_segment']) ? $searchsort_session['uri_segment'] : 0;
        return $this->response->setJSON($pagingid);
    }

    public function removeimage_post(){
        return $this->remove_image_post();
    }

}
?>
