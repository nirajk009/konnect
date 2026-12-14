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
$org_image_name = "table-dis-icn.png";
if (isset($sortby) && $sortby == 'asc') {
    $sorttypepass = 'desc';
    $sort_image_name = "table-dis-up-icn.png";
} else {
    $sorttypepass = 'asc';
    $sort_image_name = "table-dis-down-icn.png";
}
$icon_path = $this->config->item("asset_images");
?>

<div class="table table-responsive table-bordered">
	<table class="table m-0">
		<thead>
		<tr role="row">


			<th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
			if (isset($sortfield) && $sortfield == 'title') {
				if ($sortby == 'asc') {
					echo "class = 'sorting_desc'";
				} else {
					echo "class = 'sorting_asc'";
				}
			}
			?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('title', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
					<img src="<?php if($sortfield == "title") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> Meeting Title
				</a></th>

			<th width="10%" data-direction="desc" data-sortable="true" <?php
			if (isset($sortfield) && $sortfield == 'meeting_type') {
				if ($sortby == 'asc') {
					echo "class = 'sorting_desc'";
				} else {
					echo "class = 'sorting_asc'";
				}
			}
			?> role="columnheader" data-filterable="false" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('meeting_type', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
					<img src="<?php if($sortfield == "meeting_type") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> Meeting Type
				</a></th>


			<th width="15%" data-direction="desc" data-sortable="true" <?php
			if (isset($sortfield) && $sortfield == 'description') {
				if ($sortby == 'asc') {
					echo "class = 'sorting_desc'";
				} else {
					echo "class = 'sorting_asc'";
				}
			}
			?> role="columnheader" data-filterable="false" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('description', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
					<img src="<?php if($sortfield == "description") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> Description
				</a></th>

			<th width="10%"  <?php
			if (isset($sortfield) && $sortfield == 'chapter') {
				if ($sortby == 'asc') {
					echo "class = 'sorting_desc'";
				} else {
					echo "class = 'sorting_asc'";
				}
			}
			?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('chapter', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
					<img src="<?php if($sortfield == "chapter") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> Chapter Name
				</a></th>

				<th width="10%"  <?php
			if (isset($sortfield) && $sortfield == 'forum') {
				if ($sortby == 'asc') {
					echo "class = 'sorting_desc'";
				} else {
					echo "class = 'sorting_asc'";
				}
			}
			?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('forum', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
					<img src="<?php if($sortfield == "forum") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> Circle Name
				</a></th>


			<th width="15%"  <?php
			if (isset($sortfield) && $sortfield == 'start_datetime') {
				if ($sortby == 'asc') {
					echo "class = 'sorting_desc'";
				} else {
					echo "class = 'sorting_asc'";
				}
			}
			?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('start_datetime', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
					<img src="<?php if($sortfield == "start_datetime") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> Start Date Time
				</a></th>


			<th width="15%"  <?php
			if (isset($sortfield) && $sortfield == 'end_datetime') {
				if ($sortby == 'asc') {
					echo "class = 'sorting_desc'";
				} else {
					echo "class = 'sorting_asc'";
				}
			}
			?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('end_datetime', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
					<img src="<?php if($sortfield == "end_datetime") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> End Date Time
				</a></th>

			<th scope="col">Created by</th>
			<?php if($this->meetings['change_status'] == 1){ ?>

				<th width="7%" class="sorting_disabled" data-filterable="true" role="columnheader" rowspan="1" colspan="1" aria-label="CSS grade">Status</th>

			<?php } if($this->meetings['edit_module'] == 1 || $this->meetings['delete_module'] == 1){ ?>
				<th width="8%" class="hidden-xs hidden-sm sorting_disabled" data-filterable="true" role="columnheader" rowspan="1" colspan="1" aria-label="CSS grade"><?php echo $this->lang->line('common_label_action') ?></th>
			<?php } ?>
		</tr>
	</thead>
	<tbody>

<?php

if (!empty($datalist) && count($datalist) > 0) {

$i = !empty($this->router->uri->segments[4]) ? $this->router->uri->segments[4] + 1 : 1;
foreach ($datalist as $key => $row) {
?>
		<tr <?php if ($i % 2 == 1) { ?>class="bgtitle" <?php } ?> >

				<td class="hidden-xs hidden-sm reference_number">
					<?php  if($this->meetings['edit_module'] == 1) { ?>
						<a href="<?php echo $this->config->item('admin_base_url').'meeting_management/edit_record/'.$row['id']; ?>"><?= htmlspecialchars(ucwords((string) $row['title']), ENT_QUOTES, 'UTF-8') ?></a>
					<?php }else{ ?>
							<?= htmlspecialchars(ucwords((string) $row['title']), ENT_QUOTES, 'UTF-8') ?>
						<?php } ?>
				</td>
				<td class="hidden-xs hidden-sm "><?php echo !empty($row['meeting_type'])?$row['meeting_type']:''; ?></td>
				<td class="hidden-xs hidden-sm "><?= htmlspecialchars(mb_strimwidth((string) $row['description'], 0, 80, '…'), ENT_QUOTES, 'UTF-8') ?></td>
				<td class="hidden-xs hidden-sm "><?php echo !empty($row['selected_chapter'])?ucwords($row['selected_chapter']):''; ?></td>
				<td class="hidden-xs hidden-sm "><?php echo !empty($row['selected_forum'])?ucwords($row['selected_forum']):''; ?></td>
				<td class="hidden-xs hidden-sm "><?php echo (!empty($row['start_datetime'])?date('d-m-Y h:i A',strtotime($row['start_datetime'])):NULL); ?></td>
				<td class="hidden-xs hidden-sm "><?php echo (!empty($row['end_datetime'])?date('d-m-Y h:i A',strtotime($row['end_datetime'])):NULL);?></td>
				<td><?= htmlspecialchars($row['creator_name'] ?: 'Unknown', ENT_QUOTES, 'UTF-8') ?></td>

			<?php if($this->meetings['change_status'] == 1){ ?>
				<td class="hidden-xs hidden-sm">
					<input type="checkbox" class="record_status" data-value="<?php echo $row['id']; ?>" value="<?php echo $row["status"]; ?>" id="status_<?php echo $key; ?>" data-switch="teal" <?php  if($row["status"] == 1) echo "checked";; ?>/>
					 <label for="status_<?php echo $key; ?>" data-on-label="" data-off-label=""></label>
				</td>

			<?php } if($this->meetings['edit_module'] == 1 || $this->meetings['delete_module'] == 1){ ?>
				<td class="text-left">
					<?php  if($this->meetings['edit_module'] == 1) { ?>
						<a class="btn btn-xs" href="<?= $this->config->item('admin_base_url') . $viewname; ?>/edit_record/<?= $row['id'] ?>" title="<?php echo $this->lang->line('edit_record'); ?>"><i class="fas fa-pencil-alt"></i>
						</a>
					<?php } if($this->meetings['delete_module'] == 1) { ?>
						<button class="btn btn-xs" title="<?php echo $this->lang->line('delete_record_get'); ?>"  onclick="deletepopup1('<?php echo $row['id'] ?>', '<?php echo rawurlencode(ucfirst(strtolower($row['title']))) ?>', '<?= $path_comman ?>');"> <i class="fas fa-trash-alt"></i> </button>
					<?php } ?>
					<input type="hidden" id="sortfield" name="sortfield" value="<?php if (isset($sortfield)) echo $sortfield; ?>" />
					<input type="hidden" id="sortby" name="sortby" value="<?php if (isset($sortby)) echo $sortby; ?>" />
				</td>
			<?php } ?>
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
