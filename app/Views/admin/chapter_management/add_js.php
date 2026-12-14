
<script type="text/javascript">

    $(document).on("click",".submitbtncls",function(){

      var president = $(".president").val();
      var vice_president = $(".vice_president").val();
      var chapter_name = $(".chapter_name").val().trim();
      var state_name = $(".state").val().trim();
      var city_name = $(".city").val().trim();
      var is_error = 0;

      $(".president_error").addClass("hidden");
      $(".vice_president_error").addClass("hidden");
      $(".chapter_name_error").addClass("hidden");
      $(".chapter_name_special_char_error").addClass("hidden");

      // if(president == ""){
      //   $(".president_error").removeClass("hidden");
      //   is_error = 1;
      // }
      // if(vice_president == ""){
      //   $(".vice_president_error").removeClass("hidden");
      //   is_error = 1;
      // }
      if(chapter_name == ""){
        $(".chapter_name_error").removeClass("hidden");
        is_error = 1;
      }
      else if(!/^[a-zA-Z ]+$/.test(chapter_name)){
        $(".chapter_name_special_char_error").removeClass("hidden");
        is_error = 1;
      }
		  if(state_name == ""){
        $(".state_error").removeClass("hidden");
        is_error = 1;
      }
      if(city_name == ""){
        $(".city_error").removeClass("hidden");
        is_error = 1;
      }

      if(is_error == 1){
        return false;
      }

    })

    $(".user_listing").select2();

    $('#president_id').chosen({max_selected_options: 1});
    $('#president_id').ajaxChosen({
        minTermLength: 2,
        dataType: 'json',
        type: 'get',
        url: '<?php echo $this->config->item('admin_base_url').'chapter_management/get_user'; ?>',
    },
    {
    });
    $('#vice_president_id').chosen({max_selected_options: 1});
    $('#vice_president_id').ajaxChosen({
        minTermLength: 2,
        dataType: 'json',
        type: 'get',
        url: '<?php echo $this->config->item('admin_base_url').'chapter_management/get_user'; ?>',
    },
    {
    });

    $(document).on("change",".statecls",function(){
      var state_id = $(this).val();
      var url = "<?php echo $this->config->item('admin_base_url').'chapter_management/get_cities'; ?>";

      $.ajax({
          type: "POST",
          url: url,
          data: {result_type: 'ajax',state_id:state_id},
          success: function(html) {
            $(".citycls").html(html);
          }
    })
  });

    $(document).on("click",".cancel_form",function(){
  		window.location.replace("<?php echo $this->config->item('admin_base_url').'chapter_management'; ?>");
  	})

</script>
