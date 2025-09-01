<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\InventoryItem;

class superInventoryItemController extends Controller
{
    public function index()
    {
        $items = InventoryItem::all();
        return view('superadmin.inventory.index', compact('items'));
    }

    public function store(Request $request)
    {
        // Enhanced validation with custom messages
        $request->validate([
            'sku' => 'required|unique:inventory_items,sku',
            'item_name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ], [
            'sku.unique' => 'This SKU already exists in the database.',
            'stock.min' => 'Stock quantity cannot be negative.',
            'price.min' => 'Price cannot be negative.'
        ]);

        try {
            InventoryItem::create([
                'sku' => $request->sku,
                'item_name' => $request->item_name,
                'category' => $request->category,
                'stock' => $request->stock,
                'price' => $request->price,
                'supplier' => $request->supplier ?? null,
            ]);

            return redirect()->route('inventory')->with('success', 'Item added successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error saving item: ' . $e->getMessage());
        }
    }
}