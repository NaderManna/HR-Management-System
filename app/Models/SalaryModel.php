<?php

namespace App\Models;

use CodeIgniter\Model;

class SalaryModel extends Model
{
    protected $table = 'salaries';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'salary'
    ];
}