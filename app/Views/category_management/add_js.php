
<script type="text/javascript">

 $(document).on("click",".submitbtncls",function(){
      var name = $(".name").val().trim();
      var is_error = 0;

      $(".name_error").addClass("hidden");
      
      if(name == ""){
        $(".name_error").removeClass("hidden");
        is_error = 1;
      }
      if(is_error == 1){
        return false;
      }
    })
    $(".user_listing").select2();

    $(document).on("click",".cancel_form",function(){
        window.location.replace("<?php echo $this->config->item('admin_base_url').'category_management'; ?>");
    })
$('#editor1').ckeditor();
</script>
