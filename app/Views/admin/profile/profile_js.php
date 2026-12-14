<?php
$flash = !empty($flash_response) ? $flash_response : $this->session->flashdata('response');
?>
<script>
    function showProfileToast(message, type) {
        type = type || 'success';
        var $toast = $('#profile_action_toast');
        if ($toast.length) {
            $toast.removeClass('toast-success toast-error toast-info');
            $toast.addClass('toast-' + type);

            var iconHtml = '<i class="fas fa-check-circle"></i>';
            if (type === 'error') {
                iconHtml = '<i class="fas fa-exclamation-circle"></i>';
            } else if (type === 'info') {
                iconHtml = '<i class="fas fa-info-circle"></i>';
            }

            $toast.html(iconHtml + ' <span>' + message + '</span>');
            $toast.addClass('show');

            if (window.profileToastTimer) {
                clearTimeout(window.profileToastTimer);
            }

            window.profileToastTimer = setTimeout(function () {
                $toast.removeClass('show');
            }, 3500);
        }

        if (window.$ && $.Notification) {
            $.Notification.notify(type === 'error' ? 'error' : 'success', 'top right', type === 'error' ? 'Error' : 'Success', message);
        }
    }

    <?php if (!empty($flash) && is_array($flash)): ?>
        $(document).ready(function () {
            showProfileToast(<?= json_encode($flash['message'] ?? 'Profile updated successfully.') ?>, <?= json_encode(($flash['status'] ?? '') == $this->lang->line('message_type_success') ? 'success' : 'error') ?>);
        });
    <?php endif; ?>

    $(document).on('input', '.first_name, .last_name', function () {
        this.value = this.value.replace(/[^A-Za-z\s]/g, '');
    });

    $(document).on('input', '.mobile_primary, .mobile_secondary', function () {
        this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
    });

    function isValidProfileMobile(value) {
        return /^[0-9]{10}$/.test(value);
    }

    $('.profile_image').on('dropify.afterClear', function (event, element) {
        $('#remove_profile_photo').val('1');
        $.ajax({
            type: 'POST',
            url: '<?php echo $this->config->item('admin_base_url') . 'profile/remove_image'; ?>',
            dataType: 'json',
            data: {},
            success: function (response) {
                if (response && response.success === true) {
                    showProfileToast('Profile picture removed successfully.', 'success');
                }
            },
            error: function () {
                showProfileToast('Profile picture removed from view. Save to apply changes.', 'info');
            }
        });
    });

    $('.profile_image').on('change', function () {
        if (this.files && this.files.length) {
            $('#remove_profile_photo').val('0');
        }
    });

    $(document).on('submit', '#profile_form', function (event) {
        var name_pattern = /^[A-Za-z\s]+$/;
        var first_name = $('.first_name').val().trim();
        var last_name = $('.last_name').val().trim();
        var mobile_primary = $('.mobile_primary').val().trim();
        var mobile_secondary = $('.mobile_secondary').val().trim();
        var state = $('.state').val();
        var city = $('.city').val();
        var area = $('.area').val();
        var join_date = $('.join_date').val().trim();

        var is_error = false;
        var $firstErrorElement = null;

        $('.error').addClass('hidden');

        if (!first_name || !name_pattern.test(first_name)) {
            $('.first_name_error').removeClass('hidden');
            if (!$firstErrorElement) $firstErrorElement = $('.first_name');
            is_error = true;
        }

        if (!last_name || !name_pattern.test(last_name)) {
            $('.last_name_error').removeClass('hidden');
            if (!$firstErrorElement) $firstErrorElement = $('.last_name');
            is_error = true;
        }

        if (!isValidProfileMobile(mobile_primary)) {
            $('.mobile_primary_error').removeClass('hidden');
            if (!$firstErrorElement) $firstErrorElement = $('.mobile_primary');
            is_error = true;
        }

        if (mobile_secondary !== '' && !isValidProfileMobile(mobile_secondary)) {
            $('.mobile_secondary_error').removeClass('hidden');
            if (!$firstErrorElement) $firstErrorElement = $('.mobile_secondary');
            is_error = true;
        }

        if (!state) {
            $('.state_error').removeClass('hidden');
            if (!$firstErrorElement) $firstErrorElement = $('.state');
            is_error = true;
        }

        if (!city) {
            $('.city_error').removeClass('hidden');
            if (!$firstErrorElement) $firstErrorElement = $('.city');
            is_error = true;
        }

        if (!area) {
            $('.area_error').removeClass('hidden');
            if (!$firstErrorElement) $firstErrorElement = $('.area');
            is_error = true;
        }

        if (!join_date) {
            $('.join_date_error').removeClass('hidden');
            if (!$firstErrorElement) $firstErrorElement = $('.join_date');
            is_error = true;
        }

        if (is_error) {
            event.preventDefault();
            showProfileToast('Please correct the highlighted fields before submitting.', 'error');
            if ($firstErrorElement && $firstErrorElement.length) {
                $('html, body').animate({
                    scrollTop: $firstErrorElement.offset().top - 120
                }, 300);
                $firstErrorElement.focus();
            }
            return false;
        }

        return true;
    });

    $(document).on("change", ".state", function () {
        var state_id = $(this).val();
        var url = "<?php echo $this->config->item('admin_base_url') . 'profile/get_city'; ?>";

        $(".areacls").html('<option value="">Select Area</option>');

        if (!state_id) {
            $(".citycls").html('<option value="">Select City</option>');
            return;
        }

        $.ajax({
            type: "get",
            url: url,
            data: {
                result_type: 'ajax',
                state_id: state_id
            },
            success: function (html) {
                $(".citycls").html(html);
            }
        });
    });

    $(document).on("change", ".city", function () {
        var city_id = $(this).val();
        var url = "<?php echo $this->config->item('admin_base_url') . 'profile/get_area'; ?>";

        if (!city_id) {
            $(".areacls").html('<option value="">Select Area</option>');
            return;
        }

        $.ajax({
            type: "get",
            url: url,
            data: {
                result_type: 'ajax',
                city_id: city_id
            },
            success: function (html) {
                $(".areacls").html(html);
            }
        });
    });

    function load_datepicker() {
        if ($.fn.datepicker) {
            $('.datepicker_dob, .datepicker_anni').datepicker({
                format: 'dd-mm-yyyy',
                autoclose: true,
                endDate: '+0d'
            });
            $('.datepicker_join, .datepicker_expire').datepicker({
                format: 'dd-mm-yyyy',
                autoclose: true
            });
        }
    }

    $(document).ready(function () {
        load_datepicker();
    });

    $(document).on("click", ".cancel_form", function () {
        window.location.replace("<?php echo $this->config->item('admin_base_url') . 'profile'; ?>");
    });
</script>
