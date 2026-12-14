<?php

namespace App\Libraries;

use Config\Database;

class ParticipationBookingSettings
{
    public static function chapters()
    {
        return Database::connect()->table('chapter_management')->select('id, name')
            ->where('status', 1)->orderBy('name')->get()->getResultArray();
    }

    public static function circles()
    {
        return Database::connect()->table('forum_management as f')->select('f.id, f.name, f.chapter_id, c.name as chapter_name')
            ->join('chapter_management as c', 'c.id = f.chapter_id')->where('f.status', 1)->where('f.is_deleted', 0)
            ->where('c.status', 1)->orderBy('c.name')->orderBy('f.name')->get()->getResultArray();
    }

    public static function fromForm($input, $type)
    {
        $settings = array();
        foreach (array('seats_total' => 1000000, 'chapter_id' => 4294967295) as $field => $max) {
            if (!array_key_exists($field, $input)) continue;
            $value = filter_var($input[$field], FILTER_VALIDATE_INT, array('options' => array('min_range' => 1, 'max_range' => $max)));
            if ($input[$field] !== '' && $value === false) {
                throw new \InvalidArgumentException($field === 'seats_total' ? 'Enter a seat limit from 1 to 1,000,000.' : 'Select a valid chapter.');
            }
            if ($field === 'chapter_id' && $value && !Database::connect()->table('chapter_management')
                ->where('id', $value)->where('status', 1)->countAllResults()) {
                throw new \InvalidArgumentException('Select an active chapter.');
            }
            $settings[$field] = $value ?: null;
        }
        if (array_key_exists('circle_id', $input)) {
            $settings['circle_id'] = null;
            if ($input['circle_id'] !== '') {
                $circleId = filter_var($input['circle_id'], FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
                $circle = $circleId ? array_column(self::circles(), null, 'id')[$circleId] ?? null : null;
                if (!$circle) throw new \InvalidArgumentException('Select an active circle.');
                if (!empty($settings['chapter_id']) && (int) $settings['chapter_id'] !== (int) $circle['chapter_id']) {
                    throw new \InvalidArgumentException('Select a circle in the chosen chapter.');
                }
                $settings['chapter_id'] = (int) $circle['chapter_id'];
                $settings['circle_id'] = $circleId;
            }
        }
        $fields = array('category' => 30, 'rsvp_deadline' => 16, 'organizer_email' => 150,
            'organizer_phone' => 40, 'latitude' => 50, 'longitude' => 50, 'highlights' => 5000, 'agenda' => 5000);
        foreach ($fields as $field => $length) {
            if (!array_key_exists($field, $input)) continue;
            if (!is_string($input[$field]) || mb_strlen($input[$field]) > $length) {
                throw new \InvalidArgumentException('Check the booking settings. A field is too long or has an invalid value.');
            }
            $value = trim($input[$field]);
            $settings[$field] = $value === '' ? null : $value;
        }
        if (!empty($settings['category']) && !array_key_exists($settings['category'], ParticipationBooking::categories($type))) {
            throw new \InvalidArgumentException('Select a valid category.');
        }
        if (!empty($settings['organizer_email']) && !filter_var($settings['organizer_email'], FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Enter a valid organizer email.');
        }
        foreach (array('latitude' => 90, 'longitude' => 180) as $field => $limit) {
            $value = $settings[$field] ?? null;
            if ($value !== null && (!is_numeric($value) || abs((float) $value) > $limit)) {
                throw new \InvalidArgumentException('Check the venue latitude and longitude.');
            }
        }
        if (!empty($settings['rsvp_deadline'])) {
            $deadline = str_replace('T', ' ', $settings['rsvp_deadline']);
            $date = \DateTimeImmutable::createFromFormat('!Y-m-d H:i', $deadline);
            if (!$date || $date->format('Y-m-d H:i') !== $deadline) {
                throw new \InvalidArgumentException('Enter a valid RSVP deadline.');
            }
            $start = strtotime(($input['start_date'] ?? '').' '.($input['start_time'] ?? ''));
            if ($start !== false && strtotime($deadline) > $start) {
                throw new \InvalidArgumentException('The RSVP deadline must be at or before the start time.');
            }
            $settings['rsvp_deadline'] = $date->format('Y-m-d H:i:s');
        }
        if ($type === 'workshop' && array_key_exists('is_live', $input)) {
            $settings['is_live'] = $input['is_live'] === '1' ? 1 : 0;
        }
        return $settings;
    }
}
