<?php

if(!empty($editRecord))
{
	$url = $this->config->item('admin_base_url').'city_management/update_data';
	$flag = "Edit";
}
else
{
	$url = $this->config->item('admin_base_url').'city_management/insert_data';
	$flag = "Add";
}
if(!empty($editRecord))
{
	$editRecord[0]['membership_rate'] = ($editRecord[0]['membership_rate'] == '0.00')?(int)$editRecord[0]['membership_rate']:$editRecord[0]['membership_rate'];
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
								<h4 class="page-title"><?=$flag?> City</h4>
								<ol class="breadcrumb p-0 m-0">
										<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>">Dashboard</a></li>
										<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'city_management'; ?>">City Management</a></li>
										<li class="breadcrumb-item active"><?=$flag?> City</li>
								</ol>
						</div>
						</div>
						<div class="col-lg-12">
                        <div class="card-box">

							<div class="row">
								<div class="col-md-4">
									<div class="form-group">
											<label for="heard">Select State<span style="color:#F00">*</span></label>
											<select id="heard" name="state_id" class="form-control state_name statecls" required="">
													<option value="">Select State</option>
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
											<div class="error hidden state_name_error">Please select state</div>
									</div>
								</div>
							

                            
                                <div class="col-lg-4">
                                    <div class="form-group">
                                            <label for="select-multi-input">City Name <span style="color:#F00">*</span></label>
                                            <input id="area_name" name="city_name" placeholder="Enter City Name" class="form-control city_name" type="text" required value="<?php echo!empty(set_value('city_name')) ? set_value('city_name') : (!empty($editRecord[0]['city_name']) ? $editRecord[0]['city_name'] : ''); ?>">
											<div class="error city_name_error hidden">Please enter city name</div>
											<label class="error"><?php echo form_error('city_name'); ?></label>

                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="select-multi-input">City Code</label>
                                            <input id="area_code" name="city_code" placeholder="Enter City Code" class="form-control" type="text" value="<?php echo!empty(set_value('city_code')) ? set_value('city_code') : (!empty($editRecord[0]['city_code']) ? $editRecord[0]['city_code'] : ''); ?>">
										
										<?php echo form_error('city_code'); ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                    <div class="form-group">

                                    	<label for="select-multi-input">Make this city introductory </label> <input type="checkbox" <?=!empty($editRecord[0]['membership_rate'])?'checked="checked"':''?>  name="introductory" id="introductory" value="1">
                                    	<br>
                                    	<div class="introductory" style="display: <?=!empty($editRecord[0]['membership_rate'])?'block':'none'?>;">
	                                        <label for="select-multi-input">Introductory Rate</label>
	                                        <input id="membership_rate" name="membership_rate" placeholder="Enter MemberShip Rate" class="form-control membership_rate" type="text" value="<?php echo!empty(set_value('membership_rate')) ? set_value('membership_rate') : (!empty($editRecord[0]['membership_rate']) ? $editRecord[0]['membership_rate'] : ''); ?>" maxlength="8">
											<div class="error hidden membership_rate_error">Please enter introductory rate</div>
											<label class="error"><?php echo form_error('membership_rate'); ?></label>
										</div>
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
        </div>
    </div>
</form>
<!-- #content -->
