<?php

if(!empty($editRecord))
{
	$url = $this->config->item('admin_base_url').'chapter_management/update_data';
	$flag = "Edit";
}
else
{
	$url = $this->config->item('admin_base_url').'chapter_management/insert_data';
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
						<h4 class="page-title"><?=$flag?> <?php echo $this->lang->line('chapter')?></h4>
							<ol class="breadcrumb p-0 m-0">
								<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>"><?php echo $this->lang->line('dashboard')?></a></li>
								<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'chapter_management'; ?>"><?php echo $this->lang->line('chapter_management')?></a></li>
								<li class="breadcrumb-item active"><?=$flag?> <?php echo $this->lang->line('chapter')?></li>
							</ol>
						</div>
					</div>
					<div class="col-lg-12">
                        <div class="card-box">
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="select-multi-input"><?php echo $this->lang->line('chapter_name')?></label>
										<input id="name" name="name" placeholder="<?php echo $this->lang->line('enter_chapter_name')?>" class="form-control chapter_name" type="text" value="<?php echo!empty(set_value('name')) ? set_value('name') : (!empty($editRecord[0]['name']) ? $editRecord[0]['name'] : ''); ?>">
										<div class="error hidden chapter_name_error"><?php echo $this->lang->line('please_enter_chapter_name')?></div>
										<div class="error hidden chapter_name_special_char_error">Chapter name can contain only letters and spaces.</div>
										<label class="error"><?php echo form_error('name'); ?></label>
                                    </div>
                                </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="heard"><?php echo $this->lang->line('president_name')?></label>
                                <div class="multiselect_select">
									<div class="select_box">
                                 		<select id="president_id" name="president_id" class="form-control president dropdown-content" data-tagsinputcls="tagsinputcls" multiple required>
                            				<option value=""><?php echo $this->lang->line('select_president_name')?></option>
                            				<?php 
												if(!empty($president)){
													foreach($president as $val){
											?>
												<option value="<?php echo $val['id']; ?>"  selected="selected"><?php echo ucwords($val['name']); ?></option>
											<?php
													}
												}
											?>										
                        				</select>
                                		<div class="error hidden president_error"><?php echo $this->lang->line('please_select_president_name')?></div>
                                	</div>
								</div>
                            </div>
                        </div>
	                        <div class="col-lg-4">
                            	<div class="form-group">
	                                <label for="heard"><?php echo $this->lang->line('vice_president_name')?></label>
	                                <div class="multiselect_select">
										<div class="select_box">
		                                 	<select id="vice_president_id" name="vice_president_id" class="form-control vice_president dropdown-content" data-tagsinputcls="tagsinputcls" multiple required>
				                            	<option value=""><?php echo $this->lang->line('select_vice_president_name')?></option>

				                            	<?php 
													if(!empty($vice_president)){
														foreach($vice_president as $val){
												?>
													<option value="<?php echo $val['id']; ?>"  selected="selected"><?php echo ucwords($val['name']); ?></option>
												<?php
														}
													}
												?>
												
			                        		</select>
	                                 		<div class="error hidden vice_president_error"><?php echo $this->lang->line('please_select_vice_president_name')?></div>
                                 		</div>
									</div>
                                </div>
                            </div>
                        </div>
                        	<div class="row">
								<div class="col-md-6">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('state_name')?> <span style="color:#F00">*</span></label>
                                        <select id="heard" name="state" class="form-control state statecls user_listing" required>
                                            <option value=""><?php echo $this->lang->line('select_state_name')?></option>                                           
											<?php
												if(!empty($statelist))
												{
													foreach($statelist as $row)
													{
														?>
														 <option value="<?php echo $row['id'] ?>" <?php if(!empty($editRecord) && $editRecord[0]['state_name'] == $row['state_name']) echo 'selected'; ?> ><?php echo ucwords($row['state_name']);?></option>
														<?php
													}
												}
											?>
                                        </select>
                                    	<div class="error hidden state_error"><?php echo $this->lang->line('please_select_state_name')?></div>
									</div>
								</div>
									<div class="col-md-6">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('city_name')?> <span style="color:#F00">*</span></label>
                                        <select id="heard" name="city" class="form-control city citycls user_listing" required>
                                            <option value=""><?php echo $this->lang->line('select_city_name')?></option>
											<?php
												if(!empty($citylist))
												{
													foreach($citylist as $row)
													{
														?>
														 <option value="<?php echo $row['id'] ?>" <?php if(!empty($editRecord) && $editRecord[0]['city_name'] == $row['city_name']) echo 'selected'; ?> ><?php echo ucwords($row['city_name']);?></option>
														<?php
													}
												}
											?>
                                        </select>
                                        <div class="error hidden city_error"><?php echo $this->lang->line('please_select_city_name')?></div>
                                    </div>
                                </div>
							</div>
							
								<div class="row">
									<div class="col-md-12">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?php echo $this->lang->line('description')?></label>
                                            <textarea id="description" name="description" placeholder="<?php echo $this->lang->line('enter_description')?>" class="form-control" type="text" ><?php echo!empty(set_value('description')) ? set_value('description') : (!empty($editRecord[0]['description']) ? $editRecord[0]['description'] : ''); ?></textarea>
                                            <?php echo form_error('description'); ?>
                                        </div>
                                    </div>
								</div>
                            </div>
							<div class="row">
								<div class="col-md-12">
									<div class="form-group">
										<input type="hidden" name="id" id="exiting_id" value="<?= !empty($editRecord[0]['id']) ? $editRecord[0]['id'] : ''; ?>" />
										<button type="submit" class="btn btn-primary submitbtncls" id="save" title="<?php echo $this->lang->line('save_record'); ?>" value="submitForm" name="save"><?php echo $this->lang->line('save')?></button>
										<button type="reset" class="btn btn-secondary waves-effect m-l-5 cancel_form" title="Cancel"><?php echo $this->lang->line('cancel')?></button>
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
