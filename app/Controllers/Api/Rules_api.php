<?php

namespace App\Controllers\Api;

use App\Controllers\ApiBaseController;
use Config\Database;

class Rules_api extends ApiBaseController
{
    public $requireVersion = false;

    private $categories = array(
        'ethics_conduct' => 'Ethics & Conduct',
        'fees' => 'Fees & Payments',
        'membership' => 'Membership',
        'meetings' => 'Meetings',
        'business' => 'Business Activity',
        'other' => 'Other'
    );

    public function overview_get()
    {
        $category = (string) ($this->input->get('category') ?: 'all');
        $search = trim((string) ($this->input->get('q') ?: ''));
        $page = filter_var($this->input->get('page') ?: 1, FILTER_VALIDATE_INT);
        $perPage = filter_var($this->input->get('per_page') ?: 20, FILTER_VALIDATE_INT);
        if ($category !== 'all' && !isset($this->categories[$category])) {
            return $this->error('Invalid category.');
        }
        if (mb_strlen($search) > 100 || !$page || $page < 1 || !$perPage || $perPage < 1 || $perPage > 50) {
            return $this->error('Use q up to 100 characters, page >= 1 and per_page from 1 to 50.');
        }
        $db = Database::connect();
        $charter = $this->publishedCharter($db);
        if (!$charter) return $this->error('Rules are not published yet.', 404);

        $groups = $this->articles($db, $search)
            ->select('category, COUNT(*) as total', false)->groupBy('category')->get()->getResultArray();
        $counts = array_fill_keys(array_keys($this->categories), 0);
        foreach ($groups as $group) {
            if (isset($counts[$group['category']])) $counts[$group['category']] = (int) $group['total'];
        }
        $tabs = array(array('key' => 'all', 'label' => 'All Articles', 'count' => array_sum($counts)));
        foreach ($this->categories as $key => $label) {
            $tabs[] = array('key' => $key, 'label' => $label, 'count' => $counts[$key]);
        }
        $countQuery = $this->articles($db, $search);
        $listQuery = $this->articles($db, $search);
        if ($category !== 'all') {
            $countQuery->where('category', $category);
            $listQuery->where('category', $category);
        }
        $total = (int) $countQuery->countAllResults();
        $rows = $listQuery->select('id, code, title, category, summary, is_mandatory, is_binding, '
                .'sort_order, updated_at, pdf_name, pdf_size')
            ->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')
            ->limit($perPage, ($page - 1) * $perPage)->get()->getResultArray();
        $items = array();
        foreach ($rows as $row) $items[] = $this->formatArticle($row);

        return $this->ok('Rules fetched.', array(
            'charter' => $this->formatCharter($charter, $db),
            'filters' => array('category' => $category, 'q' => $search),
            'tabs' => $tabs,
            'items' => $items,
            'pagination' => array('page' => (int) $page, 'per_page' => (int) $perPage,
                'total' => $total, 'total_pages' => (int) ceil($total / $perPage),
                'has_more' => $page * $perPage < $total)
        ));
    }

    public function detail_get()
    {
        $id = $this->validId($this->input->get('article_id'));
        if (!$id) return $this->error('Provide a valid article_id.');
        $db = Database::connect();
        if (!$this->publishedCharter($db)) return $this->error('Article not found.', 404);
        $row = $this->articles($db, '')->select('id, code, title, category, summary, content, '
                .'is_mandatory, is_binding, sort_order, updated_at, pdf_name, pdf_size')
            ->where('id', $id)->get()->getRowArray();
        if (!$row) return $this->error('Article not found.', 404);
        $item = $this->formatArticle($row);
        $item['content'] = $row['content'];
        return $this->ok('Article fetched.', $item);
    }

    public function document_get()
    {
        $db = Database::connect();
        if (!$this->publishedCharter($db)) return $this->error('Document not found.', 404);
        $type = (string) ($this->input->get('type') ?: 'article');
        if ($type === 'charter') {
            $row = $db->table('governance_charters')->select('pdf_name, pdf_data')
                ->where('id', 1)->where('published', 1)->get()->getRowArray();
        } elseif ($type === 'article') {
            $id = $this->validId($this->input->get('article_id'));
            if (!$id) return $this->error('Provide a valid article_id.');
            $row = $this->articles($db, '')->select('pdf_name, pdf_data')
                ->where('id', $id)->get()->getRowArray();
        } else {
            return $this->error('type must be article or charter.');
        }
        if (!$row || empty($row['pdf_data'])) return $this->error('Document not found.', 404);
        $filename = preg_replace('/[^A-Za-z0-9._-]/', '_', (string) $row['pdf_name']);
        if (!$filename) $filename = 'rules.pdf';
        return $this->response->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="'.$filename.'"')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Cache-Control', 'private, no-store')->setBody($row['pdf_data']);
    }

    public function acknowledge_post()
    {
        $revision = $this->validId($this->input->post('revision'));
        $accepted = $this->input->post('accepted');
        if (!$revision || !in_array($accepted, array(true, 1, '1'), true)) {
            return $this->error('Send the current revision and accepted=true.');
        }
        $db = Database::connect();
        $db->transBegin();
        $charter = $db->query('SELECT revision FROM governance_charters WHERE id=1 AND published=1 FOR UPDATE')
            ->getRowArray();
        if (!$charter || (int) $charter['revision'] !== $revision) {
            $db->transRollback();
            return $this->error('Rules have changed. Refresh and acknowledge the current revision.', 409);
        }
        $existing = $db->table('governance_acknowledgements')
            ->select('charter_revision, acknowledged_at')
            ->where('user_id', (int) $this->system_user_id)->get()->getRowArray();
        if ($existing && (int) $existing['charter_revision'] === $revision) {
            $db->transCommit();
            return $this->ok('Current rules acknowledged.', array(
                'revision' => $revision, 'status' => 'acknowledged',
                'acknowledged_at' => $existing['acknowledged_at']
            ));
        }
        $time = $this->now();
        $db->query('INSERT INTO governance_acknowledgements (user_id, charter_revision, acknowledged_at) '
            .'VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE charter_revision=VALUES(charter_revision), '
            .'acknowledged_at=VALUES(acknowledged_at)',
            array((int) $this->system_user_id, $revision, $time));
        if (!$db->transStatus()) {
            $db->transRollback();
            return $this->error('Acknowledgement could not be saved.', 500);
        }
        $db->transCommit();
        return $this->ok('Current rules acknowledged.', array(
            'revision' => $revision, 'status' => 'acknowledged', 'acknowledged_at' => $time
        ));
    }

    private function articles($db, $search)
    {
        $query = $db->table('governance_articles')->where('published', 1)->where('is_deleted', 0);
        if ($search !== '') {
            $query->groupStart()->like('code', $search)->orLike('title', $search)
                ->orLike('summary', $search)->orLike('content', $search)->groupEnd();
        }
        return $query;
    }

    private function publishedCharter($db)
    {
        return $db->table('governance_charters')->select('id, title, version_label, intro, '
                .'ratified_on, ratified_by, revision, pdf_name, pdf_size, updated_at')
            ->where('id', 1)->where('published', 1)->get()->getRowArray();
    }

    private function formatCharter($row, $db)
    {
        $ack = $db->table('governance_acknowledgements')->select('charter_revision, acknowledged_at')
            ->where('user_id', (int) $this->system_user_id)->get()->getRowArray();
        $current = $ack && (int) $ack['charter_revision'] === (int) $row['revision'];
        $count = $this->articles($db, '')->countAllResults();
        return array(
            'title' => $row['title'], 'version' => $row['version_label'],
            'intro' => $row['intro'], 'ratified_on' => $row['ratified_on'],
            'ratified_by' => $row['ratified_by'], 'revision' => (int) $row['revision'],
            'updated_at' => $row['updated_at'], 'active_articles' => (int) $count,
            'your_standing' => $current ? 'acknowledged' : 'needs_acknowledgement',
            'acknowledged_at' => $current ? $ack['acknowledged_at'] : null,
            'full_document' => $row['pdf_name'] && $row['pdf_size'] ? array(
                'name' => $row['pdf_name'], 'size_bytes' => (int) $row['pdf_size'],
                'content_type' => 'application/pdf',
                'url' => '/api/rules_api/document?type=charter'
            ) : null
        );
    }

    private function formatArticle($row)
    {
        return array(
            'id' => (int) $row['id'], 'code' => $row['code'], 'title' => $row['title'],
            'category' => $row['category'],
            'category_label' => $this->categories[$row['category']] ?? 'Other',
            'summary' => $row['summary'], 'is_mandatory' => (bool) $row['is_mandatory'],
            'is_binding' => (bool) $row['is_binding'],
            'updated_at' => $row['updated_at'],
            'document' => $row['pdf_name'] && $row['pdf_size'] ? array(
                'name' => $row['pdf_name'], 'size_bytes' => (int) $row['pdf_size'],
                'content_type' => 'application/pdf',
                'url' => '/api/rules_api/document?article_id='.(int) $row['id']
            ) : null
        );
    }

    private function validId($value)
    {
        $id = filter_var($value, FILTER_VALIDATE_INT);
        return $id && $id > 0 ? (int) $id : null;
    }

    private function now()
    {
        return (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata')))->format('Y-m-d H:i:s');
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
