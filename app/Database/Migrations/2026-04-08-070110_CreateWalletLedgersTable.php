<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateWalletLedgersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'member_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'direction'      => ['type' => 'VARCHAR', 'constraint' => 10],
            'source_type'    => ['type' => 'VARCHAR', 'constraint' => 50],
            'source_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'amount'         => ['type' => 'DECIMAL', 'constraint' => '18,2', 'default' => 0],
            'balance_before' => ['type' => 'DECIMAL', 'constraint' => '18,2', 'default' => 0],
            'balance_after'  => ['type' => 'DECIMAL', 'constraint' => '18,2', 'default' => 0],
            'description'    => ['type' => 'VARCHAR', 'constraint' => 255],
            'status'         => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'posted'],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('wallet_ledgers');
    }

    public function down()
    {
        $this->forge->dropTable('wallet_ledgers', true);
    }
}
