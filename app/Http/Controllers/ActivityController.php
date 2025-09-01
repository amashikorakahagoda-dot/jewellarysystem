<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function fetchRecent()
    {
        return response()->json([
            ['actor'=>'Robert Wilson','action'=>'added new user','target'=>'Sarah Johnson','icon'=>'bi-person-plus-fill','color'=>'#3b82f6','created_at'=>now()],
            ['actor'=>'Robert Wilson','action'=>'updated permissions for','target'=>'Amanda Smith','icon'=>'bi-key-fill','color'=>'#f59e0b','created_at'=>now()->subDays(1)]
        ]);
    }
}
