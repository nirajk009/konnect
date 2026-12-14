
<script type="text/javascript">

  $(document).on("click",".submitbtncls",function(){
    var title = $(".title").val().trim();
    //var description = $(".description").val().trim();
    
    var is_error = 0;

    $(".title_error").addClass("hidden");
   // $(".description_error").addClass("hidden");
    

    if(title == ""){
      $(".title_error").removeClass("hidden");
      is_error = 1;
    }

    //if(description == ""){
      //$(".description_error").removeClass("hidden");
      //is_error = 1;
    //}


    if(is_error == 1){
      return false;
    }

  })

$('.certificate_image').on('dropify.afterClear', function(){
	var certificate_id = $('#exiting_id').val();
	if(!certificate_id){
		return;
	}

	$.ajax({
		type: 'POST',
		url: '<?php echo $this->config->item('admin_base_url').'certificate_management/remove_image'; ?>',
		dataType: 'json',
		data: {id: certificate_id},
		error: function(){
			alert('Image could not be removed. Please try again.');
		}
	});
});

$(document).on("click",".cancel_form",function(){
  window.location.replace("<?php echo $this->config->item('admin_base_url').'certificate_management'; ?>");
})
$('#editor1').ckeditor();
$(function() {
    $('#editor1').ckeditor({
        toolbar: 'Full',
        enterMode : CKEDITOR.ENTER_BR,
        shiftEnterMode: CKEDITOR.ENTER_P
    });
});
</script>
