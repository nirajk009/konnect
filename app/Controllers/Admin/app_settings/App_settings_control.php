<?php

namespace App\Controllers\Admin\app_settings;

use App\Controllers\AdminBaseController;
use Config\Database;

class App_settings_control extends AdminBaseController
{
    public function index_get()
    {
        if (!$this->allowed()) return $this->denied();
        $settings = Database::connect()->table('settings')->where('id', 1)->get()->getRowArray();
        if (!$settings) return $this->response->setStatusCode(503)->setBody('App settings are unavailable.');
        return $this->showForm($settings);
    }

    public function save_post()
    {
        $token = session()->get('app_settings_token');
        $posted = $this->request->getPost('form_token');
        if (!$this->allowed() || !is_string($token) || !is_string($posted) || !hash_equals($token, $posted)) {
            return $this->denied();
        }

        $settings = array();
        foreach (array('android_version', 'ios_version', 'playstore_link', 'appstore_link', 'is_signup', 'is_delete') as $key) {
            $value = $this->request->getPost($key);
            if (!is_string($value)) return $this->response->setStatusCode(400)->setBody('Invalid form data.');
            $settings[$key] = trim($value);
        }

        foreach (array('android_version', 'ios_version') as $key) {
            $version = $settings[$key];
            if (strlen($version) > 50 || !preg_match('/^\d+\.\d+\.\d+$/D', $version)) {
                return $this->showForm($settings, 'Enter each version in the format 1.0.0.');
            }
        }
        foreach (array('playstore_link', 'appstore_link') as $key) {
            $link = $settings[$key];
            if ($link === '') continue;
            if (strlen($link) > 500 || !filter_var($link, FILTER_VALIDATE_URL)
                || parse_url($link, PHP_URL_SCHEME) !== 'https' || parse_url($link, PHP_URL_USER) !== null) {
                return $this->showForm($settings, 'Enter a valid HTTPS store link or leave it blank.');
            }
        }
        foreach (array('is_signup', 'is_delete') as $key) {
            if (!in_array($settings[$key], array('1', '2'), true)) {
                return $this->showForm($settings, 'Choose Yes or No for both options.');
            }
        }

        $db = Database::connect();
        if (!$db->table('settings')->where('id', 1)->update($settings)) {
            return $this->showForm($settings, 'Could not save app settings. Please try again.');
        }
        session()->setFlashdata('app_settings_notice', 'App settings saved.');
        return redirect()->to(site_url('admin/app_settings'));
    }

    private function allowed()
    {
        $id = (int) ($this->admin_session['id'] ?? 0);
        return $id && Database::connect()->table('login_master')->where('id', $id)
            ->where('role_type', 1)->where('status', 1)->where('is_deleted', 0)->countAllResults();
    }

    private function denied()
    {
        return $this->response->setStatusCode(403)->setBody('Access denied.');
    }

    private function showForm($settings, $error = '')
    {
        if (!session()->get('app_settings_token')) {
            session()->set('app_settings_token', bin2hex(random_bytes(24)));
        }
        $this->load->view('admin/include/template', array(
            'title' => 'App Settings', 'main_content' => 'admin/app_settings/form',
            'settings' => $settings, 'error' => $error, 'notice' => session()->getFlashdata('app_settings_notice'),
            'form_token' => session()->get('app_settings_token')
        ));
    }
}
