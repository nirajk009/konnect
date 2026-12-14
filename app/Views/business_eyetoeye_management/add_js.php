<script>
	
	$('.business_eye_to_eye_form').validate({
		rules: {
			email: {
				required : true,
              	email: true,
          },
		}
	});

	$(".business_eye_to_eye_form").validate({ 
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
		if(phone_number == ""){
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

	$(".user_listing").select2();
	
	$('#from_user_id').chosen({max_selected_options: 1});
	$('#from_user_id').ajaxChosen({
      minTermLength: 2,
      dataType: 'json',
      type: 'get',
      url: '<?php echo $this->config->item('admin_base_url').'business_eyetoeye_management/get_user'; ?>',
  },
  {
  });
	$('#to_user_id').chosen({max_selected_options: 1});
	$('#to_user_id').ajaxChosen({
      minTermLength: 2,
      dataType: 'json',
      type: 'get',
      url: '<?php echo $this->config->item('admin_base_url').'business_eyetoeye_management/get_user'; ?>',
  },
  {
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
