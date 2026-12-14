<script>

	$('.user_management_form').validate({
		rules: {
			email: {
              email: true
          	},          	
		}		
	});

	$(".user_management_form").validate({ 
      onsubmit: false,
      submitHandler: function(form) {  
       if ($(form).valid())
       {
           form.submit(); 
       }
       return false; // prevent normal form posting
     }
    });

	var validateemail = 0;
	$(document).on('blur','.validateemail',function(){

		var email = $(this).val();
		var user_id = $(".user_id").val();
		var url = '<?php echo $this->config->item("admin_base_url")."user_management/checkemail"; ?>';

		$.ajax({
			type:'post',
			url:url,
			data:{email:email,user_id:user_id},
			success:function(flag){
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
		})
	})

	$(document).on('click','.submitbtncls',function(){
		//alert('here'); 
		var first_name = $(".first_name").val().trim();
		var last_name = $(".last_name").val().trim();
		var chapter = $(".chapter").val().trim();
		var user_role = $(".chapter_role").val().trim();
		var forum = $(".forumfieldcls").val().trim();
	//	var badge = $(".badgefieldcls").val().trim();
		var email = $(".email").val().trim();
		var phone_number = $(".phone_number").val().trim();
		//var password = $(".password").val().trim();
	//	var confirm_password = $(".confirm_password").val().trim();
		var state = $(".state").val().trim();
		var area = $(".area").val().trim();
		var city = $(".city").val().trim();
		var user_id = $(".user_id").val().trim();
		var join_date = $(".join_date").val().trim();
		var expire_date = $(".expire_datepicker").val().trim();
		var atposition=email.indexOf("@");
		var dotposition=email.lastIndexOf(".");
		var is_error = 0;

		$(".first_name_error").addClass("hidden");
		$(".last_name_error").addClass("hidden");
		$(".email_error").addClass("hidden");
		$(".phone_number_error").addClass("hidden");
	//	$(".password_error").addClass("hidden");
		//$(".confirm_password_error").addClass("hidden");
		$(".state_error").addClass("hidden");
		$(".city_error").addClass("hidden");
		$(".area_error").addClass("hidden");
		$(".chapter_error").addClass("hidden");
		$(".chapter_role_error").addClass("hidden");
		$(".forum_error").addClass("hidden");
	//	$(".badge_error").addClass("hidden");
		$(".join_date_error").addClass("hidden");
		$(".expire_date_error").addClass("hidden");

		//console.log(chapter_role+" "+chapter+" "+forum);
		//return false;
		
		if(chapter == "" && user_role !='' && user_role != 2){
			$(".chapter_error").removeClass("hidden");
			is_error = 1;
		}
		// if(user_role == ""){
		// 	$(".user_role_error").removeClass("hidden");
		// 	is_error = 1;
		// }
		if(forum == "" && user_role != '' && user_role != 2 && user_role != 3 && user_role != 4){
			$(".forum_error").removeClass("hidden");
			is_error = 1;
		}
		/*if(badge == "" && user_role != '' && user_role != 2 && user_role != 3 && user_role != 4 && user_role != 5 && user_role != 6){
			$(".badge_error").removeClass("hidden");
			is_error = 1;
		}*/
		if(first_name == ""){
			$(".first_name_error").removeClass("hidden");
			is_error = 1;
		} 
		if(last_name == ""){
			$(".last_name_error").removeClass("hidden");
			is_error = 1;
		}
		if(atposition < 1 || dotposition < atposition+2 || dotposition+2 >= email.length){
			$(".validate_email_error").addClass("hidden");
			$(".email_error").removeClass("hidden");
			is_error = 1;
		}
		if(phone_number == ""){
			$(".phone_number_error").removeClass("hidden");
			is_error = 1;
		}
		/*if(password == "" && user_id == ""){
			$(".password_error").removeClass("hidden");
			is_error = 1;
		}
		if(confirm_password == "" && user_id == ""){
			$(".confirm_password_error").removeClass("hidden");
			is_error = 1;
		}*/
		if(password != "" && confirm_password != "" && password != confirm_password && user_id == ""){
			$(".password_cont_error").removeClass("hidden");
			is_error = 1;
		}
		if(state == ""){
			$(".state_error").removeClass("hidden");
			is_error = 1;
		}
		if(area == ""){
			$(".area_error").removeClass("hidden");
			is_error = 1;
		}
		if(city == ""){
			$(".city_error").removeClass("hidden");
			is_error = 1;
		}

		if(join_date == ""){
			$(".join_date_error").removeClass("hidden");
			is_error = 1;
		}

		if(expire_date == ""){
			$(".expire_date_error").removeClass("hidden");
			is_error = 1;
		}

		if(validateemail == 1){
			is_error = 1;
			ScrollToTop()
		}

		if(is_error == 1){
			return false;
		}
	});

	$(".user_listing").select2();

	function load_datepicker(){
		$(".datepicker").datepicker({
				 format: 'dd-mm-yyyy',
				 autoclose:true,
				 endDate: '+0d',
		});
	}

	load_datepicker()

	$(".expire_datepicker").datepicker({
			 format: 'dd-mm-yyyy',
			 autoclose:true,
			 startDate: '',
	});
	


	$(document).on("change",".state",function(){
		var state_id = $(this).val();
		var url = "<?php echo $this->config->item('admin_base_url').'user_management/get_city'; ?>";

		$.ajax({
				type: "get",
				url: url,
				data: {
						result_type: 'ajax',state_id:state_id
				},
				success: function(html) {
					$(".citycls").html(html);
				}
		});
	});

	$(document).on("change",".city",function(){
		var city_id = $(this).val();
		var url = "<?php echo $this->config->item('admin_base_url').'user_management/get_area'; ?>";

		$.ajax({
				type: "get",
				url: url,
				data: {
						result_type: 'ajax',city_id:city_id
				},
				success: function(html) {
					$(".areacls").html(html);
				}
		});
	})

	$(document).on("change",".chapter",function(){
		var chapter_id = $(this).val();
		var url = "<?php echo $this->config->item('admin_base_url').'user_management/get_forum'; ?>";

		$.ajax({
				type: "get",
				url: url,
				data: {
						result_type: 'ajax',chapter_id:chapter_id
				},
				success: function(html) {
					$(".forumfieldcls").html(html);
				}
		});
	})

	$(document).on("change",".chapter_role",function(){
		var role = $(this).val();
		$('.chaptercls .select2-selection__rendered').text('Select chapter name');
		$('.forumcls .select2-selection__rendered').text('Select Circle');
		$("#chapter").val('');
		$("#forum").val('');
		$(".forumfieldcls").html('Select Circle');

		if(role == 2){
			$(".forumcls").addClass("hidden");
			$(".chaptercls").addClass("hidden");
			//$(".badgecls").addClass("hidden");
		}
		else if(role == 3 || role == 4){
			$(".forumcls").addClass("hidden");
			$(".chaptercls").removeClass("hidden");
			//$(".badgecls").addClass("hidden");
		} 
		else if(role == 5 || role == 6){
			$(".chaptercls").removeClass("hidden");
			$(".forumcls").removeClass("hidden");
			//$(".badgecls").addClass("hidden");
		}
		else{
			$(".forumcls").removeClass("hidden");
			$(".chaptercls").removeClass("hidden");
			//$(".badgecls").removeClass("hidden");
		}
	})

	$(document).on("click",".cancel_form",function(){
		window.location.replace("<?php echo $this->config->item('admin_base_url').'user_management'; ?>");
	})

	$(document).on("click",".removeimage",function(){
			var id = "<?php echo $this->uri->segment(4); ?>";
			var url = "<?php echo $this->config->item('admin_base_url').'user_management/remove_image'; ?>";
			var dummy_image = "<?php echo $this->config->item('dummy_user_image'); ?>";

			$.ajax({
					type: "get",
					url: url,
					data: {
							result_type: 'ajax',id:id
					},
					success: function(html) {
						// $(".forumfieldcls").html(html);
						// $("#user_pic").attr("data-default-file",dummy_image);
						// $('#user_pic').dropify();
					}
			});
	})

	// $(document).on('submit','#import_form', function(event){
	// 	alert('');
 //        event.preventDefault();
 //        $.ajax({
 //            url:'<?php echo $this->config->item("admin_base_url")."user_management/import_user"; ?>',
 //            method:"POST",
 //            data:new FormData(this),
 //            contentType:false,
 //            cache:false,
 //            processData:false,
 //            success:function(data){
 //                $('#import_user_list').modal('hide');
 //                //$('#file').val('');
 //                //load_data();
 //                //alert(data);
 //            }
 //        })
 //    });
</script>
