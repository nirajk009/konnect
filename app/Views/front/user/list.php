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
                            <h2 class="h4 fw--700 widget--title">My Profile</h2>

                            <!-- Buddy Finder Widget Start -->
                            <div class="buddy-finder--widget">

                            <label class="error"><?php echo form_error('website_slug'); ?></label>
                            <form action="<?php echo base_url('user/update_user_profile');?>" method="POST">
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
                                                    <span class="text-darker ff--primary fw--500 control-label">First Name</span>

                                                    <input type="text" name="first_name"  class="form-control" value="<?php echo !empty($user_data[0]['first_name'])?$user_data[0]['first_name']:'';?>" required>

                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group required">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500 control-label">Last Name</span>

                                                    <input type="text" name="last_name" class="form-control" value="<?php echo !empty($user_data[0]['last_name'])?$user_data[0]['last_name']:'';?>" required>

                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500">Email</span>

                                                    <input type="text" name="email"  class="form-control" value="<?php echo !empty($user_data[0]['email'])?$user_data[0]['email']:'';?>" disabled>

                                                </label>
                                            </div>
                                        </div>

                                        

                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500">&nbsp;</span>

                                                    <input type="hidden" name="name" class="form-control"  required>
                                                    <br/><br/>
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group required">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500 control-label">Customize Your Website Address</span>

                                                    <input type="text" name="your_slug" id="your_slug"  class="form-control" value="<?php echo !empty($user_data[0]['website_slug'])?$user_data[0]['website_slug']:'';?>" onkeyup="return set_slug(this.value)" required>

                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group required">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500 control-label">Available Website Address</span>
                                                 
                                                    <input type="hidden" name="website_slug" id="website_slug" class="form-control" value="<?php echo !empty($user_data[0]['website_slug'])?$user_data[0]['website_slug']:'';?>" >
                                                  
                                                    <input type="text" name="web_slug" id="web_slug" class="form-control" value="<?php echo !empty($user_data[0]['website_slug'])?$user_data[0]['website_slug']:'';?>" disabled>

                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group required">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500 control-label">Primary Mobile</span>

                                                    <input type="text" name="mobile_primary" class="form-control" value="<?php echo !empty($user_data[0]['mobile_primary'])?$user_data[0]['mobile_primary']:'';?>" required>

                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500">Secondary Mobile</span>

                                                    <input type="text" name="mobile_secondary"  class="form-control" value="<?php echo !empty($user_data[0]['mobile_secondary'])?$user_data[0]['mobile_secondary']:'';?>" >

                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500">DOB</span>

                                                    <input type="text" name="dob" id="dob" class="form-control" value="<?php echo !empty($user_data[0]['dob'])?dateformat_d_m_Y($user_data[0]['dob']):'';?>" required>

                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500">Anniversary Date</span>

                                                    <input type="text" name="anniversary_date"  class="form-control" value="<?php   echo !empty($user_data[0]['anniversary_date'])?dateformat_d_m_Y($user_data[0]['anniversary_date']):'';?>" >

                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500">Joining Date</span>
                                                    
                                                    <input type="text" name="join_date" class="form-control" value="<?php  echo !empty($user_data[0]['join_date'])?dateformat_d_m_Y($user_data[0]['join_date']):'';?>" disabled >

                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500">Renew Date</span>

                                                    <input type="text" name="expire_date"  class="form-control" value="<?php echo !empty($user_data[0]['expire_date'])?dateformat_d_m_Y($user_data[0]['expire_date']):'';?>" disabled >

                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-xs-12 col-xxs-12">
                                            <div class="form-group required">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500 control-label">Address</span>

                                                    <input type="text" name="address" class="form-control" value="<?php echo !empty($user_data[0]['address'])?$user_data[0]['address']:'';?>" required>

                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group required">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500 control-label">Country</span>
                                                    <select name="country_id" id="country_id" class="form-control form-sm" >
                                                    <option value=""><?php echo $this->lang->line('select_country_name')?></option>
                                                        <?php if(!empty($country)){
                                                        foreach($country as $val){
                                                            ?>
                                                            <option value="<?php echo $val['id']; ?>" <?php if(!empty($user_data[0]['country_id']) && $user_data[0]['country_id'] == $val['id']) echo 'selected'; ?>><?php echo ucwords($val['country_name']); ?></option>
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
                                                    <span class="text-darker ff--primary fw--500 control-label">State</span>
                                                    <select name="state_id" id="state_id" class="form-control form-sm state statecls" >
                                                    <option value=""><?php echo $this->lang->line('select_state_name')?>1</option>
                                                        <?php if(!empty($state)){
                                                        foreach($state as $val){
                                                            ?>
                                                            <option value="<?php echo $val['id']; ?>" <?php if(!empty($user_data[0]['state_id']) && $user_data[0]['state_id'] == $val['id']) echo 'selected'; ?>><?php echo ucwords($val['state_name']); ?></option>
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
                                                            <option value="<?php echo $val['id']; ?>" <?php if(!empty($user_data[0]['city_id']) && $user_data[0]['city_id'] == $val['id']) echo 'selected'; ?>><?php echo ucwords($val['city_name']); ?></option>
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
                                                            <option value="<?php echo $val['id']; ?>" <?php if(!empty($user_data[0]['area_id']) && $user_data[0]['area_id'] == $val['id']) echo 'selected'; ?>><?php echo ucwords($val['area_name']); ?></option>
                                                            <?php
                                                        }
                                                        } ?>
                                                    </select>               
                                                </label>
                                            </div>
                                        </div>


                                        <div class="col-xs-12">
                                            <button type="submit" class="btn btn-primary">Submit</button>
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