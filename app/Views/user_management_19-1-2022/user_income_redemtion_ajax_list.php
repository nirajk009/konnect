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
$path_comman = $this->config->item('admin_base_url') . $viewname . '/user_income_redemtion_history/'.$this->uri->segment(4);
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
$uri_segment = $this->uri->segment(3);
?>
<div class="table table-responsive table-bordered user_management1">
  <table class="table m-0">
    <thead>
    <tr role="row">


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
              if (isset($sortfield) && $sortfield == 'paid_amount') {
                  if ($sortby == 'asc') {
                      echo "class = 'sorting_desc'";
                  } else {
                      echo "class = 'sorting_asc'";
                  }
              }
              ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('paid_amount', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                      <img src="<?php if($sortfield == "paid_amount") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('amount') ?>
                  </a>
              </th>
              <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
              if (isset($sortfield) && $sortfield == 'month') {
                  if ($sortby == 'asc') {
                      echo "class = 'sorting_desc'";
                  } else {
                      echo "class = 'sorting_asc'";
                  }
              }
              ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('month', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                      <img src="<?php if($sortfield == "month") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('month') ?>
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
                      <img src="<?php if($sortfield == "year") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('year') ?>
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

     
    </tr>
  </thead>
  <tbody>

<?php

if (!empty($datalist) && count($datalist) > 0) {

$i = !empty($this->router->uri->segments[4]) ? $this->router->uri->segments[4] + 1 : 1;
foreach ($datalist as $key => $row) {
?>
    <tr <?php if ($i % 2 == 1) { ?>class="bgtitle" <?php } ?> >

        <td class=""><?php echo $row['user_name'] ?></td>
                          <td class=""><?php echo $row['paid_amount'] ?></td>
                          <td class=""><?php echo $row['month'] ?></td>
                          <td class=""><?php echo $row['year'] ?></td>
                          <td class=""><?php echo $row['created_date'] ?></td>

     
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
