<script type="text/javascript">

    $(document).on("click",".submitbtncls",function(e){

		     e.preventDefault();
		    var to_user = parseInt($('#to_user').val());
		   
			var title = $("#title").val().trim();
		   
		    var is_error = 0;

		
			$(".name_error").addClass("hidden");
		    $(".user_id_error").addClass("hidden");
			
		if(!$.isNumeric( to_user )){
				
					$(".user_id_error").removeClass("hidden");
					is_error = 1;
			}
        if(title == ""){
           $(".name_error").removeClass("hidden");
            is_error = 1;
        }
	    
        if(is_error == 1){
				return false;
		}
		else
		{
			$('#dataform').append('<input type="hidden" name="save" value="submitForm">');
			$('#dataform').unbind('submit').submit();
		}
    })
	$('#to_user').chosen({width: '100%', max_selected_options: 1, search_contains: true});
   
	$(document).on("click",".cancel_form",function(){
  		window.location.replace("<?php echo $this->config->item('admin_base_url').'announcement_management'; ?>");
  	})

</script>
