<?php
// app/Models/UsersManagement.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UsersManagement extends Model
{
    use HasFactory;

    // Table name
    protected $table = 'user_management';

    // Mass assignable fields
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'store',
        'permissions',
        'status', // Active/Inactive as integer 0/1
    ];

    // Hide sensitive fields like password
    protected $hidden = [
        'password',
    ];
    
    // Cast permissions to array
    protected $casts = [
        'permissions' => 'array'
    ];
}