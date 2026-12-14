<?php

if(!empty($editRecord))
{
	$url = $this->config->item('admin_base_url').'user_certificate_management/update_data';
	$flag = "Edit";
}
else
{
	$url = $this->config->item('admin_base_url').'user_certificate_management/insert_data';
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
											<h4 class="page-title"><?=$flag?> <?php echo $this->lang->line('user_certificate')?> </h4>
											<ol class="breadcrumb p-0 m-0">
													<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>"><?php echo $this->lang->line('dashboard')?></a></li>
													<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'user_certificate_management'; ?>"><?php echo $this->lang->line('user_certificate_management')?></a></li>
													<li class="breadcrumb-item active"><?=$flag?> <?php echo $this->lang->line('user_certificate')?></li>
											</ol>
									</div>
								</div>
						<div class="col-12">
						<div class="card-box">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="heard"><?php echo $this->lang->line('user_name')?> <span style="color:#F00">*</span></label>
                        <div class="multiselect_select">
                          <div class="select_box">
                            <select id="to_user" name="user_id" class="form-control username  dropdown-content" data-tagsinputcls="tagsinputcls" multiple required>
                              <option value=""><?php echo $this->lang->line('select_user_name')?></option>

                              <?php 
                                if(!empty($to_user)){
                                  foreach($to_user as $val){
                              ?>
                                <option value="<?php echo $val['id']; ?>"  selected="selected"><?php echo ucwords($val['name']); ?></option>
                              <?php
                                  }
                                }
                              ?>
        											
										        </select>
                            
                          </div>
                          <div class="error hidden username_error"><?php echo $this->lang->line('please_select_user_name')?></div>
                        </div>
                    </div>
                </div>
              <div class="col-lg-4">
                  <div class="form-group">
                      <label for="heard"><?php echo $this->lang->line('certificate_name')?> <span style="color:#F00">*</span></label>
                      <select id="heard" name="certificate_id" class="form-control certificate_title user_listing certificate_chech" >
                        <option value=""><?php echo $this->lang->line('select_certificate_name')?> </option>
											<?php
													if(!empty($certificatelist))
													{
														foreach($certificatelist as $row)
														{
															?>
															 <option value="<?php echo $row['id'] ?>" <?php if(!empty($editRecord) && $editRecord[0]['certificate_id'] == $row['id']) echo 'selected'; ?>><?=ucfirst($row['title']) ?></option>
															<?php
														}
													}
											?>
										</select>
                    <div class="error hidden certificate_title_error"><?php echo $this->lang->line('please_select_certificate_name')?></div>
                </div>
            </div>
                <?php
                $month = array(
                  1=>"January",
                  2=>"February",
                  3=>"March",
                  4=>"April",
                  5=>"May",
                  6=>"June",
                  7=>"July",
                  8=>"August",
                  9=>"Septmber",
                  10=>"Octomber",
                  11=>"November",
                  12=>"December"
                );
                ?>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="month"><?php echo $this->lang->line('month_year')?> <span class="text-danger">*</span></label>
                            <input type="text" name="month" value="<?php if(!empty($editRecord)) echo $month[$editRecord[0]['month']].' '.$editRecord[0]['year']; ?>" required placeholder="<?php echo $this->lang->line('select_month_year')?>" class="form-control month monthpicker">
                            <div class="error hidden month_error"><?php echo $this->lang->line('please_select_month_year')?></div>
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
        							<button type="submit" class="btn btn-primary check_certificate submitbtncls" id="save" title="<?php echo $this->lang->line('save_record'); ?>" value="submitForm" name="save"><?php echo $this->lang->line('save')?></button>
        							<button type="button" class="btn btn-secondary waves-effect m-l-5 cancel_form" title="Cancel"><?php echo $this->lang->line('cancel')?></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
