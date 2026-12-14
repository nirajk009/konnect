<?php

if (!function_exists('is_really_writable')) {
    function is_really_writable($file) {
        return is_writable($file);
    }
}

if (!function_exists('create_captcha')) {
    function create_captcha($data = '', $img_path = '', $img_url = '', $font_path = '')
    {
        $defaults = array(
            'word'       => '',
            'img_path'   => '',
            'img_url'    => '',
            'img_width'  => '150',
            'img_height' => '30',
            'font_path'  => '',
            'expiration' => 7200,
            'word_length' => 8,
            'font_size'  => 16,
            'img_id'     => '',
            'pool'       => '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ',
            'colors'     => array(
                'background' => array(255, 255, 255),
                'border'     => array(153, 102, 102),
                'text'       => array(204, 153, 153),
                'grid'       => array(255, 182, 182)
            )
        );

        foreach ($defaults as $key => $val) {
            if (!is_array($data) && empty($$key)) {
                $$key = $val;
            } else {
                $$key = isset($data[$key]) ? $data[$key] : $val;
            }
        }

        if ($img_path === '' OR $img_url === '' OR !is_dir($img_path) OR !is_really_writable($img_path) OR !extension_loaded('gd')) {
            return array('word' => $word, 'time' => microtime(TRUE), 'image' => '', 'filename' => '');
        }

        $now = microtime(TRUE);
        $current_dir = @opendir($img_path);
        while ($filename = @readdir($current_dir)) {
            if (in_array(substr($filename, -4), array('.jpg', '.png')) && (str_replace(array('.jpg', '.png'), '', $filename) + $expiration) < $now) {
                @unlink($img_path . $filename);
            }
        }
        @closedir($current_dir);

        if (empty($word)) {
            $word = '';
            $pool_length = strlen($pool);
            $rand_max = $pool_length - 1;
            for ($i = 0; $i < $word_length; $i++) {
                $word .= $pool[mt_rand(0, $rand_max)];
            }
        } elseif (!is_string($word)) {
            $word = (string)$word;
        }

        $length = strlen($word);
        $angle = ($length >= 6) ? mt_rand(-($length - 6), ($length - 6)) : 0;
        $x_axis = mt_rand(6, (int)(360 / $length) - 16);
        $y_axis = ($angle >= 0) ? mt_rand($img_height, $img_width) : mt_rand(6, $img_height);

        $im = function_exists('imagecreatetruecolor') ? imagecreatetruecolor($img_width, $img_height) : imagecreate($img_width, $img_height);
        is_array($colors) OR $colors = $defaults['colors'];

        foreach (array_keys($defaults['colors']) as $key) {
            is_array($colors[$key]) OR $colors[$key] = $defaults['colors'][$key];
            $colors[$key] = imagecolorallocate($im, $colors[$key][0], $colors[$key][1], $colors[$key][2]);
        }

        ImageFilledRectangle($im, 0, 0, $img_width, $img_height, $colors['background']);

        $theta = 1;
        $thetac = 7;
        $radius = 16;
        $circles = 20;
        $points = 32;

        for ($i = 0, $cp = ($circles * $points) - 1; $i < $cp; $i++) {
            $theta += $thetac;
            $rad = $radius * ($i / $points);
            $x = ($rad * cos($theta)) + $x_axis;
            $y = ($rad * sin($theta)) + $y_axis;
            $theta += $thetac;
            $rad1 = $radius * (($i + 1) / $points);
            $x1 = ($rad1 * cos($theta)) + $x_axis;
            $y1 = ($rad1 * sin($theta)) + $y_axis;
            imageline($im, $x, $y, $x1, $y1, $colors['grid']);
            $theta -= $thetac;
        }

        $use_font = ($font_path !== '' && file_exists($font_path) && function_exists('imagettftext'));
        if ($use_font === FALSE) {
            ($font_size > 5) && $font_size = 5;
            $x = mt_rand(0, (int)($img_width / ($length / 3)));
            $y = 0;
        } else {
            ($font_size > 30) && $font_size = 30;
            $x = mt_rand(0, (int)($img_width / ($length / 1.5)));
            $y = $font_size + 2;
        }

        for ($i = 0; $i < $length; $i++) {
            if ($use_font === FALSE) {
                $y = mt_rand(0, (int)($img_height / 2));
                imagestring($im, $font_size, $x, $y, $word[$i], $colors['text']);
                $x += ($font_size * 2);
            } else {
                $y = mt_rand((int)($img_height / 2), $img_height - 3);
                imagettftext($im, $font_size, $angle, $x, $y, $colors['text'], $font_path, $word[$i]);
                $x += $font_size;
            }
        }

        imagerectangle($im, 0, 0, $img_width - 1, $img_height - 1, $colors['border']);
        $img_url = rtrim($img_url, '/') . '/';

        if (function_exists('imagejpeg')) {
            $img_filename = $now . '.jpg';
            imagejpeg($im, $img_path . $img_filename);
        } elseif (function_exists('imagepng')) {
            $img_filename = $now . '.png';
            imagepng($im, $img_path . $img_filename);
        } else {
            return FALSE;
        }

        $img = '<img ' . ($img_id === '' ? '' : 'id="' . $img_id . '"') . ' src="' . $img_url . $img_filename . '" style="width: ' . $img_width . 'px; height: ' . $img_height . 'px; border: 0;" alt=" " />';
        ImageDestroy($im);

        return array('word' => $word, 'time' => $now, 'image' => $img, 'filename' => $img_filename);
    }
}
