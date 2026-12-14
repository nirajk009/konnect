<?php
namespace App\Controllers\Admin\business_eyetoeye_management;
use App\Controllers\AdminBaseController;

/*
  @Description:  Business Eye To Eye controller
  @Author: Samkit Kanadia
  @Input:
  @Output:
  @Date: 4-7-2018
 */

class Business_eyetoeye_management_control extends AdminBaseController {

    function __construct() {
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        $this->message_session = $this->session->flashdata('message_session');
        check_admin_login();
        $this->viewname   = $this->router->uri->segments[2];
        $this->user_type  = 'admin';
        $this->table_name = 'business_eyetoeye_transaction';
        $this->page_title = $this->lang->line('business_eyetoeye_long');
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
        $month = $this->input->post("month");
        $year = $this->input->post("year");
        $chapter_id = $this->input->post("chapter_id");
        if (!empty($allflag) && ($allflag == 'all' || $allflag == 'changesorting' || $allflag == 'changesearch')) {
            $this->session->unset_userdata('business_eyetoeye_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $config = config_pagination();
        $config['first_link'] = false;
        $config['last_link'] = false;
        $config['num_links'] = 2;
        $searchsort_session = $this->session->userdata('business_eyetoeye_sortsearchpage_data');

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
                $sortfield = 'betet.id';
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
		
        $fields = array('betet.id', 'concat_ws(" ",lm.first_name,lm.last_name) as to_user_id','betet.location','betet.eye_to_eye_date','betet.topic_of_discussion','betet.mobile','betet.email','betet.status','concat_ws(" ",lm1.first_name,lm1.last_name) as from_user_id','lm.mobile_primary as to_user_number','lm1.mobile_primary as from_user_number','betet.is_approved',"ch.name as chapter_name","betet.reason" );
        $fields = array_merge($fields, array('betet.member_meeting', 'betet.meeting_title', 'betet.meeting_time', 'betet.responded_at'));
        if($role > 2)
        {
        $where = '(bpt.from_user_id = "'.$login_user_id.'" or bpt.to_user_id = "'.$login_user_id.'")';
        }
        else
        {
            $where='bpt.from_user_id != ""';
        }
        $where .= ' and betet.is_deleted = 0';
         if (!empty($month)){
           $where .= ' and DATE_FORMAT(betet.eye_to_eye_date, "%m") = '.$month; 
        }
        if (!empty($year)){
            $where .= ' and DATE_FORMAT(betet.eye_to_eye_date, "%Y") = '.$year; 
        }
        if (!empty($chapter_id)){
            $where .= ' and ucft.chapter_id = '.$chapter_id; 
        }
        if (!empty($searchtext)) {
            $searchkeyword = mysqli_real_escape_string($this->db->conn_id, (trim(stripslashes($searchtext))));
            $where .= ' and (concat_ws(" ",lm.first_name,lm.last_name) LIKE "%' . $searchkeyword . '%" OR 
			betet.location LIKE "%' . $searchkeyword . '%" OR 
			concat_ws(" ",lm1.first_name,lm1.last_name) LIKE "%' . $searchkeyword . '%" OR
			betet.eye_to_eye_date LIKE "%' . $searchkeyword . '%" OR
			betet.topic_of_discussion LIKE "%' . $searchkeyword . '%" OR
			betet.meeting_title LIKE "%' . $searchkeyword . '%" OR
			betet.mobile LIKE "%' . $searchkeyword . '%" OR
			betet.email LIKE "%' . $searchkeyword . '%" ) ';
        }

        $join_tables = array(
         
		  "business_payment_transaction as bpt" => "betet.business_payment_id = bpt.id",
		  "login_master as lm1"  =>  "lm1.id = bpt.from_user_id",
		  "login_master as lm"  =>  "lm.id = bpt.to_user_id",
          "user_chapter_forum_transaction as ucft" =>  "ucft.user_id = bpt.from_user_id",
          "chapter_management as ch" =>  "ch.id = ucft.chapter_id",
        );
		
		// if($role != 2){
		// 	$where = "(bpt.from_user_id = ".$login_user_id.")";
		// }	
        $q_data_all = array(
            "table" => 'business_eyetoeye_transaction as betet',
            "fields" => $fields,
            "join_tables"  =>  $join_tables,
            "join_type" =>  "left",
            "num" => $config['per_page'],
            "offset" => $uri_segment,
            "orderby" => $sortfield,
            "sort" => $sortby,
            "wherestring" => $where,
			"group_by"  =>  "betet.id"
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
        $data["title"] = "Business Eyetoeye Management";
        $data["add_link"] = $this->config->item("admin_base_url")."business_eyetoeye_management/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        $business_eyetoeye_sortsearchpage_data = array(
            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']);
        $this->session->set_userdata('business_eyetoeye_sortsearchpage_data', $business_eyetoeye_sortsearchpage_data);
        $data['uri_segment'] = $uri_segment;
        $flash_response = $this->session->flashdata('response');
        if (is_object($flash_response) && method_exists($flash_response, 'toArray')) {
            $flash_response = $flash_response->toArray();
        }
        $data['flash_response'] = $flash_response;
         $fields = array("id","name");
          $condition = "status = 1";
          $data["chapter_list"] = $this->common_function_model->getmultiple_tables_records("chapter_management",$fields,"","","",$condition,"","","","id","desc");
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
    
        if($this->business_transaction['add_module'] == 1){

           $data["title"] = "Add Business Eyetoeye";
    	   $data["viewname"] = $this->viewname;

           $fields = array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as name");
           $condition = "status = 1 and is_deleted = 0 and role_type != 8 and role_type != 1";
    	   
           $data["user_list"] = $this->common_function_model->getmultiple_tables_records("login_master",$fields,"","","",$condition,"","","","id","desc");	
    		
           $data['main_content'] = "admin/" . $this->viewname . "/add";
           $data['footer_content'] = "admin/" . $this->viewname . "/add_js";
           $this->load->view('admin/include/template', $data);
        }
//	   print_r($data['main_content']);echo "<pre>" ; exit;
	}

    /*
      @Description: Function for Insert New user
      @Author: Samkit Kanadia
      @Input: - Details of new User which is inserted into DB
      @Output: - List of User with new inserted records
      @Date: 4-7-2018
     */

    public function insert_data_post() {

        if($this->business_transaction['add_module'] == 1){

            if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') === 'submitForm') {
    			
			$this->set_eye_to_eye_validation();
    			
                if ($this->form_validation->run() == FALSE) {
    				
                    return $this->eye_to_eye_form_error($this->eye_to_eye_validation_message());
                }
                else
    			{
                    $from_user_id = $this->input->post('from_user_id');
                    $to_user_id = $this->input->post('to_user_id');
                     $is_approved = $this->input->post('is_approved');
                     $reason = $this->input->post('reason');
    				if($this->admin_session['role_type'] <= '2')
    				{
    					$data = array(
    					   "from_user_id" => $this->input->post('from_user_id'),
    						"to_user_id" => $this->input->post('to_user_id'),
    						"business_type"=> 3,
                            "month"=> date('n'),
                            "year"=> date('Y'),
    						"created_date" => date('Y-m-d H:i:s'),
    						"created_by" => $this->admin_session['id'],
    						"status" => 1,
    					);
    						 $inserted_data = $this->Common_function_model->insert('business_payment_transaction', $data);
                             $business_payment_id = $inserted_data;
                            
    					$data = array(
    						"business_payment_id" => $inserted_data,
    						
    						"location" => $this->input->post('location'),
    						"eye_to_eye_date"=> date('Y-m-d',strtotime($this->input->post('eye_to_eye_date'))),
    						"topic_of_discussion"=> $this->input->post('topic_of_discussion'),
    						"mobile"=> $this->input->post('mobile'),
    						"email"=> $this->input->post('email'),
                            "is_approved"=> $this->input->post('is_approved'),
                            "reason" => isset($reason)?$reason:'',
    						"created_date" => date('Y-m-d H:i:s'),
    						"created_by" => $this->admin_session['id'],
    						"status" => 1,
    					);
                        $inserted_data = $this->Common_function_model->insert($this->table_name, $data);

    				}  
    				else 
    				{	

    					 $data = array(
    						"from_user_id" =>  $this->admin_session['id'],
    						"to_user_id" => $this->input->post('to_user_id'),
    						"business_type"=> 3,
                            "month"=> date('n'),
                            "year"=> date('Y'),
    						"created_date" => date('Y-m-d H:i:s'),
    						"created_by" => $this->admin_session['id'],
    						"status" => 1,
    					       );
    						 $inserted_data = $this->Common_function_model->insert('business_payment_transaction', $data);
                             $business_payment_id = $inserted_data;
        					$data = array(
        						"business_payment_id" => $inserted_data,
        						
        						"location" => $this->input->post('location'),
        						"eye_to_eye_date"=> date('Y-m-d',strtotime($this->input->post('eye_to_eye_date'))),
        						"topic_of_discussion"=> $this->input->post('topic_of_discussion'),
        						"mobile"=> $this->input->post('mobile'),
        						"email"=> $this->input->post('email'),
							"is_approved"=> $this->input->post('is_approved'),
							"reason"=> isset($reason) ? $reason : '',
        						"created_date" => date('Y-m-d H:i:s'),
        						"created_by" => $this->admin_session['id'],
        						"status" => 1,
        					);
                            $inserted_data = $this->Common_function_model->insert($this->table_name, $data);                        
    				}	
                        
                  if(!empty($is_approved) && $is_approved == 2)
                    {
                    //points trasection histrory
                         //check 3 month comdition
                        $condition = "point_type_id = 1 and created_by = ".$from_user_id." and user_id = ".$to_user_id;
        
                        $check_3month_cond = $this->common_function_model->getmultiple_tables_records("points_transaction_history",array('points_transaction_id'),"","","",$condition,"","1");

                         //check 3 month comdition
                            $condition = "point_type_id = 1 and created_by = ".$from_user_id." and user_id = ".$to_user_id;
            
                            $check_3month_cond = $this->common_function_model->getmultiple_tables_records("points_transaction_history",array("points_transaction_id","datediff(CURDATE(), created_date) as days"),"","","",$condition,"","1");

                            if(!empty($check_3month_cond))
                            {

                                $days_diff = get_setting_percentage('eye_to_eye_diffrent_days');
                                if($check_3month_cond[0]['days'] >= $days_diff)
                                {
                                    //eye to eye to form user
                                    $from_user_id = $this->input->post('from_user_id');
                                    $this->Common_function_model->add_eye_to_eye_point($to_user_id,$business_payment_id,$from_user_id);
                                    //team eye to eye
                                    /*$this->Common_function_model->team_eye_to_eye_point($from_user_id,$business_payment_id,$this->admin_session['id']);*/

                                    ////eye to eye to to user
                                    $this->Common_function_model->add_eye_to_eye_point($from_user_id,$business_payment_id,$to_user_id);
                                    //team eye to eye
                                    /*$this->Common_function_model->team_eye_to_eye_point($to_user_id,$business_payment_id,$this->admin_session['id']);*/
                                    //every 1000 points give 10 points to user and his parent
                                    $this->Common_function_model->user_n_parent_user_points($from_user_id);
                                    $this->Common_function_model->user_n_parent_user_points($to_user_id);
                               }

                            }
                           else
                           {
                                //eye to eye to form user
                                    $from_user_id = $this->input->post('from_user_id');
                                    $this->Common_function_model->add_eye_to_eye_point($to_user_id,$business_payment_id,$from_user_id);
                                    //team eye to eye
                                    /*$this->Common_function_model->team_eye_to_eye_point($from_user_id,$business_payment_id,$this->admin_session['id']);*/

                                    ////eye to eye to to user
                                    $this->Common_function_model->add_eye_to_eye_point($from_user_id,$business_payment_id,$to_user_id);
                                    //team eye to eye
                                    /*$this->Common_function_model->team_eye_to_eye_point($to_user_id,$business_payment_id,$this->admin_session['id']);*/
                                    //every 1000 points give 10 points to user and his parent
                                    $this->Common_function_model->user_n_parent_user_points($from_user_id);
                                    $this->Common_function_model->user_n_parent_user_points($to_user_id);
                           }
                    }  

                    if (!empty($inserted_data)) {

                        $response = array(
                            "status" => $this->lang->line('message_type_success'),
                            "message" => 'Business eye-to-eye added successfully.'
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
      @Description: Get Details of Edit user
      @Author: Samkit Kanadia
      @Input: - Id of User member whose details want to change
      @Output: - Details of user which id is selected for update
      @Date: 25-11-2016
     
*/
    public function edit_record_get() {

        if($this->business_transaction['edit_module'] == 1){

            $id = $this->uri->segment(4);
            if ($this->is_member_meeting($id)) return $this->member_meeting_redirect();
            /*$data['smenu_title'] = $this->lang->line('user_left_menu15');
            $data['submodule'] = $this->lang->line('user_left_ssclient');*/
		$match = array('betet.id' => $id, 'betet.is_deleted' => 0);
    		
    		$join_tables = array(
    			  "business_payment_transaction as bpt"  =>  "betet.business_payment_id = bpt.id",
    			  
    			);
            
    		$fields = array(
                "betet.id",
                "betet.name",
                "betet.location",
                "betet.location",
                "betet.is_approved",
                "betet.reason",
            	  "betet.eye_to_eye_date",	
                "betet.topic_of_discussion",
            	  "bpt.id as business_payment_id",
            	  "betet.mobile",
            	  "betet.email",
            	  "bpt.from_user_id",
            	  "bpt.to_user_id"
                );
           $sq_data_all = array
    			(
    				"table" => $this->table_name.' as betet',
    				"fields"  =>  $fields,
    				"join_tables" =>  $join_tables,
    				"join_type" =>  "left",
    				"condition" => $match
    			);
    			
            $result = $this->Common_function_model->getmultiple_tables($sq_data_all);
    		
		//pr($result); exit;
            if(empty($result))
            {
                redirect($this->user_type.'/' . $this->viewname);
            }
    		    $fields = array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as name");
            $condition = "status = 1 and is_deleted = 0 and role_type != 8 and role_type != 1";
    		
            $data["user_list"] = $this->common_function_model->getmultiple_tables_records("login_master",$fields,"","","",$condition,"","","","id","desc");
            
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
            
            $data['title'] = "Edit Business Eye To Eye";
    		
            $data['main_content'] = $this->user_type .'/'. $this->viewname . "/add";
            $data['footer_content'] = $this->user_type .'/'. $this->viewname . "/add_js";
            $this->load->view($this->user_type.'/include/template', $data);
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

        if($this->business_transaction['edit_module'] == 1){

            $this->load->library('form_validation');

            $cdata['id'] = $this->input->post('id');
            if ($this->is_member_meeting($cdata['id'])) return $this->member_meeting_redirect();
            $match = array('id' => $cdata['id'], 'is_deleted' => 0);
            $sq_data_all = array
            (
                "table" => $this->table_name,
                "condition" => $match
            );
            $result = $this->Common_function_model->getmultiple_tables($sq_data_all);
    		 
    		//pr($_POST); exit;
            if (empty($result)) {
                $response = array(
                    "status" => $this->lang->line('message_type_failed'),
                    "message" => $this->lang->line('common_error_msg')
                );
                $this->session->set_flashdata('response', $response);
                redirect($this->user_type.'/' . $this->viewname);
            }

            if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') === 'submitForm') {

				$this->set_eye_to_eye_validation();

                    if ($this->form_validation->run() == FALSE) {
                        return $this->eye_to_eye_form_error($this->eye_to_eye_validation_message(), $cdata['id']);
                    } else {
    					$from_user_id = $this->input->post('from_user_id');
                        $to_user_id = $this->input->post('to_user_id');
                         $is_approved = $this->input->post('is_approved');
                         $reason = $this->input->post('reason');
    					if($this->admin_session['role_type'] == '2' || $this->admin_session['role_type'] == '1')
    					{	
    						//$cdata['name'] = $this->input->post('name');
    						$cdata['location'] =  $this->input->post('location');
    						$cdata['eye_to_eye_date'] =  date('Y-m-d',strtotime($this->input->post('eye_to_eye_date')));
    						$cdata['topic_of_discussion'] =  $this->input->post('topic_of_discussion');
    						$cdata['mobile'] =  $this->input->post('mobile');
    						$cdata['email'] =  $this->input->post('email');
                            $cdata['is_approved'] =  $this->input->post('is_approved');
                            $cdata['reason'] = isset($reason)?$reason:'';
    						$cdata['modified_date'] = date('Y-m-d H:i:s');
    						$cdata['modified_by'] = $this->admin_session['id'];
    						
    						$this->Common_function_model->update($this->table_name, $cdata, array('id' => $cdata['id']));
    						//echo $this->db->last_query(); exit;	
    						$cdata1['from_user_id'] = $this->input->post('from_user_id');
    						$cdata1['to_user_id'] =  $this->input->post('to_user_id');
    						$cdata1['modified_date'] = date('Y-m-d H:i:s');
    						$cdata1['modified_by'] = $this->admin_session['id'];
    						$this->Common_function_model->update('business_payment_transaction', $cdata1, array('id' => $result[0]['business_payment_id']));
    					   // echo $this->db->last_query(); exit;
    					}
    					else
    				    {
    						//$cdata['name'] = $this->input->post('name');
    						$cdata['location'] =  $this->input->post('location');
    						$cdata['eye_to_eye_date'] =  date('Y-m-d',strtotime($this->input->post('eye_to_eye_date')));
    						$cdata['topic_of_discussion'] =  $this->input->post('topic_of_discussion');
    						$cdata['mobile'] =  $this->input->post('mobile');
    						$cdata['email'] =  $this->input->post('email');
                            $cdata['is_approved'] =  $this->input->post('is_approved');
                            $cdata['reason'] = isset($reason)?$reason:'';
    						$cdata['modified_date'] = date('Y-m-d H:i:s');
    						$cdata['modified_by'] = $this->admin_session['id'];
    						
    						$this->Common_function_model->update($this->table_name, $cdata, array('id' => $cdata['id']));
    						//echo $this->db->last_query(); exit;	
    						
    						$cdata1['to_user_id'] =  $this->input->post('to_user_id');
    						$cdata1['modified_date'] = date('Y-m-d H:i:s');
    						$cdata1['modified_by'] = $this->admin_session['id'];
    						$this->Common_function_model->update('business_payment_transaction', $cdata1, array('id' => $result[0]["business_payment_id"]));
    					   // echo $this->db->last_query(); exit;	
    					}
                        if(!empty($is_approved) && $is_approved == 2)
                        {
                       
                             //check 3 month comdition
                            $condition = "point_type_id = 1 and created_by = ".$from_user_id." and user_id = ".$to_user_id;
            
                            $check_3month_cond = $this->common_function_model->getmultiple_tables_records("points_transaction_history",array("points_transaction_id","datediff(CURDATE(), created_date) as days"),"","","",$condition,"","1");
                            
                            if(!empty($check_3month_cond))
                            {
                                $days_diff = get_setting_percentage('eye_to_eye_diffrent_days');

                                if(!empty($check_3month_cond[0]['days']) && $check_3month_cond[0]['days'] >= $days_diff)
                                {
                                    //eye to eye
                                    $from_user_id = $this->input->post('from_user_id');
                                    $this->Common_function_model->add_eye_to_eye_point($to_user_id,$result[0]["business_payment_id"],$from_user_id);
                                    //team eye to eye
                                    //$this->Common_function_model->team_eye_to_eye_point($from_user_id,$result[0]["business_payment_id"],$this->admin_session['id']);

                                    //eye to eye
                                    $from_user_id = $this->input->post('from_user_id');
                                    $this->Common_function_model->add_eye_to_eye_point($from_user_id,$result[0]["business_payment_id"],$to_user_id);
                                    //team eye to eye
                                    //$this->Common_function_model->team_eye_to_eye_point($to_user_id,$result[0]["business_payment_id"],$this->admin_session['id']);
                                    //every 1000 points give 10 points to user and his parent
                                    $this->Common_function_model->user_n_parent_user_points($from_user_id);
                                    $this->Common_function_model->user_n_parent_user_points($to_user_id);
                               }

                            }
                           else
                           {
                                //eye to eye
                                $from_user_id = $this->input->post('from_user_id');
                                $this->Common_function_model->add_eye_to_eye_point($to_user_id,$result[0]["business_payment_id"],$from_user_id);
                                //team eye to eye
                                //$this->Common_function_model->team_eye_to_eye_point($from_user_id,$result[0]["business_payment_id"],$this->admin_session['id']);

                                //eye to eye
                                    $from_user_id = $this->input->post('from_user_id');
                                    $this->Common_function_model->add_eye_to_eye_point($from_user_id,$result[0]["business_payment_id"],$to_user_id);
                                    //team eye to eye
                                    //$this->Common_function_model->team_eye_to_eye_point($to_user_id,$result[0]["business_payment_id"],$this->admin_session['id']);
                                    //every 1000 points give 10 points to user and his parent
                                    $this->Common_function_model->user_n_parent_user_points($from_user_id);
                                    $this->Common_function_model->user_n_parent_user_points($to_user_id);
                           }

                        }  	
                        $response = array(
                            "status" => $this->lang->line('message_type_success'),
                            "message" => 'Business eye-to-eye updated successfully.'
                        );
                        $searchsort_session = $this->session->userdata('business_eyetoeye_sortsearchpage_data');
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
    /*
      @Description: Function for Active and Inactive By Admin
      @Author: Samkit Kanadia
      @Date: 4-7-2018
     */

    function status_update_post() {

        if($this->business_transaction['change_status'] == 1){
            $id = $this->uri->segment(4);
            if ($this->is_member_meeting($id)) return $this->response->setStatusCode(409);

            $cdata['id'] = $id;
            $cdata['status'] = $this->input->post('status');
            $this->Common_function_model->update($this->table_name,$cdata,array('id'=>$cdata['id']));

            $searchsort_session = $this->session->userdata('business_eyetoeye_sortsearchpage_data');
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
                'message' => 'Please select an eye-to-eye transaction to delete.'
            ));
        }

        foreach ($ids as $id) {
            if ($this->is_member_meeting($id)) {
                return $this->response->setStatusCode(409)->setJSON(array(
                    'success' => false, 'message' => 'Member meeting invitations are read only in admin.'
                ));
            }
        }
        $deleted_ids = array();
        foreach ($ids as $id) {
            if ($this->soft_delete_eye_to_eye($id)) {
                $deleted_ids[] = $id;
            }
        }

        if (empty($deleted_ids)) {
            return $this->response->setStatusCode(500)->setJSON(array(
                'success' => false,
                'message' => 'Eye-to-eye transaction could not be deleted.'
            ));
        }

        return $this->response->setJSON(array(
            'success' => true,
            'deleted_ids' => $deleted_ids,
            'message' => count($deleted_ids) > 1 ? 'Eye-to-eye transactions deleted successfully.' : 'Eye-to-eye transaction deleted successfully.'
        ));
    }

    private function set_eye_to_eye_validation()
    {
        if ($this->admin_session['role_type'] <= 2) {
            $this->form_validation->set_rules('from_user_id', 'From User', 'trim|required|integer|differs[to_user_id]');
        }
        $this->form_validation->set_rules('to_user_id', 'To User', 'trim|required|integer');
        $this->form_validation->set_rules('eye_to_eye_date', 'Date Of Transaction', 'trim|required');
        $this->form_validation->set_rules('location', 'Location', 'trim|required|min_length[2]|max_length[255]');
        $this->form_validation->set_rules('email', 'Email Address', 'trim|valid_email|max_length[100]');
        $this->form_validation->set_rules('mobile', 'Mobile Number', 'trim|required|numeric|exact_length[10]');
        $this->form_validation->set_rules('topic_of_discussion', 'Topic Of Discussion', 'trim|required|min_length[2]');
        if ($this->input->post('is_approved') == '3') {
            $this->form_validation->set_rules('reason', 'Reason', 'trim|required|max_length[255]');
        } else {
            $this->form_validation->set_rules('reason', 'Reason', 'trim|max_length[255]');
        }
    }

    private function eye_to_eye_form_error($message, $transaction_id = 0)
    {
        $this->session->set_flashdata('response', array(
            'status' => $this->lang->line('message_type_failed'),
            'message' => $message
        ));

        $url = $this->config->item('admin_base_url').'business_eyetoeye_management/add_record';
        if ($transaction_id) {
            $url = $this->config->item('admin_base_url').'business_eyetoeye_management/edit_record/'.$transaction_id;
        }
        return redirect()->to($url);
    }

    private function eye_to_eye_validation_message()
    {
        $errors = method_exists($this->form_validation, 'getErrors')
            ? $this->form_validation->getErrors()
            : validation_errors();

        if (is_array($errors)) {
            $errors = implode(' ', array_values($errors));
        }

        return strip_tags((string) $errors);
    }

    private function is_member_meeting($id)
    {
        return \Config\Database::connect()->table('business_eyetoeye_transaction')
            ->where('id', (int) $id)->where('member_meeting', 1)->countAllResults() > 0;
    }

    private function member_meeting_redirect()
    {
        $this->session->set_flashdata('response', array(
            'status' => $this->lang->line('message_type_failed'),
            'message' => 'Member meeting invitations are read only in admin.'
        ));
        return redirect()->to($this->config->item('admin_base_url').'business_eyetoeye_management');
    }

    private function soft_delete_eye_to_eye($id)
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

        if($this->business_transaction['change_status'] == 1){

            $array_data = $this->input->post('myarray');
            $cdata['status'] = $this->input->post('status');

            for ($i = 0; $i < count($array_data); $i++) {

                if (!empty($array_data[$i]) && !$this->is_member_meeting($array_data[$i]))
                    $this->Common_function_model->update($this->table_name,$cdata, array('id' => $array_data[$i]));
            }
            $searchsort_session = $this->session->userdata('business_eyetoeye_sortsearchpage_data');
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

?>

