<?php echo view('front/user/profile_header'); ?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.1/jquery.validate.min.js"></script>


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
                            <h2 class="h4 fw--700 widget--title">Social Media</h2>

                            <!-- Buddy Finder Widget Start -->
                            <div class="buddy-finder--widget">
                            <form  action="<?php echo base_url('user/social-media-update');?>" method="POST" name="socialmedia">
                                    <div class="row">

                                    <?php 
                                        
                                        if(isset($_COOKIE['social_media_update']) && $_COOKIE['social_media_update'] == true)
                                        {
                                            ?>
                                            <div class="col-xs-12 col-xxs-12 success_msg">
                                                <?php  echo $this->lang->line('social_media_update');?>
                                                <br/><br/>
                                             </div>
                                            <?php
                                        }
                                        ?>

                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500">Facebook</span>

                                                    <input type="text" name="facebook" id="facebook"  class="form-control" value="<?php echo !empty($user_data[0]['facebook'])?$user_data[0]['facebook']:'';?>" >
                                                    
                                                </label>

                                            </div>
                                        </div>

                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500">Instagram</span>

                                                    <input type="text" name="instagram" id="instagram" class="form-control" value="<?php echo !empty($user_data[0]['instagram'])?$user_data[0]['instagram']:'';?>">
                                                    
                                                </label>
                                            </div>
                                        </div>

                                       
                                        <div class="row"></div>
                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group">
                                                <label>
                                               
                                                    <span class="text-darker ff--primary fw--500">Twitter</span>

                                                    <input type="text" name="twitter" class="form-control" value="<?php echo !empty($user_data[0]['twitter'])?$user_data[0]['twitter']:'';?>">

                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group">
                                                <label>
                                                   
                                                    <span class="text-darker ff--primary fw--500">LinkedIn</span>

                                                    <input type="text" name="linkedin"  class="form-control" value="<?php echo !empty($user_data[0]['linkedin'])?$user_data[0]['linkedin']:'';?>">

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
       