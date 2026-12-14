<script>
    $(document).on('click','.submitbtncls',function(){


      var forum_leader = $(".forum_leader").val();
      var deputy_forum_leader = $(".deputy_forum_leader").val();
		//var chapter_name = $(".chapter_name").val().trim();
      var name = $(".name").val().trim();
		  var description = $(".description").val().trim();
		  var is_error = 0;

      $(".forum_leader_error").addClass("hidden");
      $(".deputy_forum_leader_error").addClass("hidden");
		//$(".chapter_name_error").addClass("hidden");
		  $(".name_error").addClass("hidden");
		  $(".description_error").addClass("hidden");

		var chapter_namecls = $(".chapter_namecls").val().trim();
        var name = $(".name").val().trim();
		var description = $(".description").val().trim();
		var is_error = 0;

		$(".chapter_namecls_error").addClass("hidden");
		$(".name_error").addClass("hidden");
		$(".description_error").addClass("hidden");

   /* if(forum_leader == ""){
           $(".forum_leader_error").removeClass("hidden");
           is_error = 1;
    }
    if(deputy_forum_leader == ""){
           $(".deputy_forum_leader_error").removeClass("hidden");
           is_error = 1;
    } */
		
		if(chapter_namecls == ""){
           $(".chapter_namecls_error").removeClass("hidden");
			is_error = 1;
        }
        if(name == ""){
           $(".name_error").removeClass("hidden");
            is_error = 1;
        }
		 //if(description == ""){
         //   $(".description_error").removeClass("hidden");
           // is_error = 1;
        //}

        if(is_error == 1){
            return false;
        }
    })

   //$(".user_listing").select2();

  $('#forum_leader_id').chosen({max_selected_options: 1});
  $('#forum_leader_id').ajaxChosen({
      minTermLength: 2,
      dataType: 'json',
      type: 'get',
      url: '<?php echo $this->config->item('admin_base_url').'forum_management/get_user'; ?>',
  },
  {
  });
  $('#deputy_forum_leader_id').chosen({max_selected_options: 1});
  $('#deputy_forum_leader_id').ajaxChosen({
      minTermLength: 2,
      dataType: 'json',
      type: 'get',
      url: '<?php echo $this->config->item('admin_base_url').'forum_management/get_user'; ?>',
  },
  {
  });

    $(document).on("click",".cancel_form",function(){
  		window.location.replace("<?php echo $this->config->item('admin_base_url').'forum_management'; ?>");
  	})

</script>
