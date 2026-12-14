<?php
namespace App\Controllers\Admin\setting;
use App\Controllers\AdminBaseController;

/*
  @Description: Setting controller
  @Author: Amee Savaliya
  @Input:
  @Output:
  @Date: 3-3-2020
 */

class Setting_control extends AdminBaseController {

    function __construct() {
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        $this->message_session = $this->session->flashdata('message_session');
        check_admin_login();
        $this->viewname   = $this->router->uri->segments[2];
        $this->user_type  = 'admin';
        $this->table_name = 'chat_shutdowntime';
        $this->page_title = $this->lang->line('setting_long');
    }

    /*
      @Description: Function for Get Time List
      @Author: Amee Savaliya
      @Date: 3-3-2020
     */

    public function index_get(){
      $this->common_index();
    }

    public function index_post(){
      $this->common_index();
    }

    public function common_index(){

        //echo "here";
        $data["title"] = "Setting";
        
        $sq_data_all = array
        (
            "table" => $this->table_name,
        );
        $result = $this->Common_function_model->getmultiple_tables($sq_data_all);

        $sq_data_all = array
        (
            "table" => "user_badges",
        );
        $data['user_role_color'] = $this->Common_function_model->getmultiple_tables($sq_data_all);

        $data['editRecord'] = $result;
        $data['main_content'] = $this->user_type .'/'. $this->viewname . "/add";
        $data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
        $this->load->view($this->user_type.'/include/template', $data);
       
    }

    /*
      @Description: Function for Update Time Detail
      @Author: Amee Savaliya
      @Date: 3-3-2020
    */

    public function update_data_post() {

        $cdata['id'] = $this->input->post('id'); //exit;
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

            $cdata['start_time'] = $this->input->post('from_time');
            $cdata['end_time'] = $this->input->post('to_time');
            $cdata['sub_amount'] = $this->input->post('sub_amount');
            
            $this->Common_function_model->update($this->table_name, $cdata,array('id'=>$cdata['id']));

            $smdata['border_color'] = $this->input->post('silver_member_color');
            $smdata['name'] = $this->input->post('silver_member_name');
            $smdata['max_upload_images'] = $this->input->post('silver_member_max_photo');
            //pr($smdata); exit;
            $this->Common_function_model->update("user_badges", $smdata,array('id'=>1));

            $gmdata['border_color'] = $this->input->post('gold_member_color');
            $gmdata['name'] = $this->input->post('gold_member_name');
            $gmdata['max_upload_images'] = $this->input->post('gold_member_max_photo');
            //pr($gmdata); exit;
            $this->Common_function_model->update("user_badges", $gmdata,array('id'=>2));

            $pmdata['border_color'] = $this->input->post('platinum_member_color');
            $pmdata['name'] = $this->input->post('platinum_member_name');
            $pmdata['max_upload_images'] = $this->input->post('platinum_member_max_photo');
            //pr($pmdata); exit;
            $this->Common_function_model->update("user_badges", $pmdata,array('id'=>3));

            $chdata['border_color'] = $this->input->post('chapter_head_color');
            $chdata['name'] = $this->input->post('chapter_head_name');
            $chdata['max_upload_images'] = $this->input->post('chapter_head_max_photo');
            //pr($chdata); exit;
            $this->Common_function_model->update("user_badges", $chdata,array('role_type'=>3));

            $cpdata['border_color'] = $this->input->post('chair_person_color');
            $cpdata['name'] = $this->input->post('chair_person_name');
            $cpdata['max_upload_images'] = $this->input->post('chair_person_max_photo');
            //pr($cpdata); exit;
            $this->Common_function_model->update("user_badges", $cpdata,array('role_type'=>4));

            $fdata['border_color'] = $this->input->post('forum_leader_color');
            $fdata['name'] = $this->input->post('forum_leader_name');
            $fdata['max_upload_images'] = $this->input->post('forum_leader_max_photo');
            //pr($fdata); exit;
            $this->Common_function_model->update("user_badges", $fdata,array('role_type'=>5));

            $dfdata['border_color'] = $this->input->post('deputy_forum_leader_color');
            $dfdata['name'] = $this->input->post('deputy_forum_leader_name');
            $dfdata['max_upload_images'] = $this->input->post('deputy_forum_leader_max_photo');
            //pr($dfdata); exit;
            $this->Common_function_model->update("user_badges", $dfdata,array('role_type'=>6));

            $nudata['border_color'] = $this->input->post('normal_user_color');
            $nudata['name'] = $this->input->post('normal_user_name');
            $nudata['max_upload_images'] = $this->input->post('normal_user_max_photo');
            //pr($dfdata); exit;
            $this->Common_function_model->update("user_badges", $nudata,array('id'=>8));

            $response = array(
                "status" => $this->lang->line('message_type_success'),
                "message" => $this->lang->line('common_edit_success_msg')
            );
            $searchsort_session = $this->session->userdata('setting_sortsearchpage_data');
            $pagingid = $searchsort_session['uri_segment'];
            $this->session->set_flashdata('response', $response);
            redirect($this->user_type .'/'. $this->viewname . '/' . $pagingid);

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

     public function common_index_old() {

        $searchtext = '';
        $perpage = '';
        $searchtext = $this->input->post('searchtext');
        $sortfield = $this->input->post('sortfield');
        $sortby = $this->input->post('sortby');
        $perpage = $this->input->post('perpage');
        $allflag = $this->input->post('allflag');

        if (!empty($allflag) && ($allflag == 'all' || $allflag == 'changesorting' || $allflag == 'changesearch')) {
            $this->session->unset_userdata('setting_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $config = config_pagination();
        $searchsort_session = $this->session->userdata('setting_sortsearchpage_data');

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

        $fields = array('id', 'start_time', 'end_time');
        $where = '';
        $q_data_all = array(
            "table" => 'chat_shutdowntime',
            "fields" => $fields,
            "wherestring" => $where,
        );
        $data['datalist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

        $q_data_all['offset'] = '';
        $q_data_all['num'] = '';
        $q_data_all['totalrow'] = '1';
        $config['total_rows'] = $this->Common_function_model->getmultiple_tables($q_data_all);

        // ******************************
        $start_no = (!empty($uri_segment) ? $uri_segment  : 0);
        $end_no = (($start_no) + 10);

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
        $data["title"] = "Setting";
        $data["add_link"] = $this->config->item("admin_base_url")."setting/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        $setting_sortsearchpage_data = array(
            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'total_rows' => $config['total_rows']);
        $this->session->set_userdata('setting_sortsearchpage_data', $setting_sortsearchpage_data);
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
      @Description: Function Add New Time details
      @Author: Amee Savaliya
      @Date: 3-3-2020
     */

    public function add_record_get() {

       $data["title"] = "Add Setting";
        $data['main_content'] = "admin/" . $this->viewname . "/add";
        $data['footer_content'] = "admin/" . $this->viewname . "/add_js";
        $this->load->view('admin/include/template', $data);
    }

    /*
      @Description: Function for Insert New Time
      @Author: Amee Savaliya
      @Date: 3-3-2020
     */

    public function insert_data_post() {

        if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') === 'submitForm') {

            $q_data_all = array(
                "table" => 'chat_shutdowntime',
            );
            $setting_data = $this->Common_function_model->getmultiple_tables($q_data_all);

           $data = array(
                    "start_time" => $this->input->post('from_time'),
                    "end_time" => $this->input->post('to_time'),
                    "sub_amount" => $this->input->post('sub_amount'), 
            );
            if(empty($setting_data))
            {
                $inserted_data = $this->Common_function_model->insert($this->table_name, $data);
            }
            else
            {
                $id = $setting_data[0]['id'];
                $condition = "id = ".$id;
                $this->Common_function_model->update($this->table_name, $data,$condition);
            }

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

    /*
      @Description: Get Details of Edit Time
      @Author: Amee Savaliya
      @Date: 25-11-2016
     */

    public function edit_record_get() {

      $data["title"] = "Edit Setting";
      $id = $this->uri->segment(4);

      $match = array('id' => $id);
        //print_r($match); echo"<pre>"; exit;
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

      $data['editRecord'] = $result;
      $data['main_content'] = $this->user_type .'/'. $this->viewname . "/add";
		  $data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
      $this->load->view($this->user_type.'/include/template', $data);
    }   
   
    /*
      @Description: Function for Active and Inactive
      @Author: Amee Savaliya
      @Date: 3-3-2020
     */

    function status_update_post() {
        $id = $this->uri->segment(4);

        $cdata['id'] = $id;
        $cdata['status'] = $this->input->post('status');
        $this->Common_function_model->update($this->table_name,$cdata,array('id'=>$cdata['id']));

        $searchsort_session = $this->session->userdata('setting_sortsearchpage_data');
        if(!empty($searchsort_session['uri_segment']))
            $pagingid = $searchsort_session['uri_segment'];
        else
            $pagingid = 0;
        echo $pagingid;
    }

     /*
      @Description: Function for Bulk action to delete
      @Author: Amee Savaliya
      @Date: 3-3-2020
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
        $searchsort_session = $this->session->userdata('setting_sortsearchpage_data');
        if(!empty($searchsort_session['uri_segment']))
             $pagingid = $searchsort_session['uri_segment'];
        else
             $pagingid = 0;

        echo $pagingid;
    }

     /*
      @Description: Function for Multiple Active and Inactive
      @Author: Amee Savaliya
      @Date: 3-3-2020
     */
    public function ajax_status_all() {
        $array_data = $this->input->post('myarray');
        $cdata['status'] = $this->input->post('status');

        for ($i = 0; $i < count($array_data); $i++) {

            if(!empty($array_data[$i]))
                $this->Common_function_model->update($this->table_name,$cdata, array('id' => $array_data[$i]));
        }
        $searchsort_session = $this->session->userdata('setting_sortsearchpage_data');
        echo $pagingid = !empty($searchsort_session['uri_segment']) ? $searchsort_session['uri_segment'] : 0;
    }

}

?>

