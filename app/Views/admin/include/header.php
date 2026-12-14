<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="A fully featured admin theme which can be used to build CRM, CMS, etc.">
        <meta name="author" content="Coderthemes">

        <!-- App favicon -->
        <link rel="icon" type="image/png" href="<?php echo base_url('assets/images/favicon-business.png'); ?>?v=3">
        <link rel="shortcut icon" type="image/png" href="<?php echo base_url('assets/images/favicon-business.png'); ?>?v=3">
        <!-- App title -->
        <title><?php if(!empty($title)) echo $title." - "; ?>Konnect</title>

        <!-- date range picker -->
        <link href="<?php echo $this->config->item('asset_css'); ?>daterangepicker.css" rel="stylesheet">

        <link rel="stylesheet" type="text/css" href="<?php echo $this->config->item('asset_css'); ?>dropify.min.css" />
        <link type="text/css" rel="stylesheet" href="<?php echo $this->config->item('asset_css'); ?>googlefont.css">
        <!-- App css -->
        <link rel="stylesheet" type="text/css" href="<?php echo $this->config->item('asset_css'); ?>bootstrap.min.css" />
        <link rel="stylesheet" type="text/css" href="<?php echo $this->config->item('asset_css'); ?>bootstrap.css" />
        <link rel="stylesheet" type="text/css" href="<?php echo $this->config->item('asset_css'); ?>icons.css" />
        <link rel="stylesheet" type="text/css" href="<?php echo $this->config->item('asset_css'); ?>style.css" />
        <link rel="stylesheet" type="text/css" href="<?php echo $this->config->item('asset_css'); ?>buttons.css" />
        <link rel="stylesheet" href="<?= $this->config->item('asset_css') ?>jquery.confirm.css" type="text/css">

        <link rel="stylesheet" href="<?php echo $this->config->item('asset_css'); ?>switchery.min.css">
        <link rel="stylesheet" href="<?php echo $this->config->item('asset_css'); ?>chosen.css">
        <link rel="stylesheet" href="<?php echo $this->config->item('asset_css'); ?>bootstrap-tagsinput.css">
        <link rel="stylesheet" href="<?php echo $this->config->item('asset_css'); ?>custom.css">
        <link rel="stylesheet" href="<?php echo $this->config->item('asset_css'); ?>bootstrap-datepicker.min.css">
    		<link rel="stylesheet" href="<?php echo $this->config->item('asset_css'); ?>bootstrap-datetimepicker.min.css">
    		<link rel="stylesheet" href="<?php echo $this->config->item('asset_css'); ?>font-awesome.css">
    		<link rel="stylesheet" href="<?php echo $this->config->item('asset_css'); ?>select2.min.css" type="text/css">
        <!--<link rel="stylesheet" href="<?php echo $this->config->item('asset_css'); ?>jquery-ui.css">-->
		<style>
			textarea#editor1 {
				visibility: hidden;
			}
		</style>

        <!-- <script src="<?php echo $this->config->item('asset_js'); ?>modernizr.min.js"></script> -->
        <link rel="stylesheet" href="<?php echo $this->config->item('asset_css'); ?>main.css?v=1.1">
    </head>


    <body>

        <!-- Begin page -->
        <div id="wrapper" class="forced enlarged">

            <!-- Top Bar Start -->
            <div class="topbar">

                <!-- LOGO -->
                <div class="topbar-left">
                    <a href="javascript:void(0)" class="logo"><span>Kon<span>nect</span></span><i class="mdi mdi-layers"></i></a>
                    <!-- Image logo -->
                    <!--<a href="index.html" class="logo">-->
                        <!--<span>-->
                            <!--<img src="assets/images/logo.png" alt="" height="30">-->
                        <!--</span>-->
                        <!--<i>-->
                            <!--<img src="assets/images/logo_sm.png" alt="" height="28">-->
                        <!--</i>-->
                    <!--</a>-->
                </div>
                <!-- Button mobile view to collapse sidebar menu -->
                <div class="navbar navbar-default" role="navigation">
                    <div class="container-fluid">

                        <div class="clearfix">
                            <!-- Navbar-left -->
                             <ul class="nav navbar-left">
                                <li>
                                    <button class="button-menu-mobile open-left waves-effect">
                                        <i class="mdi mdi-menu"></i>
                                    </button>
                                </li>
                                <li class="d-none d-sm-inline-block">
                                  <a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>" style="padding: 0px !important;"><img src="<?php echo $this->config->item('asset_images')."logo_business.png" ?>"  width="80px" height="65px"/></a>
                                </li>
                                <?php if(!empty($add_link)){ ?>
                                <!--<li class="d-none d-sm-inline-block">
                                    <form role="search" class="app-search">
                                        <input type="text" placeholder="Search..."
                                               class="form-control">
                                        <a href=""><i class="fa fa-search"></i></a>
                                    </form>
                                </li>-->
                                <!-- <li class="d-none d-lg-inline-block hidden">
                                    <a href="<?php echo $add_link; ?>" class="menu-item">Create New</a>
                                </li> -->
                                <?php } ?>
                                <!-- <li class="dropdown d-none d-lg-inline-block">
                                    <a class="dropdown-toggle menu-item" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        English
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><a href="javascript:void(0)" class="dropdown-item">German</a></li>
                                        <li><a href="javascript:void(0)" class="dropdown-item">French</a></li>
                                        <li><a href="javascript:void(0)" class="dropdown-item">Italian</a></li>
                                        <li><a href="javascript:void(0)" class="dropdown-item">Spanish</a></li>
                                    </ul>
                                </li> -->
                            </ul>

                            <!-- Right(Notification) -->
                            <ul class="nav navbar-right">
                              <!--  <li>
                                    <a href="#" class="right-menu-item dropdown-toggle" data-toggle="dropdown">
                                        <i class="mdi mdi-bell"></i>
                                        <span class="badge up badge-success badge-pill">4</span>
                                    </a>

                                    <ul class="dropdown-menu dropdown-menu-right arrow-dropdown-menu arrow-menu-right dropdown-lg user-list notify-list">
                                        <li>
                                            <h5>Notifications</h5>
                                        </li>
                                        <li>
                                            <a href="#" class="user-list-item">
                                                <div class="icon bg-info">
                                                    <i class="mdi mdi-account"></i>
                                                </div>
                                                <div class="user-desc">
                                                    <span class="name">New Signup</span>
                                                    <span class="time">5 hours ago</span>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" class="user-list-item">
                                                <div class="icon bg-danger">
                                                    <i class="mdi mdi-comment"></i>
                                                </div>
                                                <div class="user-desc">
                                                    <span class="name">New Message received</span>
                                                    <span class="time">1 day ago</span>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" class="user-list-item">
                                                <div class="icon bg-warning">
                                                    <i class="mdi mdi-settings"></i>
                                                </div>
                                                <div class="user-desc">
                                                    <span class="name">Settings</span>
                                                    <span class="time">1 day ago</span>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="all-msgs text-center">
                                            <p class="m-0"><a href="#">See all Notification</a></p>
                                        </li>
                                    </ul>
                                </li>
                              -->
                                <?php
                                    $condition = "id =".$this->admin_session["id"];
                                    $role = $this->Common_function_model->getmultiple_tables_records("login_master",array("role_type"),"","","",$condition);
                                   // pr($role); exit;

                                   
                                   if(!empty($role[0]['role_type']) && ($role[0]['role_type'] == 1 || $role[0]['role_type'] == 2)){ 
                                ?>
                                <li class="main_more_option">
                                    <a href="#" class="right-menu-item dropdown-toggle" data-toggle="dropdown">
                                        <i class="mdi mdi-settings more_option"></i>
                                    </a>

                                    <ul class="dropdown-menu dropdown-menu-right arrow-dropdown-menu arrow-menu-right dropdown-lg user-list notify-list sub_more_option_cls">
                                        <li>
                                            <h5>Master Modules</h5>
                                        </li>

                                        <?php if($role[0]['role_type'] == 1){ ?>
                                            <li>
                                                <a href="<?php echo $this->config->item('admin_base_url').'setting'; ?>" class="user-list-item">Settings</a>
                                            </li>
                                            <li><a href="<?= site_url('admin/app_settings') ?>" class="user-list-item">App Settings</a></li>
                                        <?php } ?>

                                        <?php if (!empty($this->banner['list_module'])): ?>
                                            <li><a href="<?= site_url('admin/home_screen') ?>" class="user-list-item">Home Screen</a></li>
                                        <?php endif; ?>

                                        <?php if($role[0]['role_type'] == 1){ ?>
                                            <li>
                                                <a href="<?php echo $this->config->item('admin_base_url').'user_payment'; ?>" class="user-list-item">User Payment</a>
                                            </li>
                                        <?php } ?>

                                        <?php if(!empty($this->chapters['list_module']) && $this->chapters['list_module'] == 1){ ?>
                                            <li>
                                                <a href="<?php echo $this->config->item('admin_base_url').'chapter_management'; ?>" class="user-list-item">Chapter Management</a>
                                            </li>
                                        <?php } ?>

                                        <?php if(!empty($this->forums['list_module']) && $this->forums['list_module'] == 1){ ?>
    										<li>
                                                <a href="<?php echo $this->config->item('admin_base_url').'forum_management'; ?>" class="user-list-item">Circle Management</a>
                                            </li>
                                        <?php } ?>

                                        <?php if(!empty($this->certificate['list_module']) && ($this->certificate['list_module'] == 1 || $this->certificate['list_module'] == 2)){ ?>
                                            <li>
                                                <a href="<?php echo $this->config->item('admin_base_url').'user_certificate_management'; ?>" class="user-list-item">User Certificate Management</a>
                                            </li>
                                        <?php } ?>

                                        <?php if($role[0]['role_type'] == 1 || $role[0]['role_type'] == 2){ ?>
                                            <li>
                                                <a href="<?php echo $this->config->item('admin_base_url').'certificate_management'; ?>" class="user-list-item">Certificate Management</a>
                                            </li>
                                        <?php } ?>

                                        <?php if($this->cms['list_module'] == 1){ ?>
                                           <!--  <li>
                                                <a href="<?php echo $this->config->item('admin_base_url').'rules_management'; ?>" class="user-list-item">Rules & Regulation Management</a>
                                            </li> -->
                                        <?php } ?>

                                        <?php if($role[0]['role_type'] == 1 || $role[0]['role_type'] == 2){ ?>
                                           <!--  <li>
                                                <a href="<?php echo $this->config->item('admin_base_url').'user_role_management'; ?>" class="user-list-item">User Role Management</a>
                                            </li> -->
                                        <?php } ?>

                                        <?php if($role[0]['role_type'] == 1 || $role[0]['role_type'] == 2){ ?> 
                                            <li>
                                                <a href="<?php echo $this->config->item('admin_base_url').'event_management'; ?>" class="user-list-item">Event Management</a>
                                            </li>
                                         <?php } ?> 

                                        <!-- <?php if(!empty($this->dashboard['list_module']) && $this->dashboard['list_module'] == 1){ ?> -->
                                            <li class="hidden">
                                                <a href="<?php echo $this->config->item('admin_base_url').'promotion_management'; ?>" class="user-list-item">Promotion Management</a>
                                            </li>
                                        <!-- <?php } ?> -->
                                         <?php if($role[0]['role_type'] == 1 || $role[0]['role_type'] == 2){ ?>
                                            <li>
                                                <a href="<?php echo $this->config->item('admin_base_url').'announcement_management'; ?>" class="user-list-item">General Announcement</a>
                                            </li>
                                        <?php } ?>  
                                        <?php if(!empty($this->workshop['list_module']) && $this->workshop['list_module'] == 1){ ?>
                                            <li>
                                                <a href="<?php echo $this->config->item('admin_base_url').'workshop_management'; ?>" class="user-list-item">Workshop Management</a>
                                            </li>
                                        <?php } ?>

                                        <?php if(!empty($this->exhibition['list_module']) && $this->exhibition['list_module'] == 1){ ?>
                                            <li>
                                                <a href="<?php echo $this->config->item('admin_base_url').'exhibition_management'; ?>" class="user-list-item">Exhibition Management</a>
                                            </li>
                                        <?php } ?>

                                        <?php if($role[0]['role_type'] == 1 || $role[0]['role_type'] == 2){ ?>
                                            <li>
                                                <a href="<?php echo $this->config->item('admin_base_url').'media_management'; ?>" class="user-list-item">Media Management</a>
                                            </li>
                                        <?php } ?>
										
										<?php if(!empty($this->cms['list_module']) && $this->cms['list_module'] == 1){ ?>
                                            <li>
                                                <a href="<?php echo $this->config->item('admin_base_url').'cms_management'; ?>" class="user-list-item">CMS Management</a>
                                            </li>
                                        <?php } ?>
										
										<?php if(!empty($this->testimonial['list_module']) && $this->testimonial['list_module'] == 1){ ?>
                                            <li>
                                                <a href="<?php echo $this->config->item('admin_base_url').'testimonial_management'; ?>" class="user-list-item">Testimonial Management</a>
                                            </li>
                                        <?php } ?>
										
										<?php if($role[0]['role_type'] == 1 || $role[0]['role_type'] == 2){ ?>
                                            <li>
                                                <a href="<?php echo $this->config->item('admin_base_url').'blog_management'; ?>" class="user-list-item">Blog Management</a>
                                            </li>
                                        <?php } ?>
										
										<?php if(!empty($this->banner['list_module']) && $this->banner['list_module'] == 1){ ?>
                                            <li>
                                                <a href="<?php echo $this->config->item('admin_base_url').'banner_management'; ?>" class="user-list-item">Banner Management</a>
                                            </li>
                                        <?php } ?>

                                         <?php if(!empty($this->category['list_module']) && $this->category['list_module'] == 1){ ?> 
                                            <li>
                                                <a href="<?php echo $this->config->item('admin_base_url').'category_management'; ?>" class="user-list-item">Category Management</a>
                                            </li>
                                         <?php } ?> 

                                        <?php if(!empty($this->country['list_module']) && $this->country['list_module'] == 1){ ?>
    										<li>
                                                <a href="<?php echo $this->config->item('admin_base_url').'country_management'; ?>" class="user-list-item">Country Management</a>
                                            </li>
                                        <?php } ?>

                                        <?php if(!empty($this->state['list_module']) && $this->state['list_module'] == 1){ ?>
                                            <li>
                                                <a href="<?php echo $this->config->item('admin_base_url').'state_management'; ?>" class="user-list-item">State Management</a>
                                            </li>
                                        <?php } ?>

                                        <?php if(!empty($this->city['list_module']) && $this->city['list_module'] == 1){ ?>
                                            <li>
                                                <a href="<?php echo $this->config->item('admin_base_url').'city_management'; ?>" class="user-list-item">City Management</a>
                                            </li>
                                        <?php } ?>

                                        <?php if(!empty($this->area['list_module']) && $this->area['list_module'] == 1){ ?>
                                            <li>
                                                <a href="<?php echo $this->config->item('admin_base_url').'area_management'; ?>" class="user-list-item">Area Management</a>
    										</li>
                                        <?php } ?>
                                        <?php /*if(!empty($this->area['list_module']) && $this->area['list_module'] == 1){ ?>
                                            <li>
                                                <a href="<?php echo $this->config->item('admin_base_url').'district_management'; ?>" class="user-list-item">District Management</a>
                                            </li>
                                        <?php } */?>
                                        <?php if(!empty($this->user_type_management['list_module']) && $this->user_type_management['list_module'] == 1){ ?>
                                        <li>
                                                <a href="<?php echo $this->config->item('admin_base_url').'usertype_management'; ?>" class="user-list-item">User Type Management</a>
                                            </li>
                                            <?php } ?>
                                            <?php if($role[0]['role_type'] == 1 || $role[0]['role_type'] == 2 ){ ?>
                                        <li>
                                                <a href="<?php echo $this->config->item('admin_base_url').'assign_chapter_management'; ?>" class="user-list-item">Assign Chapter Management</a>
                                            </li>
                                            <?php } ?>
                                    </ul>

                                </li>

                                        <?php } ?>
                                <?php
								$profile_pic = !empty($this->admin_session["profile_pic"]) ? $this->admin_session["profile_pic"] : '';
								$loggedin_user_path = $this->config->item('user_pic_thumb_path').$profile_pic;
								$loggedin_img_url = $this->config->item('user_pic_thumb_url').$profile_pic;

                                $condition = "role_type = 7 and id =".$this->admin_session["id"];
                                $user_badge = $this->Common_function_model->getmultiple_tables_records("login_master",array("user_badge"),"","","",$condition);

                                if(!empty($role[0]['role_type']) && $role[0]['role_type'] == 3 || $role[0]['role_type'] == 4 || $role[0]['role_type'] == 5 || $role[0]['role_type'] == 6) {

                                    $condition = "role_type =".$role[0]['role_type'];

                                }
                                else if(!empty($role[0]['role_type']) && $role[0]['role_type'] == 7 && !empty($user_badge[0]['user_badge'])){

                                    $condition = "id =".$user_badge[0]['user_badge'];

                                } else {
                                    $condition = "id = 8";
                                }
                                //echo $condition;
                                $border_color = $this->Common_function_model->getmultiple_tables_records("user_badges",array("border_color"),"","","",$condition);
                                //pr($border_color);
								?>
                                <li class="dropdown user-box">
                                    <a href="" class="dropdown-toggle waves-effect user-link" data-toggle="dropdown" aria-expanded="true">
                                        <img src="<?php if(!empty($profile_pic) && (file_exists($loggedin_user_path))) echo $loggedin_img_url; else echo $this->config->item('asset_images').'small/user_image.png'; ?>" alt="user-img" class="rounded-circle user-img"
                                        style="border: 1px solid <?php if(!empty($border_color)) echo $border_color[0]['border_color'] ?>">
                                        <div class="user_pic_name"><?php echo ucwords($this->admin_session["name"]); ?></div>
                                    </a>

                                    <ul class="dropdown-menu dropdown-menu-right arrow-dropdown-menu arrow-menu-right user-list notify-list">
                                        <!-- <li>
                                            <h5>Hi, <?php echo $this->admin_session["name"]; ?></h5>
                                        </li> -->
                                        <li><a href="<?php echo $this->config->item('admin_base_url').'profile'; ?>" class="dropdown-item"><i class="ti-user m-r-5"></i> Profile</a></li>
                                        <!-- <li><a href="javascript:void(0)" class="dropdown-item"><i class="ti-settings m-r-5"></i> Settings</a></li> -->
                                        <li><a href="<?php echo $this->config->item('admin_base_url').'change_password' ?>" class="dropdown-item"><i class="ti-lock m-r-5"></i> Change Password</a></li>
                                        <?php if($this->admin_session['role_type'] == '2')
                                        { ?>
                                        
                                        <?php } ?>
                                        <li><a href="<?php echo $this->config->item('admin_base_url').'logout'; ?>" class="dropdown-item"><i class="ti-power-off m-r-5"></i> Logout</a></li>
                                    </ul>
                                </li>

                            </ul> <!-- end navbar-right -->
                        </div>

                    </div><!-- end container -->
                </div><!-- end navbar -->
            </div>
            <!-- Top Bar End -->
