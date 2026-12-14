<?php
namespace App\Controllers\Admin\forgot_password;
use App\Controllers\AdminBaseController;

/*
  @Description: User controller
  @Author: Samkit Kanadia
  @Input:
  @Output:
  @Date: 4-7-2018
 */

class Forgot_password_control extends AdminBaseController {

    function __construct() {
        parent::__construct();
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
       $this->load->view("admin/login/forgot_password");
     }

     public function admin_change_password_post(){
       $email = $this->input->post("email");
       if(!empty($email)){

         $fields = array("id");
         $condition = "email = '".$email."'";
         $check = $this->Common_function_model->getmultiple_tables_records("login_master",$fields,"","","",$condition);

         if(!empty($check)){

           $random_token = $this->Common_function_model->randr(5);
           $random_token = str_replace("+","",$random_token);
           $update_data = array("remembertoken"=>$random_token);
           $condition = "id = ".$check[0]["id"];
           $this->Common_function_model->update("login_master",$update_data,$condition);

           $to = $email;
           $subject = "Forgot Password";

           $condition = "id = ".$check[0]["id"];
           $user_name = $this->Common_function_model->getmultiple_tables_records("login_master",array("id","concat_ws(first_name,last_name) as name","email"),"","","",$condition);

           $actdata["name"] = $user_name[0]["name"];
           $actdata["email"] = $user_name[0]["email"];
           $actdata["loginLink"] = $this->config->item("admin_base_url").'forgot_password/admin_change_password?token='.$random_token;
           // $action_data =

           $message = $this->load->view("email_template/user_forget_password_link",array("actdata"=>$actdata),true);

           $res = sendEmail($to,$subject,$message);

           if($res){
             redirect($this->config->item("admin_base_url")."login?success=1");
             // $this->load->view("admin/login/login",array("message"=>$this->lang->line("mail_sent_success")));
           }
           else{
             redirect($this->config->item("admin_base_url")."login?error=1");
             // $this->load->view("admin/login/forgot_password",array("message"=>$this->lang->line("something_wrong")));
           }
         }
         else{
           redirect($this->config->item("admin_base_url")."login?email_error=1");
           $this->load->view("admin/login/forgot_password",array("message"=>$this->lang->line("email_already_register_with_us")));
         }
       }
     }

     public function admin_change_password_get(){

       $token = $this->input->get("token");

       $condition = "remembertoken = '".$token."'";
       $check = $this->Common_function_model->getmultiple_tables_records("login_master",array("id"),"","","",$condition);

       if(!empty($check)){

          $data["user_id"] = $check[0]["id"];
          $this->load->view("admin/forgot_password/forgot_password",$data);
       }
       else{
         echo "<h3 style='margin:0 auto;width:25%;'><b>URL is not valid or URL expaired use latest mail url.</b></h3>";
       }
     }

     public function update_password_post(){
       $password = $this->input->post("password");
       $confirm_password = $this->input->post("confirm_password");
       $user_id = $this->input->post("user_id");
       $actual_password = $password;
       $condition = "id = ".$user_id;
       $password = $this->Common_function_model->encrypt_script($password);
       $update_data = array("password"=>$password,"actual_password"=>$actual_password,"remembertoken"=>'');
       $this->Common_function_model->update("login_master",$update_data,$condition);

       $this->load->view("admin/forgot_password/password_change_success");

     }

}

