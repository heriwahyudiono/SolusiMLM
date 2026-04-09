<?php

namespace App\Models;

use CodeIgniter\Model;

class WalletLedgerModel extends Model
{
    protected $table = 'wallet_ledgers';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'user_id',
        'member_id',
        'direction',
        'source_type',
        'source_id',
        'amount',
        'balance_before',
        'balance_after',
        'description',
        'status',
    ];
}
