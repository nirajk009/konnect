<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use App\Libraries\CI3SessionWrapper;
use App\Libraries\CI3DbAdapter;
use App\Libraries\CI3FormValidationAdapter;

abstract class BaseController extends Controller
{
    /** @var IncomingRequest|CLIRequest */
    protected $request;

    protected $helpers = ['url', 'form', 'common_helper', 'meeting_helper'];

    public $session;
    public $db;
    public $input;
    public $load;
    public $config;
    public $lang;
    public $router;
    public $uri;
    public $pagination;
    public $Common_function_model;
    public $common_function_model;
    public $form_validation;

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
        helper(['url', 'form', 'common_helper', 'meeting_helper']);

        if ($this->Common_function_model === null) {
            $this->Common_function_model = new \App\Models\CommonFunctionModel();
            $this->common_function_model = $this->Common_function_model;
        }

        if ($this->session === null) {
            $this->session = new CI3SessionWrapper();
        }
        if ($this->db === null) {
            $this->db = new CI3DbAdapter();
        }
        if ($this->pagination === null) {
            $this->pagination = new \App\Libraries\CI3PaginationAdapter();
        }
        if ($this->form_validation === null) {
            $this->form_validation = new CI3FormValidationAdapter();
            $this->form_validation->setController($this);
        }
        if ($this->config === null) {
            $this->config = new class() {
                public function item($item) {
                    if (function_exists('config_item')) return config_item($item);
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
                public function get_post($index = null) {
                    return \Config\Services::request()->getVar($index);
                }
                public function is_ajax_request() {
                    return \Config\Services::request()->isAJAX();
                }
                public function server($index = null, $xss_clean = null) {
                    if ($index === null) return $_SERVER;
                    return isset($_SERVER[strtoupper($index)]) ? $_SERVER[strtoupper($index)] : null;
                }
                public function ip_address() {
                    $req = \Config\Services::request();
                    return $req->getIPAddress();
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
                    // Convert CI3-style model name (e.g. 'Imageupload_model') to CI4 class name
                    // Strategy: strip '_model' suffix, try App\Models\{Name}Model and App\Models\{Name}
                    $modelName = trim($model);

                    // Remove leading path components (CI3 allowed 'path/Model_name')
                    if (strpos($modelName, '/') !== false) {
                        $parts = explode('/', $modelName);
                        $modelName = end($parts);
                    }

                    // Build candidate class names
                    $candidates = [];

                    // Direct match: App\Models\Imageupload_model  (unlikely but safe)
                    $candidates[] = 'App\\Models\\' . $modelName;

                    // Strip _model suffix and try PascalCase + Model
                    $base = preg_replace('/_model$/i', '', $modelName); // Imageupload
                    $pascal = str_replace('_', '', ucwords($base, '_')); // Imageupload → Imageupload
                    $candidates[] = 'App\\Models\\' . $pascal . 'Model'; // ImageuploadModel
                    $candidates[] = 'App\\Models\\' . ucfirst($base);    // Imageupload

                    $resolved = null;
                    foreach ($candidates as $className) {
                        if (class_exists($className)) {
                            $resolved = $className;
                            break;
                        }
                    }

                    if ($resolved !== null) {
                        // Assign under both CI3 snake_case property and CI4 PascalCase property
                        $instance = new $resolved();
                        $this->ctrl->{$modelName} = $instance;           // e.g. $this->Imageupload_model
                        $this->ctrl->{$pascal . 'Model'} = $instance;    // e.g. $this->ImageuploadModel
                        $this->ctrl->{$pascal} = $instance;              // e.g. $this->Imageupload
                    }
                }
                public function helper($helper) { helper($helper); }
                public function library($library, $config = null) {
                    $lib = strtolower(is_array($library) ? $library[0] : $library);
                    if ($lib === 'form_validation') {
                        // Re-initialize so rules from previous calls don't bleed
                        $this->ctrl->form_validation = new \App\Libraries\CI3FormValidationAdapter();
                        $this->ctrl->form_validation->setController($this->ctrl);
                    } elseif ($lib === 'upload') {
                        $this->ctrl->upload = new \App\Libraries\CI3UploadAdapter($config ?? []);
                    }
                    // Other libraries (excel, etc.) are no-ops
                }
            };
        }
    }

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->initBaseProperties();
    }

    public function index()
    {
        return $this->_remap('index');
    }

    public function _remap($method, ...$params)
    {
        // If $method is purely numeric (e.g. a pagination page number like /admin/user_management/10),
        // treat it as an extra URI segment parameter and route to index instead.
        if (is_numeric($method)) {
            array_unshift($params, $method);
            $method = 'index';
        }

        $httpMethod = strtolower($this->request ? $this->request->getMethod() : 'get');
        $methodWithSuffix = $method . '_' . $httpMethod;

        $targetMethod = null;
        if (method_exists($this, $methodWithSuffix)) {
            $targetMethod = $methodWithSuffix;
        } elseif (method_exists($this, $method)) {
            if ($method !== 'index' || (new \ReflectionMethod($this, 'index'))->getDeclaringClass()->getName() !== self::class) {
                $targetMethod = $method;
            }
        }

        if (!$targetMethod && method_exists($this, 'index') && (new \ReflectionMethod($this, 'index'))->getDeclaringClass()->getName() !== self::class) {
            $targetMethod = 'index';
        }

        if ($targetMethod) {
            ob_start();
            $res = call_user_func_array([$this, $targetMethod], $params);
            $output = ob_get_clean();

            if ($res instanceof \CodeIgniter\HTTP\ResponseInterface) {
                return $res;
            }

            if (is_string($res) && $res !== '') {
                return $res;
            }

            if ($output !== null && $output !== '') {
                return $output;
            }

            return $res;
        }

        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Method {$method} not found.");
    }
}
