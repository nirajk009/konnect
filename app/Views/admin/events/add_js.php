<script type="text/javascript">

    $(document).on("click",".submitbtncls",function(){

		
    var name = $(".name").val().trim();
		var select_id = $(".select_id").val().trim();
		//var descrption = $(".descrption").val().trim();
		var venue = $(".venue").val().trim();
		var from_timecls = $(".from_timecls").val().trim();
		var to_timecls = $(".to_timecls").val().trim();
		var state_name = $(".state_name").val().trim();
    var city_name = $(".city_name").val().trim();
    var area_name = $(".area_name").val().trim();
		var is_error = 0;

		
    $(".name_error").addClass("hidden");
		$(".select_id_error").addClass("hidden");
		//$(".descrption_error").addClass("hidden");
		$(".venue_error").addClass("hidden");
		$(".state_name_error").addClass("hidden");
		$(".city_name_error").addClass("hidden");
    $(".area_name_error").addClass("hidden");
		$(".from_timecls_error").addClass("hidden");
		$(".to_timecls_error").addClass("hidden");
			
		
    if(name == ""){
       $(".name_error").removeClass("hidden");
        is_error = 1;
    }
		if(select_id == ""){
            $(".select_id_error").removeClass("hidden");
          is_error = 1;
        }
		if(venue == ""){
           $(".venue_error").removeClass("hidden");
          is_error = 1;
        }
		if(from_timecls == ""){
           $(".from_timecls_error").removeClass("hidden");
          is_error = 1;
        }
		if(to_timecls == ""){
           $(".to_timecls_error").removeClass("hidden");
          is_error = 1;
        }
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
	
	function load_datepicker(){
		$(".datepicker").datepicker({
				 format: 'dd-mm-yyyy',
				 autoclose:true,
				 startDate: '+0d',
		});
	}

	load_datepicker()

  function load_datetimepicker(){
	   $('.datetimepicker').datetimepicker({
			pickDate: false,
			minuteStep: 15,
			pickerPosition: 'bottom-right',
			format: 'dd-mm-yyyy HH:ii p' ,
			autoclose: true,
      startDate: '+0d',	
		});
	}
	   load_datetimepicker()
	/*
	function load_datetimepicker1(){
	   $('#datetimepicker').datetimepicker({
				pickDate: false,
				minuteStep: 15,
				pickerPosition: 'bottom-right',
				format: 'dd-mm-yyyy HH:ii p',
				autoclose: true,
				
            });
	}
	*/
	   //load_datetimepicker1()

  $(document).on("change",".state",function(){
    var state_id = $(this).val();
    var url = "<?php echo $this->config->item('admin_base_url').'event_management/get_city'; ?>";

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

  $(document).on("change",".city",function(){
    var city_id = $(this).val();
    var url = "<?php echo $this->config->item('admin_base_url').'event_management/get_area'; ?>";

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
	$(document).on("click",".cancel_form",function(){
  		window.location.replace("<?php echo $this->config->item('admin_base_url').'event_management'; ?>");
  	})


  

</script>
