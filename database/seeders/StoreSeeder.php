<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('stores')->insert([
            ['name' => 'Colombo Branch', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Kandy Branch', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Galle Branch', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Jaffna Branch', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Negombo Branch', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
