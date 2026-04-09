<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SettingsTableSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('settings')->ignore(true)->insertBatch([
            [
                'group_name' => 'wallet',
                'key_name'   => 'min_withdraw',
                'value'      => '100000',
                'type'       => 'number',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'group_name' => 'bonus',
                'key_name'   => 'pair_volume',
                'value'      => '100',
                'type'       => 'number',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'group_name' => 'bonus',
                'key_name'   => 'pair_bonus',
                'value'      => '25000',
                'type'       => 'number',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'group_name' => 'bonus',
                'key_name'   => 'matching_bonus_percent',
                'value'      => '10',
                'type'       => 'number',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'group_name' => 'site',
                'key_name'   => 'homepage_badge',
                'value'      => 'Platform bisnis jaringan terpercaya',
                'type'       => 'string',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'group_name' => 'site',
                'key_name'   => 'homepage_headline',
                'value'      => 'Bangun jaringan penjualan yang profesional dan berkembang bersama tim Anda.',
                'type'       => 'string',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'group_name' => 'site',
                'key_name'   => 'homepage_subheadline',
                'value'      => 'Dirancang untuk mendukung pertumbuhan tim, bonus jaringan, dan penjualan produk dalam satu sistem yang rapi dan mudah dipantau.',
                'type'       => 'string',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'group_name' => 'site',
                'key_name'   => 'contact_whatsapp',
                'value'      => '081234567890',
                'type'       => 'string',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'group_name' => 'payment',
                'key_name'   => 'manual_payment_instructions',
                'value'      => 'Transfer ke rekening perusahaan lalu unggah bukti pembayaran pada halaman akun Anda.',
                'type'       => 'string',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'group_name' => 'payment',
                'key_name'   => 'midtrans_server_key',
                'value'      => '',
                'type'       => 'string',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'group_name' => 'payment',
                'key_name'   => 'midtrans_client_key',
                'value'      => '',
                'type'       => 'string',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
