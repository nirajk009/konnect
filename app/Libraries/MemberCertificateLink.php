<?php

namespace App\Libraries;

class MemberCertificateLink
{
    private function secret()
    {
        $file = WRITEPATH.'private/certificate-download.key';
        if (!is_file($file)) return null;
        $secret = trim((string) file_get_contents($file));
        return strlen($secret) >= 32 ? $secret : null;
    }

    public function create($userId, $assignmentId)
    {
        $secret = $this->secret();
        if (!$secret) return null;
        $expires = time() + 600;
        $message = (int) $userId.'.'.(int) $assignmentId.'.'.$expires;
        $signature = hash_hmac('sha256', $message, $secret);
        return (int) $userId.'.'.$expires.'.'.$signature;
    }

    public function userId($assignmentId, $token)
    {
        if (!is_string($token) || !preg_match('/^([1-9][0-9]*)\.([1-9][0-9]*)\.([a-f0-9]{64})$/', $token, $parts)) {
            return null;
        }
        $expires = (int) $parts[2];
        if ($expires < time() || $expires > time() + 600) return null;
        $secret = $this->secret();
        if (!$secret) return null;
        $message = $parts[1].'.'.(int) $assignmentId.'.'.$parts[2];
        $expected = hash_hmac('sha256', $message, $secret);
        return hash_equals($expected, $parts[3]) ? (int) $parts[1] : null;
    }
}
