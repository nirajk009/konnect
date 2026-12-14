<?php
$viewname = $this->router->uri->segments[2];
$formAction = 'update_data';
$path = $viewname . '/' . $formAction;
$form_url = $this->config->item('admin_base_url').$path;
$is_edit =  $this->lang->line('setting_short');
$edit_data = !empty($editRecord) ? '1' : '';
$id = $this->uri->segment(4);
?>
<!-- <form data-parsley-validate novalidate autocomplete="off" id="setting" name="setting" action="<?php echo $form_url ?>" enctype="multipart/form-data" method="post"> -->
    <div class="content-page">
        <!-- Start content -->
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                      <div class="page-title-box">
                          <h4 class="page-title"><?= $is_edit ?></h4>
                          <ol class="breadcrumb p-0 m-0">
                              <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>">Dashboard</a></li>
                              <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'setting'; ?>">Setting</a></li>
                              <!-- <li class="breadcrumb-item active"><?= $is_edit ?></li> -->
                          </ol>
                      </div>
					  </div>
						<div class="col-lg-12">
                        <div class="card-box">
						    <div class="portlet-content add-edit-content">
                                <div class="row">
                                  <div class="col-sm-12">
                                <?php
                                $attributes = array('class' => 'form', 'id' => $viewname, 'name' => $viewname);
                                echo form_open_multipart($this->config->item('admin_base_url') . '' . $path, $attributes);
                                ?>

                                <h4>Time Setting :</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('chat_start_time') ?><span style="color:#F00">*</span></label>
                                            <input id="from_time" name="from_time" placeholder="<?= $this->lang->line('chat_start_time') ?>" class="form-control timepicker parsley-validated" type="time" value="<?php echo!empty(set_value('from_time')) ? set_value('from_time') : (!empty($editRecord[0]['start_time']) ? date('H:i', strtotime($editRecord[0]['start_time'])) : ''); ?>" required>
                                            <?php echo form_error('from_time'); ?>
                                            <div class="error"><?php echo form_error("from_time"); ?></div>
                                        </div>
                                    </div>
                                    <input type="hidden" value="<?php echo $id; ?>" name="setting_id">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('chat_end_time') ?><span style="color:#F00">*</span></label>
                                            <input id="to_time" name="to_time" placeholder="<?= $this->lang->line('chat_end_time') ?>" class="form-control timepicker parsley-validated" type="time" value="<?php echo!empty(set_value('to_time')) ? set_value('to_time') : (!empty($editRecord[0]['end_time']) ? date('H:i', strtotime($editRecord[0]['end_time'])) : ''); ?>" required>
                                            <?php echo form_error('to_time'); ?>
                                            <div class="error"><?php echo form_error("to_time"); ?></div>

                                        </div>
                                    </div>                                
                                </div>

                                <h4>Subscription Amount Setting :</h4>
                                <div class="row">
                                     <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('one_year_subscription_amount') ?><span style="color:#F00">*</span></label>
                                            <input id="sub_amount" name="sub_amount" placeholder="<?= $this->lang->line('one_year_subscription_amount') ?>" class="form-control timepicker parsley-validated" type="text" value="<?php echo!empty(set_value('sub_amount')) ? set_value('sub_amount') : (!empty($editRecord[0]['sub_amount']) ? $editRecord[0]['sub_amount'] : ''); ?>" required>
                                            <?php echo form_error('sub_amount'); ?>
                                            <div class="error"><?php echo form_error("sub_amount"); ?></div>

                                        </div>
                                    </div>
                                </div>
                                <!-- <?php pr($user_role_color); ?> -->
                                <h4>User Border Color Setting :</h4>

                                <div class="row">
                                    <div class="col-md-2 chapter_head">
                                        <label for="select-multi-input">For <?= $this->lang->line('silver_member') ?> : </label>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('border_color') ?> <span style="color:#F00">* </span></label>
                                            <input id="silver_member_color" name="silver_member_color" type="color" value="<?php echo !empty($user_role_color[0]['border_color']) ? $user_role_color[0]['border_color'] : ''; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('border_color_name') ?> <span style="color:#F00">* </span></label>
                                            <input id="silver_member_name" name="silver_member_name" type="text" value="<?php echo !empty($user_role_color[0]['name']) ? $user_role_color[0]['name'] : ''; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('max_upload_image') ?> <span style="color:#F00">* </span></label>
                                            <input id="silver_member_max_photo" name="silver_member_max_photo" type="text" value="<?php echo !empty($user_role_color[0]['max_upload_images']) ? $user_role_color[0]['max_upload_images'] : ''; ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-2 chapter_head">
                                        <label for="select-multi-input">For <?= $this->lang->line('gold_member') ?> : </label>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('border_color') ?> <span style="color:#F00">* </span></label>
                                            <input id="gold_member_color" name="gold_member_color" type="color" value="<?php echo !empty($user_role_color[1]['border_color']) ? $user_role_color[1]['border_color'] : ''; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('border_color_name') ?> <span style="color:#F00">* </span></label>
                                            <input id="gold_member_name" name="gold_member_name" type="text" value="<?php echo !empty($user_role_color[1]['name']) ? $user_role_color[1]['name'] : ''; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('max_upload_image') ?> <span style="color:#F00">* </span></label>
                                            <input id="gold_member_max_photo" name="gold_member_max_photo" type="text" value="<?php echo !empty($user_role_color[1]['max_upload_images']) ? $user_role_color[1]['max_upload_images'] : ''; ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-2 chapter_head">
                                        <label for="select-multi-input">For <?= $this->lang->line('platinum_member') ?> : </label>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('border_color') ?> <span style="color:#F00">* </span></label>
                                            <input id="platinum_member_color" name="platinum_member_color" type="color" value="<?php echo !empty($user_role_color[2]['border_color']) ? $user_role_color[2]['border_color'] : ''; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('border_color_name') ?> <span style="color:#F00">* </span></label>
                                            <input id="platinum_member_name" name="platinum_member_name" type="text" value="<?php echo !empty($user_role_color[2]['name']) ? $user_role_color[2]['name'] : ''; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('max_upload_image') ?> <span style="color:#F00">* </span></label>
                                            <input id="platinum_member_max_photo" name="platinum_member_max_photo" type="text" value="<?php echo !empty($user_role_color[2]['max_upload_images']) ? $user_role_color[2]['max_upload_images'] : ''; ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-2 chapter_head">
                                        <label for="select-multi-input">For <?= $this->lang->line('chapter_head') ?> : </label>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('border_color') ?> <span style="color:#F00">* </span></label>
                                            <input id="chapter_head_color" name="chapter_head_color" type="color" value="<?php echo !empty($user_role_color[3]['border_color']) ? $user_role_color[3]['border_color'] : ''; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('border_color_name') ?> <span style="color:#F00">* </span></label>
                                            <input id="chapter_head_name" name="chapter_head_name" type="text" value="<?php echo !empty($user_role_color[3]['name']) ? $user_role_color[3]['name'] : ''; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('max_upload_image') ?> <span style="color:#F00">* </span></label>
                                            <input id="chapter_head_max_photo" name="chapter_head_max_photo" type="text" value="<?php echo !empty($user_role_color[3]['max_upload_images']) ? $user_role_color[3]['max_upload_images'] : ''; ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-2 chapter_head">
                                        <label for="select-multi-input">For <?= $this->lang->line('chair_person') ?> : </label>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('border_color') ?> <span style="color:#F00">* </span></label>
                                            <input id="chair_person_color" name="chair_person_color" type="color" value="<?php echo !empty($user_role_color[4]['border_color']) ? $user_role_color[4]['border_color'] : ''; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('border_color_name') ?> <span style="color:#F00">* </span></label>
                                            <input id="chair_person_name" name="chair_person_name" type="text" value="<?php echo !empty($user_role_color[4]['name']) ? $user_role_color[4]['name'] : ''; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('max_upload_image') ?> <span style="color:#F00">* </span></label>
                                            <input id="chair_person_max_photo" name="chair_person_max_photo" type="text" value="<?php echo !empty($user_role_color[4]['max_upload_images']) ? $user_role_color[4]['max_upload_images'] : ''; ?>" required>
                                        </div>
                                    </div>                                    
                                </div>

                                <div class="row">
                                    <div class="col-md-2 chapter_head">
                                        <label for="select-multi-input">For <?= $this->lang->line('common_forum_leader_role') ?> : </label>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('border_color') ?> <span style="color:#F00">* </span></label>
                                            <input id="forum_leader_color" name="forum_leader_color" type="color" value="<?php echo !empty($user_role_color[5]['border_color']) ? $user_role_color[5]['border_color'] : ''; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('border_color_name') ?> <span style="color:#F00">* </span></label>
                                            <input id="forum_leader_name" name="forum_leader_name" type="text" value="<?php echo !empty($user_role_color[5]['name']) ? $user_role_color[5]['name'] : ''; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('max_upload_image') ?> <span style="color:#F00">* </span></label>
                                            <input id="forum_leader_max_photo" name="forum_leader_max_photo" type="text" value="<?php echo !empty($user_role_color[5]['max_upload_images']) ? $user_role_color[5]['max_upload_images'] : ''; ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-2 chapter_head">
                                        <label for="select-multi-input">For <?= $this->lang->line('common_deputy_forum_leader_role') ?> : </label>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('border_color') ?> <span style="color:#F00">* </span></label>
                                            <input id="deputy_forum_leader_color" name="deputy_forum_leader_color" type="color" value="<?php echo !empty($user_role_color[6]['border_color']) ? $user_role_color[6]['border_color'] : ''; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('border_color_name') ?> <span style="color:#F00">* </span></label>
                                            <input id="deputy_forum_leader_name" name="deputy_forum_leader_name" type="text" value="<?php echo !empty($user_role_color[6]['name']) ? $user_role_color[6]['name'] : ''; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('max_upload_image') ?> <span style="color:#F00">* </span></label>
                                            <input id="deputy_forum_leader_max_photo" name="deputy_forum_leader_max_photo" type="text" value="<?php echo !empty($user_role_color[6]['max_upload_images']) ? $user_role_color[6]['max_upload_images'] : ''; ?>" required>
                                        </div>
                                    </div>
                                </div> 

                                <div class="row">
                                    <div class="col-md-2 chapter_head">
                                        <label for="select-multi-input">For <?= $this->lang->line('normal_user') ?> : </label>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('border_color') ?> <span style="color:#F00">* </span></label>
                                            <input id="normal_user_color" name="normal_user_color" type="color" value="<?php echo !empty($user_role_color[7]['border_color']) ? $user_role_color[7]['border_color'] : ''; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('border_color_name') ?> <span style="color:#F00">* </span></label>
                                            <input id="normal_user_name" name="normal_user_name" type="text" value="<?php echo !empty($user_role_color[7]['name']) ? $user_role_color[7]['name'] : ''; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('max_upload_image') ?> <span style="color:#F00">* </span></label>
                                            <input id="normal_user_max_photo" name="normal_user_max_photo" type="text" value="<?php echo !empty($user_role_color[7]['max_upload_images']) ? $user_role_color[7]['max_upload_images'] : ''; ?>" required>
                                        </div>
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
                                <!-- <button type="button" class="btn btn-secondary waves-effect m-l-5 cancel_form" id="reset" onClick="cleare_data('<?= $viewname ?>')" title="Reset">Cancel</button> -->
                                <a class="btn btn-secondary" href="<?= base_url('admin/') . $viewname; ?>" title="Cancel">Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</form>
