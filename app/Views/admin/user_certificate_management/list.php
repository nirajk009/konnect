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
    #certificate_action_toast {
        position: fixed;
        top: 90px;
        right: 25px;
        z-index: 9999;
        display: none;
        min-width: 240px;
        max-width: 360px;
        padding: 12px 18px;
        border-radius: 4px;
        color: #ffffff;
        font-size: 14px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.18);
    }

    #certificate_action_toast.certificate-toast-success {
        background-color: #26a69a;
    }

    #certificate_action_toast.certificate-toast-error {
        background-color: #d9534f;
    }

    .certificate-list-header {
        display: flex;
        align-items: center;
        position: relative;
        margin-bottom: 15px;
    }

    #content .certificate-list-header .page-heading-box {
        flex: 0 0 auto;
    }

    #content .certificate-list-header .page-heading-box h1 {
        margin: 0 0 0 14px !important;
        line-height: 1.2;
    }

    .certificate-list-header .search-box-block {
        position: relative;
        left: auto;
        width: 320px;
        transform: none;
        margin: 0 0 0 auto;
        flex: 0 0 auto;
    }

    .certificate-list-header .page-title-box {
        margin: 0;
        padding: 0 15px;
        flex: 0 0 auto;
    }

    .certificate-header-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 20px;
    }

    .certificate-header-actions .breadcrumb {
        float: none;
        margin: 0;
        padding: 0;
    }

    .certificate-header-actions .create_newbtn {
        position: static;
        float: none;
        white-space: nowrap;
    }

    @media (max-width: 991px) {
        .certificate-list-header {
            display: block;
        }

        .certificate-list-header > div {
            margin-bottom: 15px;
        }

        .certificate-list-header .search-box-block {
            position: relative;
            left: auto;
            width: 100%;
            max-width: 420px;
            margin-left: 0;
            transform: none;
        }

        .certificate-list-header .page-title-box {
            margin-left: 0;
        }

        .certificate-header-actions {
            justify-content: flex-start;
        }
    }

</style>

<div id="certificate_action_toast" role="status" aria-live="polite"></div>

<div class="content-page">
    <!-- Start content -->
    <div class="content" id="content">
      <div class="section-body contain-lg">
        <div class="container-fluid">
            <div class="row m-t-50 certificate-list-header">
                <div class="col-lg-3 page-heading-box">
                  <h1 class="m-t-0 header-title page-title"><b>User Certificate Management</b></h1>
                </div>

                <div class="col-lg-4 col-sm-5 col-xs-8 search-box-block">
                  <input class="" type="hidden" name="uri_segment" id="uri_segment" value="0">
                  <input type="hidden" name="advance_search_id" class="advance_search_id" value="">
                  <input type="text" class="search-box searchfield" id="searchtext" value="<?php echo $searchtext; ?>" name="searchtext" placeholder="Search" autocomplete="off">
                  <div class="searchicn"><i class="fa fa-search searchicon" onclick="search_data('contacts','<?php echo $path_comman;?>','search')" aria-hidden="true"></i></div>
                  <div class="closed"><i class="fa fa-times-circle closeicon <?php if(empty($searchtext)) echo 'hidden'; ?>" onclick="clear_data('<?php echo $path_comman;?>')" aria-hidden="true"></i></div>
                </div>
                <div class="col-lg-5 page-title-box certificate-header-actions">

                  <ol class="breadcrumbs breadcrumb p-0 m-0">
                    <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">User Certificate Management</li>
                  </ol>

                  <?php if($this->certificate['add_module'] == 1){ ?>
                      <a class="create_newbtn" href="<?php echo $add_link; ?>">Create New</a>
                  <?php } ?>
                </div>
            </div>

            <div class="row">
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
