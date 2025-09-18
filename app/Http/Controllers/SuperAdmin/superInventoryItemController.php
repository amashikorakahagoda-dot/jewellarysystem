<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\InventoryItem;
use App\Models\StockMovement;
use App\Models\Notification;

class SuperInventoryItemController extends Controller
{
    public function __construct()
    {
        // Share inventory notifications with all views
        $this->middleware(function ($request, $next) {
            $inventoryNotifications = Notification::where('type', 'inventory')
                                                  ->orderBy('created_at', 'desc')
                                                  ->take(5)
                                                  ->get();

            $inventoryUnreadCount = Notification::where('type', 'inventory')
                                                ->where('is_read', false)
                                                ->count();

            view()->share(compact('inventoryNotifications', 'inventoryUnreadCount'));
            return $next($request);
        });
    }

    // List inventory items
    public function index()
    {
        $items = InventoryItem::paginate(7);
        $stockSummary = StockMovement::getMonthlySummary();
        return view('superadmin.inventory.index', compact('items', 'stockSummary'));
    }

    // Store new inventory item
public function store(Request $request)
{
    $request->validate([
        'sku'       => 'required|unique:inventory_items,sku',
        'item_name' => 'required|string|max:255',
        'category'  => 'required|string|max:100',
        'stock'     => 'required|integer|min:0',
        'price'     => 'required|numeric|min:0',
        'cost'      => 'required|numeric|min:0',        
        'supplier'  => 'required|string|max:255',      
        'discount'  => 'nullable|numeric|min:0|max:100',
    ], [
        'sku.unique' => 'This SKU already exists.',
        'stock.min'  => 'Stock cannot be negative.',
        'price.min'  => 'Price cannot be negative.'
    ]);

    try {
        
        $discountedPrice = $request->price - ($request->price * ($request->discount ?? 0) / 100);

        $item = InventoryItem::create([
            'sku'             => $request->sku,
            'item_name'       => $request->item_name,
            'category'        => $request->category,
            'stock'           => $request->stock,
            'price'           => $request->price,
            'cost'            => $request->cost,        
            'supplier'        => $request->supplier,   
            'discount'        => $request->discount ?? 0,
            'discounted_price'=> $discountedPrice,
        ]);

        // Record initial stock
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

        // Notification
        Notification::create([
            'type'    => 'inventory',
            'message' => "New item '{$item->item_name}' added with {$item->stock} units.",
            'is_read' => false,
        ]);

        return redirect()->route('superadmin.inventory.index')
                         ->with('success', 'Item added successfully!');
    } catch (\Exception $e) {
        return redirect()->back()->withInput()->with('error', 'Error saving item: ' . $e->getMessage());
    }
}


    // Edit inventory item
    public function edit($id)
    {
        $item = InventoryItem::findOrFail($id);
        return view('superadmin.inventory.edit', compact('item'));
    }

    // Update inventory item
    public function update(Request $request, $id)
    {
        $item = InventoryItem::findOrFail($id);
        $previousStock = $item->stock;

        $request->validate([
            'sku'       => 'required|unique:inventory_items,sku,' . $id,
            'item_name' => 'required|string|max:255',
            'category'  => 'required|string|max:100',
            'stock'     => 'required|integer|min:0',
            'price'     => 'required|numeric|min:0',
            'discount'  => 'nullable|numeric|min:0|max:100',
            'supplier'  => 'nullable|string|max:255',
        ]);

        $newStock = $request->stock;

        
        $discountedPrice = $request->price - ($request->price * ($request->discount ?? 0) / 100);

        $item->update([
            'sku'             => $request->sku,
            'item_name'       => $request->item_name,
            'category'        => $request->category,
            'stock'           => $request->stock,
            'price'           => $request->price,
            'discount'        => $request->discount ?? 0,
            'discounted_price'=> $discountedPrice,
            'supplier'        => $request->supplier,
        ]);

        // Stock movement record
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

        
        Notification::create([
            'type'    => 'inventory',
            'message' => "Item '{$item->item_name}' updated. Stock: {$previousStock} → {$newStock}",
            'is_read' => false,
        ]);

        return redirect()->route('superadmin.inventory.index')
                         ->with('success', 'Item updated successfully!');
    }

    // Delete inventory item
    public function destroy($id)
    {
        $item = InventoryItem::findOrFail($id);
        $itemName = $item->item_name;
        $currentStock = $item->stock;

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

        Notification::create([
            'type'    => 'inventory',
            'message' => "Item '{$itemName}' was deleted.",
            'is_read' => false,
        ]);

        return redirect()->back()->with('success', 'Item deleted successfully!');
    }

    // Record stock out
    public function recordStockOut(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'reason'   => 'required|string|max:255',
            'notes'    => 'nullable|string|max:500'
        ]);

        $item = InventoryItem::findOrFail($id);
        $previousStock = $item->stock;
        $outQuantity = $request->quantity;

        if ($previousStock < $outQuantity) {
            return redirect()->back()->with('error', 'Insufficient stock. Available: ' . $previousStock);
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

        Notification::create([
            'type'    => 'inventory',
            'message' => "Stock out: {$outQuantity} units of '{$item->item_name}' ({$request->reason}).",
            'is_read' => false,
        ]);

        return redirect()->back()->with('success', "Stock out recorded: {$outQuantity} units of {$item->item_name}");
    }

    // Bulk stock out
    public function bulkStockOut(Request $request)
    {
        $request->validate([
            'items'            => 'required|array',
            'items.*.id'       => 'required|exists:inventory_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'reason'           => 'required|string|max:255',
            'notes'            => 'nullable|string|max:500'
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

            Notification::create([
                'type'    => 'inventory',
                'message' => "Bulk stock out: {$outQuantity} units of '{$item->item_name}' ({$request->reason}).",
                'is_read' => false,
            ]);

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

    // Get monthly stock summary
    public function getStockSummary()
    {
        $summary = StockMovement::getMonthlySummary();
        return response()->json($summary);
    }

    // Get movement history
    public function getMovementHistory($id)
    {
        $item = InventoryItem::findOrFail($id);
        $movements = $item->stockMovements()
            ->with('inventoryItem:id,item_name,sku')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'item'      => $item,
            'movements' => $movements
        ]);
    }

    // Mark inventory notifications as read
    public function markInventoryNotificationsRead()
    {
        Notification::where('type', 'inventory')->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }
}
