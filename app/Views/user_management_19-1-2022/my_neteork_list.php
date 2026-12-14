<?php
/*
  @Description: Admin List
  @Author: Samkit Kanadia
  @Date: 25-11-2016
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
?>
<?php
$viewname = $this->router->uri->segments[2];
$path_comman = $this->config->item('admin_base_url') . $viewname . '/my_network/'.$this->uri->segment(4);
$admin_session = $this->session->userdata($this->lang->line('admin_session'));

$condition = "id =".$this->admin_session["id"];
$role = $this->Common_function_model->getmultiple_tables_records("login_master",array("role_type"),"","","",$condition);
//pr($role);
?>

<div class="content-page">
    <!-- Start content -->
    <div class="content" id="content">
      <div class="section-body contain-lg">
        <div class="container-fluid">
          <div class="row">
             <ul class="nav nav-tabs user_ativities">
                        <li >
                            <a href="<?php echo $this->config->item('admin_base_url').'user_management/payment_history/'.$this->uri->segment(4); ?>"  aria-expanded="false" style="cursor: pointer;">
                               Renewal History
                            </a>
                        </li>
                        <li >
                            <a href="<?php echo $this->config->item('admin_base_url').'user_management/wallat_history/'.$this->uri->segment(4); ?>"  aria-expanded="false" style="cursor: pointer;">
                               Wallet History
                            </a>
                        </li>
                        <li >
                            <a href="<?php echo $this->config->item('admin_base_url').'user_management/user_income_history/'.$this->uri->segment(4); ?>"  aria-expanded="false" style="cursor: pointer;">
                               User Income History
                            </a>
                        </li>
                        <li >
                            <a href="<?php echo $this->config->item('admin_base_url').'user_management/user_point_history/'.$this->uri->segment(4); ?>"  aria-expanded="false" style="cursor: pointer;">
                               User Point History
                            </a>
                        </li>
                         <li >
                            <a href="<?php echo $this->config->item('admin_base_url').'user_management/my_network/'.$this->uri->segment(4); ?>"  aria-expanded="false" style="cursor: pointer;">
                               My Network
                            </a>
                        </li>
                        <!-- <li >
                            <a href="#profile" data-toggle="tab" aria-expanded="true">
                                <span class="visible-xs"><i class="fa fa-user"></i></span>
                                <span class="hidden-xs">Last Month</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="#messages" data-toggle="tab" aria-expanded="false">
                                <span class="visible-xs"><i class="fa fa-envelope-o"></i></span>
                                <span class="hidden-xs">3 Months</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="#settings" data-toggle="tab" aria-expanded="false">
                                <span class="visible-xs"><i class="fa fa-cog"></i></span>
                                <span class="hidden-xs">Lifetime</span>
                            </a>
                        </li> -->
                    </ul>
          </div>
            <div class="row m-t-50">
                <div class="col-lg-3 page-heading-box">
                  
                  
                   <h1 class="m-t-0 header-title page-title"><b><?php echo $this->lang->line('my_network') ?> of <?=!empty($userData[0]['name'])?$userData[0]['name']:''?>(<?=!empty($userData[0]['email'])?$userData[0]['email']:''?>)</b></h1>
                  <!-- <div><a class="create_newbtn" href="<?php echo $add_link; ?>" class="menu-item">Create New</a></div> -->
                </div>


                <div class="col-lg-4 col-sm-5 col-xs-8 search-box-block">
                  <input class="" type="hidden" name="uri_segment" id="uri_segment" value="<?=$this->uri->segment(4)?>">
                  <input type="hidden" name="advance_search_id" class="advance_search_id" value="">
                  <input type="text" class="search-box searchfield" id="searchtext" value="<?php echo $searchtext; ?>" name="searchtext" placeholder="Search" autocomplete="off">
                  <div class="searchicn"><i class="fa fa-search searchicon" onclick="search_data('contacts','<?php echo $path_comman;?>','search')" aria-hidden="true"></i></div>
                  <div class="closed"><i class="fa fa-times-circle closeicon <?php if(empty($searchtext)) echo 'hidden'; ?>" onclick="clear_data('<?php echo $path_comman;?>')" aria-hidden="true"></i></div>
                </div>

                <div class="col-lg-5 page-title-box">
                  <ol class="breadcrumbs breadcrumb p-0 m-0">
                    <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>"><?php echo $this->lang->line('dashboard') ?></a></li>
                    <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'user_management'; ?>"><?php echo $this->lang->line('user_management') ?></a></li>
                    <li class="breadcrumb-item active"><?php echo $this->lang->line('my_network') ?></li>
                  </ol>

               
                 
                </div>

                <div class="col-lg-12">
                    <div class="demo-box">
                          <div id="common_div">
                            <?= view('admin/' . $viewname . '/my_network_ajax_list') ?>
                          </div>
                    </div>
                </div>
              </div>
        </div>
      </div>
    </div>
</div>
