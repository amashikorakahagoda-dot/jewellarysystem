<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'item_name',
        'category',
        'stock',
        'price',
        'cost',
        'supplier',
        'discount',          
        'discounted_price', 
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'cost' => 'decimal:2',
        'stock' => 'integer',
        'discount' => 'decimal:2',
        'discounted_price' => 'decimal:2',
    ];

    // Relationship with StockMovement
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function latestMovements($limit = 10)
    {
        return $this->stockMovements()->latest()->limit($limit)->get();
    }

    public function isLowStock($threshold = 5)
    {
        return $this->stock <= $threshold;
    }

    public function getStockStatus()
    {
        if ($this->stock <= 2) {
            return ['status' => 'critical', 'class' => 'text-danger', 'label' => 'Low'];
        } elseif ($this->stock <= 5) {
            return ['status' => 'warning', 'class' => 'text-warning', 'label' => 'Low'];
        } else {
            return ['status' => 'good', 'class' => 'text-success', 'label' => 'Good'];
        }
    }
}
