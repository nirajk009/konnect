
<script type="text/javascript">

    $(document).on("click",".submitbtncls",function(){
      var state_name = $(".state_name").val().trim();
      var city_name = $(".city_name").val().trim();	  
      var area_name = $(".area_name").val().trim();
      var area_code = $(".area_code").val().trim();
      var is_error = 0;

      $(".area_name_error").addClass("hidden");
      $(".area_code_error").addClass("hidden");

    if(state_name == ""){
        $(".state_name_error").removeClass("hidden");
        is_error = 1;
      }
	  if(city_name == ""){
        $(".city_name_error").removeClass("hidden");
        is_error = 1;
      }
	  if(area_name == ""){
        $(".area_name_error").removeClass("hidden");
        is_error = 1;
      }
      if(is_error == 1){
        return false;
      }
    })

    $(".user_listing").select2();

    $(document).on("click",".cancel_form",function(){
  		window.location.replace("<?php echo $this->config->item('admin_base_url').'area_management'; ?>");
  	})

    $(document).on("change",".statecls",function(){
      var state_id = $(this).val();
      var url = "<?php echo $this->config->item('admin_base_url').'area_management/get_cities'; ?>";

      $.ajax({
          type: "POST",
          url: url,
          data: {result_type: 'ajax',state_id:state_id},
          success: function(html) {
             $(".citycls").empty().append(html);
          }
        })
    });
    
  $(document).on("change",".citycls",function(){
    var city_id = $(this).val();
    var url = "<?php echo $this->config->item('admin_base_url').'user_management/get_district'; ?>";

    $.ajax({
        type: "get",
        url: url,
        data: {
            result_type: 'ajax',city_id:city_id
        },
        success: function(html) {
          $(".districtcls").html(html);
        }
    });
  })
    $(document).on("change",".district",function(){
    var city_id = $(this).val();
    var url = "<?php echo $this->config->item('admin_base_url').'user_management/get_area'; ?>";

    $.ajax({
        type: "get",
        url: url,
        data: {
            result_type: 'ajax',city_id:city_id
        },
        success: function(html) {
          $(".areacls").html(html);
        }
    });
  })
</script>
