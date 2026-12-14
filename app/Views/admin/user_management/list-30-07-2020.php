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
$role = $this->Common_function_model->getmultiple_tables_records("login_master",array("role_type"),"","","",$condition);
//pr($role);
?>

<div class="content-page">
    <!-- Start content -->
    <div class="content" id="content">
      <div class="section-body contain-lg">
        <div class="container-fluid">
            <div class="row m-t-50">
                <div class="col-lg-3 page-heading-box">
                  <h1 class="m-t-0 header-title page-title"><b><?php echo $this->lang->line('user_management') ?></b></h1>
                  <?php if($role[0]['role_type'] == 2){ ?>
                      <div class="import_user">
                          <button type="button" class="btn btn-xs" title="Import"> 
                            <i class="fa fa-upload"></i>                        
                          </button>
                          Import
                      </div>
                  <?php } ?>
                  <!-- <div><a class="create_newbtn" href="<?php echo $add_link; ?>" class="menu-item">Create New</a></div> -->
                </div>


                <div class="col-lg-4 col-sm-5 col-xs-8 search-box-block">
                  <input class="" type="hidden" name="uri_segment" id="uri_segment" value="0">
                  <input type="hidden" name="advance_search_id" class="advance_search_id" value="">
                  <input type="text" class="search-box searchfield" id="searchtext" value="<?php echo $searchtext; ?>" name="searchtext" placeholder="Search" autocomplete="off">
                  <div class="searchicn"><i class="fa fa-search searchicon" onclick="search_data('contacts','<?php echo $path_comman;?>','search')" aria-hidden="true"></i></div>
                  <div class="closed"><i class="fa fa-times-circle closeicon <?php if(empty($searchtext)) echo 'hidden'; ?>" onclick="clear_data('<?php echo $path_comman;?>')" aria-hidden="true"></i></div>
                </div>

                <div class="col-lg-5 page-title-box">
                  <ol class="breadcrumbs breadcrumb p-0 m-0">
                    <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>"><?php echo $this->lang->line('dashboard') ?></a></li>
                    <li class="breadcrumb-item active"><?php echo $this->lang->line('user_management') ?></li>
                  </ol>

                  <?php if($this->user_module['add_module'] == 1){ ?>
                      <div class="newcls"><a class="pull-right create_newbtn ml112" href="<?php echo $add_link; ?>" class="menu-item"><?php echo $this->lang->line('create_new') ?></a></div>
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

 <div id="import_user_list" class="modal fade"  tabindex="-1" role="dialog" style="display: none;">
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
                    <form method="post" id="import_form" enctype="multipart/form-data">
                       <label>Select Excel File :</label>                              
                       <input type="file" class="select_user_file" name="file" id="file" required accept=".xls, .xlsx" />
                        <input type="submit" name="import" value="Import" class="btn btn-primary import_user_btn" />
                    </form>
                </div>
            </div>
          </div>
        </div>
</div>
