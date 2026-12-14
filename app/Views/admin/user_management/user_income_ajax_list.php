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
$path_comman = $this->config->item('admin_base_url') . $viewname . '/user_income_history/'.$this->uri->segment(4);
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
<div class="table table-responsive table-bordered user_management_list">
  <table class="table m-0">
      <thead>
          <tr>

            <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
              if (isset($sortfield) && $sortfield == 'name') {
                  if ($sortby == 'asc') {
                      echo "class = 'sorting_desc'";
                  } else {
                      echo "class = 'sorting_asc'";
                  }
              }
              ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('name', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                      <img src="<?php if($sortfield == "name") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('user_name') ?>
                  </a>
              </th>
              <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
              if (isset($sortfield) && $sortfield == 'total_percentage') {
                  if ($sortby == 'asc') {
                      echo "class = 'sorting_desc'";
                  } else {
                      echo "class = 'sorting_asc'";
                  }
              }
              ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('total_percentage', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                      <img src="<?php if($sortfield == "total_percentage") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('total_percentage') ?>
                  </a>
              </th>
              <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
              if (isset($sortfield) && $sortfield == 'fees') {
                  if ($sortby == 'asc') {
                      echo "class = 'sorting_desc'";
                  } else {
                      echo "class = 'sorting_asc'";
                  }
              }
              ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('fees', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                      <img src="<?php if($sortfield == "fees") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('membership_fees') ?>
                  </a>
              </th>
              <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
              if (isset($sortfield) && $sortfield == 'uih.user_income') {
                  if ($sortby == 'asc') {
                      echo "class = 'sorting_desc'";
                  } else {
                      echo "class = 'sorting_asc'";
                  }
              }
              ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('uih.user_income', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                      <img src="<?php if($sortfield == "uih.user_income") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('user_income') ?>
                  </a>
              </th>
              <th>Referral chain</th>
              <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
              if (isset($sortfield) && $sortfield == 'uih.created_date') {
                  if ($sortby == 'asc') {
                      echo "class = 'sorting_desc'";
                  } else {
                      echo "class = 'sorting_asc'";
                  }
              }
              ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('uih.created_date', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                      <img src="<?php if($sortfield == "uih.created_date") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('created_date') ?>
                  </a>
              </th>

             
              <?php /* if($this->user_module['delete_module'] == 1){ ?> 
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
                      ?>
                      <tr <?php if ($i % 2 == 1) { ?>class="bgtitle" <?php } ?> >
                         
                          <td class=""><?php echo htmlspecialchars($row['name'].' ('.$row['email'].')', ENT_QUOTES, 'UTF-8') ?></td>
                          <td class=""><?=!empty($row['total_percentage'])?floatval($row['total_percentage']).'%':''?></td>
                          <td class=""><?php echo $row['fees'] ?></td>
                          <td class=""><?php echo $row['user_income'] ?></td>
                          <td>
                            <?php $chain = json_decode((string)($row['chain_json'] ?? ''), true); ?>
                            <?php if (is_array($chain)): ?>
                              Level <?= (int)$row['chain_level'] ?>
                              <details><summary>Show chain</summary>
                                <?php $names = array(); foreach ($chain as $person) $names[] = htmlspecialchars($person['name'], ENT_QUOTES, 'UTF-8'); ?>
                                <?= implode(' &rarr; ', $names) ?>
                              </details>
                            <?php else: ?>
                              Legacy income
                            <?php endif; ?>
                          </td>
                          <td class=""><?php echo $row['created_date'] ?></td>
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
