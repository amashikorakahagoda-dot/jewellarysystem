<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run()
    {
        $customers = [
            ['name' => 'Emma Johnson', 'email' => 'emma@example.com', 'phone' => '(555) 123-4567', 'purchases' => 12, 'total_spent' => 8450, 'last_purchase' => '2023-04-28'],
            ['name' => 'Michael Smith', 'email' => 'michael@example.com', 'phone' => '(555) 234-5678', 'purchases' => 8, 'total_spent' => 5320, 'last_purchase' => '2023-05-01'],
            ['name' => 'Sophia Williams', 'email' => 'sophia@example.com', 'phone' => '(555) 345-6789', 'purchases' => 15, 'total_spent' => 12750, 'last_purchase' => '2023-04-30'],
            ['name' => 'James Brown', 'email' => 'james@example.com', 'phone' => '(555) 456-7890', 'purchases' => 5, 'total_spent' => 3280, 'last_purchase' => '2023-04-15'],
            ['name' => 'Olivia Davis', 'email' => 'olivia@example.com', 'phone' => '(555) 567-8901', 'purchases' => 9, 'total_spent' => 6890, 'last_purchase' => '2023-04-22'],
        ];

        foreach ($customers as $index => $customer) {
            Customer::create([
                'name' => $customer['name'],
                'customer_number' => 'Customer #' . ($index + 1),
                'email' => $customer['email'],
                'phone' => $customer['phone'],
                'purchases' => $customer['purchases'],
                'total_spent' => $customer['total_spent'],
                'last_purchase' => $customer['last_purchase'],
            ]);
        }
    }
}