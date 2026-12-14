<?php

if(!empty($editRecord))
{
		$flag = "Edit";
}
else
{
	$flag = "Add";
}
$url = $this->config->item('admin_base_url').'user_payment/insert_data';

//pr($amount);
?>

<form data-parsley-validate novalidate autocomplete="off" action="<?php echo $url ?>" enctype="multipart/form-data" method="post" id="dataform">
    <div class="content-page">
        <!-- Start content -->
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="page-title-box">
                            <h4 class="page-title"><?php echo $this->lang->line('add_payment')?></h4>
                            <ol class="breadcrumb p-0 m-0">
                                    <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>"><?php echo $this->lang->line('dashboard')?></a></li>
                                    <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'user_payment'; ?>"><?php echo $this->lang->line('user_payment')?></a></li>
                                    <li class="breadcrumb-item active"><?php echo $this->lang->line('add_payment')?> </li>
                            </ol>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="card-box">                           
                           <input type="hidden" class="sub_amount" value="<?php echo $amount[0]['sub_amount']; ?>">
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('user_short')?><span class="text-danger">*</span></label>

                                        <div class="multiselect_select">
                                            <div class="select_box">
                                                <select id="user_name" name="user_name" class="form-control user_name dropdown-content" data-tagsinputcls="tagsinputcls" multiple required>
                                       
                                                    <option value=""><?php echo $this->lang->line('select_user_name')?></option>
                                                <?php 
                                                    if(!empty($user_detail)){
                                                        foreach($user_detail as $val){
                                                ?>
                                                    <option value="<?php echo $val['id']; ?>"  ><?php echo ucwords($val['first_name'].' '.$val["last_name"]); ?></option>
                                                <?php
                                                        }
                                                    }
                                                ?>
                                                                                        
                                                </select>
                                                <div class="error hidden user_name_error"><?php echo $this->lang->line('please_select_user_name')?></div>
                                            </div>
                                        </div>

                                        <!-- <select id="user_name" tabindex="4" name="user_name" class="form-control user_name user_listing" required="">
                                            <option value=""><?php echo $this->lang->line('select_user_name')?></option>
        									<?php
        										if(!empty($user_detail)){
        											foreach($user_detail as $val){
        												?>
        													<option value="<?php echo $val["id"]; ?>" data-join_date="<?php echo $val["join_date"]; ?>" data-last_date="<?php echo $val["to_date"]; ?>"><?php echo ucwords($val["first_name"].' '.$val["last_name"]); ?></option>
        												<?php
        										    }
        										}
        									?>
                    	                </select> -->
                                        
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <label for="heard"><?php echo $this->lang->line('no_of_year')?> <span class="text-danger">*</span></label>
                                        <select id="heard" name="no_of_year" class="form-control no_of_year" tabindex="13" required="">
                                            <option value=""><?php echo $this->lang->line('select_year')?></option>
                                            <?php 
                                              for($i = 1; $i <= 10; $i++){
                                                ?>
                                                <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                                <?php
                                              }
                                            ?>
                                        </select>
                                    <div class="error hidden no_of_year_error"><?php echo $this->lang->line('select_no_of_year')?></div>
                                </div>  

                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="amount"><?php echo $this->lang->line('amount')?>
                                        <span class="text-danger">*</span> </label>
                                        <input id="amount" name="amount" tabindex="15" type="text" placeholder="<?php echo $this->lang->line('enter_amount')?>" class="form-control amount" required>
                                        <div class="error hidden amount_error"><?php echo $this->lang->line('please_enter_amount')?></div>
                                    </div>
                                </div>                                
                                					
                            </div>                          

                            <div class="row">
                                <div class="col-lg-2">
                                    <label for="date_of_joining"><?php echo $this->lang->line('date_of_joining')?> : </label>                        
                                </div>
                                <div class="join_date hidden"></div>
                            </div>

                            <div class="row">
                                <div class="col-lg-2">
                                    <label for="last_active_date"><?php echo $this->lang->line('last_active_date')?> : </label>
                                </div>  
                                <div class="last_date hidden"></div>
                            </div>  

                            <div class="row validity hidden">
                                <div class="col-lg-2">
                                    <label for="account_validity"><?php echo $this->lang->line('account_validity')?> : </label>                         
                                </div>  
                                <div class="account_validity"></div>
                            </div>

                            <div class="row new_start hidden">
                                <div class="col-lg-2">
                                    <label for="new_start_date"><?php echo $this->lang->line('new_start_date')?> : </label>                         
                                </div>  
                                <div class="new_start_date"></div>
                            </div>

                            <div class="row new_end hidden">
                                <div class="col-lg-2">
                                    <label for="new_end_date"><?php echo $this->lang->line('new_end_date')?> : </label>                         
                                </div>  
                                <div class="new_end_date"></div>
                            </div>  

                        </div>
                    </div>                   

                <div class="row nav-row">
                    <div class="col-lg-12 col-md-12">
                        <div class="form-group m-b-0">
                            <button class="btn btn-primary waves-effect waves-light submitbtncls" type="submit" name="save" value="submitForm"><?php echo $this->lang->line('save')?></button>
                            <button type="button" class="btn btn-secondary waves-effect m-l-5 cancel_form"><?php echo $this->lang->line('cancel')?></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>