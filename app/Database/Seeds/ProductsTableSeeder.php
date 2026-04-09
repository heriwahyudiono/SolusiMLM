<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductsTableSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('products')->ignore(true)->insertBatch([
            [
                'sku'              => 'PRD-BEAUTY-01',
                'name'             => 'Beauty Nutrition',
                'price'            => 175000,
                'stock'            => 100,
                'commission_value' => 15000,
                'description'      => 'Produk retail yang tetap memberi cashback jaringan.',
                'is_active'        => 1,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'sku'              => 'PRD-HERBAL-01',
                'name'             => 'Herbal Vitality',
                'price'            => 125000,
                'stock'            => 150,
                'commission_value' => 10000,
                'description'      => 'Produk stok dasar untuk modul reseller.',
                'is_active'        => 1,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
        ]);
    }
}
