<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Admin\AboutPageController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\WebsiteSettingController;
use App\Http\Controllers\ContactController;
use App\Models\AboutPage;
use App\Models\Service;
use App\Models\Enquiry;
use App\Models\WebsiteSetting;


// Default Laravel authentication redirect
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');


/*
|--------------------------------------------------------------------------
| Website Settings Data for Vue Frontend
|--------------------------------------------------------------------------
*/

Route::get('/website-settings-data', function () {

    $settings = WebsiteSetting::first();

    return response()->json([

        // Website Identity
        'website_name' => $settings?->website_name,
        'website_tagline' => $settings?->website_tagline,

        // Logo
        'logo' => $settings && $settings->logo
            ? Storage::disk('public')->url($settings->logo)
            : null,

        // Favicon
        'favicon' => $settings && $settings->favicon
            ? Storage::disk('public')->url($settings->favicon)
            : null,


        /*
        |--------------------------------------------------------------------------
        | Homepage Hero Banner Settings
        |--------------------------------------------------------------------------
        */

        'hero_subtitle' => $settings?->hero_subtitle,

        'hero_heading' => $settings?->hero_heading,

        'hero_highlight' => $settings?->hero_highlight,

        'hero_description' => $settings?->hero_description,

        'hero_image' => $settings && $settings->hero_image
            ? Storage::disk('public')->url($settings->hero_image)
            : null,


        /*
        |--------------------------------------------------------------------------
        | Footer and Contact Settings
        |--------------------------------------------------------------------------
        */

        // Footer Description
        'footer_description' => $settings?->footer_description,

        // Footer Tagline
        'footer_tagline' => $settings?->footer_tagline,

        // Useful Links
        'footer_links' => $settings?->footer_links ?? [],

        // Contact Details
        'footer_phone' => $settings?->footer_phone,
        'footer_email' => $settings?->footer_email,
        'footer_address' => $settings?->footer_address,

        // Google Maps URL
        'footer_map_url' => $settings?->footer_map_url,

        // Copyright
        'copyright_text' => $settings?->copyright_text,

        // Social Media Links
        'footer_social_links' => $settings?->footer_social_links ?? [],

    ])->header('Cache-Control', 'no-store');

})->name('website-settings.data');


/*
|--------------------------------------------------------------------------
| Frontend Vue Pages
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');


/*
|--------------------------------------------------------------------------
| Public About Us Page
|--------------------------------------------------------------------------
*/

Route::get('/about-us', function () {

    $isPublished = AboutPage::whereKey(1)
        ->where('is_published', true)
        ->exists();

    abort_unless($isPublished, 404);

    return view('welcome');

})->name('frontend.about');


/*
|--------------------------------------------------------------------------
| About Us Dynamic Content API
|--------------------------------------------------------------------------
*/

Route::get('/about-us-data', function () {

    $page = AboutPage::whereKey(1)
        ->where('is_published', true)
        ->firstOrFail();

    $imageUrl = static function ($path) {
        return !empty($path)
            ? Storage::disk('public')->url($path)
            : null;
    };

    return response()->json([

        // Page Settings
        'title' => $page->title,
        'is_published' => $page->is_published,

        // Banner Settings
        'banner_heading' => $page->banner_heading
            ?: $page->title,

        'banner_subtitle' => $page->banner_subtitle,

        'banner_url' => $imageUrl(
            $page->banner_image
        ),

        'banner_alt' => $page->banner_alt,

        // Introduction Settings
        'intro_subtitle' => $page->intro_subtitle,

        'intro_heading' => $page->intro_heading,

        'intro' => $page->intro,

        'intro_image_url' => $imageUrl(
            $page->intro_image
        ),

        'intro_image_alt' => $page->intro_image_alt,

        // Dynamic Page Sections
        'sections' => collect($page->sections ?? [])
            ->map(function ($section) use ($imageUrl) {

                return [

                    'id' => $section['id'] ?? null,

                    'subtitle' => $section['subtitle'] ?? null,

                    'heading' => $section['heading'] ?? '',

                    'body' => $section['body'] ?? null,

                    'image_url' => $imageUrl(
                        $section['image'] ?? null
                    ),

                    'image_alt' => $section['image_alt'] ?? '',

                    'image_position' =>
                        ($section['image_position'] ?? 'right') === 'left'
                            ? 'left'
                            : 'right',

                ];

            })
            ->values()
            ->all(),

    ])->header('Cache-Control', 'no-store');

})->name('frontend.about.data');


/*
|--------------------------------------------------------------------------
| Services and Contact Pages
|--------------------------------------------------------------------------
*/

Route::get('/services', function () {
    return view('welcome');
})->name('frontend.services');

Route::get('/contact', function () {
    return view('welcome');
})->name('frontend.contact');


// Contact Form Submission
Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');


/*
|--------------------------------------------------------------------------
| Admin Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/login', [AuthController::class, 'showLogin'])
            ->name('login');

        Route::post('/login', [AuthController::class, 'login'])
            ->name('login.submit');

    });


/*
|--------------------------------------------------------------------------
| Admin Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {


        // Admin Dashboard
        Route::get('/', function () {

            abort_unless(auth()->user()->is_admin, 403);

            return view('admin.dashboard', [
                'totalServices' => Service::count(),
                'totalEnquiries' => Enquiry::count(),
            ]);

        })->name('dashboard');


        // Services Management CRUD
        Route::resource('/services', ServiceController::class);


        // Enquiries Management CRUD
        Route::resource('/enquiries', EnquiryController::class);


        /*
        |--------------------------------------------------------------------------
        | Homepage Hero Banner Settings
        |--------------------------------------------------------------------------
        */

        // Show Hero Banner Editor
        Route::get('/hero-banner', [
            WebsiteSettingController::class,
            'heroIndex'
        ])->name('hero-banner.index');

        // Update Hero Banner Settings
        Route::post('/hero-banner', [
            WebsiteSettingController::class,
            'heroUpdate'
        ])->name('hero-banner.update');


        /*
        |--------------------------------------------------------------------------
        | Website Settings
        |--------------------------------------------------------------------------
        */

        Route::get('/website-settings', [
            WebsiteSettingController::class,
            'index'
        ])->name('website-settings.index');

        Route::post('/website-settings', [
            WebsiteSettingController::class,
            'update'
        ])->name('website-settings.update');


        /*
        |--------------------------------------------------------------------------
        | Footer Settings
        |--------------------------------------------------------------------------
        */

        Route::get('/footer-settings', [
            WebsiteSettingController::class,
            'footerIndex'
        ])->name('footer-settings.index');

        Route::post('/footer-settings', [
            WebsiteSettingController::class,
            'footerUpdate'
        ])->name('footer-settings.update');


        /*
        |--------------------------------------------------------------------------
        | Contact Settings
        |--------------------------------------------------------------------------
        */

        Route::get('/contact-settings', [
            WebsiteSettingController::class,
            'contactIndex'
        ])->name('contact-settings.index');

        Route::post('/contact-settings', [
            WebsiteSettingController::class,
            'contactUpdate'
        ])->name('contact-settings.update');


        /*
        |--------------------------------------------------------------------------
        | About Us Page Builder
        |--------------------------------------------------------------------------
        */

        Route::get('/about-us', [
            AboutPageController::class,
            'edit'
        ])->name('about.edit');

        Route::put('/about-us', [
            AboutPageController::class,
            'update'
        ])->name('about.update');


        // Admin Logout
        Route::post('/logout', [
            AuthController::class,
            'logout'
        ])->name('logout');

    });
