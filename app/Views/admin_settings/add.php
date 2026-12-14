<?php /*
  @Description: Admin Add/Edit
  @Author: Samkit Kanadia
  @Date: 25-11-2016

 */ ?>
<?php
$admin_session = $this->session->userdata('bre_admin_session');
$viewname = $this->router->uri->segments[2];
$formAction = !empty($editRecord) ? 'update_data' : 'update_data';
$path = $viewname . '/' . $formAction;
$head_title = !empty($editRecord) ? 'Edit' : 'Add New';
$msg = $this->session->flashdata('message_session');
$is_edit = $this->lang->line('admin_settings');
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
                                <form class="form parsley-form" enctype="multipart/form-data" name="<?php echo $viewname; ?>" id="<?php echo $viewname; ?>" method="post" accept-charset="utf-8" action="<?= $this->config->item('admin_base_url') ?><?php echo $path ?>">
                                    <div class="text-center" id="div_msg">
                                        <?php
                                        if (null !== ($this->session->flashdata('message_session')) && false !== $this->session->flashdata('message_session')) {
                                            $flash = $this->session->flashdata('message_session');
                                            if ($flash['status'] === 'failed') {
                                                ?>
                                                <div class="alert alert-danger">
                                                    <a href="javascript:void(0)" class="close close-message" aria-label="close" title="Close">&times;</a>
                                                    <?php echo $flash['message']; ?>
                                                </div>
                                            <?php } else { ?>
                                                <div class="alert alert-success">
                                                    <a href="javascript:void(0)" class="close close-message" aria-label="close" title="Close">&times;</a>  <?php echo $flash['message']; ?>
                                                </div>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </div>

                                    <div style="border:1px solid #D5D5D5;padding:18px;">
                                        <div class="row">
                                            <div class="col-sm-6 form-group">
                                                <label for="select-multi-input"><?= $this->lang->line('project_name'); ?><span style="color:#F00">*</span></label>
                                                <input id="sitename" name="sitename" class="form-control " type="text" required value="<?= !empty($editRecord[0]['sitename']) ? $editRecord[0]['sitename'] : ''; ?>" data-required="true" placeholder="<?= $this->lang->line('project_name'); ?>">
                                                <?php echo form_error('sitename'); ?>
                                            </div>

                                            <div class="col-sm-6 form-group">
                                                <label for="select-multi-input"><?= $this->lang->line('admin_email'); ?><span style="color:#F00">*</span></label>
                                                <input name="admin_email" id="admin_email" class="form-control " type="email" required value="<?= !empty($editRecord[0]['admin_email']) ? $editRecord[0]['admin_email'] : ''; ?>" placeholder="<?= $this->lang->line('admin_email'); ?>">
                                                <?php echo form_error('admin_email'); ?>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6 form-group">
                                                <label for="select-multi-input"><?= $this->lang->line('add_line_1'); ?></label>
                                                <input name="address1" id="address1" class="form-control " type="text" value="<?= !empty($editRecord[0]['address1']) ? $editRecord[0]['address1'] : ''; ?>" placeholder="<?= $this->lang->line('add_line_1'); ?>">
                                                <?php echo form_error('address1'); ?>
                                            </div>

                                            <div class="col-sm-6 form-group">
                                                <label for="select-multi-input"><?= $this->lang->line('add_line_2'); ?></label>
                                                <input name="address2" id="address2" class="form-control " type="text" value="<?= !empty($editRecord[0]['address2']) ? $editRecord[0]['address2'] : ''; ?>" placeholder="<?= $this->lang->line('add_line_2'); ?>">
                                                <?php echo form_error('address2'); ?>
                                            </div>
                                        </div>

                                        <div class="row">    
                                            <div class="col-sm-6 form-group">
                                                <label for="select-multi-input"><?= $this->lang->line('contact_no'); ?><span style="color:#F00">*</span></label>
                                                <input name="contact_number" id="contact_number" data-minlength="10" data-maxlength ="12" class="form-control " data-required="true" data-minlength ="10" data-maxlength ="10" class="form-control " data-required="true" data-type="digits" value="<?= !empty($editRecord[0]['contact_number']) ? $editRecord[0]['contact_number'] : ''; ?>" placeholder="<?= $this->lang->line('contact_no'); ?>" onkeypress="return isNumberKey(event);">
                                                <?php echo form_error('contact_number'); ?>
                                            </div>

                                            <div class="col-sm-6 form-group">
                                                <label for="select-multi-input"><?= $this->lang->line('contact_email'); ?><span style="color:#F00">*</span></label>
                                                <input name="contact_email" id="contact_email" class="form-control " type="email" required value="<?= !empty($editRecord[0]['contact_email']) ? $editRecord[0]['contact_email'] : ''; ?>" placeholder="<?= $this->lang->line('contact_email'); ?>">
                                                <?php echo form_error('contact_email'); ?>
                                            </div>

                                        </div>
                                    </div>
                                    <br>


                                    <h5 style="color:grey;font-weight:bold;">Set Token</h5>
                                    <div style="border:1px solid #D5D5D5;padding:18px;">
                                        <div class="row">
                                            <div class="col-sm-6 form-group">
                                                <a target="_blank" class="btn btn-theme" href="<?= $this->config->item('admin_base_url') ?>cron_management/set_token" title="Set Token">Set Token</a>
                                            </div>
                                        </div>
                                    </div>
                                    <br>
                                    <h5 style="color:grey;font-weight:bold;">Version</h5>
                                    <div style="border:1px solid #D5D5D5;padding:18px;">
                                        <div class="row">
                                            <div class="col-sm-6 form-group">
                                                <label for="select-multi-input"><?= $this->lang->line('current_version'); ?></label>
                                                <input name="current_version" id="current_version" class="form-control " type="text" value="<?= !empty($editRecord[0]['current_version']) ? $editRecord[0]['current_version'] : ''; ?>" placeholder="<?= $this->lang->line('current_version'); ?>">
                                                <?php echo form_error('current_version'); ?>
                                            </div>
                                            <div class="col-sm-6 form-group">
                                                <!-- <label for="select-multi-input"><?= $this->lang->line('new_version'); ?></label>
                                                <input name="new_version" id="new_version" class="form-control " type="text" value="<?= !empty($editRecord[0]['new_version']) ? $editRecord[0]['new_version'] : ''; ?>" placeholder="<?= $this->lang->line('new_version'); ?>"> -->
                                            </div>
                                        </div>
                                    </div>
                                    <br>

                                    <h5 style="color:grey;font-weight:bold;">Enter the details of the email account to be used to send the mails <i class="fa fa-envelope" aria-hidden="true"></i></h5>
                                    <div style="border:1px solid #D5D5D5;padding:18px;">
                                        <div class="row">
                                            <div class="col-sm-6 form-group">
                                                <label for="select-multi-input"><?= $this->lang->line('smtp_host'); ?><span style="color:#F00">*</span></label>
                                                <input name="smtp_host" id="smtp_host" class="form-control " type="text" required  value="<?= !empty($editRecord[0]['smtp_host']) ? $editRecord[0]['smtp_host'] : ''; ?>" placeholder="<?= $this->lang->line('smtp_host'); ?>">
                                                <?php echo form_error('smtp_host'); ?>
                                            </div>

                                            <div class="col-sm-6 form-group">
                                                <label for="select-multi-input"><?= $this->lang->line('smtp_email'); ?><span style="color:#F00">*</span></label>
                                                <input name="smtp_user" id="smtp_user" class="form-control " type="email" required  value="<?= !empty($editRecord[0]['smtp_user']) ? $editRecord[0]['smtp_user'] : ''; ?>" placeholder="<?= $this->lang->line('smtp_email'); ?>">
                                                <?php echo form_error('smtp_email'); ?>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6 form-group">
                                                <label for="select-multi-input"><?= $this->lang->line('smtp_pass'); ?><span style="color:#F00">*</span></label>
                                                <input name="smtp_pass" id="smtp_pass" class="form-control " type="password" required  value="<?= !empty($editRecord[0]['smtp_pass']) ? $editRecord[0]['smtp_pass'] : ''; ?>" placeholder="<?= $this->lang->line('smtp_pass'); ?>">
                                                <?php echo form_error('smtp_pass'); ?>
                                            </div>

                                            <div class="col-sm-6 form-group">
                                                <label for="select-multi-input"><?= $this->lang->line('protocol'); ?><span style="color:#F00">*</span></label>
                                                <input name="protocol" id="protocol" class="form-control " type="text" required  value="<?= !empty($editRecord[0]['protocol']) ? $editRecord[0]['protocol'] : ''; ?>" placeholder="<?= $this->lang->line('protocol'); ?>">
                                                <?php echo form_error('protocol'); ?>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6 form-group">
                                                <label for="select-multi-input"><?= $this->lang->line('smtp_port'); ?><span style="color:#F00">*</span></label>
                                                <input name="smtp_port" id="smtp_port" class="form-control " type="text" required  value="<?= !empty($editRecord[0]['smtp_port']) ? $editRecord[0]['smtp_port'] : ''; ?>" placeholder="<?= $this->lang->line('smtp_port'); ?>">
                                                <?php echo form_error('smtp_port'); ?>
                                            </div>

                                            <div class="col-sm-6 form-group">
                                                <label for="select-multi-input"><?= $this->lang->line('smtp_timeout'); ?><span style="color:#F00">*</span></label>
                                                <input name="smtp_timeout" id="smtp_timeout" class="form-control " type="text" required  value="<?= !empty($editRecord[0]['smtp_timeout']) ? $editRecord[0]['smtp_timeout'] : ''; ?>" placeholder="<?= $this->lang->line('smtp_timeout'); ?>">
                                                <?php echo form_error('smtp_timeout'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <input type="hidden" name="id" value="<?= !empty($editRecord[0]['id'])?$editRecord[0]['id']:'';?>" />
                                                <button type="submit" class="btn btn-primary" id="save" title="<?php echo $this->lang->line('save_record'); ?>" value="submitForm" name="save">Save</button>
                                                <a type="button" class="btn btn-primary" href="<?php echo base_url('admin/dashboard'); ?>" id="cancel">Cancel</a>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>  
    </div>
</div>
<script type="text/javascript">

    $('#<?= $viewname ?>').validate({
        onkeyup: false,
        rules: {
            sitename: {
                required: true,
            },
            admin_email: {
                required: true
            },
            contact_number: {
                required: true
            },
            contact_email: {
                required: true
            },
            smtp_host: {
                required: true
            },
            smtp_user: {
                required: true
            },
            smtp_pass: {
                required: true
            },
            protocol: {
                required: true
            },
            smtp_port: {
                required: true
            },
            smtp_timeout: {
                required: true
            },
            
        },
        messages: {
            sitename: {
                required: 'Project name cannot be blank',
            },
            admin_email: {
                required: 'Email cannot be blank',
            },
            contact_number: {
                required: 'Contact number cannot be blank',
            },
            contact_email: {
                required: 'Contact email cannot be blank',
            },
            smtp_host: {
                required: 'SMTP host cannot be blank',
            },
            smtp_user: {
                required: 'SMTP email cannot be blank',
            },
            smtp_pass: {
                required: 'SMTP password cannot be blank',
            },
            protocol: {
                required: 'Protocol cannot be blank',
            },
            smtp_port: {
                required: 'SMTP port cannot be blank',
            },
            smtp_timeout: {
                required: 'SMTP timeport cannot be blank',
            },
        }
    });

</script>
