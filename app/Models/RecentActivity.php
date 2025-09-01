<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecentActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'actor_id', 'action', 'target', 'icon', 'color'
    ];

    public function actor()
    {
        return $this->belongsTo(UsersManagement::class, 'actor_id');
    }
}
