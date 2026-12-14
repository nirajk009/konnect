<?php echo view('front/profile/profile_header'); ?>

<style>
.main--sidebar .widget {
    border: 0px solid #e5e5e5 !important; 
}
</style>
        <!-- Page Wrapper Start -->
        <section class="page--wrapper pt--80 pb--20">
            <div class="container">
                <div class="row">
                    <!-- Main Content Start -->
                    <div class="main--content col-md-12 pb--60" data-trigger="stickyScroll">
                        <div class="main--content-inner drop--shadow">
                            <!-- Content Nav Start -->
                            <div class="content--nav pb--30">
                                 <?php echo view('front/profile/profile_menu'); ?>
                            </div>
                            <!-- Content Nav End -->

                            <!-- Filter Nav Start -->
                            <div class="filter--nav pb--60 clearfix">
                                 <!-- Main Sidebar Start -->
                    <div class="main--sidebar col-md-12 pb--60" data-trigger="stickyScroll">
                        <!-- Widget Start -->
                        <div class="widget">
                            

                            <div class="col-xs-10 col-xxs-12">
                                <h2 class="h4 fw--700 widget--title">My Business</h2> 
                            </div>
                           
                            <br/><br/>

                            <!-- Buddy Finder Widget Start -->
                            <div class="buddy-finder--widget">
                                <form action="#">
                                    <div class="row">
                                         <!-- Cart Items Start -->
                                        <div class="cart--items pb--60">
                                          
                                                <!-- Filter Nav End -->

                                                <div class="row MasonryRow">
                                                <?php
                                                    for($i=0; $i<count($business_list); $i++)
                                                    {
                                                ?>
                                                    <div class="col-sm-6 col-xs-12 pb--30">
                                                        <!-- Post Item Start -->
                                                        <div class="post--item" data-scroll-reveal="bottom">
                                                            <!-- Post Image Start -->
                                                            <div class="post--img">
                                                                <a href="<?php echo base_url().'business_detail/'.$business_list[$i]['id'];?>"><img src="<?php if(!empty($business_list) && !empty($business_list[$i]['main_photo'])) echo $this->config->item('business_pic_big_url').$business_list[$i]['main_photo']; else echo $this->config->item('asset_images').'small/img-1.jpg'; ?>" alt=""></a>
                                                            </div>
                                                            <!-- Post Image End -->

                                                            <!-- Post Info Start -->
                                                            <div class="post--info">
                                                                <!-- Post Meta Start -->
                                                                <div class="post--meta">
                                                                    <ul class="nav">

                                                                    <li>
                                                                        <i class="mr--8 fa fa-address-card-o"></i>
                                                                            <a href="#">
                                                                                <span><?php echo !empty($business_list[$i]['category_name'])?$business_list[$i]['category_name']:'';?></span>
                                                                            </a>
                                                                        </li>
                                                                
                                                                        <li>
                                                                            <a href="<?php echo !empty($business_list[$i]['website'])?$business_list[$i]['website']:'#';?>" target="_blank">
                                                                                <i class="mr--8 fa fa-globe"></i>
                                                                                <span>
                                                                                <?php echo !empty($business_list[$i]['website'])?$business_list[$i]['website']:'';?>
                                                                                </span>
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                        <i class="mr--8 fa fa-address-card-o"></i>
                                                                            <a href="#">
                                                                                <span><?php echo !empty($business_list[$i]['address'])?$business_list[$i]['address']:'';?></span>
                                                                            </a>
                                                                        </li>
                                                                       
                                                                    </ul>
                                                                </div>
                                                                <!-- Post Meta End -->

                                                                <!-- Post Title Start -->
                                                                <div class="post--title mt--10">
                                                                    <h3 class="h6">
                                                                        <a href="<?php echo base_url().'business_detail/'.$business_list[$i]['id'];?>" class="btn-link"><?php echo !empty($business_list[$i]['name'])?$business_list[$i]['name']:'';?></a>
                                                                    </h3>
                                                                </div>
                                                               
                                                                <!-- Post Content Start -->
                                                                <div class="post--content text-darker mt--10">
                                                                    <p><?php echo !empty($business_list[$i]['description'])?substr($business_list[$i]['description'],0,200):'';?></p>
                                                                </div>
                                                                <!-- Post Content End -->

                                                                <!-- Post Action Start -->
                                                                <div class="post--action text-darkest mt--8">
                                                                    <a href="<?php echo base_url().'business_detail/'.$business_list[$i]['id'];?>" class="btn-link">View More Detail<i class="ml--10 text-primary fa fa-caret-right"></i></a>
                                                                </div>
                                                                <!-- Post Action End -->
                                                            </div>
                                                            <!-- Post Info End -->
                                                        </div>
                                                        <!-- Post Item End -->
                                                    </div>
                                                <?php } ?>

                                                </div>
                                            </div>
                                     </div>
                            <!-- Cart Items End -->
                                   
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