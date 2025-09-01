<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sale;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class superSalesController extends Controller
{
    public function index()
    {
        $sales = Sale::all(); // Corrected model
        return view('superadmin.sales.index', compact('sales')); // Pass $sales to Blade
    }


   public function store(Request $request){
    $validator = Validator::make($request->all(), [
        'order_id' => 'required|unique:sales,order_id',
        'customer' => 'required|string|max:255',
        'date'     => 'required|date',
        'items'    => 'required|string',
        'amount'   => 'required|numeric|min:0', // Add this validation
        'total'    => 'required|numeric|min:0',
        'payment'  => 'required|in:PayPal,Credit Card,Cash',
        'status'   => 'required|in:Completed,Pending,Cancelled',
    ]);

    if($validator->fails()){
        return response()->json([
            'success' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    try {
        $sale = Sale::create([
            'order_id' => $request->order_id,
            'customer' => $request->customer,
            'date' => $request->date,
            'items' => $request->items,
            'amount' => $request->amount, // Add this
            'total' => $request->total,
            'payment' => $request->payment,
            'status' => $request->status,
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

            $response = new StreamedResponse(function () use ($sales) {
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
            Log::error('Error exporting sales: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to export sales',
                'errors' => [$e->getMessage()],
            ], 500);
        }
    }
}
