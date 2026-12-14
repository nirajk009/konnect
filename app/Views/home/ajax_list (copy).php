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
$viewname = 'display_dashbord';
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
            <th width="5%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
            if (isset($sortfield) && $sortfield == 'm.status') {
                if ($sortby == 'asc') {
                    echo "class = 'sorting_desc'";
                } else {
                    echo "class = 'sorting_asc'";
                }
            }
            ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('m.status', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                        <?= $this->lang->line('common_label_status') ?>
                </a>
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
                        <?= $this->lang->line('plant_name_short') ?>
                </a>
            </th>
            <th width="30%" class="hidden-xs hidden-sm" data-filterable="false" role="columnheader" rowspan="1" colspan="1" aria-label="Engine version">
                <?= $this->lang->line('performance') ?>
            </th>
            <th width="10%" class="hidden-xs hidden-sm <?php
            if (isset($sortfield) && $sortfield == 'system_size') {
                if ($sortby == 'asc') {
                    echo "sorting_desc";
                } else {
                    echo "sorting_asc";
                }
            }
            ?> " data-filterable="false" role="columnheader" rowspan="1" colspan="1" aria-label="Engine version"><a href="javascript:void(0);" onclick="applysortfilte_contact('system_size', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                        <?= $this->lang->line('system_size') ?>
                </a></th>
            <th width="10%" class="hidden-xs hidden-sm <?php
            if (isset($sortfield) && $sortfield == 'install_date') {
                if ($sortby == 'asc') {
                    echo "sorting_desc";
                } else {
                    echo "sorting_asc";
                }
            }
            ?> " data-filterable="false" role="columnheader" rowspan="1" colspan="1" aria-label="Engine version"><a href="javascript:void(0);" onclick="applysortfilte_contact('install_date', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                        <?= $this->lang->line('install_date') ?>
                </a></th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (!empty($datalist) && count($datalist) > 0) {

            $i = !empty($this->router->uri->segments[4]) ? $this->router->uri->segments[4] + 1 : 1;
            foreach ($datalist as $row) {
                ?>
                <tr <?php if ($i % 2 == 1) { ?>class="bgtitle" <?php } ?> >

                    <?php
                    if (!empty($row['status']) && $row['status'] == 'NORM') {
                        $colorCode = '#2acb6e';
                    } elseif (!empty($row['status']) && $row['status'] == 'MEDIUM') {
                        $colorCode = '#ff7200';
                    }
                    ?>
                    <td><span style="border-radius: 50%;width: 16px; height: 16px; float: left; background: <?= $colorCode ?>; margin-right: 8px;"></td>

                    <td class="hidden-xs hidden-sm plant_name"><a href="<?= base_url('admin/plant_dashboard/' . $row['id']) ?>"><?php echo ucfirst($row['name']) ?></a></td>
                    <td class="custom-progess">
                        <a href="javascript:;" class="pop" data-container="body" data-toggle="popover3" data-placement="auto" data-original-title="">
                            <div class="progress">
                                <div class="progress-bar green" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="200" style="width:99%">
                                    <span>99%</span>
                                </div>
                            </div>
                        </a>
                        <div id="popover-wrapper" style="">
                            <div class="close">
                                <i class="fa fa-times" aria-hidden="true"></i> close
                            </div>
                            <div class="popover-content">
                                <div class="details-popup">
                                    <div class="popupTitle">Performance Ratio 99%</div>
                                    <div class="performance-ratio-details">
                                        <div class="generation-text">Month Generation</div>
                                        <div class="date-rang">Date Rang: 25 Jun 2018  11:52:20 IST  27 Jul 2018  11:52:20 IST</div>
                                        <div class="month-generation">
                                            <ul>
                                                <li>
                                                    <span>Month Generation</span>
                                                    <p>:</p>
                                                    <label>844</label>
                                                </li>
                                                <li>
                                                    <span>January</span>
                                                    <p>:</p>
                                                    <label>585</label>
                                                </li>
                                                <li>
                                                    <span>February</span>
                                                    <p>:</p>
                                                    <label>585</label>
                                                </li>
                                                <li>
                                                    <span>March</span>
                                                    <p>:</p>
                                                    <label>677</label>
                                                </li>
                                                <li>
                                                    <span>April</span>
                                                    <p>:</p>
                                                    <label>762</label>
                                                </li>
                                                <li>
                                                    <span>May</span>
                                                    <p>:</p>
                                                    <label>987</label>
                                                </li>
                                                <li>
                                                    <span>June</span>
                                                    <p>:</p>
                                                    <label>866</label>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="month-generation right">
                                            <ul>
                                                <li>
                                                    <span>July</span>
                                                    <p>:</p>
                                                    <label>844</label>
                                                </li>
                                                <li>
                                                    <span>August</span>
                                                    <p>:</p>
                                                    <label>585</label>
                                                </li>
                                                <li>
                                                    <span>September</span>
                                                    <p>:</p>
                                                    <label>585</label>
                                                </li>
                                                <li>
                                                    <span>October</span>
                                                    <p>:</p>
                                                    <label>677</label>
                                                </li>
                                                <li>
                                                    <span>November</span>
                                                    <p>:</p>
                                                    <label>762</label>
                                                </li>
                                                <li>
                                                    <span>December</span>
                                                    <p>:</p>
                                                    <label>987</label>
                                                </li>
                                                <li>
                                                    <span>June</span>
                                                    <p>:</p>
                                                    <label>866</label>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="hidden-xs hidden-sm "><?php echo (!empty($row['system_size']) ? $row['system_size'] : N_A) ?></td>
                    <td class="hidden-xs hidden-sm "><?php echo ((!empty($row['install_date']) && $row['install_date'] != '0000-00-00') ? date("d-m-Y", strtotime($row['install_date'])) : N_A) ?></td>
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
<input type="hidden" id="sortfield" name="sortfield" value="<?php if (isset($sortfield)) echo $sortfield; ?>" />
<input type="hidden" id="sortby" name="sortby" value="<?php if (isset($sortby)) echo $sortby; ?>" />
<div class="row dt-rb">
    <div class="col-sm-12">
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
