<?php

namespace App\Controllers\Api;

use App\Controllers\ApiBaseController;
use App\Libraries\MemberPlanAccess;
use Config\Database;

/**
 * Membership Management API Controller
 * Provides complete endpoints for membership plans, status, quotes, renewals, and history.
 */
class Membership_api extends ApiBaseController
{
    public $requireVersion = false;

    public function __construct()
    {
        parent::__construct();
        set_time_limit(0);
    }

    /**
     * Default GET endpoint: Returns current membership status and details
     */
    public function index_get()
    {
        return $this->details_get();
    }

    /** GET /api/membership_api/access */
    public function access_get()
    {
        $today = (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata')))->format('Y-m-d');
        $access = (new MemberPlanAccess())->getStatus(Database::connect(), (int) $this->system_user_id, $today);

        if ($access === null) {
            return $this->response([
                'success' => false,
                'status' => 404,
                'message' => 'User account not found.',
                'data' => new \stdClass()
            ], 404);
        }

        return $this->response([
            'success' => true,
            'status' => 200,
            'message' => 'Plan access fetched successfully.',
            'data' => $access
        ], 200);
    }

    /**
     * GET /api/membership_api/status or /api/membership_api/details
     * Fetches authenticated user's current membership status, plan, dates, and wallet balance.
     */
    public function details_get()
    {
        $userId = (int)$this->system_user_id;

        if (empty($userId)) {
            $statusCode = 401;
            return $this->response([
                "success" => false,
                "status"  => $statusCode,
                "message" => "User authentication required. Please provide a valid user token.",
                "data"    => new \stdClass()
            ], $statusCode);
        }

        $condition = "lm.id = " . $userId . " AND lm.is_deleted = 0";
        $fields = [
            "lm.id",
            "lm.first_name",
            "lm.last_name",
            "lm.email",
            "lm.mobile_primary",
            "lm.unique_code",
            "lm.type_of_user as plan_id",
            "ut.user_type as plan_name",
            "ut.subscription_amount as plan_amount",
            "ut.prefix as plan_prefix",
            "lm.status",
            "lm.join_date",
            "lm.expire_date",
            "lm.city_id",
            "cm.city_name",
        ];

        $joinTables = [
            "user_type as ut"          => "ut.id = lm.type_of_user",
            "city_management as cm"    => "cm.id = lm.city_id"
        ];

        $user = $this->Common_function_model->getmultiple_tables_records("login_master as lm", $fields, $joinTables, "left", "", $condition);

        if (empty($user)) {
            $statusCode = 404;
            return $this->response([
                "success" => false,
                "status"  => $statusCode,
                "message" => "User account not found.",
                "data"    => new \stdClass()
            ], $statusCode);
        }

        $userData = $user[0];

        // Fetch wallet balance from user_income
        $incomeCondition = "user_id = " . $userId;
        $incomeFields = ["renewal_wallat_amount", "my_points", "total_income", "paid_amount", "outstanding_amount"];
        $userIncome = $this->Common_function_model->getmultiple_tables_records("user_income", $incomeFields, "", "", "", $incomeCondition);

        $walletBalance = (!empty($userIncome) && !empty($userIncome[0]['renewal_wallat_amount'])) ? (float)$userIncome[0]['renewal_wallat_amount'] : 0.0;

        // Plan prices are the source for subscription amounts.
        $membershipRate = !empty($userData['plan_amount']) ? (float)$userData['plan_amount'] : 0;

        // Calculate expiration and status
        $expireDate = !empty($userData['expire_date']) && $userData['expire_date'] !== '0000-00-00' && $userData['expire_date'] !== '1970-01-01' ? $userData['expire_date'] : null;
        $isExpired = false;
        $daysRemaining = 0;

        if ($expireDate) {
            $today = new \DateTime('today');
            $exp = new \DateTime($expireDate);
            $diff = $today->diff($exp);
            if ($exp < $today) {
                $isExpired = true;
                $daysRemaining = 0;
            } else {
                $isExpired = false;
                $daysRemaining = (int)$diff->days;
            }
        }

        $membershipStatus = "Active";
        if (empty($userData['plan_id'])) {
            $membershipStatus = "Pending Plan Selection";
        } elseif ($isExpired) {
            $membershipStatus = "Expired";
        } elseif ((int)$userData['status'] !== 1) {
            $membershipStatus = "Inactive";
        }

        $resultData = [
            "user_id"               => (int)$userData['id'],
            "name"                  => trim($userData['first_name'] . ' ' . $userData['last_name']),
            "email"                 => $userData['email'],
            "mobile"                => $userData['mobile_primary'],
            "unique_code"           => !empty($userData['unique_code']) ? trim($userData['unique_code']) : "",
            "plan_id"               => !empty($userData['plan_id']) ? (int)$userData['plan_id'] : null,
            "plan_name"             => !empty($userData['plan_name']) ? trim($userData['plan_name']) : "No Plan",
            "membership_status"     => $membershipStatus,
            "is_active"             => ((int)$userData['status'] === 1 && !$isExpired && !empty($userData['plan_id'])),
            "is_expired"            => $isExpired,
            "days_remaining"        => $daysRemaining,
            "join_date"             => !empty($userData['join_date']) && $userData['join_date'] !== '0000-00-00' ? date('d-m-Y', strtotime($userData['join_date'])) : null,
            "expire_date"           => $expireDate ? date('d-m-Y', strtotime($expireDate)) : null,
            "renewal_wallet_balance"=> $walletBalance,
            "membership_rate"       => $membershipRate,
            "city_name"             => !empty($userData['city_name']) ? $userData['city_name'] : "",
            "currency"              => "INR"
        ];

        return $this->response([
            "success" => true,
            "status"  => 200,
            "message" => "Membership status retrieved successfully.",
            "data"    => $resultData
        ], 200);
    }

    public function status_get()
    {
        return $this->details_get();
    }

    public function plans_get()
    {
        return $this->planSelectionRetired();
    }

    public function select_plan_post()
    {
        return $this->planSelectionRetired();
    }

    public function selectPlan_post()
    {
        return $this->select_plan_post();
    }

    private function planSelectionRetired()
    {
        return $this->response([
            "success" => false,
            "status" => 410,
            "code" => "plan_selection_retired",
            "message" => "Plan selection is no longer part of onboarding.",
            "data" => []
        ], 410);
    }

    /**
     * GET /api/membership_api/renewal_quote?year=1
     * Calculates the quote for renewing membership (fee, available wallet balance, and final payable amount).
     */
    public function renewal_quote_get()
    {
        $userId = !empty($this->system_user_id) ? (int)$this->system_user_id : (int)($this->input->get("userId") ?: $this->input->get("user_id"));

        if (empty($userId)) {
            return $this->response([
                "success" => false,
                "status"  => 400,
                "message" => "User authentication required.",
                "data"    => new \stdClass()
            ], 400);
        }

        $year = (int)($this->input->get("year") ?: 1);
        if ($year <= 0) {
            $year = 1;
        }

        // Fetch wallet balance
        $condition = "user_id = " . $userId;
        $userIncome = $this->Common_function_model->getmultiple_tables_records(
            "user_income",
            ["renewal_wallat_amount"],
            "", "", "", $condition
        );
        $walletBalance = (!empty($userIncome) && !empty($userIncome[0]['renewal_wallat_amount'])) ? (float)$userIncome[0]['renewal_wallat_amount'] : 0.0;

        // Fetch the user's selected plan.
        $userCondition = "lm.id = " . $userId;
        $userData = $this->Common_function_model->getmultiple_tables_records(
            "login_master as lm",
            ["lm.type_of_user", "lm.expire_date"],
            "", "", "", $userCondition
        );

        $subAmt = 0;
        if (!empty($userData)) {
            if (!empty($userData[0]['type_of_user'])) {
                $plan = $this->Common_function_model->getmultiple_tables_records(
                    "user_type", ["subscription_amount"], "", "", "", "id = " . (int)$userData[0]['type_of_user']
                );
                if (!empty($plan) && !empty((int)$plan[0]['subscription_amount'])) {
                    $subAmt = (float)$plan[0]['subscription_amount'];
                }
            }
        }
        if ($subAmt <= 0) {
            return $this->response([
                'success' => false, 'status' => 400,
                'message' => 'Select a membership plan before requesting a renewal quote.',
                'data' => new \stdClass()
            ], 400);
        }

        $grossAmount = $year * $subAmt;
        $walletDeduction = min($grossAmount, $walletBalance);
        $finalAmount = max(0, $grossAmount - $walletDeduction);

        $currentExpireDate = (!empty($userData) && !empty($userData[0]['expire_date']) && $userData[0]['expire_date'] !== '0000-00-00') ? $userData[0]['expire_date'] : date('Y-m-d');
        $newExpireDate = date('Y-m-d', strtotime('+' . $year . ' year', strtotime($currentExpireDate)));

        return $this->response([
            "success" => true,
            "status"  => 200,
            "message" => "Renewal quote calculated successfully.",
            "data"    => [
                "year"                  => $year,
                "annual_subscription"   => $subAmt,
                "gross_amount"          => $grossAmount,
                "available_wallet"      => $walletBalance,
                "used_wallet_amount"    => $walletDeduction,
                "final_payable_amount"  => $finalAmount,
                "current_expire_date"   => date('d-m-Y', strtotime($currentExpireDate)),
                "new_expire_date"       => date('d-m-Y', strtotime($newExpireDate)),
                "currency"              => "INR"
            ]
        ], 200);
    }

    public function get_renew_data_get()
    {
        return $this->renewal_quote_get();
    }

    public function getRenewdata_get()
    {
        return $this->renewal_quote_get();
    }

    /**
     * POST /api/membership_api/renew
     * Submits membership renewal request with payment details and receipt proof.
     */
    public function renew_post()
    {
        $userId = !empty($this->system_user_id) ? (int)$this->system_user_id : (int)($this->input->post("userId") ?: $this->input->post("user_id"));

        if (empty($userId)) {
            return $this->response([
                "success" => false,
                "status"  => 400,
                "message" => "User authentication required.",
                "data"    => new \stdClass()
            ], 400);
        }

        $year = (int)($this->input->post("year") ?: 1);
        if ($year <= 0) $year = 1;

        $renewAmount = (float)($this->input->post("renew_amount") ?: $this->input->post("amount"));
        $walletAmount = (float)($this->input->post("wallat_amount") ?: ($this->input->post("wallet_amount") ?: 0));
        $renewAmountOriginal = (float)($this->input->post("renew_amount_original") ?: ($this->input->post("membership_fees") ?: $renewAmount));
        $paymentType = (string)($this->input->post("payment_type") ?: 'online');

        // Fetch current user details
        $user = $this->Common_function_model->getmultiple_tables_records(
            "login_master",
            ["id", "expire_date", "first_name", "last_name", "email"],
            "", "", "", "id = " . $userId
        );

        if (empty($user)) {
            return $this->response([
                "success" => false,
                "status"  => 404,
                "message" => "User account not found.",
                "data"    => new \stdClass()
            ], 404);
        }

        $currentExpire = (!empty($user[0]['expire_date']) && $user[0]['expire_date'] !== '0000-00-00') ? $user[0]['expire_date'] : date('Y-m-d');
        $newExpireDate = date('Y-m-d', strtotime('+' . $year . ' year', strtotime($currentExpire)));

        // Handle uploaded payment receipt or base64 image
        $imageName = "";
        $file = null;
        if ($this->request && method_exists($this->request, 'getFile')) {
            $file = $this->request->getFile('payment_proof') ?: ($this->request->getFile('renew_image') ?: $this->request->getFile('file'));
        }

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $randomStr = substr($this->Common_function_model->randr(), 0, 10);
            $imageName = "renew_image_" . strtolower($randomStr . "." . $file->guessExtension());
            $bigPath = config_item('renew_image_big_path');
            if (empty($bigPath)) {
                $bigPath = ROOTPATH . 'public/uploads/renew_image/big/';
            }
            if (!is_dir($bigPath)) {
                @mkdir($bigPath, 0777, true);
            }
            $file->move($bigPath, $imageName);

            $this->load->model('Imageupload_model');
            $imagePath = $bigPath . $imageName;
            $thumbPath = config_item('renew_image_thumb_path');
            if (empty($thumbPath)) {
                $thumbPath = ROOTPATH . 'public/uploads/renew_image/thumb/';
            }
            if (!is_dir($thumbPath)) {
                @mkdir($thumbPath, 0777, true);
            }
            $this->Imageupload_model->uploadSmallImage($imagePath, $thumbPath, $imageName, 150, 150);
        } else {
            $base64File = $this->input->post("file") ?: ($this->input->post("payment_proof") ?: $this->input->post("renew_image"));
            if (!empty($base64File) && strlen($base64File) > 100) {
                $randomStr = substr($this->Common_function_model->randr(), 0, 10);
                $imageName = "renew_image_" . strtolower($randomStr . ".jpg");
                $bigPath = config_item('renew_image_big_path');
                if (empty($bigPath)) {
                    $bigPath = ROOTPATH . 'public/uploads/renew_image/big/';
                }
                if (!is_dir($bigPath)) {
                    @mkdir($bigPath, 0777, true);
                }
                $imagePath = $bigPath . $imageName;
                if (function_exists('base64_to_jpeg')) {
                    base64_to_jpeg($base64File, $imagePath);
                }

                $this->load->model('Imageupload_model');
                $thumbPath = config_item('renew_image_thumb_path');
                if (empty($thumbPath)) {
                    $thumbPath = ROOTPATH . 'public/uploads/renew_image/thumb/';
                }
                if (!is_dir($thumbPath)) {
                    @mkdir($thumbPath, 0777, true);
                }
                $this->Imageupload_model->uploadSmallImage($imagePath, $thumbPath, $imageName, 150, 150);
            }
        }

        // Deduct wallet balance if used
        if ($walletAmount > 0) {
            $this->Common_function_model->update("user_income", ["renewal_wallat_amount" => 0], "user_id = " . $userId);
        }

        // Insert into renew_membership_transaction_history
        $renewalData = [
            "user_id"            => $userId,
            "membership_fees"    => $renewAmountOriginal * $year,
            "used_wallet_amount" => $walletAmount,
            "amount"             => $renewAmount,
            "year"               => $year,
            "expire_date"        => $newExpireDate,
            "renew_image"        => $imageName,
            "payment_type"       => $paymentType,
            "status"             => 1, // Pending verification
            "created_date"       => date('Y-m-d H:i:s'),
            "created_by"         => $userId
        ];

        $insertId = $this->Common_function_model->insert('renew_membership_transaction_history', $renewalData);

        $receiptUrl = !empty($imageName) ? config_item('renew_image_big_url') . $imageName : null;

        return $this->response([
            "success" => true,
            "status"  => 200,
            "message" => "Membership renewal request submitted successfully.",
            "data"    => [
                "transaction_id"      => (int)$insertId,
                "user_id"             => $userId,
                "years_renewed"       => $year,
                "amount_paid"         => $renewAmount,
                "wallet_amount_used"  => $walletAmount,
                "previous_expire_date"=> date('d-m-Y', strtotime($currentExpire)),
                "new_expire_date"     => date('d-m-Y', strtotime($newExpireDate)),
                "receipt_url"         => $receiptUrl,
                "status"              => "Pending Approval"
            ]
        ], 200);
    }

    public function renew_membership_post()
    {
        return $this->renew_post();
    }

    /**
     * GET /api/membership_api/history
     * Returns paginated membership payment/renewal history for the authenticated user.
     */
    public function history_get()
    {
        $userId = !empty($this->system_user_id) ? (int)$this->system_user_id : (int)($this->input->get("userId") ?: $this->input->get("user_id"));

        if (empty($userId)) {
            return $this->response([
                "success" => false,
                "status"  => 400,
                "message" => "User authentication required.",
                "data"    => []
            ], 400);
        }

        $pageId = (int)($this->input->get('page_id') ?: 1);
        $fromYear = $this->input->get('from_year');
        $toYear = $this->input->get('to_year');
        $limit = 20;
        $offset = ($pageId > 1) ? ($pageId - 1) * $limit : 0;

        $fields = [
            "r.id",
            "r.user_id",
            "r.type",
            "r.payment_type",
            "r.membership_fees",
            "r.used_wallet_amount",
            "r.amount",
            "r.year",
            "r.renew_image",
            "DATE_FORMAT(r.expire_date,'%d-%m-%Y') as expire_date",
            "DATE_FORMAT(r.created_date,'%d-%m-%Y %H:%i') as created_date",
            "case when r.status = 1 then 'Pending' when r.status = 2 then 'Confirmed' when r.status = 3 then 'Rejected' else 'Pending' end as status"
        ];

        $condition = 'r.user_id = ' . $userId;
        if (!empty($fromYear) && !empty($toYear)) {
            $condition .= " and (YEAR(r.created_date) >= " . (int)$fromYear . " and YEAR(r.created_date) <= " . (int)$toYear . ")";
        }

        $records = $this->Common_function_model->getmultiple_tables_records(
            "renew_membership_transaction_history as r",
            $fields, "", "", "", $condition, "", $limit, $offset, "r.id", "desc"
        );

        $renewHistory = [];
        $bigUrl = config_item('renew_image_big_url');

        if (!empty($records)) {
            foreach ($records as $row) {
                $renewHistory[] = [
                    "id"                 => (int)$row['id'],
                    "user_id"            => (int)$row['user_id'],
                    "year"               => (int)$row['year'],
                    "amount"             => (float)$row['amount'],
                    "membership_fees"    => (float)$row['membership_fees'],
                    "used_wallet_amount" => (float)$row['used_wallet_amount'],
                    "payment_type"       => !empty($row['payment_type']) ? $row['payment_type'] : "Online",
                    "status"             => $row['status'],
                    "expire_date"        => $row['expire_date'],
                    "created_date"       => $row['created_date'],
                    "receipt_image"      => !empty($row['renew_image']) ? $bigUrl . $row['renew_image'] : ""
                ];
            }
        }

        $totalRows = $this->Common_function_model->getmultiple_tables_records(
            "renew_membership_transaction_history as r",
            ["r.id"], "", "", "", $condition
        );

        return $this->response([
            "success"     => true,
            "status"      => 200,
            "message"     => "Membership history fetched successfully.",
            "data"        => $renewHistory,
            "total_rows"  => count($totalRows),
            "page"        => $pageId,
            "limit"       => $limit
        ], 200);
    }

    public function payment_history_get()
    {
        return $this->history_get();
    }

    public function getPaymentHistory_get()
    {
        return $this->history_get();
    }

    /**
     * GET /api/membership_api/history_detail?id={id}
     * Returns single transaction detail by ID.
     */
    public function history_detail_get()
    {
        $id = (int)$this->input->get("id");
        if (empty($id)) {
            return $this->response([
                "success" => false,
                "status"  => 400,
                "message" => "Please provide a valid transaction ID.",
                "data"    => new \stdClass()
            ], 400);
        }

        $fields = [
            "r.id",
            "r.user_id",
            "r.type",
            "r.payment_type",
            "r.membership_fees",
            "r.used_wallet_amount",
            "r.amount",
            "r.year",
            "r.renew_image",
            "DATE_FORMAT(r.expire_date,'%d-%m-%Y') as expire_date",
            "DATE_FORMAT(r.created_date,'%d-%m-%Y %H:%i') as created_date",
            "case when r.status = 1 then 'Pending' when r.status = 2 then 'Confirmed' when r.status = 3 then 'Rejected' else 'Pending' end as status"
        ];

        $condition = 'r.id = ' . $id;
        $records = $this->Common_function_model->getmultiple_tables_records(
            "renew_membership_transaction_history as r",
            $fields, "", "", "", $condition
        );

        if (empty($records)) {
            return $this->response([
                "success" => false,
                "status"  => 404,
                "message" => "Transaction not found.",
                "data"    => new \stdClass()
            ], 404);
        }

        $row = $records[0];
        $bigUrl = config_item('renew_image_big_url');

        $data = [
            "id"                 => (int)$row['id'],
            "user_id"            => (int)$row['user_id'],
            "year"               => (int)$row['year'],
            "amount"             => (float)$row['amount'],
            "membership_fees"    => (float)$row['membership_fees'],
            "used_wallet_amount" => (float)$row['used_wallet_amount'],
            "payment_type"       => !empty($row['payment_type']) ? $row['payment_type'] : "Online",
            "status"             => $row['status'],
            "expire_date"        => $row['expire_date'],
            "created_date"       => $row['created_date'],
            "receipt_image"      => !empty($row['renew_image']) ? $bigUrl . $row['renew_image'] : ""
        ];

        return $this->response([
            "success" => true,
            "status"  => 200,
            "message" => "Transaction details fetched successfully.",
            "data"    => $data
        ], 200);
    }

    public function payment_history_detail_get()
    {
        return $this->history_detail_get();
    }

    public function getPaymentHistoryDetail_get()
    {
        return $this->history_detail_get();
    }
}
