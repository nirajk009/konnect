<?php

if(!empty($editRecord))
{
	$url = $this->config->item('admin_base_url').'cms_management/update_data';
	$flag = "Edit";
}
else
{
	$url = $this->config->item('admin_base_url').'cms_management/insert_data';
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
							<h4 class="page-title"><?=$flag?> CMS</h4>
							<ol class="breadcrumb p-0 m-0">
									<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>">Dashboard</a></li>
									<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'cms_management'; ?>">CMS Management</a></li>
									<li class="breadcrumb-item active"><?=$flag?> CMS</li>
							</ol>
					</div>
				</div>
					<div class="col-9">
					<div class="card-box">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                        <label for="select-multi-input">CMS Title <span style="color:#F00">*</span></label>
                                        <input id="title" name="title" placeholder="Enter role title" class="form-control title" type="text" required value="<?php echo!empty(set_value('title')) ? set_value('title') : (!empty($editRecord[0]['title']) ? $editRecord[0]['title'] : ''); ?>" onkeyup="return set_slug(this.value)">
										<div class="error title_error hidden">Please enter CMS title</div>
										<label class="error"><?php echo form_error('title'); ?></label>
                                </div>
							</div>			
						</div>
						<div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                        <label for="select-multi-input">CMS Slug <span style="color:#F00">*</span></label>
                                        <input id="cms_slug" name="cms_slug" placeholder="Enter slug" class="form-control title" disabled type="text" required value="<?php echo!empty(set_value('slug')) ? set_value('slug') : (!empty($editRecord[0]['slug']) ? $editRecord[0]['slug'] : ''); ?>">
										<input id="slug" name="slug" placeholder="Enter slug" class="form-control title"  type="hidden" required value="<?php echo!empty(set_value('slug')) ? set_value('slug') : (!empty($editRecord[0]['slug']) ? $editRecord[0]['slug'] : ''); ?>">
										
                                </div>
							</div>			
						</div>
						<div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                        <label for="heard">CMS Type</label>
										<select id="cms_type" name="cms_type" class="form-control business_type user_listing" onchange="myFunction(this)"  >
											<option value="1" <?php if(!empty($editRecord) && $editRecord[0]['cms_type'] == 1) echo 'selected'; ?>><?php echo $this->lang->line('cms_web');?></option>
											<option value="2" <?php if(!empty($editRecord) && $editRecord[0]['cms_type'] == 2) echo 'selected';  ?>><?php echo $this->lang->line('cms_mobile');?></option>
											<option value="3" <?php if(!empty($editRecord) && $editRecord[0]['cms_type'] == 3) echo 'selected'; ?>><?php echo $this->lang->line('cms_general');?></option>
										</select>
                                </div>
							</div>			
						</div>
						<div class="row">
							<div class="col-md-12">
                              <div class="form-group">
                                  <label for="select-multi-input">Description</label>
								  <textarea name="description" id="editor1" rows="10" cols="80"><?php echo!empty(set_value('description')) ? set_value('description') : (!empty($editRecord[0]['description']) ? $editRecord[0]['description'] : ''); ?></textarea>
								  <div class="error description_error hidden">Please enter role description.</div>
								  <label class="error"><?php echo form_error('description'); ?></label>
                              </div>
                          </div>
						</div>
						
						 <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                        <label for="<?php echo $this->lang->line('meta_title')?>"><?php echo $this->lang->line('meta_title')?></label>
                                        <input id="meta_title" name="meta_title" placeholder="Enter meta title" class="form-control title" type="text"  value="<?php echo!empty(set_value('meta_title')) ? set_value('meta_title') : (!empty($editRecord[0]['meta_title']) ? $editRecord[0]['meta_title'] : ''); ?>" >  </div>
							</div>			
						</div>
						
						<div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="<?php echo $this->lang->line('meta_description')?>"><?php echo $this->lang->line('meta_description')?></label>
                                        <textarea id="meta_description" class="form-control" tabindex="12" name="meta_description" placeholder="<?php echo $this->lang->line('meta_description')?>"><?php if(!empty($editRecord)) echo $editRecord[0]['meta_description']; ?></textarea>
                                    </div>
                                </div>
                            </div>
							
							<div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="<?php echo $this->lang->line('meta_keywords')?>"><?php echo $this->lang->line('meta_keywords')?></label>
                                        <textarea id="meta_keywords" class="form-control" tabindex="12" name="meta_keywords" placeholder="<?php echo $this->lang->line('meta_keywords')?>"><?php if(!empty($editRecord)) echo $editRecord[0]['meta_keywords']; ?></textarea>
                                    </div>
                                </div>
                            </div>
						
                       <div class="row">
						<div class="col-lg-6">
                                <div class="form-group">
                                        <label for="select-multi-input">Published </br>                                 
										<label class="radio-inline">
										<input id="published" type="radio" name="published" class="from-control"  value="1" <?php if(!empty($editRecord) && $editRecord[0]['published'] == 1) echo "checked"; ?> <?php if(!isset($editRecord)) echo 'checked'; ?>> Draft </br>
										</label>	
										<label class="radio-inline">
										<input id="published" type="radio" name="published" value="2" <?php if(!empty($editRecord) && $editRecord[0]['published'] == 2) echo "checked"; ?>> Publish	
										</label>
                                 <div class="error published_error hidden">Please Select.</div>
										<label class="error"><?php echo form_error('published'); ?></label>
								 </div>
						</div>
							</div>
						</div>
					</div>	
					<div class="col-md-3">
                    <div class="card-box user-profile imageurl" data-image_url="<?php if(!empty($editRecord) && !empty($editRecord[0]['image'])) echo $this->config->item('cms_pic_big_url').$editRecord[0]['image']; else echo $this->config->item('asset_images').'small/img-1.jpg'; ?>">
                        <div class="row">
                            <div class="col-lg-12 col-md-12">
                                <h4 class="header-title m-b-20">CMS Image</h4>                
								<input type="file" class="dropify module_image" accept=".jpg,.jpeg,.png" name="image"  data-default-file="<?php if(!empty($editRecord) && !empty($editRecord[0]['image'])) echo $this->config->item('cms_pic_big_url').$editRecord[0]['image']; else echo $this->config->item('asset_images').'small/img-1.jpg'; ?>" ><div class="dropify-preview" style="display: none;"><span class="dropify-render"></span><div class="dropify-infos"><div class="dropify-infos-inner"><p class="dropify-filename"><span class="file-icon"></span> <span class="dropify-filename-inner"></span></p></div></div></div></div>
							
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
