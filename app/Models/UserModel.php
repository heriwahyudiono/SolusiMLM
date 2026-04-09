<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    public const ROLE_SUPER_ADMIN = 'super_admin';
    public const ROLE_ADMIN = 'admin';
    public const ROLE_MEMBER = 'member';

    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'name',
        'username',
        'email',
        'phone',
        'password_hash',
        'role',
        'is_active',
        'last_login_at',
    ];
    protected array $casts = [
        'is_active' => 'boolean',
    ];

    public function activeAdmins(): array
    {
        return $this->whereIn('role', [self::ROLE_SUPER_ADMIN, self::ROLE_ADMIN])
            ->orderBy('role', 'ASC')
            ->orderBy('name', 'ASC')
            ->findAll();
    }
}
