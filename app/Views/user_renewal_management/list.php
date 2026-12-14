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
                <div class="col-lg-8 page-heading-box">
                  <h1 class="m-t-0 header-title page-title"><b><?=$this->lang->line('user_renewwal')?></b></h1>
                </div>
                <div class="col-lg-4 page-title-box">
                  <ol class="breadcrumbs breadcrumb p-0 m-0">
                    <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active"><?=$this->lang->line('user_renewwal')?></li>
                  </ol>
                  <?php /* if($this->user_renewal_management['add_module'] == 1){ ?>
                    <div class="newcls"><a class="pull-right create_newbtn ml134" href="<?php echo $add_link; ?>" class="menu-item">Create New</a>
                    </div>
                    
                  <?php } */ ?>
                  </div>
                <div class="col-lg-3 col-sm-3 col-xs-4 search-box-block">
                  <input class="" type="hidden" name="uri_segment" id="uri_segment" value="0">
                  <input type="hidden" name="advance_search_id" class="advance_search_id" value="">
                  <input type="text" class="search-box searchfield" value="<?php echo $searchtext; ?>" id="searchtext" value="" name="searchtext" placeholder="Search" autocomplete="off">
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
                        <select name="year" class="form-control dropdown-content select_year" data-tagsinputcls="tagsinputcls" id="select_year">
                            <option value="">Select Year</option>
                            <?php 

                                for($i = 0; $i <= 3; $i++){
                            ?>
                                <option value="<?php echo date("Y",strtotime("-".$i." year")); ?>"><?php echo date("Y",strtotime("-".$i." year")); ?></option>
                            <?php
                                }                                
                            ?>
                        </select>
                      </div>
                    </div>                  
                </div>
                <div class="col-lg-3 col-sm-3 col-xs-4 year_selection">
                    <label for="heard"><?php echo $this->lang->line('status')?></label>
                    <div class="multiselect_select">
                      <div class="select_box">
                        <select class="form-control select_status" id="searchuserstatus" data-value="" >
                                <option value="">Select Status</option>
                                <option value="1">Pending</option>
                                <option value="2">Confirm</option>
                                <option value="3">Rejected</option>
                              </select>
                        
                      </div>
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
