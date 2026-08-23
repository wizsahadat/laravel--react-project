<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = [
            'delivery_charge' => Setting::get('delivery_charge', '60'),
            'free_delivery_threshold' => Setting::get('free_delivery_threshold', '500'),
            'delivery_areas' => Setting::get('delivery_areas', ''),
            'cod_enabled' => Setting::get('cod_enabled', '1'),
            'bkash_enabled' => Setting::get('bkash_enabled', '1'),
            'nagad_enabled' => Setting::get('nagad_enabled', '1'),
            'bkash_number' => Setting::get('bkash_number', ''),
            'nagad_number' => Setting::get('nagad_number', ''),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'delivery_charge' => 'required|numeric|min:0',
            'free_delivery_threshold' => 'required|numeric|min:0',
            'delivery_areas' => 'nullable|string',
            'bkash_number' => 'nullable|string|max:20',
            'nagad_number' => 'nullable|string|max:20',
        ]);

        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }

        Setting::set('cod_enabled', $request->has('cod_enabled') ? '1' : '0');
        Setting::set('bkash_enabled', $request->has('bkash_enabled') ? '1' : '0');
        Setting::set('nagad_enabled', $request->has('nagad_enabled') ? '1' : '0');

        return back()->with('success', 'সেটিংস সফলভাবে আপডেট হয়েছে।');
    }
}
