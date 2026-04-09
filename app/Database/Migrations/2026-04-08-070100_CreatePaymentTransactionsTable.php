<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePaymentTransactionsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'member_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'package_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'reference_no'      => ['type' => 'VARCHAR', 'constraint' => 60],
            'channel'           => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'manual'],
            'amount'            => ['type' => 'DECIMAL', 'constraint' => '18,2', 'default' => 0],
            'status'            => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pending'],
            'proof_notes'       => ['type' => 'TEXT', 'null' => true],
            'gateway_reference' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'paid_at'           => ['type' => 'DATETIME', 'null' => true],
            'approved_at'       => ['type' => 'DATETIME', 'null' => true],
            'metadata'          => ['type' => 'TEXT', 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('reference_no');
        $this->forge->createTable('payment_transactions');
    }

    public function down()
    {
        $this->forge->dropTable('payment_transactions', true);
    }
}
