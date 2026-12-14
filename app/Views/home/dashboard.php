



            <!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="content-page">
                <!-- Start content -->
                <div class="content">
                    <div class="container-fluid">


                        <div class="row">
							<div class="col-12">
								<div class="page-title-box">
                                    <h4 class="page-title">Dashboard</h4>
                                    <ol class="breadcrumb p-0 m-0">
                                        <li class="breadcrumb-item">
                                            <a href="#">Dashboard </a>
                                        </li>
                                    </ol>
                                    <div class="clearfix"></div>
                                </div>
							</div>
						</div>
                        <!-- end row -->


                        <div class="row">

                            <div class="col-xl-3 col-md-6">
                                <div class="card-box widget-box-two widget-two-primary">
                                    <i class="mdi mdi-chart-areaspline widget-two-icon"></i>
                                    <div class="wigdet-two-content">
                                        <p class="m-0 text-uppercase font-600 font-secondary text-overflow" title="Users">Active Users</p>
                                        <h2><span data-plugin="counterup"><?php echo $active_users; ?></span> <small><i class="mdi mdi-arrow-up text-success"></i></small></h2>
                                        <!-- <p class="text-muted m-0"><b>Last:</b> 30.4k</p> -->
                                    </div>
                                </div>
                            </div><!-- end col -->

                            <div class="col-xl-3 col-md-6">
                                <div class="card-box widget-box-two widget-two-warning">
                                    <i class="mdi mdi-layers widget-two-icon"></i>
                                    <div class="wigdet-two-content">
                                        <p class="m-0 text-uppercase font-600 font-secondary text-overflow" title="Business Transaction">New Users</p>
                                        <h2> <span data-plugin="counterup"><?php echo $new_users; ?> </span> <small><i class="mdi mdi-arrow-up text-success"></i></small></h2>
                                        <!-- <p class="text-muted m-0"><b>Last:</b> 40.33k</p> -->
                                    </div>
                                </div>
                            </div><!-- end col -->

                            <div class="col-xl-3 col-md-6">
                                <div class="card-box widget-box-two widget-two-danger">
                                    <i class="mdi mdi-access-point-network widget-two-icon"></i>
                                    <div class="wigdet-two-content">
                                        <p class="m-0 text-uppercase font-600 font-secondary text-overflow" title="Chapters">Inactive Users</p>
                                        <h2><span data-plugin="counterup"><?php echo $inactive_users; ?></span> <small><i class="mdi mdi-arrow-up text-success"></i></small></h2>
                                        <!-- <p class="text-muted m-0"><b>Last:</b> 30.4k</p> -->
                                    </div>
                                </div>
                            </div><!-- end col -->
                           
                            <div class="col-xl-3 col-md-6">
                                <div class="card-box widget-box-two widget-two-success">
                                    <i class="mdi mdi-account-convert widget-two-icon"></i>
                                    <div class="wigdet-two-content">
                                        <p class="m-0 text-uppercase font-600 font-secondary text-overflow" title="Forums">Eye to Eye</p>
                                        <h2><span data-plugin="counterup"><?=!empty($eye_to_eye) ? $eye_to_eye[0]['total'] : 0;?></span> <small><i class="mdi mdi-arrow-down text-danger"></i></small></h2>
                                        <!-- <p class="text-muted m-0"><b>Last:</b> 1250</p> -->
                                    </div>
                                </div>
                            </div><!-- end col -->
                            <div class="col-xl-3 col-md-6">
                                <div class="card-box widget-box-two widget-two-primary">
                                    <i class="mdi mdi-chart-areaspline widget-two-icon"></i>
                                    <div class="wigdet-two-content">
                                        <p class="m-0 text-uppercase font-600 font-secondary text-overflow" title="Users">Business Transaction</p>
                                        <h2><i class="fas fa-rupee-sign"></i><span data-plugin="counterup"><?php //pr($payment);
                                        echo ceil($refferal_payment[0]["total_amount"]); ?></span> <small><i class="mdi mdi-arrow-up text-success"></i></small></h2>
                                        <!-- <p class="text-muted m-0"><b>Last:</b> 30.4k</p> -->
                                    </div>
                                </div>
                            </div><!-- end col -->

                            <div class="col-xl-3 col-md-6">
                                <div class="card-box widget-box-two widget-two-warning">
                                    <i class="mdi mdi-layers widget-two-icon"></i>
                                    <div class="wigdet-two-content">
                                        <p class="m-0 text-uppercase font-600 font-secondary text-overflow" title="Refferal Transaction">Refferal Transaction</p>
                                        <h2><i class="fas fa-rupee-sign"></i> <span data-plugin="counterup"><?php //pr($payment);
                                        echo ceil($business_payment[0]["total_amount"]); ?> </span> <small><i class="mdi mdi-arrow-up text-success"></i></small></h2>
                                        <!-- <p class="text-muted m-0"><b>Last:</b> 40.33k</p> -->
                                    </div>
                                </div>
                            </div><!-- end col -->

                            <div class="col-xl-3 col-md-6">
                                <div class="card-box widget-box-two widget-two-danger">
                                    <i class="mdi mdi-access-point-network widget-two-icon"></i>
                                    <div class="wigdet-two-content">
                                        <p class="m-0 text-uppercase font-600 font-secondary text-overflow" title="Chapters">Chapters</p>
                                        <h2><span data-plugin="counterup"><?php echo $chapter_management; ?></span> <small><i class="mdi mdi-arrow-up text-success"></i></small></h2>
                                        <!-- <p class="text-muted m-0"><b>Last:</b> 30.4k</p> -->
                                    </div>
                                </div>
                            </div><!-- end col -->

                            <div class="col-xl-3 col-md-6">
                                <div class="card-box widget-box-two widget-two-success">
                                    <i class="mdi mdi-account-convert widget-two-icon"></i>
                                    <div class="wigdet-two-content">
                                        <p class="m-0 text-uppercase font-600 font-secondary text-overflow" title="Forums">Forums</p>
                                        <h2><span data-plugin="counterup"><?php echo $forum_management; ?> </span> <small><i class="mdi mdi-arrow-down text-danger"></i></small></h2>
                                        <!-- <p class="text-muted m-0"><b>Last:</b> 1250</p> -->
                                    </div>
                                </div>
                            </div><!-- end col -->
                        </div>
                        <!-- end row -->

                        <?php /*
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="card-box">
                                    <h4 class="header-title m-t-0 m-b-30">Total Revenue</h4>

                                    <div id="website-stats" style="height: 320px;" class="flot-chart"></div>
                                </div>
                            </div>

                            <div class="col-xl-6">
                                <div class="card-box">
                                    <h4 class="header-title m-t-0">User Analytics</h4>

                                    <div class="float-right m-b-30">
                                        <div id="reportrange" class="form-control">
                                            <i class="far fa-calendar-alt"></i>
                                            <span></span>
                                        </div>
                                    </div>
                                    <div class="clearfix"></div>

                                    <div id="donut-chart">
                                        <div id="donut-chart-container" class="flot-chart" style="height: 240px;">
                                        </div>
                                    </div>

                                    <p class="text-muted m-b-0 m-t-15 font-13 text-overflow">Pie chart is used to see the proprotion of each data groups, making Flot pie chart is pretty simple, in order to make pie chart you have to incldue jquery.flot.pie.js plugin.</p>
                                </div>
                            </div>

                        </div>
                        <!-- end row -->
						<div class="row">


                            <div class="col-lg-4">
                                <div class="card-box" style="min-height: 400px;">
                                    <h4 class="header-title m-t-0 m-b-30">Messages</h4>

                                    <div class="inbox-widget slimscroll-alt" style="padding-right: 10px;" style="min-height: 394px;">
                                        <a href="#">
                                            <div class="inbox-item" >
                                                <div class="inbox-item-img"><img src="<?php echo $this->config->item("asset_images"); ?>users/avatar-1.jpg" class="rounded-circle" alt=""></div>
                                                <p class="inbox-item-author">Chadengle</p>
                                                <p class="inbox-item-text">Hey! there I'm available...</p>
                                                <p class="inbox-item-date" >13:40 PM</p>
                                            </div>
                                        </a>
                                        <a href="#">
                                            <div class="inbox-item">
                                                <div class="inbox-item-img"><img src="<?php echo $this->config->item("asset_images"); ?>users/avatar-2.jpg" class="rounded-circle" alt=""></div>
                                                <p class="inbox-item-author">Tomaslau</p>
                                                <p class="inbox-item-text">I've finished it! See you so...</p>
                                                <p class="inbox-item-date">13:34 PM</p>
                                            </div>
                                        </a>
                                        <a href="#">
                                            <div class="inbox-item">
                                                <div class="inbox-item-img"><img src="<?php echo $this->config->item("asset_images"); ?>users/avatar-3.jpg" class="rounded-circle" alt=""></div>
                                                <p class="inbox-item-author">Stillnotdavid</p>
                                                <p class="inbox-item-text">This theme is awesome!</p>
                                                <p class="inbox-item-date">13:17 PM</p>
                                            </div>
                                        </a>
                                        <a href="#">
                                            <div class="inbox-item">
                                                <div class="inbox-item-img"><img src="<?php echo $this->config->item("asset_images"); ?>users/avatar-4.jpg" class="rounded-circle" alt=""></div>
                                                <p class="inbox-item-author">Kurafire</p>
                                                <p class="inbox-item-text">Nice to meet you</p>
                                                <p class="inbox-item-date">12:20 PM</p>
                                            </div>
                                        </a>
                                        <a href="#">
                                            <div class="inbox-item">
                                                <div class="inbox-item-img"><img src="<?php echo $this->config->item("asset_images"); ?>users/avatar-5.jpg" class="rounded-circle" alt=""></div>
                                                <p class="inbox-item-author">Shahedk</p>
                                                <p class="inbox-item-text">Hey! there I'm available...</p>
                                                <p class="inbox-item-date">10:15 AM</p>
                                            </div>
                                        </a>
                                        <a href="#">
                                            <div class="inbox-item">
                                                <div class="inbox-item-img"><img src="<?php echo $this->config->item("asset_images"); ?>users/avatar-6.jpg" class="rounded-circle" alt=""></div>
                                                <p class="inbox-item-author">Adhamdannaway</p>
                                                <p class="inbox-item-text">This theme is awesome!</p>
                                                <p class="inbox-item-date">9:56 AM</p>
                                            </div>
                                        </a>
                                        <a href="#">
                                            <div class="inbox-item">
                                                <div class="inbox-item-img"><img src="<?php echo $this->config->item("asset_images"); ?>users/avatar-8.jpg" class="rounded-circle" alt=""></div>
                                                <p class="inbox-item-author">Arashasghari</p>
                                                <p class="inbox-item-text">Hey! there I'm available...</p>
                                                <p class="inbox-item-date">10:15 AM</p>
                                            </div>
                                        </a>
                                        <a href="#">
                                            <div class="inbox-item">
                                                <div class="inbox-item-img"><img src="<?php echo $this->config->item("asset_images"); ?>users/avatar-9.jpg" class="rounded-circle" alt=""></div>
                                                <p class="inbox-item-author">Joshaustin</p>
                                                <p class="inbox-item-text">I've finished it! See you so...</p>
                                                <p class="inbox-item-date">9:56 AM</p>
                                            </div>
                                        </a>
                                    </div>

                                </div> <!-- end card -->
                            </div>
                            <!-- end col -->

                            <div class="col-lg-8">
                                <div class="card-box">
                                    <h4 class="header-title m-t-0 m-b-30">Recent Users</h4>

                                    <div class="table-responsive">
                                        <table class="table table table-hover m-0">
                                            <thead>
                                                <tr>
                                                    <th></th>
                                                    <th>User Name</th>
                                                    <th>Phone</th>
                                                    <th>Location</th>
                                                    <th>Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                              <?php
                                              if(!empty($system_users)){
                                                foreach($system_users as $val){
                                                  ?>
                                                  <tr>
                                                      <th>
                                                          <img src="<?php echo $this->config->item("asset_images"); ?>users/avatar-6.jpg" alt="user" class="thumb-sm rounded-circle" />
                                                      </th>
                                                      <td>
                                                          <h5 class="m-0"><?php echo $val["name"]; ?></h5>
                                                          <p class="m-0 text-muted font-13"><small><?php echo $val["profession"]; ?></small></p>
                                                      </td>
                                                      <td><?php echo $val["mobile_primary"]; ?></td>
                                                      <td><?php echo $val["area_name"]; ?></td>
                                                      <td><?php echo date("d-m-Y",strtotime($val["join_date"])); ?></td>
                                                  </tr>
                                                  <?php
                                                }
                                              }
                                              ?>

                                                

                                            </tbody>
                                        </table>

                                    </div> <!-- table-responsive -->
                                </div> <!-- end card -->
                            </div>
                            <!-- end col -->

                        </div> */ ?>
                        <!-- end row -->


                    </div> <!-- container -->

                </div> <!-- content -->

                <footer class="footer">
                    2016 - 2019 © Zircos <span class="d-none d-sm-inline-block">theme by Coderthemes.</span>
                </footer>

            </div>


            <!-- ============================================================== -->
            <!-- End Right content here -->
            <!-- ============================================================== -->


            <!-- Right Sidebar -->
            <div class="side-bar right-bar">
                <a href="javascript:void(0);" class="right-bar-toggle">
                    <i class="mdi mdi-close-circle-outline"></i>
                </a>
                <h4 class="">Settings</h4>
                <div class="setting-list nicescroll">
                    <div class="row m-t-20">
                        <div class="col-8">
                            <h5 class="m-0">Notifications</h5>
                            <p class="text-muted m-b-0"><small>Do you need them?</small></p>
                        </div>
                        <div class="col-4 text-right">
                            <input type="checkbox" checked data-plugin="switchery" data-color="#7fc1fc" data-size="small"/>
                        </div>
                    </div>

                    <div class="row m-t-20">
                        <div class="col-8">
                            <h5 class="m-0">API Access</h5>
                            <p class="m-b-0 text-muted"><small>Enable/Disable access</small></p>
                        </div>
                        <div class="col-4 text-right">
                            <input type="checkbox" checked data-plugin="switchery" data-color="#7fc1fc" data-size="small"/>
                        </div>
                    </div>

                    <div class="row m-t-20">
                        <div class="col-8">
                            <h5 class="m-0">Auto Updates</h5>
                            <p class="m-b-0 text-muted"><small>Keep up to date</small></p>
                        </div>
                        <div class="col-4 text-right">
                            <input type="checkbox" checked data-plugin="switchery" data-color="#7fc1fc" data-size="small"/>
                        </div>
                    </div>

                    <div class="row m-t-20">
                        <div class="col-8">
                            <h5 class="m-0">Online Status</h5>
                            <p class="m-b-0 text-muted"><small>Show your status to all</small></p>
                        </div>
                        <div class="col-4 text-right">
                            <input type="checkbox" checked data-plugin="switchery" data-color="#7fc1fc" data-size="small"/>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Right-bar -->
