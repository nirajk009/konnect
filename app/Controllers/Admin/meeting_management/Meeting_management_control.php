<?php
namespace App\Controllers\Admin\meeting_management;
use App\Controllers\AdminBaseController;

/*
  @Description: Meeting Management
  @Author: Samkit Kanadia
  @Input:
  @Output:
  @Date: 4-7-2018
 */

class Meeting_management_control extends AdminBaseController {

    function __construct() {
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        $this->message_session = $this->session->flashdata('message_session');
        check_admin_login();
        $this->viewname   = $this->router->uri->segments[2];
        $this->user_type  = 'admin';
        $this->table_name = 'meetings';
        $this->page_title = $this->lang->line('meeting_long');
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
            $this->session->unset_userdata('meeting_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $config = config_pagination();
        $searchsort_session = $this->session->userdata('meeting_sortsearchpage_data');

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

		    // Get fields from tables
        $fields = array(
          'mm.id',
          'mm.title',
          'mm.description',
    		  'mm.start_datetime',
    		  'mm.end_datetime',
    		  'mm.address',
    		  'mm.zipcode',
          'mm.latitude',
          'mm.longitude',
    		  'mm.status',
    		  'mtp.name as meeting_type',
			  "TRIM(CONCAT_WS(' ', creator.first_name, creator.last_name)) as creator_name",
    		  "ucft.role_type",
    		  /*"cfm_f.name as forum_name",
    		  "cfm_c.name as chapter_name",*/
          'group_concat(distinct cfm_c.name) as selected_chapter',
          'group_concat(distinct cfm_f.name) as selected_forum',
    		 /* "case  when ucft.role_type in (3,4) then cfm_f.name else cfm_c.name end as chapter_name",
    		  "case when ucft.role_type not in (3,4) then cfm_f.name else '' end as forum_name"*/
        );

		    // Join table with meeting type
        $join_tables = array(
    			"meeting_type as mtp" => "mtp.id= mm.meeting_type",
    			"meeting_invite_users as miu" => "miu.meeting_id= mm.id",
    			"user_chapter_forum_transaction as ucft"	=>	"ucft.user_id = miu.user_id",
          "chapter_forum_meeting_transaction as cfmt"    =>  "cfmt.meeting_id = mm.id",
    			"forum_management as cfm_f" => "cfm_f.id= cfmt.forum_id",
    			"chapter_management as cfm_c" => "cfm_c.id= cfmt.chapter_id",
				"login_master as creator" => "creator.id = mm.created_by",
          
        );

        $where = 'mm.status = 1';

        if(!empty($user_role) && ($user_role[0]['role_type'] != 2 && $user_role[0]['role_type'] !=1) ){
           $where .= ' and miu.user_id = '.$this->admin_session['id']; 
        }

        if (!empty($searchtext)) {
            $searchkeyword = mysqli_real_escape_string($this->db->conn_id, (trim(stripslashes($searchtext))));
            $where .= ' and ((mtp.name LIKE "%' . $searchkeyword . '%") OR
			         (mm.title LIKE "%' . $searchkeyword . '%") OR
               (mm.description LIKE "%' . $searchkeyword . '%") OR
			         (cfm_f.name LIKE "%' . $searchkeyword . '%") OR
			         (cfm_c.name LIKE "%' . $searchkeyword . '%") OR
          		 (mm.start_datetime LIKE "%' . $searchkeyword . '%") OR
                 (mm.end_datetime LIKE "%' . $searchkeyword . '%") OR
                 (CONCAT_WS(" ", creator.first_name, creator.last_name) LIKE "%' . $searchkeyword . '%"))' ;
        }
        //echo $where; // exit;      
        $q_data_all = array(
            "table" => $this->table_name.' as mm',
            "fields" => $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "num" => $config['per_page'],
            "offset" => $uri_segment,
            "orderby" => $sortfield,
            "sort" => $sortby,
            "wherestring" => $where,
			      "group_by"  =>  "mm.id"
        );

        $data['datalist'] = $this->Common_function_model->getmultiple_tables($q_data_all);
       /* $data['datalist'] = $this->Common_function_model->getmultiple_tables_records($this->table_name.' as mm',$fields,$join_tables,"left",'','','', $config['per_page'], $uri_segment, $sortfield, $sortby,'mm.id',$where);*/
		    /*echo $this->db->last_query();
        prd($data['datalist']);*/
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
        $data["title"] = "Meeting Management";
        $data["add_link"] = $this->config->item("admin_base_url")."meeting_management/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        $meeting_sortsearchpage_data = array(
            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']);
        $this->session->set_userdata('meeting_sortsearchpage_data', $meeting_sortsearchpage_data);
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
      @Author: Samkit Kanadia
      @Input: -
      @Output: - Load Form for add User details
      @Date: 4-7-2018
     */

    public function add_record_get() {
        if($this->meetings['add_module'] == 1){
            $data["title"] = "Add Meeting";
    	     $data["viewname"] = $this->viewname;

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

    	   $q_data_all = array(
              "table" => "state_master",
                );
           $data['state_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);
           $data['userlist'] = array();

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
        if($this->meetings['add_module'] == 1){
		$this->load->helper(array('form', 'url'));

                $this->load->library('form_validation');

        if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') == 'submitForm')
		{
            $this->form_validation->set_rules('title', 'Title', 'trim|required');
			$this->form_validation->set_rules('meeting_type', 'Meeting Type', 'required');
            $this->form_validation->set_rules('description', 'Description', 'trim');
            $meet_url = trim((string) $this->input->post('meet_url'));
            $location_required = $meet_url === '' ? '|required' : '';
			$this->form_validation->set_rules('address', 'Address', 'trim'.$location_required);
			$this->form_validation->set_rules('state_id', 'State', 'trim|integer'.$location_required);
			$this->form_validation->set_rules('city_id', 'City', 'trim|integer'.$location_required);
			$this->form_validation->set_rules('area_id', 'Area', 'trim|integer'.$location_required);
			$this->form_validation->set_rules('start_date', 'Start Date', 'trim|required');
			$this->form_validation->set_rules('start_time', 'Start Time', 'trim|required');
			$this->form_validation->set_rules('end_date', 'End Date', 'trim|required');
			$this->form_validation->set_rules('end_time', 'End Time', 'trim|required');
			$this->form_validation->set_rules('zipcode', 'Zip Code', 'trim|numeric|exact_length[6]');

			//$this->form_validation->set_message('check_title', 'Title already exists');

            if($this->form_validation->run() == FALSE)
			{
				return $this->meeting_form_error(strip_tags(validation_errors()));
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
				if (!$this->valid_meet_url($meet_url)) {
					return $this->meeting_form_error('Enter a valid https://meet.google.com/ link.');
				}
				// Insert value in meetings table
				$start_datetime = $this->meeting_datetime($this->input->post('start_date'), $this->input->post('start_time'));
				$end_datetime = $this->meeting_datetime($this->input->post('end_date'), $this->input->post('end_time'));
				if (!$start_datetime || !$end_datetime || strtotime($end_datetime) < strtotime($start_datetime)) {
					return $this->meeting_form_error('Please enter a valid date range. End date and time cannot be before the start.');
				}
		        $meeting_type = $this->input->post('meeting_type');
		        $address = $this->input->post("address");
		        $starttime = $start_datetime;
                $data = array
                    (
                        "meeting_type" => $this->input->post('meeting_type'),
						"title" => $this->input->post('title'),
                        "description" => $this->input->post('description'),
						//"date" => date('Y-m-d',strtotime($this->input->post('date'))),
						"start_datetime" => $start_datetime,
						"end_datetime" => $end_datetime,
                        "address" => $this->input->post('address'),
                        "meet_url" => $meet_url ?: null,
                        "state_id" => $this->input->post('state_id') ?: null,
                        "city_id" => $this->input->post('city_id') ?: null,
                        "area_id" => $this->input->post('area_id') ?: null,
            		    "zipcode" => $this->input->post('zipcode'),
                        "latitude" => $this->input->post('latitude'),
                        "longitude" => $this->input->post('longitude'),
                        "created_date" => date('Y-m-d H:i:s'),
                        "created_by" => $this->admin_session['id'],
                        "status" => 1,
                    );

                $meeting_id = $this->Common_function_model->insert($this->table_name, $data);

				// Insert value in meeting_invite_users table

                //$meeting_id = $this->input->post('id');
                $chapter_id = $this->input->post('chapter');
				$forum_id = $this->input->post('forum');
                //pr($chapter_id);
                //pr($forum_id);
				/*$meeting_chapter_forum = array(
					"meeting_id"	=>	$meeting_id,
					"chapter_id"	=>	$chapter_id,
					"forum_id"		=>	$forum_id,
					"created_date"	=>	date("Y-m-d H:i:s"),
					"created_by"	=>	$this->admin_session['id'],
					"status"		=>	1
				);

				$this->Common_function_model->insert("chapter_forum_meeting_transaction",$meeting_chapter_forum);*/

                $meeting_forum = array();
                  if(!empty($forum_id)){
                    foreach($forum_id as $key => $fr_id){

                      $condition = "id = ".$fr_id;
                      $get_chapter = $this->Common_function_model->getmultiple_tables_records("forum_management",array("chapter_id"),"","","",$condition);

                      $meeting_forum[] = array(
                        "meeting_id"  =>  $meeting_id,
                        "chapter_id"  =>  !empty($get_chapter) ? $get_chapter[0]["chapter_id"] : 0,
                        "forum_id"    =>  $fr_id,
                        "created_by"  =>  $this->admin_session['id'],
                        "created_date"  =>  date("Y-m-d H:i:s"),
                        "status"    =>  1
                      );
                    }
                  }

                  if(!empty($chapter_id)){
                    foreach($chapter_id as $ch_id){
                      $meeting_forum[] = array(
                        "meeting_id"  =>  $meeting_id,
                        "chapter_id"  =>  $ch_id,
                        "forum_id"    =>  0,
                        "created_by"  =>  $this->admin_session['id'],
                        "created_date"  =>  date("Y-m-d H:i:s"),
                        "status"    =>  1
                      );

                    }
                  }

                  if(!empty($meeting_forum)){
                      $this->Common_function_model->insert_batch("chapter_forum_meeting_transaction",$meeting_forum);
                  }
               /* if(!empty($forum_id) && !empty($chapter_id)){
                   // $condition = "id = ".$forum_id." and parent_id = ".$chapter_id;
					$field = array("id","user_id");
					  $where_str = "chapter_id =".$chapter_id."";
                      $where_str .= " and forum_id = ".$forum_id."";

                }
                else if(!empty($chapter_id)){
                        $field = array("id","user_id");
                          $where_str = " chapter_id = ".$chapter_id."";
                    }
                else if(!empty($forum_id)){
                    $field = array("id","user_id");
					  $where_str = " forum_id = ".$forum_id."";
                }*/

				//pr($_POST); exit;
                $condition = "ucfm.status = 1";
                  if(!empty($chapter_id[0])){
                    $condition .= " and (ucfm.chapter_id in (".implode(',',$chapter_id).")";
                  }
                  if(!empty($forum_id[0])){ 
                    $condition .= " OR ucfm.forum_id in (".implode(',',$forum_id)."))";
                  }
                  else{
                    $condition .= ")";
                  }
                  $join_table = array(
                    "login_master as lm"  =>  "ucfm.user_id = lm.id"
                  );
                  $condition .= " and lm.is_deleted = 0 and ucfm.role_type != 2";
                  $meeting_user = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction as ucfm",array("ucfm.user_id"),$join_table,"left","",$condition);

                  $user_id_array = array();
                  if(!empty($meeting_user)){
                    foreach($meeting_user as $val){

                      $condition = "ucfm.user_id = ".$val["user_id"];
                      $join_tables = array(
                        "forum_management as cfm" =>  "cfm.id = ucfm.forum_id",
                      );
                      $check = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction as ucfm",array("cfm.id as forum_id","cfm.chapter_id"),$join_tables,"left","",$condition);

                      if(!empty($check)){
                        $user_id_array[] = $val["user_id"];
                        $chater_user[] = array(
                          "meeting_id"  =>  $meeting_id,
                          "user_id"     =>  $val["user_id"],
                          "created_by"  =>  $this->admin_session['id'],
                          "created_date"  =>  date("Y-m-d H:i:s"),
                        );
                      }
                    }
                  }
                 // pr($chapter_user);
                  if(!empty($chater_user))
                  {
                    $this->Common_function_model->insert_batch("meeting_invite_users",$chater_user);
                  }
				/*$sq_data_all = array(
				   "table" => 'user_chapter_forum_transaction',
				   "fields" => $field,
				   "wherestring" =>$where_str
				);
				$user_list = $this->common_function_model->getmultiple_tables($sq_data_all);
               
                $invite_user_batch_data = array();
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
                if(!empty( $invite_user_batch_data))
                {
                     //pr($invite_user_batch_data); exit;
                $this->db->insert_batch('meeting_invite_users', $invite_user_batch_data);
                }*/
               
                if (!empty($meeting_id)) {
                  //send notification
                  if($meeting_type == 1){
                    $type = "Chapter meeting";
                  }
                  else if($meeting_type == 2){
                    $type = "Inter chapter meeting";
                  }
                  else if($meeting_type == 3){
                    $type = "Circle meeting";
                  }
                  else if($meeting_type == 4){
                    $type = "Inter circle meeting";
                  }
                   if(!empty($user_id_array)){
	                  $unique_user_id = array();
	                  $unique_user_id = array_unique($user_id_array);
	                  $msg = "Konnect - ".$type." has been shedule on ".date('d-m-Y h:i a',strtotime($starttime))." at ".($address ?: $meet_url);
	                  $this->Common_function_model->send_push_notification($unique_user_id,$msg,$meeting_id,0,1);
                  }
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
      @Description: Function for checking user already exist or not
      @Author: Samkit Kanadia
      @Input: - Email and id
      @Date: 4-7-2018
     */

	private function meeting_datetime($date, $time)
	{
		$date_time = \DateTime::createFromFormat('!d-m-Y H:i', trim((string) $date).' '.trim((string) $time));
		$errors = \DateTime::getLastErrors();

		if (!$date_time || ($errors && ($errors['warning_count'] || $errors['error_count']))) {
			return null;
		}

		return $date_time->format('Y-m-d H:i:s');
	}

	private function valid_meet_url($url)
	{
		if ($url === '') return true;
		if (strlen($url) > 500) return false;
		$parts = parse_url($url);
		return is_array($parts) && ($parts['scheme'] ?? '') === 'https'
			&& strtolower($parts['host'] ?? '') === 'meet.google.com'
			&& !empty($parts['path']) && empty($parts['user']) && empty($parts['pass']);
	}

	private function meeting_form_error($message, $meeting_id = 0)
	{
		$this->session->set_flashdata('response', array(
			'status' => $this->lang->line('message_type_failed'),
			'message' => $message
		));

		$url = $this->config->item('admin_base_url').'meeting_management/add_record';
		if ($meeting_id) {
			$url = $this->config->item('admin_base_url').'meeting_management/edit_record/'.$meeting_id;
		}

		return redirect()->to($url);
	}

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
      @Author: Samkit Kanadia
      @Input: - Id of User member whose details want to change
      @Output: - Details of user which id is selected for update
      @Date: 25-11-2016
     */

    public function edit_record_get() {
        if($this->meetings['edit_module'] == 1){
        $id = $this->uri->segment(4);
        /*$data['smenu_title'] = $this->lang->line('user_left_menu15');
        $data['submodule'] = $this->lang->line('user_left_ssclient');*/

        $match = array('mm.id' => $id);
		    $join_tables = array(
          "meeting_invite_users as miu"  =>  "miu.meeting_id = mm.id",
          "chapter_forum_meeting_transaction as cfmt" =>  "cfmt.meeting_id = mm.id",
          "forum_management as cfm_f" => "cfm_f.id = cfmt.forum_id",
          "chapter_management as cfm_c" => "cfm_c.id = cfmt.chapter_id",
          "login_master as creator" => "creator.id = mm.created_by",
        );

        $fields = array(
          'mm.id',
          'mm.title',
          'mm.description',
    		  'mm.start_datetime',
    		  'mm.end_datetime',
    		  'mm.address',
		  'mm.meet_url',
    		  'mm.state_id',
          'mm.city_id',
          'mm.area_id',
		      'mm.zipcode',
          'mm.latitude',
          'mm.longitude',
    		  'mm.meeting_type',
			  'mm.member_group_scheduled',
			  "TRIM(CONCAT_WS(' ', creator.first_name, creator.last_name)) as creator_name",
    		  'cfm_f.id as forum_id',
    		  'cfm_c.id as chapter_id',
          'group_concat(distinct cfmt.chapter_id) as selected_chapter',
          'group_concat(distinct cfmt.forum_id) as selected_forum',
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
        //pr($result);exit;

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
       /*  $data['forum_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);
  		   $forum_id = array_column($data["forum_list"],"id");
         $selected_forum = $result[0]['forum_id'];*/

          $data['forum_list'] = array();
          if (!empty($result[0]['selected_chapter'])) {
            $condition = "chapter_id in(".$result[0]['selected_chapter'].")";
            $data['forum_list'] = $this->common_function_model->getmultiple_tables_records("forum_management",array("id","name"),"","","",$condition);
          }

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
          $data['userlist'] = $this->common_function_model->getmultiple_tables_records("meeting_invite_users as miu",array("miu.id","miu.user_id","miu.is_accepted","lm.first_name","lm.last_name","lm.email","lm.mobile_primary"), $join_tables,"left","",$condition);

          $data['editRecord'] = $result;
          $data['title'] = "Edit Meeting";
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
        if($this->meetings['edit_module'] == 1){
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

            $fixed_audience = !empty($result[0]['member_group_scheduled']);
            $this->form_validation->set_rules('title', 'Title', 'trim|required');
            $this->form_validation->set_rules('description', 'Description', 'trim');
            if (!$fixed_audience) $this->form_validation->set_rules('meeting_type', 'Meeting Type', 'required');
            $meet_url = trim((string) $this->input->post('meet_url'));
            $location_required = !$fixed_audience && $meet_url === '' ? '|required' : '';
            $this->form_validation->set_rules('address', 'Address', 'trim'.$location_required);
			$this->form_validation->set_rules('state_id', 'State', 'trim|integer'.$location_required);
			$this->form_validation->set_rules('city_id', 'City', 'trim|integer'.$location_required);
			$this->form_validation->set_rules('area_id', 'Area', 'trim|integer'.$location_required);
			$this->form_validation->set_rules('start_date', 'Start Date', 'trim|required');
			$this->form_validation->set_rules('start_time', 'Start Time', 'trim|required');
			$this->form_validation->set_rules('end_date', 'End Date', 'trim|required');
			$this->form_validation->set_rules('end_time', 'End Time', 'trim|required');
			$this->form_validation->set_rules('zipcode', 'Zip Code', 'trim|numeric|exact_length[6]');
			//$this->form_validation->set_message('check_title', 'Title already exists');

            if ($this->form_validation->run() == FALSE)
			{
				return $this->meeting_form_error(strip_tags(validation_errors()), $cdata['id']);
				$data['editRecord'] = $result;
                $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
				$data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
				$this->load->view($this->user_type . '/include/template', $data);
			}
			else
			{
		if (!$this->valid_meet_url($meet_url)) {
			return $this->meeting_form_error('Enter a valid https://meet.google.com/ link.', $cdata['id']);
		}
		$start_datetime = $this->meeting_datetime($this->input->post('start_date'), $this->input->post('start_time'));
		$end_datetime = $this->meeting_datetime($this->input->post('end_date'), $this->input->post('end_time'));
		if (!$start_datetime || !$end_datetime || strtotime($end_datetime) < strtotime($start_datetime)) {
			return $this->meeting_form_error('Please enter a valid date range. End date and time cannot be before the start.', $cdata['id']);
		}
		$meeting_type = $fixed_audience ? $result[0]['meeting_type'] : $this->input->post('meeting_type');
        $address = $this->input->post("address");
        $starttime = $start_datetime;
				$cdata['meeting_type'] = $meeting_type;
				$cdata['title'] = $this->input->post('title');
				$cdata['description'] = $this->input->post('description');
				//$cdata['date'] = date('Y-m-d',strtotime($this->input->post('date')));
				$cdata['start_datetime'] = $start_datetime;
				$cdata['meeting_date'] = substr($start_datetime, 0, 10);
				$cdata['end_datetime'] = $end_datetime;
				$cdata['address'] = $this->input->post('address');
				$cdata['meet_url'] = $meet_url ?: null;
				$cdata['state_id'] = $this->input->post('state_id') ?: null;
				$cdata['city_id'] = $this->input->post('city_id') ?: null;
				$cdata['area_id'] = $this->input->post('area_id') ?: null;
				$cdata['zipcode'] = $this->input->post('zipcode');
				$cdata['latitude'] = $this->input->post('latitude');
				$cdata['longitude'] = $this->input->post('longitude');
				$cdata['modified_date'] = date('Y-m-d H:i:s');
				$cdata['modified_by'] = $this->admin_session['id'];

				$updated = $this->Common_function_model->update($this->table_name, $cdata, array('id' => $cdata['id']));
        if ($fixed_audience) {
            if (!$updated) return $this->meeting_form_error('Meeting could not be updated.', $cdata['id']);
            $this->session->set_flashdata('response', array(
                'status' => $this->lang->line('message_type_success'),
                'message' => $this->lang->line('common_edit_success_msg')
            ));
            return redirect()->to($this->config->item('admin_base_url').'meeting_management');
        }
        $meeting_id = $cdata['id'];
        $condition = "meeting_id = ".$meeting_id;
        $this->Common_function_model->delete("chapter_forum_meeting_transaction",$condition);
        //echo $this->db->last_query();
        $condition = "meeting_id = ".$meeting_id;
        $this->Common_function_model->delete("meeting_invite_users",$condition);
       // echo $this->db->last_query();
        //insert again
                $chapter_id = $this->input->post('chapter');
                $forum_id = $this->input->post('forum');
                $meeting_id = $this->input->post('id');
                if(!empty($forum_id)){
                    foreach($forum_id as $key => $fr_id){

                      $condition = "id = ".$fr_id;
                      $get_chapter = $this->Common_function_model->getmultiple_tables_records("forum_management",array("chapter_id"),"","","",$condition);

                      $meeting_forum[] = array(
                        "meeting_id"  =>  $meeting_id,
                        "chapter_id"  =>  !empty($get_chapter) ? $get_chapter[0]["chapter_id"] : 0,
                        "forum_id"    =>  $fr_id,
                        "created_by"  =>  $this->admin_session['id'],
                        "created_date"  =>  date("Y-m-d H:i:s"),
                        "status"    =>  1
                      );
                    }
                  }

                  if(!empty($chapter_id)){
                    foreach($chapter_id as $ch_id){
                      $meeting_forum[] = array(
                        "meeting_id"  =>  $meeting_id,
                        "chapter_id"  =>  $ch_id,
                        "forum_id"    =>  0,
                        "created_by"  =>  $this->admin_session['id'],
                        "created_date"  =>  date("Y-m-d H:i:s"),
                        "status"    =>  1
                      );

                    }
                  }
                  if(!empty($meeting_forum)){
                      $this->Common_function_model->insert_batch("chapter_forum_meeting_transaction",$meeting_forum);
                  }
               /* if(!empty($forum_id) && !empty($chapter_id)){
                   // $condition = "id = ".$forum_id." and parent_id = ".$chapter_id;
          $field = array("id","user_id");
            $where_str = "chapter_id =".$chapter_id."";
                      $where_str .= " and forum_id = ".$forum_id."";

                }
                else if(!empty($chapter_id)){
                        $field = array("id","user_id");
                          $where_str = " chapter_id = ".$chapter_id."";
                    }
                else if(!empty($forum_id)){
                    $field = array("id","user_id");
            $where_str = " forum_id = ".$forum_id."";
                }*/

        //pr($_POST); exit;

                $condition = "ucfm.status = 1";
                  if(!empty($chapter_id)){
                    $condition .= " and (ucfm.chapter_id in (".implode(',',$chapter_id).")";
                  }
                  if(!empty($forum_id[0])){ 
                    $condition .= " OR ucfm.forum_id in (".implode(',',$forum_id)."))";
                  }
                  else{
                    $condition .= ")";
                  }
                  $join_table = array(
                    "login_master as lm"  =>  "ucfm.user_id = lm.id"
                  );
                  $condition .= " and lm.is_deleted = 0 and ucfm.role_type != 2";
                  $meeting_user = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction as ucfm",array("ucfm.user_id"),$join_table,"left","",$condition);
                 
                  $user_id_array = array();
                  if(!empty($meeting_user)){
                    foreach($meeting_user as $val){

                      $condition = "ucfm.user_id = ".$val["user_id"];
                      $join_tables = array(
                        "forum_management as cfm" =>  "cfm.id = ucfm.forum_id",
                      );
                      $check = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction as ucfm",array("cfm.id as forum_id","cfm.chapter_id"),$join_tables,"left","",$condition);
                      if(!empty($check)){
                        $user_id_array[] = $val["user_id"];
                        $chater_user[] = array(
                          "meeting_id"  =>  $meeting_id,
                          "user_id"     =>  $val["user_id"],
                          "created_by"  =>  $this->admin_session['id'],
                          "created_date"  =>  date("Y-m-d H:i:s"),
                        ); 
                      }
                    }
                  }
                  if(!empty($chater_user))
                  {
                    $this->Common_function_model->insert_batch("meeting_invite_users",$chater_user);
                  }
                /*$condition = "meeting_id =".$meeting_id;
                $chapter_forum_data =  $this->common_function_model->getmultiple_tables_records("chapter_forum_meeting_transaction",array("id","meeting_id","chapter_id","forum_id"),"","","",$condition);

                //pr($chapter_forum_data); 
                $old_chapter_id = $chapter_forum_data[0]['chapter_id'];
                $old_forum_id = $chapter_forum_data[0]['forum_id'];

                if($chapter_id != $old_chapter_id && $forum_id != $old_forum_id){

                    $this->Common_function_model->delete("meeting_invite_users",array('meeting_id' => $meeting_id));

                    if(!empty($forum_id) && !empty($chapter_id)){
                       // $condition = "id = ".$forum_id." and parent_id = ".$chapter_id;
                        $field = array("id","user_id");
                          $where_str = "chapter_id =".$chapter_id."";
                          $where_str .= " and forum_id = ".$forum_id."";

                    }
                    else if(!empty($chapter_id)){
                        $field = array("id","user_id");
                          $where_str = " chapter_id = ".$chapter_id."";
                    }
                    else if(!empty($forum_id)){
                        $field = array("id","user_id");
                          $where_str = " forum_id = ".$forum_id."";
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

                $this->Common_function_model->update("chapter_forum_meeting_transaction",$meeting_chapter_forum, array('meeting_id' =>  $meeting_id));  */                              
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
           //send push notification
            if (!empty($meeting_id)) {
                  //send notification
                  if($meeting_type == 1){
                    $type = "Chapter meeting";
                  }
                  else if($meeting_type == 2){
                    $type = "Inter chapter meeting";
                  }
                  else if($meeting_type == 3){
                    $type = "Circle meeting";
                  }
                  else if($meeting_type == 4){
                    $type = "Inter circle meeting";
                  }
                  $unique_user_id = array();
                  $unique_user_id = array_unique($user_id_array);
	                  $msg = "Konnect - ".$type." has been shedule on ".date('d-m-Y h:i a',strtotime($starttime))." at ".($address ?: $meet_url);
                  $this->Common_function_model->send_push_notification($unique_user_id,$msg,$meeting_id,0,1);
                }
				$response = array(
					"status" => $this->lang->line('message_type_success'),
					"message" => $this->lang->line('common_edit_success_msg')
				);
				$searchsort_session = $this->session->userdata('meeting_sortsearchpage_data');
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
      @Author: Samkit Kanadia
      @Date: 4-7-2018
     */

    function status_update_post() {
        if($this->meetings['change_status'] == 1){
            $id = $this->uri->segment(4);

            $cdata['id'] = $id;
            $cdata['status'] = $this->input->post('status');
            $this->Common_function_model->update($this->table_name,$cdata,array('id'=>$cdata['id']));

            $searchsort_session = $this->session->userdata('meeting_sortsearchpage_data');
            if(!empty($searchsort_session['uri_segment']))
                $pagingid = $searchsort_session['uri_segment'];
            else
                $pagingid = 0;
            echo json_encode((string)$pagingid);
        }
    }

     /*
      @Description: Function for Bulk action to delete user
      @Author: Samkit Kanadia
      @Date: 4-7-2018
     */
    public function ajax_delete_all_post() {
        if($this->meetings['delete_module'] == 1){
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
            $searchsort_session = $this->session->userdata('meeting_sortsearchpage_data');
            if(!empty($searchsort_session['uri_segment']))
                 $pagingid = $searchsort_session['uri_segment'];
            else
                 $pagingid = 0;

            echo $pagingid;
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
        if($this->meetings['status_change'] == 1){
            $array_data = $this->input->post('myarray');
            $cdata['status'] = $this->input->post('status');

            for ($i = 0; $i < count($array_data); $i++) {

                if(!empty($array_data[$i]))
                    $this->Common_function_model->update($this->table_name,$cdata, array('id' => $array_data[$i]));
            }
            $searchsort_session = $this->session->userdata('meeting_sortsearchpage_data');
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

      $chp = implode(',',$chapter_id);
      $condition = "chapter_id in(".$chp.")";
      $city = $this->common_function_model->getmultiple_tables_records("forum_management",array("id","name"),"","","",$condition);

      $html = '<option value="">Select Circle</option>';
      if(!empty($city)){
        foreach($city as $val){
          $html .= "<option value='".$val['id']."'>".ucwords($val['name'])."</option>";
        }
      }
      echo $html;
    }

}

?>

