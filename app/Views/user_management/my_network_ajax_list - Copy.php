<link href="https://unpkg.com/treeflex/dist/css/treeflex.css" rel="stylesheet">
<style type="text/css">
  .example .tf-nc {
  /* css here */
}

.tf-custom .tf-nc:before,
.tf-custom .tf-nc:after {
  /* css here */
}

.tf-custom li li:before {
  /* css here */
}
</style>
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
$path_comman = $this->config->item('admin_base_url') . $viewname . '/payment_history/'.$this->uri->segment(4);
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

<div class="tf-tree example" >
  <ul>
    <li>
      <span class="tf-nc"><img src="<?php echo $this->config->item('asset_images').'usericon1.jpg';?>" width="80px;" height="80px;"/><br><?=ucfirst($parent_user[0]['user_name'])?></span>
      <ul>
        <?php if(!empty($my_downline)){
          foreach ($my_downline as $downuser) {
            ?>

        <li>
          <span class="tf-nc">
            <a class="edit_link" href="<?php echo $this->config->item('admin_base_url').'user_management/my_network/'.$downuser['id']; ?>">
            <img src="<?php echo $this->config->item('asset_images').'usericon1.jpg';?>" width="80px;" height="80px;"/>
              <br><?=ucfirst($downuser['user_name'])?>
            </a>
          </span>
        </li>
           <?php
          }
        } ?>
      </ul>
    </li>
  </ul>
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

<!-- <div class="tf-tree example">
  <ul>
    <li>
      <span class="tf-nc">1</span>
      <ul>
        <li>
          <span class="tf-nc">2</span>
          <ul>
            <li><span class="tf-nc">4</span></li>
            <li>
              <span class="tf-nc">5</span>
              <ul>
                <li><span class="tf-nc">9</span></li>
                <li><span class="tf-nc">10</span></li>
              </ul>
            </li>
            <li><span class="tf-nc">6</span></li>
          </ul>
        </li>
        <li>
          <span class="tf-nc">3</span>
          <ul>
            <li><span class="tf-nc">7</span></li>
            <li><span class="tf-nc">8</span></li>
          </ul>
        </li>
      </ul>
    </li>
  </ul>
</div> -->