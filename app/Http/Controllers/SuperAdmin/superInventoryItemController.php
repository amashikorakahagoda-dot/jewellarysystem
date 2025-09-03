<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\InventoryItem;
use App\Models\StockMovement;

class SuperInventoryItemController extends Controller
{
    public function index()
    {
        $items = InventoryItem::paginate(7);
        $stockSummary = StockMovement::getMonthlySummary();
        
        return view('superadmin.inventory.index', compact('items', 'stockSummary'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'sku' => 'required|unique:inventory_items,sku',
            'item_name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'supplier' => 'nullable|string|max:255',
        ], [
            'sku.unique' => 'This SKU already exists in the database.',
            'stock.min' => 'Stock quantity cannot be negative.',
            'price.min' => 'Price cannot be negative.'
        ]);

        try {
            $item = InventoryItem::create([
                'sku' => $request->sku,
                'item_name' => $request->item_name,
                'category' => $request->category,
                'stock' => $request->stock,
                'price' => $request->price,
                'supplier' => $request->supplier,
            ]);

            // Record stock movement for new item
            if ($request->stock > 0) {
                StockMovement::recordMovement(
                    $item->id,
                    'in',
                    $request->stock,
                    0,
                    $request->stock,
                    'new_item',
                    'Initial stock for new item: ' . $request->item_name
                );
            }

            return redirect()->route('superadmin.inventory.index')->with('success', 'Item added successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Error saving item: ' . $e->getMessage());
        }
    }

    public function edit($id) {
        $item = InventoryItem::findOrFail($id);
        return view('superadmin.inventory.edit', compact('item'));
    }

    // Update item
    public function update(Request $request, $id)
    {
        $item = InventoryItem::findOrFail($id);
        $previousStock = $item->stock;

        $request->validate([
            'sku' => 'required|unique:inventory_items,sku,' . $id,
            'item_name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
           // 'cost' => 'nullable|numeric|min:0',
            'supplier' => 'nullable|string|max:255',
        ]);

        $newStock = $request->stock;
        
        $item->update($request->only(['sku', 'item_name', 'category', 'stock', 'price', 'supplier']));

        // Record stock movement if stock changed
        if ($previousStock != $newStock) {
            $stockDifference = $newStock - $previousStock;
            $movementType = $stockDifference > 0 ? 'in' : 'out';
            
            StockMovement::recordMovement(
                $item->id,
                $movementType,
                abs($stockDifference),
                $previousStock,
                $newStock,
                'stock_updated',
                "Stock updated from {$previousStock} to {$newStock}"
            );
        }

        return redirect()->route('superadmin.inventory.index')
                         ->with('success', 'Item updated successfully!');
    }

    public function destroy($id) {
        $item = InventoryItem::findOrFail($id);
        $itemName = $item->item_name;
        $currentStock = $item->stock;

        // Record stock movement for deleted item (if it had stock)
        if ($currentStock > 0) {
            StockMovement::recordMovement(
                $item->id,
                'out',
                $currentStock,
                $currentStock,
                0,
                'item_deleted',
                "Item deleted: {$itemName}"
            );
        }

        $item->delete();

        return redirect()->back()->with('success', 'Item deleted successfully!');
    }

    // NEW: Manual stock out (for sales, damage, theft, etc.)
    public function recordStockOut(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'reason' => 'required|string|max:255',
            'notes' => 'nullable|string|max:500'
        ]);

        $item = InventoryItem::findOrFail($id);
        $previousStock = $item->stock;
        $outQuantity = $request->quantity;

        // Check if enough stock available
        if ($previousStock < $outQuantity) {
            return redirect()->back()->with('error', 'Insufficient stock. Available: ' . $previousStock);
        }

        $newStock = $previousStock - $outQuantity;
        
        // Update item stock
        $item->update(['stock' => $newStock]);

        // Record movement
        StockMovement::recordMovement(
            $item->id,
            'out',
            $outQuantity,
            $previousStock,
            $newStock,
            $request->reason,
            $request->notes
        );

        return redirect()->back()->with('success', "Stock out recorded: {$outQuantity} units of {$item->item_name}");
    }

    // NEW: Bulk stock out (for multiple items)
    public function bulkStockOut(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:inventory_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'reason' => 'required|string|max:255',
            'notes' => 'nullable|string|max:500'
        ]);

        $errors = [];
        $success = [];

        foreach ($request->items as $itemData) {
            $item = InventoryItem::find($itemData['id']);
            $previousStock = $item->stock;
            $outQuantity = $itemData['quantity'];

            if ($previousStock < $outQuantity) {
                $errors[] = "{$item->item_name}: Insufficient stock (Available: {$previousStock})";
                continue;
            }

            $newStock = $previousStock - $outQuantity;
            $item->update(['stock' => $newStock]);

            StockMovement::recordMovement(
                $item->id,
                'out',
                $outQuantity,
                $previousStock,
                $newStock,
                $request->reason,
                $request->notes
            );

            $success[] = "{$item->item_name}: {$outQuantity} units";
        }

        $message = '';
        if (!empty($success)) {
            $message .= 'Stock out recorded for: ' . implode(', ', $success);
        }
        if (!empty($errors)) {
            $message .= (!empty($success) ? '. Errors: ' : '') . implode(', ', $errors);
        }

        return redirect()->back()->with(!empty($errors) ? 'warning' : 'success', $message);
    }

    // API endpoint to get current stock summary
    public function getStockSummary()
    {
        $summary = StockMovement::getMonthlySummary();
        return response()->json($summary);
    }

    // NEW: Get stock movement history for an item
    public function getMovementHistory($id)
    {
        $item = InventoryItem::findOrFail($id);
        $movements = $item->stockMovements()
            ->with('inventoryItem:id,item_name,sku')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'item' => $item,
            'movements' => $movements
        ]);
    }
}