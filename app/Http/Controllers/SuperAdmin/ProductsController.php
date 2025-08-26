<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductsController extends Controller
{
  public function index()
{
    // Either get paginated or all
    $products = Product::orderBy('created_at', 'desc')->paginate(10);
    return view('superadmin.products.index', compact('products'));
}

    public function add()
    {
        return view('superadmin.products.add');
    }

    public function create()
    {
        return view('superadmin.products.add');
    } 
    
  public function store(Request $request)
{
    // Validate the request
    $validated = $request->validate([
        'name'        => 'required|string|max:255',
        'category'    => 'required|string|max:255',
        'gold_weight' => 'nullable|numeric|min:0',
        'price'       => 'nullable|numeric|min:0',
    ]);

    try {
        // Create the product
        $product = Product::create([
            'name'        => $validated['name'],
            'category'    => $validated['category'],
            'gold_weight' => $validated['gold_weight'] ?? 0,
            'price'       => $validated['price'] ?? 0,
            'created_by'  => Auth::id(), // optional if you keep it
            'added_by' => Auth::id(), // ensures it is not null
        ]);

        return redirect()->route('superadmin.products.index')
            ->with('success', 'Product added successfully!');
                
    } catch (\Exception $e) {
        return back()->withInput()
            ->with('error', 'Failed to add product: ' . $e->getMessage());
    }
}

    // Add edit and delete methods if needed
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('superadmin.products.edit', compact('product'));
    }
    
    public function update(Request $request, $id)
{
    // Validate the request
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
            'updated_by'  => Auth::id(), // optional
        ]);

        return redirect()->route('superadmin.products.index')
            ->with('success', 'Product updated successfully!');

    } catch (\Exception $e) {
        return back()->withInput()
            ->with('error', 'Failed to update product: ' . $e->getMessage());
    }
}
public function destroy(\App\Models\Product $product)
{
    try {
        $product->delete();
        return response()->json(['success' => true, 'message' => 'Deleted']);
    } catch (\Throwable $e) {
        \Log::error($e);
        return response()->json(['success' => false, 'message' => 'Server error'], 500);
    }
}


}