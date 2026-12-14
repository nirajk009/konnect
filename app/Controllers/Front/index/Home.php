<?php
namespace App\Controllers\Front\index;
use App\Controllers\BaseController;
/*
  @Description: Home Controller
  @Author: 
  @Date: 10-08-2016
 */

class Home extends BaseController 
{

    function __construct() {
        
        parent::__construct();
        
        $this->load->model('common_function_model');
        $this->message_session = $this->session->userdata('message_session');
    }

    /*
      @Description: Function to display main page
      @Author: 
      @Date: 10-08-2016
     */
    public function index() 
	{
        $slug = "home"; 
        if(!empty($slug))
        {
            $sq_data_all = array
            (
                "table" => 'cms_management',
                "wherestring" => array("cms_type" => "'1'","status" => "'1'","slug" => "'$slug'"),
//                "wherestring" => 'page_type "1" AND status = "1" AND slug = "'.$slag.'"',
            );
            $data['datalist'] = $this->Common_function_model->getmultiple_tables($sq_data_all);
//            pr($data['datalist']); die;
            if(!empty($data['datalist']))
            {
//                $this->page_title = ucfirst($slag);
                
                // SEO details
                $data['home_meta_data']['meta_title'] = (!empty($data['datalist'][0]['meta_title']) ? $data['datalist'][0]['meta_title'] : $this->config->item('default_meta_title'));
                $data['home_meta_data']['meta_keywords'] = (!empty($data['datalist'][0]['meta_keywords']) ? $data['datalist'][0]['meta_keywords'] : $this->config->item('default_meta_keyword')); 
                $data['home_meta_data']['meta_description'] = (!empty($data['datalist'][0]['meta_description'])? $data['datalist'][0]['meta_description'] : $this->config->item('default_meta_description')); 
				
				// Banner details
				
				 $sortfield = 'id';
                $sortby = 'desc';
				
				$sq_data_all = array
				(
					"table" => 'banner_management',
					"wherestring" => array("status" => '1'),
					"orderby" => $sortfield,
					"sort" => $sortby,
				);
                $data['banners'] = $this->Common_function_model->getmultiple_tables($sq_data_all);

                // Get event list start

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
          
                  $where = 'wm.is_approve=1 and wm.is_deleted=0 and COALESCE(wm.chapter_id, 0)=0 and COALESCE(wm.circle_id, 0)=0' ;
                  $sortfield = 'id';
                  $sortby = 'desc';
                 
                  $event_data_all = array(
                      "table" => 'event_management as wm',
                      "fields" => $fields,
                      "join_tables" =>  $join_tables,
                      "join_type" =>  "left",
                      "num" => 10,
                      "offset" => 0,
                      "orderby" => $sortfield,
                      "sort" => $sortby,
                      "wherestring" => $where,
                      "group_by"  =>  "wm.id"
                  );

                  $data['eventlist'] = $this->Common_function_model->getmultiple_tables($event_data_all);

                // Get event list end

                // Get testimonials start

                $fields = array('*');

                $where = array('status' => 1);
        
                $q_data_all = array(
                    "table" => 'testimonial_management',
                    "fields" => $fields,
                    "num" => '4',
                    "orderby" => 'id',
                    "sort" => 'Desc',
                    "where" => $where,
                );
                $data['testimonials'] = $this->Common_function_model->getmultiple_tables($q_data_all);

                // Get testimonials end
								
				//pr($data['testimonials']); exit;
                $data['main_content'] = "front/home/index";
                $this->load->view('front/include/template', $data);
            }
            else
            {
                redirect();
            }
        }
        else
        {
            redirect();
        }

    }
}

