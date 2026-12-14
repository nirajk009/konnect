<?php
$viewname = $this->router->uri->segments[2];
$isEdit = !empty($editRecord);
$formAction = $isEdit ? 'update_data' : 'insert_data';
$formUrl = $this->config->item('admin_base_url') . 'usertype_management/' . $formAction;
$pageTitle = ($isEdit ? 'Edit ' : 'Add New ') . $this->lang->line('usertype_short');
$recordId = !empty($editRecord[0]['id']) ? $editRecord[0]['id'] : '';
$userTypeValue = !empty(set_value('user_type'))
    ? set_value('user_type')
    : (!empty($editRecord[0]['user_type']) ? $editRecord[0]['user_type'] : '');
$subHeadingValue = set_value('sub_heading', !empty($editRecord[0]['sub_heading']) ? $editRecord[0]['sub_heading'] : '');
$bulletPointsValue = set_value('bullet_points', !empty($editRecord[0]['bullet_points']) ? $editRecord[0]['bullet_points'] : '');
$bulletRows = array();
foreach (preg_split('/\r\n|\r|\n/', $bulletPointsValue) as $point) {
    if (trim($point) !== '') {
        $bulletRows[] = trim($point);
    }
}
if (empty($bulletRows)) {
    $bulletRows[] = '';
}
?>
<form data-parsley-validate novalidate autocomplete="off" action="<?php echo $formUrl; ?>" enctype="multipart/form-data" method="post" id="<?php echo $viewname; ?>" name="<?php echo $viewname; ?>">
    <div class="content-page">
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box">
                            <h4 class="page-title"><?php echo $pageTitle; ?></h4>
                            <ol class="breadcrumb p-0 m-0">
                                <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'usertype_management'; ?>">User Type Management</a></li>
                                <li class="breadcrumb-item active"><?php echo $pageTitle; ?></li>
                            </ol>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="card-box">
                            <div class="portlet-content add-edit-content">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="user_type"><?php echo $this->lang->line('user_type'); ?><span style="color:#F00">*</span></label>
                                            <?php if (!$isEdit) { ?>
                                                <input id="user_type" name="user_type" placeholder="<?php echo $this->lang->line('user_type'); ?>" class="form-control user_type" type="text" required value="<?php echo esc($userTypeValue); ?>">
                                            <?php } else { ?>
                                                <input type="hidden" name="user_type" value="<?php echo esc($userTypeValue); ?>">
                                                <p class="form-control-static"><?php echo esc($userTypeValue); ?></p>
                                            <?php } ?>
                                            <div class="error"><?php echo form_error('user_type'); ?></div>
                                            <div class="error user_type_error hidden">Please enter user type name</div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="subscription_amount"><?php echo $this->lang->line('subscription_amount'); ?></label>
                                            <input id="subscription_amount" name="subscription_amount" placeholder="<?php echo $this->lang->line('subscription_amount'); ?>" class="form-control" type="text" value="<?php echo esc(!empty(set_value('subscription_amount')) ? set_value('subscription_amount') : (!empty($editRecord[0]['subscription_amount']) ? $editRecord[0]['subscription_amount'] : '')); ?>">
                                            <div class="error"><?php echo form_error('subscription_amount'); ?></div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="prefix"><?php echo $this->lang->line('prefix'); ?></label>
                                            <input id="prefix" name="prefix" placeholder="<?php echo $this->lang->line('prefix'); ?>" class="form-control" type="text" value="<?php echo esc(!empty(set_value('prefix')) ? set_value('prefix') : (!empty($editRecord[0]['prefix']) ? $editRecord[0]['prefix'] : '')); ?>">
                                            <div class="error"><?php echo form_error('prefix'); ?></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="sub_heading">Subheading</label>
                                            <input id="sub_heading" name="sub_heading" placeholder="Short description shown below the plan name" class="form-control" type="text" maxlength="255" value="<?php echo esc($subHeadingValue); ?>">
                                            <div class="error"><?php echo form_error('sub_heading'); ?></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Bullet points</label>
                                            <div id="bullet_point_list">
                                                <?php foreach ($bulletRows as $index => $point) { ?>
                                                    <div class="bullet-point-row" style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
                                                        <span class="bullet-point-number" style="min-width:25px;"><?php echo $index + 1; ?>.</span>
                                                        <input type="text" class="form-control bullet-point-input" maxlength="255" placeholder="Enter a benefit" value="<?php echo esc($point); ?>">
                                                        <button type="button" class="btn btn-secondary remove-bullet-point">Remove</button>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                            <button type="button" class="btn btn-secondary" id="add_bullet_point">+ Add bullet point</button>
                                            <small class="form-text text-muted">Press Enter to add the next bullet point.</small>
                                            <textarea id="bullet_points" name="bullet_points" style="display:none;"><?php echo esc($bulletPointsValue); ?></textarea>
                                            <div class="error"><?php echo form_error('bullet_points'); ?></div>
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
                            <input type="hidden" name="id" id="exiting_id" value="<?php echo $recordId; ?>">
                            <input type="hidden" name="usertype_id" value="<?php echo $recordId; ?>">
                            <button type="submit" class="btn btn-primary submitbtncls" id="save" title="<?php echo $this->lang->line('save_record'); ?>" value="submitForm" name="save">Save</button>
                            <button type="button" class="btn btn-secondary waves-effect m-l-5 cancel_form" title="Cancel">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
