<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class StockMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'inventory_item_id',
        'movement_type',
        'quantity',
        'previous_stock',
        'new_stock',
        'reason',
        'notes'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationship with InventoryItem
    public function inventoryItem()
    {
        return $this->belongsTo(InventoryItem::class);
    }

    // Static method to get monthly summary
    public static function getMonthlySummary($month = null, $year = null)
    {
        $month = $month ?? now()->month;
        $year = $year ?? now()->year;

        $movements = self::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->get();

        $stockIn = $movements->where('movement_type', 'in')->sum('quantity');
        $stockOut = abs($movements->where('movement_type', 'out')->sum('quantity'));
        $netChange = $stockIn - $stockOut;

        return [
            'stock_in' => $stockIn,
            'stock_out' => $stockOut,
            'net_change' => $netChange,
            'total_movements' => $movements->count()
        ];
    }

    // Static method to record a movement
    public static function recordMovement($inventoryItemId, $movementType, $quantity, $previousStock, $newStock, $reason, $notes = null)
    {
        return self::create([
            'inventory_item_id' => $inventoryItemId,
            'movement_type' => $movementType,
            'quantity' => $quantity,
            'previous_stock' => $previousStock,
            'new_stock' => $newStock,
            'reason' => $reason,
            'notes' => $notes
        ]);
    }
}