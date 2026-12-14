<?php

namespace App\Libraries;

use Config\Database;

class KycRequest
{
    public const LABELS = array(
        'aadharcard_front_image' => 'Aadhaar front',
        'aadharcard_back_image' => 'Aadhaar back',
        'pancard_image' => 'PAN card',
        'driving_license_image' => 'Driving licence'
    );

    public static function directory()
    {
        return WRITEPATH.'private/kyc_requests/';
    }

    public static function prepareDirectory()
    {
        $directory = self::directory();
        if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory)) {
            throw new \RuntimeException('Document storage unavailable.');
        }
        $guard = $directory.'.htaccess';
        if (!is_file($guard) && !file_put_contents($guard, "Require all denied\n", LOCK_EX)) {
            throw new \RuntimeException('Document protection unavailable.');
        }
    }

    public static function removeFiles($directory, $documents)
    {
        foreach ($documents as $name) {
            $file = $directory.basename($name);
            if (is_file($file) && !@unlink($file)) log_message('error', 'KYC file cleanup failed.');
        }
    }

    private static function now()
    {
        return (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata')))->format('Y-m-d H:i:s');
    }

    private static function lockMember($db, $userId)
    {
        $member = $db->query('SELECT aadharcard_front_image, aadharcard_back_image, pancard_image,
            driving_license_image FROM login_master WHERE id = ? AND is_deleted = 0 FOR UPDATE',
            array($userId))->getRowArray();
        if (!$member) throw new \RuntimeException('Member unavailable.');
        return $member;
    }

    public static function submit($userId, $documents)
    {
        $db = Database::connect();
        $db->transBegin();
        try {
            $member = self::lockMember($db, $userId);
            $pending = $db->table('kyc_requests')->where('user_id', $userId)->where('status', 'pending')
                ->countAllResults();
            if ($pending) throw new \DomainException('A KYC request is already pending review.');
            $db->table('kyc_requests')->insert(array(
                'user_id' => $userId, 'documents' => json_encode($documents, JSON_THROW_ON_ERROR),
                'previous_documents' => json_encode(array_intersect_key($member, $documents), JSON_THROW_ON_ERROR),
                'submitted_at' => self::now()
            ));
            if (!$db->transStatus() || !$db->transCommit()) throw new \RuntimeException('Could not submit KYC.');
        } catch (\Throwable $error) {
            $db->transRollback();
            throw $error;
        }
    }

    public static function details($userId)
    {
        $db = Database::connect();
        $member = $db->table('login_master')->select(array_keys(self::LABELS))->where('id', $userId)
            ->get()->getRowArray();
        $latest = $db->table('kyc_requests')->where('user_id', $userId)->orderBy('id', 'DESC')
            ->get(1)->getRowArray();
        $data = array();
        foreach (self::LABELS as $field => $label) {
            $data[$field] = empty($member[$field]) ? '' : config_item('kyc_pic_big_url').$member[$field];
        }
        $data['status'] = array_filter($data) ? 'Documents on file' : 'Documents needed';
        $data['is_verified'] = false;
        $data['request_status'] = $latest['status'] ?? null;
        $data['request_id'] = $latest ? (int) $latest['id'] : null;
        $data['submitted_at'] = $latest['submitted_at'] ?? null;
        $data['reviewed_at'] = $latest['reviewed_at'] ?? null;
        $data['reason'] = $latest['reason'] ?? null;
        $data['submitted_fields'] = $latest ? array_keys(json_decode($latest['documents'], true)) : array();
        if (!$latest) return $data;

        // Each required image must have been approved and still be the one on file.
        $required = array('aadharcard_front_image', 'aadharcard_back_image', 'pancard_image');
        $approved = $db->table('kyc_requests')->select('documents')->where('user_id', $userId)
            ->where('status', 'approved')->get()->getResultArray();
        $verified = array();
        foreach ($approved as $row) {
            foreach (json_decode($row['documents'], true) as $field => $name) {
                if (($member[$field] ?? null) === $name) $verified[$field] = true;
            }
        }
        $data['is_verified'] = empty(array_diff($required, array_keys($verified)));
        if ($data['is_verified']) $data['status'] = 'Verified';
        if ($latest['status'] === 'pending') $data['status'] = 'Pending';
        if ($latest['status'] === 'rejected') $data['status'] = 'Rejected';
        return $data;
    }

    public static function decide($requestId, $adminId, $decision, $reason)
    {
        $db = Database::connect();
        $activeDirectory = config_item('kyc_pic_big_path');
        $copied = array();
        $db->transBegin();
        try {
            $request = $db->query('SELECT * FROM kyc_requests WHERE id = ? FOR UPDATE',
                array($requestId))->getRowArray();
            if (!$request || $request['status'] !== 'pending') {
                throw new \DomainException('This request is no longer pending.');
            }
            $documents = json_decode($request['documents'], true, 512, JSON_THROW_ON_ERROR);
            if ($decision === 'approved') {
                $member = self::lockMember($db, $request['user_id']);
                $previous = json_decode($request['previous_documents'], true, 512, JSON_THROW_ON_ERROR);
                if (array_intersect_key($member, $documents) !== $previous) {
                    throw new \DomainException('Documents changed after submission. Reject this request and ask the member to resubmit.');
                }
                if (!$activeDirectory || (!is_dir($activeDirectory) && !@mkdir($activeDirectory, 0755, true) && !is_dir($activeDirectory))) {
                    throw new \RuntimeException('Image directory unavailable.');
                }
                foreach ($documents as $field => $name) {
                    $source = self::directory().$name;
                    if (!isset(self::LABELS[$field]) || basename($name) !== $name || !is_file($source)) {
                        throw new \DomainException('A submitted image is unavailable. Ask the member to resubmit.');
                    }
                    $copied[] = $name;
                    if (!copy($source, $activeDirectory.$name) || filesize($source) !== filesize($activeDirectory.$name)) {
                        throw new \RuntimeException('Image transfer failed.');
                    }
                }
                $db->table('login_master')->where('id', $request['user_id'])->update($documents);
            }
            $db->table('kyc_requests')->where('id', $requestId)->where('status', 'pending')->update(array(
                'status' => $decision, 'reason' => $decision === 'rejected' ? $reason : null,
                'reviewed_at' => self::now(), 'reviewed_by' => $adminId
            ));
            if ($db->affectedRows() !== 1 || !$db->transStatus() || !$db->transCommit()) {
                throw new \RuntimeException('KYC decision failed.');
            }
        } catch (\Throwable $error) {
            $db->transRollback();
            self::removeFiles($activeDirectory, $copied);
            throw $error;
        }
        self::removeFiles(self::directory(), $documents);
    }
}
