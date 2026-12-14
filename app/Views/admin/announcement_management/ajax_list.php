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

<div class="table table-responsive table-bordered announcement_management">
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
				if (isset($sortfield) && $sortfield == 'title') {
					if ($sortby == 'asc') {
						echo "class = 'sorting_desc'";
					} else {
						echo "class = 'sorting_asc'";
					}
				}
				?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('title', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">Title
				</a>
			</th>

			<th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
				if (isset($sortfield) && $sortfield == 'lm.first_name') {
					if ($sortby == 'asc') {
						echo "class = 'sorting_desc'";
					} else {
						echo "class = 'sorting_asc'";
					}
				}
				?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('lm.first_name', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
				User Name</a>
			</th>
			
			<th width="15%" data-direction="desc" data-sortable="true" <?php
				if (isset($sortfield) && $sortfield == 'description') {
					if ($sortby == 'asc') {
						echo "class = 'sorting_desc'";
					} else {
						echo "class = 'sorting_asc'";
					}
				}
				?> role="columnheader" data-filterable="false" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('description', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
						Description</a>
			</th>
		
		<?php if(!empty($this->announcement['change_status']) && $this->announcement['change_status'] == 1) { ?>		
			<th width="7%" class="sorting_disabled" data-filterable="true" role="columnheader" rowspan="1" colspan="1" aria-label="CSS grade">Status</th>

		<?php } if(!empty($this->announcement) && ($this->announcement['edit_module'] == 1 || $this->announcement['delete_module'] == 1)){ ?>
			<th width="8%" class="hidden-xs hidden-sm sorting_disabled" data-filterable="true" role="columnheader" rowspan="1" colspan="1" aria-label="CSS grade"><?php echo $this->lang->line('common_label_action') ?></th>
		<?php } ?>
		</tr>
	</thead>
<tbody>

<?php

if (!empty($datalist) && count($datalist) > 0) {

$i = !empty($this->router->uri->segments[4]) ? $this->router->uri->segments[4] + 1 : 1;
foreach ($datalist as $key => $row) {
$announcement_image = $this->config->item('asset_images').'logo_business.png';
if (!empty($row['image'])) {
	$thumb_path = $this->config->item('announcement_pic_thumb_path').$row['image'];
	$big_path = $this->config->item('announcement_pic_big_path').$row['image'];
	if (is_file($thumb_path)) {
		$announcement_image = $this->config->item('announcement_pic_thumb_url').$row['image'];
	} elseif (is_file($big_path)) {
		$announcement_image = $this->config->item('announcement_pic_big_url').$row['image'];
	}
}
?>
<tr <?php if ($i % 2 == 1) { ?>class="bgtitle" <?php } ?> id="announcement_row_<?php echo $row['id']; ?>">

	<td class=""><img src="<?php echo $announcement_image; ?>" width="100px;" height="80px;"/></td>
	<td class="hidden-xs hidden-sm reference_number">
		<?php  if(!empty($this->announcement['edit_module']) && $this->announcement['edit_module'] == 1) { ?>
			<a href="<?php echo $this->config->item('admin_base_url').'announcement_management/edit_record/'.$row['id']; ?>"><?php echo esc(ucwords($row['title'])) ?></a>
		<?php } else { echo esc(ucwords($row['title'])); } ?>
		<br><small><?= esc(ucwords(str_replace('_', ' ', $row['feed_category']))) ?><?= !empty($row['is_pinned']) ? ' · Pinned' : '' ?><?= !empty($row['is_archived']) ? ' · Archived' : '' ?></small>
	</td>
	<td class="hidden-xs hidden-sm" title ="<?php echo ucwords($row['username']) ; ?>"><?php echo ucwords($row['username']) ?></td>
	<td class="hidden-xs hidden-sm "><?php echo ucfirst($row['description']) ?></td>
	
	<?php if(!empty($this->announcement['change_status']) && $this->announcement['change_status'] == 1) { ?>
		<td class="hidden-xs hidden-sm">
			<input type="checkbox" class="record_status" data-value="<?php echo $row['id']; ?>" value="<?php echo $row["status"]; ?>" id="status_<?php echo $row['id']; ?>" data-switch="teal" <?php if($row["status"] == 1) echo "checked"; ?>/>
			 <label for="status_<?php echo $row['id']; ?>" data-on-label="" data-off-label=""></label>
		</td>

	<?php } if((!empty($this->announcement['edit_module']) && $this->announcement['edit_module'] == 1) || (!empty($this->announcement['delete_module']) && $this->announcement['delete_module'] == 1)){ ?>
		<td class="text-left">

			<?php  if($this->announcement['edit_module'] == 1) { ?>
				<a class="btn btn-xs" href="<?= $this->config->item('admin_base_url') . $viewname; ?>/edit_record/<?= $row['id'] ?>" title="<?php echo $this->lang->line('edit_record'); ?>"><i class="fas fa-pencil-alt"></i>
				</a>
			<?php } if($this->announcement['delete_module'] == 1) { ?>
				<button class="btn btn-xs" title="<?php echo $this->lang->line('delete_record_get'); ?>" onclick="deleteAnnouncementConfirm('<?php echo $row['id'] ?>', '<?= $path_comman ?>');"> <i class="fas fa-trash-alt"></i> </button>
			<?php } ?>

			<input type="hidden" id="sortfield" name="sortfield" value="<?php if (isset($sortfield)) echo $sortfield; ?>" />
			<input type="hidden" id="sortby" name="sortby" value="<?php if (isset($sortby)) echo $sortby; ?>" />
		</td>
	<?php } ?>
</tr>

<?php } } else { ?>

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
