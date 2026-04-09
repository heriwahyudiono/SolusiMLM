<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_PAID = 'paid';
    public const STATUS_CANCELLED = 'cancelled';

    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'order_no',
        'user_id',
        'member_id',
        'total_amount',
        'status',
        'payment_status',
        'notes',
        'paid_at',
    ];
}
