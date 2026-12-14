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
$path_comman = $this->config->item('admin_base_url') . $viewname . '/';
$admin_session = $this->session->userdata($this->lang->line('admin_session'));
?>
<div class="content-page">
    <!-- Start content -->
    <div class="content" id="content">
      <div class="section-body contain-lg">
        <div class="container-fluid">
            <div class="row m-t-50">
                <div class="col-lg-4 page-heading-box">
                  <h1 class="m-t-0 header-title page-title"><b><?php echo $this->lang->line('assign_chapter_management')?></b></h1>
                </div>
                
                <div class="col-lg-4 col-sm-5 col-xs-8 search-box-block">
                  <input class="" type="hidden" name="uri_segment" id="uri_segment" value="0">
                  <input type="hidden" name="advance_search_id" class="advance_search_id" value="">
                  <input type="text" class="search-box searchfield" value="<?php echo $searchtext; ?>" id="searchtext" value="" name="searchtext" placeholder="Search" autocomplete="off">
                  <div class="searchicn"><i class="fa fa-search searchicon" onclick="search_data('contacts','<?php echo $path_comman;?>','search')" aria-hidden="true"></i></div>
                  <div class="closed"><i class="fa fa-times-circle closeicon <?php if(empty($searchtext)) echo 'hidden'; ?>" onclick="clear_data('<?php echo $path_comman;?>')" aria-hidden="true"></i></div>
                </div>

                <div class="col-lg-4 page-title-box">
                  <ol class="breadcrumbs breadcrumb p-0 m-0">
                    <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>"><?php echo $this->lang->line('dashboard')?></a></li>
                    <li class="breadcrumb-item active"><?php echo $this->lang->line('assign_chapter_management')?></li>
                  </ol>

                  <?php if($this->forums['add_module'] == 1){ ?>
                    <div class="newcls"><a class="pull-right create_newbtn ml131" href="<?php echo $add_link; ?>" class="menu-item"><?php echo $this->lang->line('create_new')?></a></div>
                  <?php } ?>
                </div>
                  <?php $msg = $this->session->flashdata('response');
                  if(!empty( $msg['message']))
                  {
                  ?>
                  <div class="alert-banner bg-green-100 border-t-4 border-green-500 rounded-b text-green-900 px-4 shadow-md" role="alert">
                      <div class="flex">
                          
                          <div>
                              <p class="py-1"><?= $msg['message'];?></p>
                          </div>
                      </div>
                  </div>
                <?php } ?>
                <div class="col-lg-12">
                    <div class="demo-box">
                          <div id="common_div">
                            <?= view('admin/' . $viewname . '/ajax_list') ?>
	                        </div>
                    </div>
                </div>
              </div>
        </div>
      </div>
    </div>
</div>
