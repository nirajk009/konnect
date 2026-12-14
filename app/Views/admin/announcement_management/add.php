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

$photo = $editRecord[0]['image'] ?? null;
$notice = $this->session->flashdata('response');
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

                    <?php if (!empty($notice['message']) && ($notice['status'] ?? null) === $this->lang->line('message_type_failed')): ?>
                        <div class="col-12"><div class="alert alert-danger" role="alert"><?= esc($notice['message']) ?></div></div>
                    <?php endif; ?>

                    <div class="col-9">
						<div class="card-box">
						
						    <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                            <label for="select-multi-input"><?php echo $this->lang->line('common_label_title'); ?><span style="color:#F00">*</span></label>
                                            <input id="title" name="title" placeholder="<?php echo $this->lang->line('common_label_title'); ?>" class="form-control title" type="text" maxlength="150" value="<?php echo esc(!empty(set_value('title')) ? set_value('title') : ($editRecord[0]['title'] ?? '')); ?>">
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
                                                    $selected_user_id = !empty($editRecord[0]['user_id']) ? $editRecord[0]['user_id'] : '';
                                                    if(!empty($userlist)){
                                                        foreach($userlist as $val){
                                                ?>
                                                    <option value="<?php echo $val['id']; ?>" <?php if($selected_user_id == $val['id']) echo 'selected="selected"'; ?>><?php echo ucwords($val['name']); ?></option>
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
										<textarea id="description" name="description" placeholder="<?php echo $this->lang->line('description')?>" class="form-control description" rows="6"><?php echo esc(!empty(set_value('description')) ? set_value('description') : ($editRecord[0]['description'] ?? '')); ?></textarea>
                                    </div>
                                </div>	
							</div>
                            <?php
                            $feedCategories = array('general' => 'General', 'chapter_updates' => 'Chapter Updates',
                                'compliance' => 'Compliance', 'events' => 'Events',
                                'directives' => 'Directives', 'other' => 'Other');
                            $feedCategory = $editRecord[0]['feed_category'] ?? 'general';
                            ?>
                            <div class="row">
                                <div class="col-md-4 form-group"><label>Category</label><select class="form-control" name="feed_category">
                                    <?php foreach ($feedCategories as $key => $label): ?><option value="<?= esc($key) ?>" <?= $feedCategory === $key ? 'selected' : '' ?>><?= esc($label) ?></option><?php endforeach; ?>
                                </select></div>
                                <div class="col-md-4 form-group"><label>Publisher name (optional)</label><input class="form-control" name="publisher_label" maxlength="150" value="<?= esc($editRecord[0]['publisher_label'] ?? '') ?>" placeholder="Defaults to selected user"></div>
                                <div class="col-md-4 form-group"><label>Location (optional)</label><input class="form-control" name="location_label" maxlength="150" value="<?= esc($editRecord[0]['location_label'] ?? '') ?>"></div>
                                <div class="col-md-6 form-group"><label>Audience label (optional)</label><input class="form-control" name="audience_label" maxlength="150" value="<?= esc($editRecord[0]['audience_label'] ?? '') ?>"><small>Display label only; all members can see published announcements.</small></div>
                                <div class="col-md-6 form-group"><label>PDF attachment (optional, up to 5 MB)</label><input class="form-control" type="file" name="attachment" accept="application/pdf,.pdf">
                                    <?php if (!empty($editRecord[0]['attachment_name'])): ?><small>Current: <?= esc($editRecord[0]['attachment_name']) ?> (<?= (int) $editRecord[0]['attachment_size'] ?> bytes)</small><br><label><input type="checkbox" name="remove_attachment" value="1"> Remove current PDF</label><?php endif; ?>
                                </div>
                                <div class="col-md-12 form-group">
                                    <input type="hidden" name="is_pinned" value="0"><label class="mr-3"><input type="checkbox" name="is_pinned" value="1" <?= !empty($editRecord[0]['is_pinned']) ? 'checked' : '' ?>> Pin announcement</label>
                                    <input type="hidden" name="is_archived" value="0"><label><input type="checkbox" name="is_archived" value="1" <?= !empty($editRecord[0]['is_archived']) ? 'checked' : '' ?>> Move to archive</label>
                                </div>
                            </div>
                   		</div>
				  	</div>

				  	<div class="col-md-3">
                        <div class="card-box user-profile">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <label for="announcement_photo" class="header-title">
                                        <?= $photo ? 'Replace photo (optional)' : 'Add photo (optional)' ?>
                                    </label>
                                    <input id="announcement_photo" class="form-control" type="file" name="image" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
                                    <small>JPG or PNG, up to 5 MB and 25 megapixels.</small>
                                    <?php if ($photo): ?>
                                        <img class="img-fluid rounded mt-2" alt="Current announcement photo"
                                             src="<?= esc($this->config->item('announcement_pic_big_url').rawurlencode(basename($photo))) ?>">
                                        <label class="d-block mt-2"><input type="checkbox" name="remove_photo" value="1"> Remove photo on save</label>
                                    <?php endif; ?>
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
