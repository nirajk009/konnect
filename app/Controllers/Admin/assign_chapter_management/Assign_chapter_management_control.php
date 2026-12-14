<?php
namespace App\Controllers\Admin\assign_chapter_management;
use App\Controllers\AdminBaseController;

/*
  @Description: User controller
  @Author: Samkit Kanadia
  @Input:
  @Output:
  @Date: 4-7-2018
 */

class Assign_chapter_management_control extends AdminBaseController {

    function __construct() {
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        $this->message_session = $this->session->flashdata('message_session');
        check_admin_login();
        $this->viewname   = $this->router->uri->segments[2];
        $this->user_type  = 'admin';
        $this->table_name = 'assign_chapter_management';
        $this->page_title = $this->lang->line('forum_long');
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
            $this->session->unset_userdata('assignchapter_sortsearchpage_data');
        }
        $data['sortfield'] = 'id';
        $data['sortby'] = 'desc';
        $config = config_pagination();
        $searchsort_session = $this->session->userdata('assignchapter_sortsearchpage_data');

        if (!empty($sortfield) && !empty($sortby)) {
            $data['sortfield'] = $sortfield;
            $data['sortby'] = $sortby;
        } else {
            if (!empty($searchsort_session['sortfield'])) {
                if (!empty($searchsort_session['sortby'])) 
                {
                    $data['sortfield'] = $searchsort_session['sortfield'];
                    $data['sortby'] = $searchsort_session['sortby'];
                    $sortfield = $searchsort_session['sortfield'];
                    $sortby = $searchsort_session['sortby'];
                }
            } else {
                $sortfield = 'am.id';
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
          'am.id',
          'am.user_id',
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
        $where = "";
        if (!empty($searchtext)) {
            $searchkeyword = mysqli_real_escape_string($this->db->conn_id, (trim(stripslashes($searchtext))));
            $where = '((cm.name LIKE "%' . $searchkeyword . '%") OR
            (fm.name LIKE "%' . $searchkeyword . '%") OR 
            (concat_ws(" ",lm.first_name,lm.last_name) LIKE "%' . $searchkeyword . '%"))';
        }

        $q_data_all = array(
            "table" => $this->table_name.' as am',
            "fields" => $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "num" => $config['per_page'],
            "offset" => $uri_segment,
            "orderby" => $sortfield,
            "sort" => $sortby,
            "wherestring" => $where,
        );
        $data['datalist'] = $this->Common_function_model->getmultiple_tables($q_data_all);
        // lq();
         //prd($data['datalist']); exit;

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
        $data["title"] = "Assign Chapter Management";
        $data["add_link"] = $this->config->item("admin_base_url")."assign_chapter_management/add_record";
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        $assignchapter_sortsearchpage_data = array(
            'sortfield' => $data['sortfield'],
            'sortby' => $data['sortby'],
            'searchtext' => $data['searchtext'],
            'perpage' => trim($data['perpage']),
            'uri_segment' => $uri_segment,
            'total_rows' => $config['total_rows']);
        $this->session->set_userdata('assignchapter_sortsearchpage_data', $assignchapter_sortsearchpage_data);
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
      if($this->forums['add_module'] == 1){
         $data["title"] = "Assign Chapter";
  	     $data["viewname"] = $this->viewname;
         $sortfield = 'id';
         $sortby = 'desc';
         $q_data_all = array(
           "table" => "chapter_management as cm",
           "fields" => array('cm.id', 'cm.name'),
           "join_tables" => array('forum_management as fm' => 'fm.chapter_id = cm.id'),
           "join_type" => 'inner',
           "wherestring" => 'cm.status = 1 and fm.status = 1 and fm.is_deleted = 0',
           "group_by" => 'cm.id',
           "sort" => $sortby,
           "orderby" => 'cm.id',
         );
        $data['chapter_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);
          $where = 'partnership_level = 6 and role_type not in (1,2) and status = 1 and is_deleted = 0 and chapter_mentor_level is NULL and id not in (select user_id from assign_chapter_management where user_id is not null)';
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
      @Author: Samkit Kanadia
      @Input: - Details of new User which is inserted into DB
      @Output: - List of User with new inserted records
      @Date: 4-7-2018
     */

    public function insert_data_post() {
      if($this->forums['add_module'] == 1){
          $this->load->library('form_validation');
          $user_id = $this->input->post("user_id");
          $chapter_id = $this->input->post("chapter");
          $forum_id = $this->input->post("forum");
         
         //checkuser
          $match = array('am.user_id' => $user_id);

         $fields = array(
            'am.id',
            'am.user_id',
            'am.chapter_id',
            'am.forum_id');

          $sq_data_all = array(
              "table" => $this->table_name.' as am',
              "fields"  =>  $fields,
              "condition" => $match
          );

          $result = $this->Common_function_model->getmultiple_tables($sq_data_all);
          if(!empty($result))
          {
            $response = array(
                "status" => $this->lang->line('message_type_failed'),
                "message" => 'Already assign chapter to this user.'
            );
            $this->session->set_flashdata('response', $response);
                    redirect($this->user_type.'/'.$this->viewname);
          }
        if ($this->input->server('REQUEST_METHOD') == 'POST' && $this->input->post('save') === 'submitForm') {

            $this->form_validation->set_rules('chapter', 'Chapter', 'trim|required');
            $this->form_validation->set_rules('forum', 'Circle', 'trim|required');
            $this->form_validation->set_rules('user_id', 'User', 'trim|required');
            if ($this->form_validation->run() == FALSE) {

                $q_data_all = array(
                    "table" => "chapter_management as cm",
                    "fields" => array('cm.id', 'cm.name'),
                    "join_tables" => array('forum_management as fm' => 'fm.chapter_id = cm.id'),
                    "join_type" => 'inner',
                    "wherestring" => 'cm.status = 1 and fm.status = 1 and fm.is_deleted = 0',
                    "group_by" => 'cm.id',
                    "sort" => 'desc',
                    "orderby" => 'cm.id',
                );
                $data['chapter_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);
                $where = 'partnership_level = 6 and role_type not in (1,2) and status = 1 and is_deleted = 0 and chapter_mentor_level is NULL and id not in (select user_id from assign_chapter_management where user_id is not null)';
                $fields = array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as name");
                $q_data_all = array(
                  "table" => "login_master",
                  "fields"  =>  $fields,
                  "wherestring" => $where,
                 
                );
                $data['user_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);
                
                $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
        				$data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
                $this->load->view($this->user_type.'/include/template', $data);
            }
            else
			      {

                //get user partnershiplevel
               $condition = "status = 1 and is_deleted = 0 and chapter_mentor_level is NULL and partnership_level = 6 and role_type not in (1,2) and id = ".(int) $user_id;
           
               $check_user = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,first_name,status,is_deleted,partnership_level"),"","","",$condition,"","","","","");
               if(empty($check_user))
               {
                   $response = array(
                        "status" => $this->lang->line('message_type_failed'),
                        "message" => 'User is not eligible for chapter mentor.'
                    );
                    $this->session->set_flashdata('response', $response);
                    redirect($this->user_type.'/'.$this->viewname);
               }

               $forum_condition = 'fm.id = ' . (int) $forum_id
                   . ' and fm.chapter_id = ' . (int) $chapter_id
                   . ' and fm.status = 1 and fm.is_deleted = 0 and cm.status = 1';
               $valid_forum = $this->Common_function_model->getmultiple_tables_records(
                   'forum_management as fm',
                   array('fm.id'),
                   array('chapter_management as cm' => 'cm.id = fm.chapter_id'),
                   'inner',
                   '',
                   $forum_condition
               );
               if (empty($valid_forum)) {
                   $response = array(
                       'status' => $this->lang->line('message_type_failed'),
                       'message' => 'Please select an active circle from the selected chapter.'
                   );
                   $this->session->set_flashdata('response', $response);
                   redirect($this->user_type.'/'.$this->viewname.'/add_record');
               }

               $dbConnection = $this->Common_function_model->db->db;
               $dbConnection->transBegin();
               $transaction_error_message = $this->lang->line('common_error_msg');

               try {
                $existing_assignment = $dbConnection->query(
                    'SELECT id FROM assign_chapter_management WHERE user_id = ? FOR UPDATE',
                    array((int) $user_id)
                )->getRowArray();
                if (!empty($existing_assignment)) {
                    $transaction_error_message = 'Already assign chapter to this user.';
                    throw new \RuntimeException('Duplicate chapter assignment.');
                }

                if(!empty($user_id))
                {
                    $condition = "parent_user = ".(int) $user_id;
           
                    $team_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,first_name,status,is_deleted,role_type"),"","","",$condition,"","","","","");
                    foreach ($team_list as &$teamData) {
                        $teamData['team'] = implode(',', $this->Common_function_model->get_user_family_tree_ids($teamData['id']));
                    }
                    unset($teamData);
                    //pr($team_list);
                    if(!empty($team_list))
                    {
                      foreach ($team_list as $teamData) {
                        if(!empty($teamData))
                        {
                           $team_array = explode(',', $teamData['team']);
                            foreach ($team_array as $tid) 
                            {
                                $tid = (int) $tid;
                                if ($tid <= 0) {
                                    continue;
                                }
                                $condition = "status = 1 and is_deleted = 0 and id = ".$tid;
               
                                $memberuser = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,first_name,status,is_deleted,role_type"),"","","",$condition,"","","","","");
                                if(!empty($memberuser))
                                {
                                  $user_chapter_forum = array(
                                  "user_id"   =>  $tid,
                                  "chapter_id"  =>  $chapter_id,
                                  
                                  );
                                  if(!empty($memberuser[0]['role_type']) && $memberuser[0]['role_type'] >= '5')
                                  {
                                    $user_chapter_forum["forum_id"]  =  $forum_id;
                                  }
                                  
                                  $user_chapter_forum["modified_by"]  =  $this->admin_session['id'];
                                  $user_chapter_forum["modified_at"]  =  date("Y-m-d H:i:s");
                                  $condition = "user_id = ".$tid;
                                  $this->common_function_model->update("user_chapter_forum_transaction",$user_chapter_forum,$condition);

                                }
                            }
                            $condition = "status = 1 and is_deleted = 0 and id = ".$teamData['id'];
               
                            $memberuser = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,first_name,status,is_deleted,role_type"),"","","",$condition,"","","","","");
                            if(!empty($memberuser))
                            {
                              $user_chapter_forum = array(
                              "user_id"   =>  $teamData['id'],
                              "chapter_id"  =>  $chapter_id,
                              
                              );
                              if(!empty($memberuser[0]['role_type']) && $memberuser[0]['role_type'] >= '5')
                              {
                                $user_chapter_forum["forum_id"]  =  $forum_id;
                              }
                              
                              $user_chapter_forum["modified_by"]  =  $this->admin_session['id'];
                              $user_chapter_forum["modified_at"]  =  date("Y-m-d H:i:s");
                              $condition = "user_id = ".$teamData['id'];
                              $this->common_function_model->update("user_chapter_forum_transaction",$user_chapter_forum,$condition);

                            }
                        }
                      }
                    }

                    //update to chapter mentor to user
                    $user_chapter_forum = array(
                    "user_id"   =>  $user_id,
                    "chapter_id"  =>  $chapter_id,
                    "forum_id"  =>  $forum_id,
                    "role_type" =>  '3',
                    );
                    $user_chapter_forum["modified_by"]  =  $this->admin_session['id'];
                    $user_chapter_forum["modified_at"]  =  date("Y-m-d H:i:s");
                    $condition = "user_id = ".$user_id;
                    $this->common_function_model->update("user_chapter_forum_transaction",$user_chapter_forum,$condition);

                    //update level
                    $updateData = array(
                    "chapter_mentor_level"   =>  '6',
                    "role_type"  =>  '3'                    );
                    $updateData["modified_by"]  =  $this->admin_session['id'];
                    $updateData["modified_at"]  =  date("Y-m-d H:i:s");
                    $condition = "id = ".$user_id;
                    $this->common_function_model->update("login_master",$updateData,$condition);

                }
                $this->Common_function_model->update_assign_chapter_mentor($user_id);
                $data = array(
                    "user_id" => $this->input->post('user_id'),
                    "chapter_id" => $this->input->post('chapter'),
                    "forum_id" => $this->input->post('forum'),
			              "created_by" => $this->admin_session['id'],
        	          "created_at" => date('Y-m-d H:i:s'),
                    "status" => 1,
                );

                $inserted_data = $this->Common_function_model->insert($this->table_name, $data);
                if (empty($inserted_data) || $dbConnection->transStatus() === false) {
                    throw new \RuntimeException('Assign Chapter persistence failed.');
                }

                $dbConnection->transCommit();
               } catch (\Throwable $exception) {
                   $dbConnection->transRollback();
                   log_message('error', 'Assign Chapter creation failed: ' . $exception->getMessage());
                   $response = array(
                       'status' => $this->lang->line('message_type_failed'),
                       'message' => $transaction_error_message
                   );
                   $this->session->set_flashdata('response', $response);
                   redirect($this->user_type.'/'.$this->viewname.'/add_record');
               }

                if (!empty($inserted_data)) {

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
    public function demotion_chapter_head_get()
    {
       $user_id = $this->uri->segment(4);
      if(!empty($user_id))
      {
          
          //get parent user list
          $condition = "id = ".$user_id;
          $parents_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,type_of_user,GetAncestry(id) as parents"),"","","",$condition,"","","","","");
          if(!empty($parents_list) && $parents_list[0]['parents'])
          {
            $parents = $parents_list[0]['parents'];
            $parents_user_list = explode(',', $parents);
            foreach ($parents_user_list as $puser) {
             //echo $puser;
              //get parent user list
              $condition = "uc.user_id = ".$puser;
              $join_tables = array('assign_chapter_management as uc'=>'uc.user_id = lm.id');
              $check_parent_mentor = $this->Common_function_model->getmultiple_tables_records("assign_chapter_management as uc",array("uc.user_id,uc.chapter_id,uc.forum_id"),'',"","",$condition,"","","","","");
             // pr($check_parent_mentor);
              if(!empty($check_parent_mentor))
              {
                  $chapter_id = $check_parent_mentor[0]['chapter_id'];
                  $forum_id = $check_parent_mentor[0]['forum_id'];
                   break;
              }
            }
          }

          $parents = $user_id.','.$parents_list[0]['parents'];
          $condition = "status = 1 and is_deleted = 0 and chapter_mentor_level is NULL and parent_user = ".$user_id;
 
          $team_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,first_name,status,is_deleted,role_type,GetFamilyTree(id) as team"),"","","",$condition,"","","","","");
          
          if(!empty($team_list))
          {
            foreach ($team_list as $teamData) {
              if(!empty($teamData))
              {
                 $team_array = explode(',', $teamData['team']);
                  foreach ($team_array as $tid) 
                  {
                      $tid = (int) $tid;
                      if ($tid <= 0) {
                          continue;
                      }
                      $condition = "status = 1 and is_deleted = 0 and id = ".$tid;
     
                      $memberuser = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,first_name,status,is_deleted,role_type"),"","","",$condition,"","","","","");
                      if(!empty($memberuser))
                      {
                        $user_chapter_forum = array(
                        "user_id"   =>  $tid,
                        "chapter_id"  =>  $chapter_id,
                        
                        );
                        if(!empty($memberuser[0]['role_type']) && $memberuser[0]['role_type'] >= '5')
                        {
                          $user_chapter_forum["forum_id"]  =  $forum_id;
                        }
                        
                        $user_chapter_forum["modified_by"]  =  $this->admin_session['id'];
                        $user_chapter_forum["modified_at"]  =  date("Y-m-d H:i:s");
                        $condition = "id = ".$tid;
                        //pr($user_chapter_forum);
                        $this->common_function_model->update("user_chapter_forum_transaction",$user_chapter_forum,$condition);

                      }
                  }
                  $condition = "status = 1 and is_deleted = 0 and id = ".$teamData['id'];
     
                  $memberuser = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,first_name,status,is_deleted,role_type"),"","","",$condition,"","","","","");
                  if(!empty($memberuser))
                  {
                    $user_chapter_forum = array(
                    "user_id"   =>  $teamData['id'],
                    "chapter_id"  =>  $chapter_id,
                    
                    );
                    if(!empty($memberuser[0]['role_type']) && $memberuser[0]['role_type'] >= '5')
                    {
                      $user_chapter_forum["forum_id"]  =  $forum_id;
                    }
                    
                    $user_chapter_forum["modified_by"]  =  $this->admin_session['id'];
                    $user_chapter_forum["modified_at"]  =  date("Y-m-d H:i:s");
                    $condition = "id = ".$teamData['id'];
                    //pr($user_chapter_forum);
                    $this->common_function_model->update("user_chapter_forum_transaction",$user_chapter_forum,$condition);

                  }
              }
            }
          }

          //update to chapter mentor to user
          $user_chapter_forum = array(
          "user_id"   =>  $user_id,
          "chapter_id"  =>  $chapter_id,
          "forum_id"  =>  $forum_id,
          );
          $user_chapter_forum["modified_by"]  =  $this->admin_session['id'];
          $user_chapter_forum["modified_at"]  =  date("Y-m-d H:i:s");
          $condition = "id = ".$user_id;
          $this->common_function_model->update("user_chapter_forum_transaction",$user_chapter_forum,$condition);

          //update level
          $updateData = array(
          "chapter_mentor_level"   =>  '');
          $updateData["modified_by"]  =  $this->admin_session['id'];
          $updateData["modified_at"]  =  date("Y-m-d H:i:s");
          $condition = "id = ".$user_id;
          $this->common_function_model->update("login_master",$updateData,$condition);

          //delete from assign chapter
           $this->Common_function_model->delete('assign_chapter_management',array('user_id' => $user_id));
           $response = array(
                "status" => $this->lang->line('message_type_success'),
                "message" => 'Demotion chapter hear successfully'
            );
            $searchsort_session = $this->session->userdata('assignchapter_sortsearchpage_data');
            $pagingid = $searchsort_session['uri_segment'];
            $this->session->set_flashdata('response', $response);
            redirect($this->user_type .'/'. $this->viewname . '/' . $pagingid);

      }
    }
	/*
      @Description: Function for checking user already exist or not
      @Author: Samkit Kanadia
      @Input: - Email and id
      @Date: 4-7-2018
     */

    public function check_name($name = '', $user_id = '') {

    		if(empty($name))
    		{
    			return TRUE;
    			exit;
    		}

        if (!empty($name) && $name != '' && !empty($user_id) && $user_id != '') {
            $name = $name;
            $user_id = $user_id;
            $boolean = 'yes';
        } else {
            $name = $this->input->get('name');
            $user_id = $this->input->get('id');
            $boolean = 'no';
        }
        $where_str = '';
        $message = '';

        if (!empty($name)) {
            if (!empty($user_id) && !empty($name)) {
                $where_str = ' id != ' . $user_id . ' AND name = "' . $name . '"';
            } else if (!empty($name)) {
                $where_str = ' name = "' . $name . '"';
            }
           $field = array('id', 'name', 'status');
           $sq_data_all = array(
              "table" => 'assign_chapter_management',
              "fields" => $field,
              "wherestring" =>$where_str
            );
            $check_name = $this->Common_function_model->getmultiple_tables($sq_data_all);
            if (!empty($check_name)) {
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
      if($this->forums['edit_module'] == 1){
        $id = $this->uri->segment(4);
        /*$data['smenu_title'] = $this->lang->line('user_left_menu15');
        $data['submodule'] = $this->lang->line('user_left_ssclient');*/

        $match = array('am.id' => $id);

       $fields = array(
          'am.id',
          'am.user_id',
          'am.chapter_id',
          'am.forum_id',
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
        $sq_data_all = array(
            "table" => $this->table_name.' as am',
            "fields"  =>  $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "condition" => $match
        );

        $result = $this->Common_function_model->getmultiple_tables($sq_data_all);
        //pr($result);
        if(empty($result))
        {
            redirect($this->user_type.'/' . $this->viewname);
        }
        $data["title"] = "Assign Chapter";
         $data["viewname"] = $this->viewname;
         $sortfield = 'id';
         $sortby = 'desc';
         $q_data_all = array(
           "table" => "chapter_management",
           "sort" => $sortby,
           "orderby" => $sortfield,
         );
        $data['chapter_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);
        $chapter_id = array_column($data["chapter_list"],"id");
         $selected_chapter = $result[0]['chapter_id'];

         $q_data_all = array(
             "table" => "forum_management",
             "where" => "status = 1"
         );
         $data['forum_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);
          $where = 'partnership_level = 6 and role_type != 1 and role_type != 2';
          $fields = array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as name");
          $q_data_all = array(
            "table" => "login_master",
            "fields"  =>  $fields,
            "wherestring" => $where,
           // "sort" => 'id',
            //"orderby" => 'asc',
          );
          $data['user_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);
          
         $data['editRecord'] = $result;
         // prd($data);
         $data['title'] = "Edit User";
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
      if($this->forums['edit_module'] == 1){
        $this->load->library('form_validation');
        $user_id = $this->input->post("user_id");
        $chapter_id = $this->input->post("chapter");
        $forum_id = $this->input->post("forum");

        $id = $this->input->post('id');
        //get editdata
         $match = array('am.id' => $id);

         $fields = array(
            'am.id',
            'am.chapter_id',
            'am.forum_id',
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
          $sq_data_all = array(
              "table" => $this->table_name.' as am',
              "fields"  =>  $fields,
              "join_tables" =>  $join_tables,
              "join_type" =>  "left",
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

            $this->form_validation->set_rules('chapter', 'Chapter', 'trim|required');
            $this->form_validation->set_rules('forum', 'Circle', 'trim|required');
            $this->form_validation->set_rules('user_id', 'User', 'trim|required');

                if ($this->form_validation->run() == FALSE) {
                    $data['editRecord'] = $result;

              					$sortfield = 'id';
                       $sortby = 'desc';
                       $q_data_all = array(
                         "table" => "chapter_management",
                         "sort" => $sortby,
                         "orderby" => $sortfield,
                       );
                      $data['chapter_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);
                      $chapter_id = array_column($data["chapter_list"],"id");
                       $selected_chapter = $result[0]['chapter_id'];

                       $q_data_all = array(
                           "table" => "forum_management",
                           "where" => "status = 1"
                       );
                       $data['forum_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);
                        $where = 'partnership_level = 6 and role_type not in (1,2) and status = 1 and is_deleted = 0 and chapter_mentor_level is NULL and id not in (select user_id from assign_chapter_management where user_id is not null)';
                        $fields = array("id","concat_ws(' ',first_name,last_name,'(',mobile_primary,')') as name");
                        $q_data_all = array(
                          "table" => "login_master",
                          "fields"  =>  $fields,
                          "wherestring" => $where,
                          "sort" => 'id',
                          "orderby" => 'asc',
                        );
                        $data['user_list'] = $this->Common_function_model->getmultiple_tables($q_data_all);
                        
                    $data['main_content'] = $this->user_type . '/' . $this->viewname . "/add";
					$data['footer_content'] = $this->user_type . '/' . $this->viewname . "/add_js";
                    $this->load->view($this->user_type . '/include/template', $data);
                } else {
                  if(!empty($user_id))
                  {
                    $condition = "parent_user = ".(int) $user_id;
             
                      $team_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,first_name,status,is_deleted,role_type"),"","","",$condition,"","","","","");
                      foreach ($team_list as &$teamData) {
                          $teamData['team'] = implode(',', $this->Common_function_model->get_user_family_tree_ids($teamData['id']));
                      }
                      unset($teamData);
                      //pr($team_list);
                      if(!empty($team_list))
                      {
                        foreach ($team_list as $teamData) {
                          if(!empty($teamData))
                          {
                             $team_array = explode(',', $teamData['team']);
                              foreach ($team_array as $tid) 
                              {
                                  $tid = (int) $tid;
                                  if ($tid <= 0) {
                                      continue;
                                  }
                                  $condition = "status = 1 and is_deleted = 0 and id = ".$tid;
                 
                                  $memberuser = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,first_name,status,is_deleted,role_type"),"","","",$condition,"","","","","");
                                  if(!empty($memberuser))
                                  {
                                    $user_chapter_forum = array(
                                    "user_id"   =>  $tid,
                                    "chapter_id"  =>  $chapter_id,
                                    
                                    );
                                    if(!empty($memberuser[0]['role_type']) && $memberuser[0]['role_type'] >= '5')
                                    {
                                      $user_chapter_forum["forum_id"]  =  $forum_id;
                                    }
                                    
                                    $user_chapter_forum["modified_by"]  =  $this->admin_session['id'];
                                    $user_chapter_forum["modified_at"]  =  date("Y-m-d H:i:s");
                                    $condition = "user_id = ".$tid;
                                    $this->common_function_model->update("user_chapter_forum_transaction",$user_chapter_forum,$condition);

                                  }

                              }
                              $condition = "status = 1 and is_deleted = 0 and id = ".$teamData['id'];
                 
                              $memberuser = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,first_name,status,is_deleted,role_type"),"","","",$condition,"","","","","");
                              if(!empty($memberuser))
                              {
                                $user_chapter_forum = array(
                                "user_id"   =>  $teamData['id'],
                                "chapter_id"  =>  $chapter_id,
                                
                                );
                                if(!empty($memberuser[0]['role_type']) && $memberuser[0]['role_type'] >= '5')
                                {
                                  $user_chapter_forum["forum_id"]  =  $forum_id;
                                }
                                
                                $user_chapter_forum["modified_by"]  =  $this->admin_session['id'];
                                $user_chapter_forum["modified_at"]  =  date("Y-m-d H:i:s");
                                $condition = "user_id = ".$teamData['id'];
                                $this->common_function_model->update("user_chapter_forum_transaction",$user_chapter_forum,$condition);

                              }
                          }
                        }
                      }
                      
                      //update to chapter mentor
                      $user_chapter_forum = array(
                      "user_id"   =>  $user_id,
                      "chapter_id"  =>  $chapter_id,
                      "forum_id"  =>  $forum_id,
                      "role_type" =>  '3',
                      );
                      $user_chapter_forum["modified_by"]  =  $this->admin_session['id'];
                      $user_chapter_forum["modified_at"]  =  date("Y-m-d H:i:s");
                      $condition = "user_id = ".$user_id;
                      $this->common_function_model->update("user_chapter_forum_transaction",$user_chapter_forum,$condition);

                      //update level
                      $updateData = array(
                      "chapter_mentor_level"   =>  '7',
                      "role_type"  =>  '3'                    );
                      $updateData["modified_by"]  =  $this->admin_session['id'];
                      $updateData["modified_at"]  =  date("Y-m-d H:i:s");
                      $condition = "id = ".$user_id;
                      $this->common_function_model->update("login_master",$updateData,$condition);

                  }
                  $this->Common_function_model->update_assign_chapter_mentor($user_id);
                  $data = array(
                      "user_id" => $this->input->post('user_id'),
                      "chapter_id" => $this->input->post('chapter'),
                      "forum_id" => $this->input->post('forum'),
                      "modified_by" => $this->admin_session['id'],
                      "modified_at" => date('Y-m-d H:i:s'),
                      "status" => 1,
                  );

                  $this->Common_function_model->update($this->table_name, $data,array('id'=>$id));

                    $response = array(
                        "status" => $this->lang->line('message_type_success'),
                        "message" => $this->lang->line('common_edit_success_msg')
                    );
                    $searchsort_session = $this->session->userdata('assignchapter_sortsearchpage_data');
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
      if($this->forums['change_status'] == 1){
        $id = $this->uri->segment(4);

        $cdata['id'] = $id;
        $cdata['status'] = $this->input->post('status');
        $this->Common_function_model->update($this->table_name,$cdata,array('id'=>$cdata['id']));

        $searchsort_session = $this->session->userdata('assignchapter_sortsearchpage_data');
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
      if($this->forums['delete_module'] == 1){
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
        $searchsort_session = $this->session->userdata('assignchapter_sortsearchpage_data');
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
      if($this->forums['change_staus'] == 1){
        $array_data = $this->input->post('myarray');
        $cdata['status'] = $this->input->post('status');

        for ($i = 0; $i < count($array_data); $i++) {

            if(!empty($array_data[$i]))
                $this->Common_function_model->update($this->table_name,$cdata, array('id' => $array_data[$i]));
        }
        $searchsort_session = $this->session->userdata('assignchapter_sortsearchpage_data');
        echo $pagingid = !empty($searchsort_session['uri_segment']) ? $searchsort_session['uri_segment'] : 0;
      }
    }

    public function update_leader_deputy($forum_id,$chapter_id,$forum_leader_id,$deputy_forum_leader_id){

        $condition = "forum_id = ".$forum_id." and chapter_id =".$chapter_id." and role_type in (5,6)";
        $get_old_president = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("id,user_id"),"","","",$condition);

        if(!empty($get_old_president)){
            //echo "123";
            //prd($get_old_president);
            $update_data = array("role_type"=>7,"modified_at"=>date("Y-m-d H:i:s"),"modified_by"=>$this->admin_session['id']);
            $condition = "forum_id = ".$forum_id." and chapter_id =".$chapter_id." and role_type in (5,6)";
            $this->Common_function_model->update("user_chapter_forum_transaction",$update_data,$condition);

            $get_old_president = array_column($get_old_president, "user_id");

           // pr(implode(",", $get_old_president));
            $condition = "id in (".implode(",", $get_old_president).")";
            $this->Common_function_model->update("login_master",array("role_type"=>7),$condition);
            //lq();
            //echo "45"; exit;
        }

          $forum_leader_data = array(
            "role_type"         =>  5,
            "chapter_id"        =>  $chapter_id,
            "forum_id"          =>  $forum_id,
            "user_id"           =>  $forum_leader_id,
          );
           $condition = "user_id = ".$forum_leader_id;
            $check = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("id"),"","","",$condition);

          if(!empty($check))
          {
              $forum_leader_data["modified_by"] = $this->admin_session['id'];
              $forum_leader_data["modified_at"] = date("Y-m-d H:i:s");
              $condition = "id = ".$check[0]["id"];
              $this->Common_function_model->update("user_chapter_forum_transaction",$forum_leader_data,$condition);
              $this->Common_function_model->update("login_master",array("role_type"=>5),"id = ".$forum_leader_id);
          }
          else
          {
              $forum_leader_data["created_by"] = $this->admin_session['id'];
              $forum_leader_data["created_at"] = date("Y-m-d H:i:s");
              $this->Common_function_model->insert("user_chapter_forum_transaction",$forum_leader_data);
              $this->Common_function_model->update("login_master",array("role_type"=>5),"id = ".$forum_leader_id);
          }

          $condition = "user_id = ".$deputy_forum_leader_id;
          $check = $this->Common_function_model->getmultiple_tables_records("user_chapter_forum_transaction",array("id"),"","","",$condition);

          $forum_leader_data = array(
            "role_type"         =>  6,
            "chapter_id"        =>  $chapter_id,
            "forum_id"          =>  $forum_id,
            "user_id"           =>  $deputy_forum_leader_id,
          );

          if(!empty($check))
          {
              $forum_leader_data["modified_by"] = $this->admin_session['id'];
              $forum_leader_data["modified_at"] = date("Y-m-d H:i:s");
              $condition = "id = ".$check[0]["id"];
              $this->Common_function_model->update("user_chapter_forum_transaction",$forum_leader_data,$condition);
               $this->Common_function_model->update("login_master",array("role_type"=>6),"id = ".$deputy_forum_leader_id);
          }
          else
          {
            $forum_leader_data["created_by"] = $this->admin_session['id'];
            $forum_leader_data["created_at"] = date("Y-m-d H:i:s");
            $this->Common_function_model->insert("user_chapter_forum_transaction",$forum_leader_data);
             $this->Common_function_model->update("login_master",array("role_type"=>6),"id = ".$deputy_forum_leader_id);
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

