<?php

if(!empty($editRecord))
{
		$flag = "View";
}
$url = $this->config->item('admin_base_url').'user_management/insert_data';
?>

<form data-parsley-validate novalidate autocomplete="off" action="<?php echo $url ?>" enctype="multipart/form-data" method="post" class="user_management_form" id="dataform">
    <div class="content-page">
        <!-- Start content -->
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="page-title-box">
                            <h4 class="page-title"><?=$flag?> <?php echo $this->lang->line('user')?>- <?=$editRecord[0]['unique_code']?></h4>
                            <ol class="breadcrumb p-0 m-0">
                                    <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>"><?php echo $this->lang->line('dashboard')?></a></li>
                                    <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'user_management'; ?>"><?php echo $this->lang->line('user_management')?></a></li>
                                    <li class="breadcrumb-item active"><?=$flag?> <?php echo $this->lang->line('user')?> </li>
                            </ol>
                        </div>
                    </div>

                    <div class="col-lg-9">
                        <div class="card-box">
                            <h3>Personal Details</h3>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="userName"><?php echo $this->lang->line('first_name')?> :</label>
                                        <div>
                                        <?php if(!empty($editRecord)) echo $editRecord[0]['first_name']; ?>
                                        </div>
                                    </div>
                                </div>

                                <input type="hidden" name="user_id" class="user_id" value="<?php if(!empty($editRecord)) echo $editRecord[0]['id']; ?>">

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="lastName"><?php echo $this->lang->line('last_name')?> :</label>
                                        <div>
                                        <?php if(!empty($editRecord)) echo $editRecord[0]['last_name']; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                             <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="address"><?php echo $this->lang->line('address')?> : </label>
                                        <div>
                                       <?php if(!empty($editRecord)) echo $editRecord[0]['address']; ?>
                                        </div>
                                    </div>
                                </div>
                              
                            </div>

                            <div class="row">
                                  <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('country_name')?> </label>
                                        <select id="country_name" name="country" class="form-control country user_listing" tabindex="4" required>
                                            <option value=""><?php echo $this->lang->line('select_country_name')?></option>
                                            <?php if(!empty($country)){
                                              foreach($country as $val){
                                                ?>
                                                <option value="<?php echo $val['id']; ?>" <?php if(!empty($editRecord) && $editRecord[0]['country_id'] == $val['id']) echo 'selected'; ?>><?php echo ucwords($val['country_name']); ?></option>
                                                <?php
                                              }
                                            } ?>
                                        </select>
                                        <div class="error hidden country_error"><?php echo $this->lang->line('please_select_country_name')?></div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('state_name')?> </label>
                                        <select id="heard" name="state" class="form-control state user_listing" tabindex="13" >
                                            
                                            <?php if(!empty($state)){
                                              foreach($state as $val){
                                                ?>
                                                <option value="<?php echo $val['id']; ?>" <?php if(!empty($editRecord) && $editRecord[0]['state_id'] == $val['id']) echo 'selected'; ?>><?php echo ucwords($val['state_name']); ?></option>
                                                <?php
                                              }
                                            } ?>
                                        </select>
                                        <div class="error hidden state_error"><?php echo $this->lang->line('please_select_state_name')?></div>
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('city_name')?> </label>
                                        <select id="heard" name="city" class="form-control city citycls user_listing" tabindex="14" >
                                            
                                            <?php if(!empty($city)){
                                              foreach($city as $val){
                                                ?>
                                                <option value="<?php echo $val['id']; ?>" <?php if(!empty($editRecord) && $editRecord[0]['city_id'] == $val['id']) echo 'selected'; ?>><?php echo ucwords($val['city_name']); ?></option>
                                                <?php
                                              }
                                            } ?>
                                        </select>
                                        <div class="error hidden city_error"><?php echo $this->lang->line('please_select_city_name')?></div>
                                    </div>
                                </div>
                                 <!-- <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('district_name')?> </label>
                                        <select id="heard" name="district" class="form-control district districtcls user_listing" tabindex="6" required>
                                            <option value=""><?php echo $this->lang->line('select_district_name')?></option>
                                            <?php if(!empty($district)){
                                              foreach($district as $val){
                                                ?>
                                                <option value="<?php echo $val['id']; ?>" <?php if(!empty($editRecord) && $editRecord[0]['district_id'] == $val['id']) echo 'selected'; ?>><?php echo ucwords($val['district_name']); ?></option>
                                                <?php
                                              }
                                            } ?>
                                        </select>
                                        <div class="error hidden district_error"><?php echo $this->lang->line('please_select_district_name')?></div>
                                    </div>
                                </div> -->
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('area_name')?> </label>
                                        <select id="heard" name="area" class="form-control area areacls user_listing" tabindex="14" >
                                            
                                            <?php if(!empty($area)){
                                              foreach($area as $val){
                                                ?>
                                                <option value="<?php echo $val['id']; ?>" <?php if(!empty($editRecord) && $editRecord[0]['area_id'] == $val['id']) echo 'selected'; ?>><?php echo ucwords($val['area_name']); ?></option>
                                                <?php
                                              }
                                            } ?>
                                        </select>
                                        <div class="error hidden area_error"><?php echo $this->lang->line('please_select_area_name')?></div>
                                    </div>
                                </div>

                                
                            </div>
                            <div class="row">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="postcode"><?php echo $this->lang->line('postcode')?> </label>
                                        <div>
                                        <?php if(!empty($editRecord)) echo $editRecord[0]['postcode']; ?>

</div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="house_no"><?php echo $this->lang->line('house_no')?> </label>
                                        <div>
                                        <?php if(!empty($editRecord)) echo $editRecord[0]['house_no']; ?>

</div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="landmark"><?php echo $this->lang->line('landmark')?> </label>
                                        <div>
                                        <?php if(!empty($editRecord)) echo $editRecord[0]['landmark']; ?>

</div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="pan_number"><?php echo $this->lang->line('pan_number')?></label>
                                        <div>
                                        <?php if(!empty($editRecord)) echo $editRecord[0]['pan_number']; ?>

</div>
                                    </div>
                                </div>
                                
                                
                            </div>
                            <div class="row">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="dob"><?php echo $this->lang->line('date_of_birth')?></label>
                                        <div>
                                        <?php if(!empty($editRecord)) echo (!empty($editRecord[0]['dob'])?date("d-m-Y",strtotime($editRecord[0]['dob'])):NULL); ?>
                                    </div>
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="anni"><?php echo $this->lang->line('anniversary_date')?></label>
                                        <div>
                                        <?php if(!empty($editRecord)) echo (!empty($editRecord[0]['anniversary_date'])?date("d-m-Y",strtotime($editRecord[0]['anniversary_date'])):NULL); ?>
                                    </div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="join_date"><?php echo $this->lang->line('date_of_joining')?></label>
                                        <div>
                                        <?php if(!empty($editRecord)) echo date("d-m-Y",strtotime($editRecord[0]['join_date'])); ?>
                                    </div>  
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="expire_date"><?php echo $this->lang->line('expire_date')?></label>
                                        <div>
                                        <?php 
                                        if(!empty($editRecord)  && $editRecord[0]['expire_date'] !==
                                         '' && $editRecord[0]['expire_date'] !== '1970-01-01')
                                            echo date("d-m-Y",strtotime($editRecord[0]['expire_date']));
                                        else echo "";
                                         ?>
                                         </div>
                                    </div>
                                </div>


                                
                            </div>
                            <h3>Contact Details</h3>
                             <div class="row">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="mobile"><?php echo $this->lang->line('primary_mobile_number')?> 
                                        </label>
                                        <div>
                                        <?php if(!empty($editRecord)) echo $editRecord[0]['mobile_primary']; ?>
                                    </div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="mobile"><?php echo $this->lang->line('secondary_mobile_number')?></label>
                                        <div>
                                        <?php if(!empty($editRecord)) echo $editRecord[0]['mobile_secondary']; ?>

</div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="office_phone"><?php echo $this->lang->line('office_phone')?></label>
                                        <div>
                                        <?php if(!empty($editRecord)) echo $editRecord[0]['office_phone']; ?>
                                    </div>

                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="residence_phone"><?php echo $this->lang->line('residence_phone')?></label>
                                        <div>
                                        <?php if(!empty($editRecord)) echo $editRecord[0]['residence_phone']; ?>
                                    </div>

                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="emailAddress"><?php echo $this->lang->line('email_address')?> 
                                        </label>
                                        <div>
                                        <?php if(!empty($editRecord)) echo $editRecord[0]['email']; ?>
                                    </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="website"><?php echo $this->lang->line('website')?> 
                                        </label>
                                        <div>
                                        <?php if(!empty($editRecord)) echo $editRecord[0]['website']; ?>
                                    </div>
                                        
                                    </div>
                                </div>
                                
                            </div>

                            <h3>System Detail</h3>
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="ourTeam">Our Team</label>
                                        <select id="our_team" tabindex="5" name="our_team" class="form-control user_listing" >
                                            <option value="0" <?php if(!empty($editRecord[0]['our_team']) && $editRecord[0]['our_team'] == "0") echo 'selected'; ?> >No</option>
                                            <option value="1" <?php if(!empty($editRecord[0]['our_team']) && $editRecord[0]['our_team'] == "1") echo 'selected'; ?> >Yes</option>
                                            
                                            </select>
                                    </div>
                                </div>
                                <?php /*
                                <div class="col-lg-4 badgecls">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('user_login')?></label>

                                        <select id="user_login" name="user_login" tabindex="6" class="form-control badgefieldcls user_listing" >
                                           
                                            <option value="1" <?php if(!empty($editRecord) && $editRecord[0]['user_login'] == 1) echo 'selected'; ?>>Mobile Login</option>

                                            <option value="2" <?php if(!empty($editRecord) && $editRecord[0]['user_login'] == 2) echo 'selected'; ?>>Web Login</option>
                                            <option value="3" <?php if(!empty($editRecord) && $editRecord[0]['user_login'] == 3) echo 'selected'; ?>>Both Login</option>
                                            
                                        </select>
                                        <div class="error hidden badge_error"><?php echo $this->lang->line('please_select_user_badge')?></div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="heard"></label>
                                        <select id="role_type" tabindex="4" name="chapter_role" class="form-control chapter_role user_listing">
                                            
									<?php
										if(!empty($user_role)){
											foreach($user_role as $val){
												?>
													<option value="<?php echo $val["id"]; ?>" <?php if(!empty($editRecord) && $editRecord[0]['role_type'] == $val["id"]) echo 'selected'; ?>><?php echo ucwords($val["name"]); ?></option>
												<?php
										   }
										  }
									?>
                    	               </select>
                                        <div class="error hidden chapter_role_error"><?php echo $this->lang->line('please_select_role_type')?></div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('user_type')?></label>
                                        <select id="user_type" tabindex="25" name="user_type" class="form-control user_type user_listing" required>
                                            <option value=""><?php echo $this->lang->line('select_user_type')?></option>
                                    <?php
                                        if(!empty($user_type)){
                                            foreach($user_type as $val){
                                                ?>
                                                    <option value="<?php echo $val["id"]; ?>" <?php if(!empty($editRecord) && $editRecord[0]['type_of_user'] == $val["id"]) echo 'selected'; ?>><?php echo ucwords($val["user_type"]); ?></option>
                                                <?php
                                           }
                                          }
                                    ?>
                                       </select>
                                        <div class="error hidden user_type_error"><?php echo $this->lang->line('please_select_user_type')?></div>
                                    </div>
                                </div>
                                */ ?>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('parent_user')?></label>
                                        <select id="parent_user" tabindex="4" name="parent_user" class="form-control parent_user user_listing">
                                            
                                    <?php
                                        if(!empty($users_list)){
                                            foreach($users_list as $val){
                                                ?>
                                                    <option value="<?php echo $val["id"]; ?>" <?php if(!empty($editRecord) && $editRecord[0]['parent_user'] == $val["id"]) echo 'selected'; ?>><?php echo ucwords($val["first_name"]).' '.$val["last_name"]; ?></option>
                                                <?php
                                           }
                                          }
                                    ?>
                                       </select>
                                        <div class="error hidden chapter_role_error"><?php echo $this->lang->line('please_select_parent_user')?></div>
                                    </div>
                                </div>
								<?php $role = !empty($editRecord) ? $editRecord[0]['role_type'] : 0; ?>
								<div class="col-lg-4 chaptercls <?php if($role == 2) echo 'hidden'; ?>">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('chapter_name')?></label>
                                        <select id="chapter" tabindex="5" name="chapter" class="form-control chapter user_listing" required>
                                            
                                            <?php if(!empty($chapter)){
                                              foreach($chapter as $val){
                                                ?>
                                                <option value="<?php echo $val['id']; ?>" <?php if(!empty($editRecord) && $editRecord[0]['chapter_id'] == $val['id']) echo 'selected'; ?> ><?php echo ucwords($val['chapter_name']); ?></option>
                                                <?php
                                              }
                                            } ?>
						                    </select>
                                        <div class="error hidden chapter_error"><?php echo $this->lang->line('please_select_chapter_name')?></div>
                                    </div>
                                </div>

                                <div class="col-lg-4 forumcls <?php if($role == 2 || $role == 3 || $role == 4) echo 'hidden'; ?>">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('forum_name')?></label>
                                        <select id="forum" name="forum" tabindex="6" class="form-control forumfieldcls user_listing" required>
                                            
                                            <?php  if(!empty($forum) && $role != 2){ 
                                              foreach($forum as $val){
                                                ?>
                                                <option value="<?php echo $val['id']; ?>" <?php if(!empty($editRecord) && $editRecord[0]['forum_id'] == $val['id']) echo 'selected'; ?>><?= ucwords($val['forum_name']); ?></option>
                                                <?php
                                              }
                                            } ?>
					                         </select>
                                        <div class="error hidden forum_error"><?php echo $this->lang->line('please_select_forum_name')?></div>
                                    </div>
                                </div>

                                <?php /*
                                <div class="col-lg-4 badgecls <?php if($role == 2 || $role == 3 || $role == 4 || $role == 5 || $role == 6) echo 'hidden'; ?>">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('user_badge')?></label>

                                        <select id="user_badge" name="user_badge" tabindex="6" class="form-control badgefieldcls user_listing" >
                                            
                                            <option value="1" <?php if(!empty($editRecord) && $editRecord[0]['user_badge'] == 1) echo 'selected'; ?>>Sliver</option>

                                            <option value="2" <?php if(!empty($editRecord) && $editRecord[0]['user_badge'] == 2) echo 'selected'; ?>>Gold</option>
                                            <option value="3" <?php if(!empty($editRecord) && $editRecord[0]['user_badge'] == 3) echo 'selected'; ?>>Platinum</option>
                                            
                                        </select>
                                        <div class="error hidden badge_error"><?php echo $this->lang->line('please_select_user_badge')?></div>
                                    </div>
                                </div>
                                */ ?>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('subscription_amount_paid')?></label>

                                        <select id="subscription_amount_paid" name="subscription_amount_paid" tabindex="6" class="form-control badgefieldcls user_listing" required="">
                                            
                                            <option value="1" <?php if(!empty($editRecord) && $editRecord[0]['subscription_amount_paid'] == 1) echo 'selected'; ?>>Yes</option>

                                            <option value="2" <?php if(!empty($editRecord) && $editRecord[0]['subscription_amount_paid'] == 2) echo 'selected'; ?>>No</option>
                                            
                                            
                                        </select>
                                        <div class="error hidden badge_error"><?php echo $this->lang->line('please_select_subscription_amount_paid')?></div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4">
                                    <h4 class="header-title m-b-20">Payment Proof Images</h4>
                                    
                                    <img style="width: 200px;height: 200px;" src="<?php if(!empty($editRecord) && !empty($editRecord[0]['payment_proof_image'])) echo $this->config->item('renew_image_big_url').$editRecord[0]['payment_proof_image']; else echo $this->config->item('asset_images').'small/img-1.jpg'; ?>">
                                </div>
                            </div>
			              	  
                           
                           

                            <h3>Account Details</h3>
                           <div class="row">
                               <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="account_name"><?php echo $this->lang->line('account_name')?> </label>
                                        <div>
                                        <?php if(!empty($editRecord)) echo $editRecord[0]['account_name']; ?>
                                    </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <?php $bankname= array('Allahabad Bank','Andhra Bank','Axis Bank','Bank of Bahrain and Kuwait','Bank of Baroda - Corporate Banking','Bank of Baroda - Retail Banking','Bank of India','Bank of Maharashtra','Canara Bank','Central Bank of India','City Union Bank','Corporation Bank','Deutsche Bank','Development Credit Bank','Dhanlaxmi Bank','Federal Bank','ICICI Bank','IDBI Bank','Indian Bank','Indian Overseas Bank','IndusInd Bank','ING Vysya Bank','Jammu and Kashmir Bank','Karnataka Bank Ltd','Karur Vysya Bank','Kotak Bank','Laxmi Vilas Bank','Oriental Bank of Commerce','Punjab National Bank - Corporate Banking','Punjab National Bank - Retail Banking','Punjab & Sind Bank','Shamrao Vitthal Co-operative Bank','South Indian Bank','State Bank of Bikaner & Jaipur','State Bank of Hyderabad','State Bank of India','State Bank of Mysore','State Bank of Patiala','State Bank of Travancore','Syndicate Bank','Tamilnad Mercantile Bank Ltd.','UCO Bank','Union Bank of India','United Bank of India','Vijaya Bank','Yes Bank Ltd');?>
                                    <div class="form-group">
                                        <label for="bank_name"><?php echo $this->lang->line('bank_name')?> </label>
                                        <div>
                                        <?php if(!empty($editRecord)) echo $editRecord[0]['bank_name']; ?>
                                    </div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="account_number"><?php echo $this->lang->line('account_number')?></label>
                                        <div>
                                        <?php if(!empty($editRecord)) echo $editRecord[0]['account_number']; ?>
                                    </div>

                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="ifsc_code"><?php echo $this->lang->line('ifsc_code')?> </label>
                                        <div>
                                        <?php if(!empty($editRecord)) echo $editRecord[0]['ifsc_code']; ?>
                                    </div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="branch_name"><?php echo $this->lang->line('branch_name')?> </label>
                                        <div>
                                        <?php if(!empty($editRecord)) echo $editRecord[0]['branch_name']; ?>
                                    </div>
                                    </div>
                                </div>
                                 <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="account_type"><?php echo $this->lang->line('account_type')?> </label>
                                        <div>
                                        <?php if(!empty($editRecord)) echo $editRecord[0]['account_type']; ?>
                                    </div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="phonepe"><?php echo $this->lang->line('phonepe')?> </label>
                                        <div>
                                        <?php if(!empty($editRecord)) echo $editRecord[0]['phonepe']; ?>
                                    </div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="googlepay"><?php echo $this->lang->line('googlepay')?> </label>
                                        <div>
                                        <?php if(!empty($editRecord)) echo $editRecord[0]['googlepay']; ?>
                                    </div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="paytm"><?php echo $this->lang->line('paytm')?> </label>
                                        <div>
                                        <?php if(!empty($editRecord)) echo $editRecord[0]['paytm']; ?>
                                    </div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="upi"><?php echo $this->lang->line('upi')?> </label>
                                        <div>
                                        <?php if(!empty($editRecord)) echo $editRecord[0]['upi']; ?>
                                    </div>
                                    </div>
                                </div>
                           </div>
                           <h3>KYC Request</h3>
                           <h4><?php echo $this->lang->line('adharcard_image')?></h4>
                           <div class="row">
                               
                                <div class="col-md-3">
                                        <h5>KYC Front Image</h5>

                                    <div class="card-box user-profile">
                                        <div class="row">
                                            <div class="col-lg-12 col-md-12">
                                                <h4 class="header-title m-b-20"><?php echo $this->lang->line('kyc_picture')?></h4>
                                                <img style="width: 200px;height: 200px;" src="<?php if(!empty($editRecord) && !empty($editRecord[0]['aadharcard_front_image'])) echo $this->config->item('kyc_pic_big_url').$editRecord[0]['aadharcard_front_image']; else echo $this->config->item('asset_images').'small/img-1.jpg'; ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                        <h5>KYC Back Image</h5>

                                    <div class="card-box user-profile">
                                        <div class="row">
                                            <div class="col-lg-12 col-md-12">
                                                <h4 class="header-title m-b-20"><?php echo $this->lang->line('kyc_picture')?></h4>
                                                <img style="width: 200px;height: 200px;" src="<?php if(!empty($editRecord) && !empty($editRecord[0]['aadharcard_back_image'])) echo $this->config->item('kyc_pic_big_url').$editRecord[0]['aadharcard_back_image']; else echo $this->config->item('asset_images').'small/img-1.jpg'; ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                           </div> 
                            <div class="row">  
                                <div class="col-md-3">
                                    <h5><?php echo $this->lang->line('pancard_image')?></h5>

                                    <div class="card-box user-profile">
                                        <div class="row">
                                            <div class="col-lg-12 col-md-12">
                                                
                                                <img style="width: 200px;height: 200px;" src="<?php if(!empty($editRecord) && !empty($editRecord[0]['pancard_image'])) echo $this->config->item('kyc_pic_big_url').$editRecord[0]['pancard_image']; else echo $this->config->item('asset_images').'small/img-1.jpg'; ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                           </div> 
                           <div class="row">  
                                <div class="col-md-3">
                                        <h5><?php echo $this->lang->line('driving_license_image')?></h5>

                                    <div class="card-box user-profile">
                                        <div class="row">
                                            <div class="col-lg-12 col-md-12">
                                                
                                                <img style="width: 200px;height: 200px;" src="<?php if(!empty($editRecord) && !empty($editRecord[0]['driving_license_image'])) echo $this->config->item('kyc_pic_big_url').$editRecord[0]['driving_license_image']; else echo $this->config->item('asset_images').'small/img-1.jpg'; ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                           </div> 
                        </div>
                    </div>

                    
                    <div class="col-md-3">
                                    <div class="card-box user-profile">
                                        <div class="row">
                                            <div class="col-lg-12 col-md-12">
                                                <h4 class="header-title m-b-20"><?php echo $this->lang->line('profile_picture')?></h4>
                                                
                                                <img style="width: 200px;height: 200px;" src="<?php if(!empty($editRecord) && !empty($editRecord[0]['profile_photo'])) echo $this->config->item('user_pic_big_url').$editRecord[0]['profile_photo']; else echo $this->config->item('asset_images').'small/user_image.png'; ?>">
                                            </div>
                                        </div>
                                       
                                    </div>
                                </div>
                <div class="row nav-row">
                    <div class="col-lg-12 col-md-12">
                        <div class="form-group m-b-0">
                            
                            <button type="button" class="btn btn-secondary waves-effect m-l-5 cancel_form"><?php echo $this->lang->line('cancel')?></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<style type="text/css">
    .select2-container--default .select2-selection--single{
         border-bottom: none !important;
         pointer-events: none;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow{
        display: none !important;
    }
</style>
