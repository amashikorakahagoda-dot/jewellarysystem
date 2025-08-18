<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SalesController extends Controller
{
    public function index()
    {
        $orders = [
            [
                'order_id' => 'QRD-2023-1001',
                'customer' => 'Emma Johnson',
                'date' => '2023-05-01',
                'items' => 'Diamond Engagement Ring x 1',
                'total' => '$2,499',
                'payment' => 'Credit Card',
                'status' => 'Compressed',
                'status_badge' => 'success',
            ],
            [
                'order_id' => 'QRD-2023-1002',
                'customer' => 'Michael Smith',
                'date' => '2023-04-30',
                'items' => 'Gold Chain Necklace x 1',
                'total' => '$889',
                'payment' => 'PayPal',
                'status' => 'Compressed',
                'status_badge' => 'success',
            ],
            [
                'order_id' => 'QRD-2023-1003',
                'customer' => 'Sophia Williams',
                'date' => '2023-04-29',
                'items' => 'Sapphire Earnings x 1',
                'total' => '$1,250',
                'payment' => 'Credit Card',
                'status' => 'Compressed',
                'status_badge' => 'success',
            ],
            [
                'order_id' => 'QRD-2023-1004',
                'customer' => 'James Brown',
                'date' => '2023-04-28',
                'items' => 'Pearl Bracelet x 1',
                'total' => '$850',
                'payment' => 'Cash',
                'status' => 'Compressed',
                'status_badge' => 'success',
            ],
            [
                'order_id' => 'QRD-2023-1005',
                'customer' => 'Olivia David',
                'date' => '2023-04-27',
                'items' => 'Silver Watch x 1',
                'total' => '$1,100',
                'payment' => 'Credit Card',
                'status' => 'Freezing',
                'status_badge' => 'warning',
            ],
            [
                'order_id' => 'QRD-2023-1006',
                'customer' => 'William Wilson',
                'date' => '2023-04-26',
                'items' => 'Gold Bracelet x 1',
                'total' => '$1,450',
                'payment' => 'Credit Card',
                'status' => 'Canceled',
                'status_badge' => 'danger',
            ]
        ];

        $growth = "+12.5%";
    $snowingOrders = "Snowing 6 of 6 orders";

    return view('sales.index', compact('orders', 'growth', 'snowingOrders'));
}
}