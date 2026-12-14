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
<style>
  #income_redemption_toast {
    position: fixed;
    top: 82px;
    right: 24px;
    z-index: 99999;
    min-width: 300px;
    max-width: 520px;
    padding: 14px 18px;
    border-radius: 8px;
    color: #fff;
    font-size: 15px;
    box-shadow: 0 12px 28px rgba(0, 0, 0, 0.2);
    opacity: 0;
    transform: translateY(-16px);
    pointer-events: none;
    transition: opacity 0.25s ease, transform 0.25s ease;
  }
  #income_redemption_toast.show {
    opacity: 1;
    transform: translateY(0);
  }
  #income_redemption_toast.toast-success {
    background: linear-gradient(135deg, #10b981, #059669);
  }
  #income_redemption_toast.toast-error {
    background: linear-gradient(135deg, #ef4444, #dc2626);
  }
</style>

<div id="income_redemption_toast" role="alert" aria-live="assertive" aria-atomic="true"></div>

<div class="content-page">
    <!-- Start content -->
    <div class="content" id="content">
      <div class="section-body contain-lg">
        <div class="container-fluid">
            <div class="row m-t-50">
                <div class="col-lg-4 page-heading-box">
                  <h1 class="m-t-0 header-title page-title"><b>User Income Redemption Management</b></h1>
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
                    <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">User Income Redemption Management</li>
                  </ol>
                  <?php if($this->user_income_redemption['add_module'] == 1){ ?>
                    <div class="newcls"><a class="pull-right create_newbtn ml134" href="<?php echo $add_link; ?>" class="menu-item">Create New</a>
                    </div>
                    
                  <?php } ?>
                  </div>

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
