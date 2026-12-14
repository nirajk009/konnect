<?php

namespace App\Controllers\Admin\company_profiles;

use App\Controllers\AdminBaseController;
use Config\Database;

class Company_profiles_control extends AdminBaseController
{
    public function index_get()
    {
        $this->allowed('list_module');
        $db = Database::connect();
        $search = trim((string) $this->request->getGet('q'));
        $query = $db->table('user_business_management as business')
            ->select('business.id, business.user_id, business.name, business.status, '
                .'business.address, details.entity_type, details.registration_number, '
                .'owner.first_name, owner.last_name, owner.email')
            ->join('company_entity_details as details', 'details.business_id = business.id', 'left')
            ->join('login_master as owner', 'owner.id = business.user_id')
            ->where('business.is_deleted', 0)->where('owner.is_deleted', 0);
        if (!$this->isManager()) $query->where('business.user_id', (int) $this->admin_session['id']);
        if ($search !== '') $query->groupStart()->like('business.name', $search)
            ->orLike('owner.email', $search)->groupEnd();
        $rows = $query->orderBy('business.id', 'DESC')->limit(150)->get()->getResultArray();
        $this->load->view('admin/include/template', array(
            'title' => 'Company Profiles', 'main_content' => 'admin/company_profiles/list',
            'rows' => $rows, 'search' => $search,
            'notice' => $this->session->flashdata('company_notice'),
            'can_add' => !empty($this->business_pages['add_module']),
            'can_edit' => !empty($this->business_pages['edit_module'])
        ));
    }

    public function form_get()
    {
        $id = (int) $this->request->getGet('entity_id');
        $this->allowed($id ? 'edit_module' : 'add_module');
        $db = Database::connect();
        $row = null;
        if ($id) {
            $row = $this->findEntity($db, $id);
            if (!$row) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            if (!$row['entity_type']) {
                $first = $db->table('user_business_management')->select('id')
                    ->where('user_id', (int) $row['user_id'])->where('is_deleted', 0)
                    ->orderBy('id', 'ASC')->get()->getRowArray();
                $row['entity_type'] = (int) $first['id'] === $id ? 'primary' : 'subsidiary';
                if ($row['entity_type'] === 'subsidiary') $row['parent_business_id'] = (int) $first['id'];
            }
        }
        $owners = array();
        if ($this->isManager()) {
            $owners = $db->table('login_master')->select('id, first_name, last_name, email')
                ->where('is_deleted', 0)->where('status', 1)->where('role_type !=', 8)
                ->orderBy('id', 'DESC')->limit(1500)->get()->getResultArray();
        }
        $capRows = $id ? $db->table('company_cap_table')->where('business_id', $id)
            ->orderBy('id', 'ASC')->get()->getResultArray() : array();
        $parentOwner = $row ? (int) $row['user_id'] : (int) $this->request->getGet('owner_user_id');
        $parents = $parentOwner ? $db->table('user_business_management')
            ->select('id, name')->where('user_id', $parentOwner)->where('is_deleted', 0)
            ->orderBy('id', 'ASC')->get()->getResultArray() : array();
        $this->load->view('admin/include/template', array(
            'title' => $id ? 'Edit Company' : 'Add Company',
            'main_content' => 'admin/company_profiles/form', 'row' => $row,
            'owners' => $owners, 'parents' => $parents, 'cap_rows' => $capRows,
            'notice' => $this->session->flashdata('company_notice'),
            'can_edit' => !empty($this->business_pages['edit_module'])
        ));
    }

    public function save_post()
    {
        $id = (int) $this->request->getPost('entity_id');
        $this->allowed($id ? 'edit_module' : 'add_module');
        $db = Database::connect();
        $old = $id ? $this->findEntity($db, $id) : null;
        if ($id && !$old) return $this->back('Company not found.');
        $ownerId = $old ? (int) $old['user_id'] : (int) $this->request->getPost('owner_user_id');
        if (!$this->isManager()) $ownerId = (int) $this->admin_session['id'];
        $owner = $db->table('login_master')->select('id')->where('id', $ownerId)
            ->where('is_deleted', 0)->get()->getRowArray();
        if (!$owner) return $this->back('Choose a valid owner.', $id);
        $name = trim((string) $this->request->getPost('name'));
        $address = trim((string) $this->request->getPost('registered_office'));
        $type = trim((string) $this->request->getPost('entity_type'));
        $email = trim((string) $this->request->getPost('office_email'));
        $phone = trim((string) $this->request->getPost('direct_phone'));
        $parentId = (int) $this->request->getPost('parent_entity_id');
        if ($name === '' || mb_strlen($name) > 255 || mb_strlen($address) > 3000
            || !in_array($type, array('primary', 'subsidiary'), true)
            || mb_strlen($phone) > 50
            || ($email !== '' && (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190))) {
            return $this->back('Check company name, type, address, email and phone.', $id);
        }
        if ($type === 'subsidiary') {
            $parent = $db->table('user_business_management')->select('id')
                ->where('id', $parentId)->where('user_id', $ownerId)->where('is_deleted', 0)
                ->get()->getRowArray();
            if (!$parent || $parentId === $id) return $this->back('Choose a primary company owned by this member.', $id);
        } else {
            $parentId = 0;
            $first = $db->table('user_business_management')->select('id')
                ->where('user_id', $ownerId)->where('is_deleted', 0)
                ->orderBy('id', 'ASC')->get()->getRowArray();
            if ($first && (!$id || (int) $first['id'] !== $id)) {
                return $this->back('This owner already has a primary company. Choose subsidiary.', $id);
            }
        }
        if (!$id && $db->table('user_business_management')->where('user_id', $ownerId)
            ->where('is_deleted', 0)->countAllResults() >= 2) {
            return $this->back('The current business module allows up to two companies.');
        }
        $details = array('entity_type' => $type,
            'parent_business_id' => $parentId ?: null, 'office_email' => $email ?: null);
        $limits = array(
            'registration_number' => 100, 'sector_label' => 150, 'institutional_tier' => 150,
            'tax_id' => 150, 'jurisdiction' => 150, 'vehicle_class' => 150,
            'executive_name' => 150, 'executive_title' => 150, 'executive_chapter' => 150,
            'executive_bio' => 3000, 'executive_photo' => 255, 'fiduciary_role' => 150
        );
        foreach ($limits as $field => $limit) {
            $value = trim((string) $this->request->getPost($field));
            if (mb_strlen($value) > $limit) return $this->back($field.' is too long.', $id);
            $details[$field] = $value ?: null;
        }
        if ($details['executive_photo']
            && (!filter_var($details['executive_photo'], FILTER_VALIDATE_URL)
                || parse_url($details['executive_photo'], PHP_URL_SCHEME) !== 'https')) {
            return $this->back('Executive photo must be an HTTPS URL.', $id);
        }
        $now = $this->now();
        $db->transBegin();
        if ($old) {
            $db->table('user_business_management')->where('id', $id)->update(array(
                'name' => $name, 'address' => $address ?: null, 'mobile_number' => $phone ?: null,
                'modified_date' => $now, 'modified_by' => (int) $this->admin_session['id']
            ));
        } else {
            $db->table('user_business_management')->insert(array(
                'user_id' => $ownerId, 'name' => $name, 'address' => $address ?: null,
                'mobile_number' => $phone ?: null, 'status' => 1, 'is_deleted' => 0,
                'created_date' => $now, 'created_by' => (int) $this->admin_session['id'],
                'modified_date' => $now, 'modified_by' => (int) $this->admin_session['id']
            ));
            $id = (int) $db->insertID();
        }
        $details['business_id'] = $id;
        $details['updated_at'] = $now;
        $details['updated_by'] = (int) $this->admin_session['id'];
        if ($old && $old['business_id']) $db->table('company_entity_details')->where('business_id', $id)->update($details);
        else $db->table('company_entity_details')->insert($details);
        if (!$db->transStatus()) {
            $db->transRollback();
            return $this->back('Company could not be saved.', $id);
        }
        $db->transCommit();
        return $this->back('Company saved.', $id);
    }

    public function save_cap_post()
    {
        $this->allowed('edit_module');
        $db = Database::connect();
        $businessId = (int) $this->request->getPost('entity_id');
        if (!$this->findEntity($db, $businessId)) return $this->back('Company not found.');
        $holder = trim((string) $this->request->getPost('holder_name'));
        $class = trim((string) $this->request->getPost('share_class'));
        $percent = $this->request->getPost('ownership_percent');
        if ($holder === '' || mb_strlen($holder) > 150 || mb_strlen($class) > 100
            || ($percent !== '' && (!is_numeric($percent) || (float) $percent < 0 || (float) $percent > 100))) {
            return $this->back('Check holder, share class and percentage.', $businessId);
        }
        if ($percent !== '') {
            $total = $db->table('company_cap_table')->selectSum('ownership_percent')
                ->where('business_id', $businessId)->get()->getRowArray();
            if ((float) ($total['ownership_percent'] ?? 0) + (float) $percent > 100) {
                return $this->back('Ownership percentages cannot exceed 100% in total.', $businessId);
            }
        }
        $db->table('company_cap_table')->insert(array(
            'business_id' => $businessId, 'holder_name' => $holder,
            'share_class' => $class ?: null,
            'ownership_percent' => $percent === '' ? null : (float) $percent,
            'updated_at' => $this->now(), 'updated_by' => (int) $this->admin_session['id']
        ));
        return $this->back('Cap table row saved.', $businessId);
    }

    public function delete_cap_post()
    {
        $this->allowed('edit_module');
        $db = Database::connect();
        $businessId = (int) $this->request->getPost('entity_id');
        if (!$this->findEntity($db, $businessId)) return $this->back('Company not found.');
        $db->table('company_cap_table')->where('business_id', $businessId)
            ->where('id', (int) $this->request->getPost('row_id'))->delete();
        return $this->back('Cap table row removed.', $businessId);
    }

    private function findEntity($db, $id)
    {
        $query = $db->table('user_business_management as business')
            ->select('business.*, details.*')
            ->join('company_entity_details as details', 'details.business_id = business.id', 'left')
            ->where('business.id', $id)->where('business.is_deleted', 0);
        if (!$this->isManager()) $query->where('business.user_id', (int) $this->admin_session['id']);
        return $query->get()->getRowArray();
    }

    private function isManager()
    {
        return in_array((int) ($this->admin_session['role_type'] ?? 0), array(1, 2), true);
    }

    private function allowed($right)
    {
        if (empty($this->admin_session['id']) || empty($this->business_pages[$right])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }

    private function now()
    {
        return (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata')))->format('Y-m-d H:i:s');
    }

    private function back($message, $id = 0)
    {
        $this->session->set_flashdata('company_notice', $message);
        return redirect()->to(site_url('admin/company_profiles'.($id ? '/form?entity_id='.$id : '')));
    }
}
