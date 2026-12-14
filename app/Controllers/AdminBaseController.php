<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use App\Models\CommonFunctionModel;

#[ \AllowDynamicProperties ]
class AdminBaseController extends BaseController
{
    public $superadmin_session = null;
    public $admin_session = null;
    public $page_title = '';

    public $role_type = '';
    public $role = '';

    public $user_id = '';
    public $chapter_id = '';
    public $forum_id = '';

    public $user_module = [];
    public $dashboard = [];
    public $home = [];
    public $business_transaction = [];
    public $visitors = [];
    public $profile = [];
    public $chapters = [];
    public $forums = [];
    public $meetings = [];
    public $cms = [];
    public $certificate = [];
    public $business_pages = [];
    public $announcement = [];
    public $workshop = [];
    public $exhibition = [];
    public $my_network = [];
    public $user_income_redemption = [];
    public $user_renewal_management = [];
    public $user_type_management = [];
    public $report = [];
    public $event = [];
    public $testimonial = [];
    public $blogs = [];
    public $banner = [];
    public $category = [];
    public $country = [];
    public $state = [];
    public $city = [];
    public $area = [];

    public $Common_function_model;
    public $common_function_model;

    public function __construct()
    {
        parent::__construct();
        if ($this->Common_function_model === null) {
            $this->Common_function_model = new CommonFunctionModel();
            $this->common_function_model = $this->Common_function_model;
        }
    }

    public function _construct()
    {
        $this->__construct();
    }

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        if ($this->Common_function_model === null) {
            $this->Common_function_model = new CommonFunctionModel();
            $this->common_function_model = $this->Common_function_model;
        }

        if (function_exists('check_admin_login')) {
            $uri = $this->request->getUri();
            $segments = $uri->getSegments();
            // segments[0] = 'admin', segments[1] = sub-route (e.g., 'login', 'dashboard')
            $seg1 = !empty($segments[1]) ? $segments[1] : '';
            // Skip auth check for login/logout/forgot_password pages and
            // also when directly posting to /admin (which maps to login controller)
            $isLoginController = ($this instanceof \App\Controllers\Admin\login\Login);
            if (!$isLoginController && $seg1 !== 'login' && $seg1 !== 'forgot_password' && $seg1 !== 'logout') {
                check_admin_login();
            }
        }

        $adminSessionKey = 'admin_session';
        $this->admin_session = $this->session->userdata($adminSessionKey);

        $this->clear_other_module_session();
        $this->update_user_rights();
    }

    private function clear_other_module_session()
    {
        $uri = $this->request->getUri();
        $segments = $uri->getSegments();
        $module_name = !empty($segments[1]) ? $segments[1] : '';

        // A background check must not reset filters in another admin tab.
        if ($module_name === 'user_management' && ($segments[2] ?? '') === 'updates') {
            return;
        }

        $moduleSessions = [
            'user_management'                  => 'user_master_sortsearchpage_data',
            'country_management'               => 'country_sortsearchpage_data',
            'state_management'                 => 'state_master_sortsearchpage_data',
            'chapter_management'               => 'chapter_sortsearchpage_data',
            'city_management'                  => 'city_sortsearchpage_data',
            'area_management'                  => 'area_sortsearchpage_data',
            'category_management'              => 'category_sortsearchpage_data',
            'forum_management'                 => 'forum_sortsearchpage_data',
            'user_business_management'         => 'user_business_sortsearchpage_data',
            'user_business_products_management'=> 'user_business_product_sortsearchpage_data',
            'business_transaction'             => 'business_transaction_sortsearchpage_data',
            'certificate_management'           => 'certificate_sortsearchpage_data',
            'user_certificate_management'      => 'user_certificate_sortsearchpage_data',
            'meeting_management'               => 'meeting_sortsearchpage_data',
            'business_eyetoeye_management'     => 'business_eyetoeye_sortsearchpage_data',
            'event_management'                 => 'event_sortsearchpage_data',
            'user_role_management'             => 'user_role_sortsearchpage_data',
            'promotion_management'             => 'promotion_sortsearchpage_data',
            'cms_management'                   => 'cms_sortsearchpage_data',
            'visitors'                         => 'visitors_sortsearchpage_data',
            'workshop_management'              => 'workshop_sortsearchpage_data',
            'exhibition_management'            => 'exhibition_sortsearchpage_data',
            'user_income_redemption_management'=> 'redemtion_sortsearchpage_data',
        ];

        foreach ($moduleSessions as $mod => $sessKey) {
            if ($module_name !== $mod) {
                $this->session->unset_userdata($sessKey);
            }
        }

        $inner_module_name = !empty($segments[2]) ? $segments[2] : '';
        $innerSessions = [
            'user_point_history'    => 'user_point_history_sortsearchpage_data',
            'payment_history'       => 'payment_history_sortsearchpage_data',
            'wallat_history'        => 'wallat_history_sortsearchpage_data',
            'user_income_history'   => 'user_income_history_sortsearchpage_data',
            'my_network'            => 'my_network_sortsearchpage_data',
        ];

        foreach ($innerSessions as $inMod => $sessKey) {
            if ($inner_module_name !== $inMod) {
                $this->session->unset_userdata($sessKey);
            }
        }
    }

    private function update_user_rights()
    {
        if (empty($this->admin_session['id'])) {
            return;
        }

        $user_id = $this->admin_session['id'];
        $fields = ["role_type"];
        $condition = "id = " . (int)$user_id;
        $get_role = $this->Common_function_model->getmultiple_tables_records("login_master", $fields, "", "", "", $condition);

        if (empty($get_role)) {
            return;
        }

        $role = $get_role[0]["role_type"];
        $where = "role_type = " . (int)$role;
        $fields = ["mnm.name as module,urr.module_name", "urr.list_module", "urr.view_module", "urr.add_module", "urr.edit_module", "urr.delete_module", "urr.change_status"];

        $join_tables = [
            "module_name_management as mnm" => "mnm.id = urr.module_name",
        ];

        $q_data_all = [
            "table"       => 'user_roles_n_rights as urr',
            "fields"      => $fields,
            "join_tables" => $join_tables,
            "join_type"   => "left",
            "orderby"     => "urr.module_name",
            "sort"        => "asc",
            "wherestring" => $where,
        ];
        $get_permission = $this->Common_function_model->getmultiple_tables($q_data_all);

        if (!empty($get_permission)) {
            $module_ids = array_column($get_permission, "module_name");
            $get_permission = array_combine($module_ids, $get_permission);

            $mapping = [
                1  => 'user_module',
                2  => 'dashboard',
                3  => 'home',
                4  => 'business_transaction',
                5  => 'visitors',
                7  => 'profile',
                8  => 'chapters',
                9  => 'forums',
                10 => 'meetings',
                11 => 'cms',
                12 => 'certificate',
                13 => 'business_pages',
                14 => 'announcement',
                15 => 'workshop',
                16 => 'exhibition',
                17 => 'report',
                18 => 'event',
                19 => 'testimonial',
                20 => 'blogs',
                21 => 'banner',
                22 => 'category',
                23 => 'country',
                24 => 'state',
                25 => 'city',
                26 => 'area',
                27 => 'my_network',
                28 => 'user_income_redemption',
                29 => 'user_renewal_management',
                30 => 'user_type_management',
            ];

            foreach ($mapping as $modId => $propName) {
                if (!empty($get_permission[$modId])) {
                    $this->{$propName} = $get_permission[$modId];
                }
            }
        }
    }
}
