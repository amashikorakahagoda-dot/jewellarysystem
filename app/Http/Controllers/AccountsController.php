<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AccountsController extends Controller
{
    // Display Admin Users
    public function index()
    {
        return view('superadmin.accounts.index');
    }

}
