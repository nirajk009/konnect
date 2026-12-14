<?php
namespace App\Controllers\Admin\user_payment;
use App\Controllers\AdminBaseController;

/*
  @Description: User controller
  @Author: Samkit Kanadia
  @Input:
  @Output:
  @Date: 4-7-2018
 */

class User_payment_control extends AdminBaseController {

    function __construct() {
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        $this->message_session = $this->session->flashdata('message_session');
        check_admin_login();
        $this->viewname   = $this->router->uri->segments[2];
        $this->user_type  = 'admin';
        $this->table_name = 'login_master';
        $this->page_title = $this->lang->line('user_payment_long');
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

    public function common_index1() {

        $searchtext = '';
        $perpage = '';
        $searchtext = $this->input->post('searchtext');
        $sortfield = $this->input->post('sortfield');
        $sortby = $this->input->post('sortby');
        $perpage = $this->input->post('perpage');
        $allflag = $this->input->post('allflag');

        if (!empty($allflag) && ($allflag == 'all' || $allflag == 'changesorting' || $allflag == 'changesearch')) {
            $this->session->unset_userdata('user_master_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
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
          'lm.id',          
          'lm.id as user_id',
          'lm.first_name',
          'lm.last_name',          
          'lm.status',
          'up.amount',
          'up.status as payment_status',
          'DATE_FORMAT(up.from_date,"%d-%m-%Y") as from_date',
          'DATE_FORMAT(up.to_date,"%d-%m-%Y") as to_date'
        );
        $join_tables = array(            
            "user_payment_management as up" => "up.user_id = lm.id"
        );

        $where = 'lm.role_type != 8 and lm.is_deleted = 0 and lm.status != 0';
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
        // echo $this->db->last_query();  exit;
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
        $data["title"] = "User Payment";
        $data["add_link"] = $this->config->item("admin_base_url")."user_payment/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        // prd($data);
        $user_master_sortsearchpage_data = array(

            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']);
        $this->session->set_userdata('user_master_sortsearchpage_data', $user_master_sortsearchpage_data);
        $data['uri_segment'] = $uri_segment;
        if ($this->input->post('result_type') == 'ajax') {
            $this->load->view($this->user_type . '/' . $this->viewname . '/ajax_list', $data);
        } else {
            $data['main_content'] = $this->user_type . '/' . $this->viewname . "/list";
            $data['footer_content'] = $this->user_type . '/' . $this->viewname . "/list_js";
            $this->load->view('admin/include/template', $data);
        }
    }
    public function common_index() {

        $searchtext = '';
        $perpage = '';
        $searchtext = $this->input->post('searchtext');
        $sortfield = $this->input->post('sortfield');
        $sortby = $this->input->post('sortby');
        $perpage = $this->input->post('perpage');
        $allflag = $this->input->post('allflag');
        $month = $this->input->post("month");
        $year = $this->input->post("year");
        $status = $this->input->post("searchuserstatus");
        
        if (!empty($allflag) && ($allflag == 'all' || $allflag == 'changesorting' || $allflag == 'changesearch')) {
            $this->session->unset_userdata('user_master_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $config = config_pagination();
        $searchsort_session = $this->session->userdata('user_master_sortsearchpage_data');

        // Sorting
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

         // Searching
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
       
        // Pagination settings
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

        $where = 'w.id !=""';
         if (!empty($month)){
           $where .= ' and DATE_FORMAT(w.created_date, "%m") = '.$month; 
        }
        if (!empty($year)){
            $where .= ' and DATE_FORMAT(w.created_date, "%Y") = '.$year; 
        }
       if (!empty($status)){
        if($status == 1)
        {
            $where .= ' and w.expire_date > CURRENT_TIMESTAMP'; 
        }
        elseif($status == 2)
        {
            $where .= ' and w.expire_date <= CURRENT_TIMESTAMP'; 
        }
        }
        /*else
        {
            if($status == 0)
            {
                $where .= ' and w.status = 0';     
            }
            
        }*/

        if (!empty($searchtext)) {
            $searchkeyword = mysqli_real_escape_string($this->db->conn_id, (trim(stripslashes($searchtext))));
             $where .= ' and (w.amount LIKE "%' . $searchkeyword . '%" OR
              lm.first_name LIKE "%' . $searchkeyword . '%" OR
               lm.last_name LIKE "%' . $searchkeyword . '%" OR
               w.expire_date LIKE "%' . $searchkeyword . '%" OR
               w.created_date LIKE "%' . $searchkeyword . '%"
            )';
        }
         $fields = array(
          'concat(lm.first_name," ",lm.last_name) as user_name'/*,'DATE_FORMAT(w.month, "%M")'*/,'w.*'
        );
        $join_tables = array(
            "login_master as lm"  =>  "w.user_id = lm.id",
        );

        //$where = 'lm.role_type != 8 and lm.is_deleted = 0';
        //echo $where; exit;
        $q_data_all = array(
            "table" => 'renew_membership_transaction_history as w',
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
       //prd($data['datalist']);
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
        $data["title"] = $this->lang->line('user_renewwal');
        $data["add_link"] = $this->config->item("admin_base_url")."user_payment/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        $user_master_sortsearchpage_data = array(
            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']);
        $this->session->set_userdata('user_master_sortsearchpage_data', $user_master_sortsearchpage_data);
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

        $data["title"] = "Add Payment";       

        // $condition = "lm.role_type != 1 and lm.role_type != 8";
        // $join_tables = array(            
        //     "user_payment_management as up" => "up.user_id = lm.id"
        // );
        // $data["user_detail"] = $this->Common_function_model->getmultiple_tables_records("login_master as lm",array("lm.id","lm.role_type","lm.first_name","lm.last_name","lm.join_date","up.to_date"),$join_tables,"left","",$condition,"","","","","desc","lm.id");
        //pr($data["user_detail"]);
        $data["amount"] = $this->Common_function_model->getmultiple_tables_records("chat_shutdowntime",array("sub_amount"));

        // echo lq(); exit;
        $data['main_content'] = "admin/" . $this->viewname . "/add";
        $data['footer_content'] = "admin/" . $this->viewname . "/add_js";
        $this->load->view('admin/include/template', $data);
    }

    /*
      @Description: Function for Insert New user
      @Author: Samkit Kanadia
      @Input: - Details of new User which is inserted into DB
      @Output: - List of User with new inserted records
      @Date: 4-7-2018
     */

    public function insert_data_post() {

        $this->load->library('form_validation');
        if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') === 'submitForm') {

            $this->form_validation->set_rules('user_name', 'Name', 'trim|required');
            $this->form_validation->set_rules('no_of_year', 'No of Year', 'trim|required');
            $this->form_validation->set_rules('amount', 'Amount', 'trim|required');

            if ($this->form_validation->run() == FALSE) {
                $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
                $data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
                $this->load->view($this->user_type.'/include/template', $data);
            }
            else
            {  

                $condition = "status = 1";
                $get_user_record = $this->Common_function_model->getmultiple_tables_records("user_payment_management",array("user_id"),"","","",$condition);    
                //pr($get_user_record); //exit;    
                $user_id = array();
                foreach($get_user_record as $user){
                  $user_id[] = $user['user_id'];
                }  
                //pr($user_id); exit;

                $id = $this->input->post('user_name');
                $no_of_year = $this->input->post('no_of_year');

                $condition = "lm.id =".$id;
                $join_tables = array(            
                    "user_payment_management as up" => "up.user_id = lm.id"
                );
                $payment_detail = $this->Common_function_model->getmultiple_tables_records("login_master as lm",array("lm.id","lm.role_type","lm.join_date","up.user_id","up.from_date","up.to_date"),$join_tables,"left","",$condition,"","","","","","user_id");
                //pr($payment_detail); 

                $join_date = date("d-m-Y", strtotime($payment_detail[0]['join_date']));
                $from_date = date("d-m-Y", strtotime($payment_detail[0]['from_date']));
                $to_date = date("d-m-Y", strtotime($payment_detail[0]['to_date']));
                //exit;               

                if(!empty($to_date) && $to_date != "01-01-1970" && $to_date != ""){
                  $final_from_date = date('Y-m-d', strtotime($to_date));
                  $final_to_date = date('Y-m-d', strtotime(date($to_date, time()) . "+".$no_of_year." year")); 
                } else {
                  $final_from_date = date('Y-m-d', strtotime($join_date));
                  $final_to_date = date('Y-m-d', strtotime(date($join_date, time()) . "+".$no_of_year." year"));
                }

                $data = array(
                    "user_id" => $this->input->post('user_name'),
                    "from_date" => $final_from_date,
                    "to_date" =>  $final_to_date,
                    "amount" => $this->input->post('amount'),                    
                    "created_by" => $this->admin_session['id'],
                    "created_at" => date('Y-m-d H:i:s'),
					          "status" => 1,
                );
                
			          //pr($data); exit;              

                $inserted_data = $this->Common_function_model->insert("user_payment_management", $data);
                // if(in_array($id, $user_id)){ 
                // } else {
                //   echo "there"; exit;
                //     $this->Common_function_model->update("user_payment_management",$data,array('user_id'=>$data['user_id']));
                // }
                   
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
      @Description: Function for Multiple Active and Inactive By Admin
      @Author: Samkit Kanadia
      @Date: 4-7-2018
     */
    public function ajax_status_all() {
        $array_data = $this->input->post('myarray');
        $cdata['status'] = $this->input->post('status');

        for ($i = 0; $i < count($array_data); $i++) {

            if(!empty($array_data[$i]))
                $this->Common_function_model->update($this->table_name,$cdata, array('id' => $array_data[$i]));
        }
        $searchsort_session = $this->session->userdata('user_master_sortsearchpage_data');
        echo $pagingid = !empty($searchsort_session['uri_segment']) ? $searchsort_session['uri_segment'] : 0;
    }    
    
    public function get_user_get(){
      $term = $this->input->get("data");
      $term = $term["q"];
      $condition = "(first_name like '%".$term."%' OR last_name like '%".$term."%' OR mobile_primary like '%".$term."%' OR concat_ws(' ',first_name,last_name,'(',mobile_primary,')') like '%".$term."%') and role_type != 8 and role_type != 1 and status = 1 and is_deleted = 0";
      $user_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as text"),"","","",$condition);

      // echo json_encode($user_list);
          echo json_encode(array('q' => $term, 'results' => $user_list));
    }

    public function payment_detail_post(){

      $user_id = $this->input->post('user_id'); 
      //pr($user_id); exit;

      $condition = "lm.id =".$user_id[0];
      $join_tables = array(            
            "user_payment_management as up" => "up.user_id = lm.id"
      );
      $fields = array(
        "lm.id",
        "lm.role_type",
        "DATE_FORMAT(lm.join_date,'%d-%m-%Y') as join_date",
        "DATE_FORMAT(up.to_date,'%d-%m-%Y') as to_date"
      );
      $data['user_payment_detail'] = $this->Common_function_model->getmultiple_tables_records("login_master as lm",$fields,$join_tables,"left","",$condition,"","1","","up.to_date","desc");

      //pr($user_payment_detail); exit;
      //echo lq(); exit;

      echo json_encode($data);
    }
    
}

?>

