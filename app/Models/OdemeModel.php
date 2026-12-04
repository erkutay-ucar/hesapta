<?php

namespace App\Models;

use CodeIgniter\Model;

class OdemeModel extends Model
{
    protected $table = 'payments';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['table_id', 'table_name', 'user_id', 'amount', 'method', 'bill_closed'];
}
