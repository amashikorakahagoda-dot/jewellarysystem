<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'order_id',
        'customer',
        'date',
        'amount', // Add this
        'items',
        'total',
        'payment',
        'status',
    ];

    protected $dates = ['date'];
}