
<script>

$(document).on('click','.submitbtncls',function(){

		var first_name = $(".first_name").val().trim();
		var last_name = $(".last_name").val().trim();
		var chapter = $(".chapter").val().trim();
		var chapter_role = $(".chapter_role").val().trim();
		var forum = $(".forumfieldcls").val().trim();
		var email = $(".email").val().trim();
		var mobile_primary = $(".mobile_primary").val().trim();
		var state = $(".state").val().trim();
		var city = $(".city").val().trim();
		var area = $(".area").val().trim();
		var join_date = $(".join_date").val().trim();
		var is_error = 0;

		$(".first_name_error").addClass("hidden");
		$(".last_name_error").addClass("hidden");
		$(".email_error").addClass("hidden");
		$(".mobile_primary_error").addClass("hidden");
		$(".state_error").addClass("hidden");
		$(".city_error").addClass("hidden");
		$(".area_error").addClass("hidden");

		$(".chapter_error").addClass("hidden");
		$(".chapter_role_error").addClass("hidden");
		$(".forum_error").addClass("hidden");
		$(".join_date_error").addClass("hidden");

		console.log(forum);

		if(chapter == "" && chapter_role != 2){
			$(".chapter_error").removeClass("hidden");
			is_error = 1;
		}
		if(chapter_role == ""){
			$(".chapter_role_error").removeClass("hidden");
			is_error = 1;
		}
		if(forum == "" && chapter_role != 2 && chapter_role != 3 && chapter_role != 4){
			$(".forum_error").removeClass("hidden");
			is_error = 1;
		}
		if(first_name == ""){
			$(".first_name_error").removeClass("hidden");
			is_error = 1;
		}
		if(last_name == ""){
			$(".last_name_error").removeClass("hidden");
			is_error = 1;
		}
		if(email == ""){
			$(".email_error").removeClass("hidden");
			is_error = 1;
		}
		if(mobile_primary == ""){
			$(".mobile_primary_error").removeClass("hidden");
			is_error = 1;
		}
		if(state == ""){
			$(".state_error").removeClass("hidden");
			is_error = 1;
		}
		if(city == ""){
			$(".city_error").removeClass("hidden");
			is_error = 1;
		}
		if(area == ""){
			$(".area_error").removeClass("hidden");
			is_error = 1;
		}
		if(join_date == ""){
			$(".join_date_error").removeClass("hidden");
			is_error = 1;
		}
		if(is_error == 1){
			return false;
		}
	})	
	$(document).on("change",".state",function(){
		var state_id = $(this).val();
		var url = "<?php echo $this->config->item('admin_base_url').'profile/get_city'; ?>";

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
		var url = "<?php echo $this->config->item('admin_base_url').'profile/get_area'; ?>";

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
	function load_datepicker(){
		$(".datepicker").datepicker({
				 format: 'dd-mm-yyyy',
				 autoclose:true,
				 endDate: '+0d',
		});
	}

	$(document).on("change",".chapter",function(){
		var chapter_id = $(this).val();
		var url = "<?php echo $this->config->item('admin_base_url').'profile/get_forum'; ?>";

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
		if(role == 2){
			$(".forumcls").addClass("hidden");
			$(".chaptercls").addClass("hidden");
		}
		else if(role == 3 || role == 4){
			$(".forumcls").addClass("hidden");
			$(".chaptercls").removeClass("hidden");
		}
		else{
			$(".forumcls").removeClass("hidden");
			$(".chaptercls").removeClass("hidden");
		}
	})

	load_datepicker()
	$(document).on("click",".cancel_form",function(){
		window.location.replace("<?php echo $this->config->item('admin_base_url').'profile'; ?>");
	})

</script>