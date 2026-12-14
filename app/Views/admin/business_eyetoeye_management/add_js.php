<script>
	function validateEyeToEyeEmail(showError){
		var $email = $('.email');
		var email = $.trim($email.val());
		var isValid = /^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/.test(email);
		var errorMessage = /[A-Z]/.test(email)
			? 'Email address must use lowercase letters only.'
			: 'Please enter a valid email address.';

		$email.get(0).setCustomValidity(isValid ? '' : errorMessage);
		$('.email_error').text(errorMessage).toggleClass('hidden', isValid || !showError);
		return isValid;
	}

	$(".business_eye_to_eye_form").validate({ 
      ignore: ':hidden, .email',
      onsubmit: false,
      submitHandler: function(form) {  
       if ($(form).valid())
       {
           form.submit(); 
       }
       return false; // prevent normal form posting
     }
    });
	$('#from_user_id').change(function(){

	});
	$(document).on('click','.submitbtncls',function(e){
		 e.preventDefault();
		$('#from_user_id, #to_user_id, #eye_to_eye_date').prop('required', true);
		var form = document.getElementById('dataform');
		if (!form.checkValidity()) {
			form.reportValidity();
			return false;
		}

		var from_user = parseInt($('#from_user_id').val());
		var to_user = parseInt($('#to_user_id').val());
		if ($('#from_user_id').length && !$.isNumeric(from_user)) {
			$(".from_user_error").removeClass("hidden");
			return false;
		}
		if (!$.isNumeric(to_user)) {
			$(".to_user_error").removeClass("hidden");
			return false;
		}
		
		if(from_user === to_user)
		{
			 $.confirm({'title': 'CONFIRM', 'message': " <strong class='confirm_font'>From user and To user can not be same. </strong><strong>Select diffrent user.</strong>", 'buttons': {'Okay': {'class': '',
                'action': function() {
                   //$(this).prop('checked', false).trigger("click");
                }}}});
			return false;
		}

		if(!validateEyeToEyeEmail(true)){
			return false;
		}

		var selected_val = $('#is_approved').val();
  		if(selected_val == 2)
  		{

			 $.confirm({'title': 'CONFIRM', 'message': " <strong class='confirm_font'>Are you sure you want to approve this transaction?</strong>", 'buttons': {'Yes /': {'class': '',
                'action': function() {
                    $('#dataform').unbind('submit').submit();

                }}, ' No': {'class': 'special'}}});
  			 return false;
  		}
		//var from_user = $("#from_user_id_chosen").val().trim();
		//var to_user = $("#to_user_id_chosen").val().trim();
		var discussion = $(".topic_of_discussion").val().trim();
		var eye_to_eye_date = $(".eye_to_eye_date").val().trim();
		var location = $(".location").val().trim();
		//var email = $(".email").val().trim();
		var phone_number = $(".phone_number").val().trim();	
		//var atposition=email.indexOf("@");  
		//var dotposition=email.lastIndexOf(".");  
		
		
		var is_error = 0;
		$(".from_user_error").addClass("hidden");
		$(".to_user_error").addClass("hidden");
		$(".discussion_error").addClass("hidden");
		$(".eye_to_eye_date_error").addClass("hidden");
		$(".location_error").addClass("hidden");
		//$(".email_error").addClass("hidden");
		$(".phone_number_error").addClass("hidden");
		if(!$.isNumeric( from_user )){
				$(".from_user_error").removeClass("hidden");
				is_error = 1;
		}

		if(!$.isNumeric( to_user )){
			
				$(".to_user_error").removeClass("hidden");
				is_error = 1;
		}
		if(discussion == ""){
			$(".discussion_error").removeClass("hidden");
			is_error = 1;
		}
		if(eye_to_eye_date == ""){
			$(".eye_to_eye_date_error").removeClass("hidden");
			is_error = 1;
		}
		if(location == ""){
			$(".location_error").removeClass("hidden");
			is_error = 1;
		}
		// if(atposition < 1 || dotposition < atposition+2 || dotposition+2 >= email.length){
		// 	$(".email_error").removeClass("hidden");
		// 	is_error = 1;
		// }
		if(!/^[0-9]{10}$/.test(phone_number)){
			$(".phone_number_error").removeClass("hidden");
			is_error = 1;
		}
	
		if(is_error == 1){
			return false;
		}
		else
		{
			$('#dataform').unbind('submit').submit();
		}
	})

	$(document).on('input blur', '.email', function(event){
		if(event.type === 'input'){
			this.value = this.value.replace(/\s/g, '');
		}
		validateEyeToEyeEmail(true);
	});

	$(".user_listing").select2();
	
	$('#from_user_id, #to_user_id').chosen({
		width: '100%',
		max_selected_options: 1,
		search_contains: true
	});
	function load_datepicker(){
		$(".datepicker").datepicker({
				 format: 'dd-mm-yyyy',
				 autoclose:true,
				 
		});
	}

	load_datepicker()

	$(document).on("click",".cancel_form",function(){
		window.location.replace("<?php echo $this->config->item('admin_base_url').'business_eyetoeye_management'; ?>");
	})
	jQuery(function($) {
		function updateReasonValidation(){
			var isRejected = $('#is_approved').val() == '3';
			$('#reason').prop('required', isRejected);
			$('#reason_required').toggle(isRejected);
		}

		updateReasonValidation();
		$('#is_approved').change(updateReasonValidation);
  });
</script>
