<?php /// echo $profile_header;

echo view('front/user/profile_header');
//prd($user_data);

?>
<style>
h3.h4 {
    color: #000 !important;
}
</style>

        <!-- Page Wrapper Start -->
        <section class="page--wrapper pt--80 pb--20">
            <div class="container">
                <div class="row">
                    <!-- Main Content Start -->
                    <div class="main--content col-md-12 pb--60" data-trigger="stickyScroll">
                        <div class="main--content-inner drop--shadow">
                            <!-- Content Nav Start -->
                            <div class="content--nav pb--30">
                                <?php echo view('front/profile/profile_menu');?>
                            </div>
                            <!-- Content Nav End -->

                           <!-- Profile Details Start -->
                           <div class="profile--details fs--14">
                                <!-- Profile Item Start -->
                                <div class="profile--item">
                                    <div class="profile--heading">
                                        <h3 class="h4 fw--700">
                                            <span class="mr--4">About Me</span>
                                            <i class="ml--10 text-primary fa fa-caret-right"></i>
                                        </h3>
                                    </div>

                                    <div class="profile--info">
                                    <table class="table">
                                            <tr>
                                                <th class="fw--700 text-darkest">Full Name</th>
                                                <td width="70%"><a href="#" class="btn-link"><?php echo !empty($user_data[0]['first_name'])?$user_data[0]['first_name']." ".$user_data[0]['last_name']:'';?></a></td>
                                            </tr>
                                            <tr>
                                                <th class="fw--700 text-darkest">Role</th>
                                                <td><?php echo !empty($user_data[0]['role'])?$user_data[0]['role']:'';?></td>
                                            </tr>
                                            <?php
                                                if(!empty($user_data[0]['role_type']) && ($user_data[0]['role_type'] == 3 || 4 || 5 || 6 || 7))
                                                {
                                                    ?>
                                                    <tr>
                                                        <th class="fw--700 text-darkest">Chapter Name</th>
                                                        <td><?php echo !empty($user_data[0]['chapter_name'])?$user_data[0]['chapter_name']:'';
                                                }?></td>
                                                    </tr>
                                            <?php
                                                if(!empty($user_data[0]['role_type']) && ($user_data[0]['role_type'] == 5 || 6 || 7))
                                                {
                                                    ?>
                                                    <tr>
                                                        <th class="fw--700 text-darkest">Forum Name</th>
                                                        <td><?php echo !empty($user_data[0]['forum_name'])?$user_data[0]['forum_name']:'';
                                                ?></td>
                                                    </tr>
                                                    <?php
                                                }
                                            ?>
                                            
                                        </table>
                                    </div>
                                </div>
                                <!-- Profile Item End -->

                              

                                <!-- Profile Item Start -->
                                <div class="profile--item">
                                    <div class="profile--heading">
                                        <h3 class="h4 fw--700">
                                            <span class="mr--4">Contact</span>
                                            <i class="ml--10 text-primary fa fa-caret-right"></i>
                                        </h3>
                                    </div>

                                    <div class="profile--info">
                                        <table class="table">
                                            <tr>
                                                <th class="fw--700 text-darkest">Phone</th>
                                                <td><a href="tel:+16105598246"><?php echo !empty($user_data[0]['mobile_primary'])?$user_data[0]['mobile_primary']:'';?></a></td>
                                            </tr>
                                            <tr>
                                                <th class="fw--700 text-darkest">E-mail</th>
                                                <td><a href="mailto:demo@fakemail.com"><?php echo !empty($user_data[0]['email'])?$user_data[0]['email']:'';?></a></td>
                                            </tr>
                                            <tr>
                                                <th class="fw--700 text-darkest">Website</th>
                                                <td><a href="#"><?php echo !empty($user_data[0]['website'])?$user_data[0]['website']:'';?></a></td>
                                            </tr>
                                            <tr>
                                                <th class="fw--700 text-darkest">Address</th>
                                                <td><?php
                                                $address = "";
                                                if(!empty($user_data[0]['address']))
                                                {
                                                    $address = $user_data[0]['address'];
                                                }
                                                
                                                echo $address;?></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                                <!-- Profile Item End -->
                            </div>
                            <!-- Profile Details End -->

                           
                        </div>

                        
                    </div>
                    <!-- Main Content End -->

                   
                </div>
            </div>
        </section>
        <!-- Page Wrapper End -->