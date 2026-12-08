<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\WebsiteSettingController;
use App\Http\Controllers\ContactController;
use App\Models\Service;
use App\Models\Enquiry;
use App\Models\WebsiteSetting;

// Default Laravel authentication redirect
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

// Website Settings Data for Vue Frontend
Route::get('/website-settings-data', function () {
    $settings = WebsiteSetting::first();

    return response()->json([
        'logo' => $settings && $settings->logo
            ? Storage::disk('public')->url($settings->logo)
            : null,

        'favicon' => $settings && $settings->favicon
            ? Storage::disk('public')->url($settings->favicon)
            : null,
    ]);
})->name('website-settings.data');

// Frontend Vue Pages
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/services', function () {
    return view('welcome');
})->name('frontend.services');

Route::get('/contact', function () {
    return view('welcome');
})->name('frontend.contact');

// Contact Form Submission
Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');

// Admin Guest Routes
Route::middleware('guest')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');
});

// Admin Authenticated Routes
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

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

    // Website Settings
    Route::get('/website-settings', [WebsiteSettingController::class, 'index'])
        ->name('website-settings.index');

    Route::post('/website-settings', [WebsiteSettingController::class, 'update'])
        ->name('website-settings.update');

    // Admin Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
