<?php

if(!empty($editRecord))
{
	$url = $this->config->item('admin_base_url').'certificate_management/update_data';
	$flag = "Edit";
}
else
{
	$url = $this->config->item('admin_base_url').'certificate_management/insert_data';
	$flag = "Add";
}

$certificate_image = $this->config->item('asset_images').'logo_business.png';
if (!empty($editRecord[0]['image'])) {
	$certificate_image_path = $this->config->item('certificate_pic_big_path').$editRecord[0]['image'];
	if (is_file($certificate_image_path)) {
		$certificate_image = $this->config->item('certificate_pic_big_url').$editRecord[0]['image'];
	}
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
							<h4 class="page-title"><?=$flag?> Certificate </h4>
							<ol class="breadcrumb p-0 m-0">
								<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>">Dashboard</a></li>
								<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'certificate_management'; ?>">Certificate Management</a></li>
								<li class="breadcrumb-item active"><?=$flag?> Certificate </li>
							</ol>
						</div>
					</div>

					<div class="col-9">
						<div class="card-box">
							<div class="row">
								<div class="col-lg-12">
									<div class="form-group">
										<label for="select-multi-input">Certificate Title <span style="color:#F00">*</span></label>
										<input id="title" name="title" placeholder="Enter title" class="form-control title" type="text" required value="<?php echo!empty(set_value('title')) ? set_value('title') : (!empty($editRecord[0]['title']) ? $editRecord[0]['title'] : ''); ?>">
										<div class="error title_error hidden">Please enter certificate title</div>
										<label class="error"><?php echo form_error('title'); ?></label>
									</div>
								</div>
							</div>			
							<div class="row">
								<div class="col-md-12">
									<div class="form-group">
										<label for="issuer_name">Issuer / organization</label>
										<input id="issuer_name" name="issuer_name" class="form-control" maxlength="180" value="<?php echo esc(set_value('issuer_name') ?: ($editRecord[0]['issuer_name'] ?? '')); ?>" placeholder="Name shown below the certificate title">
                                        <label for="category" class="mt-2">Category</label>
                                        <?php $category = set_value('category') ?: ($editRecord[0]['category'] ?? 'membership'); ?>
                                        <select id="category" name="category" class="form-control">
                                            <?php foreach (\App\Libraries\MemberCertificate::CATEGORIES as $key => $label): ?>
                                                <option value="<?= esc($key) ?>" <?= $category === $key ? 'selected' : '' ?>><?= esc($label) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <label class="error"><?php echo form_error('category'); ?></label>
									</div>
									<div class="form-group">
										<label for="select-multi-input">Description </label>
										<textarea id="editor1" rows="10" cols="155" name="description" type="text"><?php echo!empty(set_value('description')) ? set_value('description') : (!empty($editRecord[0]['description']) ? $editRecord[0]['description'] : ''); ?></textarea>
										<div class="error description_error hidden">Please enter description</div>
										<label class="error"><?php echo form_error('description'); ?></label>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="col-md-3">
						<div class="card-box user-profile">
							<div class="row">
								<div class="col-lg-12 col-md-12">
									<h4 class="header-title m-b-20">Certificate Image</h4>
									<input type="file" class="dropify certificate_image" data-show-remove="true" accept=".jpg,.jpeg,.png" name="image" data-default-file="<?php echo $certificate_image; ?>" >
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
