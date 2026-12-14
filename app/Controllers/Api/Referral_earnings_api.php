<?php

namespace App\Controllers\Api;

use App\Controllers\ApiBaseController;
use Config\Database;

class Referral_earnings_api extends ApiBaseController
{
    public $requireVersion = false;

    public function overview_get()
    {
        $userId = (int)$this->system_user_id;
        $db = Database::connect();
        $rate = $this->Common_function_model->referral_earning_rate($userId);
        $earned = $db->table('user_income_history')
            ->selectSum('user_income', 'amount')->where('created_by', $userId)
            ->get()->getRowArray();
        $wallet = $db->table('user_income')->select('paid_amount')
            ->where('user_id', $userId)->get()->getRowArray();
        $total = round((float)($earned['amount'] ?? 0), 2);
        $paid = round((float)($wallet['paid_amount'] ?? 0), 2);

        return $this->response(array(
            'success' => true, 'status' => 200,
            'message' => 'Referral earnings fetched successfully.',
            'data' => array_merge($rate, array(
                'currency' => 'INR',
                'total_earned' => $total,
                'paid_out' => $paid,
                'remaining' => round(max(0, $total - $paid), 2),
                'recent_earnings' => $this->earnings($db, $userId, 5, 0)
            ))
        ), 200);
    }

    public function history_get()
    {
        $userId = (int)$this->system_user_id;
        $page = max(1, (int)$this->input->get('page'));
        $perPage = min(50, max(1, (int)($this->input->get('per_page') ?: 20)));
        $db = Database::connect();
        $total = $db->table('user_income_history')->where('created_by', $userId)->countAllResults();

        return $this->response(array(
            'success' => true, 'status' => 200,
            'message' => 'Referral earning history fetched successfully.',
            'data' => array(
                'items' => $this->earnings($db, $userId, $perPage, ($page - 1) * $perPage),
                'pagination' => array('page' => $page, 'per_page' => $perPage, 'total' => (int)$total)
            )
        ), 200);
    }

    public function detail_get()
    {
        $userId = (int)$this->system_user_id;
        $earningId = filter_var($this->input->get('earning_id'), FILTER_VALIDATE_INT);
        if (!$earningId || $earningId < 1) {
            return $this->errorResponse('Provide a valid earning_id.', 400);
        }
        $db = Database::connect();
        $row = $this->earningQuery($db, $userId)
            ->where('history.user_income_history_id', $earningId)
            ->get()->getRowArray();
        if (!$row) return $this->errorResponse('Earning not found.', 404);

        $item = $this->formatEarning($row);
        $chain = json_decode((string)($row['chain_json'] ?? ''), true);
        $snapshot = is_array($chain);
        if (!$snapshot) $chain = $this->currentChain($db, (int)$row['payer_id'], $userId);
        $item['chain'] = $chain;
        $item['chain_is_snapshot'] = $snapshot;
        $item['member_plan_amount'] = (float)$row['fees'];

        return $this->response(array(
            'success' => true, 'status' => 200,
            'message' => 'Referral earning detail fetched successfully.',
            'data' => $item
        ), 200);
    }

    private function earnings($db, $userId, $limit, $offset)
    {
        $rows = $this->earningQuery($db, $userId)
            ->orderBy('history.user_income_history_id', 'DESC')
            ->limit($limit, $offset)->get()->getResultArray();
        return array_map(array($this, 'formatEarning'), $rows);
    }

    private function earningQuery($db, $userId)
    {
        return $db->table('user_income_history as history')
            ->select('history.user_income_history_id, history.user_id as payer_id, '
                .'history.created_by as earner_id, history.user_income, history.fees, '
                .'history.total_percentage, history.chain_level, history.created_date, '
                .'payer.first_name, payer.last_name, '
                .'event.source_type, event.chain_json')
            ->join('login_master as payer', 'payer.id = history.user_id', 'left')
            ->join('membership_commission_events as event', 'event.id = history.commission_event_id', 'left')
            ->where('history.created_by', $userId);
    }

    private function formatEarning($row)
    {
        return array(
            'earning_id' => (int)$row['user_income_history_id'],
            'member' => array(
                'user_id' => (int)$row['payer_id'],
                'name' => trim(($row['first_name'] ?? '').' '.($row['last_name'] ?? ''))
            ),
            'earned_amount' => (float)$row['user_income'],
            'rate_percent' => (float)$row['total_percentage'],
            'chain_level' => $row['chain_level'] === null ? null : (int)$row['chain_level'],
            'source' => $row['source_type'] ?: 'legacy',
            'created_at' => $row['created_date']
        );
    }

    private function currentChain($db, $payerId, $earnerId)
    {
        $ids = array_merge(array_reverse($this->Common_function_model->get_user_ancestry_ids($payerId)), array($payerId));
        if (!in_array($earnerId, $ids, true)) return array();
        $members = $db->table('login_master')->select('id, first_name, last_name')
            ->whereIn('id', $ids)->get()->getResultArray();
        $byId = array();
        foreach ($members as $member) {
            $byId[(int)$member['id']] = array(
                'user_id' => (int)$member['id'],
                'name' => trim($member['first_name'].' '.$member['last_name'])
            );
        }
        $chain = array();
        foreach ($ids as $id) {
            if (isset($byId[$id])) $chain[] = $byId[$id];
        }
        return $chain;
    }

    private function errorResponse($message, $status)
    {
        return $this->response(array(
            'success' => false, 'status' => $status,
            'message' => $message, 'data' => new \stdClass()
        ), $status);
    }
}
