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
$path_comman = $this->config->item('admin_base_url') . $viewname . '/user_income_history/'.$this->uri->segment(4);
$admin_session = $this->session->userdata($this->lang->line('admin_session'));

$condition = "id =".$this->admin_session["id"];
$role = $this->Common_function_model->getmultiple_tables_records("login_master",array("role_type"),"","","",$condition);
$uri_segment = $this->uri->segment(3);
?>

<div class="content-page">
    <!-- Start content -->
    <div class="content" id="content">
      <div class="section-body contain-lg">
        <div class="container-fluid">
          <div class="row">
             <?= view('admin/' . $viewname . '/history_tabs') ?>
          </div>
                <div class="col-lg-12 page-heading-box">
                  <h1 class="m-t-0 header-title page-title"><b><?php echo $this->lang->line('user_income_history') ?> of <?=!empty($userData[0]['name'])?$userData[0]['name']:''?>(<?=!empty($userData[0]['email'])?$userData[0]['email']:''?>)</b></h1>
                  <p>
                    <strong>Direct active members:</strong> <?= (int)$referralRate['direct_member_count'] ?>
                    &nbsp; | &nbsp;
                    <strong>Direct referral rate:</strong> <?= (float)$referralRate['direct_referral_rate_percent'] ?>%
                    <small>(base <?= (float)$referralRate['partner_percent'] ?>% + bonus <?= (float)$referralRate['bonus_percent'] ?>% + earned increase <?= (float)$referralRate['earned_increase_percent'] ?>%)</small>
                  </p>
                </div>
                <div class="col-lg-4">
                  
                </div>
                <div class="col-lg-4 col-sm-5 col-xs-8 search-box-block">
                  <input class="" type="hidden" name="uri_segment" id="uri_segment" value="<?=$this->uri->segment(4)?>">
                  <input type="hidden" name="advance_search_id" class="advance_search_id" value="">
                  <input type="text" class="search-box searchfield" id="searchtext" value="<?php echo $searchtext; ?>" name="searchtext" placeholder="Search" autocomplete="off">
                  <div class="searchicn"><i class="fa fa-search searchicon" onclick="search_data('contacts','<?php echo $path_comman;?>','search')" aria-hidden="true"></i></div>
                  <div class="closed"><i class="fa fa-times-circle closeicon <?php if(empty($searchtext)) echo 'hidden'; ?>" onclick="clear_data('<?php echo $path_comman;?>')" aria-hidden="true"></i></div>
                </div>

                <div class="col-lg-4 page-title-box">
                  <ol class="breadcrumbs breadcrumb p-0 m-0">
                    <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>"><?php echo $this->lang->line('dashboard') ?></a></li>
                    <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'user_management'; ?>"><?php echo $this->lang->line('user_management') ?></a></li>
                    <li class="breadcrumb-item active"><?php echo $this->lang->line('user_income_history') ?></li>
                  </ol>

               
                 
                </div>

                <div class="col-lg-12">
                    <div class="demo-box">
                          <div id="common_div">
                            <?= view('admin/' . $viewname . '/user_income_ajax_list') ?>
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
                            <form method="post" id="renew_form" action="<?=$this->config->item('admin_base_url').'user_management/renew_membership'?>" enctype="multipart/form-data">
                               <label>Name :</label>                              
                               <div class="uname"></div>
                               <label>Available Renewal Amount :</label>
                               <div class="rewnewincome"></div>
                               <label>Total  Renewal Amount :</label>
                               <div class="totalrewnewincome"></div>

                               <label>Select Image :</label>                              
                                <input type="file" class="select_user_file" name="file" id="file" required accept=".jpg,.png" style="margin-bottom: 20px;" />
                               <input type="hidden" name="renew_user_id" id="renew_user_id" value="">
                               <input type="hidden" name="renew_amount" id="renew_amount" value="">
                               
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
