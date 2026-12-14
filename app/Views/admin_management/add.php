<?php /*
  @Description: Admin Add/Edit
  @Author: Samkit Kanadia
  @Date: 25-11-2016

 */ ?>
<?php
$viewname = $this->router->uri->segments[2];
$formAction = !empty($editRecord) ? 'update_data' : 'insert_data';
$path = $viewname . '/' . $formAction;
$is_edit = !empty($editRecord) ? "Edit " . $this->lang->line('admin_short') : "Add New " . $this->lang->line('admin_short');
$edit_data = !empty($editRecord) ? '1' : '';
?>
<div id="content">

    <div id="content-container">
        <div class="row">
            <div class="col-md-12">
                <div class="portlet">
                    <div class="portlet-header">
                      <div class="pageTitle">
                        <div class="pageName"><?= $is_edit ?></div>
                        <a class="btn btn-primary pull-right" href="<?= base_url('admin/') . $viewname; ?>" title="Back">Back</a>  
                      </div>
                    </div>
                    <div class="portlet-content add-edit-content">
                        <div class="row">
                          <div class="col-sm-12">
                            <?php
                            $attributes = array('class' => 'form parsley-form', 'id' => $viewname, 'name' => $viewname);
                            echo form_open_multipart($this->config->item('admin_base_url') . '' . $path, $attributes);
                            ?> 
                            <div class="row">
                              <div class="col-md-6 col-sm-6">
                                <div class="form-group">
                                  <label for="select-multi-input"><?= $this->lang->line('common_label_name') ?><span style="color:#F00">*</span></label>
                                  <input id="name" name="name" placeholder="<?= $this->lang->line('common_label_name') ?>" class="form-control parsley-validated" type="text" data-required="required" value="<?php echo!empty(set_value('name')) ? set_value('name') : (!empty($editRecord[0]['name']) ? $editRecord[0]['name'] : ''); ?>">
                                  <?php echo form_error('name'); ?>
                                </div>
                              </div>
                              <div class="col-md-6 col-sm-6">
                                  <div class="form-group">
                                      <label for="select-multi-input"><?= $this->lang->line('common_label_email') ?><?= !empty($edit_data) ? '' : '<span style="color:#F00">*</span>'; ?></label>
                                      <?php if (!empty($edit_data)) { ?>
                                      
                                          <input type="text" class="form-control" disabled value="<?= !empty($editRecord[0]['email']) ? $editRecord[0]['email'] : ''; ?>">
                                      <?php } else { ?>
                                          <input id="email" placeholder="Email" class="form-control parsley-validated" type="email" data-required="required"  name="email" value="<?php echo!empty(set_value('email')) ? set_value('email') : (!empty($editRecord[0]['email']) ? $editRecord[0]['email'] : ''); ?>">
                                          <label class="error"><?php echo form_error('email'); ?></label>
                                      <?php } ?>                                    
                                  </div>
                              </div>
                            </div>
                            <?php if (empty($editRecord[0]['id'])) { ?>
                            <div class="row">
                              
                              <div class="col-md-6 col-sm-6">
                                  <div class="form-group">
                                      <label for="select-multi-input">Password<span style="color:#F00">*</span></label>
                                      <input id="password" name="password" placeholder="Password" class="form-control parsley-validated" type="password" data-required="required" data-minlength="6" data-required="true">
                                      <?php echo form_error('password'); ?>
                                  </div>
                              </div>
                              <div class="col-md-6 col-sm-6">
                                  <div class="form-group">
                                      <label for="select-multi-input">Confirm password<span style="color:#F00">*</span></label>
                                      <input type="password" class="form-control parsley-validated" data-equalto="#password" placeholder="Confirm Password" name="npassword" id="npassword"  data-required="true" data-minlength="6"/>
                                      <?php echo form_error('npassword'); ?>
                                  </div>
                              </div>
                            </div>
                            
                            <?php } else { ?>
                              
                              <div class="row">
                              
                              <div class="col-md-6 col-sm-6">
                                  <div class="form-group">
                                        <div class="form-group">
                                            <label for="select-multi-input">Password</label>
                                            <input id="edit_password" name="edit_password" placeholder="Password" class="form-control" type="password" data-minlength="6" >
                                            <?php echo form_error('edit_password'); ?>
                                        </div>
                                  </div>
                              </div>
                              <div class="col-md-6 col-sm-6">
                                  <div class="form-group">
                                      <label for="select-multi-input">Confirm password</label>
                                      <input type="password" class="form-control parsley-validated" data-equalto="#password" placeholder="Confirm Password" name="edit_npassword" id="edit_npassword"  data-required="true" data-minlength="6"/>
                                      <?php echo form_error('edit_npassword'); ?>
                                  </div>
                              </div>
                            </div>
                              
                            <?php } ?>
                              
                             
                            
                            <div class="row">
                              
                              <div class="col-md-6 col-sm-6">
                                <div class="form-group">
                                    <label for="select-multi-input"><?= $this->lang->line('common_label_mobile') ?><span style="color:#F00">*</span></label></label>
                                <input id="mobile" name="mobile" maxlength="<?= MOBILE_NO_LENGTH ?>" placeholder="<?= $this->lang->line('common_label_mobile') ?>" class="form-control parsley-validated" type="text" value="<?php echo!empty(set_value('mobile')) ? set_value('mobile') : (!empty($editRecord[0]['mobile']) ? $editRecord[0]['mobile'] : ''); ?>" onkeypress="return mobile_valid(event, 'mobile')" required>
                                </div>
                              </div>
                              <div class="col-md-6 col-sm-6"></div>
                            </div>
                            <div class="row">
                              <div class="col-md-12">
                                <div class="form-group">
                                  <input type="hidden" name="id" id="exiting_id" value="<?= !empty($editRecord[0]['id']) ? $editRecord[0]['id'] : ''; ?>" />
                                  <button type="submit" class="btn btn-primary" id="save" title="<?php echo $this->lang->line('save_record'); ?>" value="submitForm" name="save">Save</button>
                                  <?php if (empty($editRecord)) { ?>
                                      <button type="reset" class="btn btn-primary" id="reset" onClick="cleare_data('<?= $viewname ?>')" title="Reset">Reset</button>
                                  <?php } ?>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>  
    </div>
</div>
    <!-- #content --> 
    <script type="text/javascript">
        
        jQuery.validator.addMethod("lettersonly", function (value, element)
        {
            return this.optional(element) || /^[a-z," "]+$/i.test(value);
        }, "Name field should only accept characters.");

        $('#<?= $viewname ?>').validate({
          onkeyup:false,
          rules: {
              name: {
                  required: true,
                  noSpace: true,
                  maxlength: 40,
                  minlength: 2,
                  lettersonly: true,
              },
              email: {
                  required: true
              },
              mobile: {
                  maxlength: 15,
                  minlength: 10,
                  required: true
              },
              password : {
                  required: true,
                  minlength : 6
              },
              npassword : {
                  required: true,
                  minlength : 6,
                  equalTo : "#password"
              },
              edit_password : {
                  minlength : 6
              },
              edit_npassword : {
                  minlength : 6,
                  equalTo : "#edit_password"
              }
          },
          messages: {
              name: {
                  required: 'Name cannot be blank',
                  maxlength: "Please do not enter more than 40 characters.",
              },
              email: {
                  required: 'Email cannot be blank',
              },
              mobile: {
                  maxlength: "Please enter 15 digit number.",
                  minlength: "Please enter 10 digit number.",
                  required: 'Mobile cannot be blank',
              },
              password : {
                  required: 'Password cannot be blank',
                  minlength : "Please enter minimum 6 characters.",
              },
              npassword : {
                  required: 'Confirm Password cannot be blank',
                  minlength : "Please enter minimum 6 characters.",
                  equalTo : "Password and Confirm Password must be same"
              },
              edit_password : {
                  minlength : "Please enter minimum 6 characters.",
              },
              edit_npassword : {
                  required: 'Confirm Password cannot be blank',
                  equalTo : "Password and Confirm Password must be same"
              }
          }
      });
        
    </script>