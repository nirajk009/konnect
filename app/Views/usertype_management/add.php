<?php
$viewname = $this->router->uri->segments[2];
$formAction = !empty($editRecord) ? 'update_data' : 'insert_data';
$path = $viewname . '/' . $formAction;
$is_edit = !empty($editRecord) ? "Edit " . $this->lang->line('usertype_short') : "Add New " . $this->lang->line('usertype_short');
$edit_data = !empty($editRecord) ? '1' : '';
$id = $this->uri->segment(4);
?>
<form data-parsley-validate novalidate autocomplete="off" action="<?php echo $this->config->item('admin_base_url').'usertype_management/insert_data' ?>" enctype="multipart/form-data" method="post">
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
                              <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'usertype_management'; ?>">User Type Management</a></li>
                              <li class="breadcrumb-item active"><?= $is_edit ?></li>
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
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('user_type') ?><span style="color:#F00">*</span></label>
                                            <?php if(empty($editRecord[0]['user_type'])){ ?>
                                            <input id="user_type" name="user_type" placeholder="<?= $this->lang->line('user_type') ?>" class="form-control user_type" type="text" required value="<?php echo !empty(set_value('user_type')) ? set_value('user_type') : (!empty($editRecord[0]['user_type']) ? $editRecord[0]['user_type'] : ''); ?>">
                                        <?php } else {
                                            echo '<br>';
                                             echo !empty(set_value('user_type')) ? set_value('user_type') : (!empty($editRecord[0]['user_type']) ? $editRecord[0]['user_type'] : '');
                                        } ?>
                                            <div class="error"><?php echo form_error("user_type"); ?></div>
                                            <div class="error user_type_error hidden">Please enter usertype name</div>
                                        </div>
                                    </div>
                                    <input type="hidden" value="<?php echo $id; ?>" name="usertype_id">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('subscription_amount') ?></label>
                                            <input id="subscription_amount" name="subscription_amount" placeholder="<?= $this->lang->line('subscription_amount') ?>" class="form-control " type="text" value="<?php echo!empty(set_value('subscription_amount')) ? set_value('subscription_amount') : (!empty($editRecord[0]['subscription_amount']) ? $editRecord[0]['subscription_amount'] : ''); ?>">
                                            <div class="error"><?php echo form_error("subscription_amount"); ?></div>
                                           
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('prefix') ?></label>
                                            <input id="prefix" name="prefix" placeholder="<?= $this->lang->line('prefix') ?>" class="form-control " type="text" value="<?php echo!empty(set_value('prefix')) ? set_value('prefix') : (!empty($editRecord[0]['prefix']) ? $editRecord[0]['prefix'] : ''); ?>">
                                            <div class="error"><?php echo form_error("prefix"); ?></div>
                                           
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
                               <!--  <button type="button" class="btn btn-secondary waves-effect m-l-5 cancel_form" id="reset" onClick="cleare_data('<?= $viewname ?>')" title="Reset">Cancel</button> -->

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</form>
