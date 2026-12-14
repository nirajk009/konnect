<?php
  //  echo $active_menu; // exit;
  //$user_data = $this->session->userdata('user_session');

  if(!empty($user_data[0]['website_slug']))
  {
 $active_menu =  $this->uri->segment(3);

?>
<ul class="nav ff--primary fs--14 fw--500 bg-lighter">
    <li <?php  if($active_menu=='products'){echo 'class="active"';}?>><a href="<?php echo base_url('preview/'.$user_data[0]['website_slug'].'/products');?>">Products</a></li>
    <li <?php  if($active_menu=='business'){echo 'class="active"';}?>><a href="<?php echo base_url('preview/'.$user_data[0]['website_slug'].'/business');?>">Business</a></li>
    <li <?php  if($active_menu=='profile'){echo 'class="active"';}?>><a href="<?php echo base_url('preview/'.$user_data[0]['website_slug'].'/profile');?>">Contact us</a></li>
    
</ul>
  <?php }
  else{

    $active_menu =  $this->uri->segment(2);
?>
<ul class="nav ff--primary fs--14 fw--500 bg-lighter">
    <li <?php  if($active_menu=='products'){echo 'class="active"';}?>><a href="<?php echo base_url('preview/products/').$user_data[0]['id'];?>">Products</a></li>
    <li <?php  if($active_menu=='business'){echo 'class="active"';}?>><a href="<?php echo base_url('preview/business/').$user_data[0]['id'];?>">Business</a></li>
    <li <?php  if($active_menu=='profile'){echo 'class="active"';}?>><a href="<?php echo base_url('preview/profile/').$user_data[0]['id'];?>">Contact us</a></li>
    
</ul>
 <?php } ?>