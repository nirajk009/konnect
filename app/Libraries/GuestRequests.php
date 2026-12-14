<?php

namespace App\Libraries;

class GuestRequests
{
    public static function options($db, $hostId, $type)
    {
        return ParticipationBooking::catalog($db, $type, $hostId)
            ->join('member_activity_registrations as r', 'r.activity_id = activity.id')
            ->select('r.id as registration_id, activity.id as activity_id, activity.name, activity.address, '
                .'activity.start_date, activity.start_time, activity.end_date, activity.end_time')
            ->where('r.user_id', $hostId)->where('r.activity_type', $type)->where('r.status', 'confirmed')
            ->where('activity.start_date >=', '2000-01-01')
            ->where("CONCAT(CASE WHEN activity.end_date >= '2000-01-01' THEN activity.end_date ELSE activity.start_date END, "
                ."' ', COALESCE(activity.end_time, '23:59:59')) >=", MemberNotification::now());
    }

    public static function booking($db, $hostId, $registrationId)
    {
        // Serialize submissions for the same booking and recheck the current booking status.
        $registration = $db->query('SELECT activity_type FROM member_activity_registrations '
            ."WHERE id = ? AND user_id = ? AND status = 'confirmed' FOR UPDATE", array($registrationId, $hostId))->getRowArray();
        $type = $registration['activity_type'] ?? null;
        if (!in_array($type, array('event', 'workshop'), true)) return null;

        $row = self::options($db, $hostId, $type)->where('r.id', $registrationId)->get()->getRowArray();
        return $row ? self::formatBooking($type, $row) : null;
    }

    public static function formatBooking($type, $row)
    {
        return array('registration_id' => (int) $row['registration_id'], 'type' => $type,
            'activity_id' => (int) $row['activity_id'], 'title' => $row['name'],
            'location' => $row['address'], 'visit_at' => ParticipationBooking::dateTime($row, 'start'),
            'time_known' => !empty($row['start_time']));
    }

    public static function visitors($db, $hostId, $activeOnly = true)
    {
        $query = $db->table('login_master as v')
            ->join('visitor_admissions as a', 'a.visitor_id = v.id', 'left')
            ->join('member_activity_registrations as r', 'r.id = a.host_registration_id', 'left')
            ->where('v.created_by', $hostId)->where('v.role_type', 8)
            ->where('v.is_deleted', 0);
        return $activeOnly ? $query->where('v.status', 1) : $query;
    }

    public static function statusSql()
    {
        return "COALESCE(a.request_status, CASE a.admission_status WHEN 'admitted' THEN 'accepted' "
            ."WHEN 'rejected' THEN 'rejected' ELSE 'pending' END)";
    }

    public static function fields($query)
    {
        return $query->select('v.id, v.first_name, v.last_name, v.email, v.mobile_primary, v.profession, v.speciality, '
                .'v.visit_date, v.created_date, v.status as visitor_status, a.visit_at, a.event_title, a.host_registration_id, a.review_reason, '
                .'a.reviewed_at, r.activity_type, r.activity_id')
            ->select(self::statusSql().' AS request_status', false);
    }

    public static function review($db, $visitorId, $reviewer, $decision, $reason)
    {
        $db->transBegin();
        $notice = new MemberNotification();
        try {
            $row = $db->query('SELECT a.request_status, a.host_registration_id, v.created_by FROM visitor_admissions a '
                .'JOIN login_master v ON v.id = a.visitor_id WHERE a.visitor_id = ? AND v.role_type = 8 '
                .'AND v.is_deleted = 0 AND v.status = 1 FOR UPDATE', array($visitorId))->getRowArray();
            if (!$row || !$row['host_registration_id'] || $row['request_status'] !== 'pending') {
                throw new \DomainException('Only a pending guest request can be reviewed.');
            }
            $host = (int) $row['created_by'];
            if ($decision === 'accepted' && !self::booking($db, $host, (int) $row['host_registration_id'])) {
                throw new \DomainException('The host no longer has an eligible registration. You can reject the request.');
            }
            $now = MemberNotification::now();
            $db->table('visitor_admissions')->where('visitor_id', $visitorId)->update(array(
                'request_status' => $decision, 'review_reason' => $reason ?: null, 'reviewed_at' => $now,
                'reviewed_by' => $reviewer, 'updated_at' => $now, 'updated_by' => $reviewer
            ));
            $kind = 'guest_'.$decision;
            $title = 'Guest request '.$decision;
            $message = 'Your guest request was '.$decision.'.';
            $noticeId = $notice->record($db, $host, $kind, $title, $message, $visitorId, $reviewer);
            if (!$noticeId || !$db->transStatus() || !$db->transCommit()) {
                throw new \RuntimeException('Guest review could not be saved.');
            }
        } catch (\Throwable $error) {
            $db->transRollback();
            throw $error;
        }
        $notice->push($noticeId, $host, $kind, $title, $message, $visitorId);
    }
}
