<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WebsiteSettingController extends Controller
{
    // Website Branding Settings
    public function index()
    {
        $settings = WebsiteSetting::first();

        return view('admin.website-settings.index', compact('settings'));
    }

    // Update Website Branding and Contact Settings
    public function update(Request $request)
    {
        $validated = $request->validate([
            'logo' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
            'favicon' => ['nullable', 'file', 'mimes:png,jpg,jpeg,ico,webp', 'max:1024'],

            // Contact Information
            'footer_phone' => ['nullable', 'string', 'max:50'],
            'footer_email' => ['nullable', 'email', 'max:255'],
            'footer_address' => ['nullable', 'string'],
            'footer_map_url' => ['nullable', 'url', 'max:2048'],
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

        // Save Contact Information
        $settings->footer_phone = $validated['footer_phone'] ?? null;
        $settings->footer_email = $validated['footer_email'] ?? null;
        $settings->footer_address = $validated['footer_address'] ?? null;
        $settings->footer_map_url = $validated['footer_map_url'] ?? null;

        $settings->save();

        return redirect()
            ->back()
            ->with('success', 'Website settings updated successfully.');
    }

    // Show Footer Settings Page
    public function footerIndex()
    {
        $settings = WebsiteSetting::first();

        return view('admin.footer-settings.index', compact('settings'));
    }

    // Update Footer Settings
    public function footerUpdate(Request $request)
    {
        $validated = $request->validate([
            'footer_description' => ['nullable', 'string'],
            'footer_tagline' => ['nullable', 'string', 'max:255'],

            'footer_links' => ['nullable', 'json'],

            'copyright_text' => ['nullable', 'string', 'max:255'],

            'footer_social_links' => ['nullable', 'json'],
        ]);

        $settings = WebsiteSetting::firstOrCreate([]);

        $settings->fill([
            'footer_description' => $validated['footer_description'] ?? null,
            'footer_tagline' => $validated['footer_tagline'] ?? null,

            'footer_links' => !empty($validated['footer_links'])
                ? json_decode($validated['footer_links'], true)
                : null,

            'copyright_text' => $validated['copyright_text'] ?? null,

            'footer_social_links' => !empty($validated['footer_social_links'])
                ? json_decode($validated['footer_social_links'], true)
                : null,
        ]);

        $settings->save();

        return redirect()
            ->back()
            ->with('success', 'Footer settings updated successfully.');
    }

    // Show Contact Settings Page
    public function contactIndex()
    {
        $settings = WebsiteSetting::first();

        return view('admin.contact-settings.index', compact('settings'));
    }

    // Update Contact Information
    public function contactUpdate(Request $request)
    {
        $validated = $request->validate([
            'footer_phone' => ['nullable', 'string', 'max:50'],
            'footer_email' => ['nullable', 'email', 'max:255'],
            'footer_address' => ['nullable', 'string'],
            'footer_map_url' => ['nullable', 'url', 'max:2048'],
        ]);

        $settings = WebsiteSetting::firstOrCreate([]);

        $settings->fill([
            'footer_phone' => $validated['footer_phone'] ?? null,
            'footer_email' => $validated['footer_email'] ?? null,
            'footer_address' => $validated['footer_address'] ?? null,
            'footer_map_url' => $validated['footer_map_url'] ?? null,
        ]);

        $settings->save();

        return redirect()
            ->route('admin.website-settings.index')
            ->with('success', 'Contact information updated successfully.');
    }
}
