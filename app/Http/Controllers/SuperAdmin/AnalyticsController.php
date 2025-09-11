<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sale; // Make sure you have a Sale model
use App\Models\InventoryItem;
use App\Models\StockMovement;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class AnalyticsController extends Controller
{
   
   public function index(Request $request)
    { 

         $filter = $request->get('filter', 'monthly'); // default to monthly
        // Calculate total sales

        
    // Total sales calculation
    $query = Sale::query();

    if ($filter === 'monthly') {
        $query->whereMonth('date', Carbon::now()->month)
              ->whereYear('date', Carbon::now()->year);
    } elseif ($filter === 'yearly') {
        $query->whereYear('date', Carbon::now()->year);
    } 
    // you can add more filters if needed

        $totalSales = Sale::sum('total');

       // Sales by category - FIXED JOIN
        $salesByCategory = Sale::select(
            'inventory_items.category',
            DB::raw('SUM(sales.total) as amount'),
            DB::raw('ROUND((SUM(sales.total) / ' . ($totalSales ?: 1) . ') * 100, 1) as percentage')
        )
            ->join('inventory_items', function($join) {
                // Assuming sales table has an item_id column that references inventory_items
                $join->on('sales.id', '=', 'inventory_items.id')
                     ->orWhere('sales.items', 'like', DB::raw("CONCAT('%', inventory_items.id, '%')"));
            })
            ->groupBy('inventory_items.category')
            ->get()
            ->map(function ($item) {
                return [
                    'category' => $item->category ?? 'Uncategorized',
                    'percentage' => (float) $item->percentage,
                    'amount' => (float) $item->amount,
                ];
            });

                // If no category data found, use default categories
        if ($salesByCategory->isEmpty()) {
            $salesByCategory = collect([
                ['category' => 'Rings', 'percentage' => 42, 'amount' => $totalSales * 0.42],
                ['category' => 'Necklaces', 'percentage' => 28, 'amount' => $totalSales * 0.28],
                ['category' => 'Earrings', 'percentage' => 15, 'amount' => $totalSales * 0.15],
                ['category' => 'Bracelets', 'percentage' => 15, 'amount' => $totalSales * 0.15],
            ]);
        }
            // Sales by store (assuming sales table has a store_id column)
  $salesByStore = Sale::with('store')
    ->select('store_id', DB::raw('SUM(total) as amount'))
    ->groupBy('store_id')
    ->get()
    ->map(function ($sale) use ($totalSales) {
        return [
            'store' => $sale->store->name ?? 'Unknown Store',
            'amount' => $sale->amount,
            'percentage' => $totalSales ? round(($sale->amount / $totalSales) * 100, 1) : 0,
        ];
    });
        
        // Calculate total customers (assuming you have a customer field or count unique customers)
        $totalCustomers = Sale::distinct('customer')->count('customer');
      

        
        // Calculate net profit (assuming you have a profit calculation)
        $netProfit = Sale::where('status', 'Completed')->sum('total') * 0.35; // Assuming 35% profit margin
        
        // Calculate growth percentage (comparing this month to last month)
        $currentMonth = Sale::whereMonth('date', Carbon::now()->month)
                           ->whereYear('date', Carbon::now()->year)
                           ->sum('total');
        
        $lastMonth = Sale::whereMonth('date', Carbon::now()->subMonth()->month)
                        ->whereYear('date', Carbon::now()->subMonth()->year)
                        ->sum('total');
        
        $growthPercentage = $lastMonth > 0 ? (($currentMonth - $lastMonth) / $lastMonth) * 100 : 0;
        
        // Top selling products
        $topSellingProducts = Sale::select('items', DB::raw('SUM(amount) as total_sold'), DB::raw('SUM(total) as revenue'))
                                 ->groupBy('items')
                                 ->orderByDesc('total_sold')
                                 ->take(5)
                                 ->get();
        
        // Monthly revenue data for chart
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


     // Total inventory items
    $totalInventoryItems = InventoryItem::count();

    // Fetch stock summary from stock_movements table
    $stockSummary = [
        'stock_in' => StockMovement::where('type', 'in')
            ->where('created_at', '>=', now()->subMonth())
            ->sum('quantity'), // Adjust 'type' and 'quantity' to match your column names
        'stock_out' => StockMovement::where('type', 'out')
            ->where('created_at', '>=', now()->subMonth())
            ->sum('quantity'),
    ];
    $stockSummary['net_change'] = $stockSummary['stock_in'] - $stockSummary['stock_out'];

     // Inventory growth percentage
        $previousStock = InventoryItem::where('created_at', '<', now()->subMonth())->sum('stock');
        $currentStock = InventoryItem::sum('stock');
        $growthPercentage = $previousStock > 0
            ? (($currentStock - $previousStock) / $previousStock) * 100
            : 0;

        // Top selling products
        $topSellingProducts = Sale::select(
            'items',
            DB::raw('SUM(amount) as total_sold'),
            DB::raw('SUM(total) as revenue')
        )
            ->groupBy('items')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

            

        // Monthly revenue data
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


       


        
        return view('superadmin.analytics.index', compact(
            'totalSales',
            'totalCustomers',
            'totalInventoryItems',
            'netProfit',
            'growthPercentage',
            'topSellingProducts',
            'monthlyRevenue',
            'salesByCategory',
            'salesByStore',
            'totalInventoryItems' ,
             'growthPercentage' ,
             'stockSummary',
             'filter'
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


    
}


