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

class District_api extends ApiBaseController {
  public $requireToken = false;

  function __construct() {
        parent::__construct();
        set_time_limit(0);
    }

    /*
    Description : This api is use to list districts for a city.
    Author name : Niral Patel
    Input Parameter :
    Date : 10-06-2021
    */
    public function get_district_get(){
      $stateId = $this->input->get_post('state_id');
      $cityId = $this->input->get_post('city_id');
      $positiveId = array('options' => array('min_range' => 1));
      if ((!$stateId && !$cityId) ||
          ($stateId !== null && !filter_var($stateId, FILTER_VALIDATE_INT, $positiveId)) ||
          ($cityId !== null && !filter_var($cityId, FILTER_VALIDATE_INT, $positiveId))) {
        return $this->response(array(
          "success" => false, "status" => 400, "message" => "Provide a valid state_id or city_id.",
          "data" => array()
        ), 400);
      }

      $db = Database::connect();
      $districts = array();
      $hasCitiesWithoutDistrict = false;
      if ($stateId && !$cityId && LocationDirectory::officialDistricts($db, $stateId)->countAllResults()) {
        $districts = LocationDirectory::officialDistricts($db, $stateId)->select('id, district_name')
          ->where('status', 1)->orderBy('district_name')->get()->getResultArray();
      } elseif ($stateId) {
        $query = $db->table('city_management as city')->select('district.id, district.district_name')
          ->join('district_management as district', LocationDirectory::CITY_DISTRICT_JOIN, 'left')
          ->where('city.state_id', (int) $stateId)->where('city.status', 1)->where('city.is_deleted', 0);
        if ($cityId) {
          $query->where('city.id', (int) $cityId);
        }
        foreach ($query->orderBy('district.district_name')->get()->getResultArray() as $row) {
          if ($row['id'] === null) {
            $hasCitiesWithoutDistrict = true;
          } else {
            $districts[] = $row;
          }
        }
      } else {
        $districts = LocationDirectory::districtsForCity($db, $cityId)
          ->orderBy('district.district_name')->get()->getResultArray();
      }

      $response = array(
        "success" => true, "status" => 200,
        "message" => $this->lang->line($districts ? 'common_success' : 'no_district_found'),
        "data" => $districts
      );
      if ($stateId) {
        $response["has_cities_without_district"] = $hasCitiesWithoutDistrict;
      }
      return $this->response($response, 200);
    }

    public function get_district_post(){
      $this->get_district_get();
    }
}

