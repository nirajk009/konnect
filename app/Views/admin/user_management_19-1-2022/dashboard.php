<style type="text/css">
    table.activities tr{
    border-bottom: 1px solid #ccc;
}
.title-head {
    font-size: 17px;
    color: #000;
    border-right: 1px solid;
    margin-right: 10px;
    padding: 5px;
    font-weight: bolder;
    font-size: 18px !important;
    color: rgb(42, 191, 204);
}
.given {
    text-align: center;
    font-size: 17px;
    color: #000;
    margin-right: 10px;
    border-right: 1px solid #ccc;
    padding: 0px 20px;
}
.count-given {
    text-align: center;
    margin-right: 10px;
    border-right: 1px solid #ccc;
    padding: 0px 20px;
    font-weight: bolder;
    font-size: 18px !important;
    color: rgb(42, 191, 204);
}
table.activities td {
    padding: 5px 10px;
}
.user_ativities span.hidden-xs {
    font-weight: bolder;
    font-size: 18px !important;
    color: rgb(42, 191, 204);
}
</style>

 <!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="content-page">
                <!-- Start content -->
                <div class="content">
                    <div class="container-fluid">


                        <div class="row">
							<div class="col-xs-12">
								<div class="page-title-box">
                                    <h4 class="page-title">User Dashboard of <?php if(!empty($editRecord)) echo $editRecord[0]['first_name']; ?> <?php if(!empty($editRecord)) echo $editRecord[0]['last_name']; ?>(<?php if(!empty($editRecord)) echo $editRecord[0]['email']; ?>)</h4>
                                    <ol class="breadcrumb p-0 m-0">
                                        <li>
                                            <a href="<?php echo $this->config->item('admin_base_url').'user_management'; ?>">User Management</a>
                                        </li>
                                      
                                        <li class="active">
                                            Dashboard 
                                        </li>
                                    </ol>
                                    <div class="clearfix"></div>
                                </div>
							</div>
						</div>
                        <!-- end row -->

                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card-box">
                                    <div class="row">
                                        <div class="col-lg-3 col-md-4">
                                            <div class="text-center card-box">
                                                <div class="member-card">
                                                    <div class="thumb-xl member-thumb m-b-10 center-block">
                                                        <img src="<?php if(!empty($editRecord) && !empty($editRecord[0]['profile_photo'])) echo $this->config->item('user_pic_big_url').$editRecord[0]['profile_photo']; else echo $this->config->item('asset_images').'small/user_image.png'; ?>" class="img-circle img-thumbnail" alt="profile-image">
                                                        <i class="mdi mdi-star-circle member-star text-success" title="verified user"></i>
                                                    </div>

                                                    <div class="">
                                                        <h4 class="m-b-5"><?php if(!empty($editRecord)) echo $editRecord[0]['first_name']; ?> <?php if(!empty($editRecord)) echo $editRecord[0]['last_name']; ?></h4>
                                                        <!-- <p class="text-muted">@webdesigner</p> -->
                                                    </div>

                                                    <!-- <button type="button" class="btn btn-success btn-sm w-sm waves-effect m-t-10 waves-light">Follow</button>
                                                    <button type="button" class="btn btn-danger btn-sm w-sm waves-effect m-t-10 waves-light">Message</button> -->

                                                    <!-- <p class="text-muted font-13 m-t-20">
                                                        Hi I'm Johnathn Deo,has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type.
                                                    </p> -->

                                                    <hr/>

                                                    <div class="text-left">
                                                        <p class="text-muted font-13"><strong>Full Name :</strong> <span class="m-l-15"><?php if(!empty($editRecord)) echo $editRecord[0]['first_name']; ?>  <?php if(!empty($editRecord)) echo $editRecord[0]['last_name']; ?></span></p>

                                                        <p class="text-muted font-13"><strong>Mobile :</strong><span class="m-l-15"><?php if(!empty($editRecord)) echo $editRecord[0]['mobile_primary']; ?></span></p>

                                                        <p class="text-muted font-13"><strong>Email :</strong> <span class="m-l-15"><?php if(!empty($editRecord)) echo $editRecord[0]['email']; ?></span></p>
                                                        <p class="text-muted font-13"><strong>Unique code :</strong> <span class="m-l-15"><?php if(!empty($editRecord)) echo $editRecord[0]['unique_code']; ?></span></p>

                                                        <p class="text-muted font-13"><strong>Location :</strong> <span class="m-l-15"><?php if(!empty($editRecord)) echo $editRecord[0]['address']; ?></span></p>
                                                        <p class="text-muted font-13"><strong>Member since :</strong> <span class="m-l-15"><?php if(!empty($editRecord[0]['join_date'])) echo date('M d,Y',strtotime($editRecord[0]['join_date']));?></span></p>
                                                         <p class="text-muted font-13"><strong>Renewal Date :</strong> <span class="m-l-15"><?php if(!empty($editRecord[0]['expire_date'])) echo date('M d,Y',strtotime($editRecord[0]['expire_date'])); ?></span></p>
                                                         <p class="text-muted font-13"><strong>Ratings:</strong> <span class="m-l-15"><?php if(!empty($editRecord)) echo $editRecord[0]['ratings']; ?></span></p>
                                                         <p class="text-muted font-13"><strong>Designation:</strong> <span class="m-l-15"><?php if(!empty($editRecord)) echo $editRecord[0]['role_type']; ?></span></p>
                                                         <p class="text-muted font-13"><strong>Partnership Level:</strong> <span class="m-l-15"><?php if(!empty($editRecord[0]['chapter_designation'])) echo $editRecord[0]['chapter_designation'];else echo $editRecord[0]['designation']; ?></span></p>
                                                         <?php if(!empty($my_chapter)) { ?>
                                                         <p class="text-muted font-13"><strong>My Chapter :</strong> <span class="m-l-15"><?php if(!empty($my_chapter)) echo $my_chapter[0]['chapter_name']; ?></span></p>
                                                     <?php } ?>
                                                     <?php if(!empty($team_chapter)) {
                                                        echo 'Team Chapter';
                                                     foreach ($team_chapter as $row) {
                                                          
                                                       ?>
                                                         <p class="text-muted font-13"><strong><?=!empty($row['user_name'])?$row['user_name']:''?> :</strong> <span class="m-l-15"><?=!empty($row['chapter_name'])?$row['chapter_name']:''?></span></p>
                                                     <?php } } ?>
                                                    </div>

                                                    <!-- <ul class="social-links list-inline m-t-30">
                                                        <li>
                                                            <a title="" data-placement="top" data-toggle="tooltip" class="tooltips" href="" data-original-title="Facebook"><i class="fa fa-facebook"></i></a>
                                                        </li>
                                                        <li>
                                                            <a title="" data-placement="top" data-toggle="tooltip" class="tooltips" href="" data-original-title="Twitter"><i class="fa fa-twitter"></i></a>
                                                        </li>
                                                        <li>
                                                            <a title="" data-placement="top" data-toggle="tooltip" class="tooltips" href="" data-original-title="Skype"><i class="fa fa-skype"></i></a>
                                                        </li>
                                                    </ul> -->

                                                </div>

                                            </div> <!-- end card-box -->

                                        </div> <!-- end col -->

                                        <div class="col-md-8 col-lg-9">
                                            <h4>My income</h4>

                                            <div class="row m-t-20">
                                               
                                                <div class="col-md-3 col-sm-6 text-center">
                                                    <div class="p-t-10">
                                                        <input data-plugin="knob" data-width="120" data-height="120" data-linecap=round
                                                               data-fgColor="#2abfcc" value="<?=!empty($user_income[0]['member_percentage'])?$user_income[0]['member_percentage']:'0'?>" data-skin="tron" data-angleOffset="180"
                                                               data-readOnly=true data-thickness=".1"/>
                                                        <h6 class="text-muted m-t-10">Partner Percentage</h6>
                                                    </div>
                                                </div><!-- end col-->

                                                <div class="col-md-3 col-sm-6 text-center">
                                                    <div class="p-t-10">
                                                        <input data-plugin="knob" data-width="120" data-height="120" data-linecap=round
                                                               data-fgColor="#2abfcc" value="<?=!empty($user_income[0]['bonus_percentage'])?$user_income[0]['bonus_percentage']:'0'?>" data-skin="tron" data-angleOffset="180"
                                                               data-readOnly=true data-thickness=".1"/>
                                                        <h6 class="text-muted m-t-10">Bonus Percentage</h6>
                                                    </div>
                                                </div><!-- end col-->

                                                <div class="col-md-3 col-sm-6 text-center">
                                                    <div class="p-t-10">
                                                        <input data-plugin="knob" data-width="120" data-height="120" data-linecap=round
                                                               data-fgColor="#2abfcc" value="<?=!empty($user_income[0]['increase_percentage'])?$user_income[0]['increase_percentage']:'0'?>" data-skin="tron" data-angleOffset="180"
                                                               data-readOnly=true data-thickness=".1"/>
                                                        <h6 class="text-muted m-t-10">Point Percentage</h6>
                                                    </div>
                                                </div><!-- end col-->

                                            </div> <!-- end row -->

                                            <hr/>
                                            <h4>My Wallet</h4>
                                            <div class="row m-t-20">
                                                  <div class="col-md-3 col-sm-6 text-center">
                                                    <div class="p-t-10">
                                                        <input class="int-class" class="int-class" data-width="120" data-height="120" data-linecap=round
                                                               data-fgColor="#2abfcc" value="<?=!empty($user_income[0]['my_points'])?$user_income[0]['my_points']:'0'?>" data-skin="tron" data-angleOffset="180"
                                                               data-readOnly=true data-thickness=".1"/>
                                                        <h6 class="text-muted m-t-10">My Points</h6>
                                                    </div>
                                                </div><!-- end col-->
                                                <div class="col-md-3 col-sm-6 text-center">
                                                    <div class="p-t-10">
                                                        <input class="int-class"  data-width="120" data-height="120" data-linecap=round
                                                               data-fgColor="#2abfcc" value="<?=!empty($user_income[0]['total_income'])?$user_income[0]['total_income']:'0'?>" data-skin="tron" data-angleOffset="180"
                                                               data-readOnly=true data-thickness=".1"/>
                                                        <h6 class="text-muted m-t-10">Total Earnings</h6>
                                                    </div>
                                                </div><!-- end col-->

                                                <div class="col-md-3 col-sm-6 text-center">
                                                    <div class="p-t-10">
                                                        <input class="int-class"  data-width="120" data-height="120" data-linecap=round
                                                               data-fgColor="#2abfcc" value="<?=!empty($user_income[0]['paid_amount'])?$user_income[0]['paid_amount']:'0'?>" data-skin="tron" data-angleOffset="180"
                                                               data-readOnly=true data-thickness=".1"/>
                                                        <h6 class="text-muted m-t-10">Received Earnings</h6>
                                                    </div>
                                                </div><!-- end col-->

                                                <div class="col-md-3 col-sm-6 text-center">
                                                    <div class="p-t-10">
                                                        <input class="int-class"  data-width="120" data-height="120" data-linecap=round
                                                               data-fgColor="#2abfcc" value="<?=(!empty($user_income[0]['total_income'])?$user_income[0]['total_income']:'0')-(!empty($user_income[0]['paid_amount'])?$user_income[0]['paid_amount']:'0')?>" data-skin="tron" data-angleOffset="180"
                                                               data-readOnly=true data-thickness=".1"/>
                                                        <h6 class="text-muted m-t-10">Yet To Receive</h6>
                                                    </div>
                                                </div><!-- end col-->

                                               

                                            </div> <!-- end row -->
                                            <hr/>
                                          <?php /*  <h4>User Activities</h4>
                                            <div class="row m-t-20">
                                                 
                                                <div class="col-md-3 col-sm-6 text-center">
                                                    <div class="p-t-10">
                                                        <input class="int-class" data-width="120" data-height="120" data-linecap=round
                                                               data-fgColor="#2abfcc" value="<?=!empty($referral_given_amount[0]['amount'])?$referral_given_amount[0]['amount']:'0'?>" data-skin="tron" data-angleOffset="180"
                                                               data-readOnly=true data-thickness=".1"/>
                                                        <h6 class="text-muted m-t-10">Referrals - Given </h6>
                                                    </div>
                                                </div><!-- end col-->

                                                <div class="col-md-3 col-sm-6 text-center">
                                                    <div class="p-t-10">
                                                        <input class="int-class" data-width="120" data-height="120" data-linecap=round
                                                               data-fgColor="#2abfcc" value="<?=!empty($referral_received_amount[0]['amount'])?$referral_received_amount[0]['amount']:'0'?>" data-skin="tron" data-angleOffset="180"
                                                               data-readOnly=true data-thickness=".1"/>
                                                        <h6 class="text-muted m-t-10">Referrals -  Received</h6>
                                                    </div>
                                                </div><!-- end col-->

                                                <div class="col-md-3 col-sm-6 text-center">
                                                    <div class="p-t-10">
                                                        <input class="int-class" data-width="120" data-height="120" data-linecap=round
                                                               data-fgColor="#2abfcc" value="<?=!empty($business_given_amount[0]['amount'])?$business_given_amount[0]['amount']:'0'?>" data-skin="tron" data-angleOffset="180"
                                                               data-readOnly=true data-thickness=".1"/>
                                                        <h6 class="text-muted m-t-10">Business - Given</h6>
                                                    </div>
                                                </div><!-- end col-->
                                                <div class="col-md-3 col-sm-6 text-center">
                                                    <div class="p-t-10">
                                                        <input class="int-class" data-width="120" data-height="120" data-linecap=round
                                                               data-fgColor="#2abfcc" value="<?=!empty($business_received_amount[0]['amount'])?$business_received_amount[0]['amount']:'0'?>" data-skin="tron" data-angleOffset="180"
                                                               data-readOnly=true data-thickness=".1"/>
                                                        <h6 class="text-muted m-t-10">Business - Received</h6>
                                                    </div>
                                                </div><!-- end col-->
                                                <div class="col-md-3 col-sm-6 text-center">
                                                    <div class="p-t-10">
                                                        <input class="int-class" data-width="120" data-height="120" data-linecap=round
                                                               data-fgColor="#2abfcc" value="<?=!empty($eye_to_eye[0]['total'])?$eye_to_eye[0]['total']:'0'?>" data-skin="tron" data-angleOffset="180"
                                                               data-readOnly=true data-thickness=".1"/>
                                                        <h6 class="text-muted m-t-10">Eye To Eye</h6>
                                                    </div>
                                                </div><!-- end col-->
                                                <div class="col-md-3 col-sm-6 text-center">
                                                    <div class="p-t-10">
                                                        <input class="int-class" data-width="120" data-height="120" data-linecap=round
                                                               data-fgColor="#2abfcc" value="<?=!empty($visitor_count[0]['total'])?$visitor_count[0]['total']:'0'?>" data-skin="tron" data-angleOffset="180"
                                                               data-readOnly=true data-thickness=".1"/>
                                                        <h6 class="text-muted m-t-10">Visitors</h6>
                                                    </div>
                                                </div><!-- end col-->

                                               

                                            </div> <!-- end row --> */ ?>
                                            <div class="row">
                            <div class="col-md-12">
                                <div class="card-box">
                                    <h4>User Activities</h4>

                                    <ul class="nav nav-tabs user_ativities">
                                        <li class="active">
                                            <a href="#home" data-toggle="tab" aria-expanded="false">
                                                <span class="visible-xs"><i class="fa fa-home"></i></span>
                                                <span class="hidden-xs">Last Week</span>
                                            </a>
                                        </li>
                                        <li >
                                            <a href="#profile" data-toggle="tab" aria-expanded="true">
                                                <span class="visible-xs"><i class="fa fa-user"></i></span>
                                                <span class="hidden-xs">Last Month</span>
                                            </a>
                                        </li>
                                        <li class="">
                                            <a href="#messages" data-toggle="tab" aria-expanded="false">
                                                <span class="visible-xs"><i class="fa fa-envelope-o"></i></span>
                                                <span class="hidden-xs">3 Months</span>
                                            </a>
                                        </li>
                                        <li class="">
                                            <a href="#settings" data-toggle="tab" aria-expanded="false">
                                                <span class="visible-xs"><i class="fa fa-cog"></i></span>
                                                <span class="hidden-xs">Lifetime</span>
                                            </a>
                                        </li>
                                    </ul>
                                    <div class="tab-content">
                                        <div class="tab-pane active" id="home">
                                            <p>
                                                <table class="activities">
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <div class="title-head">Referrals</div>
                                                        </td>
                                                        <td>
                                                            <div class="given">
                                                            Given
                                                            </div>
                                                            <div class="count-given">
                                                            <?=!empty($week_referral_given)?$week_referral_given:'0'?>
                                                            </div>
                                                        </td>
                                                         <td>
                                                            <div class="given">Received</div>
                                                            <div class="count-given"><?=!empty($week_referral_received)?$week_referral_received:'0'?></div>
                                                        </td>
                                                        
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="title-head">Business</div>
                                                        </td>
                                                        <td>
                                                            <div class="given">Given
                                                            </div>
                                                            <div class="count-given"><?=!empty($week_business_given)?$week_business_given:'0'?></div>
                                                        </td>
                                                         <td>
                                                            <div class="given">Received</div>
                                                            <div class="count-given"><?=!empty($week_business_received)?$week_business_received:'0'?></div>
                                                        </td>
                                                        
                                                    </tr>
                                                     <tr>
                                                        <td>
                                                            <div class="title-head">Other Statistics</div>
                                                        </td>
                                                        <td>
                                                            <div class="given">Eye to Eye
                                                            </div>
                                                            <div class="count-given"><?=!empty($week_eyetoeye)?$week_eyetoeye:'0'?></div>
                                                        </td>
                                                         <td>
                                                            <div class="given">Visitors</div>
                                                            <div class="count-given"><?=!empty($week_visitors)?$week_visitors:'0'?></div>
                                                        </td>
                                                        
                                                    </tr>
                                                     <tr>
                                                        <td>
                                                            <div class="title-head">Earning</div>
                                                        </td>
                                                        <td>
                                                            <div class="given">Income
                                                            </div>
                                                            <div class="count-given"><?=!empty($week_total_earning)?'₹'.$week_total_earning:'0'?></div>
                                                        </td>
                                                         <td>
                                                            <div class="given">Points</div>
                                                            <div class="count-given"><?=!empty($week_total_point)?$week_total_point:'0'?></div>
                                                        </td>
                                                        <td>
                                                            <div class="given">Wallet</div>
                                                            <div class="count-given"><?=!empty($week_total_wallet)?$week_total_wallet:'0'?></div>
                                                        </td>
                                                        
                                                    </tr>
                                                    
                                                </tbody>
                                            </table>
                                        </p>
                                        </div>
                                        <div class="tab-pane" id="profile">
                                            <p>
                                            <table class="activities">
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <div class="title-head">Referrals</div>
                                                        </td>
                                                        <td>
                                                            <div class="given">
                                                            Given
                                                            </div>
                                                            <div class="count-given">
                                                            <?=!empty($onemonth_referral_given)?$onemonth_referral_given:'0'?>
                                                            </div>
                                                        </td>
                                                         <td>
                                                            <div class="given">Received</div>
                                                            <div class="count-given"><?=!empty($onemonth_referral_received)?$onemonth_referral_received:'0'?></div>
                                                        </td>
                                                        
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="title-head">Business</div>
                                                        </td>
                                                        <td>
                                                            <div class="given">Given
                                                            </div>
                                                            <div class="count-given"><?=!empty($onemonth_business_given)?$onemonth_business_given:'0'?></div>
                                                        </td>
                                                         <td>
                                                            <div class="given">Received</div>
                                                            <div class="count-given"><?=!empty($onemonth_business_received)?$onemonth_business_received:'0'?></div>
                                                        </td>
                                                        
                                                    </tr>
                                                     <tr>
                                                        <td>
                                                            <div class="title-head">Other Statistics</div>
                                                        </td>
                                                        <td>
                                                            <div class="given">Eye to Eye
                                                            </div>
                                                            <div class="count-given"><?=!empty($onemonth_eyetoeye)?$onemonth_eyetoeye:'0'?></div>
                                                        </td>
                                                         <td>
                                                            <div class="given">Visitors</div>
                                                            <div class="count-given"><?=!empty($onemonth_visitors)?$onemonth_visitors:'0'?></div>
                                                        </td>
                                                        
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="title-head">Earning</div>
                                                        </td>
                                                        <td>
                                                            <div class="given">Income
                                                            </div>
                                                            <div class="count-given"><?=!empty($onemonth_total_earning)?'₹'.$onemonth_total_earning:'0'?></div>
                                                        </td>
                                                         <td>
                                                            <div class="given">Points</div>
                                                            <div class="count-given"><?=!empty($onemonth_total_point)?$onemonth_total_point:'0'?></div>
                                                        </td>
                                                        <td>
                                                            <div class="given">Wallet</div>
                                                            <div class="count-given"><?=!empty($onemonth_total_wallet)?$onemonth_total_wallet:'0'?></div>
                                                        </td>
                                                        
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </p>
                                        </div>
                                        <div class="tab-pane" id="messages">
                                            <p><table class="activities">
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <div class="title-head">Referrals</div>
                                                        </td>
                                                        <td>
                                                            <div class="given">
                                                            Given
                                                            </div>
                                                            <div class="count-given">
                                                            <?=!empty($threemonth_referral_given)?$threemonth_referral_given:'0'?>
                                                            </div>
                                                        </td>
                                                         <td>
                                                            <div class="given">Received</div>
                                                            <div class="count-given"><?=!empty($threemonth_referral_received)?$threemonth_referral_received:'0'?></div>
                                                        </td>
                                                        
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="title-head">Business</div>
                                                        </td>
                                                        <td>
                                                            <div class="given">Given
                                                            </div>
                                                            <div class="count-given"><?=!empty($threemonth_business_given)?$threemonth_business_given:'0'?></div>
                                                        </td>
                                                         <td>
                                                            <div class="given">Received</div>
                                                            <div class="count-given"><?=!empty($threemonth_business_received)?$threemonth_business_received:'0'?></div>
                                                        </td>
                                                        
                                                    </tr>
                                                     <tr>
                                                        <td>
                                                            <div class="title-head">Other Statistics</div>
                                                        </td>
                                                        <td>
                                                            <div class="given">Eye to Eye
                                                            </div>
                                                            <div class="count-given"><?=!empty($threemonth_eyetoeye)?$threemonth_eyetoeye:'0'?></div>
                                                        </td>
                                                         <td>
                                                            <div class="given">Visitors</div>
                                                            <div class="count-given"><?=!empty($threemonth_visitors)?$threemonth_visitors:'0'?></div>
                                                        </td>
                                                        
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="title-head">Earning</div>
                                                        </td>
                                                        <td>
                                                            <div class="given">Income
                                                            </div>
                                                            <div class="count-given"><?=!empty($threemonth_total_earning)?'₹'.$threemonth_total_earning:'0'?></div>
                                                        </td>
                                                         <td>
                                                            <div class="given">Points</div>
                                                            <div class="count-given"><?=!empty($threemonth_total_point)?$threemonth_total_point:'0'?></div>
                                                        </td>
                                                        <td>
                                                            <div class="given">Wallet</div>
                                                            <div class="count-given"><?=!empty($threemonth_total_wallet)?$threemonth_total_wallet:'0'?></div>
                                                        </td>
                                                        
                                                    </tr>
                                                </tbody>
                                            </table></p>
                                        </div>
                                        <div class="tab-pane" id="settings">
                                            <p><table class="activities">
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <div class="title-head">Referrals</div>
                                                        </td>
                                                        <td>
                                                            <div class="given">
                                                            Given
                                                            </div>
                                                            <div class="count-given">
                                                            <?=!empty($lifetime_referral_given)?$lifetime_referral_given:'0'?>
                                                            </div>
                                                        </td>
                                                         <td>
                                                            <div class="given">Received</div>
                                                            <div class="count-given"><?=!empty($lifetime_referral_received)?$lifetime_referral_received:'0'?></div>
                                                        </td>
                                                        
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="title-head">Business</div>
                                                        </td>
                                                        <td>
                                                            <div class="given">Given
                                                            </div>
                                                            <div class="count-given"><?=!empty($lifetime_business_given)?$lifetime_business_given:'0'?></div>
                                                        </td>
                                                         <td>
                                                            <div class="given">Received</div>
                                                            <div class="count-given"><?=!empty($lifetime_business_received)?$lifetime_business_received:'0'?></div>
                                                        </td>
                                                        
                                                    </tr>
                                                     <tr>
                                                        <td>
                                                            <div class="title-head">Other Statistics</div>
                                                        </td>
                                                        <td>
                                                            <div class="given">Eye to Eye
                                                            </div>
                                                            <div class="count-given"><?=!empty($lifetime_eyetoeye)?$lifetime_eyetoeye:'0'?></div>
                                                        </td>
                                                         <td>
                                                            <div class="given">Visitors</div>
                                                            <div class="count-given"><?=!empty($lifetime_visitors)?$lifetime_visitors:'0'?></div>
                                                        </td>
                                                        
                                                    </tr>
                                                     <tr>
                                                        <td>
                                                            <div class="title-head">Earning</div>
                                                        </td>
                                                        <td>
                                                            <div class="given">Income
                                                            </div>
                                                            <div class="count-given"><?=!empty($lifetime_total_earning)?'₹'.$lifetime_total_earning:'0'?></div>
                                                        </td>
                                                         <td>
                                                            <div class="given">Points</div>
                                                            <div class="count-given"><?=!empty($lifetime_total_point)?$lifetime_total_point:'0'?></div>
                                                        </td>
                                                        <td>
                                                            <div class="given">Wallet</div>
                                                            <div class="count-given"><?=!empty($lifetime_total_wallet)?$lifetime_total_wallet:'0'?></div>
                                                        </td>
                                                        
                                                    </tr>
                                                </tbody>
                                            </table></p>
                                        </div>
                                    </div>
                                </div>
                            </div> <!-- end col -->

                        </div>
                        <!-- end row -->
                                        </div>

                                        <!-- end col -->

                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End row -->



                    </div> <!-- container -->

                </div> <!-- content -->

                <footer class="footer text-right">
                   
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
                        <div class="col-xs-8">
                            <h5 class="m-0">Notifications</h5>
                            <p class="text-muted m-b-0"><small>Do you need them?</small></p>
                        </div>
                        <div class="col-xs-4 text-right">
                            <input type="checkbox" checked data-plugin="switchery" data-color="#7fc1fc" data-size="small"/>
                        </div>
                    </div>

                    <div class="row m-t-20">
                        <div class="col-xs-8">
                            <h5 class="m-0">API Access</h5>
                            <p class="m-b-0 text-muted"><small>Enable/Disable access</small></p>
                        </div>
                        <div class="col-xs-4 text-right">
                            <input type="checkbox" checked data-plugin="switchery" data-color="#7fc1fc" data-size="small"/>
                        </div>
                    </div>

                    <div class="row m-t-20">
                        <div class="col-xs-8">
                            <h5 class="m-0">Auto Updates</h5>
                            <p class="m-b-0 text-muted"><small>Keep up to date</small></p>
                        </div>
                        <div class="col-xs-4 text-right">
                            <input type="checkbox" checked data-plugin="switchery" data-color="#7fc1fc" data-size="small"/>
                        </div>
                    </div>

                    <div class="row m-t-20">
                        <div class="col-xs-8">
                            <h5 class="m-0">Online Status</h5>
                            <p class="m-b-0 text-muted"><small>Show your status to all</small></p>
                        </div>
                        <div class="col-xs-4 text-right">
                            <input type="checkbox" checked data-plugin="switchery" data-color="#7fc1fc" data-size="small"/>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Right-bar -->

            <script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>jquery-knob/jquery.knob.js"></script>
            <script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>jquery-knob/jquery.core.js"></script>
