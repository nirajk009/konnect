<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- ==== Document Title ==== -->
	
    <title><?php echo !empty($cms_content['meta_title'])?$cms_content['meta_title']:'Konnect Women';?></title>
    
    <!-- ==== Document Meta ==== -->
    <meta name="author" content="">
    <meta name="description" content="<?php echo !empty($cms_content['meta_description'])?$cms_content['meta_description']:'Konnect Women';?>">
    <meta name="keywords" content="<?php echo !empty($cms_content['meta_keywords'])?$cms_content['meta_keywords']:'Konnect Women';?>">

    <!-- ==== Favicon ==== -->
    <link rel="icon" href="<?=$this->config->item('front_img_path')?>logo-black.png" type="image/png">

    <!-- ==== Google Font ==== -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway:400,500,600,700%7CRoboto:300,400,400i,500,700">

    <!-- ==== Plugins Bundle ==== -->
    <link rel="stylesheet" href="<?=$this->config->item('front_css_path')?>plugins.min.css">
    
    <!-- ==== Main Stylesheet ==== -->
    <link rel="stylesheet" href="<?=$this->config->item('front_css_path')?>style.css">
    
    <!-- ==== Responsive Stylesheet ==== -->
    <link rel="stylesheet" href="<?=$this->config->item('front_css_path')?>responsive-style.css">
    
    <!-- ==== Color Scheme Stylesheet ==== -->
    <link rel="stylesheet" href="<?=$this->config->item('front_css_path')?>colors/color-1.css" id="changeColorScheme">
    
    <!-- ==== Custom Stylesheet ==== -->
    <link rel="stylesheet" href="<?=$this->config->item('front_css_path')?>custom.css">

    <link rel="stylesheet" href="<?=$this->config->item('front_css_path')?>runtime.css">
    <link rel="stylesheet" href="<?=$this->config->item('asset_css')?>datepicker.css">
    <!-- ==== HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries ==== -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <!-- Global site tag (gtag.js) - Google Analytics START-->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-46T3DPNYVP"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-46T3DPNYVP');
    </script>
    <!-- Global site tag (gtag.js) - Google Analytics END-->

</head>
<body>

    <!-- Preloader Start -->
    <div id="preloader">
        <div class="preloader--inner"></div>
    </div>
    <!-- Preloader End -->

    <!-- Wrapper Start -->
    <div class="wrapper">
        <!-- Header Section Start -->
        <header class="header--section style--1">
            <!-- Header Topbar Start -->
            <div class="header--topbar bg-black">
                <div class="container">
                    <!-- Header Topbar Links Start -->
                   <!--<ul class="header--topbar-links nav ff--primary float--left">
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <span>En</span>
                                <i class="fa fa-caret-down"></i>
                            </a>

                            <ul class="dropdown-menu">
                                <li class="active"><a href="#">En</a></li>
                                <li><a href="#">Bn</a></li>
                                <li><a href="#">In</a></li>
                            </ul>
                        </li>
                    </ul>-->
                    <!-- Header Topbar Links End -->

                    <!-- Header Topbar Social Start -->
                    <ul class="header--topbar-social nav float--left hidden-xs">
                        <?php
                            $head_segment = $this->uri->segment(1);
                            if($head_segment=="preview")
                            {
                                $facebook = !empty($user_data[0]['facebook'])?$user_data[0]['facebook']:'#';
                                $twitter = !empty($user_data[0]['twitter'])?$user_data[0]['twitter']:'#';
                                $instagram = !empty($user_data[0]['instagram'])?$user_data[0]['instagram']:'#';
                                $linkedin = !empty($user_data[0]['linkedin'])?$user_data[0]['linkedin']:'#';
                        ?>
                                <li><a href="<?php echo $facebook;?>" target="_blank"><i class="fa fa-facebook"></i></a></li>
                                <li><a href="<?php echo $twitter;?>" target="_blank"><i class="fa fa-twitter"></i></a></li>
                                <li><a href="<?php echo $instagram;?>" target="_blank"><i class="fa fa-instagram"></i></a></li>
                                <li><a href="<?php echo $linkedin;?>" target="_blank"><i class="fa fa-linkedin"></i></a></li>
                                <?php
                            }
                            else
                            {
                                ?>
                                <li><a href="https://www.facebook.com/KonnectWomen/" target="_blank"><i class="fa fa-facebook"></i></a></li>
                                <li><a href="https://twitter.com/KonnectWomen" target="_blank"><i class="fa fa-twitter"></i></a></li>
                                <li><a href="https://www.instagram.com/konnectwomen/" target="_blank"><i class="fa fa-instagram"></i></a></li>
                                <?php
                            }
                        ?>

                        
                        <!--<li><a href="#"><i class="fa fa-rss"></i></a></li>
                        <li><a href="#"><i class="fa fa-youtube"></i></a></li> -->
                    </ul>
                    <!-- Header Topbar Social End -->

                    <!-- Header Topbar Links Start -->
                    <ul class="header--topbar-links nav ff--primary float--right">
                        <!--<li>
                            <a href="cart.html" title="Cart" data-toggle="tooltip" data-placement="bottom">
                                <i class="fa fa-shopping-basket"></i>
                                <span class="badge">3</span>
                            </a>
                        </li>-->
                        <?php
                        // prd($this->session->all_userdata());

                        $userLogin = $this->session->userdata('user_session');
                       // prd($userLogin);

                        if(!empty($userLogin))
                        {
                            ?>
                            <li>
                                <a href="<?php echo base_url('user/dashboard');?>" class="btn-link">
                                    <i class="fa mr--8 fa-tachometer"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>
                            <li>
                            <?php
                                $user_slug = '';
                                if (!empty($userLogin['id'])) {
                                    $sql = "SELECT website_slug FROM login_master where id =" . (int)$userLogin['id']; 
                                    $query = $this->db->query($sql); 
                                    if ($query && $query->num_rows() > 0) 
                                    {
                                        foreach ($query->result() as $row) 
                                        {
                                            $user_slug = $row->website_slug;
                                        }
                                    }

                                    $this->session->set_userdata('website_slug', $user_slug);
                                }
                                $website_slug = !empty($user_slug) ? $user_slug : "profile/" . (!empty($userLogin['id']) ? $userLogin['id'] : ''); 
                            ?>
                                <a href="<?php echo base_url('preview/'.$website_slug);?>" class="btn-link" target="_blank">
                                    <i class="fa mr--8 fa-user-o"></i>
                                    <span>Share your profile</span>
                                </a>
                            </li>
                            <li>
                                <a href="#" onclick="logout('<?php echo base_url('user/logout');?>')" class="btn-link">
                                    <i class="fa mr--8 fa-power-off"></i>
                                    <span>Logout</span>
                                </a>
                            </li>
                            <?php
                        }else{
                        ?>
                        <li>
                            <a href="<?php echo base_url('user/login');?>" class="btn-link">
                                <i class="fa mr--8 fa-user-o"></i>
                                <span>Login</span>
                            </a>
                        </li>
                        <?php } ?>
                        
                    </ul> 
                    <!-- Header Topbar Links End -->
                </div>
            </div>
            <!-- Header Topbar End -->

            <!-- Header Navbar Start -->
            <div class="header--navbar navbar bg-black" data-trigger="sticky">
                <div class="container">
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle style--1 collapsed" data-toggle="collapse" data-target="#headerNav">
                            <span class="sr-only">Toggle Navigation</span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>

                        <!-- Header Navbar Logo Start -->
                        <div class="header--navbar-logo navbar-brand">
                            <a href="<?=$this->config->item('base_url');?>">
                                <img src="<?=$this->config->item('front_img_path')?>logo-white.png" class="normal" alt="">
                                <img src="<?=$this->config->item('front_img_path')?>logo-black.png" class="sticky" alt="">
                            </a>
                        </div>
                        <!-- Header Navbar Logo End -->
                    </div>

                   <?php
                        $header_navigate = $this->uri->segment(1);
                   ?>
                    <div id="headerNav" class="navbar-collapse collapse float--right">
                        <!-- Header Nav Links Start -->
                        <ul class="header--nav-links style--1 nav ff--primary">
                            <li class="<?php if($header_navigate=="")echo "active";?>">
                                <a href="<?=$this->config->item('base_url');?>" >
                                    <span>Home</span>
                                </a>                                
                            </li>
                            <li class="dropdown <?php if($header_navigate=="about-us" || $header_navigate=="founder-message" || $header_navigate=="our-team")echo "active";?>">
                                <a href="<?=$this->config->item('base_url').'about-us';?>" class="dropdown-toggle" data-toggle="dropdown">
                                    <span>About us</span>
									<i class="fa fa-caret-down"></i>
                                </a>
								
                                <ul class="dropdown-menu">
                                    <li><a href="<?=$this->config->item('base_url').'about-us';?>"><span>About us</span></a></li>
                                    <li><a href="<?=$this->config->item('base_url').'founder-message';?>"><span>Founder Message</span></a></li>
                                    <li><a href="<?=$this->config->item('base_url').'our-team';?>"><span>Our Team</span></a></li>
                                </ul>
								
                            </li>
							<li <?php if($header_navigate==("follow-us"))echo "class='active'";?>>
                                <a href="<?=$this->config->item('base_url').'follow-us';?>" >
                                    <span>Follow us</span>
                                </a>                                
                            </li>
                            <li class="dropdown <?php if($header_navigate=="konnect-events" || $header_navigate=="workshops" || $header_navigate=="exhibitions")echo "active";?>">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                    <span>Events</span>
                                    <i class="fa fa-caret-down"></i>
                                </a>

                                <ul class="dropdown-menu">
                                    <li><a href="<?=$this->config->item('base_url').'konnect-events';?>">Konnect Events</a></li>
                                    <li><a href="<?=$this->config->item('base_url').'workshops';?>">Workshops</a></li>
                                    <li><a href="<?=$this->config->item('base_url').'exhibitions';?>">Exhibitions</a></li>
                                    <li><a href="<?=$this->config->item('base_url').'announcements';?>">Announcements</a></li>
                                </ul>
                            </li>
                            <li <?php if($header_navigate==("testimonials"))echo "class='active'";?>><a href="<?=$this->config->item('base_url').'testimonials';?>"><span>Testimonials</span></a></li>
                            <li <?php if($header_navigate==("konnect-media"))echo "class='active'";?>><a href="<?=$this->config->item('base_url').'konnect-media';?>"><span>Konnect Media</span></a></li>
							<li><a href="<?=$this->config->item('base_url').'blogs';?>"><span>Blogs</span></a></li>
                            <li <?php if($header_navigate==("contact-us"))echo "class='active'";?>><a href="<?=$this->config->item('base_url').'contact-us';?>"><span>Contact</span></a></li>
                        </ul>
                        <!-- Header Nav Links End -->
                    </div>
                </div>
            </div>
            <!-- Header Navbar End -->
        </header>
        <!-- Header Section End -->