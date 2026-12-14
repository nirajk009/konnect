<?php /// echo $profile_header;

echo view('front/user/profile_header');
// state_id

?>
<script src="https://code.jquery.com/jquery-1.9.1.min.js"></script>

<script>

// Get list of states from country id
$(document).on('change','#country_id',function(){
    var country_id = $(this).val();
    var url = "<?php echo base_url('front/user/User_control/get_state'); ?>";
    $.ajax({
        type: "get",
        url: url,
        data: {
            result_type: 'ajax',country_id:country_id
        },
        success: function(html) {
          $(".statecls").html(html);
        }
    });
});

// Get list of cities from state id
$(document).on('change','#state_id',function(){
    var state_id = $(this).val();
    var url = "<?php echo base_url('front/user/User_control/get_city'); ?>";
    $.ajax({
        type: "get",
        url: url,
        data: {
            result_type: 'ajax',state_id:state_id
        },
        success: function(html) {
          $(".citycls").html(html);
        }
    });
});

// Get list of areas from city id
$(document).on('change','#city_id',function(){
    var city_id = $(this).val();
    var url = "<?php echo base_url('front/user/User_control/get_area'); ?>";
    $.ajax({
        type: "get",
        url: url,
        data: {
            result_type: 'ajax',city_id:city_id
        },
        success: function(html) {
          $(".areacls").html(html);
        }
    });
});


$('.remove').on('click', function(){
    $.confirm({
        title: 'Confirm!',
        content: 'Simple confirm!',
        buttons: {
            confirm: function(){
                $.alert('Confirmed!');
            },
            cancel: function(){
                return false;
            }
        }
    });
});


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
                            <h2 class="h4 fw--700 widget--title">
                            <?php
                                if(!empty($edit_product[0]['id']))
                                {
                                    echo "Edit Product";
                                }else{
                                    echo "Add Product";
                                }
                            ?>    
                            </h2>

                            <!-- Buddy Finder Widget Start -->
                            <div class="buddy-finder--widget">
                            <form action="<?php echo base_url('user/add_update_product');?>" method="POST" enctype="multipart/form-data">
                                    <div class="row">

                                    <?php 
                                        
                                        if(isset($_COOKIE['update_user_profile']) && $_COOKIE['update_user_profile'] == true)
                                        {
                                            ?>
                                            <div class="col-xs-12 col-xxs-12 success_msg">
                                                <?php  echo $this->lang->line('update_user_profile');?>
                                                <br/><br/>
                                             </div>
                                            <?php
                                        }
                                        ?>

                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group required">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500 control-label">Product Name</span>

                                                    <input type="text" name="product_name"  class="form-control" value="<?php echo !empty($edit_product[0]['name'])?$edit_product[0]['name']:'';?>" required>

                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group required">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500 control-label">Price</span>

                                                    <input type="text" name="price" class="form-control" value="<?php echo !empty($edit_product[0]['price'])?$edit_product[0]['price']:'';?>" required>
                                                    <input type="hidden" name="product_id" class="form-control" value="<?php echo !empty($edit_product[0]['id'])?$edit_product[0]['id']:'';?>" >

                                                </label>
                                            </div>
                                        </div>
                                        
                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group required">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500 control-label">Business Name</span>

                                                    <select name="business_id" id="business_id" class="form-control form-sm state statecls" >
                                                    <option value=""><?php echo $this->lang->line('select_business_name')?></option>
                                                        <?php if(!empty($business_list)){
                                                        foreach($business_list as $val){
                                                            ?>
                                                            <option value="<?php echo $val['id']; ?>" <?php if(!empty($edit_product[0]['business_id']) && $edit_product[0]['business_id'] == $val['id']) echo 'selected'; ?>><?php echo ucwords($val['name']); ?></option>
                                                            <?php
                                                        }
                                                        } ?>
                                                    </select>

                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group required">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500 control-label">Category Name</span>

                                                    <select name="category_id" id="category_id" class="form-control form-sm state statecls" >
                                                    <option value=""><?php echo $this->lang->line('select_category_name')?></option>
                                                        <?php if(!empty($category_list)){
                                                        foreach($category_list as $val){
                                                            ?>
                                                            <option value="<?php echo $val['id']; ?>" <?php if(!empty($edit_product[0]['category_id']) && $edit_product[0]['category_id'] == $val['id']) echo 'selected'; ?>><?php echo ucwords($val['name']); ?></option>
                                                            <?php
                                                        }
                                                        } ?>
                                                    </select>

                                                </label>
                                            </div>
                                        </div>

                                        

                                        <div class="col-xs-12 col-xxs-12">
                                            <div class="form-group">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500">Description</span>
                                                    <textarea type="text" name="description"  class="form-control" ><?php echo !empty($edit_product[0]['description'])?$edit_product[0]['description']:'';?></textarea>
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-xs-6 col-xxs-12">
                                            <div class="form-group">
                                                <label>
                                                    <span class="text-darker ff--primary fw--500">Image</span>

                                                    <input type="file" name="photo_name"  class="form-control" >
                                                    <br/>
                                                    <?php

                                                    if(!empty($edit_product[0]['photo_name']))
                                                    {
                                                        //echo "1"; exit;
                                                    ?>
                                                    <img src="<?php 

                                                    $photo_name = $edit_product[0]['photo_name'];
                                                    $thumb_dir = $this->config->item('product_pic_thumb_path');
                                                    
                                                    if(!empty($edit_product) && !empty($photo_name) && file_exists($thumb_dir.$photo_name)) echo $this->config->item('product_pic_thumb_url').$photo_name; else echo $this->config->item('front_img_path').'cover-header-img/bg-01.jpg'; ?>" alt="">

                                                <input type="hidden" name="old_photo_name" class="form-control" value="<?php echo !empty($edit_product[0]['photo_name'])?$edit_product[0]['photo_name']:'';?>" >
                                                    <?php } ?>
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-xs-12">
                                            <button type="submit" class="btn btn-primary">Submit</button>
                                            <button type="button" class="btn btn-primary" onclick="window.history.go(-1); return false;">Cancel</button>
                                        </div>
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