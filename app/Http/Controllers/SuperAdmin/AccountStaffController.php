<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AccountStaffController extends Controller
{
    // Show all vendors
    public function index()
    {
    
        return view('superadmin.staff.index');
    }

    
}
