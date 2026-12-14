<script src='https://www.google.com/recaptcha/api.js'></script>


<!-- Page Header Start -->
        <div class="page--header pt--60 pb--60 text-center" data-bg-img="<?=$this->config->item('front_img_path')?>page-header-img/2.png" data-overlay="0.85">
            <div class="container">
                <div class="title">
                    <h2 class="h1 text-white">Contact us</h2>
                </div>

                <ul class="breadcrumb text-gray ff--primary">
                    <li><a href="<?php echo base_url();?>" class="btn-link">Home</a></li>
                    <li class="active"><span class="text-primary">Contact</span></li>
                </ul>
            </div>
        </div>
        <!-- Page Header End -->
       

        <!-- Contact Section Start -->
        <div class="contact--section pt--80 pb--20">
            
            <div class="container">
            
            <div class="text-danger h6 fw--400 text-darkest text-center"><strong><?=$this->session->flashdata('flashError')?></strong></div>

            <!-- Success Message End -->
                <!-- Map Start -->
                <div class="map mb--80" data-trigger="map" data-map-options='{"latitude": "23.054180", "longitude": "72.509910", "zoom": "16", "api_key": "<?= esc(env('GOOGLE_MAPS_API_KEY', ''), 'attr') ?>"}'></div>
                <!-- Map End -->

                <div class="row">
                    <div class="col-md-3 pb--60">
                        <!-- Contact Info Items Start -->
                       

					  <?php echo $cms_content['description'];?>
                        <!-- Contact Info Items End -->
                    </div>

                    <div class="col-md-9 pb--60">
                        <!-- Contact Form Start -->
                        <div class="contact--form" data-form="ajax">
                            <div class="contact--title">
                                <h3 class="h4">Drop Us A Line</h3>
                            </div>

                            <div class="contact--subtitle pt--15">
                                <h4 class="h6 fw--400 text-darkest">Don’t worry ! your e-mail address will not published.</h4>
                            </div>

                            <div class="contact--notes ff--primary mt--2">
                                <p>(Required field are marked *)</p>
                            </div>
                            

                            <form action="<?php echo base_url().'send_inquiry';?>" method="post">
                                <div class="row gutter--20">
                                    <div class="col-xs-6 col-xxs-12">
                                        <div class="form-group">
                                            <input type="text" name="name" placeholder="Name *" class="form-control" required>
                                        </div>
                                    </div>

                                    <div class="col-xs-6 col-xxs-12">
                                        <div class="form-group">
                                            <input type="email" name="email" placeholder="E-mail *" class="form-control" required>
                                        </div>
                                    </div>

                                    <div class="col-xs-12">
                                        <div class="form-group">
                                            <input type="text" name="phone" placeholder="Phone *" class="form-control" required>
                                        </div>
                                    </div>

                                    <div class="col-xs-12">
                                        <div class="form-group">
                                            <input type="text" name="subject" placeholder="Subject *" class="form-control" required>
                                        </div>
                                    </div>

                                    <div class="col-xs-12">
                                        <div class="form-group">
                                            <textarea name="message" placeholder="Message *" class="form-control" required></textarea>
                                        </div>
                                    </div>

                                    <div class="col-xs-12">
                                        <div class="form-group">
                                        <div class="g-recaptcha" data-sitekey="<?php echo $this->config->item('google_key') ?>"></div> 

                                        </div>
                                    </div>

                                    <div class="col-xs-12">
                                        <button type="submit" name="submit" id="submit" value="Submit" class="btn btn-primary mt--10">Send Message</button>
                                       <!-- <input type="submit" name="submit" id="submit" value="Submit" class="btn btn-primary mt--10" /> -->
                                    </div>
                                </div>

                                <div class="status"></div>
                            </form>
                        </div>
                        <!-- Contact Form End -->
                    </div>
                </div>
            </div>
        </div>
        <!-- Contact Section End -->
       