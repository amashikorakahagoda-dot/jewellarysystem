<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\InventoryItem;
use App\Models\Event; 
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

use Illuminate\Support\Facades\Auth; 

class DashboardController extends Controller
{
    // Index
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
                    $query->where('date', '>=', now()->subDays(30));
                } elseif ($dateFilter === 'Last 7 Days') {
                    $query->where('date', '>=', now()->subDays(7));
                } elseif ($dateFilter === 'Today') {
                    $query->whereDate('date', now());
                }
            }

            $sales = $query->get();

            
            $lowStockItems = InventoryItem::where('stock', '<=', 5)
                ->orderBy('stock', 'asc')
                ->get();

           
            $upcomingEvents = Event::where('date', '>=', now())
                ->orderBy('date', 'asc')
                ->get();

            
            $user = Auth::user();

           
            return view('admin.dashboard.index', compact(
                'sales', 
                'lowStockItems', 
                'upcomingEvents', 
                'user'
            ));
        } catch (\Exception $e) {
            Log::error('Error fetching dashboard data: ' . $e->getMessage());
            return back()->with('error', 'Failed to load dashboard data');
        }
    }


//store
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

    //show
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

//event
public function events()
{
    try {
       
        $events = Event::orderBy('date', 'asc')->get();

        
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

       
        $upcomingEvents = Event::where('date', '>=', now())
            ->orderBy('date', 'asc')
            ->take(3)
            ->get();

       return view('admin.dashboard.calendar', [
    'events' => $calendarEvents,
    'upcomingEvents' => $upcomingEvents
]);

    } catch (\Exception $e) {
        \Log::error('Error fetching events: ' . $e->getMessage());
        return back()->with('error', 'Failed to load events');
    }
}

//create event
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

    
    return redirect()->route('admin.dashboard') 
                     ->with('success', 'Event added successfully!');
}



}
