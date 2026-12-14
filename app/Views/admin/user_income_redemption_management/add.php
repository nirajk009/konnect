<?php

if(!empty($editRecord))
{
	$flag = "Edit";
}
else
{
	$flag = "Add";
}
$url = $this->config->item('admin_base_url').'user_income_redemption_management/insert_data';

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
                            <h4 class="page-title"><?php echo $this->lang->line('add_user_income_redemption')?></h4>
                            <ol class="breadcrumb p-0 m-0">
                                    <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>"><?php echo $this->lang->line('dashboard')?></a></li>
                                    <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'user_income_redemption_management'; ?>"><?php echo $this->lang->line('user_income_redemption')?></a></li>
                                    <li class="breadcrumb-item active"><?php echo $this->lang->line('add_user_income_redemption')?> </li>
                            </ol>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="card-box">                           
                         
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="heard"><?php echo $this->lang->line('user_short')?><span class="text-danger">*</span></label>

                                        <div class="multiselect_select">
                                            <div class="select_box">
                                                <select id="user_name" name="user_name" class="form-control user_name dropdown-content" required>
                                       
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
                                                <label class="error"><?php echo form_error('user_name'); ?></label>
                                            </div>
                                        </div>

                                       
                                    </div>
                                </div>
                                 <div class="col-lg-12">
                                    <label for="heard"><?php echo $this->lang->line('month')?> <span class="text-danger">*</span></label>
                                        <select id="month" name="month" class="form-control month" tabindex="13" required="">
                                            <option value=""><?php echo $this->lang->line('select_month')?></option>
                                            <?php 
                                              $months = array(
                                                1 => 'January',
                                                2 => 'February',
                                                3 => 'March',
                                                4 => 'April',
                                                5 => 'May',
                                                6 => 'June',
                                                7 => 'July',
                                                8 => 'August',
                                                9 => 'September',
                                                10 => 'October',
                                                11 => 'November',
                                                12 => 'December'
                                              );
                                              foreach($months as $month_number => $month_name){
                                                ?>
                                                <option value="<?php echo $month_number; ?>"><?php echo $month_name; ?></option>
                                                <?php
                                              }
                                            ?>
                                        </select>
                                    <div class="error hidden month_error"><?php echo $this->lang->line('select_no_of_year')?></div>
                                    <label class="error"><?php echo form_error('month'); ?></label>
                                </div>  
                                <div class="col-lg-12">
                                    <label for="heard"><?php echo $this->lang->line('year')?> <span class="text-danger">*</span></label>
                                        <select id="year" name="no_of_year" class="form-control no_of_year" tabindex="13" required="">
                                        	<?php $date = strtotime('-1 year', strtotime(date('Y-m-d')));?>
                                            <option value=""><?php echo $this->lang->line('select_year')?></option>
                                             <option value="<?php echo date('Y',$date); ?>"><?php echo date('Y',$date); ?>
                                             	
                                             </option>
                                            <?php 
                                              $d= date('Y-m-d');
                                              for($i = 0; $i <= 12; $i++){
                                              	$date = strtotime('+ '.$i.' year', strtotime($d));
                                                ?>
                                                <option value="<?php echo date('Y',$date); ?>"><?php echo date('Y',$date); ?></option>
                                                <?php
                                              }
                                            ?>
                                        </select>
                                    <div class="error hidden year_error"><?php echo $this->lang->line('select_no_of_year')?></div>
                                     <label class="error"><?php echo form_error('no_of_year'); ?></label>
                                </div>  

                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="amount"><?php echo $this->lang->line('amount')?>
                                        <span class="text-danger">*</span> </label>
                                        <input id="amount" name="amount" tabindex="15" type="text" inputmode="decimal" maxlength="13" placeholder="<?php echo $this->lang->line('enter_amount')?>" class="form-control amount" required>
                                        <div class="error hidden amount_error"><?php echo $this->lang->line('please_enter_amount')?></div>
                                         <label class="error"><?php echo form_error('amount'); ?></label>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="amount">Select Transaction Receipt :
                                        <span class="text-danger">*</span> </label>
                                        <input type="file" class="select_user_file" name="file" id="file" required accept=".jpg,.jpeg,.png" style="margin-bottom: 20px;" />
                                        <div class="error hidden file_error">Please select a JPG or PNG receipt.</div>
                                        <label class="error"><?php echo form_error('file'); ?></label>
                                    </div>
                                </div>                                
                                			                              
                                		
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
