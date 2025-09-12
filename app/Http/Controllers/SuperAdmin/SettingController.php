<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Notification;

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
    $setting = new Setting();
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

    // Notification
    Notification::create([
        'user_id' => auth()->id(),
        'type' => 'settings',
        'message' => 'New General Settings saved: ' . $setting->store_name,
        'is_read' => false,
    ]);

    return back()->with('success', 'General settings saved!');
}
    // Save Gold Rates (always create new row)
   public function storeGold(Request $request)
{
    $setting = new Setting();
    $setting->gold_24k = $request->gold_24k;
    $setting->gold_22k = $request->gold_22k;
    $setting->gold_18k = $request->gold_18k;
    $setting->wastage = $request->wastage;
    $setting->making_charge = $request->making_charge;
    $setting->auto_update = $request->auto_update ?? 0;

    $setting->save();

    // Notification
    Notification::create([
        'user_id' => auth()->id(),
        'type' => 'settings',
        'message' => 'New Gold Rates saved: 24k - ' . $setting->gold_24k,
        'is_read' => false,
    ]);

    return back()->with('success', 'Gold rates saved!');
}
    // Save Appearance Settings (always create new row)
    public function storeAppearance(Request $request)
{
    $setting = new Setting();
    $setting->theme = $request->theme;
    $setting->accent_color = $request->accent_color;

    $setting->save();

    // Notification
    Notification::create([
        'user_id' => auth()->id(),
        'type' => 'settings',
        'message' => 'Appearance settings updated: Theme - ' . $setting->theme,
        'is_read' => false,
    ]);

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
public function unread()
{
    // Fetch only unread notifications related to settings
    $notifications = Notification::where('is_read', false)
                                 ->where('type', 'settings') // only settings notifications
                                 ->orderBy('created_at', 'desc')
                                 ->get();

    return response()->json($notifications);
}

    // Optional: mark all as read
    public function markAsRead()
    {
        Notification::where('is_read', false)->update(['is_read' => true]);
        return response()->json(['status' => 'success']);
    }
    public function markAllRead()
{
    \App\Models\Notification::where('read', 0)->update(['read' => 1]);

    return response()->json(['success' => true]);
}


}