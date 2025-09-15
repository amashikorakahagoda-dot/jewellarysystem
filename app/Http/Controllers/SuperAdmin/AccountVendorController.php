<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Models\Vendor;
use App\Models\Notification; // ✅ Add this
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AccountVendorController extends Controller
{
    // Display the vendor list
    public function index(Request $request)
    {
        $search = $request->query('search');
        $filter = $request->query('filter');
        $query = Vendor::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('contact_person', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
        }

        if ($filter === 'recent_orders') {
            $query->orderBy('last_order', 'desc');
        } elseif ($filter === 'items_supplied') {
            $query->orderBy('items_supplied', 'desc');
        }

        $vendors = $query->paginate(5);

        // ✅ Fetch vendor notifications
        $vendorNotifications = Notification::where('type', 'vendor')
                                           ->orderBy('created_at', 'desc')
                                           ->take(5)
                                           ->get();

        // ✅ Count unread notifications
        $unreadCount = Notification::where('type', 'vendor')
                                   ->where('is_read', false)
                                   ->count();

        return view('superadmin.vendors.index', compact('vendors', 'search', 'filter', 'vendorNotifications', 'unreadCount'));
    }

    // Store a new vendor
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'email' => 'required|email|unique:vendors,email',
            'phone' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $vendor = Vendor::create([
                'name' => $request->name,
                'contact_person' => $request->contact_person,
                'email' => $request->email,
                'phone' => $request->phone,
                'items_supplied' => 0,
                'last_order' => null,
            ]);

            // ✅ Add notification for new vendor
            Notification::create([
                'type' => 'vendor',
                'message' => "New vendor '{$vendor->name}' has been added.",
                'is_read' => false,
            ]);

            return redirect()->route('superadmin.vendors.index')
                             ->with('success', 'Vendor added successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                             ->with('error', 'Failed to save vendor: ' . $e->getMessage())
                             ->withInput();
        }
    }

    // Show the edit form
    public function edit($id)
    {
        $vendor = Vendor::findOrFail($id);

        // ✅ Fetch notifications for the edit page
        $vendorNotifications = Notification::where('type', 'vendor')
                                           ->orderBy('created_at', 'desc')
                                           ->take(5)
                                           ->get();

        $unreadCount = Notification::where('type', 'vendor')
                                   ->where('is_read', false)
                                   ->count();

        return view('superadmin.vendors.edit', compact('vendor', 'vendorNotifications', 'unreadCount'));
    }

    // Update a vendor
    public function update(Request $request, $id)
    {
        $vendor = Vendor::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'email' => 'required|email|unique:vendors,email,' . $id,
            'phone' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $vendor->update([
                'name' => $request->name,
                'contact_person' => $request->contact_person,
                'email' => $request->email,
                'phone' => $request->phone,
            ]);

            // ✅ Add notification for updated vendor
            Notification::create([
                'type' => 'vendor',
                'message' => "Vendor '{$vendor->name}' has been updated.",
                'is_read' => false,
            ]);

            return redirect()->route('superadmin.vendors.index')
                             ->with('success', 'Vendor updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                             ->with('error', 'Failed to update vendor: ' . $e->getMessage())
                             ->withInput();
        }
    }

    // Delete a vendor
    public function destroy($id)
    {
        $vendor = Vendor::findOrFail($id);
        $vendorName = $vendor->name;

        try {
            $vendor->delete();

            // ✅ Add notification for deleted vendor
            Notification::create([
                'type' => 'vendor',
                'message' => "Vendor '{$vendorName}' has been deleted.",
                'is_read' => false,
            ]);

            return redirect()->route('superadmin.vendors.index')
                             ->with('success', 'Vendor deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                             ->with('error', 'Failed to delete vendor: ' . $e->getMessage());
        }
    }

    // ✅ Mark all vendor notifications as read (AJAX)
    public function markNotificationsRead()
    {
        Notification::where('type', 'vendor')->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }
}
