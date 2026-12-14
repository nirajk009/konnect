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
$membershipAccess = new \App\Libraries\MemberPlanAccess();
$membershipLabels = array(
    'active' => 'Active',
    'expired' => 'Expired',
    'inactive_account' => 'Inactive',
    'no_plan' => 'No plan selected',
);
?>

<style>
  .user-action-cell {
    min-width: 160px;
    vertical-align: middle;
  }
  .view-membership-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 5px 12px;
    font-size: 12px;
    font-weight: 500;
    line-height: 1.3;
    border-radius: 4px;
    white-space: nowrap;
    margin-bottom: 8px;
    width: 100%;
    box-shadow: 0 2px 4px rgba(2, 132, 199, 0.2);
    transition: all 0.2s ease;
  }
  .view-membership-btn:hover {
    box-shadow: 0 4px 8px rgba(2, 132, 199, 0.35);
    transform: translateY(-1px);
  }
  .action-btn-group {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 4px;
    width: 100%;
  }
  .action-icon-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 5px;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    color: #475569;
    font-size: 13px;
    transition: all 0.2s ease;
    cursor: pointer;
    padding: 0;
    text-decoration: none;
  }
  .action-icon-btn:hover, .action-icon-btn:focus {
    transform: translateY(-2px);
    box-shadow: 0 2px 6px rgba(0,0,0,0.12);
  }
  .action-icon-btn.btn-edit:hover {
    background: #eff6ff;
    color: #2563eb;
    border-color: #93c5fd;
  }
  .action-icon-btn.btn-delete:hover {
    background: #fef2f2;
    color: #dc2626;
    border-color: #fca5a5;
  }
  .action-icon-btn.btn-dash:hover {
    background: #faf5ff;
    color: #7c3aed;
    border-color: #c4b5fd;
  }
  .action-icon-btn.btn-view:hover {
    background: #ecfdf5;
    color: #059669;
    border-color: #6ee7b7;
  }
</style>

<div class="table table-responsive table-bordered user_management">
  <table class="table m-0">
      <thead>
          <tr>
            <th width="10%" <?php
            if (isset($sortfield) && $sortfield == 'image') {
                if ($sortby == 'asc') {
                    echo "class = 'sorting_desc'";
                } else {
                    echo "class = 'sorting_asc'";
                }
            }
            ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending">
                <?php echo $this->lang->line('image') ?>
            </th>
            <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
            if (isset($sortfield) && $sortfield == 'unique_code') {
                if ($sortby == 'asc') {
                    echo "class = 'sorting_desc'";
                } else {
                    echo "class = 'sorting_asc'";
                }
            }
            ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('unique_code', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                    <img src="<?php if($sortfield == "unique_code") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('unique_code') ?>
                </a>
            </th>
            <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
            if (isset($sortfield) && $sortfield == 'first_name') {
                if ($sortby == 'asc') {
                    echo "class = 'sorting_desc'";
                } else {
                    echo "class = 'sorting_asc'";
                }
            }
            ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('first_name', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                    <img src="<?php if($sortfield == "first_name") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('name') ?>
                </a>
            </th>

            <th width="8%" class="<?php
            if (isset($sortfield) && $sortfield == 'user_type') {
                if ($sortby == 'asc') {
                    echo "sorting_desc";
                } else {
                    echo "sorting_asc";
                }
            }
            ?> " data-filterable="false" role="columnheader" rowspan="1" colspan="1" aria-label="Engine version"><a href="javascript:void(0);" onclick="applysortfilte_contact('user_type', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                  <img src="<?php if($sortfield == "user_type") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('role_type') ?>
              </a>
            </th>

            <th width="12%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
            if (isset($sortfield) && $sortfield == 'chapter_name') {
                if ($sortby == 'asc') {
                    echo "class = 'sorting_desc'";
                } else {
                    echo "class = 'sorting_asc'";
                }
            }
            ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('chapter_name', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                    <img src="<?php if($sortfield == "chapter_name") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('chapter_name') ?>
                </a>
            </th>

            <th width="15%" class="<?php
            if (isset($sortfield) && $sortfield == 'forum_name') {
                if ($sortby == 'asc') {
                    echo "sorting_desc";
                } else {
                    echo "sorting_asc";
                }
            }
            ?> " data-filterable="false" role="columnheader" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('forum_name', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                    <img src="<?php if($sortfield == "forum_name") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('forum_name') ?>
                </a>
            </th>

            <th width="15%" class="<?php
            if (isset($sortfield) && $sortfield == 'email') {
                if ($sortby == 'asc') {
                    echo "sorting_desc";
                } else {
                    echo "sorting_asc";
                }
            }
            ?> " data-filterable="false" role="columnheader" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('email', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                    <img src="<?php if($sortfield == "email") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('email') ?>
                </a>
            </th>
            <th width="10%" class="<?php
            if (isset($sortfield) && $sortfield == 'mobile_primary') {
                if ($sortby == 'asc') {
                    echo "sorting_desc";
                } else {
                    echo "sorting_asc";
                }
            }
            ?> " data-filterable="false" role="columnheader" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('mobile_primary', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                    <img src="<?php if($sortfield == "mobile_primary") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('mobile_number') ?>
                </a>
            </th>
             <th width="10%" class="<?php
            if (isset($sortfield) && $sortfield == 'city_name') {
                if ($sortby == 'asc') {
                    echo "sorting_desc";
                } else {
                    echo "sorting_asc";
                }
            }
            ?> " data-filterable="false" role="columnheader" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('city_name', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                    <img src="<?php if($sortfield == "city_name") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('city_name') ?>
                </a>
            </th>

            <th width="8%" class="<?php
            if (isset($sortfield) && $sortfield == 'parent_user') {
                if ($sortby == 'asc') {
                    echo "sorting_desc";
                } else {
                    echo "sorting_asc";
                }
            }
            ?> " data-filterable="false" role="columnheader" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('parent_user', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                    <img src="<?php if($sortfield == "parent_user") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('parent_user') ?>
                </a>
            </th>

            <?php if($this->user_module['change_status'] == 1) { ?>
			            <th width="5%" class="<?php
            if (isset($sortfield) && $sortfield == 'status') {
                if ($sortby == 'asc') {
                    echo "sorting_desc";
                } else {
                    echo "sorting_asc";
                }
            }
            ?> " data-filterable="true" role="columnheader" rowspan="1" colspan="1" aria-label="CSS grade"><?php echo $this->lang->line('status') ?><a href="javascript:void(0);" onclick="applysortfilte_contact('status', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                    <img src="<?php if($sortfield == "status") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('status') ?>
                </a></th>
            <?php } ?>

            <?php if($this->user_module['edit_module'] == 1 || $this->user_module['delete_module'] == 1){ ?> 
                <th width="12%" style="min-width: 175px;" class="sorting_disabled" data-filterable="true" role="columnheader" rowspan="1" colspan="1" aria-label="CSS grade"><?php echo $this->lang->line('common_label_action') ?></th>
            <?php } ?>

          </tr>
      </thead>
      <tbody>
          <?php
          $condition = "id =".$this->admin_session["id"];
          $role = $this->Common_function_model->getmultiple_tables_records("login_master",array("role_type","chapter_mentor"),"","","",$condition);
          if (!empty($datalist) && count($datalist) > 0) {
              $i = !empty($this->router->uri->segments[4]) ? $this->router->uri->segments[4] + 1 : 1;
              foreach ($datalist as $key => $row) {
                  $user_img_path = $this->config->item('user_pic_thumb_path').$row['profile_photo'];
                  $user_img_url = $this->config->item('user_pic_thumb_url').$row['profile_photo'];
                  $addmew = ($row['status'] == 2)?'addnewuser':'';
                  ?>
                  <tr data-user-id="<?= (int) $row['id'] ?>" <?php if ($i % 2 == 1) { ?>class="bgtitle" <?php } ?> >
                      <td class="<?=$addmew?>"><img src="<?php if(!empty($row['profile_photo']) && (file_exists($user_img_path))) echo $user_img_url; else echo $this->config->item('asset_images').'small/user_image.png'; ?>" width="80px;" height="80px;"/></td>
                      <td class="<?=$addmew?>"><?=!empty($row['unique_code'])?$row['unique_code']:''?></td>
                      <td class="reference_number <?=$addmew?>">
                        <?php if($this->user_module['edit_module'] == 1) { ?>
                          <a class="edit_link" href="<?php echo $this->config->item('admin_base_url').'user_management/user_income_history/'.$row['id']; ?>"><?php echo ucfirst($row['first_name']).' '.ucfirst($row['last_name']) ?></a>
                        <?php } else{ if(!empty($role[0]['chapter_mentor']) && $role[0]['chapter_mentor'] == 1){ ?>  <a class="edit_link" href="<?php echo $this->config->item('admin_base_url').'user_management/user_income_history/'.$row['id']; ?>"><?php echo ucfirst($row['first_name']).' '.ucfirst($row['last_name']) ?></a><?php } else{ 
                          echo ucfirst($row['first_name']).' '.ucfirst($row['last_name']); } ?></a> <?php }?></td>
                        
                      <td class="<?=$addmew?>"><?php echo $row['role_name']; ?></td>
                      <td class="<?=$addmew?>"><?=esc(ucfirst($row['chapter_name'] ?? ''))?></td>
                      <td class="<?=$addmew?>"><?=esc(ucfirst($row['forum_name'] ?? ''))?></td>
                      <td class="<?=$addmew?>"><?php echo $row['email'] ?></td>
                      <td class="<?=$addmew?>"><?php echo $row['mobile_primary'] ?></td>
                      <td class="<?=$addmew?>"><?php echo $row['city_name'] ?></td>
                      <td class="<?=$addmew?>"><?=esc($row['parent_user'] ?? '')?>
                        <?php $pendingRequest = !empty($row['member_inviter_id']) && (int) $row['subscription_amount_paid'] !== 1; ?>
                        <?php if ($pendingRequest) { ?><br><span class="badge badge-warning">Pending request</span><?php } ?>
                      </td>

                      <?php if($this->user_module['change_status'] == 1) { ?>
            						<td class="<?=$addmew?>">
                          <?php if ($pendingRequest) { ?>
                            <?php if ($this->user_module['edit_module']) { ?>
                              <a class="btn btn-primary btn-sm" href="<?=site_url('admin/user_management/edit_record/'.$row['id'])?>">Review</a>
                            <?php } else { echo 'Pending'; } ?>
                          <?php } else { ?>
                          <input type="checkbox" class="record_status" data-value="<?php echo $row['id']; ?>" data-pstatus="<?=$row['parent_status']?>" value="<?php echo $row["status"]; ?>" id="status_<?php echo $key; ?>" data-switch="teal" <?php if($row["status"] == 1) echo "checked"; ?>/>
                          <label for="status_<?php echo $key; ?>" data-on-label="" data-off-label=""></label>
                          <?php } ?>
            						</td>
                      <?php } ?>

                      <?php if($this->user_module['edit_module'] == 1 || $this->user_module['delete_module'] == 1){ ?> 
                        <?php
                        $membership = $membershipAccess->statusFromRow($row, $membershipToday);
                        $expiresOn = $membership['plan_selected'] ? $membership['plan']['expires_on'] : null;
                        $expiryDate = $expiresOn ? date('d M Y', strtotime($expiresOn)) : '—';
                        $memberName = trim($row['first_name'].' '.$row['last_name']);
                        ?>
                        <td class="text-left user-action-cell <?=$addmew?>">
                          <button type="button" class="btn btn-primary view-membership-btn" aria-haspopup="dialog" aria-controls="viewMembership"
                                  data-member-name="<?=esc($memberName, 'attr')?>"
                                  data-plan-name="<?=esc($membership['plan']['name'] ?: '—', 'attr')?>"
                                  data-membership-status="<?=esc($membershipLabels[$membership['reason']], 'attr')?>"
                                  data-expiry-date="<?=esc($expiryDate, 'attr')?>">
                            <i class="fas fa-id-card" aria-hidden="true"></i> View Membership
                          </button>
                        
                          <div class="action-btn-group">
                            <?php if($this->user_module['edit_module'] == 1) { ?>
                              <a class="action-icon-btn btn-edit" href="<?php echo $this->config->item('admin_base_url').'user_management/edit_record/'.$row['id']; ?>" title="<?php echo $this->lang->line('edit_record'); ?>"><i class="fas fa-pencil-alt"></i></a>
                            <?php } if($this->user_module['delete_module'] == 1) { ?>
                              <button type="button" class="action-icon-btn btn-delete" title="<?php echo $this->lang->line('delete_record'); ?>" onclick="deletepopup1('<?php echo $row['id'] ?>', '<?php echo rawurlencode(ucfirst(strtolower($row['first_name']))) ?>', '<?= $path_comman ?>');"><i class="fas fa-trash-alt"></i></button>
                            <?php } ?>
                            <a class="action-icon-btn btn-dash" href="<?php echo $this->config->item('admin_base_url').'user_management/dashboard/'.$row['id']; ?>" title="Dashboard"><i class="fas fa-tachometer-alt"></i></a>
                            <a class="action-icon-btn btn-view" href="<?php echo $this->config->item('admin_base_url').'user_management/view_record/'.$row['id']; ?>" title="View"><i class="fa fa-eye"></i></a>
                            <a class="action-icon-btn btn-view" href="<?php echo $this->config->item('admin_base_url').'user_connections/view/'.$row['id']; ?>" title="Member Connections"><i class="fas fa-user-friends"></i></a>
                          </div>
                         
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
