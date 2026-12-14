<script>
	function isValidVisitorEmail(email){
		return /^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/.test(email);
	}

	function showVisitorEmailError(email){
		var message = /[A-Z]/.test(email)
			? 'Email address must use lowercase letters only.'
			: 'Please enter a valid email address.';

		$(".email_error").text(message).removeClass("hidden");
	}

	$(document).on('click','.submitbtncls',function(){

		var first_name = String($(".first_name").val() || '').trim();
		var last_name = String($(".last_name").val() || '').trim();
		var email = String($(".visitor_email").val() || '').trim();
		var phone_number = String($(".phone_number").val() || '').trim();
		var profession = String($(".profession").val() || '').trim();
		var speciality = String($(".speciality").val() || '').trim();
		var visit_date = String($(".visit_date").val() || '').trim();
		var is_error = 0;

		$(".first_name_error").addClass("hidden");
		$(".last_name_error").addClass("hidden");
		$(".email_error").addClass("hidden");
		$(".phone_number_error").addClass("hidden");	
		$(".profession_error").addClass("hidden");
		$(".speciality_error").addClass("hidden");
		$(".visit_date_error").addClass("hidden");
		//$(".created_by_error").addClass("hidden");

		
		if(!/^[A-Za-z ]{2,100}$/.test(first_name)){
			$(".first_name_error").text('Use only letters and spaces.').removeClass("hidden");
			is_error = 1;
		}
		if(!/^[A-Za-z ]{2,100}$/.test(last_name)){
			$(".last_name_error").text('Use only letters and spaces.').removeClass("hidden");
			is_error = 1;
		}
		if(email !== '' && !isValidVisitorEmail(email)){
			showVisitorEmailError(email);
			is_error = 1;
		}
		if(!/^[0-9]{10}$/.test(phone_number)){
			$(".phone_number_error").text('Enter a valid 10 digit mobile number.').removeClass("hidden");
			is_error = 1;
		}
		if(!/^[A-Za-z0-9 ]{2,150}$/.test(profession)){
			$(".profession_error").text('Use only letters, numbers and spaces.').removeClass("hidden");
			is_error = 1;
		}
		if(!/^[A-Za-z0-9 ]{2,150}$/.test(speciality)){
			$(".speciality_error").text('Use only letters, numbers and spaces.').removeClass("hidden");
			is_error = 1;
		}
		if(visit_date == ""){
			$(".visit_date_error").removeClass("hidden");
			is_error = 1;
		}
		if(is_error == 1){
			return false;
		}
	})

	$(document).on('input', '.first_name, .last_name', function(){
		var clean_name = $(this).val().replace(/[^A-Za-z ]/g, '').replace(/\s{2,}/g, ' ');
		$(this).val(clean_name);
	});

	$(document).on('input', '.visitor_email', function(){
		var email = $(this).val().replace(/\s/g, '');
		$(this).val(email);

		if(/[A-Z]/.test(email)){
			showVisitorEmailError(email);
		} else {
			$(".email_error").addClass("hidden");
		}
	});

	$(document).on('blur', '.visitor_email', function(){
		var email = String($(this).val() || '').trim();
		if(email !== '' && !isValidVisitorEmail(email)){
			showVisitorEmailError(email);
		}
	});
	
	$(".user_listing").select2();

	$('#to_user').chosen({width: '100%', max_selected_options: 1, search_contains: true});

	function load_datepicker(){
		$(".datepicker").datepicker({
				 format: 'dd-mm-yyyy',
				 autoclose:true,
				 startDate: '+0d',
		});
	}

	load_datepicker()

	$(document).on("click",".cancel_form",function(){
		window.location.replace("<?php echo $this->config->item('admin_base_url').'visitors'; ?>");
	})
</script>
