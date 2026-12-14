<?php /// echo $profile_header;

echo view('front/user/profile_header');
// state_id

?>
<script src="https://code.jquery.com/jquery-1.9.1.min.js"></script>

<script>

// Get list of states from country id
$(document).on('change','#country_id',function(){
    var country_id = $(this).val();
    var url = "<?php echo base_url('front/user/User_control/get_state'); ?>";
    $.ajax({
        type: "get",
        url: url,
        data: {
            result_type: 'ajax',country_id:country_id
        },
        success: function(html) {
          $(".statecls").html(html);
        }
    });
});

// Get list of cities from state id
$(document).on('change','#state_id',function(){
    var state_id = $(this).val();
    var url = "<?php echo base_url('front/user/User_control/get_city'); ?>";
    $.ajax({
        type: "get",
        url: url,
        data: {
            result_type: 'ajax',state_id:state_id
        },
        success: function(html) {
          $(".citycls").html(html);
        }
    });
});

// Get list of areas from city id
$(document).on('change','#city_id',function(){
    var city_id = $(this).val();
    var url = "<?php echo base_url('front/user/User_control/get_area'); ?>";
    $.ajax({
        type: "get",
        url: url,
        data: {
            result_type: 'ajax',city_id:city_id
        },
        success: function(html) {
          $(".areacls").html(html);
        }
    });
});


$('.remove').on('click', function(){
    $.confirm({
        title: 'Confirm!',
        content: 'Simple confirm!',
        buttons: {
            confirm: function(){
                $.alert('Confirmed!');
            },
            cancel: function(){
                return false;
            }
        }
    });
});


</script>

        <!-- Page Wrapper Start -->
        <section class="page--wrapper pt--80 pb--20">
            <div class="container">
                <div class="row">
                    <!-- Main Content Start -->
                    <div class="main--content col-md-12 pb--60" data-trigger="stickyScroll">
                        <div class="main--content-inner drop--shadow">
                            <!-- Content Nav Start -->
                            <div class="content--nav pb--30">
                                <?php echo $profile_menu;?>
                            </div>
                            <!-- Content Nav End -->

                            <!-- Filter Nav Start -->
                            <div class="filter--nav pb--60 clearfix">
                                 <!-- Main Sidebar Start -->
                    <div class="main--sidebar col-md-12 pb--60" data-trigger="stickyScroll">
                        <!-- Widget Start -->
                        <div class="widget">
                            <h2 class="h4 fw--700 widget--title">
                            <?php
                                if(!empty($edit_business[0]['id']))
                                {
                                    echo "Edit Business";
                                }else{
                                    echo "Add Business";
                                }
                            ?>    
                            </h2>

                            <!-- Buddy Finder Widget Start -->
                            <div class="buddy-finder--widget">
                            <form action="<?php echo base_url('user/add_update_business');?>" method="POST" enctype="multipart/form-data"  >
                                    <div class="row">

                                    <?php 
                                        
                                        if(isset($_COOKIE['update_user_profile']) && $_COOKIE['update_user_profile'] == true)
                                        {
                                            ?>
                                            <div class="col-xs-12 col-xxs-12 success_msg">
                                                <?php  echo $this->lang->line('update_user_profile');?>
                                                <br/><br/>
                                             </div>
                                            <?php
                                        }
                                        ?>

                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group required">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500 control-label">Company Name</span>

                                                    <input type="text" name="company_name"  class="form-control" value="<?php echo !empty($edit_business[0]['name'])?$edit_business[0]['name']:'';?>" required>

                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group required">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500 control-label">Category Name</span>

                                                    <select name="category_id" id="category_id" class="form-control form-sm state statecls" >
                                                    <option value=""><?php echo $this->lang->line('select_category_name')?>1</option>
                                                        <?php if(!empty($catelist)){
                                                        foreach($catelist as $val){
                                                            ?>
                                                            <option value="<?php echo $val['id']; ?>" <?php if(!empty($edit_business[0]['category_id']) && $edit_business[0]['category_id'] == $val['id']) echo 'selected'; ?>><?php echo ucwords($val['name']); ?></option>
                                                            <?php
                                                        }
                                                        } ?>
                                                    </select>

                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-xs-12 col-xxs-12">
                                            <div class="form-group">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500">Description</span>
                                                    <textarea type="text" name="description"  class="form-control" ><?php echo !empty($edit_business[0]['description'])?$edit_business[0]['description']:'';?></textarea>
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-xs-12 col-xxs-12">
                                            <div class="form-group required">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500 control-label">Address</span>

                                                    <input type="text" name="address" class="form-control" value="<?php echo !empty($edit_business[0]['address'])?$edit_business[0]['address']:'';?>" required>

                                                </label>
                                            </div>
                                        </div>


                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group required">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500 control-label">State</span>
                                                    <select name="state_id" id="state_id" class="form-control form-sm state statecls" >
                                                    <option value=""><?php echo $this->lang->line('select_state_name')?>1</option>
                                                        <?php if(!empty($state)){
                                                        foreach($state as $val){
                                                            ?>
                                                            <option value="<?php echo $val['id']; ?>" <?php if(!empty($edit_business[0]['state_id']) && $edit_business[0]['state_id'] == $val['id']) echo 'selected'; ?>><?php echo ucwords($val['state_name']); ?></option>
                                                            <?php
                                                        }
                                                        } ?>
                                                    </select>

                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group required">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500 control-label">City</span>

                                                    <select name="city_id" id="city_id" class="form-control form-sm city citycls" >
                                                    <option value=""><?php echo $this->lang->line('select_city_name')?></option>
                                                        <?php if(!empty($city)){
                                                        foreach($city as $val){
                                                            ?>
                                                            <option value="<?php echo $val['id']; ?>" <?php if(!empty($edit_business[0]['city_id']) && $edit_business[0]['city_id'] == $val['id']) echo 'selected'; ?>><?php echo ucwords($val['city_name']); ?></option>
                                                            <?php
                                                        }
                                                        } ?>
                                                    </select>                                                    

                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group required">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500 control-label">Area</span>

                                                    <select name="area_id" id="area_id" class="form-control form-sm area areacls" >
                                                    <option value=""><?php echo $this->lang->line('select_area_name')?></option>
                                                        <?php if(!empty($area)){
                                                        foreach($area as $val){
                                                            ?>
                                                            <option value="<?php echo $val['id']; ?>" <?php if(!empty($edit_business[0]['area_id']) && $edit_business[0]['area_id'] == $val['id']) echo 'selected'; ?>><?php echo ucwords($val['area_name']); ?></option>
                                                            <?php
                                                        }
                                                        } ?>
                                                    </select>               
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group required">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500 control-label">Pincode</span>

                                                    <input type="text" name="postcode" class="form-control" value="<?php echo !empty($edit_business[0]['postcode'])?$edit_business[0]['postcode']:'';?>" required>

                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500">Website</span>
                                                    <input type="text" name="website" class="form-control" value="<?php echo !empty($edit_business[0]['website'])?$edit_business[0]['website']:'';?>" >
                                                    <input type="hidden" name="business_id" class="form-control" value="<?php echo !empty($edit_business[0]['id'])?$edit_business[0]['id']:'';?>" >
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500">Image</span>

                                                    <input type="file" name="main_photo"  class="form-control" >
                                                    <br/>
                                                    <?php

                                                   // prd($edit_business);
                                                    if(!empty($edit_business[0]['main_photo']))
                                                    {
                                                      //  echo "1"; exit;
                                                    ?>
                                                    <img src="<?php 

                                                    $main_photo = $edit_business[0]['main_photo'];
                                                    $thumb_dir = $this->config->item('business_pic_thumb_path');
                                                    
                                                    if(!empty($edit_business) && !empty($edit_business[0]['main_photo']) && file_exists($thumb_dir.$main_photo)) echo $this->config->item('business_pic_thumb_url').$edit_business[0]['main_photo']; else echo $this->config->item('front_img_path').'cover-header-img/bg-01.jpg'; ?>" alt="">

                                                <input type="hidden" name="old_main_photo" class="form-control" value="<?php echo !empty($edit_business[0]['main_photo'])?$edit_business[0]['main_photo']:'';?>" >
                                                    <?php } ?>
                                                </label>
                                            </div>
                                        </div>



                                        <div class="col-xs-12">
                                            <button type="submit" class="btn btn-primary">Submit</button>
                                            <button type="button" class="btn btn-primary" onclick="window.history.go(-1); return false;">Cancel</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <!-- Buddy Finder Widget End -->
                        </div>
                        <!-- Widget End -->

                       
                    </div>
                    <!-- Main Sidebar End -->
                            </div>
                            <!-- Filter Nav End -->

                           
                        </div>

                        
                    </div>
                    <!-- Main Content End -->

                   
                </div>
            </div>
        </section>
        <!-- Page Wrapper End -->