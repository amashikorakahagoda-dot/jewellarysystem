<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SuperDashboardController extends Controller
{
    
    public function index()
{
    $recentActivities = ActivityLog::with('user')
        ->latest()
        ->take(5)
        ->get();

    return view('superadmin.users.index', compact('recentActivities'));
}
}
