<style>
    .GaugeMeter{
        Position: Relative;
        Text-Align: Center;
        Overflow: Hidden;
        Cursor: Default;
    }
    .GaugeMeter SPAN,
    .GaugeMeter B{
        Margin: 24% 24%;
        Width: 54%;
        Position: Absolute;
        Text-Align: Center;
        Display: Inline-Block;
        Color: RGBa(0,0,0,.8);
        Font-Weight: 100;
        font-family: 'proxima_nova_rgregular';
        Overflow: Hidden;
        White-Space: NoWrap;
        Text-Overflow: Ellipsis;
    }
    .GaugeMeter[data-style="Semi"] B{
        Margin: 0 10%;
        Width: 100%;
    }
    .GaugeMeter S,
    .GaugeMeter U{
        Text-Decoration:None;
        Font-Size: .60em;
        Font-Weight: 200;
        Opacity: 1;
    }
    .GaugeMeter B{
        color: #a3a8ad !important;
        margin-top: 55px;
        font-size: 16px;
    }
</style>
<style>
    DIV.GaugeMeter{
        Float: None;
        display: inline-block;
    }
    #Header{
        min-Height:360px;
    }
    HEADER,
    FOOTER{
        Width: 100%;
        z-Index: 1;
        Top: 0;
        Margin: 0;
        Padding: 0 0 0 0;
        Text-Align: Center;
        Background: #21B4F9;
        Background: #2C94E0;
        Box-Shadow: 0 0 20px 0 rgba(0,0,0,.4);
        -Moz-Animation: BluePrint 60s Infinite;
        -Webkit-Animation: BluePrint 60s Infinite;
        Animation: BluePrint 60s Infinite;
    }
    @-moz-keyframes BluePrint{
        0% {Background-Position: 0 0;}
        100% {Background-Position: 1100% 100%;}
    }
    @-webkit-keyframes BluePrint{
        0% {Background-Position: 0 0;}
        100% {Background-Position: 1100% 100%;}
    }
    @keyframes BluePrint{
        0% {Background-Position: 0 0;}
        100% {Background-Position: -100% 100%;}
    }
    HEADER .Preview{
        Overflow: Auto;
        Margin-Top: 0px;
        Display: Inline-Block;
    }
</style>

<?php
/*
  @Description: Admin List
  @Author: Samkit Kanadia
  @Date: 25-11-2016
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
?>
<script language="javascript">
    $.blockUI({message: '<?= '<img src="' . base_url('images') . '/ajaxloader.gif" border="0" align="absmiddle"/>' ?> Please Wait...'});
    $(document).ready(function () {
        $.unblockUI();
    });
</script>
<?php
$viewname = 'display_dashbord';
$path_comman = $this->config->item('admin_base_url') . $viewname . '/';
$admin_session = $this->session->userdata($this->lang->line('admin_session'));
?>

<section>
    <div id="content">
        <div class="pageTitle">
            <div class="pageName">Home</div>
            <!--            <div class="renesys-breadcrumb">
                            <ul>
                                <li>Renesys /</li>
                                <li><a href="#">home</a></li>
                            </ul>
                        </div>-->
        </div>
        <div class="dashboard-analys">
            <div class="row">
                <div class="col-md-4 col-sm-4">
                    <div class="dashboard-statistic portfolio">
                        <div class="statistic-title">
                            <div class="statistic-icon">
                                <img src="images/icon-portfolio.png" alt="">
                            </div>
                            <h3>Portfolio</h3>
                        </div>
                        <div class="statistic-details">
                            <ul>
                                <li>
                                    <p>Plants</p>
                                    <label>
                                        <?php
                                        if(!empty($datalist))
                                        {
                                            echo ($plant_count);
                                        }
                                        else
                                        {
                                            echo "0";
                                        }
                                        ?>
                                    </label>
                                </li>
                                <li>
                                    <p>Installed Capacity</p>
                                    <label><?php echo (!empty($total_installed_capacity[0]['tatal_Value']) ? number_format_sprintf($total_installed_capacity[0]['tatal_Value']) : '0') ?> <span>kW</span></label>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-4">
                    <div class="dashboard-statistic history">
                        <div class="statistic-title">
                            <div class="statistic-icon">
                                <img src="images/icon-history.png" alt="">
                            </div>
                            <h3>History</h3>
                        </div>
                        <div class="statistic-details">
                            <ul>
                                <li>
                                    <p>Last 30 Days</p>
                                    <label><?php echo (!empty($month_plant_energy[0]['total_energy']) ? number_format_sprintf($month_plant_energy[0]['total_energy']) : '0') ?> <span>kWh</span></label>
                                </li>
                                <li>
                                    <p>Last 365 Days</p>
                                    <label><?php echo (!empty($year_plant_energy[0]['total_energy']) ? number_format_sprintf($year_plant_energy[0]['total_energy']) : '0') ?>  <span>kWh</span></label>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-4">
                    <div class="dashboard-statistic last-hours">
                        <div class="statistic-title">
                            <div class="statistic-icon">
                                <img src="images/icon-last-hours.png" alt="">
                            </div>
                            <h3>Last 24 hours</h3>
                        </div>
                        <div class="statistic-details">
                            <ul>
                                <li>
                                    <p>Energy</p>
                                    <label><?php echo (!empty($today_plant_energy[0]['total_energy']) ? number_format_sprintf($today_plant_energy[0]['total_energy']) : '0') ?>  <span>kWh</span></label>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div> 
        <div class="dashboard-content-list">
            <div class="list-map-tab">
                <div id="tabone" class=""> 
                    <ul  class="nav nav-pills">
                        <li class="list active"><a  href="#list" data-toggle="tab">List</a></li>
                        <li class="map"><a href="#map" data-toggle="tab">Map</a></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="list">
                            <div class="list-content">
                                <div class="table-responsive">
                                    <div id="common_div">
                                        <?= view('admin/home/ajax_list') ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="map">
                            Map
                        </div>
                    </div>
                </div>
            </div>
        </div> 
        <p>&nbsp;</p>
        <div class="dashboard-change-graph">
            <div class="common-tab-design">
                <div id="tabone" class=""> 
                    <ul class="nav nav-pills">
                        <li class="first active"><a href="#list1" data-toggle="tab">List</a></li>
                        <li class="last"><a href="#map1" data-toggle="tab">Map</a></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="list1">
                            <div class="row">
                                <div class="col-md-4 col-sm-6">
                                    <div class="meter-chart-box">
                                        <div class="meter-chart-title">
                                            <span class="meterstatus green"></span>Anand Auto Vehicle
                                        </div>
                                        <div class="GaugeMeter" id="PreviewGaugeMeter_2" data-percent="91" data-size="320" data-color="#2acb6e" data-back="#eaeff6" data-animate_gauge_colors=false data-animate_text_colors=true data-width="20" data-label="Performance" data-style="Arch" data-text="<font style='color:#2acb6e;font-size:30px;Font-Weight:600;'>91</font>" data-append="<font style='color:#2acb6e; font-size:30px;Font-Weight:300;'>%</font>">
                                            <div class="meterValue">
                                                <ul>
                                                    <li class="v-0">0</li>
                                                    <li class="v-10">10</li>
                                                    <li class="v-20">20</li>
                                                    <li class="v-30">30</li>
                                                    <li class="v-40">40</li>
                                                    <li class="v-50">50</li>
                                                    <li class="v-60">60</li>
                                                    <li class="v-70">70</li>
                                                    <li class="v-80">80</li>
                                                    <li class="v-90">90</li>
                                                    <li class="v-100">100</li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="meter-chart-bottom">
                                            <ul>
                                                <li>
                                                    <span>7.5kW</span>
                                                    <label>System Size</label>
                                                </li>
                                                <li>
                                                    <span>18 Jun 2018</span>
                                                    <label>Install Date</label>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="meter-chart-box">
                                        <div class="meter-chart-title">
                                            <span class="meterstatus green"></span>Anand Auto Vehicle
                                        </div>
                                        <div class="GaugeMeter" id="PreviewGaugeMeter_2" data-percent="66" data-size="320" data-color="#e7ae0e" data-back="#eaeff6" data-animate_gauge_colors=false data-animate_text_colors=true data-width="20" data-label="Performance" data-style="Arch" data-text="<font style='color:#e7ae0e;font-size:30px;Font-Weight:600;'>66</font>" data-append="<font style='color:#e7ae0e; font-size:30px;Font-Weight:300;'>%</font>">
                                            <div class="meterValue">
                                                <ul>
                                                    <li class="v-0">0</li>
                                                    <li class="v-10">10</li>
                                                    <li class="v-20">20</li>
                                                    <li class="v-30">30</li>
                                                    <li class="v-40">40</li>
                                                    <li class="v-50">50</li>
                                                    <li class="v-60">60</li>
                                                    <li class="v-70">70</li>
                                                    <li class="v-80">80</li>
                                                    <li class="v-90">90</li>
                                                    <li class="v-100">100</li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="meter-chart-bottom">
                                            <ul>
                                                <li>
                                                    <span>24kW</span>
                                                    <label>System Size</label>
                                                </li>
                                                <li>
                                                    <span>23 May 2018</span>
                                                    <label>Install Date</label>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="meter-chart-box">
                                        <div class="meter-chart-title">
                                            <span class="meterstatus red"></span>
                                            <span class="onlinestatus">(2)</span>Padmaben Shah
                                        </div>
                                        <div class="GaugeMeter" id="PreviewGaugeMeter_2" data-percent="33" data-size="320" data-color="#fc5666" data-back="#eaeff6" data-animate_gauge_colors=false data-animate_text_colors=true data-width="20" data-label="Performance" data-style="Arch" data-text="<font style='color:#fc5666;font-size:30px;Font-Weight:600;'>33</font>" data-append="<font style='color:#fc5666; font-size:30px;Font-Weight:300;'>%</font>">
                                            <div class="meterValue">
                                                <ul>
                                                    <li class="v-0">0</li>
                                                    <li class="v-10">10</li>
                                                    <li class="v-20">20</li>
                                                    <li class="v-30">30</li>
                                                    <li class="v-40">40</li>
                                                    <li class="v-50">50</li>
                                                    <li class="v-60">60</li>
                                                    <li class="v-70">70</li>
                                                    <li class="v-80">80</li>
                                                    <li class="v-90">90</li>
                                                    <li class="v-100">100</li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="meter-chart-bottom">
                                            <ul>
                                                <li>
                                                    <span>24kW</span>
                                                    <label>System Size</label>
                                                </li>
                                                <li>
                                                    <span>23 May 2018</span>
                                                    <label>Install Date</label>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="meter-chart-box">
                                        <div class="meter-chart-title">
                                            <span class="meterstatus green"></span>Kalpana Patel
                                        </div>
                                        <div class="GaugeMeterEdit">
                                            <div class="edtiChart">
                                                <span class="configur_status">Not Configured</span>
                                                <button class="edit_btn">Edit</button>
                                            </div>
                                        </div>
                                        <div class="meter-chart-bottom">
                                            <ul>
                                                <li>
                                                    <span>24kW</span>
                                                    <label>System Size</label>
                                                </li>
                                                <li>
                                                    <span>23 May 2018</span>
                                                    <label>Install Date</label>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="meter-chart-box">
                                        <div class="meter-chart-title">
                                            <span class="meterstatus green"></span>Anand Auto Vehicle
                                        </div>
                                        <div class="GaugeMeter" id="PreviewGaugeMeter_2" data-percent="66" data-size="320" data-color="#e7ae0e" data-back="#eaeff6" data-animate_gauge_colors=false data-animate_text_colors=true data-width="20" data-label="Performance" data-style="Arch" data-text="<font style='color:#e7ae0e;font-size:30px;Font-Weight:600;'>66</font>" data-append="<font style='color:#e7ae0e; font-size:30px;Font-Weight:300;'>%</font>">
                                            <div class="meterValue">
                                                <ul>
                                                    <li class="v-0">0</li>
                                                    <li class="v-10">10</li>
                                                    <li class="v-20">20</li>
                                                    <li class="v-30">30</li>
                                                    <li class="v-40">40</li>
                                                    <li class="v-50">50</li>
                                                    <li class="v-60">60</li>
                                                    <li class="v-70">70</li>
                                                    <li class="v-80">80</li>
                                                    <li class="v-90">90</li>
                                                    <li class="v-100">100</li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="meter-chart-bottom">
                                            <ul>
                                                <li>
                                                    <span>24kW</span>
                                                    <label>System Size</label>
                                                </li>
                                                <li>
                                                    <span>23 May 2018</span>
                                                    <label>Install Date</label>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="map1">
                            Map
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>

    $(function () {
        $('[rel="popover"]').popover({
            container: 'body',
            html: true,
            content: function () {
                var clone = $($(this).data('popover-content')).clone(true).removeClass('hide');
                return clone;
            }
        }).click(function (e) {
            e.preventDefault();
        });
    });

    /* Popover */

    (function ($) {

    }(jQuery));

    $(".pop").popover({
        trigger: "manual",
        content: function () {
            return $('#popover-wrapper').html();
        },
        html: true,
        animation: false
    }).on("mouseenter", function () {
        var _this = this;
        $(this).popover("show");
        $(".popover").on("mouseleave", function () {
            $(_this).popover('hide');
        });
        $(".close").on("mousedown", function () {
            $(_this).popover('hide');
        });
    }).on("mouseleave", function () {
        var _this = this;
        setTimeout(function () {
            if (!$(".popover:hover").length) {
                $(_this).popover("hide");
            }
        }, 100);
    })

    /**/
</script>
<script>
    var arraydatacount = 0;
    var popupcontactlist = Array();

    $('#searchtext').keyup(function(event)
    {
        if (event.keyCode == 13) {
            search_data('changesearch', '<?= $path_comman ?>', popupcontactlist);
        }
    });

    $('body').on('click', '#common_tb a', function(e) {
        $.ajax({
            type: "POST",
            url: $(this).attr('href'),
            data: {
                result_type: 'ajax', searchreport: $("#searchreport").val(), perpage: $("#perpage").val(), searchtext: $("#searchtext").val(), sortfield: $("#sortfield").val(), sortby: $("#sortby").val()
            },
            beforeSend: function() {
                $.blockUI({message: '<?= '<img src="' . base_url('images') . '/ajaxloader.gif" border="0" align="absmiddle"/>' ?> Please Wait...'});
            },
            success: function(html) {

                $("#common_div").html(html);
                try
                {
                    for(i=0;i<popupcontactlist.length;i++)
                    {
                        $('.mycheckbox:checkbox[value='+popupcontactlist[i]+']').attr('checked',true)
                    }
                }
                catch(e){}
                $.unblockUI();
            }
        });
        return false;

    });

    $('body').on('click','#selecctall',function(e)
    {
        if(this.checked) { // check select status
            $('.mycheckbox').each(function() { //loop through each checkbox

                this.checked = true;  //select all checkboxes with class "mycheckbox" 

                var arrayindex = jQuery.inArray( parseInt(this.value), popupcontactlist );

                if(arrayindex == -1)
                {
                    popupcontactlist[arraydatacount++] = parseInt(this.value);
                }             
            });
        } else {
            $('.mycheckbox').each(function() { //loop through each checkbox

                this.checked = false; //deselect all checkboxes with class "mycheckbox"

                var arrayindex = jQuery.inArray( parseInt(this.value), popupcontactlist );

                if(arrayindex >= 0)
                {
                    popupcontactlist.splice( arrayindex, 1 );
                    arraydatacount--;
                }

            });        
        }
        $("#cnt_selected").text(popupcontactlist.length + " Record(s) Selected");
          
    });

    /*$('body').on('click', '#selecctall', function(e) {
        if (this.checked) { // check select status
            $('.checkbox1').each(function() { //loop through each checkbox
                this.checked = true;  //select all checkboxes with class "checkbox1"              
            });
        } else {
            $('.checkbox1').each(function() { //loop through each checkbox
                this.checked = false; //deselect all checkboxes with class "checkbox1"                      
            });
        }
    });*/

    $('#allcheck').click(function() {
        var val = $('#delete_all').val();
        if (val != '')
        {
            delete_all_multipal(val, '<?= $path_comman ?>', popupcontactlist);

            arraydatacount = 0;
            popupcontactlist = Array();
        }
        else
        {
            $.confirm({'title': 'Alert', 'message': "<strong><?= $this->lang->line('select_oparation')?></strong>", 'buttons': {'ok': {'class': 'btn_center'}}});
        }
    });

    $('body').on('click','.mycheckbox',function(e){
    
        if($('.mycheckbox:checkbox[value='+parseInt(this.value)+']:checked').length)
        {   
          var arrayindex = jQuery.inArray( parseInt(this.value), popupcontactlist );
          if(arrayindex == -1)
          {       
            popupcontactlist[arraydatacount++] = parseInt(this.value);
          }

            if ($('.mycheckbox:checked').length == $('.mycheckbox').length) {
                $('#selecctall').prop('checked', true); // Checks it   
            }
        }
        else
        {
          var arrayindex = jQuery.inArray( parseInt(this.value), popupcontactlist );
          if(arrayindex >= 0)
          {
            popupcontactlist.splice( arrayindex, 1 );
            $('#selecctall').prop('checked', false); // Checks it
            arraydatacount--;
          }
        }
        $("#cnt_selected").text(popupcontactlist.length + " Record(s) Selected");

    });

    function remove_selection() {
      var cnt = popupcontactlist.length;
      for(i=0;i<popupcontactlist.length;i++)
      {
        $('.mycheckbox:checkbox[value='+popupcontactlist[i]+']').attr('checked',false);
      }
        $('#selecctall').attr('checked',false);
        popupcontactlist = Array();
        $("#cnt_selected").text("0 Record(s) Selected");
        arraydatacount = 0;

    }
    
    
    function set_loader()
    {
         $.blockUI({message: '<?= '<img src="' . base_url('images') . '/ajaxloader.gif" border="0" align="absmiddle"/>' ?> Please Wait...'});
    }    
</script>
<script>
    $(document).ready(function () {
        $(".GaugeMeter").gaugeMeter();
        var tables = $("table.StickyHeader");
    });
</script>
<script type="text/javascript" src="<?= $this->config->item('js_path') ?>custom_function.js"></script>
<script type="text/javascript" src="<?= $this->config->item('js_path') ?>GaugeMeter.js"></script>