<?php
    $uri_segment = $this->uri->segment(2);

    $condition = "id =".$this->admin_session["id"];
    $role = $this->Common_function_model->getmultiple_tables_records("login_master",array("role_type"),"","","",$condition);
    
   // prd($this);
?>
            <!-- ========== Left Sidebar Start ========== -->
<div class="left side-menu">
    <div class="sidebar-inner slimscrollleft">
      <!--- Sidemenu -->
        <div id="sidebar-menu">
          
			    <ul>
            <?php if(!empty($this->dashboard['list_module']) && $this->dashboard['list_module'] == 1){ ?>
    			      <li>
                    <a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>" class="waves-effect <?php if($uri_segment == 'dashboard') echo 'active'; ?>"><i class="fas fa-tachometer-alt left-menu"></i><span> Dashboard </span></a>
                </li>
            <?php } ?>

            <?php if(!empty($this->user_module['list_module']) && $this->user_module['list_module'] == 1){ ?>
                <li>
                    <a href="<?php echo $this->config->item('admin_base_url').'user_management'; ?>" class="waves-effect <?php if($uri_segment == 'user_management') echo 'active'; ?>"><i class=" fas fa-user left-menu"></i><span> User Management </span></a>
                </li>
            <?php } ?>
					 
            <?php
           // echo $this->business_pages['list_module']; exit;
            if(!empty($this->business_pages['list_module']) && $this->business_pages['list_module'] == 1){ ?>
      					<li>
                    <a href="<?php echo $this->config->item('admin_base_url').'user_business_management'; ?>" class="waves-effect <?php if($uri_segment == 'user_business_management') echo 'active'; ?>"><i class="fas fa-briefcase left-menu"></i><span> User Business  Management </span></a>
                </li>
            <?php } ?>

            <?php if(!empty($this->user_module['list_module']) && $this->user_module['list_module'] == 1){ ?>
      					<li class="hidden">
                    <a href="<?php echo $this->config->item('admin_base_url').'user_business_products_management'; ?>" class="waves-effect <?php if($uri_segment == 'user_business_products_management') echo 'active'; ?>"><i class="fas fa-balance-scale left-menu"></i><span> Business Products </span></a>
                </li>
            <?php } ?>

            <?php if(!empty($this->meetings['list_module']) && $this->meetings['list_module'] == 1){ ?>
    		        <li>
                  <a href="<?php echo $this->config->item('admin_base_url').'meeting_management'; ?>" class="waves-effect <?php if($uri_segment == 'meeting_management') echo 'active'; ?>"><i class="fa fa-list-alt left-menu"></i><span>Meeting Management</span></a>
                </li>
            <?php } ?>

            <?php if(!empty($this->visitors['list_module']) && $this->visitors['list_module'] == 1){ ?>
    		        <li>
                  <a href="<?php echo $this->config->item('admin_base_url').'visitors'; ?>" class="waves-effect <?php if($uri_segment == 'visitors') echo 'active'; ?>"><i class="fa fa-list-alt left-menu"></i><span>Visitors</span></a>
                </li>
            <?php } ?>

            <?php if(!empty($this->business_transaction['list_module']) && $this->business_transaction['list_module'] == 1){ ?>
                <li>
                    <a href="<?php echo $this->config->item('admin_base_url').'business_transaction'; ?>" class="waves-effect <?php if($uri_segment == 'business_transaction') echo 'active'; ?>"><i class="fas fa-money-check left-menu"></i><span>Business Transaction</span></a>
                </li>
            <?php } ?>
		        
            <?php if(!empty($this->business_transaction['list_module']) && $this->business_transaction['list_module'] == 1){ ?>
    		        <li>
                  <a href="<?php echo $this->config->item('admin_base_url').'business_eyetoeye_management'; ?>" class="waves-effect <?php if($uri_segment == 'business_eyetoeye_management') echo 'active'; ?>"><i class="fa fa-list-alt left-menu"></i><span>Business Eye To Eye Management</span></a>
                </li>	
            <?php } ?>

            <?php if($role[0]['role_type'] == 1 || $role[0]['role_type'] == 2){ ?>
               <!--  <li>
                  <a href="<?php echo $this->config->item('admin_base_url').'announcement_management'; ?>" class="waves-effect <?php if($uri_segment == 'announcement_management') echo 'active'; ?>"><i class="fa fa-list-alt left-menu"></i><span>Announcement</span></a>
                </li>  -->
            <?php } ?>	
            <?php if(!empty($this->user_income_redemption['list_module']) && $this->user_income_redemption['list_module'] == 1){ ?>
            
                <li>
                  <a href="<?php echo $this->config->item('admin_base_url').'user_income_redemption_management'; ?>" class="waves-effect <?php if($uri_segment == 'user_income_redemption_management') echo 'active'; ?>"><i class="fa fa-list-alt left-menu"></i><span>User Income Redemption Management</span></a>
                </li> 
                 <?php } ?>  
                  <?php if(!empty($this->user_renewal_management['list_module']) && $this->user_renewal_management['list_module'] == 1){ ?>
                 <li>
                  <a href="<?php echo $this->config->item('admin_base_url').'user_renewal_management'; ?>" class="waves-effect <?php if($uri_segment == 'user_renewal_management') echo 'active'; ?>"><i class="fa fa-list-alt left-menu"></i><span><?=$this->lang->line('user_renewwal')?></span></a>
                </li> 
            <?php } ?>      
          </ul>
        </div>
        <!-- Sidebar -->
        <div class="clearfix"></div>
        <!--
          <div class="help-box">
              <h5 class="text-muted m-t-0">For Help ?</h5>
              <p class=""><span class="text-custom">Email:</span> <br/> support@support.com</p>
              <p class="m-b-0"><span class="text-custom">Call:</span> <br/> (+123) 123 456 789</p>
          </div>
        -->
    </div>
    <!-- Sidebar -left -->
</div>
<!-- Left Sidebar End -->