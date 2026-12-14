<?php

namespace App\Libraries;

class ParticipationBooking
{
    private const CATEGORIES = array(
        'event' => array('conclave' => 'Chapter Conclave', 'networking' => 'Networking'),
        'workshop' => array('executive' => 'Executive Workshop')
    );

    public static function table($type)
    {
        return $type === 'event' ? 'event_management' : 'workshop_management';
    }

    public static function now()
    {
        return new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata'));
    }

    public static function categories($type)
    {
        return self::CATEGORIES[$type];
    }

    public static function catalog($db, $type, $userId = null)
    {
        $query = $db->table(self::table($type).' as activity')
            ->join('city_management as city', 'city.id = activity.city_id', 'left')
            ->join('login_master as owner', 'owner.id = activity.user_id', 'left')
            ->join('chapter_management as chapter', 'chapter.id = activity.chapter_id', 'left')
            ->join('forum_management as circle', 'circle.id = activity.circle_id', 'left')
            ->where('activity.status', 1)->where('activity.is_deleted', 0)->where('activity.is_approve', 1);
        if ($userId !== null) $query->where(self::audienceCondition('activity', $userId), null, false);
        return $query;
    }

    public static function selectItem($query)
    {
        return $query->select('activity.*, city.city_name, chapter.name as chapter_name, circle.name as circle_name, '
            .'owner.first_name, owner.last_name, owner.profile_photo, owner.profession');
    }

    public static function memberChapter($db, $userId)
    {
        return (int) $db->table('user_chapter_forum_transaction')->select('chapter_id')
            ->where('user_id', $userId)->where('chapter_id >', 0)->where('status', 1)
            ->orderBy('id', 'DESC')->limit(1)->get()->getRow('chapter_id');
    }

    public static function openAudienceCondition($alias)
    {
        return "(COALESCE($alias.chapter_id, 0) = 0 AND COALESCE($alias.circle_id, 0) = 0)";
    }

    public static function audienceCondition($alias, $userId)
    {
        return '('.self::openAudienceCondition($alias)
            .' OR EXISTS (SELECT 1 FROM user_chapter_forum_transaction AS membership '
            .'WHERE membership.user_id = '.(int) $userId.' AND membership.status = 1 AND '
            ."(($alias.circle_id > 0 AND membership.forum_id = $alias.circle_id) "
            ."OR (COALESCE($alias.circle_id, 0) = 0 AND membership.chapter_id = $alias.chapter_id))))";
    }

    public static function bookingContext($db, $type, $ids, $userId)
    {
        if (!$ids) return array(array(), array());
        $counts = $db->table('member_activity_registrations')
            ->select('activity_id, COUNT(*) as booked', false)
            ->where('activity_type', $type)->whereIn('activity_id', $ids)
            ->where('active_user_id IS NOT NULL', null, false)
            ->groupBy('activity_id')->get()->getResultArray();
        $rows = $db->table('member_activity_registrations')
            ->where('user_id', $userId)->where('activity_type', $type)->whereIn('activity_id', $ids)
            ->orderBy('id', 'ASC')->get()->getResultArray();
        return array(array_column($counts, 'booked', 'activity_id'), array_column($rows, null, 'activity_id'));
    }

    public static function dateTime($row, $edge)
    {
        if (empty($row[$edge.'_date']) || $row[$edge.'_date'] === '0000-00-00') return null;
        $fallback = $edge === 'start' ? '00:00:00' : '23:59:59';
        return $row[$edge.'_date'].' '.($row[$edge.'_time'] ?: $fallback);
    }

    public static function deadline($row)
    {
        $start = self::dateTime($row, 'start');
        if (!$row['rsvp_deadline']) return $start;
        return $start ? min($row['rsvp_deadline'], $start) : $row['rsvp_deadline'];
    }

    public static function imageUrl($type, $image)
    {
        return $image ? base_url('uploads/'.$type.'_image/big/'.rawurlencode(basename($image))) : null;
    }

    public static function category($type, $key)
    {
        return self::CATEGORIES[$type][$key ?? ''] ?? null;
    }

    public static function coordinates($row)
    {
        $lat = is_numeric($row['latitude'] ?? null) ? (float) $row['latitude'] : null;
        $lng = is_numeric($row['longitude'] ?? null) ? (float) $row['longitude'] : null;
        return array(
            'latitude' => $lat !== null && abs($lat) <= 90 ? $lat : null,
            'longitude' => $lng !== null && abs($lng) <= 180 ? $lng : null
        );
    }

    public static function pass($row)
    {
        $code = ($row['status'] ?? '') === 'confirmed' ? $row['pass_code'] : null;
        return array(
            'pass_code' => $code,
            'qr_code_url' => $code ? site_url('api/participation_api/pass_qr?registration_id='.(int) $row['id']) : null
        );
    }

    public static function card($type, $row, $booked, $registration, $saved = false, $detail = false)
    {
        $fee = max(0, (int) $row['registration_fees']);
        $limit = $row['seats_total'] === null ? null : (int) $row['seats_total'];
        $left = $limit === null ? null : max(0, $limit - $booked);
        $status = $registration['status'] ?? 'not_registered';
        $registered = $registration !== null && $status !== 'cancelled';
        $memberBooking = array(
            'is_registered' => $registered, 'registration_id' => isset($registration['id']) ? (int) $registration['id'] : null,
            'status' => $status, 'payment_status' => $registration['payment_status'] ?? null,
            'payment_method' => $registration['payment_method'] ?? null, 'registered_at' => $registration['created_at'] ?? null
        );
        if ($detail) $memberBooking += self::pass($registration);
        $address = trim((string) $row['address']);
        $deadline = self::deadline($row);
        $card = array(
            'id' => (int) $row['id'], 'type' => $type, 'title' => $row['name'],
            'description' => trim(preg_replace('/\s+/', ' ', strip_tags((string) $row['description']))),
            'image_url' => self::imageUrl($type, $row['image']),
            'category' => self::category($type, $row['category']),
            'chapter_id' => $row['chapter_id'] ? (int) $row['chapter_id'] : null,
            'start_date' => $row['start_date'], 'end_date' => $row['end_date'],
            'start_time' => $row['start_time'], 'end_time' => $row['end_time'],
            'venue' => $address, 'location' => $address, 'city' => $row['city_name'],
            'fee_amount' => $fee, 'currency' => 'INR', 'is_free' => $fee === 0,
            'saved' => $saved, 'is_bookmarked' => $saved,
            'payment_options' => $fee === 0 ? array('free')
                : (empty($row['payment_url']) ? array('cash') : array('cash', 'online')),
            'seats_total' => $limit, 'seats_booked' => (int) $booked,
            'seats_available' => $left, 'is_sold_out' => $left === 0,
            'rsvp_deadline' => $deadline,
            'is_registered' => $registered, 'registration_status' => $status,
            'user_registration' => $memberBooking,
            $type.'_type' => $fee === 0 ? 'free' : 'paid',
            $type.'_type_label' => $fee === 0 ? 'Free' : 'Paid', 'category_key' => $row['category'],
            'audience' => !empty($row['circle_id']) ? 'circle' : (!empty($row['chapter_id']) ? 'chapter' : 'all'),
            'circle_id' => !empty($row['circle_id']) ? (int) $row['circle_id'] : null,
            'chapter_name' => $row['chapter_name'] ?? null, 'circle_name' => $row['circle_name'] ?? null,
            'registration_open' => !$registered && $left !== 0 && $deadline && $deadline > self::now()->format('Y-m-d H:i:s')
        );
        $name = trim(($row['first_name'] ?? '').' '.($row['last_name'] ?? ''));
        if ($type === 'workshop') {
            $card += self::workshopDetails($row) + array(
                'is_live' => (bool) $row['is_live'], 'rating' => null, 'reviews_count' => 0,
                'user_enrollment' => array('is_enrolled' => $registered) + $memberBooking
            );
        }
        if ($detail) {
            $agenda = array();
            foreach (self::lines($row['agenda']) as $line) {
                $parts = explode('|', $line, 2);
                $agenda[] = count($parts) === 2 ? array('time' => trim($parts[0]), 'session' => trim($parts[1]))
                    : array('time' => null, 'session' => $line);
            }
            $card += self::coordinates($row) + array(
                'highlights' => self::lines($row['highlights']), 'agenda' => $agenda,
                'organizer' => $name === '' ? null : array('name' => $name,
                    'contact_email' => $row['organizer_email'] ?: null, 'contact_phone' => $row['organizer_phone'] ?: null)
            );
        }
        return $card;
    }

    public static function workshopDetails($row)
    {
        $start = self::dateTime($row, 'start');
        $end = self::dateTime($row, 'end');
        $minutes = $start && $end && $row['start_time'] && $row['end_time']
            ? (int) ((strtotime($end) - strtotime($start)) / 60) : 0;
        $name = trim(($row['first_name'] ?? '').' '.($row['last_name'] ?? ''));
        return array(
            'duration_minutes' => $minutes > 0 ? $minutes : null,
            'duration_label' => $minutes > 0 ? $minutes.' min' : null,
            'instructor' => $name === '' ? null : array(
                'name' => $name, 'title' => $row['profession'],
                'avatar' => $row['profile_photo'] ? base_url('uploads/user_image/thumb/'.rawurlencode(basename($row['profile_photo']))) : null
            )
        );
    }

    private static function lines($value)
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/u', (string) $value)), 'strlen'));
    }

    public static function staffRole($db, $staffId)
    {
        return (int) $db->table('login_master')->select('role_type')->where('id', $staffId)
            ->where('status', 1)->where('is_deleted', 0)->get()->getRow('role_type');
    }

    public static function canCheckIn($db, $staffId, $chapterId)
    {
        $role = self::staffRole($db, $staffId);
        if (in_array($role, array(1, 2), true)) return true;
        return $chapterId > 0 && in_array($role, array(3, 4), true)
            && $db->table('user_chapter_forum_transaction')->where('user_id', $staffId)
                ->where('chapter_id', $chapterId)->where('role_type', $role)->where('status', 1)->countAllResults() > 0;
    }

    public static function checkIn($db, $row, $activity, $staffId)
    {
        if (!self::canCheckIn($db, $staffId, (int) ($activity['chapter_id'] ?? 0))) return 'forbidden';
        if (!$activity || (int) $activity['status'] !== 1 || (int) $activity['is_deleted'] !== 0
            || (int) $activity['is_approve'] !== 1 || $row['status'] !== 'confirmed') return 'invalid';
        if ($row['checked_in_at']) return 'ok';
        $now = self::now();
        $today = $now->format('Y-m-d');
        if (!$activity['start_date'] || $today < $activity['start_date'] || $today > $activity['end_date']) return 'date';
        $db->table('member_activity_registrations')->where('id', $row['id'])
            ->where('status', 'confirmed')->where('checked_in_at', null)
            ->update(array('checked_in_at' => $now->format('Y-m-d H:i:s'),
                'checked_in_by_user_id' => $staffId, 'updated_at' => $now->format('Y-m-d H:i:s')));
        if ($db->affectedRows() === 1) return 'ok';
        $current = $db->table('member_activity_registrations')->where('id', $row['id'])->get()->getRowArray();
        return ($current['checked_in_at'] ?? null) ? 'ok' : 'invalid';
    }
}
