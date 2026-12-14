<?php
namespace App\Controllers\Front\blogs;
use App\Controllers\BaseController;

/*
@Description    : CMS Page
@Author         : Tushar Solanki
@Date           : 10-05-2020
*/

class Blogs_control extends BaseController 
{

    function __construct() 
    {
        parent::__construct();
        $this->user_session = $this->session->userdata('user_session');
        $this->message_session = $this->session->userdata('message_session');    
        $this->user_type  = 'front';
        $this->viewName = $this->uri->segment(1);
        $this->table_name = 'blog_management';
        
        ini_set('memory_limit', '-1');
        set_time_limit(0);
    }

    /*
    @Description    : Blog Listing Page
    @Author         : Tushar Solanki
    @input          : 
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
        );
        $data['datalist'] = $this->Common_function_model->getmultiple_tables($q_data_all);
        $data['front_data'] = array(
            "main_title" => 'Blogs',            
        );

        $data['main_content'] = $this->user_type . '/' . $this->viewName . "/list";
        $this->load->view('front/include/template', $data);

    }

    /*
    @Description    : Blog Detail Page
    @Author         : Tushar Solanki
    @input          : 
    @output         : Blog Details
    @Date           : 13-05-2020
   */
    
  public function blog_detail() 
  {
      // Get single record of blog

        $id = $this->uri->segment(2);

        $match = array('id' => $id);

        $fields = array("*");

        $sq_data_all = array(
            "table" => $this->table_name,
            "fields"  =>  $fields,        
            "condition" => $match
        );
       
        $data['datalist'] = $this->Common_function_model->getmultiple_tables($sq_data_all);

        // Get 2 random records of blogs

        $where = "id not in (".$id.")";
        $rd_data_all = array(
            "table" => $this->table_name,
            "fields" => $fields,
            "num" => '2',
            "offset" => '0',
            "orderby" => 'rand()',
            "sort" => "id",
            "wherestring" => $where,
        );

        $data['random_data'] = $this->Common_function_model->getmultiple_tables($rd_data_all);

        $data['front_data'] = array(
            "main_title" => 'Blog Detail',            
        );

        $data['main_content'] = $this->user_type . '/blogs/blog_detail'; 
        $this->load->view('front/include/template', $data);
  }

  /*
    @Description    : Blog Like / Dislike
    @Author         : Tushar Solanki
    @input          : 
    @output         : Blog like / dislike
    @Date           : 05-02-2021
   */
    
  public function blog_like() 
  {
      // Get single record of blog

        $id = $this->uri->segment(2); 

        $match = array('id' => $id);

        $fields = array("*");

        $sq_data_all = array(
            "table" => $this->table_name,
            "fields"  =>  $fields,        
            "condition" => $match
        );
       
        $data['datalist'] = $this->Common_function_model->getmultiple_tables($sq_data_all);

      //  prd($data['datalist']);

        $cookie_name = "blog_like".$id; 
        $cookie_value = $id;

        setcookie($cookie_name, $cookie_value, time() + (86400 * 365), "/"); // 86400 = 1 day 

        $cdata['likes'] = $data['datalist'][0]['likes']+1;
        $this->Common_function_model->update($this->table_name, $cdata, array('id' => $id));

        echo $id;
  }
}

