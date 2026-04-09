<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PackagesTableSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('packages')->ignore(true)->insertBatch([
            [
                'name'          => 'Starter',
                'slug'          => 'starter',
                'price'         => 250000,
                'bv'            => 100,
                'sponsor_bonus' => 25000,
                'pairing_bonus' => 25000,
                'description'   => 'Paket awal untuk membangun kaki kiri dan kanan.',
                'sort_order'    => 1,
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'name'          => 'Growth',
                'slug'          => 'growth',
                'price'         => 500000,
                'bv'            => 250,
                'sponsor_bonus' => 50000,
                'pairing_bonus' => 25000,
                'description'   => 'Paket menengah untuk akselerasi poin jaringan.',
                'sort_order'    => 2,
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'name'          => 'Executive',
                'slug'          => 'executive',
                'price'         => 1000000,
                'bv'            => 500,
                'sponsor_bonus' => 100000,
                'pairing_bonus' => 50000,
                'description'   => 'Paket tertinggi untuk leader dan reseller aktif.',
                'sort_order'    => 3,
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ]);
    }
}
