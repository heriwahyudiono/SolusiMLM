<?php

namespace App\Models;

use CodeIgniter\Model;

class MemberModel extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_SUSPENDED = 'suspended';

    protected $table = 'members';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'user_id',
        'member_code',
        'sponsor_member_id',
        'placement_parent_id',
        'placement_side',
        'package_id',
        'activation_status',
        'activated_at',
        'wallet_balance',
        'left_volume',
        'right_volume',
        'total_pairs',
        'pair_balance',
        'address',
        'bank_name',
        'bank_account_name',
        'bank_account_number',
    ];

    public function findByCode(string $memberCode): ?array
    {
        return $this->where('member_code', $memberCode)->first();
    }

    public function directDownlines(int $memberId): array
    {
        return $this->where('sponsor_member_id', $memberId)->findAll();
    }
}
