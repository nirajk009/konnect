<?php
namespace App\Controllers\Front\testimonials;
use App\Controllers\BaseController;

/*
@Description    : CMS Page
@Author         : Tushar Solanki
@Date           : 10-05-2020
*/

class Testimonials_control extends BaseController 
{

    function __construct() 
    {
        parent::__construct();
        $this->user_session = $this->session->userdata('user_session');
        $this->message_session = $this->session->userdata('message_session');    
        $this->user_type  = 'front';
        $this->viewName = $this->uri->segment(1);
        $this->table_name = 'testimonial_management';
        
        ini_set('memory_limit', '-1');
        set_time_limit(0);
    }

    /*
    @Description    : CMS Page
    @Author         : Tushar Solanki
    @input          : slag
    @output         : CMS Details
    @Date           : 09-08-2017
   */
    
    public function index() 
    {
        $slug = $this->uri->segment(1); 

        $fields = array('*');

        $where = array('status' => 1);

        $q_data_all = array(
            "table" => $this->table_name,
            "fields" => $fields,
            "num" => '30',
            "orderby" => 'id',
            "sort" => 'Desc',
            "where" => $where,
        );
        $data['datalist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

        $data['main_content'] = $this->user_type . '/' . $this->viewName . "/list";
        $this->load->view('front/include/template', $data);

        /*if(!empty($slug))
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
                
                //seo details
                $data['cms_content']['meta_title'] = (!empty($data['datalist'][0]['meta_title']) ? $data['datalist'][0]['meta_title'] : $this->config->item('default_meta_title'));
                $data['cms_content']['meta_keyword'] = (!empty($data['datalist'][0]['meta_keyword']) ? $data['datalist'][0]['meta_keyword'] : $this->config->item('default_meta_keyword')); 
                $data['cms_content']['meta_description'] = (!empty($data['datalist'][0]['meta_description'])? $data['datalist'][0]['meta_description'] : $this->config->item('default_meta_description')); 
				$data['cms_content']['cms_title'] = (!empty($data['datalist'][0]['title'])? $data['datalist'][0]['title'] : ''); 
				$data['cms_content']['description'] = (!empty($data['datalist'][0]['description'])? $data['datalist'][0]['description'] : ''); 

                $data['main_content'] = $this->user_type . '/' . $this->viewName . "/list";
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
        } */
    }
}

