<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WebsiteSettingController extends Controller
{
    public function index()
    {
        $settings = WebsiteSetting::first();

        return view('admin.website-settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
    'logo' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
    'favicon' => ['nullable', 'file', 'mimes:png,jpg,jpeg,ico,webp', 'max:1024'],
]);

        $settings = WebsiteSetting::firstOrCreate([]);

        if ($request->hasFile('logo')) {
            if ($settings->logo) {
                Storage::disk('public')->delete($settings->logo);
            }

            $settings->logo = $request->file('logo')->store('website', 'public');
        }

        if ($request->hasFile('favicon')) {
            if ($settings->favicon) {
                Storage::disk('public')->delete($settings->favicon);
            }

            $settings->favicon = $request->file('favicon')->store('website', 'public');
        }

        $settings->save();

        return redirect()
            ->back()
            ->with('success', 'Website logo and favicon updated successfully.');
    }
}
