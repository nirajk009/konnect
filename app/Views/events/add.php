<?php

if(!empty($editRecord))
{
	$url = $this->config->item('admin_base_url').'event_management/update_data';
	$flag = "Edit";
}
else
{
	$url = $this->config->item('admin_base_url').'event_management/insert_data';
	$flag = "Add";
}
?>

<form data-parsley-validate novalidate autocomplete="off" action="<?php echo $url ?>" enctype="multipart/form-data" method="post" id="dataform">
    <div class="content-page">
        <!-- Start content -->
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
						<div class="page-title-box">
							<h4 class="page-title"><?=$flag?> Event</h4>
								<ol class="breadcrumb p-0 m-0">
									<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>">Dashboard</a></li>
									<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'event_management'; ?>">Event Management</a></li>
									<li class="breadcrumb-item active"><?=$flag?> Event</li>
									</ol>
						</div>
						</div>
						<div class="col-12">
                        <div class="card-box">
						
						   <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                            <label for="select-multi-input">Event Type <span style="color:#F00">*</span></label>
                                            <select id="select_id" name="select_id" class="form-control select_id user_listing" required="">
											<option value="">Select Event Type</option>
                                            <option value="1" <?php if(!empty($editRecord) && $editRecord[0]['select_id'] == 1) echo 'selected'; ?>>Event</option>
                                            <option value="2" <?php if(!empty($editRecord) && $editRecord[0]['select_id'] == 2) echo 'selected'; ?>>Workshop</option>
											</select>
											<div class="error hidden select_id_error">Please select event type</div>
											<label class="error"><?php echo form_error('select_id'); ?></label>
											</div>
                                    </div>
									
                            
                                <div class="col-lg-6">
                                    <div class="form-group">
                                            <label for="select-multi-input">Event Name <span style="color:#F00">*</span></label>
                                            <input id="name" name="name" placeholder="Name" class="form-control name" type="text" required value="<?php echo!empty(set_value('name')) ? set_value('name') : (!empty($editRecord[0]['name']) ? $editRecord[0]['name'] : ''); ?>">
                                            <div class="error hidden name_error">Please enter event name</div>
											<label class="error"><?php echo form_error('name'); ?></label>
											
                                        </div>
                                    </div>
							</div>	
							<div class="row">
									<div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="select-multi-input">Description</label>
                                            <textarea id="description" name="description" placeholder="Description" class="form-control description" type="text"><?php echo!empty(set_value('description')) ? set_value('description') : (!empty($editRecord[0]['description']) ? $editRecord[0]['description'] : ''); ?></textarea>
                                           
											
                                        </div>
                                    </div>	
							</div>
							<div class ="row">
								
								<div class="col-lg-6">	
									<div class ="from-group" >
										<label for ="datetimepicker3">From time <span style="color:#F00">*</span></label>
										<input id="datetimepicker3" name="from_time" data-format="hh:mm"  type="text" required class="form-control from_timecls datetimepicker" value="<?php if(!empty($editRecord)) echo date('d-m-Y h:i A',strtotime($editRecord[0]['from_time'])); ?>" placeholder="From time" >
										<div class="error hidden from_timecls_error">Please select from time</div>
											<label class="error"><?php echo form_error('to_time'); ?></label>
                                    </div>
								</div>
								<div class="col-lg-6">	
									<div class ="from-group">
										<label for ="datetimepicker">To time <span style="color:#F00">*</span></label>
										<input id="datetimepicker" name="to_time" type="text" required class="form-control to_timecls datetimepicker" value="<?php if(!empty($editRecord)) echo date('d-m-Y h:i A',strtotime($editRecord[0]['to_time'])); ?>" placeholder="To time" >
										<div class="error hidden to_timecls_error">Please select to time</div>
											<label class="error"><?php echo form_error('to_time'); ?></label>
										</div>
										
								</div>
							</div>
							<div class="row">
									<div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="select-multi-input">Venue <span style="color:#F00">*</span></label>
                                            <input id="venue" name="venue" placeholder="Venue" class="form-control venue" required type="text" value="<?php echo!empty(set_value('venue')) ? set_value('venue') : (!empty($editRecord[0]['venue']) ? $editRecord[0]['venue'] : ''); ?>">
                                            <div class="error hidden venue_error">Please enter venue</div>
											<label class="error"><?php echo form_error('venue'); ?></label>
											
                                        </div>
                                    </div>	
							</div>								
							<div class="row">
								<div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="heard">State <span class="text-danger">*</span></label>
                                        <select id="heard" name="state" class="form-control state_name state user_listing" tabindex="13" required="">
                                            <option value="">Select State</option>
                                            <?php if(!empty($state)){
                                              foreach($state as $val){
                                                ?>
                                                <option value="<?php echo $val['id']; ?>" <?php if(!empty($editRecord) && $editRecord[0]['state_id'] == $val['id']) echo 'selected'; ?>><?php echo ucwords($val['state_name']); ?></option>
                                                <?php
                                              }
                                            } ?>
                                        </select>
                                        <div class="error hidden state_name_error">Please select state</div>
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="heard">City <span class="text-danger">*</span></label>
                                        <select id="heard" name="city" class="form-control city_name city citycls user_listing" tabindex="14" required="">
                                            <option value="">Select City</option>
                                            <?php if(!empty($city)){
                                              foreach($city as $val){
                                                ?>
                                                <option value="<?php echo $val['id']; ?>" <?php if(!empty($editRecord) && $editRecord[0]['city_id'] == $val['id']) echo 'selected'; ?>><?php echo ucwords($val['city_name']); ?></option>
                                                <?php
                                              }
                                            } ?>
                                        </select>
                                        <div class="error hidden city_name_error">Please select city</div>
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="heard">Area <span class="text-danger">*</span></label>
                                        <select id="heard" name="area" class="form-control area_name area areacls user_listing" tabindex="14" required="">
                                            <option value="">Select Area</option>
                                            <?php if(!empty($area)){
                                              foreach($area as $val){
                                                ?>
                                                <option value="<?php echo $val['id']; ?>" <?php if(!empty($editRecord) && $editRecord[0]['area_id'] == $val['id']) echo 'selected'; ?>><?php echo ucwords($val['area_name']); ?></option>
                                                <?php
                                              }
                                            } ?>
                                        </select>
                                        <div class="error hidden area_name_error">Please select area</div>
                                    </div>
                                </div>
								<div class="col-lg-3">
									<div class="from-group">
										<label for="zip">Zip Code</label>
										<input id="zip" name="zip_code" type="text" class="form-control"placeholder="Zip Code" value="<?php echo!empty(set_value('zip_code')) ? set_value('zip_code') : (!empty($editRecord[0]['zip_code']) ? $editRecord[0]['zip_code'] : ''); ?>">
                                            <?php echo form_error('zip_code'); ?>
									</div>
								</div>	
						</div>
                   </div>
				  </div>
				 </div>	
				
				   <div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<input type="hidden" name="id" id="exiting_id" value="<?= !empty($editRecord[0]['id']) ? $editRecord[0]['id'] : ''; ?>" />
								<button class="btn btn-primary waves-effect waves-light submitbtncls" type="submit" name="save" value="submitForm">Save</button>
								<button type="button" class="btn btn-secondary waves-effect m-l-5 cancel_form" title="Cancel">Cancel</button>
							</div>
						</div>
					</div>
                   
                </div>
            </div>
        </div> 
</form>
<!-- #content -->
