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
			if (isset($sortfield) && $sortfield == 'name') {
				if ($sortby == 'asc') {
					echo "class = 'sorting_desc'";
				} else {
					echo "class = 'sorting_asc'";
				}
			}
			?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('name', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
					<img src="<?php if($sortfield == "name") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> Event Name
				</a></th>

			<th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
			if (isset($sortfield) && $sortfield == 'select_id') {
				if ($sortby == 'asc') {
					echo "class = 'sorting_desc'";
				} else {
					echo "class = 'sorting_asc'";
				}
			}
			?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('select_id', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
					<img src="<?php if($sortfield == "select_id") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> Event Type 	
				</a></th>									
			
			<th width="35%" data-direction="desc" data-sortable="true" <?php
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

			
			<th width="15%"  <?php
			if (isset($sortfield) && $sortfield == 'from_time') {
				if ($sortby == 'asc') {
					echo "class = 'sorting_desc'";
				} else {
					echo "class = 'sorting_asc'";
				}
			}
			?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('from_time', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
					<img src="<?php if($sortfield == "from_time") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> From Time
				</a></th>


			<th width="15%"  <?php
			if (isset($sortfield) && $sortfield == 'to_time') {
				if ($sortby == 'asc') {
					echo "class = 'sorting_desc'";
				} else {
					echo "class = 'sorting_asc'";
				}
			}
			?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('to_time', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
					<img src="<?php if($sortfield == "to_time") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> To Time
				</a></th>

		<!--	<th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
			if (isset($sortfield) && $sortfield == 'venue') {
				if ($sortby == 'asc') {
					echo "class = 'sorting_desc'";
				} else {
					echo "class = 'sorting_asc'";
				}
			}
			?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('venue', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
						Venue
				</a></th>

			<th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
				if (isset($sortfield) && $sortfield == 'state_name') {
					if ($sortby == 'asc') {
						echo "class = 'sorting_desc'";
					} else {
						echo "class = 'sorting_asc'";
					}
				}
				?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('state_name', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
							State Name
					</a></th>

			<th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
				if (isset($sortfield) && $sortfield == 'name') {
					if ($sortby == 'asc') {
						echo "class = 'sorting_desc'";
					} else {
						echo "class = 'sorting_asc'";
					}
				}
				?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('name', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
							City Name
					</a></th>

				<th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
				if (isset($sortfield) && $sortfield == 'name') {
				if ($sortby == 'asc') {
				  echo "class = 'sorting_desc'";
				} else {
				  echo "class = 'sorting_asc'";
				}
			  }
			  ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('name', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
					Area Name
				</a></th>

				<th width="10%"  <?php
				if (isset($sortfield) && $sortfield == 'zip_code') {
				if ($sortby == 'asc') {
					echo "class = 'sorting_desc'";
					} else {
								echo "class = 'sorting_asc'";
							}
						}
				?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('zip_code', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
							Zip Code
				</a></th>-->

				<th width="8%" class="sorting_disabled" data-filterable="true" role="columnheader" rowspan="1" colspan="1" aria-label="CSS grade">Status</th>	

				<th width="8%" class="hidden-xs hidden-sm sorting_disabled" data-filterable="true" role="columnheader" rowspan="1" colspan="1" aria-label="CSS grade"><?php echo $this->lang->line('common_label_action') ?></th>
					</tr>
		</thead>
		<tbody>
        
	<?php

    if (!empty($datalist) && count($datalist) > 0) {

        $i = !empty($this->router->uri->segments[4]) ? $this->router->uri->segments[4] + 1 : 1;
        foreach ($datalist as $key => $row) {
            ?>
            <tr <?php if ($i % 2 == 1) { ?>class="bgtitle" <?php } ?> >

                <td class="hidden-xs hidden-sm reference_number"><a href="<?php echo $this->config->item('admin_base_url').'event_management/edit_record/'.$row['id']; ?>"><?php echo ucwords($row['name']) ?></a></td>
				<td class="hidden-xs hidden-sm "><?php if($row['select_id'] =="1"){ echo "Event";}else { echo "Workshop";} ?></td>
				<td class="hidden-xs hidden-sm "><?php echo ucfirst($row['description']) ?></td>
				<td class="hidden-xs hidden-sm "><?php echo date('d-m-Y h:i A',strtotime($row['from_time'])); ?></td>
				<td class="hidden-xs hidden-sm "><?php echo date('d-m-Y h:i A',strtotime($row['to_time'])); ?></td>
				<td class="hidden-xs hidden-sm">
						<input type="checkbox" class="record_status" data-value="<?php echo $row['id']; ?>" value="<?php echo $row["status"]; ?>" id="status_<?php echo $key; ?>" data-switch="teal" <?php  if($row["status"] == 1) echo "checked";; ?>/>
                         <label for="status_<?php echo $key; ?>" data-on-label="" data-off-label=""></label>
					</td>
				<!--<td class="hidden-xs hidden-sm "><?php echo $row['venue'] ?></td>
                <td class="hidden-xs hidden-sm "><?php echo $row['state_name'] ?></td>
                <td class="hidden-xs hidden-sm "><?php echo $row['city_name'] ?></td>
                <td class="hidden-xs hidden-sm "><?php echo $row['area_name'] ?></td>
                <td class="hidden-xs hidden-sm "><?php echo $row['zip_code'] ?></td>-->
                <td class="text-left">
				
                   <!-- <?php if (!empty($row['status']) && $row['status'] == 1) { ?>
                        <a class="btn btn-xs btn-success" title="<?php echo $this->lang->line('publish_record'); ?>" href="javascript:void(0)" onclick="return status_change('0',<?= $row['id'] ?>, '<?= $path_comman ?>')"><i class="fa fa-check"></i>
                        </a>
                    <?php } else { ?>
                        <a class="btn btn-xs btn-warning" title="<?php echo $this->lang->line('unpublish_record'); ?>" href="javascript:void(0)" onclick="return status_change('1',<?= $row['id'] ?>, '<?= $path_comman ?>')">
                            <i class="fa fa-ban"></i>
                        </a>
                    <?php } ?>-->
                    <a class="btn btn-xs" href="<?= $this->config->item('admin_base_url') . $viewname; ?>/edit_record/<?= $row['id'] ?>" title="<?php echo $this->lang->line('edit_record'); ?>"><i class="fas fa-pencil-alt"></i>
					</a>
                    <button class="btn btn-xs" title="<?php echo $this->lang->line('delete_record_get'); ?>"  onclick="deletepopup1('<?php echo $row['id'] ?>', '<?php echo rawurlencode(ucfirst(strtolower($row['name']))) ?>', '<?= $path_comman ?>');"> <i class="fas fa-trash-alt"></i> </button>

                    <input type="hidden" id="sortfield" name="sortfield" value="<?php if (isset($sortfield)) echo $sortfield; ?>" />
                    <input type="hidden" id="sortby" name="sortby" value="<?php if (isset($sortby)) echo $sortby; ?>" /></td>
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
