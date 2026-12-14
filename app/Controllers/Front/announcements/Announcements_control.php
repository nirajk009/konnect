<?php
namespace App\Controllers\Front\announcements;
use App\Controllers\BaseController;

/*
@Description    : CMS Page
@Author         : Tushar Solanki
@Date           : 10-05-2020
*/

class Announcements_control extends BaseController 
{

    function __construct() 
    {
        parent::__construct();
        $this->user_session = $this->session->userdata('user_session');
        $this->message_session = $this->session->userdata('message_session');    
        $this->user_type  = 'front';
        $this->viewName = $this->uri->segment(1);
        $this->table_name = 'announcement_management';
        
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

        $q_data_all = array(
            "table" => $this->table_name,
            "fields" => $fields,
            "num" => '30',
            "orderby" => 'id',
            "sort" => 'Desc',
            "wherestring" => 'status = 1 AND is_deleted = 0',
        );
        $data['datalist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

        $data['main_content'] = $this->user_type . '/' . $this->viewName . "/list";
        $this->load->view('front/include/template', $data);

    }
}

