<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

 <!-- Page Header Start -->
        <div class="page--header pt--60 pb--60 text-center" data-bg-img="img/page-header-img/bg.jpg" data-overlay="0.85">
            <div class="container">
                <div class="title">
                    <h2 class="h1 text-white"><?php echo !empty($datalist[0]['title'])? $datalist[0]['title']:'';?></h2>
                </div>

                <ul class="breadcrumb text-gray ff--primary">
                    <li><a href="<?php echo base_url();?>" class="btn-link">Home</a></li>
                    <li><a href="<?php echo base_url().'/blogs';?>" class="btn-link">Blogs</a></li>
                    <li class="active"><span class="text-primary"><?php echo $front_data['main_title'];?></span></li>
                </ul>
            </div>
        </div>
        <!-- Page Header End -->

        <!-- Page Wrapper Start -->
        <section class="page--wrapper pt--80 pb--20">
            <div class="container">
                <div class="row">
                    <!-- Main Content Start -->
                    <div class="main--content col-md-12 pb--30" data-trigger="stickyScroll">
                        <div class="main--content-inner">
                            <!-- Post Item Start -->
                            <div class="post--item post--single pb--30">
                                <!-- Post Image Start -->
                                <div class="post--img">
                                    <a href="#"><img src="<?php echo !empty($datalist[0]['image'])? $this->config->item('blog_pic_big_url').$datalist[0]['image']:'';?>" alt=""></a>
                                </div>
                                <!-- Post Image End -->

                                <!-- Post Info Start -->
                                <div class="post--info">
                                

                                    <!-- Post Meta Start -->
                                    <div class="post--meta">
                                        <ul class="nav">
                                            <li>
                                                <a href="#">
                                                    <i class="mr--8 fa fa-calendar-o"></i>
                                                    <span><?php echo !empty($datalist[0]['created_date'])?date("j F Y", strtotime($datalist[0]['created_date'])):'';?></span>
                                                </a>
                                            </li>
                                            <li>
                                                    <?php
                                                    if(!isset($_COOKIE["blog_like".$datalist[0]['id']])) { ?>
                                                        <a href="#" id="<?php echo $datalist[0]['id'];?>" class="bg_like">
                                                        <i id="<?php echo 'fa'.$datalist[0]['id'];?>" class="mr--8 fa fa-heart-o"></i>
                                                    <?php }else{?>
                                                        <a href="#" id="<?php echo $datalist[0]['id'];?>" >
                                                        <i id="<?php echo 'fa'.$datalist[0]['id'];?>" class="mr--8 fa fa-heart"></i>
                                                    <?php } ?>
                                                            
                                                            <span id="<?php echo 'sp'.$datalist[0]['id'];?>"><?php echo $datalist[0]['likes'];?> Likes</span>
                                                            <input type="hidden" id="hd_like_<?php echo $datalist[0]['id'];?>"  value="<?php echo $datalist[0]['likes'];?>"/>
                                                        </a>
                                                    </li>
                                        </ul>
                                    </div>
                                    <!-- Post Meta End -->

                                    <!-- Post Title Start -->
                                    <div class="post--title mt--10">
                                        <h3 class="h4"><?php echo !empty($datalist[0]['title'])? $datalist[0]['title']:'';?></h3>
                                    </div>
                                    <!-- Post Title End -->

                                    <!-- Post Content Start -->
                                    <div class="post--content text-darker mt--10">
                                        <?php echo !empty($datalist[0]['description'])? $datalist[0]['description']:'';?>
                                    </div>
                                </div>
                                <!-- Post Info End -->
                            </div>
                            <!-- Post Item End -->

                        
                           

                            <!-- Related Posts Start -->
                            <div class="related--posts pt--40">
                                <h4 class="h4 pb--20">You May Also Like It</h4>

                                <div class="row AdjustRow">
                                <?php
                                    for($i=0; $i<count($random_data); $i++)
                                    {
                                ?>
                                    <div class="col-md-6 pb--30">
                                        <!-- Post Item Start -->
                                        <div class="post--item">
                                            <!-- Post Image Start -->
                                            <div class="post--img">
                                                <a href="<?php echo base_url().'/blog_detail/'.$random_data[$i]['id'];?>"><img src="<?php echo !empty($random_data[$i]['image'])? $this->config->item('blog_pic_big_url').$random_data[$i]['image']:'';?>" alt=""></a>
                                            </div>
                                            <!-- Post Image End -->

                                            <!-- Post Info Start -->
                                            <div class="post--info">
                                                <!-- Post Meta Start -->
                                                <div class="post--meta">
                                                    <ul class="nav">
                                                       
                                                        <li>
                                                            <a href="#">
                                                                <i class="mr--8 fa fa-calendar-o"></i>
                                                                <span><?php echo !empty($random_data[$i]['created_date'])?date("j F Y", strtotime($random_data[$i]['created_date'])):'';?></span>
                                                            </a>
                                                        </li>

                                                        <li>
                                                    <?php
                                                    if(!isset($_COOKIE["blog_like".$random_data[$i]['id']])) { ?>
                                                        <a href="#" id="<?php echo $random_data[$i]['id'];?>" class="bg_like">
                                                        <i id="<?php echo 'fa'.$random_data[$i]['id'];?>" class="mr--8 fa fa-heart-o"></i>
                                                    <?php }else{?>
                                                        <a href="#" id="<?php echo $random_data[$i]['id'];?>" >
                                                        <i id="<?php echo 'fa'.$random_data[$i]['id'];?>" class="mr--8 fa fa-heart"></i>
                                                    <?php } ?>
                                                            
                                                            <span id="<?php echo 'sp'.$random_data[$i]['id'];?>"><?php echo $random_data[$i]['likes'];?> Likes</span>
                                                            <input type="hidden" id="hd_like_<?php echo $random_data[$i]['id'];?>"  value="<?php echo $random_data[$i]['likes'];?>"/>
                                                        </a>
                                                    </li>
                                                    </ul>
                                                </div>
                                                <!-- Post Meta End -->

                                                <!-- Post Title Start -->
                                                <div class="post--title mt--10">
                                                    <h3 class="h6">
                                                        <a href="<?php echo base_url().'blog_detail/'.$random_data[$i]['id'];?>" class="btn-link"><?php echo !empty($random_data[$i]['title'])? $random_data[$i]['title']:'';?></a>
                                                    </h3>
                                                </div>
                                                <!-- Post Title End -->

                                                

                                                <!-- Post Content Start -->
                                                <div class="post--content text-darker mt--10">
                                                <?php echo !empty($random_data[$i]['description'])? $random_data[$i]['description']:'';?>
                                                </div>
                                                <!-- Post Content End -->

                                                <!-- Post Action Start -->
                                                <div class="post--action text-darkest mt--8">
                                                    <a href="<?php echo base_url().'blog_detail/'.$random_data[$i]['id'];?>" class="btn-link">Continue Reading<i class="ml--10 text-primary fa fa-caret-right"></i></a>
                                                </div>
                                                <!-- Post Action End -->
                                            </div>
                                            <!-- Post Info End -->
                                        </div>
                                        <!-- Post Item End -->
                                    </div>
                                <?php } ?>

                                    
                                </div>
                            </div>
                            <!-- Related Posts End -->

                            
                        </div>
                    </div>
                    <!-- Main Content End -->

                    
                </div>
            </div>
        </section>
        <!-- Page Wrapper End -->

        <script>
            $(".bg_like").click(function(){
                var id = $(this).attr('id');
                var blog_url = "<?php echo base_url('blog_like/')?>";
                
                $.ajax({
                    type: "POST",
                    url: blog_url+id,
                    data: {name: 'John'},
                    success: function(response)
                    {
                        
                        $('#fa'+response).removeClass('mr--8 fa fa-heart-o');
                        $('#fa'+response).addClass('mr--8 fa fa-heart');
                        var likes = parseInt($('#hd_like_'+response).val(),10)+parseInt(1,10);
                        console.log($('#hd_like_'+response).val());
                         var final_val = likes+" Likes";
                        $('#sp'+response).html(final_val);

                        alert('You Liked!');
                    }
                 });


            });
        </script>