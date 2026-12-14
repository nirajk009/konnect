<script type="text/javascript">

    $(document).on("click",".submitbtncls",function(){

			var name = $(".name").val().trim();
		    var user_id = $("#to_user").val();		    
		    var address = $(".address").val().trim();
		    var state_name = $(".state_name").val().trim();
			var city_name = $(".city_name").val().trim();
			//var area_name = $(".area_name").val().trim();			
			var start_date = $(".start_date").val().trim();
			var end_date = $(".end_date").val().trim();
			var start_time = $(".start_time").val().trim();
			var end_time = $(".end_time").val().trim();
			var registration_fees = $(".registration_fees").val().trim();
		    var is_error = 0;

		
			$(".name_error").addClass("hidden");
		    $(".user_id_error").addClass("hidden");
			$(".address_error").addClass("hidden");
			$(".state_name_error").addClass("hidden");
			$(".city_name_error").addClass("hidden");
			//$(".area_name_error").addClass("hidden");			
			$(".start_date_error").addClass("hidden");
			$(".end_date_error").addClass("hidden");
			$(".start_date_error").addClass("hidden");
			$(".end_date_error").addClass("hidden");
			$(".registration_fees_error").addClass("hidden");
	
        if(name == ""){
           $(".name_error").removeClass("hidden");
            is_error = 1;
        }
	    if(user_id == ""){
		  $(".user_id_error").removeClass("hidden");
		  is_error = 1;
		}
		
		 if(address == ""){
           $(".address_error").removeClass("hidden");
          is_error = 1;
        }
		if(state_name == "" ){
           $(".state_name_error").removeClass("hidden");
           is_error = 1;
        }
		if(city_name == ""){
           $(".city_name_error").removeClass("hidden");
           is_error = 1;
        }
		/*if(area_name == ""){
            $(".area_name_error").removeClass("hidden");
            is_error = 1;
        }	*/	
		
		if(start_date == ""){
			$(".start_date_error").removeClass("hidden");
			is_error = 1;
		}
		
		if(end_date == ""){
			$(".end_date_error").removeClass("hidden");
			is_error = 1;
		}

		if(start_time == ""){
			$(".start_time_error").removeClass("hidden");
			is_error = 1;
		}

		if(end_time == ""){
			$(".end_time_error").removeClass("hidden");
			is_error = 1;
		}

		if(registration_fees == ""){
			$(".registration_fees_error").removeClass("hidden");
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
        url: '<?php echo $this->config->item('admin_base_url').'exhibition_management/get_user'; ?>',
    },
    {
    });

    function load_datepicker(){
	   $('.datepicker').datepicker({			
			format: 'dd-mm-yyyy',
			autoclose: true,
			startDate: '',	
		});
	}
	load_datepicker();	

    $(document).on("change",".statecls",function(){
      var state_id = $(this).val();
      var url = "<?php echo $this->config->item('admin_base_url').'exhibition_management/get_cities'; ?>";

      	$.ajax({
	          type: "POST",
	          url: url,
	          data: {result_type: 'ajax',state_id:state_id},
	          success: function(html) {
	            $(".citycls").html(html);
	          }
    	})
  	});

	$(document).on("change",".citycls",function(){
	    var city_id = $(this).val();
	    var url = "<?php echo $this->config->item('admin_base_url').'exhibition_management/get_area'; ?>";

	    $.ajax({
	        type: "POST",
	        url: url,
	        data: {result_type: 'ajax',city_id:city_id},
	        success: function(html) {
	          $(".areacls").html(html);
	        }
	    })
	})
	
	$(document).on("click",".cancel_form",function(){
  		window.location.replace("<?php echo $this->config->item('admin_base_url').'exhibition_management'; ?>");
  	})

jQuery(function($) {
		      $('.autonumber').autoNumeric('init');
		     <?php if((!empty($editRecord[0]['is_approve']) && $editRecord[0]['is_approve'] == '2'))
				{ ?>
					$('.divreason').show();
		      		$('#reason').attr('required');
				<?php }
				else
				{ ?>
					$('.divreason').hide();
					$('#reason').removeAttr();
				 <?php } ?>
		      $('#is_approved').change(function(){
		      		var selected_val = $(this).val();
		      		if(selected_val == 2)
		      		{
		      			$('.divreason').show();
		      			$('#reason').attr('required');

		      		}
		      		else
		      		{
		      			$('.divreason').hide();
		      			$('#reason').removeAttr();
		      		}
		      });
		  });
</script>
