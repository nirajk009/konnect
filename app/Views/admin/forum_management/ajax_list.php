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
					<th width="15%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
					if (isset($sortfield) && $sortfield == 'name') {
						if ($sortby == 'asc') {
							echo "class = 'sorting_desc'";
						} else {
							echo "class = 'sorting_asc'";
						}
					}
					?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('name', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
								<img src="<?php if($sortfield == "name") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('forum_name')?>
						</a></th>
					<th width="15%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
						if (isset($sortfield) && $sortfield == 'parent_name') {
						if ($sortby == 'asc') {
						echo "class = 'sorting_desc'";
						} else {
						echo "class = 'sorting_asc'";
						}
						}
						?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('parent_name', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
							<img src="<?php if($sortfield == "parent_name") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('chapter_name')?>
						</a></th>

					<th width="20%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
						if (isset($sortfield) && $sortfield == 'description') {
							if ($sortby == 'asc') {
								echo "class = 'sorting_desc'";
							} else {
								echo "class = 'sorting_asc'";
							}
						}
						?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('description', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
							<img src="<?php if($sortfield == "description") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('description')?>
							</a>
					</th>

                    <th width="15%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
                    if (isset($sortfield) && $sortfield == 'forum_leader') {
                        if ($sortby == 'asc') {
                            echo "class = 'sorting_desc'";
                        } else {
                            echo "class = 'sorting_asc'";
                        }
                    }
                    ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('forum_leader', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                            <img src="<?php if($sortfield == "forum_leader") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('forum_leader_name')?>
                        </a>
                    </th>
                    <th width="20%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
                    if (isset($sortfield) && $sortfield == 'deputy_forum_leader') {
                        if ($sortby == 'asc') {
                            echo "class = 'sorting_desc'";
                        } else {
                            echo "class = 'sorting_asc'";
                        }
                    }
                    ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('deputy_forum_leader', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                            <img src="<?php if($sortfield == "deputy_forum_leader") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('deputy_forum_leader_name')?>
                        </a>
                    </th>

                    <?php if($this->forums['change_status'] == 1){ ?>
					   <th width="7%" class="sorting_disabled" data-filterable="true" role="columnheader" rowspan="1" colspan="1" aria-label="CSS grade"><?php echo $this->lang->line('status')?></th>
                    <?php } ?>

                    <?php if($this->forums['edit_module'] == 1 || $this->forums['delete_module'] == 1){ ?>
					   <th width="8%" class="hidden-xs hidden-sm sorting_disabled" data-filterable="true" role="columnheader" rowspan="1" colspan="1" aria-label="CSS grade"><?php echo $this->lang->line('common_label_action') ?></th>
                    <?php } ?>

				</tr>
			</thead>
			<tbody>
        <?php

        if (!empty($datalist) && count($datalist) > 0) {

            $i = !empty($this->router->uri->segments[4]) ? $this->router->uri->segments[4] + 1 : 1;
            foreach ($datalist as $key => $row) { //pr($row);
                ?>
                <tr id="forum_row_<?php echo $row['id']; ?>" <?php if ($i % 2 == 1) { ?>class="bgtitle" <?php } ?> >

                    <td class="hidden-xs hidden-sm reference_number">
                        <?php if($this->forums['edit_module'] == 1) { ?>
                            <a href="<?php echo $this->config->item('admin_base_url').'forum_management/edit_record/'.$row['id']; ?>">
                        <?php } ?>  
                            <?php if(strlen($row['name']) >= 25){echo ucwords(substr($row['name'],0,25)).'...';}else{ echo ucwords($row['name']);} ?>                             
                            </a>
                    </td>
					<td class="hidden-xs hidden-sm "><?php echo ucwords($row['parent_name']); ?></td>
                    <td class="hidden-xs hidden-sm "> <?php if(strlen($row['description']) >= 80){echo ucwords(substr($row['description'],0,80)).'...';}else{ echo ucwords($row['description']);} ?>    </td>
                    <td class="hidden-xs hidden-sm " title ="<?php echo ucwords($row['forum_leader']).' '.'( '.($row['forum_leader_number']).' )' ; ?>"><?php echo ucwords($row['forum_leader']) ?></td>
                    <td class="hidden-xs hidden-sm " title ="<?php echo ucwords($row['deputy_forum_leader']).' '.'( '.($row['deputy_forum_leader_number']).' )' ; ?>"><?php echo ucwords($row['deputy_forum_leader']) ?></td>

                    <?php if($this->forums['change_status'] == 1){ ?>
					   <td class="hidden-xs hidden-sm ">
						  <input type="checkbox" class="record_status" data-value="<?php echo $row['id']; ?>" value="<?php echo $row["status"]; ?>" id="status_<?php echo $key; ?>" data-switch="teal" <?php  if($row["status"] == 1) echo "checked";; ?>/>
						  <label for="status_<?php echo $key; ?>" data-on-label="" data-off-label=""></label>
					   </td>                    

                    <?php } if($this->forums['edit_module'] == 1 || $this->forums['delete_module'] == 1){ ?>
                        <td class="text-left">

                           <?php if($this->forums['edit_module'] == 1) { ?>
                                <a class="btn btn-xs" href="<?= $this->config->item('admin_base_url') . $viewname; ?>/edit_record/<?= $row['id'] ?>" title="<?php echo $this->lang->line('edit_record'); ?>"><i class="fas fa-pencil-alt">  </i>
                                </a>
                            <?php } if($this->forums['delete_module'] == 1) { ?>
                                <button class="btn btn-xs" title="<?php echo $this->lang->line('delete_record_get'); ?>"  onclick="deletepopupconfirm('<?php echo $row['id'] ?>', '<?php echo rawurlencode(ucfirst(strtolower($row['name']))) ?>', '<?= $path_comman ?>','','<?=!empty($row['is_forum_assign'])?'1':'0'?>');"> <i class="fas fa-trash-alt"></i> </button>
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
