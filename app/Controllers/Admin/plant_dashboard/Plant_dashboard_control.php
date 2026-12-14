<?php
namespace App\Controllers\Admin\plant_dashboard;
use App\Controllers\AdminBaseController;

/*
  @Description: Plant controller
  @Author: Samkit Kanadia
  @Date: 4-7-2018
 */

class Plant_dashboard_control extends AdminBaseController {

    function __construct() {
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        $this->message_session = $this->session->flashdata('message_session');
        check_admin_login();
        $this->viewname = $this->router->uri->segments[2];
        $this->user_type = 'admin';
        $this->table_name = 'plant_master';
        $this->page_title = $this->lang->line('plant_long');
    }

    /*
      @Description: Function for Get All plant List
      @Author: Samkit Kanadia
      @Input: - Search value or null
      @Output: - all plant list
      @Date: 4-7-2018
     */

    public function index() {

        $allflag = $this->input->post('allflag');
        $plant_id = (!empty($this->router->uri->segments[3]) ? $this->router->uri->segments[3] : '');

        $data['sortfield'] = 'm.id';
        $data['sortby'] = 'desc';

        $config['base_url'] = site_url($this->user_type . '/' . $this->viewname);
        $config['is_ajax_paging'] = TRUE; // default FALSE
        $config['paging_function'] = 'ajax_paging'; // Your jQuery paging

        $fields = array('m.*', 'um.name as user_name', 'cou.country_name', 'sta.state_name');

        $join_tables = array(
            'user_management as um' => 'um.id=m.system_user_id',
            'country_master as cou' => 'cou.id=m.country_id',
            'state_master as sta' => 'sta.id=m.state_id',
        );

        $where = 'm.id = ' . (!empty($plant_id) ? $plant_id : '4');

        $q_data_all = array(
            "table" => 'plant_master as m',
            "fields" => $fields,
            "join_tables" => $join_tables,
            "join_type" => 'LEFT',
            "orderby" => "m.id",
            "sort" => 'desc',
            "wherestring" => $where,
        );
        $data['datalist'] = $this->Common_function_model->getmultiple_tables($q_data_all);

//        pr($data['datalist']); die;

        $q_data_all['offset'] = '';
        $q_data_all['num'] = '';
        $q_data_all['totalrow'] = '1';
        $config['total_rows'] = $this->Common_function_model->getmultiple_tables($q_data_all);

        /////////////// ENERGY PRODUCED ///////////////

        $data['todayEnergy'] = $this->Energy_model->get_energy_data('2', 'DAY', (!empty($plant_id) ? $plant_id : '37'));
        
        $data['weekEnergy'] = $this->Energy_model->get_energy_data('2', 'WEEK', (!empty($plant_id) ? $plant_id : '37'));

        $data['monthEnergy'] = $this->Energy_model->get_energy_data('2', 'MONTH', (!empty($plant_id) ? $plant_id : '37'));

//        $data['todayEnergy']    = '0';
//        $data['weekEnergy']    = '0';
//
//        $data['monthEnergy']    = '0';
        /* pr($data);
          die; */

        /////////////// DEVICE STATUS ///////////////

        $loggerParams = array(
            "table" => 'logger_master',
            "orderby" => 'name',
            "sort" => 'ASC',
            "wherestring" => 'system_plant_id = ' . (!empty($plant_id) ? $plant_id : '37'),
        );

        $data['loggerList'] = $this->Common_function_model->getmultiple_tables($loggerParams);

        if (!empty($data['loggerList'])) {
            foreach ($data['loggerList'] as $key => $value) {
                $inverterParams = array(
                    "table" => 'device_master',
                    "orderby" => 'name',
                    "sort" => 'ASC',
                    "wherestring" => 'logger_entity_id = ' . $value['logger_entity_id'],
                );

                $data['loggerList'][$key]['inverterList'] = $this->Common_function_model->getmultiple_tables($inverterParams);
                //pr($this->db->last_query());
            }
        }

        /////////////// PLANT LIST  ///////////////

        $sq_data_all = array(
            "table" => 'plant_master',
            "fields" => array('id,name'),
            "orderby" => 'name',
            "sort" => 'ASC',
        );

        $data['plantList'] = $this->Common_function_model->getmultiple_tables($sq_data_all);
        //pr($data['plantList']);die;
//        $data['uri_segment'] = $uri_segment;
        if ($this->input->post('result_type') == 'ajax') {
            $this->load->view($this->user_type . '/' . $this->viewname . '/ajax_list', $data);
        } else {
            $data['main_content'] = $this->user_type . '/' . $this->viewname . "/list";
            $this->load->view('admin/include/template', $data);
        }
    }

    /*
      @Description: Function for Get Plant Performance data
      @Author: Samkit Kanadia
      @Input: - Search value or null
      @Output: - all plant Performance data
      @Date: 23-8-2018
     */

    public function get_pr_data() {

        $is_ACPower = $this->input->post('is_ACPower'); // 1:AC Output,2:PB(Performance to Budget)
        $energy = $this->input->post('energy'); // 1:Generated Energy,2:PR Energy 
        $system_entity_id = $this->input->post('system_entity_id');

        $schedule_fillter = $this->input->post('schedule_fillter'); //1:Today,2:Week,3:Month,4:Year,5:WTD,6:MTD,7:YTD
        $minus_plus_flag = $this->input->post('minus_plus_flag'); // 1:minus,2:plus

        $energy_daterange = $this->input->post('energy_daterange');

        $portFirstdate = date('d/m/Y');

        if (!empty($energy_daterange)) {
            $energy_daterange_arr = explode('-', $energy_daterange);
            if ($minus_plus_flag == 2) {
                $portFirstdate = trim($energy_daterange_arr[1]);
            } else {
                $portFirstdate = trim($energy_daterange_arr[0]);
            }
        }

        $portFirstdate = date('Y-m-d', strtotime(str_replace('/', '-', trim($portFirstdate))));
        $portastdate = date('Y-m-d', strtotime(str_replace('/', '-', trim($portFirstdate))));

        $first_date = ((!empty($portFirstdate)) ? $portFirstdate : date("Y-m-d"));
        $last_date = ((!empty($portastdate)) ? $portastdate : date("Y-m-d"));

        if ($is_ACPower == '2' && $energy == '1') {
            $get_data = json_decode($this->get_generated_energy($system_entity_id, $schedule_fillter, $minus_plus_flag, $first_date, $last_date));
        } else if ($is_ACPower == '2' && $energy == '2') {
//            $first_date = date("Y-m-d", strtotime("-1 day", strtotime($first_date)));
//            $last_date = date("Y-m-d", strtotime("-1 day", strtotime($last_date)));

            $get_data = json_decode($this->get_pr_energy($system_entity_id, $schedule_fillter, $minus_plus_flag, $first_date, $last_date));
        } else if ($is_ACPower == '1') {
            $get_data = json_decode($this->get_generated_energy($system_entity_id, $schedule_fillter, $minus_plus_flag, $first_date, $last_date));
        }

        $data['system_entity_id'] = $get_data->system_entity_id;
        $data['schedule_fillter'] = $get_data->schedule_fillter;
        $data['minus_plus_flag'] = $get_data->minus_plus_flag;
        $data['label'] = $get_data->label;
        $data['first_date'] = date('d/m/Y', strtotime(str_replace('-', '/', trim($get_data->first_date))));

        $data['last_date'] = date('d/m/Y', strtotime(str_replace('-', '/', trim($get_data->last_date))));

        $data['datalist'] = $get_data->data;
        $data['is_ACPower'] = $is_ACPower;
        $data['energy'] = $energy;
//        pr($data); 
        $this->load->view($this->user_type . '/' . $this->viewname . '/energy', $data);
    }

    /*
      @Description: Function for Get Plant Generated Energy
      @Author: Samkit Kanadia
      @Input: - Search value or null
      @Output: - all plant Generated Energy
      @Date: 25-8-2018
     */

    private function get_pr_energy($system_entity_id = '', $schedule_fillter = '1', $minus_plus_flag = '', $first_date = '', $last_date = '') {
        $performance_ratio = array();
        if ($schedule_fillter == 1) {
            if (!empty($minus_plus_flag)) {
                if ($minus_plus_flag == 2) {
                    $new_today_date = strtotime($last_date);
                    $last_date = date("Y-m-d", strtotime("+1 day", $new_today_date));
                    $first_date = $last_date;
                } else {
                    $new_today_date = strtotime($first_date);
                    $first_date = date("Y-m-d", strtotime("-1 day", $new_today_date));
                    $last_date = $first_date;
                }
            }
        } else if ($schedule_fillter == 2) {
            if ($minus_plus_flag == 2) {
                $new_today_date = strtotime($last_date);
                $less_day = strtotime("+7 day", $new_today_date);
                $last_date = date('Y-m-d', $less_day);
            } else {
                $new_today_date = strtotime($first_date);
                $less_day = strtotime("-7 day", $new_today_date);
                $first_date = date('Y-m-d', $less_day);
            }
        } else if ($schedule_fillter == 3) {

            if ($minus_plus_flag == 2) {
                $new_first_date = strtotime($last_date);
                $last_date = date("Y-m-d", strtotime("+1 month", $new_first_date));
            } else {
                $new_first_date = strtotime($first_date);
                $first_date = date("Y-m-d", strtotime("-1 month", $new_first_date));
            }
        } else if ($schedule_fillter == 4) {

            if ($minus_plus_flag == 2) {
                $new_first_date = strtotime($last_date);
                $last_date = date("Y-m-d", strtotime("+1 years", $new_first_date));
            } else {
                $new_first_date = strtotime($first_date);
                $first_date = date("Y-m-d", strtotime("-1 years", $new_first_date));
            }
        } else if ($schedule_fillter == 5) {
            if ($minus_plus_flag == 2) {
                $new_today_date = strtotime($last_date);
                $less_day = strtotime("+7 day", $new_today_date);
                $last_date = date('Y-m-d', $less_day);
            } else {
                $new_today_date = strtotime($first_date);
                $less_day = strtotime("-7 day", $new_today_date);
                $first_date = date('Y-m-d', $less_day);
            }
        } else if ($schedule_fillter == 6) {
            if ($minus_plus_flag == 2) {
                $new_first_date = strtotime($last_date);
                $last_date = date("Y-m-d", strtotime("+1 month", $new_first_date));
            } else {
                $new_first_date = strtotime($first_date);
                $first_date = date("Y-m-d", strtotime("-1 month", $new_first_date));
            }
        } else if ($schedule_fillter == 7) {
            if ($minus_plus_flag == 2) {
                $new_first_date = strtotime($last_date);
                $last_date = date("Y-m-d", strtotime("-1 years", $new_first_date));
            } else {
                $new_first_date = strtotime($first_date);
                $first_date = date("Y-m-d", strtotime("-1 years", $new_first_date));
            }
        }

        //set array for get data
        $table = 'performance_ratio';
        $sort = 'ASC';
        $wherestring = '(created_date BETWEEN "' . $first_date . ' 00:00:00" AND "' . $last_date . ' 23:59:00") AND system_entity_id = ' . $system_entity_id . ' AND prvalue != 0';

        if ($schedule_fillter == 7 || $schedule_fillter == 4) {
            $fields = array("DATE_FORMAT(created_date,'%b') as month,ROUND(avg(prvalue),2) as visits");
            $orderby = 'created_date';
            $group_by = 'DAY(created_date)';
        } else {
            $fields = array("DATE_FORMAT(created_date,'%b %d') as month,ROUND(avg(prvalue),2) as visits");
            $orderby = 'created_date';
            $group_by = 'DAY(created_date)';
        }

        //get data
        $sql_params = array(
            "table" => $table,
            "fields" => $fields,
            "orderby" => $orderby,
            "sort" => $sort,
            "wherestring" => $wherestring,
            "group_by" => $group_by,
        );
        $performance_ratio['data'] = $this->Common_function_model->getmultiple_tables($sql_params);
//        pr($performance_ratio['data']);
        if ($schedule_fillter == 7 || $schedule_fillter == 4) {
            if (!empty($performance_ratio['data'])) {
                for ($x = 1; $x <= 12; $x++) {
                    $month = date('M', mktime(0, 0, 0, $x, 1, date('Y')));
                    $j = 0;
                    $month_ar = array();
                    foreach ($performance_ratio['data'] as $row) {
                        if ($month == $row['month']) {
                            $month_ar[] = $row['visits'];
                        }
                    }

//                    pr($month_ar);
                    if (!empty($month_ar)) {
                        $visits = array_sum($month_ar) / count($month_ar);
                        $pr_data[$x]['month'] = $month;
                        $pr_data[$x]['visits'] = $visits;
                    }
                }
            }
            $performance_ratio['data'] = (!empty($pr_data) ? array_values($pr_data) : '');
        }

//        pr($performance_ratio['data']); 
//        die;
        $performance_ratio['system_entity_id'] = $system_entity_id;
        $performance_ratio['schedule_fillter'] = $schedule_fillter;
        $performance_ratio['minus_plus_flag'] = $minus_plus_flag;
        $performance_ratio['first_date'] = $first_date;
        $performance_ratio['last_date'] = $last_date;
        $performance_ratio['label'] = 'Performance Ratio';

        return json_encode($performance_ratio);
    }

    /*
      @Description: Function for Get Plant Generated Energy
      @Author: Samkit Kanadia
      @Input: - Search value or null
      @Output: - all plant Generated Energy
      @Date: 25-8-2018
     */

    private function get_generated_energy($system_entity_id = '', $schedule_fillter = '1', $minus_plus_flag = '', $first_date = '', $last_date = '') {
        $aggregated_energy = array();
        if ($schedule_fillter == 1) {
            if (!empty($minus_plus_flag)) {
                if ($minus_plus_flag == 2) {
                    $new_today_date = strtotime($last_date);
                    $last_date = date("Y-m-d", strtotime("+1 day", $new_today_date));
                    $first_date = $last_date;
                } else {
                    $new_today_date = strtotime($first_date);
                    $first_date = date("Y-m-d", strtotime("-1 day", $new_today_date));
                    $last_date = $first_date;
                }
            }
        } else if ($schedule_fillter == 2) {
            if ($minus_plus_flag == 2) {
                $new_today_date = strtotime($last_date);
                $less_day = strtotime("+7 day", $new_today_date);
                $last_date = date('Y-m-d', $less_day);
            } else {
                $new_today_date = strtotime($first_date);
                $less_day = strtotime("-7 day", $new_today_date);
                $first_date = date('Y-m-d', $less_day);
            }
        } else if ($schedule_fillter == 3) {

            if ($minus_plus_flag == 2) {
                $new_first_date = strtotime($last_date);
                $last_date = date("Y-m-d", strtotime("+1 month", $new_first_date));
            } else {
                $new_first_date = strtotime($first_date);
                $first_date = date("Y-m-d", strtotime("-1 month", $new_first_date));
            }
        } else if ($schedule_fillter == 4) {

            if ($minus_plus_flag == 2) {
                $new_first_date = strtotime($last_date);
                $last_date = date("Y-m-d", strtotime("+1 years", $new_first_date));
            } else {
                $new_first_date = strtotime($first_date);
                $first_date = date("Y-m-d", strtotime("-1 years", $new_first_date));
            }
        } else if ($schedule_fillter == 5) {
            if ($minus_plus_flag == 2) {
                $new_today_date = strtotime($last_date);
                $less_day = strtotime("+7 day", $new_today_date);
                $last_date = date('Y-m-d', $less_day);
            } else {
                $new_today_date = strtotime($first_date);
                $less_day = strtotime("-7 day", $new_today_date);
                $first_date = date('Y-m-d', $less_day);
            }
        } else if ($schedule_fillter == 6) {
            if ($minus_plus_flag == 2) {
                $new_first_date = strtotime($last_date);
                $last_date = date("Y-m-d", strtotime("+1 month", $new_first_date));
            } else {
                $new_first_date = strtotime($first_date);
                $first_date = date("Y-m-d", strtotime("-1 month", $new_first_date));
            }
        } else if ($schedule_fillter == 7) {
            if ($minus_plus_flag == 2) {
                $new_first_date = strtotime($last_date);
                $last_date = date("Y-m-d", strtotime("-1 years", $new_first_date));
            } else {
                $new_first_date = strtotime($first_date);
                $first_date = date("Y-m-d", strtotime("-1 years", $new_first_date));
            }
        }

        //set array for get data
        $table = 'aggregated_energy';
        $sort = 'ASC';
        $wherestring = '(created_date BETWEEN "' . $first_date . ' 00:00:00" AND "' . $last_date . ' 23:59:00") AND entity_type = 2 AND system_entity_id = ' . $system_entity_id . '';

        if ($schedule_fillter == 7 || $schedule_fillter == 4) {
            $fields = array("DATE_FORMAT(created_date,'%b %d') as month,ROUND(sum(energy_value),2) as visits");
            $orderby = '(created_date)';
            $group_by = 'MONTH(created_date)';
        } else {
            $fields = array("DATE_FORMAT(created_date,'%b %d') as month,ROUND(energy_value,2) as visits");
            $orderby = '(created_date)';
            $group_by = 'DAY(created_date)';
        }

        //get data
        $sql_params = array(
            "table" => $table,
            "fields" => $fields,
            "orderby" => $orderby,
            "sort" => $sort,
            "wherestring" => $wherestring,
            "group_by" => $group_by,
        );
        $aggregated_energy['data'] = $this->Common_function_model->getmultiple_tables($sql_params);

        $aggregated_energy['system_entity_id'] = $system_entity_id;
        $aggregated_energy['schedule_fillter'] = $schedule_fillter;
        $aggregated_energy['minus_plus_flag'] = $minus_plus_flag;
        $aggregated_energy['first_date'] = $first_date;
        $aggregated_energy['last_date'] = $last_date;
        $aggregated_energy['label'] = 'Generated Energy (kWh)';

        return json_encode($aggregated_energy);
    }

    /*
      @Description: Function for Get Plant Performance data
      @Author: Samkit Kanadia
      @Input: - Search value or null
      @Output: - all plant Performance data
      @Date: 23-8-2018
     */

    public function get_device_chart_data() {

        $energy = $this->input->post('energy'); // 1:Generated Energy,2:PR Energy 
        $system_entity_id = $this->input->post('system_entity_id');

        $schedule_fillter = $this->input->post('schedule_fillter'); //1:Today,2:Week,3:Month,4:Year,5:WTD,6:MTD,7:YTD
        $minus_plus_flag = $this->input->post('minus_plus_flag'); // 1:minus,2:plus

        $energy_daterange = $this->input->post('energy_daterange');

        $portFirstdate = date('d/m/Y');

        if (!empty($energy_daterange)) {
            $energy_daterange_arr = explode('-', $energy_daterange);
            if ($minus_plus_flag == 2) {
                $portFirstdate = trim($energy_daterange_arr[1]);
            } else {
                $portFirstdate = trim($energy_daterange_arr[0]);
            }
        }

        $portFirstdate = date('Y-m-d', strtotime(str_replace('/', '-', trim($portFirstdate))));
        $portastdate = date('Y-m-d', strtotime(str_replace('/', '-', trim($portFirstdate))));

        $first_date = ((!empty($portFirstdate)) ? $portFirstdate : date("Y-m-d"));
        $last_date = ((!empty($portastdate)) ? $portastdate : date("Y-m-d"));

        if ($energy == '1') {
            $get_data = json_decode($this->get_devicegen_power($system_entity_id, $schedule_fillter, $minus_plus_flag, $first_date, $last_date));
        } else if ($energy == '2') {
            $get_data = json_decode($this->get_devicegen_energy($system_entity_id, $schedule_fillter, $minus_plus_flag, $first_date, $last_date));
        } else if ($energy == '3') {
            $get_data = json_decode($this->get_devicegen_current($system_entity_id, $schedule_fillter, $minus_plus_flag, $first_date, $last_date));
        } else if ($energy == '4') {
            $get_data = json_decode($this->get_devicegen_voltage($system_entity_id, $schedule_fillter, $minus_plus_flag, $first_date, $last_date));
        }

        $data['system_entity_id'] = $get_data->system_entity_id;
        $data['schedule_fillter'] = $get_data->schedule_fillter;
        $data['minus_plus_flag'] = $get_data->minus_plus_flag;
        $data['label'] = $get_data->label;
        $data['first_date'] = date('d/m/Y', strtotime(str_replace('-', '/', trim($get_data->first_date))));

        $data['last_date'] = date('d/m/Y', strtotime(str_replace('-', '/', trim($get_data->last_date))));

        $data['datalist'] = $get_data->data;
        $data['energy'] = $energy;
//        pr($data); 
        $this->load->view($this->user_type . '/' . $this->viewname . '/device_energy', $data);
    }
    
    /*
      @Description: Function for Get Plant Generated Energy
      @Author: Samkit Kanadia
      @Input: - Search value or null
      @Output: - all plant Generated Energy
      @Date: 25-8-2018
     */

    private function get_devicegen_power($system_entity_id = '', $schedule_fillter = '1', $minus_plus_flag = '', $first_date = '', $last_date = '') {
        $aggregated_power = array();
        if ($schedule_fillter == 1) {
            if (!empty($minus_plus_flag)) {
                if ($minus_plus_flag == 2) {
                    $new_today_date = strtotime($last_date);
                    $last_date = date("Y-m-d", strtotime("+1 day", $new_today_date));
                    $first_date = $last_date;
                } else {
                    $new_today_date = strtotime($first_date);
                    $first_date = date("Y-m-d", strtotime("-1 day", $new_today_date));
                    $last_date = $first_date;
                }
            }
        } else if ($schedule_fillter == 2) {
            if ($minus_plus_flag == 2) {
                $new_today_date = strtotime($last_date);
                $less_day = strtotime("+7 day", $new_today_date);
                $last_date = date('Y-m-d', $less_day);
            } else {
                $new_today_date = strtotime($first_date);
                $less_day = strtotime("-7 day", $new_today_date);
                $first_date = date('Y-m-d', $less_day);
            }
        } else if ($schedule_fillter == 3) {

            if ($minus_plus_flag == 2) {
                $new_first_date = strtotime($last_date);
                $last_date = date("Y-m-d", strtotime("+1 month", $new_first_date));
            } else {
                $new_first_date = strtotime($first_date);
                $first_date = date("Y-m-d", strtotime("-1 month", $new_first_date));
            }
        } else if ($schedule_fillter == 4) {

            if ($minus_plus_flag == 2) {
                $new_first_date = strtotime($last_date);
                $last_date = date("Y-m-d", strtotime("+1 years", $new_first_date));
            } else {
                $new_first_date = strtotime($first_date);
                $first_date = date("Y-m-d", strtotime("-1 years", $new_first_date));
            }
        } else if ($schedule_fillter == 5) {
            if ($minus_plus_flag == 2) {
                $new_today_date = strtotime($last_date);
                $less_day = strtotime("+7 day", $new_today_date);
                $last_date = date('Y-m-d', $less_day);
            } else {
                $new_today_date = strtotime($first_date);
                $less_day = strtotime("-7 day", $new_today_date);
                $first_date = date('Y-m-d', $less_day);
            }
        } else if ($schedule_fillter == 6) {
            if ($minus_plus_flag == 2) {
                $new_first_date = strtotime($last_date);
                $last_date = date("Y-m-d", strtotime("+1 month", $new_first_date));
            } else {
                $new_first_date = strtotime($first_date);
                $first_date = date("Y-m-d", strtotime("-1 month", $new_first_date));
            }
        } else if ($schedule_fillter == 7) {
            if ($minus_plus_flag == 2) {
                $new_first_date = strtotime($last_date);
                $last_date = date("Y-m-d", strtotime("-1 years", $new_first_date));
            } else {
                $new_first_date = strtotime($first_date);
                $first_date = date("Y-m-d", strtotime("-1 years", $new_first_date));
            }
        }

        //set array for get data
        $table = 'aggregated_power';
        $sort = 'ASC';
        $wherestring = '(created_date BETWEEN "' . $first_date . ' 00:00:00" AND "' . $last_date . ' 23:59:00") AND entity_type = 4 AND system_entity_id = ' . $system_entity_id . '';

        if ($schedule_fillter == 7 || $schedule_fillter == 4) {
            $fields = array("created_date as date,ROUND((sum(power_value),2) as value");
            $orderby = '(created_date)';
            $group_by = 'MONTH(created_date)';
        } else {
            $fields = array("created_date as date,ROUND(power_value,2) as value");
            $orderby = '(created_date)';
            $group_by = 'DAY(created_date)';
        }

        //get data
        $sql_params = array(
            "table" => $table,
            "fields" => $fields,
            "orderby" => $orderby,
            "sort" => $sort,
            "wherestring" => $wherestring,
            "group_by" => $group_by,
        );
        $aggregated_power['data'] = $this->Common_function_model->getmultiple_tables($sql_params);

        $aggregated_power['system_entity_id'] = $system_entity_id;
        $aggregated_power['schedule_fillter'] = $schedule_fillter;
        $aggregated_power['minus_plus_flag'] = $minus_plus_flag;
        $aggregated_power['first_date'] = $first_date;
        $aggregated_power['last_date'] = $last_date;
        $aggregated_power['label'] = 'Generated Power (W)';

        return json_encode($aggregated_power);
    }
    /*
      @Description: Function for Get Plant Generated Energy
      @Author: Samkit Kanadia
      @Input: - Search value or null
      @Output: - all plant Generated Energy
      @Date: 25-8-2018
     */

    private function get_devicegen_energy($system_entity_id = '', $schedule_fillter = '1', $minus_plus_flag = '', $first_date = '', $last_date = '') {
        $aggregated_energy = array();
        if ($schedule_fillter == 1) {
            if (!empty($minus_plus_flag)) {
                if ($minus_plus_flag == 2) {
                    $new_today_date = strtotime($last_date);
                    $last_date = date("Y-m-d", strtotime("+1 day", $new_today_date));
                    $first_date = $last_date;
                } else {
                    $new_today_date = strtotime($first_date);
                    $first_date = date("Y-m-d", strtotime("-1 day", $new_today_date));
                    $last_date = $first_date;
                }
            }
        } else if ($schedule_fillter == 2) {
            if ($minus_plus_flag == 2) {
                $new_today_date = strtotime($last_date);
                $less_day = strtotime("+7 day", $new_today_date);
                $last_date = date('Y-m-d', $less_day);
            } else {
                $new_today_date = strtotime($first_date);
                $less_day = strtotime("-7 day", $new_today_date);
                $first_date = date('Y-m-d', $less_day);
            }
        } else if ($schedule_fillter == 3) {

            if ($minus_plus_flag == 2) {
                $new_first_date = strtotime($last_date);
                $last_date = date("Y-m-d", strtotime("+1 month", $new_first_date));
            } else {
                $new_first_date = strtotime($first_date);
                $first_date = date("Y-m-d", strtotime("-1 month", $new_first_date));
            }
        } else if ($schedule_fillter == 4) {

            if ($minus_plus_flag == 2) {
                $new_first_date = strtotime($last_date);
                $last_date = date("Y-m-d", strtotime("+1 years", $new_first_date));
            } else {
                $new_first_date = strtotime($first_date);
                $first_date = date("Y-m-d", strtotime("-1 years", $new_first_date));
            }
        } else if ($schedule_fillter == 5) {
            if ($minus_plus_flag == 2) {
                $new_today_date = strtotime($last_date);
                $less_day = strtotime("+7 day", $new_today_date);
                $last_date = date('Y-m-d', $less_day);
            } else {
                $new_today_date = strtotime($first_date);
                $less_day = strtotime("-7 day", $new_today_date);
                $first_date = date('Y-m-d', $less_day);
            }
        } else if ($schedule_fillter == 6) {
            if ($minus_plus_flag == 2) {
                $new_first_date = strtotime($last_date);
                $last_date = date("Y-m-d", strtotime("+1 month", $new_first_date));
            } else {
                $new_first_date = strtotime($first_date);
                $first_date = date("Y-m-d", strtotime("-1 month", $new_first_date));
            }
        } else if ($schedule_fillter == 7) {
            if ($minus_plus_flag == 2) {
                $new_first_date = strtotime($last_date);
                $last_date = date("Y-m-d", strtotime("-1 years", $new_first_date));
            } else {
                $new_first_date = strtotime($first_date);
                $first_date = date("Y-m-d", strtotime("-1 years", $new_first_date));
            }
        }

        //set array for get data
        $table = 'aggregated_energy';
        $sort = 'ASC';
        $wherestring = '(created_date BETWEEN "' . $first_date . ' 00:00:00" AND "' . $last_date . ' 23:59:00") AND entity_type = 4 AND system_entity_id = ' . $system_entity_id . '';

        if ($schedule_fillter == 7 || $schedule_fillter == 4) {
            $fields = array("DATE_FORMAT(created_date,'%b %d') as date,ROUND(sum(energy_value),2) as value");
            $orderby = '(created_date)';
            $group_by = 'MONTH(created_date)';
        } else {
            $fields = array("DATE_FORMAT(created_date,'%b %d') as date,ROUND(energy_value,2) as value");
            $orderby = '(created_date)';
            $group_by = 'DAY(created_date)';
        }

        //get data
        $sql_params = array(
            "table" => $table,
            "fields" => $fields,
            "orderby" => $orderby,
            "sort" => $sort,
            "wherestring" => $wherestring,
            "group_by" => $group_by,
        );
        $aggregated_energy['data'] = $this->Common_function_model->getmultiple_tables($sql_params);

        $aggregated_energy['system_entity_id'] = $system_entity_id;
        $aggregated_energy['schedule_fillter'] = $schedule_fillter;
        $aggregated_energy['minus_plus_flag'] = $minus_plus_flag;
        $aggregated_energy['first_date'] = $first_date;
        $aggregated_energy['last_date'] = $last_date;
        $aggregated_energy['label'] = 'Generated Energy (kWh)';

        return json_encode($aggregated_energy);
    }
    /*
      @Description: Function for Get Plant Generated Energy
      @Author: Samkit Kanadia
      @Input: - Search value or null
      @Output: - all plant Generated Energy
      @Date: 25-8-2018
     */

    private function get_devicegen_current($system_entity_id = '', $schedule_fillter = '1', $minus_plus_flag = '', $first_date = '', $last_date = '') {
        $aggregated_current = array();
        if ($schedule_fillter == 1) {
            if (!empty($minus_plus_flag)) {
                if ($minus_plus_flag == 2) {
                    $new_today_date = strtotime($last_date);
                    $last_date = date("Y-m-d", strtotime("+1 day", $new_today_date));
                    $first_date = $last_date;
                } else {
                    $new_today_date = strtotime($first_date);
                    $first_date = date("Y-m-d", strtotime("-1 day", $new_today_date));
                    $last_date = $first_date;
                }
            }
        } else if ($schedule_fillter == 2) {
            if ($minus_plus_flag == 2) {
                $new_today_date = strtotime($last_date);
                $less_day = strtotime("+7 day", $new_today_date);
                $last_date = date('Y-m-d', $less_day);
            } else {
                $new_today_date = strtotime($first_date);
                $less_day = strtotime("-7 day", $new_today_date);
                $first_date = date('Y-m-d', $less_day);
            }
        } else if ($schedule_fillter == 3) {

            if ($minus_plus_flag == 2) {
                $new_first_date = strtotime($last_date);
                $last_date = date("Y-m-d", strtotime("+1 month", $new_first_date));
            } else {
                $new_first_date = strtotime($first_date);
                $first_date = date("Y-m-d", strtotime("-1 month", $new_first_date));
            }
        } else if ($schedule_fillter == 4) {

            if ($minus_plus_flag == 2) {
                $new_first_date = strtotime($last_date);
                $last_date = date("Y-m-d", strtotime("+1 years", $new_first_date));
            } else {
                $new_first_date = strtotime($first_date);
                $first_date = date("Y-m-d", strtotime("-1 years", $new_first_date));
            }
        } else if ($schedule_fillter == 5) {
            if ($minus_plus_flag == 2) {
                $new_today_date = strtotime($last_date);
                $less_day = strtotime("+7 day", $new_today_date);
                $last_date = date('Y-m-d', $less_day);
            } else {
                $new_today_date = strtotime($first_date);
                $less_day = strtotime("-7 day", $new_today_date);
                $first_date = date('Y-m-d', $less_day);
            }
        } else if ($schedule_fillter == 6) {
            if ($minus_plus_flag == 2) {
                $new_first_date = strtotime($last_date);
                $last_date = date("Y-m-d", strtotime("+1 month", $new_first_date));
            } else {
                $new_first_date = strtotime($first_date);
                $first_date = date("Y-m-d", strtotime("-1 month", $new_first_date));
            }
        } else if ($schedule_fillter == 7) {
            if ($minus_plus_flag == 2) {
                $new_first_date = strtotime($last_date);
                $last_date = date("Y-m-d", strtotime("-1 years", $new_first_date));
            } else {
                $new_first_date = strtotime($first_date);
                $first_date = date("Y-m-d", strtotime("-1 years", $new_first_date));
            }
        }

        //set array for get data
        $table = 'aggregated_current';
        $sort = 'ASC';
        $wherestring = '(created_date BETWEEN "' . $first_date . ' 00:00:00" AND "' . $last_date . ' 23:59:00") AND entity_type = 4 AND system_entity_id = ' . $system_entity_id . '';

        if ($schedule_fillter == 7 || $schedule_fillter == 4) {
            $fields = array("created_date as date,ROUND(sum(current_value),2) as value");
            $orderby = '(created_date)';
            $group_by = 'MONTH(created_date)';
        } else {
            $fields = array("created_date as date,ROUND(current_value,2) as value");
            $orderby = '(created_date)';
            $group_by = 'DAY(created_date)';
        }

        //get data
        $sql_params = array(
            "table" => $table,
            "fields" => $fields,
            "orderby" => $orderby,
            "sort" => $sort,
            "wherestring" => $wherestring,
            "group_by" => $group_by,
        );
        $aggregated_current['data'] = $this->Common_function_model->getmultiple_tables($sql_params);

        $aggregated_current['system_entity_id'] = $system_entity_id;
        $aggregated_current['schedule_fillter'] = $schedule_fillter;
        $aggregated_current['minus_plus_flag'] = $minus_plus_flag;
        $aggregated_current['first_date'] = $first_date;
        $aggregated_current['last_date'] = $last_date;
        $aggregated_current['label'] = 'Generated Current (A)';

        return json_encode($aggregated_current);
    }
    /*
      @Description: Function for Get Plant Generated Energy
      @Author: Samkit Kanadia
      @Input: - Search value or null
      @Output: - all plant Generated Energy
      @Date: 25-8-2018
     */

    private function get_devicegen_voltage($system_entity_id = '', $schedule_fillter = '1', $minus_plus_flag = '', $first_date = '', $last_date = '') {
        $aggregated_voltage = array();
        if ($schedule_fillter == 1) {
            if (!empty($minus_plus_flag)) {
                if ($minus_plus_flag == 2) {
                    $new_today_date = strtotime($last_date);
                    $last_date = date("Y-m-d", strtotime("+1 day", $new_today_date));
                    $first_date = $last_date;
                } else {
                    $new_today_date = strtotime($first_date);
                    $first_date = date("Y-m-d", strtotime("-1 day", $new_today_date));
                    $last_date = $first_date;
                }
            }
        } else if ($schedule_fillter == 2) {
            if ($minus_plus_flag == 2) {
                $new_today_date = strtotime($last_date);
                $less_day = strtotime("+7 day", $new_today_date);
                $last_date = date('Y-m-d', $less_day);
            } else {
                $new_today_date = strtotime($first_date);
                $less_day = strtotime("-7 day", $new_today_date);
                $first_date = date('Y-m-d', $less_day);
            }
        } else if ($schedule_fillter == 3) {

            if ($minus_plus_flag == 2) {
                $new_first_date = strtotime($last_date);
                $last_date = date("Y-m-d", strtotime("+1 month", $new_first_date));
            } else {
                $new_first_date = strtotime($first_date);
                $first_date = date("Y-m-d", strtotime("-1 month", $new_first_date));
            }
        } else if ($schedule_fillter == 4) {

            if ($minus_plus_flag == 2) {
                $new_first_date = strtotime($last_date);
                $last_date = date("Y-m-d", strtotime("+1 years", $new_first_date));
            } else {
                $new_first_date = strtotime($first_date);
                $first_date = date("Y-m-d", strtotime("-1 years", $new_first_date));
            }
        } else if ($schedule_fillter == 5) {
            if ($minus_plus_flag == 2) {
                $new_today_date = strtotime($last_date);
                $less_day = strtotime("+7 day", $new_today_date);
                $last_date = date('Y-m-d', $less_day);
            } else {
                $new_today_date = strtotime($first_date);
                $less_day = strtotime("-7 day", $new_today_date);
                $first_date = date('Y-m-d', $less_day);
            }
        } else if ($schedule_fillter == 6) {
            if ($minus_plus_flag == 2) {
                $new_first_date = strtotime($last_date);
                $last_date = date("Y-m-d", strtotime("+1 month", $new_first_date));
            } else {
                $new_first_date = strtotime($first_date);
                $first_date = date("Y-m-d", strtotime("-1 month", $new_first_date));
            }
        } else if ($schedule_fillter == 7) {
            if ($minus_plus_flag == 2) {
                $new_first_date = strtotime($last_date);
                $last_date = date("Y-m-d", strtotime("-1 years", $new_first_date));
            } else {
                $new_first_date = strtotime($first_date);
                $first_date = date("Y-m-d", strtotime("-1 years", $new_first_date));
            }
        }

        //set array for get data
        $table = 'aggregated_voltage';
        $sort = 'ASC';
        $wherestring = '(created_date BETWEEN "' . $first_date . ' 00:00:00" AND "' . $last_date . ' 23:59:00") AND entity_type = 4 AND system_entity_id = ' . $system_entity_id . '';

        if ($schedule_fillter == 7 || $schedule_fillter == 4) {
            $fields = array("created_date as date,ROUND(sum(voltage_value),2) as value");
            $orderby = '(created_date)';
            $group_by = 'MONTH(created_date)';
        } else {
            $fields = array("created_date as date,ROUND(voltage_value,2) as value");
            $orderby = '(created_date)';
            $group_by = 'DAY(created_date)';
        }

        //get data
        $sql_params = array(
            "table" => $table,
            "fields" => $fields,
            "orderby" => $orderby,
            "sort" => $sort,
            "wherestring" => $wherestring,
            "group_by" => $group_by,
        );
        $aggregated_voltage['data'] = $this->Common_function_model->getmultiple_tables($sql_params);

        $aggregated_voltage['system_entity_id'] = $system_entity_id;
        $aggregated_voltage['schedule_fillter'] = $schedule_fillter;
        $aggregated_voltage['minus_plus_flag'] = $minus_plus_flag;
        $aggregated_voltage['first_date'] = $first_date;
        $aggregated_voltage['last_date'] = $last_date;
        $aggregated_voltage['label'] = 'Generated Voltage (V)';

        return json_encode($aggregated_voltage);
    }

}

?>

