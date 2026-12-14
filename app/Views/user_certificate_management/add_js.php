<script>
	$(document).on('click','.submitbtncls',function(){

		//var username = $("#to_user_chosen").val().trim();
		var certificate_title = $(".certificate_title").val().trim();
		var month = $(".month").val().trim();
		
		var is_error = 0;

		//$(".username_error").addClass("hidden");
		$(".certificate_title_error").addClass("hidden");
		$(".month_error").addClass("hidden");
		$(".amount_error").addClass("hidden");

		// if(username == ""){
		// 	$(".username_error").removeClass("hidden");
		// 	is_error = 1;
		// }
		if(certificate_title == ""){
			$(".certificate_title_error").removeClass("hidden");
			is_error = 1;
		}
		if(month == ""){
			$(".month_error").removeClass("hidden");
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
        url: '<?php echo $this->config->item('admin_base_url').'user_certificate_management/get_user'; ?>',
    },
    {
    });

	function load_datepicker(){
		$(".datepicker").datepicker({
				 format: 'dd-mm-yyyy',
				 autoclose:true,
				
		});

		$(".monthpicker").datepicker({
				 changeMonth: true,
				 changeYear: true,
				 showButtonPanel: true,
				 format: 'MM yyyy',
				 autoclose:true,
				 viewMode: "months",
				 minViewMode: "months",
				 orientation: "bottom" // add this for placemenet
		});

		$(".yearpicker").datepicker({
				 format: 'yyyy',
				 autoclose:true,
		});
	}

	load_datepicker()
	
	$(document).on("click",".cancel_form",function(){
		window.location.replace("<?php echo $this->config->item('admin_base_url').'user_certificate_management'; ?>");
	})
</script>
