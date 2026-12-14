<script type="text/javascript">
	$(document).ready(function(){
		var is_chrome = /chrome/.test(navigator.userAgent.toLowerCase());
		$("input:not([type=password]),textarea").prop("autocomplete", is_chrome ? 'disabled' : 'off');
	});

	$(document).keypress(function(e) {
		if(e.which == 13) {
			var index = $('.ui-dform-text').index(document.activeElement) + 1;
			$('.ui-dform-text').eq(index).focus();
		}
	});

	/* =========================================================
	   REAL-TIME INPUT SANITIZERS (BLOCK SPECIAL CHARACTERS)
	========================================================= */

	// Names: Letters and single spaces only (no numbers or special characters)
	$(document).on('input paste keyup', '.first_name, .last_name', function() {
		var self = this;
		setTimeout(function() {
			var val = self.value.replace(/[^a-zA-Z\s]/g, '');
			self.value = val.replace(/\s{2,}/g, ' ');
		}, 0);
	});

	// Postcode: Digits only (max 6 digits)
	$(document).on('input paste keyup', '.postcode', function() {
		var self = this;
		setTimeout(function() {
			self.value = self.value.replace(/[^0-9]/g, '').slice(0, 6);
		}, 0);
	});

	// House No: Alphanumeric and address safe symbols (#, -, /, ,, spaces)
	$(document).on('input paste keyup', '.house_no', function() {
		var self = this;
		setTimeout(function() {
			self.value = self.value.replace(/[^a-zA-Z0-9\s\-\/#,]/g, '');
		}, 0);
	});

	// Landmark: Alphanumeric and safe punctuation (-, ,, ., spaces)
	$(document).on('input paste keyup', '.landmark', function() {
		var self = this;
		setTimeout(function() {
			self.value = self.value.replace(/[^a-zA-Z0-9\s\-,\.]/g, '');
		}, 0);
	});

	// PAN Number: Uppercase alphanumeric only (max 10 chars)
	$(document).on('input paste keyup', '.validatepan', function() {
		var self = this;
		setTimeout(function() {
			self.value = self.value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 10);
		}, 0);
	});

	// Mobile numbers: Digits only (max 10 digits)
	$(document).on('input paste keyup', '.phone_number, .mobile_secondary, #mobile, #mobile_secondary', function() {
		var self = this;
		setTimeout(function() {
			self.value = self.value.replace(/[^0-9]/g, '').slice(0, 10);
		}, 0);
	});

	// Office and Residence Phone: Digits, hyphens, and spaces only (max 15 chars)
	$(document).on('input paste keyup', '.office_phone, .residence_phone, #office_phone, #residence_phone', function() {
		var self = this;
		setTimeout(function() {
			self.value = self.value.replace(/[^0-9\-\s]/g, '').slice(0, 15);
		}, 0);
	});

	// Account Name: Letters and spaces only
	$(document).on('input paste keyup', '.account_name, #account_name', function() {
		var self = this;
		setTimeout(function() {
			var val = self.value.replace(/[^a-zA-Z\s]/g, '');
			self.value = val.replace(/\s{2,}/g, ' ');
		}, 0);
	});

	// Account Number: Digits only (max 18 digits)
	$(document).on('input paste keyup', '.account_number, #account_number', function() {
		var self = this;
		setTimeout(function() {
			self.value = self.value.replace(/[^0-9]/g, '').slice(0, 18);
		}, 0);
	});

	// IFSC Code: Uppercase alphanumeric only (max 11 chars)
	$(document).on('input paste keyup', '.ifsc_code, #ifsc_code', function() {
		var self = this;
		setTimeout(function() {
			self.value = self.value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 11);
		}, 0);
	});

	// Branch Name: Alphanumeric and spaces only
	$(document).on('input paste keyup', '.branch_name, #branch_name', function() {
		var self = this;
		setTimeout(function() {
			self.value = self.value.replace(/[^a-zA-Z0-9\s]/g, '');
		}, 0);
	});

	// UPI / PhonePe / GooglePay / Paytm: Valid handle chars (alphanumeric, @, ., -, _)
	$(document).on('input paste keyup', '.upi, .phonepe, .googlepay, .paytm, #upi, #phonepe, #googlepay, #paytm', function() {
		var self = this;
		setTimeout(function() {
			self.value = self.value.replace(/[^a-zA-Z0-9@\.\-_]/g, '');
		}, 0);
	});

	/* =========================================================
	   ASYNC CHECKERS (EMAIL & PAN)
	========================================================= */

	var validateemail = 0;
	$(document).on('blur', '.validateemail', function(){
		var email = $(this).val();
		var user_id = $(".user_id").val();
		var url = '<?php echo $this->config->item("admin_base_url")."user_management/checkemail"; ?>';

		if (email.trim() !== '') {
			$.ajax({
				type: 'post',
				url: url,
				data: {email: email, user_id: user_id},
				success: function(flag){
					if(flag == 1){
						$(".email_error").addClass("hidden");
						$(".validate_email_error").removeClass("hidden");
						validateemail = 1;
					}
					else{
						$(".validate_email_error").addClass("hidden");
						validateemail = 0;
					}
				}
			});
		}
	});

	var validatepan = 0;
	$(document).on('blur', '.validatepan', function(){
		var pan_number = $(this).val();
		var user_id = $(".user_id").val();
		var url = '<?php echo $this->config->item("admin_base_url")."user_management/check_pan_number"; ?>';

		if (pan_number.trim() !== '') {
			$.ajax({
				type: 'post',
				url: url,
				data: {pan_number: pan_number, user_id: user_id},
				success: function(flag){
					if(flag == 1){
						$(".pan_number_error").removeClass("hidden");
						validatepan = 1;
					}
					else{
						$(".pan_number_error").addClass("hidden");
						validatepan = 0;
					}
				}
			});
		}
	});

	/* =========================================================
	   FORM SUBMIT VALIDATION
	========================================================= */

	$(document).on('submit', '#dataform', function(){
		var first_name = String($(".first_name").val() || '').trim();
		var last_name = String($(".last_name").val() || '').trim();
		var country = String($(".country").val() || '').trim();
		var state = String($(".state").val() || '').trim();
		var city = String($(".city").val() || '').trim();
		var postcode = String($(".postcode").val() || '').trim();
		var pan_number = String($(".validatepan").val() || '').trim().toUpperCase();
		var phone_number = String($(".phone_number").val() || '').trim();
		var mobile_secondary = String($(".mobile_secondary").val() || '').trim();
		var email = String($(".email").val() || '').trim();
		var password = String($(".password").val() || '').trim();
		var confirm_password = String($(".confirm_password").val() || '').trim();
		var user_type = String($("#user_type").val() || '').trim();
		var chapter = String($(".chapter").val() || '').trim();
		var forum = String($(".forumfieldcls").val() || '').trim();
		var subscription_paid = String($("#subscription_amount_paid").val() || '').trim();
		var user_id = String($(".user_id").val() || '').trim();
		var join_date = String($(".join_date").val() || '').trim();

		var account_name = String($(".account_name").val() || '').trim();
		var account_number = String($(".account_number, #account_number").val() || '').trim();
		var ifsc_code = String($(".ifsc_code").val() || '').trim().toUpperCase();

		var emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
		var nameRegex = /^[A-Za-z ]{2,50}$/;
		var is_error = 0;

		// Reset all error messages
		$(".first_name_error, .last_name_error, .country_error, .state_error, .city_error, .area_error, .postcode_error, .pan_format_error, .pan_number_error, .phone_number_error, .mobile_secondary_error, .email_error, .validate_email_error, .password_error, .confirm_password_error, .password_cont_error, .chapter_error, .chapter_role_error, .user_type_error, .forum_error, .badge_error, .join_date_error, .expire_date_error, .account_name_error, .account_number_error, .ifsc_code_error").addClass("hidden");

		// 1. First Name Validation
		if(first_name === "") {
			$(".first_name_error").text("<?php echo $this->lang->line('please_enter_first_name')?>").removeClass("hidden");
			is_error = 1;
		} else if(!nameRegex.test(first_name)) {
			$(".first_name_error").text("Use only letters and spaces (min 2 characters).").removeClass("hidden");
			is_error = 1;
		}

		// 2. Last Name Validation
		if(last_name === "") {
			$(".last_name_error").text("<?php echo $this->lang->line('please_enter_last_name')?>").removeClass("hidden");
			is_error = 1;
		} else if(!nameRegex.test(last_name)) {
			$(".last_name_error").text("Use only letters and spaces (min 2 characters).").removeClass("hidden");
			is_error = 1;
		}

		// 3. Country, State, City
		if(country === "") {
			$(".country_error").removeClass("hidden");
			is_error = 1;
		}
		if(state === "") {
			$(".state_error").removeClass("hidden");
			is_error = 1;
		}
		if(city === "") {
			$(".city_error").removeClass("hidden");
			is_error = 1;
		}

		// 4. Postcode (if filled, must be exactly 6 digits)
		if(postcode !== "" && !/^[0-9]{6}$/.test(postcode)) {
			$(".postcode_error").removeClass("hidden");
			is_error = 1;
		}

		// 5. PAN Number (if filled, must be valid PAN format)
		if(pan_number !== "" && !/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/.test(pan_number)) {
			$(".pan_format_error").removeClass("hidden");
			is_error = 1;
		}

		// 6. Primary Mobile Number (Required, 10 digits)
		if(!/^[0-9]{10}$/.test(phone_number)) {
			$(".phone_number_error").removeClass("hidden");
			is_error = 1;
		}

		// 7. Secondary Mobile Number (Optional, but if filled must be 10 digits)
		if(mobile_secondary !== "" && !/^[0-9]{10}$/.test(mobile_secondary)) {
			$(".mobile_secondary_error").removeClass("hidden");
			is_error = 1;
		}

		// 8. Email Address (Required, valid email format)
		if(email === "" || !emailRegex.test(email)) {
			$(".email_error").removeClass("hidden");
			is_error = 1;
		}

		// 9. Password (Required on Add user, min 6 characters)
		if(user_id === "" && password === "") {
			$(".password_error").removeClass("hidden");
			is_error = 1;
		}
		if(user_id === "" && confirm_password === "") {
			$(".confirm_password_error").removeClass("hidden");
			is_error = 1;
		}
		if(password !== "" && password.length < 6) {
			$(".password_error").text("Password must be at least 6 characters.").removeClass("hidden");
			is_error = 1;
		}
		if(password !== "" && confirm_password !== "" && password !== confirm_password) {
			$(".password_cont_error").removeClass("hidden");
			is_error = 1;
		}

		// 10. Membership plan
		if ($("#pending-member-request").length && subscription_paid === "1") {
			if (password.length < 8) {
				$(".password_error").text("Set a password of at least 8 characters to activate.").removeClass("hidden");
				is_error = 1;
			}
			if (password !== confirm_password) {
				$(".password_cont_error").removeClass("hidden");
				is_error = 1;
			}
		}
		if($("#membership_plan_field").length && subscription_paid === "1" && user_type === "") {
			$(".user_type_error").removeClass("hidden");
			is_error = 1;
		}

		// 11. Chapter and Forum
		if(chapter === "" && $("#chapter").prop("required")) {
			$(".chapter_error").removeClass("hidden");
			is_error = 1;
		}
		if(forum === "" && $("#forum").prop("required")) {
			$(".forum_error").removeClass("hidden");
			is_error = 1;
		}

		// 12. Dates
		if(join_date === "") {
			$(".join_date_error").removeClass("hidden");
			is_error = 1;
		}

		// 13. Account Details Validation (if filled)
		if(account_name !== "" && !/^[A-Za-z ]{2,100}$/.test(account_name)) {
			$(".account_name_error").removeClass("hidden");
			is_error = 1;
		}
		if(account_number !== "" && !/^[0-9]{6,18}$/.test(account_number)) {
			$(".account_number_error").removeClass("hidden");
			is_error = 1;
		}
		if(ifsc_code !== "" && !/^[A-Z]{4}0[A-Z0-9]{6}$/.test(ifsc_code) && !/^[A-Z0-9]{11}$/.test(ifsc_code)) {
			$(".ifsc_code_error").removeClass("hidden");
			is_error = 1;
		}

		// 14. Async Duplication Errors
		if(validateemail === 1) {
			$(".validate_email_error").removeClass("hidden");
			is_error = 1;
		}
		if(validatepan === 1) {
			$(".pan_number_error").removeClass("hidden");
			is_error = 1;
		}

		// If any validation error occurred, stop submit and smoothly scroll to first error
		if(is_error === 1) {
			var $firstErr = $('#dataform .error:not(.hidden)').first();
			$firstErr.closest('details').prop('open', true);
			if($firstErr.length) {
				$('html, body').animate({
					scrollTop: $firstErr.closest('.form-group').offset().top - 100
				}, 400);
			}
			return false;
		}

		return true;
	});

	/* =========================================================
	   SELECT2 & DATEPICKER INITIALIZATION
	========================================================= */

	$(".user_listing").select2({width: "100%"});

	$("#subscription_amount_paid").on("change", function() {
		var choosePlan = this.value === "1";
		var planField = $("#membership_plan_field");
		planField.find(".text-danger").prop("hidden", !choosePlan);
		if ($("#pending-member-request").length) {
			$(".password-required").prop("hidden", !choosePlan);
			$(".submitbtncls").text(choosePlan ? "Save and activate" : "Save pending request");
			$("#payment-note").toggleClass("confirm-payment", choosePlan);
		}
		planField.find("select").prop("disabled", !choosePlan).prop("required", choosePlan);
		planField.find(".user_type_error").addClass("hidden");
	}).trigger("change");

	$(document).on('focus', '.select2.select2-container', function (e) {
		var isOriginalEvent = e.originalEvent;
		var isSingleSelect = $(this).find(".select2-selection--single").length > 0;
		if (isOriginalEvent && isSingleSelect) {
			$(this).siblings('select:enabled').select2('open');
		}
	});

	function load_datepicker(){
		$(".datepicker").datepicker({
			format: 'dd-mm-yyyy',
			autoclose: true,
			endDate: '+0d'
		});
	}

	load_datepicker();

	$(document).on("change", "#parent_user", function(){
		var option = $("option:selected", this);
		var join_date = $(option).data('date');
		if (join_date) {
			var date = new Date(join_date);
			$('#join_date').datepicker('setStartDate', date);
		}
	});

	/* =========================================================
	   DYNAMIC LOCATION & ROLE SELECT HANDLERS
	========================================================= */

	$(document).on("change", ".country", function(){
		var country_id = $(this).val();
		var url = "<?php echo $this->config->item('admin_base_url').'user_management/get_state'; ?>";

		$.ajax({
			type: "get",
			url: url,
			data: { result_type: 'ajax', country_id: country_id },
			success: function(html) {
				$(".statecls").html(html);
			}
		});
	});

	$(document).on("change", ".state", function(){
		var state_id = $(this).val();
		var url = "<?php echo $this->config->item('admin_base_url').'user_management/get_city'; ?>";

		$.ajax({
			type: "get",
			url: url,
			data: { result_type: 'ajax', state_id: state_id },
			success: function(html) {
				$(".citycls").html(html);
			}
		});
	});

	$(document).on("change", ".city", function(){
		var city_id = $(this).val();
		var url = "<?php echo $this->config->item('admin_base_url').'user_management/get_area'; ?>";

		$.ajax({
			type: "get",
			url: url,
			data: { result_type: 'ajax', city_id: city_id },
			success: function(html) {
				$(".areacls").html(html);
			}
		});
	});

	var circleRequest;
	$("#chapter").on("change", function() {
		var chapterId = this.value;
		var circle = $("#forum");
		if (circleRequest) {
			circleRequest.abort();
		}
		circle.empty().append(new Option("Select circle", "")).trigger("change");
		if (!chapterId) {
			return;
		}
		circleRequest = $.get("<?= $this->config->item('admin_base_url') ?>user_management/get_forum", {
			result_type: 'ajax',
			chapter_id: chapterId
		}).done(function(html) {
			circle.html(html);
			if (circle.find("option").length === 1) {
				circle.find("option").text("No active circles in this chapter");
			}
			circle.trigger("change");
		}).fail(function(xhr, reason) {
			if (reason !== "abort") {
				circle.find("option").text("Select chapter again to retry");
				circle.trigger("change");
			}
		});
	});

	$(document).on("click", ".cancel_form", function(){
		window.location.replace("<?php echo $this->config->item('admin_base_url').'user_management'; ?>");
	});

	/* =========================================================
	   IMAGE REMOVAL HANDLERS
	========================================================= */

	$(document).on("click", ".removeimage", function(){
		var id = "<?php echo $this->uri->segment(4); ?>";
		var url = "<?php echo $this->config->item('admin_base_url').'user_management/remove_image'; ?>";
		$.ajax({
			type: "get",
			url: url,
			data: { result_type: 'ajax', id: id }
		});
	});

	$(document).on("click", ".payment_proof_image .removeimage", function(){
		var id = "<?php echo $this->uri->segment(4); ?>";
		var url = "<?php echo $this->config->item('admin_base_url').'user_management/remove_payment_proof_image'; ?>";
		$.ajax({
			type: "get",
			url: url,
			data: { result_type: 'ajax', id: id }
		});
	});

	$(document).on("click", ".aadharcard_front_image .removeimage", function(){
		var id = "<?php echo $this->uri->segment(4); ?>";
		var url = "<?php echo $this->config->item('admin_base_url').'user_management/remove_aadharcard_front_image'; ?>";
		$.ajax({
			type: "get",
			url: url,
			data: { result_type: 'ajax', id: id }
		});
	});

	$(document).on("click", ".aadharcard_back_image .removeimage", function(){
		var id = "<?php echo $this->uri->segment(4); ?>";
		var url = "<?php echo $this->config->item('admin_base_url').'user_management/remove_aadharcard_back_image'; ?>";
		$.ajax({
			type: "get",
			url: url,
			data: { result_type: 'ajax', id: id }
		});
	});

	$(document).on("click", ".pancard_image .removeimage", function(){
		var id = "<?php echo $this->uri->segment(4); ?>";
		var url = "<?php echo $this->config->item('admin_base_url').'user_management/remove_pancard_image'; ?>";
		$.ajax({
			type: "get",
			url: url,
			data: { result_type: 'ajax', id: id }
		});
	});

	$(document).on("click", ".driving_license_image .removeimage", function(){
		var id = "<?php echo $this->uri->segment(4); ?>";
		var url = "<?php echo $this->config->item('admin_base_url').'user_management/remove_driving_license_image'; ?>";
		$.ajax({
			type: "get",
			url: url,
			data: { result_type: 'ajax', id: id }
		});
	});
</script>
