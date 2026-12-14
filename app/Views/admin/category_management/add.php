<?php

if(!empty($editRecord))
{
	$url = $this->config->item('admin_base_url').'category_management/update_data';
	$flag = "Edit";
}
else
{
	$url = $this->config->item('admin_base_url').'category_management/insert_data';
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
								<h4 class="page-title"><?=$flag?> Category</h4>
								<ol class="breadcrumb p-0 m-0">
										<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>">Dashboard</a></li>
										<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'category_management'; ?>">Category Management</a></li>
										<li class="breadcrumb-item active"><?=$flag?> Category</li>
								</ol>
						</div>
					</div>
						<div class="col-lg-12">
                        <div class="card-box">
                            <div class="row">
							<!--	<div class="col-md-6">
									<div class="form-group">
											<label for="heard">Parent Category</label>
											<select id="heard" name="parent_id" class="form-control user_listing" required="">
													<option value="">Select Category</option>
													<?php
															if(!empty($category))
															{
																foreach($category as $row)
																{
																	?>
																	 <option value="<?php echo $row['id'] ?>" <?php if(!empty($editRecord) && $editRecord[0]['parent_id'] == $row['id']) echo 'selected'; ?>><?=ucwords($row['name'])?></option>
																	<?php
																}
															}
													?>
											</select>
									</div>
								</div> -->

								<div class="col-lg-6">
                                    <div class="form-group">
                                      <label for="select-multi-input">Category Name <span style="color:#F00">*</span></label>
                                      <input id="name" name="name" placeholder="<?= $this->lang->line('name') ?>" class="form-control name" type="text" required value="<?php echo!empty(set_value('name')) ? set_value('name') : (!empty($editRecord[0]['name']) ? $editRecord[0]['name'] : ''); ?>">
                                      <div class="error hidden name_error">Please enter category name</div>
									  <label class="error"><?php echo form_error('name'); ?></label>
										<div class=""></div>
									</div>
								</div>
                            </div>
								<div class="row">
								<div class="col-md-12">
                                  <div class="form-group">
                                      <label for="select-multi-input">Dsescription</label>
                                      <textarea id="editor1" name="description" type="text" rows="10" cols="155" ><?php echo!empty(set_value('description')) ? set_value('description') : (!empty($editRecord[0]['description']) ? $editRecord[0]['description'] : ''); ?></textarea>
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
