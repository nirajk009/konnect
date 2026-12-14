<?php

if(!empty($editRecord))
{
	$url = $this->config->item('admin_base_url').'user_business_management/update_data';
	$flag = "Edit";
}
else
{
	$url = $this->config->item('admin_base_url').'user_business_management/insert_data';
	$flag = "Add";
}

//pr($multiple_business_photo); exit;
?>

<style>
#user_business_action_toast {
  position: fixed;
  top: 82px;
  right: 24px;
  z-index: 99999;
  min-width: 280px;
  max-width: 380px;
  padding: 12px 18px;
  border-radius: 8px;
  color: #fff;
  font-size: 14px;
  font-weight: 500;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
  display: flex;
  align-items: center;
  gap: 10px;
  opacity: 0;
  transform: translateY(-16px);
  pointer-events: none;
  transition: opacity 0.25s ease, transform 0.25s ease;
}
#user_business_action_toast.show {
  opacity: 1;
  transform: translateY(0);
  pointer-events: auto;
}
#user_business_action_toast.toast-success {
  background: linear-gradient(135deg, #10b981, #059669);
}
#user_business_action_toast.toast-error {
  background: linear-gradient(135deg, #ef4444, #dc2626);
}
#user_business_action_toast.toast-info {
  background: linear-gradient(135deg, #3b82f6, #2563eb);
}
</style>

<div id="user_business_action_toast" role="alert" aria-live="assertive" aria-atomic="true"></div>

<form autocomplete="off" action="<?php echo $url ?>" enctype="multipart/form-data" method="post" class="user_business_management_form" id="dataform">
    <div class="content-page">
        <!-- Start content -->
        <div class="content">
            <div class="container-fluid">
                <div class="row">
					<div class="col-lg-12">
						<div class="page-title-box">
							<h4 class="page-title"><?=$flag?> <?php echo $this->lang->line('user_business')?></h4>
							<ol class="breadcrumb p-0 m-0">
									<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>"><?php echo $this->lang->line('dashboard')?></a></li>
									<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'user_business_management'; ?>"><?php echo $this->lang->line('user_business_management')?></a></li>
									<li class="breadcrumb-item active"><?=$flag?> <?php echo $this->lang->line('user_business')?></li>
							</ol>
						</div>
					</div>

					<div class="col-lg-9">
						<div class="card-box">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="select-multi-input"><?php echo $this->lang->line('company_name')?> <span style="color:#F00">*</span></label>
                                        <input id="name" name="name" placeholder="<?php echo $this->lang->line('enter_company_name')?>" class="form-control business_name" type="text" required value="<?php echo!empty(set_value('name')) ? set_value('name') : (!empty($editRecord[0]['name']) ? $editRecord[0]['name'] : ''); ?>">
										<div class="error business_name_error hidden"><?php echo $this->lang->line('please_enter_company_name')?></div>
										<label class="error"><?php echo form_error('name'); ?></label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('user_name')?> <span style="color:#F00">*</span></label>
                                        <div class="multiselect_select">
                          					<div class="select_box">
                                        		<select id="to_user" name="user_id" class="form-control user dropdown-content" data-tagsinputcls="tagsinputcls" multiple required>
                                       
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
                                        												
                                        		</select>
                                        		
                                        	</div>
                                            <div class="error hidden user_error"><?php echo $this->lang->line('please_select_user_name')?></div>
                                 		</div>
                                     </div>
                                 </div>
                             </div>
							<div class="row">
								<div class="col-md-6">
                                     <div class="form-group">
                                         <label for="category_id"><?php echo $this->lang->line('category_name')?> <span style="color:#F00">*</span></label>
                                         <select id="category_id" name="category_id" class="form-control category_type user_listing">
                                             <option value=""><?php echo $this->lang->line('select_category_name')?></option>
									<?php
										if(!empty($catelist))
										{
											foreach($catelist as $row)
											{
												?>
												 <option value="<?php echo $row['id'] ?>" <?php if(!empty($editRecord) && $editRecord[0]['category_id'] == $row['id']) echo 'selected'; ?>><?= ucwords($row['name'])?></option>
												<?php
											}
										}
									?>
                                         </select>
                                         <div class="error hidden category_type_error"><?php echo $this->lang->line('please_select_category_name')?></div>
                                     </div>
                                 </div>
								<div class="col-md-6">
                                     <div class="form-group">
                                         <label for="business_type"><?php echo $this->lang->line('business_type')?></label>
                                         <select id="business_type" name="business_type" class="form-control business_type user_listing" >
                                             <option value=""><?php echo $this->lang->line('select_business_type')?></option>
											<option value="1" <?php if(!empty($editRecord) && $editRecord[0]['business_type'] == 1) echo 'selected'; ?>><?php echo $this->lang->line('premium')?></option>
											<option value="2" <?php if(!empty($editRecord) && $editRecord[0]['business_type'] == 2) echo 'selected'; ?>><?php echo $this->lang->line('normal')?></option>
                                         </select>
                                         <div class="error hidden state_error"><?php echo $this->lang->line('please_select_business_type')?></div>
                                     </div>
                                 </div>
							</div>
							<div class="row">
								<div class="col-md-12">
                                   	<div class="form-group">
                                       <label for="select-multi-input"><?php echo $this->lang->line('description')?></label>
                                       <textarea id="description" name="description" placeholder="<?php echo $this->lang->line('enter_description')?>" class="form-control" type="text"><?php echo!empty(set_value('description')) ? set_value('description') : (!empty($editRecord[0]['description']) ? $editRecord[0]['description'] : ''); ?></textarea>
                                   	</div>
                               	</div>

							</div>                           

                             <div class="row">
                                  <div class="col-md-12">
                                     <div class="form-group">
                                       <label for="select-multi-input"><?php echo $this->lang->line('common_label_website')?></label>
                                      <input id="website" name="website" placeholder="<?php echo $this->lang->line('common_label_website')?>" class="form-control website" type="text"  value="<?php echo!empty(set_value('website')) ? set_value('website') : (!empty($editRecord[0]['website']) ? $editRecord[0]['website'] : ''); ?>">
                                     </div>
                                 </div>
                             </div>

                             <div class="row">
                                 <div class="col-md-12">
                                     <div class="form-group">
                                         <label for="address"><?php echo $this->lang->line('address')?> <span style="color:#F00">*</span></label>
                                         <textarea id="address" class="form-control address" tabindex="12" name="address" placeholder="<?php echo $this->lang->line('enter_address')?>"><?php if(!empty($editRecord)) echo $editRecord[0]['address']; ?></textarea>
                                         <div class="error hidden address_error"><?php echo $this->lang->line('please_enter_address')?></div>
                                     </div>
                                 </div>
                             </div>

                              <div class="row">

                                 <div class="col-lg-4">
                                     <div class="form-group">
                                         <label for="state"><?php echo $this->lang->line('state_name')?> <span class="text-danger">*</span></label>
                                         <select id="state" name="state" class="form-control state user_listing" tabindex="13">
                                             <option value=""><?php echo $this->lang->line('select_state_name')?></option>
                                             <?php if(!empty($state)){
                                               foreach($state as $val){
                                                 ?>
                                                 <option value="<?php echo $val['id']; ?>" <?php if(!empty($editRecord) && $editRecord[0]['state_id'] == $val['id']) echo 'selected'; ?>><?php echo ucwords($val['state_name']); ?></option>
                                                 <?php
                                               }
                                             } ?>
                                         </select>
                                         <div class="error hidden state_error"><?php echo $this->lang->line('please_select_state_name')?></div>
                                     </div>
                                 </div>

                                 <div class="col-lg-4">
                                     <div class="form-group">
                                         <label for="city"><?php echo $this->lang->line('city_name')?> <span class="text-danger">*</span></label>
                                         <select id="city" name="city" class="form-control city citycls user_listing" tabindex="14">
                                             <option value=""><?php echo $this->lang->line('select_city_name')?></option>
                                             <?php if(!empty($city)){
                                               foreach($city as $val){
                                                 ?>
                                                 <option value="<?php echo $val['id']; ?>" <?php if(!empty($editRecord) && $editRecord[0]['city_id'] == $val['id']) echo 'selected'; ?>><?php echo ucwords($val['city_name']); ?></option>
                                                 <?php
                                               }
                                             } ?>
                                         </select>
                                         <div class="error hidden city_error"><?php echo $this->lang->line('please_select_city_name')?></div>
                                     </div>
                                 </div>                                

                                 <div class="col-lg-4">
                                     <div class="form-group">
                                         <label for="postcode"><?php echo $this->lang->line('postcode')?> </label>
                                         <input id="postcode" name="postcode" tabindex="15" value="<?php if(!empty($editRecord)) echo $editRecord[0]['postcode']; ?>" type="text" maxlength="6" placeholder="<?php echo $this->lang->line('enter_postcode')?>" class="form-control postcode">

                                     </div>
                                 </div>
                             </div>
                             <div class="row">
                          <div class="col-md-6">
                             <div class="form-group">
                               <label for="select-multi-input"><?php echo $this->lang->line('facebook_link')?></label>
                              <input id="facebook_link" name="facebook_link" placeholder="<?php echo $this->lang->line('enter_facebook_link')?>" class="form-control facebook_link" type="text"  value="<?php echo!empty(set_value('facebook_link')) ? set_value('facebook_link') : (!empty($editRecord[0]['facebook_link']) ? $editRecord[0]['facebook_link'] : ''); ?>">
                             </div>
                         </div>
                         <div class="col-md-6">
                             <div class="form-group">
                               <label for="select-multi-input"><?php echo $this->lang->line('instagram_link')?></label>
                              <input id="instagram_link" name="instagram_link" placeholder="<?php echo $this->lang->line('enter_instagram_link')?>" class="form-control instagram_link" type="text"  value="<?php echo!empty(set_value('instagram_link')) ? set_value('instagram_link') : (!empty($editRecord[0]['instagram_link']) ? $editRecord[0]['instagram_link'] : ''); ?>">
                             </div>
                         </div>
                         <div class="col-md-6">
                             <div class="form-group">
                               <label for="select-multi-input"><?php echo $this->lang->line('whatsapp_link')?></label>
                              <input id="whatsapp_link" name="whatsapp_link" placeholder="<?php echo $this->lang->line('enter_whatsapp_link')?>" class="form-control whatsapp_link" type="text"  value="<?php echo!empty(set_value('whatsapp_link')) ? set_value('whatsapp_link') : (!empty($editRecord[0]['whatsapp_link']) ? $editRecord[0]['whatsapp_link'] : ''); ?>">
                             </div>
                         </div>
                         <div class="col-md-6">
                             <div class="form-group">
                               <label for="select-multi-input"><?php echo $this->lang->line('youtube_link')?></label>
                              <input id="youtube_link" name="youtube_link" placeholder="<?php echo $this->lang->line('enter_youtube_link')?>" class="form-control youtube_link" type="text"  value="<?php echo!empty(set_value('youtube_link')) ? set_value('youtube_link') : (!empty($editRecord[0]['youtube_link']) ? $editRecord[0]['youtube_link'] : ''); ?>">
                             </div>
                         </div>
                     </div>
                         </div>
 					</div>

 					<div class="col-lg-3">
                         <div class="card-box user-profile">
                             <div class="row">
                                 <div class="col-lg-12 col-md-12">
                                     <h4 class="header-title m-b-20"><?php echo $this->lang->line('business_main_photo')?></h4>
                                     <input type="file" class="dropify" accept=".jpg,.jpeg,.png" name="business_photo[]" data-default-file="<?php if(!empty($editRecord) && !empty($editRecord[0]['main_photo'])) echo $this->config->item('business_pic_big_url').$editRecord[0]['main_photo']; else echo $this->config->item('asset_images').'logo_business.png'; ?>">
                                 </div>
                             </div>
                         </div>
                     </div>


                     <div class="col-lg-12">
                     	<div class="row">
                     		<div class="col-lg-3">
                     			<h4>Other Business Photos</h4>
                     		</div>
                     	</div>
                     	<div class="row">
                     		<div class="col-lg-3 business_photo_1">
                     			<div class="card-box user-profile">
 		                            <div class="row">
 		                                <div class="col-lg-12 col-md-12">
 		                                    <h4 class="header-title m-b-20"><?php echo $this->lang->line('business_photo')?></h4>
 		                                    <input type="file" class="dropify" accept=".jpg,.jpeg,.png" name="business_photo[]" data-default-file="<?php if(!empty($multiple_business_photo) && !empty($multiple_business_photo[0]['photo_name'])) echo $this->config->item('business_pic_big_url').$multiple_business_photo[0]['photo_name']; else echo $this->config->item('asset_images').'logo_business.png'; ?>">
 		                                </div>
 		                            </div>
 		                        </div>
                     		</div>

                     		<div class="col-lg-3 business_photo_2 
                     				<?php if(!empty($to_user) && $to_user[0]['role_type'] == 3 || 4) { 
                     							echo ''; 
                     						} else if($to_user[0]['role_type'] == 7) {
                     							if($to_user[0]['user_badge'] == 2 || 3){
                     								echo '';
                     							}
                     						} else{
                     							echo 'hidden';
                     						}
                     				?>">
                     			<div class="card-box user-profile">
 		                            <div class="row">
 		                                <div class="col-lg-12 col-md-12">
 		                                    <h4 class="header-title m-b-20"><?php echo $this->lang->line('business_photo')?></h4>
 		                                    <input type="file" class="dropify" accept=".jpg,.jpeg,.png" name="business_photo[]" data-default-file="<?php if(!empty($multiple_business_photo) && !empty($multiple_business_photo[1]['photo_name'])) echo $this->config->item('business_pic_big_url').$multiple_business_photo[1]['photo_name']; else echo $this->config->item('asset_images').'logo_business.png'; ?>">
 		                                </div>
 		                            </div>
 		                        </div>
                     		</div>
                     		<div class="col-lg-3 business_photo_3 
 									<?php if(!empty($to_user) && $to_user[0]['role_type'] == 3 || 4) { 
                     							echo ''; 
                     						} else if($to_user[0]['role_type'] == 7) {
                     							if($to_user[0]['user_badge'] == 3){
                     								echo '';
                     							}
                     						} else{
                     							echo 'hidden';
                     						}
                     				?>">
                     			<div class="card-box user-profile">
 		                            <div class="row">
 		                                <div class="col-lg-12 col-md-12">
 		                                    <h4 class="header-title m-b-20"><?php echo $this->lang->line('business_photo')?></h4>
 		                                    <input type="file" class="dropify" accept=".jpg,.jpeg,.png" name="business_photo[]" data-default-file="<?php if(!empty($multiple_business_photo) && !empty($multiple_business_photo[2]['photo_name'])) echo $this->config->item('business_pic_big_url').$multiple_business_photo[2]['photo_name']; else echo $this->config->item('asset_images').'logo_business.png'; ?>">
 		                                </div>
 		                            </div>
 		                        </div>
                     		</div>
                     		<div class="col-lg-3 business_photo_4 
                     				<?php if(!empty($to_user) && $to_user[0]['role_type'] == 3 || 4) { 
                     							echo ''; 
                     						} else if($to_user[0]['role_type'] == 7) {
                     							if($to_user[0]['user_badge'] == 3){
                     								echo '';
                     							}
                     						} else{
                     							echo 'hidden';
                     						}
                     				?>">
                     			<div class="card-box user-profile">
 		                            <div class="row">
 		                                <div class="col-lg-12 col-md-12">
 		                                    <h4 class="header-title m-b-20"><?php echo $this->lang->line('business_photo')?></h4>
 		                                    <input type="file" class="dropify" accept=".jpg,.jpeg,.png" name="business_photo[]" data-default-file="<?php if(!empty($multiple_business_photo) && !empty($multiple_business_photo[3]['photo_name'])) echo $this->config->item('business_pic_big_url').$multiple_business_photo[3]['photo_name']; else echo $this->config->item('asset_images').'logo_business.png'; ?>">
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
 									<button type="submit" class="btn btn-primary submitbtncls" id="save" title="<?php echo $this->lang->line('save_record'); ?>" value="submitForm" name="save"><?php echo $this->lang->line('save')?></button>
 									<button type="button" class="btn btn-secondary waves-effect m-l-5 cancel_form" title="Cancel"><?php echo $this->lang->line('cancel')?></button>
 								</div>
 						</div>
 				 	</div>

                 </div>
             </div>
         </div>
     </div>
 </form>
 <!-- #content -->
