<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;

class SalesController extends Controller
{
    public function index(Request $request)
    {
        try {
            $status = $request->query('status');
            $search = $request->query('search');
            $dateFilter = $request->query('date_filter');

            $query = Sale::query();

            if ($status && $status !== 'All Statuses') {
                $query->where('status', $status);
            }

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('order_id', 'LIKE', "%{$search}%")
                      ->orWhere('customer', 'LIKE', "%{$search}%")
                      ->orWhere('items', 'LIKE', "%{$search}%");
                });
            }

            if ($dateFilter && $dateFilter !== 'All Time') {
                if ($dateFilter === 'Last 30 Days') {
                    $query->where('date', '>=', Carbon::now()->subDays(30));
                } elseif ($dateFilter === 'Last 7 Days') {
                    $query->where('date', '>=', Carbon::now()->subDays(7));
                } elseif ($dateFilter === 'Today') {
                    $query->whereDate('date', Carbon::today());
                }
            }

            $sales = $query->paginate(10);

            return view('sales.index', compact('sales'));
        } catch (\Exception $e) {
            Log::error('Error fetching sales: ' . $e->getMessage());
            return back()->with('error', 'Failed to load sales data');
        }
    }

    public function store(Request $request)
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

            // Generate unique order_id
            $lastSale = Sale::latest('id')->first();
            $nextId = $lastSale ? $lastSale->id + 1 : 1;
            $orderId = 'ORD' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

            $sale = Sale::create([
                'order_id' => $orderId,
                'customer' => $request->customer,
                'date' => $request->date,
                'amount' => $request->total, // Set amount to total (adjust if needed)
                'items' => $request->items,
                'total' => $request->total,
                'payment' => $request->payment,
                'status' => $request->status,
            ]);

            return response()->json([
                'success' => true,
                'sale' => [
                    'id' => $sale->id,
                    'order_id' => $sale->order_id,
                    'customer' => $sale->customer,
                    'date' => $sale->date->format('Y-m-d'),
                    'amount' => $sale->amount,
                    'items' => $sale->items,
                    'total' => $sale->total,
                    'payment' => $sale->payment,
                    'status' => $sale->status,
                ],
                'message' => 'Sale added successfully!',
            ], 201);
        } catch (\Exception $e) {
            Log::error('Error creating sale: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to add sale',
                'errors' => [$e->getMessage()],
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
                'amount' => $request->total, // Set amount to total (adjust if needed)
                'items' => $request->items,
                'total' => $request->total,
                'payment' => $request->payment,
                'status' => $request->status,
            ]);

            return response()->json([
                'success' => true,
                'sale' => [
                    'id' => $sale->id,
                    'order_id' => $sale->order_id,
                    'customer' => $sale->customer,
                    'date' => $sale->date->format('Y-m-d'),
                    'amount' => $sale->amount,
                    'items' => $sale->items,
                    'total' => $sale->total,
                    'payment' => $sale->payment,
                    'status' => $sale->status,
                ],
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
            $sale->delete();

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
        try {
            $totalSales = Sale::where('status', 'Completed')->sum('total');
            $totalOrders = Sale::count();
            $pendingSales = Sale::where('status', 'Pending')->sum('total');

            return response()->json([
                'total_sales' => number_format($totalSales, 0),
                'total_orders' => $totalOrders,
                'pending_sales' => number_format($pendingSales, 0),
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching sales stats: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load stats',
                'errors' => [$e->getMessage()],
            ], 500);
        }
    }

    public function export()
    {
        try {
            $sales = Sale::all();
            $csvFileName = 'sales_export.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"$csvFileName\"",
            ];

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
            return response()->streamDownload(function() {}, $csvFileName, $headers);
        } catch (\Exception $e) {
            Log::error('Error exporting sales: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to export sales',
                'errors' => [$e->getMessage()],
            ], 500);
        }
    }

  public function show($id)
{
    $sale = Sale::findOrFail($id);

    return response()->json([
        'id' => $sale->id,
        'order_id' => $sale->order_id,
        'customer' => $sale->customer,
        'date' => $sale->date ? $sale->date->format('Y-m-d') : null,
        'items' => $sale->items,   // if it's a string column
        'total' => $sale->total,
        'payment' => $sale->payment,
        'status' => $sale->status,
    ]);
}

}