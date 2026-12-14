<?php

namespace App\Controllers\Api;

use App\Controllers\ApiBaseController;
use App\Libraries\MemberCertificate;
use App\Libraries\MemberCertificateLink;
use Config\Database;

class Member_certificates_api extends ApiBaseController
{
    private const FIELDS = 'assigned.id, assigned.month, assigned.year, assigned.issued_on, assigned.expires_on, '
        .'assigned.document_name, assigned.document_size, assigned.document_data IS NOT NULL as has_pdf, '
        .'certificate.id as certificate_id, certificate.title, certificate.description, certificate.image, '
        .'certificate.issuer_name, certificate.category';

    public $requireVersion = false;

    public function get_user_token()
    {
        $segments = $this->request->getUri()->getSegments();
        $action = strtolower((string) end($segments));
        $signedToken = $this->request->getGet('token');
        if (!in_array($action, array('preview', 'download'), true) || $signedToken === null) {
            return parent::get_user_token();
        }

        $assignmentId = $this->validId($this->request->getGet('assignment_id'));
        $userId = $assignmentId ? (new MemberCertificateLink())->userId($assignmentId, $signedToken) : null;
        if (!$userId) {
            $this->sendApiResponse(array('success' => false, 'status' => 401,
                'message' => 'Invalid or expired certificate link.', 'data' => array()), 401);
        }
        $activeUser = Database::connect()->table('login_master')->select('id')
            ->where('id', $userId)->where('status', 1)->where('is_deleted', 0)->get()->getRowArray();
        if (!$activeUser) {
            $this->sendApiResponse(array('success' => false, 'status' => 401,
                'message' => 'Invalid or expired certificate link.', 'data' => array()), 401);
        }
        $this->system_user_id = $userId;
    }

    public function overview_get()
    {
        $page = filter_var($this->input->get('page') ?? 1, FILTER_VALIDATE_INT);
        $perPage = filter_var($this->input->get('per_page') ?? 20, FILTER_VALIDATE_INT);
        $search = $this->input->get('q') ?? '';
        if (!$page || $page < 1 || !$perPage || $perPage < 1 || $perPage > 50
            || !is_string($search) || mb_strlen($search) > 100) {
            return $this->error('Use page >= 1, per_page 1..50, and q up to 100 characters.');
        }
        $category = $this->input->get('category') ?? 'all';
        if (!is_string($category) || ($category !== 'all' && !isset(MemberCertificate::CATEGORIES[$category]))) {
            return $this->error('Use category=all, membership, chapter_accreditation or compliance.');
        }

        $query = $this->visibleCertificates();
        $search = trim($search);
        if ($search !== '') {
            $query->groupStart()->like('certificate.title', $search)
                ->orLike('certificate.description', $search)
                ->orLike('certificate.issuer_name', $search)->groupEnd();
        }
        $counts = (clone $query)->select('certificate.category, COUNT(*) as total', false)
            ->groupBy('certificate.category')->get()->getResultArray();
        $counts = array_map('intval', array_column($counts, 'total', 'category'));
        $all = array_sum($counts);
        $tabs = array(array('key' => 'all', 'label' => 'All', 'count' => $all));
        foreach (MemberCertificate::CATEGORIES as $key => $label) {
            $tabs[] = array('key' => $key, 'label' => $label, 'count' => $counts[$key] ?? 0);
        }

        $total = $category === 'all' ? $all : ($counts[$category] ?? 0);
        $totalPages = (int) ceil($total / $perPage);
        $items = array();
        if ($page <= $totalPages) {
            if ($category !== 'all') $query->where('certificate.category', $category);
            $rows = $query->select(self::FIELDS, false)->orderBy('assigned.created_date', 'DESC')
                ->orderBy('assigned.id', 'DESC')->limit($perPage, ($page - 1) * $perPage)->get()->getResultArray();
            foreach ($rows as $row) $items[] = $this->formatCertificate($row);
        }
        return $this->ok('Certificates fetched.', array(
            'total' => $total, 'items' => $items, 'tabs' => $tabs,
            'pagination' => array('page' => $page, 'per_page' => $perPage,
                'total_pages' => $totalPages, 'has_more' => $page < $totalPages)
        ));
    }

    public function detail_get()
    {
        $id = $this->validId($this->input->get('assignment_id'));
        if (!$id) return $this->error('Provide a valid assignment_id.');
        $row = $this->visibleCertificates()->select(self::FIELDS, false)
            ->where('assigned.id', $id)->get()->getRowArray();
        if (!$row) return $this->error('Certificate not found.', 404);
        return $this->ok('Certificate fetched.', $this->formatCertificate($row, true));
    }

    public function download_get()
    {
        return $this->pdf(true);
    }

    public function preview_get()
    {
        return $this->pdf(false);
    }

    private function pdf($download)
    {
        $id = $this->validId($this->input->get('assignment_id'));
        if (!$id) return $this->error('Provide a valid assignment_id.');
        $row = $this->visibleCertificates()->select('assigned.document_name, assigned.document_data')
            ->where('assigned.id', $id)->get()->getRowArray();
        if (!$row) return $this->error('Certificate assignment not found.', 404);
        if (empty($row['document_data'])) return $this->error('No PDF has been uploaded for this certificate.', 404);
        return MemberCertificate::pdfResponse($this->response, $row['document_data'], $row['document_name'], $download);
    }

    private function visibleCertificates()
    {
        return Database::connect()->table('user_certificate_management as assigned')
            ->join('certificate_management as certificate', 'certificate.id = assigned.certificate_id')
            ->where('assigned.user_id', (int) $this->system_user_id)
            ->where('assigned.status', 1)->where('certificate.status', 1);
    }

    private function formatCertificate($row, $includeDescription = false)
    {
        $description = trim(html_entity_decode(strip_tags((string) $row['description']), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $issued = $row['issued_on'] ?: null;
        $expires = $row['expires_on'] ?: null;
        $hasPdf = (bool) $row['has_pdf'] && (int) $row['document_size'] > 0;
        $document = null;
        if ($hasPdf) {
            $id = (int) $row['id'];
            $signedToken = (new MemberCertificateLink())->create((int) $this->system_user_id, $id);
            $query = '?assignment_id='.$id;
            if ($signedToken) {
                $query .= '&token='.rawurlencode($signedToken);
            }
            $document = array(
                'name' => MemberCertificate::pdfName($row['document_name']),
                'size_bytes' => (int) $row['document_size'], 'mime_type' => 'application/pdf',
                'preview_url' => site_url('api/member_certificates_api/preview').$query,
                'download_url' => site_url('api/member_certificates_api/download').$query
            );
        }
        $today = (new \DateTimeImmutable('today', new \DateTimeZone('Asia/Kolkata')))->format('Y-m-d');
        $item = array(
            'assignment_id' => (int) $row['id'],
            'credential_code' => sprintf('#CERT-%04d', $row['id']),
            'certificate_id' => (int) $row['certificate_id'],
            'title' => $row['title'],
            'category_key' => $row['category'],
            'category' => MemberCertificate::CATEGORIES[$row['category']] ?? null,
            'issuer' => $row['issuer_name'] ?: null,
            'summary' => mb_strlen($description) > 160 ? mb_substr($description, 0, 157).'...' : $description,
            'image_url' => $row['image'] ? base_url('uploads/certificate_image/big/'.rawurlencode(basename($row['image']))) : null,
            'issue_period' => $row['year'] && $row['month'] ? sprintf('%04d-%02d', (int) $row['year'], (int) $row['month']) : null,
            'issued_on' => $issued,
            'expires_on' => $expires,
            'validity' => !$expires ? 'not_specified' : ($expires < $today ? 'expired' : 'active'),
            'document' => $document
        );
        if ($includeDescription) $item['description'] = $description;
        return $item;
    }

    private function validId($value)
    {
        $id = filter_var($value, FILTER_VALIDATE_INT);
        return $id && $id > 0 ? (int) $id : null;
    }

    private function ok($message, $data)
    {
        $this->response->setHeader('Cache-Control', 'private, no-store');
        return $this->response(array('success' => true, 'status' => 200,
            'message' => $message, 'data' => $data), 200);
    }

    private function error($message, $status = 400)
    {
        $this->response->setHeader('Cache-Control', 'private, no-store');
        return $this->response(array('success' => false, 'status' => $status,
            'message' => $message, 'data' => array()), $status);
    }
}
