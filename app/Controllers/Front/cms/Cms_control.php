<?php
namespace App\Controllers\Front\cms;
use App\Controllers\BaseController;

/*
@Description    : CMS Page
@Author         : Sanjay Rathod
@Date           : 11-08-2017
*/

class cms_control extends BaseController
{

    function __construct()
    {
        parent::__construct();
        $this->user_session = $this->session->userdata('user_session');
        $this->message_session = $this->session->userdata('message_session');
        $this->user_type  = 'front';
        $this->viewName = $this->uri->segment(1);

        ini_set('memory_limit', '-1');
        set_time_limit(0);
    }

    /*
    @Description    : CMS Page
    @Author         : Sanjay Rathod
    @input          : slag
    @output         : CMS Details
    @Date           : 09-08-2017
   */

    public function index()
    {

        $this->load->helper('captcha');

        $slug = $this->uri->segment(1);
        if (!empty($slug)) {
            $sq_data_all = array(
                "table" => 'cms_management',
                "wherestring" => array("cms_type" => "'1'", "status" => "'1'", "slug" => "'$slug'"),
                //                "wherestring" => 'page_type "1" AND status = "1" AND slug = "'.$slag.'"',
            );
            $data['datalist'] = $this->Common_function_model->getmultiple_tables($sq_data_all);
            //            pr($data['datalist']); die;
            if (!empty($data['datalist'])) {
                //                $this->page_title = ucfirst($slag);

                //seo details
                $data['cms_content']['meta_title'] = (!empty($data['datalist'][0]['meta_title']) ? $data['datalist'][0]['meta_title'] : $this->config->item('default_meta_title'));
                $data['cms_content']['meta_keyword'] = (!empty($data['datalist'][0]['meta_keyword']) ? $data['datalist'][0]['meta_keyword'] : $this->config->item('default_meta_keyword'));
                $data['cms_content']['meta_description'] = (!empty($data['datalist'][0]['meta_description']) ? $data['datalist'][0]['meta_description'] : $this->config->item('default_meta_description'));
                $data['cms_content']['cms_title'] = (!empty($data['datalist'][0]['title']) ? $data['datalist'][0]['title'] : '');
                $data['cms_content']['description'] = (!empty($data['datalist'][0]['description']) ? $data['datalist'][0]['description'] : '');

                // Captcha Start

                $vals = array(
                    'word'          => rand(1, 999999),
                    'img_path'      => './assets/captcha/images/',
                    'img_url'       => base_url('assets') . '/captcha/images/',
                    'font_path'     => base_url('assets') . '/captcha/fonts/texb.ttf',
                    'img_width'     => '150',
                    'img_height'    => 30,
                    'word_length'   => 8,
                    'colors'        => array(
                        'background'     => array(255, 255, 255),
                        'border'         => array(255, 255, 255),
                        'text'           => array(0, 0, 0),
                        'grid'           => array(255, 75, 100)
                    )
                );

                $data['captcha'] = create_captcha($vals);

                // Captcha End

                $data['main_content'] = $this->user_type . '/' . $this->viewName . "/list";
                $this->load->view('front/include/template', $data);
            } else {
                redirect();
            }
        } else {
            redirect();
        }
    }
}

