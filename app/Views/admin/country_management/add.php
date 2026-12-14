<?php
$viewname = $this->router->uri->segments[2];
$formAction = !empty($editRecord) ? 'update_data' : 'insert_data';
$path = $viewname . '/' . $formAction;
$is_edit = !empty($editRecord) ? "Edit " . $this->lang->line('country_short') : "Add New " . $this->lang->line('country_short');
$edit_data = !empty($editRecord) ? '1' : '';
$id = $this->uri->segment(4);
?>
<form data-parsley-validate novalidate autocomplete="off" action="<?php echo $this->config->item('admin_base_url').'country_management/insert_data' ?>" enctype="multipart/form-data" method="post">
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
                              <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'country_management'; ?>">Country Management</a></li>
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
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('country_name') ?><span style="color:#F00">*</span></label>
                                            <input id="country_name" name="country_name" placeholder="<?= $this->lang->line('country_name') ?>" class="form-control country_name" type="text" required value="<?php echo!empty(set_value('country_name')) ? set_value('country_name') : (!empty($editRecord[0]['country_name']) ? $editRecord[0]['country_name'] : ''); ?>">
                                            <div class="error"><?php echo form_error("country_name"); ?></div>
                                            <div class="error country_name_error hidden">Please enter country name</div>
                                        </div>
                                    </div>
                                    <input type="hidden" value="<?php echo $id; ?>" name="country_id">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="country_code"><?= $this->lang->line('country_code') ?><span style="color:#F00">*</span></label>
                                            <input id="country_code" name="country_code" placeholder="<?= $this->lang->line('country_code') ?>" class="form-control country_code" type="text" required value="<?php echo!empty(set_value('country_code')) ? set_value('country_code') : (!empty($editRecord[0]['country_code']) ? $editRecord[0]['country_code'] : ''); ?>">
                                            <div class="error"><?php echo form_error("country_code"); ?></div>
                                            <div class="error country_code_error hidden">Please enter ISO code</div>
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
                                <button type="button" class="btn btn-secondary waves-effect m-l-5 cancel_form" id="reset" onClick="cleare_data('<?= $viewname ?>')" title="Reset">Cancel</button>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</form>
