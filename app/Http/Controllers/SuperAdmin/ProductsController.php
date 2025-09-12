<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class ProductsController extends Controller
{
    // -----------------------------
    // Product List
    // -----------------------------
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->paginate(10);
        return view('superadmin.products.index', compact('products'));
    }

    public function add()
    {
        return view('superadmin.products.add');
    }

    // -----------------------------
    // Product Store
    // -----------------------------
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required|string|max:255',
            'gold_weight' => 'nullable|numeric|min:0',
            'price'       => 'nullable|numeric|min:0',
        ]);

        try {
            $product = Product::create([
                'name'        => $validated['name'],
                'category'    => $validated['category'],
                'gold_weight' => $validated['gold_weight'] ?? 0,
                'price'       => $validated['price'] ?? 0,
                'created_by'  => Auth::id(),
                'added_by'    => Auth::id(),
            ]);

            $this->createNotification(
                'product_created',
                "{$product->name} ({$product->category}) added"
            );

            return redirect()->route('superadmin.products.index')
                ->with('success', 'Product added successfully!');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Failed to add product: ' . $e->getMessage());
        }
    }

    // -----------------------------
    // Product Edit & Update
    // -----------------------------
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('superadmin.products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required|string|max:255',
            'gold_weight' => 'nullable|numeric|min:0',
            'price'       => 'nullable|numeric|min:0',
        ]);

        try {
            $product = Product::findOrFail($id);
            $product->update([
                'name'        => $validated['name'],
                'category'    => $validated['category'],
                'gold_weight' => $validated['gold_weight'] ?? 0,
                'price'       => $validated['price'] ?? 0,
                'updated_by'  => Auth::id(),
            ]);

            $this->createNotification(
                'product_updated',
                "{$product->name} ({$product->category}) updated"
            );

            return redirect()->route('superadmin.products.index')
                ->with('success', 'Product updated successfully!');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Failed to update product: ' . $e->getMessage());
        }
    }

    // -----------------------------
    // Product Delete
    // -----------------------------
    public function destroy(Product $product)
    {
        try {
            $name = $product->name;
            $category = $product->category;
            $product->delete();

            $this->createNotification(
                'product_deleted',
                "{$name} ({$category}) deleted"
            );

            return response()->json(['success' => true, 'message' => 'Deleted']);
        } catch (\Throwable $e) {
            \Log::error($e);
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }

    // -----------------------------
    // Notifications API
    // -----------------------------
  // Recent product notifications
// Recent product notifications only
public function getRecent()
{
    $notifications = Notification::whereIn('type', [
            'product_created',
            'product_updated',
            'product_deleted'
        ])
        ->orderBy('created_at', 'desc')
        ->take(5)
        ->get();

    return response()->json($notifications);
}

// Mark all product notifications as read
public function markAsRead(Request $request)
{
    Notification::whereIn('type', [
        'product_created',
        'product_updated',
        'product_deleted'
    ])->update(['is_read' => true]);

    return response()->json(['success' => true]);
}

// Create notification helper (already in your controller)
protected function createNotification($type, $message)
{
    Notification::create([
        'type' => $type,
        'message' => $message,
        'is_read' => false,
    ]);
}

// In ProductsController
public function productNotifications()
{
    $notifications = Notification::whereIn('type', [
            'product_created',
            'product_updated',
            'product_deleted'
        ])
        ->latest()
        ->take(10)
        ->get(['id', 'message', 'is_read', 'created_at']);

    return response()->json($notifications);
}

// Mark product notifications as read
public function markProductRead(Request $request)
{
    Notification::whereIn('id', $request->ids)->update(['is_read' => true]);

    return response()->json(['success' => true]);
}

public function search(Request $request)
{
    $query = $request->get('q', '');

    $products = \App\Models\Product::where('name', 'like', "%{$query}%")
        ->orWhere('category', 'like', "%{$query}%")
        ->take(10)
        ->get(['id', 'name', 'category', 'price']);

    return response()->json($products);
}


}
