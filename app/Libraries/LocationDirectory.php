<?php

namespace App\Libraries;

class LocationDirectory
{
    // Older districts point to one city. Imported localities each point to their district.
    public const CITY_DISTRICT_JOIN = 'district.status = 1 AND (
        (district.id = city.district_id AND district.state_id = city.state_id)
        OR (city.district_id IS NULL AND district.city_id = city.id)
    )';

    public static function officialDistricts($db, $stateId)
    {
        return $db->table('district_management')->where('state_id', (int) $stateId)
            ->like('district_code', 'LGD-', 'after');
    }

    public static function districtsForCity($db, $cityId)
    {
        return $db->table('city_management as city')->select('district.id, district.district_name')
            ->join('district_management as district', self::CITY_DISTRICT_JOIN)
            ->where('city.id', (int) $cityId);
    }
}
