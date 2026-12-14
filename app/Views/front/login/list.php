<!-- Page Header Start -->
        <div class="page--header pt--60 pb--60 text-center" data-bg-img="<?=$this->config->item('front_img_path')?>page-header-img/2.png" data-overlay="0.85">
            <div class="container">
                <div class="title">
                    <h2 class="h1 text-white">Login</h2>
                </div>

                <ul class="breadcrumb text-gray ff--primary">
                    <li><a href="<?php echo base_url();?>" class="btn-link">Home</a></li>
                    <li class="active"><span class="text-primary">Login</span></li>
                </ul>
            </div>
        </div>
        <!-- Page Header End -->
       

        <!-- Contact Section Start -->
        <div class="contact--section pt--80 pb--20">
            
            <div class="container">
            

            <!-- Success Message End -->
             

                <div class="row">

                <div class="main--content col-md-12 pb--30 float--right float--md-none" data-trigger="stickyScroll">
                        <div class="main--content-inner">

                <div class="col-md-6 pb--60">
                    <!-- Login form Start -->
                    <div class="cart--coupon login-border" style="float: left;" data-form="validate">
                        <div class="cart--title bg-lighter login-bg">
                            <h3 class="h4 login-title">Login</h3>
                        </div>

                        <form action="<?php echo base_url('do_login');?>" method="POST">
                            <p class="fs--14 text-darkest pb--15">Please do login with your registered credentials.</p>
                            <?php
                                      $res = $this->session->flashdata('response');
                                      $success = $this->input->get("success");
                                      $error_msg = '';
                                      if (!empty($res) && is_array($res) && isset($res["status"]) && $res["status"] == "failed") {
                                        $error_msg = !empty($res["message"]) ? $res["message"] : "Invalid login details.";
                                      }
                                      else if(!empty($success)){
                                        $error_msg = "EMail sent successfully.";
                                      }

                                      if(!empty($error_msg))
                                      {
                                      ?>
                                         <div class="error" style="margin-left: 15px;"><?php echo $error_msg; ?></div>
                                <?php } ?>
                            <div class="col-xs-12 col-xxs-12">
                                <div class="form-group">
                                    <input type="text" name="email" placeholder="Email Address *" class="form-control" required>
                                </div>
                            </div>

                            <div class="col-xs-12 col-xxs-12">
                                <div class="form-group">
                                    <input type="password" name="password" placeholder="Password *" class="form-control" required>
                                </div>
                            </div>

                            <div class="col-xs-12 col-xxs-12">
                                    <button type="submit" name="submit" id="submit" value="Submit" class="btn btn-primary mt--10 login-button">Login</button>
                            </div>
                            
                        </form>
                    </div>
                    <!-- Login form End -->
                </div>

                <div class="col-md-6 pb--60">
                    <!-- Login form Start -->
                    <div class="post--img cart--coupon login_height login-border">
                         <a href="#"><img height="500" src="<?=$this->config->item('front_img_path')?>login.png" alt=""></a>
                         <h3 class="text-center login-color">Do login to get amazing features !</h3>
                    </div>
                    <!-- Login form End -->
                </div>

            </div>
        </div>
</div>
</div>
</div>
<!-- Contact Section End -->
       