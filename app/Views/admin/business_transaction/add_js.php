<script>

	function cleanAmount(value) {
		return String(value || '').replace(/^\u20B9\s*/, '').replace(/,/g, '').trim();
	}

	function validateReferralEmail(showError) {
		var businessType = String($('.business_type').val() || '');
		var $email = $('.referral_email');
		var email = $.trim($email.val());
		var isValid = /^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/.test(email);
		var errorMessage = /[A-Z]/.test(email)
			? 'Referral email must use lowercase letters only.'
			: 'Please enter a valid referral email address.';

		if (businessType !== '2') {
			$email.removeClass('field-invalid').get(0).setCustomValidity('');
			$('.referral_email_error').addClass('hidden');
			return true;
		}

		$email.toggleClass('field-invalid', !isValid);
		$('.referral_email_error').text(errorMessage);
		$('.referral_email_error').toggleClass('hidden', isValid || !showError);
		$email.get(0).setCustomValidity(isValid ? '' : errorMessage);
		return isValid;
	}

	function updateBusinessTypeFields() {
		var businessType = String($('.business_type').val() || '');
		var isReferral = businessType === '2';

		$('.businesscls').toggle(!isReferral).toggleClass('hidden', isReferral);
		$('.referalcls').toggle(isReferral).toggleClass('hidden', !isReferral);
		$('.referral_name, .referral_email, .referral_phone').prop('required', isReferral);
		$('input[name="referral_type"], input[name="referral_status"]').prop('required', isReferral);
		$('.amount, .month, .week').prop('required', true);
	}

	function validateBusinessTransaction() {
		var businessType = String($('.business_type').val() || '');
		var fromUser = parseInt($('#from_user_id').val(), 10);
		var toUser = parseInt($('#to_user_id').val(), 10);
		var month = $.trim($('.month').val());
		var week = String($('.week').val() || '');
		var amount = cleanAmount($('.amount').val());
		var hasError = false;

		$('.from_username_error, .to_username_error, .to_user_id_error, .month_error, .week_error, .amount_error, .referral_type_error, .referral_status_error, .referral_name_error, .referral_email_error, .referral_phone_error, .reviewscls_error, .rattingstar_error, .reason_error').addClass('hidden');

		if ($('#from_user_id').length && !$.isNumeric(fromUser)) {
			$('.from_username_error').removeClass('hidden');
			hasError = true;
		}

		if (!$.isNumeric(toUser)) {
			$('.to_username_error, .to_user_id_error').removeClass('hidden');
			hasError = true;
		}

		if ($.isNumeric(fromUser) && $.isNumeric(toUser) && fromUser === toUser) {
			$.confirm({'title': 'CONFIRM', 'message': "<strong class='confirm_font'>From user and To user cannot be the same. Please select a different user.</strong>", 'buttons': {'Okay': {'class': ''}}});
			return false;
		}

		if (!/^(January|February|March|April|May|June|July|August|September|October|November|December)\s\d{4}$/.test(month)) {
			$('.month_error').removeClass('hidden');
			hasError = true;
		}

		if (!/^[1-5]$/.test(week)) {
			$('.week_error').removeClass('hidden');
			hasError = true;
		}

		if (!/^\d+(\.\d{1,2})?$/.test(amount) || parseFloat(amount) <= 0 || parseFloat(amount) > 9999999999.99) {
			$('.amount_error').removeClass('hidden');
			hasError = true;
		}

		if (businessType === '2') {
			var referralName = $.trim($('.referral_name').val());
			var referralEmail = $.trim($('.referral_email').val());
			var referralPhone = $.trim($('.referral_phone').val());

			if (!$('input[name="referral_type"]:checked').length) {
				$('.referral_type_error').removeClass('hidden');
				hasError = true;
			}
			if (!$('input[name="referral_status"]:checked').length) {
				$('.referral_status_error').removeClass('hidden');
				hasError = true;
			}
			if (!/^[A-Za-z ]{2,100}$/.test(referralName)) {
				$('.referral_name_error').removeClass('hidden');
				hasError = true;
			}
			if (!validateReferralEmail(true)) {
				hasError = true;
			}
			if (!/^[0-9]{10}$/.test(referralPhone)) {
				$('.referral_phone_error').removeClass('hidden');
				hasError = true;
			}
		}

		if (businessType === '1') {
			if (!$('input[name="reviews"]:checked').length) {
				$('.reviewscls_error').removeClass('hidden');
				hasError = true;
			}
			if (!$('input[name="ratting"]:checked').length) {
				$('.rattingstar_error').removeClass('hidden');
				hasError = true;
			}
		}

		if ($('#is_approved').val() === '3' && !$.trim($('#reason').val())) {
			$('.reason_error').removeClass('hidden');
			$('#reason').focus();
			hasError = true;
		}

		return !hasError;
	}

	$(document).on('input', '.referral_name', function () {
		this.value = this.value.replace(/[^A-Za-z ]/g, '');
	});

	$(document).on('input', '.referral_phone', function () {
		this.value = this.value.replace(/\D/g, '').slice(0, 10);
	});

	$(document).on('input blur', '.referral_email', function (event) {
		if (event.type === 'input') {
			this.value = this.value.replace(/\s/g, '');
		}
		validateReferralEmail(true);
	});

	$(document).on('change select2:select', '#business_type', function () {
		updateBusinessTypeFields();
		validateReferralEmail(false);
	});

	$('#dataform').on('submit', function (e) {
		if (!validateBusinessTransaction()) {
			e.preventDefault();
			return false;
		}
	});

	$(document).on('click', '.submitbtncls', function (e) {
		e.preventDefault();
		updateBusinessTypeFields();

		if (!validateBusinessTransaction()) {
			return false;
		}

		if ($('#is_approved').val() === '2') {
			$.confirm({'title': 'CONFIRM', 'message': "<strong class='confirm_font'>Are you sure you want to approve this transaction?</strong>", 'buttons': {'Yes': {'class': '', 'action': function() { document.getElementById('dataform').submit(); }}, 'No': {'class': 'special'}}});
			return false;
		}

		document.getElementById('dataform').submit();
	});

	$(".user_listing").select2();

	$('#from_user_id, #to_user_id').chosen({
		width: '100%',
		max_selected_options: 1,
		search_contains: true
	});


	function myFunction() {
		updateBusinessTypeFields();
	}

	function load_datepicker(){
		$(".datepicker").datepicker({
				 format: 'dd-mm-yyyy',
				 autoclose:true,
				 endDate: '+0d',
		});

		$(".monthpicker").datepicker({
				 changeMonth: true,
				 changeYear: true,
				 showButtonPanel: true,
				 format: 'MM yyyy',
				 autoclose:true,
				 viewMode: "months",
				 minViewMode: "months",
				 endDate: '+0d',
				 orientation: "bottom" // add this for placemenet
		});

		$(".yearpicker").datepicker({
				 format: 'yyyy',
				 autoclose:true,
		});
	}

	load_datepicker()

	$(document).on("click",".cancel_form",function(){
		window.location.replace("<?php echo $this->config->item('admin_base_url').'business_transaction'; ?>");
	})

	/*
	$(".user_selection").autocomplete({
	  source: function( request, response ) {
	   $.ajax({
		url: "<?php echo $this->config->item('admin_base_url').'business_transaction/get_user'; ?>",
		type: 'get',
		dataType: "json",
		data: {
		 search: request.term
		},
		success: function( data ) {
		 response( data );
		}
	   });
	  },
	  select: function (event, ui) {
	   // Set selection
	   $(".user_selection").val(ui.item.label); // display the selected text
	   //$('#selectuser_id').val(ui.item.value); // save selected id to input
	   return false;
	  }
	});
	$(".user_selection1").autocomplete({
	  source: function( request, response ) {
	   $.ajax({
		url: "<?php echo $this->config->item('admin_base_url').'business_transaction/get_user'; ?>",
		type: 'get',
		dataType: "json",
		data: {
		 search: request.term
		},
		success: function( data ) {
		 response( data );
		}
	   });
	  },
	  select: function (event, ui) {
	   // Set selection
	   $(".user_selection1").val(ui.item.label); // display the selected text
	   //$('#selectuser_id').val(ui.item.value); // save selected id to input
	   return false;
	  }
	});
	*/
	jQuery(function($) {
		      $('.autonumber').autoNumeric('init');
		      updateBusinessTypeFields();
		     <?php if((!empty($editRecord[0]['is_approved']) && $editRecord[0]['is_approved'] == '3'))
				{ ?>
					$('.divreason').show();
					$('#reason').prop('required', true);
				<?php }
				else
				{ ?>
					$('.divreason').hide();
					$('#reason').prop('required', false);
				 <?php } ?>
		      $('#is_approved').change(function(){
		      		var selected_val = $(this).val();
		      		if(selected_val == 3)
		      		{
		      			$('.divreason').show();
						$('#reason').prop('required', true);

		      		}
		      		else
		      		{
		      			$('.divreason').hide();
						$('#reason').prop('required', false);
		      		}
		      });
		  });
</script>
