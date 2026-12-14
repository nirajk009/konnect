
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

    $('#select_year').on('select2:open', function () {
        var $yearSearch = $('.select2-container--open .select2-search__field');
        $yearSearch.attr('inputmode', 'numeric').attr('maxlength', '4');
        $yearSearch.off('input.yearNumbers').on('input.yearNumbers', function () {
            this.value = this.value.replace(/\D/g, '').slice(0, 4);
        });
    });

    function showBusinessTransactionToast(message, type) {
        type = type || 'success';
        var $toast = $('#business_transaction_toast');
        if (!$toast.length) {
            return;
        }

        $toast.removeClass('toast-success toast-error').addClass('toast-' + type);
        var icon = type === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle';
        $toast.html('<i class="fas ' + icon + '"></i> <span>' + message + '</span>').addClass('show');

        if (window.businessTransactionToastTimer) {
            clearTimeout(window.businessTransactionToastTimer);
        }
        window.businessTransactionToastTimer = setTimeout(function () {
            $toast.removeClass('show');
        }, 3500);
    }

    <?php if (!empty($flash) && is_array($flash) && !empty($flash['message'])): ?>
        $(document).ready(function () {
            showBusinessTransactionToast(<?= json_encode($flash['message']) ?>, <?= json_encode(($flash['status'] ?? '') == $this->lang->line('message_type_success') || ($flash['status'] ?? '') == 'success' || ($flash['status'] ?? '') == 1 ? 'success' : 'error') ?>);
        });
    <?php endif; ?>

    function clear_data(){
        $(".closeicon").addClass('hidden');
        $('#searchtext').val('');
        search_data('changesearch', '<?= $path_comman ?>', popupcontactlist);
    }
    $(".user_listing").select2();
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
                  result_type: 'ajax', searchreport: $("#searchreport").val(), perpage: $("#perpage").val(), searchtext: $("#searchtext").val(), sortfield: $("#sortfield").val(), sortby: $("#sortby").val(),month:$("#select_month").val(), year:$("#select_year").val(), chapter_id: $("#chapter_id").val()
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

    function deleteBusinessTransactionConfirm(id, path) {
      if (typeof swal === 'function') {
        swal({
          title: 'Are you sure?',
          text: 'Do you really want to delete this business transaction?',
          type: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#DD6B55',
          confirmButtonText: 'Yes, delete it!',
          cancelButtonText: 'Cancel',
          closeOnConfirm: true
        }, function(isConfirm) {
          if (isConfirm) {
            deleteBusinessTransactionRecord(id, path);
          }
        });
      } else if (confirm('Do you really want to delete this business transaction?')) {
        deleteBusinessTransactionRecord(id, path);
      }
    }

    function deleteBusinessTransactionRecord(id, path) {
      var $row = $('#business_transaction_row_' + id);
      $row.css('opacity', '0.5');

      $.ajax({
        type: 'POST',
        url: path + 'ajax_delete_all',
        dataType: 'json',
        data: { single_remove_id: id },
        success: function(response) {
          if (!response || response.success !== true) {
            $row.css('opacity', '1');
            showBusinessTransactionToast(response && response.message ? response.message : 'Business transaction could not be deleted.', 'error');
            return;
          }

          $row.fadeOut(250, function() {
            $(this).remove();
            if ($('#common_div tbody tr[data-business-transaction-id]').length === 0) {
              $('#common_div tbody').html('<tr><td class="text-center" colspan="100%">No records found.</td></tr>');
            }
          });
          showBusinessTransactionToast(response.message || 'Business transaction deleted successfully.', 'success');
        },
        error: function(xhr) {
          $row.css('opacity', '1');
          var message = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Business transaction could not be deleted. Please try again.';
          showBusinessTransactionToast(message, 'error');
        }
      });
    }
	$(document).on("click",".record_status",function(e){

      var id = $(this).data("value");
      var value = $(this).val();
      value = value == 1 ? 0 : 1;
      var url = "<?php echo $path_comman; ?>";
      e.preventDefault();
      status_change(value,id,url,'',this);
    })

   $(document).on("change",".select_month",function(){

      search_data('changesearch', '<?= $path_comman ?>', popupcontactlist);
  });

  $(document).on("change",".select_year",function(){
     search_data('changesearch', '<?= $path_comman ?>', popupcontactlist);
  });
  $(document).on("change",".chapter_namecls",function(){
     search_data('changesearch', '<?= $path_comman ?>', popupcontactlist);
  });
  
</script>
