<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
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

        return view('accounts.index', compact('customers', 'totalCustomers', 'showingCount'));
    }

    public function edit($id)
    {
        $customer = Customer::findOrFail($id);
        return view('accounts.edit', compact('customer'));
    }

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

            return redirect()->route('admin.customers.index')->with('success', 'Customer added successfully!');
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

    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required','email', Rule::unique('customers')->ignore($customer->id)],
            'phone' => 'nullable|string|max:20',
        ]);

        try {
            $customer->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
            ]);

            // Add notification for update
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

            return redirect()->route('admin.customers.index')->with('success', 'Customer updated successfully!');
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

    public function destroy(Request $request, $id)
    {
        try {
            $customer = Customer::findOrFail($id);
            $customerName = $customer->name;
            $customer->delete();

            // Add notification for deletion
            Notification::create([
                'type' => 'customer',
                'message' => "Customer '{$customerName}' has been deleted.",
                'is_read' => false,
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Customer '{$customerName}' has been deleted successfully!"
                ]);
            }

            return redirect()->route('admin.customers.index')->with('success', "Customer '{$customerName}' has been deleted successfully!");
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error deleting customer: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Error deleting customer: ' . $e->getMessage());
        }
    }

    private function generateCustomerNumber()
    {
        do {
            $customerNumber = 'CUST-' . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
        } while (Customer::where('customer_number', $customerNumber)->exists());

        return $customerNumber;
    }

    public function filter(Request $request)
    {
        $filter = $request->query('filter');
        $query = Customer::query();

        if ($filter === 'recent_orders') {
            $query->orderBy('last_purchase', 'desc');
        } elseif ($filter === 'items_supplied') {
            $query->orderBy('purchases', 'desc');
        }

        return response()->json($query->get());
    }

    public function getCustomerNotifications()
    {
        $notifications = Notification::where('type','customer')
                                     ->orderBy('created_at','desc')
                                     ->get();

        return response()->json([
            'success' => true,
            'notifications' => $notifications,
        ]);
    }

    public function markAsRead($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }
}
