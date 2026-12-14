<script>
   

   /* if(forum_leader == ""){
           $(".forum_leader_error").removeClass("hidden");
           is_error = 1;
    }
    if(deputy_forum_leader == ""){
           $(".deputy_forum_leader_error").removeClass("hidden");
           is_error = 1;
    } */
    $(document).on("click",".submitbtncls",function(){

      var chapter = $(".chapter").val().trim();
      var forum_name = $(".forum_name").val().trim();
      var user_id = $(".user_id").val().trim();
       var is_error = 0;

    
      $(".chapter_error").addClass("hidden");
      $(".forum_name_error").addClass("hidden");
      $(".user_id_error").addClass("hidden");
     
    if(chapter == ""){
      $(".chapter_error").removeClass("hidden");
      is_error = 1;
    }
    if(forum_name == ""){
      $(".forum_name_error").removeClass("hidden");
      is_error = 1;
    }
    if(user_id == ""){
      $(".user_id_error").removeClass("hidden");
      is_error = 1;
    }
   
        if(is_error == 1){
            return false;
        }
    })
		$(".user_listing").select2();
		$(document).on("change",".chapter",function(){
    var chapter_id = $(this).val();
    var url = "<?php echo $this->config->item('admin_base_url').'meeting_management/get_forum'; ?>";

    $.ajax({
        type: "get",
        url: url,
        data: {
            result_type: 'ajax',chapter_id:chapter_id
        },
        success: function(html) {
          $(".forum").html(html);
        }
    });
  })
    $(document).on("click",".cancel_form",function(){
  		window.location.replace("<?php echo $this->config->item('admin_base_url').'assign_chapter_management'; ?>");
  	})

</script>
