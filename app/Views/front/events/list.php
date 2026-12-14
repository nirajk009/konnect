<?php // pr($datalist);?>
<!-- Page Header Start -->
<div class="page--header pt--60 pb--60 text-center" data-bg-img="<?=$this->config->item('front_img_path')?>page-header-img/1.png" data-overlay="0.85">
            <div class="container">
                <div class="title">
                    <h2 class="h1 text-white"><?php echo $front_data['main_title'];?></h2>
                </div>

                <ul class="breadcrumb text-gray ff--primary">
                    <li><a href="<?php echo base_url();?>" class="btn-link">Home</a></li>
                    <li class="active"><span class="text-primary"><?php echo $front_data['main_title'];?></span></li>
                </ul>
            </div>
        </div>
        <!-- Page Header End -->

        <!-- Page Wrapper Start -->
        <section class="page--wrapper pt--80 pb--20">
            <div class="container">
                <div class="row">
                    <!-- Main Content Start -->
                    <div class="main--content col-md-12 pb--30 float--right float--md-none" data-trigger="stickyScroll">
                        <div class="main--content-inner">

                         <!-- Filter Nav Start -->
                         <div class="filter--nav pb--30 clearfix">
                                <div class="filter--link float--left">
                                    <h2 class="h4">Upcoming and Running Events</h2>
                                </div>
                            </div>
                            <!-- Filter Nav End -->

                            <div class="row MasonryRow">
                            <?php
                                for($i=0; $i<count($upcoming_events); $i++)
                                {
                            ?>
                                <div class="col-sm-6 col-xs-12 pb--30">
                                    <!-- Post Item Start -->
                                    <div class="post--item" data-scroll-reveal="bottom">
                                        <!-- Post Image Start -->
                                        <div class="post--img">
                                            <a href="<?php echo base_url().'event_detail/'.$upcoming_events[$i]['id'];?>"><img src="<?php echo !empty($upcoming_events[$i]['image'])? $this->config->item('event_pic_big_url').$upcoming_events[$i]['image']:'';?>" alt=""></a>
                                        </div>
                                        <!-- Post Image End -->

                                        <!-- Post Info Start -->
                                        <div class="post--info">
                                            <!-- Post Meta Start -->
                                            <div class="post--meta">
                                                <ul class="nav">
                                               
                                                    <li>
                                                        <a href="#">
                                                            <i class="mr--8 fa fa-calendar-o"></i>
                                                            <span>
                                                                <?php echo !empty($upcoming_events[$i]['start_time'])?date("j F Y h:i:a", strtotime($upcoming_events[$i]['start_time'])):'';?>
                                                                <?php echo !empty($upcoming_events[$i]['end_time'])? ' - '.date("j F Y h:i:a", strtotime($upcoming_events[$i]['end_time'])):'';?>
                                                            </span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#">
                                                            <i class="mr--8 fa fa-money"></i>
                                                            <span>
                                                            <i class="mr--8 fa fa-inr"></i><?php echo !empty($upcoming_events[$i]['registration_fees'])?$upcoming_events[$i]['registration_fees']:'';?></span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                    <i class="mr--8 fa fa-address-card-o"></i>
                                                        <a href="#">
                                                            <span><?php echo !empty($upcoming_events[$i]['address'])?$upcoming_events[$i]['address']:'';?></span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <!-- Post Meta End -->

                                            <!-- Post Title Start -->
                                            <div class="post--title mt--10">
                                                <h3 class="h6">
                                                    <a href="<?php echo base_url().'event_detail/'.$upcoming_events[$i]['id'];?>" class="btn-link"><?php echo !empty($upcoming_events[$i]['name'])?$upcoming_events[$i]['name']:'';?></a>
                                                </h3>
                                            </div>
                                            <!-- Post Title End -->

                                            <!-- Post Meta Start -->
                                           <!-- <div class="post--meta">
                                                <ul class="nav">
                                                    <li>
                                                        <i class="mr--8 fa fa-folder-open-o"></i>

                                                        <a href="#"><span>Travel</span></a>
                                                    </li>
                                                    <li>
                                                        <i class="mr--8 fa fa-tags"></i>

                                                        <a href="#"><span>Lifestyle</span></a>
                                                        <a href="#"><span>Study</span></a>
                                                        <a href="#"><span>Walkout</span></a>
                                                    </li>
                                                </ul>
                                            </div>-->
                                            <!-- Post Meta End -->

                                            <!-- Post Content Start -->
                                            <div class="post--content text-darker mt--10">
                                                <p><?php echo !empty($upcoming_events[$i]['description'])?$upcoming_events[$i]['description']:'';?></p>
                                            </div>
                                            <!-- Post Content End -->

                                            <!-- Post Action Start -->
                                            <div class="post--action text-darkest mt--8">
                                                <a href="<?php echo base_url().'event_detail/'.$upcoming_events[$i]['id'];?>" class="btn-link">Continue Reading<i class="ml--10 text-primary fa fa-caret-right"></i></a>
                                            </div>
                                            <!-- Post Action End -->
                                        </div>
                                        <!-- Post Info End -->
                                    </div>
                                    <!-- Post Item End -->
                                </div>
                            <?php } ?>
                                

                            <!--     <div class="col-xs-12 pb--30">
                                    Page Count Start 
                                    <div class="page--count">
                                        <label class="ff--primary fs--14 fw--500 text-darker">
                                            <span>Viewing</span>

                                            <a href="#" class="btn-link"><i class="fa fa-caret-left"></i></a>
                                            <input type="number" name="page-count" value="01" class="form-control form-sm">
                                            <a href="#" class="btn-link"><i class="fa fa-caret-right"></i></a>

                                            <span>of 68</span>
                                        </label>
                                    </div>
                                   Page Count End
                                </div> -->
                            </div>


                            <!-- Past Events-->

                             <!-- Filter Nav Start -->
                         <div class="filter--nav pb--30 clearfix">
                                <div class="filter--link float--left">
                                    <h2 class="h4">Past Events</h2>
                                </div>
                            </div>
                            <!-- Filter Nav End -->

                            <div class="row MasonryRow">
                            <?php
                                for($i=0; $i<count($past_events); $i++)
                                {
                            ?>
                                <div class="col-sm-6 col-xs-12 pb--30">
                                    <!-- Post Item Start -->
                                    <div class="post--item" data-scroll-reveal="bottom">
                                        <!-- Post Image Start -->
                                        <div class="post--img">
                                            <a href="<?php echo base_url().'event_detail/'.$past_events[$i]['id'];?>"><img src="<?php echo !empty($past_events[$i]['image'])? $this->config->item('event_pic_big_url').$past_events[$i]['image']:'';?>" alt=""></a>
                                        </div>
                                        <!-- Post Image End -->

                                        <!-- Post Info Start -->
                                        <div class="post--info">
                                            <!-- Post Meta Start -->
                                            <div class="post--meta">
                                                <ul class="nav">
                                               
                                                    <li>
                                                        <a href="#">
                                                            <i class="mr--8 fa fa-calendar-o"></i>
                                                            <span>
                                                                <?php echo !empty($past_events[$i]['start_time'])?date("j F Y h:i:a", strtotime($past_events[$i]['start_time'])):'';?>
                                                                <?php echo !empty($past_events[$i]['end_time'])? ' - '.date("j F Y h:i:a", strtotime($past_events[$i]['end_time'])):'';?>
                                                            </span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#">
                                                            <i class="mr--8 fa fa-money"></i>
                                                            <span>
                                                            <i class="mr--8 fa fa-inr"></i><?php echo !empty($past_events[$i]['registration_fees'])?$past_events[$i]['registration_fees']:'';?></span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                    <i class="mr--8 fa fa-address-card-o"></i>
                                                        <a href="#">
                                                            <span><?php echo !empty($past_events[$i]['address'])?$past_events[$i]['address']:'';?></span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <!-- Post Meta End -->

                                            <!-- Post Title Start -->
                                            <div class="post--title mt--10">
                                                <h3 class="h6">
                                                    <a href="<?php echo base_url().'event_detail/'.$past_events[$i]['id'];?>" class="btn-link"><?php echo !empty($past_events[$i]['name'])?$past_events[$i]['name']:'';?></a>
                                                </h3>
                                            </div>
                                            <!-- Post Title End -->

                                            <!-- Post Meta Start -->
                                           <!-- <div class="post--meta">
                                                <ul class="nav">
                                                    <li>
                                                        <i class="mr--8 fa fa-folder-open-o"></i>

                                                        <a href="#"><span>Travel</span></a>
                                                    </li>
                                                    <li>
                                                        <i class="mr--8 fa fa-tags"></i>

                                                        <a href="#"><span>Lifestyle</span></a>
                                                        <a href="#"><span>Study</span></a>
                                                        <a href="#"><span>Walkout</span></a>
                                                    </li>
                                                </ul>
                                            </div>-->
                                            <!-- Post Meta End -->

                                            <!-- Post Content Start -->
                                            <div class="post--content text-darker mt--10">
                                                <p><?php echo !empty($past_events[$i]['description'])?$past_events[$i]['description']:'';?></p>
                                            </div>
                                            <!-- Post Content End -->

                                            <!-- Post Action Start -->
                                            <div class="post--action text-darkest mt--8">
                                                <a href="<?php echo base_url().'event_detail/'.$past_events[$i]['id'];?>" class="btn-link">Continue Reading<i class="ml--10 text-primary fa fa-caret-right"></i></a>
                                            </div>
                                            <!-- Post Action End -->
                                        </div>
                                        <!-- Post Info End -->
                                    </div>
                                    <!-- Post Item End -->
                                </div>
                            <?php } ?>
                                

                            <!--     <div class="col-xs-12 pb--30">
                                    Page Count Start 
                                    <div class="page--count">
                                        <label class="ff--primary fs--14 fw--500 text-darker">
                                            <span>Viewing</span>

                                            <a href="#" class="btn-link"><i class="fa fa-caret-left"></i></a>
                                            <input type="number" name="page-count" value="01" class="form-control form-sm">
                                            <a href="#" class="btn-link"><i class="fa fa-caret-right"></i></a>

                                            <span>of 68</span>
                                        </label>
                                    </div>
                                   Page Count End
                                </div> -->
                            </div>
                        </div>
                    </div>
                    <!-- Main Content End -->

                   
                </div>
            </div>
        </section>
        <!-- Page Wrapper End -->