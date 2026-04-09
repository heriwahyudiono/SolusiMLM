<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePackagesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 100],
            'slug'          => ['type' => 'VARCHAR', 'constraint' => 100],
            'price'         => ['type' => 'DECIMAL', 'constraint' => '18,2', 'default' => 0],
            'bv'            => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'sponsor_bonus' => ['type' => 'DECIMAL', 'constraint' => '18,2', 'default' => 0],
            'pairing_bonus' => ['type' => 'DECIMAL', 'constraint' => '18,2', 'default' => 0],
            'description'   => ['type' => 'TEXT', 'null' => true],
            'sort_order'    => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'is_active'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('packages');
    }

    public function down()
    {
        $this->forge->dropTable('packages', true);
    }
}
