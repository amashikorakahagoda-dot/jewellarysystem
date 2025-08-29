<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use Illuminate\Http\Request;

class AccountStaffController extends Controller
{
    public function index(Request $request)
    {
        // Build the query
        $query = Staff::query();

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('store', 'like', "%{$search}%");
            });
        }

        // Apply role filter
        if ($request->filled('role') && $request->input('role') !== '') {
            $query->where('role', $request->input('role'));
        }

        // Apply store filter (optional, if you want to add a store filter)
        if ($request->filled('store') && $request->input('store') !== '') {
            $query->where('store', $request->input('store'));
        }

        // Apply status filter (optional, if you want to add a status filter)
        if ($request->filled('status') && $request->input('status') !== '') {
            $query->where('status', $request->input('status'));
        }

        // Paginate the results
        $staff = $query->paginate(10)->appends($request->query());

        return view('superadmin.staff.index', compact('staff'));
    }

    // Other methods (store, edit, update, destroy) remain as provided
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email|max:255',
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:store_manager,sales_associate',
        ]);

        Staff::create(array_merge($validated, [
            'store' => $request->input('store', 'New York Flagship'),
            'status' => 'Active',
        ]));

        return redirect()->route('superadmin.staff.index')->with('success', 'Staff member added successfully.');
    }

    public function edit($id)
    {
        $staff = Staff::findOrFail($id);
        $allStaff = Staff::paginate(10); // Load paginated staff for the index view
        return view('superadmin.staff.index', compact('staff', 'allStaff'));
    }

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

        return redirect()->route('superadmin.staff.index')->with('success', 'Staff member updated successfully.');
    }

    public function destroy($id)
    {
        $staff = Staff::findOrFail($id);
        $staff->delete();

        return redirect()->route('superadmin.staff.index')->with('success', 'Staff member deleted successfully.');
    }
}