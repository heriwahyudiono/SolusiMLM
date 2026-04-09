<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMemberProfileFields extends Migration
{
    public function up()
    {
        $this->forge->addColumn('members', [
            'address' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'pair_balance',
            ],
            'bank_name' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'after' => 'address',
            ],
            'bank_account_name' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'after' => 'bank_name',
            ],
            'bank_account_number' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
                'after' => 'bank_account_name',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('members', ['address', 'bank_name', 'bank_account_name', 'bank_account_number']);
    }
}
