<?php /*
  @Description: Template add/edit page
  @Author: Samkit Kanadia
  @Date: 25-11-2016

 */ ?>
<?php
$viewname = $this->router->uri->segments[2];
$form_action_func = !empty($company) ? 'change_password_company' : 'change_password';
$pass_validation = !empty($company) ? 'data-type="passwordcheck"' : '';
$base_url = !empty($company) ? base_url('company') : base_url('admin');
$min_pass_length = !empty($company) ? '6' : '6';
?>
<div id="front-login">
    <div class="container full-height">
        <div class="front-login">
            <div class="login-content">
                <div class="fix-width">
                    <div class="login-logo">
                        <a href="<?php echo $this->config->item('admin_base_url'); ?>" class="site-logo">
                            <img alt="Sequin Closet Admin" class="logo-default" src="<?= !empty($this->config->item('site_logo')) && file_exists($this->config->item('image_site_logo') . $this->config->item('site_logo')) ? $this->config->item('image_site_logo_url') . $this->config->item('site_logo') : $this->config->item('base_url') . 'images/renesys.svg' ?>" >
                        </a>
                    </div>
                    <div class="login-form">
                        <div id="div_msg">
                            <?php
                            if (null !== ($this->session->flashdata('response')) && false !== $this->session->flashdata('response')) {
                                $flash = $this->session->flashdata('response');
                                if ($flash['status'] === 'failed') {
                                    ?>
                                    <div class="alert alert-danger">
                                        <a href="javascript:void(0)" class="close close-message" aria-label="close" title="Close">&times;</a>
                                        <?php echo $flash['message']; ?>
                                    </div>
                                <?php } else { ?>
                                    <div class="alert alert-success">
                                        <a href="javascript:void(0)" class="close close-message" aria-label="close" title="Close">&times;</a>
                                        <?php echo $flash['message']; ?>
                                    </div>
                                    <?php
                                }
                            }
                            ?>
                        </div>

                        <div class="login-title"><?= $this->lang->line('reset_password'); ?></div>
                        <form class="form parsley-form" id="<?php echo $viewname; ?>" enctype="multipart/form-data" name="<?php echo $viewname; ?>" method="post" accept-charset="utf-8" action="<?php echo $this->config->item('base_url') . 'reset_password/' . $form_action_func; ?>" novalidate >
                            <div class="form-group">
                                <label for="login-username"><?= $this->lang->line('new_password'); ?></label>
                                <input id="txt_npassword" data-minlength="<?= $min_pass_length; ?>" placeholder="<?= $this->lang->line('new_password'); ?>*" name="txt_npassword" class="form-control" type="password" <?= $pass_validation ?> required>
                            </div>
                            <div class="form-group">
                                <label for="login-password"><?= $this->lang->line('new_co_password'); ?></label>
                                <input id="txt_cpassword" data-minlength="<?= $min_pass_length; ?>" placeholder="<?= $this->lang->line('new_co_password'); ?>*" name="txt_cpassword" class="form-control" type="password" required>
                            </div>
                            <div class="login-form-row submit-row">
                                <input id="hiddan" name="id" type="hidden" value="<?= !empty($id) ? $id : ''; ?>" >
                                <button  type="submit" class="l-r-submit-btn" >Save</button>

                            </div>
                        </form>
                        <div class="login-forgot-link">Go to login  <a href="<?= $base_url; ?>" >Click Here</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">

    $('#<?php echo $viewname; ?>').validate({
        onkeyup: false,
        rules: {
            txt_npassword: {
                required: true,
                minlength: 6
            },
            txt_cpassword: {
                required: true,
                minlength: 6,
                equalTo: "#txt_npassword"
            },
        },
        messages: {
            txt_npassword: {
                required: 'Password cannot be blank',
                minlength: "Please enter minimum 6 characters.",
            },
            txt_cpassword: {
                required: 'Confirm Password cannot be blank',
                minlength: "Please enter minimum 6 characters.",
                equalTo: "Password and Confirm Password must be same"
            },
        }
    });
    
    $(document).ready(function () {
        setTimeout(function () {
            $('#div_msg').hide('slow');
        }, 5000);
    });

    $(document).on('click', '.close-message', function () {
        $('#div_msg').hide('slow');
    });
</script>
