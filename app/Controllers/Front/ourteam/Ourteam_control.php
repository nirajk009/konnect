<?php
namespace App\Controllers\Front\ourteam;
use App\Controllers\BaseController;

/*
@Description    : CMS Page
@Author         : Tushar Solanki
@Date           : 10-05-2020
*/

class Ourteam_control extends BaseController 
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
        $fields = array(
            'lm.id',
            'lm.role_type',
            'ur.name as user_type',
            'lm.id as user_id',
            'concat_ws(" ",lm.first_name,lm.last_name) as username',
            'lm.email',
            'lm.status',
            'lm.mobile_primary',
            'lm.profile_photo',
            'lm.user_badge',
            "fm.name as forum_name",
            "cm.name as chapter_name",
            "cmn.area_name",
            "fm.id as forum_id",
            "cm.id as chapter_id"
          );

          $join_tables = array(
              "user_chapter_forum_transaction as ucft"  =>  "ucft.user_id = lm.id",
              "forum_management as fm" =>  "	fm.id = ucft.forum_id",
              "chapter_management as cm" =>  "cm.id = ucft.chapter_id",
              "user_role as usr"  =>  "usr.id = lm.role_type",
              "area_management as cmn"  =>  "lm.area_id = cmn.id",
              "user_role as ur"  =>  "lm.role_type = ur.id"
          );
  
          $where = 'lm.role_type != 8 and lm.is_deleted = 0 and lm.our_team=1';
  
          if(!empty($user_chapter_forum)){
            if($user_role[0]['role_type'] == 3 || $user_role[0]['role_type'] == 4){
                $where .= " and ucft.chapter_id = ".$user_chapter_forum[0]['chapter_id'];
            }
            else if($user_role[0]['role_type'] == 5 || $user_role[0]['role_type'] == 6){
                $where .= " and ucft.forum_id = ".$user_chapter_forum[0]['forum_id'];
            }
            else if($user_role[0]['role_type'] == 7){
              $where .= " and lm.id = ".$this->admin_session['id'];
            }
          }
  
          $sortfield = 'id';
          $sortby = 'desc';

          //echo $where; exit;
          $q_data_all = array(
              "table" => 'login_master as lm',
              "fields" => $fields,
              "num" => 30,
              "join_tables" =>  $join_tables,
              "join_type" =>  "left",
              "offset" => 0,
              "orderby" => $sortfield,
              "sort" => $sortby,
              "wherestring" => $where,
              "group_by"  =>  "lm.id"
          );
          $data['datalist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

         // pr($data['datalist']); exit;

        $data['main_content'] = $this->user_type . '/ourteam/list';
        $this->load->view('front/include/template', $data);

    }

     /*
    @Description    : CMS Page
    @Author         : Tushar Solanki
    @input          : slag
    @output         : CMS Details
    @Date           : 09-08-2017
   */
    
  public function send_inquiry() 
  {
        // Recaptcha Start
        
        $recaptchaResponse = trim($this->input->post('g-recaptcha-response'));
       
        $userIp=$this->input->ip_address();
           
        $secret = $this->config->item('google_secret');
         
        $credential = array(
              'secret' => $secret,
              'response' => $this->input->post('g-recaptcha-response')
          );
   
        $verify = curl_init();
        curl_setopt($verify, CURLOPT_URL, "https://www.google.com/recaptcha/api/siteverify");
        curl_setopt($verify, CURLOPT_POST, true);
        curl_setopt($verify, CURLOPT_POSTFIELDS, http_build_query($credential));
        curl_setopt($verify, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($verify, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($verify);
   
        $status= json_decode($response, true);

       // pr($status); exit;
         
        if(!empty($status['success'])){ 
        // $this->session->set_flashdata('flashError', 'Google Recaptcha Successful');

         // Send email data

        $template_data['name'] = $this->input->post('name');
        $template_data['email'] = $this->input->post('email');
        $template_data['phone'] = $this->input->post('phone');
        $template_data['subject'] = $this->input->post('subject');
        $template_data['message'] = $this->input->post('message');

        $actdata = array(
            'userData' => $template_data
        );

        $activation_tmpl = $this->load->view('email_template/contact_us', $actdata, true);

        // Send email start

        $sub    = "Contact us Inquiry";
        $from   = $this->input->post('email');
        $to     = $this->config->item('admin_email'); 

        $send_email = $this->Common_function_model->send_email($to, $sub, $activation_tmpl, $from);
        $this->session->set_flashdata('flashError', 'Your inquiry has been sent successfully, our concern person will contact you shortly !!');

        // Send email end

        }else{
         $this->session->set_flashdata('flashError', 'Sorry, Captcha Validation is Invalid !!');
        }
 
        redirect('contact-us', 'refresh');

        // Recaptcha End

  }

}

