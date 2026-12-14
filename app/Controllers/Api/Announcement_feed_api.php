<?php

namespace App\Controllers\Api;

use App\Controllers\ApiBaseController;
use Config\Database;

class Announcement_feed_api extends ApiBaseController
{
    public $requireVersion = false;

    private $categories = array(
        'general' => 'General',
        'chapter_updates' => 'Chapter Updates',
        'compliance' => 'Compliance',
        'events' => 'Events',
        'directives' => 'Directives',
        'other' => 'Other'
    );

    public function list_get()
    {
        $scope = strtolower(trim((string) ($this->input->get('scope') ?: 'current')));
        $category = strtolower(trim((string) ($this->input->get('category') ?: 'all')));
        $search = trim((string) ($this->input->get('q') ?: ''));
        $page = filter_var($this->input->get('page') ?: 1, FILTER_VALIDATE_INT);
        $perPage = filter_var($this->input->get('per_page') ?: 20, FILTER_VALIDATE_INT);
        if (!in_array($scope, array('current', 'archive'), true)) return $this->error('scope must be current or archive.');
        if ($category !== 'all' && !isset($this->categories[$category])) return $this->error('Invalid category.');
        if (mb_strlen($search) > 100) return $this->error('Search must be at most 100 characters.');
        if (!$page || $page < 1 || !$perPage || $perPage < 1 || $perPage > 100) {
            return $this->error('page and per_page must be positive; per_page may be at most 100.');
        }

        $userId = (int) $this->system_user_id;
        $counts = array_fill_keys(array_keys($this->categories), 0);
        $allCount = 0;
        $unread = 0;
        $groups = $this->visibleQuery($scope, $search)
            ->join('announcement_read_receipts as r', 'r.announcement_id = a.id AND r.user_id = '.$userId, 'left')
            ->select('a.feed_category, COUNT(*) AS total, SUM(CASE WHEN r.read_at IS NULL THEN 1 ELSE 0 END) AS unread', false)
            ->groupBy('a.feed_category')->get()->getResultArray();
        foreach ($groups as $group) {
            if (isset($counts[$group['feed_category']])) $counts[$group['feed_category']] = (int) $group['total'];
            $allCount += (int) $group['total'];
            $unread += (int) $group['unread'];
        }
        $tabs = array(array('key' => 'all', 'label' => 'All', 'count' => $allCount));
        foreach ($this->categories as $key => $label) {
            $tabs[] = array('key' => $key, 'label' => $label, 'count' => $counts[$key]);
        }

        $featured = null;
        if ($scope === 'current') {
            $query = $this->detailQuery($scope, $search)->where('a.is_pinned', 1);
            if ($category !== 'all') $query->where('a.feed_category', $category);
            $featured = $query->orderBy('a.created_date', 'DESC')->orderBy('a.id', 'DESC')->get(1)->getRowArray();
        }

        $countQuery = $this->visibleQuery($scope, $search);
        $itemsQuery = $this->detailQuery($scope, $search);
        if ($category !== 'all') {
            $countQuery->where('a.feed_category', $category);
            $itemsQuery->where('a.feed_category', $category);
        }
        if ($featured) {
            $countQuery->where('a.id !=', $featured['id']);
            $itemsQuery->where('a.id !=', $featured['id']);
        }
        $total = $countQuery->countAllResults();
        $rows = $itemsQuery->orderBy('a.created_date', 'DESC')->orderBy('a.id', 'DESC')
            ->limit($perPage, ($page - 1) * $perPage)->get()->getResultArray();
        $items = array();
        foreach ($rows as $row) $items[] = $this->formatItem($row);

        $archiveCount = $this->visibleQuery('archive', '')->countAllResults();
        return $this->ok('Announcements fetched.', array(
            'filters' => array('scope' => $scope, 'category' => $category, 'q' => $search),
            'tabs' => $tabs, 'unread_count' => $unread, 'archive_count' => $archiveCount,
            'pinned' => $page === 1 && $featured ? $this->formatItem($featured) : null,
            'items' => $items,
            'pagination' => array('page' => $page, 'per_page' => $perPage, 'total' => $total,
                'total_pages' => (int) ceil($total / $perPage), 'has_more' => $page * $perPage < $total),
            'support' => array('label' => 'Contact support', 'url' => base_url('contact-us'))
        ));
    }

    public function detail_get()
    {
        $id = $this->validId($this->input->get('id'));
        if (!$id) return $this->error('Provide a valid announcement id.');
        $row = $this->detailQuery(null, '')->where('a.id', $id)->get()->getRowArray();
        if (!$row) return $this->error('Announcement not found.', 404);
        $this->markRead($id);
        $row['read_at'] = $this->readAt($id);
        return $this->ok('Announcement fetched.', $this->formatItem($row, true));
    }

    public function mark_read_post()
    {
        $id = $this->validId($this->input->post('id'));
        if (!$id) return $this->error('Provide a valid announcement id.');
        if (!$this->visibleQuery(null, '')->where('a.id', $id)->countAllResults()) {
            return $this->error('Announcement not found.', 404);
        }
        $this->markRead($id);
        return $this->ok('Announcement marked as read.', array('id' => $id, 'read_at' => $this->readAt($id)));
    }

    public function mark_all_read_post()
    {
        $scope = strtolower(trim((string) ($this->input->post('scope') ?: 'current')));
        if (!in_array($scope, array('current', 'archive'), true)) return $this->error('scope must be current or archive.');
        $db = Database::connect();
        $db->query('INSERT IGNORE INTO announcement_read_receipts (announcement_id, user_id, read_at) '
            .'SELECT id, ?, ? FROM announcement_management WHERE status = 1 AND is_deleted = 0 AND is_archived = ?',
            array((int) $this->system_user_id, $this->now(), $scope === 'archive' ? 1 : 0));
        return $this->ok('Announcements marked as read.', array('scope' => $scope, 'updated' => $db->affectedRows()));
    }

    public function attachment_get()
    {
        $id = $this->validId($this->input->get('id'));
        if (!$id) return $this->error('Provide a valid announcement id.');
        $row = Database::connect()->table('announcement_management')
            ->select('attachment_name, attachment_data')->where('id', $id)
            ->where('status', 1)->where('is_deleted', 0)->get()->getRowArray();
        if (!$row || empty($row['attachment_data'])) return $this->error('Attachment not found.', 404);
        $filename = preg_replace('/[^A-Za-z0-9._-]/', '_', (string) $row['attachment_name']);
        if (!$filename) $filename = 'announcement.pdf';
        return $this->response->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="'.$filename.'"')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Cache-Control', 'private, no-store')->setBody($row['attachment_data']);
    }

    public function directives_get()
    {
        $page = $this->validId($this->input->get('page') ?: 1);
        $perPage = $this->validId($this->input->get('per_page') ?: 20);
        if (!$page || !$perPage || $perPage > 50) return $this->error('Use page >= 1 and per_page from 1 to 50.');
        $query = $this->detailQuery(null, '')->where('a.feed_category', 'directives');
        $rows = $query->orderBy('a.created_date', 'DESC')->orderBy('a.id', 'DESC')
            ->limit($perPage, ($page - 1) * $perPage)->get()->getResultArray();
        $items = array();
        foreach ($rows as $row) $items[] = $this->formatItem($row);
        $total = $this->visibleQuery(null, '')->where('a.feed_category', 'directives')->countAllResults();
        return $this->ok('Directives fetched.', array('items' => $items,
            'pagination' => array('page' => $page, 'per_page' => $perPage, 'total' => (int) $total,
                'total_pages' => (int) ceil($total / $perPage), 'has_more' => $page * $perPage < $total)));
    }

    public function directive_pdf_get()
    {
        $id = $this->validId($this->input->get('id'));
        if (!$id) return $this->error('Provide a valid directive id.');
        $exists = Database::connect()->table('announcement_management')
            ->where('id', $id)->where('feed_category', 'directives')
            ->where('status', 1)->where('is_deleted', 0)->countAllResults();
        if (!$exists) return $this->error('Directive not found.', 404);
        return $this->attachment_get();
    }

    private function visibleQuery($scope, $search)
    {
        $query = Database::connect()->table('announcement_management as a')
            ->join('login_master as author', 'author.id = a.user_id', 'left')
            ->where('a.status', 1)->where('a.is_deleted', 0);
        if ($scope !== null) $query->where('a.is_archived', $scope === 'archive' ? 1 : 0);
        if ($search !== '') {
            $query->groupStart()->like('a.title', $search)->orLike('a.description', $search)
                ->orLike('a.publisher_label', $search)->orLike('author.first_name', $search)
                ->orLike('author.last_name', $search)->groupEnd();
        }
        return $query;
    }

    private function detailQuery($scope, $search)
    {
        $userId = (int) $this->system_user_id;
        return $this->visibleQuery($scope, $search)
            ->join('announcement_read_receipts as r', 'r.announcement_id = a.id AND r.user_id = '.$userId, 'left')
            ->select('a.id, a.title, a.description, a.image, a.created_date, a.feed_category, a.is_pinned, a.is_archived, '
                .'a.publisher_label, a.location_label, a.audience_label, a.attachment_name, a.attachment_size, '
                .'author.first_name, author.last_name, r.read_at');
    }

    private function formatItem($row, $full = false)
    {
        $description = trim(html_entity_decode(strip_tags((string) $row['description']), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $description = str_replace(array("\r\n", "\r"), "\n", $description);
        $summary = trim(preg_replace('/\s+/u', ' ', $description));
        $words = $summary === '' ? 0 : count(preg_split('/\s+/u', $summary));
        $author = trim(($row['first_name'] ?: '').' '.($row['last_name'] ?: ''));
        $item = array(
            'id' => (int) $row['id'], 'title' => $row['title'],
            'category' => $row['feed_category'], 'category_label' => $this->categories[$row['feed_category']] ?? 'Other',
            'publisher' => $row['publisher_label'] ?: ($author ?: 'Konnect Partner'),
            'excerpt' => mb_strlen($summary) > 180 ? mb_substr($summary, 0, 177).'...' : $summary,
            'image_url' => $row['image'] ? base_url('uploads/announcement_image/big/'.rawurlencode(basename($row['image']))) : null,
            'location' => $row['location_label'] ?: null, 'audience' => $row['audience_label'] ?: null,
            'is_pinned' => (bool) $row['is_pinned'], 'is_archived' => (bool) $row['is_archived'],
            'is_read' => !empty($row['read_at']), 'read_at' => $row['read_at'],
            'created_at' => $row['created_date'], 'reading_minutes' => max(1, (int) ceil($words / 200)),
            'attachment' => !empty($row['attachment_name']) && !empty($row['attachment_size']) ? array(
                'name' => $row['attachment_name'], 'size_bytes' => (int) $row['attachment_size'],
                'content_type' => 'application/pdf', 'url' => '/api/announcement_feed_api/attachment?id='.(int) $row['id']
            ) : null,
            'attachment_url' => !empty($row['attachment_name']) && !empty($row['attachment_size'])
                ? ($row['feed_category'] === 'directives'
                    ? '/api/directive_api/pdf?id='.(int) $row['id']
                    : '/api/announcement_feed_api/attachment?id='.(int) $row['id']) : null
        );
        if ($full) $item['description'] = $description;
        return $item;
    }

    private function markRead($id)
    {
        Database::connect()->query('INSERT IGNORE INTO announcement_read_receipts (announcement_id, user_id, read_at) VALUES (?, ?, ?)',
            array($id, (int) $this->system_user_id, $this->now()));
    }

    private function readAt($id)
    {
        $row = Database::connect()->table('announcement_read_receipts')->select('read_at')
            ->where('announcement_id', $id)->where('user_id', (int) $this->system_user_id)->get()->getRowArray();
        return $row ? $row['read_at'] : null;
    }

    private function validId($value)
    {
        $id = filter_var($value, FILTER_VALIDATE_INT);
        return $id && $id > 0 ? $id : null;
    }

    private function now()
    {
        return (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata')))->format('Y-m-d H:i:s');
    }

    private function ok($message, $data)
    {
        $this->response->setHeader('Cache-Control', 'private, no-store');
        return $this->response(array('success' => true, 'status' => 200, 'message' => $message, 'data' => $data), 200);
    }

    private function error($message, $status = 400)
    {
        $this->response->setHeader('Cache-Control', 'private, no-store');
        return $this->response(array('success' => false, 'status' => $status, 'message' => $message, 'data' => array()), $status);
    }
}
