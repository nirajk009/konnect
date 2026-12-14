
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
    var chapterToastTimer;

    function showChapterToast(message, type){
      var toast = $("#chapter_action_toast");
      var toastClass = type == "success" ? "chapter-toast-success" : "chapter-toast-error";

      if(!toast.length){
        return;
      }

      clearTimeout(chapterToastTimer);
      toast.stop(true, true)
        .removeClass("chapter-toast-success chapter-toast-error")
        .addClass(toastClass)
        .text(message)
        .fadeIn(150);

      chapterToastTimer = setTimeout(function(){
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

    function deleteChapterConfirm(id, viewname, isAssigned){
      if(isAssigned == 1){
        $.confirm({
          title: 'ALERT',
          message: "<strong class='confirm_font'>Chapter is assigned to a user and cannot be deleted.</strong>",
          buttons: {
            Okay: {class: ''}
          }
        });
        return;
      }

      $.confirm({
        title: 'CONFIRM',
        message: "<strong>" + confirm_sigle_delete_msg + "</strong>",
        buttons: {
          'Yes /': {
            class: '',
            action: function(){
              deleteChapterRecord(id, viewname);
            }
          },
          ' No': {class: 'special'}
        }
      });
    }

    function deleteChapterRecord(id, viewname){
      var $row = $("#chapter_row_" + id);

      $.ajax({
        type: "POST",
        url: viewname + "ajax_delete_all",
        dataType: "json",
        data: {myarray: [], single_remove_id: id},
        beforeSend: function(){
          $row.css("opacity", "0.5");
        },
        success: function(response){
          if(response.success !== true){
            $row.css("opacity", "1");
            showChapterToast(response.message || "Chapter could not be deleted.", "error");
            return;
          }

          $row.fadeOut(250, function(){
            $(this).remove();
          });
          showChapterToast(response.message || "Chapter deleted successfully.", "success");
        },
        error: function(xhr){
          $row.css("opacity", "1");
          var message = "Chapter could not be deleted.";

          if(xhr.responseJSON && xhr.responseJSON.message){
            message = xhr.responseJSON.message;
          }
          showChapterToast(message, "error");
        }
      });
    }

	$(document).on("change", ".record_status", function(){
      var $checkbox = $(this);
      var id = $checkbox.data("value");
      var status = $checkbox.is(":checked") ? 1 : 0;
      var previousStatus = status === 1 ? 0 : 1;

      $checkbox.prop("disabled", true);

      $.ajax({
        type: "POST",
        url: "<?php echo $path_comman; ?>status_update/" + id,
        dataType: "json",
        data: {status: status},
        success: function(response){
          $checkbox.prop("disabled", false);

          if(response && response.success === true){
            $checkbox.val(status);
            showChapterToast(response.message || "Chapter status updated successfully.", "success");
            return;
          }

          $checkbox.prop("checked", previousStatus === 1).val(previousStatus);
          showChapterToast(response && response.message ? response.message : "Chapter status could not be updated.", "error");
        },
        error: function(xhr){
          $checkbox.prop("disabled", false);
          $checkbox.prop("checked", previousStatus === 1).val(previousStatus);

          var message = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : "Chapter status could not be updated. Please try again.";
          showChapterToast(message, "error");
        }
      });
    });

</script>
