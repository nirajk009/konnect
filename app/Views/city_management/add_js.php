
<script type="text/javascript">

    // jQuery.validator.addMethod("lettersonly", function (value, element)
    // {
    //     return this.optional(element) || /^[a-z," "]+$/i.test(value);
    // }, "City name field should only accept characters.");


    $(document).on("click",".submitbtncls",function(){
      var city_name = $(".city_name").val().trim();
	  var state_name = $(".state_name").val().trim();
      var is_error = 0;

      $(".city_name_error").addClass("hidden");
	  $(".state_name_error").addClass("hidden");

       if(state_name == ""){
         $(".state_name_error").removeClass("hidden");
         is_error = 1;
       }
	  if(city_name == ""){
        $(".city_name_error").removeClass("hidden");
        is_error = 1;
      }
      if ($("#introductory").is(
                      ":checked")) {
                        var membership_rate = $(".membership_rate").val().trim();
                      if(membership_rate == ""){
                         $(".membership_rate_error").removeClass("hidden");
                         is_error = 1;
                       }
                    } 
      if(is_error == 1){
        return false;
      }
    })

    $(document).on("click",".cancel_form",function(){
  		window.location.replace("<?php echo $this->config->item('admin_base_url').'city_management'; ?>");
  	})

    $(document).on("change",".statecls",function(){
      var state_id = $(this).val();
      var url = "<?php echo $this->config->item('admin_base_url').'city_management/get_cities'; ?>";

      $.ajax({
          type: "POST",
          url: url,
          data: {result_type: 'ajax',state_id:state_id},
          success: function(html) {
            $(".citycls").append(html);
          }
        })
    });
    //membership rate
     $(document).ready(function() {
        
                $("#introductory").click(function() {
                    if ($(this).is(
                      ":checked")) {
                        $('.introductory').show();

                    } else {
                       $('#membership_rate').val('');
                        $('.introductory').hide();
                        $('#membership_rate').val('');

                    }
                });
            });
</script>
