<?php
namespace App\Controllers\Admin\user_renewal_management;
use App\Controllers\AdminBaseController;

/*
  @Description: User Income Redemption Management
  @Author: Niral Patel
  @Input:
  @Output:
  @Date: 9-4-2021
 */

class User_renewal_management_control extends AdminBaseController {

    function __construct() {
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        $this->message_session = $this->session->flashdata('message_session');
        check_admin_login();
        $this->viewname   = $this->router->uri->segments[2];
        $this->user_type  = 'admin';
        $this->table_name = 'renew_membership_transaction_history';
        $this->page_title = $this->lang->line('user_renewwal');
    }

    /*
      @Description: Function for Get All User List
      @Author: Niral Patel
      @Input: - Search value or null
      @Output: - all User list
      @Date: 9-4-2021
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
        $status = $this->input->post("searchuserstatus");
        
        if (!empty($allflag) && ($allflag == 'all' || $allflag == 'changesorting' || $allflag == 'changesearch')) {
            $this->session->unset_userdata('renewal_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $config = config_pagination();
        $searchsort_session = $this->session->userdata('renewal_sortsearchpage_data');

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

        $where = '(payment_type = 2 and platform_type = 2)';
         if (!empty($month)){
           $where .= ' and DATE_FORMAT(w.created_date, "%m") = '.$month; 
        }
        if (!empty($year)){
            $where .= ' and DATE_FORMAT(w.created_date, "%Y") = '.$year; 
        }
       if (!empty($status)){
            $where .= ' and w.status ='.$status; 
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
        $data["add_link"] = $this->config->item("admin_base_url")."user_renewwal_management/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        $renewal_sortsearchpage_data = array(
            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']);
        $this->session->set_userdata('renewal_sortsearchpage_data', $renewal_sortsearchpage_data);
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
      @Date: 9-4-2021
     */

    public function add_record_get() {

        $data["title"] = "Add Redemption";       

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
      @Author: Niral Patel
      @Input: - Details of new User which is inserted into DB
      @Output: - List of User with new inserted records
      @Date: 9-4-2021
     */

    public function insert_data_post() {
        if($this->user_income_redemption['add_module'] == 1){
		$this->load->helper(array('form', 'url'));

                $this->load->library('form_validation');

        if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') == 'submitForm')
		{
            $this->form_validation->set_rules('user_name', 'User name', 'trim|required');
			$this->form_validation->set_rules('month', 'Month', 'required');
            $this->form_validation->set_rules('no_of_year', 'Year', 'trim|required');
			$this->form_validation->set_rules('amount', 'amount', 'trim|required');
            //$this->form_validation->set_rules('file', 'Trasection Receipt', 'required');

			//$this->form_validation->set_message('check_title', 'Title already exists');

            if($this->form_validation->run() == FALSE)
			{
			  /* $q_data_all = array(
				 "table" => "chapter_forum_management",
				 "where" => "parent_id =0 or parent_id is null or parent_id = ''"
			   );
			   $data['chapter_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);

				$q_data_all = array(
				 "table" => "chapter_forum_management",
				 "where" => "parent_id !=0"
			   );
			   $data['forum_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);

				$q_data_all = array(
				 "table" => "state_master",
			   );
			   $data['state_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);

			   $q_data_all1 = array(
							"table" => "city_management",
					 );
					 $data['citylist'] = $this->Common_function_model->getmultiple_tables($q_data_all1);

				$q_data_all = array(
				   "table" => "area_management",
				);
				$data['arealist'] = $this->Common_function_model->getmultiple_tables($q_data_all); */

                $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
				$data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";

                $this->load->view($this->user_type.'/include/template', $data);
            }
			else
			{
                $user_id = $this->input->post('user_name');
                $month = $this->input->post('month');
                $year = $this->input->post('no_of_year');
                // Insert value in meetings table
                $condition = "month = ".$month." and year = ".$year." and user_id = ".$this->input->post('user_name');
                $user_redemption = $this->common_function_model->getmultiple_tables_records("user_income_redemption",array("user_id"),"","","",$condition);
                // /prd($user_redemption);
				// Insert value in meetings table
                $condition = "user_id = ".$this->input->post('user_name');
                $user_income = $this->common_function_model->getmultiple_tables_records("user_income",array("user_income_id","total_income","paid_amount","outstanding_amount"),"","","",$condition);
                 //update redemption history
                $thumb_dir = $this->config->item('redemption_image_thumb_path');
                $bgImgPath = $this->config->item('redemption_image_big_path');
                $this->load->model('Imageupload_model');
                $redemption_image = '';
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
                       $redemption_image = $image_name1;
                   }
                }
                $data = array
                    (
                        "user_id" => $this->input->post('user_name'),
						"month" => $this->input->post('month'),
                        "year" => $this->input->post('no_of_year'),
						//"date" => date('Y-m-d',strtotime($this->input->post('date'))),
						"paid_amount" => $this->input->post('amount'),
                        "redemption_image"=>$redemption_image,
						"created_date" => date('Y-m-d H:i:s'),
                        "created_by" => $this->admin_session['id'],
                        "status" => 1,
                    );

                $meeting_id = $this->Common_function_model->insert($this->table_name, $data);

                //update user income
                $paid_amt = $user_income[0]['paid_amount'] + $this->input->post('amount');
                $incomedata = array
                    (
                        "paid_amount" =>  $paid_amt,
                        "outstanding_amount" => ($user_income[0]['total_income']-$paid_amt),
                       
                        "updated_date" => date('Y-m-d H:i:s'),
                        "updated_by" => $this->admin_session['id'],
                        "status" => 1,
                    );

                 $this->Common_function_model->update('user_income', $incomedata, array('user_id' => $this->input->post('user_name')));

				$response = array(
                        "status" => $this->lang->line('message_type_success'),
                        "message" => $this->lang->line('common_add_success_msg')
                    );
                    $this->session->set_flashdata('response', $response);
                    redirect($this->user_type.'/'.$this->viewname);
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
      @Description: Function for checking user already exist or not
      @Author: Niral Patel
      @Input: - Email and id
      @Date: 9-4-2021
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
           $sq_data_all = array
            (
            "table" => 'meetings',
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
      @Author: Niral Patel
      @Input: - Id of User member whose details want to change
      @Output: - Details of user which id is selected for update
      @Date: 25-11-2016
     */

    public function edit_record_get() {
        if($this->user_income_redemption['edit_module'] == 1){
        $id = $this->uri->segment(4);
        /*$data['smenu_title'] = $this->lang->line('user_left_menu15');
        $data['submodule'] = $this->lang->line('user_left_ssclient');*/

        $match = array('mm.id' => $id);
		    $join_tables = array(
          "meeting_invite_users as miu"  =>  "miu.meeting_id = mm.id",
          "chapter_forum_meeting_transaction as cfmt" =>  "cfmt.meeting_id = mm.id",
          "forum_management as cfm_f" => "cfm_f.id = cfmt.forum_id",
          "chapter_management as cfm_c" => "cfm_c.id = cfmt.chapter_id",
        );

        $fields = array(
          'mm.id',
          'mm.title',
          'mm.description',
    		  'mm.start_datetime',
    		  'mm.end_datetime',
    		  'mm.address',
    		  'mm.state_id',
          'mm.city_id',
          'mm.area_id',
		      'mm.zipcode',
          'mm.latitude',
          'mm.longitude',
    		  'mm.meeting_type',
    		  'cfm_f.id as forum_id',
    		  'cfm_c.id as chapter_id',
        );

		    $sq_data_all = array(
            "table" => $this->table_name.' as mm',
            "fields"  =>  $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "condition" => $match,
            "group_by"  =>  "mm.id"
        );

        $result = $this->Common_function_model->getmultiple_tables($sq_data_all);
        // pr($result);exit;

		    if(empty($result))
        {
            redirect($this->user_type.'/' . $this->viewname);
        }

		    $q_data_all = array(
			    "table" => "meeting_type",
		    );

    		 $data['meeting_type'] = $this->Common_function_model->getmultiple_tables($q_data_all);
            $q_data_all = array(
             "table" => "chapter_management",
    		     "where" => "status = 1"
         );
         $this->db->order_by("id", "desc");
         $data['chapter_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);
         $chapter_id = array_column($data["chapter_list"],"id");
         $selected_chapter = $result[0]['chapter_id'];

    		 $q_data_all = array(
             "table" => "forum_management",
    		     "where" => "status = 1"
         );
         $data['forum_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);
  		   $forum_id = array_column($data["forum_list"],"id");
         $selected_forum = $result[0]['forum_id'];

  		   $q_data_all = array(
           "table" => "state_master",
         );
         $data['state_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);
         $state_id = $result[0]['state_id'];
         $city_id = $result[0]['city_id'];

          if(!empty($state_id)){
            $condition = "state_id = ".$state_id;
            $data['citylist'] = $this->common_function_model->getmultiple_tables_records("city_management",array("id","city_name"),"","","",$condition,"","","","city_name","asc");
          }

          if(!empty($city_id)){
            $condition = "city_id = ".$city_id;
            $data['arealist'] = $this->common_function_model->getmultiple_tables_records("area_management",array("id","area_name"),"","","",$condition,"","","","area_name","asc");
          }

          $join_tables = array(
                            "login_master as lm"  =>  "lm.id = miu.user_id",
                        );
          $condition = "meeting_id = ".$id;
          $data['userlist'] = $this->common_function_model->getmultiple_tables_records("meeting_invite_users as miu",array("miu.id","miu.user_id","miu.is_accepted","lm.first_name","lm.last_name"), $join_tables,"left","",$condition);

          $data['editRecord'] = $result;
          $data['title'] = "Edit Meeting";
          $data['main_content'] = $this->user_type .'/'. $this->viewname . "/add";
          $data['footer_content'] = $this->user_type .'/'. $this->viewname . "/add_js";
          $this->load->view($this->user_type.'/include/template', $data);
        }
	}

    /*
      @Description: Function for Update User Profile
      @Author: Niral Patel
      @Input: - Update details of User
      @Output: - List with updated User details
      @Date: 9-4-2021
     */

	public function update_data_post() {
        if($this->user_income_redemption['edit_module'] == 1){
        $this->load->library('form_validation');

        $cdata['id'] = $this->input->post('id');
        $match = array('id' => $cdata['id']);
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

            $this->form_validation->set_rules('title', 'Title', 'trim|required');
            $this->form_validation->set_rules('description', 'Description', 'trim');
			$this->form_validation->set_rules('meeting_type', 'Meeting Type', 'required');
            $this->form_validation->set_rules('address', 'Address', 'trim|required');
			//$this->form_validation->set_message('check_title', 'Title already exists');

            if ($this->form_validation->run() == FALSE)
			{
				$data['editRecord'] = $result;
                $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
				$data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
				$this->load->view($this->user_type . '/include/template', $data);
			}
			else
			{
				$cdata['meeting_type'] = $this->input->post('meeting_type');
				$cdata['title'] = $this->input->post('title');
				$cdata['description'] = $this->input->post('description');
				//$cdata['date'] = date('Y-m-d',strtotime($this->input->post('date')));
				$cdata['start_datetime'] = date('Y-m-d H:i A',strtotime($this->input->post('start_datetime')));
				$cdata['end_datetime'] = date('Y-m-d H:i A',strtotime($this->input->post('end_datetime')));
				$cdata['address'] = $this->input->post('address');
				$cdata['state_id'] = $this->input->post('state_id');
				$cdata['city_id'] = $this->input->post('city_id');
				$cdata['area_id'] = $this->input->post('area_id');
				$cdata['zipcode'] = $this->input->post('zipcode');
				$cdata['latitude'] = $this->input->post('latitude');
				$cdata['longitude'] = $this->input->post('longitude');
				$cdata['modified_date'] = date('Y-m-d H:i:s');
				$cdata['modified_by'] = $this->admin_session['id'];

				$this->Common_function_model->update($this->table_name, $cdata, array('id' => $cdata['id']));

                $chapter_id = $this->input->post('chapter');
                $forum_id = $this->input->post('forum');
                $meeting_id = $this->input->post('id');

                $condition = "meeting_id =".$meeting_id;
                $chapter_forum_data =  $this->common_function_model->getmultiple_tables_records("chapter_forum_meeting_transaction",array("id","meeting_id","chapter_id","forum_id"),"","","",$condition);

                //pr($chapter_forum_data); 
                $old_chapter_id = $chapter_forum_data[0]['chapter_id'];
                $old_forum_id = $chapter_forum_data[0]['forum_id'];

                if($chapter_id != $old_chapter_id && $forum_id != $old_forum_id){

                    $this->Common_function_model->delete("meeting_invite_users",array('meeting_id' => $meeting_id));

                    if(!empty($forum_id) && !empty($chapter_id)){
                        $field = array("id","user_id");
                          $where_str = "forum_id in(".$forum_id.") and chapter_id in (".$chapter_id.")";
                    }

                    else if(!empty($chapter_id)){
                        $field = array("id","user_id");
                          $where_str = "chapter_id in (".$chapter_id.")";
                    }

                    $sq_data_all = array(
                       "table" => 'user_chapter_forum_transaction',
                       "fields" => $field,
                       "wherestring" =>$where_str
                    );
                    $user_list = $this->common_function_model->getmultiple_tables($sq_data_all);
                    //pr($user_list);

                    for($i=0; $i<count($user_list); $i++)
                    {
                        $invite_user_batch_data[] = array(
                            "meeting_id" => $meeting_id,
                            "user_id" => $user_list[$i]['user_id'],
                            "is_invitation_sent" => 1,
                            "is_accepted" => 0,
                            "created_by" => $this->admin_session['id'],
                            "created_date" => date('Y-m-d H:i:s'),
                            "status" => 0
                        );
                    }
                    //pr($invite_user_batch_data); exit;
                    $this->db->insert_batch('meeting_invite_users', $invite_user_batch_data);
                }
                // echo $this->db->last_query();
                // exit;

                $meeting_chapter_forum = array(
                    "meeting_id"    =>  $meeting_id,
                    "chapter_id"    =>  $chapter_id,
                    "forum_id"      =>  $forum_id,
                    "modified_date"  =>  date("Y-m-d H:i:s"),
                    "modified_by"    =>  $this->admin_session['id'],
                    "status"        =>  1
                );

                $this->Common_function_model->update("chapter_forum_meeting_transaction",$meeting_chapter_forum, array('meeting_id' =>  $meeting_id));                                
			/*	$cdata1['meeting_type'] = $this->input->post('meeting_id');
				$cdata1['chapter_id'] = $this->input->post('chapter_id');
				$cdata1['forum_id'] = $this->input->post('forum_id');
				$cdata1['user_id'] = $this->input->post('user_id');
				$cdata1['is_invitation_sent'] = 1;
				$cdata1['is_accepted'] = 0;
				$cdata1['status'] = 0;
				$cdata['modified_by'] = $this->admin_session['id'];
				$cdata['modified_date'] = date('Y-m-d H:i:s');

				$cdata1['modified_date'] = date('Y-m-d H:i:s');

					 $this->Common_function_model->update("meeting_invite_users", $cdata1, array('id' => $cdata['id']));*/

				$response = array(
					"status" => $this->lang->line('message_type_success'),
					"message" => $this->lang->line('common_edit_success_msg')
				);
				$searchsort_session = $this->session->userdata('renewal_sortsearchpage_data');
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
      @Author: Niral Patel
      @Date: 9-4-2021
     */

    function status_update_post() {
        if(!empty($this->user_renewal_management['change_status'])){
            $id = (int) $this->uri->segment(4);
            $status = (int) $this->input->post('status');
            $condition = "id = ".$id;
            $renewData = $this->Common_function_model->getmultiple_tables_records("renew_membership_transaction_history",array("id","user_id","year","expire_date","status"),"","","",$condition);
            if(empty($renewData)) {
                return $this->response->setStatusCode(404)->setBody('0');
            }
            if ((int)$renewData[0]['status'] == 2 && $status != 2) {
                return $this->response->setStatusCode(409)->setBody('0');
            }

            if($status == 2 && (int)$renewData[0]['status'] != 2)
            {
                $db = $this->Common_function_model->db->db;
                $db->transBegin();
                $expire_date = $renewData[0]['expire_date'];
                if (empty($expire_date)) {
                    $expire_date = date('Y-m-d', strtotime('+'.(int) $renewData[0]['year'].' year'));
                }
                $this->Common_function_model->update("login_master",array("status"=>"1","expire_date"=>$expire_date),"id =".(int) $renewData[0]['user_id']);

                $cdata['id'] = $id;
                $cdata['expire_date'] = $expire_date;
                $cdata['status'] = $status;

                $this->Common_function_model->update($this->table_name,$cdata,array('id'=>$cdata['id']));
                $plan = $db->table('login_master as member')
                    ->select('plan.subscription_amount')
                    ->join('user_type as plan', 'plan.id = member.type_of_user')
                    ->where('member.id', (int)$renewData[0]['user_id'])->get()->getRowArray();
                $amount = (float)($plan['subscription_amount'] ?? 0) * max(1, (int)$renewData[0]['year']);
                if ($amount <= 0 || !$this->Common_function_model->parent_user_income(
                    (int)$renewData[0]['user_id'], '1', $this->admin_session['id'], 'renewal', $id, $amount
                ) || $db->transStatus() === false) {
                    $db->transRollback();
                    return $this->response->setStatusCode(500)->setBody('0');
                }
                $db->transCommit();
            }
            else
            {
                $cdata['id'] = $id;
                $cdata['status'] = $status;

                $this->Common_function_model->update($this->table_name,$cdata,array('id'=>$cdata['id']));
            }
            //---------------------------------------------------------------
            $searchsort_session = $this->session->userdata('renewal_sortsearchpage_data');
            if(!empty($searchsort_session['uri_segment']))
                $pagingid = $searchsort_session['uri_segment'];
            else
                $pagingid = 0;
            echo $pagingid;
        }
    }

     /*
      @Description: Function for Bulk action to delete user
      @Author: Niral Patel
      @Date: 9-4-2021
     */
    public function ajax_delete_all_post() {
        if($this->user_income_redemption['delete_module'] == 1){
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
            $searchsort_session = $this->session->userdata('renewal_sortsearchpage_data');
            if(!empty($searchsort_session['uri_segment']))
                 $pagingid = $searchsort_session['uri_segment'];
            else
                 $pagingid = 0;

            echo $pagingid;
        }
    }

    /*
      @Description: Function for checking user already exist or not
      @Author: Niral Patel
      @Input: - Email and id
      @Date: 9-4-2021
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
      @Author: Niral Patel
      @Input: - userid and id
      @Date: 9-4-2021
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
      @Author: Niral Patel
      @Date: 9-4-2021
     */
    public function ajax_status_all_post() {
        if($this->user_income_redemption['status_change'] == 1){
            $array_data = $this->input->post('myarray');
            $cdata['status'] = $this->input->post('status');

            for ($i = 0; $i < count($array_data); $i++) {

                if(!empty($array_data[$i]))
                    $this->Common_function_model->update($this->table_name,$cdata, array('id' => $array_data[$i]));
            }
            $searchsort_session = $this->session->userdata('renewal_sortsearchpage_data');
            echo $pagingid = !empty($searchsort_session['uri_segment']) ? $searchsort_session['uri_segment'] : 0;
        }
    }

     public function get_cities_post(){
      $state_id = $this->input->post("state_id");
      $field = array("id","city_name");
      $where_str = "state_id = ".$state_id;
      $sq_data_all = array(
       "table" => 'city_management',
       "fields" => $field,
       "wherestring" =>$where_str
      );
      $cities = $this->common_function_model->getmultiple_tables($sq_data_all);

      $html = '<option value="">Select City</option>';
      if(!empty($cities)){
        foreach($cities as $val){
            $html .= "<option value='".$val['id']."'>".ucwords($val['city_name'])."</option>";
        }
      }
      echo $html;
    }

    public function get_area_post(){
      $city_id = $this->input->post("city_id");
      $field = array("id","area_name");
      $where_str = "city_id = ".$city_id;
      $sq_data_all = array(
       "table" => 'area_management',
       "fields" => $field,
       "wherestring" =>$where_str,
       "group_by"=>'id'
      );
      $cities = $this->common_function_model->getmultiple_tables($sq_data_all);

      $html = '<option value="">Select Area</option>';
      if(!empty($cities)){
        foreach($cities as $val){
            $html .= "<option value='".$val['id']."'>".ucwords($val['area_name'])."</option>";
        }
      }
      echo $html;
    }

	 public function get_forum_get(){
      $chapter_id = $this->input->get('chapter_id');

      $condition = "chapter_id = ".$chapter_id;
      $city = $this->common_function_model->getmultiple_tables_records("forum_management",array("id","name"),"","","",$condition);

      $html = '<option value="">Select Circle</option>';
      if(!empty($city)){
        foreach($city as $val){
          $html .= "<option value='".$val['id']."'>".ucwords($val['name'])."</option>";
        }
      }
      echo $html;
    }
    public function user_income_post(){
      $user_id = $this->input->post('user_id');
      $month = $this->input->post('month');
      $year = $this->input->post('year');

      $condition = "user_id = ".$user_id[0];
      $user_income = $this->common_function_model->getmultiple_tables_records("user_income",array("user_income_id","total_income","paid_amount","outstanding_amount"),"","","",$condition);
      if(!empty($month) || !empty($year))
      {
      $condition = "created_by = ".$user_id[0]." and month(created_date) = '".$month."' and year(created_date) = '".$year."'";
      $user_income = $this->common_function_model->getmultiple_tables_records("user_income_history",array("sum(user_income) as month_income"),"","","",$condition,'','','','','','');
      
      $condition = "user_id = ".$user_id[0]." and month = '".$month."' and year = '".$year."'";
      $user_paid_income = $this->common_function_model->getmultiple_tables_records("user_income_redemption",array("paid_amount"),"","","",$condition,'','','','','','');
      
      }
      $income = array(
        'total_income'=>!empty($user_income[0]['total_income'])?$user_income[0]['total_income']:0,
        'paid_amount'=>!empty($user_income[0]['paid_amount'])?$user_income[0]['paid_amount']:0,
        'outstanding_amount'=>!empty($user_income[0]['outstanding_amount'])?$user_income[0]['outstanding_amount']:0,
        'month_income'=>!empty($user_income[0]['month_income'])?$user_income[0]['month_income']:0,
        'month_paid_amount'=>!empty($user_paid_income[0]['paid_amount'])?$user_paid_income[0]['paid_amount']:0,
        
    );
    echo json_encode($income);
    }
    
}

?>

