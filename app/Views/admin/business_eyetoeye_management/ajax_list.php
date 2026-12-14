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
$total_amount = 0;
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
			<th width="12%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
            if (isset($sortfield) && $sortfield == 'from_user_id') {
                if ($sortby == 'asc') {
                    echo "class = 'sorting_desc'";
                } else {
                    echo "class = 'sorting_asc'";
                }
            }
            ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('from_user_id', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
              <img src="<?php if($sortfield == "from_user_id") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('from_user_name')?>
                </a>
            </th>	
            <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
            if (isset($sortfield) && $sortfield == 'to_user_id') {
                if ($sortby == 'asc') {
                    echo "class = 'sorting_desc'";
                } else {
                    echo "class = 'sorting_asc'";
                }
            }
            ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('to_user_id', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
              <img src="<?php if($sortfield == "to_user_id") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('to_user_name')?>
                </a>
            </th>
			     <th width="12%" class="<?php
              if (isset($sortfield) && $sortfield == 'eye_to_eye_date') {
                  if ($sortby == 'asc') {
                      echo "sorting_desc";
                  } else {
                      echo "sorting_asc";
                  }
              }
              ?> " data-filterable="false" role="columnheader" rowspan="1" colspan="1" aria-label="Engine version"><a href="javascript:void(0);" onclick="applysortfilte_contact('eye_to_eye_date', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                <img src="<?php if($sortfield == "eye_to_eye_date") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('eye_to_eye_date')?>
                  </a>
              </th>
              <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
              if (isset($sortfield) && $sortfield == 'location') {
                  if ($sortby == 'asc') {
                      echo "class = 'sorting_desc'";
                  } else {
                      echo "class = 'sorting_asc'";
                  }
              }
              ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('location', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                  <img src="<?php if($sortfield == "location") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('location')?>
                  </a>
              </th>
				    <th width="19%" class="<?php
              if (isset($sortfield) && $sortfield == 'topic_of_discussion') {
                  if ($sortby == 'asc') {
                      echo "sorting_desc";
                  } else {
                      echo "sorting_asc";
                  }
              }
              ?> " data-filterable="false" role="columnheader" rowspan="1" colspan="1" aria-label="Engine version"><a href="javascript:void(0);" onclick="applysortfilte_contact('topic_of_discussion', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                   <img src="<?php if($sortfield == "topic_of_discussion") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('topic_of_discussion')?>
                  </a>
              </th>
              <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
              if (isset($sortfield) && $sortfield == 'email') {
                  if ($sortby == 'asc') {
                      echo "class = 'sorting_desc'";
                  } else {
                      echo "class = 'sorting_asc'";
                  }
              }
              ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('email', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                    <img src="<?php if($sortfield == "email") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('email')?>
                  </a>
              </th>


              <th width="12%" class="<?php
              if (isset($sortfield) && $sortfield == 'mobile') {
                  if ($sortby == 'asc') {
                      echo "sorting_desc";
                  } else {
                      echo "sorting_asc";
                  }
              }
              ?> " data-filterable="false" role="columnheader" rowspan="1" colspan="1" aria-label="Engine version"><a href="javascript:void(0);" onclick="applysortfilte_contact('mobile', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                   <img src="<?php if($sortfield == "mobile") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('mobile_number')?>
                  </a>
              </th>
              <th width="15%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
                if (isset($sortfield) && $sortfield == 'chapter_name') {
                    if ($sortby == 'asc') {
                        echo "class = 'sorting_desc'";
                    } else {
                        echo "class = 'sorting_asc'";
                    }
                }
                ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('chapter_name', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                  <img src="<?php if($sortfield == "chapter_name") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage">
                    <?php echo $this->lang->line('chapter_name')?>
                    </a>
                </th>
                <th>Status</th>
                <th>Reason</th>
              <?php /* if($this->business_transaction['change_status'] == 1){ ?>
                  <th width="7%" class="sorting_disabled" data-filterable="true" role="columnheader" rowspan="1" colspan="1" aria-label="CSS grade"><?php echo $this->lang->line('status')?></th>	

			        <?php } */ if($this->business_transaction['edit_module'] == 1 || $this->business_transaction['delete_module'] == 1){ ?> 
                  <th width="8%" class="sorting_disabled" data-filterable="true" role="columnheader" rowspan="1" colspan="1" aria-label="CSS grade"><?php echo $this->lang->line('common_label_action') ?></th>
              <?php } ?>
          </tr>
      </thead>
      <tbody>
          <?php
            
              if (!empty($datalist) && count($datalist) > 0) {

                  $i = !empty($this->router->uri->segments[4]) ? $this->router->uri->segments[4] + 1 : 1;
                  foreach ($datalist as $key => $row) {
                      $memberMeeting = (int) $row['member_meeting'] === 1;
                      $canEdit = !$memberMeeting && $this->business_transaction['edit_module'] == 1;
                      $approval = (int) $row['is_approved'];
                      $status = 'Pending';
                      if ($approval === 2) $status = $memberMeeting ? 'Accepted' : 'Approved';
                      if ($approval === 3) $status = $memberMeeting && !$row['responded_at'] ? 'Withdrawn' : 'Rejected';
                      ?>
          <tr id="eye_to_eye_row_<?php echo $row['id']; ?>" data-eye-to-eye-id="<?php echo $row['id']; ?>" <?php if ($i % 2 == 1) { ?>class="bgtitle" <?php } ?> >
              <td class="reference_number" title ="<?php echo ucwords($row['from_user_id']).' '.'( '.($row['from_user_number']).' )' ; ?>">
                    <?php if ($canEdit) { ?>
                      <a class="edit_link" href="<?php echo $this->config->item('admin_base_url').'business_eyetoeye_management/edit_record/'.$row['id']; ?>">
                    <?php } ?>
                      <?php echo esc(ucwords($row['from_user_id'])); ?><?php if ($canEdit) { ?></a><?php } ?></td>
						  <td class="" title ="<?php echo ucwords($row['to_user_id']).' '.'( '.($row['to_user_number']).' )' ; ?>"><?php echo ucwords($row['to_user_id']) ?></td>
                          <td><?php echo date('d-m-Y', strtotime($row['eye_to_eye_date'])); ?>
                            <?php if ($row['meeting_time'] !== null) { ?><br><small><?php echo esc(substr($row['meeting_time'], 0, 5)); ?> IST</small><?php } ?>
                          </td>
						  <td><?php echo esc($row['location'] ?? ''); ?></td>
                          <td><?php if ($row['meeting_title']) { ?><strong><?php echo esc($row['meeting_title']); ?></strong><br><?php } ?>
                            <?php echo esc($row['topic_of_discussion'] ?? ''); ?>
                          </td>
						  <td class=""><?php echo $row['email'] ?></td>
						  <td class=""><?php echo $row['mobile'] ?></td>
						   <td class=""><?php echo $row['chapter_name']; ?></td>
               <td><?php echo esc($status); ?></td>
               <?php
                    $reason = trim((string) $row['reason']);
                    $short_reason = mb_strlen($reason) > 30 ? mb_substr($reason, 0, 30).'...' : $reason;
               ?>
               <td title="<?php echo htmlspecialchars($reason, ENT_QUOTES, 'UTF-8'); ?>" style="white-space: nowrap;">
                    <?php echo htmlspecialchars($short_reason, ENT_QUOTES, 'UTF-8'); ?>
               </td>
              <?php /* if($this->business_transaction['change_status'] == 1) { ?>           
    						  <td class="">
    							    <input type="checkbox" class="record_status" data-value="<?php echo $row['id']; ?>" value="<?php echo $row["status"]; ?>" id="status_<?php echo $key; ?>" data-switch="teal" <?php  if($row["status"] == 1) echo "checked";; ?>/>
                      <label for="status_<?php echo $key; ?>" data-on-label="" data-off-label=""></label>
    						  </td>
              <?php } */
               if($this->business_transaction['edit_module'] == 1 || $this->business_transaction['delete_module'] == 1){ ?> 
                    <td class="text-left">
                      <?php if ($memberMeeting) { ?>
                        <span class="text-muted">Read only</span>
                      <?php } else { ?>

                      <?php if($this->business_transaction['edit_module'] == 1) { ?>

                        <button type="button" class="btn btn-xs" title="<?php echo $this->lang->line('edit_record'); ?>"><a href="<?php echo $this->config->item('admin_base_url').'business_eyetoeye_management/edit_record/'.$row['id']; ?>"> <i class="fas fa-pencil-alt"></i></a></button>

                      <?php } if($this->business_transaction['delete_module'] == 1) { ?>

                        <button type="button" class="btn btn-xs" title="<?php echo $this->lang->line('delete_record'); ?>" onclick="deleteEyeToEyeConfirm('<?php echo $row['id'] ?>', '<?= $path_comman ?>');"> <i class="fas fa-trash-alt"></i></button>

                      <?php } } ?>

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
