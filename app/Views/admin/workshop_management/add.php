<?php

if(!empty($editRecord))
{
	$url = $this->config->item('admin_base_url').'workshop_management/update_data';
	$flag = "Edit";
}
else
{
	$url = $this->config->item('admin_base_url').'workshop_management/insert_data';
	$flag = "Add";
}

$workshop_image = $this->config->item('asset_images').'logo_business.png';
if (!empty($editRecord[0]['image'])) {
	$image_path = $this->config->item('workshop_pic_big_path').$editRecord[0]['image'];
	if (is_file($image_path)) {
		$workshop_image = $this->config->item('workshop_pic_big_url').$editRecord[0]['image'];
	}
}
?>

<form data-parsley-validate novalidate autocomplete="off" action="<?php echo $url ?>" enctype="multipart/form-data" method="post" id="dataform">
    <div class="content-page">
        <!-- Start content -->
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
						<div class="page-title-box">
							<h4 class="page-title"><?=$flag?> <?php echo $this->lang->line('workshop_short'); ?></h4>
								<ol class="breadcrumb p-0 m-0">
									<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>">Dashboard</a></li>
									<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'workshop_management'; ?>"><?php echo $this->lang->line('workshop_long'); ?></a></li>
									<li class="breadcrumb-item active"><?=$flag?> <?php echo $this->lang->line('workshop_short'); ?></li>
								</ol>
						</div>
					</div>

                    <div class="col-9">
						<div class="card-box">
						
						    <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                            <label for="select-multi-input"><?php echo $this->lang->line('workshop_name'); ?><span style="color:#F00">*</span></label>
                                            <input id="name" name="name" placeholder="<?php echo $this->lang->line('workshop_name'); ?>" class="form-control name" type="text" value="<?php echo!empty(set_value('name')) ? set_value('name') : (!empty($editRecord[0]['name']) ? $editRecord[0]['name'] : ''); ?>">
											<div class="error name_error hidden"><?php echo $this->lang->line('provide_workshop_name'); ?></div>
											<label class="error"><?php echo form_error('name'); ?></label>
									</div>
                                </div>
									
                            	<div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('user_name')?><span class="text-danger">*</span></label>
                                        <div class="multiselect_select">
                          					<div class="select_box">
                                        		<select id="to_user" name="user_id" autocomplete="off" class="form-control user_id dropdown-content" data-tagsinputcls="tagsinputcls" multiple required>
                                       
                                            		<option value="">Select User</option>
                                            	<?php 
				                                  	if(!empty($to_user)){
				                                  		foreach($to_user as $val){
				                                            $selected = (!empty($editRecord[0]['user_id']) && $editRecord[0]['user_id'] == $val['id']) ? 'selected="selected"' : '';
				                              	?>
				                                	<option value="<?php echo $val['id']; ?>" <?php echo $selected; ?>><?php echo ucwords($val['name']); ?></option>
				                              	<?php
				                                  		}
				                                	}
				                              	?>
                                      											
												</select>
                                        		
                                        	</div>
                                        	<div class="error hidden user_id_error"><?php echo $this->lang->line('please_select_user_name'); ?></div>
                                		</div>
                                    </div>
                                </div>															
							</div>
							
							<div class="row">
								<div class="col-md-12">
                                    <div class="form-group">
                                        <label for="select-multi-input"><?php echo $this->lang->line('description')?></label>
                                        <textarea id="description" name="description" placeholder="<?php echo $this->lang->line('description')?>" class="form-control description" type="text"><?php echo!empty(set_value('description')) ? set_value('description') : (!empty($editRecord[0]['description']) ? $editRecord[0]['description'] : ''); ?></textarea>
                                    </div>
                                </div>	
							</div>

							<div class ="row">
								
								<div class="col-md-6">	
									<div class ="from-group" >
										<label for ="start_date"><?php echo $this->lang->line('start_date')?><span style="color:#F00">*</span></label>
										<input id="start_date" name="start_date"  type="text" required class="form-control start_date datepicker" value="<?php if(!empty($editRecord)) echo date('d-m-Y',strtotime($editRecord[0]['start_date'])); ?>" placeholder="<?php echo $this->lang->line('start_date')?>" >
										
										<div class="error hidden start_date_error"><?php echo $this->lang->line('please_enter_start_date'); ?></div>
										<div class="error hidden start_date_range_error">Start date must be today or a future date.</div>
											<label class="error"><?php echo form_error('start_date'); ?></label>
                                    </div>
								</div>
								<div class="col-md-6">	
									<div class ="from-group">
										<label for ="end_date"><?php echo $this->lang->line('end_date')?><span style="color:#F00">*</span></label>
										<input id="end_date" name="end_date" type="text" required class="form-control end_date datepicker" value="<?php if(!empty($editRecord)) echo date('d-m-Y',strtotime($editRecord[0]['end_date'])); ?>" placeholder="<?php echo $this->lang->line('end_date')?>" >
										
										<div class="error hidden end_date_error"><?php echo $this->lang->line('please_enter_end_date'); ?></div>
										<div class="error hidden end_date_range_error">End date must be the same as or after the start date.</div>
											<label class="error"><?php echo form_error('end_date'); ?></label>
										</div>
								</div>
							</div>

							<div class ="row">
								
								<div class="col-md-6">	
									<div class ="from-group" >
										<label for ="start_time"><?php echo $this->lang->line('start_time')?><span style="color:#F00">*</span></label>
										<input id="start_time" name="start_time"  type="time" required class="form-control start_time" value="<?php if(!empty($editRecord)) echo date('H:i',strtotime($editRecord[0]['start_time'])); ?>" placeholder="<?php echo $this->lang->line('start_time')?>" >
										
										<div class="error hidden start_time_error"><?php echo $this->lang->line('please_enter_start_time'); ?></div>
											<label class="error"><?php echo form_error('start_time'); ?></label>
                                    </div>
								</div>
								<div class="col-md-6">	
									<div class ="from-group">
										<label for ="end_time"><?php echo $this->lang->line('end_time')?><span style="color:#F00">*</span></label>
										<input id="end_time" name="end_time" type="time" required class="form-control end_time" value="<?php if(!empty($editRecord)) echo date('H:i',strtotime($editRecord[0]['end_time'])); ?>" placeholder="<?php echo $this->lang->line('end_time')?>" >
										
										<div class="error hidden end_time_error"><?php echo $this->lang->line('please_enter_end_time'); ?></div>
											<label class="error"><?php echo form_error('end_time'); ?></label>
										</div>
								</div>
							</div>

							<div class="row">
									<div class="col-md-12">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?php echo $this->lang->line('address'); ?><span style="color:#F00">*</span></label>
                                            <input id="address" name="address" placeholder="Address" class="form-control address" required type="text" value="<?php echo!empty(set_value('address')) ? set_value('address') : (!empty($editRecord[0]['address']) ? $editRecord[0]['address'] : ''); ?>">
                                            <div class="error hidden address_error"><?php echo $this->lang->line('enter_address'); ?></div>
											<label class="error"><?php echo form_error('address'); ?></label>
                                        </div>
                                    </div>	
							</div>		

							<div class="row">
								<div class="col-md-4">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('state_name'); ?><span style="color:#F00">*</span></label>
                                        <select id="heard" name="state_id" class="form-control state_name statecls user_listing" required>
                                            <option value=""><?php echo $this->lang->line('select_state'); ?></option>
												<?php
												if(!empty($state_list))
													{
														foreach($state_list as $row)
														{
															
														?>					
														 <option value="<?php echo $row['id'] ?>" <?php if(!empty($editRecord) && $editRecord[0]['state_id'] == $row['id']) echo 'selected'; ?>><?= ucwords($row['state_name']);?></option>
														<?php
														}
													}
												?>
                                        </select>
										<div class="error hidden state_name_error"><?php echo $this->lang->line('please_select_state_name'); ?></div>	
                                        <label class="error"><?php echo form_error('state_name'); ?></label>
                                    </div>
                                </div>

								<div class="col-md-4">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('city_name'); ?><span style="color:#F00">*</span></label>
                                        <select id="heard" name="city_id" class="form-control city_name citycls user_listing" required>
                                            <option value=""><?php echo $this->lang->line('select_city'); ?></option>
											<?php
											if(!empty($citylist))
												{
													foreach($citylist as $row)							
													{
														?>
														<option value="<?php echo $row['id'] ?>" <?php if(!empty($editRecord) && $editRecord[0]['city_id'] == $row['id']) echo 'selected'; ?>><?= ucwords($row['city_name'])?></option>
														<?php
													}
												}
														?>
                                        </select>
										<div class="error hidden city_name_error"><?php echo $this->lang->line('please_select_city_name'); ?></div>
                                        <label class="error"><?php echo form_error('city_name'); ?></label>
                                    </div>
                                </div>

								<div class="col-md-4">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('area_name'); ?></label>
                                        <select id="heard" name="area_id" class="form-control area_name areacls user_listing">
                                            <option value=""><?php echo $this->lang->line('select_area'); ?></option>								<?php
											if(!empty($arealist))
												{
													foreach($arealist as $row)
													{
														?>
														<option value="<?php echo $row['id'] ?>" <?php if(!empty($editRecord) && $editRecord[0]['area_id'] == $row['id']) echo 'selected'; ?>><?= ucwords($row['area_name'])?></option>
														<?php
													}
												}
														?>
                                        </select>
                                        <div class="error hidden area_name_error"><?php echo $this->lang->line('please_select_area_name'); ?></div>
										<label class="error"><?php echo form_error('area_name'); ?></label>
										
                                    </div>
                                </div>
                            </div>

                            <div class="row"> 
								<div class="col-md-4">
									<div class="from-group">
											<label class="error"><?php echo form_error('end_date'); ?></label>
										</div>
								</div>
							</div>

							<div class ="row">
								
								<div class="col-md-6">	
									<div class ="from-group" >
										<label for ="start_time"><?php echo $this->lang->line('start_time')?><span style="color:#F00">*</span></label>
										<input id="start_time" name="start_time"  type="time" required class="form-control start_time" value="<?php if(!empty($editRecord)) echo date('H:i',strtotime($editRecord[0]['start_time'])); ?>" placeholder="<?php echo $this->lang->line('start_time')?>" >
										
										<div class="error hidden start_time_error"><?php echo $this->lang->line('please_enter_start_time'); ?></div>
											<label class="error"><?php echo form_error('start_time'); ?></label>
                                    </div>
								</div>
								<div class="col-md-6">	
									<div class ="from-group">
										<label for ="end_time"><?php echo $this->lang->line('end_time')?><span style="color:#F00">*</span></label>
										<input id="end_time" name="end_time" type="time" required class="form-control end_time" value="<?php if(!empty($editRecord)) echo date('H:i',strtotime($editRecord[0]['end_time'])); ?>" placeholder="<?php echo $this->lang->line('end_time')?>" >
										
										<div class="error hidden end_time_error"><?php echo $this->lang->line('please_enter_end_time'); ?></div>
											<label class="error"><?php echo form_error('end_time'); ?></label>
										</div>
								</div>
							</div>

							<div class="row">
									<div class="col-md-12">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?php echo $this->lang->line('address'); ?><span style="color:#F00">*</span></label>
                                            <input id="address" name="address" placeholder="Address" class="form-control address" required type="text" value="<?php echo!empty(set_value('address')) ? set_value('address') : (!empty($editRecord[0]['address']) ? $editRecord[0]['address'] : ''); ?>">
                                            <div class="error hidden address_error"><?php echo $this->lang->line('enter_address'); ?></div>
											<label class="error"><?php echo form_error('address'); ?></label>
                                        </div>
                                    </div>	
							</div>		

							<div class="row">
								<div class="col-md-4">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('state_name'); ?><span style="color:#F00">*</span></label>
                                        <select id="heard" name="state_id" class="form-control state_name statecls user_listing" required>
                                            <option value=""><?php echo $this->lang->line('select_state'); ?></option>
												<?php
												if(!empty($state_list))
													{
														foreach($state_list as $row)
														{
															
														?>					
														 <option value="<?php echo $row['id'] ?>" <?php if(!empty($editRecord) && $editRecord[0]['state_id'] == $row['id']) echo 'selected'; ?>><?= ucwords($row['state_name']);?></option>
														<?php
														}
													}
												?>
                                        </select>
										<div class="error hidden state_name_error"><?php echo $this->lang->line('please_select_state_name'); ?></div>	
                                        <label class="error"><?php echo form_error('state_name'); ?></label>
                                    </div>
                                </div>

								<div class="col-md-4">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('city_name'); ?><span style="color:#F00">*</span></label>
                                        <select id="heard" name="city_id" class="form-control city_name citycls user_listing" required>
                                            <option value=""><?php echo $this->lang->line('select_city'); ?></option>
											<?php
											if(!empty($citylist))
												{
													foreach($citylist as $row)							
													{
														?>
														<option value="<?php echo $row['id'] ?>" <?php if(!empty($editRecord) && $editRecord[0]['city_id'] == $row['id']) echo 'selected'; ?>><?= ucwords($row['city_name'])?></option>
														<?php
													}
												}
														?>
                                        </select>
										<div class="error hidden city_name_error"><?php echo $this->lang->line('please_select_city_name'); ?></div>
                                        <label class="error"><?php echo form_error('city_name'); ?></label>
                                    </div>
                                </div>

								<div class="col-md-4">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('area_name'); ?></label>
                                        <select id="heard" name="area_id" class="form-control area_name areacls user_listing">
                                            <option value=""><?php echo $this->lang->line('select_area'); ?></option>								<?php
											if(!empty($arealist))
												{
													foreach($arealist as $row)
													{
														?>
														<option value="<?php echo $row['id'] ?>" <?php if(!empty($editRecord) && $editRecord[0]['area_id'] == $row['id']) echo 'selected'; ?>><?= ucwords($row['area_name'])?></option>
														<?php
													}
												}
														?>
                                        </select>
                                        <div class="error hidden area_name_error"><?php echo $this->lang->line('please_select_area_name'); ?></div>
										<label class="error"><?php echo form_error('area_name'); ?></label>
										
                                    </div>
                                </div>
                            </div>

                            <div class="row"> 
								<div class="col-md-4">
									<div class="from-group">
										<label for="zip"><?php echo $this->lang->line('common_label_zipcode'); ?></label>
										<input id="zip" name="zipcode" type="text" class="form-control zipcode" placeholder="6 digit Zip Code" inputmode="numeric" maxlength="6" pattern="[0-9]{6}" value="<?php echo!empty(set_value('zipcode')) ? set_value('zipcode') : (!empty($editRecord[0]['zipcode']) ? $editRecord[0]['zipcode'] : ''); ?>">
										<div class="error hidden zipcode_error">Zip code must be exactly 6 digits.</div>
										<label class="error"><?php echo form_error('zipcode'); ?></label>
									</div>
								</div>
								<div class="col-md-4">
									<div class="from-group">
										<label for="registration_fees"><?php echo $this->lang->line('registration_fees')?><span style="color:#F00">*</span></label>
										<input id="registration_fees" name="registration_fees" type="number" min="0" step="1" class="form-control registration_fees" value="<?= esc((string) set_value('registration_fees', $editRecord[0]['registration_fees'] ?? '0')) ?>">
                                        <small>Enter 0 for a free workshop.</small>
                                        <div class="error hidden registration_fees_error"><?php echo $this->lang->line('please_enter_registration_fees'); ?></div>
										<label class="error"><?php echo form_error('please_enter_registration_fees'); ?></label>
									</div>
								</div>
								<div class="col-md-8">
									<div class="form-group">
										<label for="payment_url">Online payment URL (paid workshops only)</label>
										<input id="payment_url" name="payment_url" type="url" pattern="https://.*" maxlength="500" class="form-control" value="<?= esc($editRecord[0]['payment_url'] ?? '') ?>" placeholder="https://...">
										<small>Use a trusted checkout link. Enrollment stays pending until payment is confirmed in admin.</small>
									</div>
								</div>
                            <div class="col-md-12">
                                <?= view('admin/activity_registrations/booking_fields', array(
                                    'booking_type' => 'workshop', 'booking_record' => $editRecord[0] ?? array(),
                                    'booking_error' => $booking_error ?? null
                                )) ?>
                            </div>
							</div>
							
							<div class="row">
							<div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="ourTeam">Approve Status</label>
                                        <select id="is_approved" tabindex="21" name="is_approved" class="form-control" >
                                            <option value="0" <?php if(!empty($editRecord[0]['is_approve']) && $editRecord[0]['is_approve'] == "0") echo 'selected'; ?> >Pending</option>
                                            <option value="1" <?php if(!empty($editRecord[0]['is_approve']) && $editRecord[0]['is_approve'] == "1") echo 'selected'; ?> >Approved</option>
                                            <option value="2" <?php if(!empty($editRecord[0]['is_approve']) && $editRecord[0]['is_approve'] == "2") echo 'selected'; ?> >Reject</option>
                                            </select>
                                    </div>
                            </div>
                            <div class="col-lg-4 divreason">
                                    <div class="form-group">
                                        <label for="ourTeam">Reject Reason</label>
                                         <input name="reason" id="reason"  type="text" value="<?=!empty($editRecord[0]['reason'])?$editRecord[0]['reason']:''?>" placeholder="<?php echo $this->lang->line('enter_reason')?>" class="form-control reason" required="required">
                                    </div>
                            </div>
						</div>
                   		</div>
				  	</div>

				  	<div class="col-md-3">
                        <div class="card-box user-profile">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <h4 class="header-title m-b-20"><?php echo $this->lang->line('workshop_image')?></h4>                
									<input type="file" class="dropify workshop_image" data-show-remove="true" accept=".jpg,.jpeg,.png" name="image" data-default-file="<?php echo $workshop_image; ?>" >
                               </div>                                   
                            </div>
                        </div>
					</div>	

					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<input type="hidden" name="id" id="exiting_id" value="<?= !empty($editRecord[0]['id']) ? $editRecord[0]['id'] : ''; ?>" />
									<button type="submit" class="btn btn-primary submitbtncls" id="save" title="<?php echo $this->lang->line('save_record'); ?>" value="submitForm" name="save">Save</button>
									<button type="button" class="btn btn-secondary waves-effect m-l-5 cancel_form" title="Cancel">Cancel</button>
							</div>
						</div>
					</div>

				</div>
										                   
                </div>
            </div>
        </div> 
</form>
<!-- #content -->
