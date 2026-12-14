<?php
    // echo current_url();
?>
<!-- Page Header Start -->

        <div class="page--header pt--60 pb--60 text-center" data-bg-img="<?=$this->config->item('front_img_path')?>page-header-img/3.png" data-overlay="0.85">
            <div class="container">
                <div class="title">
                    <h2 class="h1 text-white banner_title"><?php echo !empty($datalist[0]['name'])? $datalist[0]['name']:'';?></h2>
                </div>

                <ul class="breadcrumb text-gray ff--primary">
                    <li class="white_aerrow"><a href="<?php echo base_url();?>" class="btn-link banner_bc_link">Home</a></li>
                    <li class="white_aerrow"><a href="<?php echo base_url('preview/products/'.$datalist[0]['user_id']);?>" class="btn-link banner_bc_link">Products</a></li>
                    <li class="active white_aerrow"><span class="text-primary banner_bc_link"><?php echo $front_data['main_title'];?></span></li>
                </ul>
            </div>
        </div>
        <!-- Page Header End -->

        <!-- Page Wrapper Start -->
        <section class="page--wrapper pt--80 pb--20">
            <div class="container">
            <div class="row">
                    <!-- Main Content Start -->
                    <div class="main--content col-md-12" data-trigger="stickyScroll">
                        <div class="main--content-inner">
                            <div class="row">
                                <div class="col-md-5 col-sm-6 pb--60">
                                    <!-- Product Gallery Start -->
                                    <div class="product--gallery">
                                        <!-- Tab Content Start -->
                                        <div class="tab-content">
                                            <div class="tab-pane fade in active" id="productImg01">
                                                <div data-trigger="zoom">
                                                    <img src="<?php if(!empty($datalist) && !empty($datalist[0]['photo_name'])) echo $this->config->item('product_pic_big_url').$datalist[0]['photo_name']; else echo $this->config->item('front_img_path').'products-img/full-01.jpg'; ?>" alt="">
                                                </div>
                                            </div>

                                            
                                        </div>
                                        <!-- Tab Content End -->

                                       
                                    </div>
                                    <!-- Product Gallery End -->
                                </div>

                                <div class="col-md-7 col-sm-6 pb--60">
                                    <!-- Product Summery Start -->
                                    <div class="product--summery fs--14">
                                        <div class="title">
                                            <h3 class="h4 title_black"><?php echo !empty($datalist[0]['name'])?$datalist[0]['name']:'';?></h3>
                                        </div>

                                       <!-- <div class="review--count text-darkest">
                                            <p>
                                                <a href="#" class="btn-link">
                                                    <i class="mr--8 text-default fa fa-comment-o"></i>
                                                    <span>03 Reviews</span>
                                                </a>
                                            </p>
                                        </div>-->

                                        <div class="price text-darkest">
                                            <p class="fa fa-inr"><!--<span class="del text-default mr--10">$ 11.00</span>--><?php echo !empty($datalist[0]['price'])?"&nbsp;".$datalist[0]['price']:'';?></p>
                                        </div>

                                        <!--<div class="stock text-darkest">
                                            <ul class="nav">
                                                <li>JKU: <span>S-6597544</span></li>
                                                <li><span>25 In Stock</span></li>
                                            </ul>
                                        </div>-->

                                        <div class="desc">
                                            <p><?php echo !empty($datalist[0]['description'])?"&nbsp;".$datalist[0]['description']:'';?></p>
                                        </div>
                                        
                                        <?php /* 
                                        <form action="#" class="cart">
                                            <!-- Product Quantity Start -->
                                            <div class="product--quantity" data-trigger="spinner">
                                                <div class="input-group">
                                                    <div class="input-group-addon text-default">
                                                        <i class="fa fa-minus-circle" data-spin="down"></i>
                                                    </div>

                                                    <input type="text" name="quantity" value="1" data-min="1" data-max="10" data-step="1" class="form-control" data-rule="quantity">

                                                    <div class="input-group-addon text-default">
                                                        <i class="fa fa-plus-circle" data-spin="up"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Product Quantity End -->

                                            <button type="submit" class="btn btn-default">Add To Cart</button>

                                            <ul class="nav text-darkest">
                                                <li><a href="#">Wishlist</a></li>
                                                <li><a href="#">Compare</a></li>
                                            </ul>
                                        </form>

                                        <ul class="meta nav">
                                            <li><span><i class="fa fa-tags"></i></span></li>
                                            <li><a href="#">Design</a></li>
                                            <li><a href="#">Shop</a></li>
                                            <li><a href="#">Branding</a></li>
                                            <li><a href="#">T-Shirt</a></li>
                                        </ul>
                                        */ ?>

                                        <ul class="meta nav cart">
                                            <li><span><i class="fa fa-folder-open-o"></i></span></li>
                                            <li><a href="#"><?php echo !empty($datalist[0]['category_name'])?"&nbsp;".$datalist[0]['category_name']:'';?></a></li>
                                        </ul>

                                        <ul class="social nav text-gray mt--10">
                                            <li>
                                                <i class="fa fa-share-alt mr--10"></i>
                                                <span class="text-darkest mr--10">Share With</span>
                                            </li>
                                            <li><a href="http://www.facebook.com/dialog/feed?  
app_id=123050457758183&  
link=http://developers.facebook.com/docs/reference/dialogs/&
picture=http://fbrell.com/f8.jpg&  
name=Facebook%20Dialogs&  
caption=Reference%20Documentation& 
description=Dialogs%20provide%20a%20simple,%20consistent%20interface%20for%20applications%20to%20interact%20with%20users.&
message=Facebook%20Dialogs%20are%20so%20easy!&
redirect_uri=http://www.example.com/response" target="_blank" ><i class="fa fa-facebook">
                                                

                                                
                                            </i></a></li>
                                            <li><a href="http://twitter.com/share?text=text goes here&url=http://url goes here&hashtags=hashtag1,hashtag2,hashtag3
" target="_blank"><i class="fa fa-twitter"></i></a></li>
                                          <!--  <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                                            <li><a href="#"><i class="fa fa-rss"></i></a></li>-->
                                        </ul>
                                    </div>
                                    <!-- Product Summery End -->
                                </div>
                            </div>

                            <!-- Product Details Nav Start -->
                            <div class="product--details-nav">
                                <ul class="nav ff--primary fs--18 fw--600 text-black bg-lighter">
                                    <li class="active">
                                        <a href="#produtDetailsTab01" data-toggle="tab">Description</a>
                                    </li>
                                   <!--  <li>
                                        <a href="#produtDetailsTab02" data-toggle="tab">Additional Information</a>
                                    </li>
                                    <li>
                                        <a href="#produtDetailsTab03" data-toggle="tab">Reviews</a>
                                    </li>-->
                                </ul>
                            </div>
                            <!-- Product Details Nav End -->

                            <!-- Product Details Start -->
                            <div class="product--details tab-content pb--60">
                                <!-- Tab Pane Start -->
                                <div class="tab-pane fade in active" id="produtDetailsTab01">
                                    <div class="content--inner fs--14">
                                        <p><?php echo !empty($datalist[0]['description'])?"&nbsp;".$datalist[0]['description']:'';?></p>
                                    </div>
                                </div>
                                <!-- Tab Pane End -->

                                <!-- Tab Pane Start -->
                               <!--  <div class="tab-pane fade" id="produtDetailsTab02">
                                    <div class="content--inner fs--14">
                                        <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</p>

                                        <table>
                                            <tr>
                                                <th>Brand Name</th>
                                                <td>The Unknown Company</td>
                                            </tr>
                                            <tr>
                                                <th>Made In</th>
                                                <td>Bangladesh</td>
                                            </tr>
                                            <tr>
                                                <th>Manufacture</th>
                                                <td>Manufacture</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div> -->
                                <!-- Tab Pane End -->
                                <?php /*
                                <!-- Tab Pane Start -->
                                <div class="tab-pane fade" id="produtDetailsTab03">
                                    <h4 class="h4 pt--20 pb--20">03 Reviews</h4>

                                    <!-- Review Items Start -->
                                    <ul class="review--items nav">
                                        <li>
                                            <!-- Review Item Start -->
                                            <div class="review--item clearfix">
                                                <div class="img mr--15 float--left" data-overlay="0.3" data-overlay-color="primary">
                                                    <img src="img/products-img/avatar-01.jpg" alt="">
                                                </div>

                                                <div class="info ov--h">
                                                    <div class="header clearfix">
                                                        <div class="meta float--left">
                                                            <p class="fs--14 fw--700 text-darkest mb--0">Denise R. Sherman</p>

                                                            <p><i class="fa fa-clock-o mr--10"></i>Yeasterday at 08:20 am</p>
                                                        </div>

                                                        <div class="rating float--right text-lightgray">
                                                            <i class="fa fa-star text-primary"></i>
                                                            <i class="fa fa-star text-primary"></i>
                                                            <i class="fa fa-star text-primary"></i>
                                                            <i class="fa fa-star"></i>
                                                            <i class="fa fa-star"></i>
                                                        </div>
                                                    </div>

                                                    <div class="content--inner fs--14 mt--8">
                                                        <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration  If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't anything.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Review Item End -->
                                        </li>
                                        <li>
                                            <!-- Review Item Start -->
                                            <div class="review--item clearfix">
                                                <div class="img mr--15 float--left" data-overlay="0.3" data-overlay-color="primary">
                                                    <img src="img/products-img/avatar-02.jpg" alt="">
                                                </div>

                                                <div class="info ov--h">
                                                    <div class="header clearfix">
                                                        <div class="meta float--left">
                                                            <p class="fs--14 fw--700 text-darkest mb--0">Eugene E. Thompson</p>

                                                            <p><i class="fa fa-clock-o mr--10"></i>1 Month ago</p>
                                                        </div>

                                                        <div class="rating float--right text-lightgray">
                                                            <i class="fa fa-star text-primary"></i>
                                                            <i class="fa fa-star text-primary"></i>
                                                            <i class="fa fa-star text-primary"></i>
                                                            <i class="fa fa-star"></i>
                                                            <i class="fa fa-star"></i>
                                                        </div>
                                                    </div>

                                                    <div class="content--inner fs--14 mt--8">
                                                        <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration  If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't anything.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Review Item End -->
                                        </li>
                                        <li>
                                            <!-- Review Item Start -->
                                            <div class="review--item clearfix">
                                                <div class="img mr--15 float--left" data-overlay="0.3" data-overlay-color="primary">
                                                    <img src="img/products-img/avatar-03.jpg" alt="">
                                                </div>

                                                <div class="info ov--h">
                                                    <div class="header clearfix">
                                                        <div class="meta float--left">
                                                            <p class="fs--14 fw--700 text-darkest mb--0">Carol M. Rodriguez</p>

                                                            <p><i class="fa fa-clock-o mr--10"></i>2 Month and 4 days ago</p>
                                                        </div>

                                                        <div class="rating float--right text-lightgray">
                                                            <i class="fa fa-star text-primary"></i>
                                                            <i class="fa fa-star text-primary"></i>
                                                            <i class="fa fa-star text-primary"></i>
                                                            <i class="fa fa-star"></i>
                                                            <i class="fa fa-star"></i>
                                                        </div>
                                                    </div>

                                                    <div class="content--inner fs--14 mt--8">
                                                        <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration  If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't anything.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Review Item End -->
                                        </li>
                                    </ul>
                                    <!-- Review Items End -->

                                    <h4 class="h4 pt--40">Add Review</h4>

                                    <!-- Review Form Start -->
                                    <div class="review--form pt--20" data-form="validate">
                                        <form action="#">
                                            <p class="pb--10">Don’t worry ! your e-mail address will not published.</p>

                                            <p class="review--rating fs--14 text-lightgray">
                                                <span class="text-darkest mr--10">Drop Rating :</span>

                                                <span class="stars fs--12">
                                                    <label>
                                                        <i class="fa fa-star mr--2"></i>
                                                        <input type="radio" name="rating" value="1">
                                                    </label>

                                                    <label>
                                                        <i class="fa fa-star mr--2"></i>
                                                        <input type="radio" name="rating" value="2">
                                                    </label>

                                                    <label>
                                                        <i class="fa fa-star mr--2"></i>
                                                        <input type="radio" name="rating" value="3">
                                                    </label>

                                                    <label>
                                                        <i class="fa fa-star mr--2"></i>
                                                        <input type="radio" name="rating" value="4">
                                                    </label>

                                                    <label>
                                                        <i class="fa fa-star mr--2"></i>
                                                        <input type="radio" name="rating" value="5">
                                                    </label>
                                                </span>
                                            </p>

                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <textarea name="review" placeholder="Write Your Review" class="form-control" required></textarea>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <input type="text" name="name" placeholder="Name *" class="form-control" required>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <input type="email" name="email" placeholder="E-mail *" class="form-control" required>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <input type="text" name="website" placeholder="Website" class="form-control">
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <button type="submit" class="btn btn-primary">Submit Review</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- Review Form End -->
                                </div>
                                <!-- Tab Pane End --> */?>
                            </div>
                            <!-- Product Details End -->
                        </div>
                    </div>
                    <!-- Main Content End -->

                    
                </div>

                <!-- Related Products Start -->
                <div class="related--products">
                    <h3 class="h4 pb--20 title_black">Other Products of <?php echo !empty($datalist[0]['username'])? $datalist[0]['username']:'';?></h3>

                    <div class="row AdjustRow">
                    <?php
                                        for($i=0; $i<count($other_products); $i++)
                                        {
                                    ?>
                                    <div class="col-md-3 col-xs-6 col-xxs-12 pb--30">
                                    <!-- Product Item Start -->
                                    <div class="product--item" data-scroll-reveal="bottom">
                                        <!-- Product Image Start -->
                                        <div class="product--img">
                                            <img src="<?php if(!empty($other_products) && !empty($other_products[$i]['photo_name'])) echo $this->config->item('product_pic_big_url').$other_products[$i]['photo_name']; else echo $this->config->item('asset_images').'small/img-1.jpg'; ?>" alt="">
                                            <img src="><?php if(!empty($other_products) && !empty($other_products[$i]['photo_name'])) echo $this->config->item('product_pic_big_url').$other_products[$i]['photo_name']; else echo $this->config->item('asset_images').'small/img-1.jpg'; ?>" alt="">

                                            <div class="action">
                                                <a href="<?php echo base_url('product_detail/'.$other_products[$i]['id']);?>">
                                                    <i class="fa fa-eye"></i>
                                                    <span>View Details</span>
                                                </a>
                                            </div>
                                        </div>
                                        <!-- Product Image End -->

                                        <!-- Product Info Start -->
                                        <div class="product--info text-center">
                                            <div class="cat">
                                                <p>
                                                    <a href="#" class="btn-link"><?php echo !empty($other_products[$i]['category_name'])?$other_products[$i]['category_name']:'';?></a>
                                                </p>
                                            </div>

                                            <div class="title">
                                                <h3 class="h6">
                                                    <a href="<?php echo base_url('product_detail/'.$other_products[$i]['id']);?>" class="btn-link"><?php echo !empty($other_products[$i]['name'])?$other_products[$i]['name']:'';?></a>
                                                </h3>
                                            </div>


                                            <div class="price text-darkest">
                                                <p class="fa fa-inr">&nbsp;<?php echo !empty($other_products[$i]['price'])?$other_products[$i]['price']:'';?></p>
                                            </div>

                                           
                                        </div>
                                        <!-- Product Info End -->
                                    </div>
                                    <!-- Product Item End -->
                                </div>
                                 <?php } ?>
                        
                    </div>
                </div>
                <!-- Related Products End -->
            </div>
        </section>
        <!-- Page Wrapper End -->

