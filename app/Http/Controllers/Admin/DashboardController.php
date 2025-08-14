<?php
// app/Http/Controllers/Admin/DashboardController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Sample data - in a real app this would come from your database
        $stats = [
            'customers' => 1247,
            'inventory' => 842,
            'sales' => 58492,
            'growth' => 12.5
        ];

        $recentSales = [
            ['item' => 'Diamond Engagement Ring', 'customer' => 'Emma Johnson', 'date' => '2023-05-01', 'amount' => 2499],
            ['item' => 'Gold Chain Necklace', 'customer' => 'Michael Smith', 'date' => '2023-04-30', 'amount' => 889],
            ['item' => 'Pearl Bracelet', 'customer' => 'James Brown', 'date' => '2023-04-28', 'amount' => 850],
            ['item' => 'Silver Watch', 'customer' => 'Olivia Davis', 'date' => '2023-04-27', 'amount' => 1190],
            ['item' => 'Supplier Earnings', 'customer' => 'Sophia Williams', 'date' => '2023-04-29', 'amount' => 1250]
        ];

        $lowStockItems = [
            ['name' => 'Diamond Studs 1ct', 'current' => 2, 'max' => 5],
            ['name' => '18K Gold Chain 20"', 'current' => 3, 'max' => 5],
            ['name' => 'Emerald Pendant', 'current' => 1, 'max' => 3]
        ];

        $upcomingEvents = [
            ['title' => 'Inventory Audit', 'date' => 'May 15, 2023', 'time' => '9:00 AM'],
            ['title' => 'New Collection Launch', 'date' => 'May 20, 2023', 'time' => '10:00 AM'],
            ['title' => 'Staff Meeting', 'date' => 'May 22, 2023', 'time' => '2:00 PM']
        ];

        return view('admin.dashboard.index', compact(
        'stats', 
        'recentSales',
        'lowStockItems',
        'upcomingEvents'
    ));
    }
}
?>