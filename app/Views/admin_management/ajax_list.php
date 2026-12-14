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

<table class="table table-bordered table-striped">
    <thead>
        <tr role="row">
            <th width="5%" class="sorting_disabled text-center" role="columnheader" rowspan="1" colspan="1" aria-label="">
                <div class="">
                    <input type="checkbox" class="selecctall" id="selecctall">
                </div>
            </th>
            <th width="20%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
            if (isset($sortfield) && $sortfield == 'name') {
                if ($sortby == 'asc') {
                    echo "class = 'sorting_desc'";
                } else {
                    echo "class = 'sorting_asc'";
                }
            }
            ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('name', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                        <?= $this->lang->line('common_label_name') ?>
                </a></th>


            <th width="20%" class="<?php
            if (isset($sortfield) && $sortfield == 'email') {
                if ($sortby == 'asc') {
                    echo "sorting_desc";
                } else {
                    echo "sorting_asc";
                }
            }
            ?> " data-filterable="false" role="columnheader" rowspan="1" colspan="1" aria-label="Engine version"><a href="javascript:void(0);" onclick="applysortfilte_contact('email', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                        <?= $this->lang->line('common_label_email') ?>
                </a></th>
            <th width="20%" class="<?php
            if (isset($sortfield) && $sortfield == 'mobile') {
                if ($sortby == 'asc') {
                    echo "sorting_desc";
                } else {
                    echo "sorting_asc";
                }
            }
            ?> " data-filterable="false" role="columnheader" rowspan="1" colspan="1" aria-label="Engine version"><a href="javascript:void(0);" onclick="applysortfilte_contact('mobile', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                        <?= $this->lang->line('common_label_mobile') ?>
                </a></th>


            <th width="10%" class="sorting_disabled" data-filterable="true" role="columnheader" rowspan="1" colspan="1" aria-label="CSS grade"><?php echo $this->lang->line('common_label_action') ?></th>
        </tr>
    </thead>
    <tbody>
         <?php
    if (!empty($datalist) && count($datalist) > 0) {

        $i = !empty($this->router->uri->segments[4]) ? $this->router->uri->segments[4] + 1 : 1;
        foreach ($datalist as $row) {
            ?>
            <tr <?php if ($i % 2 == 1) { ?>class="bgtitle" <?php } ?> >
                <td class="text-center"><div class="" style="position: relative;">
                        <?php if ($admin_session['id'] != $row['id']) {
                            ?>
                            <input type="checkbox" class="checkbox1 mycheckbox" name="check[]" value="<?php echo $row['id'] ?>">
                        <?php } ?>
                    </div></td>
                <td class=""><?php echo ucfirst($row['name']) ?></td>               
                <td class=""><?php echo $row['email'] ?></td>
                <td class=""><?php echo $row['mobile'] ?></td>
                <td class="text-left">
                    <?php if (!empty($row['status']) && $row['status'] == 1 && $admin_session['id'] != $row['id']) { ?>
                        <a class="btn btn-xs btn-success" title="<?php echo $this->lang->line('publish_record'); ?>" href="javascript:void(0)" onclick="return status_change('0',<?= $row['id'] ?>, '<?= $path_comman ?>')"><i class="fa fa-check"></i>
                        </a>
                    <?php } else if ($admin_session['id'] != $row['id']) { ?>
                        <a class="btn btn-xs btn-warning" title="<?php echo $this->lang->line('unpublish_record'); ?>" href="javascript:void(0)" onclick="return status_change('1',<?= $row['id'] ?>, '<?= $path_comman ?>')"> 
                            <i class="fa fa-ban"></i>
                        </a>
                    <?php } ?>
                    <a class="btn btn-xs btn-primary" href="<?= $this->config->item('admin_base_url') . $viewname; ?>/edit_record/<?= $row['id'] ?>" title="<?php echo $this->lang->line('edit_record'); ?>"><i class="fa fa-pencil"></i></a>
                    <?php if ($admin_session['id'] != $row['id']) {
                        ?>
                        <button class="btn btn-xs btn-danger" title="<?php echo $this->lang->line('delete_record'); ?>"  onclick="deletepopup1('<?php echo $row['id'] ?>', '<?php echo rawurlencode(ucfirst(strtolower($row['name']))) ?>', '<?= $path_comman ?>');"> <i class="fa fa-times"></i> </button>
                    <?php } ?>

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
