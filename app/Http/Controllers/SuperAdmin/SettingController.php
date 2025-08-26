<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    // Show settings page
    public function index()
    {
        return view('superadmin.settings.index');
    }

    // Update General Settings
    public function updateGeneral(Request $request)
    {
        // Validation එක later add කරන්න
        return back()->with('success', 'General settings updated!');
    }

    // Update Gold Rate Settings
    public function updateGold(Request $request)
    {
        // Validation එක later add කරන්න
        return back()->with('success', 'Gold rate settings updated!');
    }
}
