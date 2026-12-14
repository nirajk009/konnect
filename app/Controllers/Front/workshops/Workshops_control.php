<?php
namespace App\Controllers\Front\workshops;
use App\Controllers\BaseController;
use App\Libraries\ParticipationBooking;

/*
@Description    : Workshop Management
@Author         : Tushar Solanki
@Date           : 10-05-2020
*/

class Workshops_control extends BaseController 
{

    function __construct() 
    {
        parent::__construct();
        $this->user_session = $this->session->userdata('user_session');
        $this->message_session = $this->session->userdata('message_session');    
        $this->user_type  = 'front';
        $this->viewName = $this->uri->segment(1);
        $this->table_name = 'workshop_management';
        
        ini_set('memory_limit', '-1');
        set_time_limit(0);
    }

    /*
    @Description    : Workshop Listing Page
    @Author         : Tushar Solanki
    @input          : 
    @output         : CMS Details
    @Date           : 09-08-2017
   */
    
    public function index() 
    {

         $fields = array(
          'wm.id',
          'concat_ws(" ",lm.first_name,lm.last_name) as username',
          'wm.user_id',
          'wm.name',
          'wm.description',
          'concat_ws(" ",wm.start_date,wm.start_time) as start_time',
          'concat_ws(" ",wm.end_date,wm.end_time) as end_time',
          'concat_ws(" ",wm.address,am.area_name,cm.city_name,sm.state_name) as address',
          'wm.image',
		  'wm.zipcode',         
          'wm.status',
		  'wm.registration_fees',          
          'wm.is_approve',
          'lm.mobile_primary as from_user_number',
          'wm.created_date'
        );

		    // Join table 
        $join_tables = array(
            "login_master as lm"  =>  "lm.id = wm.user_id",
            "area_management as am"  =>  "am.id = wm.area_id",
            "city_management as cm"  =>  "cm.id = wm.city_id",
            "state_master as sm"  =>  "sm.id = wm.state_id",
        );

        // Running and upcoming workshops
        //$where = 'wm.is_approve=1' ;
        $where = 'wm.is_approve=1 and wm.status=1 and wm.is_deleted=0 AND (CURDATE() <= wm.start_date OR CURDATE() >= wm.end_time)'
            .' AND '.ParticipationBooking::openAudienceCondition('wm');

        $sortfield = 'id';
        $sortby = 'desc';
       
        $q_data_all = array(
            "table" => $this->table_name.' as wm',
            "fields" => $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "num" => 30,
            "offset" => 0,
            "orderby" => $sortfield,
            "sort" => $sortby,
            "wherestring" => $where,
			"group_by"  =>  "wm.id"
        );

        $data['upcoming_workshops'] = $this->Common_function_model->getmultiple_tables($q_data_all);

        // Past workshops
        $where = 'wm.is_approve=1 and wm.status=1 and wm.is_deleted=0 AND (CURDATE() >= wm.start_date OR CURDATE() >= wm.end_time)'
            .' AND '.ParticipationBooking::openAudienceCondition('wm');

        $sortfield = 'id';
        $sortby = 'desc';
       
        $q_data_all = array(
            "table" => $this->table_name.' as wm',
            "fields" => $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "num" => 30,
            "offset" => 0,
            "orderby" => $sortfield,
            "sort" => $sortby,
            "wherestring" => $where,
			"group_by"  =>  "wm.id"
        );

        $data['past_workshops'] = $this->Common_function_model->getmultiple_tables($q_data_all);

      //  pr($data); exit;
        $data['front_data'] = array(
            "main_title" => 'Workshops',            
        );

        $data['main_content'] = $this->user_type . '/' . $this->viewName . "/list";
        $this->load->view('front/include/template', $data);

    }

    /*
    @Description    : Workshop Detail Page
    @Author         : Tushar Solanki
    @input          : 
    @output         : CMS Details
    @Date           : 13-05-2020
   */
    
  public function workshop_detail() 
  {
      // Get single record of Workshop

        $id = filter_var($this->uri->segment(2), FILTER_VALIDATE_INT);
        if (!$id || $id < 1) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
       
        $fields = array(
            'wm.id',
            'concat_ws(" ",lm.first_name,lm.last_name) as username',
            'wm.user_id',
            'wm.name',
            'wm.description',
            'concat_ws(" ",wm.start_date,wm.start_time) as start_time',
            'concat_ws(" ",wm.end_date,wm.end_time) as end_time',
            'concat_ws(" ",wm.address,am.area_name,cm.city_name,sm.state_name) as address',
            'wm.image',
            'wm.zipcode',         
            'wm.status',
            'wm.registration_fees',          
            'wm.is_approve',
            'lm.mobile_primary as from_user_number',
            'wm.created_date'
          );
  
              // Join table 
          $join_tables = array(
              "login_master as lm"  =>  "lm.id = wm.user_id",
              "area_management as am"  =>  "am.id = wm.area_id",
              "city_management as cm"  =>  "cm.id = wm.city_id",
              "state_master as sm"  =>  "sm.id = wm.state_id",
          );
  
          $where = 'wm.is_approve=1 and wm.is_deleted=0 and wm.id='.$id.' AND '.ParticipationBooking::openAudienceCondition('wm');
          $sortfield = 'wm.id';
          $sortby = 'desc';
         
          $q_data_all = array(
              "table" => $this->table_name.' as wm',
              "fields" => $fields,
              "join_tables" =>  $join_tables,
              "join_type" =>  "left",
              "num" => 30,
              "offset" => 0,
              "orderby" => $sortfield,
              "sort" => $sortby,
              "wherestring" => $where,
              "group_by"  =>  "wm.id"
          );

          $data['datalist'] = $this->Common_function_model->getmultiple_tables($q_data_all);
          if (!$data['datalist']) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        // Get 2 random records of Workshops

            $fields = array(
                'wm.id',
                'concat_ws(" ",lm.first_name,lm.last_name) as username',
                'wm.user_id',
                'wm.name',
                'wm.description',
                'concat_ws(" ",wm.start_date,wm.start_time) as start_time',
                'concat_ws(" ",wm.end_date,wm.end_time) as end_time',
                'concat_ws(" ",wm.address,am.area_name,cm.city_name,sm.state_name) as address',
                'wm.image',
                'wm.zipcode',         
                'wm.status',
                'wm.registration_fees',          
                'wm.is_approve',
                'lm.mobile_primary as from_user_number',
                'wm.created_date'
            );
    
                // Join table 
            $join_tables = array(
                "login_master as lm"  =>  "lm.id = wm.user_id",
                "area_management as am"  =>  "am.id = wm.area_id",
                "city_management as cm"  =>  "cm.id = wm.city_id",
                "state_master as sm"  =>  "sm.id = wm.state_id",
            );
    
            $where = "wm.is_approve=1 and wm.status=1 and wm.is_deleted=0 and wm.id not in ($id)"
                .' AND '.ParticipationBooking::openAudienceCondition('wm');
            $sortfield = 'wm.id';
            $sortby = 'desc';
            
            $rd_data_all = array(
                "table" => $this->table_name.' as wm',
                "fields" => $fields,
                "join_tables" =>  $join_tables,
                "join_type" =>  "left",
                "num" => 4,
                "offset" => 0,
                "orderby" => "rand()",
                "sort" => $sortby,
                "wherestring" => $where,
                "group_by"  =>  "wm.id"
            );

            $data['random_data'] = $this->Common_function_model->getmultiple_tables($rd_data_all); 

            $data['front_data'] = array(
                "main_title" => 'Workshop Detail',            
            );

            $data['main_content'] = $this->user_type . '/workshops/workshop_detail'; 
            $this->load->view('front/include/template', $data);
  }
}

