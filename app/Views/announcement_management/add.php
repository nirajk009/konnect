<?php

if(!empty($editRecord))
{
	$url = $this->config->item('admin_base_url').'announcement_management/update_data';
	$flag = "Edit";
}
else
{
	$url = $this->config->item('admin_base_url').'announcement_management/insert_data';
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
							<h4 class="page-title"><?=$flag?> <?php echo $this->lang->line('announcement_short'); ?></h4>
								<ol class="breadcrumb p-0 m-0">
									<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>">Dashboard</a></li>
									<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'announcement_management'; ?>"><?php echo $this->lang->line('announcement_long'); ?></a></li>
									<li class="breadcrumb-item active"><?=$flag?> <?php echo $this->lang->line('announcement_short'); ?></li>
								</ol>
						</div>
					</div>

                    <div class="col-9">
						<div class="card-box">
						
						    <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                            <label for="select-multi-input"><?php echo $this->lang->line('common_label_title'); ?><span style="color:#F00">*</span></label>
                                            <input id="title" name="title" placeholder="<?php echo $this->lang->line('common_label_title'); ?>" class="form-control title" type="text" value="<?php echo!empty(set_value('title')) ? set_value('title') : (!empty($editRecord[0]['title']) ? $editRecord[0]['title'] : ''); ?>">
											<div class="error name_error hidden"><?php echo $this->lang->line('provide_announcement_name'); ?></div>
											<label class="error"><?php echo form_error('title'); ?></label>
									</div>
                                </div>
									
                            	<div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('user_name')?><span class="text-danger">*</span></label>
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
                   		</div>
				  	</div>

				  	<div class="col-md-3">
                        <div class="card-box user-profile">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <h4 class="header-title m-b-20"><?php echo $this->lang->line('announcement_image')?></h4>                
									<input type="file" class="dropify" accept=".jpg,.jpeg,.png" name="image"  data-default-file="<?php if(!empty($editRecord) && !empty($editRecord[0]['image'])) echo $this->config->item('announcement_pic_big_url').$editRecord[0]['image']; else echo $this->config->item('asset_images').'small/img-1.jpg'; ?>" >															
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
