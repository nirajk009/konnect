<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="A fully featured admin theme which can be used to build CRM, CMS, etc.">
        <meta name="author" content="Coderthemes">

        <!-- App favicon -->
        <link rel="shortcut icon" href="assets/images/favicon.ico">
        <!-- App title -->
        <title>Forgot Password - Konnect</title>

        <!-- App css -->
        <link rel="stylesheet" type="text/css" href="<?php echo $this->config->item('asset_css'); ?>bootstrap.min.css" />
        <link rel="stylesheet" type="text/css" href="<?php echo $this->config->item('asset_css'); ?>icons.css" />
        <link rel="stylesheet" type="text/css" href="<?php echo $this->config->item('asset_css'); ?>style.css" />

        <script src="<?php echo $this->config->item('asset_js'); ?>modernizr.min.js"></script>

    </head>


    <body class="bg-transparent">

        <!-- HOME -->
        <section>
            <div class="container-alt">
                <div class="row">
                    <div class="col-sm-12">

                        <div class="wrapper-page">
                          <form name="reset_password" action="<?php echo $this->config->item('admin_base_url').'forgot_password/update_password'; ?>" method="post">
                            <div class="m-t-40 account-pages">
                                <div class="text-center account-logo-box">
                                    <div class="m-t-10 m-b-10">
                                        <a href="<?php echo $this->config->item('admin_base_url').'login'; ?>" class="text-success">
                                            <span style="font-size: 35px;color: white;">Konnect</span>
                                        </a>
                                        <br/>
                                        <a href="#" class="text-success">
                                            <span style="font-size: 17px;color: #0ede0e;">By the women for the women</span>
                                        </a>
                                    </div>
                                    <!--<h4 class="text-uppercase font-bold m-b-0">Sign In</h4>-->
                                </div>
                                <div class="account-content">
                                    <div class="text-center m-b-20">
                                        <p class="text-muted m-b-0 font-13">Enter your email address and we'll send you an email with instructions to reset your password.  </p>
                                    </div>
                                      <input  type="hidden" name="user_id" value="<?php if(!empty($user_id)) echo $user_id; ?>">
                                        <div class="form-group row">
                                            <div class="col-12">
                                                <input class="form-control" type="password" name="password" required="" placeholder="New Password">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-12">
                                                <input class="form-control" type="password" name="confirm_password" required="" placeholder="Confirm Password">
                                            </div>
                                        </div>

                                        <div class="form-group account-btn text-center m-t-10 row">
                                            <div class="col-12">
                                                <button class="btn w-md btn-bordered btn-danger waves-effect waves-light"
                                                        type="submit">Submit
                                                </button>
                                            </div>
                                        </div>

                                    <div class="clearfix"></div>

                                </div>
                            </div>
                            <!-- end card-box-->


                            <div class="row m-t-50 hidden">
                                <div class="col-sm-12 text-center">
                                    <p class="text-muted">Back to <a href="<?php echo $this->config->item('admin_base_url').'login'; ?>" class="text-primary m-l-5"><b>Login In ?</b></a></p>
                                </div>
                            </div>
                        </div>
                        <!-- end wrapper -->
                    </div>
                </div>
            </div>
          </section>
          <!-- END HOME -->

        <script>
            var resizefunc = [];
        </script>

        <!-- jQuery  -->
        <script src="<?php echo $this->config->item('asset_js'); ?>jquery.min.js"></script>
        <script src="<?php echo $this->config->item('asset_js'); ?>bootstrap.bundle.min.js"></script>
        <script src="<?php echo $this->config->item('asset_js'); ?>detect.js"></script>
        <script src="<?php echo $this->config->item('asset_js'); ?>fastclick.js"></script>
        <script src="<?php echo $this->config->item('asset_js'); ?>jquery.blockUI.js"></script>
        <script src="<?php echo $this->config->item('asset_js'); ?>waves.js"></script>
        <script src="<?php echo $this->config->item('asset_js'); ?>jquery.slimscroll.js"></script>
        <script src="<?php echo $this->config->item('asset_js'); ?>jquery.scrollTo.min.js"></script>

        <!-- App js -->
        <script src="<?php echo $this->config->item('asset_js'); ?>jquery.core.js"></script>
        <script src="<?php echo $this->config->item('asset_js'); ?>jquery.app.js"></script>

    </body>
</html>
