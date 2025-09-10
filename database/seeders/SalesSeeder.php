<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SalesSeeder extends Seeder
{
    public function run()
    {
        DB::table('sales')->insert([
            [
                'order_id' => 'ORD001',
                'store_id' => 1,
                'customer' => 'John Doe',
                'date' => now(),
                'total' => 15000,
                'amount' => 15000,
                'items' => 'Gold Necklace, Ring',
                'payment' => 'Cash',
                'status' => 'Completed',        // <-- add status
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'order_id' => 'ORD002',
                'store_id' => 2,
                'customer' => 'Jane Smith',
                'date' => now(),
                'total' => 12000,
                'amount' => 12000,
                'items' => 'Silver Earrings',
                'payment' => 'Card',
                'status' => 'Completed',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'order_id' => 'ORD003',
                'store_id' => 3,
                'customer' => 'Michael Lee',
                'date' => now(),
                'total' => 8000,
                'amount' => 8000,
                'items' => 'Gold Bracelet',
                'payment' => 'Cash',
                'status' => 'Completed',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'order_id' => 'ORD004',
                'store_id' => 4,
                'customer' => 'Alice Brown',
                'date' => now(),
                'total' => 5000,
                'amount' => 5000,
                'items' => 'Silver Necklace',
                'payment' => 'Card',
                'status' => 'Completed',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'order_id' => 'ORD005',
                'store_id' => 5,
                'customer' => 'David Clark',
                'date' => now(),
                'total' => 3000,
                'amount' => 3000,
                'items' => 'Gold Ring',
                'payment' => 'Cash',
                'status' => 'Completed',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
