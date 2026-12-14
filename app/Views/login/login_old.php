<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">

        <!-- Title -->
        <title><?php echo $this->config->item('project_name') . ' Admin Login' ?></title>

        <!-- Favicon Icon -->
        <link rel="shortcut icon" href="<?php echo base_url(); ?>images/favicon.ico" type="image/x-icon">
        <link rel="icon" href="<?php echo base_url(); ?>images/favicon.ico" type="image/x-icon">
        <link rel="icon" href="<?php echo base_url(); ?>images/favicon.ico" type="image/icon">

        <!-- google font -->
        <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600,700,900" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Raleway:300,400,600,700,900" rel="stylesheet">

        <!--JS -->
        <script type="text/javascript" src="<?= $this->config->item('js_path') ?>jquery-3.2.1.min.js"></script>
        <script type="text/javascript" src="<?= $this->config->item('js_path') ?>bootstrap.min.js"></script>
        <script type="text/javascript" src="<?= $this->config->item('js_path') ?>jquery.validate.min.js"></script>

        <!--CSS -->
        <link rel="stylesheet" href="<?= $this->config->item('css_path') ?>bootstrap.min.css" type="text/css">
        <link rel="stylesheet" href="<?= $this->config->item('css_path') ?>font-awesome.min.css" type="text/css">
        <link rel="stylesheet" href="<?= $this->config->item('css_path') ?>dist.css" type="text/css">
        <link rel="stylesheet" href="<?= $this->config->item('css_path') ?>responsive.css" type="text/css">

    </head>
    <body>

        <div class="wrapper">
            <div id="front-login">
                <div class="container full-height">
                    <div class="front-login">
                        <div class="login-content">
                            <div class="fix-width">
                                <div class="login-logo">
                                    <a href="<?php echo $this->config->item('admin_base_url'); ?>" class="site-logo">
                                        <img alt="Sequin Closet Admin" class="logo-default" src="<?= !empty($this->config->item('site_logo')) && file_exists($this->config->item('image_site_logo') . $this->config->item('site_logo')) ? $this->config->item('image_site_logo_url') . $this->config->item('site_logo') : $this->config->item('base_url') . 'images/renesys.svg' ?>" >
                                    </a>
                                </div>
                                <div class="col-md-12">
                                    <div id="div_msg">
                                        <?php
                                        if (null !== ($this->session->flashdata('response')) && false !== $this->session->flashdata('response')) {
                                            $flash = $this->session->flashdata('response');
                                            if ($flash['status'] === 'failed') {
                                                ?>
                                                <div class="alert alert-danger">
                                                    <a href="javascript:void(0)" class="close close-message" aria-label="close" title="Close">&times;</a>
                                                    <?php echo $flash['message']; ?>
                                                </div>
                                            <?php } else { ?>
                                                <div class="alert alert-success">
                                                    <a href="javascript:void(0)" class="close close-message" aria-label="close" title="Close">&times;</a>
                                                    <?php echo $flash['message']; ?>
                                                </div>
                                                <?php
                                            }
                                            $this->session->unset_userdata('response');
                                        }
                                        ?>
                                    </div>
                                </div>

                                <div class="login-form" id="login_page">

                                    <div class="login-title">Login</div>
                                    <form class="form parsley-form" name="registration" id="login-form" method="post" action="" novalidate>
                                        <div class="login-form-row">
                                            <label>Email</label>
                                            <input id="email" value="<?= (!empty($username) ? $username : '') ?>"  placeholder="Enter your email" autofocus type="email" name="email" class="form-control" required>
                                            <div class="login-icon"><img src="images/login-user-icon.png" alt=""></div>
                                        </div>

                                        <div class="login-form-row">
                                            <label>Password</label>
                                            <input id="password" placeholder="Enter your password" type="password" name="password" class="form-control" required>
                                            <div class="login-icon"><img src="images/login-password-icon.png" alt=""></div>
                                        </div>

                                        <div class="login-form-row submit-row">

                                            <button class="l-r-submit-btn" id="login-btn" type="submit"> Login </button>
                                        </div>
                                    </form>
                                    <div class="login-forgot-link">Forgot Password? <a href="javascript:;" onClick="hide_show();">Click Here</a>
                                    </div>
                                </div>

                                <div class="login-form" id="forgot_page" style="display:none;">

                                    <div class="login-title">Forgot Password</div>
                                    <form class="form parsley-form" id="forgot_form" method="post" action="" novalidate>
                                        <div class="login-form-row">
                                            <label>Email</label>
                                            <input id="forgot_email" value="<?= (!empty($email) ? $email : '') ?>"  placeholder="Enter your email" autofocus type="email" name="forgot_email" class="form-control" required>

                                            <div class="login-icon"><img src="images/login-user-icon.png" alt=""></div>
                                        </div>


                                        <div class="login-form-row submit-row">
                                            <!--                                        <div class="rememberme">
                                                                                        <input type="checkbox" id="rememberme">
                                                                                        <label for="rememberme">Remember Me</label>
                                                                                    </div>-->
                                            <button class="l-r-submit-btn" id="login-btn" type="submit"> Submit </button>
                                        </div>
                                    </form>
                                    <div class="login-forgot-link">Back To Login     <a href="javascript:;" onClick="show();">Click Here</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script type="text/javascript" src="<?= $this->config->item('js_path') ?>/custom.js"></script>
    </body>
</html>
<script>

                                        var page_type = '<?= (!empty($page) ? $page : '') ?>';

                                        // Wait for the DOM to be ready
                                        $(function () {

                                            $("form[name='registration']").validate({

                                                rules: {

                                                    email: {
                                                        required: true,
                                                        email: true
                                                    },
                                                    password: {
                                                        required: true,
                                                    }
                                                },
                                                messages: {
                                                    password: {
                                                        required: "Please enter password.",
                                                        minlength: "Your password must be at least 5 characters long"
                                                    },
                                                    email: {
                                                        required: "Please enter email.",
                                                        email: "Please enter a valid email"
                                                    },
                                                },

                                                submitHandler: function (form) {
                                                    form.submit();
                                                }
                                            });

                                            $("#forgot_form").validate({

                                                rules: {
                                                    forgot_email: {
                                                        required: true,
                                                        email: true
                                                    },
                                                },
                                                messages: {
                                                    forgot_email: "Please enter a valid email"
                                                },
                                                submitHandler: function (form) {
                                                    form.submit();
                                                }
                                            });
                                        });

                                        if (page_type == 'forgot')
                                        {
                                            hide_show();
                                        }


                                        function hide_show()
                                        {
                                            $('#login_page').hide();
                                            $('#forgot_page').show();
                                        }
                                        function show()
                                        {
                                            $('#login_page').show();
                                            $('#forgot_page').hide();
                                        }

                                        $(document).ready(function () {
                                            setTimeout(function () {
                                                $('#div_msg').hide('slow');
                                            }, 5000);
                                        });

                                        $(document).on('click', '.close-message', function () {
                                            $('#div_msg').hide('slow');
                                        });
</script>

<script>
    $(window).on('scroll', function () {
        var $navbar = $('.navbar-sticky');
        if ($(window).scrollTop() > 80) {
            $navbar.addClass('stuck');
        } else {
            $navbar.removeClass('stuck');
        }
    });
</script>
