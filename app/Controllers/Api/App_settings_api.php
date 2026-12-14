<?php

namespace App\Controllers\Api;

use App\Controllers\ApiBaseController;
use Config\Database;

class App_settings_api extends ApiBaseController
{
    public $requireToken = false;
    public $requireVersion = false;

    public function settings_get()
    {
        $settings = Database::connect()->table('settings')->select('is_signup, is_delete')
            ->where('id', 1)->get()->getRowArray();
        if (!$settings) return $this->unavailable();

        return $this->success(array(
            'is_signup' => (int) $settings['is_signup'],
            'is_singup' => (int) $settings['is_signup'], // Original mobile API spelling.
            'is_delete' => (int) $settings['is_delete']
        ));
    }

    public function version_get()
    {
        $versions = Database::connect()->table('settings')
            ->select('android_version AS android, ios_version AS ios, playstore_link, appstore_link')
            ->where('id', 1)->get()->getRowArray();
        if (!$versions) return $this->unavailable();

        return $this->success($versions);
    }

    private function success($data)
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        return $this->response(array('status' => 'success', 'code' => 200, 'data' => $data));
    }

    private function unavailable()
    {
        return $this->response(array('status' => 'error', 'code' => 503,
            'message' => 'App settings are unavailable.', 'data' => array()), 503);
    }
}
