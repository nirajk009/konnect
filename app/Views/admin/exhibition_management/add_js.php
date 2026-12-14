<script type="text/javascript">

    var is_edit_mode = <?php echo !empty($editRecord) ? 'true' : 'false'; ?>;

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
			var zipcode = $(".zipcode").val().trim();
		    var is_error = 0;

		
			$(".name_error").addClass("hidden");
		    $(".user_id_error").addClass("hidden");
			$(".address_error").addClass("hidden");
			$(".state_name_error").addClass("hidden");
			$(".city_name_error").addClass("hidden");
			//$(".area_name_error").addClass("hidden");			
			$(".start_date_error").addClass("hidden");
			$(".end_date_error").addClass("hidden");
			$(".start_date_range_error").addClass("hidden");
			$(".end_date_range_error").addClass("hidden");
			$(".registration_fees_error").addClass("hidden");
			$(".zipcode_error").addClass("hidden");
	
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
			$(".start_date_error").text("<?php echo $this->lang->line('please_enter_start_date'); ?>").removeClass("hidden");
			is_error = 1;
		}
		
		if(end_date == ""){
			$(".end_date_error").text("<?php echo $this->lang->line('please_enter_end_date'); ?>").removeClass("hidden");
			is_error = 1;
		}

		var selected_start_date = parse_exhibition_date(start_date);
		var selected_end_date = parse_exhibition_date(end_date);
		var today = new Date();
		today.setHours(0, 0, 0, 0);

		if(!is_edit_mode && start_date != "" && (!selected_start_date || selected_start_date < today)){
			$(".start_date_range_error").removeClass("hidden");
			is_error = 1;
		}

		if(end_date != "" && (!selected_end_date || !selected_start_date || selected_end_date < selected_start_date)){
			$(".end_date_range_error").removeClass("hidden");
			is_error = 1;
		}

		if(zipcode == "" || !/^\d{6}$/.test(zipcode)){
			$(".zipcode_error").removeClass("hidden");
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
		var startDatepickerOptions = {			
			format: 'dd-mm-yyyy',
			autoclose: true
		};
		if (!is_edit_mode) {
			startDatepickerOptions.startDate = new Date();
		}

		$('.start_date').datepicker(startDatepickerOptions).on('changeDate', function (selected) {
			if (selected.date) {
				var startDate = new Date(selected.date.valueOf());
				$('.end_date').datepicker('setStartDate', startDate);
				var endDateStr = $('.end_date').val().trim();
				if (endDateStr) {
					var eParts = endDateStr.split('-');
					if (eParts.length === 3) {
						var endDate = new Date(eParts[2], eParts[1] - 1, eParts[0]);
						if (endDate < startDate) {
							$('.end_date').val('');
						}
					}
				}
			}
		});

		var endDatepickerOptions = {			
			format: 'dd-mm-yyyy',
			autoclose: true
		};
		if (!is_edit_mode) {
			endDatepickerOptions.startDate = new Date();
		}

		$('.end_date').datepicker(endDatepickerOptions).on('changeDate', function (selected) {
			if (selected.date) {
				var endDate = new Date(selected.date.valueOf());
				$('.start_date').datepicker('setEndDate', endDate);
			}
		});

		var initialStartDateStr = $('.start_date').val().trim();
		if (initialStartDateStr) {
			var sParts = initialStartDateStr.split('-');
			if (sParts.length === 3) {
				var startDate = new Date(sParts[2], sParts[1] - 1, sParts[0]);
				$('.end_date').datepicker('setStartDate', startDate);
			}
		}

		var initialEndDateStr = $('.end_date').val().trim();
		if (initialEndDateStr) {
			var eParts = initialEndDateStr.split('-');
			if (eParts.length === 3) {
				var endDate = new Date(eParts[2], eParts[1] - 1, eParts[0]);
				$('.start_date').datepicker('setEndDate', endDate);
			}
		}
	}
	load_datepicker();	

	$('.exhibition_image').on('dropify.afterClear', function(){
		var exhibition_id = $('#exiting_id').val();
		if(!exhibition_id){
			return;
		}

		$.ajax({
			type: 'POST',
			url: '<?php echo $this->config->item('admin_base_url').'exhibition_management/remove_image'; ?>',
			dataType: 'json',
			data: {id: exhibition_id},
			success: function(response){
				if(!response || response.success !== true){
					alert(response && response.message ? response.message : 'Image could not be removed. Please try again.');
				}
			},
			error: function(xhr){
				var message = 'Image could not be removed. Please try again.';
				if(xhr.responseJSON && xhr.responseJSON.message){
					message = xhr.responseJSON.message;
				}
				alert(message);
			}
		});
	});

	function parse_exhibition_date(value){
		if(!/^\d{2}-\d{2}-\d{4}$/.test(value)){
			return null;
		}

		var parts = value.split('-');
		var date = new Date(parts[2], parts[1] - 1, parts[0]);
		if(date.getFullYear() != parts[2] || date.getMonth() != parts[1] - 1 || date.getDate() != parts[0]){
			return null;
		}

		date.setHours(0, 0, 0, 0);
		return date;
	}

	$(document).on("input", ".zipcode", function(){
		this.value = this.value.replace(/\D/g, '').slice(0, 6);
		$(".zipcode_error").addClass("hidden");
	});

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
