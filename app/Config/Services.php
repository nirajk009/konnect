<?php

namespace Config;

use CodeIgniter\Config\BaseService;
use App\Libraries\CI3ViewRenderer;

class Services extends BaseService
{
    public static function renderer($viewPath = null, $config = null, bool $getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('renderer', $viewPath, $config);
        }

        $viewPath = $viewPath ?: APPPATH . 'Views/';
        $config   = $config ?: config(View::class);

        return new CI3ViewRenderer($config, $viewPath, static::locator(), CI_DEBUG, static::logger());
    }
}
