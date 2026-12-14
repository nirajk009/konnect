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
											<img src="<?php if($sortfield == "name") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage">	Name
										</a></th>
									<th width="15%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
  									if (isset($sortfield) && $sortfield == 'username') {
  										if ($sortby == 'asc') {
  											echo "class = 'sorting_desc'";
  										} else {
  											echo "class = 'sorting_asc'";
  										}
  									}
  									?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('username', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
  											<img src="<?php if($sortfield == "username") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage">	User name
  										</a></th>
									<th width="15%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
    									if (isset($sortfield) && $sortfield == 'category_name') {
    										if ($sortby == 'asc') {
    											echo "class = 'sorting_desc'";
    										} else {
    											echo "class = 'sorting_asc'";
    										}
    									}
    									?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('category_name', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
    											<img src="<?php if($sortfield == "category_name") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage">	Category
    										</a></th>
										<th width="15%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
      									if (isset($sortfield) && $sortfield == 'business_name') {
      										if ($sortby == 'asc') {
      											echo "class = 'sorting_desc'";
      										} else {
      											echo "class = 'sorting_asc'";
      										}
      									}
      									?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('business_name', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
      											<img src="<?php if($sortfield == "business_name") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage">	Business Name
      										</a></th>
									<th width="25%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
									if (isset($sortfield) && $sortfield == 'description') {
										if ($sortby == 'asc') {
											echo "class = 'sorting_desc'";
										} else {
											echo "class = 'sorting_asc'";
										}
									}
									?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('description', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
											<img src="<?php if($sortfield == "description") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage">	Description
										</a></th>

									<th width="7%" class="sorting_disabled" data-filterable="true" role="columnheader" rowspan="1" colspan="1" aria-label="CSS grade">Status</th>	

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

                    <td class="hidden-xs hidden-sm reference_number" ><a href="<?php echo $this->config->item('admin_base_url').'user_business_products_management/edit_record/'.$row['id']; ?>"><?php echo ucwords($row['name']) ?></a></td>
                    <td class="hidden-xs hidden-sm " title ="<?php echo ucwords($row['username']).' '.'( '.($row['from_user_number']).' )' ; ?>"><?php echo ucwords($row['username']) ?></td>
                    <td class="hidden-xs hidden-sm "><?php echo ucwords($row['category_name']) ?></td>
                    <td class="hidden-xs hidden-sm "><?php echo ucwords($row['business_name']) ?></td>
                    <td class="hidden-xs hidden-sm "><?php echo ucfirst($row['description']) ?></td>
					<td class="hidden-xs hidden-sm ">
					<input type="checkbox" class="record_status" data-value="<?php echo $row['id']; ?>" value="<?php echo $row["status"]; ?>" id="status_<?php echo $key; ?>" data-switch="teal" <?php  if($row["status"] == 1) echo "checked";; ?>/>
					<label for="status_<?php echo $key; ?>" data-on-label="" data-off-label=""></label>
					</td>
                    <td class="text-left">
                        <!-- <a class="btn btn-xs btn-primary" href="<?= $this->config->item('admin_base_url') . $viewname; ?>/edit_record/<?= $row['id'] ?>" title="<?php echo $this->lang->line('edit_record'); ?>">Update</a>
                        <button class="btn btn-xs btn-danger" title="<?php echo $this->lang->line('delete_record_get'); ?>"  onclick="deletepopup1('<?php echo $row['id'] ?>', '<?php echo rawurlencode(ucfirst(strtolower($row['name']))) ?>', '<?= $path_comman ?>');"> Delete </button> -->

                        <button type="button" class="btn btn-xs" title="<?php echo $this->lang->line('edit_record'); ?>"><a href="<?= $this->config->item('admin_base_url') . $viewname; ?>/edit_record/<?= $row['id'] ?>"> <i class="fas fa-pencil-alt"></i></a></button>
                        <button type="button" class="btn btn-xs" title="<?php echo $this->lang->line('delete_record'); ?>"  onclick="deletepopup1('<?php echo $row['id'] ?>', '<?php echo rawurlencode(ucfirst(strtolower($row['name']))) ?>', '<?= $path_comman ?>');"> <i class="fas fa-trash-alt"></i></button>

                        <input type="hidden" id="sortfield" name="sortfield" value="<?php if (isset($sortfield)) echo $sortfield; ?>" />
                        <input type="hidden" id="sortby" name="sortby" value="<?php if (isset($sortby)) echo $sortby; ?>" />
						
						</td>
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
