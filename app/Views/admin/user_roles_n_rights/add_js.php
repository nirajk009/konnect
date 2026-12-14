
<script type="text/javascript">

  $(document).on("click",".submitbtncls",function(){
    var role_type = $(".role_type").val().trim();
    var is_error = 0;

    $(".role_type_error").addClass("hidden");
  
    if(role_type == ""){
      $(".role_type_error").removeClass("hidden");
      is_error = 1;
    }    
    if(is_error == 1){
      return false;
    }

  })

$(document).on("click",".cancel_form",function(){
  window.location.replace("<?php echo $this->config->item('admin_base_url').'user_roles_n_rights'; ?>");
})

$(document).on("click",".parent",function(){
      var id = $(this).data('id');

      if ($(this).is(':checked')) {
        $(".child"+id).prop("checked",true);
      }
});

$(document).on("click",".childcls",function(){
  if (!($(this).is(':checked'))) {
      $(this).parents(".role_module").find(".parent").prop("checked",false);
  }
  else
    $(this).parents(".role_module").find(".listcls").prop("checked",true);
})

$(document).on("click",".addcls",function(){
      var id = $(this).data('id');

      if ($(this).is(':checked')) {
        $(this).parents(".role_module").find(".viewcls").prop("checked",true);
      }
});


$(document).on("change",".role_typecls",function(){
  var id = $(this).val();
  var url = "<?php echo $this->config->item('admin_base_url').'user_roles_n_rights/check_role_type'; ?>";

  $.ajax({
    type:'post',
    url:url,
    data:{role_type:id},
    success:function(flag){
      if(flag == 1){
        $(".dup_role_type_error").removeClass("hidden");
      }
      else{
        $(".dup_role_type_error").addClass("hidden");
      }
    }
  })

})
</script>
