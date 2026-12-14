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

    function clear_data(){
        $(".closeicon").addClass('hidden');
        $('#searchtext').val('');
        search_data('changesearch', '<?= $path_comman ?>', popupcontactlist);
    }

    var searchTimer;
    $('#searchtext').keyup(function()
    {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function() {
            search_data('changesearch', '<?= $path_comman ?>', popupcontactlist);
            $(".closeicon").removeClass('hidden');
        }, 300);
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
                        $('.mycheckbox:checkbox[value='+popupcontactlist[i]+']').attr('checked',true);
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
        if(this.checked) {
            $('.mycheckbox').each(function() {
                this.checked = true;
                var arrayindex = jQuery.inArray( parseInt(this.value), popupcontactlist );
                if(arrayindex == -1)
                {
                    popupcontactlist[arraydatacount++] = parseInt(this.value);
                }
            });
        } else {
            $('.mycheckbox').each(function() {
                this.checked = false;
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
                $('#selecctall').prop('checked', true);
            }
        }
        else
        {
          var arrayindex = jQuery.inArray( parseInt(this.value), popupcontactlist );
          if(arrayindex >= 0)
          {
            popupcontactlist.splice( arrayindex, 1 );
            $('#selecctall').prop('checked', false);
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

    function showUserBusinessToast(message, type) {
        type = type || 'success';
        var $toast = $('#user_business_action_toast');
        if ($toast.length) {
            $toast.removeClass('toast-success toast-error toast-info');
            $toast.addClass('toast-' + type);

            var iconHtml = '<i class="fas fa-check-circle"></i>';
            if (type === 'error') {
                iconHtml = '<i class="fas fa-exclamation-circle"></i>';
            } else if (type === 'info') {
                iconHtml = '<i class="fas fa-info-circle"></i>';
            }

            $toast.html(iconHtml + ' <span>' + message + '</span>');
            $toast.addClass('show');

            if (window.userBusinessToastTimer) {
                clearTimeout(window.userBusinessToastTimer);
            }

            window.userBusinessToastTimer = setTimeout(function() {
                $toast.removeClass('show');
            }, 3500);
        }

        if (window.$ && $.Notification) {
            $.Notification.notify(type === 'error' ? 'error' : 'success', 'top right', type === 'error' ? 'Error' : 'Success', message);
        }
    }

    <?php if (!empty($flash) && is_array($flash) && !empty($flash['message'])): ?>
        $(document).ready(function () {
            showUserBusinessToast(<?= json_encode($flash['message']) ?>, <?= json_encode(($flash['status'] ?? '') == $this->lang->line('message_type_success') || ($flash['status'] ?? '') == 'success' || ($flash['status'] ?? '') == 1 ? 'success' : 'error') ?>);
        });
    <?php endif; ?>

    function deleteUserBusinessConfirm(id, path) {
        if (typeof swal === 'function') {
            swal({
                title: "Are you sure?",
                text: "Do you really want to delete this user business?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel",
                closeOnConfirm: true
            }, function(isConfirm) {
                if (isConfirm) {
                    deleteUserBusinessRecord(id, path);
                }
            });
        } else if (confirm("Do you really want to delete this user business?")) {
            deleteUserBusinessRecord(id, path);
        }
    }

    function deleteUserBusinessRecord(id, path) {
        var deleteUrl = path + 'ajax_delete_all';
        $.ajax({
            type: "POST",
            url: deleteUrl,
            dataType: "json",
            data: {
                single_remove_id: id
            },
            beforeSend: function() {
                var $row = $('#user_business_row_' + id);
                if ($row.length) {
                    $row.css('opacity', '0.5');
                }
            },
            success: function(res) {
                if (res && res.success === true) {
                    var $row = $('#user_business_row_' + id);
                    if ($row.length) {
                        $row.fadeOut(300, function() {
                            $(this).remove();
                            if ($('.table tbody tr').length === 0) {
                                search_data('changesearch', path, popupcontactlist);
                            }
                        });
                    } else {
                        search_data('changesearch', path, popupcontactlist);
                    }
                    showUserBusinessToast("User business deleted successfully.", "success");
                } else {
                    var $row = $('#user_business_row_' + id);
                    if ($row.length) {
                        $row.css('opacity', '1');
                    }
                    showUserBusinessToast((res && res.message) ? res.message : "Failed to delete user business. Please try again.", "error");
                }
            },
            error: function(xhr) {
                var $row = $('#user_business_row_' + id);
                if ($row.length) {
                    $row.css('opacity', '1');
                }
                var msg = "Failed to delete user business. Please try again.";
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                showUserBusinessToast(msg, "error");
            }
        });
    }

    $(document).on("change", ".record_status", function(e) {
        var $checkbox = $(this);
        var id = $checkbox.data("value");
        var newStatus = $checkbox.is(":checked") ? 1 : 0;
        var previousStatus = newStatus === 1 ? 0 : 1;
        var url = "<?php echo $path_comman; ?>status_update/" + id;

        $checkbox.prop("disabled", true);

        $.ajax({
            type: "POST",
            url: url,
            dataType: "json",
            data: {
                status: newStatus
            },
            success: function(response) {
                $checkbox.prop("disabled", false);
                if (response && (response.success === true || response.status !== undefined)) {
                    $checkbox.val(newStatus);
                    showUserBusinessToast("User business status updated successfully.", "success");
                } else {
                    $checkbox.prop("checked", previousStatus === 1);
                    $checkbox.val(previousStatus);
                    showUserBusinessToast((response && response.message) ? response.message : "Failed to update status. Please try again.", "error");
                }
            },
            error: function(xhr) {
                $checkbox.prop("disabled", false);
                $checkbox.prop("checked", previousStatus === 1);
                $checkbox.val(previousStatus);
                var msg = "Failed to update status. Please try again.";
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                showUserBusinessToast(msg, "error");
            }
        });
    });

</script>
