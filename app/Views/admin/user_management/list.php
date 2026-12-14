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

$condition = "id =".$this->admin_session["id"];
$role = $this->Common_function_model->getmultiple_tables_records("login_master",array("role_type","chapter_mentor"),"","","",$condition);
$condition1 = "user_id =".$this->admin_session["id"];
$chapter_mentor_assignments = $this->Common_function_model->getmultiple_tables_records("chapter_mentor_assignments",array("chapter_id"),"","","",$condition1);

$chaper_array = !empty($chapter_mentor_assignments[0]['chapter_id'])?explode(',',$chapter_mentor_assignments[0]['chapter_id']):array();
$flash = !empty($flash_response) ? $flash_response : $this->session->flashdata('response');
?>

<style>
    #user_action_toast {
        position: fixed;
        top: 82px;
        right: 24px;
        z-index: 99999;
        width: 420px;
        max-width: calc(100vw - 32px);
        padding: 12px 16px;
        box-sizing: border-box;
        border-radius: 8px;
        color: #fff;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.4;
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.2);
        display: flex;
        align-items: center;
        gap: 10px;
        opacity: 0;
        transform: translateY(-16px);
        pointer-events: none;
        transition: opacity 0.25s ease, transform 0.25s ease;
    }
    #user_action_toast.show {
        opacity: 1;
        transform: translateY(0);
        pointer-events: auto;
    }
    #user_action_toast.toast-success {
        background: linear-gradient(135deg, #10b981, #059669);
    }
    #user_action_toast.toast-error {
        background: linear-gradient(135deg, #ef4444, #dc2626);
    }
    #user_action_toast.toast-info {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
    }

    .user-filter-search {
        margin-top: 0;
    }

    .user-filter-search .user-filter-label-spacer {
        display: block;
        visibility: hidden;
    }

    .user-filter-search input.search-box {
        height: 38px;
    }

    .user-filter-search .searchicn {
        top: 31px;
    }

    .user-filter-search .closed {
        top: 30px;
    }

    .user-filter-export {
        margin-top: 0;
    }

    .user-filter-export .user-filter-label-spacer {
        display: block;
        visibility: hidden;
    }

    .user-filter-export .create_newbtn {
        position: static !important;
        float: none;
        height: 38px;
        margin: 0;
        padding: 5px 8px !important;
    }

    @media (max-width: 576px) {
        #user_action_toast {
            top: 72px;
            right: 16px;
        }
    }
</style>

<div id="user_action_toast" role="alert" aria-live="assertive" aria-atomic="true"></div>

<div class="content-page">
    <!-- Start content -->
    <div class="content" id="content">
      <div class="section-body contain-lg">
        <div class="container-fluid">
            <div class="row m-t-50">
                <div class="col-lg-8 page-heading-box">
                  <h1 class="m-t-0 header-title page-title"><b><?php echo $this->lang->line('user_management') ?></b></h1>
                  <?php if(!empty($role[0]['role_type']) && $role[0]['role_type'] == 1){ ?>
                      <div class="import_user">
                          <button type="button" class="btn btn-xs" title="Import"> 
                            <i class="fa fa-upload"></i>                        
                          </button>
                          Import
                      </div>
                  <?php } ?>
                </div>
                <div class="col-lg-4 page-title-box">
                  <ol class="breadcrumbs breadcrumb p-0 m-0">
                     <?php if(!empty($role[0]['role_type']) && ($role[0]['role_type'] == 1 || $role[0]['role_type'] == 2)){ ?>
                    <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>"><?php echo $this->lang->line('dashboard') ?></a></li>
                  <?php } ?>
                    <li class="breadcrumb-item active"><?php echo $this->lang->line('user_management') ?></li>
                  </ol>
                  <?php if($this->user_module['add_module'] == 1){ ?>
                      <div class="newcls">
                          <?php if(!empty($role[0]['role_type']) && $role[0]['role_type'] != 3){ ?>
                        <a class="pull-right create_newbtn " style="position: relative !important;margin-top: 1px;margin-right: 5px;" href="<?php echo $this->config->item("admin_base_url")."discard_user_management"; ?>" class="menu-item"><?php echo $this->lang->line('discard_user_management') ?>
                        <?php } ?>
                        <a class="pull-right create_newbtn ml112" style="position: relative !important;margin-right: 5px;margin-top: 1px;" href="<?php echo $add_link; ?>" class="menu-item"><?php echo $this->lang->line('create_new') ?></a></div>
                  <?php } ?>
                </div>
                <div class="col-lg-12">
                   <form data-parsley-validate novalidate autocomplete="off" action="<?php echo $this->config->item('admin_base_url').'user_management/exportUSER' ?>" enctype="multipart/form-data" method="post" class="business_form" id="dataform">
                <div class="col-lg-3 col-sm-5 col-xs-8 search-box-block user-filter-search">
                  <input class="" type="hidden" name="uri_segment" id="uri_segment" value="0">
                  <input type="hidden" name="advance_search_id" class="advance_search_id" value="">
                  <label class="user-filter-label-spacer" aria-hidden="true">Search</label>
                  <input type="text" class="search-box searchfield" id="searchtext" value="<?php echo $searchtext; ?>" name="searchtext" placeholder="Search" autocomplete="off">
                  <div class="searchicn"><i class="fa fa-search searchicon" onclick="search_data('contacts','<?php echo $path_comman;?>','search')" aria-hidden="true"></i></div>
                  <div class="closed"><i class="fa fa-times-circle closeicon <?php if(empty($searchtext)) echo 'hidden'; ?>" onclick="clear_data('<?php echo $path_comman;?>')" aria-hidden="true"></i></div>
                   <input type="hidden" id="sortfield" name="sortfield" value="<?php if (isset($sortfield)) echo $sortfield; ?>" />
                    <input type="hidden" id="sortby" name="sortby" value="<?php if (isset($sortby)) echo $sortby; ?>" />
                  <input type="hidden" name="page_url" id="page_url">
                </div>
                <div class="col-lg-3 col-sm-3 col-xs-4">
                  <div class="form-group">
                        <label for="heard"><?php echo $this->lang->line('city_name')?> </label>
                        <select id="city_id" name="city_id" class="form-control chapter_namecls user_listing" required="">
                            <option value=""><?php echo $this->lang->line('select_city_name')?></option>
      <?php
        if(!empty($city_list))
        {
          foreach($city_list as $row)
          {
          ?>
          <option value="<?php echo $row['id'] ?>" <?=(!empty($city_id) && $city_id == $row['id'])?'selected="selected"':''?>><?= ucwords($row['city_name']) ?></option>
          <?php
          }
        }
        ?>
                        </select>
                        <div class="error hidden chapter_namecls_error"><?php echo $this->lang->line('please_select_chapter_name')?></div>
    <label class="error"><?php echo form_error('chapter_name'); ?></label>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-3 col-xs-4">
                  <div class="form-group">
                        <label for="heard"><?php echo $this->lang->line('chapter_name')?> </label>
                        <select id="chapter_id" name="chapter_id" class="form-control chapter_namecls user_listing" required="">
                            <option value=""><?php echo $this->lang->line('select_chapter_name')?></option>
      <?php
        if(!empty($chapter_list))
        {
          foreach($chapter_list as $row)
          {
            if(!empty($chaper_array) && !empty($role[0]['chapter_mentor']) && $role[0]['chapter_mentor'] == 1)
            {
              if(in_array($row['id'],$chaper_array))
              {
                ?>
                <option value="<?php echo $row['id'] ?>" <?=(!empty($chapter_id) && $chapter_id == $row['id'])?'selected="selected"':''?>><?= ucwords($row['name']) ?></option>
                <?php
              }
            }
            else
            {
               ?>
                <option value="<?php echo $row['id'] ?>" <?=(!empty($chapter_id) && $chapter_id == $row['id'])?'selected="selected"':''?>><?= ucwords($row['name']) ?></option>
                <?php
            }
          }
        }
        ?>
                        </select>
                        <div class="error hidden chapter_namecls_error"><?php echo $this->lang->line('please_select_chapter_name')?></div>
    <label class="error"><?php echo form_error('chapter_name'); ?></label>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-5 col-xs-8 search-box-block user-filter-export">
                    <label class="user-filter-label-spacer" aria-hidden="true">Export</label>
                    <input type="submit" class="create_newbtn" style="border: 1px solid #000000 !important;" name="export" value="Export User">
                  </div>
                  </form>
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

<div id="viewMembership" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="viewMembershipTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="viewMembershipTitle">Membership Details</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Member</dt>
                    <dd class="col-sm-8" id="membershipMember"></dd>
                    <dt class="col-sm-4">Plan</dt>
                    <dd class="col-sm-8" id="membershipPlan"></dd>
                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8" id="membershipStatus"></dd>
                    <dt class="col-sm-4">Expiry date</dt>
                    <dd class="col-sm-8 mb-0" id="membershipExpiry"></dd>
                </dl>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div id="import_user_list" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content" id="modal_content" style="padding: 0px;">
          <div class="modal-header" style="padding: 10px;">      
            <h4 class="modal-title modal_user_list_title">Import User</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>      
          </div>
        <div class="modal-body" style="padding: 15px;">
            <div class="import_user_content">
                <form method="post" action="<?=$this->config->item('admin_base_url').'user_management/import_user'?>" id="import_form" enctype="multipart/form-data">
                   <label>Select CSV File :</label>
                   <label><a href="<?php echo $this->config->item('sample_excel_url'); ?>user-import-sample.csv">Download Sample CSV</a></label>
                   <input type="file" class="select_user_file" name="file" id="file" required accept=".csv,text/csv" />
                    <input type="submit" name="import" value="Import" class="btn btn-primary import_user_btn" />
                </form>
            </div>
        </div>
      </div>
    </div>
</div>
