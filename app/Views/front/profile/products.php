<?php echo view('front/profile/profile_header'); ?>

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
                            <h2 class="h4 fw--700 widget--title">My Products</h2>

                            <!-- Buddy Finder Widget Start -->
                            <div class="buddy-finder--widget">
                                <form action="#">
                                    <div class="row AdjustRow">
                                         <!-- Cart Items Start -->
                                <?php
                                        for($i=0; $i<count($datalist); $i++)
                                        {
                                    ?>
                                    <div class="col-md-3 col-xs-6 col-xxs-12 pb--30">
                                    <!-- Product Item Start -->
                                    <div class="product--item" data-scroll-reveal="bottom">
                                        <!-- Product Image Start -->
                                        <div class="product--img">
                                            <img src="<?php if(!empty($datalist) && !empty($datalist[$i]['photo_name'])) echo $this->config->item('product_pic_big_url').$datalist[$i]['photo_name']; else echo $this->config->item('asset_images').'small/img-1.jpg'; ?>" alt="">
                                            <img src="><?php if(!empty($datalist) && !empty($datalist[$i]['photo_name'])) echo $this->config->item('product_pic_big_url').$datalist[$i]['photo_name']; else echo $this->config->item('asset_images').'small/img-1.jpg'; ?>" alt="">

                                            <div class="action">
                                                <a href="<?php echo base_url('product_detail/'.$datalist[$i]['id']);?>">
                                                    <i class="fa fa-eye"></i>
                                                    <span>View Details</span>
                                                </a>
                                            </div>
                                        </div>
                                        <!-- Product Image End -->

                                        <!-- Product Info Start -->
                                        <div class="product--info text-center">
                                            <div class="cat">
                                                <p>
                                                    <a href="#" class="btn-link"><?php echo !empty($datalist[$i]['category_name'])?$datalist[$i]['category_name']:'';?></a>
                                                </p>
                                            </div>

                                            <div class="title">
                                                <h3 class="h6">
                                                    <a href="<?php echo base_url('product_detail/'.$datalist[$i]['id']);?>" class="btn-link"><?php echo !empty($datalist[$i]['name'])?$datalist[$i]['name']:'';?></a>
                                                </h3>
                                            </div>


                                            <div class="price text-darkest">
                                                <p class="fa fa-inr">&nbsp;<?php echo !empty($datalist[$i]['price'])?$datalist[$i]['price']:'';?></p>
                                            </div>

                                           
                                        </div>
                                        <!-- Product Info End -->
                                    </div>
                                    <!-- Product Item End -->
                                </div>
                                 <?php } ?>
                                           <!-- Cart Items End -->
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