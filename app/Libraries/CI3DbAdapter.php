<?php

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\BaseBuilder;

#[ \AllowDynamicProperties ]
class CI3DbAdapter
{
    /** @var BaseConnection */
    public $db;

    /** @var BaseBuilder|null */
    protected $builder = null;

    protected $lastSql = '';

    // ---------------------------------------------------------------
    // Pending clause storage — used when clauses are set BEFORE
    // the table is known (CI3 pattern: where() before from()/update())
    // Each entry: [ 'type' => 'where|orWhere|...', 'args' => [...] ]
    // ---------------------------------------------------------------
    protected $pendingSelect  = [];
    protected $pendingClauses = []; // all non-select pending clauses

    public function __construct(BaseConnection $db = null)
    {
        $this->db = $db ?? \Config\Database::connect();
    }

    // ---------------------------------------------------------------
    // Builder management
    // ---------------------------------------------------------------

    /**
     * Return the active builder. NEVER falls back to 'dual'.
     * Clause methods that call this before a table is set will queue instead.
     */
    protected function getBuilder(string $table = ''): ?BaseBuilder
    {
        if ($this->builder === null && !empty($table)) {
            $this->builder = $this->db->table($table);
            $this->flushPending();
        }
        return $this->builder;
    }

    /**
     * Apply all pending selects and clauses to the current builder.
     */
    protected function flushPending(): void
    {
        if ($this->builder === null) return;

        foreach ($this->pendingSelect as $s) {
            $this->builder->select($s[0], $s[1]);
        }
        $this->pendingSelect = [];

        foreach ($this->pendingClauses as $clause) {
            [$method, $args] = $clause;
            $this->builder->{$method}(...$args);
        }
        $this->pendingClauses = [];
    }

    /**
     * Queue a clause or apply it directly if a builder is already active.
     */
    protected function queueClause(string $method, array $args): self
    {
        if ($this->builder !== null) {
            $this->builder->{$method}(...$args);
        } else {
            $this->pendingClauses[] = [$method, $args];
        }
        return $this;
    }

    public function resetBuilder(): void
    {
        $this->builder        = null;
        $this->pendingSelect  = [];
        $this->pendingClauses = [];
    }

    // ---------------------------------------------------------------
    // SELECT / FROM
    // ---------------------------------------------------------------

    public function select($select = '*', $escape = null): self
    {
        if ($this->builder !== null) {
            $this->builder->select($select, $escape);
        } else {
            $this->pendingSelect[] = [$select, $escape];
        }
        return $this;
    }

    public function from($from, $limit = null, $offset = null): self
    {
        $this->builder = $this->db->table($from);
        $this->flushPending();
        if ($limit !== null) {
            $this->builder->limit($limit, $offset);
        }
        return $this;
    }

    // ---------------------------------------------------------------
    // JOIN
    // ---------------------------------------------------------------

    public function join($table, $cond, $type = '', $escape = null): self
    {
        return $this->queueClause('join', [$table, $cond, $type, $escape]);
    }

    // ---------------------------------------------------------------
    // WHERE clauses — queue when no builder yet
    // ---------------------------------------------------------------

    public function where($key, $value = null, $escape = null): self
    {
        if (is_array($key)) {
            foreach ($key as $k => $v) {
                $this->queueClause('where', [$k, $v, $escape]);
            }
            return $this;
        }
        if ($value === null && $escape === false) {
            return $this->queueClause('where', [$key, null, false]);
        }
        if ($value === null) {
            return $this->queueClause('where', [$key]);
        }
        return $this->queueClause('where', [$key, $value, $escape]);
    }

    public function or_where($key, $value = null, $escape = null): self
    {
        return $this->queueClause('orWhere', [$key, $value, $escape]);
    }

    public function where_in($key = null, $values = null, $escape = null): self
    {
        return $this->queueClause('whereIn', [$key, (array)$values, $escape]);
    }

    public function where_not_in($key = null, $values = null, $escape = null): self
    {
        return $this->queueClause('whereNotIn', [$key, (array)$values, $escape]);
    }

    // ---------------------------------------------------------------
    // LIKE
    // ---------------------------------------------------------------

    public function like($field, $match = '', $side = 'both', $escape = null): self
    {
        return $this->queueClause('like', [$field, $match, $side, $escape]);
    }

    public function or_like($field, $match = '', $side = 'both', $escape = null): self
    {
        return $this->queueClause('orLike', [$field, $match, $side, $escape]);
    }

    // ---------------------------------------------------------------
    // GROUP BY / HAVING / ORDER BY / LIMIT
    // ---------------------------------------------------------------

    public function group_by($by, $escape = null): self
    {
        return $this->queueClause('groupBy', [$by, $escape]);
    }

    public function having($key, $value = null, $escape = null): self
    {
        return $this->queueClause('having', [$key, $value, $escape]);
    }

    public function order_by($orderby, $direction = '', $escape = null): self
    {
        if (!empty($orderby)) {
            $this->queueClause('orderBy', [$orderby, $direction, $escape]);
        }
        return $this;
    }

    public function limit($value, $offset = 0): self
    {
        return $this->queueClause('limit', [(int)$value, (int)$offset]);
    }

    // ---------------------------------------------------------------
    // GET
    // ---------------------------------------------------------------

    public function get($table = '', $limit = null, $offset = null)
    {
        if (!empty($table)) {
            $this->from($table);
            if ($limit !== null) {
                $this->builder->limit($limit, $offset);
            }
        }

        $builder = $this->builder;
        if ($builder === null) {
            $this->resetBuilder();
            return new CI3QueryResultAdapter(null);
        }

        $query = $builder->get();
        $this->lastSql = (string)$this->db->getLastQuery();
        $this->resetBuilder();
        return new CI3QueryResultAdapter($query);
    }

    // ---------------------------------------------------------------
    // INSERT
    // ---------------------------------------------------------------

    public function insert($table, $data = null, $escape = null)
    {
        $builder = $this->db->table($table);
        $res = $builder->insert($data, $escape);
        $this->lastSql = (string)$this->db->getLastQuery();
        return $res;
    }

    public function insert_batch($table, $data = null, $escape = null)
    {
        $builder = $this->db->table($table);
        return $builder->insertBatch($data, $escape);
    }

    public function insert_id()
    {
        return $this->db->insertID();
    }

    // ---------------------------------------------------------------
    // UPDATE — always uses correct table; flushes pending WHERE clauses
    // ---------------------------------------------------------------

    public function update($table, $data = null, $where = null, $limit = null)
    {
        // Start with a fresh builder for the correct table
        $builder = $this->db->table($table);

        // Flush any pending clauses (e.g. where() called before update())
        foreach ($this->pendingClauses as $clause) {
            [$method, $args] = $clause;
            $builder->{$method}(...$args);
        }
        $this->pendingClauses = [];

        // If there was already an active builder (table set via from()),
        // we can't easily transfer its compiled state, but the pending
        // clause pattern above covers the common CI3 usage.
        $this->builder = null;

        // Apply any WHERE passed directly to update()
        if ($where !== null && $where !== '') {
            if (is_array($where)) {
                $builder->where($where);
            } else {
                $builder->where($where, null, false);
            }
        }

        $res = $builder->update($data, null, $limit);
        $this->lastSql = (string)$this->db->getLastQuery();
        $this->resetBuilder();
        return $res;
    }

    public function update_batch($table, $data = null, $key = null)
    {
        $builder = $this->db->table($table);
        return $builder->updateBatch($data, $key);
    }

    // ---------------------------------------------------------------
    // DELETE
    // ---------------------------------------------------------------

    public function delete($table = '', $where = '', $limit = null, $reset_data = true)
    {
        if (!empty($table)) {
            $builder = $this->db->table($table);
            // Flush pending clauses into this builder
            foreach ($this->pendingClauses as $clause) {
                [$method, $args] = $clause;
                $builder->{$method}(...$args);
            }
            $this->pendingClauses = [];
            $this->builder = null;
        } else {
            $builder = $this->builder ?? $this->db->table('__none__');
        }

        if ($where !== '' && $where !== null) {
            if (is_array($where)) {
                $builder->where($where);
            } else {
                $builder->where($where, null, false);
            }
        }

        $res = $builder->delete('', $limit, $reset_data);
        $this->lastSql = (string)$this->db->getLastQuery();
        $this->resetBuilder();
        return $res;
    }

    // ---------------------------------------------------------------
    // RAW QUERY
    // ---------------------------------------------------------------

    public function query($sql, $binds = false, $return_object = true)
    {
        $query = $this->db->query($sql, $binds);
        $this->lastSql = (string)$this->db->getLastQuery();
        return new CI3QueryResultAdapter($query);
    }

    // ---------------------------------------------------------------
    // ESCAPE / UTILITY
    // ---------------------------------------------------------------

    public function escapeString($str)
    {
        return $this->db->escapeString($str);
    }

    public function escape_str($str)
    {
        return $this->db->escapeString($str);
    }

    public function last_query()
    {
        return $this->lastSql ?: (string)$this->db->getLastQuery();
    }

    // ---------------------------------------------------------------
    // TRANSACTIONS
    // ---------------------------------------------------------------

    public function trans_start($test_mode = false)
    {
        return $this->db->transStart($test_mode);
    }

    public function trans_complete()
    {
        return $this->db->transComplete();
    }

    public function trans_status()
    {
        return $this->db->transStatus();
    }

    public function escape_like_str($str)
    {
        return $this->db->escapeLikeString($str);
    }

    // ---------------------------------------------------------------
    // Magic passthrough for any CI4 db/builder methods not listed above
    // ---------------------------------------------------------------

    public function __get($name)
    {
        if ($name === 'conn_id') {
            return $this->db->connID ?? null;
        }
        if (isset($this->db->$name)) {
            return $this->db->$name;
        }
        return null;
    }

    public function __call($name, $arguments)
    {
        if (method_exists($this->db, $name)) {
            return call_user_func_array([$this->db, $name], $arguments);
        }
        if ($this->builder !== null && method_exists($this->builder, $name)) {
            return call_user_func_array([$this->builder, $name], $arguments);
        }
        return null;
    }
}

// ---------------------------------------------------------------------------

class CI3QueryResultAdapter
{
    protected $query;

    public function __construct($query)
    {
        $this->query = $query;
    }

    public function num_rows()
    {
        if (!$this->query) return 0;
        return $this->query->getNumRows();
    }

    public function result_array()
    {
        if (!$this->query) return [];
        return $this->query->getResultArray();
    }

    public function row_array($n = 0)
    {
        if (!$this->query) return [];
        return $this->query->getRowArray($n);
    }

    public function result()
    {
        if (!$this->query) return [];
        return $this->query->getResult();
    }

    public function row($n = 0, $type = 'object')
    {
        if (!$this->query) return null;
        return $this->query->getRow($n, $type);
    }

    public function free_result()
    {
        // CI4 handles this automatically
    }
}
