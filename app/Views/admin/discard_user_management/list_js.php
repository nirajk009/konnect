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
  if (isset($sortby) && $sortby == 'asc') {
      $sorttypepass = 'desc';
  } else {
      $sorttypepass = 'asc';
  }

  $result = $this->Common_function_model->getmultiple_tables_records('chat_shutdowntime',array('sub_amount'));
  $flash = !empty($flash_response) ? $flash_response : $this->session->flashdata('response');
?>
<script type="text/javascript">
    function showUserToast(message, type) {
        type = type || 'success';
        var $toast = $('#user_action_toast');
        if ($toast.length) {
            $toast.removeClass('toast-success toast-error toast-info');
            $toast.addClass('toast-' + type);

            var iconHtml = '<i class="fas fa-check-circle fa-lg"></i>';
            if (type === 'error') {
                iconHtml = '<i class="fas fa-exclamation-circle fa-lg"></i>';
            } else if (type === 'info') {
                iconHtml = '<i class="fas fa-info-circle fa-lg"></i>';
            }

            $toast.html(iconHtml + ' <div>' + message + '</div>');
            $toast.addClass('show');

            if (window.userToastTimer) {
                clearTimeout(window.userToastTimer);
            }

            window.userToastTimer = setTimeout(function () {
                $toast.removeClass('show');
            }, 4000);
        }
    }

    $(document).ready(function() {
        <?php if (!empty($flash['msg'])): ?>
            showUserToast(<?= json_encode($flash['msg']) ?>, <?= json_encode((!empty($flash['error']) && $flash['error'] == 1) ? 'error' : 'success') ?>);
        <?php endif; ?>
    });

    function restore_all(id, viewname) {
        var userIds = [];
        if (String(id) !== '0') {
            userIds.push(parseInt(id, 10));
        } else {
            $('input[name="check[]"]:checked').each(function () {
                userIds.push(parseInt(this.value, 10));
            });
        }

        if (!userIds.length) {
            showUserToast('Please select record(s) to restore.', 'error');
            return false;
        }

        var postUrl = viewname.replace(/\/+$/, '') + '/ajax_restore_all';

        $.ajax({
            type: 'POST',
            url: postUrl,
            dataType: 'json',
            data: {
                myarray: userIds,
                single_remove_id: id
            },
            beforeSend: function () {
                $('#common_div').block({ message: 'Restoring...' });
            },
            success: function (resp) {
                var reloadUrl = viewname;
                if (resp && resp !== 0 && resp !== '0') {
                    reloadUrl = viewname.replace(/\/+$/, '') + '/' + resp;
                }

                $.ajax({
                    type: 'POST',
                    url: reloadUrl,
                    data: {
                        result_type: 'ajax',
                        searchreport: $('#searchreport').val(),
                        perpage: $('#perpage').val(),
                        searchtext: $('#searchtext').val(),
                        sortfield: $('#sortfield').val(),
                        sortby: $('#sortby').val(),
                        allflag: ''
                    },
                    success: function (html) {
                        $('#common_div').html(html);
                        $('#common_div').unblock();
                        showUserToast('User restored successfully!', 'success');
                    },
                    error: function () {
                        $('#common_div').unblock();
                        showUserToast('User restored, but failed to refresh the list.', 'info');
                    }
                });
            },
            error: function (xhr) {
                $('#common_div').unblock();
                showUserToast('Failed to restore user. Please try again.', 'error');
            }
        });
        return false;
    }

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

    $(document).on("click",".record_status",function(e){
      var id = $(this).data("value");
      var value = $(this).val();
      value = value == 1 ? 0 : 1;
      var url = "<?php echo $path_comman; ?>";
      e.preventDefault();
      status_change(value,id,url,'',this);
    });

    $(document).on("click",".import_user",function(e){
        $('#import_user_list').modal('show');
    });

    $(document).on("click",".renew_user",function(e){
        var sub_amout = "<?=$result[0]['sub_amount']?>";
        var totalsubamt = sub_amout -$(this).data('amt');
        $('.modal-body .rewnewincome').html($(this).data('amt'));
        $('.modal-body .uname').html($(this).data('name'));
        $('.modal-body .totalrewnewincome').html(totalsubamt);
        $('.modal-body #renew_amount').val(totalsubamt);
        $('.modal-body #renew_amount_original').val(sub_amout);
        $('.modal-body #wallat_amount').attr('value',$(this).data('amt'));

        $('.modal-body #renew_user_id').val($(this).data('id'));
        $('#renewMembership').modal('show');
    });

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
        });
    });

    $('.nav-tabs li').click(function(){
        $(this).parent('ul').children('li').removeClass('active');
        var divid = $(this).children('a').attr('href');
        $(this).addClass('active');
        $('.tab-pane').removeClass('show');
    });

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
