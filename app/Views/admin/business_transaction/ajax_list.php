<?php
/*
  @Description: Admin list
  @Author: Mit Makwana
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
$total_amount = 0;
?>
<div class="table table-responsive table-bordered">
  <table class="table m-0">
      <thead>
          <tr>
            <?php if($this->admin_session["role_type"] == 2 || $this->admin_session["role_type"] == 1){ ?>
            <th width="15%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
            if (isset($sortfield) && $sortfield == 'from_user') {
                if ($sortby == 'asc') {
                    echo "class = 'sorting_desc'";
                } else {
                    echo "class = 'sorting_asc'";
                }
            }
            ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('from_user', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                <img src="<?php if($sortfield == "from_user") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('from_user_name')?>
                </a>
            </th>
            <?php } ?>
             <th width="15%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
            if (isset($sortfield) && $sortfield == 'to_user') {
                if ($sortby == 'asc') {
                    echo "class = 'sorting_desc'";
                } else {
                    echo "class = 'sorting_asc'";
                }
            }
            ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('to_user', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
              <img src="<?php if($sortfield == "to_user") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage">
                <?php echo $this->lang->line('to_user_name')?>
                </a>
            </th>
				<th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
              if (isset($sortfield) && $sortfield == 'business_type') {
                  if ($sortby == 'asc') {
                      echo "class = 'sorting_desc'";
                  } else {
                      echo "class = 'sorting_asc'";
                  }
              }
              ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('business_type', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
							<img src="<?php if($sortfield == "business_type") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('business_type')?>
					</a></th>
              <th width="10%" data-direction="desc" data-sortable="true" data-filterable="true" <?php
              if (isset($sortfield) && $sortfield == 'month') {
                  if ($sortby == 'asc') {
                      echo "class = 'sorting_desc'";
                  } else {
                      echo "class = 'sorting_asc'";
                  }
              }
              ?> role="columnheader" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="descending" aria-label="Rendering engine: activate to sort column ascending"><a href="javascript:void(0);" onclick="applysortfilte_contact('month', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                  <img src="<?php if($sortfield == "month") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('month')?>
                  </a>
              </th>


              <th width="10%" class="<?php
              if (isset($sortfield) && $sortfield == 'year') {
                  if ($sortby == 'asc') {
                      echo "sorting_desc";
                  } else {
                      echo "sorting_asc";
                  }
              }
              ?> " data-filterable="false" role="columnheader" rowspan="1" colspan="1" aria-label="Engine version"><a href="javascript:void(0);" onclick="applysortfilte_contact('year', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                  <img src="<?php if($sortfield == "year") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('year')?>
                </a>
              </th>
			   <th width="10%" class="<?php
              if (isset($sortfield) && $sortfield == 'week') {
                  if ($sortby == 'asc') {
                      echo "sorting_desc";
                  } else {
                      echo "sorting_asc";
                  }
              }
              ?> " data-filterable="false" role="columnheader" rowspan="1" colspan="1" aria-label="Engine version"><a href="javascript:void(0);" onclick="applysortfilte_contact('week', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                        <img src="<?php if($sortfield == "week") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('week')?>
                  </a>
              </th>
              <th width="15%" class="<?php
              if (isset($sortfield) && $sortfield == 'amount') {
                  if ($sortby == 'asc') {
                      echo "sorting_desc";
                  } else {
                      echo "sorting_asc";
                  }
              }
              ?> " data-filterable="false" role="columnheader" rowspan="1" colspan="1" aria-label="Engine version"><a href="javascript:void(0);" onclick="applysortfilte_contact('amount', '<?php echo $sorttypepass; ?>', '<?= $path_comman ?>')">
                        <img src="<?php if($sortfield == "amount") echo $icon_path.$sort_image_name; else echo $icon_path.$org_image_name; ?>" class="sortimage"> <?php echo $this->lang->line('amount')?>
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
        <?php /* if($this->business_transaction['change_status'] == 1){ ?>
			       <th width="7%" class="sorting_disabled" data-filterable="true" role="columnheader" rowspan="1" colspan="1" aria-label="CSS grade"><?php echo $this->lang->line('status')?></th>

        <?php }*/ if($this->business_transaction['edit_module'] == 1 || $this->business_transaction['delete_module'] == 1) { ?>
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
              9=>"September",
              10=>"October",
              11=>"November",
              12=>"December"
            );
              if (!empty($datalist) && count($datalist) > 0) {

                  $i = !empty($this->router->uri->segments[4]) ? $this->router->uri->segments[4] + 1 : 1;
                  foreach ($datalist as $key => $row) {
                      $memberDeal = (int) $row['member_deal'] === 1;
                      $dealStatus = 'Pending';
                      if ((int) $row['is_approved'] === 2) $dealStatus = 'Accepted';
                      if ((int) $row['is_approved'] === 3) $dealStatus = $row['responded_at'] ? 'Rejected' : 'Cancelled';
                      ?>
          <tr id="business_transaction_row_<?php echo $row['id']; ?>" data-business-transaction-id="<?php echo $row['id']; ?>" <?php if ($i % 2 == 1) { ?>class="bgtitle" <?php } ?> >
              <?php if($this->admin_session["role_type"] == 2 || $this->admin_session["role_type"] == 1){ ?>
              <td class="reference_number" title ="<?php echo ucwords($row['from_user']).' '.'( '.($row['from_user_number']).' )' ; ?>">
                <?php if (!$memberDeal && $this->business_transaction['edit_module'] == 1) { ?>
                  <a class="edit_link" href="<?php echo $this->config->item('admin_base_url').'business_transaction/edit_record/'.$row['id']; ?>">
                <?php } ?>
                <?php echo ucwords($row['from_user']); ?>
                <?php if (!$memberDeal && $this->business_transaction['edit_module'] == 1) { ?></a><?php } ?>
              </td>
              <td class="<?php if($this->admin_session["role_type"] != 2) echo 'reference_number'; ?>" title ="<?php echo ucwords($row['to_user']).' '.'( '.($row['to_user_number']).' )' ; ?>">
                <?php echo ucwords($row['to_user']) ?>
              </td>
              <?php } ?>
              <?php if($this->admin_session["role_type"] != 2 && $this->admin_session["role_type"] != 1){?>
                <td class="<?php if($this->admin_session["role_type"] != 2) echo 'reference_number'; ?>" title ="<?php echo ucwords($row['to_user']).' '.'( '.($row['to_user_number']).' )' ; ?>">
                  <?php if (!$memberDeal && $this->business_transaction['edit_module'] == 1) { ?>
                    <a class="edit_link" href="<?php echo $this->config->item('admin_base_url').'business_transaction/edit_record/'.$row['id']; ?>">
                  <?php } ?>
                  <?php echo ucwords($row['to_user']); ?>
                  <?php if (!$memberDeal && $this->business_transaction['edit_module'] == 1) { ?></a><?php } ?>
                </td>
              <?php } ?>
						  <td><?php echo $row['business_type'] == '1' ? 'Business' : 'Referral'; ?>
                            <?php if ($memberDeal) { ?>
                              <br><small><?php echo esc($dealStatus); ?></small>
                              <?php if ($row['deal_title']) { ?><br><?php echo esc($row['deal_title']); ?><?php } ?>
                            <?php } ?>
                          </td>
						  <td class=""><?php if(!empty($row['month'])) echo $month[$row['month']]; ?></td>
						  <td class=""><?php echo $row['year']; ?></td>
						  <td class=""><?php
              $week = '';
                if($row['week'] == 1){
                  $week = "1st";
                }
                else if($row['week'] == 2){
                  $week = "2nd";
                }
                else if($row['week'] == 3){
                  $week = "3rd";
                }
                else if($row['week'] == 4){
                  $week = "4th";
                }
                else if($row['week'] == 5){
                  $week = "5th";
                }
                echo $week;
              ?></td>
                <td class=""><i class="fas fa-rupee-sign"></i> <?php echo $row['amount'];
                if (!$memberDeal || (int) $row['is_approved'] === 2) $total_amount += $row['amount']; ?></td>
                <td class=""><?php echo $row['chapter_name']; ?></td>

              <?php /* if($this->business_transaction['change_status'] == 1){ ?>
                  <td class="">
						        <input type="checkbox" class="record_status" data-value="<?php echo $row['id']; ?>" value="<?php echo $row["status"]; ?>" id="status_<?php echo $key; ?>" data-switch="teal" <?php  if($row["status"] == 1) echo "checked";; ?>/>
						        <label for="status_<?php echo $key; ?>" data-on-label="" data-off-label=""></label>
						      </td>

              <?php } */
              if($this->business_transaction['edit_module'] == 1 || $this->business_transaction['delete_module'] == 1) { ?>
						    <td class="text-left">
                  <?php if ($memberDeal) { ?>
                    <span class="text-muted">Read only</span>
                  <?php } else { ?>

                  <?php  if($this->business_transaction['edit_module'] == 1) { ?>

                    <button type="button" class="btn btn-xs" title="<?php echo $this->lang->line('edit_record'); ?>"><a href="<?php echo $this->config->item('admin_base_url').'business_transaction/edit_record/'.$row['id']; ?>"> <i class="fas fa-pencil-alt"></i></a></button>

                  <?php } if($this->business_transaction['delete_module'] == 1) { ?>

                    <button type="button" class="btn btn-xs" title="<?php echo $this->lang->line('delete_record'); ?>" onclick="deleteBusinessTransactionConfirm('<?php echo $row['id'] ?>', '<?= $path_comman ?>');"> <i class="fas fa-trash-alt"></i></button>

                  <?php } } ?>
                   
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
          <?php  if (!empty($datalist) && count($datalist) > 0) { ?>
          <tr>
            <td colspan="6"> Total </td>
            <td><i class="fas fa-rupee-sign"></i><b><?=$total_amount?></b></td>
            <td></td>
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
