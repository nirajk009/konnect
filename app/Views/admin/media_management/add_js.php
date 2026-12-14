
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

$(document).on("click",".cancel_form",function(){
  window.location.replace("<?php echo $this->config->item('admin_base_url').'media_management'; ?>");
})

$('.media_image').on('dropify.afterClear', function(){
  var media_id = $('#exiting_id').val();
  if(!media_id){
    return;
  }

  $.ajax({
    type: 'POST',
    url: '<?php echo $this->config->item('admin_base_url').'media_management/remove_image'; ?>',
    dataType: 'json',
    data: {id: media_id},
    success: function(response){
      if(!response.success){
        alert('Image could not be removed. Please try again.');
      }
    },
    error: function(){
      alert('Image could not be removed. Please try again.');
    }
  });
});

$('#editor1').ckeditor();
$(function() {
    $('#editor1').ckeditor({
        toolbar: 'Full',
        enterMode : CKEDITOR.ENTER_BR,
        shiftEnterMode: CKEDITOR.ENTER_P
    });
});
</script>
