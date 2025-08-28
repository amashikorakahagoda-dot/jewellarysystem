<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use Illuminate\Http\Request;

class AccountStaffController extends Controller
{
    public function index()
    {
        $staff = Staff::paginate(10); // Paginate with 10 items per page
        return view('superadmin.staff.index', compact('staff'));
    }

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
