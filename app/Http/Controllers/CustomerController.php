<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = [
            [
                'name' => 'Erena Johnson',
                'customer_number' => 'Customer # 1',
                'email' => 'email@example.com',
                'phone' => '(555) 123-4567',
                'purchases' => 12,
                'total_spent' => 8450,
                'last_purchase' => '2023-04-28'
            ],
            [
                'name' => 'Michael Smith',
                'customer_number' => 'Customer # 2',
                'email' => 'email@example.com',
                'phone' => '(555) 234-5678',
                'purchases' => 8,
                'total_spent' => 5320,
                'last_purchase' => '2023-05-01'
            ],
            [
                'name' => 'Sophia Williams',
                'customer_number' => 'Customer # 3',
                'email' => 'email@example.com',
                'phone' => '(555) 345-6789',
                'purchases' => 15,
                'total_spent' => 12790,
                'last_purchase' => '2023-04-30'
            ],
            [
                'name' => 'James Brown',
                'customer_number' => 'Customer # 4',
                'email' => 'email@example.com',
                'phone' => '(555) 456-7890',
                'purchases' => 5,
                'total_spent' => 3280,
                'last_purchase' => '2023-04-15'
            ],
            [
                'name' => 'Ohio Davis',
                'customer_number' => 'Customer # 5',
                'email' => 'email@example.com',
                'phone' => '(555) 567-8901',
                'purchases' => 9,
                'total_spent' => 6890,
                'last_purchase' => '2023-04-22'
            ],
        ];

        $totalCustomers = 24;
        $showingCount = count($customers);

        return view('accounts.index', compact('customers', 'totalCustomers', 'showingCount'));
    }


}