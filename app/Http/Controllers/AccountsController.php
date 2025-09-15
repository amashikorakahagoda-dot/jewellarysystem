<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Notification; // ✅ Add Notifications
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AccountsController extends Controller
{
    /**
     * Display a listing of customers
     */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $filter = $request->query('filter');
        $query = Customer::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('customer_number', 'like', "%{$search}%");
        }

        if ($filter === 'recent_purchases') {
            $query->orderBy('last_purchase', 'desc');
        } elseif ($filter === 'total_spent') {
            $query->orderBy('total_spent', 'desc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $customers = $query->paginate(5);
        $totalCustomers = Customer::count();
        $showingCount = $customers->count();

        // ✅ Fetch notifications for customers
        $customerNotifications = Notification::where('type', 'customer')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $unreadCount = Notification::where('type', 'customer')
            ->where('is_read', false)
            ->count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'customers' => $customers->items(),
                'totalCustomers' => $totalCustomers,
                'showingCount' => $showingCount,
                'pagination' => [
                    'current_page' => $customers->currentPage(),
                    'last_page' => $customers->lastPage(),
                    'per_page' => $customers->perPage(),
                    'total' => $customers->total(),
                ]
            ]);
        }

        return view('superadmin.accounts.index', compact(
            'customers',
            'totalCustomers',
            'showingCount',
            'customerNotifications',
            'unreadCount'
        ));
    }

    /**
     * Show the form for editing the specified customer
     */
    public function edit($id)
    {
        $customer = Customer::findOrFail($id);

        $customerNotifications = Notification::where('type', 'customer')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $unreadCount = Notification::where('type', 'customer')
            ->where('is_read', false)
            ->count();

        return view('superadmin.accounts.edit', compact('customer', 'customerNotifications', 'unreadCount'));
    }

    /**
     * Store a newly created customer
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email',
            'phone' => 'nullable|string|max:20',
        ]);

        try {
            $customer = Customer::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'customer_number' => $this->generateCustomerNumber(),
                'purchases' => 0,
                'total_spent' => 0.00,
                'last_purchase' => null,
            ]);

            // ✅ Save notification
            Notification::create([
                'type' => 'customer',
                'message' => "New customer '{$customer->name}' has been added.",
                'is_read' => false,
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Customer added successfully!',
                    'customer' => $customer
                ]);
            }

            return redirect()->back()->with('success', 'Customer added successfully!');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error adding customer: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Error adding customer: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified customer
     */
    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('customers')->ignore($customer->id)],
            'phone' => 'nullable|string|max:20',
        ]);

        try {
            $customer->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
            ]);

            // ✅ Save notification
            Notification::create([
                'type' => 'customer',
                'message' => "Customer '{$customer->name}' has been updated.",
                'is_read' => false,
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Customer updated successfully!',
                    'customer' => $customer
                ]);
            }

            return redirect()->route('superadmin.accounts.index')->with('success', 'Customer updated successfully!');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error updating customer: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Error updating customer: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified customer
     */
    public function destroy($id)
    {
        try {
            $customer = Customer::findOrFail($id);
            $customerName = $customer->name;
            $customer->delete();

            // ✅ Save notification
            Notification::create([
                'type' => 'customer',
                'message' => "Customer '{$customerName}' has been deleted.",
                'is_read' => false,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Customer deleted successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete customer: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark all notifications as read
     */
    public function markNotificationsRead()
    {
        Notification::where('type', 'customer')->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }

    /**
     * Generate a unique customer number
     */
    private function generateCustomerNumber()
    {
        do {
            $customerNumber = 'CUST-' . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
        } while (Customer::where('customer_number', $customerNumber)->exists());

        return $customerNumber;
    }
}
