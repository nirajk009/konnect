<script>
	
	$(document).on('click','.submitbtncls',function(){

		var user_name = $(".user_name").val().trim();
		var no_of_year = $(".no_of_year").val().trim();
		var amount = $(".amount").val().trim();
		
		var is_error = 0;

		$(".user_name_error").addClass("hidden");
		$(".no_of_year_error").addClass("hidden");
		$(".amount_error").addClass("hidden");		
		
		if(user_name == ""){
			$(".user_name_error").removeClass("hidden");
			is_error = 1;
		}
		if(no_of_year == ""){
			$(".no_of_year_error").removeClass("hidden");
			is_error = 1;
		}			

		if(amount == ""){
			$(".amount_error").removeClass("hidden");
			is_error = 1;
		}
		
		if(is_error == 1){
			return false;
		}
	});

	$(".user_listing").select2();	
	$(".no_of_year").select2();	

	$(document).on("change",".user_name",function(){

		$(".join_date").addClass("hidden");
		$(".last_date").addClass("hidden");
		$(".validity").addClass("hidden");
		$(".new_start").addClass("hidden");
		$(".new_end").addClass("hidden");
		$("#select2-heard-container").text('');
		$(".amount").val('');

		var user_id = $(this).val();
		var url = '<?php echo $this->config->item("admin_base_url")."user_payment/payment_detail"; ?>';

		$.ajax({
			type:'post',
			url:url,
			data:{user_id:user_id},
			success:function(data){
				var result = $.parseJSON(data);
				//var res = JSON.parse(data);

				if(result != ""){
					var join_date = result.user_payment_detail[0].join_date;
					//alert(join_date);
					$(".join_date").removeClass("hidden");
					$('.join_date').html(join_date);

					var last_date = result.user_payment_detail[0].to_date;
					$(".last_date").removeClass("hidden");
			 		$('.last_date').html(last_date);
			 	}
				//console.log(res.user_payment_detail[0].join_date);
			}

		});

		// var join_date = $(this).find(':selected').data("join_date");
		// var last_date = $(this).find(':selected').data("last_date");
		
	});

	$(document).on("change",".no_of_year",function(){

		var num = $(this).val();

		var amount = $(".sub_amount").val();
		
		var sub_amount = parseInt(amount) * parseInt(num);
		//alert(sub_amount);
		$(".amount").val(sub_amount);
		get_active_date();
	});

	function get_active_date(){
		var user_name = $(".user_name").val();
		var num = $(".no_of_year").val();

		if(user_name.length > 0 && num){
			var join_date = $(".join_date").text();
			var end_date = $(".last_date").text();

			if(end_date){
				var end_arr = end_date.split('-');
				end_arr[2] = parseInt(end_arr[2]) + parseInt(num);
				var new_end_date = end_arr.join('-');

				var validity = end_date + ' To ' + new_end_date;
			} else if(join_date) {
				var end_arr = join_date.split('-');
				end_arr[2] = parseInt(end_arr[2]) + parseInt(num);
				var new_end_date = end_arr.join('-');

				var validity = join_date + ' To ' + new_end_date;
			} else {
				var new_end_date = '';
				var validity = '';
			}
			
			$(".new_start").removeClass("hidden");
			$(".new_end").removeClass("hidden");
			$(".validity").removeClass("hidden");

			if(end_date){
				$(".new_start_date").text(end_date);			
			} else {
				$(".new_start_date").text(join_date);
			}
			$(".new_end_date").text(new_end_date);
			$(".account_validity").text(validity);
		}
	}

	$('#user_name').chosen({max_selected_options: 1});
    $('#user_name').ajaxChosen({
        minTermLength: 2,
        dataType: 'json',
        type: 'get',
        url: '<?php echo $this->config->item('admin_base_url').'user_payment/get_user'; ?>',
        success:function(){
        	get_active_date();
        }
    },
    {
    });

	
</script>
