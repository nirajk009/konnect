<?php

if(!empty($editRecord))
{
	$url = $this->config->item('admin_base_url').'visitors/update_data';
	$flag = "Edit";
}
else
{
	$url = $this->config->item('admin_base_url').'visitors/insert_data';
	$flag = "Add";
}
?>

<form data-parsley-validate novalidate autocomplete="off" action="<?php echo $url ?>" enctype="multipart/form-data" method="post" class="visitors_form" id="dataform">
    <div class="content-page">
        <!-- Start content -->
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
						<div class="page-title-box">
							<h4 class="page-title"><?=$flag?> <?php echo $this->lang->line('visitors')?></h4>
								<ol class="breadcrumb p-0 m-0">
									<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>"><?php echo $this->lang->line('dashboard')?></a></li>
									<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'visitors'; ?>"><?php echo $this->lang->line('visitors')?></a></li>
									<li class="breadcrumb-item active"><?=$flag?> <?php echo $this->lang->line('visitors')?></li>
									</ol>
						</div>
						</div>
                        <div class="col-lg-12">
						<div class="card-box">
						
						   <div class="row">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                            <label for="select-multi-input"><?php echo $this->lang->line('title')?></label>
                                            <select id="salutation" name="salutation" class="form-control salutation user_listing">
                                            <option value="1" <?php if(!empty($editRecord) && $editRecord[0]['salutation'] == 1) echo 'selected';?>><?php echo $this->lang->line('mrs')?></option>
										    <option value="2" <?php if(!empty($editRecord) && $editRecord[0]['salutation'] == 2) echo 'selected';?>><?php echo $this->lang->line('ms')?></option>
										</select>
                                    </div>
                                 </div>   
								<div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="userName"><?php echo $this->lang->line('first_name')?> <span class="text-danger">*</span></label>
										<input type="text" tabindex="1" value="<?php if(!empty($editRecord)) echo $editRecord[0]['first_name']; ?>" name="first_name" pattern="[A-Za-z ]{2,100}" maxlength="100" required placeholder="<?php echo $this->lang->line('enter_first_name')?>" class="form-control first_name" id="userName">
                                        <div class="error hidden first_name_error"><?php echo $this->lang->line('please_enter_first_name')?></div>
                                    </div>
                                </div>
								<div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="lastName"><?php echo $this->lang->line('last_name')?> <span class="text-danger">*</span></label>
										<input type="text" tabindex="2" value="<?php if(!empty($editRecord)) echo $editRecord[0]['last_name']; ?>" name="last_name" pattern="[A-Za-z ]{2,100}" maxlength="100" required placeholder="<?php echo $this->lang->line('enter_last_name')?>" class="form-control last_name" id="lastName">
                                        <div class="error hidden last_name_error"><?php echo $this->lang->line('please_enter_last_name')?></div>
                                    </div>
                                </div>	
							</div>
							<div class="row">
								 <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="profession"><?php echo $this->lang->line('visitors_company_name')?> <span class="text-danger">*</span></label>
										<input type="text" tabindex="6" name="profession" value="<?php if(!empty($editRecord)) echo $editRecord[0]['profession']; ?>" pattern="[A-Za-z0-9 ]{2,150}" maxlength="150" required placeholder="<?php echo $this->lang->line('enter_company_name')?>" class="form-control profession" id="profession">
                                        <div class="error hidden profession_error"><?php echo $this->lang->line('please_enter_company_name')?></div>
                                    </div>
                                </div>
								<div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="speciality"> <?php echo $this->lang->line('visitors_category')?> <span class="text-danger">*</span>
                                        </label>
										<input type="text" tabindex="7" name="speciality" value="<?php if(!empty($editRecord)) echo $editRecord[0]['speciality']; ?>" pattern="[A-Za-z0-9 ]{2,150}" maxlength="150" required placeholder="<?php echo $this->lang->line('enter_category')?>" class="form-control speciality" id="speciality">
                                        <div class="error hidden speciality_error"><?php echo $this->lang->line('please_enter_category')?></div>
                                    </div>
                                </div>
								<div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="visit_date"><?php echo $this->lang->line('visiting_date')?> <span class="text-danger">*</span></label>
										<input id="visit_date" name="visit_date" tabindex="8" type="text" required value="<?php if(!empty($editRecord)) echo date("d-m-Y",strtotime($editRecord[0]['visit_date'])); ?>" placeholder="<?php echo $this->lang->line('select_visiting_date')?>" class="form-control visit_date datepicker">
										<div class="error hidden visit_date_error"><?php echo $this->lang->line('please_select_visiting_date')?></div>
                                    </div>
                                </div>
								<div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="has_seat_application">Applied for a Seat</label>
                                        <select id="has_seat_application" name="has_seat_application" class="form-control" required>
                                            <option value="0" <?php if (empty($editRecord[0]['has_seat_application'])) echo 'selected'; ?>>No</option>
                                            <option value="1" <?php if (!empty($editRecord[0]['has_seat_application'])) echo 'selected'; ?>>Yes</option>
                                        </select>
                                    </div>
                                </div>
							</div>
							<div class="row">
								 <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="emailAddress"><?php echo $this->lang->line('visitors_email')?></label>
                                        <input type="email" tabindex="3" name="email" maxlength="100" autocapitalize="none" value="<?php if(!empty($editRecord)) echo $editRecord[0]['email']; ?>" parsley-trigger="change" placeholder="<?php echo $this->lang->line('enter_visitors_email')?>" class="form-control visitor_email" id="emailAddress">
                                        <div class="error hidden email_error">Please enter a valid email address.</div>
                                    </div>
                                </div>
								<div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="mobile"> <?php echo $this->lang->line('visitors_mobile')?> <span class="text-danger">*</span>
                                        </label>
										<input type="text" tabindex="4" inputmode="numeric" pattern="[0-9]{10}" minlength="10" maxlength="10" name="mobile_primary" value="<?php if(!empty($editRecord)) echo $editRecord[0]['mobile_primary']; ?>" required placeholder="<?php echo $this->lang->line('enter_visitors_mobile')?>" class="form-control phone_number" id="mobile">
                                        <div class="error hidden phone_number_error"><?php echo $this->lang->line('please_enter_visitors_mobile')?></div>
                                    </div>
                                </div>
								<div class="col-lg-4">
                                    <div class="form-group">
                                    <label for="heard"><?php echo $this->lang->line('visitors_created_by')?> <!-- <span class="text-danger">*</span> --></label>
                                    <div class="multiselect_select">
                                        <div class="select_box">
                                            <select id="to_user" name="user_id" class="form-control created_by dropdown-content" data-tagsinputcls="tagsinputcls" multiple >
                                       
                                                <option value="">Select User</option>
                                            <?php
                                                $selected_user_id = !empty($editRecord[0]['created_by']) ? $editRecord[0]['created_by'] : '';
                                                if(!empty($user_list)){
                                                    foreach($user_list as $val){
                                            ?>
                                                <option value="<?php echo $val['id']; ?>" <?php if($selected_user_id == $val['id']) echo 'selected="selected"'; ?>><?php echo ucwords($val['name']); ?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                   
                                            </select>
                                            
                                        </div>
                                        <div class="error hidden created_by_error"><?php echo $this->lang->line('please_select_visitor_created')?></div>
                                    </div>
                                    </div>	
							     </div>  		
    						</div>
                         </div>     
				   <div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<input type="hidden" name="id" id="exiting_id" value="<?= !empty($editRecord[0]['id']) ? $editRecord[0]['id'] : ''; ?>" />
									<button type="submit" class="btn btn-primary submitbtncls" id="save" title="<?php echo $this->lang->line('save_record'); ?>" value="submitForm" name="save"><?php echo $this->lang->line('save')?></button>
									<button type="button" class="btn btn-secondary waves-effect m-l-5 cancel_form" title="Cancel"><?php echo $this->lang->line('cancel')?></button>
							</div>
						</div>
					</div> 
                </div>
            </div>
        </div> 
</form>
<!-- #content -->
