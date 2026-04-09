<?php

namespace App\Database\Seeds;

use App\Models\UserModel;
use CodeIgniter\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('users')->ignore(true)->insert([
            'name'          => 'Super Admin',
            'username'      => 'admin',
            'email'         => 'admin@solusimlm.local',
            'phone'         => '081234567890',
            'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
            'role'          => UserModel::ROLE_SUPER_ADMIN,
            'is_active'     => 1,
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);
    }
}
