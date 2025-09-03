<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Models\Vendor;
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

        $vendors = $query->paginate(10);

        return view('superadmin.vendors.index', compact('vendors', 'search', 'filter'));
    }

    // Store a new vendor
    public function store(Request $request)
    {
        // Validate input
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'email' => 'required|email|unique:vendors,email',
            'phone' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Save vendor
        try {
            Vendor::create([
                'name' => $request->name,
                'contact_person' => $request->contact_person,
                'email' => $request->email,
                'phone' => $request->phone,
                'items_supplied' => 0,
                'last_order' => null,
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
        return view('superadmin.vendors.edit', compact('vendor'));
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

        try {
            $vendor->delete();
            return redirect()->route('superadmin.vendors.index')
                             ->with('success', 'Vendor deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                             ->with('error', 'Failed to delete vendor: ' . $e->getMessage());
        }
    }
}