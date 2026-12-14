<?php

namespace App\Models;

use App\Libraries\CI3DbAdapter;

#[ \AllowDynamicProperties ]
class BaseModel
{
    /** @var CI3DbAdapter */
    public $db;
    public $table_name;

    public function __construct()
    {
        $this->db = new CI3DbAdapter(\Config\Database::connect());
    }
}
