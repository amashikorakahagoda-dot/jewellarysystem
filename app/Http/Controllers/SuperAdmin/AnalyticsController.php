<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\InventoryItem;
use App\Models\StockMovement;
use App\Models\Store; // Store model import කරන්න
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use App\Models\Notification;

class AnalyticsController extends Controller
{
    // Category mapping function to convert plural to singular forms
    private function getCategoryDisplayName($category)
    {
        $categoryMap = [
            'Rings' => 'Ring',
            'Earrings' => 'Earring', 
            'Necklaces' => 'Necklace',
            'Bracelets' => 'Bracelet',
            'Watches' => 'Watch',
            'Pendants' => 'Pendant',
            'Brooches' => 'Brooch',
            'Gemstones' => 'Gemstone'
        ];
        
        return $categoryMap[$category] ?? Str::singular($category ?? 'Uncategorized');
    }

    // Get category from item name
    private function getCategoryByItemName($itemName)
    {
        $possibleColumns = ['item_name', 'product_name', 'title', 'description', 'items'];
        
        $inventoryItem = null;
        
        foreach ($possibleColumns as $column) {
            try {
                $inventoryItem = InventoryItem::where($column, $itemName)
                    ->orWhere($column, 'like', '%' . $itemName . '%')
                    ->first();
                
                if ($inventoryItem) {
                    break;
                }
            } catch (\Exception $e) {
                continue;
            }
        }
        
        if ($inventoryItem && $inventoryItem->category) {
            return $this->getCategoryDisplayName($inventoryItem->category);
        }

        return $this->getCategoryFromItemNamePattern($itemName);
    }

    // Determine category from item name patterns
    private function getCategoryFromItemNamePattern($itemName)
    {
        $itemName = strtolower($itemName);
        
        if (strpos($itemName, 'earring') !== false || strpos($itemName, 'earing') !== false) return 'Earring';
        if (strpos($itemName, 'stud') !== false) return 'Earring';
        
        if (strpos($itemName, 'necklace') !== false || strpos($itemName, 'necklece') !== false) return 'Necklace';
        if (strpos($itemName, 'chain') !== false) return 'Necklace';
        
        if (strpos($itemName, 'ring') !== false) return 'Ring';
        
        if (strpos($itemName, 'bracelet') !== false) return 'Bracelet';
        if (strpos($itemName, 'watch') !== false) return 'Watch';
        if (strpos($itemName, 'pendant') !== false) return 'Pendant';
        
        return 'Uncategorized';
    }
   
    public function index(Request $request)
{ 
    $filter = $request->get('filter', 'monthly');
    
    $query = Sale::query();

    // Apply filter
    if ($filter === 'monthly') {
        $query->whereMonth('date', Carbon::now()->month)
              ->whereYear('date', Carbon::now()->year);
    } elseif ($filter === 'yearly') {
        $query->whereYear('date', Carbon::now()->year);
    } 

    $totalSales = Sale::sum('total');

    // Sales by store
    $stores = Store::all(); // Always define $stores to avoid undefined variable
    $salesByStore = $stores->map(function ($store) {
        $storeSales = Sale::where('store_id', $store->id)->sum('total');
        return [
            'store' => $store->name,
            'amount' => $storeSales,
            'store_id' => $store->id
        ];
    });

    // Calculate percentages
    $totalSalesAmount = $salesByStore->sum('amount');
    $salesByStore = $salesByStore->map(function ($store) use ($totalSalesAmount) {
        $store['percentage'] = $totalSalesAmount > 0 ? round(($store['amount'] / $totalSalesAmount) * 100, 1) : 0;
        return $store;
    });

    // If no store sales data, use sample/demo distribution
    if ($salesByStore->sum('amount') === 0) {
        if ($stores->count() > 0) {
            $salesByStore = $stores->map(function ($store, $index) use ($totalSales, $stores) {
                $storeSales = $totalSales > 0 ? $totalSales * (($index + 1) / ($stores->count() * 2)) : rand(50000, 200000);
                return [
                    'store' => $store->name,
                    'amount' => $storeSales,
                    'percentage' => $totalSales ? round(($storeSales / $totalSales) * 100, 1) : round(($storeSales / 1000000) * 100, 1),
                ];
            });
        } else {
            // Fallback sample data if no stores exist
            $salesByStore = collect([
                ['store' => 'Colombo City', 'amount' => 450000, 'percentage' => 42.0],
                ['store' => 'Kandy Mall', 'amount' => 300000, 'percentage' => 28.0],
                ['store' => 'Galle Fort', 'amount' => 160000, 'percentage' => 15.0],
                ['store' => 'Negombo', 'amount' => 150000, 'percentage' => 15.0],
            ]);
        }
    }

    $totalCustomers = Sale::distinct('customer')->count('customer');
    $netProfit = Sale::where('status', 'Completed')->sum('total') * 0.35;

    // Current and last month revenue for growth %
    $currentMonth = Sale::whereMonth('date', Carbon::now()->month)
                        ->whereYear('date', Carbon::now()->year)
                        ->sum('total');

    $lastMonth = Sale::whereMonth('date', Carbon::now()->subMonth()->month)
                     ->whereYear('date', Carbon::now()->subMonth()->year)
                     ->sum('total');

    $growthPercentage = $lastMonth > 0 ? (($currentMonth - $lastMonth) / $lastMonth) * 100 : 0;

    // Top 5 selling products
    $topSellingProducts = Sale::select(
        'items',
        DB::raw('SUM(amount) as total_sold'),
        DB::raw('SUM(total) as revenue')
    )
        ->groupBy('items')
        ->orderByDesc('total_sold')
        ->take(5)
        ->get()
        ->map(function($product) {
            $product->category = $this->getCategoryByItemName($product->items);
            return $product;
        });

    // Monthly revenue for last 12 months
    $monthlyRevenue = [];
    for ($i = 11; $i >= 0; $i--) {
        $date = Carbon::now()->subMonths($i);
        $revenue = Sale::whereMonth('date', $date->month)
                      ->whereYear('date', $date->year)
                      ->sum('total');
        $monthlyRevenue[] = [
            'month' => $date->format('M'),
            'revenue' => $revenue
        ];
    }

    $totalInventoryItems = InventoryItem::count();

    // Stock summary for last month
    $stockSummary = [
        'stock_in' => StockMovement::where('type', 'in')
            ->where('created_at', '>=', now()->subMonth())
            ->sum('quantity'),
        'stock_out' => StockMovement::where('type', 'out')
            ->where('created_at', '>=', now()->subMonth())
            ->sum('quantity'),
    ];
    $stockSummary['net_change'] = $stockSummary['stock_in'] - $stockSummary['stock_out'];

    // Inventory growth
    $previousStock = InventoryItem::where('created_at', '<', now()->subMonth())->sum('stock');
    $currentStock = InventoryItem::sum('stock');
    $inventoryGrowthPercentage = $previousStock > 0
        ? (($currentStock - $previousStock) / $previousStock) * 100
        : 0;

    $notifications = Notification::orderBy('is_read', 'asc')
                                 ->orderBy('created_at', 'desc')
                                 ->take(10)
                                 ->get();

    return view('superadmin.analytics.index', compact(
        'totalSales',
        'totalCustomers',
        'totalInventoryItems',
        'netProfit',
        'growthPercentage',
        'topSellingProducts',
        'monthlyRevenue',
        'salesByStore',
        'stockSummary',
        'filter',
        'notifications'
    ));
}

    public function stockSummary()
    {
        $totalItems = InventoryItem::count();
        $previousStock = InventoryItem::where('created_at', '<', now()->subMonth())->sum('stock');
        $currentStock = InventoryItem::sum('stock');
        $netChange = $currentStock - $previousStock;
        $percentageChange = $previousStock > 0
            ? (($currentStock - $previousStock) / $previousStock) * 100
            : 0;

        return response()->json([
            'total_items' => $totalItems,
            'net_change' => $netChange,
            'percentage_change' => round($percentageChange, 1),
        ]);
    }

    // Fetch recent notifications (AJAX)
    public function getNotifications()
    {
        $notifications = Notification::orderBy('is_read', 'asc') 
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return response()->json($notifications);
    }

    public function markNotificationAsRead(Request $request)
    {
        $request->validate(['ids' => 'required|array']);
        Notification::whereIn('id', $request->ids)->update(['is_read' => true]);
        return response()->json(['status' => 'success']);
    }

    public function markAllAsRead(Request $request)
    {
        Notification::where('is_read', false)->update(['is_read' => true]);
        return response()->json(['status' => 'success']);
    }

    
}