<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateWithdrawRequestsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'member_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'amount'          => ['type' => 'DECIMAL', 'constraint' => '18,2', 'default' => 0],
            'admin_fee'       => ['type' => 'DECIMAL', 'constraint' => '18,2', 'default' => 0],
            'amount_received' => ['type' => 'DECIMAL', 'constraint' => '18,2', 'default' => 0],
            'status'          => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pending'],
            'processed_by'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'requested_at'    => ['type' => 'DATETIME', 'null' => true],
            'processed_at'    => ['type' => 'DATETIME', 'null' => true],
            'notes'           => ['type' => 'TEXT', 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('withdraw_requests');
    }

    public function down()
    {
        $this->forge->dropTable('withdraw_requests', true);
    }
}
