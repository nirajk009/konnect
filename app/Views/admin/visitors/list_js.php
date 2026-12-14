
<?php
  $viewname = $this->router->uri->segments[2];
  $path_comman = $this->config->item('admin_base_url') . $viewname . '/';
  $admin_session = $this->session->userdata($this->lang->line('admin_session'));
  $flash = !empty($flash_response) ? $flash_response : $this->session->flashdata('response');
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

    function showVisitorToast(message, type) {
        type = type || 'success';
        var $toast = $('#visitor_action_toast');

        if (!$toast.length) {
            return;
        }

        $toast.removeClass('toast-success toast-error');
        $toast.addClass('toast-' + type);

        var iconHtml = '<i class="fas fa-check-circle"></i>';
        if (type === 'error') {
            iconHtml = '<i class="fas fa-exclamation-circle"></i>';
        }

        $toast.html(iconHtml + ' <span>' + message + '</span>');
        $toast.addClass('show');

        if (window.visitorToastTimer) {
            clearTimeout(window.visitorToastTimer);
        }

        window.visitorToastTimer = setTimeout(function () {
            $toast.removeClass('show');
        }, 3500);
    }

    <?php if (!empty($flash) && is_array($flash) && !empty($flash['message'])): ?>
        $(document).ready(function () {
            showVisitorToast(<?= json_encode($flash['message']) ?>, <?= json_encode(($flash['status'] ?? '') == $this->lang->line('message_type_success') || ($flash['status'] ?? '') == 'success' || ($flash['status'] ?? '') == 1 ? 'success' : 'error') ?>);
        });
    <?php endif; ?>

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

    function deleteVisitorConfirm(id, path) {
      if (typeof swal === 'function') {
        swal({
          title: 'Are you sure?',
          text: 'Do you really want to delete this visitor?',
          type: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#DD6B55',
          confirmButtonText: 'Yes, delete it!',
          cancelButtonText: 'Cancel',
          closeOnConfirm: true
        }, function(isConfirm) {
          if (isConfirm) {
            deleteVisitorRecord(id, path);
          }
        });
      } else if (confirm('Do you really want to delete this visitor?')) {
        deleteVisitorRecord(id, path);
      }
    }

    function deleteVisitorRecord(id, path) {
      var $row = $('#visitor_row_' + id);
      $row.css('opacity', '0.5');

      $.ajax({
        type: 'POST',
        url: path + 'ajax_delete_all',
        dataType: 'json',
        data: { single_remove_id: id },
        success: function(response) {
          if (!response || response.success !== true) {
            $row.css('opacity', '1');
            showVisitorToast(response && response.message ? response.message : 'Visitor could not be deleted.', 'error');
            return;
          }

          $row.fadeOut(250, function() {
            $(this).remove();
            if ($('#common_div tbody tr[data-visitor-id]').length === 0) {
              $('#common_div tbody').html('<tr><td class="text-center" colspan="100%">No records found.</td></tr>');
            }
          });
          showVisitorToast(response.message || 'Visitor deleted successfully.', 'success');
        },
        error: function(xhr) {
          $row.css('opacity', '1');
          var message = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Visitor could not be deleted. Please try again.';
          showVisitorToast(message, 'error');
        }
      });
    }

    $(document).on("change", ".record_status", function(){
      var $checkbox = $(this);
      var id = $checkbox.data("value");
      var status = $checkbox.is(':checked') ? 1 : 0;
      var previousStatus = status === 1 ? 0 : 1;

      $checkbox.prop('disabled', true);
      $.ajax({
        type: 'POST',
        url: "<?php echo $path_comman; ?>status_update/" + id,
        dataType: 'json',
        data: { status: status },
        success: function(response) {
          $checkbox.prop('disabled', false);
          if (response && response.success === true) {
            $checkbox.val(status);
            showVisitorToast(response.message || 'Visitor status updated successfully.', 'success');
            return;
          }

          $checkbox.prop('checked', previousStatus === 1).val(previousStatus);
          showVisitorToast(response && response.message ? response.message : 'Visitor status could not be updated.', 'error');
        },
        error: function(xhr) {
          $checkbox.prop('disabled', false);
          $checkbox.prop('checked', previousStatus === 1).val(previousStatus);
          var message = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Visitor status could not be updated. Please try again.';
          showVisitorToast(message, 'error');
        }
      });
    });

</script>
