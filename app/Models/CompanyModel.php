<?php

namespace App\Models;

use App\Models\CommonFunctionModel;

#[ \AllowDynamicProperties ]
class CompanyModel extends BaseModel
{
    public $Common_function_model;

    public function __construct()
    {
        parent::__construct();
        $this->Common_function_model = new CommonFunctionModel();
    }

    public function delete_employee_transaction($emp_id)
    {
        $sq_data_all = [
            "table" => 'history',
            "condition" => ['user_id' => $emp_id]
        ];
        $history_data = $this->Common_function_model->getmultiple_tables($sq_data_all);

        if (!empty($history_data)) {
            foreach ($history_data as $key => $history_value) {
                $his_data_all = [
                    "table" => 'history_transaction',
                    "condition" => ['history_id' => $history_value['id']]
                ];
                $history_tras_data = $this->Common_function_model->getmultiple_tables($his_data_all);

                if (!empty($history_tras_data)) {
                    foreach ($history_tras_data as $his_trns_value) {
                        if (!empty($his_trns_value['image'])) {
                            $path = FCPATH . 'uploads/' . $his_trns_value['image'];
                            if (file_exists($path)) {
                                @unlink($path);
                            }
                        }
                    }
                    $this->Common_function_model->delete('history_transaction', ['history_id' => $history_value['id']]);
                }
            }
            $this->Common_function_model->delete('history', ['user_id' => $emp_id]);
        }
    }
}
