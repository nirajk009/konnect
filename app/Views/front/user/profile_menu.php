<?php
  //  echo $active_menu; // exit;

 $active_menu =  $this->uri->segment(2);
?>
<ul class="nav ff--primary fs--14 fw--500 bg-lighter">
    <li <?php  if($active_menu=='dashboard'){echo 'class="active"';}?>><a href="<?php echo base_url('user/dashboard');?>">Profile</a></li>
    <li <?php  if($active_menu=='business'){echo 'class="active"';}?>><a href="<?php echo base_url('user/business');?>">Business</a></li>
    <li <?php  if($active_menu=='products'){echo 'class="active"';}?>><a href="<?php echo base_url('user/products');?>">Products</a></li>
    <li <?php  if($active_menu=='social-media'){echo 'class="active"';}?>><a href="<?php echo base_url('user/social-media');?>">Social Media</a></li>
    <li <?php  if($active_menu==('change-password')){echo 'class="active"';}?>><a href="<?php echo base_url('user/change-password');?>">Change Password</a></li>
    <li <?php  if($active_menu==('header_image')){echo 'class="active"';}?>><a href="<?php echo base_url('user/header_image');?>">Header Image</a></li>
</ul>