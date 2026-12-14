
<script type="text/javascript">

  $(document).on("click",".submitbtncls",function(){
    var title = $(".title").val().trim();
   // var description = $(".description").val().trim();
    //var published = $(".published").val().trim();
    var is_error = 0;

    $(".title_error").addClass("hidden");
    //$(".description_error").addClass("hidden");
    //$(".published_error").addClass("hidden");

    if(title == ""){
      $(".title_error").removeClass("hidden");
      is_error = 1;
    }

    //if(description == ""){
     // $(".description_error").removeClass("hidden");
      //is_error = 1;
    //}
    //if(published == ""){
      //$(".published_error").removeClass("hidden");
      //is_error = 1;
    //}
	

    if(is_error == 1){
      return false;
    }

  })

$(document).on("click",".cancel_form",function(){
  window.location.replace("<?php echo $this->config->item('admin_base_url').'cms_management'; ?>");
})

$(document).on("click",".removeimage",function(){
		
	var id = '<?php echo $this->uri->segment(4); ?>';
	
	var url = $(this).parents(".imageurl").data("image_url");
	//var url = $(".rendercls").html();
	var imghtml = "<img src='"+url+"'>";
	$(".rendercls").html(imghtml);
	$(this).parents(".previewcls").addClass("has-preview");
	$(this).parents(".imageurl").find(".dropify-preview").show();
	var response = confirm("are you sure ? you want to delete image ?")
	var ref = this;
	
	var url = "<?php echo $this->config->item('admin_base_url').'cms_management/removeimage'; ?>";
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
