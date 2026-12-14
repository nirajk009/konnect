<?php

namespace Config;

use CodeIgniter\Config\View as BaseView;
use CodeIgniter\View\ViewDecoratorInterface;

class View extends BaseView
{
    public $saveData = true;
    public $filters = [];
    public $plugins = [];
    public array $decorators = [];
    public string $appOverridesFolder = 'overrides';

    public function item($key)
    {
        if (function_exists('config_item')) {
            return config_item($key);
        }
        return '';
    }
}
