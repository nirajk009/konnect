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
$viewname = $this->router->uri->segments[2];
$path_comman = $this->config->item('admin_base_url') . $viewname . '/';
$admin_session = $this->session->userdata($this->lang->line('solar_portal_admin_session'));
?>

<section>
    <div id="content">
        <div class="pageTitle">
            <div class="pageName"><?= $this->lang->line('chapter_long') ?></div>
            <div class="renesys-breadcrumb">
                <ul>
                    <li><?= $this->lang->line('chapter_long') ?> </li>
                                        <!--<li><a href="#">Events</a> /</li>-->
                                        <!--<li><a href="#">Event log</a></li>-->
                </ul>
            </div>
        </div>
        <!-- content start -->
        <div class="content-card">
            <div class="tp-controls">
                <div class="row">
                    <div class="col-md-5 col-sm-12 col-xs-12">
                        <div class="row">
                            <div class="col-md-2 col-sm-2 col-xs-12">
                                <div class="form-group custom-select">
                                    <!--<div class="renesys-breadcrumb">
                                        <ul>
                                            <li>Renesys /</li>
                                            <li><a href="#">Events</a> /</li>
                                            <li><a href="#">Event log</a></li>
                                        </ul>
                                    </div>-->   
                                    <?php $per_page = per_page_array(); ?>
                                    <select class="form-control" name="DataTables_Table_0_length" size="1" aria-controls="DataTables_Table_0" onchange="changepages('<?= $path_comman ?>', popupcontactlist);" id="perpage">
                                        <?php
                                        foreach ($per_page as $key => $value) {
                                            ?>
                                            <option <?php
                                            if (!empty($perpage) && $perpage == $value) {
                                                echo 'selected="selected"';
                                            }
                                            ?> value="<?= $key ?>"><?= $value ?></option>
                                                <?php
                                            }
                                            ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3 col-sm-3 col-xs-12">
                                <div class="form-group custom-select">
                                    <select class="form-control" name="DataTables_Table_0_length" size="1" aria-controls="DataTables_Table_0" id="delete_all">
                                        <option value="">Select</option>
                                        <option value="<?php echo $this->lang->line('delete_short'); ?>"><?php echo $this->lang->line('delete'); ?></option>
                                        <option value="<?php echo $this->lang->line('active_short'); ?>"><?php echo $this->lang->line('active'); ?></option>
                                        <option value="<?php echo $this->lang->line('inactive_short'); ?>"><?php echo $this->lang->line('inactive'); ?></option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2 col-sm-2 col-xs-12">
                                <div class="form-group">
                                    <button class="btn btn-theme" id="allcheck" data-type="danger" title="<?php echo $this->lang->line('submit_operation'); ?>">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-7 col-sm-12 col-xs-12 pull-right text-right">
                        <div class="row">
                            <input class="" type="hidden" name="uri_segment" id="uri_segment" value="<?= !empty($uri_segment) ? $uri_segment : '0' ?>">

                            <input type="text" class="form-control header_search" name="searchtext" id="searchtext" aria-controls="DataTables_Table_0" placeholder="<?php echo $this->lang->line('search_record'); ?>name, descrption and city name " title="<?php echo $this->lang->line('search_record'); ?>name, descrption and city name " value="<?= !empty($searchtext) ? $searchtext : '' ?>">

                            <button onclick="search_data('changesearch', '<?= $path_comman ?>', popupcontactlist)" class="btn btn-theme"  title="<?php echo $this->lang->line('search_record'); ?>">Search </button>


                            <button class="btn btn-theme" title="<?php echo $this->lang->line('view_all'); ?>" onclick="clearfilter_data('<?= $path_comman ?>')" title="Reset">View all</button>

                            <a class="btn btn-theme" title="<?= $this->lang->line('add_record') ?>" href="<?= base_url('admin/' . $viewname . '/add_record'); ?>">Add new <?= strtolower($this->lang->line('chapter_short')) ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="content-card">
            <div class="col-sm-12">
                <div class="text-center">
                    <div id="div_msg">
                        <?php
                        if (null !== ($this->session->flashdata('response')) && false !== $this->session->flashdata('response')) {
                            $flash = $this->session->flashdata('response');
                            if ($flash['status'] === 'failed') {
                                ?>
                                <div class="alert alert-danger">
                                    <a href="javascript:void(0)" class="close close-message" aria-label="close" title="Close">&times;</a>
                                <?php echo $flash['message']; ?>
                                </div>
                                <?php } else { ?>
                                <div class="alert alert-success">
                                    <a href="javascript:void(0)" class="close close-message" aria-label="close" title="Close">&times;</a>
                                <?php echo $flash['message']; ?>
                                </div>
                                <?php
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
            <div class="list-content">
                <div class="table-responsive">
                    <div id="common_div">
                        <?= view('admin/' . $viewname . '/ajax_list') ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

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

</script>
<script type="text/javascript" src="<?= $this->config->item('js_path') ?>custom_function.js"></script>