<?php
  //  echo $active_menu; // exit;
  //$user_data = $this->session->userdata('user_session');
 $active_menu =  $this->uri->segment(2);
?>
<ul class="nav ff--primary fs--14 fw--500 bg-lighter">
    <li <?php  if($active_menu=='products'){echo 'class="active"';}?>><a href="<?php echo base_url('preview/products/').$user_data[0]['id'];?>">Products</a></li>
    <li <?php  if($active_menu=='business'){echo 'class="active"';}?>><a href="<?php echo base_url('preview/business/').$user_data[0]['id'];?>">Business</a></li>
    <li <?php  if($active_menu=='profile'){echo 'class="active"';}?>><a href="<?php echo base_url('preview/profile/').$user_data[0]['id'];?>">Contact us</a></li>
    
</ul>