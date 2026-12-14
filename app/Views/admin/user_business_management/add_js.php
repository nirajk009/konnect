
<?php
  $flash = !empty($flash_response) ? $flash_response : $this->session->flashdata('response');
?>
<script type="text/javascript">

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

  /* =========================================================
     REAL-TIME INPUT SANITIZERS (BLOCK SPECIAL CHARACTERS)
  ========================================================= */

  // Company Name: Alphanumeric and single spaces only (no special characters like #, @, $, etc.)
  $(document).on('keypress', '#name, .business_name', function(e) {
    var charCode = (e.which) ? e.which : e.keyCode;
    if (charCode == 8 || charCode == 9 || charCode == 13 || charCode == 0) return true;
    var charStr = String.fromCharCode(charCode);
    if (!/^[a-zA-Z0-9\s]$/.test(charStr)) {
      e.preventDefault();
      return false;
    }
  });

  $(document).on('input paste keyup', '#name, .business_name', function() {
    var self = this;
    setTimeout(function() {
      var val = self.value.replace(/[^a-zA-Z0-9\s]/g, '');
      self.value = val.replace(/\s{2,}/g, ' ');
    }, 0);
  });

  // Postcode: Digits only (max 6 digits, no letters or special characters)
  $(document).on('keypress', '#postcode, .postcode', function(e) {
    var charCode = (e.which) ? e.which : e.keyCode;
    if (charCode == 8 || charCode == 9 || charCode == 13 || charCode == 0) return true;
    var charStr = String.fromCharCode(charCode);
    if (!/^[0-9]$/.test(charStr) || self_val_length(this) >= 6) {
      e.preventDefault();
      return false;
    }
  });

  function self_val_length(el) {
    return (el.value || '').length;
  }

  $(document).on('input paste keyup', '#postcode, .postcode', function() {
    var self = this;
    setTimeout(function() {
      self.value = self.value.replace(/[^0-9]/g, '').slice(0, 6);
    }, 0);
  });



  $(document).on("click",".submitbtncls",function(){


    var business_name = String($(".business_name").val() || '').trim();
    var user = $("#to_user").val();
    var category_type = String($(".category_type").val() || '').trim();
    var address = String($(".address").val() || '').trim();
    var state = String($(".state").val() || '').trim();
    var city = String($(".city").val() || '').trim();
    var is_error = "";

    $(".business_name_error").addClass("hidden");
    $(".user_error").addClass("hidden");
    $(".category_type_error").addClass("hidden");
    $(".address_error").addClass("hidden");
    $(".state_error").addClass("hidden");
    $(".city_error").addClass("hidden");

    if(business_name == ""){
      $(".business_name_error").text("<?php echo $this->lang->line('please_enter_company_name')?>").removeClass("hidden");
      is_error = 1;
    }

    if(!user || user == "" || user == null || (Array.isArray(user) && (user.length == 0 || user[0] == ""))){
      $(".user_error").removeClass("hidden");
      is_error = 1;
    }

    if(category_type == ""){
      $(".category_type_error").removeClass("hidden");
      is_error = 1;
    }
    if(address == ""){
      $(".address_error").removeClass("hidden");
      is_error = 1;
    }
    if(state == ""){
      $(".state_error").removeClass("hidden");
      is_error = 1;
    }
    if(city == ""){
      $(".city_error").removeClass("hidden");
      is_error = 1;
    }

    if(is_error == 1){
      return false;
    }

  })

  $(".user_listing").select2();

  $('#to_user').chosen({max_selected_options: 1});
    $('#to_user').ajaxChosen({
        minTermLength: 2,
        dataType: 'json',
        type: 'get',
        url: '<?php echo $this->config->item('admin_base_url').'user_business_management/get_user'; ?>',
        //success:function(results){
          // var result = $.parseJSON(results);
          // var res = JSON.parse(results)
          // console.log(res);
        //}
    },
    {
    });

  $(document).on("change","#to_user",function(){

      var user_id = $(this).val();
      if(user_id && user_id != "" && (!Array.isArray(user_id) || (user_id.length > 0 && user_id[0] != ""))){
        $(".user_error").addClass("hidden");
      }
      //alert(user_id);      
      var url = '<?php echo $this->config->item("admin_base_url")."user_business_management/user_role_detail"; ?>';

      $.ajax({
          type:'post',
          url:url,
          data:{user_id:user_id},
          success:function(data){

            var result = $.parseJSON(data);
            console.log(result);

            if(result){
              var role_type = result.user_role_badge_detail[0].role_type;
              var user_badge = result.user_role_badge_detail[0].user_badge;
              console.log(role_type);

              $(".business_photo_2").addClass("hidden");
              $(".business_photo_3").addClass("hidden");
              $(".business_photo_4").addClass("hidden");

              if(role_type == 3 || role_type == 4){
                $(".business_photo_2").removeClass("hidden");
                $(".business_photo_3").removeClass("hidden");
                $(".business_photo_4").removeClass("hidden");
              }
              else if(role_type == 7){
                if(user_badge == 2){
                  $(".business_photo_2").removeClass("hidden");
                }
                if(user_badge == 3){
                  $(".business_photo_2").removeClass("hidden");
                  $(".business_photo_3").removeClass("hidden");
                  $(".business_photo_4").removeClass("hidden");
                }
              }
              else{
                $(".business_photo_2").addClass("hidden");
                $(".business_photo_3").addClass("hidden");
                $(".business_photo_4").addClass("hidden");
              }
            }
          }
      });
  });

  $(document).on("click",".removeimage",function(){
      var id = "<?php echo $this->uri->segment(4); ?>";
      var url = "<?php echo $this->config->item('admin_base_url').'user_business_management/remove_image'; ?>";

      var business_image = $(this).closest('.dropify').data('default-file');
      console.log(business_image); return false;

      $.ajax({
          type: "get",
          url: url,
          data: {
              result_type: 'ajax',id:id
          },
          success: function(html) {
           
          }
      });
  })

  $(document).on("click",".cancel_form",function(){
    window.location.replace("<?php echo $this->config->item('admin_base_url').'user_business_management'; ?>");
  })

  $(document).on("change",".state",function(){
    var state_id = $(this).val();
    var url = "<?php echo $this->config->item('admin_base_url').'user_business_management/get_city'; ?>";

    $.ajax({
        type: "get",
        url: url,
        data: {
            result_type: 'ajax',state_id:state_id
        },
        success: function(html) {
          $(".citycls").html(html);
        }
    });
  });

</script>
