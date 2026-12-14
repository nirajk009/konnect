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

//chaper assign
$condition1 = "user_id =".$this->admin_session["id"];
$chapter_mentor_assignments = $this->Common_function_model->getmultiple_tables_records("chapter_mentor_assignments",array("chapter_id"),"","","",$condition1);

$chaper_array = !empty($chapter_mentor_assignments[0]['chapter_id'])?explode(',',$chapter_mentor_assignments[0]['chapter_id']):array();
?>

<style>
  #eye_to_eye_toast {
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
  #eye_to_eye_toast.show {
    opacity: 1;
    transform: translateY(0);
    pointer-events: auto;
  }
  #eye_to_eye_toast.toast-success {
    background: linear-gradient(135deg, #10b981, #059669);
  }
  #eye_to_eye_toast.toast-error {
    background: linear-gradient(135deg, #ef4444, #dc2626);
  }
</style>

<div id="eye_to_eye_toast" role="alert" aria-live="assertive" aria-atomic="true"></div>

<div class="content-page">
    <!-- Start content -->
    <div class="content" id="content">
      <div class="section-body contain-lg">
        <div class="container-fluid">
            <div class="row m-t-50">
                <div class="col-lg-4 page-heading-box">
                  <h1 class="m-t-0 header-title page-title"><b><?php echo $this->lang->line('business_eye_to_eye_management')?></b></h1>

                  <!-- <div><a class="create_newbtn" href="<?php echo $add_link; ?>" class="menu-item">Create New</a></div> -->
                </div>


              

                <div class="col-lg-8 page-title-box">
                  <ol class="breadcrumbs breadcrumb p-0 m-0">
                    <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>"><?php echo $this->lang->line('dashboard')?></a></li>
                    <li class="breadcrumb-item active"><?php echo $this->lang->line('business_eye_to_eye_management')?></li>
                  </ol>

                  <?php if($this->business_transaction['add_module'] == 1){ ?>
                      <div class="newcls"><a class="pull-right create_newbtn ml200" href="<?php echo $add_link; ?>" class="menu-item"><?php echo $this->lang->line('create_new')?></a></div>
                  <?php } ?>
                </div>
                  <div class="col-lg-3 col-sm-5 col-xs-8 search-box-block">
                  <input class="" type="hidden" name="uri_segment" id="uri_segment" value="0">
                  <input type="hidden" name="advance_search_id" class="advance_search_id" value="">
                  <input type="text" class="search-box searchfield" id="searchtext" value="<?php echo $searchtext; ?>" name="searchtext" placeholder="Search" autocomplete="off">
                  <div class="searchicn"><i class="fa fa-search searchicon" onclick="search_data('contacts','<?php echo $path_comman;?>','search')" aria-hidden="true"></i></div>
                  <div class="closed"><i class="fa fa-times-circle closeicon <?php if(empty($searchtext)) echo 'hidden'; ?>" onclick="clear_data('<?php echo $path_comman;?>')" aria-hidden="true"></i></div>
                </div>
                 <div class="col-lg-3 col-sm-3 col-xs-4 month_selection">
                  <label for="heard"><?php echo $this->lang->line('month')?></label>
                    <div class="multiselect_select">
                      <div class="select_box">
                        <select name="month" class="form-control dropdown-content select_month" data-tagsinputcls="tagsinputcls" id="select_month">
                          <option value="">Select Month</option>
                          <option value="01">January</option>
                          <option value="02">February</option>
                          <option value="03">March</option>
                          <option value="04">April</option>
                          <option value="05">May</option>
                          <option value="06">June</option>
                          <option value="07">July</option>
                          <option value="08">August</option>
                          <option value="09">September</option>
                          <option value="10">October</option>
                          <option value="11">November</option>
                          <option value="12">December</option>
                        </select>
                      </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-3 col-xs-4 year_selection">
                    <label for="heard"><?php echo $this->lang->line('year')?></label>
                    <div class="multiselect_select">
                      <div class="select_box">
                        <select name="year" class="form-control dropdown-content select_year user_listing" data-tagsinputcls="tagsinputcls" id="select_year">
                            <option value="">Select Year</option>
                            <?php 

                                for($i = 0; $i <= 20; $i++){
                            ?>
                                <option value="<?php echo date("Y",strtotime("-".$i." year")); ?>"><?php echo date("Y",strtotime("-".$i." year")); ?></option>
                            <?php
                                }                                
                            ?>
                        </select>
                      </div>
                    </div>                  
                </div>
                  <div class="col-lg-3 col-sm-3 col-xs-4">
                                  <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('chapter_name')?> <span style="color:#F00">*</span></label>
                                        <select id="chapter_id" name="chapter_id" class="form-control chapter_namecls user_listing" required="">
                                            <option value=""><?php echo $this->lang->line('select_chapter_name')?></option>
                      <?php
                        if(!empty($chapter_list))
                        {
                          foreach($chapter_list as $row)
                          {
                            if(!empty($chaper_array) && $role[0]['chapter_mentor'] == 1 )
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
