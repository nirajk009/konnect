<?php //  prd($user_data); exit;?>
<!-- Cover Header Start -->
<div class="cover--header pt--80 text-center" data-bg-img="<?php if(!empty($user_data) && !empty($user_data[0]['header_image'])) echo $this->config->item('user_header_big_url').$user_data[0]['header_image']; else echo $this->config->item('front_img_path').'cover-header-img/bg-01.jpg'; ?>" data-overlay="0.6" data-overlay-color="white">
    <div class="container">
        <div class="cover--avatar online" data-overlay="0.3" data-overlay-color="primary">
            <img src="<?php if(!empty($user_data) && !empty($user_data[0]['business_logo'])) echo $this->config->item('user_business_thumb_url').$user_data[0]['business_logo']; else echo $this->config->item('front_img_path').'cover-header-img/avatar-01.jpg'; ?>" alt="">
        </div>

        <div class="cover--user-name">
            <h2 class="h3 fw--600"><?php echo !empty($user_data[0]['first_name'])?$user_data[0]['first_name']." ".$user_data[0]['last_name']:'';?></h2>
        </div>

        <div class="cover--user-activity">
            <p><i class="fa mr--8 fa-clock-o"></i>
                <?php 
                    
                    echo !empty($user_data[0]['user_role'])?$user_data[0]['user_role']:'';

                    if(!empty($user_data[0]['role_type']) && ($user_data[0]['role_type'] == 3 || 4 || 5 || 6 || 7))
                    {
                        echo !empty($user_data[0]['chapter_name'])?" > ".$user_data[0]['chapter_name']:'';
                    }
                    if(!empty($user_data[0]['role_type']) && ($user_data[0]['role_type'] == 5 || 6 || 7))
                    {
                        echo !empty($user_data[0]['forum_name'])?" > ".$user_data[0]['forum_name']:'';
                    }

                    ?>
             </p>
        </div>

        <div class="cover--user-desc fw--400 fs--18 fstyle--i text-darkest">
            <?php
                 if(!empty($user_data[0]['short_description']))
                    {
                        ?>
                           <p><?php echo $user_data[0]['short_description']; ?></p>
                        <?php
                    }
             ?>
        </div>
    </div>
</div>
<!-- Cover Header End -->