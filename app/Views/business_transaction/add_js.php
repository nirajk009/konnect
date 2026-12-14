<script>

	$('.business_form').validate({
		rules: {
			email: {
              email: true
          },
		}
	});

	$(".business_form").validate({ 
      onsubmit: false,
      submitHandler: function(form) {  
       if ($(form).valid())
       {
           form.submit(); 
       }
       return false; // prevent normal form posting
     }
    });

	$(document).on('click','.submitbtncls',function(e){
		 e.preventDefault();
		 var from_user = parseInt($('#from_user_id').val());
		var to_user = parseInt($('#to_user_id').val());
		
		if(from_user === to_user)
		{
			 $.confirm({'title': 'CONFIRM', 'message': " <strong class='confirm_font'>From user and To user can not be same. </strong><strong>Select diffrent user.</strong>", 'buttons': {'Okay': {'class': '',
                'action': function() {
                   //$(this).prop('checked', false).trigger("click");
                }}}});
			return false;
		}
		var selected_val = $('#is_approved').val();

  		if(selected_val == 2)
  		{

  			 $.confirm({'title': 'CONFIRM', 'message': " <strong class='confirm_font'>Are you sure you want to approve this trasection? </strong><strong> If you choose approve then you are not able to access edit and delete.</strong>", 'buttons': {'Yes /': {'class': '',
                'action': function() {
                    $('#dataform').unbind('submit').submit();

                }}, ' No': {'class': 'special'}}});
  			 return false;
  		}

		var business_type = $(".business_type").val().trim();

	//	alert(business_type); return false;

		
		if(business_type == '2')
		{
			// var from_username = $("#from_user_id_chosen").val().trim();
			// var to_username = $("#to_user_id_chosen").val().trim();
			var month = $(".month").val().trim();
			var referral_name = $(".referral_name").val().trim();
			var week = $(".week").val().trim();
			var referral_email = $(".referral_email").val().trim();
			var referral_phone = $(".referral_phone").val().trim();
			var atposition=referral_email.indexOf("@");
			var dotposition=referral_email.lastIndexOf(".");

			var is_error = 0;

			// $(".from_username_error").addClass("hidden");
			// $(".to_username_error").addClass("hidden");
			$(".month_error").addClass("hidden");
			$(".week_error").addClass("hidden");
			$(".referral_name_error").addClass("hidden");
			$(".referral_email_error").addClass("hidden");
			$(".referral_phone_error").addClass("hidden");

			if(!$.isNumeric( from_user )){
				$(".from_username_error").removeClass("hidden");
				is_error = 1;
				}

			if(!$.isNumeric( to_user )){
				
					$(".to_username_error").removeClass("hidden");
					is_error = 1;
			}
			if(month == ""){
				$(".month_error").removeClass("hidden");
				is_error = 1;
			}
			if(week == ""){
				$(".week_error").removeClass("hidden");
				is_error = 1;
			}
			if(referral_name == ""){
				$(".referral_name_error").removeClass("hidden");
				is_error = 1;
			}
			if(referral_phone == ""){
				$(".referral_phone_error").removeClass("hidden");
				is_error = 1;
			}
			if(atposition < 1 || dotposition < atposition+2 || dotposition+2 >= referral_email.length){
			$(".referral_email_error").removeClass("hidden");
			is_error = 1;
			}

			if(is_error == 1){
				return false;
			}
			else
			{
				$('#dataform').unbind('submit').submit();
			}
		}
		else if(business_type == '1')
		{
			//alert('Tush'); return false;
			// var from_username = $(".from_username").val();
			// var to_username = $(".to_username").val();
			var month = $(".month").val().trim();
			var amount = $(".amount").val().trim();
			var week = $(".week").val().trim();
			var is_error = 0;

			//alert(from_username); return false;

			// $(".from_username_error").addClass("hidden");
			// $(".to_username_error").addClass("hidden");
			$(".month_error").addClass("hidden");
			$(".amount_error").addClass("hidden");
			$(".week_error").addClass("hidden");
			$(".rattingstar_error").addClass("hidden");
			$(".reviewscls_error").addClass("hidden");
			if(!$.isNumeric( from_user )){
				$(".from_username_error").removeClass("hidden");
				is_error = 1;
				}

			if(!$.isNumeric( to_user )){
				
					$(".to_username_error").removeClass("hidden");
					is_error = 1;
			}
			if(month == ""){
				$(".month_error").removeClass("hidden");
				is_error = 1;
			}
			if(amount == ""){
				$(".amount_error").removeClass("hidden");
				is_error = 1;
			}
			if(week == ""){
				$(".week_error").removeClass("hidden");
				is_error = 1;
			}
			if($('input[name="ratting"]:checked').length == 0){
				$(".rattingstar_error").removeClass("hidden");
				is_error = 1;
			}
			if($('input[name="reviews"]:checked').length == 0){
				$(".reviewscls_error").removeClass("hidden");
				is_error = 1;
			}
			if(is_error == 1){
				return false;
			}
			else
			{
				$('#dataform').unbind('submit').submit();
			}
		}


		})

	$(".user_listing").select2();
	
	$('#from_user_id').chosen({max_selected_options: 1});
	$('#from_user_id').ajaxChosen({
      minTermLength: 2,
      dataType: 'json',
      type: 'get',
      url: '<?php echo $this->config->item('admin_base_url').'business_transaction/get_user'; ?>',
  	},
  	{
  	});
	$('#to_user_id').chosen({max_selected_options: 1});
	$('#to_user_id').ajaxChosen({
      minTermLength: 2,
      dataType: 'json',
      type: 'get',
      url: '<?php echo $this->config->item('admin_base_url').'business_transaction/get_user'; ?>',
  	},
  	{
  	});
	

	function myFunction() {
		var x = document.getElementById("business_type").value;

		if(x == "1"){

			$(".businesscls").removeClass("hidden");
			$(".referalcls").addClass("hidden");
		}
		else
		{
			$(".businesscls").addClass("hidden");
			$(".referalcls").removeClass("hidden");
		}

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

	$('#purpose').on('change', function () {
		// if (this.value == '1'); { No semicolon and I used === instead of ==
		if (business_type === '1'){
			$("#referal").show();
			$("#business").hide();
		} else {
			$("#referal").hide();
			$("#business").show();
		}
	});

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
		     <?php if((!empty($editRecord[0]['is_approved']) && $editRecord[0]['is_approved'] == '3'))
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
		      		if(selected_val == 3)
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
