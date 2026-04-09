<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrderItemsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'product_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'product_name'     => ['type' => 'VARCHAR', 'constraint' => 150],
            'qty'              => ['type' => 'INT', 'constraint' => 11, 'default' => 1],
            'unit_price'       => ['type' => 'DECIMAL', 'constraint' => '18,2', 'default' => 0],
            'subtotal'         => ['type' => 'DECIMAL', 'constraint' => '18,2', 'default' => 0],
            'commission_value' => ['type' => 'DECIMAL', 'constraint' => '18,2', 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('order_items');
    }

    public function down()
    {
        $this->forge->dropTable('order_items', true);
    }
}
