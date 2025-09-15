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

    // Fetch all stores
    $stores = Store::all();

    // Calculate total monthly revenue
    $totalRevenue = $stores->sum('monthly_revenue');

    // Calculate average growth from Store table
    $avgGrowth = $stores->avg('growth'); // this will be used in the card

    // Today's estimated customers
    $todayCustomers = User::whereDate('created_at', now())->count();

    // Total inventory from InventoryItem table
    $totalInventoryItems = InventoryItem::sum('stock');

    // Last 5 notifications for superadmin
    $notifications = Notification::where('type', 'superadmin')
                                 ->orderBy('created_at', 'desc')
                                 ->take(5)
                                 ->get();

    // Count unread notifications
    $unreadCount = Notification::where('type', 'superadmin')
                               ->where('is_read', false)
                               ->count();

    // Pass all variables to the Blade
 // Calculate total annual revenue from stores
$annualRevenue = Store::sum('monthly_revenue'); // or from Sale table if needed

return view('superadmin.dashboard.index', compact(
    'admins', 'stores', 'todayCustomers', 'totalInventoryItems',
    'totalRevenue', 'avgGrowth', 'annualRevenue', 'notifications', 'unreadCount',
    'start', 'end'
));

}



    // Revenue chart data
    public function getRevenueData(Request $request)
    {
        $period = $request->period;
        $labels = [];
        $values = [];

        switch($period) {
            case 'monthly':
                $labels = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                foreach(range(1,12) as $month) {
                    $values[] = Sale::whereMonth('created_at', $month)
                                    ->whereYear('created_at', date('Y'))
                                    ->sum('amount');
                }
                break;

            case 'quarterly':
                $labels = ['Q1','Q2','Q3','Q4'];
                for($q=1; $q<=4; $q++){
                    $months = range(($q-1)*3+1, $q*3);
                    $values[] = Sale::whereIn(\DB::raw('MONTH(created_at)'), $months)
                                    ->whereYear('created_at', date('Y'))
                                    ->sum('amount');
                }
                break;

            case 'yearly':
                $years = range(date('Y')-3, date('Y'));
                foreach($years as $y){
                    $labels[] = $y;
                    $values[] = Sale::whereYear('created_at', $y)->sum('amount');
                }
                break;
        }

        return response()->json(['labels'=>$labels,'values'=>$values]);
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
