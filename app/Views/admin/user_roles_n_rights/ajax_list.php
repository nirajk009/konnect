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
        <table class="table m-0 ">
            <thead>
			<tr role="row">
                				 
                <th width="90%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
				if (isset($sortfield) && $sortfield == 'ur.name') {
					if ($sortby == 'asc') {
						echo "class = 'sorting_desc'";
					} else {
						echo "class = 'sorting_asc'";
					}
				}
				?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('ur.name', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
						<img src="<?php if($sortfield == "ur.name") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> User Role Type
					</a>
                </th>        

               <!-- <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
                if (isset($sortfield) && $sortfield == 'module_name') {
                    if ($sortby == 'asc') {
                        echo "class = 'sorting_desc'";
                    } else {
                        echo "class = 'sorting_asc'";
                    }
                }
                ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('module_name', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                        <img src="<?php if($sortfield == "module_name") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> Module Name
                </a></th>

                <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
                if (isset($sortfield) && $sortfield == 'list_module') {
                    if ($sortby == 'asc') {
                        echo "class = 'sorting_desc'";
                    } else {
                        echo "class = 'sorting_asc'";
                    }
                }
                ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('list_module', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                        <img src="<?php if($sortfield == "list_module") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> Listing Module
                    </a></th>
                <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
                if (isset($sortfield) && $sortfield == 'view_module') {
                    if ($sortby == 'asc') {
                        echo "class = 'sorting_desc'";
                    } else {
                        echo "class = 'sorting_asc'";
                    }
                }
                ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('view_module', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                        <img src="<?php if($sortfield == "view_module") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> View Module
                    </a></th>
                <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
                if (isset($sortfield) && $sortfield == 'add_module') {
                    if ($sortby == 'asc') {
                        echo "class = 'sorting_desc'";
                    } else {
                        echo "class = 'sorting_asc'";
                    }
                }
                ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('add_module', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                        <img src="<?php if($sortfield == "add_module") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> Add Module
                    </a></th>
                <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
                if (isset($sortfield) && $sortfield == 'edit_module') {
                    if ($sortby == 'asc') {
                        echo "class = 'sorting_desc'";
                    } else {
                        echo "class = 'sorting_asc'";
                    }
                }
                ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('edit_module', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                        <img src="<?php if($sortfield == "edit_module") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> Edit Module
                    </a></th>
                <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
                if (isset($sortfield) && $sortfield == 'delete_module') {
                    if ($sortby == 'asc') {
                        echo "class = 'sorting_desc'";
                    } else {
                        echo "class = 'sorting_asc'";
                    }
                }
                ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('delete_module', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                        <img src="<?php if($sortfield == "delete_module") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> Delete Module
                    </a></th> 
                <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
                if (isset($sortfield) && $sortfield == 'change_status') {
                    if ($sortby == 'asc') {
                        echo "class = 'sorting_desc'";
                    } else {
                        echo "class = 'sorting_asc'";
                    }
                }
                ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('change_status', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                        <img src="<?php if($sortfield == "change_status") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> Change Status Module
                    </a></th>     -->                  

				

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

                    <td class="hidden-xs hidden-sm reference_number"><a href="<?php echo $this->config->item('admin_base_url').'user_roles_n_rights/edit_record/'.$row['id']; ?>"><?php echo ucfirst($row['user_role']) ?></a></td>
                   <!-- <td class="hidden-xs hidden-sm"><?php echo $row['module_name'] ?></td>
                    <td class="hidden-xs hidden-sm"><?php if($row['list_module'] == '1') echo "Yes"; else echo "No" ?></td>
                    <td class="hidden-xs hidden-sm"><?php if($row['view_module'] == '1') echo "Yes"; else echo "No" ?></td>
                    <td class="hidden-xs hidden-sm"><?php if($row['add_module'] == '1') echo "Yes"; else echo "No" ?></td>
                    <td class="hidden-xs hidden-sm"><?php if($row['edit_module'] == '1') echo "Yes"; else echo "No" ?></td>
                    <td class="hidden-xs hidden-sm"><?php if($row['delete_module'] == '1') echo "Yes"; else echo "No" ?></td>
                    <td class="hidden-xs hidden-sm"><?php if($row['change_status'] == '1') echo "Yes"; else echo "No" ?></td> -->
                    
					<td class="text-left">
                        <button type="button" class="btn btn-xs" title="<?php echo $this->lang->line('edit_record'); ?>"><a href="<?php echo $this->config->item('admin_base_url').'user_roles_n_rights/edit_record/'.$row['id']; ?>"> <i class="fas fa-pencil-alt"></i></a></button>
                        
						<button class="btn btn-xs " title="<?php echo $this->lang->line('delete_record'); ?>"  onclick="deletepopup1('<?php echo $row['id'] ?>', '<?php echo rawurlencode(ucfirst(strtolower($row['user_role']))) ?>', '<?= $path_comman ?>');"> <i class="fas fa-trash-alt"></i> </button>
                        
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
