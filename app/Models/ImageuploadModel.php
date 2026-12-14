<?php

namespace App\Models;

#[ \AllowDynamicProperties ]
class ImageuploadModel extends BaseModel
{
    public function __construct()
    {
        parent::__construct();
    }

    public function uploadBigImage($uploadFile, $bigImgPath, $thumb, $existImage, $small_image_size, $maintain_ratio = '')
    {
        if (!empty($bigImgPath) && !file_exists($bigImgPath)) {
            @mkdir($bigImgPath, 0777, true);
        }

        if (!empty($existImage)) {
            $path = $bigImgPath . $existImage;
            @unlink($path);

            if (!empty($small_image_size) && is_array($small_image_size)) {
                foreach ($small_image_size as $row) {
                    $thumbPath = $row['imagepath'];
                    $path_thumb = $thumbPath . $existImage;
                    @unlink($path_thumb);
                }
            }
        }

        $file = \Config\Services::request()->getFile($uploadFile);
        if (!$file || !$file->isValid()) {
            return '';
        }

        $newName = $file->getRandomName();
        $file->move($bigImgPath, $newName);

        if (!empty($thumb) && $thumb == 'thumb' && !empty($small_image_size) && is_array($small_image_size)) {
            foreach ($small_image_size as $row) {
                $thumbPath   = $row['imagepath'];
                $thumbwidth  = isset($row['width']) ? (int) $row['width'] : 150;
                $thumbHeight = isset($row['Height']) ? (int) $row['Height'] : (isset($row['height']) ? (int) $row['height'] : 150);

                if ($thumbwidth <= 0) {
                    $thumbwidth = 150;
                }
                if ($thumbHeight <= 0) {
                    $thumbHeight = 150;
                }

                if (!file_exists($thumbPath)) {
                    @mkdir($thumbPath, 0777, true);
                }

                $this->uploadSmallImage($bigImgPath . $newName, $thumbPath, $newName, $thumbwidth, $thumbHeight, $maintain_ratio);
            }
        }

        return $newName;
    }

    public function uploadSmallImage($sourcePath, $thumbPath, $fileName, $thumbwidth = 150, $thumbHeight = 150, $maintain_ratio = '')
    {
        $thumbwidth = (int) $thumbwidth;
        $thumbHeight = (int) $thumbHeight;

        if ($thumbwidth <= 0) {
            $thumbwidth = 150;
        }
        if ($thumbHeight <= 0) {
            $thumbHeight = 150;
        }

        if (!file_exists($thumbPath)) {
            @mkdir($thumbPath, 0777, true);
        }

        try {
            $image = \Config\Services::image()
                ->withFile($sourcePath)
                ->resize($thumbwidth, $thumbHeight, true, 'height')
                ->save($thumbPath . $fileName);
        } catch (\Throwable $e) {
            @copy($sourcePath, $thumbPath . $fileName);
        }

        return $fileName;
    }

    public function make_thumb($src, $dest, $desired_width)
    {
        $desired_width = (int) $desired_width;
        if ($desired_width <= 0) {
            $desired_width = 150;
        }

        try {
            \Config\Services::image()
                ->withFile($src)
                ->resize($desired_width, $desired_width, true, 'width')
                ->save($dest);
        } catch (\Throwable $e) {
            @copy($src, $dest);
        }
    }
}
