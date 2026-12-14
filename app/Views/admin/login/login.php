<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="A fully featured admin theme which can be used to build CRM, CMS, etc.">
        <meta name="author" content="Coderthemes">

        <!-- App favicon -->
        <link rel="icon" type="image/png" href="<?php echo base_url('assets/images/favicon-business.png'); ?>?v=3">
        <!-- App title -->
        <title>Konnect</title>
        <!-- App css -->
        <link rel="stylesheet" type="text/css" href="<?php echo $this->config->item('asset_css'); ?>bootstrap.min.css" />
        <link rel="stylesheet" type="text/css" href="<?php echo $this->config->item('asset_css'); ?>icons.css" />
        <link rel="stylesheet" type="text/css" href="<?php echo $this->config->item('asset_css'); ?>style.css" />


        <script src="<?php echo $this->config->item('asset_js'); ?>modernizr.min.js"></script>
        <style>
          .error{
          	color:#d01313;
          }
        </style>
    </head>


    <body class="bg-transparent">

        <!-- HOME -->
        <section>
            <div class="container-alt">
                <div class="row">
                    <div class="col-sm-12">

                        <div class="wrapper-page">

                            <div class="m-t-40 account-pages">
                                <div class="text-center account-logo-box">
                                    <div class="m-t-10 m-b-10">
                                        <a href="#" class="text-success">
                                            <span style="font-size: 35px;color: white;">Konnect</span>
                                        </a>
                                        <br/>
                                        <a href="#" class="text-success">
                                            <span style="font-size: 17px;color: #0ede0e;">By the women for the women</span>
                                        </a>
                                    </div>
                                    <!--<h4 class="text-uppercase font-bold m-b-0" style="color: white;">Konnect</h4>-->
                                </div>
                                <div class="account-content">
                                    <form class="form parsley-form" name="registration" id="login-form" method="post" action="" novalidate>
                                      <?php
                                      $res = $this->session->flashdata('response');
                                      $success = $this->input->get("success");
                                      $error_msg = '';
                                      if (!empty($res) && is_array($res) && isset($res["status"]) && $res["status"] == "failed") {
                                        $error_msg = "Invalid email address or password.";
                                      }
                                      else if(!empty($success)){
                                        $error_msg = "EMail sent successfully.";
                                      }
                                      ?>
                                      <div class="error"><?php echo $error_msg; ?></div>
                                        <div class="form-group row">
                                            <div class="col-12">
                                                <input class="form-control" name="email" type="email" required="" placeholder="Username">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-12">
                                                <input class="form-control" type="password" name="password" required="" placeholder="Password">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-12">
                                                <div class="checkbox checkbox-success pl-1">
                                                    <input id="checkbox-signup" type="checkbox" checked>
                                                    <label for="checkbox-signup">
                                                        Remember me
                                                    </label>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="form-group text-center m-t-30">
                                            <div class="col-sm-12">
                                                <a href="<?php echo $this->config->item("admin_base_url")."forgot_password" ?>" class="text-muted"><i class="fa fa-lock m-r-5"></i> Forgot your password?</a>
                                            </div>
                                        </div>

                                        <div class="form-group text-center m-t-10">
                                            <div class="col-12">
                                                <button class="btn w-md btn-bordered btn-danger waves-effect waves-light" type="submit">Log In</button>
                                            </div>
                                        </div>

                                    </form>

                                    <div class="clearfix"></div>

                                </div>
                            </div>
                            <!-- end card-box-->


                            <!-- <div class="row m-t-50">
                                <div class="col-sm-12 text-center">
                                    <p class="text-muted">Don't have an account? <a href="page-register.html" class="text-primary m-l-5"><b>Sign Up</b></a></p>
                                </div>
                            </div> -->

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
        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/bootstrap.bundle.min.js"></script>
        <script src="assets/js/detect.js"></script>
        <script src="assets/js/fastclick.js"></script>
        <script src="assets/js/jquery.blockUI.js"></script>
        <script src="assets/js/waves.js"></script>
        <script src="assets/js/jquery.slimscroll.js"></script>
        <script src="assets/js/jquery.scrollTo.min.js"></script>

        <!-- App js -->
        <script src="assets/js/jquery.core.js"></script>
        <script src="assets/js/jquery.app.js"></script>

    </body>
</html>
