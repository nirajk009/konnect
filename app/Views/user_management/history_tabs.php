<?php

$uri_segment = $this->uri->segment(3);
//pr($role);
?>

<ul class="nav nav-tabs user_ativities">
     <li >
        <a class="<?php if($uri_segment == 'user_income_history') echo 'active'; ?>" href="<?php echo $this->config->item('admin_base_url').'user_management/user_income_history/'.$this->uri->segment(4); ?>"  aria-expanded="false" style="cursor: pointer;">
           User Income History
        </a>
    </li>
     <li >
        <a class="<?php if($uri_segment == 'user_income_redemtion_history') echo 'active'; ?>" href="<?php echo $this->config->item('admin_base_url').'user_management/user_income_redemtion_history/'.$this->uri->segment(4); ?>"  aria-expanded="false" style="cursor: pointer;">
           User Income Redemption History
        </a>
    </li>
    <li >
        <a class="<?php if($uri_segment == 'user_point_history') echo 'active'; ?>" href="<?php echo $this->config->item('admin_base_url').'user_management/user_point_history/'.$this->uri->segment(4); ?>"  aria-expanded="false" style="cursor: pointer;">
           User Point History
        </a>
    </li>
     <li >
        <a class="<?php if($uri_segment == 'point_redemtion_history') echo 'active'; ?>" href="<?php echo $this->config->item('admin_base_url').'user_management/point_redemtion_history/'.$this->uri->segment(4); ?>"  aria-expanded="false" style="cursor: pointer;">
           User Point Redemtion History
        </a>
    </li>
    <li >
        <a class="<?php if($uri_segment == 'wallat_history') echo 'active'; ?>" href="<?php echo $this->config->item('admin_base_url').'user_management/wallat_history/'.$this->uri->segment(4); ?>"  aria-expanded="false" style="cursor: pointer;">
           Wallet History
        </a>
    </li>
    <li >
        <a class="<?php if($uri_segment == 'my_network') echo 'active'; ?>" href="<?php echo $this->config->item('admin_base_url').'user_management/my_network/'.$this->uri->segment(4); ?>"  aria-expanded="false" style="cursor: pointer;">
           My Network
        </a>
    </li>
   <li >
        <a class="<?php if($uri_segment == 'payment_history') echo 'active'; ?>" href="<?php echo $this->config->item('admin_base_url').'user_management/payment_history/'.$this->uri->segment(4); ?>"  aria-expanded="false" style="cursor: pointer;">
           User Payment History
        </a>
    </li>
</ul>