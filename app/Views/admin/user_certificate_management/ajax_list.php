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
$username_sort_image = empty($username_sort) ? $org_image_name : ($username_sort == 'asc' ? 'table-dis-up-icn.png' : 'table-dis-down-icn.png');
$title_sort_image = empty($title_sort) ? $org_image_name : ($title_sort == 'asc' ? 'table-dis-up-icn.png' : 'table-dis-down-icn.png');
$month_sort_image = empty($month_sort) ? $org_image_name : ($month_sort == 'asc' ? 'table-dis-up-icn.png' : 'table-dis-down-icn.png');
$year_sort_image = empty($year_sort) ? $org_image_name : ($year_sort == 'asc' ? 'table-dis-up-icn.png' : 'table-dis-down-icn.png');
?>
<div class="table table-responsive table-bordered">
  <table class="table m-0">
      <thead>
          <tr>

            <th width="21%" data-direction="desc" data-sortable="true" data-filterable="true" class="<?php echo !empty($username_sort) ? 'sorting_'.$username_sort : ''; ?>" role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1"><a href="javascript:void(0);" onclick="applyCertificateColumnSort('username')">
                  <img src="<?php echo $icon_path.$username_sort_image; ?>" class="sortimage"> <?php echo $this->lang->line('user_name')?>
                </a>
            </th>

              <th width="21%" data-direction="desc" data-sortable="true" data-filterable="true" class="<?php echo !empty($title_sort) ? 'sorting_'.$title_sort : ''; ?>" role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1"><a href="javascript:void(0);" onclick="applyCertificateColumnSort('title')">
                      <img src="<?php echo $icon_path.$title_sort_image; ?>" class="sortimage"> <?php echo $this->lang->line('certificate_name')?>
                  </a>
              </th>
           
              <th width="21%" data-direction="desc" data-sortable="true" data-filterable="true" class="<?php echo !empty($month_sort) ? 'sorting_'.$month_sort : ''; ?>" role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1"><a href="javascript:void(0);" onclick="applyCertificateColumnSort('month')">
                    <img src="<?php echo $icon_path.$month_sort_image; ?>" class="sortimage"> <?php echo $this->lang->line('month')?>
                  </a>
              </th>


              <th width="21%" data-direction="desc" data-sortable="true" data-filterable="true" class="<?php echo !empty($year_sort) ? 'sorting_'.$year_sort : ''; ?>" role="columnheader" rowspan="1" colspan="1"><a href="javascript:void(0);" onclick="applyCertificateColumnSort('year')">
                      <img src="<?php echo $icon_path.$year_sort_image; ?>" class="sortimage"> <?php echo $this->lang->line('year')?>
                  </a>
              </th>

              <?php if($this->certificate['change_status'] == 1){ ?>
                <th width="8%" class="sorting_disabled" data-filterable="true" role="columnheader" rowspan="1" colspan="1" aria-label="CSS grade"><?php echo $this->lang->line('status')?></th>	
			        <?php } if($this->certificate['edit_module'] == 1 || $this->certificate['delete_module'] == 1){ ?>
                <th width="8%" class="sorting_disabled" data-filterable="true" role="columnheader" rowspan="1" colspan="1" aria-label="CSS grade"><?php echo $this->lang->line('common_label_action') ?></th>
              <?php } ?>
          </tr>
      </thead>
      <tbody>
          <?php
            $month = array(
              1=>"January",
              2=>"February",
              3=>"March",
              4=>"April",
              5=>"May",
              6=>"June",
              7=>"July",
              8=>"August",
              9=>"Septmber",
              10=>"Octomber",
              11=>"November",
              12=>"December"
            );
              if (!empty($datalist) && count($datalist) > 0) {

                  $i = !empty($this->router->uri->segments[4]) ? $this->router->uri->segments[4] + 1 : 1;
                  foreach ($datalist as $key => $row) {
                      ?>
                      <tr id="certificate_row_<?php echo $row['id']; ?>" <?php if ($i % 2 == 1) { ?>class="bgtitle" <?php } ?> >
                          <td class="reference_number" title ="<?php echo ucwords($row['username']).' '.'( '.($row['from_user_number']).' )' ; ?>">
                            <?php if($this->certificate['edit_module'] == 1) { ?>
                              <a class="edit_link" href="<?php echo $this->config->item('admin_base_url').'user_certificate_management/edit_record/'.$row['id']; ?>">
                            <?php } ?>
                            <?php echo ucwords($row['username']); ?></a>
                          </td>
                          <td class=""><?php echo ucfirst($row['title']) ?></td>
                          <td class=""><?php echo $month[$row['month']]; ?></td>
                          <td class=""><?php echo $row['year']; ?></td>

                          <?php if($this->certificate['change_status'] == 1){ ?>
              						  <td class="">
              							<input type="checkbox" class="record_status" data-value="<?php echo $row['id']; ?>" value="<?php echo $row["status"]; ?>" id="status_<?php echo $key; ?>" data-switch="teal" <?php  if($row["status"] == 1) echo "checked";; ?>/>
                                           <label for="status_<?php echo $key; ?>" data-on-label="" data-off-label=""></label>
              						  </td>

                          <?php } if($this->certificate['edit_module'] == 1 || $this->certificate['delete_module'] == 1){ ?>

                            <td class="text-left">
                              <?php if($this->certificate['edit_module'] == 1) { ?>

                                <button type="button" class="btn btn-xs" title="<?php echo $this->lang->line('edit_record'); ?>"><a href="<?php echo $this->config->item('admin_base_url').'user_certificate_management/edit_record/'.$row['id']; ?>"> <i class="fas fa-pencil-alt"></i></a></button>

                              <?php } if($this->certificate['delete_module'] == 1) { ?>
                                <button type="button" class="btn btn-xs" title="<?php echo $this->lang->line('delete_record'); ?>" onclick="deleteCertificateConfirm('<?php echo $row['id'] ?>', '<?= $path_comman ?>');"> <i class="fas fa-trash-alt"></i></button>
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
<input type="hidden" id="username_sort" value="<?php echo !empty($username_sort) ? $username_sort : ''; ?>">
<input type="hidden" id="title_sort" value="<?php echo !empty($title_sort) ? $title_sort : ''; ?>">
<input type="hidden" id="month_sort" value="<?php echo !empty($month_sort) ? $month_sort : ''; ?>">
<input type="hidden" id="year_sort" value="<?php echo !empty($year_sort) ? $year_sort : ''; ?>">
<input type="hidden" id="sort_priority" value="<?php echo !empty($sort_priority) ? $sort_priority : ''; ?>">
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
