<?php
namespace App\Controllers\Api;
use App\Controllers\ApiBaseController;
use App\Libraries\LocationDirectory;
use Config\Database;
/*
    @Description        :Entity WS controller
    @Author             :Samkit Kanadia
    @Date               :23-06-2018
*/

//require_once APPPATH . 'third_party/PaypalPayouts/PaypalPayouts.php';

class City_api extends ApiBaseController {
  public $requireToken = false;

  function __construct() {
        parent::__construct();
        set_time_limit(0);
    }

    /*
    Description : This api is use to list all the cities in system.
    Author name : Samkit Kanadia
    Input Parameter :
    Date : 28-09-2019
    */
    public function get_cities_get(){
      $stateId = $this->input->get_post('state_id');
      $districtId = $this->input->get_post('district_id');
      $withoutDistrict = (string) $this->input->get_post('without_district') === '1';
      $positiveId = array('options' => array('min_range' => 1));
      if ((!$stateId && !$districtId) ||
          ($stateId !== null && !filter_var($stateId, FILTER_VALIDATE_INT, $positiveId)) ||
          ($districtId !== null && !filter_var($districtId, FILTER_VALIDATE_INT, $positiveId)) ||
          ($withoutDistrict && (!$stateId || $districtId))) {
        return $this->response(array(
          "success" => false, "status" => 400,
          "message" => "Provide a valid state_id or district_id. Use without_district=1 with state_id only.",
          "data" => array()
        ), 400);
      }

      $db = Database::connect();
      $cities = $db->table('city_management as city')->select('city.id, city.city_name as name')
        ->where('city.status', 1)->where('city.is_deleted', 0);
      if ($stateId) {
        $cities->where('city.state_id', (int) $stateId);
      }
      if ($districtId) {
        $cities->join('district_management as district', LocationDirectory::CITY_DISTRICT_JOIN)
          ->where('district.id', (int) $districtId);
      }
      if ($withoutDistrict) {
        if (LocationDirectory::officialDistricts($db, $stateId)->countAllResults()) {
          $cities->where('city.id', 0);
        } else {
          $cities->join('district_management as district', LocationDirectory::CITY_DISTRICT_JOIN, 'left')
            ->where('district.id', null);
        }
      }
      $cityList = $cities->orderBy('city.city_name')->get()->getResultArray();
      return $this->response(array(
        "success" => true, "status" => 200,
        "message" => $this->lang->line($cityList ? 'common_success' : 'no_city_found'),
        "data" => $cityList
      ), 200);
    }

    public function get_cities_post(){
      $this->get_cities_get();
    }
}

