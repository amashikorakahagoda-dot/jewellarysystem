<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AccountVendorController extends Controller
{
    // Show all vendors
    public function index()
    {
    
        return view('superadmin.vendors.index');
    }

    
}
