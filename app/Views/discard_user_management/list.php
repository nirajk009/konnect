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
                <div class="col-lg-4 page-heading-box">
                  <h1 class="m-t-0 header-title page-title"><b><?php echo $this->lang->line('discard_user_management') ?></b></h1>
                 
               
                </div>


                <div class="col-lg-3 col-sm-5 col-xs-8 search-box-block">
                  <input class="" type="hidden" name="uri_segment" id="uri_segment" value="0">
                  <input type="hidden" name="advance_search_id" class="advance_search_id" value="">
                  <input type="text" class="search-box searchfield" id="searchtext" value="<?php echo $searchtext; ?>" name="searchtext" placeholder="Search" autocomplete="off">
                  <div class="searchicn"><i class="fa fa-search searchicon" onclick="search_data('contacts','<?php echo $path_comman;?>','search')" aria-hidden="true"></i></div>
                  <div class="closed"><i class="fa fa-times-circle closeicon <?php if(empty($searchtext)) echo 'hidden'; ?>" onclick="clear_data('<?php echo $path_comman;?>')" aria-hidden="true"></i></div>
                </div>

                <div class="col-lg-5 page-title-box">
                  <ol class="breadcrumbs breadcrumb p-0 m-0">
                    <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>"><?php echo $this->lang->line('dashboard') ?></a></li>
                    <li class="breadcrumb-item active"><?php echo $this->lang->line('discard_user_management') ?></li>
                  </ol>
<div class=""><a class="pull-right create_newbtn ml112" href="<?php echo $this->config->item("admin_base_url")."user_management"; ?>" class="menu-item"><?php echo $this->lang->line('user_management') ?></a></div>
                  <?php if($this->user_module['add_module'] == 1){ ?>
                      <div class="newcls"><a class="pull-right create_newbtn ml112" href="<?php echo $this->config->item("admin_base_url")."user_management"; ?>" class="menu-item">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Back&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></div>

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

 <div id="renewMembership" class="modal fade"  tabindex="-1" role="dialog" style="display: none;">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content" id="modal_content" style="padding: 0px;">
              <div class="modal-header" style="padding: 10px;">      
                <h4 class="modal-title modal_user_list_title">Renew Membership</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>      
              </div>
            <div class="modal-body" style="padding: 15px;">
                <div class="import_user_content">
                    <div class="row">
                      <div class="col-md-12">
                          <div class="form-group">
                            <form method="post" id="renew_form" action="<?=$this->config->item('admin_base_url').'discard_user_management/renew_membership'?>" enctype="multipart/form-data">
                               <label>Name :</label>                              
                               <div class="uname"></div>
                               <label>Wallet Amount :</label>
                               <div class="rewnewincome"></div>
                               <label>Year :</label>
                               <div>
                                 <select class="select2-selection__rendered" name="year" id="year">
                                   <option value="1">1</option>
                                   <option value="2">2</option>
                                   <option value="3">3</option>
                                   <option value="4">4</option>
                                   <option value="5">5</option>
                                   <option value="6">6</option>
                                   <option value="7">7</option>
                                   <option value="8">8</option>
                                   <option value="9">9</option>
                                   <option value="10">10</option>
                                </select>
                               </div>

                               <label>Total  Renewal Amount :</label>
                               <div class="totalrewnewincome"></div>

                               <label>Select Transaction Receipt :</label>                              
                                <input type="file" class="select_user_file" name="file" id="file" required accept=".jpg,.png" style="margin-bottom: 20px;" />
                               <input type="hidden" name="renew_user_id" id="renew_user_id" value="">
                               <input type="hidden" name="renew_amount" id="renew_amount" value="">
                               <input type="hidden" name="wallat_amount" id="wallat_amount" value="">
                               <input type="hidden" name="renew_amount_original" id="renew_amount_original" value="">
                               
                               <div class="clear"></div>
                                <button type="submit" class="btn btn-primary">Renew Membership</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </form>
                            
                          </div>
                      </div>

                    </div>  
                </div>
            </div>
            <div class="modal-footer">
        
        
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