<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrdersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_no'       => ['type' => 'VARCHAR', 'constraint' => 60],
            'user_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'member_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'total_amount'   => ['type' => 'DECIMAL', 'constraint' => '18,2', 'default' => 0],
            'status'         => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pending'],
            'payment_status' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pending'],
            'notes'          => ['type' => 'TEXT', 'null' => true],
            'paid_at'        => ['type' => 'DATETIME', 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('order_no');
        $this->forge->createTable('orders');
    }

    public function down()
    {
        $this->forge->dropTable('orders', true);
    }
}
