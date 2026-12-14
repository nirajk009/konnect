<?php
 //pr($banners); exit;
?>
 <!-- Banner Section Start -->
        <section class="banner--section">
            <!-- Banner Slider Start -->
            <div class="banner--slider owl-carousel" data-owl-dots="true" data-owl-dots-style="2">
                <!-- Banner Item Start -->
				<?php
					for($i=0; $i<count($banners); $i++)
					{
				?>
                <div class="banner--item" data-bg-img="<?=$this->config->item('banner_pic_big_url').$banners[$i]['image'];?>" data-overlay="0.75">
                    <div class="vc--parent">
                        <div class="vc--child">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-10 col-md-offset-1">
                                        <!-- Banner Content Start -->
                                        <?php /* <div class="banner--content pt--70 pb--80 text-center">
                                            <div class="title">
                                                <h1 class="h1 text-lightgray"><?php echo $banners[$i]['title'];?></h1> 
                                            </div>
											<!--
                                            <div class="sub-title">
                                                <h2 class="h2 text-lightgray">Connect, Share &amp; Engage</h2>
                                            </div>
											-->
                                            <div class="desc text-gray fs--16">
                                                <p><?php echo $banners[$i]['description'];?></p>
                                            </div>
											<!--
                                            <div class="action text-uppercase">
                                                <a href="#" class="btn btn-white">Learn More</a>
                                                <a href="#" class="btn btn-primary">See Members</a>
                                            </div>
											-->
                                        </div> */ ?>
                                        <!-- Banner Content End -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
					<?php } ?>
                <!-- Banner Item End -->

               
            </div>
            <!-- Banner Slider End -->
        </section>
        <!-- Banner Section End -->

        <!-- Features Section Start -->
        <section class="section bg-lighter pt--80 pb--40">
            <div class="container">
                <div class="row AdjustRow">
                    <div class="col-md-3 col-xs-6 col-xxs-12 pb--40">
                        <!-- Feature Item Start -->
                        <div class="feature--item bg-default text-center">
                            <div class="title">
                                <h2 class="h1 ff--default text-primary"><span data-trigger="counterup">500</span>+</h2>
                            </div>

                            <div class="sub-title">
                                <h3 class="h2 fs--16">Registered Members</h3>
                            </div>

                           <!-- <div class="desc">
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                            </div> -->
                        </div>
                        <!-- Feature Item End -->
                    </div>

                    <div class="col-md-3 col-xs-6 col-xxs-12 pb--40">
                        <!-- Feature Item Start -->
                        <div class="feature--item bg-default text-center">
                            <div class="title">
                                <h2 class="h1 ff--default text-primary"><span data-trigger="counterup">5</span>cr+</h2>
                            </div>

                            <div class="sub-title">
                                <h3 class="h2 fs--16">Business Received</h3>
                            </div>

                          <!--  <div class="desc">
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                            </div> -->
                        </div>
                        <!-- Feature Item End -->
                    </div>

                    <div class="col-md-3 col-xs-6 col-xxs-12 pb--40">
                        <!-- Feature Item Start -->
                        <div class="feature--item bg-default text-center">
                            <div class="title">
                                <h2 class="h1 ff--default text-primary"><span data-trigger="counterup">10</span></h2>
                            </div>

                            <div class="sub-title">
                                <h3 class="h2 fs--16">Number of Chapters</h3>
                            </div>
                            <!--
                            <div class="desc">
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                            </div> -->
                        </div>
                        <!-- Feature Item End -->
                    </div>

                    <div class="col-md-3 col-xs-6 col-xxs-12 pb--40">
                        <!-- Feature Item Start -->
                        <div class="feature--item bg-default text-center">
                            <div class="title">
                                <h2 class="h1 ff--default text-primary"><span data-trigger="counterup">07</span></h2>
                            </div>

                            <div class="sub-title">
                                <h3 class="h2 fs--16">Number of Cities</h3>
                            </div>
                            <!--
                            <div class="desc">
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                            </div> -->
                        </div>
                        <!-- Feature Item End -->
                    </div>
                </div>
            </div>
        </section>
        <!-- Features Section End -->

        <!-- How It Works Section Start -->
        <section class="section pt--70 pb--40">
            <div class="container">
                <!-- Section Title Start -->
                <div class="section--title pb--50 text-center">
                    <div class="title">
                        <h2 class="h2">How to join us?</h2>
                    </div>

                    <div class="sub-title">
                        <p>There are 4 ways you can be a part of our family and get Konnected Pan-India!</p>
                    </div>
                </div>
                <!-- Section Title End -->

                <div class="row">
                    <div class="col-md-7 pb--40">
                        <div class="row gutter--15 AdjustRow" data-scroll-reveal="group">
                            <div class="col-xs-4 pb--15">
                                <img src="<?=$this->config->item('front_img_path')?>how-it-works-img/1.png" alt="">
                            </div>

                            <div class="col-xs-4 pb--15">
                                <img src="<?=$this->config->item('front_img_path')?>how-it-works-img/2.png" alt="">
                            </div>

                            <div class="col-xs-4 pb--15">
                                <img src="<?=$this->config->item('front_img_path')?>how-it-works-img/3.png" alt="">
                            </div>

                            <div class="col-xs-12">
                                <img src="<?=$this->config->item('front_img_path')?>how-it-works-img/4.png" alt="">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-5 pb--40">
                        <!-- Info Items Start -->
                        <div class="info--items" data-scroll-reveal="group">
                            <!-- Info Item Start -->
                            <div class="info--item clearfix">
                                <div class="icon">
                                    <img src="<?=$this->config->item('front_img_path')?>how-it-works-img/icon-01.png" alt="">
                                </div>

                                <div class="info">
                                    <div class="title">
                                        <h3 class="h4 fw--700">Membership Program</h3>
                                    </div>

                                    <div class="desc">
                                        <p>Become a registered member and avail the benefits.Contact us to know More.</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Info Item End -->

                            <!-- Info Item Start -->
                            <div class="info--item clearfix">
                                <div class="icon">
                                    <img src="<?=$this->config->item('front_img_path')?>how-it-works-img/icon-02.png" alt="">
                                </div>

                                <div class="info">
                                    <div class="title">
                                        <h3 class="h4 fw--700">Collaboration</h3>
                                    </div>

                                    <div class="desc">
                                        <p>We don't believe in competition. Lets collaborate and become partners for a win-win situation!Contact us today!</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Info Item End -->

                            <!-- Info Item Start -->
                            <div class="info--item clearfix">
                                <div class="icon">
                                    <img src="<?=$this->config->item('front_img_path')?>how-it-works-img/icon-03.png" alt="">
                                </div>

                                <div class="info">
                                    <div class="title">
                                        <h3 class="h4 fw--700">Franchise</h3>
                                    </div>

                                    <div class="desc">
                                        <p>If you want to start Konnect In your Country/City contact us today!</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Info Item End -->

                            <!-- Info Item Start -->
                            <div class="info--item clearfix">
                                <div class="icon">
                                    <img src="<?=$this->config->item('front_img_path')?>how-it-works-img/icon-04.png" alt="">
                                </div>

                                <div class="info">
                                    <div class="title">
                                        <h3 class="h4 fw--700">Sponsorship</h3>
                                    </div>

                                    <div class="desc">
                                        <p>Sponsor in our events/programs/social media to get visibility for your brand. Contact us today!</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Info Item End -->
                        </div>
                        <!-- Info Items End -->
                    </div>
                </div>
            </div>
        </section>
        <!-- How It Works Section End -->

        <!-- Most Popular Groups Section Start -->
        <section class="section bg-lighter pt--70 pb--70">
            <div class="container">
                <!-- Box Nav Start -->
                
                <div class="box--nav clearfix">
                    <h2 class="h2 fw--600 float--left">Upcoming Events</h2>
                    <!--
                    <ul class="nav ff--primary float--right">
                        <li class="active"><a href="#boxItemsTab01" class="btn btn-default" data-toggle="tab">Newest</a></li>
                        <li><a href="#boxItemsTab02" class="btn btn-default" data-toggle="tab">Active</a></li>
                        <li><a href="#boxItemsTab03" class="btn btn-default" data-toggle="tab">Popular</a></li>
                        <li><a href="#boxItemsTab04" class="btn btn-default" data-toggle="tab">Alphabetic</a></li>
                    </ul>-->
                </div>
                <!-- Box Nav End -->

                <!-- Tab Content Start -->
                <div class="tab-content">
                    <!-- Tab Pane Start -->
                    <div class="tab-pane fade in active" id="boxItemsTab01">
                        <!-- Box Items Start -->
                        <div class="box--items owl-carousel" data-owl-items="4" data-owl-margin="30" data-owl-autoplay="false" data-owl-responsive='{"0": {"items": "1"}, "481": {"items": "2"}, "768": {"items": "3"}, "992": {"items": "4"}}'>
                            <!-- Box Item Start -->
                            
                            <?php
                                for($i=0; $i<count($eventlist); $i++)
                                {
                            ?>
                            <div class="box--item text-center">
                                
                                <a href="<?php echo base_url().'event_detail/'.$eventlist[$i]['id'];?>" class="img" data-overlay="0.1"><img src="<?php echo !empty($eventlist[$i]['image'])? $this->config->item('event_pic_big_url').$eventlist[$i]['image']:'';?>" alt=""></a>

                                <div class="info">
                                    <div class="icon fs--18 text-lightest bg-primary">
                                        <i class="fa fa-calendar"></i>
                                    </div>

                                    <div class="title">
                                        <h2 class="h6"><a href="<?php echo base_url().'event_detail/'.$eventlist[$i]['id'];?>" class="btn-link"><?php echo !empty($eventlist[$i]['name'])?ucwords($eventlist[$i]['name']):'';?></a></h2>
                                    </div>

                                    <div class="meta">
                                        <p><i class="fa mr--8 fa-clock-o"></i>
                                        <?php echo !empty($eventlist[$i]['start_time'])?date("j F Y h:i:a", strtotime($eventlist[$i]['start_time'])):'';?>
                                        <?php echo !empty($eventlist[$i]['end_time'])? ' - '.date("j F Y h:i:a", strtotime($eventlist[$i]['end_time'])):'';?></p>
                                       
                                        <p><i class="fa mr--8 fa-user-o"></i><?php echo !empty($eventlist[$i]['username'])?ucwords($eventlist[$i]['username']):'';?></p>


                                    </div>

                                    <div class="desc text-darker">
                                        <p><?php echo !empty($eventlist[$i]['description'])?substr($eventlist[$i]['description'],0,70):'';?></p>
                                    </div>

                                    <div class="action">
                                        <a href="<?php echo base_url().'event_detail/'.$eventlist[$i]['id'];?>">Event Detail<i class="fa ml--10 fa-caret-right"></i></a>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                            <!-- Box Item End -->

                          
                        </div>
                        <!-- Box Items End -->

                        <!-- Box Controls Start -->
                        <div class="box--controls text-center">
                            <a href="#" class="btn fs--16 btn-default" data-action="prev">
                                <i class="fa fa-caret-left"></i>
                            </a>

                            <a href="<?php echo base_url('konnect-events');?>" class="btn ff--primary fw--500 btn-default">View All Events</a>

                            <a href="#" class="btn fs--16 btn-default" data-action="next">
                                <i class="fa fa-caret-right"></i>
                            </a>
                        </div>
                        <!-- Box Controls End -->
                    </div>
                    <!-- Tab Pane End -->

                   
                </div>
                <!-- Tab Content End -->
            </div>
        </section>
        <!-- Most Popular Groups Section End -->

        <!-- Members and Testimonial Section Start -->
        <section class="section pt--70 pb--20">
            <div class="container">
                <div class="row">
                    <div class="col-md-7 pb--60">
                        <!-- Section Title Start -->
                        <div class="section--title pb--20">
                            <div class="title">
                                <h2 class="h2">Konnect Team</h2>
                            </div>
                        </div>
                        <!-- Section Title End -->

                        <!-- Member Slider Start -->
                        <div class="member--slider owl-carousel" data-owl-items="4" data-owl-autoplay="false" data-bg-img="<?=$this->config->item('front_img_path')?>members-img/pattern-bg.png" data-owl-nav="true" data-owl-center="true" data-owl-responsive='{"0": {"items": "1"}, "486": {"items": "3"}, "992": {"items": "4"}}'>
                            <!-- Member Item Start -->
                            <div class="member--item online">
                                <div class="vc--parent">
                                    <div class="vc--child">
                                        <div class="img img-circle">
                                            <a href="#" class="btn-link">
                                                <img src="<?=$this->config->item('front_img_path')?>members-img/amee-shah-chapter-head-solitaire.jpg" alt="">
                                            </a>
                                        </div>

                                        <div class="name">
                                            <h3 class="h6 fs--12">
                                                <a href="#" class="btn-link">Amee Shah</a>
                                            </h3>
                                        </div>

                                        <div class="activity">
                                            <p><i class="fa mr--8 fa-clock-o"></i>Chapter Head - Solitaire</p>
                                        </div>

                                       
                                    </div>
                                </div>
                            </div>
                            <!-- Member Item End -->

                            <!-- Member Item Start -->
                            <div class="member--item">
                                <div class="vc--parent">
                                    <div class="vc--child">
                                        <div class="img img-circle">
                                            <a href="#" class="btn-link">
                                                <img src="<?=$this->config->item('front_img_path')?>members-img/chetna-dasani-chair-person-pearl.jpeg" alt="">
                                            </a>
                                        </div>

                                        <div class="name">
                                            <h3 class="h6 fs--12">
                                                <a href="#" class="btn-link">Chetna Dasani</a>
                                            </h3>
                                        </div>

                                        <div class="activity">
                                            <p><i class="fa mr--8 fa-clock-o"></i>Chair Person - Pearl</p>
                                        </div>

                                       
                                    </div>
                                </div>
                            </div>
                            <!-- Member Item End -->

                            <!-- Member Item Start -->
                            <div class="member--item online">
                                <div class="vc--parent">
                                    <div class="vc--child">
                                        <div class="img img-circle">
                                            <a href="#" class="btn-link">
                                                <img src="<?=$this->config->item('front_img_path')?>members-img/nayika-agrawal-pearl-chapter-head.jpg" alt="">
                                            </a>
                                        </div>

                                        <div class="name">
                                            <h3 class="h6 fs--12">
                                                <a href="#" class="btn-link">Nayika Agrawal</a>
                                            </h3>
                                        </div>

                                        <div class="activity">
                                            <p><i class="fa mr--8 fa-clock-o"></i>Chapter Head - Pearl</p>
                                        </div>

                                        
                                    </div>
                                </div>
                            </div>
                            <!-- Member Item End -->

                            <!-- Member Item Start -->
                            <div class="member--item online">
                                <div class="vc--parent">
                                    <div class="vc--child">
                                        <div class="img img-circle">
                                            <a href="#" class="btn-link">
                                                <img src="<?=$this->config->item('front_img_path')?>members-img/rachana-tated-chair-person-solitaire.jpg" alt="">
                                            </a>
                                        </div>

                                        <div class="name">
                                            <h3 class="h6 fs--12">
                                                <a href="#" class="btn-link">Rachana Tated</a>
                                            </h3>
                                        </div>

                                        <div class="activity">
                                            <p><i class="fa mr--8 fa-clock-o"></i>Chair Person - Solitaire</p>
                                        </div>

                                      
                                    </div>
                                </div>
                            </div>
                            <!-- Member Item End -->

                            <!-- Member Item Start -->
                            <div class="member--item">
                                <div class="vc--parent">
                                    <div class="vc--child">
                                        <div class="img img-circle">
                                            <a href="#" class="btn-link">
                                                <img src="<?=$this->config->item('front_img_path')?>members-img/radhika-jain-chapter-head-sapphire.jpeg" alt="">
                                            </a>
                                        </div>

                                        <div class="name">
                                            <h3 class="h6 fs--12">
                                                <a href="#" class="btn-link">Radhika Jain</a>
                                            </h3>
                                        </div>

                                        <div class="activity">
                                            <p><i class="fa mr--8 fa-clock-o"></i>Chapter Head - Sapphire</p>
                                        </div>

                                       
                                    </div>
                                </div>
                            </div>
                            <!-- Member Item End -->

                            <!-- Member Item Start -->
                            <div class="member--item">
                                <div class="vc--parent">
                                    <div class="vc--child">
                                        <div class="img img-circle">
                                            <a href="#" class="btn-link">
                                                <img src="<?=$this->config->item('front_img_path')?>members-img/sargam-manjawala-thakkar-chair-person-sapphire.jpg" alt="">
                                            </a>
                                        </div>

                                        <div class="name">
                                            <h3 class="h6 fs--12">
                                                <a href="#" class="btn-link">Sargam Manjawala Thakkar</a>
                                            </h3>
                                        </div>

                                        <div class="activity">
                                            <p><i class="fa mr--8 fa-clock-o"></i>Chair Person - Sapphire</p>
                                        </div>

                                       
                                    </div>
                                </div>
                            </div>
                            <!-- Member Item End -->

                        </div>
                        <!-- Member Slider End -->
                    </div>

                    <div class="col-md-5 pb--60">
                        <!-- Section Title Start -->
                        <div class="section--title pb--20">
                            <div class="title">
                                <h2 class="h2">Show Some Sweet Love</h2>
                            </div>
                        </div>
                        <!-- Section Title End -->

                        <!-- Testimonial Items Start -->
                        <div class="testimonial--items owl-carousel" data-owl-dots="true" data-owl-margin="10" data-owl-autoplay="false" data-owl-animate="fadeOut">
                            <!-- Testimonial Item Start -->

                            <?php
                                for($i=0; $i<count($testimonials); $i++)
                                {
                            ?>
                            <div class="testimonial--item clearfix">
                                <div class="img mr--20 float--left">
                                    <img src="<?php echo !empty($testimonials[$i]['image'])? $this->config->item('testimonial_pic_thumb_url').$testimonials[$i]['image']:'';?>" width="200" height="200" alt="">
                                </div>

                                <div class="info">
                                    <blockquote class="fs--12">
                                        <?php echo !empty($testimonials[$i]['description'])?substr($testimonials[$i]['description'],0,300):'';?>
                                    </blockquote>

                                    <div class="name">
                                        <h3 class="h6 fs--12">
                                            <a href="<?php echo base_url('testimonials');?>"><?php echo !empty($testimonials[$i]['author'])?$testimonials[$i]['author']:'';?></a></h3>
                                    </div>

                                    
                                </div>
                            </div>

                            <?php } ?>
                            <!-- Testimonial Item End -->

                            
                        </div>
                        <!-- Testimonial Items End -->
                    </div>
                </div>
            </div>
        </section>
        <!-- Members and Testimonial Section End -->

        <!-- Why Choose Us Section Start -->
        <section class="section bg-lighter pt--80 pb--20">
            <div class="container">
                <div class="row row--md-vc">
                    <div class="col-md-6 pb--50">
                        <!-- Text Block Start -->
                        <div class="text--block pb--10">
                            <div class="title">
                                <h2 class="h2 fw--600">Why Choose Us?</h2>
                            </div>

                            <div class="content fs--14">
                                <p>We help you to manage risks and build confidence in your business and stretagy. We provide the continual support while simultaneously providing industry leading customer satisfaction.</p>
                            </div>
                        </div>
                        <!-- Text Block End -->

                        <div class="row AdjustRow">
                            <div class="col-xs-6 col-xxs-12 pb--10">
                                <!-- Feature Block Start -->
                                <div class="feature--block mb--6 clearfix">
                                    <div class="icon fs--18 text-primary mr--20 float--left">
                                        <i class="fa fa-comments-o"></i>
                                    </div>

                                    <div class="info ov--h">
                                        <div class="title">
                                            <h2 class="h6 fw--700">Excellent opporunity to start Joint Ventures and Collaborate</h2>
                                        </div>

                                        <div class="desc mt--8">
                                            <p>Get Business Referrals for your business.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- Feature Block End -->
                            </div>
                            
                            <div class="col-xs-6 col-xxs-12 pb--10">
                                <!-- Feature Block Start -->
                                <div class="feature--block mb--6 clearfix">
                                    <div class="icon fs--18 text-primary mr--20 float--left">
                                        <i class="fa fa-wrench"></i>
                                    </div>

                                    <div class="info ov--h">
                                        <div class="title">
                                            <h2 class="h6 fw--700">Be a Part of a Pan India Network</h2>
                                        </div>

                                        <div class="desc mt--8">
                                            <p>Increase your Visibility.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- Feature Block End -->
                            </div>
                            
                            <div class="col-xs-6 col-xxs-12 pb--10">
                                <!-- Feature Block Start -->
                                <div class="feature--block mb--6 clearfix">
                                    <div class="icon fs--18 text-primary mr--20 float--left">
                                        <i class="fa fa-group"></i>
                                    </div>

                                    <div class="info ov--h">
                                        <div class="title">
                                            <h2 class="h6 fw--700">Discover Amazing People</h2>
                                        </div>

                                        <div class="desc mt--8">
                                            <p>Improved Public Speaking Confidence.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- Feature Block End -->
                            </div>

                            <div class="col-xs-6 col-xxs-12 pb--10">
                                <!-- Feature Block Start -->
                                <div class="feature--block mb--6 clearfix">
                                    <div class="icon fs--18 text-primary mr--20 float--left">
                                        <i class="fa fa-clock-o"></i>
                                    </div>

                                    <div class="info ov--h">
                                        <div class="title">
                                            <h2 class="h6 fw--700">Time to Fly With Us</h2>
                                        </div>

                                        <div class="desc mt--8">
                                            <p>Participation In Exhibitions and Other Networking Opportunities.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- Feature Block End -->
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 pb--60">
                        <!-- Video Popup Start -->
                        <div class="video--popup style--1" data-overlay="0.3">
                            
                            <img src="<?=$this->config->item('front_img_path')?>why-choose-us-img/home-video.jpg" alt="">

                            <a href="https://www.youtube.com/watch?v=O2vvw-NY5T8" class="btn-link" data-trigger="video_popup">
                                <span><i class="fa fa-play"></i></span>
                            </a>

                           <!-- <a href="#" class="btn-link" data-trigger="video_popup">
                                <span><i class="fa fa-play"></i></span>
                            </a> -->
                        </div>
                        <!-- Video Popup End -->
                    </div>
                </div>
            </div>
        </section>
        <!-- Why Choose Us Section End -->

        <!-- FAQ and Download Section Start -->
        <section class="section pt--70 pb--20">
            <div class="container">
                <div class="row">
                    <div class="col-md-5 pb--60">
                        <!-- FAQ Items Start -->
                        <div class="faq--items" id="faqItems" data-scroll-reveal="group">
                            <div class="title pb--20">
                                <h2 class="h2 fw--600">Frequently Asked Question</h2>
                            </div>

                            <!-- FAQ Item Start -->
                            <div class="faq--item style--1 panel">
                                <div class="title">
                                    <h3 class="h6 fw--700 text-darker">
                                        <a href="#faqItem01" data-parent="#faqItems" data-toggle="collapse" class="collapsed">
                                            <span>Why should I join Konnect?</span>
                                        </a>
                                    </h3>
                                </div>

                                <div id="faqItem01" class="content collapse">
                                    <div class="content--inner">
                                        <p>A: Our goal is to help you grow your business. Konnect is a business-building system where members meet each month in chapters and interforums that help members <br/>
                                            
                                        a) generate qualified client referrals; b) promote on-going professional development; and c) foster lifelong relationships.</p>
                                    </div>
                                </div>
                            </div>
                            <!-- FAQ Item End -->

                            <!-- FAQ Item Start -->
                            <div class="faq--item style--1 panel">
                                <div class="title">
                                    <h3 class="h6 fw--700 text-darker">
                                        <a href="#faqItem02" data-parent="#faqItems" data-toggle="collapse" class="collapsed">
                                            <span>What business benefit the most from networking?</span>
                                        </a>
                                    </h3>
                                </div>

                                <div id="faqItem02" class="content collapse">
                                    <div class="content--inner">
                                        <p>It is not the business, it is the individual. The business can be anything. If you're focused and you have a dream and you're willing to make a sacrifice, you are the person we want in the group.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <!-- FAQ Item End -->

                            <!-- FAQ Item Start
                            <div class="faq--item style--1 panel">
                                <div class="title">
                                    <h3 class="h6 fw--700 text-darker">
                                        <a href="#faqItem03" data-parent="#faqItems" data-toggle="collapse" class="collapsed">
                                            <span>How can I renew my plan?</span>
                                        </a>
                                    </h3>
                                </div>

                                <div id="faqItem03" class="content collapse">
                                    <div class="content--inner">
                                        <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words even slightly believable.</p>
                                    </div>
                                </div>
                            </div>-->
                            <!-- FAQ Item End -->
                        </div>
                        <!-- FAQ Items End -->
                    </div>

                    <div class="col-md-7 pb--60">
                        <!-- Download Block Start -->
                        <div class="download--block" data-scroll-reveal="group">
                            <div class="img">
                                <img src="<?=$this->config->item('front_img_path')?>download-img/mobile.png" alt="">
                            </div>

                            <div class="info">
                                <div class="title">
                                    <h2 class="h2 fw--600">Download Application &amp; Get More Features</h2>
                                </div>

                                <div class="content fs--12">
                                      <p>STAY TUNED !! We are launching our mobile apps soon.</p>
                                </div>

                                <div class="action text-uppercase">
                                    <a href="https://play.google.com/store/apps/details?id=com.konnect.kwe&hl=en_IN" class="btn btn-sm btn-google" target="_blank"><i class="fa mr--8 fa-play"></i>Android Download</a>
                                    <a href="https://apps.apple.com/us/app/id1522135728" class="btn btn-sm btn-apple" target="_blank"><i class="fa mr--8 fa-apple"></i>iOS Download</a>
                                </div>
                            </div>
                        </div>
                        <!-- Download Block End -->
                    </div>
                </div>
            </div>
        </section>
        <!-- FAQ and Download Section End -->
