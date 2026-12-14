<script type="text/javascript">

  $(document).on("click",".submitbtncls",function(){
    var title = $(".title").val().trim();
    var is_error = 0;

    $(".title_error").addClass("hidden");

    if(title == ""){
      $(".title_error").removeClass("hidden");
      is_error = 1;
    }

    if(is_error == 1){
      return false;
    }
  })

$(document).on("click",".cancel_form",function(){
  window.location.replace("<?php echo $this->config->item('admin_base_url').'cms_management'; ?>");
})

$('.cms_image, .module_image').on('dropify.afterClear', function(){
  var cms_id = $('#exiting_id').val();
  if(!cms_id){
    return;
  }

  $.ajax({
    type: 'POST',
    url: '<?php echo $this->config->item('admin_base_url').'cms_management/remove_image'; ?>',
    dataType: 'json',
    data: {id: cms_id},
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

$(document).on("click",".removeimage",function(){
	var id = '<?php echo $this->uri->segment(4); ?>';
	var url = $(this).parents(".imageurl").data("image_url");
	var imghtml = "<img src='"+url+"'>";
	$(".rendercls").html(imghtml);
	$(this).parents(".previewcls").addClass("has-preview");
	$(this).parents(".imageurl").find(".dropify-preview").show();
	var response = confirm("are you sure ? you want to delete image ?")
	var ref = this;
	
	var url = "<?php echo $this->config->item('admin_base_url').'cms_management/remove_image'; ?>";
	if(response && id != ''){
		$.ajax({
		  type: "POST",
		  url: url,
		  data: {result_type: 'ajax',id:id},
		  success: function(html) {
			removeImage(ref);
		  }
		})
	}
	
	if(response && id == ''){
		removeImage(ref);
	}
})

$(document).on("change",".module_image",function(){
	var ref = this;
	setTimeout(function(){
		var src = $(ref).parents(".previewcls").find(".rendercls img").attr('src');
		$(ref).parents(".imageurl").attr("data-image_url","");
		$(ref).parents(".imageurl").attr("data-image_url",src);
	}, 500);
})

function removeImage(ref){
	$(".rendercls").html('');
	$(ref).parents(".previewcls").removeClass("has-preview");
	$(ref).parents(".imageurl").find(".dropify-preview").hide();
}

$('#editor1').ckeditor();
$(function() {
    $('#editor1').ckeditor({
        toolbar: 'Full',
        enterMode : CKEDITOR.ENTER_BR,
        shiftEnterMode: CKEDITOR.ENTER_P
    });
});

</script>
