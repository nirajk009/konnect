<?php

namespace App\Controllers\Api;

use App\Controllers\ApiBaseController;
use Config\Database;

class Income_activity_api extends ApiBaseController
{
    public $requireVersion = false;

    private $categories = array(
        'referral_fees' => 'Referral Fees',
        'membership_dues' => 'Membership Dues',
        'event_royalties' => 'Event Royalties',
        'business_deals' => 'Business Deals',
        'other' => 'Other'
    );

    private $manualCategories = array('membership_dues', 'event_royalties', 'other');
    private $paymentMethods = array('Bank Transfer', 'UPI', 'Online', 'Cash');
    private $statuses = array('pending' => 'Pending', 'collected' => 'Collected', 'deal_accepted' => 'Deal accepted',
        'referral_earned' => 'Commission earned');

    // Negative IDs through -4294967295 are reserved for business payments.
    private const REFERRAL_OFFSET = 4294967296;

    public function overview_get()
    {
        $filters = $this->filters();
        if (isset($filters['error'])) return $this->error($filters['error']);

        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        $dates = $this->dates($filters['period']);
        $rows = $this->periodRows($db, $userId, $dates['start'], $dates['next']);
        $previousStart = $dates['start']->modify('-1 year');
        $previousNext = $dates['next']->modify('-1 year');
        $previousRows = $this->periodRows($db, $userId, $previousStart, $previousNext);

        $collected = 0.0;
        $pending = 0.0;
        $businessDeals = 0.0;
        $referralEarnings = 0.0;
        $pendingInvoices = 0;
        $counts = array('all' => count($rows));
        foreach ($this->categories as $key => $label) $counts[$key] = 0;
        foreach ($rows as $row) {
            $counts[$row['category']]++;
            if ($row['status'] === 'collected') $collected += (float) $row['amount'];
            elseif ($row['status'] === 'deal_accepted') $businessDeals += (float) $row['amount'];
            elseif ($row['status'] === 'referral_earned') $referralEarnings += (float) $row['amount'];
            elseif ($row['status'] === 'pending') {
                $pending += (float) $row['amount'];
                if (!empty($row['invoice_number'])) $pendingInvoices++;
            }
        }
        $lastYear = 0.0;
        foreach ($previousRows as $row) {
            if ($row['status'] === 'collected') $lastYear += (float) $row['amount'];
        }

        $targetRow = $db->table('member_income_targets')->select('monthly_target')
            ->where('user_id', $userId)->get()->getRowArray();
        $monthlyTarget = (float) ($targetRow['monthly_target'] ?? 0);
        $multiplier = array('weekly' => 7 / 30, 'monthly' => 1, 'quarterly' => 3, 'yearly' => 12);
        $target = round($monthlyTarget * $multiplier[$filters['period']], 2);
        $today = new \DateTimeImmutable('today', new \DateTimeZone('Asia/Kolkata'));
        $daysElapsed = max(1, (int) $dates['start']->diff($today)->format('%a') + 1);
        $daysTotal = (int) $dates['start']->diff($dates['next'])->format('%a');
        $projected = round($collected / $daysElapsed * $daysTotal, 2);

        $items = $this->filteredItems($rows, $filters);
        $total = count($items);
        $tabs = array(array('key' => 'all', 'label' => 'All', 'count' => $counts['all']));
        foreach ($this->categories as $key => $label) {
            $tabs[] = array('key' => $key, 'label' => $label, 'count' => $counts[$key]);
        }

        $lifetime = $db->table('user_income_history')->selectSum('user_income', 'earned')
            ->where('created_by', $userId)->get()->getRowArray();
        $wallet = $db->table('user_income')->select('paid_amount')->where('user_id', $userId)->get()->getRowArray();
        $earned = round((float) ($lifetime['earned'] ?? 0), 2);
        $paid = round((float) ($wallet['paid_amount'] ?? 0), 2);
        return $this->ok('Income activity fetched successfully.', array(
            'filters' => $filters,
            'period_start' => $dates['start']->format('Y-m-d'),
            'period_end' => $dates['next']->modify('-1 day')->format('Y-m-d'),
            'currency' => 'INR',
            'summary' => array(
                'total_recorded' => round($collected + $pending + $businessDeals + $referralEarnings, 2),
                'referral_earned' => round($referralEarnings, 2),
                'collected' => round($collected, 2),
                'pending' => round($pending, 2),
                'accepted_business_value' => round($businessDeals, 2),
                'pending_invoice_count' => $pendingInvoices,
                'collected_vs_last_year_percent' => $lastYear > 0
                    ? round(($collected - $lastYear) / $lastYear * 100, 1) : null,
                'monthly_target' => $monthlyTarget,
                'period_target' => $target,
                'target_progress_percent' => $target > 0 ? round($collected / $target * 100, 1) : null,
                'projected_collected' => $projected,
                'run_rate_target_percent' => $target > 0 ? round($projected / $target * 100, 1) : null
            ),
            'referral_wallet' => array('scope' => 'all_time', 'total_earned' => $earned,
                'paid_out' => $paid, 'remaining' => round(max(0, $earned - $paid), 2)),
            'chart' => $this->chart($rows, $dates['start'], $dates['next'], $filters['period']),
            'tabs' => $tabs,
            'form_options' => array(
                'categories' => array_intersect_key($this->categories, array_flip($this->manualCategories)),
                'statuses' => array('pending' => 'Pending', 'collected' => 'Collected'),
                'payment_methods' => $this->paymentMethods
            ),
            'items' => array_slice($items, ($filters['page'] - 1) * $filters['per_page'], $filters['per_page']),
            'pagination' => array('page' => $filters['page'], 'per_page' => $filters['per_page'],
                'total' => $total, 'total_pages' => (int) ceil($total / $filters['per_page']),
                'has_more' => $filters['page'] * $filters['per_page'] < $total),
            'report' => array('formats' => array('csv'), 'endpoint' => '/api/income_activity_api/export')
        ));
    }

    public function detail_get()
    {
        $id = filter_var($this->input->get('id'), FILTER_VALIDATE_INT);
        if (!$id || $id < -self::REFERRAL_OFFSET - 2147483647) return $this->error('Provide a valid id.');
        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        if ($id < -self::REFERRAL_OFFSET) {
            $row = $this->referralFees($db, $userId)->where('h.user_income_history_id', -$id - self::REFERRAL_OFFSET)
                ->get()->getRowArray();
        } elseif ($id < 0) {
            $row = $this->businessDeals($db, $userId)->where('payment.id', -$id)->get()->getRowArray();
        } else {
            $row = $this->incomeEntries($db, $userId)->where('id', $id)->get()->getRowArray();
        }
        if (!$row) return $this->error('Income entry not found.', 404);
        return $this->ok('Income entry fetched successfully.', $this->formatEntry($row, true));
    }

    public function create_post()
    {
        return $this->saveEntry(false);
    }

    public function update_post()
    {
        return $this->saveEntry(true);
    }

    private function incomeEntries($db, $userId)
    {
        // Referral fees come only from the commission ledger.
        return $db->table('member_income_entries')->where('user_id', $userId)
            ->whereIn('category', $this->manualCategories)->where('status !=', 'voided');
    }

    private function editableEntry($db, $id)
    {
        $userId = (int) $this->system_user_id;
        return $this->incomeEntries($db, $userId)->where('id', $id)->where('created_by', $userId);
    }

    private function entryId($input)
    {
        $id = $input['id'] ?? null;
        if (!is_int($id) && !is_string($id)) return false;
        return filter_var($id, FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
    }

    private function saveEntry($editing)
    {
        $input = $this->input->post();
        $db = Database::connect();
        $userId = (int) $this->system_user_id;
        $old = null;
        if ($editing) {
            $id = $this->entryId($input);
            if (!$id) return $this->error('Provide a positive income entry id.');
            $old = $this->editableEntry($db, $id)->get()->getRowArray();
            if (!$old) return $this->error('Editable income entry not found.', 404);
        }

        $fields = array();
        foreach (array('title' => 180, 'counterparty_name' => 180, 'invoice_number' => 80,
            'category' => 30, 'status' => 20, 'payment_method' => 60) as $key => $limit) {
            $value = $input[$key] ?? '';
            if (!is_string($value) || mb_strlen(trim($value)) > $limit) {
                return $this->error('Invalid '.$key.'.');
            }
            $fields[$key] = trim($value);
        }
        if ($fields['title'] === '') return $this->error('Enter a title.');
        if (!in_array($fields['category'], $this->manualCategories, true))
            return $this->error('Choose membership_dues, event_royalties or other.');
        if (!in_array($fields['status'], array('pending', 'collected'), true))
            return $this->error('Use pending or collected.');
        if ($fields['payment_method'] !== '' && !in_array($fields['payment_method'], $this->paymentMethods, true))
            return $this->error('Choose a valid payment method.');
        if ($fields['status'] === 'collected' && $fields['payment_method'] === '')
            return $this->error('Choose a payment method for collected income.');

        $amount = $input['amount'] ?? '';
        if (!is_numeric($amount) || !preg_match('/^\d{1,10}(\.\d{1,2})?$/D', (string) $amount) || $amount <= 0)
            return $this->error('Enter a positive amount with up to two decimal places.');
        $date = $input['activity_at'] ?? '';
        if (!is_string($date) || !preg_match('/^([1-9]\d{3})-(\d{2})-(\d{2})$/D', $date, $parts)
            || !checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]))
            return $this->error('Enter a valid activity_at date as YYYY-MM-DD.');

        $now = (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata')))->format('Y-m-d H:i:s');
        $fields['amount'] = $amount;
        $fields['recorded_at'] = $date.' 00:00:00';
        $fields['settled_at'] = null;
        if ($fields['status'] === 'collected') {
            $fields['settled_at'] = $fields['recorded_at'];
            // Keep the original invoice date when a pending payment settles later.
            if ($old && $old['recorded_at'] < $fields['settled_at']) $fields['recorded_at'] = $old['recorded_at'];
        }
        $fields['updated_by'] = $userId;
        $fields['updated_at'] = $now;
        if ($editing) {
            $saved = $this->editableEntry($db, $id)->update($fields);
        } else {
            $fields['user_id'] = $userId;
            $fields['created_by'] = $userId;
            $fields['created_at'] = $now;
            $saved = $db->table('member_income_entries')->insert($fields);
            $id = $db->insertID();
        }
        if (!$saved) return $this->error('Could not save income entry.', 500);
        $row = $this->editableEntry($db, $id)->get()->getRowArray();
        if (!$row) return $this->error('Editable income entry not found.', 404);
        return $this->ok($editing ? 'Income entry updated.' : 'Income entry created.', $this->formatEntry($row));
    }

    public function delete_post()
    {
        $input = $this->input->post();
        $id = $this->entryId($input);
        if (!$id) return $this->error('Provide a positive income entry id.');
        $db = Database::connect();
        $saved = $this->editableEntry($db, $id)->update(array(
            'status' => 'voided', 'updated_by' => (int) $this->system_user_id,
            'updated_at' => (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata')))->format('Y-m-d H:i:s')
        ));
        if (!$saved) return $this->error('Could not delete income entry.', 500);
        if ($db->affectedRows() !== 1) return $this->error('Editable income entry not found.', 404);
        return $this->ok('Income entry deleted.', array('id' => $id));
    }

    private function filteredItems($rows, $filters)
    {
        $items = array();
        foreach ($rows as $row) {
            if ($filters['category'] !== 'all' && $row['category'] !== $filters['category']) continue;
            $searchText = $row['title'].' '.$row['counterparty_name'].' '.$row['invoice_number'];
            if ($filters['q'] !== '' && mb_stripos($searchText, $filters['q']) === false) continue;
            $items[] = $this->formatEntry($row);
        }
        $this->sortItems($items, $filters['sort']);
        return $items;
    }

    public function export_get()
    {
        $filters = $this->filters();
        if (isset($filters['error'])) return $this->error($filters['error']);
        if (($this->input->get('format') ?: 'csv') !== 'csv') return $this->error('Only csv export is available.');
        $dates = $this->dates($filters['period']);
        $rows = $this->periodRows(Database::connect(), (int) $this->system_user_id,
            $dates['start'], $dates['next']);
        $items = $this->filteredItems($rows, $filters);
        $stream = fopen('php://temp', 'w+');
        fputcsv($stream, array('ID', 'Activity date', 'Recorded at', 'Category', 'Title',
            'Counterparty', 'Invoice', 'Amount INR', 'Status', 'Payment method', 'Settled at'));
        foreach ($items as $item) {
            fputcsv($stream, array($item['id'], $item['activity_at'], $item['recorded_at'], $item['category_label'],
                $this->csvText($item['title']), $this->csvText($item['counterparty_name']),
                $this->csvText($item['invoice_number']), $item['amount'], $item['status'],
                $this->csvText($item['payment_method']), $item['settled_at']));
        }
        rewind($stream);
        $body = stream_get_contents($stream);
        fclose($stream);
        $filename = 'income-activity-'.$filters['period'].'-'.date('Ymd').'.csv';
        return $this->response->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="'.$filename.'"')
            ->setHeader('Cache-Control', 'private, no-store')
            ->setBody($body);
    }

    private function filters()
    {
        $period = strtolower((string) ($this->input->get('period') ?: 'monthly'));
        $category = strtolower((string) ($this->input->get('category') ?: 'all'));
        $sort = strtolower((string) ($this->input->get('sort') ?: 'newest'));
        $page = filter_var($this->input->get('page') ?? 1, FILTER_VALIDATE_INT);
        $perPage = filter_var($this->input->get('per_page') ?? 20, FILTER_VALIDATE_INT);
        if (!in_array($period, array('weekly', 'monthly', 'quarterly', 'yearly'), true))
            return array('error' => 'period must be weekly, monthly, quarterly, or yearly.');
        if ($category !== 'all' && !isset($this->categories[$category]))
            return array('error' => 'Invalid category.');
        if (!in_array($sort, array('newest', 'oldest', 'amount_high', 'amount_low'), true))
            return array('error' => 'Invalid sort.');
        if (!$page || $page < 1 || !$perPage || $perPage < 1 || $perPage > 100)
            return array('error' => 'page and per_page must be positive; per_page may be at most 100.');
        return array('period' => $period, 'category' => $category,
            'q' => trim((string) ($this->input->get('q') ?? '')),
            'sort' => $sort, 'page' => $page, 'per_page' => $perPage);
    }

    private function dates($period)
    {
        $today = new \DateTimeImmutable('today', new \DateTimeZone('Asia/Kolkata'));
        if ($period === 'weekly') {
            $start = $today->modify('monday this week');
            $next = $start->modify('+1 week');
        } elseif ($period === 'quarterly') {
            $month = (int) (floor(((int) $today->format('n') - 1) / 3) * 3) + 1;
            $start = $today->setDate((int) $today->format('Y'), $month, 1);
            $next = $start->modify('+3 months');
        } elseif ($period === 'yearly') {
            $start = $today->setDate((int) $today->format('Y'), 1, 1);
            $next = $start->modify('+1 year');
        } else {
            $start = $today->modify('first day of this month');
            $next = $start->modify('+1 month');
        }
        return array('start' => $start, 'next' => $next);
    }

    private function periodRows($db, $userId, $start, $next)
    {
        $from = $start->format('Y-m-d').' 00:00:00';
        $until = $next->format('Y-m-d').' 00:00:00';
        $entries = $this->incomeEntries($db, $userId)
            ->groupStart()
                ->groupStart()->where('status', 'collected')
                    ->where('settled_at >=', $from)->where('settled_at <', $until)->groupEnd()
                ->orGroupStart()->where('status', 'pending')
                    ->where('recorded_at >=', $from)->where('recorded_at <', $until)->groupEnd()
            ->groupEnd()
            ->get()->getResultArray();
        $deals = $this->businessDeals($db, $userId)->where('deal.responded_at >=', $from)
            ->where('deal.responded_at <', $until)->get()->getResultArray();
        $fees = $this->referralFees($db, $userId)->where('h.created_date >=', $from)
            ->where('h.created_date <', $until)->get()->getResultArray();
        return array_merge($entries, $deals, $fees);
    }

    private function referralFees($db, $userId)
    {
        return $db->table('user_income_history h')
            ->select("h.user_income_history_id AS earning_id, h.user_income AS amount,
                h.total_percentage AS rate_percent, h.chain_level, h.fees AS plan_amount,
                COALESCE(e.source_type, 'legacy') AS source,
                'referral_fees' AS category, 'referral_earned' AS status,
                CASE WHEN e.source_type = 'renewal' THEN 'Membership renewal commission'
                     WHEN e.source_type = 'plan_selection' THEN 'Signup commission'
                     ELSE 'Referral commission' END AS title,
                TRIM(CONCAT_WS(' ', m.first_name, m.last_name)) AS counterparty_name,
                h.created_date AS recorded_at, NULL AS settled_at, NULL AS payment_method,
                NULL AS invoice_number, NULL AS notes", false)
            ->join('login_master m', 'm.id = h.user_id', 'left')
            ->join('membership_commission_events e', 'e.id = h.commission_event_id', 'left')
            ->where('h.created_by', $userId);
    }

    private function businessDeals($db, $userId)
    {
        // Signed IDs let existing detail callers open a deal without colliding with cash entry IDs.
        return $db->table('business_business_transaction as deal')
            ->select("-CAST(payment.id AS SIGNED) as id, payment.id as business_transaction_id,
                'business_deals' as category, 'deal_accepted' as status,
                COALESCE(NULLIF(deal.deal_title, ''), 'Closed Business Deal') as title,
                TRIM(CONCAT_WS(' ', giver.first_name, giver.last_name)) as counterparty_name,
                payment.amount, deal.responded_at as recorded_at, deal.deal_notes as notes,
                NULL as invoice_number, NULL as payment_method, NULL as settled_at", false)
            ->join('business_payment_transaction as payment', 'payment.id = deal.business_payment_id')
            ->join('login_master as giver', 'giver.id = payment.from_user_id', 'left')
            ->where('payment.to_user_id', $userId)->where('payment.business_type', 1)
            ->where('payment.status', 1)->where('payment.is_deleted', 0)
            ->where('deal.member_deal', 1)->where('deal.is_approved', 2)->where('deal.responded_at !=', null);
    }

    private function chart($rows, $start, $next, $period)
    {
        $monthly = in_array($period, array('quarterly', 'yearly'), true);
        $points = array();
        for ($date = $start; $date < $next; $date = $date->modify($monthly ? '+1 month' : '+1 day')) {
            $key = $date->format($monthly ? 'Y-m' : 'Y-m-d');
            $points[$key] = 0.0;
        }
        foreach ($rows as $row) {
            if ($row['status'] !== 'collected') continue;
            $key = substr($row['settled_at'], 0, $monthly ? 7 : 10);
            if (isset($points[$key])) $points[$key] += (float) $row['amount'];
        }
        $chart = array();
        foreach ($points as $key => $amount) $chart[] = array('period' => $key, 'collected' => round($amount, 2));
        return $chart;
    }

    private function formatEntry($row, $withNotes = false)
    {
        $editable = isset($row['created_by']) && (int) $row['created_by'] === (int) $this->system_user_id;
        $item = array(
            'id' => isset($row['earning_id']) ? -self::REFERRAL_OFFSET - (int) $row['earning_id'] : (int) $row['id'],
            'category' => $row['category'],
            'category_label' => $this->categories[$row['category']] ?? 'Other',
            'title' => $row['title'], 'counterparty_name' => $row['counterparty_name'],
            'invoice_number' => $row['invoice_number'], 'amount' => round((float) $row['amount'], 2),
            'currency' => 'INR', 'status' => $row['status'],
            'status_label' => $this->statuses[$row['status']] ?? $row['status'],
            'can_edit' => $editable, 'can_delete' => $editable,
            'payment_method' => $row['payment_method'],
            'activity_at' => $row['status'] === 'collected' ? $row['settled_at'] : $row['recorded_at'],
            'recorded_at' => $row['recorded_at'],
            'settled_at' => $row['settled_at']
        );
        if (isset($row['business_transaction_id'])) $item['business_transaction_id'] = (int) $row['business_transaction_id'];
        if (isset($row['earning_id'])) {
            $item['earning_id'] = (int) $row['earning_id'];
            $item['source'] = $row['source'];
            $item['plan_amount'] = (float) $row['plan_amount'];
            $item['rate_percent'] = (float) $row['rate_percent'];
            $item['chain_level'] = $row['chain_level'] === null ? null : (int) $row['chain_level'];
        }
        if ($withNotes) $item['notes'] = $row['notes'];
        return $item;
    }

    private function sortItems(&$items, $sort)
    {
        usort($items, function ($a, $b) use ($sort) {
            if ($sort === 'amount_high' || $sort === 'amount_low') {
                $amount = $a['amount'] <=> $b['amount'];
                if ($amount !== 0) return $sort === 'amount_high' ? -$amount : $amount;
            }
            $date = strcmp($a['activity_at'], $b['activity_at']);
            if ($date === 0) $date = $a['id'] <=> $b['id'];
            return $sort === 'oldest' ? $date : -$date;
        });
    }

    private function csvText($value)
    {
        $text = (string) $value;
        return preg_match('/^\s*[=+\-@]/', $text) ? "'".$text : $text;
    }

    private function ok($message, $data)
    {
        $this->response->setHeader('Cache-Control', 'private, no-store');
        return $this->response(array('success' => true, 'status' => 200,
            'message' => $message, 'data' => $data), 200);
    }

    private function error($message, $status = 400)
    {
        $this->response->setHeader('Cache-Control', 'private, no-store');
        return $this->response(array('success' => false, 'status' => $status,
            'message' => $message, 'data' => array()), $status);
    }
}
