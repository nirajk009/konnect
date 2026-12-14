 <!-- Page Header Start -->
        <div class="page--header pt--60 pb--60 text-center" data-bg-img="img/page-header-img/bg.jpg" data-overlay="0.85">
            <div class="container">
                <div class="title">
                    <h2 class="h1 text-white"><?php echo !empty($datalist[0]['title'])? $datalist[0]['title']:'';?></h2>
                </div>

                <ul class="breadcrumb text-gray ff--primary">
                    <li><a href="<?php echo base_url();?>" class="btn-link">Home</a></li>
                    <li><a href="<?php echo base_url().'exhibitions';?>" class="btn-link">exhibitions</a></li>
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
                    <div class="main--content col-md-12 pb--30" data-trigger="stickyScroll">
                        <div class="main--content-inner">
                            <!-- Post Item Start -->
                            <div class="post--item post--single pb--30">
                                <!-- Post Image Start -->
                                <div class="post--img">
                                    <a href="#"><img src="<?php echo !empty($datalist[0]['image'])? $this->config->item('exhibition_pic_big_url').$datalist[0]['image']:'';?>" alt=""></a>
                                </div>
                                <!-- Post Image End -->

                               <!-- Post Info Start -->
                               <div class="post--info">
                                            <!-- Post Meta Start -->
                                            <div class="post--meta">
                                                <ul class="nav">
                                                <li>
                                                        <a href="#">
                                                            <img src="<?=$this->config->item('front_img_path').'posts-img/avatar-small-01.jpg';?>" alt="">
                                                            <span><?php echo !empty($datalist[0]['username'])?$datalist[0]['username']:'';?></span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#">
                                                            <i class="mr--8 fa fa-calendar-o"></i>
                                                            <span>
                                                                <?php echo !empty($datalist[0]['start_time'])?date("j F Y h:i:a", strtotime($datalist[0]['start_time'])):'';?>
                                                                <?php echo !empty($datalist[0]['end_time'])? ' - '.date("j F Y h:i:a", strtotime($datalist[0]['end_time'])):'';?>
                                                            </span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#">
                                                            <i class="mr--8 fa fa-money"></i>
                                                            <span>
                                                            <i class="mr--8 fa fa-inr"></i><?php echo !empty($datalist[0]['registration_fees'])?$datalist[0]['registration_fees']:'';?></span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                    <i class="mr--8 fa fa-address-card-o"></i>
                                                        <a href="#">
                                                            <span><?php echo !empty($datalist[0]['address'])?$datalist[0]['address']:'';?></span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <!-- Post Meta End -->

                                            <!-- Post Title Start -->
                                            <div class="post--title mt--10">
                                                <h3 class="h6">
                                                    <a href="<?php echo base_url().'exhibition_detail/'.$datalist[0]['id'];?>" class="btn-link"><?php echo !empty($datalist[0]['name'])?$datalist[0]['name']:'';?></a>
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
                                                <p><?php echo !empty($datalist[0]['description'])?$datalist[0]['description']:'';?></p>
                                            </div>
                                            <!-- Post Content End -->

                                            <!-- Post Action Start -->
                                            <div class="post--action text-darkest mt--8">
                                                <a href="<?php echo base_url().'exhibition_detail/'.$datalist[0]['id'];?>" class="btn-link">Continue Reading<i class="ml--10 text-primary fa fa-caret-right"></i></a>
                                            </div>
                                            <!-- Post Action End -->
                                        </div>
                                        <!-- Post Info End -->
                            </div>
                            <!-- Post Item End -->

                        
                           

                            <!-- Related Posts Start -->
                            <div class="related--posts pt--40">
                                <h4 class="h4 pb--20">You May Also Like It</h4>

                                <div class="row AdjustRow">
                                <?php
                                    for($i=0; $i<count($random_data); $i++)
                                    {
                                ?>
                                    <div class="col-md-6 pb--30">
                                        <!-- Post Item Start -->
                                        <div class="post--item">
                                            <!-- Post Image Start -->
                                            <div class="post--img">
                                                <a href="<?php echo base_url().'exhibition_detail/'.$random_data[$i]['id'];?>"><img src="<?php echo !empty($random_data[$i]['image'])? $this->config->item('exhibition_pic_big_url').$random_data[$i]['image']:'';?>" alt=""></a>
                                            </div>
                                            <!-- Post Image End -->

                                            <!-- Post Info Start -->
                                            <div class="post--info">
                                                <!-- Post Meta Start -->
                                            <div class="post--meta">
                                                <ul class="nav">
                                                <li>
                                                        <a href="#">
                                                            <img src="<?=$this->config->item('front_img_path').'posts-img/avatar-small-01.jpg';?>" alt="">
                                                            <span><?php echo !empty($random_data[$i]['username'])?$random_data[$i]['username']:'';?></span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#">
                                                            <i class="mr--8 fa fa-calendar-o"></i>
                                                            <span>
                                                                <?php echo !empty($random_data[$i]['start_time'])?date("j F Y h:i:a", strtotime($random_data[$i]['start_time'])):'';?>
                                                                <?php echo !empty($random_data[$i]['end_time'])? ' - '.date("j F Y h:i:a", strtotime($random_data[$i]['end_time'])):'';?>
                                                            </span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#">
                                                            <i class="mr--8 fa fa-money"></i>
                                                            <span>
                                                            <i class="mr--8 fa fa-inr"></i><?php echo !empty($random_data[$i]['registration_fees'])?$random_data[$i]['registration_fees']:'';?></span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                    <i class="mr--8 fa fa-address-card-o"></i>
                                                        <a href="#">
                                                            <span><?php echo !empty($random_data[$i]['address'])?$random_data[$i]['address']:'';?></span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <!-- Post Meta End -->

                                                <!-- Post Title Start -->
                                                <div class="post--title mt--10">
                                                    <h3 class="h6">
                                                        <a href="<?php echo base_url().'exhibition_detail/'.$random_data[$i]['id'];?>" class="btn-link"><?php echo !empty($random_data[$i]['name'])? $random_data[$i]['name']:'';?></a>
                                                    </h3>
                                                </div>
                                                <!-- Post Title End -->

                                                

                                                <!-- Post Content Start -->
                                                <div class="post--content text-darker mt--10">
                                                <?php echo !empty($random_data[$i]['description'])? $random_data[$i]['description']:'';?>
                                                </div>
                                                <!-- Post Content End -->

                                                <!-- Post Action Start -->
                                                <div class="post--action text-darkest mt--8">
                                                    <a href="<?php echo base_url().'exhibition_detail/'.$random_data[$i]['id'];?>" class="btn-link">Continue Reading<i class="ml--10 text-primary fa fa-caret-right"></i></a>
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
                            <!-- Related Posts End -->

                            
                        </div>
                    </div>
                    <!-- Main Content End -->

                    
                </div>
            </div>
        </section>
        <!-- Page Wrapper End -->