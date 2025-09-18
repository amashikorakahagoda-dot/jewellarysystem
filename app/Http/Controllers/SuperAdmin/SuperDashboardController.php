<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sale; 
use App\Models\User;
use App\Models\Store;
use App\Models\Notification; 
use App\Models\InventoryItem; // ✅ correct: import here
use Illuminate\Support\Facades\Hash;

class SuperDashboardController extends Controller
{
  public function index()
{
    // Fetch Admins & Super Admins with pagination
    $admins = User::whereIn('role', ['Admin', 'Super Admin'])
                  ->orderBy('created_at', 'desc')
                  ->paginate(5);

    $current = $admins->currentPage(); 
    $last    = $admins->lastPage(); 
    $start   = max($current - 2, 1);
    $end     = min($current + 2, $last);

 
    $stores = Store::all();
    $totalRevenue = $stores->sum('monthly_revenue');
    $avgGrowth = $stores->avg('growth'); 
    $todayCustomers = User::whereDate('created_at', now())->count();
    $totalInventoryItems = InventoryItem::sum('stock');
    $notifications = Notification::where('type', 'superadmin')
                                 ->orderBy('created_at', 'desc')
                                 ->take(5)
                                 ->get();

    $unreadCount = Notification::where('type', 'superadmin')
                               ->where('is_read', false)
                               ->count();
$annualRevenue = Store::sum('monthly_revenue'); 

return view('superadmin.dashboard.index', compact(
    'admins', 'stores', 'todayCustomers', 'totalInventoryItems',
    'totalRevenue', 'avgGrowth', 'annualRevenue', 'notifications', 'unreadCount',
    'start', 'end'
));

}



  public function getRevenueData(Request $request)
{
    $period = $request->period;
    $labels = [];
    $values = [];

    switch($period) {
        case 'monthly':
            $labels = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
            $values = collect(range(1,12))->map(fn($month) => 
                Sale::whereYear('date', date('Y'))
                    ->whereMonth('date', $month)
                    ->sum('total')
            )->toArray();
            break;

        case 'quarterly':
            $labels = ['Q1','Q2','Q3','Q4'];
            $values = collect(range(1,4))->map(function($q) {
                $months = range(($q-1)*3+1, $q*3);
                return Sale::whereYear('date', date('Y'))
                           ->whereIn(\DB::raw('MONTH(date)'), $months)
                           ->sum('total');
            })->toArray();
            break;

        case 'yearly':
            $years = range(date('Y') - 3, date('Y'));
            $labels = $years;
            $values = collect($years)->map(fn($y) => 
                Sale::whereYear('date', $y)->sum('total')
            )->toArray();
            break;

        default:
            return response()->json(['success' => false, 'message' => 'Invalid period']);
    }

    return response()->json([
        'success' => true,
        'labels' => $labels,
        'values' => $values
    ]);
}

    // Store new Admin or Super Admin
    public function storeAdmin(Request $request)
{
    $request->validate([
        'name'  => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'role'  => 'required|string|in:Admin,Super Admin',
        'store' => 'required|string',
    ]);

    $user = User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'role'     => $request->role,
        'store'    => $request->store,
        'password' => Hash::make('password123'),
    ]);

    // Save notification
    Notification::create([
        'type'    => 'superadmin',
        'message' => 'New '.$request->role.' added: '.$request->name,
        'is_read' => false,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Admin added successfully!',
        'user'    => $user
    ]);
    
}


    // Delete admin
    public function destroy($id, Request $request)
    {
        try {
            $admin = User::findOrFail($id);
            $admin->delete();

            return response()->json([
                'success' => true,
                'message' => 'Admin deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong: '.$e->getMessage()
            ], 500);
        }
    }

    // Show edit form
    public function edit($id)
    {
        $admin = User::findOrFail($id);
        return view('superadmin.dashboard.edit', compact('admin'));
    }

    // Update admin
public function update(Request $request, $id)
{
    $request->validate([
        'name'  => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,'.$id,
        'role'  => 'required|string|in:Admin,Super Admin',
        'store' => 'required|string',
    ]);

    $admin = User::findOrFail($id);
    $admin->update([
        'name'  => $request->name,
        'email' => $request->email,
        'role'  => $request->role,
        'store' => $request->store,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Admin updated successfully!',
        'admin'   => $admin
    ]);
}

    // Mark notifications as read
      public function notifications()
    {
        $notifications = Notification::latest()->take(10)->get();
        $unreadCount   = Notification::where('is_read', 0)->count();

      return view('superadmin.notifications.index', compact('notifications', 'unreadCount'));

    }

    public function markNotificationsRead()
    {
        Notification::where('is_read', 0)->update(['is_read' => 1]);

        return response()->json(['success' => true]);
    }

    public function getUnreadNotifications()
    {
        $unreadCount   = Notification::where('is_read', 0)->count();
        $latest        = Notification::latest()->take(5)->get();

        return response()->json([
            'unread' => $unreadCount,
            'latest' => $latest
        ]);
    }

}
