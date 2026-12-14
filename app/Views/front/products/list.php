<?php echo view('front/user/profile_header'); ?>

<script>
    function delete_confirm() {
        var delete_confirm = confirm("Are you sure, you want to delete this record ?");

        if(delete_confirm)
        {
            return true;
        }
        else{
            return false;
            return false;
        }
    }
</script>
        <!-- Page Wrapper Start -->
        <section class="page--wrapper pt--80 pb--20">
            <div class="container">
                <div class="row">
                    <!-- Main Content Start -->
                    <div class="main--content col-md-12 pb--60" data-trigger="stickyScroll">
                        <div class="main--content-inner drop--shadow">
                            <!-- Content Nav Start -->
                            <div class="content--nav pb--30">
                                <?php echo $profile_menu;?>
                            </div>
                            <!-- Content Nav End -->

                            <!-- Filter Nav Start -->
                            <div class="filter--nav pb--60 clearfix">
                                 <!-- Main Sidebar Start -->
                    <div class="main--sidebar col-md-12 pb--60" data-trigger="stickyScroll">
                        <!-- Widget Start -->
                        <div class="widget">
                            

                            <div class="col-xs-10 col-xxs-12">
                            <h2 class="h4 fw--700 widget--title">My Products</h2>
                            </div>
                            <?php
                              //  if(!empty($product_list) && count($product_list)<2){
                            ?>
                            <div class="col-xs-2 col-xxs-12">
                            <div class="action text-uppercase">
                                    <a href="<?php echo base_url('user/add_product');?>" class="btn btn-sm btn-google"><i class="fa mr--8"></i>Add Product</a>                                   
                                </div>
                            </div>
                                <?php // } ?>

                            

                            <!-- Buddy Finder Widget Start -->
                            <div class="buddy-finder--widget">
                                <form action="#">
                                    <div class="row">
                                         <!-- Cart Items Start -->
                            <div class="cart--items pb--60">
                                <form action="#">
                                    <table class="table">
                                        <thead class="ff--primary fs--18 text-black bg-lighter">
                                            <tr>
                                                <th>Photo</th>
                                                <th>Product Name</th>
                                                <th>Category</th>
                                                <th>Business Name</th>
                                                <th>Price</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody class="fs--14 text-darkest">

                                        <?php
                                            if(!empty($product_list))
                                            {
                                                foreach($product_list as $key=>$val)
                                                {
                                                    $photo_name = $val['photo_name'];
                                                    $thumb_dir = $this->config->item('product_pic_thumb_path');

                                                ?>
                                                <tr>
                                                <td data-label="Products">
                                                    <a href="#" data-overlay="0" data-overlay-color="white">
                                                    <img src="<?php 

                                                    $photo_name = $val['photo_name'];
                                                    $thumb_dir = $this->config->item('product_pic_thumb_path');

                                                    if(!empty($photo_name) && file_exists($thumb_dir.$photo_name)) echo $this->config->item('product_pic_thumb_url').$photo_name; else echo $this->config->item('front_img_path').'cover-header-img/bg-01.jpg'; ?>" alt="">
                                                    </a>
                                                </td>
                                                <td data-label="Rate">
                                                    <a href="#" class="btn-link"><?php echo !empty($val['name'])?$val['name']:'';?></a>
                                                </td>
                                                <td data-label="Quantity">
                                                    <p><?php echo !empty($val['category_name'])?$val['category_name']:'';?></p>
                                                </td>
                                                <td data-label="Total Price">
                                                    <div class="product--quantity-wrapper">
                                                        <!-- Product Quantity Start -->
                                                        <div class="product--quantity" data-trigger="spinner">
                                                            <div class="input-group">
                                                            <?php echo !empty($val['business_name'])?$val['business_name']:'';?>
                                                            </div>
                                                        </div>
                                                        <!-- Product Quantity End -->
                                                    </div>
                                                </td>
                                                <td data-label="Rate">
                                                    <a href="#" class="btn-link fa fa-inr">&nbsp;<?php echo !empty($val['price'])?$val['price']:'';?></a>
                                                </td>
                                                <td>
                                                <a href="<?php echo base_url('user/edit_product/'.$val['id']);?>" ><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                                                    <a href="<?php echo base_url('user/delete_product/'.$val['id']);?>" class="remove" onclick="return delete_confirm()"></a>
                                                </td>
                                            </tr>
                                                <?php
                                                }
                                            }
                                        ?>
                                            
                                           
                                        </tbody>
                                    </table>

                                    
                                </form>
                            </div>
                            <!-- Cart Items End -->
                                    </div>
                                </form>
                            </div>
                            <!-- Buddy Finder Widget End -->
                        </div>
                        <!-- Widget End -->

                       
                    </div>
                    <!-- Main Sidebar End -->
                            </div>
                            <!-- Filter Nav End -->

                           
                        </div>

                        
                    </div>
                    <!-- Main Content End -->

                   
                </div>
            </div>
        </section>
        <!-- Page Wrapper End -->