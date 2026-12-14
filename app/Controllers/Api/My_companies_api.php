<?php

namespace App\Controllers\Api;

use App\Controllers\ApiBaseController;
use App\Libraries\MemberImage;
use Config\Database;

class My_companies_api extends ApiBaseController
{
    public $requireVersion = false;

    public function overview_get()
    {
        $db = Database::connect();
        $rows = $db->table('user_business_management as business')
            ->select('business.id, business.name, business.description, business.address, '
                .'business.contact_person, business.mobile_number, business.website, business.category_id, '
                .'business.status, business.main_photo, business.created_date, business.modified_date, '
                .'category.name as category_name, details.*')
            ->join('category_management as category', 'category.id = business.category_id', 'left')
            ->join('company_entity_details as details', 'details.business_id = business.id', 'left')
            ->where('business.user_id', (int) $this->system_user_id)
            ->where('business.is_deleted', 0)->orderBy('business.id', 'ASC')->get()->getResultArray();

        $items = array();
        $firstId = $rows ? (int) $rows[0]['id'] : 0;
        foreach ($rows as $row) $items[] = $this->formatEntity($row, $firstId, count($rows));
        usort($items, function ($a, $b) {
            if ($a['entity_type'] === $b['entity_type']) return $a['id'] <=> $b['id'];
            return $a['entity_type'] === 'primary' ? -1 : 1;
        });

        $teamCount = (int) $db->table('company_team_members')
            ->where('owner_user_id', (int) $this->system_user_id)
            ->where('status', 'active')->countAllResults() + 1;
        $executive = null;
        foreach ($items as $item) {
            if ($item['entity_type'] === 'primary') {
                $executive = $item['executive'];
                break;
            }
        }
        return $this->ok('Companies fetched.', array(
            'entities' => $items, 'total' => count($items),
            'entity_limit' => 2, 'can_add_entity' => count($items) < 2,
            'team' => array('team_id' => (int) $this->system_user_id, 'active_members' => $teamCount,
                'url' => '/api/team_api/members'),
            'executive' => $executive,
            'records_package_url' => '/api/my_companies_api/download'
        ));
    }

    public function detail_get()
    {
        $id = $this->positiveId($this->input->get('entity_id'));
        if (!$id) return $this->error('Provide a valid entity_id.');
        $db = Database::connect();
        $row = $this->ownedEntity($db, $id);
        if (!$row) return $this->error('Company not found.', 404);
        $first = $db->table('user_business_management')->select('MIN(id) AS id, COUNT(*) AS total')
            ->where('user_id', (int) $this->system_user_id)->where('is_deleted', 0)
            ->get()->getRowArray();
        $item = $this->formatEntity($row, (int) $first['id'], (int) $first['total']);
        $item['cap_table'] = $this->capRows($db, $id);
        return $this->ok('Company fetched.', $item);
    }

    public function cap_table_get()
    {
        $id = $this->positiveId($this->input->get('entity_id'));
        if (!$id) return $this->error('Provide a valid entity_id.');
        $db = Database::connect();
        if (!$this->ownedEntity($db, $id)) return $this->error('Company not found.', 404);
        return $this->ok('Cap table fetched.', array(
            'entity_id' => $id, 'items' => $this->capRows($db, $id),
            'note' => 'These are manually entered ownership records, not verified filings.'
        ));
    }

    public function delete_post()
    {
        $id = $this->positiveId($this->input->post('entity_id'));
        if (!$id) return $this->error('Provide a valid entity_id.');
        $owner = (int) $this->system_user_id;
        $db = Database::connect();
        $db->transBegin();
        try {
            $db->query('SELECT id FROM login_master WHERE id = ? FOR UPDATE', array($owner));
            $rows = $db->query('SELECT id FROM user_business_management
                WHERE user_id = ? AND is_deleted = 0 ORDER BY id FOR UPDATE', array($owner))->getResultArray();
            $row = $this->ownedEntity($db, $id);
            if (!$row) {
                $db->transRollback();
                return $this->error('Company not found.', 404);
            }
            $item = $this->formatEntity($row, (int) $rows[0]['id'], count($rows));
            if (!$item['can_delete']) {
                $db->transRollback();
                return $this->error('Remove the subsidiaries before deleting the primary company.', 409);
            }
            $db->table('user_business_management')->where('user_id', $owner)->where('id', $id)
                ->where('is_deleted', 0)->update(array(
                    'is_deleted' => 1, 'status' => 0, 'deleted_by' => $owner, 'deleted_at' => $this->now()
                ));
            if ($db->affectedRows() !== 1 || !$db->transStatus() || !$db->transCommit()) {
                throw new \RuntimeException('Delete failed.');
            }
        } catch (\Throwable $error) {
            $db->transRollback();
            return $this->error('Company could not be deleted.', 500);
        }
        return $this->ok('Company deleted.', array('entity_id' => $id, 'remaining' => count($rows) - 1));
    }

    public function save_post()
    {
        $db = Database::connect();
        $idInput = $this->input->post('entity_id');
        $id = $idInput === null || $idInput === '' ? 0 : $this->positiveId($idInput);
        if ($id === null) return $this->error('Provide a valid entity_id.');
        $old = $id ? $this->ownedEntity($db, $id) : null;
        if ($id && !$old) return $this->error('Company not found.', 404);

        $name = trim((string) $this->input->post('name'));
        $first = $db->table('user_business_management')->select('id')
            ->where('user_id', (int) $this->system_user_id)->where('is_deleted', 0)
            ->orderBy('id', 'ASC')->get()->getRowArray();
        $firstId = (int) ($first['id'] ?? 0);
        $type = trim((string) ($this->input->post('entity_type') ?: ($old['entity_type'] ?? null)
            ?: ($firstId && $id !== $firstId ? 'subsidiary' : 'primary')));
        $address = trim((string) $this->input->post('registered_office'));
        $email = trim((string) $this->input->post('office_email'));
        $phone = trim((string) $this->input->post('direct_phone'));
        $parentInput = $this->input->post('parent_entity_id');
        $parent = $this->positiveId($parentInput ?? $old['parent_business_id'] ?? $firstId);
        if ($name === '' || (!$id && $address === '') || mb_strlen($name) > 255 || mb_strlen($address) > 3000
            || mb_strlen($phone) > 50
            || !in_array($type, array('primary', 'subsidiary'), true)
            || ($email !== '' && (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190))) {
            return $this->error('Check name, entity_type, registered_office, office_email and direct_phone.');
        }
        $businessFields = array('name' => $name, 'address' => $address ?: null);
        if (!$id || $this->input->post('direct_phone') !== null) $businessFields['mobile_number'] = $phone ?: null;
        $detailFields = array('entity_type' => $type, 'parent_business_id' => null);
        if (!$id || $this->input->post('office_email') !== null) $detailFields['office_email'] = $email ?: null;
        $limits = array(
            'registration_number' => 100, 'sector_label' => 150, 'institutional_tier' => 150,
            'tax_id' => 150, 'jurisdiction' => 150, 'vehicle_class' => 150,
            'executive_name' => 150, 'executive_title' => 150, 'executive_chapter' => 150,
            'fiduciary_role' => 150, 'executive_bio' => 3000, 'executive_photo' => 255
        );
        foreach ($limits as $field => $limit) {
            $input = $this->input->post($field);
            if ($input === null) continue;
            if (!is_scalar($input)) return $this->error('Check '.$field.'.');
            $value = trim((string) $input);
            if (mb_strlen($value) > $limit) return $this->error($field.' is too long.');
            $detailFields[$field] = $value ?: null;
        }
        if (!empty($detailFields['executive_photo'])
            && (!filter_var($detailFields['executive_photo'], FILTER_VALIDATE_URL)
                || parse_url($detailFields['executive_photo'], PHP_URL_SCHEME) !== 'https')) {
            return $this->error('executive_photo must be an HTTPS URL.');
        }
        if ($type === 'subsidiary') {
            if (!$parent || $parent === $id || $parent !== $firstId) {
                return $this->error('Choose one of your own companies as parent_entity_id.');
            }
            $detailFields['parent_business_id'] = $parent;
        } else {
            if ($id && $firstId !== $id) {
                return $this->error('Only the first company can be primary.');
            }
            $anotherPrimary = $db->table('company_entity_details as details')
                ->join('user_business_management as business', 'business.id = details.business_id')
                ->where('business.user_id', (int) $this->system_user_id)
                ->where('business.is_deleted', 0)->where('details.entity_type', 'primary');
            if ($id) $anotherPrimary->where('business.id !=', $id);
            if ($anotherPrimary->countAllResults() > 0) return $this->error('A primary company already exists.');
        }
        $db->transBegin();
        $db->query('SELECT id FROM login_master WHERE id = ? FOR UPDATE', array((int) $this->system_user_id));
        if ($id && !$this->ownedEntity($db, $id)) {
            $db->transRollback();
            return $this->error('Company not found.', 404);
        }
        if ($type === 'subsidiary' && !$this->ownedEntity($db, $parent)) {
            $db->transRollback();
            return $this->error('Reload your companies and choose a primary company.', 409);
        }
        if (!$id) {
            $count = $db->table('user_business_management')->where('user_id', (int) $this->system_user_id)
                ->where('is_deleted', 0)->countAllResults();
            if ($count >= 2 || ($count === 0 && $type !== 'primary') || ($count > 0 && $type === 'primary')) {
                $db->transRollback();
                if ($count >= 2) return $this->error('The current business module allows up to two companies.', 409);
                return $this->error($count === 0 ? 'Create a primary company first.' : 'Create a subsidiary for the second company.');
            }
        }
        $directory = $this->config->item('business_pic_big_path');
        $logo = null;
        $now = $this->now();
        try {
            $logo = MemberImage::save($this->request->getFile('logo'), $this->input->post('logo_base64'), $directory, 'company_logo_');
            if ($logo) $businessFields['main_photo'] = $logo;
            if ($id) {
                $businessFields['modified_date'] = $now;
                $businessFields['modified_by'] = (int) $this->system_user_id;
                $db->table('user_business_management')->where('id', $id)->update($businessFields);
            } else {
                $businessFields += array('user_id' => (int) $this->system_user_id,
                    'status' => 1, 'is_deleted' => 0, 'created_date' => $now,
                    'created_by' => (int) $this->system_user_id,
                    'modified_date' => $now, 'modified_by' => (int) $this->system_user_id);
                $db->table('user_business_management')->insert($businessFields);
                $id = (int) $db->insertID();
            }
            $detailFields['business_id'] = $id;
            $detailFields['updated_at'] = $now;
            $detailFields['updated_by'] = (int) $this->system_user_id;
            $exists = $db->table('company_entity_details')->where('business_id', $id)->countAllResults();
            if ($exists) $db->table('company_entity_details')->where('business_id', $id)->update($detailFields);
            else $db->table('company_entity_details')->insert($detailFields);
            if (!$db->transStatus() || !$db->transCommit()) throw new \RuntimeException('Company save failed.');
        } catch (\Throwable $error) {
            $db->transRollback();
            if ($logo) unlink($directory.$logo);
            if ($error instanceof \InvalidArgumentException) return $this->error($error->getMessage());
            return $this->error('Company could not be saved.', 500);
        }
        return $this->ok('Company saved.', array('entity_id' => $id, 'entity_type' => $type,
            'logo_url' => $this->logoUrl($logo ?: ($old['main_photo'] ?? null))));
    }

    public function download_get()
    {
        $db = Database::connect();
        $businesses = $db->table('user_business_management')->select('id')
            ->where('user_id', (int) $this->system_user_id)->where('is_deleted', 0)
            ->orderBy('id', 'ASC')->get()->getResultArray();
        $entities = array();
        $firstId = $businesses ? (int) $businesses[0]['id'] : 0;
        foreach ($businesses as $business) {
            $row = $this->ownedEntity($db, (int) $business['id']);
            $item = $this->formatEntity($row, $firstId, count($businesses));
            $item['cap_table'] = $this->capRows($db, (int) $business['id']);
            $entities[] = $item;
        }
        $file = tempnam(sys_get_temp_dir(), 'company_records_');
        if ($file === false) return $this->error('Export could not be created.', 500);
        $zip = new \ZipArchive();
        if ($zip->open($file, \ZipArchive::OVERWRITE) !== true) {
            unlink($file);
            return $this->error('Export could not be created.', 500);
        }
        $zip->addFromString('company-records.json', json_encode(array(
            'generated_at' => $this->now(), 'entities' => $entities,
            'note' => 'Self-entered company records. This archive contains no official filings or verification.'
        ), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        $zip->close();
        $bytes = file_get_contents($file);
        unlink($file);
        return $this->response->setHeader('Content-Type', 'application/zip')
            ->setHeader('Content-Disposition', 'attachment; filename="my-companies-records.zip"')
            ->setHeader('Cache-Control', 'private, no-store')->setBody($bytes);
    }

    private function ownedEntity($db, $id)
    {
        return $db->table('user_business_management as business')
            ->select('business.id, business.name, business.description, business.address, '
                .'business.contact_person, business.mobile_number, business.website, business.category_id, '
                .'business.status, business.main_photo, business.created_date, business.modified_date, '
                .'category.name as category_name, details.*')
            ->join('category_management as category', 'category.id = business.category_id', 'left')
            ->join('company_entity_details as details', 'details.business_id = business.id', 'left')
            ->where('business.id', $id)->where('business.user_id', (int) $this->system_user_id)
            ->where('business.is_deleted', 0)->get()->getRowArray();
    }

    private function formatEntity($row, $firstId, $total)
    {
        $type = $row['entity_type'] ?: ((int) $row['id'] === $firstId ? 'primary' : 'subsidiary');
        $executive = null;
        if ($row['executive_name']) {
            $executive = array(
                'name' => $row['executive_name'], 'title' => $row['executive_title'],
                'chapter' => $row['executive_chapter'], 'bio' => $row['executive_bio'],
                'photo_url' => $row['executive_photo'], 'fiduciary_role' => $row['fiduciary_role'],
                'kyc_status' => 'not_verified'
            );
        }
        return array(
            'id' => (int) $row['id'], 'name' => $row['name'], 'entity_type' => $type,
            'can_delete' => $total === 1 || ($type === 'subsidiary' && (int) $row['id'] !== $firstId),
            'logo_url' => $this->logoUrl($row['main_photo']),
            'parent_entity_id' => $row['parent_business_id'] ? (int) $row['parent_business_id'] : null,
            'record_status' => (int) $row['status'] === 1 ? 'active' : 'inactive',
            'registration_number' => $row['registration_number'],
            'sector' => $row['sector_label'] ?: $row['category_name'],
            'institutional_tier' => $row['institutional_tier'],
            'registered_office' => $row['address'], 'office_email' => $row['office_email'],
            'direct_phone' => $row['mobile_number'], 'tax_id' => $row['tax_id'],
            'jurisdiction' => $row['jurisdiction'], 'vehicle_class' => $row['vehicle_class'],
            'website' => $row['website'], 'executive' => $executive,
            'team_id' => (int) $this->system_user_id,
            'cap_table_url' => '/api/my_companies_api/cap_table?entity_id='.(int) $row['id'],
            'created_at' => $row['created_date'], 'updated_at' => $row['updated_at'] ?: $row['modified_date'],
            'verification' => 'not_verified'
        );
    }

    private function logoUrl($name)
    {
        return $name ? $this->config->item('business_pic_big_url').rawurlencode(basename($name)) : null;
    }

    private function capRows($db, $id)
    {
        $rows = $db->table('company_cap_table')->select('id, holder_name, share_class, ownership_percent')
            ->where('business_id', $id)->orderBy('id', 'ASC')->get()->getResultArray();
        foreach ($rows as &$row) {
            $row['id'] = (int) $row['id'];
            $row['ownership_percent'] = $row['ownership_percent'] === null ? null : (float) $row['ownership_percent'];
        }
        return $rows;
    }

    private function positiveId($value)
    {
        if ($value === null || $value === '') return null;
        $id = filter_var($value, FILTER_VALIDATE_INT);
        return $id && $id > 0 ? (int) $id : null;
    }

    private function now()
    {
        return (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata')))->format('Y-m-d H:i:s');
    }

    private function ok($message, $data)
    {
        return $this->response(array('success' => true, 'status' => 200,
            'message' => $message, 'data' => $data), 200);
    }

    private function error($message, $status = 400)
    {
        return $this->response(array('success' => false, 'status' => $status,
            'message' => $message, 'data' => array()), $status);
    }
}
