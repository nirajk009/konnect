 <!-- Page Header Start -->

        <div class="page--header pt--60 pb--60 text-center" data-bg-img="<?=$this->config->item('front_img_path')?>page-header-img/3.png" data-overlay="0.85">
            <div class="container">
                <div class="title">
                    <h2 class="h1 text-white banner_title"><?php echo !empty($datalist[0]['name'])? $datalist[0]['name']:'';?></h2>
                </div>

                <ul class="breadcrumb text-gray ff--primary">
                    <li><a href="<?php echo base_url();?>" class="btn-link banner_bc_link">Home</a></li>
                    <li><a href="<?php echo base_url('preview/business/'.$datalist[0]['user_id']);?>" class="btn-link banner_bc_link">Business</a></li>
                    <li class="active"><span class="text-primary banner_bc_link"><?php echo $front_data['main_title'];?></span></li>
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
                                    <a href="#"><img src="<?php echo !empty($datalist[0]['main_photo'])? $this->config->item('business_pic_big_url').$datalist[0]['main_photo']:'';?>" alt=""></a>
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
                                                                                <span><?php echo !empty($datalist[0]['category_name'])?$datalist[0]['category_name']:'';?></span>
                                                                            </a>
                                                                        </li>
                                                                
                                                                        <li>
                                                                            <a href="<?php echo !empty($datalist[0]['website'])?$datalist[0]['website']:'#';?>" target="_blank">
                                                                                <i class="mr--8 fa fa-globe"></i>
                                                                                <span>
                                                                                <?php echo !empty($datalist[0]['website'])?$datalist[0]['website']:'';?>
                                                                                </span>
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
                                                    <a href="<?php echo base_url().'event_detail/'.$datalist[0]['id'];?>" class="btn-link"><?php echo !empty($datalist[0]['name'])?$datalist[0]['name']:'';?></a>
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

                                           
                                        </div>
                                        <!-- Post Info End -->
                            </div>
                            <!-- Post Item End -->

                        
                           
                        
                        </div>
                    </div>
                    <!-- Main Content End -->

                    
                </div>
            </div>
        </section>
        <!-- Page Wrapper End -->