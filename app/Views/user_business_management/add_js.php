
<script type="text/javascript">

  $('.user_business_management_form').validate({
    rules: {     
        user_id : {
           required: true,
        }

    },
    messages: {
        user_id: {
          required: 'Please select user',
        }
    }
  });

  $(document).on("click",".submitbtncls",function(){


    var business_name = $(".business_name").val().trim();
    //var user = $("#to_user_chosen").val().trim();
    var category_type = $(".category_type").val().trim();
    var address = $(".address").val().trim();
    var state = $(".state").val().trim();
    var city = $(".city").val().trim();
    var is_error = "";

    $(".business_name_error").addClass("hidden");
    //$(".user_error").addClass("hidden");
    $(".category_type_error").addClass("hidden");
    $(".address_error").addClass("hidden");
    $(".state_error").addClass("hidden");
    $(".city_error").addClass("hidden");

    if(business_name == ""){
      //alert('here'); return false;
      $(".business_name_error").removeClass("hidden");
      is_error = 1;
    }

    // if(user == ""){
    //   $(".user_error").removeClass("hidden");
    //   is_error = 1;
    // }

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
