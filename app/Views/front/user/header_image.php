<?php echo view('front/user/profile_header'); ?>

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
                            <h2 class="h4 fw--700 widget--title">Header Image</h2>

                            <!-- Buddy Finder Widget Start -->
                            <div class="buddy-finder--widget">
                                <form  autocomplete="off" action="<?php echo base_url('user/update_header_image');?>" method="POST" enctype="multipart/form-data"  id="dataform">
                                    <div class="row">
                                        <div class="col-xs-6 col-xxs-12">
                                        <?php 
                                        
                                        if(isset($_COOKIE['password_change_succ']) && $_COOKIE['password_change_succ'] == true)
                                        {
                                            ?>
                                            <div class="success_msg">
                                                <?php  echo $this->lang->line('password_change_succ');?>
                                                <br/><br/>
                                             </div>
                                            <?php
                                        }
                                        ?>
                                            <div class="form-group required">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500 control-label">Header Image</span>
                                                    <input type="file" name="header_image"  class="form-control" >
                                                </label>
                                                <div class="error_msg"><?php echo form_error('oldpassword'); ?></div>
                                            </div>
                                        </div>

                                         <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500">&nbsp;</span>
                                                    <img src="<?php 

                                                    $header_image = $user_data[0]['header_image'];
                                                    $thumb_dir = $this->config->item('user_header_thumb_path');
                                                    
                                                    if(!empty($user_data) && !empty($user_data[0]['header_image']) && file_exists($thumb_dir.$header_image)) echo $this->config->item('user_header_thumb_url').$user_data[0]['header_image']; else echo $this->config->item('front_img_path').'cover-header-img/bg-01.jpg'; ?>" alt="">
                                                </label>
                                            </div>
                                        </div>


                                        <div class="col-xs-6 col-xxs-12">
                                        <div class="form-group required">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500 control-label">Business Logo Icon</span>
                                                    <input type="file" name="business_logo"  class="form-control" >
                                                </label>
                                            </div>
                                        </div>

                                         <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500">&nbsp;</span>
                                                    <img src="<?php 

                                                    $business_logo = !empty($user_data[0]['business_logo'])?$user_data[0]['business_logo']:'';
                                                    $thumb_dir = $this->config->item('user_business_thumb_path');
                                                    
                                                    if(!empty($user_data) && !empty($user_data[0]['business_logo']) && file_exists($thumb_dir.$business_logo)) echo $this->config->item('user_business_thumb_url').$user_data[0]['business_logo']; else echo $this->config->item('front_img_path').'cover-header-img/avatar-01.jpg'; ?>" alt="">
                                                </label>
                                            </div>
                                        </div>

                                        
                                        
                                       <!-- <div class="col-xs-12 col-xxs-12">
                                            <div class="form-group required">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500 control-label">Confirm New Password</span>
                                                    <input type="password" name="cpassword" class="form-control" required>
                                                </label>
                                                <div class="error_msg"><?php // echo form_error('cpassword'); ?></div>
                                            </div>
                                        </div> -->

                                        <div class="col-xs-12">
                                            <button type="submit" name="submit" class="btn btn-primary" value="Submit">Submit</button>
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