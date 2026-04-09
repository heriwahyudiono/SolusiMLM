<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPaymentProofFields extends Migration
{
    public function up()
    {
        $this->forge->addColumn('payment_transactions', [
            'proof_path' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'proof_notes',
            ],
            'admin_notes' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'proof_path',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('payment_transactions', ['proof_path', 'admin_notes']);
    }
}
