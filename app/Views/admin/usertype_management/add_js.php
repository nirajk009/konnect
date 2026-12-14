<script>
    function updateBulletPoints(){
        var points = [];
        $('.bullet-point-input').each(function(){
            var point = $.trim($(this).val());
            if (point !== '') {
                points.push(point);
            }
        });
        $('#bullet_points').val(points.join('\n'));

        $('.bullet-point-row').each(function(index){
            $(this).find('.bullet-point-number').text((index + 1) + '.');
        });
    }

    $(document).on('click', '#add_bullet_point', function(){
        var row = $('.bullet-point-row').first().clone();
        row.find('.bullet-point-input').val('');
        $('#bullet_point_list').append(row);
        updateBulletPoints();
        row.find('.bullet-point-input').focus();
    });

    $(document).on('click', '.remove-bullet-point', function(){
        var row = $(this).closest('.bullet-point-row');
        if ($('.bullet-point-row').length === 1) {
            row.find('.bullet-point-input').val('').focus();
        } else {
            row.remove();
        }
        updateBulletPoints();
    });

    $(document).on('input', '.bullet-point-input', updateBulletPoints);

    $(document).on('keydown', '.bullet-point-input', function(event){
        if (event.key === 'Enter') {
            event.preventDefault();
            $('#add_bullet_point').click();
        }
    });

    $('#bullet_point_list').closest('form').on('submit', updateBulletPoints);

    $(document).on('click', '.submitbtncls', function(){
        var userType = $('.user_type').val();
        $('.user_type_error').addClass('hidden');

        if ($('.user_type').length && $.trim(userType) === '') {
            $('.user_type_error').removeClass('hidden');
            return false;
        }
    });

    $(document).on('click', '.cancel_form', function(){
        window.location.replace("<?php echo $this->config->item('admin_base_url').'usertype_management'; ?>");
    });
</script>
