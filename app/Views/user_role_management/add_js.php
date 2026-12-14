
<script type="text/javascript">

  $(document).on("click",".submitbtncls",function(){
    var title = $(".title").val().trim();
    //var description = $(".description").val().trim();
    
    var is_error = 0;

    $(".title_error").addClass("hidden");
    //$(".description_error").addClass("hidden");
    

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
 function ConfirmDelete()
    {
      var x = confirm("Are you sure you want to delete?");
      if (x)
          return true;
      else
        return false;
    }
  })

$(document).on("click",".cancel_form",function(){
  window.location.replace("<?php echo $this->config->item('admin_base_url').'user_role_management'; ?>");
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
