
<script type="text/javascript">

    jQuery.validator.addMethod("lettersonly", function (value, element)
    {
        return this.optional(element) || /^[a-z," "]+$/i.test(value);
    }, "City name field should only accept characters.");
    
    $('#<?= $viewname ?>').validate({
        onkeyup: false,
        rules: {
            area_name: {
                required: true,
                noSpace: true,
                maxlength: 40,
                lettersonly: true,
            },
            area_code: {
                maxlength: 10,
            },
        },
        messages: {
            area_name: {
                required: 'City Name cannot be blank',
                maxlength: "Please do not enter more than 40 characters.",
            },
            area_code: {
                maxlength: "Please do not enter more than 10 characters.",
            },
        }
    });

</script>