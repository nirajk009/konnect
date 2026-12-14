<?php

/*
 | --------------------------------------------------------------------
 | App Namespace
 | --------------------------------------------------------------------
 */
defined('APP_NAMESPACE') || define('APP_NAMESPACE', 'App');
defined('COMPOSER_PATH') || define('COMPOSER_PATH', ROOTPATH . 'vendor/autoload.php');

/*
 | --------------------------------------------------------------------
 | CodeIgniter 3 & PHP 8.2 Polyfills and Constants
 | --------------------------------------------------------------------
 */
defined('BASEPATH') || define('BASEPATH', SYSTEMPATH);
defined('APPPATH') || define('APPPATH', APPPATH);

defined('SECOND') || define('SECOND', 1);
defined('MINUTE') || define('MINUTE', 60);
defined('HOUR')   || define('HOUR', 3600);
defined('DAY')    || define('DAY', 86400);
defined('WEEK')   || define('WEEK', 604800);
defined('MONTH')  || define('MONTH', 2_592_000);
defined('YEAR')   || define('YEAR', 31_536_000);

defined('EXIT_SUCCESS')        || define('EXIT_SUCCESS', 0);
defined('EXIT_ERROR')          || define('EXIT_ERROR', 1);
defined('EXIT_CONFIG')         || define('EXIT_CONFIG', 3);
defined('EXIT_UNKNOWN_FILE')   || define('EXIT_UNKNOWN_FILE', 4);
defined('EXIT_UNKNOWN_CLASS')  || define('EXIT_UNKNOWN_CLASS', 5);
defined('EXIT_UNKNOWN_METHOD') || define('EXIT_UNKNOWN_METHOD', 6);
defined('EXIT_USER_INPUT')     || define('EXIT_USER_INPUT', 7);
defined('EXIT_DATABASE')       || define('EXIT_DATABASE', 8);

defined('DATE_FORMAT_LIST')    || define('DATE_FORMAT_LIST', 'd-m-Y');
defined('MOBILE_NO_LENGTH')    || define('MOBILE_NO_LENGTH', 10);
defined('PHONE_NO_LENGTH')     || define('PHONE_NO_LENGTH', 10);

defined('COMMAN_DATE_FORMATE_JS') || define('COMMAN_DATE_FORMATE_JS', 'd-m-Y');
defined('COMMAN_DATETIME_FORMATE_JS') || define('COMMAN_DATETIME_FORMATE_JS', 'd-m-Y H:i:s');

defined('DATE_FORMATE_WS')     || define('DATE_FORMATE_WS', 'm/d/Y');
defined('TIME_FORMAT_WS')      || define('TIME_FORMAT_WS', 'H:i');
defined('DATE_TIME_FORMAT_WS') || define('DATE_TIME_FORMAT_WS', 'd M Y | h:i A');

defined('PAGINATION_SIZE')     || define('PAGINATION_SIZE', 10);
defined('N_A')                 || define('N_A', "N/A");
defined('SUCCESS')             || define('SUCCESS', 1);
defined('FAILED')              || define('FAILED', 0);
defined('PER_PAGE')            || define('PER_PAGE', 10);

if (!class_exists('REST_Controller')) {
    class REST_Controller {
        const HTTP_OK = 200;
        const HTTP_BAD_REQUEST = 400;
        const HTTP_UNAUTHORIZED = 401;
        const HTTP_FORBIDDEN = 403;
        const HTTP_NOT_FOUND = 404;
        const HTTP_INTERNAL_SERVER_ERROR = 500;
    }
}

// Polyfill for ext-intl Locale class if not loaded by Web Server
if (!class_exists('Locale')) {
    class Locale {
        private static string $defaultLocale = 'en';
        public static function setDefault(string $locale): bool {
            self::$defaultLocale = $locale;
            return true;
        }
        public static function getDefault(): string {
            return self::$defaultLocale;
        }
        public static function acceptFromHttp(?string $header): string|false {
            return 'en';
        }
    }
}

if (!class_exists('IntlDateFormatter')) {
    class IntlDateFormatter {
        public static function formatObject($object, $format = null, $locale = null) {
            return date('Y-m-d H:i:s');
        }
    }
}

if (!function_exists('redirect')) {
    function redirect($uri = null, $method = 'auto', $code = null) {
        if ($uri === null || $uri === '') {
            return \Config\Services::redirectresponse();
        }

        if (is_string($uri)) {
            if (!preg_match('#^https?://#i', $uri)) {
                $uri = base_url($uri);
            }
            $code = $code ?: 302;

            if (session_status() === PHP_SESSION_ACTIVE) {
                session_write_close();
            }

            while (ob_get_level() > 0) {
                ob_end_clean();
            }

            header('Location: ' . $uri, true, $code);
            exit();
        }

        return \Config\Services::redirectresponse();
    }
}

