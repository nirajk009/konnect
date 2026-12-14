  <!-- Footer Section Start -->
        <footer class="footer--section">
            <!-- Footer Widgets Start -->
            <div class="footer--widgets pt--70 pb--20 bg-lightdark" data-bg-img="<?=$this->config->item('front_img_path')?>footer-img/footer-widgets-bg.png">
                <div class="container">
                    <div class="row AdjustRow">
                        <div class="col-md-6 col-xs-6 col-xxs-12 pb--60">
                            <!-- Widget Start -->
                            <div class="widget">
                                <h2 class="h4 fw--700 widget--title">About Us</h2>

                                <!-- Text Widget Start -->
                                <div class="text--widget">
                                    <p>Konnect is a Women’s networking group built on this very philosophy by enthusiastic and enterprising women. Currently spread across Ahmedabad and Baroda, this group brings women from various areas of expertise on a common platform and facilitates them to empower each other by way of providing business opportunities. At present, there are more than 550 women entrepreneurs, spread across 5 chapters and the total quantum of business done so far by the members is approximately INR 5 crore. 
                                    </p>
                                </div>
                                <!-- Text Widget End -->
                            </div>
                            <!-- Widget End -->

                            <!-- Widget Start 
                            <div class="widget">
                                <h2 class="h4 fw--700 widget--title">Subscribe To Our Newsletter</h2>
                                -->
                                <!-- Newsletter Widget Start -->
                               <!--  <div class="newsletter--widget style--1" data-form="validate">
                                    <form action="https://themelooks.us13.list-manage.com/subscribe/post?u=79f0b132ec25ee223bb41835f&id=f4e0e93d1d" method="post" name="mc-embedded-subscribe-form" target="_blank">
                                        <div class="input-group">
                                            <input type="email" name="EMAIL" placeholder="Enter your emil address" class="form-control" autocomplete="off" required>

                                            <div class="input-group-btn">
                                                <button type="submit" class="btn-link"><i class="fa fa-send-o"></i></button>
                                            </div>
                                        </div>
                                    </form>
                                </div>-->
                                <!-- Newsletter Widget End -->
                           <!-- </div> -->
                            <!-- Widget End -->
                        </div>

                        <div class="col-md-3 col-xs-6 col-xxs-12 pb--60">
                            
                            <!-- Widget Start -->
                            <div class="widget">
                                <h2 class="h4 fw--700 widget--title">Useful Links</h2>

                                <!-- Links Widget Start -->
                                <div class="links--widget">
                                    <ul class="nav">
                                        <li><a href="<?=$this->config->item('base_url');?>">Home</a></li>
                                        <li><a href="<?=$this->config->item('base_url').'about-us';?>">About us</a></li>
                                        <li><a href="<?=$this->config->item('base_url').'konnect-media';?>">Konnect Media</a></li>
                                        <li><a href="<?=$this->config->item('base_url').'terms-and-conditions';?>">Terms and Conditions</a></li>
                                        <li><a href="<?=$this->config->item('base_url').'privacy-policy';?>">Privacy Policy</a></li>
                                    </ul>
                                </div>
                                <!-- Links Widget End -->
                            </div>
                            <!-- Widget End -->
                        </div>


                        <div class="col-md-3 col-xs-6 col-xxs-12 pb--60">

                            <!-- Widget Start -->
                            <div class="widget">
                                <h2 class="h4 fw--700 widget--title">Konnect Events</h2>

                                <!-- Links Widget Start -->
                                <div class="links--widget">
                                    <ul class="nav">
                                        <li><a href="<?=$this->config->item('base_url').'konnect-events';?>">Konnect Events</a></li>
                                        <li><a href="<?=$this->config->item('base_url').'workshops';?>">Workshop</a></li>
                                        <li><a href="<?=$this->config->item('base_url').'exhibitions';?>">Exhibitions</a></li>
                                        <li><a href="#">Announcements</a></li>
                                    </ul>
                                </div>
                                <!-- Links Widget End -->
                            </div>
                            <!-- Widget End -->
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer Widgets End -->

          

            <!-- Footer Copyright Start -->
            <div class="footer--copyright pt--30 pb--30 bg-darkest">
                <div class="container">
                    <div class="text fw--500 fs--14 text-center">
                        <p>Copyright &copy; <span>Konnect</span>. All Rights Reserved.</p>
                    </div>
                </div>
            </div>
            <!-- Footer Copyright End -->
        </footer>
        <!-- Footer Section End -->
    </div>
    <!-- Wrapper End -->

    <!-- Back To Top Button Start -->
    <div id="backToTop">
        <a href="#" class="btn"><i class="fa fa-caret-up"></i></a>
    </div>
    <!-- Back To Top Button End -->

    <!-- ==== Datepicker Js Script ==== -->
    <script src="<?=$this->config->item('asset_js')?>bootstrap-datepicker.js"></script>

    <!-- ==== Plugins Bundle ==== -->
    <script src="<?=$this->config->item('front_js_path')?>plugins.min.js"></script>

    <!-- ==== Main Script ==== -->
    <script src="<?=$this->config->item('front_js_path')?>main.js"></script>

     <!-- ==== Runtime Script ==== -->
     <script src="<?=$this->config->item('front_js_path')?>runtime.js"></script>



    <script>
function logout(url) {
  var r = confirm("Are you sure you want to logout ?");
  if (r == true) 
  {
    window.location.href = url;
  } else {
    return false;
  }
}
</script>

</body>
</html>
