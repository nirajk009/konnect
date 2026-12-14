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

        <script src="assets/js/modernizr.min.js"></script>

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
                                    <!--<h4 class="text-uppercase font-bold m-b-0">Sign In</h4>-->
                                </div>
                                <div class="account-content">
                                    <div class="text-center m-b-20">
                                        <p class="text-muted m-b-0 font-13">Enter your email address and we'll send you an email with instructions to reset your password.  </p>
                                    </div>
                                    <form class="form-horizontal" method="post" action="<?php echo $this->config->item("admin_base_url")."forgot_password/admin_change_password"; ?>">

                                        <div class="form-group row">
                                            <div class="col-12">
                                                <input class="form-control" type="email" name="email" required=""
                                                       placeholder="Enter email">
                                            </div>
                                        </div>

                                        <div class="form-group account-btn text-center m-t-10 row">
                                            <div class="col-12">
                                                <button class="btn w-md btn-bordered btn-danger waves-effect waves-light"
                                                        type="submit">Send Email
                                                </button>
                                            </div>
                                        </div>

                                    </form>

                                    <div class="clearfix"></div>

                                </div>
                            </div>
                            <!-- end card-box-->


                            <div class="row m-t-50">
                                <div class="col-sm-12 text-center">
                                    <p class="text-muted">Already have account?<a href="<?php echo $this->config->item('admin_base_url').'login'; ?>" class="text-primary m-l-5"><b>Sign In</b></a></p>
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
