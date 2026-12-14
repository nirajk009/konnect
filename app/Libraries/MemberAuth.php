<?php

namespace App\Libraries;

use CodeIgniter\Database\RawSql;
use CodeIgniter\Email\Email;

class MemberAuth
{
    public static function identifier(array $data)
    {
        $values = array();
        foreach (array('identifier', 'email', 'mobile_number') as $field) {
            $value = $data[$field] ?? '';
            if (!is_string($value) || strlen($value) > 100) return null;
            if (trim($value) !== '') $values[] = trim($value);
        }
        if (count($values) !== 1) return null;

        $value = $values[0];
        if (filter_var($value, FILTER_VALIDATE_EMAIL)) {
            return array('email' => strtolower($value));
        }
        $phone = preg_replace('/[\s().-]+/', '', $value);
        if (preg_match('/^(?:\+?91)?([0-9]{10})$/D', $phone, $matches)) {
            return array('mobile_number' => $matches[1]);
        }
        return null;
    }

    public static function accounts($db)
    {
        return $db->table('login_master')->where('is_deleted', 0)->whereNotIn('role_type', array(1, 2, 8));
    }

    public static function find($db, array $identifier, $activeOnly = false)
    {
        $query = self::accounts($db)->select('id, email, password, status, remembertoken');
        if ($activeOnly) $query->where('status', 1);
        if (isset($identifier['email'])) {
            $query->where('email', $identifier['email']);
        } else {
            $phone = $identifier['mobile_number'];
            $numbers = implode(', ', $db->escape(array($phone, '+91'.$phone, '91'.$phone)));
            $query->where(new RawSql("REGEXP_REPLACE(mobile_primary, '[[:space:]().-]+', '') IN (".$numbers.")"));
        }
        $matches = $query->limit(2)->get()->getResultArray();
        return count($matches) === 1 ? $matches[0] : null;
    }

    public static function recoveryMailers(): array
    {
        $email = config('Email');
        $mailers = array();
        $from = filter_var($email->fromEmail, FILTER_VALIDATE_EMAIL);
        if (strtolower($email->protocol) === 'smtp' && trim($email->SMTPHost) !== '' && $from
            && (in_array($email->SMTPCrypto, array('tls', 'ssl'), true)
                || ($email->SMTPPort === 465 && $email->SMTPCrypto === ''))) {
            $mailers[] = $email;
        }
        if (function_exists('mail')) {
            $fallback = clone $email;
            $fallback->protocol = 'mail';
            $fallback->fromEmail = $from ?: 'no-reply@edigillence.com';
            $mailers[] = $fallback;
        }
        return $mailers;
    }

    public static function sendRecoveryCode($config, #[\SensitiveParameter] $recipient, #[\SensitiveParameter] $code)
    {
        try {
            $mailer = new class($config) extends Email {
                protected function spoolEmail()
                {
                    // The framework's SMTP debug output can include the message body.
                    $this->unwrapSpecials();
                    return $this->getProtocol() === 'smtp' ? $this->sendWithSmtp() : $this->sendWithMail();
                }
            };
            $mailer->setFrom($config->fromEmail, $config->fromName ?: 'Konnect Partner');
            $mailer->setTo($recipient);
            $mailer->setSubject('Konnect Partner password reset code');
            $mailer->setMailType('text');
            $mailer->setMessage("Your password reset code is ".$code.". It expires within 10 minutes. "
                ."If you did not request this code, you can ignore this email.");
            return $mailer->send();
        } catch (\Throwable $error) {
            return false;
        }
    }
}
