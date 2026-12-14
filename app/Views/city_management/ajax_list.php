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
									if (isset($sortfield) && $sortfield == 'city_name') {
										if ($sortby == 'asc') {
											echo "class = 'sorting_desc'";
										} else {
											echo "class = 'sorting_asc'";
										}
									}
									?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('city_name', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
												<img src="<?php if($sortfield == "city_name") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> City Name
										</a></th>
									  <th width="15%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
  									if (isset($sortfield) && $sortfield == 'state_id') {
  										if ($sortby == 'asc') {
  											echo "class = 'sorting_desc'";
  										} else {
  											echo "class = 'sorting_asc'";
  										}
  									}
  									?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('state_id', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
  												<img src="<?php if($sortfield == "state_id") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> State Name
  										</a>
                      </th>
                        <th width="15%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
      									if (isset($sortfield) && $sortfield == 'city_code') {
      										if ($sortby == 'asc') {
      											echo "class = 'sorting_desc'";
      										} else {
      											echo "class = 'sorting_asc'";
      										}
      									}
      									?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('city_code', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
      												<img src="<?php if($sortfield == "city_code") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> Code
      										</a>
                          </th>
                          <th width="15%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
                        if (isset($sortfield) && $sortfield == 'membership_rate') {
                          if ($sortby == 'asc') {
                            echo "class = 'sorting_desc'";
                          } else {
                            echo "class = 'sorting_asc'";
                          }
                        }
                        ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('membership_rate', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                              <img src="<?php if($sortfield == "membership_rate") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> Introductory Rate
                          </a>
                          </th>
                          <th width="15%">Entrepreneur</th> 
                  <th width="15%">House Wife</th>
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

                    <td class="hidden-xs hidden-sm reference_number"><a href="<?= $this->config->item('admin_base_url') . $viewname; ?>/edit_record/<?= $row['id'] ?>"><?php echo ucwords($row['city_name']) ?></a></td>
                    <td class="hidden-xs hidden-sm"><?php echo ucwords($row['state_name']) ?></td>
                    <td class="hidden-xs hidden-sm"><?php echo $row['city_code'] ?></td>
                    <td class="hidden-xs hidden-sm"><?=!empty((int)$row['membership_rate'])?$row['membership_rate']:'N/A'?></td>
                     <td><?php
             $condition = "id = 2";
           $subscriptionamt = $this->Common_function_model->getmultiple_tables_records("user_type",array("id,user_type,subscription_amount"),"","","",$condition,"","","","","");
                   $sub_amt = !empty($subscriptionamt[0]['subscription_amount'])?$subscriptionamt[0]['subscription_amount']:'10000'; ?>
                      <?=empty((int)$row['membership_rate'])?$sub_amt:'N/A'?>
                   </td>
                     <td><?php
             $condition = "id = 1";
           $subscriptionamt = $this->Common_function_model->getmultiple_tables_records("user_type",array("id,user_type,subscription_amount"),"","","",$condition,"","","","","");
                   $sub_amt = !empty($subscriptionamt[0]['subscription_amount'])?$subscriptionamt[0]['subscription_amount']:'10000'; ?>
                     <?=empty((int)$row['membership_rate'])?$sub_amt:'N/A'?>
                   </td>
                  
					<td class="hidden-xs hidden-sm">
						<input type="checkbox" class="record_status" data-value="<?php echo $row['id']; ?>" value="<?php echo $row["status"]; ?>" id="status_<?php echo $key; ?>" data-switch="teal" <?php  if($row["status"] == 1) echo "checked";; ?>/>
						<label for="status_<?php echo $key; ?>" data-on-label="" data-off-label=""></label>
					</td>
         

                    <td class="text-left">
                        <a class="btn btn-xs" href="<?= $this->config->item('admin_base_url') . $viewname; ?>/edit_record/<?= $row['id'] ?>" title="<?php echo $this->lang->line('edit_record'); ?>"><i class="fas fa-pencil-alt"></i>
</a>
                        <button class="btn btn-xs" title="<?php echo $this->lang->line('delete_record_get'); ?>"  onclick="deletepopup1('<?php echo $row['id'] ?>', '<?php echo rawurlencode(ucfirst(strtolower($row['city_name']))) ?>', '<?= $path_comman ?>');"><i class="fas fa-trash-alt"></i></button>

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
