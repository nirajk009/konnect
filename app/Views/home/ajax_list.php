<?php
/*
  @Description: Admin list
  @Author: Samkit Kanadia
  @Date: 24-11-2016
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

$viewname = 'display_dashbord';
$path_comman = $this->config->item('admin_base_url') . $viewname . '/';
$admin_session = $this->session->userdata($this->lang->line('admin_session'));

if (isset($sortby) && $sortby == 'asc') {
    $sorttypepass = 'desc';
} else {
    $sorttypepass = 'asc';
}

if (!empty($datalist) && count($datalist) > 0) {

    foreach ($datalist as $row) {
        ?>

        <div class="col-md-4 col-sm-6">
            <div class="meter-chart-box">
                <div class="meter-chart-title">
                    <?php
                    if (!empty($row['status']) && $row['status'] == 'NORM') {
                        $colorCode = '#2acb6e';
                    } elseif (!empty($row['status']) && $row['status'] == 'MEDIUM') {
                        $colorCode = '#ff7200';
                    } else {
                        $colorCode = '#ff7200';
                    }
                    
                    ?>
                    <span style="border-radius: 50%;width: 16px; height: 16px; float: left; background: <?= $colorCode ?>; margin-right: 8px;"></span><a href="<?= base_url('admin/plant_dashboard/' . $row['id']) ?>"><?php echo ucfirst($row['name']) ?></a>
                </div>
                <div class="meter_label">
                    <div class="meter_energy today">
                        <p>TODAY</p>
                        <label><?=(!empty($row['currentday_energykWh']) ? number_format($row['currentday_energykWh']) : '0.00')?><span>kWh</span></label>
                    </div>
                    <div class="meter_energy lifetime">
                        <p>LIFETIME</p>
                        <label><?=(!empty($row['lifetime_energykWh']) ? number_format($row['lifetime_energykWh']) : '0.00')?><span>kWh</span></label>
                    </div>
                </div>
                <div class="GaugeMeter" id="PreviewGaugeMeter_2" data-percent="<?=(!empty($row['pr_value']) ? number_format_sprintf($row['pr_value'],0) : '0.00')?>" data-size="320" data-color="#2acb6e" data-back="#eaeff6" data-animate_gauge_colors=false data-animate_text_colors=true data-width="20" data-label="Performance" data-style="Arch" data-text="<font style='color:#2acb6e;font-size:30px;Font-Weight:600;'><?=(!empty($row['pr_value']) ? number_format_sprintf($row['pr_value']) : '0.00')?></font>" data-append="<font style='color:#2acb6e; font-size:30px;Font-Weight:300;'>%</font>">
                    <div class="meterValue">
                        <ul>
                            <li class="v-0">0</li>
                            <li class="v-10">10</li>
                            <li class="v-20">20</li>
                            <li class="v-30">30</li>
                            <li class="v-40">40</li>
                            <li class="v-50">50</li>
                            <li class="v-60">60</li>
                            <li class="v-70">70</li>
                            <li class="v-80">80</li>
                            <li class="v-90">90</li>
                            <li class="v-100">100</li>
                        </ul>
                    </div>
                </div>
                <div class="meter-chart-bottom">
                    <ul>
                        <li>
                            <span><?php echo (!empty($row['system_size']) ? $row['system_size'] : N_A) ?> kW</span>
                            <label>System Size</label>
                        </li>
                        <li>
                            <span><?php echo ((!empty($row['install_date']) && $row['install_date'] != '0000-00-00') ? date("d-m-Y", strtotime($row['install_date'])) : N_A) ?></span>
                            <label>Install Date</label>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <?php
    }
}
?>