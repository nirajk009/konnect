<?php
/*
  @Description: Admin List
  @Author: Samkit Kanadia
  @Date: 25-11-2016
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
?>
<script language="javascript">
    $.blockUI({message: '<?= '<img src="' . base_url('images') . '/ajaxloader.gif" border="0" align="absmiddle"/>' ?> Please Wait...'});
    $(document).ready(function () {
        $.unblockUI();
    });
</script>
<?php
$viewname = 'display_dashbord';
$path_comman = $this->config->item('admin_base_url') . $viewname . '/';
$admin_session = $this->session->userdata($this->lang->line('admin_session'));
?>

<section>
    <div id="content">
        <div class="pageTitle">
            <div class="pageName">Home</div>
            <!--            <div class="renesys-breadcrumb">
                            <ul>
                                <li>Renesys /</li>
                                <li><a href="#">home</a></li>
                            </ul>
                        </div>-->
        </div>
        
    </div>
</section>

<script>

    $(function () {
        $('[rel="popover"]').popover({
            container: 'body',
            html: true,
            content: function () {
                var clone = $($(this).data('popover-content')).clone(true).removeClass('hide');
                return clone;
            }
        }).click(function (e) {
            e.preventDefault();
        });
    });

    /* Popover */

    (function ($) {

    }(jQuery));

    $(".pop").popover({
        trigger: "manual",
        content: function () {
            return $('#popover-wrapper').html();
        },
        html: true,
        animation: false
    }).on("mouseenter", function () {
        var _this = this;
        $(this).popover("show");
        $(".popover").on("mouseleave", function () {
            $(_this).popover('hide');
        });
        $(".close").on("mousedown", function () {
            $(_this).popover('hide');
        });
    }).on("mouseleave", function () {
        var _this = this;
        setTimeout(function () {
            if (!$(".popover:hover").length) {
                $(_this).popover("hide");
            }
        }, 100);
    })

    /**/
</script>