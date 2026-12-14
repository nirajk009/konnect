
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
    var certificateToastTimer;
    var certificateSortRequest = null;

    function showCertificateToast(message, type){
      var toast = $("#certificate_action_toast");
      var toastClass = type == "success" ? "certificate-toast-success" : "certificate-toast-error";

      clearTimeout(certificateToastTimer);
      toast.stop(true, true)
        .removeClass("certificate-toast-success certificate-toast-error")
        .addClass(toastClass)
        .text(message)
        .fadeIn(150);

      certificateToastTimer = setTimeout(function(){
        toast.fadeOut(250);
      }, 2500);
    }

    function clear_data(){
        $(".closeicon").addClass('hidden');
        $('#searchtext').val('');
        search_data('changesearch', '<?= $path_comman ?>', popupcontactlist);
    }

    $('#searchtext').keyup(function(event)
    {
        search_data('changesearch', '<?= $path_comman ?>', popupcontactlist);
        $(".closeicon").removeClass('hidden');
    });

    $('body').on('click', '#common_tb a', function(e) {
        $.ajax({
            type: "POST",
            url: $(this).attr('href'),
            data: {
                result_type: 'ajax', searchreport: $("#searchreport").val(), perpage: $("#perpage").val(), searchtext: $("#searchtext").val(), sortfield: $("#sortfield").val(), sortby: $("#sortby").val(), username_sort: $("#username_sort").val(), title_sort: $("#title_sort").val(), month_sort: $("#month_sort").val(), year_sort: $("#year_sort").val(), sort_priority: $("#sort_priority").val()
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
            },
            error: function(){
                showCertificateToast("Certificate list could not be loaded.", "error");
            },
            complete: function(){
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
          if (response.success) {
            checkbox.value = response.status;
            var message = response.status == 1
              ? "Certificate activated successfully."
              : "Certificate inactivated successfully.";
            showCertificateToast(message, "success");
          }
          else {
            checkbox.checked = previous_status == 1;
            checkbox.value = previous_status;
            showCertificateToast("Certificate status could not be updated.", "error");
          }
        },
        error: function(){
          checkbox.checked = previous_status == 1;
          checkbox.value = previous_status;
          showCertificateToast("Certificate status could not be updated.", "error");
        },
        complete: function(){
          checkbox.disabled = false;
        }
      });
    });

    function refreshCertificateSorting(){
      if(certificateSortRequest){
        certificateSortRequest.abort();
      }

      certificateSortRequest = $.ajax({
        type: "POST",
        url: '<?php echo $this->config->item('admin_base_url').'user_certificate_management/'; ?>',
        data: {
          result_type: 'ajax',
          allflag: 'changesorting',
          searchtext: $("#searchtext").val(),
          sortfield: $("#sortfield").val(),
          sortby: $("#sortby").val(),
          username_sort: $("#username_sort").val(),
          title_sort: $("#title_sort").val(),
          month_sort: $("#month_sort").val(),
          year_sort: $("#year_sort").val(),
          sort_priority: $("#sort_priority").val()
        },
        success: function(html){
          $("#common_div").html(html);
        },
        error: function(xhr, status){
          if(status != "abort"){
            showCertificateToast("Certificate sorting could not be applied.", "error");
          }
        },
        complete: function(){
          certificateSortRequest = null;
        }
      });
    }

  function applyCertificateColumnSort(field){
    var input = $("#" + field + "_sort");
    var priority = $("#sort_priority").val().split(',').filter(Boolean);

    input.val(input.val() == "desc" ? "asc" : "desc");
    priority = [field].concat(priority.filter(function(item){
      return item != field;
    }));
    $("#sort_priority").val(priority.join(','));
    refreshCertificateSorting();
  }

  function deleteCertificateConfirm(id, viewname){
    $.confirm({
      title: 'CONFIRM',
      message: "<strong>" + confirm_sigle_delete_msg + "</strong>",
      buttons: {
        'Yes /': {
          class: '',
          action: function(){
            deleteCertificateRecord(id, viewname);
          }
        },
        ' No': {class: 'special'}
      }
    });
  }

  function deleteCertificateRecord(id, viewname){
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
          showCertificateToast("Certificate could not be deleted.", "error");
          return;
        }

        $("#certificate_row_" + response.deleted_id).fadeOut(250, function(){
          $(this).remove();
        });
        showCertificateToast("Certificate deleted successfully.", "success");
      },
      error: function(xhr){
        var message = "Certificate could not be deleted.";

        if(xhr.responseJSON && xhr.responseJSON.message){
          message = xhr.responseJSON.message;
        }
        showCertificateToast(message, "error");
      },
      complete: function(){
        $('#common_div').unblock();
      }
    });
  }

</script>
