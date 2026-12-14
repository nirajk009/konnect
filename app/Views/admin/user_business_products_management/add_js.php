
<script type="text/javascript">

    $(document).on("click",".submitbtncls",function(){
      var user = $("#to_user_chosen").val().trim();
      var product_category = $(".product_category").val().trim();
      var business_name = $(".business_name").val().trim();
      var product_name = $(".product_name").val().trim();

      var is_error = 0;

      $(".usercls_error").addClass("hidden");
      $(".product_category_error").addClass("hidden");
      $(".business_name_error").addClass("hidden");
      $(".product_name_error").addClass("hidden");

      if(user == ""){
        $(".usercls_error").removeClass("hidden");
        is_error = 1;
      }
      if(product_category == ""){
        $(".product_category_error").removeClass("hidden");
        is_error = 1;
      }
      if(business_name == ""){
        $(".business_name_error").removeClass("hidden");
        is_error = 1;
      }
      if(product_name == ""){
        $(".product_name_error").removeClass("hidden");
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
    },
    {
    });

    $(document).on("click",".cancel_form",function(){
      window.location.replace("<?php echo $this->config->item('admin_base_url').'user_business_products_management'; ?>");
    })

</script>
