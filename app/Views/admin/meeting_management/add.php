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
$fixed_audience = !empty($editRecord[0]['member_group_scheduled']);
?>

<form data-parsley-validate novalidate autocomplete="off" action="<?php echo $url ?>" enctype="multipart/form-data" method="post" id="dataform" data-fixed-audience="<?= $fixed_audience ? '1' : '0' ?>">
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
						   <?php if (!empty($editRecord)) { ?>
						   <div class="form-group">
						       <label for="meeting_creator">Created by</label>
						       <input id="meeting_creator" class="form-control" type="text" readonly value="<?= htmlspecialchars($editRecord[0]['creator_name'] ?: 'Unknown', ENT_QUOTES, 'UTF-8') ?>">
						   </div>
						   <?php } ?>
						
						   <div class="row">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                            <label for="select-multi-input">Please Select Meeting Type<span style="color:#F00">*</span></label>
                                            <select id="meeting_type" name="meeting_type" class="form-control meeting_type user_listing" <?= $fixed_audience ? 'disabled' : 'required' ?>>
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
                                        <select id="chapter" tabindex="5" name="chapter[]" class="form-control chapter user_listing" <?=(!empty($editRecord[0]['meeting_type']) && ($editRecord[0]['meeting_type'] == 2 || $editRecord[0]['meeting_type'] == 4))?'multiple':''?> <?= $fixed_audience ? 'disabled' : 'required' ?>>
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
                                        <select id="forum" name="forum[]" tabindex="6" class="form-control forum forum_name user_listing" <?=(!empty($editRecord[0]['meeting_type']) && ($editRecord[0]['meeting_type'] == 2 || $editRecord[0]['meeting_type'] == 4))?'multiple':''?> <?= $fixed_audience ? 'disabled' : '' ?>>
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
                                            <input id="title" name="title" placeholder="Title" class="form-control title" type="text" required value="<?= htmlspecialchars((string) (set_value('title') ?: ($editRecord[0]['title'] ?? '')), ENT_QUOTES, 'UTF-8') ?>">
                                            <div class="error hidden title_error">Please enter meeting title</div>
											<label class="error"><?php echo form_error('title'); ?></label>
											
                                        </div>
                                    </div>
							</div>	
							<div class="row">
									<div class="col-md-12">
                                        <div class="form-group">
                                            <label for="select-multi-input">Description</label>
                                            <textarea id="description" name="description" placeholder="Description" class="form-control description"><?= htmlspecialchars((string) (set_value('description') ?: ($editRecord[0]['description'] ?? '')), ENT_QUOTES, 'UTF-8') ?></textarea>
                                        </div>
                                    </div>	
							</div>
							<div class="row">
								<div class="col-md-12">
									<div class="form-group">
										<label for="meet_url">Google Meet URL (optional)</label>
										<input id="meet_url" name="meet_url" type="url" maxlength="500" class="form-control meet_url" placeholder="https://meet.google.com/abc-defg-hij" value="<?php echo htmlspecialchars((string) (set_value('meet_url') ?: ($editRecord[0]['meet_url'] ?? '')), ENT_QUOTES, 'UTF-8'); ?>">
										<small>Members open this link in Google Meet. For online meetings, the location below can be left blank.</small>
										<div class="error hidden meet_url_error">Enter a valid Google Meet URL.</div>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-3">
									<div class="form-group">
										<label for="start_date">Start Date<span style="color:#F00">*</span></label>
										<input id="start_date" name="start_date" type="text" required class="form-control meeting_date start_date" value="<?php if(!empty($editRecord)) echo date('d-m-Y', strtotime($editRecord[0]['start_datetime'])); ?>" placeholder="Start Date">
										<div class="error hidden start_date_error">Please select start date</div>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<label for="start_time">Start Time<span style="color:#F00">*</span></label>
										<input id="start_time" name="start_time" type="time" required class="form-control start_time" value="<?php if(!empty($editRecord)) echo date('H:i', strtotime($editRecord[0]['start_datetime'])); ?>">
										<div class="error hidden start_time_error">Please select start time</div>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<label for="end_date">End Date<span style="color:#F00">*</span></label>
										<input id="end_date" name="end_date" type="text" required class="form-control meeting_date end_date" value="<?php if(!empty($editRecord)) echo date('d-m-Y', strtotime($editRecord[0]['end_datetime'])); ?>" placeholder="End Date">
										<div class="error hidden end_date_error">Please select end date</div>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<label for="end_time">End Time<span style="color:#F00">*</span></label>
										<input id="end_time" name="end_time" type="time" required class="form-control end_time" value="<?php if(!empty($editRecord)) echo date('H:i', strtotime($editRecord[0]['end_datetime'])); ?>">
										<div class="error hidden end_time_error">Please select end time</div>
									</div>
								</div>
							</div>
							<div class="row">
									<div class="col-md-12">
                                        <div class="form-group">
                                            <label for="address">Physical address (needed if there is no Meet URL)</label>
                                            <input id="address" name="address" placeholder="Address" class="form-control address" type="text" value="<?= htmlspecialchars((string) (set_value('address') ?: ($editRecord[0]['address'] ?? '')), ENT_QUOTES, 'UTF-8') ?>">
                                            <div class="error hidden address_error">Please enter address</div>
											<label class="error"><?php echo form_error('address'); ?></label>
                                        </div>
                                    </div>	
							</div>								
							<div class="row">
								<div class="col-md-4">
                                    <div class="form-group">
                                        <label for="heard">Select State (physical meetings)</label>
                                        <select id="heard" name="state_id" class="form-control state_name statecls user_listing">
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
                                        <label for="heard">Select City (physical meetings)</label>
                                        <select id="heard" name="city_id" class="form-control city_name city citycls user_listing">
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
                                        <label for="heard">Select Area (physical meetings)</label>
                                        <select id="heard" name="area_id" class="form-control area_name areacls user_listing">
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
										<input id="zip" name="zipcode" type="text" inputmode="numeric" pattern="[0-9]{6}" minlength="6" maxlength="6" class="form-control zipcode" placeholder="6 digit Zip Code" value="<?php echo!empty(set_value('zipcode')) ? set_value('zipcode') : (!empty($editRecord[0]['zipcode']) ? $editRecord[0]['zipcode'] : ''); ?>">
										<div class="error hidden zipcode_error">Please enter a valid 6 digit Zip Code</div>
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
										<button type="button" class="btn btn-secondary waves-effect m-l-5 invite_user" title="View invited users">View Invited Users (<?php echo count($userlist); ?>)</button>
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
						<h4 class="modal-title modal_user_list_title">Invited User List</h4>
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
							<h5>Users invited to this meeting</h5>
					        	
								<div class="tab-pane fade active" id="pending_content" aria-labelledby="pending_tab" role="tabpanel">
								  	<?php if(!empty($userlist)) { foreach ($userlist as $row) { 
				        	    			if($row['is_accepted'] == 0) { ?>
								<div><?php echo $row['first_name']." ".$row['last_name']; ?><?php echo !empty($row['mobile_primary']) ? ' ('.$row['mobile_primary'].')' : ''; ?></div>
								  	<?php } } } ?>
								</div>
								
								<div class="tab-pane fade" id="accepted_content" aria-labelledby="accepted_tab" role="tabpanel">	
									<?php if(!empty($userlist)) { foreach ($userlist as $row) { 
											if($row['is_accepted'] == 1) { ?>
								<div><?php echo $row['first_name']." ".$row['last_name']; ?><?php echo !empty($row['mobile_primary']) ? ' ('.$row['mobile_primary'].')' : ''; ?></div>
									<?php } } } ?>
								</div>

								 <div class="tab-pane fade" id="rejected_content" aria-labelledby="rejected_tab" role="tabpanel">
									<?php if(!empty($userlist)) { foreach ($userlist as $row) { if($row['is_accepted'] == 2) { ?>
								<div><?php echo $row['first_name']." ".$row['last_name']; ?><?php echo !empty($row['mobile_primary']) ? ' ('.$row['mobile_primary'].')' : ''; ?></div>
									<?php } } } ?>
								</div>	
							</div>			        	 				       
				        	
				        </div>
				    </div>
			    </div>
		  	</div>
		</div>
</form>
<!-- #content -->
