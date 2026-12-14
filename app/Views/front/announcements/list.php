<?php // pr($datalist);?>
<!-- Page Header Start -->
        <div class="page--header pt--60 pb--60 text-center" data-bg-img="<?=$this->config->item('front_img_path')?>page-header-img/2.png" data-overlay="0.85">
            <div class="container">
                <div class="title">
                    <h2 class="h1 text-white">Konnect Announcements</h2>
                </div>

                <ul class="breadcrumb text-gray ff--primary">
                    <li><a href="<?php echo base_url();?>" class="btn-link">Home</a></li>
                    <li class="active"><span class="text-primary">Announcements</span></li>
                </ul>
            </div>
        </div>
        <!-- Page Header End -->

        <!-- Page Wrapper Start -->
        <section class="page--wrapper pt--80 pb--20">
            <div class="container">
                <div class="row">
                    <!-- Main Content Start -->
                    <div class="main--content col-md-12 pb--60" data-trigger="stickyScroll">
                        <div class="main--content-inner drop--shadow">
                            <!-- Topics List Start -->
                            <div class="topics--list">
                                <table class="table">
                                    <thead class="ff--primary fs--14 text-darkest">
                                        <tr>
                                            <th><b>Konnect Announcements</b></th>

                                            <th><b>Author</b></th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                    <?php
                                        for($i=0; $i<count($datalist); $i++)
                                        {
                                    ?>
                                        <tr>
                                            <td>
                                                <h4 class="h6 fw--500 text-darkest"><?php echo !empty($datalist[$i]['title'])?$datalist[$i]['title']:'';?></h4>

                                                <p><?php echo !empty($datalist[$i]['description'])?$datalist[$i]['description']:'';?></p>
                                            </td>
                                            
                                            <td>
                                                <p><?php echo !empty($datalist[$i]['created_date'])?date("j F Y", strtotime($datalist[$i]['created_date'])):'';?></p>

                                                <a href="member-activity-personal.html" class="topic--author">
                                                    <span class="name"><?php echo !empty($datalist[$i]['author'])?$datalist[$i]['author']:'';?></span>
                                                    <span class="avatar"><img src="<?php echo !empty($datalist[$i]['image'])? $this->config->item('testimonial_pic_thumb_url').$datalist[$i]['image']:'';?>" alt=""></span>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                       
                                    </tbody>
                                </table>
                            </div>
                            <!-- Topics List End -->
                        </div>
                    </div>
                    <!-- Main Content End -->

                    <!-- Main Sidebar Start -->
                    
                    <!-- Main Sidebar End -->
                </div>
            </div>
        </section>
        <!-- Page Wrapper End -->