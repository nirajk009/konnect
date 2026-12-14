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

<div class="table table-responsive table-bordered user_management">
  <table class="table m-0">
      <thead>
          <tr>
           
            <th width="10%"   role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending">
                <?php echo $this->lang->line('image') ?>
                </a>
            </th>
             <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
              if (isset($sortfield) && $sortfield == 'user_name') {
                  if ($sortby == 'asc') {
                      echo "class = 'sorting_desc'";
                  } else {
                      echo "class = 'sorting_asc'";
                  }
              }
              ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('user_name', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                      <img src="<?php if($sortfield == "user_name") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('user_name') ?>
                  </a>
              </th>
            <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
              if (isset($sortfield) && $sortfield == 'type') {
                  if ($sortby == 'asc') {
                      echo "class = 'sorting_desc'";
                  } else {
                      echo "class = 'sorting_asc'";
                  }
              }
              ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('type', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                      <img src="<?php if($sortfield == "type") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('registration_type') ?>
                  </a>
              </th>
            <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
              if (isset($sortfield) && $sortfield == 'year') {
                  if ($sortby == 'asc') {
                      echo "class = 'sorting_desc'";
                  } else {
                      echo "class = 'sorting_asc'";
                  }
              }
              ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('year', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                      <img src="<?php if($sortfield == "year") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('no_of_year') ?>
                  </a>
              </th>
              <?php /*<th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
              if (isset($sortfield) && $sortfield == 'membership_fees') {
                  if ($sortby == 'asc') {
                      echo "class = 'sorting_desc'";
                  } else {
                      echo "class = 'sorting_asc'";
                  }
              }
              ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('membership_fees', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                      <img src="<?php if($sortfield == "membership_fees") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('membership_fees') ?>
                  </a>
              </th> */?>
              <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
              if (isset($sortfield) && $sortfield == 'used_wallet_amount') {
                  if ($sortby == 'asc') {
                      echo "class = 'sorting_desc'";
                  } else {
                      echo "class = 'sorting_asc'";
                  }
              }
              ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('used_wallet_amount', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                      <img src="<?php if($sortfield == "used_wallet_amount") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('used_wallet_amount') ?>
                  </a>
              </th>
              <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
              if (isset($sortfield) && $sortfield == 'amount') {
                  if ($sortby == 'asc') {
                      echo "class = 'sorting_desc'";
                  } else {
                      echo "class = 'sorting_asc'";
                  }
              }
              ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('amount', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                      <img src="<?php if($sortfield == "amount") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('amount') ?>
                  </a>
              </th>
              
              <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
              if (isset($sortfield) && $sortfield == 'created_date') {
                  if ($sortby == 'asc') {
                      echo "class = 'sorting_desc'";
                  } else {
                      echo "class = 'sorting_asc'";
                  }
              }
              ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('created_date', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                      <img src="<?php if($sortfield == "created_date") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('created_date') ?>
                  </a>
              </th>

              <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
              if (isset($sortfield) && $sortfield == 'expire_date') {
                  if ($sortby == 'asc') {
                      echo "class = 'sorting_desc'";
                  } else {
                      echo "class = 'sorting_asc'";
                  }
              }
              ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('expire_date', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                      <img src="<?php if($sortfield == "expire_date") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('expire_date') ?>
                  </a>
              </th>
              <?php if($this->user_renewal_management['change_status'] == 1) { ?>
                  <th width="8%" class="sorting_disabled" data-filterable="true" role="columnheader" rowspan="1" colspan="1" aria-label="CSS grade"><?php echo $this->lang->line('status') ?></th>
              <?php } ?>
              <?php /* if($this->user_renewal_management['delete_module'] == 1){ ?> 
                  <th width="7%" class="sorting_disabled" data-filterable="true" role="columnheader" rowspan="1" colspan="1" aria-label="CSS grade"><?php echo $this->lang->line('common_label_action') ?></th>
              <?php } */ ?>
              
              

          </tr>
      </thead>
      <tbody>
          <?php
      //pr($_SERVER); exit;
              if (!empty($datalist) && count($datalist) > 0) {
                  $i = !empty($this->router->uri->segments[5]) ? $this->router->uri->segments[5] + 1 : 1;
                  foreach ($datalist as $key => $row) {

            $user_img_path = $this->config->item('renew_image_thumb_path').$row['renew_image'];
            $user_img_url = $this->config->item('renew_image_thumb_url').$row['renew_image'];
           // echo $user_img_path; exit;
                      ?>
                      <tr <?php if ($i % 2 == 1) { ?>class="bgtitle" <?php } ?> >
                          <td class=""><img src="<?php if(!empty($row['renew_image']) && (file_exists($user_img_path))) echo $user_img_url; else echo $this->config->item('asset_images').'logo_business.png'; ?>" width="80px;" height="80px;"/></td>
                          <td class=""><?php echo $row['user_name'] ?></td>
                          <td class=""><?=!empty($row['type'])?$row['type']:'Normal'?></td>
                          <td class=""><?=!empty($row['year'])?$row['year']:'N/A'?></td>
                          <!-- <td class=""><?=!empty($row['membership_fees'])?$row['membership_fees']:'N/A'?></td> -->
                          <td class=""><?=!empty($row['used_wallet_amount'])?$row['used_wallet_amount']:'N/A'?></td>
                          <td class=""><?=!empty($row['amount'])?$row['amount']:'N/A'?></td>
                          <td class=""><?php echo dateformat($row['created_date']) ?></td>
                          <td class=""><?=!empty($row['expire_date'])?dateformat($row['expire_date']):''?></td>
                           <?php if($this->user_renewal_management['change_status'] == 1) { ?>
                            <?php if($row['status'] == '2') {echo '<td class="">Confirm</td>'; }else { ?>
                            <td class="">
                              <select class="form-control record_status" data-value="<?php echo $row['id']; ?>" >
                                <option <?=($row['status'] == 1)?'selected="selected"':''?> value="1">Pending</option>
                                <option <?=($row['status'] == 2)?'selected="selected"':''?> value="2">Confirm</option>
                                <option <?=($row['status'] == 3)?'selected="selected"':''?> value="3">Rejected</option>
                              </select>
                              <!-- <input type="checkbox" class="record_status" data-value="<?php echo $row['id']; ?>" value="<?php echo $row["status"]; ?>" id="status_<?php echo $key; ?>" data-switch="teal" <?php  if($row["status"] == 1) echo "checked";; ?>/>
                              <label for="status_<?php echo $key; ?>" data-on-label="" data-off-label=""></label> -->
                            </td>
                          <?php } } ?>
                          <input type="hidden" id="sortfield" name="sortfield" value="<?php if (isset($sortfield)) echo $sortfield; ?>" />
                          <input type="hidden" id="sortby" name="sortby" value="<?php if (isset($sortby)) echo $sortby; ?>" />
                         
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
    <div class="col-sm-6 pt25">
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
