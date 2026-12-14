<?php

namespace App\Libraries;

use App\Libraries\CI3DbAdapter;

#[ \AllowDynamicProperties ]
class Dbqueries
{
    public $db;

    public function __construct()
    {
        $this->db = new CI3DbAdapter(\Config\Database::connect());
    }

    public function insert($table, $data)
    {
        $this->db->insert($table, $data);
        return $this->db->insert_id();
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

    public function find($table, $condition, $fields = '*', $is_array = 0)
    {
        $this->db->select($fields);
        $this->db->where($condition);
        $sql = $this->db->get($table);
        if ($is_array == 0) {
            return $sql->row();
        } else {
            return $sql->row_array();
        }
    }

    public function find_all($table, $fields = '*', $condition = '', $order_by = [], $limit = '', $offset = '', $group_by = '')
    {
        $this->db->select($fields);
        if (!empty($order_by)) {
            foreach ($order_by as $key => $order) {
                $this->db->order_by($key, $order);
            }
        }
        if (!empty($group_by)) {
            $this->db->group_by($group_by);
        }
        if (!empty($condition)) {
            $this->db->where($condition);
        }
        if (!empty($limit) && !empty($offset)) {
            $this->db->limit($limit, $offset);
        } elseif (!empty($limit)) {
            $this->db->limit($limit);
        }
        return $this->db->get($table)->result();
    }

    public function delete($table, $condition)
    {
        $this->db->where($condition);
        $this->db->delete($table);
    }

    public function getmultiple_tables_new($query_data)
    {
        extract($query_data);

        if (!empty($fields)) {
            foreach ($fields as $coll => $value) {
                $this->db->select($value, false);
            }
        }

        $this->db->from($table, null, false);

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
            return $query_FC->result();
        }
    }
}
