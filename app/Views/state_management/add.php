<?php

if(!empty($editRecord))
{
	$url = $this->config->item('admin_base_url').'state_management/update_data';
	$flag = "Edit";
}
else
{
	$url = $this->config->item('admin_base_url').'state_management/insert_data';
	$flag = "Add";
}
?>

<form data-parsley-validate novalidate autocomplete="off" action="<?php echo $url ?>" enctype="multipart/form-data" method="post" id="dataform">
    <div class="content-page">
        <!-- Start content -->
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
						<div class="page-title-box">
								<h4 class="page-title"><?=$flag?> State</h4>
								<ol class="breadcrumb p-0 m-0">
										<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>">Dashboard</a></li>
										<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'state_management'; ?>">State Management</a></li>
										<li class="breadcrumb-item active"><?=$flag?> State</li>
								</ol>
						</div>
						</div>
						<div class="col-lg-12">
						<div class="card-box">
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="country_id">Country Name<span class="text-danger">*</span></label>
										<select id="country_id" name="country_id" class="form-control country_name user_listing" data-required="required">
                                    <option title="Select Fields" value="">Select <?= $this->lang->line('common_label_country') ?></option>
                                    <?php
                                        if(!empty($countryList))
                                        {
                                            foreach ($countryList as $row)
                                            {
                                                ?>
                                                    <option value="<?=$row['id']?>" <?php echo ((set_value('country_id') == $row['id']) ? "selected='selected'" : ((!empty($editRecord) && $editRecord[0]['country_id'] == $row['id']) ? "selected='selected'" : '')); ?>><?= ucwords($row['country_name']) ?></option>
                                                <?php
                                            }
                                        }
                                        else
                                        {
                                            $e_country = 1;
                                        }
                                    ?>

                                </select>
									<div class="error hidden country_name_error">Plese enter country name</div>
									<label class="error"><?php echo form_error('country_id'); ?></label>
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="state_name">State Name<span class="text-danger">*</span></label>
                                        <input type="text" tabindex="2" name="state_name" value="<?php if(!empty($editRecord) && !empty($editRecord[0]['state_name'])) echo $editRecord[0]['state_name']; ?>" parsley-trigger="change"  placeholder="Enter State Name" class="form-control state_name" id="state_name">
                                        <div class="error hidden state_name_error">Plese enter state name</div>
	 									<label class="error"><?php echo form_error('state_name'); ?></label>
                                    </div>
                                    </div>
								<div class="col-lg-4">
	                                    <div class="form-group">
	                                        <label for="state_code">State Code</label>
	                                        <input type="text" tabindex="2" name="state_code" value="<?php if(!empty($editRecord) && !empty($editRecord[0]['state_code'])) echo $editRecord[0]['state_code']; ?>" placeholder="Enter State Code" class="form-control" id="state_code">
	                                        
	                                    </div>
	                                  </div>
                             </div>
						</div>
					</div>
				</div>
				 <div class="row nav-row">
					<div class="col-lg-12 col-md-12">
						<div class="form-group m-b-0">
						<input type="hidden" name="id" id="exiting_id" value="<?= !empty($editRecord[0]['id']) ? $editRecord[0]['id'] : ''; ?>" />
							<button class="btn btn-primary waves-effect waves-light submitbtncls" type="submit" name="save" value="submitForm">Save</button>
							<button type="button" class="btn btn-secondary waves-effect m-l-5 cancel_form">Cancel</button>
						</div>
					</div>
				</div>
         </div>
   </div>
   </div>
</form>
