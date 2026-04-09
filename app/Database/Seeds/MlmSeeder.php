<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MlmSeeder extends Seeder
{
    public function run()
    {
        $this->call(UsersTableSeeder::class);
        $this->call(PackagesTableSeeder::class);
        $this->call(MembersTableSeeder::class);
        $this->call(ProductsTableSeeder::class);
        $this->call(SettingsTableSeeder::class);
    }
}
