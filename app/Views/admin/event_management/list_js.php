
<?php
  $viewname = $this->router->uri->segments[2];
  $path_comman = $this->config->item('admin_base_url') . $viewname . '/';
  $admin_session = $this->session->userdata($this->lang->line('admin_session'));
  ?>
  <?php
  if (isset($sortby) && $sortby == 'asc') {
      $sorttypepass = 'desc';
  } else {
      $sorttypepass = 'asc';
  }
?>
<script>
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

    var eventToastTimer;

    function showEventToast(message, type){
      var toast = $("#event_action_toast");
      var toastClass = type == "success" ? "event-toast-success" : "event-toast-error";

      clearTimeout(eventToastTimer);
      toast.stop(true, true)
        .removeClass("event-toast-success event-toast-error")
        .addClass(toastClass)
        .text(message)
        .fadeIn(150);

      eventToastTimer = setTimeout(function(){
        toast.fadeOut(250);
      }, 2500);
    }

    function deleteEventConfirm(id, viewname){
      $.confirm({
        title: 'CONFIRM',
        message: "<strong>" + confirm_sigle_delete_msg + "</strong>",
        buttons: {
          'Yes /': {
            class: '',
            action: function(){
              deleteEventRecord(id, viewname);
            }
          },
          ' No': {class: 'special'}
        }
      });
    }

    function deleteEventRecord(id, viewname){
      $.ajax({
        type: "POST",
        url: viewname + "ajax_delete_all",
        dataType: "json",
        data: {myarray: [], single_remove_id: id},
        beforeSend: function(){
          $('#common_div').block({message: 'Loading...'});
        },
        success: function(response){
          if(response.success !== true){
            showEventToast("Event could not be deleted.", "error");
            return;
          }

          $("#event_row_" + response.deleted_id).fadeOut(250, function(){
            $(this).remove();
          });
          showEventToast("Event deleted successfully.", "success");
        },
        error: function(xhr){
          var message = "Event could not be deleted.";
          if(xhr.responseJSON && xhr.responseJSON.message){
            message = xhr.responseJSON.message;
          }
          showEventToast(message, "error");
        },
        complete: function(){
          $('#common_div').unblock();
        }
      });
    }

    $(document).on("change", ".record_status", function(){
      var checkbox = this;
      var id = $(checkbox).data("value");
      var status = checkbox.checked ? 1 : 0;
      var previous_status = status == 1 ? 0 : 1;
      var url = "<?php echo $path_comman; ?>status_update/" + id;

      checkbox.disabled = true;

      $.ajax({
        type: "POST",
        url: url,
        dataType: "json",
        data: {status: status},
        success: function(response){
          if (response && response.success) {
            checkbox.value = response.status;
            var message = response.status == 1
              ? "Event activated successfully."
              : "Event inactivated successfully.";
            showEventToast(message, "success");
          }
          else {
            checkbox.checked = previous_status == 1;
            checkbox.value = previous_status;
            showEventToast("Event status could not be updated.", "error");
          }
        },
        error: function(){
          checkbox.checked = previous_status == 1;
          checkbox.value = previous_status;
          showEventToast("Event status could not be updated.", "error");
        },
        complete: function(){
          checkbox.disabled = false;
        }
      });
    });

  function status_approve(id,user_id){
      $.ajax({
            type: "POST",
            url: '<?php echo $this->config->item('admin_base_url').'event_management/approve_event'; ?>',
            data: {id:id,user_id:user_id},
            success: function(html) {
                window.location.reload();
            }
      });
  }

  function status_reject(id){
      $.ajax({
            type: "POST",
            url: '<?php echo $this->config->item('admin_base_url').'event_management/reject_event'; ?>',
            data: {id:id},
            success: function(html) {
                window.location.reload();
            }
      });
  }

</script>
