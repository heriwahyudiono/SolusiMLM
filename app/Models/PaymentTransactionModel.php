<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentTransactionModel extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_PAID = 'paid';
    public const STATUS_EXPIRED = 'expired';

    protected $table = 'payment_transactions';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'user_id',
        'member_id',
        'package_id',
        'reference_no',
        'channel',
        'provider',
        'amount',
        'status',
        'provider_status',
        'proof_notes',
        'proof_path',
        'admin_notes',
        'gateway_reference',
        'provider_reference',
        'signature_status',
        'paid_at',
        'approved_at',
        'expires_at',
        'metadata',
    ];
}
