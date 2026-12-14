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
if (isset($sortby) && $sortby == 'asc') {
    $sorttypepass = 'desc';
} else {
    $sorttypepass = 'asc';
}
?>
<div class="content-page">
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row m-t-50">
                <div class="col-lg-12">
                    <div class="demo-box">
                        <h4 class="m-t-0 header-title"><b>Country Management</b></h4>
                        <div class="table table-responsive table-bordered">
                            <table class="table m-0">
                                <thead>
								<tr role="row">
									
									<th width="30%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
									if (isset($sortfield) && $sortfield == 'area_name') {
										if ($sortby == 'asc') {
											echo "class = 'sorting_desc'";
										} else {
											echo "class = 'sorting_asc'";
										}
									}
									?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('area_name', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
												<?= $this->lang->line('area_name') ?>
										</a></th>
									<th width="30%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
									if (isset($sortfield) && $sortfield == 'area_code') {
										if ($sortby == 'asc') {
											echo "class = 'sorting_desc'";
										} else {
											echo "class = 'sorting_asc'";
										}
									}
									?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('area_code', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
												<?= $this->lang->line('area_code') ?>
										</a></th>



									<th width="10%" class="hidden-xs hidden-sm sorting_disabled" data-filterable="true" role="columnheader" rowspan="1" colspan="1" aria-label="CSS grade"><?php echo $this->lang->line('common_label_action') ?></th>
								</tr>
							</thead>
							<tbody>
        <?php

        if (!empty($datalist) && count($datalist) > 0) {

            $i = !empty($this->router->uri->segments[4]) ? $this->router->uri->segments[4] + 1 : 1;
            foreach ($datalist as $row) {
                ?>
                <tr <?php if ($i % 2 == 1) { ?>class="bgtitle" <?php } ?> >
                   
                    <td class="hidden-xs hidden-sm "><?php echo $row['area_name'] ?></td>
                    <td class="hidden-xs hidden-sm "><?php echo $row['area_code'] ?></td>
                    <td class="text-left">
                        <?php if (!empty($row['status']) && $row['status'] == 1) { ?>
                            <a class="btn btn-xs btn-success" title="<?php echo $this->lang->line('publish_record'); ?>" href="javascript:void(0)" onclick="return status_change('0',<?= $row['id'] ?>, '<?= $path_comman ?>')"><i class="fa fa-check"></i>
                            </a>
                        <?php } else { ?>
                            <a class="btn btn-xs btn-warning" title="<?php echo $this->lang->line('unpublish_record'); ?>" href="javascript:void(0)" onclick="return status_change('1',<?= $row['id'] ?>, '<?= $path_comman ?>')"> 
                                <i class="fa fa-ban"></i>
                            </a>
                        <?php } ?>
                        <a class="btn btn-xs btn-primary" href="<?= $this->config->item('admin_base_url') . $viewname; ?>/edit_record/<?= $row['id'] ?>" title="<?php echo $this->lang->line('edit_record'); ?>"><i class="fa fa-pencil"></i></a>
                        <button class="btn btn-xs btn-danger" title="<?php echo $this->lang->line('delete_record_get'); ?>"  onclick="deletepopup1('<?php echo $row['id'] ?>', '<?php echo rawurlencode(ucfirst(strtolower($row['area_name']))) ?>', '<?= $path_comman ?>');"> <i class="fa fa-times"></i> </button>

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
