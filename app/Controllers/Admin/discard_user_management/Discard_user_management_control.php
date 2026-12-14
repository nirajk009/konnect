<?php
namespace App\Controllers\Admin\discard_user_management;
use App\Controllers\AdminBaseController;

/*
  @Description: User controller
  @Author: Samkit Kanadia
  @Input:
  @Output:
  @Date: 4-7-2018
 */

class Discard_user_management_control extends AdminBaseController {

    function __construct() {
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        $this->message_session = $this->session->flashdata('message_session');
        check_admin_login();
        $this->viewname   = $this->router->uri->segments[2];
        $this->user_type  = 'admin';
        $this->table_name = 'login_master';
        $this->page_title = $this->lang->line('user_long');
        $this->load->library('excel');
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
            $this->session->unset_userdata('discard_user_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $searchsort_session = $this->session->userdata('discard_user_sortsearchpage_data');
        $config = config_pagination();
        $config['first_link'] = false;
        $config['last_link'] = false;
        $config['num_links'] = 2;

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

        $condition = "lm.id = ".$this->admin_session['id'];

        $user_role = $this->Common_function_model->getmultiple_tables_records("login_master as lm",array("lm.id","lm.role_type"),"","","",$condition);

        $condition = "user_id = ".$this->admin_session['id'];
    
        $user_chapter_forum = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("id","user_id","role_type","chapter_id","forum_id"),"","","",$condition);

        $fields = array(
          'lm.id',
          'lm.role_type as user_type',
          'lm.id as user_id',
          'lm.first_name',
          'lm.last_name',
          'lm.email',
          'lm.status',
          'lm.mobile_primary',
          'lm.profile_photo',
          'lm.role_type',
          'lm.user_badge',
          "fm.name as forum_name",
          "cm.name as chapter_name",
          "cmn.area_name",
          "fm.id as forum_id",
          "cm.id as chapter_id",
          "ui.renewal_wallat_amount"
        );
        $join_tables = array(
            "user_chapter_forum_transaction as ucft"  =>  "ucft.user_id = lm.id",
            "forum_management as fm" =>  "	fm.id = ucft.forum_id",
            "chapter_management as cm" =>  "cm.id = ucft.chapter_id",
            "user_role as usr"  =>  "usr.id = lm.role_type",
            "user_income as ui"  =>  "lm.id = ui.user_id",
            "area_management as cmn"  =>  "lm.area_id = cmn.id"
        );

        $where = 'lm.role_type != 8 and lm.is_deleted = 1';

        if(!empty($user_chapter_forum)){
          if($user_role[0]['role_type'] == 3 || $user_role[0]['role_type'] == 4){
              $where .= " and ucft.chapter_id = ".$user_chapter_forum[0]['chapter_id'];
          }
          else if($user_role[0]['role_type'] == 5 || $user_role[0]['role_type'] == 6){
              $where .= " and ucft.forum_id = ".$user_chapter_forum[0]['forum_id'];
          }
          else if($user_role[0]['role_type'] == 7){
            $where .= " and lm.id = ".$this->admin_session['id'];
          }
        }

        if (!empty($searchtext)) {
            $searchkeyword = mysqli_real_escape_string($this->db->conn_id, (trim(stripslashes($searchtext))));
            $where .= ' and (concat_ws(" ",lm.first_name,lm.last_name) LIKE "%' . $searchkeyword . '%" OR
               lm.unique_code LIKE "%' . $searchkeyword . '%" OR
               fm.name LIKE "%' . $searchkeyword . '%" OR
               cm.name LIKE "%' . $searchkeyword . '%" OR
               usr.name LIKE "%' . $searchkeyword . '%" OR
               lm.email LIKE "%' . $searchkeyword . '%" OR
               lm.mobile_primary LIKE "%' . $searchkeyword . '%" OR
               c.city_name LIKE "%' . $searchkeyword . '%" OR
               concat_ws(" ",lmp.first_name,lmp.last_name) LIKE "%' . $searchkeyword . '%"
            )';
        }

        $q_data_all = array(
            "table" => 'login_master as lm',
            "fields" => $fields,
            "num" => $config['per_page'],
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "offset" => $uri_segment,
            "orderby" => $sortfield,
            "sort" => $sortby,
            "wherestring" => $where,
            "group_by"  =>  "lm.id"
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
        $data["title"] = "User Management";
        $data["add_link"] = $this->config->item("admin_base_url")."user_management/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();

        $user_master_sortsearchpage_data = array(
            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']
        );
            
        $this->session->set_userdata('discard_user_sortsearchpage_data', $user_master_sortsearchpage_data);
        $data['uri_segment'] = $uri_segment;
        if ($this->input->post('result_type') == 'ajax') {
            $this->load->view($this->user_type . '/' . $this->viewname . '/ajax_list', $data);
        } else {
            $data['main_content'] = $this->user_type . '/' . $this->viewname . "/list";
            $data['footer_content'] = $this->user_type . '/' . $this->viewname . "/list_js";
            $this->load->view('admin/include/template', $data);
        }
    }

    public function payment_history_get(){
      $this->renewal_history();
    }

    public function payment_history_post(){
      $this->renewal_history();
    }
     public function renewal_history() {
        $id = $this->uri->segment(4);
        $searchtext = '';
        $perpage = '';
        $searchtext = $this->input->post('searchtext');
        $sortfield = $this->input->post('sortfield');
        $sortby = $this->input->post('sortby');
        $perpage = $this->input->post('perpage');
        $allflag = $this->input->post('allflag');

        if (!empty($allflag) && ($allflag == 'all' || $allflag == 'changesorting' || $allflag == 'changesearch')) {
            $this->session->unset_userdata('payment_history_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $searchsort_session = $this->session->userdata('payment_history_sortsearchpage_data');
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
        $config['base_url'] = site_url($this->user_type . '/' . $this->viewname.'/payment_history/'.$id);
        $config['is_ajax_paging'] = TRUE; // default FALSE
        $config['paging_function'] = 'ajax_paging'; // Your jQuery paging
        if (!empty($allflag) && ($allflag == 'all' || $allflag == 'changesorting' || $allflag == 'changesearch')) {
            $config['uri_segment'] = 0;
            $uri_segment = 0;
        } else {
            $config['uri_segment'] = 5;
            $uri_segment = $this->uri->segment(5);
        }

        $where = 'user_id = '.$id;

        if (!empty($searchtext)) {
            $searchkeyword = mysqli_real_escape_string($this->db->conn_id, (trim(stripslashes($searchtext))));
            $where .= ' and (amount LIKE "%' . $searchkeyword . '%" OR
               expire_date LIKE "%' . $searchkeyword . '%" OR
               created_date LIKE "%' . $searchkeyword . '%"
            )';
        }
        //echo $where; exit;
        $q_data_all = array(
            "table" => 'renew_membership_transaction_history',
            //"fields" => $fields,
            "num" => $config['per_page'],
            //"join_tables" =>  $join_tables,
            //"join_type" =>  "left",
            "offset" => $uri_segment,
            "orderby" => $sortfield,
            "sort" => $sortby,
            "wherestring" => $where,
            //"group_by"  =>  "lm.id"
        );
        $data['datalist'] = $this->Common_function_model->getmultiple_tables($q_data_all);
         //echo $this->db->last_query();  exit;
        // prd($data['datalist']);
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
        $data["title"] = "Payment Renewal History";
        $data["add_link"] = $this->config->item("admin_base_url")."user_management/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        // prd($data);
        $payment_history_sortsearchpage_data = array(

            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']);
            
        $this->session->set_userdata('payment_history_sortsearchpage_data', $payment_history_sortsearchpage_data);
        $data['uri_segment'] = $uri_segment;
        $data['inner_uri'] = '/payment_history/'.$this->uri->segment(4);
        if ($this->input->post('result_type') == 'ajax') {
            $this->load->view($this->user_type . '/' . $this->viewname . '/renewal_ajax_list', $data);
        } else {
            $data['main_content'] = $this->user_type . '/' . $this->viewname . "/renewal_list";
            $data['footer_content'] = $this->user_type . '/' . $this->viewname . "/list_js";
            $this->load->view('admin/include/template', $data);
        }
    }
    /*
      @Description: Function Add New User details
      @Author: Niral Patel
      @Input: -
      @Output: - Renewal payment history
      @Date: 8-4-2021
     */
    public function wallat_history_get(){
      $this->get_wallat_history();
    }

    public function wallat_history_post(){
      $this->get_wallat_history();
    }
     public function get_wallat_history() {
        $id = $this->uri->segment(4);
        $searchtext = '';
        $perpage = '';
        $searchtext = $this->input->post('searchtext');
        $sortfield = $this->input->post('sortfield');
        $sortby = $this->input->post('sortby');
        $perpage = $this->input->post('perpage');
        $allflag = $this->input->post('allflag');

        if (!empty($allflag) && ($allflag == 'all' || $allflag == 'changesorting' || $allflag == 'changesearch')) {
            $this->session->unset_userdata('wallat_history_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $searchsort_session = $this->session->userdata('wallat_history_sortsearchpage_data');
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
        $config['base_url'] = site_url($this->user_type . '/' . $this->viewname.'/wallat_history/'.$id);
        $config['is_ajax_paging'] = TRUE; // default FALSE
        $config['paging_function'] = 'ajax_paging'; // Your jQuery paging
        if (!empty($allflag) && ($allflag == 'all' || $allflag == 'changesorting' || $allflag == 'changesearch')) {
            $config['uri_segment'] = 0;
            $uri_segment = 0;
        } else {
            $config['uri_segment'] = 5;
            $uri_segment = $this->uri->segment(5);
        }

        $where = 'user_id = '.$id;

        if (!empty($searchtext)) {
            $searchkeyword = mysqli_real_escape_string($this->db->conn_id, (trim(stripslashes($searchtext))));
            $where .= ' and (w.amount LIKE "%' . $searchkeyword . '%" OR
               lm.first_name LIKE "%' . $searchkeyword . '%" OR
               lm.last_name LIKE "%' . $searchkeyword . '%" OR
               w.month LIKE "%' . $searchkeyword . '%" OR
               w.year LIKE "%' . $searchkeyword . '%"
            )';
        }
         $fields = array(
          'concat(lm.first_name," ",lm.last_name) as user_name','DATE_FORMAT(w.month, "%M")','w.*'
        );
        $join_tables = array(
            "login_master as lm"  =>  "w.user_id = lm.id",
        );

        //$where = 'lm.role_type != 8 and lm.is_deleted = 0';
        //echo $where; exit;
        $q_data_all = array(
            "table" => 'wallat_transaction_history as w',
            "fields" => $fields,
            "num" => $config['per_page'],
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "offset" => $uri_segment,
            "orderby" => $sortfield,
            "sort" => $sortby,
            "wherestring" => $where,
            //"group_by"  =>  "lm.id"
        );
        $data['datalist'] = $this->Common_function_model->getmultiple_tables($q_data_all);
         //echo $this->db->last_query();  exit;
        // prd($data['datalist']);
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
        $data["title"] = "Wallet History";
        $data["add_link"] = $this->config->item("admin_base_url")."user_management/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        // prd($data);
        $wallat_history_sortsearchpage_data = array(

            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']);
            
        $this->session->set_userdata('wallat_history_sortsearchpage_data', $wallat_history_sortsearchpage_data);
        $data['uri_segment'] = $uri_segment;
        $data['inner_uri'] = '/wallat_history/'.$this->uri->segment(4);
        if ($this->input->post('result_type') == 'ajax') {
            $this->load->view($this->user_type . '/' . $this->viewname . '/wallat_ajax_list', $data);
        } else {
            $data['main_content'] = $this->user_type . '/' . $this->viewname . "/wallat_list";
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
        if($this->user_module['add_module'] == 1){ 
          $data["title"] = "Add User";

          // $fields = array("cm.id","cm.name as chapter_name","sm.city_name as city_name");
          // $join_table = array(
          //   "city_management as sm"  =>  "sm.id = cm.city_id",
          // );
          // $condition = "cm.status = 1";
          // $data["chapter"] = $this->common_function_model->getmultiple_tables_records("chapter_management as cm",$fields,$join_table,"",$condition);

          $fields = array("id","name as chapter_name");
          $condition = "status = 1";
          $data["chapter"] = $this->common_function_model->getmultiple_tables_records("chapter_management",$fields,"","","",$condition,"","","","id","desc");
          //prd( $data["chapter"]);
          $fields = array("id","state_name");
          $condition = "status = 1";
          $data["state"] = $this->common_function_model->getmultiple_tables_records("state_master",$fields,"","","",$condition,"","","","state_name","asc");

          $condition = "id != 1 and id != 8";
          $data["user_role"] = $this->Common_function_model->getmultiple_tables_records("user_role",array("id","name"),"","","",$condition);

          $condition = "status = 1";
          $data["users_list"] = $this->Common_function_model->getmultiple_tables_records("login_master",array("id","first_name","last_name"),"","","",$condition);

          $data['main_content'] = "admin/" . $this->viewname . "/add";
          $data['footer_content'] = "admin/" . $this->viewname . "/add_js";
          $this->load->view('admin/include/template', $data);
      }
    }

     /*
      @Description: Get Details of Edit user
      @Author: Samkit Kanadia
      @Input: - Id of User member whose details want to change
      @Output: - Details of user which id is selected for update
      @Date: 25-11-2016
     */

    public function view_record_get() {
      if($this->user_module['edit_module'] == 1){
        $id = $this->uri->segment(4);
        /*$data['smenu_title'] = $this->lang->line('user_left_menu15');
        $data['submodule'] = $this->lang->line('user_left_ssclient');*/

        $match = array('lm.id' => $id);
        $join_tables = array(
          "user_chapter_forum_transaction as ucft"  =>  "ucft.user_id = lm.id",
          "chapter_management as cm" =>  "cm.id = ucft.chapter_id",
          "forum_management as fm" =>  "fm.id = ucft.forum_id"
        );

        $fields = array(
          "lm.id",
          "lm.first_name",
          "lm.last_name",
          "lm.email",
          "lm.our_team",
          "lm.mobile_primary",
          "lm.mobile_secondary",
          "lm.address",
          "lm.country_id",
          "lm.state_id",
          "lm.city_id",
          "lm.area_id",
          "lm.postcode",
          "lm.dob",
          "lm.anniversary_date ",
          "lm.join_date",
          "lm.expire_date",
          "lm.profile_photo",
          "lm.user_login",
          "ucft.chapter_id as chapter_id",
          "lm.role_type",
          "lm.website",
          "lm.house_no",
          "lm.landmark",
          "lm.pan_number",
          "lm.office_phone",
          "lm.residence_phone",
          "lm.account_name",
          "lm.bank_name",
          "lm.account_number",
          "lm.ifsc_code",
          "lm.branch_name",
          "lm.parent_user",
          "lm.kyc_type",
          "lm.aadharcard_front_image",
          "lm.aadharcard_back_image",
          "lm.user_badge",
          "lm.subscription_amount_paid",
          "ucft.forum_id as forum_id",

        );

        $sq_data_all = array(
            "table" => $this->table_name.' as lm',
            "fields"  =>  $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "condition" => $match
        );
        $result = $this->Common_function_model->getmultiple_tables($sq_data_all);
         // prd($result); exit;
        if(empty($result))
        {
            redirect($this->user_type.'/' . $this->viewname);
        }

        $data['editRecord'] = $result;
        // prd($data['editRecord']);
        $fields = array("id","name as chapter_name");
        $condition = "status = 1";
        $data["chapter"] = $this->common_function_model->getmultiple_tables_records("chapter_management",$fields,"","","",$condition,"","","","id","desc");
        $chapter_id = $result[0]['chapter_id'];

        if(!empty($chapter_id)){
        $fields = array("id","name as forum_name");
        $condition = "status = 1 and chapter_id = ".$chapter_id;
        $data["forum"] = $this->Common_function_model->getmultiple_tables_records("forum_management",$fields,"","","",$condition,"","","","id","desc");
        }
        $condition = "id != 1 and id != 8";
        $data["user_role"] = $this->Common_function_model->getmultiple_tables_records("user_role",array("id","name"),"","","",$condition);

        $fields = array("id","state_name");
        $condition = "status = 1";
        $data["state"] = $this->common_function_model->getmultiple_tables_records("state_master",$fields,"","","",$condition,"","","","state_name","asc");
        $condition = "status = 1";
          $data["users_list"] = $this->Common_function_model->getmultiple_tables_records("login_master",array("id","first_name","last_name"),"","","",$condition);
        $state_id = $result[0]['state_id'];
        $city_id = $result[0]['city_id'];

        if(!empty($state_id)){
          $condition = "state_id = ".$state_id;
          $data['city'] = $this->common_function_model->getmultiple_tables_records("city_management",array("id","city_name"),"","","",$condition,"","","","city_name","asc");
        }

        if(!empty($city_id)){
          $condition = "city_id = ".$city_id;
          $data['area'] = $this->common_function_model->getmultiple_tables_records("area_management",array("id","area_name"),"","","",$condition,"","","","area_name","asc");
        }

        $data['title'] = "Edit User";
        $data['main_content'] = $this->user_type .'/'. $this->viewname . "/view";
        $data['footer_content'] = $this->user_type .'/'. $this->viewname . "/add_js";
        $this->load->view($this->user_type.'/include/template', $data);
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
      if($this->user_module['edit_module'] == 1){
        $id = $this->uri->segment(4);
        /*$data['smenu_title'] = $this->lang->line('user_left_menu15');
        $data['submodule'] = $this->lang->line('user_left_ssclient');*/

        $match = array('lm.id' => $id);
        $join_tables = array(
          "user_chapter_forum_transaction as ucft"  =>  "ucft.user_id = lm.id",
          "chapter_management as cm" =>  "cm.id = ucft.chapter_id",
          "forum_management as fm" =>  "fm.id = ucft.forum_id"
        );

        $fields = array(
          "lm.id",
          "lm.first_name",
          "lm.last_name",
          "lm.email",
          "lm.our_team",
          "lm.mobile_primary",
          "lm.mobile_secondary",
          "lm.address",
          "lm.country_id",
          "lm.state_id",
          "lm.city_id",
          "lm.area_id",
          "lm.postcode",
          "lm.dob",
          "lm.anniversary_date ",
		      "lm.join_date",
          "lm.expire_date",
          "lm.profile_photo",
          "lm.user_login",
          "ucft.chapter_id as chapter_id",
          "lm.role_type",
          "lm.website",
          "lm.house_no",
          "lm.landmark",
          "lm.pan_number",
          "lm.office_phone",
          "lm.residence_phone",
          "lm.account_name",
          "lm.bank_name",
          "lm.account_number",
          "lm.ifsc_code",
          "lm.branch_name",
          "lm.parent_user",
          "lm.kyc_type",
          "lm.aadharcard_front_image",
          "lm.aadharcard_back_image",
          "lm.user_badge",
          "lm.subscription_amount_paid",
          "ucft.forum_id as forum_id",

        );

        $sq_data_all = array(
            "table" => $this->table_name.' as lm',
            "fields"  =>  $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "condition" => $match
        );
        $result = $this->Common_function_model->getmultiple_tables($sq_data_all);
		     // prd($result); exit;
        if(empty($result))
        {
            redirect($this->user_type.'/' . $this->viewname);
        }

        $data['editRecord'] = $result;
        // prd($data['editRecord']);
        $fields = array("id","name as chapter_name");
        $condition = "status = 1";
        $data["chapter"] = $this->common_function_model->getmultiple_tables_records("chapter_management",$fields,"","","",$condition,"","","","id","desc");
        $chapter_id = $result[0]['chapter_id'];

        if(!empty($chapter_id)){
        $fields = array("id","name as forum_name");
        $condition = "status = 1 and chapter_id = ".$chapter_id;
        $data["forum"] = $this->Common_function_model->getmultiple_tables_records("forum_management",$fields,"","","",$condition,"","","","id","desc");
        }
        $condition = "id != 1 and id != 8";
        $data["user_role"] = $this->Common_function_model->getmultiple_tables_records("user_role",array("id","name"),"","","",$condition);

        $fields = array("id","state_name");
        $condition = "status = 1";
        $data["state"] = $this->common_function_model->getmultiple_tables_records("state_master",$fields,"","","",$condition,"","","","state_name","asc");
        $condition = "status = 1";
          $data["users_list"] = $this->Common_function_model->getmultiple_tables_records("login_master",array("id","first_name","last_name"),"","","",$condition);
        $state_id = $result[0]['state_id'];
        $city_id = $result[0]['city_id'];

        if(!empty($state_id)){
          $condition = "state_id = ".$state_id;
          $data['city'] = $this->common_function_model->getmultiple_tables_records("city_management",array("id","city_name"),"","","",$condition,"","","","city_name","asc");
        }

        if(!empty($city_id)){
          $condition = "city_id = ".$city_id;
          $data['area'] = $this->common_function_model->getmultiple_tables_records("area_management",array("id","area_name"),"","","",$condition,"","","","area_name","asc");
        }

        $data['title'] = "Edit User";
        $data['main_content'] = $this->user_type .'/'. $this->viewname . "/add";
        $data['footer_content'] = $this->user_type .'/'. $this->viewname . "/add_js";
        $this->load->view($this->user_type.'/include/template', $data);
      }
    }

    /*
      @Description: Function for Active and Inactive By Admin
      @Author: Samkit Kanadia
      @Date: 4-7-2018
     */

    function status_update_post() {
      if($this->user_module['change_status'] == 1){
        $id = $this->uri->segment(4);
        
        $cdata['id'] = $id;
        $cdata['status'] = $this->input->post('status');
        $this->Common_function_model->update($this->table_name,$cdata,array('id'=>$cdata['id']));

        $searchsort_session = $this->session->userdata('discard_user_sortsearchpage_data');
        if(!empty($searchsort_session['uri_segment']))
            $pagingid = $searchsort_session['uri_segment'];
        else
            $pagingid = 0;
        echo $pagingid;
      }
    }

     /*
      @Description: Function for Bulk action to delete user
      @Author: Samkit Kanadia
      @Date: 4-7-2018
     */
      public function ajax_delete_all_post() {
      
      if($this->user_module['delete_module'] == 1){
        $id = $this->input->post('single_remove_id');
        if (!empty($id)) {

            $user_data = array(
                    "is_deleted"=> 1,
                    "modified_by" => $this->admin_session['id'],
                    "modified_at" => date('Y-m-d H:i:s'),
                   
                );

            $this->Common_function_model->update('login_master', $user_data, array('id' =>$id));

            $condition = "l.id = ".$id;
               
            $user = $this->Common_function_model->getmultiple_tables_records("login_master as l",array("l.id","l.first_name","l.last_name","l.email","l.role_type","l.status","l.is_deleted","l.expire_date","l.parent_user"),'',"","",$condition,"","","","","","");
            //pr($user);
            $uicondition = "user_id = ".$id;
            $uidata["my_points"] = 0;
            $uidata["total_percentage"] = 0;
            $uidata["member_percentage"] = 0;
            $uidata["increase_percentage"] = 0;
            $uidata["renewal_wallat_amount"] = 0;
            $uidata["updated_by"] = $this->admin_session['id'];
            $uidata["updated_date"] = date('Y-m-d H:i:s');

            //pr($uidata);
             //update user income
            $this->Common_function_model->update("user_income", $uidata,$uicondition);
            //entire heirarchy will be upper heirarchy under
            $parent_user = $user[0]['parent_user'];
            //update user data
            $u_data = array(
                    "parent_user"=> $user[0]['parent_user'],
                    "modified_at" => date('Y-m-d H:i:s'),
                   
                );
            //pr($u_data);exit;
            $this->Common_function_model->update('login_master', $u_data, array('parent_user' =>$id));
            unset($id);
        }

        $array_data = $this->input->post('myarray');

        if(!empty($array_data))
        {
            for ($i = 0; $i < count($array_data); $i++)
            {
                if(!empty($array_data[$i]))
                {
                     
                      $user_data = array(
                                "is_deleted"=> 1,
                                "modified_by" => $this->admin_session['id'],
                                "modified_at" => date('Y-m-d H:i:s'),
                               
                            );

                        $this->Common_function_model->update('login_master', $user_data, array('id' =>$array_data[$i]));
                
                }

            }
        }
        $searchsort_session = $this->session->userdata('discard_user_sortsearchpage_data');
        if(!empty($searchsort_session['uri_segment']))
             $pagingid = $searchsort_session['uri_segment'];
        else
             $pagingid = 0;

        echo $pagingid;
      }
    }
    public function ajax_restore_all_post() {
        $user_ids = (array) $this->input->post('myarray');
        $single_id = (int) $this->input->post('single_remove_id');
        if ($single_id > 0) {
            $user_ids[] = $single_id;
        }

        $user_ids = array_unique(array_filter(array_map('intval', $user_ids)));
        foreach ($user_ids as $user_id) {
            $users = $this->Common_function_model->getmultiple_tables_records(
                'login_master',
                array('id', 'parent_user'),
                '', '', '',
                'id = '.$user_id.' and is_deleted = 1'
            );
            if (empty($users)) {
                continue;
            }

            $this->Common_function_model->update('login_master', array(
                'is_deleted' => 0,
                'status' => 1,
                'modified_by' => $this->admin_session['id'],
                'modified_at' => date('Y-m-d H:i:s')
            ), array('id' => $user_id));

            $this->Common_function_model->update_partnership_level($user_id);
            $this->Common_function_model->update_bonus_percentage((int) $users[0]['parent_user']);
        }
        $searchsort_session = $this->session->userdata('discard_user_sortsearchpage_data');
        if(!empty($searchsort_session['uri_segment']))
             $pagingid = $searchsort_session['uri_segment'];
        else
             $pagingid = 0;

        echo json_encode($pagingid);
    }
    public function ajax_delete_all_old_post() {
      
      if($this->user_module['delete_module'] == 1){
        $id = $this->input->post('single_remove_id');
        if (!empty($id)) {

            // Delete user
            $this->Common_function_model->delete($this->table_name,array('id' => $id));

            // Delete user chapter transaction
            $this->Common_function_model->delete("user_chapter_forum_transaction",array('user_id' => $id));

            // Delete user business
            $this->Common_function_model->delete("user_business_management",array('user_id' => $id));

            // Delete business photos
            $this->Common_function_model->delete("user_business_photos",array('user_id' => $id));

            // Delete business products and its photos
            $condition = "ubm.user_id = ".$id;

            $user_biz_products = $this->Common_function_model->getmultiple_tables_records("user_business_products as ubm",array("ubm.id"),"","","",$condition);

         //   pr($user_biz_products); exit;

            if(!empty($user_biz_products))
            {
                for ($i = 0; $i < count($user_biz_products); $i++)
                {
                    if(!empty($user_biz_products[$i]))
                    {
                        $this->Common_function_model->delete("user_business_products_photos",array('product_id' => $user_biz_products[$i]['id']));
                    }

                }
            }

            $this->Common_function_model->delete("user_business_products",array('user_id' => $id));
            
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

                /*     // Delete user chapter transaction
                    $this->Common_function_model->delete("user_chapter_forum_transaction",array('user_id' => $array_data[$i]));

                    // Delete user business
                    $this->Common_function_model->delete("user_business_management",array('user_id' => $array_data[$i]));

                    // Delete business photos
                    $this->Common_function_model->delete("user_business_photos",array('user_id' => $array_data[$i]));

                    // Delete business products and its photos
                    $condition = "ubm.user_id = ".$array_data[$i];

                    $user_biz_products_blk = $this->Common_function_model->getmultiple_tables_records("user_business_products as ubm",array("ubm.id"),"","","",$condition);

                //   pr($user_biz_products); exit;

                    if(!empty($user_biz_products_blk))
                    {
                        for ($i = 0; $i < count($user_biz_products_blk); $i++)
                        {
                            if(!empty($user_biz_products_blk[$i]))
                            {
                                $this->Common_function_model->delete("user_business_products_photos",array('product_id' => $user_biz_products_blk[$i]['id']));
                            }

                        }
                    }

                    $this->Common_function_model->delete("user_business_products",array('user_id' => $array_data[$i]));
                    */
                }

            }
        }
        $searchsort_session = $this->session->userdata('discard_user_sortsearchpage_data');
        if(!empty($searchsort_session['uri_segment']))
             $pagingid = $searchsort_session['uri_segment'];
        else
             $pagingid = 0;

        echo $pagingid;
      }
    }

    public function checkemail_post(){
      $user_id = $this->input->post("user_id");
      $email = $this->input->post("email");

      $condition = "email like '".$email."'";
      if(!empty($user_id)){
        $condition .= " and id != ".$user_id;
      }
      $check = $this->Common_function_model->getmultiple_tables_records("login_master",array("id"),"","","",$condition);

      if(!empty($check)){
        echo "1";
      }
      else{
        echo "0";
      }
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
            $email = $this->input->post('email');
            $user_id = $this->input->post('user_id');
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
            // echo $message;
            // exit;
            return true;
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
      if($this->user_module['change_status'] == 1){
        $array_data = $this->input->post('myarray');
        $cdata['status'] = $this->input->post('status');

        for ($i = 0; $i < count($array_data); $i++) {

            if(!empty($array_data[$i]))
                $this->Common_function_model->update($this->table_name,$cdata, array('id' => $array_data[$i]));
        }
        $searchsort_session = $this->session->userdata('discard_user_sortsearchpage_data');
        echo $pagingid = !empty($searchsort_session['uri_segment']) ? $searchsort_session['uri_segment'] : 0;
      }
    }

    public function get_city_get(){
      $state_id = $this->input->get('state_id');

      $condition = "state_id = ".$state_id;
      $city = $this->common_function_model->getmultiple_tables_records("city_management",array("id","city_name"),"","","",$condition,"","","","city_name","asc");

      $html = '<option value="">Select City</option>';
      if(!empty($city)){
        foreach($city as $val){
          $html .= "<option value='".$val['id']."'>".ucwords($val['city_name'])."</option>";
        }
      }
      echo $html;
    }

    public function get_area_get(){
      $state_id = $this->input->get('city_id');

      $condition = "city_id = ".$state_id;
      $city = $this->common_function_model->getmultiple_tables_records("area_management",array("id","area_name"),"","","",$condition,"","","","area_name","asc");

      $html = '<option value="" >Select Area</option>';
      if(!empty($city)){
        foreach($city as $val){
          $html .= "<option value='".$val['id']."'>".ucwords($val['area_name'])."</option>";
        }
      }
      echo $html;
    }

    public function get_forum_get(){
      //echo "here"; exit;
      $chapter_id = $this->input->get('chapter_id');

      $condition = "chapter_id = ".$chapter_id;
      $city = $this->common_function_model->getmultiple_tables_records("forum_management",array("id","name"),"","","",$condition);

      $html = '<option value="" >Select Circle</option>';
      if(!empty($city)){
        foreach($city as $val){
          $html .= "<option value='".$val['id']."'>".ucwords($val['name'])."</option>";
        }
      }
      echo $html;
    }

    public function remove_image_get(){
      $id = $this->input->get("id");

      $condition = "id = ".$id;
      $profile_photo = $this->Common_function_model->getmultiple_tables_records("login_master",array("profile_photo"),"","","",$condition);

      if(!empty($profile_photo) && !empty($profile_photo[0]["profile_photo"]))

        $big = $this->config->item("user_pic_big_path");
        $thumb = $this->config->item("user_pic_thumb_path");
        if(file_exists($big.$profile_photo[0]["profile_photo"])){
          unlink($big.$profile_photo[0]["profile_photo"]);
        }
        if(file_exists($thumb.$profile_photo[0]["profile_photo"])){
          unlink($thumb.$profile_photo[0]["profile_photo"]);
        }

        $this->Common_function_model->update("login_master",array("profile_photo"=>""),"id = ".$id);

    }

    public function import_user_post(){

        if(isset($_FILES["file"]["name"]))
        {
          $path = $_FILES["file"]["tmp_name"];
          $object = PHPExcel_IOFactory::load($path);
          foreach($object->getWorksheetIterator() as $worksheet)
          {
            $highestRow = $worksheet->getHighestRow();
            $highestColumn = $worksheet->getHighestColumn();
            for($row=5; $row<=$highestRow; $row++)
            {
                $first_name = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
                $last_name = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
                $email = $worksheet->getCellByColumnAndRow(3, $row)->getValue();
                $role_type = $worksheet->getCellByColumnAndRow(4, $row)->getValue();
                $chapter_id = $worksheet->getCellByColumnAndRow(5, $row)->getValue();
                $forum_id = $worksheet->getCellByColumnAndRow(6, $row)->getValue();
                $mobile = $worksheet->getCellByColumnAndRow(7, $row)->getValue();
                $password = $this->Common_function_model->encrypt_script($worksheet->getCellByColumnAndRow(8, $row)->getValue());
                $address = $worksheet->getCellByColumnAndRow(9, $row)->getValue();
                $state = $worksheet->getCellByColumnAndRow(10, $row)->getValue();
                $city = $worksheet->getCellByColumnAndRow(11, $row)->getValue();
                $area = $worksheet->getCellByColumnAndRow(12, $row)->getValue();
                $postal_code = $worksheet->getCellByColumnAndRow(13, $row)->getValue();
                $dob = $worksheet->getCellByColumnAndRow(14, $row)->getValue();
                $anniversary_date = $worksheet->getCellByColumnAndRow(15, $row)->getValue();
                $join_date = $worksheet->getCellByColumnAndRow(16, $row)->getValue();

              $data = array(
                'first_name'  => $first_name,
                'last_name'  => $last_name,
                'email'  => $email,
                'role_type'  => $role_type,
                'mobile_primary'  => $mobile,
                'password'  => $password,                
                'address'   => $address,
                'state_id' => $state,
                'city_id'    => $city,
                'area_id' => $area,
                'postcode'  => $postal_code,
                'dob'  => (!empty($dob)?date("Y-m-d",strtotime($dob)):NULL),
                'anniversary_date'  => (!empty($anniversary_date)?date("Y-m-d",strtotime($anniversary_date)):NULL),
                'join_date'   => (!empty($join_date)?date("Y-m-d",strtotime($join_date)):NULL),
                'status' => 1
              );
              //pr($data);
            $inserted_data = $this->Common_function_model->insert($this->table_name, $data);
            //echo $this->db->last_query();
            //echo $inserted_data;

              $user_chapter_forum = array(
                  "user_id"   =>  $inserted_data,
                  "chapter_id"  =>  ($role_type != 2) ? $chapter_id : 0,
                  "forum_id"  =>  ($role_type != 2) ? $forum_id : 0,
                  "role_type" =>  $role_type,
                );

              $this->common_function_model->insert("user_chapter_forum_transaction",$user_chapter_forum);
            }
          }
           
           echo 'Data Imported successfully';
        }       
    }
    public function renew_membership_post()
    {
      $user_id = $this->input->post("renew_user_id");
      $renew_amount = $this->input->post("renew_amount");
      $year = $this->input->post("year");
      $wallat_amount = $this->input->post("wallat_amount");
      $renew_amount_original = $this->input->post("renew_amount_original");

      $this->Common_function_model->update("login_master",array("status"=>"1","expire_date"=>date('Y-m-d', strtotime('+'.$year.' year'))),"id =".$user_id);

      $this->Common_function_model->update("user_income",array("renewal_wallat_amount"=>''),"user_id =".$user_id);

        //----------------------------------------------------------
        $user_points = get_points('7','points');
        //update to point history
        $point_data = array(
            "point_type_id" => 7,
            "user_id" => $user_id,
            "user_points"=> $user_points*$year,
            "created_date" => date('Y-m-d H:i:s'),
            "created_by"   => $this->admin_session['id'],
           
        );

        $point_inserted_data = $this->Common_function_model->insert('points_transaction_history', $point_data);
        //------------------------------------------------
        //update total points
        $condition = "user_id = ".$user_id;
        $carray_upoint_val = $this->Common_function_model->getmultiple_tables_records("user_income",array("user_id,my_points"),"","","",$condition,"","","","created_date","asc");

        $uicondition = "user_id = ".$user_id;
        
        $uidata["my_points"] = $carray_upoint_val[0]['my_points']+($user_points*$year);
        //update user income
        $this->Common_function_model->update("user_income", $uidata,$uicondition);
        //update renew history
        $thumb_dir = $this->config->item('renew_image_thumb_path');
        $bgImgPath = $this->config->item('renew_image_big_path');
        $this->load->model('Imageupload_model');
        $renew_image = '';
        if (!empty($_FILES['file']['name'])) {
           $uploadFile = 'file';
           $thumb = "thumb";
           $hiddenImage = '';
           $small_image_size = array(
           array(
               'imagepath' => $thumb_dir,
               'width' => $this->config->item("user_thumb_image_width"),
               'Height' => $this->config->item("user_thumb_image_height")
           ));
           $image_name1 = $this->Imageupload_model->uploadBigImage($uploadFile, $bgImgPath, $thumb, $hiddenImage, $small_image_size, TRUE);
           if (!empty($image_name1)) {
               $renew_image = $image_name1;
           }
        }
        $renewal_data = array(
            "user_id" => $user_id,
            "membership_fees" => $renew_amount_original*$year,
            "used_wallet_amount" => $wallat_amount,
            "amount" => $renew_amount,
            "renew_image" => $renew_image,
            "expire_date"=>date('Y-m-d', strtotime('+1 year')),
            "created_date" => date('Y-m-d H:i:s'),
            "created_by"   => $this->admin_session['id'],
           
        );

        $point_inserted_data = $this->Common_function_model->insert('renew_membership_transaction_history', $renewal_data);

        $response = array(
                        "status" => $this->lang->line('message_type_success'),
                        "message" => $this->lang->line('common_add_success_msg')
                    );
        $this->session->set_flashdata('response', $response);
        redirect($this->user_type.'/'.$this->viewname);
    }
    public function dashboard_get()
    {
      $id = $this->uri->segment(4);
      $match = array('lm.id' => $id);
        $join_tables = array(
          "user_chapter_forum_transaction as ucft"  =>  "ucft.user_id = lm.id",
          "chapter_management as cm" =>  "cm.id = ucft.chapter_id",
          "forum_management as fm" =>  "fm.id = ucft.forum_id"
        );

        $fields = array(
          "lm.id",
          "lm.first_name",
          "lm.last_name",
          "lm.email",
          "lm.our_team",
          "lm.mobile_primary",
          "lm.mobile_secondary",
          "lm.address",
          "lm.country_id",
          "lm.state_id",
          "lm.city_id",
          "lm.area_id",
          "lm.postcode",
          "lm.dob",
          "lm.anniversary_date ",
          "lm.join_date",
          "lm.expire_date",
          "lm.profile_photo",
          "lm.user_login",
          "ucft.chapter_id as chapter_id",
          "lm.role_type",
          "lm.website",
          "lm.house_no",
          "lm.landmark",
          "lm.pan_number",
          "lm.office_phone",
          "lm.residence_phone",
          "lm.account_name",
          "lm.bank_name",
          "lm.account_number",
          "lm.ifsc_code",
          "lm.branch_name",
          "lm.parent_user",
          "lm.kyc_type",
          "lm.aadharcard_front_image",
          "lm.aadharcard_back_image",
          "lm.user_badge",
          "lm.subscription_amount_paid",
          "ucft.forum_id as forum_id",

        );

        $sq_data_all = array(
            "table" => $this->table_name.' as lm',
            "fields"  =>  $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "condition" => $match
        );
        $result = $this->Common_function_model->getmultiple_tables($sq_data_all);
       // pr($result);exit;

        $data['editRecord'] = $result;
      
      $fields = array("id","name as chapter_name");
      $condition = "status = 1";
      $data["chapter"] = $this->common_function_model->getmultiple_tables_records("chapter_management",$fields,"","","",$condition,"","","","id","desc");
      //prd( $data["chapter"]);
      $fields = array("id","state_name");
      $condition = "status = 1";
      $data["state"] = $this->common_function_model->getmultiple_tables_records("state_master",$fields,"","","",$condition,"","","","state_name","asc");

      $condition = "id != 1 and id != 8";
      $data["user_role"] = $this->Common_function_model->getmultiple_tables_records("user_role",array("id","name"),"","","",$condition);

      $condition = "status = 1";
      $data["users_list"] = $this->Common_function_model->getmultiple_tables_records("login_master",array("id","first_name","last_name"),"","","",$condition);

      //GET USER INCOME DATA
      $condition = "user_id = ".$id;
      $data['user_income'] = $this->Common_function_model->getmultiple_tables_records("user_income",array("user_id,my_points,total_percentage,member_percentage,bonus_percentage,increase_percentage,total_income,paid_amount,outstanding_amount,renewal_wallat_amount"),"","","",$condition,"","","","created_date","asc");

      //GET USER Trasection DATA
      $condition = "from_user_id  = ".$id." and business_type = 1";
      $data['referral_given_amount'] = $this->Common_function_model->getmultiple_tables_records("business_payment_transaction",array("sum(amount) as amount"),"","","",$condition,"","","","created_date","asc");
      //GET USER Trasection DATA
      $condition = "to_user_id  = ".$id." and business_type = 1";
      $data['referral_received_amount'] = $this->Common_function_model->getmultiple_tables_records("business_payment_transaction",array("sum(amount) as amount"),"","","",$condition,"","","","created_date","asc");
      //GET USER Trasection DATA
      $condition = "from_user_id  = ".$id." and business_type = 2";
      $data['business_given_amount'] = $this->Common_function_model->getmultiple_tables_records("business_payment_transaction",array("sum(amount) as amount"),"","","",$condition,"","","","created_date","asc");
      //GET USER Trasection DATA
      $condition = "to_user_id  = ".$id." and business_type = 2";
      $data['business_received_amount'] = $this->Common_function_model->getmultiple_tables_records("business_payment_transaction",array("sum(amount) as amount"),"","","",$condition,"","","","created_date","asc");
      //GET USER Trasection DATA
      $condition = "from_user_id  = ".$id." and business_type = 3";
      $data['eye_to_eye'] = $this->Common_function_model->getmultiple_tables_records("business_payment_transaction",array("count(*) as total"),"","","",$condition,"","","","created_date","asc");

      //GET USER Trasection DATA
      $condition = "created_by  = ".$id." and role_type = 8";
      $data['visitor_count'] = $this->Common_function_model->getmultiple_tables_records("login_master",array("count(*) as total"),"","","",$condition,"","","","created_date","asc");

$type=1;
      if($type == 1){
        $from =  date('Y-m-d', strtotime('today - 7 days'));
      }
      else if($type == 2){
        $from =  date('Y-m-d', strtotime('today - 30 days'));
      }
      else if($type == 3){
        $from =  date('Y-m-d', strtotime('today - 90 days'));
      }
      else if($type == 4){
        $from =  '0000-00-00';
      }
      $to = date("Y-m-d");
      //week
      $from =  date('Y-m-d', strtotime('today - 7 days'));
      // Eyetoeye
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and created_by = ".$id;
        $eyetoeye = $this->Common_function_model->getmultiple_tables_records("business_eyetoeye_transaction",array("count(id) as total"),"","","",$condition);

        // Visitors
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and created_by = ".$id." and role_type = 8 and is_deleted = 0";
        $visitors = $this->Common_function_model->getmultiple_tables_records("login_master",array("count(id) as total"),"","","",$condition);

        // Meetings
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and user_id = ".$id;
        $meetings = $this->Common_function_model->getmultiple_tables_records("meeting_invite_users",array("count(id) as total"),"","","",$condition);

        // ReferralsGiven
        $condition = "DATE(brt.created_date) >='".$from."' and DATE(brt.created_date) <= '".$to."' and bpt.from_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = brt.business_payment_id",
        );
        $referral_given = $this->Common_function_model->getmultiple_tables_records("business_refferal_transaction as brt",array("count(brt.id) as total"),$join_tables,"left","",$condition);

        // ReferralsReceived
        $condition = "DATE(brt.created_date) >='".$from."' and DATE(brt.created_date) <= '".$to."' and bpt.to_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = brt.business_payment_id",
        );
        $referral_received = $this->Common_function_model->getmultiple_tables_records("business_refferal_transaction as brt",array("count(brt.id) as total"),$join_tables,"left","",$condition);

        // BusinessGiven
        $condition = "DATE(bbt.created_date) >='".$from."' and DATE(bbt.created_date) <= '".$to."' and bpt.from_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = bbt.business_payment_id",
        );
        $business_given = $this->Common_function_model->getmultiple_tables_records("business_business_transaction as bbt",array("count(bbt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);
        // BusinessReceived
        $condition = "DATE(bbt.created_date) >='".$from."' and DATE(bbt.created_date) <= '".$to."' and bpt.to_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = bbt.business_payment_id",
        );
        $business_received = $this->Common_function_model->getmultiple_tables_records("business_business_transaction as bbt",array("count(bbt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);
        //pr($business_received); exit;

        $business_given_amount = explode(',', $business_given[0]['business_amount']);
        $business_given_sum = array_sum($business_given_amount);

        $business_received_amount = explode(',', $business_received[0]['business_amount']);
        $business_received_sum = array_sum($business_received_amount);

        $data["week_eyetoeye"]          =  !empty($eyetoeye) ? $eyetoeye[0]['total'] : 0;
        $data["week_visitors"]          =  !empty($visitors) ? $visitors[0]['total'] : 0;
        $data["week_referral_given"]    =  !empty($referral_given) ? $referral_given[0]['total'] : 0;
        $data["week_referral_received"] =  !empty($referral_received) ? $referral_received[0]['total'] : 0;
        $data["week_business_given"]     =  !empty($business_given) ? "Ã¢â€šÂ¹ " .$business_given_sum : "Ã¢â€šÂ¹  0";
        $data["week_business_received"]  =  !empty($business_received) ? "Ã¢â€šÂ¹ " .$business_received_sum : "Ã¢â€šÂ¹ 0";

        //onemonth
      $from =  date('Y-m-d', strtotime('today - 30 days'));
      // Eyetoeye
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and created_by = ".$id;
        $eyetoeye = $this->Common_function_model->getmultiple_tables_records("business_eyetoeye_transaction",array("count(id) as total"),"","","",$condition);

        // Visitors
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and created_by = ".$id." and role_type = 8 and is_deleted = 0";
        $visitors = $this->Common_function_model->getmultiple_tables_records("login_master",array("count(id) as total"),"","","",$condition);

        // Meetings
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and user_id = ".$id;
        $meetings = $this->Common_function_model->getmultiple_tables_records("meeting_invite_users",array("count(id) as total"),"","","",$condition);

        // ReferralsGiven
        $condition = "DATE(brt.created_date) >='".$from."' and DATE(brt.created_date) <= '".$to."' and bpt.from_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = brt.business_payment_id",
        );
        $referral_given = $this->Common_function_model->getmultiple_tables_records("business_refferal_transaction as brt",array("count(brt.id) as total"),$join_tables,"left","",$condition);

        // ReferralsReceived
        $condition = "DATE(brt.created_date) >='".$from."' and DATE(brt.created_date) <= '".$to."' and bpt.to_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = brt.business_payment_id",
        );
        $referral_received = $this->Common_function_model->getmultiple_tables_records("business_refferal_transaction as brt",array("count(brt.id) as total"),$join_tables,"left","",$condition);

        // BusinessGiven
        $condition = "DATE(bbt.created_date) >='".$from."' and DATE(bbt.created_date) <= '".$to."' and bpt.from_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = bbt.business_payment_id",
        );
        $business_given = $this->Common_function_model->getmultiple_tables_records("business_business_transaction as bbt",array("count(bbt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);
        // BusinessReceived
        $condition = "DATE(bbt.created_date) >='".$from."' and DATE(bbt.created_date) <= '".$to."' and bpt.to_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = bbt.business_payment_id",
        );
        $business_received = $this->Common_function_model->getmultiple_tables_records("business_business_transaction as bbt",array("count(bbt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);
        //pr($business_received); exit;

        $business_given_amount = explode(',', $business_given[0]['business_amount']);
        $business_given_sum = array_sum($business_given_amount);

        $business_received_amount = explode(',', $business_received[0]['business_amount']);
        $business_received_sum = array_sum($business_received_amount);

        $data["onemonth_eyetoeye"]          =  !empty($eyetoeye) ? $eyetoeye[0]['total'] : 0;
        $data["onemonth_visitors"]          =  !empty($visitors) ? $visitors[0]['total'] : 0;
        $data["onemonth_referral_given"]    =  !empty($referral_given) ? $referral_given[0]['total'] : 0;
        $data["onemonth_referral_received"] =  !empty($referral_received) ? $referral_received[0]['total'] : 0;
        $data["onemonth_business_given"]     =  !empty($business_given) ? "Ã¢â€šÂ¹ " .$business_given_sum : "Ã¢â€šÂ¹  0";
        $data["onemonth_business_received"]  =  !empty($business_received) ? "Ã¢â€šÂ¹ " .$business_received_sum : "Ã¢â€šÂ¹ 0";

        //threemonth
      $from =  date('Y-m-d', strtotime('today - 90 days'));
      // Eyetoeye
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and created_by = ".$id;
        $eyetoeye = $this->Common_function_model->getmultiple_tables_records("business_eyetoeye_transaction",array("count(id) as total"),"","","",$condition);

        // Visitors
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and created_by = ".$id." and role_type = 8 and is_deleted = 0";
        $visitors = $this->Common_function_model->getmultiple_tables_records("login_master",array("count(id) as total"),"","","",$condition);

        // Meetings
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and user_id = ".$id;
        $meetings = $this->Common_function_model->getmultiple_tables_records("meeting_invite_users",array("count(id) as total"),"","","",$condition);

        // ReferralsGiven
        $condition = "DATE(brt.created_date) >='".$from."' and DATE(brt.created_date) <= '".$to."' and bpt.from_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = brt.business_payment_id",
        );
        $referral_given = $this->Common_function_model->getmultiple_tables_records("business_refferal_transaction as brt",array("count(brt.id) as total"),$join_tables,"left","",$condition);

        // ReferralsReceived
        $condition = "DATE(brt.created_date) >='".$from."' and DATE(brt.created_date) <= '".$to."' and bpt.to_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = brt.business_payment_id",
        );
        $referral_received = $this->Common_function_model->getmultiple_tables_records("business_refferal_transaction as brt",array("count(brt.id) as total"),$join_tables,"left","",$condition);

        // BusinessGiven
        $condition = "DATE(bbt.created_date) >='".$from."' and DATE(bbt.created_date) <= '".$to."' and bpt.from_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = bbt.business_payment_id",
        );
        $business_given = $this->Common_function_model->getmultiple_tables_records("business_business_transaction as bbt",array("count(bbt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);
        // BusinessReceived
        $condition = "DATE(bbt.created_date) >='".$from."' and DATE(bbt.created_date) <= '".$to."' and bpt.to_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = bbt.business_payment_id",
        );
        $business_received = $this->Common_function_model->getmultiple_tables_records("business_business_transaction as bbt",array("count(bbt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);
        //pr($business_received); exit;

        $business_given_amount = explode(',', $business_given[0]['business_amount']);
        $business_given_sum = array_sum($business_given_amount);

        $business_received_amount = explode(',', $business_received[0]['business_amount']);
        $business_received_sum = array_sum($business_received_amount);

        $data["threemonth_eyetoeye"]          =  !empty($eyetoeye) ? $eyetoeye[0]['total'] : 0;
        $data["threemonth_visitors"]          =  !empty($visitors) ? $visitors[0]['total'] : 0;
        $data["threemonth_referral_given"]    =  !empty($referral_given) ? $referral_given[0]['total'] : 0;
        $data["threemonth_referral_received"] =  !empty($referral_received) ? $referral_received[0]['total'] : 0;
        $data["threemonth_business_given"]     =  !empty($business_given) ? "Ã¢â€šÂ¹ " .$business_given_sum : "Ã¢â€šÂ¹  0";
        $data["threemonth_business_received"]  =  !empty($business_received) ? "Ã¢â€šÂ¹ " .$business_received_sum : "Ã¢â€šÂ¹ 0";

        //lifetime
      $from =  '0000-00-00';
      // Eyetoeye
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and created_by = ".$id;
        $eyetoeye = $this->Common_function_model->getmultiple_tables_records("business_eyetoeye_transaction",array("count(id) as total"),"","","",$condition);

        // Visitors
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and created_by = ".$id." and role_type = 8 and is_deleted = 0";
        $visitors = $this->Common_function_model->getmultiple_tables_records("login_master",array("count(id) as total"),"","","",$condition);

        // Meetings
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and user_id = ".$id;
        $meetings = $this->Common_function_model->getmultiple_tables_records("meeting_invite_users",array("count(id) as total"),"","","",$condition);

        // ReferralsGiven
        $condition = "DATE(brt.created_date) >='".$from."' and DATE(brt.created_date) <= '".$to."' and bpt.from_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = brt.business_payment_id",
        );
        $referral_given = $this->Common_function_model->getmultiple_tables_records("business_refferal_transaction as brt",array("count(brt.id) as total"),$join_tables,"left","",$condition);

        // ReferralsReceived
        $condition = "DATE(brt.created_date) >='".$from."' and DATE(brt.created_date) <= '".$to."' and bpt.to_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = brt.business_payment_id",
        );
        $referral_received = $this->Common_function_model->getmultiple_tables_records("business_refferal_transaction as brt",array("count(brt.id) as total"),$join_tables,"left","",$condition);

        // BusinessGiven
        $condition = "DATE(bbt.created_date) >='".$from."' and DATE(bbt.created_date) <= '".$to."' and bpt.from_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = bbt.business_payment_id",
        );
        $business_given = $this->Common_function_model->getmultiple_tables_records("business_business_transaction as bbt",array("count(bbt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);
        // BusinessReceived
        $condition = "DATE(bbt.created_date) >='".$from."' and DATE(bbt.created_date) <= '".$to."' and bpt.to_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = bbt.business_payment_id",
        );
        $business_received = $this->Common_function_model->getmultiple_tables_records("business_business_transaction as bbt",array("count(bbt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);
        //pr($business_received); exit;

        $business_given_amount = explode(',', $business_given[0]['business_amount']);
        $business_given_sum = array_sum($business_given_amount);

        $business_received_amount = explode(',', $business_received[0]['business_amount']);
        $business_received_sum = array_sum($business_received_amount);

        $data["lifetime_eyetoeye"]          =  !empty($eyetoeye) ? $eyetoeye[0]['total'] : 0;
        $data["lifetime_visitors"]          =  !empty($visitors) ? $visitors[0]['total'] : 0;
        $data["lifetime_referral_given"]    =  !empty($referral_given) ? $referral_given[0]['total'] : 0;
        $data["lifetime_referral_received"] =  !empty($referral_received) ? $referral_received[0]['total'] : 0;
        $data["lifetime_business_given"]     =  !empty($business_given) ? "Ã¢â€šÂ¹ " .$business_given_sum : "Ã¢â€šÂ¹  0";
        $data["lifetime_business_received"]  =  !empty($business_received) ? "Ã¢â€šÂ¹ " .$business_received_sum : "Ã¢â€šÂ¹ 0";
      $data['main_content'] = $this->user_type . '/' . $this->viewname . "/dashboard";
      $data['footer_content'] = $this->user_type . '/' . $this->viewname . "/list_js";
      $this->load->view('admin/include/template', $data);
    }
}

?>

