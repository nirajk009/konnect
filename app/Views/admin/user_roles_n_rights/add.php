<?php

if(!empty($editRecord))
{
	$url = $this->config->item('admin_base_url').'user_roles_n_rights/update_data';
	$flag = "Edit";
}
else
{
	$url = $this->config->item('admin_base_url').'user_roles_n_rights/insert_data';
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
							<h4 class="page-title"><?=$flag?> User Role and Rights</h4>
							<ol class="breadcrumb p-0 m-0">
									<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>">Dashboard</a></li>
									<li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'user_roles_n_rights'; ?>">User Roles and Rights</a></li>
									<li class="breadcrumb-item active"><?=$flag?> User Roles and Rights</li>
							</ol>
						</div>
					</div>
					<div class="col-lg-12">
						<div class="card-box">
                            <div class="row">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="heard">Role Type</label>               
                                        <?php
											if(!empty($user_role)){
												foreach($user_role as $val){
													if(!empty($editRecord) && $editRecord[0]['role_type'] == $val["id"]){						echo "<h5>".ucwords($val["name"])."</h5>";		
													}
												}
											}
										?>					                 
                                    </div>
                                </div>
                            </div>
                            <div class="table table-responsive table-bordered">
        						<table class="table m-0">
	            					<thead>
										<tr role="row">
			                            	<th width="12.5%" role="columnheader">Module Name</th>
			                            	<th width="12.5%" role="columnheader">All </th> 
			                                <th width="12.5%" role="columnheader">Listing </th> 
			                                <th width="12.5%" role="columnheader">View </th> 
			                                <th width="12.5%" role="columnheader">Add </th> 
			                                <th width="12.5%" role="columnheader">Edit </th> 
			                                <th width="12.5%" role="columnheader">Delete </th> 
			                                <th width="12.5%" role="columnheader">Change Status </th>   
                             			</tr>
									</thead>
									<tbody>	
									<?php
										// prd($module_list);
										$data = count($module_list);
										
				  						for($i=0; $i<$data; $i++)
				  						{	
				  					?>
		                			<tr class="role_module">
					                    <td class="hidden-xs hidden-sm">
					                    	<?php echo $module_list[$i]['name']; ?>
					                   	</td>
					                    
					                    <!-- <input type="hidden" name="module_id[<?php echo $i; ?>]" value="<?php echo $module_list[$i]['id']; ?>"> -->
					                    
					                    <td class="checkbox checkbox-inverse checkbox-circle">
					                    	<input type="checkbox" class="parent" data-id="<?php echo $i ?>" value="1" <?php if(!empty($editRecord) && $editRecord[$i]['list_module'] && $editRecord[$i]['add_module'] && $editRecord[$i]['view_module'] && $editRecord[$i]['edit_module'] && $editRecord[$i]['delete_module'] && $editRecord[$i]['change_status']  == 1) echo "checked"; ?> id="all_module.checkbox-15(<?php echo $i ?>)">
					                    	<label for="all_module.checkbox-15(<?php echo $i ?>)"></label>
					                    </td>
					                    
					                    <td class="checkbox checkbox-inverse checkbox-circle">
					                    	<input type="checkbox" id="list_module.checkbox-15(<?php echo $i ?>)"  name="list_module[<?php echo $i; ?>]" class=" listcls childcls child<?php echo $i ?>" value="1" <?php if(!empty($editRecord) && $editRecord[$i]['list_module'] == 1) echo "checked"; ?>>
					                    	<label for="list_module.checkbox-15(<?php echo $i ?>)"></label>
					                    </td>
					                    
					                    <td class="checkbox checkbox-inverse checkbox-circle">
					                    	<input type="checkbox" name="view_module[<?php echo $i; ?>]" id="view_module.checkbox-15(<?php echo $i ?>)" class="viewcls childcls child<?php echo $i ?>" value="1" <?php if(!empty($editRecord) && $editRecord[$i]['view_module'] == 1) echo "checked"; ?>>
					                    	<label for="view_module.checkbox-15(<?php echo $i ?>)"></label>
					                    </td>
					                    
					                    <td class="checkbox checkbox-inverse checkbox-circle">
					                    	<input type="checkbox" name="add_module[<?php echo $i; ?>]" id="add_module.checkbox-15(<?php echo $i ?>)" class="addcls childcls child<?php echo $i ?>" value="1" <?php if(!empty($editRecord) && $editRecord[$i]['add_module'] == 1) echo "checked"; ?>>
					                    	<label for="add_module.checkbox-15(<?php echo $i ?>)"></label>
					                    </td>
					                    
					                    <td class="checkbox checkbox-inverse checkbox-circle">
					                    	<input type="checkbox" name="edit_module[<?php echo $i; ?>]" id="edit_module.checkbox-15(<?php echo $i ?>)" class="childcls child<?php echo $i ?>" value="1" <?php if(!empty($editRecord) && $editRecord[$i]['edit_module'] == 1) echo "checked"; ?>>
					                    	<label for="edit_module.checkbox-15(<?php echo $i ?>)"></label>
					                    </td>
					                    
					                    <td class="checkbox checkbox-inverse checkbox-circle">
					                    	<input type="checkbox" name="delete_module[<?php echo $i; ?>]" id="delete_module.checkbox-15(<?php echo $i ?>)" class="childcls child<?php echo $i ?>" value="1" <?php if(!empty($editRecord) && $editRecord[$i]['delete_module'] == 1) echo "checked"; ?>>
					                    	<label for="delete_module.checkbox-15(<?php echo $i ?>)"></label>
					                    </td>
					                    
					                    <td class="checkbox checkbox-inverse checkbox-circle">
					                    	<input type="checkbox" name="change_status[<?php echo $i; ?>]" id="change_status.checkbox-15(<?php echo $i ?>)" class="childcls child<?php echo $i ?>" value="1" <?php if(!empty($editRecord) && $editRecord[$i]['change_status'] == 1) echo "checked"; ?>>
					                    	<label for="change_status.checkbox-15(<?php echo $i ?>)"></label>
					                    </td>
				                	</tr>
               						<?php } ?>        
									</tbody>
								</table>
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
