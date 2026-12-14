<?php

namespace App\Controllers\Admin\activity_registrations;

use App\Controllers\AdminBaseController;
use App\Libraries\ParticipationBooking;
use Config\Database;

class Activity_registrations_control extends AdminBaseController
{
    public function index_get()
    {
        $type = $this->type();
        if (!$this->allowed($type, false)) return $this->denied();
        $activityId = $this->input->get($type.'_id');
        $activity = null;
        $query = $this->rows($type);
        if ($activityId !== null) {
            $activityId = filter_var($activityId, FILTER_VALIDATE_INT);
            if ($activityId && $activityId > 0) {
                $activity = $this->activityAccess(Database::connect()->table(ParticipationBooking::table($type).' as activity'))
                    ->select('activity.id, activity.name')->where('activity.id', $activityId)->get()->getRowArray();
            }
            if (!$activity) return $this->response->setStatusCode(404)->setBody(ucfirst($type).' not found.');
            $query->where('r.activity_id', $activityId);
        }
        $page = max(1, min(100000, (int) $this->input->get('page')));
        $total = $query->countAllResults(false);
        $rows = $query->orderBy('r.created_at', 'DESC')->orderBy('r.id', 'DESC')
            ->limit(50, ($page - 1) * 50)->get()->getResultArray();
        return $this->load->view('admin/include/template', array(
            'title' => ucfirst($type).' Registrations',
            'main_content' => 'admin/activity_registrations/list',
            'type' => $type, 'rows' => $rows, 'activity' => $activity, 'page' => $page, 'total' => $total,
            'notice' => session()->getFlashdata('activity_registration_notice')
        ));
    }

    public function form_get()
    {
        $type = $this->type();
        if (!$this->allowed($type, true)) return $this->denied();
        $id = filter_var($this->input->get('id'), FILTER_VALIDATE_INT);
        if (!$id || $id < 1) return $this->response->setStatusCode(404)->setBody('Registration not found.');
        $row = $this->rows($type)->where('r.id', $id)->get()->getRowArray();
        if (!$row) return $this->response->setStatusCode(404)->setBody('Registration not found.');
        $token = bin2hex(random_bytes(24));
        session()->set('activity_registration_csrf', $token);
        return $this->load->view('admin/include/template', array(
            'title' => 'Review Registration',
            'main_content' => 'admin/activity_registrations/form',
            'type' => $type, 'row' => $row, 'form_token' => $token,
            'notice' => session()->getFlashdata('activity_registration_notice'),
            'can_checkin' => ParticipationBooking::canCheckIn(Database::connect(),
                (int) $this->admin_session['id'], (int) $row['chapter_id'])
        ));
    }

    public function save_post()
    {
        $type = $this->type();
        if (!$this->allowed($type, true)) return $this->denied();
        $token = (string) session()->get('activity_registration_csrf');
        if (!$token || !hash_equals($token, (string) $this->request->getPost('form_token'))) return $this->denied();
        $id = filter_var($this->request->getPost('id'), FILTER_VALIDATE_INT);
        if (!$id || $id < 1) return $this->response->setStatusCode(404)->setBody('Registration not found.');
        if (!$this->rows($type)->where('r.id', $id)->countAllResults()) {
            return $this->response->setStatusCode(404)->setBody('Registration not found.');
        }
        $reference = trim((string) $this->request->getPost('payment_reference'));
        if (strlen($reference) > 100) return $this->response->setStatusCode(400)->setBody('Payment reference is too long.');
        $db = Database::connect();
        $now = (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata')))->format('Y-m-d H:i:s');
        $db->table('member_activity_registrations')->where('id', $id)
            ->where('activity_type', $type)->whereIn('status', array('pending_cash', 'pending_online'))
            ->where('payment_status', 'pending')->update(array(
                'status' => 'confirmed', 'payment_status' => 'paid',
                'payment_reference' => $reference ?: null,
                'confirmed_at' => $now, 'confirmed_by_admin_id' => (int) $this->admin_session['id'],
                'pass_code' => bin2hex(random_bytes(16)),
                'updated_at' => $now
            ));
        session()->remove('activity_registration_csrf');
        session()->setFlashdata('activity_registration_notice', $db->affectedRows() === 1
            ? 'Payment recorded and registration confirmed.' : 'Registration was already handled or not found.');
        return redirect()->to(site_url('admin/activity_registrations?type='.$type));
    }

    public function checkin_post()
    {
        $type = $this->type();
        if (!$this->allowed($type, true)) return $this->denied();
        $token = (string) session()->get('activity_registration_csrf');
        $sent = $this->request->getPost('form_token');
        if (!$token || !is_string($sent) || !hash_equals($token, $sent)) return $this->denied();
        $id = filter_var($this->request->getPost('id'), FILTER_VALIDATE_INT);
        if (!$id || $id < 1) return $this->response->setStatusCode(404)->setBody('Registration not found.');
        $db = Database::connect();
        $row = $this->rows($type)->where('r.id', $id)->get()->getRowArray();
        if (!$row) return $this->response->setStatusCode(404)->setBody('Registration not found.');
        $activity = $db->table(ParticipationBooking::table($type))->where('id', $row['activity_id'])->get()->getRowArray();
        $result = ParticipationBooking::checkIn($db, $row, $activity, (int) $this->admin_session['id']);
        if ($result === 'forbidden') return $this->denied();
        $messages = array('ok' => 'Member checked in.', 'date' => 'Check-in is available on the activity dates.',
            'invalid' => 'This booking cannot be checked in.');
        session()->remove('activity_registration_csrf');
        session()->setFlashdata('activity_registration_notice', $messages[$result]);
        return redirect()->to(site_url('admin/activity_registrations/form?type='.$type.'&id='.$id));
    }

    private function rows($type)
    {
        $query = Database::connect()->table('member_activity_registrations as r')
            ->select('r.*, member.first_name, member.last_name, member.email, '
                .'activity.name as activity_name, activity.chapter_id')
            ->join('login_master as member', 'member.id = r.user_id', 'left')
            ->join(ParticipationBooking::table($type).' as activity', 'activity.id = r.activity_id')
            ->where('r.activity_type', $type);
        return $this->activityAccess($query);
    }

    private function activityAccess($query)
    {
        $userId = (int) $this->admin_session['id'];
        $role = ParticipationBooking::staffRole(Database::connect(), $userId);
        $query->where('activity.is_deleted', 0);
        if (in_array($role, array(1, 2), true)) return $query;
        $query->groupStart()->where('activity.user_id', $userId)->orWhere('activity.created_by', $userId);
        if (in_array($role, array(3, 4, 5, 6), true)) {
            $group = 'EXISTS (SELECT 1 FROM user_chapter_forum_transaction AS membership '
                .'WHERE membership.user_id = '.$userId.' AND membership.status = 1 AND '
                .'((activity.circle_id > 0 AND membership.forum_id = activity.circle_id)';
            if (in_array($role, array(3, 4), true)) {
                $group .= ' OR (COALESCE(activity.circle_id, 0) = 0 AND membership.chapter_id = activity.chapter_id)';
            }
            $query->orWhere($group.'))', null, false);
        }
        return $query->groupEnd();
    }

    private function type()
    {
        return $this->request->getPost('type') === 'workshop' || $this->input->get('type') === 'workshop'
            ? 'workshop' : 'event';
    }

    private function allowed($type, $edit)
    {
        $permission = $type === 'event' ? $this->event : $this->workshop;
        return !empty($this->admin_session['id']) && !empty($permission[$edit ? 'edit_module' : 'list_module']);
    }

    private function denied()
    {
        return $this->response->setStatusCode(403)->setBody('Access denied.');
    }
}
