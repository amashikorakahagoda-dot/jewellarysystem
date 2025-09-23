<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryItem;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = InventoryItem::query();

        // Search by item_name or sku
        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('item_name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($category = $request->query('category')) {
            $query->where('category', $category);
        }

        $items = $query->paginate(7);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $items->items(),
                'total' => $items->total(),
                'links' => $items->links('pagination::bootstrap-5')->toHtml(),
            ]);
        }

        return view('inventory.index', compact('items'));
    }
public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'item_name' => 'required|string|max:255',
        'category' => 'required|string|in:Rings,Necklaces,Bracelets,Earrings',
        'stock' => 'required|integer|min:0',
        'price' => 'required|numeric|min:0',
        'discount' => 'nullable|numeric|min:0|max:100', // discount in %
        'supplier' => 'nullable|string|max:255',
    ]);

    if ($validator->fails()) {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
        return redirect()->back()->withErrors($validator)->withInput();
    }

    // Generate SKU
    do {
        $sku = 'JWL-' . Str::upper(Str::random(6));
    } while (InventoryItem::where('sku', $sku)->exists());

    $price = $request->price;
    $discount = $request->discount ?? 0;
    $discounted_price = $price - ($price * $discount / 100);

    $item = InventoryItem::create([
        'sku' => $sku,
        'item_name' => $request->item_name,
        'category' => $request->category,
        'stock' => $request->stock,
        'price' => $price,
        'discount' => $discount,
        'discounted_price' => $discounted_price,
        'supplier' => $request->supplier ?? null,
    ]);

    Notification::create([
        'type' => 'inventory',
        'message' => "New item added: {$item->item_name} ({$item->sku})",
        'is_read' => false,
    ]);

    if ($request->expectsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Item added successfully!',
            'item' => $item,
        ]);
    }

    return redirect()->route('admin.inventory.index')->with('success', 'Item added successfully!');
}

    public function edit(InventoryItem $inventory)
    {
        return view('admin.inventory.edit', compact('inventory'));
    }

  public function update(Request $request, InventoryItem $inventory)
{
    $validator = Validator::make($request->all(), [
        'item_name' => 'required|string|max:255',
        'category' => 'required|string|in:Rings,Necklaces,Bracelets,Earrings',
        'stock' => 'required|integer|min:0',
        'price' => 'required|numeric|min:0',
        'discount' => 'nullable|numeric|min:0|max:100',
        'supplier' => 'nullable|string|max:255',
    ]);

    if ($validator->fails()) {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
        return redirect()->back()->withErrors($validator)->withInput();
    }

    $price = $request->price;
    $discount = $request->discount ?? 0;
    $discounted_price = $price - ($price * $discount / 100);

    $inventory->update([
        'item_name' => $request->item_name,
        'category' => $request->category,
        'stock' => $request->stock,
        'price' => $price,
        'discount' => $discount,
        'discounted_price' => $discounted_price,
        'supplier' => $request->supplier ?? null,
    ]);

    Notification::create([
        'type' => 'inventory',
        'message' => "Item updated: {$inventory->item_name} ({$inventory->sku})",
        'is_read' => false,
    ]);

    if ($request->expectsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Item updated successfully!',
            'item' => $inventory,
        ]);
    }

    return redirect()->route('admin.inventory.index')->with('success', 'Item updated successfully!');
}


    public function destroy(InventoryItem $inventory)
    {
        try {
            $inventory->delete();

            // Optional: Notification for delete
            Notification::create([
                'type' => 'inventory',
                'message' => "Item deleted: {$inventory->item_name} ({$inventory->sku})",
                'is_read' => false,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Item deleted successfully!',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete item: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function export()
    {
        try {
            $items = InventoryItem::all();
            $csv = fopen('php://temp', 'w+');
            fputcsv($csv, ['SKU', 'Item', 'Category', 'Stock', 'Price', 'Supplier']);
            foreach ($items as $item) {
                fputcsv($csv, [
                    $item->sku,
                    $item->item_name,
                    $item->category,
                    $item->stock,
                    $item->price,
                    $item->supplier ?? 'N/A',
                ]);
            }
            rewind($csv);
            $csvContent = stream_get_contents($csv);
            fclose($csv);

            return response($csvContent, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="jewellery_inventory.csv"',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to export inventory: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function import(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'import_file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $file = $request->file('import_file');
            $csv = array_map('str_getcsv', file($file->getRealPath()));
            $header = array_shift($csv); // Remove header row

            if ($header !== ['SKU', 'Item', 'Category', 'Stock', 'Price', 'Supplier']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid CSV format. Expected headers: SKU, Item, Category, Stock, Price, Supplier',
                ], 422);
            }

            foreach ($csv as $row) {
                if (count($row) < 5) continue; // Skip incomplete rows
                $sku = $row[0];
                if (InventoryItem::where('sku', $sku)->exists()) {
                    $sku = 'JWL-' . Str::upper(Str::random(6));
                }
                $item = InventoryItem::create([
                    'sku' => $sku,
                    'item_name' => $row[1],
                    'category' => in_array($row[2], ['Rings', 'Necklaces', 'Bracelets', 'Earrings']) ? $row[2] : null,
                    'stock' => (int)$row[3],
                    'price' => (float)$row[4],
                    'supplier' => $row[5] ?? null,
                ]);

                // Notification for imported items
                Notification::create([
                    'type' => 'inventory',
                    'message' => "Item imported: {$item->item_name} ({$item->sku})",
                    'is_read' => false,
                ]);
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Inventory imported successfully!',
                ]);
            }
            return redirect()->route('admin.inventory.index')->with('success', 'Inventory imported successfully!');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to import inventory: ' . $e->getMessage(),
                ], 500);
            }
            return redirect()->back()->with('error', 'Failed to import inventory: ' . $e->getMessage());
        }
    }
 public function getNotifications()
{
    // Only fetch unread inventory notifications
    $notifications = Notification::where('is_read', false)
                                 ->where('type', 'inventory')
                                 ->orderBy('created_at', 'desc')
                                 ->get();

    return response()->json([
        'success' => true,
        'notifications' => $notifications
    ]);
}

public function markNotificationsRead(Request $request)
{
    $ids = $request->input('ids', []);

    if (!empty($ids)) {
        \App\Models\Notification::whereIn('id', $ids)->update(['read' => 1]);
    }

    return response()->json(['success' => true]);
}
public function shop()
{
  
    $items = InventoryItem::orderBy('created_at', 'desc')->paginate(7);

    return view('superadmin.inventory.shop', compact('items'));
}

// Process sale from shop
public function processSale(Request $request)
    {
        try {
            // Validate the request
            $request->validate([
                'items' => 'required|array',
                'items.*.id' => 'required|integer',
                'items.*.quantity' => 'required|integer|min:1'
            ]);

            $items = $request->input('items');
            
            // Start a database transaction
            DB::beginTransaction();
            
            foreach ($items as $item) {
                // Get the current stock
                $product = DB::table('items')->where('id', $item['id'])->first();
                
                if (!$product) {
                    throw new \Exception("Product with ID {$item['id']} not found.");
                }
                
                // Check if we have enough stock
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Insufficient stock for {$product->item_name}. Available: {$product->stock}, Requested: {$item['quantity']}");
                }
                
                // Update the stock
                DB::table('items')
                    ->where('id', $item['id'])
                    ->decrement('stock', $item['quantity']);
                
                // Optional: Log the sale (you might want to create a sales table)
                // DB::table('sales')->insert([
                //     'item_id' => $item['id'],
                //     'quantity_sold' => $item['quantity'],
                //     'sale_date' => now(),
                //     'created_at' => now(),
                //     'updated_at' => now()
                // ]);
            }
            
            // Commit the transaction
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Sale processed successfully!'
            ]);
            
        } catch (\Exception $e) {
            // Rollback the transaction on error
            DB::rollback();
            
            // Log the error
            Log::error('Sale processing error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

public function shopData()
{
    $items = InventoryItem::all()->map(function($item) {
        $item->discounted_price = $item->discounted_price ?? ($item->price - ($item->price * ($item->discount ?? 0)/100));
        return $item;
    });

    return response()->json($items);
}

}
