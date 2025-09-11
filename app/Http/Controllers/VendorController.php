<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\Notification; // ✅ Added for notifications
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\JsonResponse;

class VendorController extends Controller
{
    // Display the vendor list (supports both HTML and JSON)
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

    $vendors = $query->paginate(3);

    // ✅ Fetch vendor notifications
    $vendorNotifications = Notification::where('type', 'vendor')
                                        ->orderBy('created_at', 'desc')
                                        ->take(5)
                                        ->get();

    // ✅ Count unread notifications
    $unreadCount = Notification::where('type', 'vendor')
                               ->where('is_read', false)
                               ->count();

    return view('vendors.index', compact('vendors', 'search', 'filter', 'vendorNotifications', 'unreadCount'));
}

    // Store a new vendor
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'contact_person' => 'required|string|max:255',
                'email' => 'required|email|unique:vendors,email',
                'phone' => 'nullable|string|max:20',
            ]);

            if ($validator->fails()) {
                throw new ValidationException($validator);
            }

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

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Vendor added successfully.'
                ], 200, [], JSON_PRETTY_PRINT);
            }

            return redirect()->route('admin.vendors.index')
                             ->with('success', 'Vendor added successfully.');

        } catch (ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => $e->errors(),
                ], 422);
            }
            return redirect()->back()
                             ->withErrors($e->errors())
                             ->withInput();
        } catch (\Exception $e) {
            \Log::error('Vendor store error: ' . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString(),
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'An error occurred while adding the vendor: ' . $e->getMessage(),
                ], 500);
            }

            return redirect()->back()
                             ->with('error', 'An error occurred while adding the vendor: ' . $e->getMessage())
                             ->withInput();
        }
    }

    // Show the edit form
   public function edit($id)
{
    $vendor = Vendor::findOrFail($id);

    // Vendor notifications
    $vendorNotifications = Notification::where('type', 'vendor')
                                        ->orderBy('created_at', 'desc')
                                        ->take(5)
                                        ->get();

    $unreadCount = Notification::where('type', 'vendor')
                               ->where('is_read', false)
                               ->count();

    return view('vendors.edit', compact('vendor', 'vendorNotifications', 'unreadCount'));
}

    // Update a vendor
    public function update(Request $request, $id)
    {
        $vendor = Vendor::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'email' => 'required|email|unique:vendors,email,' . $id,
            'phone' => 'nullable|string|max:20',
        ]);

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

        return redirect()->route('admin.vendors.index')
                         ->with('success', 'Vendor updated successfully.');
    }

    // Delete a vendor
    public function destroy($id)
    {
        $vendor = Vendor::findOrFail($id);
        $vendorName = $vendor->name;
        $vendor->delete();

        // ✅ Add notification for deleted vendor
        Notification::create([
            'type' => 'vendor',
            'message' => "Vendor '{$vendorName}' has been deleted.",
            'is_read' => false,
        ]);

        return redirect()->route('admin.vendors.index')
                         ->with('success', 'Vendor deleted successfully.');
    }

    // ✅ Mark all vendor notifications as read (AJAX)
    public function markNotificationsRead()
    {
        Notification::where('type', 'vendor')->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }
    public function vendorList()
{
    $notifications = Notification::where('user_type', 'vendor')
                        ->orderBy('created_at', 'desc')
                        ->get();

    $unreadCount = $notifications->where('is_read', 0)->count();

    return response()->json([
        'notifications' => $notifications,
        'unreadCount' => $unreadCount
    ]);
}

}
