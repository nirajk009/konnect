<script type="text/javascript">

    $(document).on("click", ".submitbtncls", function(){
        var fixedAudience = $("#dataform").attr("data-fixed-audience") === "1";
        var title = String($(".title").val() || '').trim();
        var meetingType = String($(".meeting_type").val() || '').trim();
        var chapter = $("#chapter").val();
        var forum = $("#forum").val();
        var address = String($(".address").val() || '').trim();
        var meetUrl = String($(".meet_url").val() || '').trim();
        var state = String($(".state_name").val() || '').trim();
        var city = String($(".city_name").val() || '').trim();
        var area = String($(".area_name").val() || '').trim();
        var startDate = String($(".start_date").val() || '').trim();
        var startTime = String($(".start_time").val() || '').trim();
        var endDate = String($(".end_date").val() || '').trim();
        var endTime = String($(".end_time").val() || '').trim();
        var zipcode = String($(".zipcode").val() || '').trim();
        var hasError = false;

        $(".error").addClass("hidden");

        if (!title) { $(".title_error").removeClass("hidden"); hasError = true; }
        if (!fixedAudience && !meetingType) { $(".meeting_type_error").removeClass("hidden"); hasError = true; }
        if (!fixedAudience && (!chapter || chapter.length === 0)) { $(".chapter_error").removeClass("hidden"); hasError = true; }
        if (!fixedAudience && (meetingType === "3" || meetingType === "4") && (!forum || forum.length === 0)) {
            $(".forum_name_error").removeClass("hidden");
            hasError = true;
        }
        if (meetUrl && !/^https:\/\/meet\.google\.com\/[^\s]+$/.test(meetUrl)) {
            $(".meet_url_error").removeClass("hidden"); hasError = true;
        }
        if (!fixedAudience && !meetUrl && !address) { $(".address_error").removeClass("hidden"); hasError = true; }
        if (!fixedAudience && !meetUrl && !state) { $(".state_name_error").removeClass("hidden"); hasError = true; }
        if (!fixedAudience && !meetUrl && !city) { $(".city_name_error").removeClass("hidden"); hasError = true; }
        if (!fixedAudience && !meetUrl && !area) { $(".area_name_error").removeClass("hidden"); hasError = true; }
        if (!startDate) { $(".start_date_error").removeClass("hidden"); hasError = true; }
        if (!startTime) { $(".start_time_error").removeClass("hidden"); hasError = true; }
        if (!endDate) { $(".end_date_error").removeClass("hidden"); hasError = true; }
        if (!endTime) { $(".end_time_error").removeClass("hidden"); hasError = true; }
        if (zipcode && !/^[0-9]{6}$/.test(zipcode)) {
			$(".zipcode_error").removeClass("hidden");
            hasError = true;
        }

        var start = parseMeetingDate(startDate, startTime);
        var end = parseMeetingDate(endDate, endTime);
        if (start && end && start > end) {
            $.confirm({'title': 'Alert', 'message': '<strong>End date and time cannot be before start date and time.</strong>', 'buttons': {'ok': {'class': 'btn_center'}}});
            hasError = true;
        }

        return !hasError;
    });

    function parseMeetingDate(date, time){
        if (!date || !time) return null;
        var parts = date.split('-');
        if (parts.length !== 3) return null;
        return new Date(parts[2] + '-' + parts[1] + '-' + parts[0] + 'T' + time + ':00');
    }

	$(document).on("input", ".zipcode", function(){
		this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);
		$(".zipcode_error").addClass("hidden");
	});
	
	$(".user_listing").select2();
	
	$('.meeting_date').datepicker({
		format: 'dd-mm-yyyy',
		autoclose: true
	});
	   /*function TDate() {

		    var selectedDate = document.getElementById("datetimepicker1").value;
		    var newdt = selectedDate.split(' ');
		    var newdt1 = newdt[0].split('-');
		     var newdt2 = newdt[1].split(':');
		     var dateOne = new Date(newdt1[2], newdt1[1], newdt1[0], newdt2[0],newdt2[1],newdt2[2]);  

		   // varDate = new Date(selectedDate);
		    var selectedDate1 = document.getElementById("datetimepicker2").value;
		    var dt = selectedDate1.split(' ');
		    var dt1 = dt[0].split('-');
		    var dt2 = dt[1].split(':');
		    var dateTwo = new Date(dt1[2], dt1[1], dt1[0], dt2[0],dt2[1],dt2[2]);  
		    //varDate1 = new Date(selectedDate1);
		     	if (dateOne > dateTwo) {    
                alert("Date One is greater than Date Two.");    
            }else {    
                alert("Date Two is greater than Date One.");    
            }   
		   
		    return true;
		}*/
	/*
	function load_datetimepicker1(){
	   $('#datetimepicker').datetimepicker({
				pickDate: false,
				minuteStep: 15,
				pickerPosition: 'bottom-right',
				format: 'dd-mm-yyyy HH:ii p',
				autoclose: true,
				
            });
	}
	*/
	   //load_datetimepicker1()
		
	 $(document).on("change","#meeting_type",function(){
      var meeting_type = $(this).val();
      if(meeting_type == 1 || meeting_type == 2)
      {
      	$('.select_chapter').show();
      	$('.select_forum').hide();
      	if(meeting_type == 1)
      	{
      		$('#chapter').removeAttr("multiple");
      		$("#chapter").select2("destroy");

			$("#chapter").select2();
      	}
      	if(meeting_type == 2)
      	{
      		$('#chapter').attr("multiple","multiple");
      		$("#chapter").select2("destroy");

			$("#chapter").select2();
      	}
      }
      if(meeting_type == 3 || meeting_type == 4)
      {
      	$('.select_chapter').show();
      	$('.select_forum').show();
      	if(meeting_type == 3)
      	{
      		$('#chapter').removeAttr("multiple");
      		$("#chapter").select2("destroy");

			$("#chapter").select2();
      		$('#forum').removeAttr("multiple");
      		$("#forum").select2("destroy");

			$("#forum").select2();
      	}
      	if(meeting_type == 4)
      	{
      		$('#chapter').attr("multiple","multiple");
      		$("#chapter").select2("destroy");

			$("#chapter").select2();

			$('#forum').attr("multiple","multiple");
      		$("#forum").select2("destroy");

			$("#forum").select2();
      	}
      }
  });   
    $(document).on("change",".statecls",function(){
      var state_id = $(this).val();
      var url = "<?php echo $this->config->item('admin_base_url').'meeting_management/get_cities'; ?>";

      $.ajax({
          type: "POST",
          url: url,
          data: {result_type: 'ajax',state_id:state_id},
          success: function(html) {
            $(".citycls").html(html);
          }
    })
  });

  $(document).on("change",".city",function(){
    var city_id = $(this).val();
    var url = "<?php echo $this->config->item('admin_base_url').'meeting_management/get_area'; ?>";

    $.ajax({
        type: "POST",
        url: url,
        data: {result_type: 'ajax',city_id:city_id},
        success: function(html) {
          $(".areacls").html(html);
        }
    })
  })
	$(document).on("change",".chapter",function(){
		var chapdata=[];
			var $el=$("#chapter");
			$el.find('option:selected').each(function(){
			    chapdata.push($(this).val());
			});
		//var chapter_id = $(this).val();
		var url = "<?php echo $this->config->item('admin_base_url').'meeting_management/get_forum'; ?>";

		$.ajax({
				type: "get",
				url: url,
				data: {
						result_type: 'ajax',chapter_id:chapdata
				},
				success: function(html) {
					$(".forum").html(html);
				}
		});
	})

	$(document).on("click",".cancel_form",function(){
  		window.location.replace("<?php echo $this->config->item('admin_base_url').'meeting_management'; ?>");
  	})

  	$(document).on("click",".invite_user",function(){
  		$("#meeting_user_list").modal('show');
  		//$("#pending_content").addClass('active');
  	})

  	$(document).on("click",".user_list_close",function(){
  		$("#meeting_user_list").modal('hide');
  	})  

</script>
