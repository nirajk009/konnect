<?php

namespace App\Libraries;

use CodeIgniter\Database\RawSql;

class BusinessReferral
{
    public const STATUSES = array(1 => 'pending', 2 => 'accepted', 3 => 'rejected');

    public static function members($db)
    {
        return $db->table('login_master')->where('status', 1)->where('is_deleted', 0)
            ->whereNotIn('role_type', array(1, 2, 8));
    }

    public static function query($db)
    {
        return $db->table('business_payment_transaction as bpt')
            ->select('bpt.id, bpt.from_user_id, bpt.to_user_id, bpt.created_date, brt.is_approved, brt.reason, '
                .'brt.referral_name, brt.referral_email, brt.referral_phone, brt.lead_details, brt.responded_at')
            ->join('business_refferal_transaction as brt', 'brt.business_payment_id = bpt.id')
            ->where('bpt.business_type', 2)->where('bpt.status', 1)->where('bpt.is_deleted', 0)
            ->where('brt.member_referral', 1)->where('brt.status', 1);
    }

    public static function forMember($db, $userId, $direction = 'all')
    {
        $query = self::query($db);
        if ($direction === 'given') return $query->where('bpt.from_user_id', $userId);
        if ($direction === 'received') return $query->where('bpt.to_user_id', $userId);
        return $query->groupStart()->where('bpt.from_user_id', $userId)->orWhere('bpt.to_user_id', $userId)->groupEnd();
    }

    public static function search($query, $search)
    {
        if ($search !== '') {
            $query->groupStart()->like('brt.referral_name', $search)
                ->orLike(new RawSql("JSON_UNQUOTE(JSON_EXTRACT(brt.lead_details, '$.business_name'))"), $search)
                ->orLike(new RawSql("JSON_UNQUOTE(JSON_EXTRACT(brt.lead_details, '$.category'))"), $search)->groupEnd();
        }
        return $query;
    }

    public static function details($row)
    {
        $details = json_decode($row['lead_details'] ?: '{}', true);
        return is_array($details) ? $details : array();
    }

    public static function contactFields($db, $data, $recipientId)
    {
        $contact = $data['new_contact'] ?? $data;
        $strict = isset($data['new_contact']) || !empty($data['referred_member_id']);
        if (!is_array($contact)) throw new \InvalidArgumentException('Provide a valid new_contact object.');
        $contactId = null;
        if (!empty($data['referred_member_id'])) {
            if (isset($data['new_contact'])) throw new \InvalidArgumentException('Choose one referred contact.');
            $contactId = self::id($data['referred_member_id']);
            $member = self::members($db)->select('first_name, last_name, company_name')
                ->where('id', $contactId)->get()->getRowArray();
            if (!$member || $contactId === $recipientId) {
                throw new \InvalidArgumentException('Select an active member other than the recipient.');
            }
            $contact = array_replace($data, $member, array('email' => null, 'phone' => null));
        }
        $details = array('referred_member_id' => $contactId);
        foreach (array('first_name' => 50, 'last_name' => 50, 'role' => 100) as $key => $limit) {
            $details[$key] = self::text($contact[$key] ?? null, $limit, $key);
        }
        foreach (array('business_name' => 150, 'category' => 100, 'address' => 255, 'notes' => 1000) as $key => $limit) {
            $fallback = $key === 'business_name' ? ($contact['company_name'] ?? null) : ($contact[$key] ?? null);
            $details[$key] = self::text($data[$key] ?? $fallback, $limit, $key);
        }
        if ($strict && (!$details['business_name'] || !$details['category'])) {
            throw new \InvalidArgumentException('Enter the business name and category.');
        }
        $email = self::text($contact['email'] ?? null, 100, 'email');
        $phone = self::text($contact['phone'] ?? null, 40, 'phone');
        $name = trim($details['first_name'].' '.$details['last_name']);
        if (!$details['first_name'] || (!$contactId && (!$email && !$phone))
            || ($email && !filter_var($email, FILTER_VALIDATE_EMAIL))) {
            throw new \InvalidArgumentException('Provide the lead name and a phone number or valid email.');
        }
        if (isset($data['new_contact']) && (!$email || !preg_match('/^[0-9]{10}$/D', $phone ?? ''))) {
            throw new \InvalidArgumentException('Enter a valid email and a 10-digit mobile number for the new contact.');
        }
        return array('referral_name' => $name, 'referral_email' => $email, 'referral_phone' => $phone,
            'referral_status' => $phone ? 1 : 3, 'lead_details' => json_encode($details, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE));
    }

    public static function create($db, $sender, $recipient, $actor, $contact)
    {
        if (!$sender || !$recipient || $sender === $recipient
            || self::members($db)->whereIn('id', array($sender, $recipient))->countAllResults() !== 2) {
            throw new \InvalidArgumentException('Choose two different active members.');
        }
        $now = MemberNotification::now();
        $notice = new MemberNotification();
        $title = 'Referral request';
        $message = $notice->memberName($sender).' sent you a referral to review.';
        $db->transBegin();
        try {
            $db->table('business_payment_transaction')->insert(array(
                'from_user_id' => $sender, 'to_user_id' => $recipient, 'business_type' => 2,
                'month' => (int) substr($now, 5, 2), 'year' => (int) substr($now, 0, 4),
                'status' => 1, 'is_deleted' => 0, 'created_by' => $actor, 'created_date' => $now
            ));
            $id = (int) $db->insertID();
            if (!$id) throw new \RuntimeException('Could not record referral.');
            $db->table('business_refferal_transaction')->insert($contact + array(
                'business_payment_id' => $id, 'referral_type' => 1, 'member_referral' => 1,
                'is_approved' => 1, 'status' => 1, 'created_by' => $actor, 'created_date' => $now
            ));
            $noticeId = $notice->record($db, $recipient, 'referral_received', $title, $message, $id, $sender);
            if (!$noticeId || !$db->transStatus() || !$db->transCommit()) {
                throw new \RuntimeException('Could not save referral and notification.');
            }
        } catch (\Throwable $error) {
            $db->transRollback();
            throw $error;
        }
        $notice->push($noticeId, $recipient, 'referral_received', $title, $message, $id);
        return $id;
    }

    public static function id($value)
    {
        return filter_var($value, FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
    }

    private static function text($value, $limit, $key)
    {
        if ($value === null) return null;
        if (!is_string($value) || mb_strlen(trim($value)) > $limit) {
            throw new \InvalidArgumentException($key.' must be at most '.$limit.' characters.');
        }
        $value = trim($value);
        return $value === '' ? null : $value;
    }
}
