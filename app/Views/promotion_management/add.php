<?php

if(!empty($editRecord))
{
	$url = $this->config->item('admin_base_url').'promotion_management/update_data';
	$flag = "Edit";
}
else
{
	$url = $this->config->item('admin_base_url').'promotion_management/insert_data';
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
							<h4 class="page-title"><?=$flag?> Promotion</h4>
							<ol class="breadcrumb p-0 m-0">
									<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>">Dashboard</a></li>
									<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'promotion_management'; ?>">Promotion Management</a></li>
									<li class="breadcrumb-item active"><?=$flag?> Promotion </li>
							</ol>
						</div>
					</div>
						<div class="col-9">
						<div class="card-box">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                            <label for="select-multi-input">Promotion Titile <span style="color:#F00">*</span></label>
                                            <input id="title" name="title" placeholder="Enter Promotion Title" class="form-control title" type="text" value="<?php echo!empty(set_value('title')) ? set_value('title') : (!empty($editRecord[0]['title']) ? $editRecord[0]['title'] : ''); ?>">
												<div class="error title_error hidden">Please enter promotion title</div>
												<label class="error"><?php echo form_error('title'); ?></label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="heard">Name <span style="color:#F00">*</span></label>
                                        <div class="multiselect_select">
                          					<div class="select_box">
                                        		<select id="to_user" name="user_id" class="form-control user_id dropdown-content" data-tagsinputcls="tagsinputcls" multiple required>
                                            		<option value="">Select User</option>
													<?php 
					                                	if(!empty($to_user)){
					                                  		foreach($to_user as $val){
					                              	?>
					                                <option value="<?php echo $val['id']; ?>"  selected="selected"><?php echo ucwords($val['name']); ?></option>
					                              	<?php
					                                  	}
					                                	}
					                              	?>
												</select>
                                        		
                                        	</div>
                                        	<div class="error hidden user_id_error">Please select user</div>
                                		</div>
                                    </div>
                                </div>
                            </div>
							<div class="row">
								<div class="col-md-12"> 	
									<div class ="from-group">
										<label for="amount">Amount<span class="text-danger">*</span></label>
                      					<input name="amount" maxlength="10" type="text" id="amount" value="<?php if(!empty($editRecord)) echo $editRecord[0]['amount']; ?>" placeholder="&#x20B9" data-a-sign="&#x20B9 " class="form-control amount autonumber ">
                                        <div class="error hidden amount_error">Please enter amount</div>
										<label class="error"><?php echo form_error('amount'); ?></label>
									</div>
								</div>
								
							</div>					
							<div class="row">
								<div class="col-md-6">
									  <div class="form-group">
										<label for ="datepicker">From Date</label>
										<input id="from_date" name="from_date" type="text" required class="form-control from_datecls datepicker" value="<?php if(!empty($editRecord)) echo date('d-m-Y',strtotime($editRecord[0]['from_date'])); ?>" placeholder="From Date" >
										<div class="error hidden from_datecls_error">Please select from date</div>
											<label class="error"><?php echo form_error('from_date'); ?></label>
									</div>
								</div>
								
								<div class="col-md-6">
									<div class ="from-group">
										<label for ="datepicker">To Date</label>
										
										<input id="to_date" name="to_date" type="text" tabindex="17" required class="form-control datepicker" value="<?php if(!empty($editRecord)) echo date('d-m-Y',strtotime($editRecord[0]['to_date'])); ?>" placeholder="To Date" >
										<div class="error hidden to_datecls_error">Please select to date</div>
											<label class="error"><?php echo form_error('to_date'); ?></label>  
									</div>
									</div>
							</div>		
							<div class="row">
							<div class="col-md-12">
                                    <div class="form-group">
                                      <label for="select-multi-input">Description</label>
                                      <textarea id="editor1" rows="10" cols="155" name="description" type="text" > <?php echo!empty(set_value('description')) ? set_value('description') : (!empty($editRecord[0]['description']) ? $editRecord[0]['description'] : ''); ?></textarea>
                                  </div>  
								</div>	
							</div>
						</div>
					</div>		
						<div class="col-md-3">
                        <div class="card-box user-profile">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <h4 class="header-title m-b-20">Promotion Image</h4>                
									<input type="file" class="dropify" accept=".jpg,.jpeg,.png" name="image"  data-default-file="<?php if(!empty($editRecord) && !empty($editRecord[0]['image'])) echo $this->config->item('promotion_pic_big_url').$editRecord[0]['image']; else echo $this->config->item('asset_images').'small/img-1.jpg'; ?>" ><div class="dropify-preview" style="display: none;"><span class="dropify-render"></span><div class="dropify-infos"><div class="dropify-infos-inner"><p class="dropify-filename"><span class="file-icon"></span> <span class="dropify-filename-inner">Screenshot from 2019-07-04 07-58-49.png</span></p><p class="dropify-infos-message">Drag and drop or click to replace</p></div></div></div></div>
								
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
