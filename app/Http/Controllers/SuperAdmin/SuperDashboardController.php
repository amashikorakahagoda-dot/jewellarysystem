<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ActivityLog;
use App\Models\UsersManagement;

class SuperDashboardController extends Controller
{
    public function index()
    {
        $users = UsersManagement::paginate(6); // fetch users

        $recentActivities = ActivityLog::with('user')
            ->latest()
            ->take(5)
            ->get(); // fetch recent activities

        return view('superadmin.dashboard.index', compact('users', 'recentActivities'));
    }
}

