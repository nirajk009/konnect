<script>

	$('.visitors_form').validate({
		rules: {
			email: {
			  //required : true,
              email: true
          },
		} 
	});

	$(".visitors_form").validate({ 
      onsubmit: false,
      submitHandler: function(form) {  
       if ($(form).valid())
       {
           form.submit(); 
       }
       return false; // prevent normal form posting
     }
    });

	$(document).on('click','.submitbtncls',function(){

		var first_name = $(".first_name").val().trim();
		var last_name = $(".last_name").val().trim();
		var phone_number = $(".phone_number").val().trim();
		var profession = $(".profession").val().trim();
		var speciality = $(".speciality").val().trim();
		var visit_date = $(".visit_date").val().trim();
		//var created_by = $("#to_user_chosen").val().trim();
		var is_error = 0;

		$(".first_name_error").addClass("hidden");
		$(".last_name_error").addClass("hidden");
		$(".phone_number_error").addClass("hidden");	
		$(".profession_error").addClass("hidden");
		$(".speciality_error").addClass("hidden");
		$(".visit_date_error").addClass("hidden");
		//$(".created_by_error").addClass("hidden");

		
		if(first_name == ""){
			$(".first_name_error").removeClass("hidden");
			is_error = 1;
		}
		if(last_name == ""){
			$(".last_name_error").removeClass("hidden");
			is_error = 1;
		}
		if(phone_number == ""){
			$(".phone_number_error").removeClass("hidden");
			is_error = 1;
		}
		if(profession == ""){
			$(".profession_error").removeClass("hidden");
			is_error = 1;
		}
		if(speciality == ""){
			$(".speciality_error").removeClass("hidden");
			is_error = 1;
		}
		if(visit_date == ""){
			$(".visit_date_error").removeClass("hidden");
			is_error = 1;
		}
		// if(created_by == ""){
		// 	$(".created_by_error").removeClass("hidden");
		// 	is_error = 1;
		// }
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
        url: '<?php echo $this->config->item('admin_base_url').'visitors/get_user'; ?>',
    },
    {
    });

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
