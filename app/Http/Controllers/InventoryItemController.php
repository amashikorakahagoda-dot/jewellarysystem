<?php
namespace App\Http\Controllers;

use App\Models\InventoryItem;
use Illuminate\Http\Request;

class InventoryItemController extends Controller
{
    public function index()
    {
        // $items = InventoryItem::all();
        // $categories = InventoryItem::distinct()->pluck('category');
        
           return view('inventory.index');
    }
}