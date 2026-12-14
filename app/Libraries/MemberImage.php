<?php

namespace App\Libraries;

class MemberImage
{
    public static function save($file, $encoded, $directory, $prefix)
    {
        $maxBytes = 4 * 1024 * 1024;
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (!$file->isValid() || $file->getSize() > $maxBytes) {
                throw new \InvalidArgumentException('Choose an image up to 4 MB.');
            }
            $bytes = file_get_contents($file->getTempName());
        } elseif ($encoded !== null && $encoded !== '') {
            if (!is_string($encoded) || strlen($encoded) > ceil($maxBytes / 3) * 4 + 40) {
                throw new \InvalidArgumentException('Choose an image up to 4 MB.');
            }
            $encoded = preg_replace('#^data:image/(jpeg|png|webp);base64,#i', '', $encoded);
            $bytes = base64_decode($encoded, true);
        } else {
            return null;
        }

        $info = $bytes && strlen($bytes) <= $maxBytes ? @getimagesizefromstring($bytes) : false;
        if (!$info || $info[0] * $info[1] > 16000000 || !in_array($info['mime'], array('image/jpeg', 'image/png', 'image/webp'), true)) {
            throw new \InvalidArgumentException('Choose a valid JPEG, PNG, or WebP image up to 4 MB.');
        }
        $image = @imagecreatefromstring($bytes);
        if ($image === false) throw new \InvalidArgumentException('The selected image could not be opened.');
        if (!$directory || (!is_dir($directory) && !@mkdir($directory, 0755, true) && !is_dir($directory))) {
            throw new \RuntimeException('Image storage is unavailable.');
        }
        $name = $prefix.bin2hex(random_bytes(16)).'.jpg';
        $path = $directory.$name;
        if (!imagejpeg($image, $path, 90) || !is_file($path) || filesize($path) === 0) {
            if (is_file($path)) unlink($path);
            throw new \RuntimeException('The image could not be saved.');
        }
        return $name;
    }
}
