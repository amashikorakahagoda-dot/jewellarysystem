<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    // Show settings page with the latest saved row
    public function index()
    {
        $setting = Setting::latest()->first(); // Get latest settings
        return view('superadmin.settings.index', compact('setting'));
    }

    // Show settings details
    public function show()
    {
        $setting = Setting::latest()->first(); // Get latest settings
        return view('superadmin.settings.show', compact('setting'));
    }

    // Save General Settings (always create new row)
    public function storeGeneral(Request $request)
    {
        $setting = new Setting(); // Always create new row

        $setting->store_name = $request->store_name;
        $setting->currency = $request->currency;
        $setting->date_format = $request->date_format;
        $setting->email = $request->email;
        $setting->phone = $request->phone;

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $path = $file->store('logos', 'public');
            $setting->logo = $path;
        }

        $setting->save();

        return back()->with('success', 'General settings saved!');
    }

    // Save Gold Rates (always create new row)
    public function storeGold(Request $request)
    {
        $setting = new Setting(); // Always create new row

        $setting->gold_24k = $request->gold_24k;
        $setting->gold_22k = $request->gold_22k;
        $setting->gold_18k = $request->gold_18k;
        $setting->wastage = $request->wastage;
        $setting->making_charge = $request->making_charge;
        $setting->auto_update = $request->auto_update ?? 0;

        $setting->save();

        return back()->with('success', 'Gold rates saved!');
    }

    // Save Appearance Settings (always create new row)
    public function storeAppearance(Request $request)
    {
        $setting = new Setting(); // Always create new row

        $setting->theme = $request->theme;
        $setting->accent_color = $request->accent_color;

        $setting->save();

        return back()->with('success', 'Appearance saved!');
    }

 public function apparence()
    {
        $setting = Setting::latest()->first(); // Get latest settings
        return view('superadmin.settings.apparence', compact('setting'));
    }

     public function goldrates()
    {
        $setting = Setting::latest()->first(); // Get latest settings
        return view('superadmin.settings.goldrates', compact('setting'));
    }
// Duplicate show() method removed
}