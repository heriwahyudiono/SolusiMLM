<?php

namespace App\Models;

use CodeIgniter\Model;

class WithdrawRequestModel extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_PAID = 'paid';
    public const STATUS_REJECTED = 'rejected';

    protected $table = 'withdraw_requests';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'user_id',
        'member_id',
        'amount',
        'admin_fee',
        'amount_received',
        'status',
        'processed_by',
        'requested_at',
        'processed_at',
        'notes',
    ];
}
