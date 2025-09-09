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
   
    public function index()
    { 
        // Calculate total sales
        $totalSales = Sale::sum('total');

        // Sales by category (assuming items in sales table reference inventory_items)
        $salesByCategory = Sale::select(
            'inventory_items.category',
            DB::raw('SUM(sales.total) as amount'),
            DB::raw('ROUND((SUM(sales.total) / :totalSales) * 100, 1) as percentage')
        )
            ->leftJoin('inventory_items', 'sales.items', 'like', DB::raw("CONCAT('%', inventory_items.id, '%')"))
            ->groupBy('inventory_items.category')
            ->setBindings(['totalSales' => $totalSales ?: 1])
            ->get()
            ->map(function ($item) {
                return [
                    'category' => $item->category ?? 'Others',
                    'percentage' => $item->percentage,
                    'amount' => $item->amount,
                ];
            });

            // Sales by store (assuming sales table has a store_id column)
        $salesByStore = Sale::select(
            'stores.name as store',
            DB::raw('SUM(sales.total) as amount'),
            DB::raw('ROUND((SUM(sales.total) / :totalSales) * 100, 1) as percentage')
        )
            ->leftJoin('stores', 'sales.store_id', '=', 'stores.id')
            ->groupBy('stores.name')
            ->setBindings(['totalSales' => $totalSales ?: 1])
            ->get()
            ->map(function ($item) {
                return [
                    'store' => $item->store ?? 'Unknown Store',
                    'percentage' => $item->percentage,
                    'amount' => $item->amount,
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
        
        // Sales by category (you might need to add a category field to your sales table)
        $salesByCategory = [
            ['category' => 'Rings', 'percentage' => 42, 'amount' => $totalSales * 0.42],
            ['category' => 'Necklaces', 'percentage' => 28, 'amount' => $totalSales * 0.28],
            ['category' => 'Earrings', 'percentage' => 15, 'amount' => $totalSales * 0.15],
            ['category' => 'Others', 'percentage' => 15, 'amount' => $totalSales * 0.15],
        ];

        
        $salesByCategory = collect($salesByCategory); // convert to collection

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
             'stockSummary'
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


