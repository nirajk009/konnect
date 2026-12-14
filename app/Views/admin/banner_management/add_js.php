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
  window.location.replace("<?php echo $this->config->item('admin_base_url').'banner_management'; ?>");
})

$('.banner_image').on('dropify.afterClear', function(){
  var banner_id = $('#exiting_id').val();
  if(!banner_id){
    return;
  }

  $.ajax({
    type: 'POST',
    url: '<?php echo $this->config->item('admin_base_url').'banner_management/remove_image'; ?>',
    dataType: 'json',
    data: {id: banner_id},
    success: function(response){
      if(!response || response.success !== true){
        alert(response && response.message ? response.message : 'Image could not be removed. Please try again.');
      }
    },
    error: function(xhr){
      var message = 'Image could not be removed. Please try again.';
      if(xhr.responseJSON && xhr.responseJSON.message){
        message = xhr.responseJSON.message;
      }
      alert(message);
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
