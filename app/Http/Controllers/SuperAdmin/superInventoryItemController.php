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

 // Display shop page
public function shop()
{
  
    $items = InventoryItem::orderBy('created_at', 'desc')->paginate(9);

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

public function aboutus()
{
  

    return view('superadmin.inventory.aboutus');
}
public function ourcollecttion()
{

    return view('superadmin.inventory.ourcollecttion');
}

public function contactus()
{

    return view('superadmin.inventory.contactus');
}

public function jewellary()
{

    return view('superadmin.inventory.jewellary');
}
public function gems()
{
    try {
        // Fetch only items where SKU starts with 'GM'
        $gems = InventoryItem::where('sku', 'like', 'GM%')->get();
        
        // Log for debugging
        \Log::info('GM Gems found: ' . $gems->count());
        
        return view('superadmin.inventory.gems', compact('gems'));
    } catch (\Exception $e) {
        \Log::error('Error in gems method: ' . $e->getMessage());
        return view('superadmin.inventory.gems', ['gems' => collect()]);
    }
}

public function getJewelleryData()
{
    try {
        $jewelleryItems = InventoryItem::where('category', 'like', '%jewellery%')
            ->orWhere('category', 'like', '%ring%')
            ->orWhere('category', 'like', '%necklace%')
            ->orWhere('category', 'like', '%earring%')
            ->orWhere('category', 'like', '%bracelet%')
            ->orWhere('category', 'like', '%chain%')
            ->orWhere('category', 'like', '%pendant%')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'sku' => $item->sku,
                    'item_name' => $item->item_name,
                    'category' => $item->category,
                    'stock' => $item->stock,
                    'price' => (float) $item->price,
                    'discount' => (float) $item->discount,
                    'discounted_price' => (float) $item->discounted_price,
                    'description' => $item->description,
                    'image_url' => $item->image_url, // Make sure you have this field in your database
                    'created_at' => $item->created_at,
                    'updated_at' => $item->updated_at,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $jewelleryItems
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error fetching jewellery data: ' . $e->getMessage()
        ], 500);
    }
}
public function getGemsData()
{
    try {
        $gems = InventoryItem::where('sku', 'like', 'GM%')
            ->orWhere('category', 'like', '%gem%')
            ->orWhere('category', 'like', '%diamond%')
            ->orWhere('category', 'like', '%sapphire%')
            ->orWhere('category', 'like', '%ruby%')
            ->orWhere('category', 'like', '%emerald%')
            ->orWhere('category', 'like', '%pearl%')
            ->get()
            ->map(function ($item) {

                // Calculate discounted price
                $discountedPrice = $item->discounted_price;
                if (!$discountedPrice && $item->discount > 0) {
                    $discountedPrice = $item->price - ($item->price * $item->discount / 100);
                }

                // Determine default image based on category
                $imageUrl = $item->image_url;
                if (!$imageUrl || $imageUrl === '') {
                    $category = strtolower($item->category ?? '');
                    $imageUrl = match(true) {
                        str_contains($category, 'chain') => asset('images/gem3.jpeg'),
                        str_contains($category, 'earring') => asset('images/gem1.jpg'),
                        str_contains($category, 'necklace') => asset('images/gem4.jpeg'),
                        str_contains($category, 'ring') => asset('images/gem2.jpg'),
                        str_contains($category, 'pendant') => asset('images/gem5.jpg'),
                        str_contains($category, 'bracelet') => asset('images/gem6.jpg'),
                        default => asset('images/gem1.jpg'),
                    };
                }

                return [
                    'id' => $item->id,
                    'sku' => $item->sku,
                    'item_name' => $item->item_name,
                    'category' => $item->category,
                    'stock' => $item->stock,
                    'price' => (float) $item->price,
                    'discount' => (float) $item->discount,
                    'discounted_price' => (float) ($discountedPrice ?: $item->price),
                    'description' => $item->description,
                    'image_url' => $imageUrl,
                    'created_at' => $item->created_at->toDateTimeString(),
                    'updated_at' => $item->updated_at->toDateTimeString(),
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $gems,
            'count' => $gems->count()
        ]);
    } catch (\Exception $e) {
        \Log::error('Error in getGemsData: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Error fetching gems data: ' . $e->getMessage(),
            'data' => []
        ], 500);
    }
}


}
