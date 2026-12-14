<?php
namespace App\Controllers\Front\media;
use App\Controllers\BaseController;

/*
@Description    : Media Management
@Author         : Tushar Solanki
@Date           : 06-06-2020
*/

class Media_control extends BaseController 
{

    function __construct() 
    {
        parent::__construct();
        $this->user_session = $this->session->userdata('user_session');
        $this->message_session = $this->session->userdata('message_session');    
        $this->user_type  = 'front';
        $this->viewName = $this->uri->segment(1);
        $this->table_name = 'media_management';
        
        ini_set('memory_limit', '-1');
        set_time_limit(0);
    }

    /*
    @Description    : Media Listing Page
    @Author         : Tushar Solanki
    @input          : 
    @output         : List of media added from admin
    @Date           : 06-06-2020
   */
    
    public function index() 
    {

         $fields = array('*');

        // List of Medias
        $where = 'status=1';

        $sortfield = 'id';
        $sortby = 'DESC';
       
        $q_data_all = array(
            "table" => $this->table_name,
            "fields" => $fields,
            "num" => 30,
            "offset" => 0,
            "orderby" => $sortfield,
            "sort" => $sortby,
            "wherestring" => $where,
        );

        $data['datalist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

        //pr($data); exit;
        $data['front_data'] = array(
            "main_title" => 'Konnect Media',            
        );

        $data['main_content'] = $this->user_type . '/konnect-media/list'; 
        $this->load->view('front/include/template', $data);

    }

    /*
    @Description    : Media Detail Page
    @Author         : Tushar Solanki
    @input          : 
    @output         : CMS Details
    @Date           : 13-05-2020
   */
    
  public function media_detail() 
  {
      // Get single record of Media

        $id = $this->uri->segment(2);
       
        $fields = array('*');
  
          $where = 'status=1 and id ='.$id;
          $sortfield = 'id';
          $sortby = 'desc';
         
          $q_data_all = array(
              "table" => $this->table_name,
              "fields" => $fields,
              "num" => 30,
              "offset" => 0,
              "orderby" => $sortfield,
              "sort" => $sortby,
              "wherestring" => $where
          );

          $data['datalist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

        // Get 2 random records of Medias

        $fields = array('*');

        $where = "status=1 and id not in ($id)";
        $sortfield = 'id';
            $sortby = 'desc';
            
            $rd_data_all = array(
                "table" => $this->table_name,
                "fields" => $fields,
                "num" => 4,
                "offset" => 0,
                "orderby" => "rand()",
                "sort" => $sortby,
                "wherestring" => $where,
            );

            $data['random_data'] = $this->Common_function_model->getmultiple_tables($rd_data_all); 

            $data['front_data'] = array(
                "main_title" => 'Media Detail',            
            );

           // prd($data);

            $data['main_content'] = $this->user_type . '/konnect-media/media_detail'; 
            $this->load->view('front/include/template', $data);
  }
}

