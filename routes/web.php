
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\ContactController;
use App\Models\Service;
use App\Models\Enquiry;

// Default Laravel authentication redirect
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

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

    // Admin Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
