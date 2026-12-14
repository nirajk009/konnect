<?php

namespace App\Controllers\Api;

use App\Controllers\ApiBaseController;
use App\Libraries\ParticipationBooking;
use Config\Database;

class Participation_api extends ApiBaseController
{
    public $requireVersion = false;

    public function events_get() { return $this->listItems('event'); }
    public function saved_events_get() { return $this->listItems('event', true); }
    public function workshops_get() { return $this->listItems('workshop'); }
    public function event_get() { return $this->itemDetail('event'); }
    public function workshop_get() { return $this->itemDetail('workshop'); }
    public function register_event_post() { return $this->register('event'); }
    public function enroll_workshop_post() { return $this->register('workshop'); }
    public function event_status_get() { return $this->status('event'); }
    public function workshop_status_get() { return $this->status('workshop'); }

    public function save_event_post()
    {
        $data = $this->request->getJSON(true);
        if (!is_array($data)) $data = $this->request->getPost();
        $id = $this->id($data['event_id'] ?? null);
        $saved = filter_var($data['saved'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        if (!$id || $saved === null) return $this->error('Provide event_id and saved=true|false.');

        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        if ($saved && !$this->availableItem('event', $id)) return $this->error('Event not available.', 404);
        $exists = $db->table('member_saved_events')->where('user_id', $userId)
            ->where('event_id', $id)->countAllResults() > 0;
        if ($saved && !$exists) {
            $db->table('member_saved_events')->insert(array(
                'user_id' => $userId, 'event_id' => $id, 'created_at' => $this->now()
            ));
        } elseif (!$saved && $exists) {
            $db->table('member_saved_events')->where('user_id', $userId)
                ->where('event_id', $id)->delete();
        }
        return $this->ok($saved ? 'Event saved.' : 'Event unsaved.',
            array('event_id' => $id, 'saved' => $saved));
    }

    public function my_get()
    {
        $type = $this->input->get('type') ?: 'all';
        $status = $this->input->get('status') ?: 'all';
        if (!in_array($type, array('all', 'event', 'workshop'), true)) return $this->error('type must be all, event or workshop.');
        if (!in_array($status, array('all', 'upcoming', 'past', 'cancelled'), true)) {
            return $this->error('status must be all, upcoming, past or cancelled.');
        }
        $paging = $this->paging(100);
        if (!$paging) return $this->error('Use page >= 1 and per_page from 1 to 100.');
        list($page, $perPage) = $paging;
        $db = Database::connect();
        $query = $db->table('member_activity_registrations as r')
            ->join('event_management as e', "e.id = r.activity_id AND r.activity_type = 'event'", 'left')
            ->join('workshop_management as w', "w.id = r.activity_id AND r.activity_type = 'workshop'", 'left')
            ->where('r.user_id', (int) $this->system_user_id);
        if ($type !== 'all') $query->where('r.activity_type', $type);
        if ($status === 'cancelled') {
            $query->where('r.status', 'cancelled');
        } elseif ($status !== 'all') {
            $query->where('r.status !=', 'cancelled');
            $end = "CONCAT(COALESCE(e.end_date, w.end_date, '2000-01-01'), ' ', COALESCE(e.end_time, w.end_time, '23:59:59'))";
            $operator = $status === 'upcoming' ? ' >= ' : ' < ';
            $query->where($end.$operator.$db->escape($this->now()), null, false);
        }
        $total = $query->countAllResults(false);
        $query->select('r.*');
        foreach (array('name', 'category', 'image', 'start_date', 'end_date', 'start_time', 'end_time', 'address', 'latitude', 'longitude') as $field) {
            $query->select("COALESCE(e.$field, w.$field) as $field", false);
        }
        $rows = $query->orderBy('r.created_at', 'DESC')->orderBy('r.id', 'DESC')
            ->limit($perPage, ($page - 1) * $perPage)->get()->getResultArray();
        $items = array();
        foreach ($rows as $row) {
            $items[] = $this->formatRegistration($row) + array(
                'title' => $row['name'], 'category' => ParticipationBooking::category($row['activity_type'], $row['category']),
                'image_url' => ParticipationBooking::imageUrl($row['activity_type'], $row['image']),
                'start_date' => $row['start_date'], 'end_date' => $row['end_date'],
                'start_time' => $row['start_time'], 'end_time' => $row['end_time'],
                'location' => $row['address'], 'venue_coordinates' => ParticipationBooking::coordinates($row),
                'receipt_pdf_url' => null
            );
        }
        return $this->ok('Your registrations fetched.', $this->pageData($items, $page, $perPage, $total));
    }

    private function listItems($type, $onlySaved = false)
    {
        $paging = $this->paging(20);
        if (!$paging) return $this->error('Use page >= 1 and per_page from 1 to 50.');
        list($page, $perPage) = $paging;
        $filter = $this->input->get('filter') ?: 'all';
        if ($filter === 'free_access') $filter = 'free';
        if ($type === 'workshop' && $filter === 'live_interactive') $filter = 'live';
        $filters = array_merge(array('all', 'upcoming', 'free', 'paid'), array_keys(ParticipationBooking::categories($type)));
        if ($type === 'workshop') $filters[] = 'live';
        if (!in_array($filter, $filters, true)) return $this->error('Unsupported filter for '.$type.'s.');
        $search = $this->input->get('q') ?? '';
        if (!is_string($search) || mb_strlen($search) > 150) return $this->error('q must be at most 150 characters.');
        $chapter = $this->input->get('chapter_id');
        if ($chapter !== null && !$this->id($chapter)) return $this->error('Provide a valid chapter_id.');
        $circle = $this->input->get('circle_id');
        if ($circle !== null && !$this->id($circle)) return $this->error('Provide a valid circle_id.');
        $db = Database::connect();
        $savedIds = $type === 'event' ? $this->savedEventIds() : array();
        if ($onlySaved && !$savedIds) {
            return $this->ok('Saved events fetched.', $this->pageData(array(), $page, $perPage, 0));
        }
        $query = ParticipationBooking::catalog($db, $type, (int) $this->system_user_id)
            ->where('activity.end_date >=', $this->today());
        if ($onlySaved) $query->whereIn('activity.id', array_keys($savedIds));
        if ($chapter !== null) $query->where('activity.chapter_id', (int) $chapter);
        if ($circle !== null) $query->where('activity.circle_id', (int) $circle);
        $search = trim($search);
        if ($search !== '') {
            $query->groupStart()->like('activity.name', $search)->orLike('activity.address', $search)
                ->orLike('city.city_name', $search);
            if ($type === 'workshop') {
                $query->orLike('activity.description', $search)->orLike('activity.agenda', $search)
                    ->orLike('activity.highlights', $search)
                    ->orLike(new \CodeIgniter\Database\RawSql("CONCAT_WS(' ', owner.first_name, owner.last_name)"), $search);
            }
            $query->groupEnd();
        }
        if ($filter === 'free') {
            $query->where('COALESCE(activity.registration_fees, 0) <= 0', null, false);
        } elseif ($filter === 'paid') {
            $query->where('activity.registration_fees >', 0);
        } elseif ($filter === 'upcoming') {
            $query->where("CONCAT(activity.start_date, ' ', COALESCE(activity.start_time, '00:00:00')) >= "
                .$db->escape($this->now()), null, false);
        } elseif ($filter === 'live') {
            $query->where('activity.is_live', 1);
        } elseif ($filter !== 'all') {
            $query->where('activity.category', $filter);
        }
        $total = $query->countAllResults(false);
        $rows = ParticipationBooking::selectItem($query)
            ->orderBy('activity.start_date', 'ASC')->orderBy('activity.start_time', 'ASC')->orderBy('activity.id', 'ASC')
            ->limit($perPage, ($page - 1) * $perPage)->get()->getResultArray();
        list($counts, $registrations) = ParticipationBooking::bookingContext(
            $db, $type, array_column($rows, 'id'), (int) $this->system_user_id
        );
        $items = array();
        foreach ($rows as $row) {
            $id = $row['id'];
            $items[] = ParticipationBooking::card($type, $row, $counts[$id] ?? 0,
                $registrations[$id] ?? null, isset($savedIds[$id]));
        }
        return $this->ok($onlySaved ? 'Saved events fetched.' : ucfirst($type).'s fetched.',
            $this->pageData($items, $page, $perPage, $total));
    }

    private function itemDetail($type)
    {
        $id = $this->id($this->input->get($type.'_id'));
        if (!$id) return $this->error('Provide a valid '.$type.'_id.');
        $db = Database::connect();
        $item = ParticipationBooking::selectItem(ParticipationBooking::catalog($db, $type, (int) $this->system_user_id))
            ->where('activity.id', $id)->get()->getRowArray();
        if (!$item) return $this->error(ucfirst($type).' not found.', 404);
        $savedIds = $type === 'event' ? $this->savedEventIds() : array();
        list($counts, $registrations) = ParticipationBooking::bookingContext($db, $type, array($id), (int) $this->system_user_id);
        $card = ParticipationBooking::card(
            $type, $item, $counts[$id] ?? 0, $registrations[$id] ?? null, isset($savedIds[$id]), true
        );
        $card['pass'] = $this->attendeePass($db, $registrations[$id] ?? null);
        return $this->ok(ucfirst($type).' fetched.', $card);
    }

    private function register($type)
    {
        $id = $this->id($this->input->post($type.'_id'));
        $methodInput = $this->input->post('payment_method');
        $method = is_string($methodInput) ? strtolower(trim($methodInput)) : '';
        $notes = $this->input->post('notes') ?? '';
        if (!$id || !in_array($method, array('free', 'cash', 'online'), true)) {
            return $this->error('Provide '.$type.'_id and payment_method=free|cash|online.');
        }
        if (!is_string($notes) || mb_strlen($notes) > 500) return $this->error('notes must be at most 500 characters.');
        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        $db->transBegin();
        try {
            // Bookings for the same activity take turns checking the last available seat.
            $table = ParticipationBooking::table($type);
            $item = $db->query("SELECT * FROM $table WHERE id = ? FOR UPDATE", array($id))->getRowArray();
            $failure = $this->bookingError($db, $type, $id, $item, $userId, $method);
            if ($failure) {
                $db->transRollback();
                return $this->error($failure[0], $failure[1]);
            }
            $now = $this->now();
            $status = $method === 'free' ? 'confirmed' : ($method === 'cash' ? 'pending_cash' : 'pending_online');
            $db->table('member_activity_registrations')->insert(array(
                'activity_type' => $type, 'activity_id' => $id, 'user_id' => $userId,
                'payment_method' => $method, 'amount' => max(0, (int) $item['registration_fees']),
                'payment_status' => $method === 'free' ? 'not_required' : 'pending',
                'status' => $status, 'payment_url' => $method === 'online' ? $item['payment_url'] : null,
                'notes' => trim($notes) ?: null,
                'pass_code' => $method === 'free' ? bin2hex(random_bytes(16)) : null,
                'created_at' => $now, 'updated_at' => $now,
                'confirmed_at' => $method === 'free' ? $now : null
            ));
            $registrationId = (int) $db->insertID();
            if (!$db->transStatus() || !$registrationId || !$db->transCommit()) {
                throw new \RuntimeException('Registration transaction failed.');
            }
        } catch (\Throwable $error) {
            $db->transRollback();
            log_message('error', 'Activity registration failed: '.$error->getMessage());
            return $this->error('Registration could not be saved.', 500);
        }
        $row = $db->table('member_activity_registrations')->where('id', $registrationId)->get()->getRowArray();
        $result = $this->formatRegistration($row);
        $result['pass'] = $this->attendeePass($db, $row);
        return $this->ok('Registration saved.', $result, 201);
    }

    private function bookingError($db, $type, $id, $item, $userId, $method)
    {
        $now = $this->now();
        if (!$item || (int) $item['status'] !== 1 || (int) $item['is_deleted'] !== 0 || (int) $item['is_approve'] !== 1) {
            return array(ucfirst($type).' not available for registration.', 404);
        }
        if (!$db->table(ParticipationBooking::table($type).' as activity')->where('activity.id', $id)
            ->where(ParticipationBooking::audienceCondition('activity', $userId), null, false)->countAllResults()) {
            return array(ucfirst($type).' not available for registration.', 404);
        }
        $active = $db->table('member_activity_registrations')->where('activity_type', $type)
            ->where('activity_id', $id)->where('active_user_id', $userId)->countAllResults();
        if ($active) return array('You are already registered. Fetch your registration status.', 409);
        $deadline = ParticipationBooking::deadline($item);
        if (!$deadline || $now >= $deadline || $now > ParticipationBooking::dateTime($item, 'end')) {
            return array('The RSVP deadline has passed.', 400);
        }
        $amount = max(0, (int) $item['registration_fees']);
        if ($amount === 0 && $method !== 'free') return array('This activity is free; choose free.', 400);
        if ($amount > 0 && $method === 'free') return array('Payment required. Free registration is not available for this activity.', 400);
        if ($method === 'online' && empty($item['payment_url'])) {
            return array('Online payment link is not configured for this activity.', 409);
        }
        if ($item['seats_total'] !== null) {
            $booked = $db->table('member_activity_registrations')->where('activity_type', $type)
                ->where('activity_id', $id)->where('active_user_id IS NOT NULL', null, false)->countAllResults();
            if ($booked >= (int) $item['seats_total']) return array('Registration closed. All seats have been filled.', 400);
        }
        return null;
    }

    public function cancel_post()
    {
        $id = $this->id($this->input->post('registration_id'));
        $reason = $this->input->post('reason') ?? '';
        if (!$id || !is_string($reason) || mb_strlen($reason) > 500) {
            return $this->error('Provide registration_id and an optional reason of at most 500 characters.');
        }
        $db = Database::connect();
        $row = $db->table('member_activity_registrations')->where('id', $id)
            ->where('user_id', (int) $this->system_user_id)->get()->getRowArray();
        if (!$row) return $this->error('Registration not found.', 404);
        if ($row['status'] === 'cancelled') return $this->ok('Registration is already cancelled.', $this->formatRegistration($row));
        $activity = $db->table(ParticipationBooking::table($row['activity_type']))
            ->where('id', $row['activity_id'])->get()->getRowArray();
        $now = $this->now();
        $deadline = $activity ? ParticipationBooking::deadline($activity) : null;
        if ($row['checked_in_at']) return $this->error('A checked-in booking cannot be cancelled.', 409);
        if ($row['status'] === 'confirmed' && $row['payment_status'] !== 'not_required') {
            return $this->error('Contact the organizer to cancel a paid booking.', 409);
        }
        if (!$deadline || $now >= $deadline) return $this->error('The cancellation deadline has passed.', 400);
        $db->table('member_activity_registrations')->where('id', $id)->where('user_id', (int) $this->system_user_id)
            ->where('status', $row['status'])->where('payment_status', $row['payment_status'])->where('checked_in_at', null)
            ->update(array('status' => 'cancelled', 'pass_code' => null, 'cancelled_at' => $now,
                'cancellation_reason' => trim($reason) ?: null, 'updated_at' => $now));
        $row = $db->table('member_activity_registrations')->where('id', $id)->get()->getRowArray();
        if (($row['status'] ?? '') !== 'cancelled') return $this->error('Registration changed. Refresh your booking and try again.', 409);
        return $this->ok('Registration cancelled. Your seat has been released.', $this->formatRegistration($row));
    }

    public function pass_qr_get()
    {
        $id = $this->id($this->input->get('registration_id'));
        if (!$id) return $this->error('Provide a valid registration_id.');
        $db = Database::connect();
        $row = $db->table('member_activity_registrations')->where('id', $id)
            ->where('user_id', (int) $this->system_user_id)->where('status', 'confirmed')->get()->getRowArray();
        $pass = $this->attendeePass($db, $row);
        if (!$pass) return $this->error('Ticket pass not found.', 404);
        $type = $row['activity_type'];
        $content = json_encode(array('version' => 1, $type.'_id' => $pass[$type.'_id'],
            $type.'_code' => $pass[$type.'_code'], 'registration_id' => $id, 'pass_code' => $pass['pass_code'],
            'attendee_name' => $pass['attendee_name']), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        require_once APPPATH.'ThirdParty/booking-qr/qrcode.php';
        $qr = \QRCode::getMinimumQRCode($content, QR_ERROR_CORRECT_LEVEL_M);
        $image = $qr->createImage(8, 32);
        ob_start();
        imagepng($image);
        $png = ob_get_clean();
        if ($this->input->get('download') === '1') {
            $this->response->setHeader('Content-Disposition', 'attachment; filename="'.$row['activity_type'].'-pass-'.$id.'.png"');
        }
        return $this->response->setHeader('Content-Type', 'image/png')
            ->setHeader('Cache-Control', 'private, no-store')->setBody($png);
    }

    public function event_pass_get()
    {
        return $this->getPass('event');
    }

    public function workshop_pass_get()
    {
        return $this->getPass('workshop');
    }

    private function getPass($type)
    {
        $id = $this->id($this->input->get($type.'_id'));
        if (!$id) return $this->error('Provide a valid '.$type.'_id.');
        $pass = $this->attendeePass(Database::connect(), $this->registration($type, $id));
        if (!$pass) return $this->error('Confirmed '.$type.' pass not found.', 404);
        return $this->ok(ucfirst($type).' pass fetched.', $pass);
    }

    public function checkin_post()
    {
        $db = Database::connect();
        $staffId = (int) $this->system_user_id;
        if (!in_array(ParticipationBooking::staffRole($db, $staffId), array(1, 2, 3, 4), true)) {
            return $this->error('Only authorized activity staff can check in attendees.', 403);
        }
        $code = $this->input->post('pass_code');
        if (!is_string($code) || !preg_match('/^[a-f0-9]{32}$/iD', trim($code))) return $this->error('Provide a valid pass_code.');
        $sentId = $this->input->post('checked_in_by_user_id');
        if ($sentId !== null && $this->id($sentId) !== $staffId) return $this->error('The staff ID must match your login.', 403);
        $row = $db->table('member_activity_registrations')->where('pass_code', strtolower(trim($code)))->get()->getRowArray();
        if (!$row) return $this->error('Ticket pass not found.', 404);
        $activity = $db->table(ParticipationBooking::table($row['activity_type']))->where('id', $row['activity_id'])->get()->getRowArray();
        $result = ParticipationBooking::checkIn($db, $row, $activity, $staffId);
        if ($result === 'forbidden') return $this->error('You cannot check in attendees for this chapter.', 403);
        if ($result === 'date') return $this->error('Check-in is available on the activity dates.', 400);
        if ($result !== 'ok') return $this->error('This ticket is no longer valid.', 409);
        $row = $db->table('member_activity_registrations')->where('id', $row['id'])->get()->getRowArray();
        $member = $db->table('login_master')->select('first_name, last_name')->where('id', $row['user_id'])->get()->getRowArray();
        $chapter = empty($activity['chapter_id']) ? null : $db->table('chapter_management')->select('name')
            ->where('id', $activity['chapter_id'])->get()->getRow('name');
        return $this->ok('Member checked in.', array(
            'registration_id' => (int) $row['id'],
            'member_name' => trim(($member['first_name'] ?? '').' '.($member['last_name'] ?? '')),
            'chapter' => $chapter, 'checkin_status' => 'checked_in', 'checked_in_at' => $row['checked_in_at']
        ));
    }

    private function status($type)
    {
        $id = $this->id($this->input->get($type.'_id'));
        if (!$id) return $this->error('Provide a valid '.$type.'_id.');
        $row = $this->registration($type, $id);
        if (!$row) return $this->error('Registration not found.', 404);
        $result = $this->formatRegistration($row);
        $result['pass'] = $this->attendeePass(Database::connect(), $row);
        return $this->ok('Registration status fetched.', $result);
    }

    private function registration($type, $id)
    {
        return Database::connect()->table('member_activity_registrations')
            ->where('activity_type', $type)->where('activity_id', $id)
            ->where('user_id', (int) $this->system_user_id)->orderBy('id', 'DESC')->limit(1)->get()->getRowArray();
    }

    private function availableItem($type, $id)
    {
        return ParticipationBooking::catalog(Database::connect(), $type, (int) $this->system_user_id)
            ->select('activity.id')->where('activity.id', $id)->where('activity.end_date >=', $this->today())->get()->getRowArray();
    }

    private function savedEventIds()
    {
        $rows = Database::connect()->table('member_saved_events')->select('event_id')
            ->where('user_id', (int) $this->system_user_id)->get()->getResultArray();
        return array_fill_keys(array_column($rows, 'event_id'), true);
    }

    private function formatRegistration($row)
    {
        return array('registration_id' => (int) $row['id'],
            'activity_type' => $row['activity_type'], 'activity_id' => (int) $row['activity_id'],
            'payment_method' => $row['payment_method'], 'amount' => (float) $row['amount'],
            'currency' => 'INR', 'payment_status' => $row['payment_status'],
            'status' => $row['status'], 'payment_url' => $row['payment_url'],
            'payment_reference' => $row['payment_reference'], 'notes' => $row['notes'],
            'created_at' => $row['created_at'], 'registered_at' => $row['created_at'], 'confirmed_at' => $row['confirmed_at'],
            'cancelled_at' => $row['cancelled_at'], 'cancellation_reason' => $row['cancellation_reason'],
            'checkin_status' => $row['checked_in_at'] ? 'checked_in' : 'pending',
            'checked_in_at' => $row['checked_in_at']) + ParticipationBooking::pass($row);
    }

    private function attendeePass($db, $registration)
    {
        $fields = ParticipationBooking::pass($registration);
        if (!$fields['pass_code']) return null;
        $type = $registration['activity_type'];
        $codeField = $type.'_code';
        $query = $db->table(ParticipationBooking::table($type).' as activity')
            ->select('activity.id, activity.'.$codeField.', activity.name, activity.start_date, activity.start_time, activity.address')
            ->where('activity.id', $registration['activity_id'])->where('activity.status', 1)
            ->where('activity.is_deleted', 0)->where('activity.is_approve', 1);
        if ($type === 'workshop') {
            $query->join('login_master as owner', 'owner.id = activity.user_id', 'left')
                ->select('activity.end_date, activity.end_time, owner.first_name, owner.last_name, owner.profession, owner.profile_photo');
        }
        $activity = $query->get()->getRowArray();
        if (!$activity) return null;
        $member = $db->table('login_master')->select('first_name, last_name')->where('id', $registration['user_id'])->get()->getRowArray();
        if (!$member) return null;
        $pass = $fields + array($type.'_id' => (int) $activity['id'], $codeField => $activity[$codeField],
            'registration_id' => (int) $registration['id'], 'attendee_name' => trim($member['first_name'].' '.$member['last_name']),
            'title' => $activity['name'], 'start_date' => $activity['start_date'], 'start_time' => $activity['start_time'],
            'location' => $activity['address'], 'status' => 'confirmed', 'download_url' => $fields['qr_code_url'].'&download=1');
        if ($type === 'workshop') $pass += ParticipationBooking::workshopDetails($activity);
        return $pass;
    }

    private function paging($default)
    {
        $page = $this->id($this->input->get('page') ?? 1);
        $perPage = $this->id($this->input->get('per_page') ?? $default);
        if (!$page || $page > 1000000 || !$perPage || $perPage > max(50, $default)) return null;
        return array($page, $perPage);
    }

    private function pageData($items, $page, $perPage, $total)
    {
        $pages = (int) ceil($total / $perPage);
        return array('items' => $items, 'current_page' => $page, 'per_page' => $perPage,
            'total_items' => (int) $total, 'total_pages' => $pages,
            'pagination' => array('page' => $page, 'per_page' => $perPage, 'total' => (int) $total,
                'total_pages' => $pages, 'has_more' => $page < $pages));
    }
    private function id($value)
    {
        $id = filter_var($value, FILTER_VALIDATE_INT);
        return $id && $id > 0 ? (int) $id : null;
    }
    private function today() { return (new \DateTimeImmutable('today', new \DateTimeZone('Asia/Kolkata')))->format('Y-m-d'); }
    private function now() { return (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata')))->format('Y-m-d H:i:s'); }
    private function ok($message, $data, $status = 200)
    {
        $this->response->setHeader('Cache-Control', 'private, no-store');
        return $this->response(array('success' => true, 'status' => $status, 'message' => $message, 'data' => $data), $status);
    }
    private function error($message, $status = 400)
    {
        $this->response->setHeader('Cache-Control', 'private, no-store');
        return $this->response(array('success' => false, 'status' => $status, 'message' => $message, 'data' => array()), $status);
    }
}
