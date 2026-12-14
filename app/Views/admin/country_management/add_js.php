<script>
    $(document).on('click','.submitbtncls',function(){

        var country_name = $(".country_name").val().trim();
        var country_code = $(".country_code").val().trim();
        
        var is_error = 0;

        $(".country_name_error").addClass("hidden");
        $(".country_code_error").addClass("hidden");
       

        if(country_name == ""){
            $(".country_name_error").removeClass("hidden");
            is_error = 1;
        }

        if(country_code == ""){
            $(".country_code_error").removeClass("hidden");
            is_error = 1;
        }
        

        if(is_error == 1){
            return false;
        }
    })

    function load_datepicker(){
        $(".datepicker").datepicker();
    }

    load_datepicker()

    $(document).on("click",".cancel_form",function(){
        window.location.replace("<?php echo $this->config->item('admin_base_url').'country_management'; ?>");
    })
</script>
