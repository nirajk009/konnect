<?php

if(!empty($editRecord))
{
	$url = $this->config->item('admin_base_url').'business_eyetoeye_management/update_data';
	$flag = "Edit";
}
else
{
	$url = $this->config->item('admin_base_url').'business_eyetoeye_management/insert_data';
	$flag = "Add";
}
?>

<form data-parsley-validate novalidate autocomplete="off" action="<?php echo $url ?>" enctype="multipart/form-data" method="post" id="dataform" class="business_eye_to_eye_form">
    <div class="content-page">
        <!-- Start content -->
        <div class="content">
            <div class="container-fluid">
                <div class="row">
					<div class="col-lg-12">
					<div class="page-title-box">
							<h4 class="page-title"><?=$flag?> <?php echo $this->lang->line('business_eye_to_eye')?></h4>
							<ol class="breadcrumb p-0 m-0">
									<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>"><?php echo $this->lang->line('dashboard')?></a></li>
									<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'business_eyetoeye_management'; ?>"><?php echo $this->lang->line('business_eye_to_eye_management')?></a></li>
									<li class="breadcrumb-item active"><?=$flag?> <?php echo $this->lang->line('business_eye_to_eye')?></li>
							</ol>
						</div>
					</div>
				<div class="col-12">
				<div class="card-box">
                           <?php 
						if($this->admin_session['role_type'] <= '2')
						{ 
						?>
							<div class="row">
                                 <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('from_user_name')?> <span class="text-danger">*</span></label>
                                        <div class="multiselect_select">
                                            <div class="select_box">
                                                <select id="from_user_id" name="from_user_id" class="form-control from_user dropdown-content" data-tagsinputcls="tagsinputcls" multiple >
                                                    <option value=""><?php echo $this->lang->line('select_from_user')?></option>
                                                        <?php
                                                            if(!empty($user_list))
                                                            {
                                                                foreach($user_list as $val)
                                                                {
                                                                    $is_selected = !empty($editRecord[0]['from_user_id']) && $editRecord[0]['from_user_id'] == $val['id'];
                                                                    ?>
                                                                     <option value="<?php echo $val['id']; ?>" <?php if($is_selected) echo 'selected="selected"'; ?>><?php echo ucwords($val['name']); ?></option>
                                                                    <?php
                                                                }
                                                            }
                                                        ?>
                                       
										        </select>                                           
                                            </div>
                                            <div class="error hidden from_user_error"><?php echo $this->lang->line('please_select_from_user')?></div>
                                        </div>
                                    </div>
                                </div>
								<div class="col-md-4">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('to_user_name')?> <span style="color:#F00">*</span></label>
                                        <div class="multiselect_select">
                                            <div class="select_box">
                                                <select id="to_user_id" name="to_user_id" class="form-control name to_user_id dropdown-content" data-tagsinputcls="tagsinputcls" multiple >
                                                    <option value=""><?php echo $this->lang->line('select_to_user')?></option>
                                                    <?php
                                                            if(!empty($user_list))
                                                            {
                                                                foreach($user_list as $val)
                                                                {
                                                                    $is_selected = !empty($editRecord[0]['to_user_id']) && $editRecord[0]['to_user_id'] == $val['id'];
                                                                    ?>
                                                                     <option value="<?php echo $val['id']; ?>" <?php if($is_selected) echo 'selected="selected"'; ?>><?php echo ucwords($val['name']); ?></option>
                                                                    <?php
                                                                }
                                                            }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="error hidden to_user_error"><?php echo $this->lang->line('please_select_to_user')?></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="eye_to_eye_date"><?php echo $this->lang->line('date_of_transaction')?> <span style="color:#F00">*</span></label>
                                        <input id="eye_to_eye_date" name="eye_to_eye_date" class="form-control eye_to_eye_date datepicker " type="text" value="<?php if(!empty($editRecord)) echo date("d-m-Y",strtotime($editRecord[0]['eye_to_eye_date'])); ?>" placeholder="<?php echo $this->lang->line('date_of_transaction')?>" >
										<div class="error hidden eye_to_eye_date_error"><?php echo $this->lang->line('please_select_date_transaction')?></div>
                                    </div>
                                </div>
                              </div>
							<?php 
						}
						else
						{ ?>
							<div class="row">
							<div class="col-md-6">
                                <div class="form-group secllist">
                                    <label for="heard"><?php echo $this->lang->line('to_user_name')?> <span style="color:#F00">*</span></label>
                                        <div class="multiselect_select">
                                            <div class="select_box">
                                                <select id="to_user_id" name="to_user_id" class="form-control name to_user_id dropdown-content" data-tagsinputcls="tagsinputcls" multiple required>
                                            <option value=""><?php echo $this->lang->line('select_to_user')?></option>
											<?php
											if(!empty($user_list))
											{
												foreach($user_list as $val)
												{
													$is_selected = !empty($editRecord[0]['to_user_id']) && $editRecord[0]['to_user_id'] == $val['id'];
													?>
													 <option value="<?php echo $val['id']; ?>" <?php if($is_selected) echo 'selected="selected"'; ?>><?php echo ucwords($val['name']); ?></option>
															<?php
														}
													}
											?>
										</select>
                                        <div class="error hidden to_user_error"><?php echo $this->lang->line('please_select_to_user')?></div>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="eye_to_eye_date"><?php echo $this->lang->line('date_of_transaction')?> <span style="color:#F00">*</span></label>
                                        <input id="eye_to_eye_date" required name="eye_to_eye_date" class="form-control eye_to_eye_date datepicker " type="text" value="<?php if(!empty($editRecord)) echo date("d-m-Y",strtotime($editRecord[0]['eye_to_eye_date'])); ?>" placeholder="<?php echo $this->lang->line('date_of_transaction')?>" >
										<div class="error hidden eye_to_eye_date_error"><?php echo $this->lang->line('please_select_date_transaction')?></div>
                                    </div>
                                </div>
                              </div>
						<?php } ?>	
							<div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
										<label for="select-multi-input"><?php echo $this->lang->line('location')?> <span style="color:#F00">*</span></label>
										<input id="location" name="location" maxlength="255" placeholder="<?php echo $this->lang->line('enter_location')?>" class="form-control location" type="text" required value="<?php echo!empty(set_value('location')) ? set_value('location') : (!empty($editRecord[0]['location']) ? $editRecord[0]['location'] : ''); ?>">
                                            <div class="error hidden location_error"><?php echo $this->lang->line('please_enter_location')?></div>
                                    </div>
                                </div>
                            </div>
							<div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="emailAddress"><?php echo $this->lang->line('email_address')?> 
                                        </label>
                                        <input type="email" name="email" maxlength="100" autocapitalize="none" value="<?php if(!empty($editRecord)) echo $editRecord[0]['email']; ?>" placeholder="<?php echo $this->lang->line('enter_email')?>" class="form-control email" id="emailAddress">
                                        <div class="error hidden email_error"><?php echo $this->lang->line('please_enter_email_address')?></div>
                                    </div>
                                </div>
								<div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="mobile"><?php echo $this->lang->line('mobile_number')?> <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" maxlength="10" inputmode="numeric" pattern="[0-9]{10}" onkeypress="return isNumberKey(event)" name="mobile" required value="<?php if(!empty($editRecord)) echo $editRecord[0]['mobile']; ?>" placeholder="<?php echo $this->lang->line('enter_mobile_number')?>" class="form-control phone_number" id="mobile">
                                        <div class="error hidden phone_number_error"><?php echo $this->lang->line('please_enter_mobile_number')?></div>
                                    </div>
                                </div>
							</div>
							<div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="topic_of_discussion"><?php echo $this->lang->line('topic_of_discussion')?><span class="text-danger">*</span></label>
                                        <textarea id="topic_of_discussion" class="form-control  topic_of_discussion" required placeholder="<?php echo $this->lang->line('enter_topic_of_discussion')?>" name="topic_of_discussion"><?php echo!empty(set_value('topic_of_discussion')) ? set_value('topic_of_discussion') : (!empty($editRecord[0]['topic_of_discussion']) ? $editRecord[0]['topic_of_discussion'] : ''); ?></textarea>
                                        <div class="error hidden discussion_error"><?php echo $this->lang->line('please_enter_discussion')?></div>
										</div>
									</div>
								</div>	
							<div class="row">
                            <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="ourTeam">Approve Status</label>
                                        <select id="is_approved" tabindex="21" name="is_approved" class="form-control" >
                                            <option value="1" <?php if(!empty($editRecord[0]['is_approved']) && $editRecord[0]['is_approved'] == "1") echo 'selected'; ?> >Pending</option>
                                            <option value="2" <?php if(!empty($editRecord[0]['is_approved']) && $editRecord[0]['is_approved'] == "2") echo 'selected'; ?> >Approved</option>
                                            <option value="3" <?php if(!empty($editRecord[0]['is_approved']) && $editRecord[0]['is_approved'] == "3") echo 'selected'; ?> >Reject</option>
                                            </select>
                                    </div>
                            </div>
                            <div class="col-lg-4 divreason">
                                    <div class="form-group">
                                        <label for="reason">Reason <span id="reason_required" class="text-danger">*</span></label>
                                        <input name="reason" id="reason" type="text" maxlength="255" value="<?php if(!empty($editRecord)) echo htmlspecialchars((string) $editRecord[0]['reason'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="Enter reason" class="form-control reason">
                                    </div>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
                <div class="row nav-row">
                    <div class="col-lg-12 col-md-12">
                        <div class="form-group m-b-0">
                            <input type="hidden" name="id" id="exiting_id" value="<?= !empty($editRecord[0]['id']) ? $editRecord[0]['id'] : ''; ?>" />
                             <input type="hidden" name="save" id="" value="submitForm" />
							<button type="submit" class="btn btn-primary submitbtncls" id="save" title="<?php echo $this->lang->line('save_record'); ?>" value="submitForm" name="save"><?php echo $this->lang->line('save')?></button>
							<button type="button" class="btn btn-secondary waves-effect m-l-5 cancel_form" title="Cancel"><?php echo $this->lang->line('cancel')?></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
