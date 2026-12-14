<?php
/*
  @Description: Admin list
  @Author: Amee Savaliya
  @Date: 3-3-2020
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
        <th width="42.5%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
          if (isset($sortfield) && $sortfield == 'from_time') {
            if ($sortby == 'asc') {
              echo "class = 'sorting_desc'";
            } else {
              echo "class = 'sorting_asc'";
            }
          }
          ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('from_time', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
          <img src="<?php if($sortfield == "from_time") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?= $this->lang->line('from_time') ?>
          </a>
        </th>

        <th width="42.5%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
          if (isset($sortfield) && $sortfield == 'to_time') {
            if ($sortby == 'asc') {
              echo "class = 'sorting_desc'";
            } else {
              echo "class = 'sorting_asc'";
            }
          }
          ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('to_time', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
            <img src="<?php if($sortfield == "to_time") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?= $this->lang->line('to_time') ?>
          </a>
        </th>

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

              <td class="hidden-xs hidden-sm reference_number"><?php echo date('h:i:A', strtotime($row['start_time'])) ?></td>
              <td class="hidden-xs hidden-sm "><?php echo date('h:i:A', strtotime($row['end_time'])) ?></td>
              <td class="text-left">
                <button type="button" class="btn btn-xs" title="<?php echo $this->lang->line('edit_record'); ?>"><a href="<?php echo $this->config->item('admin_base_url').'setting/edit_record/'.$row['id']; ?>"> <i class="fas fa-pencil-alt"></i></a></button>
                <!-- <button class="btn btn-xs" title="<?php echo $this->lang->line('delete_record'); ?>"  onclick="deletepopup1('<?php echo $row['id'] ?>', '<?php echo rawurlencode(ucfirst(strtolower($row['from_time']))) ?>', '<?= $path_comman ?>');"> <i class="fas fa-trash-alt"></i> </button> -->
                <input type="hidden" id="sortfield" name="sortfield" value="<?php if (isset($sortfield)) echo $sortfield; ?>" />
                <input type="hidden" id="sortby" name="sortby" value="<?php if (isset($sortby)) echo $sortby; ?>" />
              </td>
            </tr>
      <?php
          }
        } else { ?>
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
