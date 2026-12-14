<?php
/*
@Description: Admin list
@Author: Samkit Kanadia
@Date: 24-11-2016
*/

if (!defined('BASEPATH'))
exit('No direct script access allowed');
?>
<?php
$viewname = $this->router->uri->segments[2];
$path_comman = $this->config->item('admin_base_url') . $viewname . '/';
$admin_session = $this->session->userdata($this->lang->line('admin_session'));
?>
<?php
if (isset($sortby) && $sortby == 'asc') {
$sorttypepass = 'desc';
} else {
$sorttypepass = 'asc';
}
?>

<div class="table table-responsive table-bordered">
	<table class="table m-0">
		<thead>
			<tr role="row">

				<th width="10%"  <?php
					if (isset($sortfield) && $sortfield == 'name') {
						if ($sortby == 'asc') {
							echo "class = 'sorting_desc'";
						} else {
							echo "class = 'sorting_asc'";
						}
					}
					?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1"  aria-label="Rendering engine: activate to sort column ascending">Image
				</th>

				<th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
				if (isset($sortfield) && $sortfield == 'name') {
					if ($sortby == 'asc') {
						echo "class = 'sorting_desc'";
					} else {
						echo "class = 'sorting_asc'";
					}
				}
				?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('title', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">Title
					</a>
				</th>
				
				<th width="15%" data-direction="desc" data-sortable="true" <?php
				if (isset($sortfield) && $sortfield == 'user_id') {
					if ($sortby == 'asc') {
						echo "class = 'sorting_desc'";
					} else {
						echo "class = 'sorting_asc'";
					}
				}
				?> role="columnheader" data-filterable="false" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('user_id', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
							User
					</a>
				</th>
				

				<th width="15%"  <?php
				if (isset($sortfield) && $sortfield == 'start_date') {
					if ($sortby == 'asc') {
						echo "class = 'sorting_desc'";
					} else {
						echo "class = 'sorting_asc'";
					}
				}
				?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('start_date', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
							Start Date
					</a>
				</th>


				<th width="15%"  <?php
				if (isset($sortfield) && $sortfield == 'end_date') {
					if ($sortby == 'asc') {
						echo "class = 'sorting_desc'";
					} else {
						echo "class = 'sorting_asc'";
					}
				}
				?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('end_date', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
							End Date
					</a></th>

				<?php if($this->event['change_status'] == 1){ ?>
					<th width="7%" class="sorting_disabled" data-filterable="true" role="columnheader" rowspan="1" colspan="1" aria-label="CSS grade">Status</th>

				<?php } if($this->event['edit_module'] == 1 || $this->event['delete_module'] == 1){ ?>

					<th width="8%" class="hidden-xs hidden-sm sorting_disabled" data-filterable="true" role="columnheader" rowspan="1" colspan="1" aria-label="CSS grade"><?php echo $this->lang->line('common_label_action') ?></th>
				<?php } ?>

				<th scope="col">Registrations</th>
				<th width="8%" class="hidden-xs hidden-sm sorting_disabled" data-filterable="true" role="columnheader" rowspan="1" colspan="1" aria-label="CSS grade">
					Approve Status
				</th>
			</tr>
		</thead>
		<tbody>

		<?php
			if (!empty($datalist) && count($datalist) > 0) {
				$i = !empty($this->router->uri->segments[4]) ? $this->router->uri->segments[4] + 1 : 1;
				foreach ($datalist as $key => $row) {
		?>
				<tr <?php if ($i % 2 == 1) { ?>class="bgtitle" <?php } ?> id="event_row_<?php echo $row['id']; ?>">

					<td class=""><img src="<?php if(!empty($row['image']) && is_file($this->config->item('event_pic_thumb_path').$row['image'])) echo $this->config->item('event_pic_thumb_url').$row['image']; elseif(!empty($row['image']) && is_file($this->config->item('event_pic_big_path').$row['image'])) echo $this->config->item('event_pic_big_url').$row['image']; else echo $this->config->item('asset_images').'logo_business.png'; ?>" width="100px;" height="80px;"/></td>	

					<td class="hidden-xs hidden-sm reference_number">
						<?php if($this->event['edit_module'] == 1) { ?>
							<a href="<?php echo $this->config->item('admin_base_url').'event_management/edit_record/'.$row['id']; ?>">
						<?php } ?>
							<?php echo ucwords($row['name']) ?></a>
					</td>
					<td class="hidden-xs hidden-sm "><?php echo ucfirst($row['username']) ?></td>
					<td class="hidden-xs hidden-sm "><?php echo (!empty($row['start_date'])?date('d-m-Y',strtotime($row['start_date'])):NULL); ?></td>
					<td class="hidden-xs hidden-sm "><?php echo (!empty($row['end_date'])?date('d-m-Y',strtotime($row['end_date'])):NULL);?></td>

				<?php if($this->event['change_status'] == 1){ ?>
					<td class="hidden-xs hidden-sm">
						<input type="checkbox" class="record_status" data-value="<?php echo $row['id']; ?>" value="<?php echo $row["status"]; ?>" id="status_<?php echo $row['id']; ?>" data-switch="teal" <?php if($row["status"] == 1) echo "checked"; ?>/>
						 <label for="status_<?php echo $row['id']; ?>" data-on-label="" data-off-label=""></label>
					</td>

				<?php }
					$role_type_val = !empty($user_role[0]['role_type']) ? (int)$user_role[0]['role_type'] : (!empty($this->admin_session['role_type']) ? (int)$this->admin_session['role_type'] : 0);
					if($row['is_approve'] == 0 && $row['user_id'] == $this->admin_session['id']) { 
						if($this->event['edit_module'] == 1 || $this->event['delete_module'] == 1){
				?>

					<td>
					<?php if($this->event['edit_module'] == 1) { ?>
						<a class="btn btn-xs" href="<?= $this->config->item('admin_base_url') . $viewname; ?>/edit_record/<?= $row['id'] ?>" title="<?php echo $this->lang->line('edit_record'); ?>"><i class="fas fa-pencil-alt"></i>
						</a>
					<?php } if($this->event['delete_module'] == 1) { ?>
						<button class="btn btn-xs" title="<?php echo $this->lang->line('delete_record_get'); ?>" onclick="deleteEventConfirm('<?php echo $row['id'] ?>', '<?= $path_comman ?>');"> <i class="fas fa-trash-alt"></i> </button>
					<?php } ?>
						<input type="hidden" id="sortfield" name="sortfield" value="<?php if (isset($sortfield)) echo $sortfield; ?>" />
						<input type="hidden" id="sortby" name="sortby" value="<?php if (isset($sortby)) echo $sortby; ?>" />
					</td>

				<?php } 
					} else if($role_type_val <= 2) {
				?>
					<td>
					<?php if($this->event['edit_module'] == 1) { ?>
						<a class="btn btn-xs" href="<?= $this->config->item('admin_base_url') . $viewname; ?>/edit_record/<?= $row['id'] ?>" title="<?php echo $this->lang->line('edit_record'); ?>"><i class="fas fa-pencil-alt"></i>
						</a>
					<?php } if($this->event['delete_module'] == 1) { ?>
						<button class="btn btn-xs" title="<?php echo $this->lang->line('delete_record_get'); ?>" onclick="deleteEventConfirm('<?php echo $row['id'] ?>', '<?= $path_comman ?>');"> <i class="fas fa-trash-alt"></i> </button>
					<?php } ?>
						<input type="hidden" id="sortfield" name="sortfield" value="<?php if (isset($sortfield)) echo $sortfield; ?>" />
						<input type="hidden" id="sortby" name="sortby" value="<?php if (isset($sortby)) echo $sortby; ?>" />
					</td>
				<?php } else { ?>
					<td></td>
				<?php } ?>
				<td><a class="btn btn-default btn-sm" href="<?= esc(site_url('admin/activity_registrations?type=event&event_id='.(int) $row['id'])) ?>">View registrations</a></td>
				<?php if($role_type_val <= 2) {
						if($row['is_approve'] == 0){
				?>
					<td>						
						<button class="btn btn-xs approve" title="approve" onclick="status_approve('<?php echo $row['id'] ?>','<?php echo $row['user_id'] ?>');"> <i class="fas fa-check"></i> 
						</button>
						<button class="btn btn-xs reject" title="reject" onclick="status_reject('<?php echo $row['id'] ?>')"> <i class="fas fa-times"></i> 
						</button>

					</td>
				<?php 	
						} else if ($row['is_approve'] == 1) {
				?>
					<td><p>Approved</p></td>

				<?php
						} else {
				?>
					<td><p>Rejected</p></td>
				<?php 
						}
					} else {
						if($row['is_approve'] == 0){
				?>
					<td><p>Pending</p></td>
				<?php 
						} else if($row['is_approve'] == 1) {
				?>
					<td><p>Approved</p></td>
				<?php
						} else {
				?>
					<td><p>Rejected</p></td>
				<?php
						}
					}
				?>
				</tr>
		<?php
				}
			} else {
		?>
		<tr>
			<td class="text-center" colspan="100%">
				<?php echo $this->lang->line('common_list_not_found'); ?>
			</td>
		</tr>
		<?php } ?>
		</tbody>

	</table>
</div>

<div class="row dt-rb">
	<div class="col-sm-6">
		<div class="theme-pagination">
			<?= (!empty($available_record) ? $available_record : '') ?>
		</div>
	</div>
	<div class="col-sm-6">
		<div class="theme-pagination">
			<div class="dataTables_paginate  paging_bootstrap float-right" id="common_tb">
			<?php
				if (isset($pagination)) {
					echo $pagination;
				}
			?>
			</div>
		</div>
	</div>
</div>
