<?php

if(!empty($editRecord))
{
        $flag = "Edit";
}
else
{
    $flag = "Add";
}
$url = $this->config->item('admin_base_url').'user_management/insert_data';
$hasActivePlan = !empty($membershipStatus['has_active_plan']);
$canActivatePlan = !$hasActivePlan && !empty($this->user_module['change_status']);
$isRequest = !empty($editRecord[0]['member_inviter_id']);
$awaitingPayment = $isRequest && (int) $editRecord[0]['subscription_amount_paid'] !== 1;
$flash = $this->session->flashdata('response');
$role = (int) ($editRecord[0]['role_type'] ?? 7);
$needsChapter = !in_array($role, array(1, 2), true);
$needsForum = !in_array($role, array(1, 2, 3, 4), true);
$joinDate = $editRecord[0]['join_date'] ?? '';
if ($joinDate === '0000-00-00' || $joinDate === '1970-01-01') {
    $joinDate = '';
}
$joinDate = $joinDate ? date('d-m-Y', strtotime($joinDate)) : '';

$condition = "id =".$this->admin_session["id"];
$roleuser = $this->Common_function_model->getmultiple_tables_records("login_master",array("role_type","chapter_mentor"),"","","",$condition);

$condition1 = "user_id =".$this->admin_session["id"];
$chapter_mentor_assignments = $this->Common_function_model->getmultiple_tables_records("chapter_mentor_assignments",array("chapter_id"),"","","",$condition1);

$chaper_array = !empty($chapter_mentor_assignments[0]['chapter_id'])?explode(',',$chapter_mentor_assignments[0]['chapter_id']):array();

?>

<form data-parsley-validate novalidate autocomplete="new-text" action="<?php echo $url ?>" enctype="multipart/form-data" method="post" class="user_management_form" id="dataform" data-parsley-focus="none">
    <div class="content-page">
        <!-- Start content -->
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="page-title-box">
                            <h4 class="page-title"><?=$flag?> <?php echo $this->lang->line('user')?> - <?=!empty($editRecord[0]['unique_code'])?$editRecord[0]['unique_code']:''?></h4>
                            <ol class="breadcrumb p-0 m-0">
                                    <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>"><?php echo $this->lang->line('dashboard')?></a></li>
                                    <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'user_management'; ?>"><?php echo $this->lang->line('user_management')?></a></li>
                                    <li class="breadcrumb-item active"><?=$flag?> <?php echo $this->lang->line('user')?> </li>
                            </ol>
                        </div>
                    </div>

                    <div class="col-lg-9">
                        <div class="card-box">
                            <?php if (!empty($flash['message'])) { ?>
                                <?php $alertClass = $flash['status'] === $this->lang->line('message_type_success') ? 'alert-success' : 'alert-danger'; ?>
                                <div class="alert <?php echo $alertClass; ?>" role="alert"><?php echo esc($flash['message']); ?></div>
                            <?php } ?>
                            <?php if(validation_errors()) { ?>
                            <div class="alert alert-warning">
                            <?php echo validation_errors(); ?>
                            </div>
                            <?php } ?>
                            <?php if ($isRequest) { ?>
                                <?php if ($awaitingPayment) { ?>
                                    <div id="pending-member-request" class="alert alert-info">
                                        <strong>Pending member request</strong>
                                        <p class="mb-0">Complete the profile and select a chapter and circle. To activate, set and confirm a password of at least 8 characters, choose Yes for subscription paid and select the paid plan. Saving records the first payment and referral earnings.</p>
                                    </div>
                                <?php } ?>
                                <h3>Referral details</h3>
                                <div class="row">
                                    <?php foreach (array('company_name' => 'Company', 'speciality' => 'Business category', 'profession' => 'Designation') as $field => $label) { ?>
                                        <div class="col-lg-4 form-group">
                                            <label for="<?= $field ?>"><?= $label ?></label>
                                            <input class="form-control" id="<?= $field ?>" name="<?= $field ?>" maxlength="255" value="<?= esc($editRecord[0][$field] ?? '', 'attr') ?>">
                                        </div>
                                    <?php } ?>
                                </div>
                            <?php } ?>
                            <h3>Personal Details</h3>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="userName"><?php echo $this->lang->line('first_name')?> <span class="text-danger">*</span></label>
                                        <input type="text" tabindex="1" maxlength="50" value="<?php if(!empty($editRecord)) echo $editRecord[0]['first_name']; ?>" name="first_name" parsley-trigger="change" required placeholder="<?php echo $this->lang->line('enter_first_name')?>" class="form-control first_name" id="userName">
                                        <div class="error hidden first_name_error"><?php echo $this->lang->line('please_enter_first_name')?></div>
                                    </div>
                                </div>

                                <input type="hidden" name="user_id" class="user_id" value="<?php if(!empty($editRecord)) echo $editRecord[0]['id']; ?>">

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="lastName"><?php echo $this->lang->line('last_name')?> <span class="text-danger">*</span></label>
                                        <input type="text" tabindex="2" maxlength="50" value="<?php if(!empty($editRecord)) echo $editRecord[0]['last_name']; ?>" name="last_name" parsley-trigger="change" required placeholder="<?php echo $this->lang->line('enter_last_name')?>" class="form-control last_name" id="lastName">
                                        <div class="error hidden last_name_error"><?php echo $this->lang->line('please_enter_last_name')?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="address"><?php echo $this->lang->line('address')?> </label>
                                        <textarea id="address" class="form-control address" tabindex="3" name="address" placeholder="<?php echo $this->lang->line('enter_address')?>"><?php if(!empty($editRecord)) echo $editRecord[0]['address']; ?></textarea>
                                        <div class="error hidden address_error">Please enter a valid address.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('country_name')?> <span class="text-danger">*</span></label>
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
                                        <label for="heard"><?php echo $this->lang->line('state_name')?><span class="text-danger">*</span> </label>
                                        <select id="state_name" name="state" class="form-control state statecls user_listing" tabindex="4" required>
                                            <option value=""><?php echo $this->lang->line('select_state_name')?></option>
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
                                        <label for="heard"><?php echo $this->lang->line('city_name')?> <span class="text-danger">*</span></label>
                                        <select id="city_name" name="city" class="form-control city citycls user_listing" tabindex="5" required>
                                            <option value=""><?php echo $this->lang->line('select_city_name')?></option>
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
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('area_name')?></label>
                                        <select id="area_name" name="area" class="form-control area areacls user_listing" tabindex="6">
                                            <option value=""><?php echo $this->lang->line('select_area_name')?></option>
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
                                        <input id="postcode" name="postcode" tabindex="7" value="<?php if(!empty($editRecord)) echo $editRecord[0]['postcode']; ?>" type="text" inputmode="numeric" maxlength="6" placeholder="<?php echo $this->lang->line('enter_postcode')?>" class="form-control postcode">
                                        <div class="error hidden postcode_error">Please enter a valid 6-digit postcode (numbers only).</div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="house_no"><?php echo $this->lang->line('house_no')?> </label>
                                        <input id="house_no" name="house_no" tabindex="8" maxlength="50" value="<?php if(!empty($editRecord)) echo $editRecord[0]['house_no']; ?>" type="text" placeholder="<?php echo $this->lang->line('enter_house_no')?>" class="form-control house_no">
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="landmark"><?php echo $this->lang->line('landmark')?> </label>
                                        <input id="landmark" name="landmark" tabindex="9" maxlength="100" value="<?php if(!empty($editRecord)) echo $editRecord[0]['landmark']; ?>" type="text" placeholder="<?php echo $this->lang->line('enter_landmark')?>" class="form-control landmark">
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="pan_number"><?php echo $this->lang->line('pan_number')?></label>
                                        <input type="text" tabindex="10" maxlength="10" name="pan_number" value="<?php if(!empty($editRecord)) echo $editRecord[0]['pan_number']; ?>" parsley-trigger="change" placeholder="<?php echo $this->lang->line('enter_pan_number')?>" class="form-control txt-upper validatepan" id="pan_number">
                                        <div class="error hidden pan_format_error">Please enter a valid PAN format (e.g. ABCDE1234F).</div>
                                        <div class="error hidden pan_number_error">Pan number already exists.</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="dob"><?php echo $this->lang->line('date_of_birth')?></label>
                                        <input id="dob" name="dob" tabindex="11" type="text" value="<?php if(!empty($editRecord)) echo (!empty($editRecord[0]['dob'])?date("d-m-Y",strtotime($editRecord[0]['dob'])):NULL); ?>" placeholder="<?php echo $this->lang->line('select_date_of_birth')?>" class="form-control datepicker">
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="anni"><?php echo $this->lang->line('anniversary_date')?></label>
                                        <input id="anni" name="anniversary_date" tabindex="12" value="<?php if(!empty($editRecord)) echo (!empty($editRecord[0]['anniversary_date'])?date("d-m-Y",strtotime($editRecord[0]['anniversary_date'])):NULL); ?>" type="text" placeholder="<?php echo $this->lang->line('select_anniversary_date')?>" class="form-control datepicker">
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="join_date"><?php echo $this->lang->line('date_of_joining')?><span class="text-danger">*</span></label>
                                        <?php if (!empty($editRecord) && $editRecord[0]['status'] == '1' && $joinDate !== '') { ?>
                                            <div><?php echo esc($joinDate); ?></div>
                                            <input id="join_date" name="join_date" type="hidden" value="<?php echo esc($joinDate); ?>" class="join_date">
                                        <?php } else { ?>
                                            <input id="join_date" name="join_date" tabindex="13" type="text" value="<?php echo esc($joinDate); ?>" placeholder="<?php echo $this->lang->line('select_date_of_joining')?>" class="form-control join_date datepicker" required>
                                            <div class="error hidden join_date_error"><?php echo $this->lang->line('please_select_date_of_joining')?></div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                            <h3>Contact Details</h3>
                             <div class="row">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="mobile"><?php echo $this->lang->line('primary_mobile_number')?> <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" tabindex="15" minlength="10" maxlength="10" onkeypress="return isNumberKey(event)" name="mobile_primary" value="<?php if(!empty($editRecord)) echo $editRecord[0]['mobile_primary']; ?>" parsley-trigger="change" required autocomplete="new-primary_mobile_number" placeholder="<?php echo $this->lang->line('enter_primary_mobile_number')?>" class="form-control phone_number" id="mobile">
                                        <div class="error hidden phone_number_error"><?php echo $this->lang->line('please_enter_primary_mobile_number')?></div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="mobile_secondary"><?php echo $this->lang->line('secondary_mobile_number')?></label>
                                        <input type="text" tabindex="16" minlength="10" maxlength="10" onkeypress="return isNumberKey(event)" name="mobile_secondary" value="<?php if(!empty($editRecord)) echo $editRecord[0]['mobile_secondary']; ?>" parsley-trigger="change" placeholder="<?php echo $this->lang->line('enter_secondary_mobile_number')?>" class="form-control mobile_secondary" id="mobile_secondary">
                                        <div class="error hidden mobile_secondary_error">Please enter a valid 10-digit mobile number.</div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="office_phone"><?php echo $this->lang->line('office_phone')?></label>
                                        <input type="text" tabindex="17" maxlength="15" onkeypress="return isNumberKey(event)" name="office_phone" value="<?php if(!empty($editRecord)) echo $editRecord[0]['office_phone']; ?>" parsley-trigger="change" placeholder="<?php echo $this->lang->line('enter_office_phone')?>" class="form-control office_phone" id="office_phone">
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="residence_phone"><?php echo $this->lang->line('residence_phone')?></label>
                                        <input type="text" tabindex="18" maxlength="15" onkeypress="return isNumberKey(event)" name="residence_phone" value="<?php if(!empty($editRecord)) echo $editRecord[0]['residence_phone']; ?>" parsley-trigger="change" placeholder="<?php echo $this->lang->line('enter_residence_phone')?>" class="form-control residence_phone" id="residence_phone">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="emailAddress"><?php echo $this->lang->line('email_address')?> <span class="text-danger">*</span>
                                        </label>
                                        <?php if(!empty($editRecord) && $editRecord[0]['status'] == '1'){ ?> 
                                            <div><?php if(!empty($editRecord)) echo $editRecord[0]['email']; ?>
                                                <input type="hidden" tabindex="19" name="email" value="<?php if(!empty($editRecord)) echo $editRecord[0]['email']; ?>" parsley-trigger="change" required autocomplete="new-email_address" placeholder="<?php echo $this->lang->line('enter_email')?>" class="form-control email validateemail" id="emailAddress">
                                            </div>
                                        <?php } else { ?>
                                             <input type="email" tabindex="19" name="email" value="<?php if(!empty($editRecord)) echo $editRecord[0]['email']; ?>" parsley-trigger="change" required autocomplete="new-email_address" placeholder="<?php echo $this->lang->line('enter_email')?>" class="form-control email validateemail" id="emailAddress">
                                        <div class="error hidden email_error"><?php echo $this->lang->line('please_enter_email_address')?></div>
                                        <div class="error hidden validate_email_error"><?php echo $this->lang->line('email_already_register_with_us')?></div>
                                        <?php } ?>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="website"><?php echo $this->lang->line('website')?> 
                                        </label>
                                        <input type="url" tabindex="20" name="website" value="<?php if(!empty($editRecord)) echo $editRecord[0]['website']; ?>" parsley-trigger="change" placeholder="<?php echo $this->lang->line('enter_website')?>" class="form-control website" id="website">
                                    </div>
                                </div>
                            </div>

                            <h3>System Detail</h3>
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="pass1"><?php echo $this->lang->line('password')?> <?php if(!isset($editRecord)){ ?><span class="text-danger">*</span><?php } ?></label>
                                        <input id="pass1" tabindex="21" name="password" type="password" placeholder="<?php echo $this->lang->line('enter_password')?>" autocomplete="new-password" class="form-control password">
                                        <div class="error hidden password_error"><?php echo $this->lang->line('please_enter_password')?></div>
                                        <div class="error hidden password_cont_error"><?php echo $this->lang->line('password_not_same_confirm_password')?></div>
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="passWord2"><?php echo $this->lang->line('confirm_password')?> <?php if(!isset($editRecord)){ ?><span class="text-danger">*</span><?php } ?></label>
                                        <input data-parsley-equalto="#pass1" name="confirm_password" type="password" tabindex="22" placeholder="<?php echo $this->lang->line('enter_confirm_password')?>" class="form-control confirm_password" id="passWord2">
                                        <div class="error hidden confirm_password_error"><?php echo $this->lang->line('please_enter_confirm_password')?></div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="ourTeam">Our Team</label>
                                        <select id="our_team" tabindex="23" name="our_team" class="form-control user_listing" >
                                            <option value="0" <?php if(!empty($editRecord[0]['our_team']) && $editRecord[0]['our_team'] == "0") echo 'selected'; ?> >No</option>
                                            <option value="1" <?php if(!empty($editRecord[0]['our_team']) && $editRecord[0]['our_team'] == "1") echo 'selected'; ?> >Yes</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <?php /*
                            <div class="row">
                                <div class="col-lg-4 badgecls">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('user_login')?><span class="text-danger">*</span></label>
                                        <select id="user_login" name="user_login" tabindex="24" class="form-control badgefieldcls user_listing" required>
                                            <option value=""><?php echo $this->lang->line('select_user_login')?></option>
                                            <option value="1" <?php if(!empty($editRecord) && $editRecord[0]['user_login'] == 1) echo 'selected'; ?>>Mobile Login</option>
                                            <option value="2" <?php if(!empty($editRecord) && $editRecord[0]['user_login'] == 2) echo 'selected'; ?>>Web Login</option>
                                            <option value="3" <?php if(!empty($editRecord) && $editRecord[0]['user_login'] == 3) echo 'selected'; ?>>Both Login</option>
                                        </select>
                                        <div class="error hidden badge_error"><?php echo $this->lang->line('please_select_user_badge')?></div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('role_type')?><span class="text-danger">*</span></label>
                                        <select id="role_type" tabindex="25" name="chapter_role" class="form-control chapter_role user_listing" required>
                                            <option value=""><?php echo $this->lang->line('select_role_type')?></option>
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
                            </div>
                            */ ?>
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="form-group parent_user">
                                        <label for="heard"><?php echo $this->lang->line('parent_user')?></label>
                                        <select id="parent_user" tabindex="26" name="parent_user" class="form-control parent_user user_listing" <?= $isRequest ? 'disabled' : '' ?>>
                                            <option value=""><?php echo $this->lang->line('select_parent_user')?></option>
                                     <?php
                                        if(!empty($users_list)){
                                            foreach($users_list as $val){
                                                ?>
                                                    <option data-date="<?php echo $val["join_date"]; ?>" value="<?php echo $val["id"]; ?>" <?php if(!empty($editRecord) && $editRecord[0]['parent_user'] == $val["id"]) echo 'selected'; ?>><?php echo ucwords($val["first_name"]).' '.$val["last_name"].' ('.$val["email"].')'; ?></option>
                                                <?php
                                           }
                                          }
                                     ?>
                                        </select>
                                        <div class="error hidden chapter_role_error"><?php echo $this->lang->line('please_select_parent_user')?></div>
                                    </div>
                                </div>
                                <div class="col-lg-4 chaptercls <?php if (!$needsChapter) echo 'hidden'; ?>">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('chapter_name')?><span class="text-danger">*</span></label>
                                        <select id="chapter" tabindex="27" name="chapter" class="form-control chapter user_listing" <?php if ($needsChapter) echo 'required'; ?>>
                                            <option value=""><?php echo $this->lang->line('select_chapter_name')?></option>
                                            <?php if(!empty($chapter)){
                                              foreach($chapter as $val){
                                                if(!empty($chaper_array) && $roleuser[0]['chapter_mentor'] == 1)
                                                {
                                                    if(in_array($val['id'],$chaper_array))
                                                    {
                                                    ?>
                                                    <option value="<?php echo $val['id']; ?>" <?php if(!empty($editRecord) && $editRecord[0]['chapter_id'] == $val['id']) echo 'selected'; ?> ><?php echo ucwords($val['chapter_name']); ?></option>
                                                    <?php
                                                    }
                                                }
                                                else
                                                {
                                                   ?>
                                                    <option value="<?php echo $val['id']; ?>" <?php if(!empty($editRecord) && $editRecord[0]['chapter_id'] == $val['id']) echo 'selected'; ?> ><?php echo ucwords($val['chapter_name']); ?></option>
                                                   <?php
                                                }
                                              }
                                            } ?>
                                        </select>
                                        <div class="error hidden chapter_error"><?php echo $this->lang->line('please_select_chapter_name')?></div>
                                    </div>
                                </div>

                                <div class="col-lg-4 forumcls <?php if (!$needsForum) echo 'hidden'; ?>">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('forum_name')?><span class="text-danger">*</span></label>
                                        <select id="forum" name="forum" tabindex="28" class="form-control forumfieldcls user_listing" <?php if ($needsForum) echo 'required'; ?>>
                                            <option value=""><?php echo $this->lang->line('select_forum_name')?></option>
                                            <?php if(!empty($forum) && $role != 2){ 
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
                            </div>
                            <div class="row"> 
                                <?php /*
                                <div class="col-lg-4 badgecls <?php if($role == 2 || $role == 3 || $role == 4 || $role == 5 || $role == 6) echo 'hidden'; ?>">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('user_badge')?></label>
                                        <select id="user_badge" name="user_badge" tabindex="29" class="form-control badgefieldcls user_listing" >
                                            <option value=""><?php echo $this->lang->line('select_user_badge')?></option>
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
                                        <label for="subscription_amount_paid"><?php echo $this->lang->line('subscription_amount_paid')?></label>
                                        <select id="subscription_amount_paid" name="subscription_amount_paid" tabindex="30" class="form-control user_listing" <?php if (!$canActivatePlan) echo 'disabled'; ?>>
                                            <option value="2" <?php if (!$hasActivePlan) echo 'selected'; ?>>No</option>
                                            <option value="1" <?php if ($hasActivePlan) echo 'selected'; ?>>Yes</option>
                                        </select>
                                        <?php if ($hasActivePlan) { ?>
                                            <small class="form-text text-muted">
                                                <?php echo esc($membershipStatus['plan']['name']); ?> · Active till <?php echo date('d M Y', strtotime($membershipStatus['plan']['expires_on'])); ?>
                                            </small>
                                        <?php } ?>
                                    </div>
                                    <?php if ($canActivatePlan) { ?>
                                        <div id="membership_plan_field" class="form-group d-none">
                                            <label for="user_type">Membership Plan <span class="text-danger">*</span></label>
                                            <select id="user_type" name="user_type" class="form-control user_listing" style="width: 100%;" disabled>
                                                <option value="">Select membership plan</option>
                                                <?php foreach ($membershipPlans as $plan) { ?>
                                                    <option value="<?php echo (int) $plan['id']; ?>"><?php echo esc($plan['user_type']); ?></option>
                                                <?php } ?>
                                            </select>
                                            <div class="error hidden user_type_error">Please select a membership plan.</div>
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="col-lg-4 col-md-4 payment_proof_image">
                                    <h4 class="header-title m-b-20">Payment Proof Images</h4>
                                    <?php if ($hasActivePlan) { ?>
                                    <?php if(!empty($editRecord[0]['payment_proof_image'])) { ?><img style="width: 200px;height: 200px;" src="<?php echo $this->config->item('renew_image_big_url').$editRecord[0]['payment_proof_image']; ?>"><?php } ?>
                                <?php } else { ?>
                                    <input type="file" class="dropify" id="payment_proof_image" accept=".jpg,.jpeg,.png" name="payment_proof_image" <?php if(!empty($editRecord[0]['payment_proof_image'])) { ?>data-default-file="<?php echo $this->config->item('renew_image_big_url').$editRecord[0]['payment_proof_image']; ?>"<?php } ?>/>
                                <?php } ?>
                                </div>
                            </div>

                            <h3>Member Network</h3>
                            <p>This controls the Founder and Investor tabs in the app.</p>
                            <?php if (!empty($editRecord[0]['id'])) { ?>
                                <p><a class="btn btn-info" href="<?php echo $this->config->item('admin_base_url').'user_connections/view/'.(int) $editRecord[0]['id']; ?>">View and manage connections</a></p>
                            <?php } ?>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="network_category">Network Category</label>
                                        <?php $networkCategory = $editRecord[0]['network_category'] ?? 'other'; ?>
                                        <select id="network_category" name="network_category" class="form-control" required>
                                            <option value="other" <?php if ($networkCategory === 'other') echo 'selected'; ?>>Other</option>
                                            <option value="founder" <?php if ($networkCategory === 'founder') echo 'selected'; ?>>Founder</option>
                                            <option value="investor" <?php if ($networkCategory === 'investor') echo 'selected'; ?>>Investor</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <?php /*
                            <h3>Dashboard Business Targets</h3>
                            <p>Set monthly goals for this member. Enter 0 when no target is set.</p>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="monthly_business_given_target">Monthly Business Given Target (₹)</label>
                                        <input id="monthly_business_given_target" name="monthly_business_given_target" type="number" min="0" max="9999999999.99" step="0.01" required class="form-control" value="<?php echo htmlspecialchars((string) ($editRecord[0]['monthly_business_given_target'] ?? '0'), ENT_QUOTES, 'UTF-8'); ?>">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="monthly_business_received_target">Monthly Business Received Target (₹)</label>
                                        <input id="monthly_business_received_target" name="monthly_business_received_target" type="number" min="0" max="9999999999.99" step="0.01" required class="form-control" value="<?php echo htmlspecialchars((string) ($editRecord[0]['monthly_business_received_target'] ?? '0'), ENT_QUOTES, 'UTF-8'); ?>">
                                    </div>
                                </div>
                            </div>

                            */ ?>

                            <h3>Account Details</h3>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="account_name"><?php echo $this->lang->line('account_name')?> </label>
                                        <input type="text" tabindex="31" maxlength="100" value="<?php if(!empty($editRecord)) echo $editRecord[0]['account_name']; ?>" name="account_name" parsley-trigger="change" placeholder="<?php echo $this->lang->line('enter_account_name')?>" class="form-control account_name" id="account_name">
                                        <div class="error hidden account_name_error">Please enter a valid account name (letters and spaces only).</div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <?php $bankname= array('Allahabad Bank','Andhra Bank','Axis Bank','Bank of Bahrain and Kuwait','Bank of Baroda - Corporate Banking','Bank of Baroda - Retail Banking','Bank of India','Bank of Maharashtra','Canara Bank','Central Bank of India','City Union Bank','Corporation Bank','Deutsche Bank','Development Credit Bank','Dhanlaxmi Bank','Federal Bank','ICICI Bank','IDBI Bank','Indian Bank','Indian Overseas Bank','IndusInd Bank','ING Vysya Bank','Jammu and Kashmir Bank','Karnataka Bank Ltd','Karur Vysya Bank','Kotak Bank','Laxmi Vilas Bank','Oriental Bank of Commerce','Punjab National Bank - Corporate Banking','Punjab National Bank - Retail Banking','Punjab & Sind Bank','Shamrao Vitthal Co-operative Bank','South Indian Bank','State Bank of Bikaner & Jaipur','State Bank of Hyderabad','State Bank of India','State Bank of Mysore','State Bank of Patiala','State Bank of Travancore','Syndicate Bank','Tamilnad Mercantile Bank Ltd.','UCO Bank','Union Bank of India','United Bank of India','Vijaya Bank','Yes Bank Ltd');?>
                                    <div class="form-group">
                                        <label for="bank_name"><?php echo $this->lang->line('bank_name')?> </label>
                                        <select id="bank_name" name="bank_name" tabindex="32" class="form-control user_listing">
                                            <option value=""><?php echo $this->lang->line('select_bank_name')?></option>
                                            <?php if(!empty($bankname)){ 
                                              foreach($bankname as $val){
                                                ?>
                                                <option value="<?php echo $val; ?>" <?php if(!empty($editRecord) && $editRecord[0]['bank_name'] == $val) echo 'selected'; ?>><?= ucwords($val); ?></option>
                                                <?php
                                              }
                                            } ?>
                                        </select>
                                        <div class="error hidden bank_name_error"><?php echo $this->lang->line('please_select_bank_name')?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="row"> 
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="account_number"><?php echo $this->lang->line('account_number')?></label>
                                        <input type="text" tabindex="33" maxlength="18" onkeypress="return isNumberKey(event)" name="account_number" value="<?php if(!empty($editRecord)) echo $editRecord[0]['account_number']; ?>" parsley-trigger="change" placeholder="<?php echo $this->lang->line('enter_account_number')?>" class="form-control account_number" id="account_number">
                                        <div class="error hidden account_number_error">Please enter a valid account number (digits only).</div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="ifsc_code"><?php echo $this->lang->line('ifsc_code')?> </label>
                                        <input type="text" tabindex="34" maxlength="11" value="<?php if(!empty($editRecord)) echo $editRecord[0]['ifsc_code']; ?>" name="ifsc_code" parsley-trigger="change" placeholder="<?php echo $this->lang->line('enter_ifsc_code')?>" class="form-control ifsc_code txt-upper" id="ifsc_code">
                                        <div class="error hidden ifsc_code_error">Please enter a valid 11-character IFSC code (e.g. SBIN0001234).</div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="branch_name"><?php echo $this->lang->line('branch_name')?> </label>
                                        <input type="text" tabindex="35" maxlength="100" value="<?php if(!empty($editRecord)) echo $editRecord[0]['branch_name']; ?>" name="branch_name" parsley-trigger="change" placeholder="<?php echo $this->lang->line('enter_branch_name')?>" class="form-control branch_name" id="branch_name">
                                        <div class="error hidden branch_name_error"><?php echo $this->lang->line('please_enter_branch_name')?></div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <?php $account_type= array('Savings','Current');?>
                                    <div class="form-group">
                                        <label for="account_type"><?php echo $this->lang->line('account_type')?> </label>
                                        <select id="account_type" name="account_type" tabindex="32" class="form-control user_listing">
                                            <option value=""><?php echo $this->lang->line('select_account_type')?></option>
                                            <?php if(!empty($account_type)){ 
                                              foreach($account_type as $val){
                                                ?>
                                                <option value="<?php echo $val; ?>" <?php if(!empty($editRecord) && $editRecord[0]['account_type'] == $val) echo 'selected'; ?>><?= ucwords($val); ?></option>
                                                <?php
                                              }
                                            } ?>
                                        </select>
                                        <div class="error hidden account_type_error"><?php echo $this->lang->line('please_select_account_type')?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="row"> 
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="phonepe"><?php echo $this->lang->line('phonepe')?> </label>
                                        <input type="text" tabindex="35" maxlength="50" value="<?php if(!empty($editRecord)) echo $editRecord[0]['phonepe']; ?>" name="phonepe" parsley-trigger="change" placeholder="<?php echo $this->lang->line('enter_phonepe')?>" class="form-control phonepe" id="phonepe">
                                        <div class="error hidden phonepe_error"><?php echo $this->lang->line('please_enter_phonepe')?></div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="googlepay"><?php echo $this->lang->line('googlepay')?> </label>
                                        <input type="text" tabindex="35" maxlength="50" value="<?php if(!empty($editRecord)) echo $editRecord[0]['googlepay']; ?>" name="googlepay" parsley-trigger="change" placeholder="<?php echo $this->lang->line('enter_googlepay')?>" class="form-control googlepay" id="googlepay">
                                        <div class="error hidden googlepay_error"><?php echo $this->lang->line('please_enter_googlepay')?></div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="paytm"><?php echo $this->lang->line('paytm')?> </label>
                                        <input type="text" tabindex="35" maxlength="50" value="<?php if(!empty($editRecord)) echo $editRecord[0]['paytm']; ?>" name="paytm" parsley-trigger="change" placeholder="<?php echo $this->lang->line('enter_paytm')?>" class="form-control paytm" id="paytm">
                                        <div class="error hidden paytm_error"><?php echo $this->lang->line('please_enter_paytm')?></div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="upi"><?php echo $this->lang->line('upi')?> </label>
                                        <input type="text" tabindex="35" maxlength="50" value="<?php if(!empty($editRecord)) echo $editRecord[0]['upi']; ?>" name="upi" parsley-trigger="change" placeholder="<?php echo $this->lang->line('enter_upi')?>" class="form-control upi" id="upi">
                                        <div class="error hidden upi_error"><?php echo $this->lang->line('please_enter_upi')?></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card-box kyc-uploads mt-3 mb-0">
                                <h3 class="mt-0 mb-0">KYC Request</h3>
                                <div class="row">
                                    <div class="col-sm-6 col-xl-3 mt-3 d-flex flex-column aadharcard_front_image">
                                        <label class="mt-auto" for="aadharcard_front_image">Aadhaar Card Front</label>
                                        <input type="file" class="dropify" id="aadharcard_front_image" accept=".jpg,.jpeg,.png" name="aadharcard_front_image" <?php if(!empty($editRecord[0]['aadharcard_front_image'])) { ?>data-default-file="<?php echo $this->config->item('kyc_pic_big_url').$editRecord[0]['aadharcard_front_image']; ?>"<?php } ?>/>
                                    </div>
                                    <div class="col-sm-6 col-xl-3 mt-3 d-flex flex-column aadharcard_back_image">
                                        <label class="mt-auto" for="aadharcard_back_image">Aadhaar Card Back</label>
                                        <input type="file" class="dropify" id="aadharcard_back_image" accept=".jpg,.jpeg,.png" name="aadharcard_back_image" <?php if(!empty($editRecord[0]['aadharcard_back_image'])) { ?>data-default-file="<?php echo $this->config->item('kyc_pic_big_url').$editRecord[0]['aadharcard_back_image']; ?>"<?php } ?>/>
                                    </div>
                                    <div class="col-sm-6 col-xl-3 mt-3 d-flex flex-column pancard_image">
                                        <label class="mt-auto" for="pancard_image"><?php echo $this->lang->line('pancard_image')?></label>
                                        <input type="file" class="dropify" id="pancard_image" accept=".jpg,.jpeg,.png" name="pancard_image" <?php if(!empty($editRecord[0]['pancard_image'])) { ?>data-default-file="<?php echo $this->config->item('kyc_pic_big_url').$editRecord[0]['pancard_image']; ?>"<?php } ?>/>
                                    </div>
                                    <div class="col-sm-6 col-xl-3 mt-3 d-flex flex-column driving_license_image">
                                        <label class="mt-auto" for="driving_license_image"><?php echo $this->lang->line('driving_license_image')?></label>
                                        <input type="file" class="dropify" id="driving_license_image" accept=".jpg,.jpeg,.png" name="driving_license_image" <?php if(!empty($editRecord[0]['driving_license_image'])) { ?>data-default-file="<?php echo $this->config->item('kyc_pic_big_url').$editRecord[0]['driving_license_image']; ?>"<?php } ?>/>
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
                                    <input type="file" class="dropify" id="user_pic" accept=".jpg,.jpeg,.png" name="profile" data-default-file="<?php if(!empty($editRecord[0]['profile_photo'])) echo $this->config->item('user_pic_big_url').$editRecord[0]['profile_photo']; else echo $this->config->item('asset_images').'logo_business.png'; ?>"/>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row nav-row">
                    <div class="col-lg-12 col-md-12">
                        <div class="form-group m-b-0">
                            <button class="btn btn-primary waves-effect waves-light submitbtncls" type="submit" name="save" value="submitForm"><?php echo $this->lang->line('save')?></button>
                            <button type="button" class="btn btn-secondary waves-effect m-l-5 cancel_form"><?php echo $this->lang->line('cancel')?></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<?php if(!empty($editRecord) && $editRecord[0]['status'] == '1'){ ?> 
<style type="text/css">
    .parent_user .select2-container--default .select2-selection--single{
         border-bottom: none !important;
         pointer-events: none;
    }
    .parent_user .select2-container--default .select2-selection--single .select2-selection__arrow{
        display: none !important;
    }
</style>
<?php } ?>
