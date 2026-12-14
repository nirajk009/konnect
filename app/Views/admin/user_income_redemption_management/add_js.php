<script>
	
	

	$(".user_listing").select2();	
	$(".no_of_year").select2();	

	$(document).on("change","#user_name,#month,#year",function(){
		var user_id = $('#user_name').val();
		var month = $('#month').val();
		var year = $('#year').val();
		if(user_id && month && year){
			get_user_income(user_id,month,year);
		}
		
	});
	function get_user_income(user_id,month,year)
	{
		var url = '<?php echo $this->config->item("admin_base_url")."user_income_redemption_management/user_income"; ?>';

		$.ajax({
			type:'post',
			url:url,
			data:{user_id:user_id,month:month,year:year},
        	dataType: "json",
			success:function(data){
				var monthIncome = parseFloat(data.month_income) || 0;
				var monthPaidAmount = parseFloat(data.month_paid_amount) || 0;
				var finalAmount = monthIncome - monthPaidAmount;
				$(".amount").val(finalAmount > 0 ? finalAmount.toFixed(2) : '');
				//console.log(res.user_payment_detail[0].join_date);
			}

		});
	}
	/*$(document).on("change",".no_of_year",function(){

		var num = $(this).val();

		var amount = $(".sub_amount").val();
		
		var sub_amount = parseInt(amount) * parseInt(num);
		//alert(sub_amount);
		$(".amount").val(sub_amount);
		get_active_date();
	});*/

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

	$('#user_name').chosen({width: '100%', search_contains: true});

	$(document).on('input', '.amount', function(){
		var amount = this.value.replace(/[^0-9.]/g, '');
		var parts = amount.split('.');
		if(parts.length > 2){
			amount = parts.shift() + '.' + parts.join('');
		}
		if(amount.indexOf('.') !== -1){
			var decimalParts = amount.split('.');
			amount = decimalParts[0] + '.' + decimalParts[1].slice(0, 2);
		}
		this.value = amount;
		$('.amount_error').addClass('hidden');
	});

	$(document).on('click', '.submitbtncls', function(event){
		var userId = $('#user_name').val();
		var month = $('#month').val();
		var year = $('#year').val();
		var amount = $.trim($('.amount').val());
		var receipt = $('#file').val();
		var hasError = false;

		$('.user_name_error, .month_error, .year_error, .amount_error, .file_error').addClass('hidden');

		if(!userId){
			$('.user_name_error').removeClass('hidden');
			hasError = true;
		}
		if(!month){
			$('.month_error').removeClass('hidden');
			hasError = true;
		}
		if(!year){
			$('.year_error').removeClass('hidden');
			hasError = true;
		}
		if(!/^\d+(\.\d{1,2})?$/.test(amount) || parseFloat(amount) <= 0){
			$('.amount_error').text('Please enter a valid amount greater than zero.').removeClass('hidden');
			hasError = true;
		}
		if(!receipt || !/\.(jpe?g|png)$/i.test(receipt)){
			$('.file_error').removeClass('hidden');
			hasError = true;
		}

		if(hasError){
			event.preventDefault();
			return false;
		}
	});

	
</script>
