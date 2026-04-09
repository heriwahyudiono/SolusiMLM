<?php

namespace App\Models;

use CodeIgniter\Model;

class PackageModel extends Model
{
    protected $table = 'packages';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'name',
        'slug',
        'price',
        'bv',
        'sponsor_bonus',
        'pairing_bonus',
        'description',
        'is_active',
        'sort_order',
    ];
}
