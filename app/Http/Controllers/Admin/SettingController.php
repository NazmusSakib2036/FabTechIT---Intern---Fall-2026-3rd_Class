<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::allMap();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:80'],
            'store_tagline' => ['nullable', 'string', 'max:160'],
            'contact_email' => ['required', 'email', 'max:160'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'store_address' => ['nullable', 'string', 'max:255'],
            'currency_symbol' => ['required', 'string', 'max:8'],
            'shipping_fee' => ['required', 'numeric', 'min:0'],
            'free_shipping_threshold' => ['required', 'numeric', 'min:0'],
            'tax_rate' => ['required', 'numeric', 'min:0', 'max:50'],
            'announcement_text' => ['nullable', 'string', 'max:255'],
            'about_story' => ['nullable', 'string', 'max:2000'],
        ]);

        Setting::setMany($validated);

        return back()->with('success', 'Website settings saved successfully.');
    }
}
