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
  .visitor-list-actions {
    gap: 8px;
  }

  #visitor_action_toast {
    position: fixed;
    top: 82px;
    right: 24px;
    z-index: 99999;
    min-width: 280px;
    max-width: 380px;
    padding: 12px 18px;
    border-radius: 8px;
    color: #fff;
    font-size: 14px;
    font-weight: 500;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    display: flex;
    align-items: center;
    gap: 10px;
    opacity: 0;
    transform: translateY(-16px);
    pointer-events: none;
    transition: opacity 0.25s ease, transform 0.25s ease;
  }
  #visitor_action_toast.show {
    opacity: 1;
    transform: translateY(0);
    pointer-events: auto;
  }
  #visitor_action_toast.toast-success {
    background: linear-gradient(135deg, #10b981, #059669);
  }
  #visitor_action_toast.toast-error {
    background: linear-gradient(135deg, #ef4444, #dc2626);
  }
</style>

<div id="visitor_action_toast" role="alert" aria-live="assertive" aria-atomic="true"></div>

<div class="content-page">
    <!-- Start content -->
    <div class="content" id="content">
      <div class="section-body contain-lg">
        <div class="container-fluid">
            <div class="row m-t-50">
                <div class="col-lg-4 page-heading-box">
                  <h1 class="m-t-0 header-title page-title"><b><?php echo $this->lang->line('visitors')?></b></h1>

                  <!-- <div><a class="create_newbtn" href="<?php echo $add_link; ?>" class="menu-item">Create New</a></div> -->
                </div>


                <div class="col-lg-4 col-sm-5 col-xs-8 search-box-block">
                  <input class="" type="hidden" name="uri_segment" id="uri_segment" value="0">
                  <input type="hidden" name="advance_search_id" class="advance_search_id" value="">
                  <input type="text" class="search-box searchfield" id="searchtext" value="<?php echo $searchtext; ?>" name="searchtext" placeholder="Search" autocomplete="off">
                  <div class="searchicn"><i class="fa fa-search searchicon" onclick="search_data('contacts','<?php echo $path_comman;?>','search')" aria-hidden="true"></i></div>
                  <div class="closed"><i class="fa fa-times-circle closeicon <?php if(empty($searchtext)) echo 'hidden'; ?>" onclick="clear_data('<?php echo $path_comman;?>')" aria-hidden="true"></i></div>
                </div>

                <div class="col-lg-4 page-title-box d-flex flex-column align-items-lg-end mb-3">
                  <ol class="breadcrumbs breadcrumb p-0 m-0">
                    <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>"><?php echo $this->lang->line('dashboard')?></a></li>
                    <li class="breadcrumb-item active"><?php echo $this->lang->line('visitors')?></li>
                  </ol>

                  <div class="visitor-list-actions d-flex flex-wrap justify-content-lg-end mt-2">
                    <?php if ($this->visitors['add_module'] == 1): ?>
                      <a class="btn btn-primary" href="<?= esc($add_link, 'attr') ?>"><?= esc($this->lang->line('create_new')) ?></a>
                    <?php endif; ?>
                    <?php if ($this->visitors['list_module'] == 1): ?>
                      <a class="btn btn-outline-secondary" href="<?= site_url('admin/visitor_fees') ?>">Admissions &amp; Fees</a>
                    <?php endif; ?>
                  </div>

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
