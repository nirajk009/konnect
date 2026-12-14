
<?php
  $viewname = $this->router->uri->segments[2];
  if(isset($inner_uri))
  {
    $path_comman = $this->config->item('admin_base_url') . $viewname . '/'.$inner_uri;
  }
  else
  {
    $path_comman = $this->config->item('admin_base_url') . $viewname . '/';  
  }
  
  $admin_session = $this->session->userdata($this->lang->line('admin_session'));
  ?>
  <?php
  if (isset($sortby) && $sortby == 'asc') {
      $sorttypepass = 'desc';
  } else {
      $sorttypepass = 'asc';
  }
 
$result = $this->Common_function_model->getmultiple_tables_records('chat_shutdowntime',array('sub_amount'));
    
?>
<?php
 $searchsort_session = $this->session->userdata('user_master_sortsearchpage_data');
     
?>
<script type="text/javascript">

  <?php
    $searchsort_session = $this->session->userdata('user_master_sortsearchpage_data');
      if(!empty($searchsort_session['uri_segment']) && (isset($page) && $page == 1))
      {   
        
        $path_comman1 = $this->config->item('admin_base_url') . $viewname . '/'.$searchsort_session['uri_segment']; ?>

    $(document).ready(function(){
      $.ajax({
            type: "POST",
            url: '<?=$path_comman1?>',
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
    })

        <?php
      }
    ?>
</script>
<script>
 
   function load_ajax_list(){
     <?php  $path_comman1 = $this->config->item('admin_base_url') . $viewname . '/'.$searchsort_session['uri_segment']; ?>
  var url_path = $('#page_url').val();
  if(url_path == '')
  {
    var url_path = '<?=$path_comman1?>';
  }
     $.ajax({
            type: "POST",
            url: url_path,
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
   }
    var arraydatacount = 0;
    var popupcontactlist = Array();
    
    function clear_data(){
        $(".closeicon").addClass('hidden');
        $('#searchtext').val('');
        search_data('changesearch', '<?= $path_comman ?>', popupcontactlist);
    }

    $('#searchtext').keyup(function(event)
    {
        // if (event.keyCode == 13) {
            search_data('changesearch', '<?= $path_comman ?>', popupcontactlist);
            $(".closeicon").removeClass('hidden');
        // }
    });

    $('body').on('click', '#common_tb a', function(e) {
      $('#page_url').val($(this).attr('href'));
        $.ajax({
            type: "POST",
            url: $(this).attr('href'),
            data: {
                result_type: 'ajax', searchreport: $("#searchreport").val(), perpage: $("#perpage").val(), searchtext: $("#searchtext").val(), sortfield: $("#sortfield").val(), sortby: $("#sortby").val(), chapter_id: $("#chapter_id").val(), city_id: $("#city_id").val()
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
     $(document).on("change","#city_id",function(){
       search_data('changesearch', '<?= $path_comman ?>', popupcontactlist);
    });
    $(document).on("change","#chapter_id",function(){
       search_data('changesearch', '<?= $path_comman ?>', popupcontactlist);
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

    $(document).on("click",".record_status",function(e){

      var id = $(this).data("value");
      var pstatus = $(this).data("pstatus");
      
      var value = $(this).val();
      
      var msgCon = (value == 1) ? 'inactive' : 'active';
      if(pstatus != '')
      {
        if((pstatus == 2 && (value == 0 || value == 2)) || (pstatus == 0 && (value == 0 || value == 2)))
        {
          $.confirm({'title': 'CONFIRM', 'message': " <strong class='confirm_font'>Parent user of this user is not active so kindly active parent before active child user.</strong>", 'buttons': {'Okay': {'class': '',
                  'action': function() {
                     //$(this).prop('checked', false).trigger("click");
                  }}}});
                      

        }
      }
      
      if(value == 2)
      {
        $.confirm({'title': 'CONFIRM', 'message': " <strong class='confirm_font'>Are you sure you want to active this user? </strong><strong> If you active user then you are not able to change parent user and amount assign to all parent user.</strong>", 'buttons': {'Yes /': {'class': '',
                'action': function() {
                   value = value == 1 ? 0 : 1;
                   
                  var url = "<?php echo $path_comman; ?>";
                  //e.preventDefault();
                  status_change(value,id,url,'',this);

                }}, ' No': {'class': 'special',
                'action': function() {
                  //$(this).trigger('click');
                  load_ajax_list();
                }}}});
      }
      else
      {
        $.confirm({'title': 'CONFIRM', 'message': " <strong class='confirm_font'>Are you sure you want to "+msgCon+"?</strong>", 'buttons': {'Yes /': {'class': '','action': function() {
        value = value == 1 ? 0 : 1;
          var url = "<?php echo $path_comman; ?>";
          e.preventDefault();
          status_change(value,id,url,'',this);  
          }}, ' No': {'class': 'special',
                'action': function() {

                  // $(this).trigger('click');
                   load_ajax_list();

                }}}});
      }
      
    })

    $(document).on("click",".import_user",function(e){

        $('#import_user_list').modal('show');
    })
    $(document).on("click",".renew_user",function(e){
        var sub_amout = $(this).data('subamt');
        var totalsubamt = sub_amout -$(this).data('amt');
        $('.modal-body .rewnewincome').html($(this).data('amt'));
        $('.modal-body .uname').html($(this).data('name'));
        $('.modal-body .totalrewnewincome').html(totalsubamt);
        $('.modal-body #renew_amount').val(totalsubamt);
        $('.modal-body #renew_amount_original').val(sub_amout);
        $('.modal-body #wallat_amount').attr('value',$(this).data('amt'));

        $('.modal-body #renew_user_id').val($(this).data('id'));
        $('#renewMembership').modal('show');
    })
    /*$(document).on('submit','#renew_form', function(event){
        event.preventDefault();
    $.confirm({'title': 'CONFIRM', 'message': " <strong class='confirm_font'>CONFIRM</strong><strong> Are you sure you want renew membership ? " + "</strong>", 'buttons': {'Yes /': {'class': '',
                'action': function() {
                   //$('renew_form').submit();
                   //$('#renew_form').modal('hide');
                   $.ajax({
                        url:'<?php //echo $this->config->item("admin_base_url")."user_management/renew_membership"; ?>',
                        method:"POST",
                        data:{renew_user_id: $("#renew_user_id").val(), renew_amount: $("#renew_amount").val()},
                        //contentType:false,
                        //cache:false,
                        //processData:false,
                        success:function(data){
                            //$('#renewMembership').modal('hide');
                             window.location.reload();
                            //alert(data);
                        }
                    })
                }}, ' No': {'class': 'special'}}});

});*/
    $(document).on('submit','#import_form', function(event){
        event.preventDefault();
        $.ajax({
            url:'<?php echo $this->config->item("admin_base_url")."user_management/import_user"; ?>',
            method:"POST",
            data:new FormData(this),
            contentType:false,
            cache:false,
            processData:false,
            success:function(data){
                $('#import_user_list').modal('hide');
                $('#file').val('');
                alert(data);
            }
        })
    });
 $('.nav-tabs li').click(function(){
        
        $(this).parent('ul').children('li').removeClass('active');
        var divid = $(this).children('a').attr('href');

        $(this).addClass('active');
        $('.tab-pane').removeClass('show');
    })
 $('#year').change(function(){
    var amt = $('#renew_amount').attr('value');
    var renew_amount_original = $('#renew_amount_original').attr('value');
    var wallat_amount = $('#wallat_amount').attr('value');
    
    var year = $(this).val();
    var final_amount = (parseFloat(renew_amount_original)*parseFloat(year))-parseFloat(wallat_amount);
    var amt = $('#renew_amount').attr('value',final_amount);
    $('.totalrewnewincome').text(final_amount);
 });
</script>
