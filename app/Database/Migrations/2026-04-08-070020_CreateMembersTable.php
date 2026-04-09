<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMembersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'member_code'         => ['type' => 'VARCHAR', 'constraint' => 50],
            'sponsor_member_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'placement_parent_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'placement_side'      => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'package_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'activation_status'   => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pending'],
            'activated_at'        => ['type' => 'DATETIME', 'null' => true],
            'wallet_balance'      => ['type' => 'DECIMAL', 'constraint' => '18,2', 'default' => 0],
            'left_volume'         => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'right_volume'        => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'total_pairs'         => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'pair_balance'        => ['type' => 'DECIMAL', 'constraint' => '18,2', 'default' => 0],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('user_id');
        $this->forge->addUniqueKey('member_code');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('package_id', 'packages', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('members');
    }

    public function down()
    {
        $this->forge->dropTable('members', true);
    }
}
