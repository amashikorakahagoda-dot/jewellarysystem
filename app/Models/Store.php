<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    use HasFactory;

    // Fields you want to allow mass assignment
    protected $fillable = [
        'name',
        'monthly_revenue',
        'growth',
        'status'
    ];

    // One store has many sales
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}
