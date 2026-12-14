<?php
$admin_type = $this->router->uri->segments[1];
$viewname = $this->router->uri->segments[2];
$is_edit = $this->lang->line('change_password');
?>
<script type="text/javascript">

    $(document).on("click",".cancel_form",function(){
    	window.location.replace("<?php echo $this->config->item('admin_base_url').'dashboard'; ?>");
    })

</script>