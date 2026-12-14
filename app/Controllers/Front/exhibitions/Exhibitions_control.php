<?php
namespace App\Controllers\Front\exhibitions;
use App\Controllers\BaseController;

/*
@Description    : Exhibition Management
@Author         : Tushar Solanki
@Date           : 10-05-2020
*/

class Exhibitions_control extends BaseController 
{

    function __construct() 
    {
        parent::__construct();
        $this->user_session = $this->session->userdata('user_session');
        $this->message_session = $this->session->userdata('message_session');    
        $this->user_type  = 'front';
        $this->viewName = $this->uri->segment(1);
        $this->table_name = 'exhibition_management';
        
        ini_set('memory_limit', '-1');
        set_time_limit(0);
    }

    /*
    @Description    : Exhibition Listing Page
    @Author         : Tushar Solanki
    @input          : 
    @output         : CMS Details
    @Date           : 09-08-2017
   */
    
    public function index() 
    {

         $fields = array(
          'em.id',
          'concat_ws(" ",lm.first_name,lm.last_name) as username',
          'em.user_id',
          'em.name',
          'em.description',
          'concat_ws(" ",em.start_date,em.start_time) as start_time',
          'concat_ws(" ",em.end_date,em.end_time) as end_time',
          'concat_ws(" ",em.address,am.area_name,cm.city_name,sm.state_name) as address',
          'em.image',
		  'em.zipcode',         
          'em.status',
		  'em.registration_fees',          
          'em.is_approve',
          'lm.mobile_primary as from_user_number',
          'em.created_date'
        );

		    // Join table 
        $join_tables = array(
            "login_master as lm"  =>  "lm.id = em.user_id",
            "area_management as am"  =>  "am.id = em.area_id",
            "city_management as cm"  =>  "cm.id = em.city_id",
            "state_master as sm"  =>  "sm.id = em.state_id",
        );

        // Upcoming Exhibitions
        $where = 'em.is_approve=1 and em.status=1 and em.is_deleted=0 AND (CURDATE() <= em.start_date OR CURDATE() >= em.end_time)';
        $sortfield = 'id';
        $sortby = 'desc';
       
        $q_data_all = array(
            "table" => $this->table_name.' as em',
            "fields" => $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "num" => 30,
            "offset" => 0,
            "orderby" => $sortfield,
            "sort" => $sortby,
            "wherestring" => $where,
			"group_by"  =>  "em.id"
        );

        $data['upcoming_exhb'] = $this->Common_function_model->getmultiple_tables($q_data_all);

        // Past Exhibitions
        $where = 'em.is_approve=1 and em.status=1 and em.is_deleted=0 AND (CURDATE() >= em.start_date OR CURDATE() >= em.end_time)';
        $sortfield = 'id';
        $sortby = 'desc';
       
        $q_data_all = array(
            "table" => $this->table_name.' as em',
            "fields" => $fields,
            "join_tables" =>  $join_tables,
            "join_type" =>  "left",
            "num" => 30,
            "offset" => 0,
            "orderby" => $sortfield,
            "sort" => $sortby,
            "wherestring" => $where,
			"group_by"  =>  "em.id"
        );

        $data['past_exhb'] = $this->Common_function_model->getmultiple_tables($q_data_all);

       // echo $this->db->last_query(); exit;

      //  pr($data); exit;
        $data['front_data'] = array(
            "main_title" => 'Exhibitions',            
        );

        $data['main_content'] = $this->user_type . '/' . $this->viewName . "/list";
        $this->load->view('front/include/template', $data);

    }

    /*
    @Description    : Exhibition Detail Page
    @Author         : Tushar Solanki
    @input          : 
    @output         : CMS Details
    @Date           : 13-05-2020
   */
    
  public function exhibition_detail() 
  {
      // Get single record of Exhibition

        $id = $this->uri->segment(2);
       
        $fields = array(
            'em.id',
            'concat_ws(" ",lm.first_name,lm.last_name) as username',
            'em.user_id',
            'em.name',
            'em.description',
            'concat_ws(" ",em.start_date,em.start_time) as start_time',
            'concat_ws(" ",em.end_date,em.end_time) as end_time',
            'concat_ws(" ",em.address,am.area_name,cm.city_name,sm.state_name) as address',
            'em.image',
            'em.zipcode',         
            'em.status',
            'em.registration_fees',          
            'em.is_approve',
            'lm.mobile_primary as from_user_number',
            'em.created_date'
          );
  
              // Join table 
          $join_tables = array(
              "login_master as lm"  =>  "lm.id = em.user_id",
              "area_management as am"  =>  "am.id = em.area_id",
              "city_management as cm"  =>  "cm.id = em.city_id",
              "state_master as sm"  =>  "sm.id = em.state_id",
          );
  
          $where = 'em.is_approve=1 and em.is_deleted=0 and em.id='.$id;
          $sortfield = 'em.id';
          $sortby = 'desc';
         
          $q_data_all = array(
              "table" => $this->table_name.' as em',
              "fields" => $fields,
              "join_tables" =>  $join_tables,
              "join_type" =>  "left",
              "num" => 30,
              "offset" => 0,
              "orderby" => $sortfield,
              "sort" => $sortby,
              "wherestring" => $where,
              "group_by"  =>  "em.id"
          );

          $data['datalist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

        // Get 2 random records of Exhibitions

            $fields = array(
                'em.id',
                'concat_ws(" ",lm.first_name,lm.last_name) as username',
                'em.user_id',
                'em.name',
                'em.description',
                'concat_ws(" ",em.start_date,em.start_time) as start_time',
                'concat_ws(" ",em.end_date,em.end_time) as end_time',
                'concat_ws(" ",em.address,am.area_name,cm.city_name,sm.state_name) as address',
                'em.image',
                'em.zipcode',         
                'em.status',
                'em.registration_fees',          
                'em.is_approve',
                'lm.mobile_primary as from_user_number',
                'em.created_date'
            );
    
                // Join table 
            $join_tables = array(
                "login_master as lm"  =>  "lm.id = em.user_id",
                "area_management as am"  =>  "am.id = em.area_id",
                "city_management as cm"  =>  "cm.id = em.city_id",
                "state_master as sm"  =>  "sm.id = em.state_id",
            );
    
            $where = "em.is_approve=1 and em.status=1 and em.is_deleted=0 and em.id not in ($id)";
            $sortfield = 'em.id';
            $sortby = 'desc';
            
            $rd_data_all = array(
                "table" => $this->table_name.' as em',
                "fields" => $fields,
                "join_tables" =>  $join_tables,
                "join_type" =>  "left",
                "num" => 4,
                "offset" => 0,
                "orderby" => "rand()",
                "sort" => $sortby,
                "wherestring" => $where,
                "group_by"  =>  "em.id"
            );

            $data['random_data'] = $this->Common_function_model->getmultiple_tables($rd_data_all); 

            $data['front_data'] = array(
                "main_title" => 'Exhibition Detail',            
            );

            $data['main_content'] = $this->user_type . '/exhibitions/exhibition_detail'; 
            $this->load->view('front/include/template', $data);
  }
}

