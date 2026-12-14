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
        <title>Password Changed</title>

        <!-- App css -->
        <link rel="stylesheet" type="text/css" href="<?php echo $this->config->item("asset_css"); ?>bootstrap.min.css" />
        <link rel="stylesheet" type="text/css" href="<?php echo $this->config->item("asset_css"); ?>icons.css" />
        <link rel="stylesheet" type="text/css" href="<?php echo $this->config->item("asset_css"); ?>style.css" />

        <script src="<?php echo $this->config->item("asset_js"); ?>modernizr.min.js"></script>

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
                                        <a href="index.html" class="text-success">
                                            <span><span style="font-size: 35px;color: white;">Konnect</span></span>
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
                                        <div class="m-b-20">
                                            <div class="checkmark">
                                                <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                                         viewBox="0 0 161.2 161.2" enable-background="new 0 0 161.2 161.2" xml:space="preserve">
                                                    <path class="path" fill="none" stroke="#4bd396" stroke-miterlimit="10" d="M425.9,52.1L425.9,52.1c-2.2-2.6-6-2.6-8.3-0.1l-42.7,46.2l-14.3-16.4
                                                        c-2.3-2.7-6.2-2.7-8.6-0.1c-1.9,2.1-2,5.6-0.1,7.7l17.6,20.3c0.2,0.3,0.4,0.6,0.6,0.9c1.8,2,4.4,2.5,6.6,1.4c0.7-0.3,1.4-0.8,2-1.5
                                                        c0.3-0.3,0.5-0.6,0.7-0.9l46.3-50.1C427.7,57.5,427.7,54.2,425.9,52.1z"/>
                                                    <circle class="path" fill="none" stroke="#4bd396" stroke-width="4" stroke-miterlimit="10" cx="80.6" cy="80.6" r="62.1"/>
                                                    <polyline class="path" fill="none" stroke="#4bd396" stroke-width="6" stroke-linecap="round" stroke-miterlimit="10" points="113,52.8
                                                        74.1,108.4 48.2,86.4 "/>

                                                    <circle class="spin" fill="none" stroke="#4bd396" stroke-width="4" stroke-miterlimit="10" stroke-dasharray="12.2175,12.2175" cx="80.6" cy="80.6" r="73.9"/>

                                                </svg>
                                            </div>
                                        </div>

                                        <p class="text-muted font-13 m-t-10"> Your Password is changed successfully. You will be redirected to login screen in few second. If you do not redirect then click on this <a href='<?php echo $this->config->item("admin_base_url").'login'; ?>'>link</a></p>
                                    </div>

                                </div>
                            </div>
                            <!-- end card-box-->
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
        <script src="<?php echo $this->config->item("asset_js"); ?>jquery.min.js"></script>
        <script src="<?php echo $this->config->item("asset_js"); ?>bootstrap.bundle.min.js"></script>
        <script src="<?php echo $this->config->item("asset_js"); ?>detect.js"></script>
        <script src="<?php echo $this->config->item("asset_js"); ?>fastclick.js"></script>
        <script src="<?php echo $this->config->item("asset_js"); ?>jquery.blockUI.js"></script>
        <script src="<?php echo $this->config->item("asset_js"); ?>waves.js"></script>
        <script src="<?php echo $this->config->item("asset_js"); ?>jquery.slimscroll.js"></script>
        <script src="<?php echo $this->config->item("asset_js"); ?>jquery.scrollTo.min.js"></script>

        <!-- App js -->
        <script src="<?php echo $this->config->item("asset_js"); ?>jquery.core.js"></script>
        <script src="<?php echo $this->config->item("asset_js"); ?>jquery.app.js"></script>

        <script>

          $(document).ready(function(){
            var url = "<?php echo $this->config->item('admin_base_url').'login'; ?>";
            setTimeout(function(){
              window.location.replace(url);
            }, 5000);

          })
        </script>

    </body>
</html>
