<?php

if(!empty($editRecord))
{
	$url = $this->config->item('admin_base_url').'assign_chapter_management/update_data';
	$flag = "Edit";
}
else
{
	$url = $this->config->item('admin_base_url').'assign_chapter_management/insert_data';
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
							<h4 class="page-title"><?=$flag?> <?php echo $this->lang->line('assign_chapter')?></h4>
								<ol class="breadcrumb p-0 m-0">
										<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>"><?php echo $this->lang->line('dashboard')?></a></li>
										<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'assign_chapter_management'; ?>"><?php echo $this->lang->line('assign_chapter_management')?></a></li>
										<li class="breadcrumb-item active"><?=$flag?> <?php echo $this->lang->line('forum')?></li>
								</ol>
						</div>
					</div>
				 	<div class="col-lg-12">
                        <div class="card-box">
                            <div class="row">
                                <div class="col-lg-4 selectusercls">
                                    <div class="form-group">
                                            <label for="select-multi-input">Please Select User<span style="color:#F00">*</span></label>
                                            <select id="user_id" name="user_id" class="form-control user_id user_listing" required="">
											<option value="">Select User</option>
                                          <?php
												if(!empty($user_list))
													{
														foreach($user_list as $row)
														{
															
														?>					
														 <option value="<?php echo $row['id'] ?>" <?php if(!empty($editRecord) && $editRecord[0]['user_id'] == $row['id']) echo 'selected'; ?>><?= ucwords($row['name']);?></option>
														<?php
														}
													}
												?>
											</select>
											<div class="error hidden user_id_error">Please select meeting type</div>
											<label class="error"><?php echo form_error('user_id'); ?></label>
											</div>
                                    </div>
									
                            <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="heard">Select Chapter <span class="text-danger">*</span></label>
                                        <select id="role_type" tabindex="5" name="chapter" class="form-control chapter user_listing" required>
                                            <option value="">Select Chapter</option>
                                            <?php if(!empty($chapter_list)){
                                              foreach($chapter_list as $val){
                                                ?>
                                                <option value="<?php echo $val['id']; ?>" <?php if(!empty($editRecord) && $editRecord[0]['chapter_id'] == $val['id']) echo 'selected'; ?> ><?php echo ucwords($val['name']); ?></option>
                                                <?php
                                              }
                                            } ?>
										                    </select>
                                        <div class="error hidden chapter_error">Please select chapter</div>
                                    </div>
                                </div>
							
								 <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="heard">Select Circle <span class="text-danger">*</span></label>
                                        <select id="role_type" name="forum" tabindex="6" class="form-control forum forum_name user_listing" >
                                            <option value="">Select Circle</option>
                                            <?php if(!empty($forum_list)){
                                              foreach($forum_list as $val){
                                                ?>
                                                <option value="<?php echo $val['id']; ?>" <?php if(!empty($editRecord) && $editRecord[0]['forum_id'] == $val['id']) echo 'selected'; ?>><?php echo ucwords($val['name']); ?></option>
                                                <?php
                                              }
                                            } ?>
										                    </select>
                                        <div class="error hidden forum_name_error">Please select forum</div>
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
<?php if(!empty($editRecord)) { ?>
<style type="text/css">
    .selectusercls .select2-container--default .select2-selection--single{
         border-bottom: none !important;
         pointer-events: none;
    }
    .selectusercls .select2-container--default .select2-selection--single .select2-selection__arrow{
        display: none !important;
    }
</style>
<?php } ?>