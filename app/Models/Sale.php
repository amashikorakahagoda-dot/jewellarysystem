<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'customer',
        'date',
        'items',
        'total',
        'payment',
        'status',
    ];

    protected $casts = [
        'date' => 'date',
        'total' => 'decimal:2',
    ];
}