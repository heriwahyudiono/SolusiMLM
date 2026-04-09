<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table = 'settings';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'group_name',
        'key_name',
        'value',
        'type',
    ];

    public function getValue(string $key, mixed $default = null): mixed
    {
        $row = $this->where('key_name', $key)->first();

        return $row['value'] ?? $default;
    }
}
