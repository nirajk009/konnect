<?php

namespace App\Controllers\Api;

use App\Controllers\ApiBaseController;
use App\Libraries\MemberPlanAccess;
use App\Libraries\ParticipationBooking;
use Config\Database;

class Home_api extends ApiBaseController
{
    private const PREVIEW_LIMIT = 5;

    public $requireVersion = false;

    public function home_get()
    {
        $userId = (int) $this->system_user_id;
        $db = Database::connect();

        $user = $db->table('login_master')
            ->select('id, first_name, last_name, profile_photo')
            ->where('id', $userId)
            ->where('is_deleted', 0)
            ->get()
            ->getRowArray();

        if (empty($user)) {
            $this->response(array(
                'success' => false,
                'status' => 404,
                'message' => 'User not found.',
                'data' => array()
            ), 404);
        }

        $now = new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata'));
        $hour = (int) $now->format('G');
        $greeting = $hour < 12 ? 'Good Morning' : ($hour < 17 ? 'Good Afternoon' : 'Good Evening');
        $photo = !empty($user['profile_photo'])
            ? $this->imageUrl('user_image', $user['profile_photo'], 'thumb')
            : base_url('assets/images/small/user_image.jpg');

        $planAccess = (new MemberPlanAccess())->getStatus($db, $userId, $now->format('Y-m-d'));
        $events = $this->getActivities($db, 'event', $userId, $now->format('Y-m-d'));

        $data = array(
            'user' => array(
                'id' => $userId,
                'name' => trim($user['first_name'].' '.$user['last_name']),
                'profile_photo' => $photo,
                'greeting' => $greeting
            ),
            'plan_access' => $planAccess,
            'banners' => array(),
            'upcoming_events' => $events,
            'workshops' => array('title' => 'Workshops', 'total' => 0, 'items' => array()),
            'certificates' => array(
                'title' => 'Certificates & Achievements',
                'sub_heading' => 'Certificates and achievements assigned to you',
                'total' => 0,
                'items' => array()
            ),
            'latest_updates' => array('title' => 'Latest Updates', 'items' => array())
        );

        $data['banners'] = $this->getBanners($db, $userId, $now->format('Y-m-d'));
        $data['workshops'] = $this->getActivities($db, 'workshop', $userId, $now->format('Y-m-d'));
        $data['certificates'] = $this->getCertificates($db, $userId);
        $data['latest_updates'] = $this->getUpdates($db);

        $this->response(array(
            'success' => true,
            'status' => 200,
            'message' => 'Home screen fetched successfully.',
            'data' => $data
        ), 200);
    }

    private function getBanners($db, $userId, $today)
    {
        $rows = array();
        foreach (array('event', 'workshop') as $type) {
            $matches = ParticipationBooking::catalog($db, $type, $userId)
                ->join('banner_management as banner', 'banner.target_id = activity.id')
                ->select('banner.id, banner.title, banner.description, banner.image, banner.button_text, '
                    .'banner.target_type, banner.target_id')
                ->where('banner.target_type', $type)->where('banner.status', 1)->where('banner.is_deleted', 0)
                ->where('activity.end_date >=', $today)->where('banner.image IS NOT NULL', null, false)
                ->where('banner.image !=', '')->get()->getResultArray();
            $rows = array_merge($rows, $matches);
        }
        usort($rows, static fn ($left, $right) => (int) $right['id'] <=> (int) $left['id']);

        $banners = array();
        foreach ($rows as $row) {
            $type = $row['target_type'];
            $targetId = (int) $row['target_id'];
            $banners[] = array(
                'id' => (int) $row['id'],
                'title' => $row['title'],
                'description' => $this->plainText($row['description']),
                'image' => $this->imageUrl('banner_image', $row['image']),
                'button_text' => $row['button_text'] ?: 'Explore More',
                'target_type' => $type,
                'target_id' => $targetId,
                'detail_endpoint' => '/api/participation_api/'.$type.'?'.$type.'_id='.$targetId
            );
        }
        return $banners;
    }

    private function getActivities($db, $type, $userId, $today)
    {
        $isEvent = $type === 'event';
        $query = ParticipationBooking::catalog($db, $type, $userId)->where('activity.end_date >=', $today);
        $total = $query->countAllResults(false);
        $rows = ParticipationBooking::selectItem($query)->orderBy('activity.start_date', 'ASC')
            ->orderBy('activity.start_time', 'ASC')->orderBy('activity.id', 'ASC')
            ->limit(self::PREVIEW_LIMIT)->get()->getResultArray();
        $ids = array_column($rows, 'id');
        list($counts, $registrations) = ParticipationBooking::bookingContext($db, $type, $ids, $userId);
        $saved = array();
        if ($isEvent && $ids) {
            $savedRows = $db->table('member_saved_events')->select('event_id')->where('user_id', $userId)
                ->whereIn('event_id', $ids)->get()->getResultArray();
            $saved = array_fill_keys(array_column($savedRows, 'event_id'), true);
        }
        $items = array();
        foreach ($rows as $row) {
            $id = $row['id'];
            $card = ParticipationBooking::card($type, $row, $counts[$id] ?? 0, $registrations[$id] ?? null, isset($saved[$id]));
            $card['image'] = $card['image_url'] ?? '';
            $card['registration_fees'] = (int) $row['registration_fees'];
            if ($isEvent) {
                $card['city'] = (string) $row['city_name'];
            } else {
                $card['organizer'] = trim((string) $row['first_name'].' '.(string) $row['last_name']);
            }
            $items[] = $card;
        }
        return array('title' => $isEvent ? 'Upcoming Events' : 'Workshops', 'total' => $total, 'items' => $items);
    }

    private function getCertificates($db, $userId)
    {
        $count = $db->table('user_certificate_management as assigned')
            ->join('certificate_management as certificate', 'certificate.id = assigned.certificate_id')
            ->where('assigned.user_id', $userId)
            ->where('assigned.status', 1)
            ->where('certificate.status', 1)
            ->countAllResults();

        $rows = $db->table('user_certificate_management as assigned')
            ->select('assigned.id, assigned.month, assigned.year, certificate.id as certificate_id, certificate.title, certificate.description, certificate.image')
            ->join('certificate_management as certificate', 'certificate.id = assigned.certificate_id')
            ->where('assigned.user_id', $userId)
            ->where('assigned.status', 1)
            ->where('certificate.status', 1)
            ->orderBy('assigned.created_date', 'DESC')
            ->orderBy('assigned.id', 'DESC')
            ->limit(self::PREVIEW_LIMIT)
            ->get()
            ->getResultArray();

        $items = array();
        foreach ($rows as $row) {
            $items[] = array(
                'assignment_id' => (int) $row['id'],
                'certificate_id' => (int) $row['certificate_id'],
                'title' => $row['title'],
                'description' => $this->plainText($row['description']),
                'image' => $this->imageUrl('certificate_image', $row['image']),
                'month' => (int) $row['month'],
                'year' => (int) $row['year'],
                'status' => 'earned'
            );
        }

        return array(
            'title' => 'Certificates & Achievements',
            'sub_heading' => 'Certificates and achievements assigned to you',
            'total' => $count,
            'items' => $items
        );
    }

    private function getUpdates($db)
    {
        $rows = $db->table('announcement_management')
            ->select('id, title, description, image, created_date')
            ->where('status', 1)
            ->where('is_deleted', 0)
            ->where('is_archived', 0)
            ->orderBy('created_date', 'DESC')
            ->orderBy('id', 'DESC')
            ->limit(self::PREVIEW_LIMIT)
            ->get()
            ->getResultArray();

        $items = array();
        foreach ($rows as $row) {
            $items[] = array(
                'id' => (int) $row['id'],
                'title' => $row['title'],
                'description' => $this->plainText($row['description']),
                'image' => $this->imageUrl('announcement_image', $row['image'], 'thumb'),
                'created_at' => $row['created_date']
            );
        }

        return array('title' => 'Latest Updates', 'items' => $items);
    }

    private function imageUrl($folder, $fileName, $size = 'big')
    {
        if (empty($fileName)) {
            return '';
        }
        return base_url('uploads/'.$folder.'/'.$size.'/'.rawurlencode(basename($fileName)));
    }

    private function plainText($value)
    {
        return trim(preg_replace('/\s+/', ' ', strip_tags((string) $value)));
    }
}
