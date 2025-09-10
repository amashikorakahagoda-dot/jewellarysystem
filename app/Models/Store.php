<?php

// app/Models/Store.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    // One store has many sales
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}

