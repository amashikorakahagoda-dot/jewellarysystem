<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
   public function index()
{
    // Dummy data array
    $vendors = [
        (object)[
            'name' => 'Vendor 1',
            'email' => 'vendor1@example.com',
            'phone' => '1234567890',
            'directors' => [
                (object)['name' => 'Director A'],
                (object)['name' => 'Director B'],
            ],
        ],
        (object)[
            'name' => 'Vendor 2',
            'email' => 'vendor2@example.com',
            'phone' => '0987654321',
            'directors' => [
                (object)['name' => 'Director X'],
            ],
        ],
    ];

    return view('vendors.index', compact('vendors'));
}


    
}