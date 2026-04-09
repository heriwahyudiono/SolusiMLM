<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPaymentProviderFields extends Migration
{
    public function up()
    {
        $this->forge->addColumn('payment_transactions', [
            'provider' => [
                'type' => 'VARCHAR',
                'constraint' => 30,
                'null' => true,
                'after' => 'channel',
            ],
            'provider_status' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
                'after' => 'status',
            ],
            'provider_reference' => [
                'type' => 'VARCHAR',
                'constraint' => 120,
                'null' => true,
                'after' => 'gateway_reference',
            ],
            'signature_status' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true,
                'after' => 'provider_reference',
            ],
            'expires_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'approved_at',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('payment_transactions', [
            'provider',
            'provider_status',
            'provider_reference',
            'signature_status',
            'expires_at',
        ]);
    }
}
