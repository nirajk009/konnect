<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

<?php // pr($front_data);
function readMoreHelper($story_desc, $chars = 100) {
	$story_desc = substr($story_desc,0,$chars);  
	$story_desc = substr($story_desc,0,strrpos($story_desc,' '));  
	$story_desc = $story_desc." <a href='#'>Read More...</a>";  
	return $story_desc;  
} 

?>
<!-- Page Header Start -->
<div class="page--header pt--60 pb--60 text-center" data-bg-img="<?=$this->config->item('front_img_path')?>page-header-img/3.png" data-overlay="0.85">
            <div class="container">
                <div class="title">
                    <h2 class="h1 text-white"><?php echo $front_data['main_title'];?></h2>
                </div>

                <ul class="breadcrumb text-gray ff--primary">
                    <li><a href="<?php echo base_url();?>" class="btn-link">Home</a></li>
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
                    <div class="main--content col-md-12 pb--30 float--right float--md-none" data-trigger="stickyScroll">
                        <div class="main--content-inner">
                            <div class="row MasonryRow">
                            <?php
                                for($i=0; $i<count($datalist); $i++)
                                {
                            ?>
                                <div class="col-sm-6 col-xs-12 pb--30">
                                    <!-- Post Item Start -->
                                    <div class="post--item" data-scroll-reveal="bottom">
                                        <!-- Post Image Start -->
                                        <div class="post--img">
                                            <a href="<?php echo base_url().'blog_detail/'.$datalist[$i]['id'];?>"><img src="<?php echo !empty($datalist[$i]['image'])? $this->config->item('blog_pic_big_url').$datalist[$i]['image']:'';?>" alt=""></a>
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
                                                            <span><?php echo !empty($datalist[$i]['created_date'])?date("j F Y", strtotime($datalist[$i]['created_date'])):'';?></span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                    <?php
                                                    if(!isset($_COOKIE["blog_like".$datalist[$i]['id']])) { ?>
                                                        <a href="#" id="<?php echo $datalist[$i]['id'];?>" class="bg_like">
                                                        <i id="<?php echo 'fa'.$datalist[$i]['id'];?>" class="mr--8 fa fa-heart-o"></i>
                                                    <?php }else{?>
                                                        <a href="#" id="<?php echo $datalist[$i]['id'];?>" >
                                                        <i id="<?php echo 'fa'.$datalist[$i]['id'];?>" class="mr--8 fa fa-heart"></i>
                                                    <?php } ?>
                                                            
                                                            <span id="<?php echo 'sp'.$datalist[$i]['id'];?>"><?php echo $datalist[$i]['likes'];?> Likes</span>
                                                            <input type="hidden" id="hd_like_<?php echo $datalist[$i]['id'];?>"  value="<?php echo $datalist[$i]['likes'];?>"/>
                                                        </a>
                                                    </li>
                                                    
                                                </ul>
                                            </div>
                                            <!-- Post Meta End -->

                                            <!-- Post Title Start -->
                                            <div class="post--title mt--10">
                                                <h3 class="h6">
                                                    <a href="<?php echo base_url().'blog_detail/'.$datalist[$i]['id'];?>" class="btn-link"><?php echo !empty($datalist[$i]['title'])?$datalist[$i]['title']:'';?></a>
                                                </h3>
                                            </div>
                                            <!-- Post Title End -->

                                            <!-- Post Meta Start -->
                                           <!-- <div class="post--meta">
                                                <ul class="nav">
                                                    <li>
                                                        <i class="mr--8 fa fa-folder-open-o"></i>

                                                        <a href="#"><span>Travel</span></a>
                                                    </li>
                                                    <li>
                                                        <i class="mr--8 fa fa-tags"></i>

                                                        <a href="#"><span>Lifestyle</span></a>
                                                        <a href="#"><span>Study</span></a>
                                                        <a href="#"><span>Walkout</span></a>
                                                    </li>
                                                </ul>
                                            </div>-->
                                            <!-- Post Meta End -->

                                            <!-- Post Content Start -->
                                            <div class="post--content text-darker mt--10">
                                                <p><?php echo !empty($datalist[$i]['description'])?readMoreHelper($datalist[$i]['description'],500):'';?></p>
                                            </div>
                                            <!-- Post Content End -->

                                            <!-- Post Action Start -->
                                            <div class="post--action text-darkest mt--8">
                                                <a href="<?php echo base_url().'blog_detail/'.$datalist[$i]['id'];?>" class="btn-link">Continue Reading<i class="ml--10 text-primary fa fa-caret-right"></i></a>
                                            </div>
                                            <!-- Post Action End -->
                                        </div>
                                        <!-- Post Info End -->
                                    </div>
                                    <!-- Post Item End -->
                                </div>
                            <?php } ?>
                                

                            <!--     <div class="col-xs-12 pb--30">
                                    Page Count Start 
                                    <div class="page--count">
                                        <label class="ff--primary fs--14 fw--500 text-darker">
                                            <span>Viewing</span>

                                            <a href="#" class="btn-link"><i class="fa fa-caret-left"></i></a>
                                            <input type="number" name="page-count" value="01" class="form-control form-sm">
                                            <a href="#" class="btn-link"><i class="fa fa-caret-right"></i></a>

                                            <span>of 68</span>
                                        </label>
                                    </div>
                                   Page Count End
                                </div> -->
                            </div>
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