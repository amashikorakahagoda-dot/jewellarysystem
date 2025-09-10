<?php
// app/Http/Controllers/Admin/DashboardController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\InventoryItem;
use App\Models\Event; // upcoming events model
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

use Illuminate\Support\Facades\Auth; // make sure this is at the top

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        try {
            // Existing sales query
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
                    $query->where('date', '>=', now()->subDays(30));
                } elseif ($dateFilter === 'Last 7 Days') {
                    $query->where('date', '>=', now()->subDays(7));
                } elseif ($dateFilter === 'Today') {
                    $query->whereDate('date', now());
                }
            }

            $sales = $query->get();

            // Fetch low-stock items (threshold = 5)
            $lowStockItems = InventoryItem::where('stock', '<=', 5)
                ->orderBy('stock', 'asc')
                ->get();

            // Fetch upcoming events
            $upcomingEvents = Event::where('date', '>=', now())
                ->orderBy('date', 'asc')
                ->get();

            // Get authenticated user
            $user = Auth::user();

            // Pass everything to the view
            return view('admin.dashboard.index', compact(
                'sales', 
                'lowStockItems', 
                'upcomingEvents', 
                'user' // <-- add this
            ));
        } catch (\Exception $e) {
            Log::error('Error fetching dashboard data: ' . $e->getMessage());
            return back()->with('error', 'Failed to load dashboard data');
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

    public function show($id)
    {
        $sale = Sale::findOrFail($id);

        return response()->json([
            'id' => $sale->id,
            'order_id' => $sale->order_id,
            'customer' => $sale->customer,
            'date' => $sale->date ? $sale->date->format('Y-m-d') : null,
            'items' => $sale->items,
            'total' => $sale->total,
            'payment' => $sale->payment,
            'status' => $sale->status,
        ]);
    }
// app/Http/Controllers/Admin/DashboardController.php

public function events()
{
    try {
        // Fetch all events for the calendar
        $events = Event::orderBy('date', 'asc')->get();

        // Map events for FullCalendar
        $calendarEvents = $events->map(function ($event) {
            return [
                'title' => $event->title,
                'start' => $event->time
                    ? $event->date->format('Y-m-d') . 'T' . $event->time
                    : $event->date->format('Y-m-d'),
                'color' => $event->color ?? '#ffc107',
                'textColor' => '#000',
            ];
        });

        // Fetch next 3 upcoming events for sidebar
        $upcomingEvents = Event::where('date', '>=', now())
            ->orderBy('date', 'asc')
            ->take(3)
            ->get();

        // Pass both to the view
        return view('admin.calendar', [
            'events' => $calendarEvents,
            'upcomingEvents' => $upcomingEvents
        ]);
    } catch (\Exception $e) {
        \Log::error('Error fetching events: ' . $e->getMessage());
        return back()->with('error', 'Failed to load events');
    }
}

public function createEvent()
{
    return view('admin.dashboard.create-event');
}

public function storeEvent(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'date' => 'required|date',
        'time' => 'nullable|date_format:H:i',
    ]);

    Event::create([
        'title' => $request->title,
        'date' => $request->date,
        'time' => $request->time,
    ]);

    // Redirect to admin dashboard with success message
    return redirect()->route('admin.dashboard') // make sure your route name matches dashboard index
                     ->with('success', 'Event added successfully!');
}



}
