<?php

namespace App\Controllers\Api;

use App\Controllers\ApiBaseController;
use App\Libraries\MemberNotification;
use App\Libraries\MemberProfileActivity;
use Config\Database;

class Network_api extends ApiBaseController
{
    public $requireVersion = false;
    private $acceptedCache = array();

    public function connections_get()
    {
        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        $links = $this->linksFor($db, $userId);
        $accepted = array();
        foreach ($links as $otherId => $link) {
            if ($link['status'] === 'accepted') $accepted[$otherId] = $link;
        }
        $members = $this->membersById($db, array_keys($accepted));
        $summary = array(
            'total_network' => count($members),
            'introductions' => $this->introductionCount($db, $userId),
            'new_introductions_last_30_days' => $this->introductionCount($db, $userId, true)
        );
        return $this->memberList('Connections fetched successfully.', $members, $accepted, $summary);
    }

    public function my_network_get()
    {
        $tab = strtolower(trim((string) ($this->input->get('tab') ?: 'all')));
        if (!in_array($tab, array('all', 'active', 'pending'), true)) {
            return $this->networkError('tab must be all, active, or pending.');
        }
        $search = trim((string) ($this->input->get('q') ?: ''));
        if (mb_strlen($search) > 100) return $this->networkError('q must be at most 100 characters.');
        $page = $this->positiveNumber($this->input->get('page') ?: 1, 'page', 100000);
        $perPage = $this->positiveNumber($this->input->get('per_page') ?: 20, 'per_page', 100);
        if (!$page || !$perPage) return $this->networkError('page and per_page must be positive numbers.');

        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        $links = $this->linksFor($db, $userId);
        $members = $this->membersById($db, $this->acceptedIds($links));
        $activeSince = (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata')))
            ->modify('-10 days')->format('Y-m-d H:i:s');
        $groups = array('all' => array(), 'active' => array(), 'pending' => array());
        foreach ($members as $id => $member) {
            $groups['all'][$id] = $member;
            if (!empty($member['last_login_at']) && $member['last_login_at'] >= $activeSince) {
                $groups['active'][$id] = $member;
            }
        }

        $counts = array(
            'all' => count($groups['all']),
            'active' => count($groups['active']),
            'pending' => 0
        );
        $matches = array();
        foreach ($groups[$tab] as $id => $member) {
            $haystack = $member['first_name'].' '.$member['last_name'].' '.$member['company_name']
                .' '.$member['profession'].' '.$member['speciality'].' '.$member['email'];
            if ($search === '' || stripos($haystack, $search) !== false) $matches[$id] = $member;
        }
        uasort($matches, function ($first, $second) {
            return strcasecmp($first['first_name'].' '.$first['last_name'],
                $second['first_name'].' '.$second['last_name']);
        });
        $total = count($matches);
        $pageMembers = array_slice($matches, ($page - 1) * $perPage, $perPage, true);
        $items = array();
        foreach ($pageMembers as $id => $member) {
            $link = $links[$id];
            $item = $this->formatMember($db, $member, $userId, $link, false);
            $item['can_message'] = true;
            $item['last_login_at'] = $member['last_login_at'];
            $item['request_direction'] = null;
            $item['requested_at'] = null;
            $items[] = $item;
        }
        return $this->networkOk('My Network fetched successfully.', array(
            'counts' => $counts,
            'tabs' => array(
                array('key' => 'all', 'label' => 'All', 'count' => $counts['all']),
                array('key' => 'active', 'label' => 'Active', 'count' => $counts['active'])
            ),
            'active_within_days' => 10,
            'items' => $items,
            'pagination' => array('page' => $page, 'per_page' => $perPage, 'total' => $total,
                'total_pages' => (int) ceil($total / $perPage), 'has_more' => $page * $perPage < $total)
        ));
    }

    public function discover_get()
    {
        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        $links = $this->linksFor($db, $userId);
        $members = $this->membersById($db, $this->activeMemberIds($db, $userId));
        foreach ($members as $id => $member) {
            if (isset($links[$id]) && $links[$id]['status'] === 'accepted') unset($members[$id]);
        }
        return $this->memberList('Members to discover fetched successfully.', $members, $links);
    }

    public function saved_get()
    {
        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        $savedIds = array_keys($this->savedIds($db, $userId));
        return $this->memberList('Saved members fetched successfully.',
            $this->membersById($db, $savedIds), $this->linksFor($db, $userId));
    }

    public function requests_get()
    {
        $direction = $this->input->get('direction') ?: 'incoming';
        if (!in_array($direction, array('incoming', 'outgoing'), true)) {
            return $this->networkError('direction must be incoming or outgoing.');
        }
        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        $links = $this->linksFor($db, $userId);
        $pending = array();
        foreach ($links as $otherId => $link) {
            if ($link['status'] !== 'pending') continue;
            $outgoing = (int) $link['requested_by_user_id'] === $userId;
            if (($direction === 'outgoing') === $outgoing) $pending[$otherId] = $link;
        }
        return $this->memberList('Connection requests fetched successfully.',
            $this->membersById($db, array_keys($pending)), $pending);
    }

    public function profile_get()
    {
        return $this->memberProfile(false);
    }

    public function member_profile_get()
    {
        return $this->memberProfile(true);
    }

    private function memberProfile($allowSelf)
    {
        $userId = (int) $this->system_user_id;
        $targetId = $this->positiveNumber($this->input->get('user_id') ?? ($allowSelf ? $userId : null), 'user_id');
        $isSelf = $targetId === $userId;
        if ($isSelf && !$allowSelf) return $this->networkError('Choose another member.');
        $db = Database::connect();
        $links = $this->linksFor($db, $userId);
        $member = $this->membersById($db, array($targetId))[$targetId] ?? null;
        if (!$member) return $this->networkError('Member not found.', 404);
        $saved = isset($this->savedIds($db, $userId)[$targetId]);
        $profile = $this->formatMember($db, $member, $userId, $links[$targetId] ?? null, $saved);
        $profile['is_self'] = $isSelf;
        $profile['can_connect'] = !$isSelf && $profile['connection_status'] === 'none';
        $profile['can_message'] = !$isSelf && $profile['connection_status'] === 'accepted';
        if ($isSelf) {
            $profile['email'] = $member['email'];
            $profile['mobile'] = $member['mobile_primary'];
        }
        $company = $db->table('user_business_management')->select('name, website, address')
            ->where('user_id', $targetId)->where('status', 1)->where('is_deleted', 0)
            ->orderBy('id', 'ASC')->get(1)->getRowArray();
        $profile['website'] = $company['website'] ?? null;
        $profile['address'] = $isSelf || $profile['can_message'] ? ($company['address'] ?? null) : null;
        $profile['company'] = $profile['company'] ?: ($company['name'] ?? null);
        $profile['company_name'] = $profile['company'];
        $profile['activity_endpoint'] = '/api/member_profile_api/activity?user_id='.$targetId;
        $activity = MemberProfileActivity::queries($db, $userId, $targetId);
        $stats = MemberProfileActivity::summary($db, $activity);
        if (!$isSelf) {
            $given = $stats['referrals_given'];
            $stats['referrals_given'] = $stats['referrals_received'];
            $stats['referrals_received'] = $given;
        }
        $this->response->setHeader('Cache-Control', 'private, no-store');
        return $this->networkOk('Member profile fetched successfully.', $profile + $stats);
    }

    public function member_activity_get()
    {
        $viewerId = (int) $this->system_user_id;
        $targetId = $this->positiveNumber($this->input->get('user_id') ?? $viewerId, 'user_id');
        $type = $this->input->get('type') ?? 'all';
        if (!in_array($type, array('all', 'business', 'eye_to_eye', 'referral_request'), true)) {
            return $this->networkError('Choose all, business, eye_to_eye, or referral_request.');
        }
        $page = $this->positiveNumber($this->input->get('page') ?? 1, 'page', 100000);
        $perPage = $this->positiveNumber($this->input->get('per_page') ?? 20, 'per_page', 50);
        $db = Database::connect();
        if (!$this->membersById($db, array($targetId))) return $this->networkError('Member not found.', 404);
        $queries = MemberProfileActivity::queries($db, $viewerId, $targetId);
        $summary = MemberProfileActivity::summary($db, $queries);
        $rows = MemberProfileActivity::history($db, $queries, $type)
            ->orderBy('activity_at', 'DESC')->orderBy('id', 'DESC')
            ->limit($perPage, ($page - 1) * $perPage)->get()->getResultArray();
        $titles = array('business' => 'Closed Business', 'eye_to_eye' => 'Eye-to-Eye Meeting', 'referral_request' => 'Business Referral');
        $items = array();
        foreach ($rows as $row) {
            $kind = $row['type'];
            $items[] = array('id' => (int) $row['id'], 'type' => $kind, 'direction' => $row['direction'],
                'title' => $row['title'] ?: $titles[$kind], 'activity_at' => $row['activity_at'],
                'status' => array(1 => 'pending', 2 => 'accepted', 3 => 'rejected')[(int) $row['is_approved']] ?? 'pending',
                'amount' => $row['amount'] === null ? null : (float) $row['amount'],
                'detail_endpoint' => '/api/user_api/activity_detail?type='.$kind.'&id='.$row['id']);
        }
        $total = $summary['activity_counts'][$type];
        $this->response->setHeader('Cache-Control', 'private, no-store');
        return $this->networkOk('Member activity fetched successfully.', array('user_id' => $targetId,
            'type' => $type, 'counts' => $summary['activity_counts'], 'items' => $items,
            'pagination' => array('page' => $page, 'per_page' => $perPage, 'total' => $total, 'has_more' => $page * $perPage < $total)));
    }

    public function request_post()
    {
        $data = $this->postData();
        $targetId = $this->positiveNumber($data['user_id'] ?? null, 'user_id');
        $userId = (int) $this->system_user_id;
        if ($targetId === $userId) return $this->networkError('You cannot connect with yourself.');
        $db = Database::connect();
        if (!$this->membersById($db, array($targetId))) return $this->networkError('Member not found.', 404);
        if (isset($this->linksFor($db, $userId)[$targetId])) {
            return $this->networkError('A connection or request already exists.', 409);
        }
        try {
            $db->table('member_network_connections')->insert(array(
                'user_one_id' => min($userId, $targetId),
                'user_two_id' => max($userId, $targetId),
                'requested_by_user_id' => $userId,
                'status' => 'pending',
                'requested_at' => $this->now()
            ));
        } catch (\Throwable $e) {
            if (isset($this->linksFor($db, $userId)[$targetId])) {
                return $this->networkError('A connection or request already exists.', 409);
            }
            log_message('error', 'Connection request failed: '.$e->getMessage());
            return $this->networkError('Connection request could not be saved.', 500);
        }
        $requestId = (int) $db->insertID();
        $notices = new MemberNotification();
        $name = $notices->memberName($userId);
        $notices->send($targetId, 'connection_request', 'New connection request',
            $name.' wants to connect with you.', $requestId, $userId);
        return $this->networkOk('Connection request sent.', array(
            'request_id' => $requestId,
            'user_id' => $targetId,
            'connection_status' => 'pending_outgoing'
        ), 201);
    }

    public function respond_post()
    {
        $data = $this->postData();
        $targetId = $this->positiveNumber($data['user_id'] ?? null, 'user_id');
        $action = trim((string) ($data['action'] ?? ''));
        if (!in_array($action, array('accept', 'decline'), true)) {
            return $this->networkError('action must be accept or decline.');
        }
        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        $link = $this->linksFor($db, $userId)[$targetId] ?? null;
        if (!$link || $link['status'] !== 'pending' || (int) $link['requested_by_user_id'] === $userId) {
            return $this->networkError('Incoming request not found.', 404);
        }
        $query = $db->table('member_network_connections')
            ->where('id', $link['id'])->where('status', 'pending');
        if ($action === 'decline') {
            $query->delete();
        } else {
            $query->update(array('status' => 'accepted', 'accepted_at' => $this->now()));
        }
        if ($db->affectedRows() !== 1) return $this->networkError('Request was already answered.', 409);
        if ($action === 'accept') {
            $notices = new MemberNotification();
            $name = $notices->memberName($userId);
            $notices->send($targetId, 'connection_accepted', 'Connection accepted',
                $name.' accepted your connection request.', (int) $link['id'], $userId);
        }
        return $this->networkOk($action === 'accept' ? 'Connection accepted.' : 'Connection request declined.',
            array('user_id' => $targetId, 'connection_status' => $action === 'accept' ? 'accepted' : 'none'));
    }

    public function remove_post()
    {
        $data = $this->postData();
        $targetId = $this->positiveNumber($data['user_id'] ?? null, 'user_id');
        $db = Database::connect();
        $link = $this->linksFor($db, (int) $this->system_user_id)[$targetId] ?? null;
        if (!$link) return $this->networkError('Connection or request not found.', 404);
        $db->table('member_network_connections')->where('id', $link['id'])->delete();
        return $this->networkOk('Connection removed.',
            array('user_id' => $targetId, 'connection_status' => 'none'));
    }

    public function bookmark_post()
    {
        $data = $this->postData();
        $targetId = $this->positiveNumber($data['user_id'] ?? null, 'user_id');
        $saved = filter_var($data['saved'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        if ($saved === null) return $this->networkError('saved must be true or false.');
        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        if ($targetId === $userId || !$this->membersById($db, array($targetId))) {
            return $this->networkError('Member not found.', 404);
        }
        $alreadySaved = isset($this->savedIds($db, $userId)[$targetId]);
        if ($saved && !$alreadySaved) {
            $db->table('member_network_bookmarks')->insert(array(
                'user_id' => $userId, 'saved_user_id' => $targetId,
                'created_at' => $this->now()
            ));
        } elseif (!$saved && $alreadySaved) {
            $db->table('member_network_bookmarks')
                ->where('user_id', $userId)->where('saved_user_id', $targetId)->delete();
        }
        return $this->networkOk($saved ? 'Member saved.' : 'Member unsaved.',
            array('user_id' => $targetId, 'saved' => $saved));
    }

    private function memberList($message, $members, $links, $summary = null)
    {
        $tab = $this->input->get('tab') ?: 'all';
        if (!in_array($tab, array('all', 'founder', 'investor', 'saved'), true)) {
            return $this->networkError('tab must be all, founder, investor, or saved.');
        }
        $search = trim((string) ($this->input->get('q') ?: ''));
        if (strlen($search) > 100) return $this->networkError('q must be at most 100 characters.');
        $page = $this->input->get('page');
        $perPage = $this->input->get('per_page');
        $page = $this->positiveNumber($page === null || $page === '' ? 1 : $page, 'page', 100000);
        $perPage = $this->positiveNumber($perPage === null || $perPage === '' ? 20 : $perPage, 'per_page', 50);
        $chapterId = $this->input->get('chapter_id');
        $forumId = $this->input->get('forum_id');
        if ($chapterId !== null && $chapterId !== '') $chapterId = $this->positiveNumber($chapterId, 'chapter_id');
        if ($forumId !== null && $forumId !== '') $forumId = $this->positiveNumber($forumId, 'forum_id');
        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        $saved = $this->savedIds($db, $userId);
        $counts = array('all' => 0, 'founder' => 0, 'investor' => 0, 'saved' => 0);
        $matches = array();
        foreach ($members as $id => $member) {
            $membership = $member['membership'];
            if ($chapterId && (int) ($membership['chapter_id'] ?? 0) !== $chapterId) continue;
            if ($forumId && (int) ($membership['forum_id'] ?? 0) !== $forumId) continue;
            $category = $member['network_category'];
            $counts['all']++;
            if (isset($counts[$category])) $counts[$category]++;
            if (isset($saved[$id])) $counts['saved']++;
            if ($tab === 'saved' && !isset($saved[$id])) continue;
            if ($tab !== 'all' && $tab !== 'saved' && $category !== $tab) continue;
            $haystack = $member['first_name'].' '.$member['last_name'].' '.$member['company_name']
                .' '.$member['profession'].' '.$member['speciality'];
            if ($search !== '' && stripos($haystack, $search) === false) continue;
            $matches[$id] = $member;
        }
        uasort($matches, function ($a, $b) {
            return strcasecmp($a['first_name'].' '.$a['last_name'], $b['first_name'].' '.$b['last_name']);
        });
        $total = count($matches);
        $pageMembers = array_slice($matches, ($page - 1) * $perPage, $perPage, true);
        $items = array();
        foreach ($pageMembers as $id => $member) {
            $items[] = $this->formatMember($db, $member, $userId, $links[$id] ?? null, isset($saved[$id]));
        }
        return $this->networkOk($message, array(
            'summary' => $summary,
            'tabs' => array(
                array('key' => 'all', 'label' => 'All', 'count' => $counts['all']),
                array('key' => 'founder', 'label' => 'Founders', 'count' => $counts['founder']),
                array('key' => 'investor', 'label' => 'Investors', 'count' => $counts['investor']),
                array('key' => 'saved', 'label' => 'Saved', 'count' => $counts['saved'])
            ),
            'items' => $items,
            'pagination' => array('page' => $page, 'per_page' => $perPage, 'total' => $total,
                'total_pages' => (int) ceil($total / $perPage), 'has_more' => $page * $perPage < $total)
        ));
    }

    private function linksFor($db, $userId)
    {
        $rows = $db->table('member_network_connections')
            ->groupStart()->where('user_one_id', $userId)->orWhere('user_two_id', $userId)->groupEnd()
            ->get()->getResultArray();
        $links = array();
        foreach ($rows as $row) {
            $otherId = (int) ((int) $row['user_one_id'] === $userId ? $row['user_two_id'] : $row['user_one_id']);
            if ($otherId === $userId) continue;
            $links[$otherId] = $row;
        }
        return $links;
    }

    private function activeMemberIds($db, $userId)
    {
        $rows = $db->table('login_master')
            ->select('id')->where('id !=', $userId)
            ->where('status', 1)->where('is_deleted', 0)
            ->whereNotIn('role_type', array(1, 2, 8))
            ->get()->getResultArray();
        return array_map('intval', array_column($rows, 'id'));
    }

    private function membersById($db, $ids)
    {
        if (!$ids) return array();
        $rows = $db->table('login_master')
            ->select('id, first_name, last_name, email, mobile_primary, profession, speciality, company_name, profile_photo, role_type, user_badge, network_category, short_description, join_date, last_login_at')
            ->whereIn('id', $ids)->where('status', 1)->where('is_deleted', 0)
            ->whereNotIn('role_type', array(1, 2, 8))->get()->getResultArray();
        $memberships = $db->table('user_chapter_forum_transaction as u')
            ->select('u.user_id, u.chapter_id, u.forum_id, c.name as chapter_name, f.name as forum_name')
            ->join('chapter_management as c', 'c.id = u.chapter_id', 'left')
            ->join('forum_management as f', 'f.id = u.forum_id', 'left')
            ->whereIn('u.user_id', $ids)->where('u.status', 1)->orderBy('u.id', 'DESC')
            ->get()->getResultArray();
        $byUser = array();
        foreach ($memberships as $row) {
            if (!isset($byUser[$row['user_id']])) $byUser[$row['user_id']] = $row;
        }
        $members = array();
        foreach ($rows as $row) {
            $id = (int) $row['id'];
            $row['membership'] = $byUser[$id] ?? null;
            $members[$id] = $row;
        }
        return $members;
    }

    private function savedIds($db, $userId)
    {
        $rows = $db->table('member_network_bookmarks')
            ->select('saved_user_id')->where('user_id', $userId)->get()->getResultArray();
        return array_fill_keys(array_map('intval', array_column($rows, 'saved_user_id')), true);
    }

    private function introductionCount($db, $userId, $recent = false)
    {
        $query = $db->table('login_master')
            ->where('parent_user', $userId)->where('is_deleted', 0)
            ->whereNotIn('role_type', array(1, 2, 8));
        if ($recent) {
            $since = new \DateTimeImmutable('-30 days', new \DateTimeZone('Asia/Kolkata'));
            $query->where('created_date >=', $since->format('Y-m-d H:i:s'));
        }
        return $query->countAllResults();
    }

    private function formatMember($db, $member, $viewerId, $link, $saved)
    {
        $id = (int) $member['id'];
        $membership = $member['membership'];
        $roleNames = array(3 => 'Chapter President', 4 => 'Vice President',
            5 => 'Circle Leader', 6 => 'Deputy Circle Leader', 7 => 'Member');
        $badgeNames = array(1 => 'Silver', 2 => 'Gold', 3 => 'Platinum');
        $status = 'none';
        if ($link) {
            $status = $link['status'] === 'accepted' ? 'accepted'
                : ((int) $link['requested_by_user_id'] === $viewerId ? 'pending_outgoing' : 'pending_incoming');
        }
        $mutualCount = 0;
        if ($status === 'accepted') {
            $myConnections = $this->acceptedIdsFor($db, $viewerId);
            $theirConnections = $this->acceptedIdsFor($db, $id);
            $mutualCount = count(array_intersect($myConnections, $theirConnections));
        }
        $headline = trim($member['profession'].' '.($member['company_name'] ? 'at '.$member['company_name'] : ''));
        return array(
            'id' => $id,
            'user_id' => $id,
            'name' => trim($member['first_name'].' '.$member['last_name']),
            'first_name' => $member['first_name'],
            'last_name' => $member['last_name'],
            'email' => $status === 'accepted' ? $member['email'] : null,
            'mobile' => $status === 'accepted' ? $member['mobile_primary'] : null,
            'company_name' => $member['company_name'] ?: null,
            'job_title' => $member['profession'] ?: null,
            'status' => $status,
            'headline' => $headline ?: null,
            'company' => $member['company_name'] ?: null,
            'industry' => $member['speciality'] ?: null,
            'category' => in_array($member['network_category'], array('founder', 'investor'), true)
                ? $member['network_category'] : 'other',
            'role_badge' => $roleNames[(int) $member['role_type']] ?? 'Member',
            'member_badge' => $badgeNames[(int) $member['user_badge']] ?? null,
            'chapter_id' => $membership && $membership['chapter_id'] ? (int) $membership['chapter_id'] : null,
            'chapter_name' => $membership['chapter_name'] ?? null,
            'forum_id' => $membership && $membership['forum_id'] ? (int) $membership['forum_id'] : null,
            'circle_name' => $membership['forum_name'] ?? null,
            'photo_url' => $member['profile_photo'] ? $this->config->item('user_pic_thumb_url').$member['profile_photo'] : null,
            'bio' => $member['short_description'] ?: null,
            'member_since' => $member['join_date'] && $member['join_date'] !== '0000-00-00' ? $member['join_date'] : null,
            'connection_status' => $status,
            'connected_at' => $status === 'accepted' ? $link['accepted_at'] : null,
            'mutual_connections' => $mutualCount,
            'saved' => $saved
        );
    }

    private function acceptedIds($links)
    {
        $ids = array();
        foreach ($links as $id => $link) {
            if ($link['status'] === 'accepted') $ids[] = $id;
        }
        return $ids;
    }

    private function acceptedIdsFor($db, $userId)
    {
        if (!isset($this->acceptedCache[$userId])) {
            $this->acceptedCache[$userId] = $this->acceptedIds($this->linksFor($db, $userId));
        }
        return $this->acceptedCache[$userId];
    }

    private function postData()
    {
        if (stripos($this->request->getHeaderLine('Content-Type'), 'application/json') !== false) {
            $data = json_decode($this->request->getBody(), true);
            if (!is_array($data) || json_last_error() !== JSON_ERROR_NONE) {
                $this->networkError('Provide a valid JSON object.');
            }
            return $data;
        }
        return $this->request->getPost();
    }

    private function positiveNumber($value, $name, $max = PHP_INT_MAX)
    {
        if (filter_var($value, FILTER_VALIDATE_INT) === false || (int) $value < 1 || (int) $value > $max) {
            $this->networkError($name.' must be a positive whole number.');
        }
        return (int) $value;
    }

    private function now()
    {
        return (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata')))
            ->format('Y-m-d H:i:s');
    }

    private function networkOk($message, $data, $status = 200)
    {
        return $this->response(array('success' => true, 'status' => $status,
            'message' => $message, 'data' => $data), $status);
    }

    private function networkError($message, $status = 400)
    {
        return $this->response(array('success' => false, 'status' => $status,
            'message' => $message, 'data' => array()), $status);
    }
}
