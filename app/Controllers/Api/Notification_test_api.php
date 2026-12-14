<?php

namespace App\Controllers\Api;

use App\Controllers\ApiBaseController;
use App\Libraries\MemberPush;
use Config\Database;

class Notification_test_api extends ApiBaseController
{
    public $requireToken = false;
    public $requireVersion = false;

    public function send_post()
    {
        $data = $this->input->post();
        $email = strtolower(trim((string) ($data['email'] ?? '')));
        $title = trim((string) ($data['title'] ?? ''));
        $message = trim((string) ($data['message'] ?? ''));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return $this->error('Provide a valid email.');
        if (!in_array($email, array('vipul01@gmail.com', 'vipul11@gmail.com'), true)) {
            return $this->error('This test API is limited to the two test accounts.', 403);
        }
        if ($title === '' || mb_strlen($title) > 120) return $this->error('Title is required (maximum 120 characters).');
        if ($message === '' || mb_strlen($message) > 1000) return $this->error('Message is required (maximum 1000 characters).');

        $db = Database::connect();
        $user = $db->table('login_master')->select('id, email')
            ->where('email', $email)->where('status', 1)->where('is_deleted', 0)
            ->get()->getRowArray();
        if (!$user) return $this->error('Active user with this email not found.', 404);

        $userId = (int) $user['id'];
        $sentThisHour = $db->table('member_notifications')->where('user_id', $userId)
            ->where('type', 'test_message')
            ->where('created_at >=', \App\Libraries\MemberNotification::now('-1 hour'))
            ->countAllResults();
        if ($sentThisHour >= 10) return $this->error('Test limit reached. Try again in an hour.', 429);

        // related_id must be unique for each saved notification.
        $relatedId = random_int(1, 2000000000);
        $db->table('member_notifications')->insert(array(
            'user_id' => $userId,
            'type' => 'test_message',
            'title' => $title,
            'message' => $message,
            'related_id' => $relatedId,
            'created_at' => \App\Libraries\MemberNotification::now()
        ));
        $notificationId = (int) $db->insertID();
        if (!$notificationId) return $this->error('Could not save notification.', 500);

        $pushAccepted = (new MemberPush())->send($userId, $title, $message, array(
            'type' => 'test_message',
            'notification_id' => (string) $notificationId,
            'related_id' => (string) $relatedId
        ));
        return $this->response(array(
            'success' => true,
            'status' => 201,
            'message' => 'Notification saved.',
            'data' => array(
                'notification_id' => $notificationId,
                'email' => $user['email'],
                'in_app_saved' => true,
                'push_accepted' => (bool) $pushAccepted
            )
        ), 201);
    }

    private function error($message, $status = 400)
    {
        return $this->response(array('success' => false, 'status' => $status,
            'message' => $message, 'data' => array()), $status);
    }
}
