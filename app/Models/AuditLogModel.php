<?php

namespace App\Models;

use CodeIgniter\Model;

class AuditLogModel extends Model
{
    protected $table = 'audit_logs';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'actor_user_id',
        'actor_name',
        'target_type',
        'target_id',
        'action',
        'message',
        'context',
    ];
}
