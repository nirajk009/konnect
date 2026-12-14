<?php

if(!empty($editRecord))
{
	$url = $this->config->item('admin_base_url').'area_management/update_data';
	$flag = "Edit";
}
else
{
	$url = $this->config->item('admin_base_url').'area_management/insert_data';
	$flag = "Add";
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
								<h4 class="page-title"><?=$flag?> Area</h4>
								<ol class="breadcrumb p-0 m-0">
										<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>">Dashboard</a></li>
										<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'area_management'; ?>">Area Management</a></li>
										<li class="breadcrumb-item active"><?=$flag?> Area</li>
								</ol>
						</div>
						</div>
						<div class="col-lg-12">
                        <div class="card-box">
							<div class="row">
								<div class="col-md-6">
									<div class="form-group">
											<label for="heard">Select State<span style="color:#F00">*</span></label>
											<select id="heard" name="state_id" class="form-control state_name statecls user_listing" required="">
												<option value="">Select State</option>
												<?php
												if(!empty($statelist))
												{
													foreach($statelist as $row)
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

								<div class="col-md-6">
									<div class="form-group">
											<label for="heard">Select City<span style="color:#F00">*</span></label>
											<select id="heard" name="city_id" class="form-control city_name citycls user_listing" required="">
													<option value="">Select City</option>
													<?php
													if(!empty($citylist))
													{
														foreach($citylist as $row)
														{
															?>
															 <option value="<?php echo $row['id'] ?>" <?php if(!empty($editRecord) && $editRecord[0]['city_id'] == $row['id']) echo 'selected'; ?>><?=ucwords($row['city_name']);?></option>
															<?php
														}
													}
													?>
											</select>
										<div class="error hidden city_name_error">Please select city</div>
										<label class="error"><?php echo form_error('city_name'); ?></label>
									</div>
								</div>
								<!-- <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('district_name')?> <span class="text-danger">*</span></label>
                                        <select id="heard" name="district" class="form-control district districtcls user_listing" tabindex="6" required>
                                            <option value=""><?php echo $this->lang->line('select_district_name')?></option>
                                            <?php if(!empty($districtlist)){
                                              foreach($districtlist as $val){
                                                ?>
                                                <option value="<?php echo $val['id']; ?>" <?php if(!empty($editRecord) && $editRecord[0]['district_id'] == $val['id']) echo 'selected'; ?>><?php echo ucwords($val['district_name']); ?></option>
                                                <?php
                                              }
                                            } ?>
                                        </select>
                                        <div class="error hidden district_error"><?php echo $this->lang->line('please_select_district_name')?></div>
                                    </div>
                                </div> -->
							</div>

                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                            <label for="select-multi-input">Area Name<span style="color:#F00">*</span></label>
                                            <input id="area_name" name="area_name" placeholder="Enter Area Name" class="form-control area_name" type="text" required value="<?php echo!empty(set_value('area_name')) ? set_value('area_name') : (!empty($editRecord[0]['area_name']) ? $editRecord[0]['area_name'] : ''); ?>">
											<div class="error hidden area_name_error ">Please enter area name</div>
											<label class="error"><?php echo form_error('area_name'); ?></label>

                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="select-multi-input">Area Code </label>
                                            <input id="area_code" name="area_code" placeholder="Enter Area Code" class="form-control area_code" type="text" value="<?php echo!empty(set_value('area_code')) ? set_value('area_code') : (!empty($editRecord[0]['area_code']) ? $editRecord[0]['area_code'] : ''); ?>">
											
											<?php echo form_error('area_code'); ?>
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
												<button type="submit" class="btn btn-primary submitbtncls" id="save" title="<?php echo $this->lang->line('save_record'); ?>" value="submitForm" name="save">Save</button>
												<button type="button" class="btn btn-secondary waves-effect m-l-5 cancel_form" title="Cancel">Cancel</button>
										</div>
									</div>
							</div>
                </div>
            </div>
        </div>
</form>
<!-- #content -->
