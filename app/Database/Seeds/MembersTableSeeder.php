<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MembersTableSeeder extends Seeder
{
    public function run()
    {
        $admin = $this->db->table('users')->where('username', 'admin')->get()->getRowArray();

        if ($admin === null) {
            return;
        }

        $now = date('Y-m-d H:i:s');

        $this->db->table('members')->ignore(true)->insert([
            'user_id'           => $admin['id'],
            'member_code'       => 'SOL-ROOT',
            'activation_status' => 'active',
            'activated_at'      => $now,
            'wallet_balance'    => 0,
            'left_volume'       => 0,
            'right_volume'      => 0,
            'total_pairs'       => 0,
            'pair_balance'      => 0,
            'created_at'        => $now,
            'updated_at'        => $now,
        ]);
    }
}
