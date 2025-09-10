<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'order_id', 'store_id', 'customer', 'date', 'total', 'amount', 'items', 'payment', 'status'
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function inventoryItem()
{
    return $this->belongsTo(InventoryItem::class, 'item_id');
}

public function store()
{
    return $this->belongsTo(Store::class, 'store_id');
}
}