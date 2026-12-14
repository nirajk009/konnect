<script>
    var resizefunc = [];
</script>

<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>jquery.min.js"></script>
<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>detect.js"></script>
<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>fastclick.js"></script>
<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>jquery.blockUI.js"></script>
<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>waves.js"></script>
<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>jquery.slimscroll.js"></script>
<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>jquery.scrollTo.min.js"></script>
<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>switchery.min.js"></script>
<script src="<?php echo $this->config->item('asset_js'); ?>jquery-knob/jquery.knob.js"></script>

<script src="<?php echo $this->config->item('asset_js'); ?>jquery.core.js"></script>
<!-- Jquery for selection -->
<!-- <script type="text/javascript" src="<?php // echo $this->config->item('asset_js'); ?>jquery-3.2.1.min.js"></script> -->
<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>select2.min.js"></script>
<!-- Jquery dropify js -->
<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>dropify.min.js"></script>

<!-- page specific js -->
<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>jquery.dropify.init.js"></script>
<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>bootstrap-datepicker.min.js"></script>
<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>bootstrap-datetimepicker.min.js"></script>
<!-- App js -->
<!-- <script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>jquery.core.js"></script> -->
<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>jquery.app.js"></script>
<script type="text/javascript" src="<?= $this->config->item('asset_js') ?>jquery.blockUI.js"></script>
<script type="text/javascript" src="<?= $this->config->item('asset_js') ?>jquery.confirm.js"></script>
<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>custom_function.js"></script>
<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>ckeditor.js"></script>
<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>adapters/jquery.js"></script>
<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>autoNumeric/autoNumeric.js"></script>
<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>chosen.jquery.js"></script>
<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>chosen.ajaxaddition.jquery.js"></script>
<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>bootstrap-tagsinput.min.js"></script>
<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>bootstrap.min.js"></script>
<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>jquery.validate.min.js"></script>
<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>runtime.js"></script>
<!--<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>jquery-ui.js"></script>-->


<script>
$.blockUI({message: '<?= '<img src="' . $this->config->item('asset_images') . '/ajaxloader.gif" border="0" align="absmiddle"/>' ?> Please Wait...'});
  $(document).ready(function () {
      $.unblockUI();
  });

function logout()
{
    $.confirm({
        'title': 'Logout ', 'message': " <strong> <?= $this->lang->line('logout_confirm'); ?>", 'buttons': {'Yes': {'class': '',
        'action': function () {
            window.location = "<?= base_url('admin/logout') ?>";
        }}, 'No': {'class': 'special'}}});
}
</script>

</body>
</html>