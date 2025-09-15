<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\Notification; // ✅ Add this
use Illuminate\Http\Request;

class AccountStaffController extends Controller
{
    // Display staff list
    public function index(Request $request)
    {
        $query = Staff::query();

        // Search filter
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('store', 'like', "%{$search}%");
            });
        }

        // Role filter
        if ($request->filled('role') && $request->input('role') !== '') {
            $query->where('role', $request->input('role'));
        }

        // Store filter
        if ($request->filled('store') && $request->input('store') !== '') {
            $query->where('store', $request->input('store'));
        }

        // Status filter
        if ($request->filled('status') && $request->input('status') !== '') {
            $query->where('status', $request->input('status'));
        }

        $staff = $query->paginate(5)->appends($request->query());

        // ✅ Fetch staff notifications
        $staffNotifications = Notification::where('type', 'staff')
                                          ->orderBy('created_at', 'desc')
                                          ->take(5)
                                          ->get();

        $unreadCount = Notification::where('type', 'staff')
                                   ->where('is_read', false)
                                   ->count();

        return view('superadmin.staff.index', compact('staff', 'staffNotifications', 'unreadCount'));
    }

    // Store staff
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email|max:255',
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:store_manager,sales_associate',
        ]);

        $staff = Staff::create(array_merge($validated, [
            'store' => $request->input('store', 'New York Flagship'),
            'status' => 'Active',
        ]));

        // ✅ Add notification
        Notification::create([
            'type' => 'staff',
            'message' => "New staff member '{$staff->name}' has been added.",
            'is_read' => false,
        ]);

        return redirect()->route('superadmin.staff.index')->with('success', 'Staff member added successfully.');
    }

    // Edit staff
    public function edit($id)
    {
        $staff = Staff::findOrFail($id);

        $staffNotifications = Notification::where('type', 'staff')
                                          ->orderBy('created_at', 'desc')
                                          ->take(5)
                                          ->get();

        $unreadCount = Notification::where('type', 'staff')
                                   ->where('is_read', false)
                                   ->count();

        return view('superadmin.staff.edit', compact('staff', 'staffNotifications', 'unreadCount'));
    }

    // Update staff
    public function update(Request $request, $id)
    {
        $staff = Staff::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:staff,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:store_manager,sales_associate',
        ]);

        $staff->update($validated);

        // ✅ Add notification
        Notification::create([
            'type' => 'staff',
            'message' => "Staff member '{$staff->name}' has been updated.",
            'is_read' => false,
        ]);

        return redirect()->route('superadmin.staff.index')->with('success', 'Staff member updated successfully.');
    }

    // Delete staff
    public function destroy($id)
    {
        $staff = Staff::findOrFail($id);
        $staffName = $staff->name;
        $staff->delete();

        // ✅ Add notification
        Notification::create([
            'type' => 'staff',
            'message' => "Staff member '{$staffName}' has been deleted.",
            'is_read' => false,
        ]);

        return redirect()->route('superadmin.staff.index')->with('success', 'Staff member deleted successfully.');
    }

    // ✅ Mark staff notifications as read (AJAX)
    public function markNotificationsRead()
    {
        Notification::where('type', 'staff')->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }
}
