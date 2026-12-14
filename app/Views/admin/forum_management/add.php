<?php

if(!empty($editRecord))
{
	$url = $this->config->item('admin_base_url').'forum_management/update_data';
	$flag = "Edit";
}
else
{
	$url = $this->config->item('admin_base_url').'forum_management/insert_data';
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
							<h4 class="page-title"><?=$flag?> <?php echo $this->lang->line('forum')?></h4>
								<ol class="breadcrumb p-0 m-0">
										<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>"><?php echo $this->lang->line('dashboard')?></a></li>
										<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'forum_management'; ?>"><?php echo $this->lang->line('forum_management')?></a></li>
										<li class="breadcrumb-item active"><?=$flag?> <?php echo $this->lang->line('forum')?></li>
								</ol>
						</div>
					</div>
				 	<div class="col-lg-12">
                        <div class="card-box">
                            <div class="row">
                                <div class="col-md-6">
                                	<div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('chapter_name')?> <span style="color:#F00">*</span></label>
                                        <select id="heard" name="chapter_id" class="form-control chapter_namecls user_listing" required="">
                                            <option value=""><?php echo $this->lang->line('select_chapter_name')?></option>
											<?php
												if(!empty($chapter_list))
												{
													foreach($chapter_list as $row)
													{
													?>
													<option value="<?php echo $row['id'] ?>" <?php if(!empty($editRecord) && $editRecord[0]['chapter_id'] == $row['id']) echo 'selected'; ?>><?= ucwords($row['name']) ?></option>
													<?php
													}
												}
												?>
                                        </select>
                                        <div class="error hidden chapter_namecls_error"><?php echo $this->lang->line('please_select_chapter_name')?></div>
										<label class="error"><?php echo form_error('chapter_name'); ?></label>
                                    </div>
								</div>
								<div class="col-lg-6">
                                	<div class="form-group">
                                        <label for="select-multi-input"><?php echo $this->lang->line('forum_name')?> <span style="color:#F00">*</span></label>
                                        <input id="name" name="name" placeholder="<?php echo $this->lang->line('enter_forum_name')?>" class="form-control name" maxlength="100" type="text"  value="<?php echo!empty(set_value('name')) ? set_value('name') : (!empty($editRecord[0]['name']) ? $editRecord[0]['name'] : ''); ?>">
										<div class="error hidden name_error"><?php echo $this->lang->line('please_enter_forum_name')?></div>
										<div class="error hidden name_format_error">Circle name can contain only letters, numbers and spaces.</div>
									   <label class="error"><?php echo form_error('name'); ?></label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                        	<div class="col-lg-6">
                                <div class="form-group">
                                    <label for="forum_leader_id"><?php echo $this->lang->line('forum_leader_name')?> <span style="color:#F00">*</span></label>
                                    <div class="multiselect_select">
										<div class="select_box">
										<select id="forum_leader_id" name="forum_leader_id" class="form-control forum_leader user_listing user_selection to_user_id dropdown-content" data-tagsinputcls="tagsinputcls" multiple required>
                            					<option value=""><?php echo $this->lang->line('select_forum_leader_name')?></option>
                                                    <?php
												$selected_forum_leader_id = !empty($editRecord[0]['forum_leader_id']) ? $editRecord[0]['forum_leader_id'] : '';
												if(!empty($user_list)){
													foreach($user_list as $val){
											?>
												<option value="<?php echo $val['id']; ?>" <?php if($selected_forum_leader_id == $val['id']) echo 'selected="selected"'; ?>><?php echo ucwords($val['name']); ?></option>
											<?php
													}
												}
											?>
											
                        					</select>
								<div class="error hidden forum_leader_error"><?php echo $this->lang->line('please_select_forum_leader_name')?></div>
								<label class="error"><?php echo form_error('forum_leader_id'); ?></label>
                            			</div>
									</div>
                        		</div>
                    		</div>

                    <div class="col-lg-6">
                        <div class="form-group secllist">
                            <label for="deputy_forum_leader_id"><?php echo $this->lang->line('deputy_forum_leader_name')?> <span style="color:#F00">*</span></label>
                            <div class="multiselect_select">
								<div class="select_box">
								<select id="deputy_forum_leader_id" name="deputy_forum_leader_id" class="form-control deputy_forum_leader user_listing user_selection to_user_id dropdown-content" data-tagsinputcls="tagsinputcls" multiple required>
                            			<option value=""><?php echo $this->lang->line('select_deputy_forum_leader_name')?></option>
                                                    <?php
												$selected_deputy_leader_id = !empty($editRecord[0]['deputy_forum_leader_id']) ? $editRecord[0]['deputy_forum_leader_id'] : '';
												if(!empty($user_list)){
													foreach($user_list as $val){
											?>
												<option value="<?php echo $val['id']; ?>" <?php if($selected_deputy_leader_id == $val['id']) echo 'selected="selected"'; ?>><?php echo ucwords($val['name']); ?></option>
											<?php
													}
												}
											?>
										
                        			</select>
									<div class="error hidden deputy_forum_leader_error"><?php echo $this->lang->line('please_select_deputy_forum_leader_name')?></div>
									<label class="error"><?php echo form_error('deputy_forum_leader_id'); ?></label>
                                </div>
							</div>
                        </div>
                    </div>
                    </div>
						<div class="row">
							<div class="col-md-12">
                                <div class="form-group">
                                        <label for="select-multi-input"><?php echo $this->lang->line('description')?></label>
                                        <textarea id="description" name="description" placeholder="<?php echo $this->lang->line('enter_description')?>" class="form-control description" type="text" ><?php echo!empty(set_value('description')) ? set_value('description') : (!empty($editRecord[0]['description']) ? $editRecord[0]['description'] : ''); ?></textarea>
                                        <?php echo form_error('description'); ?>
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
