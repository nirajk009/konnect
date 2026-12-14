<?php
namespace App\Controllers\Admin\business_transaction;
use App\Controllers\AdminBaseController;

/*
  @Description: User Payment controller
  @Author: Samkeet Kanadiya
  @Input:
  @Output:
  @Date: 4-9-2019
 */

class Business_transaction_control extends AdminBaseController {

    function __construct() {
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        $this->message_session = $this->session->flashdata('message_session');
        check_admin_login();
        $this->viewname   = $this->router->uri->segments[2];
        $this->user_type  = 'admin';
        $this->table_name = 'business_payment_transaction';
        $this->page_title = $this->lang->line('user_long');
    }

    /*
      @Description: Function for Get All User List
      @Author: Samkeet Kanadiya
      @Input: - Search value or null
      @Output: - all User list
      @Date: 4-9-2019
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
        $month = $this->input->post("month");
        $year = $this->input->post("year");
        $chapter_id = $this->input->post("chapter_id");
        if (!empty($allflag) && ($allflag == 'all' || $allflag == 'changesorting' || $allflag == 'changesearch')) {
            $this->session->unset_userdata('business_transaction_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $config = config_pagination();
		$config['first_link'] = false;
		$config['last_link'] = false;
		$config['num_links'] = 2;
		$searchsort_session = $this->session->userdata('business_transaction_sortsearchpage_data');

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

		$role = $this->admin_session['role_type'];
		$login_user_id = $this->admin_session['id'];
		//prd($username);
		//echo $username; exit;
        $fields = array(
          'bpt.id',
          'concat_ws(" ",lm1.first_name,lm1.last_name) as from_user',
          'concat_ws(" ",lm2.first_name,lm2.last_name) as to_user',
          "bpt.month",
          "bpt.year",
          "bpt.week",
		  "bpt.amount",
		  "bpt.business_type",
		  "bpt.status",
          "bbt.member_deal",
          "bbt.responded_at",
          "bbt.deal_title",
          "case when bpt.business_type = 1 then bbt.is_approved when bpt.business_type = 2 then brt.is_approved end as is_approved",
		  "lm2.mobile_primary as to_user_number",
		  "lm1.mobile_primary as from_user_number",
          "ch.name as chapter_name"
        );

        $join_tables = array(
            "login_master as lm1"  =>  "lm1.id = bpt.from_user_id",
            "login_master as lm2"  =>  "lm2.id = bpt.to_user_id",
            "business_transaction_type as btt"  =>  "btt.id = bpt.business_type",
            "business_refferal_transaction as brt"  =>  "brt.business_payment_id = bpt.id",
            "business_business_transaction as bbt"  =>  "bbt.business_payment_id = bpt.id",
            "user_chapter_forum_transaction as ucft" =>  "ucft.user_id = bpt.from_user_id",
            "chapter_management as ch" =>  "ch.id = ucft.chapter_id",
        );

		$where = "(bpt.business_type != 3 and bpt.is_deleted = 0)";

		if($role != 2 && $role != 1){
			$where .= " and (bpt.from_user_id = ".$login_user_id." or bpt.to_user_id = ".$login_user_id.")";
		}
         if (!empty($month)){
           $where .= ' and bpt.month = "'.$month.'"'; 
        }
        if (!empty($year)){
            $where .= ' and bpt.year = "'.$year.'"'; 
        }
        if (!empty($chapter_id)){
            $where .= ' and ucft.chapter_id = '.$chapter_id; 
        }
        if (!empty($searchtext)) {
            $searchkeyword = mysqli_real_escape_string($this->db->conn_id, (trim(stripslashes($searchtext))));
            $where .=  ' and (concat_ws(" ",lm1.first_name,lm1.last_name) LIKE "%' . $searchkeyword . '%" OR
            concat_ws(" ",lm2.first_name,lm2.last_name) LIKE "%' . $searchkeyword . '%" OR
            btt.name LIKE "%' . $searchkeyword . '%" OR
            bpt.month LIKE "%' . $searchkeyword . '%" OR
			bpt.week LIKE "%' . $searchkeyword . '%" OR
			bpt.business_type LIKE "%' . $searchkeyword . '%" OR
            bpt.year LIKE "%' . $searchkeyword . '%" OR
            bpt.amount LIKE "%' . $searchkeyword . '%")';
        }
        
		$q_data_all = array(
			"table" => 'business_payment_transaction as bpt',
			"fields" => $fields,
			"num" => $config['per_page'],
			"join_tables" =>  $join_tables,
			"join_type" =>  "left",
			"offset" => $uri_segment,
			"orderby" => $sortfield,
			"sort" => $sortby,
			"wherestring" => $where ,
			"group_by"  =>  "bpt.id"
		);

            $data['datalist'] = $this->Common_function_model->getmultiple_tables($q_data_all);
			//echo $this->db->last_query(); exit;
			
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
        //echo $data['available_record'];
          $fields = array("id","name");
          $condition = "status = 1";
          $data["chapter_list"] = $this->common_function_model->getmultiple_tables_records("chapter_management",$fields,"","","",$condition,"","","","id","desc");
        $data["title"] = "Business Transcation";
        $data["add_link"] = $this->config->item("admin_base_url")."business_transaction/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        // prd($data);
        $business_transaction_sortsearchpage_data = array(
            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']);
        $this->session->set_userdata('business_transaction_sortsearchpage_data', $business_transaction_sortsearchpage_data);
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
      @Description: Function Add New User details
      @Author: Samkeet Kanadiya
      @Input: -
      @Output: - Load Form for add User details
      @Date: 4-9-2019
     */

    public function add_record_get() {

		if($this->business_transaction['add_module'] == 1){

            $data["title"] = "Add Business Transcation";
            $sortfield = 'id';
            $sortby = 'desc';
            $where = 'status = 1 and is_deleted = 0 and role_type != 8 and role_type != 1';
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
      @Author: Samkeet Kanadiya
      @Input: - Details of new User which is inserted into DB
      @Output: - List of User with new inserted records
      @Date: 4-9-2019     */

    public function insert_data_post() {

        if($this->business_transaction['add_module'] == 1){

            if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') === 'submitForm') {

               $this->set_transaction_validation();
                if ($this->form_validation->run() == FALSE) {
                    return $this->transaction_form_error($this->transaction_validation_message());

                }
                else
                {   
                    $amount = $this->clean_transaction_amount($this->input->post('amount'));
                    $to_user_id = $this->input->post('to_user_id');
    				if($this->admin_session['role_type'] == '2' || $this->admin_session['role_type'] == '1')
    				{ 
                        $from_user_id =$this->input->post('from_user_id');
                    }
                    else
                    { 
                        $from_user_id =$this->admin_session['id'];
                    }    
    					$data = array(
    						"from_user_id" => $from_user_id,
    						"to_user_id" => $this->input->post('to_user_id'),
    						"business_type" => $this->input->post('business_type'),
    						"month"=> date('m',strtotime($this->input->post('month'))),
    						"year"=> date('Y',strtotime($this->input->post('month'))),
    						"week" => $this->input->post('week'),
    						"amount" => $amount,
    						"created_date" => date('Y-m-d H:i:s'),
    						"created_by" => $this->admin_session['id'],
    						"status" => 1,
    					);		
    				
                    $inserted_data = $this->Common_function_model->insert($this->table_name, $data);
                    //echo $data['amount'];
    				//prd($data);
                    //echo $this->db->last_query(); exit;
    				$last_id = $this->db->insert_id();
                    $is_approved = $this->input->post('is_approved');
                    $reason = $this->input->post('reason');
    				//echo $last_id; exit;
    				$business_id = $this->input->post('business_type');
    				if($business_id == '2')
    				{
    						$data = array(
    							"business_payment_id" => $last_id,
    							"referral_type" => $this->input->post('referral_type'),
    							"referral_status" => $this->input->post('referral_status'),
    							"referral_name"=> $this->input->post('referral_name'),
    							"referral_phone"=> $this->input->post('referral_phone'),
    							"referral_email" => $this->input->post('referral_email'),
    							"is_approved" => $this->input->post('is_approved'),
                                "reason" => isset($reason)?$reason:'',
    							"created_date" => date('Y-m-d H:i:s'),
    							"created_by" => $this->admin_session['id'],
    							"status" => 1,
    						);

    			     	$inserted_data = $this->Common_function_model->insert('business_refferal_transaction', $data);

                        if(!empty($is_approved) && $is_approved == 2)
                        {
                        //points trasection histrory
                        //---------------------------------------
                        //bussiness refferal given and recieved point 
                         $this->Common_function_model->add_refferal_given_received_point($from_user_id,$to_user_id,$last_id,$amount,$this->admin_session['id']);
                        //--------------------------------------
                                 
                        //team refferal given points
                        /*$this->Common_function_model->user_n_parent_user_points($from_user_id);
                        //team refferal received points
                        $this->Common_function_model->team_refferal_given_point($to_user_id,$last_id,$this->admin_session['id']);*/
                        //every 1000 points give 10 points to user and his parent
                        $this->Common_function_model->user_n_parent_user_points($from_user_id);
                        $this->Common_function_model->user_n_parent_user_points($to_user_id);
                       }
    				}
    				else if($business_id == '1')
    				{
    					$data = array(
    							"business_payment_id" => $last_id,
    							"business_transaction_type" => $this->input->post('business_transaction_type'),
    							"contact_type" => $this->input->post('contact_type'),
                            "relation" => trim((string) $this->input->post('relation')),
    							"ratting"=> $this->input->post('ratting'),
    							"reviews"=> $this->input->post('reviews'),
    							"is_approved" => $this->input->post('is_approved'),
                                "reason" => isset($reason)?$reason:'',
    							"created_date" => date('Y-m-d H:i:s'),
    							"created_by" => $this->admin_session['id'],
    							"status" => 1,
    						);
    					$inserted_data = $this->Common_function_model->insert('business_business_transaction', $data);
                        if(!empty($is_approved) && $is_approved == 2)
                        {
                            //points trasection histrory
                            //bussiness given point
                            //points trasection histrory
                            //---------------------------------------
                            //bussiness refferal given and recieved point 
                             $this->Common_function_model->add_business_given_received_point($from_user_id,$to_user_id,$last_id,$amount,$this->admin_session['id']);
                            //--------------------------------------
                                     
                            //team business given points
                            /*$this->Common_function_model->team_business_given_point($from_user_id,$last_id,$this->admin_session['id']);
                            //team business received points
                            $this->Common_function_model->team_business_given_point($to_user_id,$last_id,$this->admin_session['id']);*/
                            //every 1000 points give 10 points to user and his parent
                            $this->Common_function_model->user_n_parent_user_points($from_user_id);
                            $this->Common_function_model->user_n_parent_user_points($to_user_id);
                        }
    				}
                    if (!empty($inserted_data)) {
                        ////////////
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
    }

    /*
      @Description: Get Details of Edit user
      @Author: Samkeet Kanadiya
      @Input: - Id of User member whose details want to change
      @Output: - Details of user which id is selected for update
      @Date: 4-9-2019
     */

    public function edit_record_get() {

        if($this->business_transaction['edit_module'] == 1){

            $id = $this->uri->segment(4);
            if ($this->is_member_deal($id)) return $this->member_deal_redirect();
           
            $match = array('bpt.id' => $id, 'bpt.is_deleted' => 0);
    		//echo $id; exit;

    			$join_tables = array(
    			  "business_refferal_transaction as brt"  =>  "brt.business_payment_id = bpt.id",
    			  "business_business_transaction as bbt"  =>  "bbt.business_payment_id = bpt.id",
    			);
    			$fields = array(
    			  "bpt.id",
    			  "bpt.business_type",
    			  "bpt.from_user_id",
    			  "bpt.to_user_id",
    			  "bpt.month",
    			  "bpt.year",
    			  "bpt.week",
    			  "bpt.amount",
    			  "brt.referral_type",
    			  "brt.referral_status",
    			  "brt.referral_name",
    			  "brt.referral_phone",
    			  "brt.referral_email",
    			  "bbt.business_transaction_type as business_transaction_type",
    			  "bbt.contact_type",
                  "bbt.relation",
    			  "bbt.ratting",
			  "bbt.reviews",
                  "case when bpt.business_type = 1 then bbt.is_approved when bpt.business_type = 2 then brt.is_approved end as is_approved",
                  "case when bpt.business_type = 1 then bbt.reason when bpt.business_type = 2 then brt.reason end as reason"
    			);

    			$sq_data_all = array
    			(
    				"table" => $this->table_name.' as bpt',
    				"fields"  =>  $fields,
    				"join_tables" =>  $join_tables,
    				"join_type" =>  "left",
    				"condition" => $match
    			);

            $result = $this->Common_function_model->getmultiple_tables($sq_data_all);
//prd($result);
            //prd($result);
    		if(empty($result))
            {
                redirect($this->user_type.'/' . $this->viewname);
            }
            $sortfield = 'id';
            $sortby = 'desc';
            $where = 'status = 1 and is_deleted = 0 and role_type != 8 and role_type != 1';
            $fields = array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as name");
            $q_data_all = array(
              "table" => "login_master",
              "fields"  =>  $fields,
              "wherestring" => $where,
              "sort" => $sortby,
              "orderby" => $sortfield, 
            );
            $data['user_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);
            $data["from_user"] = array();
            if(!empty($result[0]['from_user_id'])){

                $fields = array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as name");
                $condition = "status = 1 and role_type != 8 and id = ".$result[0]['from_user_id'];
                
                $data["from_user"] = $this->common_function_model->getmultiple_tables_records("login_master",$fields,"","","",$condition,"","","","id","desc");
            }
            $data["to_user"] = array();
            if(!empty($result[0]['to_user_id'])){

                $fields = array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as name");
                $condition = "status = 1 and role_type != 8 and id = ".$result[0]['to_user_id'];
                
                $data["to_user"] = $this->common_function_model->getmultiple_tables_records("login_master",$fields,"","","",$condition,"","","","id","desc");
            }
           
            $data['editRecord'] = $result;

            $data['title'] = "Edit Business Transaction";
            $data['main_content'] = $this->user_type .'/'. $this->viewname . "/add";
            $data['footer_content'] = $this->user_type .'/'. $this->viewname . "/add_js";
            $this->load->view($this->user_type.'/include/template', $data);
        }
    }

	/*
      @Description: Function for Update User Profile
      @Author: Mit Makwana
      @Input: - Update details of User
      @Output: - List with updated User details
      @Date: 4-7-2018
     */

    public function update_data_post() {
        
        if($this->business_transaction['edit_module'] == 1){

            $amount = $this->clean_transaction_amount($this->input->post('amount'));

            $this->load->library('form_validation');
    		    $cdata['id'] = $this->input->post('id');
            if ($this->is_member_deal($cdata['id'])) return $this->member_deal_redirect();
            $match = array('id' => $cdata['id'], 'is_deleted' => 0);
            $sq_data_all = array(
                "table" => $this->table_name,
                "condition" => $match
            );
            $result = $this->Common_function_model->getmultiple_tables($sq_data_all);
    		//pr($result); exit;
    		//pr($_POST); exit;
            if (empty($result)) {
                $response = array(
                    "status" => $this->lang->line('message_type_failed'),
                    "message" => $this->lang->line('common_error_msg')
                );
                $this->session->set_flashdata('response', $response);
                redirect($this->user_type.'/' . $this->viewname);
            }

            $from_user_id = $result[0]['from_user_id'];
            $to_user_id = $this->input->post('to_user_id');
    		
            if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') === 'submitForm') {
					$this->set_transaction_validation();
                    if ($this->form_validation->run() == FALSE) {
                        return $this->transaction_form_error($this->transaction_validation_message(), $cdata['id']);
                    } else {

                        if($this->admin_session['role_type'] == '2' || $this->admin_session['role_type'] == '1')
                        {
                            $from_user_id = $this->input->post('from_user_id');
                            $cdata['from_user_id'] = $from_user_id;
                        }

                        $cdata['to_user_id'] = $this->input->post('to_user_id');
                          // $cdata['business_type'] =  $this->input->post('business_type');
                            $cdata['month'] =  date('m',strtotime($this->input->post('month')));
                            $cdata['year'] =  date('Y',strtotime($this->input->post('month')));
                            $cdata['week'] =  $this->input->post('week');

                            $cdata['amount'] =  $amount;
                            $cdata['modified_date'] = date('Y-m-d H:i:s');
                            $cdata['modified_by'] = $this->admin_session['id'];

                        $this->Common_function_model->update($this->table_name, $cdata, array('id' => $cdata['id']));
                        $is_approved = $this->input->post('is_approved');
                         $reason = $this->input->post('reason');
    					if($result[0]['business_type'] == '2')
    					{
    					  //$cdata12['business_payment_id'] = $this->input->post('id');
          					$cdata_trans['referral_type'] = $this->input->post('referral_type');
                            $cdata_trans['referral_status'] = $this->input->post('referral_status');
                            $cdata_trans['referral_name'] =  $this->input->post('referral_name');
                            $cdata_trans['referral_phone'] =  $this->input->post('referral_phone');
          					$cdata_trans['referral_email'] =  $this->input->post('referral_email');
                            $cdata_trans['is_approved'] =  $this->input->post('is_approved');
                            $cdata_trans['reason'] = isset($reason)?$reason:'';
                            $cdata_trans['modified_date'] = date('Y-m-d H:i:s');
                            $cdata_trans['modified_by'] = $this->admin_session['id'];
                           
                            $this->Common_function_model->update('business_refferal_transaction', $cdata_trans, array('business_payment_id' => $cdata['id']));
                            if(!empty($is_approved) && $is_approved == 2)
                            {
                            //points trasection histrory
                            //---------------------------------------
                            //bussiness refferal given and recieved point 
                             $this->Common_function_model->add_refferal_given_received_point($from_user_id,$to_user_id,$cdata['id'],$amount,$this->admin_session['id']);
                                //--------------------------------------
                                         
                                //team refferal given points
                                /*$this->Common_function_model->team_refferal_given_point($this->input->post('from_user_id'),$cdata['id'],$this->admin_session['id']);
                                //team refferal received points
                                $this->Common_function_model->team_refferal_given_point($this->input->post('to_user_id'),$cdata['id'],$this->admin_session['id']);*/
                                //every 1000 points give 10 points to user and his parent
                                $this->Common_function_model->user_n_parent_user_points($from_user_id);
                                $this->Common_function_model->user_n_parent_user_points($to_user_id);
                           }
    					}
    					else if($result[0]['business_type'] == '1')
    					{
          					$cdata_trans['business_transaction_type'] = $this->input->post('business_transaction_type');
                            $cdata_trans['contact_type'] = $this->input->post('contact_type');
                            $cdata_trans['relation'] = trim((string) $this->input->post('relation'));
                            $cdata_trans['ratting'] =  $this->input->post('ratting');
                            $cdata_trans['reviews'] =  $this->input->post('reviews');
                            $cdata_trans['is_approved'] =  $this->input->post('is_approved');
                            $cdata_trans['reason'] = isset($reason)?$reason:'';
                            $cdata_trans['modified_date'] = date('Y-m-d H:i:s');
          					$cdata_trans['modified_by'] = $this->admin_session['id'];
        					  $this->Common_function_model->update('business_business_transaction', $cdata_trans, array('business_payment_id' => $cdata['id']));
                            if(!empty($is_approved) && $is_approved == 2)
                            {
                                //points trasection histrory
                                //---------------------------------------
                                //bussiness refferal given and recieved point 
                                 $this->Common_function_model->add_business_given_received_point($from_user_id,$to_user_id,$cdata['id'],$amount,$this->admin_session['id']);
                                //--------------------------------------
                                         
                                //team business given points
                                /*$this->Common_function_model->team_business_given_point($this->input->post('from_user_id'),$cdata['id'],$this->admin_session['id']);
                                //team business received points
                                $this->Common_function_model->team_business_given_point($this->input->post('to_user_id'),$cdata['id'],$this->admin_session['id']);*/
                                //every 1000 points give 10 points to user and his parent
                                $this->Common_function_model->user_n_parent_user_points($from_user_id);
                                $this->Common_function_model->user_n_parent_user_points($to_user_id);
                            }
    					}
    					//pr($_POST); exit;
    					$response = array(
                          "status" => $this->lang->line('message_type_success'),
                          "message" => $this->lang->line('common_edit_success_msg')
                         );
              $searchsort_session = $this->session->userdata('business_transaction_sortsearchpage_data');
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

    function status_update_post() {

        if($this->business_transaction['change_status'] == 1){
            $id = $this->uri->segment(4);
            if ($this->is_member_deal($id)) return $this->response->setStatusCode(409);

            $cdata['id'] = $id;
            $cdata['status'] = $this->input->post('status');
            $this->Common_function_model->update($this->table_name,$cdata,array('id'=>$cdata['id']));

            $searchsort_session = $this->session->userdata('business_transaction_sortsearchpage_data');
            if(!empty($searchsort_session['uri_segment']))
                $pagingid = $searchsort_session['uri_segment'];
            else
                $pagingid = 0;
            echo $pagingid;
        }
    }

     /*
      @Description: Function for Bulk action to delete user
      @Author: Samkeet Kanadiya
      @Date: 4-9-2019
     */
    public function ajax_delete_all_post() {
        if($this->business_transaction['delete_module'] != 1){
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
                'message' => 'Please select a business transaction to delete.'
            ));
        }

        $deleted_ids = array();
        foreach ($ids as $id) {
            if ($this->is_member_deal($id)) {
                return $this->response->setStatusCode(409)->setJSON(array(
                    'success' => false, 'message' => 'Member submitted deals are read only here.'
                ));
            }
        }
        foreach ($ids as $id) {
            if ($this->soft_delete_transaction($id)) {
                $deleted_ids[] = $id;
            }
        }

        if (empty($deleted_ids)) {
            return $this->response->setStatusCode(500)->setJSON(array(
                'success' => false,
                'message' => 'Business transaction could not be deleted.'
            ));
        }

        return $this->response->setJSON(array(
            'success' => true,
            'deleted_ids' => $deleted_ids,
            'message' => count($deleted_ids) > 1 ? 'Business transactions deleted successfully.' : 'Business transaction deleted successfully.'
        ));
    }

    private function set_transaction_validation()
    {
        $this->form_validation->set_rules('business_type', 'Business Type', 'trim|required|integer|in_list[1,2]');
        if ($this->admin_session['role_type'] <= 2) {
            $this->form_validation->set_rules('from_user_id', 'From User', 'trim|required|integer|differs[to_user_id]');
        }
        $this->form_validation->set_rules('to_user_id', 'To User', 'trim|required|integer');
        $this->form_validation->set_rules('month', 'Month', 'trim|required|callback_valid_transaction_month');
        $this->form_validation->set_rules('week', 'Week', 'trim|required|integer|in_list[1,2,3,4,5]');
        $this->form_validation->set_rules('amount', 'Amount', 'trim|required|callback_valid_transaction_amount');
        $this->form_validation->set_rules('is_approved', 'Approve Status', 'trim|required|integer|in_list[1,2,3]');

        if ($this->input->post('is_approved') == 3) {
            $this->form_validation->set_rules('reason', 'Reject Reason', 'trim|required|max_length[500]');
        }

        if ($this->input->post('business_type') == 2) {
            $this->form_validation->set_rules('referral_type', 'Referral Type', 'trim|required|integer|in_list[1,2]');
            $this->form_validation->set_rules('referral_status', 'Referral Status', 'trim|required|integer|in_list[1,2,3]');
            $this->form_validation->set_rules('referral_name', 'Referral Name', 'trim|required|alpha_spaces|min_length[2]|max_length[100]');
            $this->form_validation->set_rules('referral_email', 'Referral Email', 'trim|required|valid_email|max_length[100]');
            $this->form_validation->set_rules('referral_phone', 'Referral Mobile Number', 'trim|required|numeric|exact_length[10]');
        } else if ($this->input->post('business_type') == 1) {
            $this->form_validation->set_rules('business_transaction_type', 'Business Transaction Type', 'trim|required|integer|in_list[1,2]');
            $this->form_validation->set_rules('contact_type', 'Business Contact Type', 'trim|required|integer|in_list[1,2,3]');
            $this->form_validation->set_rules('relation', 'Relationship', 'trim|max_length[150]');
            $this->form_validation->set_rules('reviews', 'Review', 'trim|required|integer|in_list[1,2,3,4]');
            $this->form_validation->set_rules('ratting', 'Rating', 'trim|required|integer|in_list[1,2,3,4,5]');
        }
    }

    public function valid_transaction_month($month)
    {
        $date = \DateTime::createFromFormat('!F Y', trim($month));
        if ($date && $date->format('F Y') === trim($month)) {
            return true;
        }

        $this->form_validation->set_message('valid_transaction_month', 'Please select a valid month and year.');
        return false;
    }

    public function valid_transaction_amount($amount)
    {
        $amount = $this->clean_transaction_amount($amount);
        if ($amount !== false && $amount > 0 && $amount <= 9999999999.99) {
            return true;
        }

        $this->form_validation->set_message('valid_transaction_amount', 'Please enter a valid amount greater than zero.');
        return false;
    }

    private function clean_transaction_amount($amount)
    {
        $amount = preg_replace('/^\x{20B9}\s*/u', '', trim((string) $amount));
        $amount = str_replace(',', '', $amount);
        if ($amount === '' || !is_numeric($amount)) {
            return false;
        }

        return round((float) $amount, 2);
    }

    private function transaction_form_error($message, $transaction_id = 0)
    {
        $this->session->set_flashdata('response', array(
            'status' => $this->lang->line('message_type_failed'),
            'message' => $message
        ));
        $url = $this->config->item('admin_base_url').'business_transaction/add_record';
        if ($transaction_id) {
            $url = $this->config->item('admin_base_url').'business_transaction/edit_record/'.$transaction_id;
        }
        return redirect()->to($url);
    }

    private function transaction_validation_message()
    {
        $errors = method_exists($this->form_validation, 'getErrors')
            ? $this->form_validation->getErrors()
            : validation_errors();

        if (is_array($errors)) {
            $errors = implode(' ', array_values($errors));
        }

        return strip_tags((string) $errors);
    }

    private function is_member_deal($id)
    {
        return \Config\Database::connect()->table('business_business_transaction')
            ->where('business_payment_id', (int) $id)->where('member_deal', 1)->countAllResults() > 0
            || \Config\Database::connect()->table('business_refferal_transaction')
                ->where('business_payment_id', (int) $id)->where('member_referral', 1)->countAllResults() > 0;
    }

    private function member_deal_redirect()
    {
        $this->session->set_flashdata('response', array(
            'status' => $this->lang->line('message_type_failed'),
            'message' => 'Member submitted deals are read only here.'
        ));
        return redirect()->to($this->config->item('admin_base_url').'business_transaction');
    }

    private function soft_delete_transaction($id)
    {
        return $this->Common_function_model->update($this->table_name, array(
            'is_deleted' => 1,
            'status' => 0,
            'deleted_by' => $this->admin_session['id'],
            'deleted_at' => date('Y-m-d H:i:s'),
            'modified_by' => $this->admin_session['id'],
            'modified_date' => date('Y-m-d H:i:s')
        ), array('id' => (int) $id, 'is_deleted' => 0));
    }

    /*
      @Description: Function for checking user already exist or not
      @Author: Samkeet Kanadiya
      @Input: - Email and id
      @Date: 4-9-2019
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
      @Author: Samkeet Kanadiya
      @Input: - userid and id
      @Date: 4-9-2019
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
      @Author: Samkeet Kanadiya
      @Date: 4-9-2019
     */
    public function ajax_status_all() {

        if($this->business_transaction['change_status'] == 1){

            $array_data = $this->input->post('myarray');
            $cdata['status'] = $this->input->post('status');

            for ($i = 0; $i < count($array_data); $i++) {

                if (!empty($array_data[$i]) && !$this->is_member_deal($array_data[$i]))
                    $this->Common_function_model->update($this->table_name,$cdata, array('id' => $array_data[$i]));
            }
            $searchsort_session = $this->session->userdata('business_transaction_sortsearchpage_data');
            echo $pagingid = !empty($searchsort_session['uri_segment']) ? $searchsort_session['uri_segment'] : 0;
        }
    }

    public function get_city_get(){
      $state_id = $this->input->get('state_id');

      $condition = "state_id = ".$state_id;
      $city = $this->common_function_model->getmultiple_tables_records("city_management",array("id","city_name"),"","","",$condition);

      $html = '';
      if(!empty($city)){
        foreach($city as $val){
          $html .= "<option value='".$val['id']."'>".$val['city_name']."</option>";
        }
      }
      echo $html;
    }

	public function get_user_get(){
		$term = $this->input->get("data");
        $term = $term["q"];
		$condition = "(first_name like '%".$term."%' OR last_name like '%".$term."%' OR mobile_primary like '%".$term."%' OR concat_ws(' ',first_name,last_name,'(',mobile_primary,')') like '%".$term."%') and role_type != 8 and role_type != 1 and status = 1  and is_deleted = 0";
		$user_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as text"),"","","",$condition);

		// echo json_encode($user_list);
        echo json_encode(array('q' => $term, 'results' => $user_list));
	}
}

?>

