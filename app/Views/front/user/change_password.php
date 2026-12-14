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
                            <h2 class="h4 fw--700 widget--title">Change Password</h2>

                            <!-- Buddy Finder Widget Start -->
                            <div class="buddy-finder--widget">
                                <form  autocomplete="off" action="<?php echo base_url('user/password_update');?>" method="POST">
                                    <div class="row">
                                        <div class="col-xs-12 col-xxs-12">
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
                                                    <span class="text-darker ff--primary fw--500 control-label">Current Password</span>
                                                    <input type="password" name="oldpassword"  class="form-control" required>
                                                </label>
                                                <div class="error_msg"><?php echo form_error('oldpassword'); ?></div>
                                            </div>
                                        </div>

                                        <div class="col-xs-12 col-xxs-12">
                                            <div class="form-group required">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500 control-label">New Password</span>
                                                    <input type="password" name="password" class="form-control" required>
                                                </label>
                                                <div class="error_msg"><?php echo form_error('password'); ?></div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-xs-12 col-xxs-12">
                                            <div class="form-group required">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500 control-label">Confirm New Password</span>
                                                    <input type="password" name="cpassword" class="form-control" required>
                                                </label>
                                                <div class="error_msg"><?php echo form_error('cpassword'); ?></div>
                                            </div>
                                        </div>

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