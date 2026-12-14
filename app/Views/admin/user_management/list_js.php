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

$searchsort_session = $this->session->userdata('user_master_sortsearchpage_data');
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

  function delete_all(id, viewname) {
      var userIds = [];

      if (String(id) !== '0') {
          userIds.push(parseInt(id, 10));
      } else {
          $('input[name="check[]"]:checked').each(function () {
              userIds.push(parseInt(this.value, 10));
          });
      }

      if (!userIds.length) {
          showUserToast('Please select a user to delete.', 'error');
          return false;
      }

      $.ajax({
          type: 'POST',
          url: viewname + 'ajax_delete_all',
          dataType: 'json',
          data: {
              myarray: String(id) === '0' ? userIds : [],
              single_remove_id: id
          },
          success: function (response) {
              if (!response || response.success !== true) {
                  showUserToast(response && response.message ? response.message : 'User could not be deleted.', 'error');
                  return;
              }

              <?php if (isset($summary)) { ?>
              load_ajax_list();
              <?php } else { ?>
              $.each(response.deleted_ids || userIds, function (index, userId) {
                  $('#common_div tr[data-user-id="' + userId + '"]').fadeOut(200, function () {
                      $(this).remove();

                      if ($('#common_div tbody tr[data-user-id]').length === 0) {
                          $('#common_div tbody').html('<tr><td class="text-center" colspan="100%">No records found.</td></tr>');
                      }
                  });
              });

              <?php } ?>
              showUserToast(response.message || 'User deleted successfully.', 'success');
          },
          error: function (xhr) {
              var message = xhr.responseJSON && xhr.responseJSON.message
                  ? xhr.responseJSON.message
                  : 'User could not be deleted. Please try again.';
              showUserToast(message, 'error');
          }
      });

      return false;
  }

  <?php if (!empty($flash) && is_array($flash)): ?>
      $(document).ready(function () {
          showUserToast(<?= json_encode($flash['message'] ?? 'Action completed successfully.') ?>, <?= json_encode(($flash['status'] ?? '') == $this->lang->line('message_type_success') ? 'success' : 'error') ?>);
      });
  <?php endif; ?>

  <?php if (isset($summary)) { ?>
    var directoryUrl = <?= json_encode($path_comman) ?>;
    var listRequest;
    var searchTimer;

    function load_ajax_list(url) {
        clearTimeout(searchTimer);
        if (listRequest) {
            listRequest.abort();
        }
        if (!url) {
            var offset = $('.directory-table').data('offset');
            url = directoryUrl + (offset || '');
        }
        var results = $('#common_div').attr('aria-busy', 'true');
        listRequest = $.post(url, $('#user-filters').serialize() + '&result_type=ajax')
            .done(function (html) {
                if (html.indexOf('class="directory-table"') < 0) {
                    showUserToast('Please refresh the page and sign in again.', 'error');
                    return;
                }
                results.html(html);
            })
            .fail(function (xhr, reason) {
                if (reason !== 'abort') {
                    showUserToast('Could not load users. Please try again.', 'error');
                }
            })
            .always(function () {
                listRequest = null;
                results.removeAttr('aria-busy');
            });
    }

    function showFirstPage() {
        load_ajax_list(directoryUrl);
    }

    function selectUserTab(pending) {
        $('#pending').val(pending);
        $('.directory-tabs [data-pending]').each(function () {
            $(this).attr('aria-pressed', this.dataset.pending === String(pending));
        });
    }

    function resetUserFilters() {
        $('#searchtext, #city_id, #chapter_id').val('');
        $('#user-sort').val('id').trigger('change');
    }

    function sortUsers(direction) {
        var field = $('#user-sort').val();
        $('#sortfield').val(field);
        $('#sortby').val(direction);
        $('#reverse-sort i').attr('class', 'fas fa-sort-amount-' + (direction === 'asc' ? 'up' : 'down'));
        $('#user-sort option').each(function () {
            var order = this.value === field ? direction : (this.value === 'id' ? 'desc' : 'asc');
            this.text = this.dataset[order];
        });
        showFirstPage();
    }

    $('#user-sort').on('change', function () {
        sortUsers(this.value === 'id' ? 'desc' : 'asc');
    });
    $('#reverse-sort').on('click', function () {
        sortUsers($('#sortby').val() === 'desc' ? 'asc' : 'desc');
    });
    $('#city_id, #chapter_id').on('change', showFirstPage);
    $('#searchtext').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(showFirstPage, 300);
    }).on('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            showFirstPage();
        }
    });
    $('.directory-tabs [data-pending]').on('click', function () {
        selectUserTab(this.dataset.pending);
        showFirstPage();
    });
    $('.reset-filters').on('click', resetUserFilters);
    $('#common_div').on('click', '#common_tb a', function (event) {
        event.preventDefault();
        if (this.getAttribute('href') !== '#') {
            load_ajax_list(this.href);
        }
    });

    <?php if (!empty($this->user_module['list_module'])) { ?>
    (function () {
        var previous = <?= json_encode($summary) ?>;
        var notice = $('#user-updates');
        var delay = 1000;
        var timer;
        var checking = false;
        var stopped = false;

        notice.find('.dismiss-update').on('click', function () {
            notice.prop('hidden', true);
        });
        notice.find('.show-latest').on('click', function () {
            selectUserTab(notice.data('pending'));
            resetUserFilters();
            notice.prop('hidden', true);
        });

        function updateDirectory(current) {
            var added = current.latest > previous.latest;
            var requested = current.latest_request > previous.latest_request;
            var changed = current.latest !== previous.latest || current.pending !== previous.pending;
            previous = current;
            if (!changed && !requested) {
                return;
            }
            $('#pending-count').text(current.pending);
            var idle = !listRequest && !$('#searchtext').val() && !$('#city_id').val() && !$('#chapter_id').val()
                && $('#sortfield').val() === 'id' && $('#sortby').val() === 'desc' && $('.directory-table').data('offset') === 0
                && !$('#common_div :focus, .dropdown-menu.show, .modal:visible, #confirmOverlay').length;
            if (idle) {
                showFirstPage();
            }
            if (added || requested) {
                notice.data('pending', requested ? 1 : 0);
                notice.find('span').text(requested ? 'New member request received.' : 'A new user was added.');
                notice.prop('hidden', false);
            }
        }

        function checkForUsers() {
            clearTimeout(timer);
            if (document.hidden || checking || stopped) {
                return;
            }
            checking = true;
            $.ajax({
                url: directoryUrl + 'updates',
                dataType: 'json',
                timeout: 8000,
                global: false
            }).done(function (current) {
                delay = 1000;
                updateDirectory(current);
            }).fail(function (xhr, reason) {
                if (xhr.status === 401 || xhr.status === 403 || reason === 'parsererror') {
                    stopped = true;
                    showUserToast('Live updates paused. Refresh to sign in again.', 'info');
                }
                delay = Math.min(delay * 2, 30000);
            }).always(function () {
                checking = false;
                if (!document.hidden && !stopped) {
                    timer = setTimeout(checkForUsers, delay);
                }
            });
        }

        document.addEventListener('visibilitychange', checkForUsers);
        timer = setTimeout(checkForUsers, delay);
    })();
    <?php } ?>
  <?php } else { ?>
  <?php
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
      });
  <?php } ?>
</script>
<script>
   function load_ajax_list(){
     <?php $path_comman1 = $this->config->item('admin_base_url') . $viewname . '/'.(!empty($searchsort_session['uri_segment']) ? $searchsort_session['uri_segment'] : ''); ?>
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

  <?php } ?>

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
                  }}}});
        }
      }
      
      if(value == 2)
      {
        $.confirm({'title': 'CONFIRM', 'message': " <strong class='confirm_font'>Are you sure you want to active this user? </strong><strong> If you active user then you are not able to change parent user and amount assign to all parent user.</strong>", 'buttons': {'Yes /': {'class': '',
                'action': function() {
                   value = value == 1 ? 0 : 1;
                  var url = "<?php echo $path_comman; ?>";
                  status_change(value,id,url,'',this);
                }}, ' No': {'class': 'special',
                'action': function() {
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
                   load_ajax_list();
                }}}});
      }
    });

    $(document).on("click",".import_user",function(e){
        $('#import_user_list').modal('show');
    });

    $(document).on('click', '.view-membership-btn', function(){
        var button = $(this);
        $('#membershipMember').text(button.attr('data-member-name'));
        $('#membershipPlan').text(button.attr('data-plan-name'));
        $('#membershipStatus').text(button.attr('data-membership-status'));
        $('#membershipExpiry').text(button.attr('data-expiry-date'));
        $('#viewMembership').modal('show');
    });

    $(document).on("click",".renew_user",function(e){
        var sub_amout = Number($(this).data('subamt')) || 0;
        var wallet_amount = Number($(this).data('amt')) || 0;
        var totalsubamt = Math.max(0, sub_amout - wallet_amount);
        $('#year').val('1');
        $('.modal-body .rewnewincome').html('₹' + wallet_amount);
        $('.modal-body .uname').html($(this).data('name'));
        $('.modal-body .totalrewnewincome').html('₹' + totalsubamt);
        $('.modal-body #renew_amount').val(totalsubamt);
        $('.modal-body #renew_amount_original').val(sub_amout);
        $('.modal-body #wallat_amount').val(wallet_amount);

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
        var renew_amount_original = Number($('#renew_amount_original').val()) || 0;
        var wallat_amount = Number($('#wallat_amount').val()) || 0;
        var year = Number($(this).val()) || 1;
        var final_amount = Math.max(0, (renew_amount_original * year) - wallat_amount);
        $('#renew_amount').val(final_amount);
        $('.totalrewnewincome').text('₹' + final_amount);
    });
</script>
