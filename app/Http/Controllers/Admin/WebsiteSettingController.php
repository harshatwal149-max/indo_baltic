<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WebsiteSettingController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Website Branding Settings
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $settings = WebsiteSetting::first();

        return view('admin.website-settings.index', compact('settings'));
    }

    // Update Website Branding, Identity and Contact Settings
    public function update(Request $request)
    {
        $validated = $request->validate([

            // Website Identity
            'website_name' => ['sometimes', 'nullable', 'string', 'max:255'],
            'website_tagline' => ['sometimes', 'nullable', 'string', 'max:255'],

            // Logo and Favicon
            'logo' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
            'favicon' => ['nullable', 'file', 'mimes:png,jpg,jpeg,ico,webp', 'max:1024'],

            // Contact Information
            'footer_phone' => ['sometimes', 'nullable', 'string', 'max:50'],
            'footer_email' => ['sometimes', 'nullable', 'email', 'max:255'],
            'footer_address' => ['sometimes', 'nullable', 'string'],
            'footer_map_url' => ['sometimes', 'nullable', 'url', 'max:2048'],

        ]);

        $settings = WebsiteSetting::firstOrCreate([]);

        // Save Website Identity only when submitted
        if (array_key_exists('website_name', $validated)) {
            $settings->website_name = $validated['website_name'];
        }

        if (array_key_exists('website_tagline', $validated)) {
            $settings->website_tagline = $validated['website_tagline'];
        }

        // Upload Website Logo
        if ($request->hasFile('logo')) {

            if ($settings->logo) {
                Storage::disk('public')->delete($settings->logo);
            }

            $settings->logo = $request->file('logo')
                ->store('website', 'public');
        }

        // Upload Website Favicon
        if ($request->hasFile('favicon')) {

            if ($settings->favicon) {
                Storage::disk('public')->delete($settings->favicon);
            }

            $settings->favicon = $request->file('favicon')
                ->store('website', 'public');
        }

        // Save Contact Information only when submitted
        $contactFields = [
            'footer_phone',
            'footer_email',
            'footer_address',
            'footer_map_url',
        ];

        foreach ($contactFields as $field) {
            if (array_key_exists($field, $validated)) {
                $settings->{$field} = $validated[$field];
            }
        }

        $settings->save();

        return redirect()
            ->back()
            ->with('success', 'Website settings updated successfully.');
    }


    /*
    |--------------------------------------------------------------------------
    | Homepage Hero Banner Settings
    |--------------------------------------------------------------------------
    */

    // Show Hero Banner Settings Page
    public function heroIndex(Request $request)
    {
        abort_unless($request->user()?->is_admin, 403);

        $settings = WebsiteSetting::first();

        return view('admin.hero-banner.index', compact('settings'));
    }

    // Update Homepage Hero Banner
    public function heroUpdate(Request $request)
    {
        abort_unless($request->user()?->is_admin, 403);

        $validated = $request->validate([

            // Hero Subtitle
            'hero_subtitle' => [
                'nullable',
                'string',
                'max:255',
            ],

            // Main Heading
            'hero_heading' => [
                'required',
                'string',
                'max:255',
            ],

            // Highlighted Heading
            'hero_highlight' => [
                'nullable',
                'string',
                'max:255',
            ],

            // Hero Description
            'hero_description' => [
                'nullable',
                'string',
                'max:2000',
            ],

            // Hero Background Image
            'hero_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

        ]);

        $oldImage = null;
        $newImage = null;

        try {
            $settings = WebsiteSetting::firstOrCreate([]);
            $oldImage = $settings->hero_image;

            // Assign validated fields explicitly.
            $settings->hero_subtitle = $validated['hero_subtitle'] ?? null;
            $settings->hero_heading = $validated['hero_heading'];
            $settings->hero_highlight = $validated['hero_highlight'] ?? null;
            $settings->hero_description = $validated['hero_description'] ?? null;

            if ($request->hasFile('hero_image')) {
                $newImage = $request->file('hero_image')
                    ->store('website/hero-banner', 'public');

                if (!$newImage) {
                    throw new \RuntimeException('Unable to upload hero banner image.');
                }

                $settings->hero_image = $newImage;
            }

            if (!$settings->save()) {
                throw new \RuntimeException('Unable to save hero banner settings.');
            }
        } catch (\Throwable $exception) {
            report($exception);

            if ($newImage && $newImage !== $oldImage) {
                try {
                    Storage::disk('public')->delete($newImage);
                } catch (\Throwable $cleanupException) {
                    report($cleanupException);
                }
            }

            $message = 'Unable to update hero banner. Please try again.';

            if (app()->environment('local') && config('app.debug')) {
                $message .= ' ' . $exception->getMessage();
            }

            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['hero_image' => $message]);
        }

        // Remove Old Image Only After Successful Save
        if ($newImage && $oldImage && $oldImage !== $newImage) {
            try {
                Storage::disk('public')->delete($oldImage);
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        return redirect()
            ->back()
            ->with('success', 'Hero banner updated successfully.');
    }


    /*
    |--------------------------------------------------------------------------
    | Footer Settings
    |--------------------------------------------------------------------------
    */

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


    /*
    |--------------------------------------------------------------------------
    | Contact Settings
    |--------------------------------------------------------------------------
    */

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
