<?php

if(!empty($editRecord))
{
	$url = $this->config->item('admin_base_url').'user_business_products_management/update_data';
	$flag = "Edit";
}
else
{
	$url = $this->config->item('admin_base_url').'user_business_products_management/insert_data';
	$flag = "Add";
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
							<h4 class="page-title"><?=$flag?> User Business Products</h4>
							<ol class="breadcrumb p-0 m-0">
									<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>">Dashboard</a></li>
									<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'user_business_products_management'; ?>">User Business Product Management</a></li>
									<li class="breadcrumb-item active"><?=$flag?> User Business Product</li>
							</ol>
					</div>
					</div>
												<div class="col-12">
						<div class="card-box">
                        
                            <div class="row">
                                    <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="heard">User Name <span style="color:#F00">*</span></label>
                                        <div class="multiselect_select">
                          					<div class="select_box">
                                        		<select id="to_user" name="user_id" class="form-control usercls dropdown-content" data-tagsinputcls="tagsinputcls" multiple required>
                                       
                                            		<option value="">Select User</option>
                                            	<?php 
				                                  	if(!empty($to_user)){
				                                  		foreach($to_user as $val){
				                              	?>
				                                	<option value="<?php echo $val['id']; ?>"  selected="selected"><?php echo ucwords($val['name']); ?></option>
				                              	<?php
				                                  		}
				                                	}
				                              	?>
                                       
											<!-- <?php
													if(!empty($user_list))
													{
														foreach($user_list as $row)
														{
															?>
															 <option value="<?php echo $row['id'] ?>" <?php if(!empty($editRecord) && $editRecord[0]['user_id'] == $row['id']) echo 'selected'; ?>><?= ucwords($row['name']);?></option>
															<?php
														}
													}
											?> -->
                                        		</select>
                                        		
                                        	</div>
                                        	<div class="error hidden usercls_error">Please select user name</div>
                                		</div>
                                 	</div>
                                </div>
								<div class="col-md-4">
                                    <div class="form-group">
                                        <label for="heard">Product Category  <span style="color:#F00">*</span></label>
                                        <select id="heard" name="category_id" class="form-control product_category user_listing" required="">
                                            <option value="">Select product category</option>
											<?php

													if(!empty($category_list))
													{
														foreach($category_list as $row)
														{
															?>
															 <option value="<?php echo $row['id'] ?>" <?php if(!empty($editRecord) && $editRecord[0]['category_id'] == $row['id']) echo 'selected'; ?>><?= ucwords($row['name']); ?></option>
															<?php
														}
													}
											?>
                                        </select>
                                        <div class="error hidden product_category_error">Please select product category</div>
                                    </div>
                                </div>
						<div class="col-md-4">
							<div class="form-group">
									<label for="heard">Business Name <span style="color:#F00">*</span></label>
									<select id="heard" name="business_id" class="form-control business_name user_listing" required="">
											<option value="">Select business</option>
											<?php
												if(!empty($business_list))
												{
													foreach($business_list as $row)
													{
														?>
														 <option value="<?php echo $row['id'] ?>" <?php if(!empty($editRecord) && $editRecord[0]['business_id'] == $row['id']) echo 'selected'; ?>><?= ucwords($row['name'])?></option>
														<?php
													}
												}
										?>
									</select>
									<div class="error hidden business_name_error">Please select business name</div>
							</div>
						</div>
                                </div>
										<div class="row">
									<div class="col-lg-12">
											<div class="form-group">
												<label for="select-multi-input">Product Name <span style="color:#F00">*</span></label>
												<input id="name" name="name" placeholder="Product name" class="form-control product_name" type="text" required value="<?php echo!empty(set_value('name')) ? set_value('name') : (!empty($editRecord[0]['name']) ? $editRecord[0]['name'] : ''); ?>">
												<div class="error hidden business_name_error">Please enter product name</div>
												<label class="error"><?php echo form_error('name'); ?></label>
													</div>
											</div>
									</div>
									<div class="row">
										<div class="col-md-12">
                                        <div class="form-group">
                                            <label for="select-multi-input">Description</label>
                                            <textarea id="description" name="description" placeholder="Description" class="form-control" type="text" ><?php echo!empty(set_value('description')) ? set_value('description') : (!empty($editRecord[0]['description']) ? $editRecord[0]['description'] : ''); ?></textarea>
                                            <?php echo form_error('description'); ?>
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
											<button type="button" class="btn btn-secondary waves-effect m-l-5 cancel_form" title="Cancel">Cancel</button>
									</div>
								</div>
						</div>
                        
                </div>
            </div>
        </div>
    
</form>
<!-- #content -->
