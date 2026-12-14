<?php

namespace App\Libraries;

use CodeIgniter\View\View;

#[ \AllowDynamicProperties ]
class CI3ViewRenderer extends View
{
    public $session;
    public $db;
    public $lang;
    public $uri;
    public $router;
    public $input;
    public $config;
    public $Common_function_model;
    public $common_function_model;

    // Admin session data (populated on render)
    public $admin_session = [];

    // Role-based permission properties used by admin views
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

    /** @var bool Whether admin permissions have been loaded for this request */
    protected $permissionsLoaded = false;

    public function __construct($configObj, $viewPath = null, $loader = null, $debug = null, $logger = null)
    {
        parent::__construct($configObj, $viewPath, $loader, $debug, $logger);

        helper(['url', 'form', 'common_helper', 'meeting_helper']);

        $this->session = new CI3SessionWrapper();
        $this->db = new CI3DbAdapter();
        $this->lang = new CI3LangWrapper();
        // Wrap the real CI4 Config\View to add CI3's item() method
        // while preserving all CI4 properties (decorators, etc.)
        $realConfig = $this->config;
        $this->config = new class($realConfig) {
            private $viewConfig;
            public function __construct($viewConfig) {
                $this->viewConfig = $viewConfig;
            }
            public function item($item) {
                if (function_exists('config_item')) return config_item($item);
                return '';
            }
            public function __get($name) {
                return $this->viewConfig->{$name} ?? null;
            }
            public function __isset($name) {
                return isset($this->viewConfig->{$name});
            }
        };
        $this->uri = new class() {
            public function segment($n) {
                $segments = \Config\Services::request()->getUri()->getSegments();
                return isset($segments[$n - 1]) ? $segments[$n - 1] : '';
            }
        };
        $this->router = new class() {
            public $uri;
            public function __construct() {
                $this->uri = new class() {
                    public $segments = [];
                    public function __construct() {
                        $segs = \Config\Services::request()->getUri()->getSegments();
                        $this->segments = array_merge([''], $segs);
                    }
                };
            }
        };
        $this->input = new class() {
            public function post($index = null, $xss_clean = null) {
                $req = \Config\Services::request();
                if ($index === null) return $req->getPost();
                $val = $req->getPost($index);
                if ($val === null) $val = $req->getVar($index);
                return $val;
            }
            public function get($index = null, $xss_clean = null) {
                $req = \Config\Services::request();
                if ($index === null) return $req->getGet();
                return $req->getGet($index);
            }
        };
        $this->Common_function_model = new \App\Models\CommonFunctionModel();
        $this->common_function_model = $this->Common_function_model;
    }

    /**
     * Load admin_session and role-based permissions as properties on $this
     * so CI3-style views can access them via $this->admin_session, $this->dashboard, etc.
     */
    protected function loadAdminPermissions(): void
    {
        if ($this->permissionsLoaded) {
            return;
        }
        $this->permissionsLoaded = true;

        $sessionData = $this->session->userdata('admin_session');
        $this->admin_session = $sessionData;

        if (empty($sessionData['id'])) {
            return;
        }

        $user_id = $sessionData['id'];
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

    public function render(string $name, ?array $options = null, ?bool $saveData = null): string
    {
        helper(['url', 'form', 'common_helper', 'meeting_helper']);

        // Populate admin_session and permissions as $this-> properties for CI3-style view access
        $this->loadAdminPermissions();

        // Also pass admin_session as a template variable for views that use $admin_session
        if (!isset($this->tempData['admin_session'])) {
            $this->tempData['admin_session'] = $this->admin_session;
        }

        return parent::render($name, $options, $saveData);
    }
}
