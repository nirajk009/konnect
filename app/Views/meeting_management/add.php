<?php

if(!empty($editRecord))
{
	$url = $this->config->item('admin_base_url').'meeting_management/update_data';
	$flag = "Edit";
}
else
{
	$url = $this->config->item('admin_base_url').'meeting_management/insert_data';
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
							<h4 class="page-title"><?=$flag?> Meeting</h4>
								<ol class="breadcrumb p-0 m-0">
									<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>">Dashboard</a></li>
									<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'meeting_management'; ?>">Meeting Management</a></li>
									<li class="breadcrumb-item active"><?=$flag?> Meeting</li>
									</ol>
						</div>
						</div>
                        <div class="col-12">
						<div class="card-box">
						
						   <div class="row">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                            <label for="select-multi-input">Please Select Meeting Type<span style="color:#F00">*</span></label>
                                            <select id="meeting_type" name="meeting_type" class="form-control meeting_type user_listing" required="">
											<option value="">Select Meeting Type</option>
                                          <?php
												if(!empty($meeting_type))
													{
														foreach($meeting_type as $row)
														{
															
														?>					
														 <option value="<?php echo $row['id'] ?>" <?php if(!empty($editRecord) && $editRecord[0]['meeting_type'] == $row['id']) echo 'selected'; ?>><?= ucwords($row['name']);?></option>
														<?php
														}
													}
												?>
											</select>
											<div class="error hidden meeting_type_error">Please select meeting type</div>
											<label class="error"><?php echo form_error('meeting_type'); ?></label>
											</div>
                                    </div>
									
                            <div class="col-lg-4">
                                    <div class="form-group select_chapter" style="display: <?=(!empty($editRecord[0]['meeting_type']))?'block':'none'?>;">
                                        <label for="heard">Select Chapter <span class="text-danger">*</span></label>
                                        <?php if(!empty($editRecord)){
                                        	$selected_chapter = explode(',', $editRecord[0]['selected_chapter']);
                                        }  ?>
                                        <select id="chapter" tabindex="5" name="chapter[]" class="form-control chapter user_listing" <?=(!empty($editRecord[0]['meeting_type']) && ($editRecord[0]['meeting_type'] == 2 || $editRecord[0]['meeting_type'] == 4))?'multiple':''?> required>
                                            <option value="">Select Chapter</option>
                                            <?php if(!empty($chapter_list)){
                                              foreach($chapter_list as $val){
                                                ?>
                                                <option value="<?php echo $val['id']; ?>" <?php if(!empty($editRecord) && in_array($val['id'],$selected_chapter)) echo 'selected'; ?> ><?php echo ucwords($val['name']); ?></option>
                                                <?php
                                              }
                                            } ?>
										                    </select>
                                        <div class="error hidden chapter_error">Please select chapter</div>
                                    </div>
                                </div>
							
								 <div class="col-lg-4">
                                    <div class="form-group select_forum" style="display: <?=(!empty($editRecord[0]['meeting_type']) && ($editRecord[0]['meeting_type'] == 3 || $editRecord[0]['meeting_type'] == 4))?'block':'none'?>">
                                        <label for="heard">Select Circle <span class="text-danger">*</span></label>
                                          <?php if(!empty($editRecord)){
                                        	$selected_forum = explode(',', $editRecord[0]['selected_forum']);
                                        }  ?>
                                        <select id="forum" name="forum[]" tabindex="6" class="form-control forum forum_name user_listing" <?=(!empty($editRecord[0]['meeting_type']) && ($editRecord[0]['meeting_type'] == 2 || $editRecord[0]['meeting_type'] == 4))?'multiple':''?>>
                                            <option value="">Select Circle</option>
                                            <?php if(!empty($forum_list)){
                                              foreach($forum_list as $val){
                                                ?>
                                                <option value="<?php echo $val['id']; ?>" <?php if(!empty($editRecord) && in_array($val['id'],$selected_forum)) echo 'selected'; ?>><?php echo ucwords($val['name']); ?></option>
                                                <?php
                                              }
                                            } ?>
										                    </select>
                                        <div class="error hidden forum_name_error">Please select forum</div>
                                    </div>
                                </div>
								</div>
								 <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                            <label for="select-multi-input">Meeting Title<span style="color:#F00">*</span></label>
                                            <input id="title" name="title" placeholder="Title" class="form-control title" type="text" required value="<?php echo!empty(set_value('title')) ? set_value('title') : (!empty($editRecord[0]['title']) ? $editRecord[0]['title'] : ''); ?>">
                                            <div class="error hidden title_error">Please enter meeting title</div>
											<label class="error"><?php echo form_error('title'); ?></label>
											
                                        </div>
                                    </div>
							</div>	
							<div class="row">
									<div class="col-md-12">
                                        <div class="form-group">
                                            <label for="select-multi-input">Description</label>
                                            <textarea id="description" name="description" placeholder="Description" class="form-control description" type="text"><?php echo!empty(set_value('description')) ? set_value('description') : (!empty($editRecord[0]['description']) ? $editRecord[0]['description'] : ''); ?></textarea>
                                        </div>
                                    </div>	
							</div>
							<div class ="row">
								
								<div class="col-md-6">	
									<div class ="from-group" >
										<label for ="datetimepicker">Start Date Time<span style="color:#F00">*</span></label>
										<input id="datetimepicker1" name="start_datetime" data-format="hh:mm"  type="text" required class="form-control start_datetime datetimepicker" value="<?php if(!empty($editRecord)) echo date('d-m-Y h:i A',strtotime($editRecord[0]['start_datetime'])); ?>" placeholder="Start Date Time" >
										<div class="error hidden start_datetime_error">Please select start date time</div>
											<label class="error"><?php echo form_error('start_datetime'); ?></label>
                                    </div>
								</div>
								<div class="col-md-6">	
									<div class ="from-group">
										<label for ="datetimepicker2">End Date Time<span style="color:#F00">*</span></label>
										<input id="datetimepicker2" name="end_datetime" type="text" required class="form-control end_datetime datetimepicker" value="<?php if(!empty($editRecord)) echo date('d-m-Y h:i A',strtotime($editRecord[0]['end_datetime'])); ?>" placeholder="End Date Time" >
										<div class="error hidden end_datetime_error">Please select end date time</div>
											<label class="error"><?php echo form_error('end_datetime'); ?></label>
										</div>
								</div>
							</div>
							<div class="row">
									<div class="col-md-12">
                                        <div class="form-group">
                                            <label for="select-multi-input">Adress<span style="color:#F00">*</span></label>
                                            <input id="address" name="address" placeholder="Adress" class="form-control address" required type="text" value="<?php echo!empty(set_value('address')) ? set_value('address') : (!empty($editRecord[0]['address']) ? $editRecord[0]['address'] : ''); ?>">
                                            <div class="error hidden address_error">Please enter address</div>
											<label class="error"><?php echo form_error('address'); ?></label>
                                        </div>
                                    </div>	
							</div>								
							<div class="row">
								<div class="col-md-4">
                                    <div class="form-group">
                                        <label for="heard">Select State<span style="color:#F00">*</span></label>
                                        <select id="heard" name="state_id" class="form-control state_name statecls user_listing" required>
                                            <option value="">Select State</option>
												<?php
												if(!empty($state_list))
													{
														foreach($state_list as $row)
														{
															
														?>					
														 <option value="<?php echo $row['id'] ?>" <?php if(!empty($editRecord) && $editRecord[0]['area_id'] == $row['id']) echo 'selected'; ?>><?= ucwords($row['state_name']);?></option>
														<?php
														}
													}
												?>
                                        </select>
										<div class="error hidden state_name_error">Please select state</div>	
                                        <label class="error"><?php echo form_error('state_name'); ?></label>
                                    </div>
                                </div>

								<div class="col-md-4">
                                    <div class="form-group">
                                        <label for="heard">Select City<span style="color:#F00">*</span></label>
                                        <select id="heard" name="city_id" class="form-control city_name city citycls user_listing" required>
                                            <option value="">Select City</option>
											<?php
											if(!empty($citylist))
												{
													foreach($citylist as $row)							
													{
														?>
														<option value="<?php echo $row['id'] ?>" <?php if(!empty($editRecord) && $editRecord[0]['city_id'] == $row['id']) echo 'selected'; ?>><?= ucwords($row['city_name'])?></option>
														<?php
														}
														}
														?>
                                        </select>
										<div class="error hidden city_name_error">Please select city</div>
                                        <label class="error"><?php echo form_error('city_name'); ?></label>
                                    </div>
                                </div>

								<div class="col-md-4">
                                    <div class="form-group">
                                        <label for="heard">Select Area<span style="color:#F00">*</span></label>
                                        <select id="heard" name="area_id" class="form-control area_name areacls user_listing" required="">
                                            <option value="">Select Area</option>								<?php
											if(!empty($arealist))
												{
													foreach($arealist as $row)
													{
														?>
														<option value="<?php echo $row['id'] ?>" <?php if(!empty($editRecord) && $editRecord[0]['area_id'] == $row['id']) echo 'selected'; ?>><?=ucwords($row['area_name'])?></option>
														<?php
														}
														}
														?>
                                        </select>
                                        <div class="error hidden area_name_error">Please select area</div>
										<label class="error"><?php echo form_error('area_name'); ?></label>
										
                                    </div>
                                </div>
                            </div>
                            <div class="row"> 
								<div class="col-md-4">
									<div class="form-group">
										<label for="zip">Zip Code</label>
										<input id="zip" name="zipcode" type="text" class="form-control"placeholder="Zip Code" value="<?php echo!empty(set_value('zipcode')) ? set_value('zipcode') : (!empty($editRecord[0]['zipcode']) ? $editRecord[0]['zipcode'] : ''); ?>">
                                            <?php echo form_error('zipcode'); ?>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="latitude">Latitude</label>
										<input id="latitude" name="latitude" type="text" class="form-control"placeholder="Latitude" value="<?php echo!empty(set_value('latitude')) ? set_value('latitude') : (!empty($editRecord[0]['latitude']) ? $editRecord[0]['latitude'] : ''); ?>">
                                            <?php echo form_error('latitude'); ?>
									</div>
								</div>	
								<div class="col-md-4">
									<div class="form-group">
										<label for="longitude">Longitude</label>
										<input id="longitude" name="longitude" type="text" class="form-control"placeholder="Longitude" value="<?php echo!empty(set_value('longitude')) ? set_value('longitude') : (!empty($editRecord[0]['longitude']) ? $editRecord[0]['longitude'] : ''); ?>">
                                            <?php echo form_error('longitude'); ?>
									</div>
								</div>		
							</div>
							<?php if(!empty($editRecord)){ ?>
							<div class="row">
								<div class="col-md-4">
									<div class="invite_user_btn">
										<button type="button" class="btn btn-secondary waves-effect m-l-5 invite_user" title="invite_user">Invite User</button>
									</div>
									
								</div>
							</div>
							<?php } ?>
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

        <div id="meeting_user_list" class="modal fade"  tabindex="-1" role="dialog" style="display: none;">
		  	<div class="modal-dialog modal-lg modal-dialog-centered">
			    <div class="modal-content" id="modal_content" style="padding: 0px;">
			      	<div class="modal-header" style="padding: 10px;">      
				       	<h4 class="modal-title modal_user_list_title">User list</h4>
				       	<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				          <span aria-hidden="true">&times;</span>
				        </button>      
			      	</div>
				    <div class="modal-body" style="padding: 15px;">

				        <div class="modal_user_list_content">
				        	
				        	<div class="user_status">
				        		<ul class="nav nav-tabs nav-justified md-tabs indigo" id="status_tab" role="tablist">
								  <li class="nav-item">
								    <a class="nav-link active" id="pending_tab" data-toggle="tab" href="#pending_content" role="tab" aria-controls="pending_content" aria-selected="true">Pending</a>
								  </li>
								  <li class="nav-item">
								    <a class="nav-link" id="accepted_tab" data-toggle="tab" href="#accepted_content" role="tab" aria-controls="accepted_content" aria-selected="false">Accepted</a>
								  </li>
								  <li class="nav-item">
								    <a class="nav-link" id="rejected_tab" data-toggle="tab" href="#rejected_content" role="tab" aria-controls="rejected_content" aria-selected="false">Rejected</a>
								  </li>
								</ul>
				        	</div>

				        	<div class="status_content tab-content">
					        	<h5>Users for metting </h5>
					        	
								<div class="tab-pane fade active" id="pending_content" aria-labelledby="pending_tab" role="tabpanel">
								  	<?php foreach ($userlist as $row) { 
				        	    			if($row['is_accepted'] == 0) { ?>
								  		<div><?php echo $row['first_name']." ".$row['last_name']; ?></div>
								  	<?php } } ?>
								</div>
								
								<div class="tab-pane fade" id="accepted_content" aria-labelledby="accepted_tab" role="tabpanel">	
									<?php foreach ($userlist as $row) { 
											if($row['is_accepted'] == 1) { ?>
									  	<div><?php  echo $row['first_name']." ".$row['last_name']; ?></div>
									<?php } } ?>
								</div>

								 <div class="tab-pane fade" id="rejected_content" aria-labelledby="rejected_tab" role="tabpanel">
									<?php foreach ($userlist as $row) { if($row['is_accepted'] == 2) { ?>
									  	<div><?php echo $row['first_name']." ".$row['last_name'] ; ?></div>
									<?php } } ?>
								</div>	
							</div>			        	 				       
				        	
				        </div>
				    </div>
			    </div>
		  	</div>
		</div>
</form>
<!-- #content -->