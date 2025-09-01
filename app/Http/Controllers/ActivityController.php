<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RecentActivity;

class ActivityController extends Controller
{
    // Fetch last 5 activities for dashboard
    public function fetchRecent()
    {
        $activities = RecentActivity::with('actor')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($activity) {
                return [
                    'actor' => $activity->actor->name ?? 'System',
                    'action' => $activity->action,
                    'target' => $activity->target ?? '-',
                    'icon' => $activity->icon ?? 'bi-info-circle-fill',
                    'color' => $activity->color ?? '#6b7280',
                    'created_at' => $activity->created_at->diffForHumans(),
                ];
            });

        return response()->json($activities);
    }

    // View all activities page
    public function index()
    {
        $activities = RecentActivity::with('actor')->latest()->paginate(10);
        return view('superadmin.activities.index', compact('activities'));
    }

    public function activityDashboard()
{
    $users = UsersManagement::all(); // or paginate if needed
    return view('superadmin.activities.dashboard', compact('users'));
}

}
