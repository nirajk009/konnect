<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use App\Models\CommonFunctionModel;
use App\Libraries\CI3SessionWrapper;
use App\Libraries\CI3DbAdapter;

#[ \AllowDynamicProperties ]
class ApiBaseController extends ResourceController
{
    public $system_user_id = 0;
    public $system_user_role = 0;
    public $user_chapter_id = 0;
    public $user_forum_id = 0;
    public $default_admin_border = '';
    public $default_admin_border_color = '';
    public $requireToken = true;
    public $requireVersion = true;

    public $Common_function_model;
    public $common_function_model;
    public $Imageupload_model;
    public $ImageuploadModel;
    public $imageupload_model;
    public $db;
    public $session;
    public $input;
    public $load;
    public $config;
    public $lang;
    public $router;
    public $uri;

    public function __construct()
    {
        $this->initBaseProperties();
    }

    public function _construct()
    {
        $this->__construct();
    }

    protected function initBaseProperties()
    {
        if ($this->session === null) {
            $this->session = new CI3SessionWrapper();
        }
        if ($this->db === null) {
            $this->db = new CI3DbAdapter();
        }
        if ($this->Common_function_model === null) {
            $this->Common_function_model = new CommonFunctionModel();
            $this->common_function_model = $this->Common_function_model;
        }
        if ($this->Imageupload_model === null) {
            $this->Imageupload_model = new \App\Models\ImageuploadModel();
            $this->ImageuploadModel = $this->Imageupload_model;
            $this->imageupload_model = $this->Imageupload_model;
        }
        if ($this->config === null) {
            $this->config = new class() {
                public function item($item) {
                    if (function_exists('config_item')) {
                        $val = config_item($item);
                        if ($val !== '' && $val !== null) return $val;
                    }
                    if ($item === 'base_url') return site_url();
                    if ($item === 'admin_email') return 'admin@konnect.com';
                    if ($item === 'sitename') return 'Konnect Partner';
                    return '';
                }
            };
        }
        if ($this->lang === null) {
            $this->lang = new \App\Libraries\CI3LangWrapper();
        }
        if ($this->uri === null) {
            $this->uri = new class() {
                public function segment($n, $default = null) {
                    $segments = \Config\Services::request()->getUri()->getSegments();
                    return isset($segments[$n - 1]) ? $segments[$n - 1] : $default;
                }
                public function rsegment($n, $default = null) {
                    return $this->segment($n, $default);
                }
                public function __get($name) {
                    if ($name === 'segments') {
                        $segs = \Config\Services::request()->getUri()->getSegments();
                        return array_merge([''], $segs);
                    }
                    return null;
                }
            };
        }
        if ($this->router === null) {
            $this->router = new class() {
                public $uri;
                public function __construct() {
                    $this->uri = new class() {
                        public function __get($name) {
                            if ($name === 'segments') {
                                $segs = \Config\Services::request()->getUri()->getSegments();
                                return array_merge([''], $segs);
                            }
                            return null;
                        }
                    };
                }
                public function fetch_class() {
                    $router = \Config\Services::router();
                    return $router->controllerName();
                }
                public function fetch_method() {
                    $router = \Config\Services::router();
                    return $router->methodName();
                }
            };
        }
        if ($this->input === null) {
            $this->input = new class() {
                public function post($index = null, $xss_clean = null) {
                    $req = \Config\Services::request();
                    $json = [];
                    try {
                        $json = $req->getJSON(true) ?: [];
                    } catch (\Throwable $e) {
                        $json = [];
                    }

                    if ($index === null) {
                        return array_merge($req->getPost(), is_array($json) ? $json : []);
                    }

                    $val = $req->getPost($index);
                    if ($val === null && is_array($json) && array_key_exists($index, $json)) {
                        $val = $json[$index];
                    }
                    if ($val === null) $val = $req->getVar($index);
                    return $val;
                }
                public function get($index = null, $xss_clean = null) {
                    $req = \Config\Services::request();
                    if ($index === null) return $req->getGet();
                    return $req->getGet($index);
                }
                public function get_post($index = null) {
                    $val = $this->get($index);
                    if ($val === null || $val === '') {
                        $val = $this->post($index);
                    }
                    if ($val === null || $val === '') {
                        $val = \Config\Services::request()->getVar($index);
                    }
                    return $val;
                }
                public function is_ajax_request() {
                    return \Config\Services::request()->isAJAX();
                }
            };
        }
        if ($this->load === null) {
            $controller = $this;
            $this->load = new class($controller) {
                private object $ctrl;
                public function __construct(object $ctrl) { $this->ctrl = $ctrl; }
                public function view($view, $vars = [], $return = false) {
                    $content = view($view, $vars);
                    if ($return) return $content;
                    echo $content;
                }
                public function model($model) {
                    $modelName = trim($model);

                    if (strpos($modelName, '/') !== false) {
                        $parts = explode('/', $modelName);
                        $modelName = end($parts);
                    }

                    $candidates = [];
                    $candidates[] = 'App\\Models\\' . $modelName;

                    $base = preg_replace('/_model$/i', '', $modelName);
                    $pascal = str_replace('_', '', ucwords($base, '_'));
                    $candidates[] = 'App\\Models\\' . $pascal . 'Model';
                    $candidates[] = 'App\\Models\\' . ucfirst($base);

                    $resolved = null;
                    foreach ($candidates as $className) {
                        if (class_exists($className)) {
                            $resolved = $className;
                            break;
                        }
                    }

                    if ($resolved !== null) {
                        $instance = new $resolved();
                        $this->ctrl->{$modelName} = $instance;
                        $this->ctrl->{$pascal . 'Model'} = $instance;
                        $this->ctrl->{$pascal} = $instance;
                    }
                }
                public function helper($helper) { helper($helper); }
                public function library($library, $config = null) {
                    $lib = strtolower(is_array($library) ? $library[0] : $library);
                    if ($lib === 'form_validation') {
                        $this->ctrl->form_validation = new \App\Libraries\CI3FormValidationAdapter();
                        $this->ctrl->form_validation->setController($this->ctrl);
                    } elseif ($lib === 'upload') {
                        $this->ctrl->upload = new \App\Libraries\CI3UploadAdapter($config ?? []);
                    }
                }
            };
        }
    }

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        set_time_limit(0);
        ini_set('memory_limit', '-1');
        helper(['url', 'form', 'common_helper', 'meeting_helper']);
        $this->initBaseProperties();

        $this->get_user_token();
    }

    public function get_user_token()
    {
        // Check if controller explicitly declares token is not required
        if (isset($this->requireToken) && $this->requireToken === false) {
            return;
        }

        $classNameParts = explode('\\', get_class($this));
        $controllerName = strtolower((string) end($classNameParts));
        $publicControllers = [
            "country_api",
            "state_api",
            "city_api",
            "area_api",
            "district_api",
        ];
        if (in_array($controllerName, $publicControllers, true)) {
            return;
        }

        $request = \Config\Services::request();
        $headers = array_change_key_case($request->getHeaders(), CASE_LOWER);

        $headerArray = [];
        foreach ($headers as $key => $val) {
            $headerArray[$key] = is_object($val) && method_exists($val, 'getValue') ? $val->getValue() : (string)$val;
        }

        $apiKey = $request->getHeaderLine('x-api-key');
        if (empty($apiKey) && isset($headerArray['x-api-key'])) {
            $apiKey = $headerArray['x-api-key'];
        }
        if (empty($apiKey) && preg_match('/^Bearer\s+(.+)$/i', trim($request->getHeaderLine('Authorization')), $matches)) {
            $apiKey = trim($matches[1]);
        }

        $versionHeader = $request->getHeaderLine('version');
        if (empty($versionHeader) && isset($headerArray['version'])) {
            $versionHeader = $headerArray['version'];
        }

        $deviceToken = $request->getHeaderLine('device_token');
        if (empty($deviceToken) && isset($headerArray['device_token'])) {
            $deviceToken = $headerArray['device_token'];
        }

        $uri = $request->getUri();
        $segments = $uri->getSegments();
        $lastSegment = strtolower((string) end($segments));
        $lowerSegments = array_map('strtolower', $segments);

        // Public onboarding/auth/master APIs load before app version/token setup.
        $publicEndpoints = [
            "introscreens",
            "forgotpasswordscreens",
            "registrationoptions",
            "plans",
            "signup",
            "sigup",
            "registration",
            "login",
            "forgotpassword",
            "resendforgotpassword",
            "verifyforgotpassword",
            "resetforgotpassword",
            "get_countries",
            "get_state",
            "get_cities",
            "get_area",
            "get_district",
            "country_api",
            "state_api",
            "city_api",
            "area_api",
            "district_api"
        ];
        if (in_array($lastSegment, $publicEndpoints, true) || !empty(array_intersect($lowerSegments, $publicEndpoints))) {
            return;
        }

        if (!in_array($lastSegment, array_merge($publicEndpoints, ["login", "forgotpassword", "registration", "registrationoptions", "plans", "signup", "introscreens"]), true) && !in_array($controllerName, $publicControllers, true)) {
            if (!empty($apiKey)) {
                $condition = "ult.token = '" . $this->db->escapeString($apiKey) . "' and lm.is_deleted = 0";

                $fields = [
                    "lm.id",
                    "lm.status",
                    "coalesce(ucfm.role_type, lm.role_type) as role_type",
                    "ucfm.forum_id",
                    "ucfm.chapter_id",
                    "ult.id as token_id",
                    "ult.device_token",
                ];

                $join_table = [
                    "user_chapter_forum_transaction as ucfm" => "ucfm.user_id = lm.id",
                    "user_login_token as ult"                => "lm.id = ult.user_id"
                ];

                $check_login = $this->Common_function_model->getmultiple_tables_records("login_master as lm", $fields, $join_table, "left", "", $condition);

                $this->default_admin_border = "#FFC0CB";
                $this->default_admin_border_color = "pink";

                if (!empty($check_login)) {
                    $user = $check_login[0];
                    if ((int)$user['status'] !== 1) {
                        $this->accountPending();
                    }
                    $this->system_user_id = $check_login[0]['id'];
                    $this->system_user_role = $check_login[0]['role_type'];
                    $this->user_chapter_id = $check_login[0]['chapter_id'];
                    $this->user_forum_id = $check_login[0]['forum_id'];

                    if (empty($check_login[0]['device_token']) && !empty($deviceToken)) {
                        $cond = "id = " . (int)$check_login[0]['token_id'];
                        $this->Common_function_model->update("user_login_token", ["device_token" => $deviceToken], $cond);
                    }
                } else {
                    $resData = [
                        "success" => false,
                        "status"  => 401,
                        "message" => "Invalid or expired user token.",
                        "data"    => []
                    ];
                    $this->sendApiResponse($resData, 401);
                }
            } else {
                $resData = [
                    "success" => false,
                    "status"  => 401,
                    "message" => "Please provide user token",
                    "data"    => []
                ];
                $this->sendApiResponse($resData, 401);
            }
        }
        if ($this->requireVersion) {
            $get_version = $this->Common_function_model->getmultiple_tables_records(
                "app_version",
                ["version"],
                "",
                "",
                "",
                "",
                "",
                "",
                "",
                "id",
                "desc"
            );

            if (empty($versionHeader)) {
                $currentVersion = !empty($get_version) ? $get_version[0]["version"] : "1.0";
                $resData = [
                    "success" => false,
                    "status"  => 1001,
                    "message" => "Please provide app version. current version is " . $currentVersion,
                    "data"    => []
                ];
                $this->sendApiResponse($resData, 200);
            } else if (!empty($get_version) && $versionHeader != $get_version[0]["version"]) {
                $resData = [
                    "success" => false,
                    "status"  => 1002,
                    "message" => "Your app is outdated. please update your app",
                    "data"    => []
                ];
                $this->sendApiResponse($resData, 400);
            }
        }

    }

    protected function accountPending()
    {
        return $this->response([
            "success" => false,
            "status" => 403,
            "code" => "account_pending",
            "message" => "Your account is pending approval. Please contact the administrator.",
            "data" => []
        ], 403);
    }

    public function sendApiResponse($data, $statusCode = 200)
    {
        $response = $this->response ? $this->response : \Config\Services::response();
        $response->setStatusCode($statusCode)
                 ->setJSON($data)
                 ->send();
        exit();
    }

    public function response($data = null, $code = null, $continue = false)
    {
        $statusCode = $code !== null ? (int)$code : 200;
        return $this->sendApiResponse($data, $statusCode);
    }

    public function _remap($method, ...$params)
    {
        $httpMethod = strtolower($this->request->getMethod());
        $methodWithSuffix = $method . '_' . $httpMethod;

        if (method_exists($this, $methodWithSuffix)) {
            return call_user_func_array([$this, $methodWithSuffix], $params);
        } elseif (method_exists($this, $method)) {
            return call_user_func_array([$this, $method], $params);
        }

        return $this->response([
            'success' => false,
            'status' => 404,
            'message' => 'API endpoint not found.',
            'data' => []
        ], 404);
    }
}
