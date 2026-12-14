<?php

namespace App\Libraries;

#[ \AllowDynamicProperties ]
class CI3LangWrapper
{
    protected static array $lines = [];
    protected static bool $loaded = false;

    public function __construct()
    {
        self::loadLanguageFiles();
    }

    public static function loadLanguageFiles(): void
    {
        if (self::$loaded) {
            return;
        }
        self::$loaded = true;

        if (!defined('BASEPATH')) {
            define('BASEPATH', TRUE);
        }

        $langDir = ROOTPATH . 'application/language/english/';
        if (is_dir($langDir)) {
            $files = glob($langDir . '*.php');
            foreach ($files as $langFile) {
                if (basename($langFile) === 'index.html') continue;
                $lang = [];
                @include $langFile;
                if (is_array($lang)) {
                    self::$lines = array_merge(self::$lines, $lang);
                }
            }
        }
    }

    public function line(string $key, array $params = []): string
    {
        self::loadLanguageFiles();
        if (isset(self::$lines[$key]) && self::$lines[$key] !== '') {
            return self::$lines[$key];
        }
        return $key;
    }

    public function load(string $file = '', string $idiom = ''): void
    {
        self::loadLanguageFiles();
    }
}
