<?php

namespace App\Models;

#[ \AllowDynamicProperties ]
class CommonFunctionModel extends BaseModel
{
    public function __construct()
    {
        parent::__construct();
    }

    public function randr($j = 8)
    {
        $string = "";
        for ($i = 0; $i < $j; $i++) {
            $x = mt_rand(0, 2);
            switch ($x) {
                case 0: $string .= chr(mt_rand(97, 122)); break;
                case 1: $string .= chr(mt_rand(65, 90)); break;
                case 2: $string .= chr(mt_rand(48, 57)); break;
            }
        }

        $string = $this->encrypt_script($string);
        $string = md5(str_replace("+", "", $string));
        return strtoupper($string);
    }

    public function encrypt_script($string)
    {
        $string = $string ?? '';
        $encrypted = crypt($string, '$5$fsd34s4@$#@324@#32z$');
        return $encrypted;
    }

    public function decrypt_script($string)
    {
        return $string;
    }

    public function date_formate($date_con)
    {
        if (empty($date_con)) return '';
        return date('Y-m-d', strtotime(str_replace('/', '-', $date_con)));
    }

    public function datetime_formate($date_con)
    {
        if (empty($date_con)) return '';
        return date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $date_con)));
    }

    public function insert($table, $data)
    {
        $this->db->insert($table, $data);
        return $this->db->insert_id();
    }

    public function insert_batch($table, $data)
    {
        return $this->db->insert_batch($table, $data);
    }

    public function update($table, $data, $where = '', $wherestring = '')
    {
        if (!empty($where)) {
            $this->db->where($where);
        }
        if (!empty($wherestring)) {
            $this->db->where($wherestring, null, false);
        }
        return $this->db->update($table, $data);
    }

    public function update_batch($data, $table_name, $update_id)
    {
        return $this->db->update_batch($table_name, $data, $update_id);
    }

    public function delete($table, $where)
    {
        $this->db->where($where);
        return $this->db->delete($table);
    }

    /**
     * Apply the active-row scope for tables whose soft-delete support is
     * introduced by alter.txt. Historical joins remain untouched because this
     * scope applies only when the table is the query's primary FROM table.
     */
    protected function applyManagedSoftDeleteScope($table)
    {
        $table = trim((string) $table);
        if ($table === '') {
            return;
        }

        $parts = preg_split('/\s+(?:AS\s+)?/i', $table);
        $baseTable = trim($parts[0], "` ");
        $managedTables = array(
            'area_management',
            'user_type',
            'user_business_management',
            'business_payment_transaction',
            'business_eyetoeye_transaction',
            'event_management',
            'announcement_management',
            'workshop_management',
            'exhibition_management',
            'media_management',
            'cms_management',
            'testimonial_management',
            'blog_management',
            'banner_management',
            'country_master',
            'state_master',
            'city_management'
        );

        if (!in_array($baseTable, $managedTables, true)) {
            return;
        }

        if (!$this->db->fieldExists('is_deleted', $baseTable)) {
            return;
        }

        $alias = !empty($parts[1]) ? trim($parts[1], "` ") : $baseTable;
        $this->db->where($alias . '.is_deleted', 0);
    }

    public function getmultiple_tables($query_data)
    {
        extract($query_data);
        if (!empty($fields)) {
            foreach ($fields as $coll => $value) {
                $this->db->select($value, false);
            }
        }

        $this->db->from($table, null, false);
        $this->applyManagedSoftDeleteScope($table);

        if (!empty($join_tables)) {
            foreach ($join_tables as $coll => $value) {
                $colldata = explode('jointype', $coll);

                $coll = trim($colldata[0]);
                if (!empty($colldata[1])) {
                    $join_type1 = trim($colldata[1]);
                    if ($join_type1 == 'direct') $join_type1 = '';
                }

                if (isset($join_type1)) {
                    $this->db->join($coll, $value, $join_type1);
                } else {
                    $joinType = isset($join_type) ? $join_type : 'left';
                    $this->db->join($coll, $value, $joinType);
                }

                unset($join_type1);
            }
        }

        if (!empty($condition)) {
            $this->db->where($condition, false);
        }

        if (!empty($wherestring)) {
            $this->db->where($wherestring, null, false);
        }

        if (!empty($where_in)) {
            foreach ($where_in as $key => $value) {
                $this->db->where_in($key, $value);
            }
        }

        if (!empty($or_where)) {
            foreach ($or_where as $key => $value) {
                $this->db->or_where($key, $value);
            }
        }

        if (!empty($group_by)) {
            $this->db->group_by($group_by);
        }

        if (!empty($having)) {
            $this->db->having($having, null, false);
        }

        if (!empty($having_str)) {
            $this->db->having($having_str, null, false);
        }

        if (!empty($orderby)) {
            if (is_array($orderby)) {
                foreach ($orderby as $order_field => $order_direction) {
                    $this->db->order_by($order_field, $order_direction);
                }
            } else {
                $sortVal = !empty($sort) ? $sort : 'asc';
                $this->db->order_by($orderby, $sortVal);
            }
        }

        if (!empty($where) && !empty($match_values) && !empty($compare_type)) {
            $wherestr = '';
            foreach ($where as $key => $val) {
                $wherestr .= $key . " = '" . $val . "' AND ";
            }
            $wherestr .= '(';
            foreach ($match_values as $key => $val) {
                $wherestr .= $key . " " . $compare_type . " '%" . $val . "%' OR ";
            }
            $wherestr = rtrim($wherestr, 'OR ');
            $wherestr .= ')';
            $this->db->where($wherestr, null, false);
        } else {
            if (!empty($where)) {
                $this->db->where($where, null, false);
            }
            if (!empty($match_values) && !empty($compare_type)) {
                $this->db->or_like($match_values, $compare_type);
            }
        }

        if (!empty($offset) && !empty($num)) {
            $this->db->limit($num, $offset);
        } elseif (!empty($num)) {
            $this->db->limit($num);
        }

        $query_FC = $this->db->get();
        if (!empty($totalrow)) {
            return $query_FC->num_rows();
        } else {
            return $query_FC->result_array();
        }
    }

    public function getmultiple_tables_records($table = '', $fields = '', $join_tables = '', $join_type = '', $match_values = '', $condition = '', $compare_type = '', $num = '', $offset = '', $orderby = '', $sort = '', $group_by = '', $wherestring = '', $where_in = '', $totalrow = '', $having = '', $where_not_in = '')
    {
        if (!empty($fields) && is_array($fields)) {
            foreach ($fields as $coll => $value) {
                $this->db->select($value, false);
            }
        }

        if (!empty($table)) {
            $this->db->from($table);
            $this->applyManagedSoftDeleteScope($table);
        }

        if (!empty($join_tables) && is_array($join_tables)) {
            foreach ($join_tables as $coll => $value) {
                $colldata = explode('jointype', $coll);
                $coll = trim($colldata[0]);

                if (!empty($colldata[1])) {
                    $join_type1 = trim($colldata[1]);
                    if ($join_type1 == 'direct') $join_type1 = '';
                }

                if (isset($join_type1)) {
                    $this->db->join($coll, $value, $join_type1);
                } else {
                    $this->db->join($coll, $value, $join_type);
                }

                unset($join_type1);
            }
        }

        if (!empty($condition)) {
            $this->db->where($condition);
        }

        if (!empty($wherestring)) {
            $this->db->where($wherestring, null, false);
        }

        if (!empty($where_in) && is_array($where_in)) {
            foreach ($where_in as $key => $value) {
                $this->db->where_in($key, $value);
            }
        }

        if (!empty($where_not_in) && is_array($where_not_in)) {
            foreach ($where_not_in as $key => $value) {
                $this->db->where_not_in($key, $value);
            }
        }

        if (!empty($group_by)) {
            $this->db->group_by($group_by);
        }

        if (!empty($having)) {
            $this->db->having($having);
        }

        if (!empty($match_values) && is_array($match_values) && !empty($compare_type)) {
            $this->db->or_like($match_values, $compare_type);
        }

        if (!empty($orderby)) {
            $sortVal = !empty($sort) ? $sort : 'asc';
            $this->db->order_by($orderby, $sortVal);
        }

        if (!empty($num) && !empty($offset)) {
            $this->db->limit($num, $offset);
        } elseif (!empty($num)) {
            $this->db->limit($num);
        }

        $query_FC = $this->db->get();

        if (!empty($totalrow)) {
            return $query_FC->num_rows();
        } else {
            return $query_FC->result_array();
        }
    }

    public function get_records($table, $fields = '', $condition = '', $wherestring = '', $num = '', $offset = '', $orderby = '', $sort = '')
    {
        if (!empty($fields) && is_array($fields)) {
            foreach ($fields as $value) {
                $this->db->select($value, false);
            }
        }
        $this->db->from($table);

        if (!empty($condition)) {
            $this->db->where($condition);
        }

        if (!empty($wherestring)) {
            $this->db->where($wherestring, null, false);
        }

        if (!empty($orderby)) {
            $sortVal = !empty($sort) ? $sort : 'asc';
            $this->db->order_by($orderby, $sortVal);
        }

        if (!empty($num) && !empty($offset)) {
            $this->db->limit($num, $offset);
        } elseif (!empty($num)) {
            $this->db->limit($num);
        }

        $query_FC = $this->db->get();
        return $query_FC->result_array();
    }

    public function add_eye_to_eye_point($user_id, $business_payment_id, $created_by)
    {
        $user_id = (int) $user_id;
        $business_payment_id = (int) $business_payment_id;
        $created_by = (int) $created_by;

        if ($user_id <= 0 || $business_payment_id <= 0 || $created_by <= 0) {
            return false;
        }

        $existing = $this->getmultiple_tables_records(
            'points_transaction_history',
            array('points_transaction_id'),
            '', '', '',
            'point_type_id = 1 and business_payment_id = '.$business_payment_id.' and user_id = '.$user_id.' and created_by = '.$created_by
        );
        if (!empty($existing)) {
            return true;
        }

        $point_type = $this->getmultiple_tables_records(
            'point_type',
            array('points'),
            '', '', '',
            'id = 1'
        );
        $points = !empty($point_type) ? (float) $point_type[0]['points'] : 0;

        return $this->insert('points_transaction_history', array(
            'point_type_id' => 1,
            'business_payment_id' => $business_payment_id,
            'user_id' => $user_id,
            'user_points' => $points,
            'created_by' => $created_by,
            'created_date' => date('Y-m-d H:i:s')
        ));
    }

    public function add_business_given_received_point($from_user_id, $to_user_id, $business_payment_id, $amount, $admin_id)
    {
        $given = $this->save_amount_based_point(2, $to_user_id, $from_user_id, $business_payment_id, $amount, $admin_id);
        $received = $this->save_amount_based_point(3, $from_user_id, $to_user_id, $business_payment_id, $amount, $admin_id);

        return $given && $received;
    }

    public function add_refferal_given_received_point($from_user_id, $to_user_id, $business_payment_id, $amount, $admin_id)
    {
        $given = $this->save_amount_based_point(4, $to_user_id, $from_user_id, $business_payment_id, $amount, $admin_id);
        $received = $this->save_amount_based_point(5, $from_user_id, $to_user_id, $business_payment_id, $amount, $admin_id);

        return $given && $received;
    }

    private function save_amount_based_point($point_type_id, $user_id, $created_by, $business_payment_id, $amount, $admin_id)
    {
        $point_type_id = (int) $point_type_id;
        $user_id = (int) $user_id;
        $created_by = (int) $created_by;
        $business_payment_id = (int) $business_payment_id;
        $amount = (float) $amount;
        $admin_id = (int) $admin_id;

        if ($point_type_id <= 0 || $user_id <= 0 || $created_by <= 0 || $business_payment_id <= 0 || $amount <= 0) {
            return false;
        }

        $point_type = $this->getmultiple_tables_records(
            'point_type',
            array('amount_points', 'points'),
            '', '', '',
            'id = '.$point_type_id
        );

        if (empty($point_type) || empty($point_type[0]['amount_points'])) {
            return false;
        }

        $user_points = round(($amount / (float) $point_type[0]['amount_points']) * (float) $point_type[0]['points'], 2);
        $existing = $this->getmultiple_tables_records(
            'points_transaction_history',
            array('points_transaction_id', 'user_id', 'user_points'),
            '', '', '',
            'point_type_id = '.$point_type_id.' and business_payment_id = '.$business_payment_id,
            '', '1'
        );

        if (!empty($existing)) {
            $old_user_id = (int) $existing[0]['user_id'];
            $old_points = (float) $existing[0]['user_points'];

            $this->update('points_transaction_history', array(
                'user_id' => $user_id,
                'user_points' => $user_points,
                'created_by' => $created_by
            ), array('points_transaction_id' => $existing[0]['points_transaction_id']));

            if ($old_user_id == $user_id) {
                return $this->change_user_points($user_id, $user_points - $old_points, $admin_id);
            }

            $this->change_user_points($old_user_id, -$old_points, $admin_id);
            return $this->change_user_points($user_id, $user_points, $admin_id);
        }

        $inserted_id = $this->insert('points_transaction_history', array(
            'point_type_id' => $point_type_id,
            'business_payment_id' => $business_payment_id,
            'user_id' => $user_id,
            'user_points' => $user_points,
            'created_by' => $created_by,
            'created_date' => date('Y-m-d H:i:s')
        ));

        if (empty($inserted_id)) {
            return false;
        }

        return $this->change_user_points($user_id, $user_points, $admin_id);
    }

    private function change_user_points($user_id, $point_difference, $admin_id)
    {
        $user_id = (int) $user_id;
        $point_difference = round((float) $point_difference, 2);

        if ($user_id <= 0 || $point_difference == 0) {
            return true;
        }

        $user_income = $this->getmultiple_tables_records(
            'user_income',
            array('user_income_id', 'my_points'),
            '', '', '',
            'user_id = '.$user_id,
            '', '1'
        );

        if (empty($user_income)) {
            $this->add_newuser_income($user_id, $admin_id);
            $user_income = $this->getmultiple_tables_records(
                'user_income',
                array('user_income_id', 'my_points'),
                '', '', '',
                'user_id = '.$user_id,
                '', '1'
            );
        }

        if (empty($user_income)) {
            return false;
        }

        $new_total = max(0, (float) $user_income[0]['my_points'] + $point_difference);
        return $this->update('user_income', array(
            'my_points' => round($new_total, 2),
            'updated_by' => (int) $admin_id,
            'updated_date' => date('Y-m-d H:i:s')
        ), array('user_id' => $user_id));
    }

    public function get_chapter_mentor($user_id)
    {
        if (!empty($user_id)) {
            $mentor_list = array();
            $condition = "is_lead = 1 and status = 1 and is_deleted = 0 and parent_user = " . $user_id;

            $team_list = $this->getmultiple_tables_records("login_master", array("id,first_name,status,is_deleted,role_type,GetFamilyTree(id) as team"), "", "", "", $condition, "", "", "", "", "");

            if (!empty($team_list)) {
                $i = 0;
                foreach ($team_list as $tuser) {
                    //count total chapter mentor
                    $teamstring = !empty($tuser['team']) ? $tuser['team'] : '';
                    if (!empty($teamstring)) {
                        $userslist = $tuser['id'] . ',' . $teamstring;
                    } else {
                        $userslist = $tuser['id'];
                    }

                    $condition = "lm.chapter_mentor_level >= 7 and lm.status = 1 and is_deleted = 0 and lm.id in (" . $userslist . ")";
                    $join_tables = array(
                        "assign_chapter_management as am" => "lm.id = am.user_id",
                        "chapter_management as cm" => "cm.id = am.chapter_id",
                        "forum_management as fm" => "fm.id = am.forum_id",
                    );
                    $mentor_data = $this->getmultiple_tables_records("login_master as lm", array('cm.name as chapter_name', 'fm.name as forum_name', 'concat_ws(" ",lm.first_name,lm.last_name) as user_name'), $join_tables, "left", "", $condition, "", "", "", "created_date", "asc", "", "", "", "");

                    if (!empty($mentor_data)) {
                        $mentor_list = $mentor_data;
                    }

                    $i++;
                }
                return $mentor_list;
            }
        }
        return array();
    }

    public function send_push_notification($user_data = '', $msg = '', $meeting_id = '', $business_id = '', $module_id = 1, $enquiry_id = '', $business_transaction_type = '')
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', (array) $user_data))));
        if (!$ids) return false;
        $actor = (int) ($this->system_user_id ?? $this->admin_session['id'] ?? 0);
        $notices = new \App\Libraries\LegacyNotifications();
        return $notices->toMembers($ids, '', $msg, $module_id, $meeting_id, $business_id,
            $enquiry_id, $business_transaction_type, $actor);
    }

    public function sendPushNotificationAndroid($registrationIds = array(), $title = null, $message = null, $module_id = '', $meeting_id = '', $business_id = '', $business_name = '', $merchant_name = '', $enquiry_id = '', $chapter_id = '', $forum_id = '', $group_name = '', $type = '1',
        $sender_id = '', $receiver_id = '', $sender_nam = '', $sender_photo = '', $receiver_photo = '', $receiver_name = '', $sub_title = '', $business_transaction_type = '', $related_id = 0)
    {
        $notices = new \App\Libraries\LegacyNotifications();
        $actor = (int) ($sender_id ?: ($this->system_user_id ?? $this->admin_session['id'] ?? 0));
        return $notices->toDevices((array) $registrationIds, (string) $title, (string) $message,
            $module_id, $meeting_id, $business_id, $enquiry_id, $business_transaction_type,
            $actor, (bool) $sender_id, (int) $related_id);
    }

    public function update_bonus_percentage($user_id)
    {
        if(!empty($user_id))
        {
            $condition = "status = 1 and is_deleted = 0 and parent_user = ".$user_id;
            $total_team_member = $this->getmultiple_tables_records("login_master",array("id,status,is_deleted,role_type"),"","","",$condition,"","","","","","","","","1");

            $partner_percentage = function_exists('get_percentage') ? get_percentage($total_team_member,'partner') : 0;
            $bonus_percentage = function_exists('get_percentage') ? get_percentage($total_team_member,'bonus') : 0;
            $total_percentage = $partner_percentage + $bonus_percentage;
            
            $user_income_data = array(
                "user_id" => $user_id,
                "total_percentage" => $total_percentage,
                "member_percentage" => $partner_percentage,
                "bonus_percentage" => $bonus_percentage
            );
            $this->update('user_income', $user_income_data, array('user_id' => $user_id));
        } 
    }

    public function update_partnership_level($user_id, $flag = '2')
    {
        $user_id = (int) $user_id;
        if ($user_id <= 0) {
            return;
        }

        $parent_ids = array_merge(array($user_id), $this->get_user_ancestry_ids($user_id));
        foreach (array_unique($parent_ids) as $parent_id) {
            if ($flag == 1) {
                $where = 'parent_user = '.$parent_id.' and status = 1 and is_deleted = 0';
            } else {
                $team_ids = $this->get_user_family_tree_ids($parent_id);
                $where = empty($team_ids)
                    ? 'id = 0'
                    : 'id in ('.implode(',', array_map('intval', $team_ids)).') and status = 1 and is_deleted = 0';
            }

            $team_count = $this->getmultiple_tables(array(
                'table' => 'login_master',
                'wherestring' => $where,
                'totalrow' => '1'
            ));
            $partnership_level = function_exists('get_percentage')
                ? get_percentage($team_count, 'id')
                : 0;

            $this->update(
                'login_master',
                array('partnership_level' => $partnership_level),
                array('id' => $parent_id)
            );
        }
    }

    /**
     * Return ancestor user IDs without relying on the legacy GetAncestry()
     * stored function. The nearest parent is returned first.
     */
    public function get_user_ancestry_ids($user_id)
    {
        $user_id = (int) $user_id;
        $ancestors = array();
        $visited = array();
        $current_id = $user_id;

        while ($current_id > 0 && empty($visited[$current_id])) {
            $visited[$current_id] = true;
            $records = $this->getmultiple_tables_records(
                'login_master',
                array('id', 'parent_user'),
                '',
                '',
                '',
                'id = ' . $current_id
            );

            if (empty($records)) {
                break;
            }

            $parent_id = (int) $records[0]['parent_user'];
            if ($parent_id <= 0 || !empty($visited[$parent_id])) {
                break;
            }

            $ancestors[] = $parent_id;
            $current_id = $parent_id;
        }

        return $ancestors;
    }

    /**
     * Return descendant IDs without relying on the legacy GetFamilyTree()
     * stored function. Traversal includes inactive/deleted intermediates so
     * active descendants below them are still reachable; callers decide which
     * returned users are eligible for their operation.
     */
    public function get_user_family_tree_ids($user_id)
    {
        $user_id = (int) $user_id;
        if ($user_id <= 0) {
            return array();
        }

        $descendants = array();
        $visited = array($user_id => true);
        $frontier = array($user_id);

        while (!empty($frontier)) {
            $parent_ids = array_map('intval', $frontier);
            $condition = 'parent_user in (' . implode(',', $parent_ids) . ')';
            $children = $this->getmultiple_tables_records(
                'login_master',
                array('id'),
                '',
                '',
                '',
                $condition
            );

            $frontier = array();
            foreach ($children as $child) {
                $child_id = (int) $child['id'];
                if ($child_id <= 0 || !empty($visited[$child_id])) {
                    continue;
                }

                $visited[$child_id] = true;
                $descendants[] = $child_id;
                $frontier[] = $child_id;
            }
        }

        return $descendants;
    }

    public function update_assign_chapter_mentor($user_id)
    {
        if(!empty($user_id))
        {
            $parents_user_list = array_merge(
                array((int) $user_id),
                $this->get_user_ancestry_ids($user_id)
            );
            
            if(!empty($parents_user_list))
            {
                foreach ($parents_user_list as $puser) {
                    if (empty($puser)) continue;
                    $total_team_mentor = 0;
                    $condition = "is_lead = 1 and status = 1 and is_deleted = 0 and parent_user = ".$puser;
       
                    $team_list = $this->getmultiple_tables_records("login_master",array("id"),"","","",$condition,"","","","","");
                   
                    if(!empty($team_list))
                    {
                        foreach ($team_list as $tuser) {
                            $userslist = array_merge(
                                array((int) $tuser['id']),
                                $this->get_user_family_tree_ids($tuser['id'])
                            );
                            $userslist = array_values(array_unique(array_filter(array_map('intval', $userslist))));
                            if (empty($userslist)) {
                                continue;
                            }
                            $condition = "chapter_mentor_level >= 6 and status = 1 and is_deleted = 0 and id in (".implode(',', $userslist).")";
                            $team_point_list = $this->getmultiple_tables_records("login_master",array("id,parent_user,first_name,partnership_level,chapter_mentor_level,is_deleted,status"),"","","",$condition,"","","","created_date","asc","","","","1");
                           
                            $total_team_mentor += (int)$team_point_list;
                        }

                        if($total_team_mentor >= 3)
                        {
                            $lcondition = "id = ".$puser;
                            $edata["chapter_mentor_level"] = '8';
                            $this->update("login_master", $edata, $lcondition);
                        }

                        if($total_team_mentor >= 7)
                        {
                            $lcondition = "id = ".$puser;
                            $tdata["chapter_mentor_level"] = '9';
                            $this->update("login_master", $tdata, $lcondition);
                        }
                        if($total_team_mentor >= 14)
                        {
                            $lcondition = "id = ".$puser;
                            $rdata["chapter_mentor_level"] = '10';
                            $this->update("login_master", $rdata, $lcondition);
                        }  
                    }
                }
            }
        }
    }

    public function referral_earning_rate($user_id)
    {
        $user_id = (int)$user_id;
        $direct_members = $this->db->db->table('login_master')
            ->where('parent_user', $user_id)->where('status', 1)->where('is_deleted', 0)
            ->countAllResults();
        $partner = (float)get_percentage($direct_members, 'partner');
        $bonus = (float)get_percentage($direct_members, 'bonus');
        $income = $this->getmultiple_tables_records(
            'user_income', array('increase_percentage'), '', '', '', 'user_id = '.$user_id
        );
        $increase = !empty($income[0]['increase_percentage']) ? (float)$income[0]['increase_percentage'] : 0;
        return array(
            'direct_member_count' => (int)$direct_members,
            'partner_percent' => $partner,
            'bonus_percent' => $bonus,
            'earned_increase_percent' => $increase,
            'direct_referral_rate_percent' => $partner + $bonus + $increase
        );
    }

    public function parent_user_income($user_id, $subscription_amount_paid = '1', $admin_id = null, $source_type = null, $source_id = 0, $plan_amount = null)
    {
        if (empty($user_id) || empty($subscription_amount_paid) || (string)$subscription_amount_paid !== '1') {
            return false;
        }

        $condition = "id = " . (int)$user_id;
        $parents_list = $this->getmultiple_tables_records("login_master", array("id,type_of_user,parent_user"), "", "", "", $condition);
        if (empty($parents_list)) {
            return false;
        }

        $type_of_user = $parents_list[0]['type_of_user'];
        $subscriptionamt = $this->getmultiple_tables_records("user_type", array("id,user_type,subscription_amount"), "", "", "", "id = " . (int)$type_of_user);
        $sub_amt = $plan_amount !== null ? (float)$plan_amount : (!empty($subscriptionamt[0]['subscription_amount']) ? (float)$subscriptionamt[0]['subscription_amount'] : 0);
        if ($sub_amt <= 0) return false;

        $parents_user_list = $this->get_user_ancestry_ids($user_id);
        $earnedAt = (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata')))->format('Y-m-d H:i:s');
        $event_id = null;
        if ($source_type !== null) {
            $source_id = (int)$source_id;
            if ($source_id <= 0) return false;
            $existing = $this->getmultiple_tables_records(
                'membership_commission_events', array('id'), '', '', '',
                "source_type = '".$this->db->escapeString($source_type)."' and source_id = ".$source_id
            );
            if (!empty($existing)) return true;

            // Keep the exact signup chain visible even if a profile changes later.
            $chain = array();
            foreach (array_merge(array_reverse($parents_user_list), array((int)$user_id)) as $chain_user_id) {
                $person = $this->getmultiple_tables_records(
                    'login_master', array('id,first_name,last_name'), '', '', '', 'id = '.(int)$chain_user_id
                );
                if (!empty($person)) {
                    $chain[] = array(
                        'user_id' => (int)$person[0]['id'],
                        'name' => trim($person[0]['first_name'].' '.$person[0]['last_name'])
                    );
                }
            }
            $event_id = $this->insert('membership_commission_events', array(
                'source_type' => $source_type,
                'source_id' => $source_id,
                'member_user_id' => (int)$user_id,
                'plan_id' => (int)$type_of_user,
                'plan_amount' => $sub_amt,
                'chain_json' => json_encode($chain),
                'created_date' => $earnedAt
            ));
            if (!$event_id) return false;
        }
        if (empty($parents_user_list)) {
            return true;
        }

        $i = 1;
        $percentage = 0;
        foreach ($parents_user_list as $puser) {
            $puser = (int)$puser;
            if ($puser <= 0) continue;

            $parent = $this->db->db->query('SELECT role_type FROM login_master
                WHERE id = ? AND status = 1 AND is_deleted = 0 FOR UPDATE', array($puser))->getRowArray();
            if (!$parent) {
                $i++;
                continue;
            }

            $total_team_member = $this->getmultiple_tables_records("login_master", array("id"), "", "", "", "status = 1 and is_deleted = 0 and parent_user = " . $puser, "", "", "", "", "", "", "", "", "1");
            $partner_percentage = (float) get_percentage($total_team_member, 'partner');
            $bonus_percentage = (float) get_percentage($total_team_member, 'bonus');

            $userpoints = $this->getmultiple_tables_records("user_income", array("user_id,total_income,increase_percentage"), "", "", "", "user_id = " . $puser, "", "", "", "created_date", "asc");
            $u_increase_per = !empty($userpoints[0]['increase_percentage']) ? (float)$userpoints[0]['increase_percentage'] : 0;
            $total_percentage = $partner_percentage + $bonus_percentage;

            if ($i == 1) {
                $percentage = $total_percentage + $u_increase_per;
            } else {
                // An inactive ancestor still occupies their level in the chain.
                $percentage = 5 / pow(2, $i - 2);
            }
            $bonus_income = ($sub_amt * $percentage) / 100;

            $role_id = (int)$parent['role_type'];
            if ($role_id > 2) {
                $this->add_newuser_income($puser, $admin_id);
                $income_history = array(
                    "user_id" => $user_id,
                    "total_percentage" => floatval($percentage),
                    "member_percentage" => $partner_percentage,
                    "bonus_percentage" => $bonus_percentage,
                    "fees" => $sub_amt,
                    "user_income" => round($bonus_income, 2),
                    "created_date" => $earnedAt,
                    "my_points" => 0,
                    "updated_by" => $admin_id ?: $puser,
                    "created_by" => $puser,
                );
                if ($event_id !== null) {
                    $income_history['commission_event_id'] = $event_id;
                    $income_history['chain_level'] = $i;
                }
                if (!$this->insert('user_income_history', $income_history)) return false;

                $user_income_data = array(
                    "user_id" => $puser,
                    "total_percentage" => $total_percentage,
                    "member_percentage" => $partner_percentage,
                    "bonus_percentage" => $bonus_percentage,
                );
                $this->update('user_income', $user_income_data, array('user_id' => $puser));
                $this->db->db->table('user_income')->where('user_id', $puser)
                    ->set('total_income', 'total_income + '.round($bonus_income, 2), false)->update();
            }

            $i++;
        }

        return true;
    }

    public function parent_user_point($parent_user_id, $user_id)
    {
        $parent_user_id = (int)$parent_user_id;
        $user_id = (int)$user_id;

        if ($parent_user_id <= 0) return false;

        $enroll_points = (float) get_points('6', 'points');
        if ($enroll_points <= 0) $enroll_points = 10;

        $point_data = array(
            "point_type_id" => 6,
            "user_id" => $parent_user_id,
            "user_points" => $enroll_points,
            "created_date" => date('Y-m-d H:i:s'),
            "created_by" => $user_id,
        );
        $this->insert('points_transaction_history', $point_data);

        $puserpoint = $this->getmultiple_tables_records("user_income", array("my_points"), "", "", "", "user_id = " . $parent_user_id);
        $curr_points = !empty($puserpoint[0]['my_points']) ? (float)$puserpoint[0]['my_points'] : 0;
        $this->update("user_income", array("my_points" => $curr_points + $enroll_points), array("user_id" => $parent_user_id));

        return true;
    }

    public function add_newuser_income($user_id, $admin_id = null)
    {
        $user_id = (int)$user_id;
        if ($user_id <= 0) return false;
        $existing = $this->getmultiple_tables_records("user_income", array("user_income_id"), "", "", "", "user_id = " . $user_id);
        if (empty($existing)) {
            $data = array(
                "user_id" => $user_id,
                "total_income" => 0,
                "total_percentage" => 0,
                "member_percentage" => 0,
                "bonus_percentage" => 0,
                "updated_by" => $admin_id ?: $user_id,
                "my_points" => 0,
                "renewal_wallat_amount" => 0,
                "paid_amount" => 0,
                "outstanding_amount" => 0,
                "increase_percentage" => 0,
                "point_counter" => 0,
                "created_date" => date('Y-m-d H:i:s'),
                "created_by" => $admin_id ?: $user_id,
            );
            $this->insert('user_income', $data);
        }
        return true;
    }

    public function user_n_parent_user_points($user_id)
    {
        $user_id = (int)$user_id;
        if ($user_id <= 0) return false;

        $condition = "u.user_id = " . $user_id;
        $join_tables = array("login_master as l" => "l.id = u.user_id");
        $userpoint = $this->getmultiple_tables_records("user_income as u", array("u.my_points, u.point_counter, l.parent_user"), $join_tables, "left", "", $condition);
        if (!empty($userpoint) && !empty($userpoint[0]['my_points'])) {
            $user_check_point = (float) get_points('15', 'amount_points'); // 1000
            $user_point = (float) get_points('15', 'points'); // 10
            if ($user_check_point <= 0) $user_check_point = 1000;
            if ($user_point <= 0) $user_point = 10;

            $reset_counter = floor((float)$userpoint[0]['my_points'] / $user_check_point);
            $point_counter = (int)$userpoint[0]['point_counter'];

            if (!empty($reset_counter) && ($point_counter < $reset_counter)) {
                $total_counter = $reset_counter - $point_counter;
                $updated_points = (float)$userpoint[0]['my_points'];
                $updated_counter = $point_counter;

                for ($j = 1; $j <= $total_counter; $j++) {
                    $updated_points += $user_point;
                    $updated_counter += 1;

                    $point_data = array(
                        "point_type_id" => 15,
                        "user_id" => $user_id,
                        "user_points" => $user_point,
                        "created_date" => date('Y-m-d H:i:s'),
                        "created_by" => $user_id,
                    );
                    $this->insert('points_transaction_history', $point_data);

                    if (!empty($userpoint[0]['parent_user'])) {
                        $parent_id = (int)$userpoint[0]['parent_user'];
                        $puserpoint = $this->getmultiple_tables_records("user_income", array("my_points"), "", "", "", "user_id = " . $parent_id);
                        $parent_curr = !empty($puserpoint[0]['my_points']) ? (float)$puserpoint[0]['my_points'] : 0;
                        $this->update("user_income", array("my_points" => $parent_curr + $user_point), array("user_id" => $parent_id));

                        $this->insert('points_transaction_history', array(
                            "point_type_id" => 15,
                            "user_id" => $parent_id,
                            "user_points" => $user_point,
                            "created_date" => date('Y-m-d H:i:s'),
                            "created_by" => $user_id,
                        ));
                    }
                }

                $this->update("user_income", array("my_points" => $updated_points, "point_counter" => $updated_counter), array("user_id" => $user_id));
            }
        }
        return true;
    }

    public function renew_member_point($parent_user_id, $user_id, $year = 1)
    {
        $parent_user_id = (int)$parent_user_id;
        $user_id = (int)$user_id;
        $year = max(1, (int)$year);

        if ($parent_user_id <= 0) return false;

        $renew_points = (float) get_points('7', 'points');
        if ($renew_points <= 0) $renew_points = 15;
        $total_points = $renew_points * $year;

        $point_data = array(
            "point_type_id" => 7,
            "user_id" => $parent_user_id,
            "user_points" => $total_points,
            "created_date" => date('Y-m-d H:i:s'),
            "created_by" => $user_id,
        );
        $this->insert('points_transaction_history', $point_data);

        $puserpoint = $this->getmultiple_tables_records("user_income", array("my_points"), "", "", "", "user_id = " . $parent_user_id);
        $curr_points = !empty($puserpoint[0]['my_points']) ? (float)$puserpoint[0]['my_points'] : 0;
        $this->update("user_income", array("my_points" => $curr_points + $total_points), array("user_id" => $parent_user_id));

        return true;
    }
}
