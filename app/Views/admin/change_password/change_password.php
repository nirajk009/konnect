<?php /*
  @Description: Admin Add/Edit
  @Author: Samkit Kanadia
  @Date: 25-11-2016

 */ ?>
<?php
$admin_type = $this->router->uri->segments[1];
$viewname = $this->router->uri->segments[2];
$is_edit = $this->lang->line('change_password');
?>


<form data-parsley-validate novalidate autocomplete="off" action="<?php echo $this->config->item('admin_base_url').'change_password/admin_change_password' ?>" enctype="multipart/form-data" method="post">
  <div class="content-page">
      <!-- Start content -->
      <div class="content">
          <div class="container-fluid">
              <div class="row">
                  <div class="col-12">
                      <h3 class="header-title1">Change Password</h3>
                      <div class="card-box">
                          <div class="row">
                              <div class="col-md-4">
                                <div class="form-group">
                                    <label for="select-multi-input"><?php echo $this->lang->line('old_password'); ?><span style="color:#F00">*</span></label>
                                    <input data-minlength="6" type="password" name="oldpassword" id="oldpassword" class="form-control parsley-validated" type="text" data-required="true" value="<?php echo set_value('oldpassword'); ?>" placeholder="<?php echo $this->lang->line('old_password'); ?>"/>
                                    <div class="error"><?php echo form_error('oldpassword'); ?></div>
                                </div>
                              </div>
                              <div class="col-md-4">
                                  <div class="form-group">
                                      <label for="select-multi-input"><?php echo $this->lang->line('new_password'); ?><span style="color:#F00">*</span></label>
                                      <input data-minlength="6" type="password" name="password" id="password" class="form-control parsley-validated" value="<?php echo set_value('password'); ?>" placeholder="<?php echo $this->lang->line('new_password'); ?>" type="text" data-required="true" />
                                      <div class="error"><?php echo form_error('password'); ?></div>
                                  </div>
                              </div>
                              <div class="col-md-4">                                    
                                  <div class="form-group">
                                      <label for="select-multi-input"><?php echo $this->lang->line('new_co_password'); ?><span style="color:#F00">*</span></label>
                                      <input type="password" name="cpassword" placeholder="<?php echo $this->lang->line('new_co_password'); ?>" value="<?php echo set_value('cpassword'); ?>" id="cpassword" class="form-control parsley-validated" type="text" data-required="true" data-equaltopass="#password" />
                                      <div class="error"><?php echo form_error('cpassword'); ?></div>
                                  </div>
                              </div>
                          </div>
                      </div>
                      <div class="row">
                          <div class="col-md-12">
                              <div class="form-group">
                                  <input type="hidden" name="id" value="<?= !empty($editRecord[0]['id']) ? $editRecord[0]['id'] : ''; ?>" />
                                  <button type="submit" class="btn btn-primary" id="save" title="<?php echo $this->lang->line('save_record'); ?>" value="submitForm" name="save">Save</button>
                                  <button type="button" class="btn btn-secondary waves-effect m-l-5 cancel_form">Cancel</button>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>
</form>