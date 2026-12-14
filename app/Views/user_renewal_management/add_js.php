<script>
	
	

	$(".user_listing").select2();	
	$(".no_of_year").select2();	

	$(document).on("change","#user_name,#month,#year",function(){
		var user_id = $('#user_name').val();
		var month = $('#month').val();
		var year = $('#year').val();
		get_user_income(user_id,month,year);
		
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
				var finalamout = parseFloat(data.month_income) - parseFloat(data.month_paid_amount);
					$(".amount").val(finalamout);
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
