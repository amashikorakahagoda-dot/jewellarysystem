<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'gold_weight',
        'price',
        'added_by',
        'created_by'
    ];

    protected $casts = [
        'gold_weight' => 'decimal:2',
        'price' => 'decimal:2',
    ];

    // Relationship with User who created the product
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}