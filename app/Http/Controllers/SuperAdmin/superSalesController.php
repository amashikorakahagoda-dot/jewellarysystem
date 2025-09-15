<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Notification; // Added for notifications
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class superSalesController extends Controller
{
    public function index(Request $request)
    {

        
        // Build the query
        $query = Sale::query();

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('order_id', 'like', "%{$search}%")
                  ->orWhere('customer', 'like', "%{$search}%")
                  ->orWhere('items', 'like', "%{$search}%")
                  ->orWhere('payment', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%");
            });
        }

        // Apply status filter
        if ($request->filled('status') && $request->input('status') != 'All Statuses') {
            $query->where('status', $request->input('status'));
        }

        // Apply date filter
        if ($request->filled('date_filter')) {
            $dateFilter = $request->input('date_filter');
            if ($dateFilter == 'Today') {
                $query->whereDate('date', Carbon::today());
            } elseif ($dateFilter == 'Last 7 Days') {
                $query->whereDate('date', '>=', Carbon::today()->subDays(7));
            } elseif ($dateFilter == 'Last 30 Days') {
                $query->whereDate('date', '>=', Carbon::today()->subDays(30));
            }
        }

        $sales = $query->latest()->paginate(5);

        $topSellingItems = Sale::select('items', \DB::raw('COUNT(*) as total_units'))
            ->groupBy('items')
            ->orderByDesc('total_units')
            ->take(3)
            ->get();

        // Calculate sales by category
        $salesByCategory = [];
        foreach ($sales as $sale) {
            $itemName = strtolower($sale->items);
            if (str_contains($itemName, 'ring')) $category = 'Rings';
            elseif (str_contains($itemName, 'necklace')) $category = 'Necklaces';
            elseif (str_contains($itemName, 'bracelet')) $category = 'Bracelets';
            elseif (str_contains($itemName, 'chain')) $category = 'Chains';
            else $category = 'Other';

            $salesByCategory[$category] = ($salesByCategory[$category] ?? 0) + $sale->total;
        }

        $salesByCategory = collect($salesByCategory)->map(fn($total, $category) => (object)[
            'category' => $category,
            'total_sales' => $total
        ]);

        // Sales by location (example mapping)
        $salesByLocation = [];
        foreach ($sales as $sale) {
            $customerName = strtolower($sale->customer);
            if (str_contains($customerName, 'colombo')) $location = 'Colombo';
            elseif (str_contains($customerName, 'kandy')) $location = 'Kandy';
            elseif (str_contains($customerName, 'galle')) $location = 'Galle';
            elseif (str_contains($customerName, 'jaffna')) $location = 'Jaffna';
            else $location = 'Online Store';

            $salesByLocation[$location] = ($salesByLocation[$location] ?? 0) + $sale->total;
        }

        $salesByLocation = collect($salesByLocation)->map(fn($total, $location) => (object)[
            'location' => $location,
            'total_sales' => $total
        ]);

        return view('superadmin.sales.index', compact('sales', 'topSellingItems', 'salesByCategory', 'salesByLocation'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|unique:sales,order_id',
            'customer' => 'required|string|max:255',
            'date'     => 'required|date',
            'items'    => 'required|string',
            'amount'   => 'required|numeric|min:0',
            'total'    => 'required|numeric|min:0',
            'payment'  => 'required|in:PayPal,Credit Card,Cash',
            'status'   => 'required|in:Completed,Pending,Cancelled',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $sale = Sale::create($request->all());

            // Create sale notification
            Notification::create([
                'type' => 'sale',
                'message' => "New sale '{$sale->order_id}' added for {$sale->customer}.",
                'is_read' => false
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Sale added successfully!',
                'sale' => $sale
            ]);
        } catch (\Exception $e) {
            Log::error('Error creating sale: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to create sale',
                'errors' => ['database' => 'Database error occurred']
            ], 500);
        }
    }

    public function update(Request $request, Sale $sale)
    {
        try {
            $validator = Validator::make($request->all(), [
                'customer' => 'required|string|max:255',
                'date' => 'required|date',
                'items' => 'required|string',
                'total' => 'required|numeric|min:0',
                'payment' => 'required|string|in:PayPal,Credit Card,Cash',
                'status' => 'required|string|in:Completed,Pending,Cancelled',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                ], 422);
            }

            $sale->update([
                'customer' => $request->customer,
                'date' => $request->date,
                'amount' => $request->total,
                'items' => $request->items,
                'total' => $request->total,
                'payment' => $request->payment,
                'status' => $request->status,
            ]);

            // Sale update notification
            Notification::create([
                'type' => 'sale',
                'message' => "Sale '{$sale->order_id}' has been updated.",
                'is_read' => false
            ]);

            return response()->json([
                'success' => true,
                'sale' => $sale,
                'message' => 'Sale updated successfully!',
            ]);
        } catch (\Exception $e) {
            Log::error('Error updating sale: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update sale',
                'errors' => [$e->getMessage()],
            ], 500);
        }
    }

    public function destroy(Sale $sale)
    {
        try {
            $saleId = $sale->order_id;
            $sale->delete();

            // Sale deletion notification
            Notification::create([
                'type' => 'sale',
                'message' => "Sale '{$saleId}' has been deleted.",
                'is_read' => false
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Sale deleted successfully!',
            ]);
        } catch (\Exception $e) {
            Log::error('Error deleting sale: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete sale',
                'errors' => [$e->getMessage()],
            ], 500);
        }
    }

    public function stats()
    {
        $todaySales = Sale::whereDate('date', Carbon::today())->sum('total');
        $totalOrders = Sale::count();
        $pendingSales = Sale::where('status', 'Pending')->sum('total');
        $previousMonthSales = Sale::whereMonth('date', Carbon::today()->subMonth()->month)
                                 ->whereYear('date', Carbon::today()->subMonth()->year)
                                 ->sum('total');
        $currentMonthSales = Sale::whereMonth('date', Carbon::today()->month)
                                ->whereYear('date', Carbon::today()->year)
                                ->sum('total');
        $growth = $previousMonthSales > 0 
            ? number_format((($currentMonthSales - $previousMonthSales) / $previousMonthSales) * 100, 1)
            : ($currentMonthSales > 0 ? 100 : 0);

        return response()->json([
            'success' => true,
            'stats' => [
                'today_sales' => number_format($todaySales, 2),
                'total_orders' => $totalOrders,
                'pending_sales' => number_format($pendingSales, 2),
                'growth' => $growth
            ]
        ]);
    }

    public function show($id)
    {
        try {
            $sale = Sale::findOrFail($id);
            return response()->json([
                'success' => true,
                'sale' => [
                    'id' => $sale->id,
                    'order_id' => $sale->order_id,
                    'customer' => $sale->customer,
                    'date' => $sale->date ? $sale->date->format('Y-m-d') : 'N/A',
                    'items' => $sale->items,
                    'amount' => number_format($sale->amount, 2),
                    'total' => number_format($sale->total, 2),
                    'payment' => $sale->payment,
                    'status' => $sale->status,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching sale details: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Sale not found or an error occurred',
            ], 404);
        }
    }

 public function export()
{
    try {
        $sales = Sale::all();
        $csvFileName = 'sales_export.csv';

        $response = new \Symfony\Component\HttpFoundation\StreamedResponse(function () use ($sales) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Order ID', 'Customer', 'Date', 'Amount', 'Items', 'Total', 'Payment', 'Status']);

            foreach ($sales as $sale) {
                fputcsv($handle, [
                    $sale->order_id,
                    $sale->customer,
                    $sale->date->format('Y-m-d'),
                    number_format($sale->amount, 2),
                    $sale->items,
                    number_format($sale->total, 2),
                    $sale->payment,
                    $sale->status,
                ]);
            }

            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', "attachment; filename=\"$csvFileName\"");

        return $response;
    } catch (\Exception $e) {
        \Log::error('Error exporting sales: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to export sales',
            'errors' => [$e->getMessage()],
        ], 500);
    }
}


    public function salesAnalysis()
    {
        $topSellingItems = Sale::select('items', \DB::raw('SUM(quantity) as total_units'))
            ->groupBy('items')
            ->orderByDesc('total_units')
            ->take(3)
            ->get();

        $salesByCategory = Sale::select('category', \DB::raw('SUM(total) as total_sales'))
            ->groupBy('category')
            ->get();

        $salesByLocation = Sale::select('location', \DB::raw('SUM(total) as total_sales'))
            ->groupBy('location')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'top_selling_items' => $topSellingItems,
                'sales_by_category' => $salesByCategory,
                'sales_by_location' => $salesByLocation,
            ]
        ]);
    }

    // ----- Sales notifications methods -----
    public function getSalesNotifications()
    {
        $notifications = Notification::where('type','sale')
                                     ->orderBy('created_at','desc')
                                     ->get();

        return response()->json([
            'success' => true,
            'notifications' => $notifications,
        ]);
    }

    public function markSaleAsRead($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }
    
    public function monthlyRevenue() {
    // Get total sales per month for the current year
    $monthlySales = Sale::select(
            DB::raw('MONTH(date) as month'),
            DB::raw('SUM(total) as total')
        )
        ->whereYear('date', date('Y'))
        ->groupBy('month')
        ->pluck('total', 'month');

    // Ensure all 12 months are represented
    $sales = [];
    for ($i = 1; $i <= 12; $i++) {
        $sales[] = $monthlySales[$i] ?? 0;
    }

    return response()->json([
        'success' => true,
        'data' => $sales
    ]);
}
}
