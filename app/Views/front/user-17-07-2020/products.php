<?php echo view('front/user/profile_header'); ?>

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
                            <h2 class="h4 fw--700 widget--title">My Products</h2>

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
                                                <th>Description</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody class="fs--14 text-darkest">
                                            <tr>
                                                <td data-label="Products">
                                                    <a href="#" data-overlay="0" data-overlay-color="white">
                                                        <img src="img/cart-img/product-01.jpg" alt="">
                                                    </a>
                                                </td>
                                                <td data-label="Rate">
                                                    <a href="#" class="btn-link">Wireless Gaming Controller</a>
                                                </td>
                                                <td data-label="Quantity">
                                                    <p>Real Estate</p>
                                                </td>
                                                <td data-label="Total Price">
                                                    <div class="product--quantity-wrapper">
                                                        <!-- Product Quantity Start -->
                                                        <div class="product--quantity" data-trigger="spinner">
                                                            <div class="input-group">
                                                                Lorem ipsum
                                                            </div>
                                                        </div>
                                                        <!-- Product Quantity End -->
                                                    </div>
                                                </td>
                                                <td>
                                                <a href="#" ><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                                                    <a href="#" class="remove"></a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td data-label="Products">
                                                    <a href="#" data-overlay="0" data-overlay-color="white">
                                                        <img src="img/cart-img/product-02.jpg" alt="">
                                                    </a>
                                                </td>
                                                <td data-label="Rate">
                                                    <a href="#" class="btn-link">WiFi Action Camera</a>
                                                </td>
                                                <td data-label="Quantity">
                                                    <p>Life Style</p>
                                                </td>
                                                <td data-label="Total Price">
                                                    <div class="product--quantity-wrapper">
                                                        <!-- Product Quantity Start -->
                                                        <div class="product--quantity" data-trigger="spinner">
                                                            <div class="input-group">
                                                             Lorem ipsum
                                                            </div>
                                                        </div>
                                                        <!-- Product Quantity End -->
                                                    </div>
                                                </td>
                                                <td>
                                                    <a href="#" ><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                                                    <a href="#" class="remove"></a>
                                                </td>
                                            </tr>
                                           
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