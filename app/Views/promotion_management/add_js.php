
<script type="text/javascript">

  $(document).on("click",".submitbtncls",function(){
    var title = $(".title").val().trim();
    var user_id = $("#to_user_chosen").val().trim();
	  var amount = $(".amount").val().trim();
	  //var to_datecls = $(".to_datecls").val().trim();
	  //var from_datecls = $(".from_datecls").val().trim();
    var is_error = "";

    $(".title_error").addClass("hidden");
    $(".user_id_error").addClass("hidden");
    $(".amount_error").addClass("hidden");
	  //$(".from_datecls_error").addclass("hidden");
	  //$(".to_datecls_error").addclass("hidden");

    if(title == ""){
      $(".title_error").removeClass("hidden");
      is_error = 1;
    }

    if(user_id == ""){
      $(".user_id_error").removeClass("hidden");
      is_error = 1;
    }

    if(amount == "" || amount < 0){
      $(".amount_error").removeClass("hidden");
      is_error = 1;
    }

	 /*if(from_datecls == ""){
     $(".from_datecls_error").removeClass("hidden");
     is_error = 1;
    }
	 if(to_datecls == "" ){
      $(".to_datecls_error").removeClass("hidden");
      is_error = 1;
    }*/
    if(is_error == 1){
      return false;
    }

  })
  $(".user_listing").select2();

  $('#to_user').chosen({max_selected_options: 1});
    $('#to_user').ajaxChosen({
        minTermLength: 2,
        dataType: 'json',
        type: 'get',
        url: '<?php echo $this->config->item('admin_base_url').'promotion_management/get_user'; ?>',
    },
    {
    });

  function load_datepicker(){
    $(".datepicker").datepicker({
         format: 'dd-mm-yyyy',
         autoclose:true,
         startDate: '+0d',
    });
  }

  load_datepicker()

$(document).on("click",".cancel_form",function(){
  window.location.replace("<?php echo $this->config->item('admin_base_url').'promotion_management'; ?>");
})
$('#editor1').ckeditor();
$(function() {
    $('#editor1').ckeditor({
        toolbar: 'Full',
        enterMode : CKEDITOR.ENTER_BR,
        shiftEnterMode: CKEDITOR.ENTER_P
    });
});
jQuery(function($) {
          $('.autonumber').autoNumeric('init');
      });
</script>
