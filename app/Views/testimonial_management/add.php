<?php

if(!empty($editRecord))
{
	$url = $this->config->item('admin_base_url').'testimonial_management/update_data';
	$flag = "Edit";
}
else
{
	$url = $this->config->item('admin_base_url').'testimonial_management/insert_data';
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
							<h4 class="page-title"><?=$flag?> <?php echo $this->lang->line('testimonial'); ?> </h4>
							<ol class="breadcrumb p-0 m-0">
									<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>">Dashboard</a></li>
									<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'testimonial_management'; ?>"><?php echo $this->lang->line('testimonial_long'); ?></a></li>
									<li class="breadcrumb-item active"><?=$flag?>  <?php echo $this->lang->line('testimonial'); ?>  </li>
							</ol>
					</div>
				</div>
					<div class="col-9">
					<div class="card-box">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                        <label for="select-multi-input"> <?php echo $this->lang->line('common_label_title'); ?> <span style="color:#F00">*</span></label>
                                        <input id="title" name="title" placeholder="Enter title" class="form-control title" type="text" required value="<?php echo!empty(set_value('title')) ? set_value('title') : (!empty($editRecord[0]['title']) ? $editRecord[0]['title'] : ''); ?>">
										<div class="error title_error hidden">Please enter title</div>
										<label class="error"><?php echo form_error('title'); ?></label>
                                    </div>
								</div>
							</div>			
						<div class="row">
							<div class="col-md-12">
                              <div class="form-group">
                                  <label for="select-multi-input"><?php echo $this->lang->line('description'); ?> </label>
                                  <textarea id="editor1" rows="10" cols="155" name="description" type="text"><?php echo!empty(set_value('description')) ? set_value('description') : (!empty($editRecord[0]['description']) ? $editRecord[0]['description'] : ''); ?></textarea>
								  <div class="error description_error hidden">Please enter description</div>
								<label class="error"><?php echo form_error('description'); ?></label>
                              </div>
                          </div>
						</div>
						
						<div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                        <label for="select-multi-input"> <?php echo $this->lang->line('author'); ?> <span style="color:#F00">*</span></label>
                                        <input id="author" name="author" placeholder="Enter author" class="form-control author" type="text" required value="<?php echo !empty(set_value('author')) ? set_value('author') : (!empty($editRecord[0]['author']) ? $editRecord[0]['author'] : ''); ?>">
										<div class="error title_error hidden">Please enter author</div>
										<label class="error"><?php echo form_error('author'); ?></label>
                                    </div>
								</div>
							</div>	
							
                       </div>
					  </div> 
					<div class="col-md-3">
                    <div class="card-box user-profile">
                        <div class="row">
                            <div class="col-lg-12 col-md-12">
                                <h4 class="header-title m-b-20"><?php echo $this->lang->line('image'); ?></h4>     <input type="file" class="dropify" accept=".jpg,.jpeg,.png" name="image"  data-default-file="<?php if(!empty($editRecord) && !empty($editRecord[0]['image'])) echo $this->config->item('testimonial_pic_big_url').$editRecord[0]['image']; else echo $this->config->item('asset_images').'small/img-1.jpg'; ?>" ><div class="dropify-preview" style="display: none;"><span class="dropify-render"></span><div class="dropify-infos"><div class="dropify-infos-inner"><p class="dropify-filename"><span class="file-icon"></span> <span class="dropify-filename-inner">Screenshot from 2019-07-04 07-58-49.png</span></p><p class="dropify-infos-message">Drag and drop or click to replace</p></div></div></div></div>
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
