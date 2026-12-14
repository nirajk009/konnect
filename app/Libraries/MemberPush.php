<?php

namespace App\Libraries;

use Config\Database;

class MemberPush
{
    private static $cachedAccessToken;
    private static $cachedUntil = 0;

    public function send($userId, $title, $body, $data)
    {
        $file = env('firebase.serviceAccountFile') ?: getenv('GOOGLE_APPLICATION_CREDENTIALS') ?: WRITEPATH.'private/firebase-service-account.json';
        if (!$file || !is_file($file)) return false;
        $account = json_decode(file_get_contents($file), true);
        if (empty($account['project_id']) || empty($account['client_email']) || empty($account['private_key'])) return false;

        $rows = Database::connect()->table('user_login_token as t')->select('t.device_token')
            ->where('t.user_id', $userId)->where('t.device_token !=', '')
            ->where('t.created_date >=', date('Y-m-d H:i:s', strtotime('-90 days')))
            ->where('LENGTH(t.device_token) > 80', null, false)
            ->where('NOT EXISTS (SELECT 1 FROM user_login_token AS newer '
                .'WHERE newer.device_token = t.device_token AND newer.id > t.id)', null, false)
            ->orderBy('t.id', 'DESC')->limit(2)
            ->get()->getResultArray();
        $tokens = array_unique(array_filter(array_column($rows, 'device_token')));
        if (!$tokens) return false;

        $accessToken = $this->accessToken($account);
        if (!$accessToken) return false;
        $url = 'https://fcm.googleapis.com/v1/projects/'.rawurlencode($account['project_id']).'/messages:send';
        $sent = false;
        foreach ($tokens as $deviceToken) {
            $message = array('message' => array(
                'token' => $deviceToken,
                'notification' => array('title' => $title, 'body' => $body),
                'data' => $data
            ));
            $curl = curl_init($url);
            curl_setopt_array($curl, array(
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode($message),
                CURLOPT_HTTPHEADER => array('Authorization: Bearer '.$accessToken, 'Content-Type: application/json'),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 2,
                CURLOPT_TIMEOUT => 3
            ));
            $caBundle = env('firebase.caBundle') ?: getenv('CURL_CA_BUNDLE');
            if ($caBundle && is_file($caBundle)) curl_setopt($curl, CURLOPT_CAINFO, $caBundle);
            curl_exec($curl);
            $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            $error = curl_error($curl);
            curl_close($curl);
            if ($status === 200) $sent = true;
            else log_message('error', 'Member push failed with HTTP '.$status.($error ? ': '.$error : ''));
        }
        return $sent;
    }

    private function accessToken($account)
    {
        if (self::$cachedAccessToken && self::$cachedUntil > time()) return self::$cachedAccessToken;
        $now = time();
        $header = $this->encode(array('alg' => 'RS256', 'typ' => 'JWT'));
        $claims = $this->encode(array(
            'iss' => $account['client_email'],
            'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
            'aud' => 'https://oauth2.googleapis.com/token',
            'iat' => $now, 'exp' => $now + 3600
        ));
        $unsigned = $header.'.'.$claims;
        if (!openssl_sign($unsigned, $signature, $account['private_key'], OPENSSL_ALGO_SHA256)) return null;
        $jwt = $unsigned.'.'.rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');
        $curl = curl_init('https://oauth2.googleapis.com/token');
        curl_setopt_array($curl, array(
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query(array(
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer', 'assertion' => $jwt
            )),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 2,
            CURLOPT_TIMEOUT => 5
        ));
        $caBundle = env('firebase.caBundle') ?: getenv('CURL_CA_BUNDLE');
        if ($caBundle && is_file($caBundle)) curl_setopt($curl, CURLOPT_CAINFO, $caBundle);
        $result = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $error = curl_error($curl);
        curl_close($curl);
        if ($status !== 200) {
            log_message('error', 'Member push authorization failed with HTTP '.$status.($error ? ': '.$error : ''));
            return null;
        }
        $data = json_decode($result, true);
        self::$cachedAccessToken = $data['access_token'] ?? null;
        self::$cachedUntil = $now + max(60, (int) ($data['expires_in'] ?? 3600) - 60);
        return self::$cachedAccessToken;
    }

    private function encode($value)
    {
        return rtrim(strtr(base64_encode(json_encode($value)), '+/', '-_'), '=');
    }
}
