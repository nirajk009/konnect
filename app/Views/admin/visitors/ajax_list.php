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
          <tr>
		  <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
              if (isset($sortfield) && $sortfield == 'first_name') {
                  if ($sortby == 'asc') {
                      echo "class = 'sorting_desc'";
                  } else {
                      echo "class = 'sorting_asc'";
                  }
              }
              ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('first_name', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                  <img src="<?php if($sortfield == "first_name") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('visitors_name')?>
                  </a>
              </th>
			 <th width="12.5%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
              if (isset($sortfield) && $sortfield == 'created_by') {
                  if ($sortby == 'asc') {
                      echo "class = 'sorting_desc'";
                  } else {
                      echo "class = 'sorting_asc'";
                  }
              }
              ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('created_by', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                 <img src="<?php if($sortfield == "created_by") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('visitors_created_by')?>
                  </a>
              </th>	
              <th width="15%" class="<?php
              if (isset($sortfield) && $sortfield == 'profession') {
                  if ($sortby == 'asc') {
                      echo "sorting_desc";
                  } else {
                      echo "sorting_asc";
                  }
              }
              ?> " data-filterable="false" role="columnheader" rowspan="1" colspan="1" aria-label="Engine version"><a href="javascript:void(0);" onclick="applysortfilte_contact('profession', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')"><img src="<?php if($sortfield == "profession") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('visitors_company_name')?></a>
              </th>

              <th width="12.5%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
              if (isset($sortfield) && $sortfield == 'speciality') {
                  if ($sortby == 'asc') {
                      echo "class = 'sorting_desc'";
                  } else {
                      echo "class = 'sorting_asc'";
                  }
              }
              ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('speciality', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                  <img src="<?php if($sortfield == "speciality") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('visitors_category')?>
                  </a>
              </th>

              <th width="17.5%" class="<?php
              if (isset($sortfield) && $sortfield == 'email') {
                  if ($sortby == 'asc') {
                      echo "sorting_desc";
                  } else {
                      echo "sorting_asc";
                  }
              }
              ?> " data-filterable="false" role="columnheader" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('email', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                <img src="<?php if($sortfield == "email") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('visitors_email')?>
                  </a>
              </th>
              <th width="15%" class="<?php
              if (isset($sortfield) && $sortfield == 'mobile_primary') {
                  if ($sortby == 'asc') {
                      echo "sorting_desc";
                  } else {
                      echo "sorting_asc";
                  }
              }
              ?> " data-filterable="false" role="columnheader" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('mobile_primary', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                  <img src="<?php if($sortfield == "mobile_primary") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('visitors_mobile')?>
                  </a>
              </th>
             
              <th>Seat Application</th>
              <th>Event or Workshop</th>
              <th>Guest Request</th>
              <?php if($this->visitors['change_status'] == 1){ ?>
			          <th width="7%" class="sorting_disabled" data-filterable="true" role="columnheader" rowspan="1" colspan="1" aria-label="CSS grade"><?php echo $this->lang->line('status')?></th>
              <?php } ?>

              <?php if($this->visitors['edit_module'] == 1 || $this->visitors['delete_module'] == 1){ ?>
                <th width="8%" class="sorting_disabled" data-filterable="true" role="columnheader" rowspan="1" colspan="1" aria-label="CSS grade"><?php echo $this->lang->line('common_label_action') ?></th>
              <?php } ?>
          </tr>
      </thead>
      <tbody>
          <?php
              if (!empty($datalist) && count($datalist) > 0) {
                  $i = !empty($this->router->uri->segments[4]) ? $this->router->uri->segments[4] + 1 : 1;
                  foreach ($datalist as $key => $row) {
                      ?>
                      <tr id="visitor_row_<?php echo $row['id']; ?>" data-visitor-id="<?php echo $row['id']; ?>" <?php if ($i % 2 == 1) { ?>class="bgtitle" <?php } ?> >
                          <td class="reference_number">

                            <?php if($this->visitors['edit_module'] == 1){ ?>
                              <a class="edit_link" href="<?php echo $this->config->item('admin_base_url').'visitors/edit_record/'.$row['id']; ?>">
                            <?php } ?>
                            
                            <?= esc(trim($row['first_name'].' '.$row['last_name'])) ?>
                            
                              </a>
                          </td>
					                <td class="" title ="<?php echo ucwords($row['created_by']).' '.'( '.($row['from_user_number']).' )' ; ?>"><?php echo ucwords($row['created_by']) ?></td>
                          <td><?= esc($row['profession'] ?? '') ?></td>
                          <td><?= esc($row['speciality'] ?? '') ?></td>
                          <td><?= esc($row['email'] ?? '') ?></td>
                          <td><?= esc($row['mobile_primary'] ?? '') ?></td>
                          <td><?php echo !empty($row['has_seat_application']) ? 'Applied' : 'No'; ?></td>
                          <td><?= esc($row['event_title'] ?: '—') ?>
                            <?php if ($row['activity_type']): ?><br><small><?= esc(ucfirst($row['activity_type'])) ?></small><?php endif ?>
                          </td>
                          <td><?= esc($row['request_status'] ? ucfirst($row['request_status']) : '—') ?></td>
                          <?php if($this->visitors['change_status'] == 1){ ?>
  						              <td class="">
                						    <input type="checkbox" class="record_status" data-value="<?php echo $row['id']; ?>" value="<?php echo $row["status"]; ?>" id="status_<?php echo $key; ?>" data-switch="teal" <?php  if($row["status"] == 1) echo "checked";; ?>/>
              						       <label for="status_<?php echo $key; ?>" data-on-label="" data-off-label=""></label>
                  		      </td>
                          <?php } ?>

                          <?php if($this->visitors['edit_module'] == 1 || $this->visitors['delete_module'] == 1){ ?>
                            <td class="text-left">
                              <?php if($this->visitors['edit_module'] == 1){ ?>
                                <button type="button" class="btn btn-xs" title="<?php echo $this->lang->line('edit_record'); ?>"><a href="<?php echo $this->config->item('admin_base_url').'visitors/edit_record/'.$row['id']; ?>"> <i class="fas fa-pencil-alt"></i></a></button>
                              <?php } if($this->visitors['delete_module'] == 1) { ?>
                                <button type="button" class="btn btn-xs" title="<?php echo $this->lang->line('delete_record'); ?>" onclick="deleteVisitorConfirm('<?php echo $row['id'] ?>', '<?= $path_comman ?>');"> <i class="fas fa-trash-alt"></i></button>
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
