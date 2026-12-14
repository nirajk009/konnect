<script>
     
    $('#setting').validate({
        onkeyup: false,
        rules: {
            from_time: {
                required: true,
            },
            to_time: {
                required: true,
            }
        },
        messages: {
          from_time: {
              required: 'From Time cannot be blank',
          },
          to_time: {
              required: 'To Time cannot be blank',
          },
        }
    });

    $("#setting").validate({ 
      onsubmit: false,
      submitHandler: function(form) {  
       if ($(form).valid())
       {
           form.submit(); 
       }
       return false; // prevent normal form posting
     }
    });

    $(document).on("click",".cancel_form",function(){
        window.location.replace("<?php echo $this->config->item('admin_base_url').'setting'; ?>");
    })
</script>
