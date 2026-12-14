<?php
namespace App\Controllers\Admin\user_management;
use App\Controllers\AdminBaseController;
use App\Libraries\MemberPlanAccess;
use App\Libraries\MemberRequest;

/*
  @Description: User controller
  @Author: Samkit Kanadia
  @Input:
  @Output:
  @Date: 4-7-2018
 */

class User_management_control extends AdminBaseController {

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
       /*$g=  getNetworkTreeApi('178');
       prd($g);*/
      $this->common_index();
    }

    public function index_post(){
      $this->common_index();
    }

    public function common_index() {
        //prd(get_categories());
        $searchtext = '';
        $perpage = '';
        $searchtext = $this->input->post('searchtext');
        $sortfield = $this->input->post('sortfield');
        $sortby = $this->input->post('sortby');
        $perpage = $this->input->post('perpage');
        $allflag = $this->input->post('allflag');
        $chapter_id = $this->input->post("chapter_id");
        $city_id = $this->input->post("city_id");
        if (!empty($allflag) && ($allflag == 'all' || $allflag == 'changesorting' || $allflag == 'changesearch')) {
            $this->session->unset_userdata('user_master_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $searchsort_session = $this->session->userdata('user_master_sortsearchpage_data');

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
         if (!empty($city_id)) {
            $data['city_id'] = $city_id;
        } else {
            if (empty($allflag)) {
                if (!empty($searchsort_session['city_id'])) {
                    $data['city_id'] = $searchsort_session['city_id'];
                    $city_id = $data['city_id'];
                } else {
                    $data['city_id'] = '';
                }
            } else {
                $data['city_id'] = '';
            }

        }
         if (!empty($chapter_id)) {
            $data['chapter_id'] = $chapter_id;
        } else {
            if (empty($allflag)) {
                if (!empty($searchsort_session['chapter_id'])) {
                    $data['chapter_id'] = $searchsort_session['chapter_id'];
                    $chapter_id = $data['chapter_id'];
                } else {
                    $data['chapter_id'] = '';
                }
            } else {
                $data['chapter_id'] = '';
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
        if (!empty($uri_segment)) {
            $data['uri_segment'] = $uri_segment;
            } else {
                if (empty($allflag)) {
                    if (!empty($searchsort_session['uri_segment'])) {
                        if(empty($uri_segment) && $this->input->post('result_type') == 'ajax')
                        {
                             $data['uri_segment'] = '';
                             $uri_segment = '';
                        }
                        else
                        {
                             $data['uri_segment'] = $searchsort_session['uri_segment'];
                            $uri_segment = $data['uri_segment'];
                        }
                       
                    } else {
                        $data['uri_segment'] = '';
                    }
                } else {
                    $data['uri_segment'] = '';
                }
            }
        $condition = "lm.id = ".$this->admin_session['id'];

        $user_role = $this->Common_function_model->getmultiple_tables_records("login_master as lm",array("lm.id","lm.role_type","lm.chapter_mentor"),"","","",$condition);

        $condition = "user_id = ".$this->admin_session['id'];
    
        $user_chapter_forum = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("id","user_id","role_type","chapter_id","forum_id"),"","","",$condition);

        //pr($user_chapter_forum); exit;

        $fields = array(
          'lm.id',
          'lm.member_inviter_id',
          'lm.subscription_amount_paid',
          'lm.role_type as user_type',
          'lm.id as user_id',
          'lm.first_name',
          'lm.last_name',
          'concat(lmp.first_name," ",lmp.last_name) as parent_user',
          'lmp.status as parent_status',
          'lm.email',
          'lm.status',
          'lm.type_of_user',
          'lm.expire_date',
          'ut.user_type as plan_name',
          'lm.mobile_primary',
          'lm.profile_photo',
          'lm.role_type',
          'lm.user_badge',
          "lm.unique_code",
          "fm.name as forum_name",
          "cm.name as chapter_name",
          "cmn.area_name",
          "ut.subscription_amount",
          "fm.id as forum_id",
          "cm.id as chapter_id",
          "ui.renewal_wallat_amount",
          "c.membership_rate",
          "c.city_name",
          "usr.name as role_name"
        );
        $join_tables = array(
            "user_chapter_forum_transaction as ucft"  =>  "ucft.user_id = lm.id",
            "forum_management as fm" =>  "	fm.id = ucft.forum_id",
            "chapter_management as cm" =>  "cm.id = ucft.chapter_id",
            "user_role as usr"  =>  "usr.id = lm.role_type",
            "user_type as ut"  =>  "ut.id = lm.type_of_user",
            "user_income as ui"  =>  "lm.id = ui.user_id",
            "area_management as cmn"  =>  "lm.area_id = cmn.id",
            "city_management as c"  =>  "c.id = lm.city_id",
            "login_master as lmp"  =>  "lm.parent_user = lmp.id"
        );

        $where = 'lm.role_type != 8 and lm.is_deleted = 0';

        if(!empty($user_chapter_forum)){
          if($user_role[0]['role_type'] == 3 || $user_role[0]['role_type'] == 4){
            if($user_role[0]['role_type'] == 3 && $user_role[0]['chapter_mentor']  == '1')
            {
              
                $condition1 = "user_id =".$this->admin_session["id"];
                $chapter_mentor_assignments = $this->Common_function_model->getmultiple_tables_records("chapter_mentor_assignments",array("chapter_id"),"","","",$condition1);

                   $chaper_array = !empty($chapter_mentor_assignments[0]['chapter_id'])?$chapter_mentor_assignments[0]['chapter_id']:array();
              $where .= " and ucft.chapter_id in (".$chapter_mentor_assignments[0]['chapter_id'].")";
            }
            else
            {
                $where .= " and ucft.chapter_id = ".$user_chapter_forum[0]['chapter_id'];
            }
          }
          else if($user_role[0]['role_type'] == 5 || $user_role[0]['role_type'] == 6){
              $where .= " and ucft.forum_id = ".$user_chapter_forum[0]['forum_id'];
          }
          else if($user_role[0]['role_type'] == 7){
            $where .= " and lm.id = ".$this->admin_session['id'];
          }
        }
        if (!empty($chapter_id)){
            
            $where .= ' and ucft.chapter_id = '.$chapter_id; 
        }
        if (!empty($city_id)){
            $where .= ' and lm.city_id = '.$city_id; 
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
        $data['membershipToday'] = $this->membershipToday()->format('Y-m-d');
        $data["page"] = "1";
        $data["add_link"] = $this->config->item("admin_base_url")."user_management/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();

        $user_master_sortsearchpage_data = array(
            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'city_id' => $data['city_id'],
            'chapter_id' => $data['chapter_id'],
            'perpage' => trim($data['perpage']),
            'uri_segment' =>  $uri_segment,
            'total_rows' => $config['total_rows']
        );
        $this->session->set_userdata('user_master_sortsearchpage_data', $user_master_sortsearchpage_data);
        $data['uri_segment'] = $uri_segment;

        $data['city_list'] = $this->common_function_model->getmultiple_tables_records("city_management",array("id","city_name"),"","","","","","","","city_name","asc");
        $fields = array("id","name");
        $chap_condition =!empty($chapter_mentor_assignments[0]['chapter_id'])? " and id in (".$chapter_mentor_assignments[0]['chapter_id'].")":'';
        $condition = "status = 1".$chap_condition;
        $data["chapter_list"] = $this->common_function_model->getmultiple_tables_records("chapter_management",$fields,"","","",$condition,"","","","id","desc");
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
        $condition = "id = ".$id;
        $data["userData"]  = $this->Common_function_model->getmultiple_tables_records("login_master",array("id","concat(first_name,' ',last_name) as name","status","parent_user","subscription_amount_paid,role_type,email"),"","","",$condition);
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
      @Output: - User income history
      @Date: 8-4-2021
     */
    public function user_income_history_get(){
      $this->user_income_history();
    }

    public function user_income_history_post(){
      $this->user_income_history();
    }
     public function user_income_history() {
        $id = $this->uri->segment(4);
        $searchtext = '';
        $perpage = '';
        $searchtext = $this->input->post('searchtext');
        $sortfield = $this->input->post('sortfield');
        $sortby = $this->input->post('sortby');
        $perpage = $this->input->post('perpage');
        $allflag = $this->input->post('allflag');

        if (!empty($allflag) && ($allflag == 'all' || $allflag == 'changesorting' || $allflag == 'changesearch')) {
            $this->session->unset_userdata('user_income_history_sortsearchpage_data');
        }
        $data['sortfield'] = 'uih.user_income_history_id';
        $data['sortby'] = 'desc';
        $searchsort_session = $this->session->userdata('user_income_history_sortsearchpage_data');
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
               $sortfield = 'uih.user_income_history_id';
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
        $config['base_url'] = site_url($this->user_type . '/' . $this->viewname.'/user_income_history/'.$id);
        $config['is_ajax_paging'] = TRUE; // default FALSE
        $config['paging_function'] = 'ajax_paging'; // Your jQuery paging
        if (!empty($allflag) && ($allflag == 'all' || $allflag == 'changesorting' || $allflag == 'changesearch')) {
            $config['uri_segment'] = 0;
            $uri_segment = 0;
        } else {
            $config['uri_segment'] = 5;
            $uri_segment = $this->uri->segment(5);
        }

        $where = 'uih.created_by = '.$id;

        if (!empty($searchtext)) {
            $searchkeyword = mysqli_real_escape_string($this->db->conn_id, (trim(stripslashes($searchtext))));
            $where .= ' and (lm.first_name LIKE "%' . $searchkeyword . '%" OR
               lm.last_name LIKE "%' . $searchkeyword . '%" OR
               uih.fees LIKE "%' . $searchkeyword . '%" OR
               uih.user_income LIKE "%' . $searchkeyword . '%" OR
               uih.created_date LIKE "%' . $searchkeyword . '%" OR
               lm.email LIKE "%' . $searchkeyword . '%"
            )';
        }
        $fields = array(
          'lm.id',
          'concat(lm.first_name," ",lm.last_name) as name',
          'lm.email',
          'lm.status',
          "uih.total_percentage",
          "uih.fees",
          "uih.user_income",
          "uih.created_date",
          "uih.chain_level",
          "event.chain_json",
          "event.source_type"
        );
         $join_tables = array(
            "login_master as lm"  =>  "uih.user_id = lm.id",
             "membership_commission_events as event" => "event.id = uih.commission_event_id",
        );
        //echo $where; exit;
        $q_data_all = array(
            "table" => 'user_income_history uih',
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
        $condition = "id = ".$id;
        $data["userData"]  = $this->Common_function_model->getmultiple_tables_records("login_master",array("id","concat(first_name,' ',last_name) as name","status","parent_user","subscription_amount_paid,role_type,email"),"","","",$condition);
        $data['referralRate'] = $this->Common_function_model->referral_earning_rate((int)$id);
        //        echo $data['available_record'];
        // *******************************
        $data["title"] = "User Income History";
        $data["add_link"] = $this->config->item("admin_base_url")."user_management/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        // prd($data);
        $user_income_history_sortsearchpage_data = array(

            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']);
            
        $this->session->set_userdata('user_income_history_sortsearchpage_data', $user_income_history_sortsearchpage_data);
        $data['uri_segment'] = $uri_segment;
        $data['inner_uri'] = '/user_income_history/'.$this->uri->segment(4);
        if ($this->input->post('result_type') == 'ajax') {
            $this->load->view($this->user_type . '/' . $this->viewname . '/user_income_ajax_list', $data);
        } else {
            $data['main_content'] = $this->user_type . '/' . $this->viewname . "/user_income_list";
            $data['footer_content'] = $this->user_type . '/' . $this->viewname . "/list_js";
            $this->load->view('admin/include/template', $data);
        }
    }
    /*
      @Description: Function Add New User details
      @Author: Niral Patel
      @Input: -
      @Output: - User points history
      @Date: 22-4-2021
     */
    public function user_point_history_get(){
      $this->user_point_history();
    }

    public function user_point_history_post(){
      $this->user_point_history();
    }
     public function user_point_history() {
        $id = $this->uri->segment(4);
        $searchtext = '';
        $perpage = '';
        $searchtext = $this->input->post('searchtext');
        $sortfield = $this->input->post('sortfield');
        $sortby = $this->input->post('sortby');
        $perpage = $this->input->post('perpage');
        $allflag = $this->input->post('allflag');

        if (!empty($allflag) && ($allflag == 'all' || $allflag == 'changesorting' || $allflag == 'changesearch')) {
            $this->session->unset_userdata('user_point_history_sortsearchpage_data');
        }
        $data['sortfield'] = 'uih.points_transaction_id';
        $data['sortby'] = 'desc';
        $searchsort_session = $this->session->userdata('user_point_history_sortsearchpage_data');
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
               $sortfield = 'uih.points_transaction_id';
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
        $config['base_url'] = site_url($this->user_type . '/' . $this->viewname.'/user_point_history/'.$id);
        $config['is_ajax_paging'] = TRUE; // default FALSE
        $config['paging_function'] = 'ajax_paging'; // Your jQuery paging
        if (!empty($allflag) && ($allflag == 'all' || $allflag == 'changesorting' || $allflag == 'changesearch')) {
            $config['uri_segment'] = 0;
            $uri_segment = 0;
        } else {
            $config['uri_segment'] = 5;
            $uri_segment = $this->uri->segment(5);
        }

        $where = 'uih.created_by = '.$id;

        if (!empty($searchtext)) {
            $searchkeyword = mysqli_real_escape_string($this->db->conn_id, (trim(stripslashes($searchtext))));
            $where .= ' and (lm.first_name LIKE "%' . $searchkeyword . '%" OR
               lm.last_name LIKE "%' . $searchkeyword . '%" OR
               pt.point_type LIKE "%' . $searchkeyword . '%" OR
               uih.user_points LIKE "%' . $searchkeyword . '%" OR
               uih.created_date LIKE "%' . $searchkeyword . '%" OR
               lm.email LIKE "%' . $searchkeyword . '%"
            )';
        }
        $fields = array(
          'lm.id',
          'concat(lm.first_name," ",lm.last_name) as name',
          'lm.email',
          'lm.status',
          "pt.point_type",
          "uih.user_points",
          "uih.created_date"
        );
         $join_tables = array(
            "login_master as lm"  =>  "uih.user_id = lm.id",
            "point_type as pt"  =>  "uih.point_type_id = pt.id",
        );
        //echo $where; exit;
        $q_data_all = array(
            "table" => 'points_transaction_history uih',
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
        $condition = "id = ".$id;
        $data["userData"]  = $this->Common_function_model->getmultiple_tables_records("login_master",array("id","concat(first_name,' ',last_name) as name","status","parent_user","subscription_amount_paid,role_type,email"),"","","",$condition);
        //        echo $data['available_record'];
        // *******************************
        $data["title"] = "User Point History";
        $data["add_link"] = $this->config->item("admin_base_url")."user_management/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        // prd($data);
        $user_point_history_sortsearchpage_data = array(

            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']);
            
        $this->session->set_userdata('user_point_history_sortsearchpage_data', $user_point_history_sortsearchpage_data);
        $data['uri_segment'] = $uri_segment;
        $data['inner_uri'] = '/user_point_history/'.$this->uri->segment(4);
        if ($this->input->post('result_type') == 'ajax') {
            $this->load->view($this->user_type . '/' . $this->viewname . '/user_point_ajax_list', $data);
        } else {
            $data['main_content'] = $this->user_type . '/' . $this->viewname . "/user_point_list";
            $data['footer_content'] = $this->user_type . '/' . $this->viewname . "/list_js";
            $this->load->view('admin/include/template', $data);
        }
    }
    /*
      @Description: Function Add New User details
      @Author: Niral Patel
      @Input: -
      @Output: - wallet history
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
        $data['sortfield'] = 'w.wallat_transaction_id';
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
               $sortfield = 'w.wallat_transaction_id';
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
         $condition = "id = ".$id;
        $data["userData"]  = $this->Common_function_model->getmultiple_tables_records("login_master",array("id","concat(first_name,' ',last_name) as name","status","parent_user","subscription_amount_paid,role_type,email"),"","","",$condition);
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
      @Author: Niral Patel
      @Input: -
      @Output: - point redemtion history
      @Date: 8-4-2021
     */
    public function point_redemtion_history_get(){
      $this->get_point_redemtion_history();
    }

    public function point_redemtion_history_post(){
      $this->get_point_redemtion_history();
    }
     public function get_point_redemtion_history() {
        $id = $this->uri->segment(4);
        $searchtext = '';
        $perpage    = '';
        $searchtext = $this->input->post('searchtext');
        $sortfield  = $this->input->post('sortfield');
        $sortby     = $this->input->post('sortby');
        $perpage    = $this->input->post('perpage');
        $allflag    = $this->input->post('allflag');

        if (!empty($allflag) && ($allflag == 'all' || $allflag == 'changesorting' || $allflag == 'changesearch')) {
            $this->session->unset_userdata('point_redemtion_history_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $searchsort_session = $this->session->userdata('point_redemtion_history_sortsearchpage_data');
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
        $config['base_url'] = site_url($this->user_type . '/' . $this->viewname.'/point_redemtion_history/'.$id);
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
            $where .= ' and (w.redeem_points LIKE "%' . $searchkeyword . '%" OR
               lm.first_name LIKE "%' . $searchkeyword . '%" OR
               lm.last_name LIKE "%' . $searchkeyword . '%" OR
               lm1.first_name LIKE "%' . $searchkeyword . '%" OR
               lm1.last_name LIKE "%' . $searchkeyword . '%" OR
               w.percentage_increase LIKE "%' . $searchkeyword . '%" OR
               w.created_date LIKE "%' . $searchkeyword . '%"
               
            )';
        }
         $fields = array(
          'concat(lm.first_name," ",lm.last_name) as user_name','concat(lm1.first_name," ",lm1.last_name) as team_user_name','w.*'
        );
        $join_tables = array(
            "login_master as lm"  =>  "w.user_id = lm.id",
            "login_master as lm1"  =>  "w.team_user_id = lm1.id",
        );

        //$where = 'lm.role_type != 8 and lm.is_deleted = 0';
        //echo $where; exit;
        $q_data_all = array(
            "table" => 'user_point_redemption_history as w',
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
         $condition = "id = ".$id;
        $data["userData"]  = $this->Common_function_model->getmultiple_tables_records("login_master",array("id","concat(first_name,' ',last_name) as name","status","parent_user","subscription_amount_paid,role_type,email"),"","","",$condition);
        $data["title"] = "Point Redemtion History";
        $data["add_link"] = $this->config->item("admin_base_url")."user_management/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        // prd($data);
        $point_redemtion_history_sortsearchpage_data = array(

            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']);
            
        $this->session->set_userdata('point_redemtion_history_sortsearchpage_data', $point_redemtion_history_sortsearchpage_data);
        $data['uri_segment'] = $uri_segment;
        $data['inner_uri'] = '/point_redemtion_history/'.$this->uri->segment(4);
        if ($this->input->post('result_type') == 'ajax') {
            $this->load->view($this->user_type . '/' . $this->viewname . '/point_redemtion_ajax_list', $data);
        } else {
            $data['main_content'] = $this->user_type . '/' . $this->viewname . "/point_redemtion_list";
            $data['footer_content'] = $this->user_type . '/' . $this->viewname . "/list_js";
            $this->load->view('admin/include/template', $data);
        }
    }
    /*
      @Description: Function Add New User details
      @Author: Niral Patel
      @Input: -
      @Output: - user income redemtion history
      @Date: 4-5-2021
     */
    public function user_income_redemtion_history_get(){
      $this->get_user_income_redemtion_history();
    }

    public function user_income_redemtion_history_post(){
      $this->get_user_income_redemtion_history();
    }
     public function get_user_income_redemtion_history() {
        $id = $this->uri->segment(4);
        $searchtext = '';
        $perpage    = '';
        $searchtext = $this->input->post('searchtext');
        $sortfield  = $this->input->post('sortfield');
        $sortby     = $this->input->post('sortby');
        $perpage    = $this->input->post('perpage');
        $allflag    = $this->input->post('allflag');

        if (!empty($allflag) && ($allflag == 'all' || $allflag == 'changesorting' || $allflag == 'changesearch')) {
            $this->session->unset_userdata('userincome_redemtion_history_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $searchsort_session = $this->session->userdata('userincome_redemtion_history_sortsearchpage_data');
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
        $config['base_url'] = site_url($this->user_type . '/' . $this->viewname.'/user_income_redemtion_history/'.$id);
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
            $where .= ' and (w.month LIKE "%' . $searchkeyword . '%" OR
               lm.first_name LIKE "%' . $searchkeyword . '%" OR
               lm.last_name LIKE "%' . $searchkeyword . '%" OR
               w.paid_amount LIKE "%' . $searchkeyword . '%" OR
               w.created_date LIKE "%' . $searchkeyword . '%"
               
            )';
        }
         $fields = array(
          'concat(lm.first_name," ",lm.last_name) as user_name','w.*'
        );
        $join_tables = array(
            "login_master as lm"  =>  "w.user_id = lm.id",
        );

        //$where = 'lm.role_type != 8 and lm.is_deleted = 0';
        //echo $where; exit;
        $q_data_all = array(
            "table" => 'user_income_redemption as w',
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
         $condition = "id = ".$id;
        $data["userData"]  = $this->Common_function_model->getmultiple_tables_records("login_master",array("id","concat(first_name,' ',last_name) as name","status","parent_user","subscription_amount_paid,role_type,email"),"","","",$condition);
        $data["title"] = "Wallet History";
        $data["add_link"] = $this->config->item("admin_base_url")."user_management/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        // prd($data);
        $userincome_redemtion_history_sortsearchpage_data = array(

            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']);
            
        $this->session->set_userdata('userincome_redemtion_history_sortsearchpage_data', $userincome_redemtion_history_sortsearchpage_data);
        $data['uri_segment'] = $uri_segment;
        $data['inner_uri'] = '/user_income_redemtion_history/'.$this->uri->segment(4);
        if ($this->input->post('result_type') == 'ajax') {
            $this->load->view($this->user_type . '/' . $this->viewname . '/user_income_redemtion_ajax_list', $data);
        } else {
            $data['main_content'] = $this->user_type . '/' . $this->viewname . "/user_income_redemtion_list";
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
    public function my_network_get(){
      $this->get_my_network();
    }

    public function my_network_post(){
      $this->get_my_network();
    }
     public function get_my_network() {
//echo getNetworkTree(566);exit;
        $id = $this->uri->segment(4);
        $searchtext = '';
        $perpage = '';
        $searchtext = $this->input->post('searchtext');
        $sortfield = $this->input->post('sortfield');
        $sortby = $this->input->post('sortby');
        $perpage = $this->input->post('perpage');
        $allflag = $this->input->post('allflag');

        if (!empty($allflag) && ($allflag == 'all' || $allflag == 'changesorting' || $allflag == 'changesearch')) {
            $this->session->unset_userdata('my_network_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $searchsort_session = $this->session->userdata('my_network_sortsearchpage_data');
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

        $where = '';
      if (!empty($searchtext)) {
            $searchkeyword = mysqli_real_escape_string($this->db->conn_id, (trim(stripslashes($searchtext))));
            $where .= ' (
               lm.first_name LIKE "%' . $searchkeyword . '%" OR
               lm.last_name LIKE "%' . $searchkeyword . '%"
               
            )';
        }
        else
        {
            $where .= "lm.status != 0 and lm.is_deleted = 0 and lm.parent_user = ".$id;
        }
         
        $fields = array(
          "lm.id",
          "lm.parent_user",
          "concat(lm.first_name,' ',lm.last_name) as user_name",
          "lm.last_name",
          "lm.profile_photo",
          "lm.email",
          "lm.status",
          "lm.mobile_primary as telephone",
          "lm.address",
          "lm.office_phone",
          "lm.join_date",
          "lm.expire_date",
          "ui.my_points",
          "ui.total_income",
          "ui.renewal_wallat_amount",
          "ui.paid_amount",
          "ui.outstanding_amount",
          "case when lm.role_type = 3 then 'Chapter head' when lm.role_type = 1 then 'Super admin' when lm.role_type = 2 then 'Admin' when lm.role_type = 4 then 'Chair person' when lm.role_type = 5 then 'Circle Leader'
        when lm.role_type = 6 then 'Deputy Circle Leader' when lm.role_type then 'Member' end as role_type",
          //"CAST(ROUND(AVG(bbt.ratting)) AS DECIMAL(10,0)) as ratings",
        );
    $condition = "lm.is_deleted = 0 and lm.id = ".$id;
    $join_tables = array(
          
          //"user_business_management as ubm"   =>  "ubm.user_id = lm.id",
          "user_income as ui"  =>  "lm.id = ui.user_id",
      
        );
    $data['parent_user'] = $this->Common_function_model->getmultiple_tables_records("login_master as lm",$fields,$join_tables,"left","",$condition,"","","","id","desc");
   
   /* $designation ='';
            $condition = "id = ".$id;
           
            $team_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,GetFamilyTree(id) as team"),"","","",$condition,"","","","","");
            
            $team =$team_list[0]['team'];
            $team_array = explode(',', $team);
            $total_team_member = count( $team_array);
            $data['parent_user'][0]['designation'] =  get_percentage($total_team_member,'designation');

         $where = 'parent_user = '.$data['parent_user'][0]['id'];
      
         $fields = array(
          'concat(lm.first_name," ",lm.last_name) as user_name','lm.id','lm.parent_user'
        );
        $join_tables = array(
            "login_master as lm"  =>  "w.user_id = lm.id",
        );

        //$where = 'lm.role_type != 8 and lm.is_deleted = 0';
        //echo $where; exit;
        $q_data_all = array(
            "table" => 'login_master as lm',
            "fields" => $fields,
            //"num" => $config['per_page'],
            ////"join_tables" =>  $join_tables,
            //"join_type" =>  "left",
            //"offset" => $uri_segment,
            //"orderby" => $sortfield,
            //"sort" => $sortby,
            "wherestring" => $where,
            //"group_by"  =>  "lm.id"
        );
        $data['my_downline'] = $this->Common_function_model->getmultiple_tables($q_data_all);*/
         $data["title"] = "Wallet History";
        $data["add_link"] = $this->config->item("admin_base_url")."user_management/add_record";

        $wallat_history_sortsearchpage_data = array(

            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            //'total_rows' => $config['total_rows']
        );
        //user team list
        //$condition = "id = ".$id;
       
        //$data["team_list"] = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,GetFamilyTree(id) as team"),"","","",$condition,"","","","","");
        //prd($data["team_list"]);
        $this->session->set_userdata('my_network_sortsearchpage_data', $wallat_history_sortsearchpage_data);
        $data['uri_segment'] = $uri_segment;
        $data['inner_uri'] = '/my_network/'.$this->uri->segment(4);
        $condition = "id = ".$id;
        $data["userData"]  = $this->Common_function_model->getmultiple_tables_records("login_master",array("id","concat(first_name,' ',last_name) as name","status","parent_user","subscription_amount_paid,role_type,email"),"","","",$condition);
        $data["title"] = "My Network";
        if ($this->input->post('result_type') == 'ajax') {
            $this->load->view($this->user_type . '/' . $this->viewname . '/my_network_ajax_list', $data);
        } else {
            $data['main_content'] = $this->user_type . '/' . $this->viewname . "/my_network_list";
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
          //country
            $fields = array("id","country_name");
            $condition = "status = 1";
            $data["country"] = $this->common_function_model->getmultiple_tables_records("country_master",$fields,"","","",$condition,"","","","country_name","asc");

          $fields = array("id","state_name");
          $condition = "status = 1";
          $data["state"] = $this->common_function_model->getmultiple_tables_records("state_master",$fields,"","","",$condition,"","","","state_name","asc");

          $condition = "id != 1 and id != 8";
          $data["user_role"] = $this->Common_function_model->getmultiple_tables_records("user_role",array("id","name"),"","","",$condition);

          $data['membershipPlans'] = (new MemberPlanAccess())->availablePlans($this->Common_function_model->db->db);

          $condition = "role_type != 8 and status = 1 and is_deleted = 0";
          $data["users_list"] = $this->Common_function_model->getmultiple_tables_records("login_master",array("id","first_name","last_name","email","join_date"),"","","",$condition);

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
      $id = (int) $this->input->post('user_id');
      $permission = $id ? 'edit_module' : 'add_module';
      if (!empty($this->user_module[$permission])) {
        $this->load->library('form_validation');
        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            $this->form_validation->set_rules('first_name', 'First Name', 'trim|required|alpha_spaces|min_length[2]|max_length[100]');
            $this->form_validation->set_rules('last_name', 'Last Name', 'trim|required|alpha_spaces|min_length[2]|max_length[100]');
            $this->form_validation->set_rules('email', 'Email Address', 'trim|required|valid_email|callback_check_unique_user_email');
            $this->form_validation->set_message('check_unique_user_email', 'This email address is already registered.');
            $this->form_validation->set_rules('mobile_primary', 'Mobile Number', 'trim|required|numeric|exact_length[10]');
            $this->form_validation->set_rules('postcode', 'Postcode', 'trim|numeric|exact_length[6]');
            $this->form_validation->set_rules('country', 'Country', 'trim|required|integer');
            $this->form_validation->set_rules('state', 'State', 'trim|required|integer');
            $this->form_validation->set_rules('city', 'City', 'trim|required|integer');
            $this->form_validation->set_rules('area', 'Area', 'trim|integer|greater_than_equal_to[0]');
            $this->form_validation->set_rules('parent_user', 'Parent User', 'trim|integer|greater_than_equal_to[0]');
            $this->form_validation->set_rules('join_date', 'Join Date', 'trim|required');
            $hasBusinessTargets = $this->input->post('monthly_business_given_target') !== null
                || $this->input->post('monthly_business_received_target') !== null;
            if ($hasBusinessTargets) {
                $this->form_validation->set_rules('monthly_business_given_target', 'Monthly Business Given Target', 'trim|required|numeric');
                $this->form_validation->set_rules('monthly_business_received_target', 'Monthly Business Received Target', 'trim|required|numeric');
            }
            $this->form_validation->set_rules('network_category', 'Network Category', 'trim|required|in_list[founder,investor,other]');
            if (empty($id)) {
                $this->form_validation->set_rules('password', 'Password', 'trim|required|min_length[6]');
                $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'trim|required|matches[password]');
            }
            //$this->form_validation->set_rules('email', 'Pan Number', 'trim|callback_check_pan_number[]');
           
            /*if(!empty($id))
            {
                $this->form_validation->set_rules('pan_number', 'Pan Number', 'trim|is_unique_update[login_master.pan_number@id@'.$id.']');

            }
            else
            {
                 $this->form_validation->set_rules('pan_number', 'Pan Number', 'trim|is_unique[login_master.pan_number]');
            }*/
            if ($this->form_validation->run() == FALSE) {
                $message = implode(' ', $this->form_validation->getErrors());
                return $this->memberSaveError($id, $message);
            }
            else
            {
              $givenTarget = (float) $this->input->post('monthly_business_given_target');
              $receivedTarget = (float) $this->input->post('monthly_business_received_target');
              if ($givenTarget < 0 || $receivedTarget < 0 || $givenTarget > 9999999999.99 || $receivedTarget > 9999999999.99) {
                $this->session->set_flashdata('response', array(
                    'status' => $this->lang->line('message_type_failed'),
                    'message' => 'Business targets must be between 0 and 9,999,999,999.99.'
                ));
                return redirect()->to($this->config->item('admin_base_url').'user_management/'.(empty($id) ? 'add_record' : 'edit_record/'.$id));
              }
              $activationPlan = null;
              if (in_array($this->input->post('subscription_amount_paid'), array('1', 1), true)) {
                  $db = $this->Common_function_model->db->db;
                  $membership = new MemberPlanAccess();
                  $today = $this->membershipToday()->format('Y-m-d');
                  $planStatus = $id ? $membership->getStatus($db, $id, $today) : null;
                  if (empty($planStatus['has_active_plan'])) {
                      if (empty($this->user_module['change_status'])) {
                          return $this->memberSaveError($id, 'You do not have permission to activate memberships.');
                      }
                      $planId = filter_var($this->input->post('user_type'), FILTER_VALIDATE_INT);
                      $plans = array_column($membership->availablePlans($db), null, 'id');
                      if (!isset($plans[$planId])) {
                          return $this->memberSaveError($id, 'Select an available membership plan.');
                      }
                      $activationPlan = $plans[$planId];
                  }
              }
              $db = $this->Common_function_model->db->db;
              $request = $id ? $db->table('login_master')
                  ->select('member_inviter_id, subscription_amount_paid')->where('id', $id)->get()->getRowArray() : null;
              $inviter = (int) ($request['member_inviter_id'] ?? 0);
              if ($inviter) {
                  $mobile = trim((string) $this->input->post('mobile_primary'));
                  if (!preg_match('/^[0-9]{10}$/D', $mobile)
                      || MemberRequest::contactInUse($db, trim($this->input->post('email')), $mobile, $id)) {
                      return $this->memberSaveError($id, 'Check the mobile number and email. Each must be unique.');
                  }
                  if ($activationPlan && (int) $request['subscription_amount_paid'] !== 1) {
                      $password = (string) $this->input->post('password');
                      if (strlen(trim($password)) < 8 || $password !== $this->input->post('confirm_password')) {
                          return $this->memberSaveError($id, 'Set and confirm a password of at least 8 characters for activation.');
                      }
                      $circle = $db->table('forum_management f')->join('chapter_management c', 'c.id = f.chapter_id')
                          ->where('f.id', (int) $this->input->post('forum'))->where('c.id', (int) $this->input->post('chapter'))
                          ->where('c.status', 1)->where('f.status', 1)
                          ->where('f.is_deleted', 0)->countAllResults();
                      if (!$circle) return $this->memberSaveError($id, 'Select an active chapter and a circle in that chapter.');
                      if (!$db->table('login_master')->where('id', $inviter)->where('status', 1)->where('is_deleted', 0)->countAllResults()) {
                          return $this->memberSaveError($id, 'The referring member must be active before approval.');
                      }
                  }
              }
              // upload image
              $thumb_dir = $this->config->item('user_pic_thumb_path');
              $bgImgPath = $this->config->item('user_pic_big_path');
              $profile_pic = '';
              $this->load->model('Imageupload_model');
              if (!empty($_FILES['profile']['name'])) {
                 $uploadFile = 'profile';
                 $thumb = "thumb";
                 $hiddenImage = '';
                 $small_image_size = array(
                 array(
                     'imagepath' => $thumb_dir,
                     'width' => $this->config->item("user_thumb_image_width"),
                     'Height' => $this->config->item("user_thumb_image_height")
                 ));
                 $image_name = $this->Imageupload_model->uploadBigImage($uploadFile, $bgImgPath, $thumb, $hiddenImage, $small_image_size, TRUE);
                 if (!empty($image_name)) {
                     $profile_pic = $image_name;
                 }
              }
              $thumb_dir = $this->config->item('kyc_pic_thumb_path');
              $bgImgPath = $this->config->item('kyc_pic_big_path');

              $kyc_front_pic = '';
              if (!empty($_FILES['aadharcard_front_image']['name'])) { 

                 $uploadFile = 'aadharcard_front_image';
                 $thumb = "thumb";
                 $hiddenImage = '';
                 $small_image_size = array(
                 array(
                     'imagepath' => $thumb_dir,
                     'width' => $this->config->item("user_thumb_image_width"),
                     'Height' => $this->config->item("user_thumb_image_height")
                 ));
                 $image_name = $this->Imageupload_model->uploadBigImage($uploadFile, $bgImgPath, $thumb, $hiddenImage, $small_image_size, TRUE);
                 if (!empty($image_name)) {
                     $kyc_front_pic = $image_name;
                 }
              }
              $kyc_back_pic = '';
              if (!empty($_FILES['aadharcard_back_image']['name'])) {
                 $uploadFile = 'aadharcard_back_image';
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
                     $kyc_back_pic = $image_name1;
                 }
              }
              $thumb_dir = $this->config->item('kyc_pic_thumb_path');
              $bgImgPath = $this->config->item('kyc_pic_big_path');

              $pancard_image = '';
              if (!empty($_FILES['pancard_image']['name'])) { 

                 $uploadFile = 'pancard_image';
                 $thumb = "thumb";
                 $hiddenImage = '';
                 $small_image_size = array(
                 array(
                     'imagepath' => $thumb_dir,
                     'width' => $this->config->item("user_thumb_image_width"),
                     'Height' => $this->config->item("user_thumb_image_height")
                 ));
                 $image_name = $this->Imageupload_model->uploadBigImage($uploadFile, $bgImgPath, $thumb, $hiddenImage, $small_image_size, TRUE);
                 if (!empty($image_name)) {
                     $pancard_image = $image_name;
                 }
              }
              $thumb_dir = $this->config->item('kyc_pic_thumb_path');
              $bgImgPath = $this->config->item('kyc_pic_big_path');

              $driving_license_image = '';
              if (!empty($_FILES['driving_license_image']['name'])) { 

                 $uploadFile = 'driving_license_image';
                 $thumb = "thumb";
                 $hiddenImage = '';
                 $small_image_size = array(
                 array(
                     'imagepath' => $thumb_dir,
                     'width' => $this->config->item("user_thumb_image_width"),
                     'Height' => $this->config->item("user_thumb_image_height")
                 ));
                 $image_name = $this->Imageupload_model->uploadBigImage($uploadFile, $bgImgPath, $thumb, $hiddenImage, $small_image_size, TRUE);
                 if (!empty($image_name)) {
                     $driving_license_image = $image_name;
                 }
              }
              $thumb_dir = $this->config->item('renew_image_thumb_path');
              $bgImgPath = $this->config->item('renew_image_big_path');
              $payment_proof_pic = '';
              if (!empty($_FILES['payment_proof_image']['name'])) {
                 $uploadFile = 'payment_proof_image';
                 $thumb = "thumb";
                 $hiddenImage = '';
                 $small_image_size = array(
                 array(
                     'imagepath' => $thumb_dir,
                     'width' => $this->config->item("user_thumb_image_width"),
                     'Height' => $this->config->item("user_thumb_image_height")
                 ));
                 $image_name2 = $this->Imageupload_model->uploadBigImage($uploadFile, $bgImgPath, $thumb, $hiddenImage, $small_image_size, TRUE);
                 if (!empty($image_name2)) {
                     $payment_proof_pic = $image_name2;
                 }
              }
        			  $dob = $this->input->post('dob');// exit;
        			  $anniversary_date = $this->input->post('anniversary_date');
        			  $join_date = $this->input->post('join_date');

                $parentUserId = $inviter ?: (int) $this->input->post('parent_user');
                $data = array(
                    "first_name" => $this->input->post('first_name'),
                    "last_name" => $this->input->post('last_name'),
                    "email" => $this->input->post('email'),
                    "our_team" => $this->input->post('our_team'),
                    "mobile_primary"=> $this->input->post('mobile_primary'),
                    "mobile_secondary" => $this->input->post('mobile_secondary'),
                    "address"   =>  $this->input->post('address'),
                    "country_id"  =>  $this->input->post('country'),
                    "state_id"  =>  $this->input->post('state'),
                    "city_id"  =>  $this->input->post('city'),
                    //"district_id" =>  $this->input->post('district'),
                    "area_id" => (int) $this->input->post('area') ?: null,
                    "postcode"  =>  $this->input->post('postcode'),
                    "dob"       =>  (!empty($dob)?date("Y-m-d",strtotime($dob)):NULL),
                    "anniversary_date"  =>  (!empty($anniversary_date)?date("Y-m-d",strtotime($anniversary_date)):NULL),
					          "join_date"   =>  (!empty($join_date)?date("Y-m-d",strtotime($join_date)):NULL),
                    "website"  =>  $this->input->post('website'),
                    "house_no"  =>  $this->input->post('house_no'),
                    "landmark"  =>  $this->input->post('landmark'),
                    "pan_number"  =>  $this->input->post('pan_number'),
                    "office_phone"  =>  $this->input->post('office_phone'),
                    "residence_phone"  =>  $this->input->post('residence_phone'),
                    "account_name"  =>  $this->input->post('account_name'),
                    "bank_name"  =>  $this->input->post('bank_name'),
                    "account_number"  =>  $this->input->post('account_number'),
                    "ifsc_code"  =>  $this->input->post('ifsc_code'),
                    "branch_name"  =>  $this->input->post('branch_name'),
                    "account_type"  =>  $this->input->post('account_type'),
                    "phonepe"  =>  $this->input->post('phonepe'),
                    "googlepay"  =>  $this->input->post('googlepay'),
                    "paytm"  =>  $this->input->post('paytm'),
                    "upi"  =>  $this->input->post('upi'),
                    "parent_user" => $parentUserId,
                    "network_category" => $this->input->post('network_category'),
					 
                );
			          	//pr($data); exit;
                if ($hasBusinessTargets) {
                    $data['monthly_business_given_target'] = $givenTarget;
                    $data['monthly_business_received_target'] = $receivedTarget;
                }
                if (!empty($kyc_front_pic)) {
                     $data["aadharcard_front_image"] = $kyc_front_pic;
                 }
                 if (!empty($kyc_back_pic)) {
                     $data["aadharcard_back_image"] = $kyc_back_pic;
                 }
                 if (!empty($pancard_image)) {
                     $data["pancard_image"] = $pancard_image;
                 }
                 if (!empty($driving_license_image)) {
                     $data["driving_license_image"] = $driving_license_image;
                 }
                 if (!empty($payment_proof_pic)) {
                     $data["payment_proof_image"] = $payment_proof_pic;
                 }
                
                if(!empty($profile_pic)){
                  $data["profile_photo"] = $profile_pic;

                  $login_user_id = $this->admin_session["id"];
                  if($id == $login_user_id){

                    $user_data = $this->session->userdata($this->lang->line('admin_session'));
                    $user_data["profile_pic"] = $profile_pic;
                    $this->session->set_userdata($this->lang->line('admin_session'),$user_data);
                  }
                }

                if ($inviter) {
                    foreach (array('company_name', 'profession', 'speciality') as $field) {
                        $value = $this->input->post($field);
                        if ($value !== null) $data[$field] = mb_substr(trim(strip_tags($value)), 0, 255);
                    }
                }
                $password_post = $this->input->post('password');
                if(!empty($password_post))
                {
                  $password = $this->Common_function_model->encrypt_script($this->input->post('password'));
                  if(!empty($password) && !empty($this->input->post('password'))){
                    $data["password"] = $password;
                    if (!$inviter) $data["actual_password"] = $password_post;
                  }
                }

                $savedMember = $this->saveMemberRecord($id, $data, $activationPlan);
                if (!$savedMember) {
                    return $this->memberSaveError($id, $this->lang->line('common_error_msg'));
                }
                $inserted_data = $savedMember['id'];
                $role = $savedMember['role'];

                if(!empty($id)){
                  if($id == $this->admin_session["id"]){
                    $user_data = $this->session->userdata($this->lang->line('admin_session'));
                    $user_data["name"] = $this->input->post('first_name')." ".$this->input->post('last_name');
                    $this->session->set_userdata($this->lang->line('admin_session'),$user_data);
                  }
                    if ($parentUserId > 0)
                    {
                      //update parent user id as is_lead
                      $lcondition = "id = ".$parentUserId;
                      $ldata["is_lead"] = 1;
                      //$ldata["status"] = 1;
                      $this->Common_function_model->update("login_master", $ldata,$lcondition);
                    }

                }
                else{
                    // Send Welcome Email
                    $login_link = $this->config->item('base_url') . 'admin';

                    $template_data['password'] = $this->input->post('password');
                    $template_data['name'] = $this->input->post('name');
                    $template_data['email'] = $this->input->post('email');
                    $actdata = array(
                        'adminData' => $template_data,
                        'login_link' => $login_link
                    );
                    $activation_tmpl = $this->load->view('email_template/new_admin_insert', $actdata, true);
                    $sub    = $this->config->item('sitename')." : Welcome to ".$this->config->item('sitename');
                    $from   = $this->config->item('admin_email');
                    $to     = $this->input->post('email');

                    //$this->Common_function_model->send_email($to, $sub, $activation_tmpl, $from);
                }

                $message = $savedMember['activated'] ? 'Membership activated.' : $this->lang->line('common_add_success_msg');
                $this->session->set_flashdata('response', array(
                    'status' => $this->lang->line('message_type_success'),
                    'message' => $message
                ));
                $destination = 'user_management';
                if ($savedMember['activated']) {
                    $destination .= '/edit_record/'.$inserted_data;
                }
                return redirect()->to($this->config->item('admin_base_url').$destination);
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
    private function membershipToday()
    {
        return new \DateTimeImmutable('today', new \DateTimeZone('Asia/Kolkata'));
    }

    private function memberSaveError($id, $message)
    {
        $this->session->set_flashdata('response', array(
            'status' => $this->lang->line('message_type_failed'),
            'message' => $message
        ));
        $form = $id ? 'edit_record/'.$id : 'add_record';
        return redirect()->to($this->config->item('admin_base_url').'user_management/'.$form);
    }

    private function saveChapterAssignment($db, $id, $role)
    {
        $fields = array(
            'user_id' => $id, 'role_type' => $role,
            'chapter_id' => $role > 2 ? (int) $this->input->post('chapter') : 0,
            'forum_id' => $role > 2 ? (int) $this->input->post('forum') : 0
        );
        $table = 'user_chapter_forum_transaction';
        $existing = $db->table($table)->select('id')->where('user_id', $id)->get()->getRowArray();
        if ($existing) {
            $fields['modified_by'] = $this->admin_session['id'];
            $fields['modified_at'] = date('Y-m-d H:i:s');
            $db->table($table)->where('id', $existing['id'])->update($fields);
        } else {
            $fields['created_by'] = $this->admin_session['id'];
            $fields['created_at'] = date('Y-m-d H:i:s');
            $db->table($table)->insert($fields);
        }
    }

    // The caller holds the member row lock until payment and all credits commit.
    private function recordFirstMembership($db, $id, $plan, $data)
    {
        $history = 'renew_membership_transaction_history';
        if ($db->table($history)->where('user_id', $id)->where('payment_type', 1)
            ->where('status', 2)->where('amount >', 0)->countAllResults()) return;
        if ($db->table('membership_commission_events')->where('member_user_id', $id)
            ->where('source_type', 'plan_selection')->countAllResults()) return;
        if ($db->table('user_income_history')->where('user_id', $id)->where('commission_event_id', null)
            ->countAllResults()) return;

        $admin = (int) $this->admin_session['id'];
        $amount = (float) $plan['subscription_amount'];
        if ($amount <= 0) throw new \RuntimeException('Invalid plan amount.');
        $db->table($history)->insert(array(
            'user_id' => $id, 'type' => $plan['user_type'], 'membership_fees' => $amount,
            'amount' => $amount, 'used_wallet_amount' => 0, 'year' => (int) $plan['id'] === 1 ? 0 : 1,
            'payment_type' => 1, 'platform_type' => 1, 'status' => 2,
            'renew_image' => $data['payment_proof_image'] ?? null, 'expire_date' => $data['expire_date'],
            'created_date' => (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata')))->format('Y-m-d H:i:s'),
            'created_by' => $admin
        ));
        $paymentId = (int) $db->insertID();
        $model = $this->Common_function_model;
        $model->add_newuser_income($id, $admin);
        if (!$paymentId || !$model->parent_user_income($id, '1', $admin, 'plan_selection', $paymentId, $amount)) {
            throw new \RuntimeException('Unable to record membership earnings.');
        }
    }

    private function saveMemberRecord($id, $data, $plan)
    {
        $model = $this->Common_function_model;
        $db = $model->db->db;
        $membership = new MemberPlanAccess();
        $today = $this->membershipToday();
        $member = null;
        $role = 7;
        if (!$db->transBegin()) {
            return null;
        }

        try {
            if ($id) {
                $member = $db->query('SELECT unique_code, role_type, status, subscription_amount_paid, member_inviter_id
                    FROM login_master WHERE id = ? AND is_deleted = 0 FOR UPDATE', array($id))->getRowArray();
                if (!$member) {
                    throw new \RuntimeException('Member record is missing.');
                }
                $role = (int) $member['role_type'];
                if (!empty($member['member_inviter_id'])) {
                    $data['parent_user'] = (int) $member['member_inviter_id'];
                }
                if ($plan && $membership->getStatus($db, $id, $today->format('Y-m-d'))['has_active_plan']) {
                    $plan = null;
                }
                $data['modified_at'] = date('Y-m-d H:i:s');
                $data['modified_by'] = $this->admin_session['id'];
            } else {
                $data['role_type'] = $role;
                $data['user_login'] = 3;
                $data['created_by'] = $this->admin_session['id'];
                $data['created_date'] = date('Y-m-d H:i:s');
                $data['type_of_user'] = null;
                $data['expire_date'] = null;
                $data['subscription_amount_paid'] = 2;
                $data['status'] = 2;
            }

            if ($plan) {
                $data['type_of_user'] = (int) $plan['id'];
                $data['expire_date'] = $membership->expiryDate((int) $plan['id'], $today);
                $data['subscription_amount_paid'] = 1;
                $data['status'] = 1;
                $data['is_approved'] = 1;
            }

            if ($id) {
                $saved = $model->update($this->table_name, $data, array('id' => $id));
            } else {
                $id = $model->insert($this->table_name, $data);
                $saved = $id > 0;
            }

            if ($saved && $plan && empty($member['unique_code'])) {
                $city = $db->table('city_management')->select('city_name')->where('id', $data['city_id'])->get()->getRowArray();
                $cityCode = empty($city['city_name']) ? 'usr' : strtolower(substr($city['city_name'], 0, 3));
                $code = $plan['prefix'].$cityCode.'000'.$id;
                $saved = $model->update($this->table_name, array('unique_code' => $code), array('id' => $id));
            }

            if ($saved) {
                $this->saveChapterAssignment($db, $id, $role);
                $firstActivation = !$member || (int) $member['status'] === 2 || (int) $member['subscription_amount_paid'] !== 1;
                if ($plan && $firstActivation) {
                    $this->recordFirstMembership($db, $id, $plan, $data);
                }
            }
            if (!$saved || !$db->transStatus() || !$db->transCommit()) {
                throw new \RuntimeException('Member record could not be saved.');
            }
            return array('id' => $id, 'role' => $role, 'activated' => $plan !== null);
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Admin member save failed for member '.$id.': '.$exception->getMessage());
            return null;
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
          "lm.district_id",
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
          "lm.type_of_user",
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
          "lm.account_type",
          "lm.phonepe",
          "lm.googlepay",
          "lm.paytm",
          "lm.upi",
          "lm.parent_user",
          "lm.kyc_type",
          "lm.aadharcard_front_image",
          "lm.aadharcard_back_image",
          "lm.pancard_image",
          "lm.driving_license_image",
          "lm.user_badge",
          "lm.subscription_amount_paid",
          "lm.monthly_business_given_target",
          "lm.monthly_business_received_target",
          "lm.network_category",
          "lm.payment_proof_image",
          "ucft.forum_id as forum_id",
          "lm.unique_code"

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

        $condition = "status = '1'";
           $data["user_type"] = $this->Common_function_model->getmultiple_tables_records("user_type",array("id","user_type"),"","","",$condition);
           //country
            $fields = array("id","country_name");
            $condition = "status = 1";
            $data["country"] = $this->common_function_model->getmultiple_tables_records("country_master",$fields,"","","",$condition,"","","","country_name","asc");
        $fields = array("id","state_name");
        $condition = "status = 1";
        $data["state"] = $this->common_function_model->getmultiple_tables_records("state_master",$fields,"","","",$condition,"","","","state_name","asc");
        $condition = "status = 1";
          $data["users_list"] = $this->Common_function_model->getmultiple_tables_records("login_master",array("id","first_name","last_name"),"","","",$condition);
        $country_id = $result[0]['country_id'];
        $state_id = $result[0]['state_id'];
        $city_id = $result[0]['city_id'];
        $district_id = $result[0]['district_id'];
         if(!empty($country_id)){
          $condition = "country_id = ".$country_id;
          $data['state'] = $this->common_function_model->getmultiple_tables_records("state_master",array("id","state_name"),"","","",$condition,"","","","state_name","asc");
        }
        if(!empty($state_id)){
          $condition = "state_id = ".$state_id;
          $data['city'] = $this->common_function_model->getmultiple_tables_records("city_management",array("id","city_name"),"","","",$condition,"","","","city_name","asc");
        }
        if(!empty($city_id)){
          $condition = "city_id = ".$city_id;
          $data['area'] = $this->common_function_model->getmultiple_tables_records("area_management",array("id","area_name"),"","","",$condition,"","","","area_name","asc");
        }
        /*if(!empty($city_id)){
          $condition = "city_id = ".$city_id;
          $data['district'] = $this->common_function_model->getmultiple_tables_records("district_management",array("id","district_name"),"","","",$condition,"","","","district_name","asc");
        }*/
        
        /*if(!empty($district_id)){
          $condition = "district_id = ".$district_id;
          $data['area'] = $this->common_function_model->getmultiple_tables_records("area_management",array("id","area_name"),"","","",$condition,"","","","area_name","asc");
        }*/
        $data['title'] = "View User";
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
          "lm.district_id",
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
          "lm.type_of_user",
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
          "lm.account_type",
          "lm.phonepe",
          "lm.googlepay",
          "lm.paytm",
          "lm.upi",
          "lm.parent_user",
          "lm.kyc_type",
          "lm.aadharcard_front_image",
          "lm.aadharcard_back_image",
          "lm.pancard_image",
          "lm.driving_license_image",
          "lm.user_badge",
          "lm.subscription_amount_paid",
          "lm.monthly_business_given_target",
          "lm.monthly_business_received_target",
          "lm.network_category",
          "lm.payment_proof_image",
          "lm.status",
          "lm.unique_code",
          "lm.member_inviter_id", "lm.company_name", "lm.speciality", "lm.profession",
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

        $db = $this->Common_function_model->db->db;
        $membership = new MemberPlanAccess();
        $data['membershipPlans'] = $membership->availablePlans($db);
        $data['membershipStatus'] = $membership->getStatus($db, (int) $id, $this->membershipToday()->format('Y-m-d'));

        //country
        $fields = array("id","country_name");
        $condition = "status = 1";
        $data["country"] = $this->common_function_model->getmultiple_tables_records("country_master",$fields,"","","",$condition,"","","","country_name","asc");

        //state
        $fields = array("id","state_name");
        $condition = "status = 1";
        $data["state"] = $this->common_function_model->getmultiple_tables_records("state_master",$fields,"","","",$condition,"","","","state_name","asc");
        $condition = "status = 1 and is_deleted = 0";
          $data["users_list"] = $this->Common_function_model->getmultiple_tables_records("login_master",array("id","first_name","last_name","email","join_date"),"","","",$condition);
        $country_id = $result[0]['country_id'];
        $state_id = $result[0]['state_id'];
        $city_id = $result[0]['city_id'];
        $district_id = $result[0]['district_id'];
         if(!empty($country_id)){
          $condition = "country_id = ".$country_id;
          $data['state'] = $this->common_function_model->getmultiple_tables_records("state_master",array("id","state_name"),"","","",$condition,"","","","state_name","asc");
        }
        if(!empty($state_id)){
          $condition = "state_id = ".$state_id;
          $data['city'] = $this->common_function_model->getmultiple_tables_records("city_management",array("id","city_name"),"","","",$condition,"","","","city_name","asc");
        }
        if(!empty($city_id)){
          $condition = "city_id = ".$city_id;
          $data['area'] = $this->common_function_model->getmultiple_tables_records("area_management",array("id","area_name"),"","","",$condition,"","","","area_name","asc");
        }
        /*if(!empty($city_id)){
          $condition = "city_id = ".$city_id;
          $data['district'] = $this->common_function_model->getmultiple_tables_records("district_management",array("id","district_name"),"","","",$condition,"","","","district_name","asc");
        }
        if(!empty($district_id)){
          $condition = "district_id = ".$district_id;
          $data['area'] = $this->common_function_model->getmultiple_tables_records("area_management",array("id","area_name"),"","","",$condition,"","","","area_name","asc");
        }*/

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
        $id = (int) $this->uri->segment(4);
        $status = (string) $this->input->post('status');
        if (!in_array($status, array('0', '1'), true)) return $this->response->setStatusCode(400);
        $db = $this->Common_function_model->db->db;
        $db->transBegin();
        try {
            $member = $db->query('SELECT id, status, member_inviter_id, parent_user, type_of_user,
                subscription_amount_paid, expire_date, payment_proof_image FROM login_master
                WHERE id = ? AND is_deleted = 0 FOR UPDATE', array($id))->getRowArray();
            if (!$member || ($member['member_inviter_id'] && (int) $member['subscription_amount_paid'] !== 1)) {
                $db->transRollback();
                return $this->response->setStatusCode(409)->setJSON(array('message' => 'Review and activate the member in Edit User.'));
            }
            $db->table('login_master')->where('id', $id)->update(array('status' => (int) $status));
            if ((int) $member['status'] === 2 && $status === '1') {
                $model = $this->Common_function_model;
                $model->add_newuser_income($id, $this->admin_session['id']);
                $model->parent_user_point($member['parent_user'], $id);
                $model->user_n_parent_user_points($member['parent_user']);
                if ((int) $member['subscription_amount_paid'] === 1) {
                    $plan = $db->table('user_type')->where('id', $member['type_of_user'])->get()->getRowArray();
                    if (!$plan) throw new \RuntimeException('Missing plan.');
                    $this->recordFirstMembership($db, $id, $plan, $member);
                } else {
                    // Keep the legacy complimentary membership history for non-request accounts.
                    $db->table('renew_membership_transaction_history')->insert(array(
                        'user_id' => $id, 'type' => 'Special', 'payment_type' => 1, 'platform_type' => 1,
                        'membership_fees' => 0, 'amount' => 0, 'year' => 0, 'status' => 2,
                        'renew_image' => $member['payment_proof_image'], 'expire_date' => $member['expire_date'],
                        'created_date' => date('Y-m-d H:i:s'), 'created_by' => $this->admin_session['id']
                    ));
                }
            }
            if (!$db->transStatus() || !$db->transCommit()) throw new \RuntimeException('Status update failed.');
        } catch (\Throwable $exception) {
            $db->transRollback();
            return $this->response->setStatusCode(409)->setJSON(array('message' => 'Check membership and payment details.'));
        }

        //update partnership level
        $this->Common_function_model->update_partnership_level($id);
        $this->Common_function_model->update_bonus_percentage($member['parent_user']);
        $searchsort_session = $this->session->userdata('user_master_sortsearchpage_data');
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
        if ($this->user_module['delete_module'] != 1) {
            return $this->response->setStatusCode(403)->setJSON(array(
                'success' => false,
                'message' => 'You do not have permission to delete users.'
            ));
        }

        $user_ids = (array) $this->input->post('myarray');
        $single_id = (int) $this->input->post('single_remove_id');
        if ($single_id > 0) {
            $user_ids[] = $single_id;
        }

        $user_ids = array_unique(array_filter(array_map('intval', $user_ids)));
        if (empty($user_ids)) {
            return $this->response->setStatusCode(400)->setJSON(array(
                'success' => false,
                'message' => 'Please select a user to delete.'
            ));
        }

        $db = $this->Common_function_model->db->db;
        $db->transBegin();
        $deleted_ids = array();

        foreach ($user_ids as $user_id) {
            if ($this->soft_delete_user($user_id)) {
                $deleted_ids[] = $user_id;
            }
        }

        if ($db->transStatus() === false) {
            $db->transRollback();
            return $this->response->setStatusCode(500)->setJSON(array(
                'success' => false,
                'message' => 'User could not be deleted. Please try again.'
            ));
        }

        $db->transCommit();

        if (empty($deleted_ids)) {
            return $this->response->setStatusCode(404)->setJSON(array(
                'success' => false,
                'message' => 'User was not found or was already deleted.'
            ));
        }

        return $this->response->setJSON(array(
            'success' => true,
            'message' => count($deleted_ids) === 1 ? 'User deleted successfully.' : 'Users deleted successfully.',
            'deleted_ids' => $deleted_ids
        ));
    }

    private function soft_delete_user($user_id)
    {
        $users = $this->Common_function_model->getmultiple_tables_records(
            'login_master',
            array('id', 'parent_user', 'is_deleted'),
            '', '', '',
            'id = '.(int) $user_id
        );
        if (empty($users) || $users[0]['is_deleted'] == 1) {
            return false;
        }

        $parent_id = (int) $users[0]['parent_user'];
        $now = date('Y-m-d H:i:s');

        $this->Common_function_model->update('login_master', array(
            'is_deleted' => 1,
            'status' => 0,
            'modified_by' => $this->admin_session['id'],
            'modified_at' => $now
        ), array('id' => $user_id));

        $this->Common_function_model->update_partnership_level($user_id);
        $this->Common_function_model->update_bonus_percentage($parent_id);

        return true;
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
        $searchsort_session = $this->session->userdata('user_master_sortsearchpage_data');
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
     public function check_pan_number_post(){
      $user_id = $this->input->post("user_id");
      $pan_number = $this->input->post("pan_number");

      $condition = "pan_number like '".$pan_number."'";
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
    public function check_pan_number($pan_number = '', $user_id = '') {
        if(empty($user_id)){
          $user_id = $this->input->post('user_id');
        }

        if (!empty($pan_number) && $pan_number != '' && !empty($user_id) && $user_id != '') {
            $pan_number = $pan_number;
            $user_id = $user_id;
            $boolean = 'yes';
        } else {
            $pan_number = $this->input->post('pan_number');
            $user_id = $this->input->post('user_id');
            $boolean = 'no';
        }
        $where_str = '';
        $message = '';

        if (!empty($pan_number)) {
            if (!empty($user_id) && !empty($pan_number)) {
                $where_str = ' id != ' . $user_id . ' AND pan_number = "' . $pan_number . '"';
            } else if (!empty($pan_number)) {
                $where_str = ' pan_number = "' . $pan_number . '"';
            }
           $field = array('id', 'first_name', 'pan_number', 'status');
           $sq_data_all = array
            (
            "table" => 'login_master',
            "fields" => $field,
            "wherestring" =>$where_str
           );
            $check_pan_number = $this->Common_function_model->getmultiple_tables($sq_data_all);

            if (!empty($check_pan_number)) {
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
        $ids = array_filter(array_map('intval', (array) $this->input->post('myarray')));
        $status = (string) $this->input->post('status');
        if ($ids && in_array($status, array('0', '1'), true)) {
            $this->Common_function_model->db->db->table('login_master')->whereIn('id', $ids)
                ->where('status !=', 2)->where('is_deleted', 0)
                ->groupStart()->where('member_inviter_id', null)->orWhere('subscription_amount_paid', 1)->groupEnd()
                ->update(array('status' => (int) $status));
        }
        $searchsort_session = $this->session->userdata('user_master_sortsearchpage_data');
        echo $pagingid = !empty($searchsort_session['uri_segment']) ? $searchsort_session['uri_segment'] : 0;
      }
    }
    public function get_state_get(){
      $country_id = (int) $this->input->get('country_id');

      $condition = "country_id = ".$country_id;
      $state = $this->common_function_model->getmultiple_tables_records("state_master",array("id","state_name"),"","","",$condition,"","","","state_name","asc");
      $html = '<option value="">Select State</option>';
      if(!empty($state)){
        foreach($state as $val){
          $html .= "<option value='".$val['id']."'>".ucwords($val['state_name'])."</option>";
        }
      }
      echo $html;
    }
    public function get_city_get(){
      $state_id = (int) $this->input->get('state_id');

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
      $city_id = $this->input->get('city_id');

      $condition = "city_id = ".$city_id;
      $district = $this->common_function_model->getmultiple_tables_records("area_management",array("id","area_name"),"","","",$condition,"","","","area_name","asc");

      $html = '<option value="" >Select Area</option>';
      if(!empty($district)){
        foreach($district as $val){
          $html .= "<option value='".$val['id']."'>".ucwords($val['area_name'])."</option>";
        }
      }
      echo $html;
    }
    public function get_district_get(){
      $state_id = $this->input->get('city_id');

      $condition = "city_id = ".$state_id;
      $city = $this->common_function_model->getmultiple_tables_records("district_management",array("id","district_name"),"","","",$condition,"","","","district_name","asc");

      $html = '<option value="" >Select District</option>';
      if(!empty($city)){
        foreach($city as $val){
          $html .= "<option value='".$val['id']."'>".ucwords($val['district_name'])."</option>";
        }
      }
      echo $html;
    }
    public function get_forum_get(){
      $chapter_id = (int) $this->input->get('chapter_id');

      $condition = "chapter_id = ".$chapter_id." and status = 1 and is_deleted = 0";
      $circles = $this->common_function_model->getmultiple_tables_records("forum_management",array("id","name"),"","","",$condition,"","","","name","asc");

      $html = '<option value="" >Select Circle</option>';
      if(!empty($circles)){
        foreach($circles as $val){
          $html .= "<option value='".(int) $val['id']."'>".esc(ucwords($val['name']))."</option>";
        }
      }
      return $this->response->setContentType('text/html')->setBody($html);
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
    public function remove_payment_proof_image_get(){
      $id = $this->input->get("id");

      $condition = "id = ".$id;
      $payment_proof_image = $this->Common_function_model->getmultiple_tables_records("login_master",array("payment_proof_image"),"","","",$condition);

      if(!empty($payment_proof_image) && !empty($payment_proof_image[0]["payment_proof_image"]))

        $big = $this->config->item("payment_proof_big_path");
        $thumb = $this->config->item("kyc_pic_thumb_path");
        if(file_exists($big.$payment_proof_image[0]["payment_proof_image"])){
          unlink($big.$payment_proof_image[0]["payment_proof_image"]);
        }
        if(file_exists($thumb.$payment_proof_image[0]["payment_proof_image"])){
          unlink($thumb.$payment_proof_image[0]["payment_proof_image"]);
        }

        $this->Common_function_model->update("login_master",array("payment_proof_image"=>""),"id = ".$id);

    }
    public function remove_aadharcard_front_image_get(){
      $id = $this->input->get("id");

      $condition = "id = ".$id;
      $aadharcard_front_image = $this->Common_function_model->getmultiple_tables_records("login_master",array("aadharcard_front_image"),"","","",$condition);

      if(!empty($aadharcard_front_image) && !empty($aadharcard_front_image[0]["aadharcard_front_image"]))

        $big = $this->config->item("kyc_pic_big_path");
        $thumb = $this->config->item("kyc_pic_thumb_path");
        if(file_exists($big.$aadharcard_front_image[0]["aadharcard_front_image"])){
          unlink($big.$aadharcard_front_image[0]["aadharcard_front_image"]);
        }
        if(file_exists($thumb.$aadharcard_front_image[0]["aadharcard_front_image"])){
          unlink($thumb.$aadharcard_front_image[0]["aadharcard_front_image"]);
        }

        $this->Common_function_model->update("login_master",array("aadharcard_front_image"=>""),"id = ".$id);

    }
    public function remove_aadharcard_back_image_get(){
      $id = $this->input->get("id");

      $condition = "id = ".$id;
      $aadharcard_back_image = $this->Common_function_model->getmultiple_tables_records("login_master",array("aadharcard_back_image"),"","","",$condition);

      if(!empty($aadharcard_back_image) && !empty($aadharcard_back_image[0]["aadharcard_back_image"]))

        $big = $this->config->item("kyc_pic_big_path");
        $thumb = $this->config->item("kyc_pic_thumb_path");
        if(file_exists($big.$aadharcard_back_image[0]["aadharcard_back_image"])){
          unlink($big.$aadharcard_back_image[0]["aadharcard_back_image"]);
        }
        if(file_exists($thumb.$aadharcard_back_image[0]["aadharcard_back_image"])){
          unlink($thumb.$aadharcard_back_image[0]["aadharcard_back_image"]);
        }

        $this->Common_function_model->update("login_master",array("aadharcard_back_image"=>""),"id = ".$id);

    }
    public function remove_pancard_image_get(){
      $id = $this->input->get("id");

      $condition = "id = ".$id;
      $pancard_image = $this->Common_function_model->getmultiple_tables_records("login_master",array("pancard_image"),"","","",$condition);

      if(!empty($pancard_image) && !empty($pancard_image[0]["pancard_image"]))

        $big = $this->config->item("kyc_pic_big_path");
        $thumb = $this->config->item("kyc_pic_thumb_path");
        if(file_exists($big.$pancard_image[0]["pancard_image"])){
          unlink($big.$pancard_image[0]["pancard_image"]);
        }
        if(file_exists($thumb.$pancard_image[0]["pancard_image"])){
          unlink($thumb.$pancard_image[0]["pancard_image"]);
        }

        $this->Common_function_model->update("login_master",array("pancard_image"=>""),"id = ".$id);

    }
    public function remove_driving_license_image_get(){
      $id = $this->input->get("id");

      $condition = "id = ".$id;
      $driving_license_image = $this->Common_function_model->getmultiple_tables_records("login_master",array("driving_license_image"),"","","",$condition);

      if(!empty($driving_license_image) && !empty($driving_license_image[0]["driving_license_image"]))

        $big = $this->config->item("kyc_pic_big_path");
        $thumb = $this->config->item("kyc_pic_thumb_path");
        if(file_exists($big.$driving_license_image[0]["driving_license_image"])){
          unlink($big.$driving_license_image[0]["driving_license_image"]);
        }
        if(file_exists($thumb.$driving_license_image[0]["driving_license_image"])){
          unlink($thumb.$driving_license_image[0]["driving_license_image"]);
        }

        $this->Common_function_model->update("login_master",array("driving_license_image"=>""),"id = ".$id);

    }

    public function import_user_post()
    {
        if (empty($_FILES['file']['tmp_name'])) {
            echo 'Please select a CSV file.';
            return;
        }

        $extension = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
        if ($extension !== 'csv') {
            echo 'Only CSV files are supported. Download the sample CSV and use the same format.';
            return;
        }

        $handle = fopen($_FILES['file']['tmp_name'], 'r');
        $headers = fgetcsv($handle);
        if (empty($headers)) {
            fclose($handle);
            echo 'The CSV file is empty.';
            return;
        }

        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);
        $headers = array_map('trim', $headers);
        $required_headers = array('First Name', 'Last Name', 'Email', 'Role Type', 'Mobile Number', 'Password');
        if (array_diff($required_headers, $headers)) {
            fclose($handle);
            echo 'CSV columns do not match the sample format.';
            return;
        }

        $imported = 0;
        $skipped = 0;
        $row_number = 1;

        while (($values = fgetcsv($handle)) !== false) {
            $row_number++;
            $values = array_pad($values, count($headers), '');
            $row = array_combine($headers, array_slice($values, 0, count($headers)));
            $row = array_map('trim', $row);

            if (empty(array_filter($row))) {
                continue;
            }

            if (!$this->valid_import_user($row)) {
                $skipped++;
                continue;
            }

            $existing = $this->Common_function_model->getmultiple_tables(array(
                'table' => 'login_master',
                'fields' => array('id'),
                'condition' => array('email' => $row['Email'])
            ));
            if (!empty($existing)) {
                $skipped++;
                continue;
            }

            $role_id = $this->find_import_id('user_role', 'name', $row['Role Type']);
            $chapter_id = $this->find_import_id('chapter_management', 'name', $row['Chapter Name'] ?? '');
            $forum_id = $this->find_import_id('forum_management', 'name', $row['Circle Name'] ?? '');
            $country_id = $this->find_import_id('country_master', 'country_name', $row['Country'] ?? '');
            $state_id = $this->find_import_id('state_master', 'state_name', $row['State'] ?? '');
            $city_id = $this->find_import_id('city_management', 'city_name', $row['City'] ?? '');
            $area_id = $this->find_import_id('area_management', 'area_name', $row['Area'] ?? '');
            $parent_id = $this->find_import_id('login_master', 'email', $row['Parent Email'] ?? '');
            $user_type_id = $this->find_import_id('user_type', 'user_type', $row['User Type'] ?? '');

            if ($role_id <= 0) {
                $skipped++;
                continue;
            }

            $join_date = $this->import_date($row['Join Date'] ?? '');
            $user_data = array(
                'first_name' => $row['First Name'],
                'last_name' => $row['Last Name'],
                'email' => $row['Email'],
                'role_type' => $role_id,
                'type_of_user' => $user_type_id,
                'mobile_primary' => $row['Mobile Number'],
                'password' => $this->Common_function_model->encrypt_script($row['Password']),
                'actual_password' => $row['Password'],
                'address' => $row['Address'] ?? '',
                'country_id' => $country_id,
                'state_id' => $state_id,
                'city_id' => $city_id,
                'area_id' => $area_id,
                'postcode' => $row['Postcode'] ?? '',
                'dob' => $this->import_date($row['DOB'] ?? ''),
                'anniversary_date' => $this->import_date($row['Anniversary Date'] ?? ''),
                'join_date' => $join_date,
                'expire_date' => $join_date ? date('Y-m-d', strtotime('+1 year', strtotime($join_date))) : null,
                'website' => $row['Website'] ?? '',
                'house_no' => $row['House No'] ?? '',
                'landmark' => $row['Landmark'] ?? '',
                'pan_number' => $row['PAN Number'] ?? '',
                'office_phone' => $row['Office Phone'] ?? '',
                'residence_phone' => $row['Residence Phone'] ?? '',
                'parent_user' => $parent_id,
                'subscription_amount_paid' => strcasecmp($row['Subscription Paid'] ?? '', 'Yes') === 0 ? 1 : 2,
                'status' => 2,
                'is_deleted' => 0,
                'created_by' => $this->admin_session['id'],
                'created_date' => date('Y-m-d H:i:s')
            );

            $user_id = $this->Common_function_model->insert($this->table_name, $user_data);
            if (empty($user_id)) {
                $skipped++;
                continue;
            }

            $this->Common_function_model->insert('user_chapter_forum_transaction', array(
                'user_id' => $user_id,
                'chapter_id' => $chapter_id,
                'forum_id' => $forum_id,
                'role_type' => $role_id,
                'created_by' => $this->admin_session['id'],
                'created_at' => date('Y-m-d H:i:s')
            ));
            $this->set_imported_user_code($user_id, $city_id, $user_type_id);
            $imported++;
        }

        fclose($handle);
        echo $imported.' user(s) imported. '.$skipped.' row(s) skipped.';
    }

    public function check_unique_user_email($email)
    {
        $user_id = (int) $this->input->post('user_id');
        $email = mysqli_real_escape_string($this->db->conn_id, trim($email));
        $condition = 'email = "'.$email.'"';
        if ($user_id > 0) {
            $condition .= ' and id != '.$user_id;
        }

        $users = $this->Common_function_model->getmultiple_tables_records(
            'login_master', array('id'), '', '', '', $condition
        );
        return empty($users);
    }

    private function valid_import_user($row)
    {
        return preg_match('/^[a-zA-Z ]{2,100}$/', $row['First Name'])
            && preg_match('/^[a-zA-Z ]{2,100}$/', $row['Last Name'])
            && filter_var($row['Email'], FILTER_VALIDATE_EMAIL)
            && preg_match('/^[0-9]{10}$/', $row['Mobile Number'])
            && strlen($row['Password']) >= 6;
    }

    private function find_import_id($table, $field, $value)
    {
        if ($value === '') {
            return 0;
        }

        $records = $this->Common_function_model->getmultiple_tables(array(
            'table' => $table,
            'fields' => array('id'),
            'condition' => array($field => $value)
        ));
        return !empty($records) ? (int) $records[0]['id'] : 0;
    }

    private function import_date($value)
    {
        if ($value === '') {
            return null;
        }

        foreach (array('d-m-Y', 'Y-m-d', 'd/m/Y') as $format) {
            $date = \DateTime::createFromFormat($format, $value);
            if ($date && $date->format($format) === $value) {
                return $date->format('Y-m-d');
            }
        }
        return null;
    }

    private function set_imported_user_code($user_id, $city_id, $user_type_id)
    {
        $city = $this->Common_function_model->getmultiple_tables_records(
            'city_management', array('city_name'), '', '', '', 'id = '.(int) $city_id
        );
        $user_type = $this->Common_function_model->getmultiple_tables_records(
            'user_type', array('prefix'), '', '', '', 'id = '.(int) $user_type_id
        );
        if (empty($city)) {
            return;
        }

        $prefix = !empty($user_type[0]['prefix']) ? $user_type[0]['prefix'] : 'KWE';
        $code = $prefix.strtolower(substr($city[0]['city_name'], 0, 3)).'000'.$user_id;
        $this->Common_function_model->update('login_master', array('unique_code' => $code), array('id' => $user_id));
    }

    public function import_user_legacy_post(){

        if(isset($_FILES["file"]["name"]))
        {
          $path = $_FILES["file"]["tmp_name"];
          $object = PHPExcel_IOFactory::load($path);
          foreach($object->getWorksheetIterator() as $worksheet)
          {
            $highestRow = $worksheet->getHighestRow();
            $highestColumn = $worksheet->getHighestColumn();
            for($row=2; $row<=$highestRow; $row++)
            {
                $first_name = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
                $last_name = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
                $email = $worksheet->getCellByColumnAndRow(3, $row)->getValue();
                $role_type = $worksheet->getCellByColumnAndRow(4, $row)->getValue();
                //role
                 $sq_data_all = array(
                    "table" => 'user_role',
                    "fields"  =>  array('id,name'),
                    "condition" => array('name'=>trim($role_type))
                );
                $role_type_data = $this->Common_function_model->getmultiple_tables($sq_data_all);
                $chapter_id = $worksheet->getCellByColumnAndRow(5, $row)->getValue();
                //chapter
                 $sq_data_all = array(
                    "table" => 'chapter_management',
                    "fields"  =>  array('id,name'),
                    "condition" => array('name'=>trim($chapter_id))
                );
                $chapter_data = $this->Common_function_model->getmultiple_tables($sq_data_all);
                $forum_id = $worksheet->getCellByColumnAndRow(6, $row)->getValue();
                //forum
                 $sq_data_all = array(
                    "table" => 'forum_management',
                    "fields"  =>  array('id,name'),
                    "condition" => array('name'=>trim($forum_id))
                );
                $forum_data = $this->Common_function_model->getmultiple_tables($sq_data_all);
                $mobile = $worksheet->getCellByColumnAndRow(7, $row)->getValue();
                $password = $this->Common_function_model->encrypt_script($worksheet->getCellByColumnAndRow(8, $row)->getValue());
                $address = $worksheet->getCellByColumnAndRow(9, $row)->getValue();
                $state = $worksheet->getCellByColumnAndRow(10, $row)->getValue();
                //forum
                 $sq_data_all = array(
                    "table" => 'state_master',
                    "fields"  =>  array('id,state_name'),
                    "condition" => array('state_name'=>trim($state))
                );
                $state_data = $this->Common_function_model->getmultiple_tables($sq_data_all);
                $city = $worksheet->getCellByColumnAndRow(11, $row)->getValue();
                //forum
                 $sq_data_all = array(
                    "table" => 'city_management',
                    "fields"  =>  array('id,city_name'),
                    "condition" => array('city_name'=>trim($city))
                );
                $city_data = $this->Common_function_model->getmultiple_tables($sq_data_all);
                $district = $worksheet->getCellByColumnAndRow(12, $row)->getValue();
                //forum
                 $sq_data_all = array(
                    "table" => 'district_management',
                    "fields"  =>  array('id,district_name'),
                    "condition" => array('district_name'=>trim($district))
                );
                $district_data = $this->Common_function_model->getmultiple_tables($sq_data_all);
                $area = $worksheet->getCellByColumnAndRow(13, $row)->getValue();
                //forum
                 $sq_data_all = array(
                    "table" => 'area_management',
                    "fields"  =>  array('id,area_name'),
                    "condition" => array('area_name'=>trim($area))
                );
                $area_data = $this->Common_function_model->getmultiple_tables($sq_data_all);
                $postal_code = $worksheet->getCellByColumnAndRow(14, $row)->getValue();
                $dob = $worksheet->getCellByColumnAndRow(15, $row)->getValue();
                $anniversary_date = $worksheet->getCellByColumnAndRow(16, $row)->getValue();
                $join_date = $worksheet->getCellByColumnAndRow(17, $row)->getValue();

                $website = $worksheet->getCellByColumnAndRow(18, $row)->getValue();
                $house_no = $worksheet->getCellByColumnAndRow(19, $row)->getValue();
                $landmark = $worksheet->getCellByColumnAndRow(20, $row)->getValue();
                $pan_number = $worksheet->getCellByColumnAndRow(21, $row)->getValue();
                $office_phone = $worksheet->getCellByColumnAndRow(22, $row)->getValue();
                $residence_phone = $worksheet->getCellByColumnAndRow(23, $row)->getValue();
                $parent_user = $worksheet->getCellByColumnAndRow(24, $row)->getValue();
                //forum
                 $sq_data_all = array(
                    "table" => 'login_master',
                    "fields"  =>  array('id,email'),
                    "condition" => array('email'=>trim($parent_user))
                );
                $parent_data = $this->Common_function_model->getmultiple_tables($sq_data_all);
                $subscription_amount_paid = $worksheet->getCellByColumnAndRow(25, $row)->getValue();

            $condition = "email = '".trim($email)."'";
            $checkuser = $this->Common_function_model->getmultiple_tables_records("login_master",array("id"),"","","",$condition);
            
            if(empty($checkuser))
            {
                $data = array(
                        'first_name'  => $first_name,
                        'last_name'  => $last_name,
                        'email'  => $email,
                        'role_type'  => !empty($role_type_data[0]['id'])?$role_type_data[0]['id']:'',
                        'mobile_primary'  => $mobile,
                        'password'  => $password,                
                        'address'   => $address,
                        'state_id' => !empty($state_data[0]['id'])?$state_data[0]['id']:'',
                        'city_id'    => !empty($city_data[0]['id'])?$city_data[0]['id']:'',
                        'district_id' => !empty($district_data[0]['id'])?$district_data[0]['id']:'',
                        'area_id' => !empty($area_data[0]['id'])?$area_data[0]['id']:'',
                        'postcode'  => $postal_code,
                        'dob'  => (!empty($dob)?date("Y-m-d",strtotime($dob)):NULL),
                        'anniversary_date'  => (!empty($anniversary_date)?date("Y-m-d",strtotime($anniversary_date)):NULL),
                        'join_date'   => (!empty($join_date)?date("Y-m-d",strtotime($join_date)):NULL),
                        "website"  =>  $website,
                        "house_no"  =>  $house_no,
                        "landmark"  =>  $landmark,
                        "pan_number"  =>  $pan_number,
                        "office_phone"  =>  $office_phone,
                        "residence_phone"  =>  $residence_phone,
                        "parent_user"  =>  !empty($parent_data[0]['id'])?$parent_data[0]['id']:'',
                        "subscription_amount_paid" => (!empty($subscription_amount_paid) && $subscription_amount_paid == 'Yes')?'1':'2',
                        "expire_date" => date('Y-m-d', strtotime('+1 year', strtotime($join_date)) ),
                        'status' => 2
                        );
                          
                        $inserted_data = $this->Common_function_model->insert($this->table_name, $data);
                        $cityid = !empty($city_data[0]['id'])?$city_data[0]['id']:'';
                        if(!empty($cityid))
                        {
                            $condition = "id = ".$cityid;
                            $citydata = $this->Common_function_model->getmultiple_tables_records("city_management",array("city_name,short_name"),"","","",$condition,"","","","","");
                            $ccode = substr($citydata[0]['city_name'], 0, 3);
                            $unique_code = 'kwe'.strtolower($ccode).'000'.$inserted_data;
                            //update to db
                            $lcondition = "id = ".$inserted_data;
                            $ldata["unique_code"] = $unique_code;
                            $this->Common_function_model->update("login_master", $ldata,$lcondition);
                        }
                        //echo $this->db->last_query();
                        //echo $inserted_data;
                        $chapter_id = !empty($chapter_data[0]['id'])?$chapter_data[0]['id']:'';
                        $forum_id = !empty($forum_data[0]['id'])?$forum_data[0]['id']:'';
                          $user_chapter_forum = array(
                              "user_id"   =>  $inserted_data,
                              "chapter_id"  =>  ($role_type != 2) ? $chapter_id : 0,
                              "forum_id"  =>  ($role_type != 2) ? $forum_id : 0,
                              "role_type" =>  $role_type,
                            );

                          $this->common_function_model->insert("user_chapter_forum_transaction",$user_chapter_forum);
            }

            }
          }
           
           echo 'Data Imported successfully';
        }       
    }
    public function renew_membership_post()
    {
        $user_id = (int) $this->input->post('renew_user_id');
        $year = (int) $this->input->post('year');
        if ($user_id <= 0 || $year < 1 || $year > 10 || empty($_FILES['file']['name'])) {
            return $this->renew_membership_error('Please enter valid renewal details and receipt.');
        }

        $user = $this->Common_function_model->getmultiple_tables_records(
            'login_master as l',
            array(
                'l.id', 'l.expire_date', 'l.parent_user',
                'COALESCE(ut.subscription_amount, 0) as membership_rate',
                'COALESCE(ui.renewal_wallat_amount, 0) as wallet_amount'
            ),
            array(
                'user_type as ut' => 'ut.id = l.type_of_user',
                'user_income as ui' => 'ui.user_id = l.id'
            ),
            'left',
            '',
            'l.id = '.$user_id.' and l.is_deleted = 0'
        );
        if (empty($user) || (float) $user[0]['membership_rate'] <= 0) {
            return $this->renew_membership_error('Membership amount is not configured for this user.');
        }

        $membership_fees = (float) $user[0]['membership_rate'] * $year;
        $wallet_amount = min((float) $user[0]['wallet_amount'], $membership_fees);
        $renew_amount = max(0, $membership_fees - $wallet_amount);
        $current_expiry = strtotime((string) $user[0]['expire_date']);
        $start_date = $current_expiry && $current_expiry > time() ? $user[0]['expire_date'] : date('Y-m-d');
        $expire_date = date('Y-m-d', strtotime('+'.$year.' year', strtotime($start_date)));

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
        if ($renew_image === '') {
            return $this->renew_membership_error('The transaction receipt could not be uploaded.');
        }
        
        $renewal_data = array(
            "user_id" => $user_id,
            "membership_fees" => $membership_fees,
            "used_wallet_amount" => $wallet_amount,
            "amount" => $renew_amount,
            "platform_type" => '1',
            "year" => $year,
            "renew_image" => $renew_image,
            "expire_date"=> $expire_date,
            "status" => 2,
            "created_date" => date('Y-m-d H:i:s'),
            "created_by"   => $this->admin_session['id'],
           
        );

        $db = $this->Common_function_model->db->db;
        $db->transBegin();
        try {
            $this->Common_function_model->update(
                'login_master',
                array('status' => 1, 'expire_date' => $expire_date),
                'id = '.$user_id
            );
            $this->Common_function_model->update(
                'user_income',
                array('renewal_wallat_amount' => 0),
                'user_id = '.$user_id
            );
            $renewal_id = $this->Common_function_model->insert('renew_membership_transaction_history', $renewal_data);
            if (!$renewal_id || !$this->Common_function_model->parent_user_income(
                $user_id, '1', $this->admin_session['id'], 'renewal', $renewal_id, $membership_fees
            )) {
                throw new \RuntimeException('Renewal income could not be recorded.');
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Membership renewal failed.');
            }
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Membership renewal failed: '.$exception->getMessage());
            return $this->renew_membership_error($this->lang->line('common_error_msg'));
        }

        $parent_user_id = !empty($user[0]['parent_user']) ? (int) $user[0]['parent_user'] : 0;
        if ($parent_user_id > 0) {
            $this->Common_function_model->renew_member_point($parent_user_id, $user_id, $year);
            $this->Common_function_model->user_n_parent_user_points($parent_user_id);
        }

        $expire_date_formatted = date('d M Y', strtotime($expire_date));
        $year_label = $year === 1 ? 'year' : 'years';
        $response = array(
            "status" => $this->lang->line('message_type_success'),
            "message" => "Membership renewed for {$year} {$year_label}. New expiry: {$expire_date_formatted}."
        );
        $this->session->set_flashdata('response', $response);
        redirect($this->user_type.'/'.$this->viewname);
    }

    private function renew_membership_error($message)
    {
        $this->session->set_flashdata('response', array(
            'status' => $this->lang->line('message_type_failed'),
            'message' => $message
        ));
        redirect($this->user_type.'/'.$this->viewname);
    }

    public function dashboard_get()
    {
      $id = $this->uri->segment(4);
      $match = array('lm.id' => $id);
      $dummy_image = $this->config->item("dummy_user_image");
      $user_thumb = $this->config->item("user_pic_thumb_url");
        $join_tables = array(
          "user_chapter_forum_transaction as ucft"  =>  "ucft.user_id = lm.id",
          "chapter_management as cm" =>  "cm.id = ucft.chapter_id",
          "forum_management as fm" =>  "fm.id = ucft.forum_id",
          "business_payment_transaction as bpt"  =>  "lm.id = bpt.to_user_id",
          "business_business_transaction as bbt"  => "bpt.id = bbt.business_payment_id",
          "percentage_chart as pc" =>  "pc.id = lm.chapter_mentor_level",
          "percentage_chart as pc1" =>  "pc1.id = lm.partnership_level",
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
          "lm.account_type",
          "lm.parent_user",
          "lm.kyc_type",
          "lm.aadharcard_front_image",
          "lm.aadharcard_back_image",
          "lm.pancard_image",
          "lm.driving_license_image",
          "lm.user_badge",
          "lm.unique_code",
          "lm.subscription_amount_paid",
          "pc.designation as chapter_designation",
          "pc1.designation",
          "ucft.forum_id as forum_id",
          "case when lm.role_type = 3 then 'President' when lm.role_type = 1 then 'Super admin' when lm.role_type = 2 then 'Admin' when lm.role_type = 4 then 'vice president' when lm.role_type = 5 then 'Circle Leader'
        when lm.role_type = 6 then 'Deputy Circle Leader' when lm.role_type then 'Member' end as role_type",
          'CAST(ROUND(AVG(bbt.ratting)) AS DECIMAL(10,0)) as ratings',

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
        //get degignation
        //user team list
        /*$condition = "id = ".$id;
       
        $team_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,GetFamilyTree(id) as team"),"","","",$condition,"","","","","");
        $team =$team_list[0]['team'];
        $team_array = explode(',', $team);
        $total_team_member = count( $team_array);
        $designation =  get_percentage($total_team_member,'designation');
        $result[0]['designation'] = $designation;*/
        $data['editRecord'] = $result;
        //pr($result);
        $data['team_chapter'] = $this->Common_function_model->get_chapter_mentor($id);
        //pr($result);
        $fields = array(
          'am.id',
              'cm.name as chapter_name',
          'fm.name as forum_name',
              'am.status',
          'concat_ws(" ",lm.first_name,lm.last_name) as user_name',
          'am.created_at  '
          
        );

        $join_tables = array(
              "chapter_management as cm" => "cm.id = am.chapter_id",
          "forum_management as fm" => "fm.id = am.forum_id",
          "login_master as lm" => "lm.id = am.user_id",
        );
        $where = "user_id =".$id;
        
        $q_data_all = array(
            "table" => 'assign_chapter_management as am',
            "fields" => $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "wherestring" => $where,
        );
        $data['my_chapter'] = $this->Common_function_model->getmultiple_tables($q_data_all);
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
      /*$condition = "from_user_id  = ".$id." and business_type = 1";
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
      $condition = "(from_user_id  = ".$id." or to_user_id  = ".$id.") and business_type = 3";
      $data['eye_to_eye'] = $this->Common_function_model->getmultiple_tables_records("business_payment_transaction",array("count(*) as total"),"","","",$condition,"","","","created_date","asc");

      //GET USER Trasection DATA
      $condition = "created_by  = ".$id." and role_type = 8";
      $data['visitor_count'] = $this->Common_function_model->getmultiple_tables_records("login_master",array("count(*) as total"),"","","",$condition,"","","","created_date","asc");
        */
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
        
        // ReferralsGiven
        $condition = "brt.is_approved = 2 and DATE(brt.created_date) >='".$from."' and DATE(brt.created_date) <= '".$to."' and (bpt.from_user_id = '".$id."' or bpt.to_user_id = '".$id."')";
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = brt.business_payment_id",
        );
        $eyetoeye = $this->Common_function_model->getmultiple_tables_records("business_eyetoeye_transaction as brt",array("count(brt.created_date) as total"),$join_tables,"left","",$condition);

        // Visitors
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and created_by = ".$id." and role_type = 8 and is_deleted = 0  and status=1";
        $visitors = $this->Common_function_model->getmultiple_tables_records("login_master",array("count(id) as total"),"","","",$condition);

        // Meetings
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and user_id = ".$id;
        $meetings = $this->Common_function_model->getmultiple_tables_records("meeting_invite_users",array("count(id) as total"),"","","",$condition);

        // ReferralsGiven
        $condition = "brt.is_approved = 2 and DATE(brt.created_date) >='".$from."' and DATE(brt.created_date) <= '".$to."' and bpt.from_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = brt.business_payment_id",
        );
        $referral_given = $this->Common_function_model->getmultiple_tables_records("business_refferal_transaction as brt",array("count(brt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);

         // ReferralsReceived
        $condition = "brt.is_approved = 2 and DATE(brt.created_date) >='".$from."' and DATE(brt.created_date) <= '".$to."' and bpt.to_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = brt.business_payment_id",
        );
        $referral_received = $this->Common_function_model->getmultiple_tables_records("business_refferal_transaction as brt",array("count(brt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);
         $referral_given_amount = explode(',', $referral_given[0]['business_amount']);
        $referral_given_sum = array_sum($referral_given_amount);

        $referral_received_amount = explode(',', $referral_received[0]['business_amount']);
        $referral_received_sum = array_sum($referral_received_amount);
        // BusinessGiven
        $condition = "bbt.is_approved = 2 and DATE(bbt.created_date) >='".$from."' and DATE(bbt.created_date) <= '".$to."' and bpt.from_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = bbt.business_payment_id",
        );
        $business_given = $this->Common_function_model->getmultiple_tables_records("business_business_transaction as bbt",array("count(bbt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);
        // BusinessReceived
        $condition = "bbt.is_approved = 2 and DATE(bbt.created_date) >='".$from."' and DATE(bbt.created_date) <= '".$to."' and bpt.to_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = bbt.business_payment_id",
        );
        $business_received = $this->Common_function_model->getmultiple_tables_records("business_business_transaction as bbt",array("count(bbt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);
        //pr($business_received); exit;

        $business_given_amount = explode(',', $business_given[0]['business_amount']);
        $business_given_sum = array_sum($business_given_amount);

        $business_received_amount = explode(',', $business_received[0]['business_amount']);
        $business_received_sum = array_sum($business_received_amount);

        //week point
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and created_by = ".$id;
        $point_sum = $this->Common_function_model->getmultiple_tables_records("points_transaction_history",array("user_id,user_points,created_date,sum(user_points) as totalpoint"),"","","",$condition,"","","","created_date","asc");
        
        //week income
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and created_by = ".$id;
        $earning_sum = $this->Common_function_model->getmultiple_tables_records("user_income_history",array("user_id,created_date,sum(user_income) as totalearning"),"","","",$condition,"","","","created_date","asc");

        //week wallet
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and user_id = ".$id;
        $wallet_sum = $this->Common_function_model->getmultiple_tables_records("wallat_transaction_history",array("user_id,created_date,sum(amount) as totalearning"),"","","",$condition,"","","","created_date","asc");

        $data["week_eyetoeye"]          =  !empty($eyetoeye) ? $eyetoeye[0]['total'] : 0;
        $data["week_visitors"]          =  !empty($visitors) ? $visitors[0]['total'] : 0;
        $data["week_referral_given"]    =  !empty($referral_given) ?"Ã¢â€šÂ¹ " . $referral_given_sum :"Ã¢â€šÂ¹  0";
        $data["week_referral_received"] =  !empty($referral_received) ?"Ã¢â€šÂ¹ " . $referral_received_sum : "Ã¢â€šÂ¹  0";
        $data["week_business_given"]     =  !empty($business_given) ? "Ã¢â€šÂ¹ " .$business_given_sum : "Ã¢â€šÂ¹  0";
        $data["week_business_received"]  =  !empty($business_received) ? "Ã¢â€šÂ¹ " .$business_received_sum : "Ã¢â€šÂ¹ 0";
        $data["week_total_point"]          =  !empty($point_sum[0]['totalpoint']) ? $point_sum[0]['totalpoint'] : 0;
        $data["week_total_earning"]          =  !empty($earning_sum[0]['totalearning']) ? $earning_sum[0]['totalearning'] : 0;
        $data["week_total_wallet"]          =  !empty($wallet_sum[0]['totalearning']) ? $wallet_sum[0]['totalearning'] : 0;

        //onemonth
      $from =  date('Y-m-d', strtotime('today - 30 days'));
      // Eyetoeye
       /* $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and created_by = ".$id;
        $eyetoeye = $this->Common_function_model->getmultiple_tables_records("business_eyetoeye_transaction",array("count(id) as total"),"","","",$condition);*/
        $condition = "brt.is_approved = 2 and DATE(brt.created_date) >='".$from."' and DATE(brt.created_date) <= '".$to."' and (bpt.from_user_id = ".$id." or bpt.to_user_id = ".$id.")";
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = brt.business_payment_id",
        );
        $eyetoeye = $this->Common_function_model->getmultiple_tables_records("business_eyetoeye_transaction as brt",array("count(brt.created_date) as total"),$join_tables,"left","",$condition);
        // Visitors
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and created_by = ".$id." and role_type = 8 and is_deleted = 0  and status=1";
        $visitors = $this->Common_function_model->getmultiple_tables_records("login_master",array("count(id) as total"),"","","",$condition);

        // Meetings
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and user_id = ".$id;
        $meetings = $this->Common_function_model->getmultiple_tables_records("meeting_invite_users",array("count(id) as total"),"","","",$condition);

        // ReferralsGiven
        $condition = "brt.is_approved = 2 and DATE(brt.created_date) >='".$from."' and DATE(brt.created_date) <= '".$to."' and bpt.from_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = brt.business_payment_id",
        );
        $referral_given = $this->Common_function_model->getmultiple_tables_records("business_refferal_transaction as brt",array("count(brt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);

        // ReferralsReceived
        $condition = "brt.is_approved = 2 and DATE(brt.created_date) >='".$from."' and DATE(brt.created_date) <= '".$to."' and bpt.to_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = brt.business_payment_id",
        );
        $referral_received = $this->Common_function_model->getmultiple_tables_records("business_refferal_transaction as brt",array("count(brt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);
         $referral_given_amount = explode(',', $referral_given[0]['business_amount']);
        $referral_given_sum = array_sum($referral_given_amount);

        $referral_received_amount = explode(',', $referral_received[0]['business_amount']);
        $referral_received_sum = array_sum($referral_received_amount);

        // BusinessGiven
        $condition = "bbt.is_approved = 2 and DATE(bbt.created_date) >='".$from."' and DATE(bbt.created_date) <= '".$to."' and bpt.from_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = bbt.business_payment_id",
        );
        $business_given = $this->Common_function_model->getmultiple_tables_records("business_business_transaction as bbt",array("count(bbt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);
        // BusinessReceived
        $condition = "bbt.is_approved = 2 and DATE(bbt.created_date) >='".$from."' and DATE(bbt.created_date) <= '".$to."' and bpt.to_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = bbt.business_payment_id",
        );
        $business_received = $this->Common_function_model->getmultiple_tables_records("business_business_transaction as bbt",array("count(bbt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);
        //pr($business_received); exit;

        $business_given_amount = explode(',', $business_given[0]['business_amount']);
        $business_given_sum = array_sum($business_given_amount);

        $business_received_amount = explode(',', $business_received[0]['business_amount']);
        $business_received_sum = array_sum($business_received_amount);

        //month
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and created_by = ".$id;
        $point_sum = $this->Common_function_model->getmultiple_tables_records("points_transaction_history",array("user_id,user_points,created_date,sum(user_points) as totalpoint"),"","","",$condition,"","","","created_date","asc");
         //week income
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and created_by = ".$id;
        $earning_sum = $this->Common_function_model->getmultiple_tables_records("user_income_history",array("user_id,created_date,sum(user_income) as totalearning"),"","","",$condition,"","","","created_date","asc");

        //week wallet
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and user_id = ".$id;
        $wallet_sum = $this->Common_function_model->getmultiple_tables_records("wallat_transaction_history",array("user_id,created_date,sum(amount) as totalearning"),"","","",$condition,"","","","created_date","asc");
        $data["onemonth_eyetoeye"]          =  !empty($eyetoeye) ? $eyetoeye[0]['total'] : 0;
        $data["onemonth_visitors"]          =  !empty($visitors) ? $visitors[0]['total'] : 0;
        $data["onemonth_referral_given"]    =  !empty($referral_given) ? "Ã¢â€šÂ¹ " .$referral_given_sum : "Ã¢â€šÂ¹  0";
        $data["onemonth_referral_received"] =  !empty($referral_received) ? "Ã¢â€šÂ¹ " .$referral_received_sum: "Ã¢â€šÂ¹  0";
        $data["onemonth_business_given"]     =  !empty($business_given) ? "Ã¢â€šÂ¹ " .$business_given_sum : "Ã¢â€šÂ¹  0";
        $data["onemonth_business_received"]  =  !empty($business_received) ? "Ã¢â€šÂ¹ " .$business_received_sum : "Ã¢â€šÂ¹ 0";
        $data["onemonth_total_point"]          =  !empty($point_sum[0]['totalpoint']) ? $point_sum[0]['totalpoint'] : 0;
         $data["onemonth_total_earning"]          =  !empty($earning_sum[0]['totalearning']) ? $earning_sum[0]['totalearning'] : 0;
        $data["onemonth_total_wallet"]          =  !empty($wallet_sum[0]['totalearning']) ? $wallet_sum[0]['totalearning'] : 0;
        //threemonth
      $from =  date('Y-m-d', strtotime('today - 90 days'));
      // Eyetoeye
        /*$condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and created_by = ".$id;
        $eyetoeye = $this->Common_function_model->getmultiple_tables_records("business_eyetoeye_transaction",array("count(id) as total"),"","","",$condition);*/
        $condition = "brt.is_approved = 2 and DATE(brt.created_date) >='".$from."' and DATE(brt.created_date) <= '".$to."' and (bpt.from_user_id = '".$id."' or bpt.to_user_id = '".$id."')";
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = brt.business_payment_id",
        );
        $eyetoeye = $this->Common_function_model->getmultiple_tables_records("business_eyetoeye_transaction as brt",array("count(brt.created_date) as total"),$join_tables,"left","",$condition);
        // Visitors
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and created_by = ".$id." and role_type = 8 and is_deleted = 0  and status=1";
        $visitors = $this->Common_function_model->getmultiple_tables_records("login_master",array("count(id) as total"),"","","",$condition);

        // Meetings
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and user_id = ".$id;
        $meetings = $this->Common_function_model->getmultiple_tables_records("meeting_invite_users",array("count(id) as total"),"","","",$condition);

        // ReferralsGiven
        $condition = "brt.is_approved = 2 and DATE(brt.created_date) >='".$from."' and DATE(brt.created_date) <= '".$to."' and bpt.from_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = brt.business_payment_id",
        );
        $referral_given = $this->Common_function_model->getmultiple_tables_records("business_refferal_transaction as brt",array("count(brt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);

         // ReferralsReceived
        $condition = "brt.is_approved = 2 and DATE(brt.created_date) >='".$from."' and DATE(brt.created_date) <= '".$to."' and bpt.to_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = brt.business_payment_id",
        );
        $referral_received = $this->Common_function_model->getmultiple_tables_records("business_refferal_transaction as brt",array("count(brt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);
         $referral_given_amount = explode(',', $referral_given[0]['business_amount']);
        $referral_given_sum = array_sum($referral_given_amount);

        $referral_received_amount = explode(',', $referral_received[0]['business_amount']);
        $referral_received_sum = array_sum($referral_received_amount);
        // BusinessGiven
        $condition = "bbt.is_approved = 2 and DATE(bbt.created_date) >='".$from."' and DATE(bbt.created_date) <= '".$to."' and bpt.from_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = bbt.business_payment_id",
        );
        $business_given = $this->Common_function_model->getmultiple_tables_records("business_business_transaction as bbt",array("count(bbt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);
        // BusinessReceived
        $condition = "bbt.is_approved = 2 and DATE(bbt.created_date) >='".$from."' and DATE(bbt.created_date) <= '".$to."' and bpt.to_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = bbt.business_payment_id",
        );
        $business_received = $this->Common_function_model->getmultiple_tables_records("business_business_transaction as bbt",array("count(bbt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);
        //pr($business_received); exit;

        $business_given_amount = explode(',', $business_given[0]['business_amount']);
        $business_given_sum = array_sum($business_given_amount);

        $business_received_amount = explode(',', $business_received[0]['business_amount']);
        $business_received_sum = array_sum($business_received_amount);
        //month
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and created_by = ".$id;
        $point_sum = $this->Common_function_model->getmultiple_tables_records("points_transaction_history",array("user_id,user_points,created_date,sum(user_points) as totalpoint"),"","","",$condition,"","","","created_date","asc");
         //week income
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and created_by = ".$id;
        $earning_sum = $this->Common_function_model->getmultiple_tables_records("user_income_history",array("user_id,created_date,sum(user_income) as totalearning"),"","","",$condition,"","","","created_date","asc");

        //week wallet
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and user_id = ".$id;
        $wallet_sum = $this->Common_function_model->getmultiple_tables_records("wallat_transaction_history",array("user_id,created_date,sum(amount) as totalearning"),"","","",$condition,"","","","created_date","asc");

        $data["threemonth_eyetoeye"]          =  !empty($eyetoeye) ? $eyetoeye[0]['total'] : 0;
        $data["threemonth_visitors"]          =  !empty($visitors) ? $visitors[0]['total'] : 0;
        $data["threemonth_referral_given"]     =  !empty($referral_given) ? "Ã¢â€šÂ¹ " .$referral_given_sum : "Ã¢â€šÂ¹  0";
        $data["threemonth_referral_received"]  =  !empty($referral_received) ? "Ã¢â€šÂ¹ " .$referral_received_sum : "Ã¢â€šÂ¹ 0";
        $data["threemonth_business_given"]     =  !empty($business_given) ? "Ã¢â€šÂ¹ " .$business_given_sum : "Ã¢â€šÂ¹  0";
        $data["threemonth_business_received"]  =  !empty($business_received) ? "Ã¢â€šÂ¹ " .$business_received_sum : "Ã¢â€šÂ¹ 0";
         $data["threemonth_total_point"]          =  !empty($point_sum[0]['totalpoint']) ? $point_sum[0]['totalpoint'] : 0;
          $data["threemonth_total_earning"]          =  !empty($earning_sum[0]['totalearning']) ? $earning_sum[0]['totalearning'] : 0;
        $data["threemonth_total_wallet"]          =  !empty($wallet_sum[0]['totalearning']) ? $wallet_sum[0]['totalearning'] : 0;
        //lifetime
      $from =  '0000-00-00';
      // Eyetoeye
        /*$condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and created_by = ".$id;
        $eyetoeye = $this->Common_function_model->getmultiple_tables_records("business_eyetoeye_transaction",array("count(id) as total"),"","","",$condition);*/
        $condition = "brt.is_approved = 2 and DATE(brt.created_date) >='".$from."' and DATE(brt.created_date) <= '".$to."' and (bpt.from_user_id = '".$id."' or bpt.to_user_id = '".$id."')";
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = brt.business_payment_id",
        );
        $eyetoeye = $this->Common_function_model->getmultiple_tables_records("business_eyetoeye_transaction as brt",array("count(brt.created_date) as total"),$join_tables,"left","",$condition);
        // Visitors
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and created_by = ".$id." and role_type = 8 and is_deleted = 0  and status=1";
        $visitors = $this->Common_function_model->getmultiple_tables_records("login_master",array("count(id) as total"),"","","",$condition);

        // Meetings
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and user_id = ".$id;
        $meetings = $this->Common_function_model->getmultiple_tables_records("meeting_invite_users",array("count(id) as total"),"","","",$condition);

        // ReferralsGiven
        $condition = "brt.is_approved = 2 and DATE(brt.created_date) >='".$from."' and DATE(brt.created_date) <= '".$to."' and bpt.from_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = brt.business_payment_id",
        );
        $referral_given = $this->Common_function_model->getmultiple_tables_records("business_refferal_transaction as brt",array("count(brt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);

         // ReferralsReceived
        $condition = "brt.is_approved = 2 and DATE(brt.created_date) >='".$from."' and DATE(brt.created_date) <= '".$to."' and bpt.to_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = brt.business_payment_id",
        );
        $referral_received = $this->Common_function_model->getmultiple_tables_records("business_refferal_transaction as brt",array("count(brt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);
         $referral_given_amount = explode(',', $referral_given[0]['business_amount']);
        $referral_given_sum = array_sum($referral_given_amount);

        $referral_received_amount = explode(',', $referral_received[0]['business_amount']);
        $referral_received_sum = array_sum($referral_received_amount);
        // BusinessGiven
        $condition = "bbt.is_approved = 2 and DATE(bbt.created_date) >='".$from."' and DATE(bbt.created_date) <= '".$to."' and bpt.from_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = bbt.business_payment_id",
        );
        $business_given = $this->Common_function_model->getmultiple_tables_records("business_business_transaction as bbt",array("count(bbt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);
        // BusinessReceived
        $condition = "bbt.is_approved = 2 and DATE(bbt.created_date) >='".$from."' and DATE(bbt.created_date) <= '".$to."' and bpt.to_user_id = ".$id;
        $join_tables = array(
          "business_payment_transaction as bpt" =>  "bpt.id = bbt.business_payment_id",
        );
        $business_received = $this->Common_function_model->getmultiple_tables_records("business_business_transaction as bbt",array("count(bbt.id) as total","group_concat(FLOOR(bpt.amount)) as business_amount"),$join_tables,"left","",$condition);
        //pr($business_received); exit;

        $business_given_amount = explode(',', $business_given[0]['business_amount']);
        $business_given_sum = array_sum($business_given_amount);

        $business_received_amount = explode(',', $business_received[0]['business_amount']);
        $business_received_sum = array_sum($business_received_amount);
        //month
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and created_by = ".$id;
        $point_sum = $this->Common_function_model->getmultiple_tables_records("points_transaction_history",array("user_id,user_points,created_date,sum(user_points) as totalpoint"),"","","",$condition,"","","","created_date","asc");
         //week income
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and created_by = ".$id;
        $earning_sum = $this->Common_function_model->getmultiple_tables_records("user_income_history",array("user_id,created_date,sum(user_income) as totalearning"),"","","",$condition,"","","","created_date","asc");

        //week wallet
        $condition = "DATE(created_date) >='".$from."' and DATE(created_date) <= '".$to."' and user_id = ".$id;
        $wallet_sum = $this->Common_function_model->getmultiple_tables_records("wallat_transaction_history",array("user_id,created_date,sum(amount) as totalearning"),"","","",$condition,"","","","created_date","asc");

        $data["lifetime_eyetoeye"]          =  !empty($eyetoeye) ? $eyetoeye[0]['total'] : 0;
        $data["lifetime_visitors"]          =  !empty($visitors) ? $visitors[0]['total'] : 0;
        $data["lifetime_referral_given"]     =  !empty($referral_given) ? "Ã¢â€šÂ¹ " .$referral_given_sum : "Ã¢â€šÂ¹  0";
        $data["lifetime_referral_received"]  =  !empty($referral_received) ? "Ã¢â€šÂ¹ " .$referral_received_sum : "Ã¢â€šÂ¹ 0";
        $data["lifetime_business_given"]     =  !empty($business_given) ? "Ã¢â€šÂ¹ " .$business_given_sum : "Ã¢â€šÂ¹  0";
        $data["lifetime_business_received"]  =  !empty($business_received) ? "Ã¢â€šÂ¹ " .$business_received_sum : "Ã¢â€šÂ¹ 0";
         $data["lifetime_total_point"]          =  !empty($point_sum[0]['totalpoint']) ? $point_sum[0]['totalpoint'] : 0;
          $data["lifetime_total_earning"]          =  !empty($earning_sum[0]['totalearning']) ? $earning_sum[0]['totalearning'] : 0;
        $data["lifetime_total_wallet"]          =  !empty($wallet_sum[0]['totalearning']) ? $wallet_sum[0]['totalearning'] : 0;

        $data['title'] = "User dashboard";
      $data['main_content'] = $this->user_type . '/' . $this->viewname . "/dashboard";
      $data['footer_content'] = $this->user_type . '/' . $this->viewname . "/list_js";
      $this->load->view('admin/include/template', $data);
    }
    // Export data in CSV format 
     /*
      @Description: Function Add New User details
      @Author: Niral Patel
      @Input: -
      @Output: - export
      @Date: 29-9-2021
     */
    public function exportUSER_post(){ 
       
       // get data 
        $searchtext = '';
        $perpage = '';
        $searchtext = $this->input->post('searchtext');
         $sortfield = $this->input->post('sortfield');
         $sortby = $this->input->post('sortby');
         $perpage = $this->input->post('perpage');
         $allflag = $this->input->post('allflag');
         $chapter_id = $this->input->post("chapter_id");
        $city_id = $this->input->post("city_id");
       
        if (!empty($allflag) && ($allflag == 'all' || $allflag == 'changesorting' || $allflag == 'changesearch')) {
            $this->session->unset_userdata('user_master_sortsearchpage_data');
        }
        $data['sortfield'] = 'lm.id';
        $data['sortby'] = 'desc';
        $searchsort_session = $this->session->userdata('user_master_sortsearchpage_data');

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
                $sortfield = 'lm.id';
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
        if (!empty($uri_segment)) {
            $data['uri_segment'] = $uri_segment;
            } else {
                if (empty($allflag)) {
                    if (!empty($searchsort_session['uri_segment'])) {
                        $data['uri_segment'] = $searchsort_session['uri_segment'];
                        $uri_segment = $data['uri_segment'];
                    } else {
                        $data['uri_segment'] = '';
                    }
                } else {
                    $data['uri_segment'] = '';
                }
            }
        $condition = "lm.id = ".$this->admin_session['id'];

        $user_role = $this->Common_function_model->getmultiple_tables_records("login_master as lm",array("lm.id","lm.role_type"),"","","",$condition);

        $condition = "user_id = ".$this->admin_session['id'];
    
        $user_chapter_forum = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("id","user_id","role_type","chapter_id","forum_id"),"","","",$condition);

        //pr($user_chapter_forum); exit;

       /* $fields = array(
          'concat(lmp.first_name," ",lmp.last_name) as name',
          'concat(lmp.first_name," ",lmp.last_name) as parent_user',
          'lmp.status as parent_status',
          'lm.email',
          'lm.status',
          'lm.mobile_primary',
          'lm.profile_photo',
          'lm.role_type',
          'lm.user_badge',
          "lm.unique_code",
          "fm.name as forum_name",
          "cm.name as chapter_name",
          "cmn.area_name",
          "ut.subscription_amount",
          "fm.id as forum_id",
          "cm.id as chapter_id",
          "ui.renewal_wallat_amount",
          "c.membership_rate"
        );*/
         $fields = array(
          'lm.first_name',
          'lm.last_name',
          'lm.email',
          'usr.name as role_type',
          'cm.name as chapter_name',
          'fm.name as circle_name',
          'lm.mobile_primary',
          'lm.actual_password as password',
          'lm.address',
          'country.country_name',
          'state.state_name',
          'c.city_name',
          'cmn.area_name',
          'lm.postcode',
          'DATE_FORMAT(lm.dob, "%d-%m-%Y") as dob',
          'DATE_FORMAT(lm.anniversary_date, "%d-%m-%Y") as anniversary_date',
          'DATE_FORMAT(lm.join_date, "%d-%m-%Y") as join_date',
          'lm.website',
          'lm.house_no',
          'lm.landmark',
          'lm.pan_number',
          'lm.office_phone',
          'lm.residence_phone',
          'lmp.email as parent_email',
          'IF(lm.subscription_amount_paid = 1, "Yes", "No") as subscription_paid',
          'ut.user_type'
        );
        $join_tables = array(
            "user_chapter_forum_transaction as ucft"  =>  "ucft.user_id = lm.id",
            "forum_management as fm" =>  "  fm.id = ucft.forum_id",
            "chapter_management as cm" =>  "cm.id = ucft.chapter_id",
            "user_role as usr"  =>  "usr.id = lm.role_type",
            "user_type as ut"  =>  "ut.id = lm.type_of_user",
            "user_income as ui"  =>  "lm.id = ui.user_id",
            "area_management as cmn"  =>  "lm.area_id = cmn.id",
            "city_management as c"  =>  "c.id = lm.city_id",
            "country_master as country" => "country.id = lm.country_id",
            "state_master as state" => "state.id = lm.state_id",
            "login_master as lmp"  =>  "lm.parent_user = lmp.id"
        );

        $where = 'lm.role_type != 8 and lm.is_deleted = 0';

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
         if (!empty($chapter_id)){
            $where .= ' and ucft.chapter_id = '.$chapter_id; 
        }
        if (!empty($city_id)){
            $where .= ' and lm.city_id = '.$city_id; 
        }
        if (!empty($searchtext)) {
            $searchkeyword = mysqli_real_escape_string($this->db->conn_id, (trim(stripslashes($searchtext))));
            $where .= ' and (concat_ws(" ",lm.first_name,lm.last_name) LIKE "%' . $searchkeyword . '%" OR

               fm.name LIKE "%' . $searchkeyword . '%" OR
                     cm.name LIKE "%' . $searchkeyword . '%" OR
                     lm.role_type LIKE "%' . $searchkeyword . '%" OR
               lm.email LIKE "%' . $searchkeyword . '%" OR
               lm.mobile_primary LIKE "%' . $searchkeyword . '%" OR
               usr.name LIKE "%' . $searchkeyword . '%" OR
               cmn.area_name LIKE "%' . $searchkeyword . '%"
            )';
        }
        //echo $where; exit;
        $q_data_all = array(
            "table" => 'login_master as lm',
            "fields" => $fields,
            //"num" => $config['per_page'],
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            //"offset" => $uri_segment,
            //"orderby" => $sortfield,
            //"sort" => $sortby,
            "wherestring" => $where,
            "group_by"  =>  "lm.id"
        );

        $usersData = $this->Common_function_model->getmultiple_tables($q_data_all);
        //prd($usersData);
         // file name 
       $filename = 'users_'.date('Ymd').'.csv'; 
       header("Content-Description: File Transfer"); 
       header("Content-Disposition: attachment; filename=$filename"); 
       header("Content-Type: application/csv; ");
       // file creation 
       $file = fopen('php://output', 'w');
    
       $header = array(
          "First Name", "Last Name", "Email", "Role Type", "Chapter Name", "Circle Name",
          "Mobile Number", "Password", "Address", "Country", "State", "City", "Area", "Postcode",
          "DOB", "Anniversary Date", "Join Date", "Website", "House No", "Landmark", "PAN Number",
          "Office Phone", "Residence Phone", "Parent Email", "Subscription Paid", "User Type"
       );
       fputcsv($file, $header);
       foreach ($usersData as $line){
         fputcsv($file, array_values($line));
       }
       fclose($file); 
       exit; 

    }
}

?>

