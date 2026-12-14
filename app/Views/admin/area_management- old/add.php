<form data-parsley-validate novalidate autocomplete="off" action="<?php echo $this->config->item('admin_base_url').'area_management/insert_data' ?>" enctype="multipart/form-data" method="post">
    <div class="content-page">
        <!-- Start content -->
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <h3 class="header-title1">Add Country</h3>
                        <div class="card-box">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('area_name') ?><span style="color:#F00">*</span></label>
                                            <input id="area_name" name="area_name" placeholder="<?= $this->lang->line('area_name') ?>" class="form-control" type="text" required value="<?php echo!empty(set_value('area_name')) ? set_value('area_name') : (!empty($editRecord[0]['area_name']) ? $editRecord[0]['area_name'] : ''); ?>">
                                            <label class="error"><?php echo form_error('area_name'); ?></label>
                                        </div>
                                    </div>           
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="select-multi-input"><?= $this->lang->line('area_code') ?></label>
                                            <input id="area_code" name="area_code" placeholder="<?= $this->lang->line('area_code') ?>" class="form-control" type="text" value="<?php echo!empty(set_value('area_code')) ? set_value('area_code') : (!empty($editRecord[0]['area_code']) ? $editRecord[0]['area_code'] : ''); ?>">
                                            <?php echo form_error('area_code'); ?>
                                        </div>
                                    </div>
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