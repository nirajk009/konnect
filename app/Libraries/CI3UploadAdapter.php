<?php

namespace App\Libraries;

/**
 * CI3UploadAdapter
 *
 * Mimics CodeIgniter 3's Upload library so legacy CI3 API controllers
 * work without modification in CI4.
 *
 * Supports:
 *  - initialize($config)  — reconfigure
 *  - do_upload($field)    — perform the upload
 *  - display_errors()     — return error string
 *  - data()               — return uploaded file info array
 */
class CI3UploadAdapter
{
    protected array $config = [];
    protected array $fileData = [];
    protected array $errorMessages = [];

    public function __construct(array $config = [])
    {
        $this->initialize($config);
    }

    /**
     * (Re)configure the upload library. Mirrors CI3's initialize().
     * Common config keys: upload_path, allowed_types, max_size, max_width,
     * max_height, file_name, overwrite, remove_spaces.
     */
    public function initialize(array $config): void
    {
        $this->config = array_merge([
            'upload_path'   => '',
            'allowed_types' => '*',
            'max_size'      => 0,    // 0 = unlimited (KB)
            'max_width'     => 0,
            'max_height'    => 0,
            'file_name'     => '',
            'overwrite'     => false,
            'remove_spaces' => true,
        ], $config);

        $this->fileData     = [];
        $this->errorMessages = [];
    }

    /**
     * Perform the upload for the given form field name.
     * Returns TRUE on success, FALSE on failure.
     */
    public function do_upload(string $field = 'userfile'): bool
    {
        $this->errorMessages = [];
        $this->fileData      = [];

        $request = \Config\Services::request();
        $file    = $request->getFile($field);

        if ($file === null || !$file->isValid()) {
            $this->errorMessages[] = $file ? $file->getErrorString() : 'No file was uploaded.';
            return false;
        }

        if ($file->hasMoved()) {
            $this->errorMessages[] = 'The file has already been moved.';
            return false;
        }

        // Validate size
        if ($this->config['max_size'] > 0 && $file->getSizeByUnit('kb') > $this->config['max_size']) {
            $this->errorMessages[] = 'The file you are attempting to upload is larger than the permitted size.';
            return false;
        }

        // Validate extension / allowed types
        if ($this->config['allowed_types'] !== '*') {
            $allowed = array_map('trim', explode('|', $this->config['allowed_types']));
            if (!in_array(strtolower($file->getClientExtension()), $allowed, true)) {
                $this->errorMessages[] = 'The filetype you are attempting to upload is not allowed.';
                return false;
            }
        }

        // Determine destination path
        $uploadPath = rtrim($this->config['upload_path'], '/\\') . DIRECTORY_SEPARATOR;

        if (!is_dir($uploadPath) && !mkdir($uploadPath, 0755, true)) {
            $this->errorMessages[] = 'The upload destination folder does not exist.';
            return false;
        }

        // Determine file name
        $fileName = $this->config['file_name'] ?: $file->getClientFilename();
        if ($this->config['remove_spaces']) {
            $fileName = str_replace(' ', '_', $fileName);
        }

        // Handle no-overwrite
        if (!$this->config['overwrite'] && file_exists($uploadPath . $fileName)) {
            $ext      = pathinfo($fileName, PATHINFO_EXTENSION);
            $base     = pathinfo($fileName, PATHINFO_FILENAME);
            $fileName = $base . '_' . time() . ($ext ? '.' . $ext : '');
        }

        try {
            $file->move($uploadPath, $fileName);
        } catch (\Exception $e) {
            $this->errorMessages[] = 'Could not move the file: ' . $e->getMessage();
            return false;
        }

        // Build CI3-style data array
        $this->fileData = [
            'file_name'          => $fileName,
            'file_type'          => $file->getClientMimeType(),
            'file_path'          => $uploadPath,
            'full_path'          => $uploadPath . $fileName,
            'raw_name'           => pathinfo($fileName, PATHINFO_FILENAME),
            'orig_name'          => $file->getClientFilename(),
            'client_name'        => $file->getClientFilename(),
            'file_ext'           => '.' . $file->getClientExtension(),
            'file_size'          => $file->getSizeByUnit('kb'),
            'is_image'           => $this->isImage($file->getClientMimeType()),
            'image_width'        => 0,
            'image_height'       => 0,
            'image_type'         => '',
            'image_size_str'     => '',
        ];

        return true;
    }

    /**
     * Return error messages as a string (CI3 style).
     */
    public function display_errors(string $open = '<p>', string $close = '</p>'): string
    {
        $out = '';
        foreach ($this->errorMessages as $err) {
            $out .= $open . $err . $close;
        }
        return $out;
    }

    /**
     * Return uploaded file data array (CI3 style).
     */
    public function data(?string $index = null): mixed
    {
        if ($index === null) {
            return $this->fileData;
        }
        return $this->fileData[$index] ?? null;
    }

    // ----------------------------------------------------------------
    // Internal helpers
    // ----------------------------------------------------------------

    protected function isImage(string $mimeType): bool
    {
        return str_starts_with($mimeType, 'image/');
    }
}
