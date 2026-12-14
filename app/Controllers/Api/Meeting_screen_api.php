<?php

namespace App\Controllers\Api;

use App\Controllers\ApiBaseController;
use App\Libraries\MemberMeetings;
use App\Libraries\MemberNotification;
use Config\Database;

class Meeting_screen_api extends ApiBaseController
{
    // Both source tables use unsigned INT IDs. Calendar IDs above that range belong to Eye-to-Eye.
    private const EYE_TO_EYE_ID_BASE = 4294967296;

    public $requireVersion = false;

    public function overview_get()
    {
        $date = (string) ($this->input->get('date') ?? '');
        $month = (string) ($this->input->get('month') ?: substr($date ?: $this->now(), 0, 7));
        $tab = (string) ($this->input->get('tab') ?: 'meetings');
        $scope = (string) ($this->input->get('scope') ?? '');
        $chapter = $this->input->get('chapter_id');
        $circle = $this->input->get('circle_id');
        $chapterId = $this->validId($chapter);
        $circleId = $this->validId($circle);
        $page = filter_var($this->input->get('page') ?: 1, FILTER_VALIDATE_INT);
        $perPage = filter_var($this->input->get('per_page') ?: 20, FILTER_VALIDATE_INT);
        if (!$this->monthIsValid($month) || !in_array($tab, array('meetings', 'notes'), true)
            || !$page || $page < 1 || !$perPage || $perPage < 1 || $perPage > 50) {
            return $this->failRequest('Use month=YYYY-MM, tab=meetings|notes, page>=1 and per_page=1..50.');
        }
        if ($date !== '' && (!$this->dateTimeIsValid($date.' 00:00:00') || substr($date, 0, 7) !== $month)) {
            return $this->failRequest('Use date=YYYY-MM-DD within the requested month.');
        }
        if (!in_array($scope, array('', 'chapter', 'circle', 'eye_to_eye'), true)
            || ($chapter !== null && !$chapterId) || ($circle !== null && !$circleId)
            || ($scope === 'chapter' && $circleId) || ($scope === 'eye_to_eye' && ($chapterId || $circleId))) {
            return $this->failRequest('Use scope=chapter|circle|eye_to_eye and group IDs only for group meetings.');
        }

        $start = $month.'-01 00:00:00';
        $end = date('Y-m-d H:i:s', strtotime($start.' +1 month'));
        $from = $date === '' ? $start : $date.' 00:00:00';
        $until = $date === '' ? $end : date('Y-m-d H:i:s', strtotime($from.' +1 day'));
        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        $meetings = MemberMeetings::visible($db, $userId);
        $this->filterScope($meetings, $scope, $chapterId, $circleId);
        $slots = $this->calendarSlots($db, $meetings, $userId, $scope, $chapterId || $circleId, $start, $end);
        $days = (clone $slots)->select('DATE(start_datetime) AS date, COUNT(*) AS count', false)
            ->groupBy('DATE(start_datetime)', false)->get()->getResultArray();
        $dayCounts = array_map('intval', array_column($days, 'count', 'date'));
        $meetingCount = $date === '' ? array_sum($dayCounts) : ($dayCounts[$date] ?? 0);
        $notes = (clone $meetings)->join('meeting_notes as n', 'n.meeting_id = m.id')
            ->where('n.user_id', $userId)->where('m.start_datetime >=', $from)->where('m.start_datetime <', $until);
        $noteCount = $scope === 'eye_to_eye' ? 0 : (clone $notes)->countAllResults();

        if ($tab === 'notes') {
            $rows = $noteCount === 0 ? array() : $notes
                ->select('n.id, n.meeting_id, n.title, n.body, n.created_at, n.updated_at, '
                    .'m.title as meeting_title, m.start_datetime')
                ->orderBy('n.updated_at', 'DESC')->orderBy('n.id', 'DESC')
                ->limit($perPage, ($page - 1) * $perPage)->get()->getResultArray();
            $items = array_map(array($this, 'formatNote'), $rows);
            $total = $noteCount;
        } else {
            $rows = $slots->select('id, source')
                ->where('start_datetime >=', $from)->where('start_datetime <', $until)
                ->orderBy('start_datetime', 'ASC')->orderBy('source', 'ASC')->orderBy('id', 'ASC')
                ->limit($perPage, ($page - 1) * $perPage)->get()->getResultArray();
            $items = $this->formatCalendarItems($db, $meetings, $rows, $userId);
            $total = $meetingCount;
        }

        $calendar = array();
        for ($day = new \DateTimeImmutable($start); $day->format('Y-m') === $month; $day = $day->modify('+1 day')) {
            $dayDate = $day->format('Y-m-d');
            $calendar[] = array('date' => $dayDate, 'count' => $dayCounts[$dayDate] ?? 0);
        }

        return $this->ok('Meetings and notes fetched.', array(
            'month' => $month, 'date' => $date ?: null, 'tab' => $tab, 'calendar' => $calendar,
            'counts' => array('meetings' => $meetingCount, 'notes' => $noteCount),
            'items' => $items,
            'pagination' => array('page' => (int) $page, 'per_page' => (int) $perPage,
                'total' => $total, 'total_pages' => (int) ceil($total / $perPage),
                'has_more' => $page * $perPage < $total)
        ));
    }

    public function schedule_options_get()
    {
        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        $options = $this->scheduleOptions($db, $userId);
        $audiences = array();
        foreach (array('chapter' => 'chapters', 'circle' => 'circles') as $scope => $key) {
            $groups = $options[$key];
            if (!$groups) continue;
            $column = $scope === 'chapter' ? 'a.chapter_id' : 'a.forum_id';
            $counts = $this->activeMemberships($db)->where('u.id !=', $userId)
                ->whereIn($column, array_column($groups, 'id'))
                ->select($column.' AS group_id, COUNT(DISTINCT u.id) AS invitee_count', false)
                ->groupBy($column)->get()->getResultArray();
            $countsByGroup = array_column($counts, 'invitee_count', 'group_id');
            foreach ($groups as $group) {
                $audiences[] = $group + array('scope' => $scope,
                    'invitee_count' => (int) ($countsByGroup[$group['id']] ?? 0));
            }
        }
        return $this->ok('Meeting groups fetched.', $options + array('audiences' => $audiences));
    }

    public function detail_get()
    {
        $id = $this->validId($this->input->get('meeting_id'));
        if (!$id) return $this->failRequest('Provide a valid meeting_id.');
        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        if ($id > self::EYE_TO_EYE_ID_BASE) {
            $row = $this->eyeToEyeSchedule($db, $userId)->where('b.id', $id - self::EYE_TO_EYE_ID_BASE)
                ->get()->getRowArray();
            if (!$row) return $this->failRequest('Meeting not found.', 404);
            return $this->ok('Meeting fetched.', $this->formatEyeToEyeMeeting($row, $userId) + array('notes' => array()));
        }
        $row = $this->meetingFields(MemberMeetings::visible($db, $userId, true))
            ->where('m.id', $id)->get()->getRowArray();
        if (!$row) return $this->failRequest('Meeting not found.', 404);
        $notes = $db->table('meeting_notes')->where('meeting_id', $id)->where('user_id', $userId)
            ->orderBy('updated_at', 'DESC')->get()->getResultArray();
        $meeting = $this->formatMeeting($db, $row, $userId);
        $meeting['notes'] = array_map(array($this, 'formatNote'), $notes);
        return $this->ok('Meeting fetched.', $meeting);
    }

    public function schedule_post()
    {
        $title = trim((string) $this->input->post('title'));
        $description = trim((string) $this->input->post('description'));
        $start = trim((string) $this->input->post('start_datetime'));
        $end = trim((string) $this->input->post('end_datetime'));
        $address = trim((string) ($this->input->post('address') ?? $this->input->post('location')));
        $meetUrl = trim((string) $this->input->post('meet_url'));
        $scope = (string) ($this->input->post('scope') ?? '');
        $invited = $this->input->post('invited_user_ids');
        if ($invited === null) $invited = array();
        if ($title === '' || mb_strlen($title) > 255 || mb_strlen($description) > 10000
            || !$this->dateTimeIsValid($start) || !$this->dateTimeIsValid($end) || $end <= $start
            || mb_strlen($meetUrl) > 500
            || !is_array($invited) || count($invited) > 20) {
            return $this->failRequest('Provide a title, valid start/end time, a link up to 500 characters, and up to 20 invitees.');
        }
        $userId = (int) $this->system_user_id;
        $db = Database::connect();
        $group = null;
        if ($scope !== '') {
            if (!in_array($scope, array('chapter', 'circle'), true) || $invited) {
                return $this->failRequest('Choose one chapter or circle for a group meeting.');
            }
            $groupId = $this->validId($this->input->post($scope.'_id'));
            if (!$groupId || $this->input->post($scope === 'chapter' ? 'circle_id' : 'chapter_id') !== null) {
                return $this->failRequest('Provide only the selected chapter_id or circle_id.');
            }
            $options = $this->scheduleOptions($db, $userId);
            $groups = array_column($options[$scope === 'chapter' ? 'chapters' : 'circles'], null, 'id');
            $group = $groups[$groupId] ?? null;
            if (!$group) return $this->failRequest('You can only schedule meetings for your active groups.', 403);
            if (mb_strlen($address) > 1000) return $this->failRequest('Location must be at most 1,000 characters.');
            if ($meetUrl !== '' && !MemberMeetings::validMeetUrl($meetUrl)) {
                return $this->failRequest('Use an HTTPS Google Meet URL.');
            }
        } elseif ($this->input->post('chapter_id') !== null || $this->input->post('circle_id') !== null) {
            return $this->failRequest('Provide scope=chapter or circle when selecting a group.');
        }
        $ids = array();
        foreach ($invited as $value) {
            $id = $this->validId($value);
            if (!$id) return $this->failRequest('Invitee IDs must be positive integers.');
            if ($id !== $userId) $ids[$id] = $id;
        }
        if ($group) {
            $members = $this->activeMemberships($db)->select('u.id')->distinct()->where('u.id !=', $userId)
                ->where($scope === 'chapter' ? 'a.chapter_id' : 'a.forum_id', $group['id'])->get()->getResultArray();
            $ids = array_map('intval', array_column($members, 'id'));
        } elseif ($ids) {
            $valid = $db->table('login_master')->select('id')->whereIn('id', array_values($ids))
                ->where('status', 1)->where('is_deleted', 0)->get()->getResultArray();
            if (count($valid) !== count($ids)) return $this->failRequest('One or more invitees are not active members.');
        }
        $now = $this->now();
        $db->transStart();
        $db->table('meetings')->insert(array(
            'meeting_type' => $scope === 'circle' ? 3 : 1, 'title' => $title, 'description' => $description,
            'member_group_scheduled' => $group ? 1 : 0, 'meeting_date' => substr($start, 0, 10),
            'start_datetime' => $start, 'end_datetime' => $end,
            'address' => $address ?: null, 'meet_url' => $meetUrl ?: null,
            'created_by' => $userId, 'created_date' => $now, 'is_approved' => 2, 'status' => 1
        ));
        $meetingId = (int) $db->insertID();
        if ($group) {
            $db->table('chapter_forum_meeting_transaction')->insert(array(
                'meeting_id' => $meetingId, 'chapter_id' => $scope === 'chapter' ? $group['id'] : $group['chapter_id'],
                'forum_id' => $scope === 'circle' ? $group['id'] : 0,
                'created_by' => $userId, 'created_date' => $now, 'status' => 1
            ));
        }
        foreach (array_merge(array($userId), array_values($ids)) as $memberId) {
            $db->table('meeting_invite_users')->insert(array(
                'meeting_id' => $meetingId, 'user_id' => $memberId,
                'is_invitation_sent' => $memberId === $userId ? 0 : 1,
                'is_accepted' => $memberId === $userId ? 1 : 0,
                'created_by' => $userId, 'created_date' => $now, 'status' => 1
            ));
        }
        $notifications = array();
        if ($group && $ids) {
            $notice = new MemberNotification();
            $noticeTitle = $scope === 'chapter' ? 'Chapter meeting invitation' : 'Circle meeting invitation';
            $message = $notice->memberName($userId).' invited you to '.$title.' on '
                .date('d M Y, g:i A', strtotime($start)).' IST.';
            foreach ($ids as $id) {
                $notifications[$id] = $notice->record($db, $id, 'meeting_invited', $noticeTitle, $message, $meetingId, $userId);
                if (!$notifications[$id]) {
                    $db->transRollback();
                    return $this->failRequest('Meeting invitations could not be saved.', 500);
                }
            }
        }
        if (!$db->transComplete() || !$meetingId) return $this->failRequest('Meeting could not be saved.', 500);
        foreach ($notifications as $id => $noticeId) {
            if ($noticeId) $notice->push($noticeId, $id, 'meeting_invited', $noticeTitle, $message, $meetingId);
        }
        return $this->ok('Meeting scheduled.', array('meeting_id' => $meetingId, 'invited_count' => count($ids),
            'audience' => $group ? $group + array('scope' => $scope) : null), 201);
    }

    public function respond_post()
    {
        $id = $this->validId($this->input->post('meeting_id'));
        $answer = (string) $this->input->post('response');
        if (!$id || !in_array($answer, array('accept', 'decline'), true)) {
            return $this->failRequest('Provide meeting_id and response=accept or decline.');
        }
        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        $meeting = $db->table('meetings')->select('id, created_by')->where('id', $id)
            ->where('status', 1)->whereIn('is_approved', array(1, 2))->get()->getRowArray();
        $invite = $db->table('meeting_invite_users')->select('id')->where('meeting_id', $id)
            ->where('user_id', $userId)->where('status', 1)->orderBy('id', 'DESC')->get()->getRowArray();
        if (!$meeting || !$invite || (int) $meeting['created_by'] === $userId) {
            return $this->failRequest('Invitation not found.', 404);
        }
        $saved = $db->table('meeting_invite_users')->where('meeting_id', $id)->where('user_id', $userId)
            ->where('status', 1)->update(array('is_accepted' => $answer === 'accept' ? 1 : 2,
                'modified_by' => $userId, 'modified_date' => $this->now()));
        if (!$saved) return $this->failRequest('Meeting response could not be saved.', 500);
        return $this->ok('Meeting response saved.', array('meeting_id' => $id, 'response' => $answer,
            'my_response' => $answer === 'accept' ? 'accepted' : 'declined'));
    }

    public function save_note_post()
    {
        $id = $this->validId($this->input->post('meeting_id'));
        $noteId = $this->input->post('note_id') ? $this->validId($this->input->post('note_id')) : null;
        $title = trim((string) $this->input->post('title'));
        $body = trim((string) $this->input->post('body'));
        if (!$id || ($this->input->post('note_id') && !$noteId) || $title === '' || $body === ''
            || mb_strlen($title) > 150 || mb_strlen($body) > 20000) {
            return $this->failRequest('Provide meeting_id, title (up to 150), and body (up to 20000).');
        }
        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        if (!MemberMeetings::visible($db, $userId)->where('m.id', $id)->countAllResults()) {
            return $this->failRequest('Meeting not found.', 404);
        }
        $fields = array('title' => $title, 'body' => $body, 'updated_at' => $this->now());
        if ($noteId) {
            $query = $db->table('meeting_notes')->where('id', $noteId)->where('meeting_id', $id)
                ->where('user_id', $userId);
            if (!$query->countAllResults()) return $this->failRequest('Note not found.', 404);
            $db->table('meeting_notes')->where('id', $noteId)->where('user_id', $userId)->update($fields);
            $status = 200;
        } else {
            $fields['meeting_id'] = $id;
            $fields['user_id'] = $userId;
            $fields['created_at'] = $fields['updated_at'];
            $db->table('meeting_notes')->insert($fields);
            $noteId = (int) $db->insertID();
            $status = 201;
        }
        return $this->ok('Meeting note saved.', array('id' => $noteId, 'meeting_id' => $id,
            'title' => $title, 'body' => $body, 'updated_at' => $fields['updated_at']), $status);
    }

    public function delete_note_post()
    {
        $noteId = $this->validId($this->input->post('note_id'));
        if (!$noteId) return $this->failRequest('Provide a valid note_id.');
        $db = Database::connect();
        $row = $db->table('meeting_notes')->select('id, meeting_id')->where('id', $noteId)
            ->where('user_id', (int) $this->system_user_id)->get()->getRowArray();
        if (!$row) return $this->failRequest('Note not found.', 404);
        $db->table('meeting_notes')->where('id', $noteId)
            ->where('user_id', (int) $this->system_user_id)->delete();
        return $this->ok('Meeting note deleted.', array('note_id' => $noteId,
            'meeting_id' => (int) $row['meeting_id']));
    }

    private function calendarSlots($db, $meetings, $userId, $scope, $hasGroupFilter, $start, $end)
    {
        $slots = (clone $meetings)->select("m.id, m.start_datetime, 'meeting' AS source", false)
            ->where('m.start_datetime >=', $start)->where('m.start_datetime <', $end);
        if ($scope === 'eye_to_eye' || ($scope === '' && !$hasGroupFilter)) {
            $eyeToEye = $this->eyeToEyeSchedule($db, $userId, false)
                ->select("b.id, TIMESTAMP(e.eye_to_eye_date, COALESCE(e.meeting_time, '00:00:00')) AS start_datetime, 'eye_to_eye' AS source", false)
                ->where('e.eye_to_eye_date >=', substr($start, 0, 10))
                ->where('e.eye_to_eye_date <', substr($end, 0, 10));
            $slots = $scope === 'eye_to_eye' ? $eyeToEye : $slots->unionAll($eyeToEye);
        }
        return $db->newQuery()->fromSubquery($slots, 'calendar_slots');
    }

    private function eyeToEyeSchedule($db, $userId, $withDetails = true)
    {
        $query = $db->table('business_payment_transaction AS b')
            ->join('business_eyetoeye_transaction AS e', 'e.business_payment_id = b.id')
            ->where('b.business_type', 3)->where('b.status', 1)->where('b.is_deleted', 0)
            ->where('e.status', 1)->where('e.is_deleted', 0)->where('e.is_approved', 2)
            ->where('e.eye_to_eye_date >=', '2000-01-01')->where('e.eye_to_eye_date <', '2101-01-01')
            ->groupStart()->where('b.from_user_id', $userId)->orWhere('b.to_user_id', $userId)->groupEnd();
        if ($withDetails) {
            $query->select('b.id, b.from_user_id, b.to_user_id, e.eye_to_eye_date, e.meeting_time, e.meet_url, '
                    .'e.meeting_title, e.location, e.topic_of_discussion, h.first_name AS host_first, '
                    .'h.last_name AS host_last, h.profile_photo AS host_photo, '
                    .'g.first_name AS guest_first, g.last_name AS guest_last, g.profile_photo AS guest_photo')
                ->join('login_master AS h', 'h.id = b.from_user_id', 'left')
                ->join('login_master AS g', 'g.id = b.to_user_id', 'left');
        }
        return $query;
    }

    private function formatCalendarItems($db, $meetings, $slots, $userId)
    {
        $meetingIds = array();
        $eyeToEyeIds = array();
        foreach ($slots as $slot) {
            if ($slot['source'] === 'eye_to_eye') {
                $eyeToEyeIds[] = $slot['id'];
            } else {
                $meetingIds[] = $slot['id'];
            }
        }
        $meetingRows = $meetingIds ? $this->meetingFields($meetings)->whereIn('m.id', $meetingIds)->get()->getResultArray() : array();
        $eyeToEyeRows = $eyeToEyeIds ? $this->eyeToEyeSchedule($db, $userId)->whereIn('b.id', $eyeToEyeIds)->get()->getResultArray() : array();
        $meetingsById = array_column($meetingRows, null, 'id');
        $eyeToEyeById = array_column($eyeToEyeRows, null, 'id');
        $items = array();
        foreach ($slots as $slot) {
            $id = $slot['id'];
            if ($slot['source'] === 'eye_to_eye') {
                if (isset($eyeToEyeById[$id])) $items[] = $this->formatEyeToEyeMeeting($eyeToEyeById[$id], $userId);
            } elseif (isset($meetingsById[$id])) {
                $items[] = $this->formatMeeting($db, $meetingsById[$id], $userId);
            }
        }
        return $items;
    }

    private function formatEyeToEyeMeeting($row, $userId)
    {
        $photoBase = $this->config->item('user_pic_thumb_url');
        $host = array('user_id' => (int) $row['from_user_id'],
            'name' => trim($row['host_first'].' '.$row['host_last']),
            'photo_url' => $row['host_photo'] ? $photoBase.$row['host_photo'] : null);
        $guest = array('user_id' => (int) $row['to_user_id'],
            'name' => trim($row['guest_first'].' '.$row['guest_last']),
            'photo_url' => $row['guest_photo'] ? $photoBase.$row['guest_photo'] : null);
        $start = $row['eye_to_eye_date'].' '.($row['meeting_time'] ?: '00:00:00');
        $now = $this->now();
        $today = substr($now, 0, 10);
        return array(
            'id' => self::EYE_TO_EYE_ID_BASE + (int) $row['id'],
            'source' => 'eye_to_eye', 'activity_id' => (int) $row['id'],
            'title' => $row['meeting_title'] ?: 'Eye-to-Eye Meeting',
            'description' => trim(strip_tags((string) $row['topic_of_discussion'])),
            'meeting_type' => null, 'meeting_type_label' => 'Eye-to-Eye Meeting', 'scope' => 'eye_to_eye',
            'chapters' => array(), 'circles' => array(),
            'creator' => $host, 'is_creator' => $host['user_id'] === $userId,
            'start_datetime' => $start, 'end_datetime' => null, 'is_all_day' => !$row['meeting_time'],
            'location' => $row['location'] ?: null, 'meet_url' => $row['meet_url'] ?: null,
            'join_enabled' => (bool) $row['meet_url'] && $row['eye_to_eye_date'] === $today && $start <= $now,
            'status' => $row['eye_to_eye_date'] < $today ? 'completed' : 'confirmed',
            'my_response' => 'accepted', 'can_respond' => false, 'respond_endpoint' => null, 'accepted_count' => 2,
            'attendees' => array($host + array('response' => 'accepted'), $guest + array('response' => 'accepted')),
            'notes_count' => 0, 'latest_note' => null
        );
    }

    private function filterScope($query, $scope, $chapterId, $circleId)
    {
        if ($scope === 'chapter') $query->whereIn('m.meeting_type', array(1, 2));
        if ($scope === 'circle' || $circleId) $query->whereIn('m.meeting_type', array(3, 4));
        if (!$chapterId && !$circleId) return;

        $group = 'EXISTS (SELECT 1 FROM chapter_forum_meeting_transaction AS g WHERE g.meeting_id = m.id AND g.status = 1';
        if ($chapterId) $group .= ' AND g.chapter_id = '.$chapterId;
        if ($circleId) $group .= ' AND g.forum_id = '.$circleId;
        $query->where($group.')', null, false);
    }

    private function activeMemberships($db)
    {
        return $db->table('user_chapter_forum_transaction as a')
            ->join('login_master as u', 'u.id = a.user_id')
            ->where('a.status', 1)->where('u.status', 1)->where('u.is_deleted', 0)
            ->whereIn('u.role_type', array(3, 4, 5, 6, 7));
    }

    private function scheduleOptions($db, $userId)
    {
        $mine = $this->activeMemberships($db)->where('a.user_id', $userId);
        $chapters = (clone $mine)->select('c.id, c.name')->distinct()
            ->join('chapter_management as c', 'c.id = a.chapter_id')->where('c.status', 1)
            ->orderBy('c.name')->get()->getResultArray();
        $circles = $mine->select('f.id, f.name, c.id as chapter_id, c.name as chapter_name')->distinct()
            ->join('forum_management as f', 'f.id = a.forum_id')
            ->join('chapter_management as c', 'c.id = f.chapter_id')
            ->where('f.status', 1)->where('f.is_deleted', 0)->where('c.status', 1)
            ->orderBy('f.name')->get()->getResultArray();
        foreach ($chapters as &$chapter) $chapter['id'] = (int) $chapter['id'];
        foreach ($circles as &$circle) {
            $circle['id'] = (int) $circle['id'];
            $circle['chapter_id'] = (int) $circle['chapter_id'];
        }
        return array('chapters' => $chapters, 'circles' => $circles);
    }

    private function meetingFields($query)
    {
        return $query->select('m.id, m.meeting_type, m.title, m.description, m.start_datetime, m.end_datetime, '
                .'m.address, m.meet_url, m.created_by, mt.name as type_name, '
                .'creator.first_name, creator.last_name, creator.profile_photo')
            ->join('meeting_type as mt', 'mt.id = m.meeting_type', 'left')
            ->join('login_master as creator', 'creator.id = m.created_by', 'left');
    }

    private function formatMeeting($db, $row, $userId)
    {
        $invites = $db->table('meeting_invite_users as i')
            ->select('i.user_id, i.is_accepted, u.first_name, u.last_name, u.profile_photo')
            ->join('login_master as u', 'u.id = i.user_id')
            ->where('i.meeting_id', $row['id'])->where('i.status', 1)
            ->where('u.is_deleted', 0)->orderBy('i.id', 'DESC')
            ->get()->getResultArray();
        $attendees = array();
        $seen = array();
        $accepted = 0;
        $isCreator = (int) $row['created_by'] === $userId;
        $myResponse = $isCreator ? 1 : 0;
        foreach ($invites as $invite) {
            if (isset($seen[$invite['user_id']])) continue;
            $seen[$invite['user_id']] = true;
            $state = (int) $invite['is_accepted'];
            if ($state === 1) $accepted++;
            if ((int) $invite['user_id'] === $userId) $myResponse = $state;
            $attendees[] = array('user_id' => (int) $invite['user_id'],
                'name' => trim($invite['first_name'].' '.$invite['last_name']),
                'photo_url' => $invite['profile_photo']
                    ? $this->config->item('user_pic_thumb_url').$invite['profile_photo'] : null,
                'response' => $state === 1 ? 'accepted' : ($state === 2 ? 'declined' : 'pending'));
        }
        $notes = $db->table('meeting_notes')->select('id, title, body, updated_at')
            ->where('meeting_id', $row['id'])->where('user_id', $userId)
            ->orderBy('updated_at', 'DESC')->orderBy('id', 'DESC')->get()->getResultArray();
        $groups = $db->table('chapter_forum_meeting_transaction as g')
            ->select('c.id as chapter_id, c.name as chapter_name, f.id as circle_id, f.name as circle_name')
            ->join('chapter_management as c', 'c.id = g.chapter_id', 'left')
            ->join('forum_management as f', 'f.id = g.forum_id', 'left')
            ->where('g.meeting_id', $row['id'])->where('g.status', 1)->distinct()->get()->getResultArray();
        $chapters = array();
        $circles = array();
        foreach ($groups as $group) {
            if ($group['chapter_id']) {
                $chapters[$group['chapter_id']] = array('id' => (int) $group['chapter_id'], 'name' => $group['chapter_name']);
            }
            if ($group['circle_id']) {
                $circles[$group['circle_id']] = array('id' => (int) $group['circle_id'], 'name' => $group['circle_name']);
            }
        }
        $now = $this->now();
        $status = $row['end_datetime'] < $now ? 'completed'
            : ($myResponse === 1 ? 'confirmed' : 'scheduled');
        $canRespond = !$isCreator && isset($seen[$userId]);
        return array(
            'id' => (int) $row['id'], 'source' => 'meeting', 'title' => $row['title'],
            'description' => trim(strip_tags((string) $row['description'])),
            'meeting_type' => (int) $row['meeting_type'], 'meeting_type_label' => $row['type_name'],
            'scope' => in_array((int) $row['meeting_type'], array(3, 4), true) ? 'circle' : 'chapter',
            'chapters' => array_values($chapters), 'circles' => array_values($circles),
            'creator' => $row['created_by'] ? array('user_id' => (int) $row['created_by'],
                'name' => trim($row['first_name'].' '.$row['last_name']),
                'photo_url' => $row['profile_photo'] ? $this->config->item('user_pic_thumb_url').$row['profile_photo'] : null) : null,
            'is_creator' => $isCreator,
            'start_datetime' => $row['start_datetime'], 'end_datetime' => $row['end_datetime'],
            'location' => $row['address'] ?: null, 'meet_url' => $row['meet_url'] ?: null,
            'join_enabled' => $row['meet_url'] && $row['start_datetime'] <= $now
                && $row['end_datetime'] >= $now && $myResponse === 1,
            'status' => $status, 'my_response' => $myResponse === 1 ? 'accepted' : ($myResponse === 2 ? 'declined' : 'pending'),
            'can_respond' => $canRespond, 'respond_endpoint' => $canRespond ? '/api/meeting_screen_api/respond' : null,
            'accepted_count' => $accepted, 'attendees' => $attendees,
            'notes_count' => count($notes),
            'latest_note' => $notes ? array('id' => (int) $notes[0]['id'],
                'title' => $notes[0]['title'], 'excerpt' => mb_substr($notes[0]['body'], 0, 180)) : null
        );
    }

    private function formatNote($row)
    {
        return array('id' => (int) $row['id'], 'meeting_id' => (int) $row['meeting_id'],
            'meeting_title' => $row['meeting_title'] ?? null, 'meeting_start' => $row['start_datetime'] ?? null,
            'title' => $row['title'], 'body' => $row['body'],
            'created_at' => $row['created_at'], 'updated_at' => $row['updated_at']);
    }

    private function monthIsValid($month)
    {
        return preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month) === 1;
    }

    private function dateTimeIsValid($value)
    {
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $value);
        return $date && $date->format('Y-m-d H:i:s') === $value;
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

    private function ok($message, $data, $status = 200)
    {
        return $this->response(array('success' => true, 'status' => $status,
            'message' => $message, 'data' => $data), $status);
    }

    private function failRequest($message, $status = 400)
    {
        return $this->response(array('success' => false, 'status' => $status,
            'message' => $message, 'data' => array()), $status);
    }
}
