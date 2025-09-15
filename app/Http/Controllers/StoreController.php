<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Store;
use App\Models\Notification;

class StoreController extends Controller
{
 public function index()
{
    $stores = Store::all();

    // Total revenue
    $total_revenue = $stores->sum('monthly_revenue');

    // Average growth
    $avg_growth = $stores->avg('growth');

    // Unread notifications count
    $unreadCount = Notification::where('is_read', false)->count();

    // Latest 10 notifications
    $notifications = Notification::latest()->take(10)->get();

    return view('superadmin.store.dashboard', compact('stores', 'total_revenue', 'avg_growth', 'unreadCount', 'notifications'));
}



    // Real-time fetch API
    public function fetchStores()
    {
        $stores = Store::all();
        $total_revenue = $stores->sum('monthly_revenue');

        return response()->json([
            'stores' => $stores,
            'total_revenue' => $total_revenue
        ]);
    }

    // Add new store
    // Add new store
public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'monthly_revenue' => 'required|numeric',
        'growth' => 'required|numeric',
        'status' => 'required|in:On Target,Below Target',
    ]);

    $store = Store::create($request->all());

    // ✅ Create system alert
    Notification::create([
        'type' => 'superadmin',
        'message' => 'New store added: '.$store->name,
        'color' => null,   // optional, let Blade choose color
        'bg_color' => null,
        'is_read' => false,
    ]);

    return response()->json([
        'success' => true,
        'store' => $store
    ]);
}


    // Edit store (fetch single store)
    public function edit($id)
    {
        $store = Store::findOrFail($id);
        return response()->json($store);
    }

    // Update store
   public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'monthly_revenue' => 'required|numeric',
        'growth' => 'required|numeric',
        'status' => 'required|in:On Target,Below Target',
    ]);

    $store = Store::findOrFail($id);
    $store->update($request->all());

    // ✅ Create system alert
    Notification::create([
        'type' => 'superadmin',
        'message' => 'Store updated: '.$store->name,
        'color' => null,
        'bg_color' => null,
        'is_read' => false,
    ]);

    return response()->json([
        'success' => true,
        'store' => $store
    ]);
}


    // Delete store
   public function destroy($id)
{
    $store = Store::findOrFail($id);
    $storeName = $store->name;
    $store->delete();

    // ✅ Create system alert
    Notification::create([
        'type' => 'superadmin',
        'message' => 'Store deleted: '.$storeName,
        'color' => null,
        'bg_color' => null,
        'is_read' => false,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Store deleted successfully.'
    ]);
}


}
