<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    // Database table name
    protected $table = 'events';

    // Mass assignable fields
    protected $fillable = [
        'title',
        'date',
        'time',
    ];

    // Optional: casting for date/time
    protected $casts = [
        'date' => 'date',
        'time' => 'datetime:H:i',
    ];
}
