<?php
namespace App\Controllers;
use App\Controllers\BaseController;

class CronController extends BaseController {

	/*public function index()
	{
		echo "test"; exit;
		//redirect('front/index');
	} */
	
    function __construct() {
        
        parent::__construct();
        
        $this->load->model('Common_function_model');
        $this->message_session = $this->session->userdata('message_session');
    }
    /*
    @Description:check 7 eye to eye and 12 refferal
    @Author: Niral Patel
    @Input:userid
    @Output:
    @Date: 18-4-2021*/
    public function check_7eye_to_eye()
    {
    	/*
     			$condition = "l.status = 1  and l.is_deleted != 1 and l.role_type != 2 and (bpt.business_type = 3 or bpt.business_type = 1)";
                $join_tables = array(
                  "login_master as l"  =>  "l.id = bpt.from_user_id",
                  
                );
     			$user_list = $this->Common_function_model->getmultiple_tables_records("business_payment_transaction as bpt",array("l.id","l.first_name","l.last_name","l.email","l.role_type","l.status","l.is_deleted","l.role_type"),$join_tables,"left","",$condition,"","","","","","bpt.from_user_id");
*/
                $condition = "l.status = 1  and l.is_deleted != 1 and l.role_type != 2 and l.role_type != 1";
               
                $user_list = $this->Common_function_model->getmultiple_tables_records("login_master as l",array("l.id","l.first_name","l.last_name","l.email","l.role_type","l.status","l.is_deleted","l.expire_date","l.parent_user"),'',"","",$condition,"","","","","","");

                if(!empty($user_list))
                {
                    foreach ($user_list as $user) {
                        $curmonth = date('n');
                        $curyear = date('Y');
                        $prevmonth = date('n',strtotime("-1 month"));
                        $prevyear = date('Y',strtotime("-1 year"));
                        if($curmonth == '1')
                        {
                            $month = $prevmonth;
                            $year = $prevyear;
                        } 
                        else
                        {
                            $month = $prevmonth;
                            $year = $curyear;
                        }
                         $condition = "user_id = ".$user['id']." and month = ".$curmonth." and year = ".$curyear;
                        $check_wallet = $this->Common_function_model->getmultiple_tables_records("wallat_transaction_history",array("*"),"","","",$condition);
                        pr($check_wallet);
                        if(empty($check_wallet))
                        {
                            
                            //get eye to eye data
                           /* $condition = "status = 1 and business_type = 3 and month = ".$month." and year = ".$year." and (from_user_id = ".$user['id']." or to_user_id = ".$user['id'].")";
                            $eyetoeye = $this->Common_function_model->getmultiple_tables_records("business_payment_transaction",$fields,"","","",$condition);
                            */
                              $fields = array("count(*) as totaleye");  
                             $condition = "brt.is_approved = 2 and bpt.status = 1 and bpt.business_type = 3 and bpt.month = ".$month." and bpt.year = ".$year." and (bpt.from_user_id = ".$user['id']." or bpt.to_user_id = ".$user['id'].")";
                            $join_tables = array(
                              "business_payment_transaction as bpt" =>  "bpt.id = brt.business_payment_id",
                            );
                            $eyetoeye = $this->Common_function_model->getmultiple_tables_records("business_eyetoeye_transaction as brt",$fields,$join_tables,"left","",$condition);
                            pr($eyetoeye);
                            //get reffral data
                            $fields = array("count(*) as totalref");
                            $condition = "status = 1 and business_type = 1 and month = ".$month." and year = ".$year." and from_user_id = ".$user['id'];
                            $businessref = $this->Common_function_model->getmultiple_tables_records("business_payment_transaction",$fields,"","","",$condition);
                            
                            //pr($businessref);
                            //get wallat data
                             $condition1 = "user_id = ".$user['id'];
                            $wallat_user_data = $this->Common_function_model->getmultiple_tables_records("user_income",array("renewal_wallat_amount"),"","","",$condition1,"","","","","","");

                            if($eyetoeye[0]['totaleye'] >= 10/* && $businessref[0]['totalref'] >= 10*/)
                            {
                                //points trasection histrory
                            $user_points = get_points('1','points');
                            $point_data = array(
                                    "point_type_id" => 13,
                                    "user_id" => $user['id'],
                                    "amount"=> '100',
                                    "month"=>$month,
                                    "year"=>$year,
                                    "created_date" => date('Y-m-d H:i:s'),
                                   
                                );

                            $inserted_data = $this->Common_function_model->insert('wallat_transaction_history', $point_data);

                            //update wallat data
                            $wallat_data = array(
                                    "renewal_wallat_amount"=> !empty($wallat_user_data[0]['renewal_wallat_amount'])?$wallat_user_data[0]['renewal_wallat_amount']+100:$wallat_user_data[0]['renewal_wallat_amount'],
                                    "updated_date" => date('Y-m-d H:i:s'),
                                   
                                );

                            $this->Common_function_model->update('user_income', $wallat_data, array('user_id' =>$user['id']));
                            }
                            if($eyetoeye[0]['totaleye'] == 0 /*&& $businessref[0]['totalref'] == 0*/)
                            {
                                //points trasection histrory
                            $user_points = get_points('1','points');
                            $point_data = array(
                                    "point_type_id" => 13,
                                    "user_id" => $user['id'],
                                    "amount"=> '-100',
                                    "month"=>$month,
                                    "year"=>$year,
                                    "created_date" => date('Y-m-d H:i:s'),
                                   
                                );
                            //pr($point_data);
                            $inserted_data = $this->Common_function_model->insert('wallat_transaction_history', $point_data);

                            //update wallat data
                            /*if(!empty($wallat_user_data[0]['renewal_wallat_amount']))
                                {*/
                                $wallat_user_data[0]['renewal_wallat_amount'] = !empty($wallat_user_data[0]['renewal_wallat_amount'])?$wallat_user_data[0]['renewal_wallat_amount']:'0';
                                $wallat_data = array(
                                        "renewal_wallat_amount"=> $wallat_user_data[0]['renewal_wallat_amount']-100,
                                        "updated_date" => date('Y-m-d H:i:s'),
                                       
                                    );
                                //pr($wallat_data);
                                $this->Common_function_model->update('user_income', $wallat_data, array('user_id' =>$user['id']));
                               /* }*/
                            }
                       
                        }
                    }
                }
     		echo 'done';	
    }
   
     /*
    @Description: //if not renewal then auto archive
    @Author: Niral Patel
    @Input:userid
    @Output:
    @Date: 30-4-2021*/
    public function auto_archive()
    {
        
                $condition = "l.status = 1  and l.is_deleted != 1 and l.role_type != 2 and l.role_type != 1 and expire_date < CURDATE()";
               
                $user_list = $this->Common_function_model->getmultiple_tables_records("login_master as l",array("l.id","l.first_name","l.last_name","l.email","l.role_type","l.status","l.is_deleted","l.expire_date","l.parent_user"),'',"","",$condition,"","","","","","");
                
                if(!empty($user_list))
                {
                    foreach ($user_list as $user) {
                        $this->Common_function_model->update_partnership_level($user['id']);
                        //update user data
                        $user_data = array(
                                "status"=> 0,
                                "modified_at" => date('Y-m-d H:i:s'),
                               
                            );

                        $this->Common_function_model->update('login_master', $user_data, array('id' =>$user['id']));
                       
                        $date1 = $user['expire_date'];
                        $date2 = date('Y-m-d');
                        $date1 = new DateTime($date1);
                        $date2 = new DateTime($date2);
                        $interval = $date1->diff($date2);
                        $days = $interval->days;
                        //echo "difference " . $interval->y . " years, " . $interval->m." months, ".$interval->d." days "; 
                        if($days >= 90)
                        {
                            //all the points, percentage and wallet
                            $uicondition = "user_id = ".$user['id'];
                            $uidata["my_points"] = 0;
                            $uidata["total_percentage"] = 0;
                            $uidata["member_percentage"] = 0;
                            $uidata["increase_percentage"] = 0;
                            $uidata["renewal_wallat_amount"] = 0;
                             //update user income
                            $this->Common_function_model->update("user_income", $uidata,$uicondition);
                            //entire heirarchy will be upper heirarchy under
                            $parent_user = $user['parent_user'];
                            //update user data
                            $u_data = array(
                                    "parent_user"=> $user['parent_user'],
                                    "modified_at" => date('Y-m-d H:i:s'),
                                   
                                );
                            $this->Common_function_model->update('login_master', $u_data, array('parent_user' =>$user['id']));
                            $this->Common_function_model->update_bonus_percentage($parent_user);
                            //remove from assign chapter table
                            $this->Common_function_model->delete('assign_chapter_management',array('id' => $user['id']));

                        }

                        }

                }
            echo 'done';    
    }
//team bussiness given points
    public function team_business_given()
    {
        $condition = "l.status = 1  and l.is_deleted != 1 and  l.is_lead = 1 and (l.role_type != 2 or l.role_type != 1)";
                $join_tables = array(
                  "login_master as l"  =>  "l.id = bpt.from_user_id",
                  
                );
                //all user list who is parent
                $user_list = $this->Common_function_model->getmultiple_tables_records("login_master as l",array("l.id","l.first_name","l.last_name","l.email","l.role_type","l.status","l.is_deleted","l.role_type"),"","","",$condition,"","","","","");
                
                if(!empty($user_list))
                {
                    foreach ($user_list as $user) {
                        //user team list
                        $condition = "id = ".$user['id'];
                       
                        $team_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,GetFamilyTree(id) as team"),"","","",$condition,"","","","","");

                        //carray point form user income
                        $condition = "user_id = ".$user['id'];
                        $carray_upoint_val = $this->Common_function_model->getmultiple_tables_records("user_income",array("carray_point_business_given,user_id,bussiness_given_next_id,my_points"),"","","",$condition,"","","","created_date","asc");

                        $carry_id = !empty($carray_upoint_val[0]['bussiness_given_next_id'])?$carray_upoint_val[0]['bussiness_given_next_id']:1;
                        $condition = "point_type_id = 2 and user_id in (".$team_list[0]['team'].") and points_transaction_id > ".$carry_id;

                        $team_point_list = $this->Common_function_model->getmultiple_tables_records("points_transaction_history",array("user_id,user_points,created_date,sum(user_points) as totalpoint"),"","","",$condition,"","","","created_date","asc");

                            if(!empty($team_point_list))
                            {
                                $user_points = get_points('8','points');
                                $point_amount = get_points('8','amount_points');
                                if($team_point_list[0]['totalpoint'] >= $point_amount)
                                {
                                    $count = floor($team_point_list[0]['totalpoint']/$point_amount);
                                    $team_point_list = $this->Common_function_model->getmultiple_tables_records("points_transaction_history",array("points_transaction_id,user_id,user_points,created_date as totalpoint"),"","","",$condition,"","","","created_date","asc");

                                    if(!empty($team_point_list))
                                    {
                                        //$sum = 0;
                                        $sum = !empty($carray_upoint_val[0]['carray_point_business_given'])?$carray_upoint_val[0]['carray_point_business_given']:0;
                                        foreach ($team_point_list as $plist) {

                                            $sum += $plist['user_points'];
                                            if($sum >= $point_amount)
                                            {

                                                $uicondition = "user_id = ".$user['id'];
                                                $uidata["carray_point_business_given"] = $sum - $point_amount;
                                                $uidata["bussiness_given_next_id"] = $plist['points_transaction_id'];
                                                $uidata["my_points"] = $carray_upoint_val[0]['my_points']+$user_points;
                                                
                                                $sum = $uidata["carray_point_business_given"];
                                                
                                                //update user income
                                                $this->Common_function_model->update("user_income", $uidata,$uicondition);
                                                //update to point history
                                                $point_data = array(
                                                    "point_type_id" => 8,
                                                    "user_id" => $user['id'],
                                                    "user_points"=> $user_points,
                                                    "created_date" => date('Y-m-d H:i:s'),
                                                    "created_by"   => $user['id'],
                                                   
                                                );

                                               $point_inserted_data = $this->Common_function_model->insert('points_transaction_history', $point_data);

                                            }
                                        }
                                    }
                                }
                            } 
                        
                    }
                    echo 'done';
                }
    }
    //team bussiness received points
   public function team_business_received()
    {
        $condition = "l.status = 1  and l.is_deleted != 1 and  l.is_lead = 1 and (l.role_type != 2 or l.role_type != 1)";
                $join_tables = array(
                  "login_master as l"  =>  "l.id = bpt.from_user_id",
                  
                );
                //all user list who is parent
                $user_list = $this->Common_function_model->getmultiple_tables_records("login_master as l",array("l.id","l.first_name","l.last_name","l.email","l.role_type","l.status","l.is_deleted","l.role_type"),"","","",$condition,"","","","","");
                
                if(!empty($user_list))
                {
                    foreach ($user_list as $user) {
                      $condition = "id = ".$user['id'];

                      //user team list
                      $team_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,GetFamilyTree(id) as team"),"","","",$condition,"","","","","");

                      //carray point form user income
                      $condition = "user_id = ".$user['id'];
                      $carray_upoint_val = $this->Common_function_model->getmultiple_tables_records("user_income",array("carray_point_business_received,user_id,bussiness_received_next_id,my_points"),"","","",$condition,"","","","created_date","asc");

                      $carry_id = !empty($carray_upoint_val[0]['bussiness_received_next_id'])?$carray_upoint_val[0]['bussiness_received_next_id']:1;
                      $condition = "point_type_id = 3 and user_id in (".$team_list[0]['team'].") and points_transaction_id > ".$carry_id;

                      $team_point_list = $this->Common_function_model->getmultiple_tables_records("points_transaction_history",array("user_id,user_points,created_date,sum(user_points) as totalpoint"),"","","",$condition,"","","","created_date","asc");

                    if(!empty($team_point_list))
                    {
                        $user_points = get_points('9','points');
                        $point_amount = get_points('9','amount_points');
                        if($team_point_list[0]['totalpoint'] >= $point_amount)
                        {
                            $count = floor($team_point_list[0]['totalpoint']/$point_amount);
                            $team_point_list = $this->Common_function_model->getmultiple_tables_records("points_transaction_history",array("points_transaction_id,user_id,user_points,created_date as totalpoint"),"","","",$condition,"","","","created_date","asc");

                            if(!empty($team_point_list))
                            {
                                //$sum = 0;
                                $sum = !empty($carray_upoint_val[0]['carray_point_business_received'])?$carray_upoint_val[0]['carray_point_business_received']:0;
                                foreach ($team_point_list as $plist) {

                                    $sum += $plist['user_points'];
                                    if($sum >= $point_amount)
                                    {

                                        $uicondition = "user_id = ".$user['id'];
                                        $uidata["carray_point_business_received"] = $sum - $point_amount;
                                        $uidata["bussiness_received_next_id"] = $plist['points_transaction_id'];
                                        $uidata["my_points"] = $carray_upoint_val[0]['my_points']+$user_points;
                                        
                                        $sum = $uidata["carray_point_business_received"];
                                        //pr($uidata);
                                        //update user income
                                        $this->Common_function_model->update("user_income", $uidata,$uicondition);
                                        //update to point history
                                        $point_data = array(
                                            "point_type_id" => 9,
                                            "user_id" => $user['id'],
                                            "user_points"=> $user_points,
                                            "created_date" => date('Y-m-d H:i:s'),
                                            "created_by"   => $user['id'],
                                           
                                        );
                                        //pr($point_data);
                                       $point_inserted_data = $this->Common_function_model->insert('points_transaction_history', $point_data);

                                    }
                                }
                            }
                        }
                    } 
                        
                    }
                }
                echo 'done';
    }

 //team refferal given points
   public function team_refferal_given()
    {
        $condition = "l.status = 1  and l.is_deleted != 1 and  l.is_lead = 1 and (l.role_type != 2 or l.role_type != 1)";
                $join_tables = array(
                  "login_master as l"  =>  "l.id = bpt.from_user_id",
                  
                );
                //all user list who is parent
                $user_list = $this->Common_function_model->getmultiple_tables_records("login_master as l",array("l.id","l.first_name","l.last_name","l.email","l.role_type","l.status","l.is_deleted","l.role_type"),"","","",$condition,"","","","","");
                
                if(!empty($user_list))
                {
                    foreach ($user_list as $user) {
                      $condition = "id = ".$user['id'];

                      //user team list
                      $team_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,GetFamilyTree(id) as team"),"","","",$condition,"","","","","");

                      //carray point form user income
                      $condition = "user_id = ".$user['id'];
                      $carray_upoint_val = $this->Common_function_model->getmultiple_tables_records("user_income",array("carray_point_refferal_given,user_id,refferal_given_next_id,my_points"),"","","",$condition,"","","","created_date","asc");

                      $carry_id = !empty($carray_upoint_val[0]['refferal_given_next_id'])?$carray_upoint_val[0]['refferal_given_next_id']:1;
                      $condition = "point_type_id = 4 and user_id in (".$team_list[0]['team'].") and points_transaction_id > ".$carry_id;

                      $team_point_list = $this->Common_function_model->getmultiple_tables_records("points_transaction_history",array("user_id,user_points,created_date,sum(user_points) as totalpoint"),"","","",$condition,"","","","created_date","asc");

                    if(!empty($team_point_list))
                    {
                        $user_points = get_points('11','points');
                        $point_amount = get_points('11','amount_points');
                        if($team_point_list[0]['totalpoint'] >= $point_amount)
                        {
                            $count = floor($team_point_list[0]['totalpoint']/$point_amount);
                            $team_point_list = $this->Common_function_model->getmultiple_tables_records("points_transaction_history",array("points_transaction_id,user_id,user_points,created_date as totalpoint"),"","","",$condition,"","","","created_date","asc");

                            if(!empty($team_point_list))
                            {
                                //$sum = 0;
                                $sum = !empty($carray_upoint_val[0]['carray_point_refferal_given'])?$carray_upoint_val[0]['carray_point_refferal_given']:0;
                                foreach ($team_point_list as $plist) {

                                    $sum += $plist['user_points'];
                                    if($sum >= $point_amount)
                                    {

                                        $uicondition = "user_id = ".$user['id'];
                                        $uidata["carray_point_refferal_given"] = $sum - $point_amount;
                                        $uidata["refferal_given_next_id"] = $plist['points_transaction_id'];
                                        $uidata["my_points"] = $carray_upoint_val[0]['my_points']+$user_points;
                                        
                                        $sum = $uidata["carray_point_refferal_given"];
                                        //pr($uidata);
                                        //update user income
                                        $this->Common_function_model->update("user_income", $uidata,$uicondition);
                                        //update to point history
                                        $point_data = array(
                                            "point_type_id" => 11,
                                            "user_id" => $user['id'],
                                            "user_points"=> $user_points,
                                            "created_date" => date('Y-m-d H:i:s'),
                                            "created_by"   => $user['id'],
                                           
                                        );
                                       // pr($point_data);
                                       $point_inserted_data = $this->Common_function_model->insert('points_transaction_history', $point_data);

                                    }
                                }
                            }
                        }
                    } 
                        
                    }
                }
                echo 'done';
    }
 //team refferal received points
   public function team_refferal_received()
    {
        $condition = "l.status = 1  and l.is_deleted != 1 and  l.is_lead = 1 and (l.role_type != 2 or l.role_type != 1)";
                $join_tables = array(
                  "login_master as l"  =>  "l.id = bpt.from_user_id",
                  
                );
                //all user list who is parent
                $user_list = $this->Common_function_model->getmultiple_tables_records("login_master as l",array("l.id","l.first_name","l.last_name","l.email","l.role_type","l.status","l.is_deleted","l.role_type"),"","","",$condition,"","","","","");
                
                if(!empty($user_list))
                {
                    foreach ($user_list as $user) {
                      $condition = "id = ".$user['id'];

                      //user team list
                      $team_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,GetFamilyTree(id) as team"),"","","",$condition,"","","","","");

                      //carray point form user income
                      $condition = "user_id = ".$user['id'];
                      $carray_upoint_val = $this->Common_function_model->getmultiple_tables_records("user_income",array("carray_point_refferal_received,user_id,refferal_received_next_id,my_points"),"","","",$condition,"","","","created_date","asc");

                      $carry_id = !empty($carray_upoint_val[0]['refferal_received_next_id'])?$carray_upoint_val[0]['refferal_received_next_id']:1;
                      $condition = "point_type_id = 5 and user_id in (".$team_list[0]['team'].") and points_transaction_id > ".$carry_id;

                      $team_point_list = $this->Common_function_model->getmultiple_tables_records("points_transaction_history",array("user_id,user_points,created_date,sum(user_points) as totalpoint"),"","","",$condition,"","","","created_date","asc");

                    if(!empty($team_point_list))
                    {
                        $user_points = get_points('12','points');
                        $point_amount = get_points('12','amount_points');
                        if($team_point_list[0]['totalpoint'] >= $point_amount)
                        {
                            $count = floor($team_point_list[0]['totalpoint']/$point_amount);
                            $team_point_list = $this->Common_function_model->getmultiple_tables_records("points_transaction_history",array("points_transaction_id,user_id,user_points,created_date as totalpoint"),"","","",$condition,"","","","created_date","asc");

                            if(!empty($team_point_list))
                            {
                                //$sum = 0;
                                $sum = !empty($carray_upoint_val[0]['carray_point_refferal_received'])?$carray_upoint_val[0]['carray_point_refferal_received']:0;
                                foreach ($team_point_list as $plist) {

                                    $sum += $plist['user_points'];
                                    if($sum >= $point_amount)
                                    {

                                        $uicondition = "user_id = ".$user['id'];
                                        $uidata["carray_point_refferal_received"] = $sum - $point_amount;
                                        $uidata["refferal_received_next_id"] = $plist['points_transaction_id'];
                                        $uidata["my_points"] = $carray_upoint_val[0]['my_points']+$user_points;
                                        
                                        $sum = $uidata["carray_point_refferal_received"];
                                        //pr($uidata);
                                        //update user income
                                        $this->Common_function_model->update("user_income", $uidata,$uicondition);
                                        //update to point history
                                        $point_data = array(
                                            "point_type_id" => 12,
                                            "user_id" => $user['id'],
                                            "user_points"=> $user_points,
                                            "created_date" => date('Y-m-d H:i:s'),
                                            "created_by"   => $user['id'],
                                           
                                        );
                                        //pr($point_data);
                                       $point_inserted_data = $this->Common_function_model->insert('points_transaction_history', $point_data);

                                    }
                                }
                            }
                        }
                    } 
                        
                    }
                }
                echo 'done';
    }
    //team eye to eye
   public function team_eyetoeye()
    {
        $condition = "l.status = 1  and l.is_deleted != 1 and  l.is_lead = 1 and (l.role_type != 2 or l.role_type != 1)";
                $join_tables = array(
                  "login_master as l"  =>  "l.id = bpt.from_user_id",
                  
                );
                //all user list who is parent
                $user_list = $this->Common_function_model->getmultiple_tables_records("login_master as l",array("l.id","l.first_name","l.last_name","l.email","l.role_type","l.status","l.is_deleted","l.role_type"),"","","",$condition,"","","","","");
                
                if(!empty($user_list))
                {
                    foreach ($user_list as $user) {
                      $condition = "id = ".$user['id'];

                      //user team list
                      $team_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,GetFamilyTree(id) as team"),"","","",$condition,"","","","","");

                      //carray point form user income
                      $condition = "user_id = ".$user['id'];
                      $carray_upoint_val = $this->Common_function_model->getmultiple_tables_records("user_income",array("carray_point_eyetoeye,user_id,eyetieye_next_id,my_points"),"","","",$condition,"","","","created_date","asc");

                      $carry_id = !empty($carray_upoint_val[0]['eyetieye_next_id'])?$carray_upoint_val[0]['eyetieye_next_id']:1;
                      $condition = "point_type_id = 1 and user_id in (".$team_list[0]['team'].") and points_transaction_id > ".$carry_id;

                      $team_point_list = $this->Common_function_model->getmultiple_tables_records("points_transaction_history",array("user_id,user_points,created_date,sum(user_points) as totalpoint"),"","","",$condition,"","","","created_date","asc");

                    if(!empty($team_point_list))
                    {
                        $user_points = get_points('10','points');
                        $point_amount = get_points('10','amount_points');
                        if($team_point_list[0]['totalpoint'] >= $point_amount)
                        {
                            $count = floor($team_point_list[0]['totalpoint']/$point_amount);
                            $team_point_list = $this->Common_function_model->getmultiple_tables_records("points_transaction_history",array("points_transaction_id,user_id,user_points,created_date as totalpoint"),"","","",$condition,"","","","created_date","asc");

                            if(!empty($team_point_list))
                            {
                                //$sum = 0;
                                $sum = !empty($carray_upoint_val[0]['carray_point_eyetoeye'])?$carray_upoint_val[0]['carray_point_eyetoeye']:0;
                                foreach ($team_point_list as $plist) {

                                    $sum += $plist['user_points'];
                                    if($sum >= $point_amount)
                                    {

                                        $uicondition = "user_id = ".$user['id'];
                                        $uidata["carray_point_eyetoeye"] = $sum - $point_amount;
                                        $uidata["eyetieye_next_id"] = $plist['points_transaction_id'];
                                        $uidata["my_points"] = $carray_upoint_val[0]['my_points']+$user_points;
                                        
                                        $sum = $uidata["carray_point_eyetoeye"];
                                        //pr($uidata);
                                        //update user income
                                        $this->Common_function_model->update("user_income", $uidata,$uicondition);
                                        //update to point history
                                        $point_data = array(
                                            "point_type_id" => 10,
                                            "user_id" => $user['id'],
                                            "user_points"=> $user_points,
                                            "created_date" => date('Y-m-d H:i:s'),
                                            "created_by"   => $user['id'],
                                           
                                        );
                                        //pr($point_data);
                                       $point_inserted_data = $this->Common_function_model->insert('points_transaction_history', $point_data);

                                    }
                                }
                            }
                        }
                    } 
                        
                    }
                }
                echo 'done';
    }
    public function add_max_percentage_old()
    {

        $condition = "l.status = 1  and l.is_deleted != 1 and  l.is_lead = 1 and (l.role_type != 2 or l.role_type != 1)";
                $join_tables = array(
                  "login_master as l"  =>  "l.id = bpt.from_user_id",
                  
                );
                //all user list who is parent
                $user_list = $this->Common_function_model->getmultiple_tables_records("login_master as l",array("l.id","l.first_name","l.last_name","l.email","l.role_type","l.status","l.is_deleted","l.role_type"),"","","",$condition,"","","","","");
                
                if(!empty($user_list))
                {
                    foreach ($user_list as $user) {
                      $condition = "id = ".$user['id'];

                      //user team list
                      $team_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,GetFamilyTree(id) as team"),"","","",$condition,"","","","","");

                      //carray point form user income
                      $condition = "user_id = ".$user['id'];
                      $carray_upoint_val = $this->Common_function_model->getmultiple_tables_records("user_income",array("carray_point_max_percentage,user_id,max_percentage_next_id,my_points"),"","","",$condition,"","","","created_date","asc");

                      $carry_id = !empty($carray_upoint_val[0]['max_percentage_next_id'])?$carray_upoint_val[0]['max_percentage_next_id']:1;
                      $condition = "user_id in (".$team_list[0]['team'].") and points_transaction_id > ".$carry_id;

                      $team_point_list = $this->Common_function_model->getmultiple_tables_records("points_transaction_history",array("user_id,user_points,created_date,sum(user_points) as totalpoint"),"","","",$condition,"","","","created_date","asc");

                    if(!empty($team_point_list))
                    {
                        
                         $point_amount = get_setting_percentage('max_percentace_increase_points');
                        if($team_point_list[0]['totalpoint'] >= $point_amount)
                        {
                            $count = floor($team_point_list[0]['totalpoint']/$point_amount);
                            $team_point_list = $this->Common_function_model->getmultiple_tables_records("points_transaction_history",array("points_transaction_id,user_id,user_points,created_date"),"","","",$condition,"","","","created_date","asc");

                            if(!empty($team_point_list))
                            {
                                //$sum = 0;
                                $sum = !empty($carray_upoint_val[0]['carray_point_max_percentage'])?$carray_upoint_val[0]['carray_point_max_percentage']:0;
                                foreach ($team_point_list as $plist) {

                                    $sum += $plist['user_points'];
                                    if($sum >= $point_amount)
                                    {
                                        //GET USER INCOME DATA
                                         $condition = "user_id = ".$user['id'];
                                        $userincreasepoints = $this->Common_function_model->getmultiple_tables_records("user_income",array("user_id,increase_percentage"),"","","",$condition,"","","","created_date","asc");
                                        $team =$team_list[0]['team'];
                                      $team_array = explode(',', $team);
                                       $total_team_member = count( $team_array);
                                        $max_percentage =  get_percentage($total_team_member,'max_percentage');

                                      if($userincreasepoints[0]['increase_percentage'] <= $max_percentage)
                                      {
                                        $uicondition = "user_id = ".$user['id'];
                                        $uidata["carray_point_max_percentage"] = $sum - $point_amount;
                                        $uidata["max_percentage_next_id"] = $plist['points_transaction_id'];
                                        $uidata["increase_percentage"] = $userincreasepoints[0]['increase_percentage']+1;
                                        
                                        $sum = $uidata["carray_point_max_percentage"];
                                        //pr($uidata);
                                        //update user income
                                        $this->Common_function_model->update("user_income", $uidata,$uicondition);
                                     }
                                     else
                                     {
                                        if($userincreasepoints[0]['increase_percentage'] > $max_percentage)
                                        {
                                            $uicondition = "user_id = ".$user['id'];
                                            $uidata["carray_point_max_percentage"] = $sum - $point_amount;
                                            $uidata["max_percentage_next_id"] = $plist['points_transaction_id'];
                                            $uidata["increase_percentage"] = $max_percentage;
                                            
                                            $sum = $uidata["carray_point_max_percentage"];
                                            //pr($uidata);
                                            //update user income
                                            $this->Common_function_model->update("user_income", $uidata,$uicondition);
                                        }
                                        
                                     }
                                        
                                    }
                                }
                            }
                        }
                    } 
                        
                    }
                }
                echo 'done';
    }
    public function add_max_percentage_22_1_2022()
    {

        $point_amount = get_setting_percentage('max_percentace_increase_points');
        $condition = "l.status = 1  and l.is_deleted != 1 and ui.my_points >= ".$point_amount." and (l.role_type != 2 or l.role_type != 1)";
                $join_tables = array(
                  "percentage_chart as pc"  =>  "pc.id = l.partnership_level",
                  "user_income as ui"  =>  "ui.user_id = l.id",
                  
                );
                //all user list who is parent
                $user_list = $this->Common_function_model->getmultiple_tables_records("login_master as l",array("l.id","l.first_name","l.last_name","l.email","l.role_type","l.status","l.is_deleted","l.parent_user","l.role_type","l.partnership_level","pc.max_percentage","ui.user_id","ui.my_points","ui.increase_percentage","ui.redeem_points"),$join_tables,"left","",$condition,"","","","","");
                
                if(!empty($user_list))
                {
                    foreach ($user_list as $user) {
                        $total_team_member = 0;
                       
                        $count = floor($user['my_points']/$point_amount);
                        for($i = 1;$i<=$count;$i++)
                        { 
                            if($user['my_points'] >= $point_amount)
                            {
                                
                                $condition = "user_id = ".$user['id'];
                                $user_income = $this->Common_function_model->getmultiple_tables_records("user_income",array("user_id,my_points,increase_percentage,redeem_points"),"","","",$condition,"","","","created_date","asc");
                                //$max_percentage =  !empty($user['max_percentage'])?$user['max_percentage']:'10';
                                $max_percentage = get_setting_percentage('max_income_percentage');//max percentage
                                if($user['increase_percentage'] < $max_percentage)
                                {

                                    // entry for user
                                   $increase_percentage = get_setting_percentage('increase_percentage');//increse percentage

                                    //add redeemtion history
                                    $rdata["user_id"] = $user['id'];
                                    $rdata["redeem_points"] = $point_amount;
                                    $rdata["percentage_increase"] = $increase_percentage;
                                    $rdata["point_type"] = 'Self';
                                    $rdata["team_user_id"] = $user['id'];
                                    $rdata["created_date"] =date('Y-m-d H:i:s');
                                    //pr($rdata);
                                    $this->Common_function_model->insert("user_point_redemption_history", $rdata);
                                    //add entry for parent
                                    
                                    //update user income
                                    $uicondition = "user_id = ".$user['id'];
                                    
                                    $uidata["my_points"] = $user_income[0]['my_points']-$point_amount;
                                    $uidata["redeem_points"] = $user_income[0]['redeem_points']+$point_amount;
                                    $uidata["increase_percentage"] = $user_income[0]['increase_percentage'] + $increase_percentage;
                                    
                                    //$sum = $uidata["carray_point_max_percentage"];
                                    
                                    //update user income
                                    $this->Common_function_model->update("user_income", $uidata,$uicondition);
                                   
                                }
                                //get parent user
                                 $condition = "status = 1  and is_deleted != 1 and  is_lead = 1 and (role_type != 2 or role_type != 1) and id = ".$user['parent_user'];
                                 $parentData  = $this->Common_function_model->getmultiple_tables_records("login_master",array("id"),"","","",$condition);

                                if(!empty($parentData))
                                {
                                    $condition = "user_id = ".$user['parent_user'];
                                    $user_income_parent = $this->Common_function_model->getmultiple_tables_records("user_income",array("user_id,my_points,increase_percentage,redeem_points"),"","","",$condition,"","","","created_date","asc");
                                    //pr($user_income_parent);
                                    
                                        if($user_income_parent[0]['increase_percentage'] < $max_percentage)
                                        {

                                            // entry for user
                                            $increase_percentage = get_setting_percentage('increase_percentage');//increse percentage
                                            //add redeemtion history
                                            $rpdata["user_id"] = $user['parent_user'];
                                            $rpdata["redeem_points"] = $point_amount;
                                            $rpdata["percentage_increase"] = $increase_percentage;
                                            $rpdata["point_type"] = 'Team';
                                            $rpdata["team_user_id"] = $user['id'];
                                            $rpdata["created_date"] =date('Y-m-d H:i:s');
                                            //pr($rpdata);
                                            $this->Common_function_model->insert("user_point_redemption_history", $rpdata);

                                            //update user income
                                            $uicondition = "user_id = ".$user['parent_user'];
                                            
                                            //$upidata["my_points"] = $user_income_parent[0]['my_points']-$point_amount;
                                            //$upidata["redeem_points"] = $user_income_parent[0]['redeem_points']+$point_amount;

                                            $upidata["increase_percentage"] = $user_income_parent[0]['increase_percentage'] + $increase_percentage;
                                            
                                            $this->Common_function_model->update("user_income", $upidata,$uicondition);
                                        }
                                   
                                }

                            }
                        }

                    }
                }
                echo 'done';
    }
    public function add_max_percentage()
    {

        $point_amount = get_setting_percentage('max_percentace_increase_points');
        $condition = "l.status = 1  and l.is_deleted != 1 and ui.my_points >= ".$point_amount." and (l.role_type != 2 or l.role_type != 1)";
                $join_tables = array(
                  "percentage_chart as pc"  =>  "pc.id = l.partnership_level",
                  "user_income as ui"  =>  "ui.user_id = l.id",
                  
                );
                //all user list who is parent
                $user_list = $this->Common_function_model->getmultiple_tables_records("login_master as l",array("distinct l.id","l.first_name","l.last_name","l.email","l.role_type","l.status","l.is_deleted","l.parent_user","l.role_type","l.partnership_level","pc.max_percentage","ui.user_id","ui.my_points","ui.increase_percentage","ui.redeem_points"),$join_tables,"left","",$condition,"","","","","");

                if(!empty($user_list))
                {
                    foreach ($user_list as $user) {
                        $total_team_member = 0;
                       
                        $count = floor($user['my_points']/$point_amount);
                        for($i = 1;$i<=$count;$i++)
                        { 
                            if($user['my_points'] >= $point_amount)
                            {
                                
                                $condition = "user_id = ".$user['id'];
                                $user_income = $this->Common_function_model->getmultiple_tables_records("user_income",array("user_id,my_points,increase_percentage,redeem_points"),"","","",$condition,"","","","created_date","asc");
                                //$max_percentage =  !empty($user['max_percentage'])?$user['max_percentage']:'10';
                                $max_percentage = get_setting_percentage('max_income_percentage');//max percentage
                                if($user_income[0]['increase_percentage'] < $max_percentage)
                                {

                                    // entry for user
                                   $increase_percentage = get_setting_percentage('increase_percentage');//increse percentage

                                    //add redeemtion history
                                    $rdata["user_id"] = $user['id'];
                                    $rdata["redeem_points"] = $point_amount;
                                    $rdata["percentage_increase"] = $increase_percentage;
                                    $rdata["point_type"] = 'Self';
                                    $rdata["team_user_id"] = $user['id'];
                                    $rdata["created_date"] =date('Y-m-d H:i:s');
                                    //pr($rdata);
                                    $this->Common_function_model->insert("user_point_redemption_history", $rdata);
                                    //add entry for parent
                                    
                                    //update user income
                                    $uicondition = "user_id = ".$user['id'];
                                    
                                    $uidata["my_points"] = $user_income[0]['my_points']-$point_amount;
                                    $uidata["redeem_points"] = $user_income[0]['redeem_points']+$point_amount;
                                    $uidata["increase_percentage"] = $user_income[0]['increase_percentage'] + $increase_percentage;
                                    
                                    //$sum = $uidata["carray_point_max_percentage"];
                                    
                                    //update user income
                                    $this->Common_function_model->update("user_income", $uidata,$uicondition);
                                   
                                }
                                //get parent user
                                 $condition = "status = 1  and is_deleted != 1 and  is_lead = 1 and (role_type != 2 or role_type != 1) and id = ".$user['parent_user'];
                                 $parentData  = $this->Common_function_model->getmultiple_tables_records("login_master",array("id"),"","","",$condition);

                                if(!empty($parentData))
                                {
                                    $condition = "user_id = ".$user['parent_user'];
                                    $user_income_parent = $this->Common_function_model->getmultiple_tables_records("user_income",array("user_id,my_points,increase_percentage,redeem_points"),"","","",$condition,"","","","created_date","asc");
                                    
                                        if(!empty($user_income_parent) && ($user_income_parent[0]['increase_percentage'] < $max_percentage))
                                        {

                                            // entry for user
                                            $increase_percentage = get_setting_percentage('increase_percentage');//increse percentage
                                            //add redeemtion history
                                            $rpdata["user_id"] = $user['parent_user'];
                                            $rpdata["redeem_points"] = $point_amount;
                                            $rpdata["percentage_increase"] = $increase_percentage;
                                            $rpdata["point_type"] = 'Team';
                                            $rpdata["team_user_id"] = $user['id'];
                                            $rpdata["created_date"] =date('Y-m-d H:i:s');
                                            //pr($rpdata);
                                            $this->Common_function_model->insert("user_point_redemption_history", $rpdata);

                                            //update user income
                                            $uicondition = "user_id = ".$user['parent_user'];
                                            
                                            //$upidata["my_points"] = $user_income_parent[0]['my_points']-$point_amount;
                                            //$upidata["redeem_points"] = $user_income_parent[0]['redeem_points']+$point_amount;

                                            $upidata["increase_percentage"] = $user_income_parent[0]['increase_percentage'] + $increase_percentage;
                                            
                                            $this->Common_function_model->update("user_income", $upidata,$uicondition);
                                        }
                                   
                                }

                            }
                        }

                    }
                }
                echo 'done';
    }
    public function add_max_percentage_withmax()
    {

        $condition = "l.status = 1  and l.is_deleted != 1 and  l.is_lead = 1 and (l.role_type != 2 or l.role_type != 1)";
                $join_tables = array(
                  "percentage_chart as pc"  =>  "pc.id = l.partnership_level",
                  
                );
                //all user list who is parent
                $user_list = $this->Common_function_model->getmultiple_tables_records("login_master as l",array("l.id","l.first_name","l.last_name","l.email","l.role_type","l.status","l.is_deleted","l.role_type","l.partnership_level","pc.max_percentage"),$join_tables,"left","",$condition,"","","","","");
                //pr($user_list);
                if(!empty($user_list))
                {
                    foreach ($user_list as $user) {
                        $total_team_member = 0;
                        $condition = "user_id = ".$user['id'];
                        $user_income = $this->Common_function_model->getmultiple_tables_records("user_income",array("user_id,my_points,increase_percentage,redeem_points"),"","","",$condition,"","","","created_date","asc");
                        
                        $point_amount = get_setting_percentage('max_percentace_increase_points');
                        //$user_income[0]['my_points'] = '10000';
                        if(!empty($user_income) && $user_income[0]['my_points'] >= $point_amount)
                        {

                           /* $team =$team_list[0]['team'];
                            $team_array = explode(',', $team);
                            $total_team_member = count( $team_array);*/
                            /*if(!empty($percentage))
                            {
                                
                                foreach ($team_list as $tuser) {
                                    
                                        //count total member
                                        $team = $tuser['id'].','.$tuser['team'];
                                        $team_array = explode(',', $team);
                                        foreach ($team_array as $tid) {

                                        $where = 'is_deleted = 0 and status = 1 and id ='.$tid;
                                         $q_data_all = array(
                                            "table" => 'login_master',
                                            //"fields" => array('id'),
                                            "wherestring" => $where,
                                            "totalrow"  =>  "1"
                                        );

                                           $team_user_data = $this->Common_function_model->getmultiple_tables($q_data_all);
                                          
                                            if(!empty($team_user_data))
                                            {
                                                $total_team_member++;
                                            }
                                        }
                                   
                            }
                            }*/
                            $max_percentage =  !empty($user['max_percentage'])?$user['max_percentage']:'10';
                          
                          if($user_income[0]['increase_percentage'] < $max_percentage)
                          {
                           $increase_percentage = get_setting_percentage('increase_percentage');//increse percentage

                            //add redeemtion history
                            $rdata["user_id"] = $user['id'];
                            $rdata["redeem_points"] = $point_amount;
                            $rdata["percentage_increase"] = $increase_percentage;
                            $rdata["created_date"] =date('Y-m-d H:i:s');

                            $this->Common_function_model->insert("user_point_redemption_history", $rdata);

                            //update user income
                            $uicondition = "user_id = ".$user['id'];
                            
                            $uidata["my_points"] = $user_income[0]['my_points']-$point_amount;
                            $uidata["redeem_points"] = $user_income[0]['redeem_points']+$point_amount;
                            $uidata["increase_percentage"] = $user_income[0]['increase_percentage']+$increase_percentage;
                            
                            //$sum = $uidata["carray_point_max_percentage"];
                            //pr($uidata);
                            //update user income
                            $this->Common_function_model->update("user_income", $uidata,$uicondition);
                         }

                        }
                        
                    }
                }
                echo 'done';
    }
    public function add_partnership_level()
    { //$user_id = '224';
        if(!empty($user_id))
        {
            
            //get parent user
            $condition = "id = ".$user_id;
            $userData = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,type_of_user,parent_user,status,is_deleted"),"","","",$condition,"","","","","");
            if(!empty($userData[0]['parent_user']) && $userData[0]['status'] == 1 && $userData[0]['is_deleted'] == 0)
            {
                $condition = "status = 1 and is_deleted = 0 and parent_user = ".$userData[0]['parent_user'];
               $totalDirectMember = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,status,is_deleted,role_type"),"","","",$condition,"","","","","","","","","1");

                $partnership_level =  get_percentage($totalDirectMember,'id');
                if($partnership_level <= '6')
                {
                    //update parent user id as is_lead
                    $lcondition = "id = ".$userData[0]['parent_user'];
                    $ldata["partnership_level"] = $partnership_level;
                    $this->Common_function_model->update("login_master", $ldata,$lcondition);
                    
                }
                if($partnership_level == '6')
                {
                 
                     //update chaptor mentor user
                    $condition = "is_deleted = 0 and status = 1 and id = ".$userData[0]['parent_user'];
                    $pdata = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,type_of_user,parent_user,status,is_deleted"),"","","",$condition,"","","","","");
                    if(!empty($pdata))
                    {
                         //update chaptor mentor
                        $lcondition = "id = ".$pdata[0]['parent_user'];
                        $ldata["partnership_level"] = '7';
                        $this->Common_function_model->update("login_master", $ldata,$lcondition);

                    }
                    
                    //get parent user list
                    $condition = "id = ".$user_id;
                    $parents_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,type_of_user,GetAncestry(id) as parents"),"","","",$condition,"","","","","");
                    $parents = $user_id.','.$parents_list[0]['parents'];

                    if(!empty($parents))
                    {
                       $parents_user_list = explode(',', $parents);
                       $i = 1;
                       $total_team_member = 0;
                       foreach ($parents_user_list as $puser) 
                       {
                        
                            $condition = "status = 1 and is_deleted = 0 and id = ".$puser;
               
                             $team_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,parent_user,status,is_deleted,GetFamilyTree(id) as team"),"","","",$condition,"","","","","");
                              
                            if(!empty($team_list[0]['team']))
                            {
                                $condition = "partnership_level = 7 and status = 1 and is_deleted = 0 and id in (".$team_list[0]['team'].")";
                                  $team_point_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,parent_user,partnership_level,is_deleted,status"),"","","",$condition,"","","","created_date","asc","","","","1");

                                if($team_point_list >= 3)
                                {
                                    //update parent user id as is_lead
                                    $lcondition = "id = ".$puser;
                                    $ldata["partnership_level"] = '8';
                                    $this->Common_function_model->update("login_master", $ldata,$lcondition);
                                }
                                if($team_point_list >= 7)
                                {
                                    //update parent user id as is_lead
                                    $lcondition = "id = ".$puser;
                                    $ldata["partnership_level"] = '9';
                                    $this->Common_function_model->update("login_master", $ldata,$lcondition);
                                }
                                if($team_point_list >= 14)
                                {
                                    //update parent user id as is_lead
                                    $lcondition = "id = ".$puser;
                                    $ldata["partnership_level"] = '10';
                                    $this->Common_function_model->update("login_master", $ldata,$lcondition);
                                }

                            }
                             
                        }
                    }
                }
            }
        }
    } //end function
    //given income to all parent users as per partner percentagec when as new user
    function update_partnership_level_cron()
    {
        $flag = 2;

        $condition = "l.status = 1  and l.is_deleted != 1 and  l.is_lead = 1 and (l.role_type != 2 or l.role_type != 1)";
                $join_tables = array(
                  "login_master as l"  =>  "l.id = bpt.from_user_id",
                  
                );
                //all user list who is parent
                $user_list = $this->Common_function_model->getmultiple_tables_records("login_master as l",array("l.id","l.first_name","l.last_name","l.email","l.role_type","l.status","l.is_deleted","l.role_type"),"","","",$condition,"","","","","");
                
                if(!empty($user_list))
                {
                    foreach ($user_list as $user) {
                        $total_team_member = 0;
                        $total_team_mentor = 0;
                         $condition = "status = 1 and is_deleted = 0 and parent_user = ".$user['id'];
           
                        $team_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,first_name,status,is_deleted,role_type,GetFamilyTree(id) as team"),"","","",$condition,"","","","","");
                        if($flag == 1)
                        {
                           $condition = "status = 1 and is_deleted = 0 and parent_user = ".$user['id'];
                           $total_team_member = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,status,is_deleted,role_type"),"","","",$condition,"","","","","","","","","1");
                        }
                        if(!empty($team_list))
                        {
                            
                            foreach ($team_list as $tuser) {
                                 /*$role_id = $tuser['role_type'];
                                if(!empty($role_id) && $role_id > 2)
                                { */
                                if($flag == 2)
                                {
                                    //count total member
                                    $team = $tuser['id'].','.$tuser['team'];
                                    $team_array = explode(',', $team);
                                    foreach ($team_array as $tid) {

                                    $where = 'is_deleted = 0 and status = 1 and id ='.$tid;
                                     $q_data_all = array(
                                        "table" => 'login_master',
                                        //"fields" => array('id'),
                                        "wherestring" => $where,
                                        "totalrow"  =>  "1"
                                    );

                                       $team_user_data = $this->Common_function_model->getmultiple_tables($q_data_all);
                                      
                                        if(!empty($team_user_data))
                                        {
                                            $total_team_member++;
                                        }
                                    }
                               }
                              $teamstring = !empty($tuser['team'])?",".$tuser['team']:'';
                              $userslist= $tuser['id'].$teamstring;
                              $condition = "partnership_level = 6 and status = 1 and is_deleted = 0 and id in (".$userslist.")";
                              $team_point_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,parent_user,first_name,partnership_level,chapter_mentor_level,is_deleted,status"),"","","",$condition,"","","","created_date","asc","","","","1");
                             
                              $total_team_mentor += $team_point_list;
                            }
                            //update partnership level
                             $partnership_level =  get_percentage($total_team_member,'id');
                             /*if($partnership_level == 6)
                             {
                                $partnership_level == '5';
                             }*/
                              //update parent user id as is_lead
                              $lcondition = "id = ".$user['id'];
                              $ldata["partnership_level"] = $partnership_level;
                              $this->Common_function_model->update("login_master", $ldata,$lcondition);
                              //update chapter level
                              /*if($total_team_mentor == 0)
                              {
                                  //update parent user id as is_lead
                                  $lcondition = "id = ".$user['id'];
                                  $ldata["chapter_mentor_level"] = '';
                                  $this->Common_function_model->update("login_master", $ldata,$lcondition);
                              }*/
                              
                        }
                        //$this->Common_function_model->update_partnership_level($user['id']);

                    }
                }
                echo 'Done';
    }
    function update_partnership_level_archive($user_id = '',$flag = 2)
    {
        $user_id = '231';
        if(!empty($user_id))
        {
            $total_team_mentor = 0;
           //assign partner percebtage to all parents
            //get parent user list
            $condition = "id = ".$user_id;
            $parents_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,type_of_user,GetAncestry(id) as parents"),"","","",$condition,"","","","","");
            
            $parents = $user_id.','.$parents_list[0]['parents'];
            
            if(!empty($parents))
            {
                   $parents_user_list = explode(',', $parents);
                   $i = 1;
                   $total_team_member = 0;
                   foreach ($parents_user_list as $puser) {
                   
                    $condition = "status = 1 and is_deleted = 0 and parent_user = ".$puser;
           
                    $team_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,first_name,status,is_deleted,role_type,GetFamilyTree(id) as team"),"","","",$condition,"","","","","");

                    if($flag == 1)
                    {
                       $condition = "status = 1 and is_deleted = 0 and parent_user = ".$puser;
                       $total_team_member = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,status,is_deleted,role_type"),"","","",$condition,"","","","","","","","","1");
                    }
                    if(!empty($team_list))
                    {
                        
                        foreach ($team_list as $tuser) {
                             /*$role_id = $tuser['role_type'];
                            if(!empty($role_id) && $role_id > 2)
                            { */
                            if($flag == 2)
                            {
                                //count total member
                                $team = $tuser['id'].','.$tuser['team'];
                                $team_array = explode(',', $team);
                                foreach ($team_array as $tid) {

                                $where = 'is_deleted = 0 and status = 1 and id ='.$tid;
                                 $q_data_all = array(
                                    "table" => 'login_master',
                                    //"fields" => array('id'),
                                    "wherestring" => $where,
                                    "totalrow"  =>  "1"
                                );

                                   $team_user_data = $this->Common_function_model->getmultiple_tables($q_data_all);
                                  
                                    if(!empty($team_user_data))
                                    {
                                        $total_team_member++;
                                    }
                                }
                           }
                          $teamstring = !empty($tuser['team'])?",".$tuser['team']:'';
                          $userslist= $tuser['id'].$teamstring;
                          $condition = "partnership_level = 6 and status = 1 and is_deleted = 0 and id in (".$userslist.")";
                          $team_point_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,parent_user,first_name,partnership_level,chapter_mentor_level,is_deleted,status"),"","","",$condition,"","","","created_date","asc","","","","1");
                         
                          $total_team_mentor += $team_point_list;
                        }
                        //update partnership level
                         $partnership_level =  get_percentage($total_team_member,'id');
                         /*if($partnership_level == 6)
                             {
                                $partnership_level == '5';
                             }*/
                          //update parent user id as is_lead
                          $lcondition = "id = ".$puser;
                          $ldata["partnership_level"] = $partnership_level;
                          $this->Common_function_model->update("login_master", $ldata,$lcondition);
                          //update chapter level
                          /*if($total_team_mentor == 0)
                          {
                              //update parent user id as is_lead
                              $lcondition = "id = ".$puser;
                              $ldata["chapter_mentor_level"] = '';
                              $this->Common_function_model->update("login_master", $ldata,$lcondition);
                          }*/
                          
                    }

                    $i++;
               }
            }
        } 
    }
     function parent_user_income_test()
    {
        //$user_id = '985';
        //$subscription_amount_paid = '1';
        if(!empty($subscription_amount_paid) && $subscription_amount_paid == 1)
        {
           //assign partner percebtage to all parents
            //get parent user list
            $condition = "id = ".$user_id;
            $parents_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,type_of_user,GetAncestry(id) as parents,city_id"),"","","",$condition,"","","","","");
            $type_of_user =$parents_list[0]['type_of_user'];

            if(!empty($parents_list[0]['city_id']))
            {
                $match = array('id' => $parents_list[0]['city_id']);
                $sq_data_all = array
                (
                    "table" => "city_management",
                    "condition" => $match
                );
                $city_result = $this->Common_function_model->getmultiple_tables($sq_data_all);
                if(!empty((int)$city_result[0]['membership_rate']))
                {
                    $sub_amt = $city_result[0]['membership_rate'];
                }
                else
                {
                    //get subscription amont
                    $condition = "id = ".$type_of_user;
                    $subscriptionamt = $this->Common_function_model->getmultiple_tables_records("user_type",array("id,user_type,subscription_amount"),"","","",$condition,"","","","","");
                    $sub_amt = !empty($subscriptionamt[0]['subscription_amount'])?$subscriptionamt[0]['subscription_amount']:'10000';
                }
            }
            else
            {
                 //get subscription amont
                $condition = "id = ".$type_of_user;
                $subscriptionamt = $this->Common_function_model->getmultiple_tables_records("user_type",array("id,user_type,subscription_amount"),"","","",$condition,"","","","","");
                $sub_amt = !empty($subscriptionamt[0]['subscription_amount'])?$subscriptionamt[0]['subscription_amount']:'10000';
            }

            $parents =$parents_list[0]['parents'];
            
            if(!empty($parents))
            {
               $parents_user_list = explode(',', $parents);
               $i = 1;
               $total_team_member = 0;
               foreach ($parents_user_list as $puser) {
                echo '-----------------------<br>$i=>'.$i;
                pr($puser);
                $condition = "status = 1 and is_deleted = 0 and id = ".$puser;
       
                $udata = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,status,is_deleted,role_type"),"","","",$condition,"","","","","");
                 //pr($udata);
                 
                       $condition = "status = 1 and is_deleted = 0 and parent_user = ".$puser;
                       $total_team_member = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,status,is_deleted,role_type"),"","","",$condition,"","","","","","","","","1");
                      //$team = $team_list[0]['team'];
                      //$team_array = explode(',', $team);
                      /*foreach ($team_array as $tid) {
                       
                      $where = 'is_deleted = 0 and status = 1 and id ='.$tid;
                         $q_data_all = array(
                            "table" => 'login_master',
                            //"fields" => array('id'),
                            "wherestring" => $where,
                            "totalrow"  =>  "1"
                        );
                        
                           $team_user_data = $this->Common_function_model->getmultiple_tables($q_data_all);
                          
                            if(!empty($team_user_data))
                            {
                                $total_team_member++;
                            }
                      }*/

                      $partner_percentage =  get_percentage($total_team_member,'partner');
                      $bonus_percentage =  get_percentage($total_team_member,'bonus');

                      //GET USER INCOME DATA
                      $condition = "user_id = ".$puser;
                      $userpoints = $this->Common_function_model->getmultiple_tables_records("user_income",array("user_id,total_income,increase_percentage"),"","","",$condition,"","","","created_date","asc");
                      $u_increase_per = !empty($userpoints[0]['increase_percentage'])?$userpoints[0]['increase_percentage']:0;
                      //update partner percentage
                      $total_percenbtage = $partner_percentage+$bonus_percentage;
                      //calculate percentage

                      if($i == 1)
                      {
                      $bonus_income = ($sub_amt * ($total_percenbtage+$u_increase_per))/100;
                      $percentage = $total_percenbtage+$u_increase_per;
                      }
                      else
                      {
                      if($i == 2)
                      {
                      $percentage = 10/2;
                      }
                      else
                      {
                      $percentage = $percentage/2;
                      }

                      $bonus_income = ($sub_amt * $percentage)/100;

                      }
                      echo '<br>$percentage=>'.$percentage;
                     // echo '<br>round($bonus_income,2=>'.round($bonus_income,2);
                if(!empty($udata))
                {
                    $role_id = $udata[0]['role_type'];
                    if(!empty($role_id) && $role_id > 2)
                    {      
                      //insert user income history
                      $income_history = array(
                        "user_id"=> $user_id,
                        "total_percentage" =>floatval($percentage),
                        "member_percentage"=>$partner_percentage,
                        "bonus_percentage"=>$bonus_percentage,
                        "fees"=> $sub_amt,
                        "user_income"=> round($bonus_income,2),
                        "created_date" => date('Y-m-d H:i:s'),
                        "created_by"   => $puser,

                      );
                      //pr($income_history);
                      //$this->Common_function_model->insert('user_income_history', $income_history);
                      //update user income
                      $user_income_data = array(
                        "user_id"=> $puser,
                        "total_percentage" =>$total_percenbtage,
                        "member_percentage"=>$partner_percentage,
                        "bonus_percentage"=>$bonus_percentage,
                        "total_income"=> !empty($userpoints[0]['total_income'])?$userpoints[0]['total_income']+round($bonus_income,2):'0',
                      );
                      //pr($user_income_data);
                      //$this->Common_function_model->update('user_income', $user_income_data,array('user_id'=>$puser));
                     
                    }
                }
                $i++;
               }
            }
        } 
    }
    function team_business_given_test()
    {
        $from_user_id = '1173';
        $business_payment_id = '114';
        if(!empty($from_user_id))
        {
            $condition = "id = ".$from_user_id;
            $parents_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,GetAncestry(id) as parents"),"","","",$condition,"","","","","");

            $parents =$parents_list[0]['id'].','.$parents_list[0]['parents'];
            
            if(!empty($parents))
            {
                $parents_user_list = explode(',', $parents);
                $i = 1;
                foreach ($parents_user_list as $puser_id) 
                {
                    //user team list
                    $condition = "id = ".$puser_id;
                    $team_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,status,is_deleted,role_type,GetFamilyTree(id) as team"),"","","",$condition,"","","","","");

                    if(!empty($team_list[0]['team']) && $team_list[0]['status'] == 1 && $team_list[0]['is_deleted'] == 0)
                    {
                        $role_id = $team_list[0]['role_type'];
                        if(!empty($role_id) && $role_id > 2)
                        { 

                            //carray point form user income
                            $condition = "user_id = ".$puser_id;
                            $carray_upoint_val = $this->Common_function_model->getmultiple_tables_records("user_income",array("carray_point_business_given,user_id,bussiness_given_next_id,my_points"),"","","",$condition,"","","","created_date","asc");

                            $carry_id = !empty($carray_upoint_val[0]['bussiness_given_next_id'])?$carray_upoint_val[0]['bussiness_given_next_id']:1;
                            $condition = "point_type_id = 2 and user_id in (".$team_list[0]['team'].") and points_transaction_id > ".$carry_id;

                            $team_point_sum = $this->Common_function_model->getmultiple_tables_records("points_transaction_history",array("user_id,user_points,created_date,sum(user_points) as totalpoint"),"","","",$condition,"","","","created_date","asc");
                            lq();
                            pr($team_point_sum);
                            if(!empty($team_point_sum))
                            {
                            $user_points = get_points('8','points');
                            $point_amount = get_points('8','amount_points');
                            if($team_point_sum[0]['totalpoint'] >= $point_amount)
                            {
                              $count = floor($team_point_sum[0]['totalpoint']/$point_amount);
                              $team_point_list = $this->Common_function_model->getmultiple_tables_records("points_transaction_history",array("points_transaction_id,user_id,user_points,created_date as totalpoint"),"","","",$condition,"","","","created_date","asc");

                                  if(!empty($team_point_list))
                                  {
                                  //$sum = 0;
                                    $sum = !empty($carray_upoint_val[0]['carray_point_business_given'])?$carray_upoint_val[0]['carray_point_business_given']:0;
                                    foreach ($team_point_list as $plist) {

                                    $sum += $plist['user_points'];
                                    if($sum >= $point_amount)
                                    {

                                        $uicondition = "user_id = ".$puser_id;
                                        $uidata["carray_point_business_given"] = $sum - $point_amount;
                                        $uidata["bussiness_given_next_id"] = $plist['points_transaction_id'];
                                        $uidata["my_points"] = $carray_upoint_val[0]['my_points']+$user_points;
                                        
                                        $sum = $uidata["carray_point_business_given"];
                                        
                                        //update user income
                                       // $this->Common_function_model->update("user_income", $uidata,$uicondition);
                                        //update to point history
                                        $point_data = array(
                                            "point_type_id" => 8,
                                            "user_id" => $puser_id,
                                            "business_payment_id" => $business_payment_id,
                                            "user_points"=> $user_points,
                                            "created_date" => date('Y-m-d H:i:s'),
                                            "created_by"   => $puser_id,
                                           
                                        );

                                       $point_inserted_data = $this->Common_function_model->insert('points_transaction_history', $point_data);

                                    }
                                  }
                              }
                            }
                            } 
                        }
                    } 
                }
            }
        }
    }
    /*
    @Description: Every 1000 points user and his parent get 10 points
    @Author: Niral Patel
    @Input:userid
    @Output:
    @Date: 1-6-2021*/
    function user_n_parent_user_point()
    {
        $user_id = '989';
        if(!empty($user_id))
        {
            $condition = "user_id = ".$user_id;
            $join_tables = array(
                  "login_master as l"  =>  "l.id = u.user_id",
                  
                );
            $userpoint = $this->Common_function_model->getmultiple_tables_records("user_income as u",array(",u.my_points,u.point_counter,l.parent_user"),$join_tables,"left","",$condition,"","","","","");
            if(!empty($userpoint) && !empty($userpoint[0]['my_points']))
            {
                $user_check_point = get_points('15','amount_points'); // 1000
                $user_point = get_points('15','points'); // 10 points
                $point_amount = get_setting_percentage('max_percentace_increase_points'); //10000

                $max_counter = $point_amount/$user_check_point;

               $reset_counter = floor($userpoint[0]['my_points']/$user_check_point);
               $point_counter = $userpoint[0]['point_counter'];

                $updated_points = $userpoint[0]['my_points'];
                $updated_pointer = $userpoint[0]['point_counter'];
                if(!empty($reset_counter) && ($point_counter <= $reset_counter))
                {
                    $total_counter = $reset_counter - $point_counter;
                    for($j=1;$j<=$total_counter;$j++)
                    {
                        $updated_points = $updated_points + $user_point;
                        $updated_pointer = $updated_pointer + 1;

                        //update to point history
                        $point_data = array(
                          "point_type_id" => 15,
                          "user_id" => $user_id,
                          "user_points"=> $user_point,
                          "created_date" => date('Y-m-d H:i:s'),
                          "created_by"   => $user_id,

                        );
                        //pr($point_data);
                        $this->Common_function_model->insert('points_transaction_history', $point_data);
                        if(!empty($userpoint[0]['parent_user']))
                        {
                            //get parent point
                            $condition = "user_id = ".$userpoint[0]['parent_user'];
                            $puserpoint = $this->Common_function_model->getmultiple_tables_records("user_income",array("point_counter,my_points"),"","","",$condition,"","","","created_date","asc");
                            //give point to parent
                            $uicondition = "user_id = ".$userpoint[0]['parent_user'];
                                           
                            $uidata["my_points"] = $puserpoint[0]['my_points']+$user_point;

                            //update user income
                            $this->Common_function_model->update("user_income", $uidata,$uicondition);
                            //update to point history
                            $point_data = array(
                              "point_type_id" => 15,
                              "user_id" => $user_id,
                              "user_points"=> $user_point,
                              "created_date" => date('Y-m-d H:i:s'),
                              "created_by"   => $userpoint[0]['parent_user'],

                            );
                             //pr($point_data);
                            $this->Common_function_model->insert('points_transaction_history', $point_data);
                        }
                    
                    }
                     $uicondition = "user_id = ".$user_id;
                       
                    $uidata["my_points"] = $updated_points;
                    $uidata["point_counter"] = $updated_pointer;

                    //update user income
                    $this->Common_function_model->update("user_income", $uidata,$uicondition);
                    // pr($point_data);
                    //$point_inserted_data = $this->Common_function_model->insert('points_transaction_history', $point_data);
                    $condition = "id = ".$user_id;

                    $parents_list = $this->Common_function_model->getmultiple_tables_records("login_master",array("id,GetAncestry(id) as parents"),"","","",$condition,"","","","","");

                    $parents = $parents_list[0]['parents'];

                    if(!empty($parents))
                    {
                       
                        $i = 1;
                        $parents_user_list = explode(',',$parents);
                        foreach ($parents_user_list as $puser_id) 
                        {
                            $condition = "user_id = ".$puser_id;
                            $join_tables = array(
                              "login_master as l"  =>  "l.id = u.user_id",
                              
                            );
                            $parentuserpoint_data = $this->Common_function_model->getmultiple_tables_records("user_income as u",array("u.my_points,u.point_counter,l.parent_user"),$join_tables,"left","",$condition,"","","","","");
                            $parentuserpoint_data[0]['my_points'] = !empty($parentuserpoint_data[0]['my_points'])?$parentuserpoint_data[0]['my_points']:0;
                            $parentuserpoint_data[0]['point_counter'] = !empty($parentuserpoint_data[0]['point_counter'])?$parentuserpoint_data[0]['point_counter']:0;
                            $parent_reset_counter = floor($parentuserpoint_data[0]['my_points']/$user_check_point);
                            $parent_point_counter = $parentuserpoint_data[0]['point_counter'];

                            if(!empty($parent_reset_counter) && ($parent_point_counter <= $parent_reset_counter))
                            {
                                $total_parent_counter = $parent_reset_counter - $parent_point_counter;
                                for($j=1;$j<=$total_parent_counter;$j++)
                                {
                                  
                                    $condition = "user_id = ".$puser_id;
                                    $join_tables = array(
                                          "login_master as l"  =>  "l.id = u.user_id",
                                          
                                        );
                                    $pauserpoint = $this->Common_function_model->getmultiple_tables_records("user_income as u",array(",u.my_points,u.point_counter,l.parent_user"),$join_tables,"left","",$condition,"","","","","");

                                     $uicondition = "user_id = ".$puser_id;
                                       $uidata["user_id"] =$puser_id;
                                        $uidata["my_points"] = $pauserpoint[0]['my_points'] + $user_point;
                                        $uidata["point_counter"] = $pauserpoint[0]['point_counter'] +1;
                                        //update user income
                                        $this->Common_function_model->update("user_income", $uidata,$uicondition);

                                    //update to point history
                                    $point_data = array(
                                      "point_type_id" => 15,
                                      "user_id" => $puser_id,
                                      "user_points"=> $user_point,
                                      "created_date" => date('Y-m-d H:i:s'),
                                      "created_by"   => $puser_id,

                                    );
                                    //pr($point_data);
                                    $this->Common_function_model->insert('points_transaction_history', $point_data);

                                    if(!empty($parentuserpoint_data[0]['parent_user']))
                                    {
                                        //get parent point
                                        $condition = "user_id = ".$parentuserpoint_data[0]['parent_user'];
                                        $puserpoint = $this->Common_function_model->getmultiple_tables_records("user_income",array(",my_points"),"","","",$condition,"","","","created_date","asc");
                                        //give point to parent
                                        $uicondition = "user_id = ".$parentuserpoint_data[0]['parent_user'];
                                                       
                                        $uidata["my_points"] = $puserpoint[0]['my_points']+$user_point;
                                        //-----------------------------------------------------------------------
                                        //update user income
                                        $this->Common_function_model->update("user_income", $uidata,$uicondition);
                                        //update to point history
                                        $point_data = array(
                                          "point_type_id" => 15,
                                          "user_id" => $user_id,
                                          "user_points"=> $user_point,
                                          "created_date" => date('Y-m-d H:i:s'),
                                          "created_by"   => $parentuserpoint_data[0]['parent_user']
                                        );
                                        $this->Common_function_model->insert('points_transaction_history', $point_data);
                                    }
                                }
                               
                            } 
                            else{
                                 echo 'Stop';
                                break;
                            }   
                            $i++;
                        }
                    }
                }
            }
            echo 'done';
           
        }
    }
    function test_cron()
    {

        $u_data = array(
            "unique_code"=> 'kweahe0007',
            "modified_at" => date('Y-m-d H:i:s'),
           
        );
    $this->Common_function_model->update('login_master', $u_data, array('id' =>'7'));
    }
    /*
    @Description:create uniquecode for all user
    @Author: Niral Patel
    @Input:userid
    @Output:
    @Date: 18-9-2021*/
     public function create_unique_code()
    {
        
                $condition = "l.status = 1  and l.is_deleted != 1 and l.role_type != 2 and l.role_type != 1 and expire_date < CURDATE()";
               
                $user_list = $this->Common_function_model->getmultiple_tables_records("login_master as l",array("l.id","l.first_name","l.last_name","l.email","l.role_type","l.status","l.is_deleted","l.expire_date","l.parent_user","l.city_id","l.type_of_user"),'',"","","","","","","","","");
                
                if(!empty($user_list))
                {
                    foreach ($user_list as $user) {
                        $cityid = $user['city_id'];
                       if(!empty($cityid))
                        {
                             //get subscription amont
                            $condition = "id = ".$user["type_of_user"];
                            $userprefix = $this->Common_function_model->getmultiple_tables_records("user_type",array("id,user_type,subscription_amount,prefix"),"","","",$condition,"","","","","");
                            $prefix = !empty($userprefix[0]['prefix'])?$userprefix[0]['prefix']:'';
                            $condition = "id = ".$cityid;
                            $citydata = $this->Common_function_model->getmultiple_tables_records("city_management",array("city_name,short_name"),"","","",$condition,"","","","","");
                            $ccode = substr($citydata[0]['city_name'], 0, 3);
                            $unique_code = $prefix.strtolower($ccode).'000'.$inserted_data;
                            //update to db
                            $lcondition = "id = ".$user['id'];
                            $ldata["unique_code"] = $unique_code;
                            $this->Common_function_model->update("login_master", $ldata,$lcondition);
                        }

                        }

                }
            echo 'done';    
    }
    /*
    @Description:create uniquecode for all user
    @Author: Niral Patel
    @Input:userid
    @Output:
    @Date: 25-1-2022*/
    //send 7 day email
    public function sendPaymentRemainder(){

        $users = $this->Common_function_model->getAllPaymentRemainderUser ();
        //prd($users);
        foreach ($users as $key => $value) {

            if($value->days == 2 || $value->days == 5 || $value->days == 7)
            {
                $email_subject = 'Payment Remainder';
                
                $user_detail['first_name'] = $value->first_name;
                $user_detail['last_name'] = $value->last_name;
                $user_detail['expire_date'] = $value->expire_date;
               $message = $this->load->view("email_template/user_payment_reminder",array("user_detail"=>$user_detail),true);
                sendEmail($value->email,$email_subject,$message);            
            }
            
            //$this->Common_function_model->send_email($value->email,$email_subject,$message);
        }
    }
    public function connect_partner()
    {
        
        $data = $this->input->get();
        $email = $data['email'];
        if(!empty($email))
        {
            $field = array('id', 'first_name','role_type','last_name','email', 'status','profile_photo','password,actual_password');
                //$match = array('email' => $email, 'password' => $password,"status"  =>  1,'is_deleted'=>0);
                $where = 'email = "'.$email.'"';
             $sq_data_all = array(
                "table" => 'login_master',
                "fields" => $field,
                "wherestring" => $where
               );

            $udata = $this->Common_function_model->getmultiple_tables($sq_data_all);
            //echo $udata[0]['password'];
            //echo $this->Common_function_model->decrypt_script($udata[0]['password']);
            echo $udata[0]['actual_password'];
        }
        else
        {
            echo 'Add email';
        }

    }
  } //end class

