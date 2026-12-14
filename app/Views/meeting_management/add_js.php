<script type="text/javascript">

    $(document).on("click",".submitbtncls",function(e){
// /    		  e.preventDefault(e);
    		var selectedDate = document.getElementById("datetimepicker1").value;
    		if(selectedDate != "")
    		{
    			 var newdt = selectedDate.split(' ');
			    var newdt1 = newdt[0].split('-');
			     var newdt2 = newdt[1].split(':');
			     var dateOne = new Date(newdt1[2], newdt1[1], newdt1[0], newdt2[0],newdt2[1],newdt2[2]); 
    		}
    		 // varDate = new Date(selectedDate);
			    var selectedDate1 = document.getElementById("datetimepicker2").value;
		    if(selectedDate1 != "")
    		{

			  
			    var dt = selectedDate1.split(' ');
			    var dt1 = dt[0].split('-');
			    var dt2 = dt[1].split(':');
			    var dateTwo = new Date(dt1[2], dt1[1], dt1[0], dt2[0],dt2[1],dt2[2]);  
			}
		    //varDate1 = new Date(selectedDate1);
		     	if (dateOne > dateTwo) {    
                 $.confirm({'title': 'Alert', 'message': "<strong>Start Date Time is greater than End Date Time.</strong>", 'buttons': {'ok': {'class': 'btn_center'}}});
                return false;
            }  
			var chapter = parseInt($('#chapter').val());
			var forum = parseInt($('#forum').val());
			var title = $(".title").val().trim();
		    var meeting_type = $(".meeting_type").val().trim();
		    //var descrption = $(".descrption").val().trim();
		    var address = $(".address").val().trim();
		    var state_name = $(".state_name").val().trim();
			var city_name = $(".city_name").val().trim();
			var area_name = $(".area_name").val().trim();
			/*var chapter = $(".chapter").val().trim();
			var forum_name = $(".forum_name").val().trim();*/
			var start_datetime = $(".start_datetime").val().trim();
			var end_datetime = $(".end_datetime").val().trim();
		    var is_error = 0;

		
			$(".title_error").addClass("hidden");
		    $(".meeting_type_error").addClass("hidden");
  		 //$(".descrption_error").addClass("hidden");
			$(".address_error").addClass("hidden");
			$(".state_name_error").addClass("hidden");
			$(".city_name_error").addClass("hidden");
			$(".area_name_error").addClass("hidden");
			$(".chapter_error").addClass("hidden");
			$(".forum_name_error").addClass("hidden");
			$(".start_datetime_error").addClass("hidden");
			$(".end_datetime_error").addClass("hidden");
	
        if(title == ""){
           $(".title_error").removeClass("hidden");
            is_error = 1;
        }
		    if(meeting_type == ""){
            $(".meeting_type_error").removeClass("hidden");
          is_error = 1;
        }
		if(address == ""){
           $(".address_error").removeClass("hidden");
          is_error = 1;
        }
	    if(state_name == "" ){
           $(".state_name_error").removeClass("hidden");
           is_error = 1;
        }
	    if(city_name == ""){
           $(".city_name_error").removeClass("hidden");
           is_error = 1;
        }
	    if(area_name == ""){
            $(".area_name_error").removeClass("hidden");
            is_error = 1;
        }
         if(meeting_type != ""){
		 
		if(!$.isNumeric( chapter )){
				$(".chapter_error").removeClass("hidden");
				is_error = 1;
		}
	    if(meeting_type == "3" || meeting_type == "4"){
		if(!$.isNumeric( forum )){
			
				$(".forum_name_error").removeClass("hidden");
				is_error = 1;
		}
		}
		}
		if(start_datetime == ""){
			$(".start_datetime_error").removeClass("hidden");
			is_error = 1;
		}
		if(end_datetime == ""){
			$(".end_datetime_error").removeClass("hidden");
			is_error = 1;
		}
        if(is_error == 1){
			return false;
		}
		else
		{
			$('#dataform').unbind('submit').submit();
		}
    })
	
	$(".user_listing").select2();
	
     function load_datetimepicker(){
	   $('.datetimepicker').datetimepicker({
			pickDate: false,
			minuteStep: 15,
			use24hours: true,
			pickerPosition: 'bottom-right',
			timeFormat: "HH:ii P",
			format: 'dd-mm-yyyy HH:ii P' ,
			autoclose: true,
			startDate : '+0d'	
		});
	}
	   load_datetimepicker()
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
