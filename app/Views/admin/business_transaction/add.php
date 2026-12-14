<?php

if(!empty($editRecord))
{
	$url = $this->config->item('admin_base_url').'business_transaction/update_data';
	$flag = "Edit";
}
else
{
	$url = $this->config->item('admin_base_url').'business_transaction/insert_data';
	$flag = "Add";
}
?>

<style>
	.business_form .field-invalid {
		border-bottom-color: #f44336 !important;
	}
</style>

<form data-parsley-validate novalidate autocomplete="off" action="<?php echo $url ?>" enctype="multipart/form-data" method="post" class="business_form" id="dataform">
    <div class="content-page">
        <!-- Start content -->
        <div class="content">
            <div class="container-fluid">
                <div class="row">
					<div class="col-lg-12">
						<div class="page-title-box">
							<h4 class="page-title"><?=$flag?> <?php echo $this->lang->line('business_transaction')?> </h4>
							<ol class="breadcrumb p-0 m-0">
									<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>"><?php echo $this->lang->line('dashboard')?></a></li>
									<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'business_transaction'; ?>"><?php echo $this->lang->line('business_transaction')?></a></li>
									<li class="breadcrumb-item active"><?=$flag?> <?php echo $this->lang->line('business_transaction')?> </li>
							</ol>
						</div>
					</div>
						<div class="col-12">
						<div class="card-box">
						<?php

						if($this->admin_session['role_type'] == '2' || $this->admin_session['role_type'] == '1')
						{
						?>
             		 <div class="row">
						<div class="col-lg-4">
							<div class="form-group">
                        <label for="heard"><?php echo $this->lang->line('business_type')?></label>
                        <select id="business_type" name="business_type" class="form-control business_type user_listing" onchange="myFunction(this)" required>
                            <option value="1" <?php if(!empty($editRecord) && $editRecord[0]['business_type'] == 1) echo 'selected'; if(!empty($editRecord) ==2) echo " disabled1" ;?>><?php echo $this->lang->line('business')?></option>
							<option value="2" <?php if(!empty($editRecord) && $editRecord[0]['business_type'] == 2) echo 'selected'; if(!empty($editRecord) ==1) echo " disabled1" ; ?>><?php echo $this->lang->line('referral')?></option>
						</select>
                    	</div>
					</div>

                    <div class="col-lg-4">
                         <div class="form-group">
                         	<label for="heard"><?php echo $this->lang->line('from_user_name')?> <span class="text-danger">*</span></label>

                         	<div class="multiselect_select">
                                <div class="select_box">
                                    <select id="from_user_id" name="from_user_id" class="form-control from_username dropdown-content" data-tagsinputcls="tagsinputcls" multiple required>
                                        <option value=""><?php echo $this->lang->line('select_from_user')?></option>
                                            <?php
                                                if(!empty($user_list))
                                                {
                                                    foreach($user_list as $val)
                                                    {
                                                        $selected = !empty($editRecord) && $editRecord[0]['from_user_id'] == $val['id'];
                                                        ?>
                                                         <option value="<?php echo $val['id']; ?>" <?php if($selected) echo 'selected="selected"'; ?>><?php echo ucwords($val['name']); ?></option>
                                                        <?php
                                                    }
                                                }
                                            ?>
                                                                	 
			                        </select>									
								</div>
								<div class="error hidden from_username_error"><?php echo $this->lang->line('please_select_from_user')?></div>	
							</div>
						</div>	
					</div> 

				 	<div class="col-lg-4">
                         <div class="form-group">
                         	<label for="heard"><?php echo $this->lang->line('to_user_name')?> <span class="text-danger">*</span></label>
                         	<div class="multiselect_select">
                                <div class="select_box">
                                    <select id="to_user_id" name="to_user_id" class="form-control  to_username dropdown-content" data-tagsinputcls="tagsinputcls" multiple required>
                                        <option value=""><?php echo $this->lang->line('select_to_user')?></option>
                                        <?php
                                                if(!empty($user_list))
                                                {
                                                    foreach($user_list as $val)
                                                    {
                                                        $selected = !empty($editRecord) && $editRecord[0]['to_user_id'] == $val['id'];
                                                        ?>
                                                         <option value="<?php echo $val['id']; ?>" <?php if($selected) echo 'selected="selected"'; ?>><?php echo ucwords($val['name']); ?></option>
                                                        <?php
                                                    }
                                                }
                                        ?>                         	 
                        			</select>									
								</div>	
								<div class="error hidden to_username_error"><?php echo $this->lang->line('please_select_to_user')?></div>
							</div>
						</div>	
					</div> 
				</div>

				<?php
					}
					else
					{ ?>
				 <div class="row">
	                <div class="col-lg-6">
						<div class="form-group">
	                      <label for="heard"><?php echo $this->lang->line('business_type')?></label>
	                      <select id="business_type" name="business_type" class="form-control business_type" onchange="myFunction(this)" <?php if(!empty($editRecord)) echo "disabled"; ?> >
	                          <option value="1" <?php if(!empty($editRecord) && $editRecord[0]['business_type'] == 1) echo 'selected'; if(!empty($editRecord) ==2) echo " disabled" ;?>><?php echo $this->lang->line('business')?></option>
							  <option value="2" <?php if(!empty($editRecord) && $editRecord[0]['business_type'] == 2) echo 'selected'; if(!empty($editRecord) ==1) echo " disabled" ; ?>><?php echo $this->lang->line('referral')?></option>
							</select>
	                  	</div>
					</div>

						<?php
							if(!empty($editRecord)){
								?>
									<input type="hidden" name="business_type" value="<?php echo $editRecord[0]['business_type']; ?>">
								<?php
							}
						?>

		                <div class="col-lg-6">
		                	<div class="form-group secllist">
		                        <label for="heard"><?php echo $this->lang->line('to_user_name')?> <span class="text-danger">*</span></label>
								<div class="multiselect_select">
									<div class="select_box">
										<select id="to_user_id" name="to_user_id" class="form-control to_user_id dropdown-content" data-tagsinputcls="tagsinputcls" multiple required>
											<option value=""><?php echo $this->lang->line('select_to_user')?></option>
										<?php 
											if(!empty($user_list)){
												foreach($user_list as $val){
													$selected = !empty($editRecord) && $editRecord[0]['to_user_id'] == $val['id'];
									?>
											<option value="<?php echo $val['id']; ?>" <?php if($selected) echo 'selected="selected"'; ?>><?php echo ucwords($val['name']); ?></option>
										<?php
												}
											}
										?>
										</select>
									<div class="error hidden to_user_id_error"><?php echo $this->lang->line('please_select_to_user')?></div>
								</div>
							</div>
						</div>
					</div>
          		</div>
					<?php }
                        $month = array(
                          1=>"January",
                          2=>"February",
                          3=>"March",
                          4=>"April",
                          5=>"May",
                          6=>"June",
                          7=>"July",
                          8=>"August",
                          9=>"September",
                          10=>"October",
                          11=>"November",
                          12=>"December"
                        );
                        ?>
						 <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="month"> <?php echo $this->lang->line('month_year')?> <span class="text-danger">*</span></label>
                                    <input type="text" name="month" value="<?php if(!empty($editRecord)) echo $month[$editRecord[0]['month']].' '.$editRecord[0]['year']; ?>" placeholder="<?php echo $this->lang->line('select_month_year')?>" class="form-control month monthpicker">
                                    <div class="error hidden month_error"><?php echo $this->lang->line('please_select_month_year')?></div>
                                </div>
                            </div>
							<div class="col-lg-6">
                                <div class="form-group">
                                    <label for="week"><?php echo $this->lang->line('week')?> <span class="text-danger">*</span></label>

                                    <select id="week" name="week" class="form-control week user_listing">
                                        <option value=""><?php echo $this->lang->line('select_week')?></option>
                                        <option value="1" <?php if(!empty($editRecord) && $editRecord[0]['week'] == 1) echo 'selected'; ?>><?php echo $this->lang->line('1st')?></option>
									    <option value="2" <?php if(!empty($editRecord) && $editRecord[0]['week'] == 2) echo 'selected'; ?>><?php echo $this->lang->line('2nd')?></option>
										<option value="3" <?php if(!empty($editRecord) && $editRecord[0]['week'] == 3) echo 'selected'; ?>><?php echo $this->lang->line('3rd')?></option>
										<option value="4" <?php if(!empty($editRecord) && $editRecord[0]['week'] == 4) echo 'selected'; ?>><?php echo $this->lang->line('4th')?></option>
										<option value="5" <?php if(!empty($editRecord) && $editRecord[0]['week'] == 5) echo 'selected'; ?>><?php echo $this->lang->line('5th')?></option>
										</select>
                                    <div class="error hidden week_error"><?php echo $this->lang->line('please_select_week')?></div>
                                </div>
                            </div>
                        </div>
					<div class="form-control-section referalcls" <?php if(empty($editRecord) || $editRecord[0]['business_type'] == 1) echo 'style="display:none;"'; ?>>
						<div class="row">
							<div class="col-lg-6">
								<div class="form-group">
									<label for="select-multi-input"><?php echo $this->lang->line('referrel_type')?> </label></br>
									<label class="radio-inline">
									<input id="referral_type" type="radio" name="referral_type" class="from-control" value="1" <?php if(!empty($editRecord) && $editRecord[0]['referral_type'] == 1) echo "checked"; ?> <?php if(!isset($editRecord)) echo 'checked'; ?> required><?php echo $this->lang->line('personal')?> </br>
									</label>
									<label class="radio-inline">
									<input id="referral_type_friend" type="radio" name="referral_type" value="2" <?php if(!empty($editRecord) && $editRecord[0]['referral_type'] == 2) echo "checked"; ?> required><?php echo $this->lang->line('friend')?>
									</label>
									<div class="error hidden referral_type_error">Please select a referral type.</div>

								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group">
									<label for="select-multi-input"><?php echo $this->lang->line('referrel_status')?> </label></br>
									<label class="radio-inline">
									<input id="referral_status" type="radio" name="referral_status" class="from-control" value="1" <?php if(!empty($editRecord) && $editRecord[0]['referral_status'] == 1) echo "checked"; ?> <?php if(!isset($editRecord)) echo 'checked'; ?> required> <?php echo $this->lang->line('you_can_call')?> </br>
									</label>
									<label class="radio-inline">
									<input id="referral_status_message" type="radio" name="referral_status" value="2" <?php if(!empty($editRecord) && $editRecord[0]['referral_status'] == 2) echo "checked"; ?> required> <?php echo $this->lang->line('you_can_message')?>
									</label>
									<label class="radio-inline">
									<input id="referral_status_email" type="radio" name="referral_status" value="3" <?php if(!empty($editRecord) && $editRecord[0]['referral_status'] == 3) echo "checked"; ?> required> <?php echo $this->lang->line('you_can_email')?>
									</label>
									<div class="error hidden referral_status_error">Please select a referral status.</div>
								</div>
							</div>
                        </div>
						<div class="row">
								<div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="referral_name"><?php echo $this->lang->line('referral_name')?> <span class="text-danger">*</span></label>
                                        <input name="referral_name" type="text" maxlength="100" pattern="[A-Za-z ]{2,100}" value="<?php if(!empty($editRecord)) echo $editRecord[0]['referral_name']; ?>" placeholder="<?php echo $this->lang->line('enter_referral_name')?>" class="form-control referral_name" required>
                                        <div class="error hidden referral_name_error"><?php echo $this->lang->line('please_enter_referral_name')?></div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="referral_email"><?php echo $this->lang->line('referral_email')?> <span class="text-danger">*</span>
                                        </label>
                                        <input type="email" name="referral_email" maxlength="100" autocapitalize="none" value="<?php if(!empty($editRecord)) echo $editRecord[0]['referral_email']; ?>" placeholder="<?php echo $this->lang->line('enter_referral_email')?>" class="form-control referral_email" id="referral_email" required>
                                        <div class="error hidden referral_email_error">Please enter a valid referral email address.</div>
                                    </div>
                                </div>
								<div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="referral_phone"><?php echo $this->lang->line('referral_mobile')?> <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" maxlength="10" inputmode="numeric" pattern="[0-9]{10}" onkeypress="return isNumberKey(event)" name="referral_phone" value="<?php if(!empty($editRecord)) echo $editRecord[0]['referral_phone']; ?>" placeholder="<?php echo $this->lang->line('enter_referral_mobile')?>" class="form-control referral_phone" id="mobile" required>
                                        <div class="error hidden referral_phone_error"><?php echo $this->lang->line('please_enter_referral_mobile')?></div>
                                    </div>
                                </div>
							</div>
						</div>
						<div class="row">
						 <div class="col-lg-4 col-md-6">
		                  <div class="form-group">
		                      <label for="amount"><?php echo $this->lang->line('amount')?> <span class="text-danger">*</span></label>
		                      <input name="amount" type="text" id="amount" inputmode="decimal" maxlength="18" value="<?php if(!empty($editRecord)) echo $editRecord[0]['amount']; ?>" placeholder="<?php echo $this->lang->line('enter_amount')?>" data-a-sign="&#x20B9; " class="form-control amount autonumber" required>
		                      <div class="error hidden amount_error"><?php echo $this->lang->line('please_enter_amount')?></div>
		                  </div>
		                </div>
						</div>
					<div class="form-control-section businesscls" <?php if(!empty($editRecord) && $editRecord[0]['business_type'] == 2) echo 'style="display:none;"'; ?>>
						<div class="row">
							<div class="col-lg-6">
								<div class="form-group">
									<label for="relation">Relationship with member</label>
									<input id="relation" name="relation" type="text" maxlength="150" class="form-control"
										value="<?php echo htmlspecialchars((string) (!empty($editRecord) ? ($editRecord[0]['relation'] ?? '') : ''), ENT_QUOTES, 'UTF-8'); ?>"
										placeholder="e.g. Konnect Partner">
								</div>
							</div>
						</div>
						
							<div class="row">
							<div class="col-lg-3">
								<div class="form-group">
									<label for="select-multi-input"><?php echo $this->lang->line('business_transaction_type')?> </label></br>
									<label class="radio-inline">
									<input id="business_transaction_type" type="radio" name="business_transaction_type" class="from-control"  value="1" <?php if(!empty($editRecord) && $editRecord[0]['business_transaction_type'] == 1) echo "checked"; ?> <?php if(!isset($editRecord)) echo 'checked'; ?>> <?php echo $this->lang->line('new_business')?> </br>
									</label>
									<label class="radio-inline">
									<input id="business_transaction_type" type="radio" name="business_transaction_type" value="2" <?php if(!empty($editRecord) && $editRecord[0]['business_transaction_type'] == 2) echo "checked"; ?>> <?php echo $this->lang->line('repeat_business')?>
									</label>
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="select-multi-input"><?php echo $this->lang->line('business_contact_type')?> </label></br>
									<label class="radio-inline">
									<input id="contact_type" type="radio" name="contact_type" class="from-control"  value="1" <?php if(!empty($editRecord) && $editRecord[0]['contact_type'] == 1) echo "checked"; ?> <?php if(!isset($editRecord)) echo 'checked'; ?>> <?php echo $this->lang->line('personal')?> </br>
									</label>
									<label class="radio-inline">
									<input id="contact_type" type="radio" name="contact_type" value="2" <?php if(!empty($editRecord) && $editRecord[0]['contact_type'] == 2) echo "checked"; ?>> <?php echo $this->lang->line('friend')?>
									</label>
									<label class="radio-inline">
										<input type="radio" name="contact_type" value="3" <?php if(!empty($editRecord) && $editRecord[0]['contact_type'] == 3) echo "checked"; ?>> Tier 3+
									</label>

								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group ">
									<label for="select-multi-input reviews"><?php echo $this->lang->line('review')?> <span class="text-danger">*</span></label></br>
									<label class="radio-inline">
									<input id="reviews" type="radio" name="reviews"  value="1" <?php if(!empty($editRecord) && $editRecord[0]['reviews'] == 1) echo "checked"; ?> > <?php echo $this->lang->line('best')?> </br>
									</label>
									<label class="radio-inline">
									<input id="reviews" type="radio" name="reviews" value="2" <?php if(!empty($editRecord) && $editRecord[0]['reviews'] == 2) echo "checked"; ?>> <?php echo $this->lang->line('good')?>
									</label>
									<label class="radio-inline">
									<input id="reviews" type="radio" name="reviews" value="3" <?php if(!empty($editRecord) && $editRecord[0]['reviews'] == 3) echo "checked"; ?>> <?php echo $this->lang->line('fair')?>
									</label>
									<label class="radio-inline">
									<input id="reviews" type="radio" name="reviews" value="4" <?php if(!empty($editRecord) && $editRecord[0]['reviews'] == 4) echo "checked"; ?>> <?php echo $this->lang->line('can_improve')?>
									</label>
									<div class="error hidden reviewscls_error"><?php echo $this->lang->line('please_select_review')?></div>
									</div>
								</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="ratting"> <?php echo $this->lang->line('ratting')?> <span class="text-danger">*</span></label>
									<div class="businesspayment ">
										<fieldset class="rating"  name="ratting">
											<input type="radio" id="star5" name="ratting" value="5" <?php if(!empty($editRecord) && $editRecord[0]['ratting'] == 5) echo "checked"; ?> /><label class = "full" for="star5" title="Awesome - 5 stars"></label>
											<input type="radio" id="star4" name="ratting" value="4" <?php if(!empty($editRecord) && $editRecord[0]['ratting'] == 4) echo "checked"; ?> /><label class = "full" for="star4" title="Pretty good - 4 stars"></label>
											<input type="radio" id="star3" name="ratting" value="3" <?php if(!empty($editRecord) && $editRecord[0]['ratting'] == 3) echo "checked"; ?>/><label class = "full" for="star3" title="Meh - 3 stars"></label>
											<input type="radio" id="star2" name="ratting"  value="2" <?php if(!empty($editRecord) && $editRecord[0]['ratting'] == 2) echo "checked"; ?> /><label class = "full" for="star2" title="Kinda bad - 2 stars"></label>
											<input type="radio" id="star1" name="ratting"  value="1" <?php if(!empty($editRecord) && $editRecord[0]['ratting'] == 1) echo "checked"; ?>/><label class = "full" for="star1" title="Sucks big time - 1 star"></label>
										</fieldset>
									</div>
									<div class="error hidden rattingstar_error"><?php echo $this->lang->line('please_select_ratting')?></div>
								</div>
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
                                        <label for="ourTeam">Reject Reason</label>
                                         <input name="reason" id="reason" type="text" maxlength="500" value="<?=!empty($editRecord[0]['reason'])?$editRecord[0]['reason']:''?>" placeholder="<?php echo $this->lang->line('enter_reason')?>" class="form-control reason">
                                         <div class="error hidden reason_error">Please enter a reject reason.</div>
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
