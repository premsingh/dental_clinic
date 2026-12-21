<?php

use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/about', [SiteController::class, 'about'])->name('about');
Route::get('/vision', [SiteController::class, 'vision'])->name('vision');
Route::get('/facilities', [SiteController::class, 'facilities'])->name('facilities');
Route::get('/services', [SiteController::class, 'services'])->name('services');
Route::get('/services/{service}', [SiteController::class, 'service'])->whereNumber('service')->name('services.show');
Route::get('/treatments', [SiteController::class, 'treatments'])->name('treatments');
Route::get('/treatments/{treatment}', [SiteController::class, 'treatment'])->whereNumber('treatment')->name('treatments.show');
Route::get('/doctors-and-staff', [SiteController::class, 'team'])->name('team');
Route::get('/testimonials', [SiteController::class, 'testimonials'])->name('testimonials');
Route::get('/gallery', [SiteController::class, 'gallery'])->name('gallery');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:10,1')->name('contact.store');
Route::get('/book-appointment', [AppointmentController::class, 'create'])->name('booking.create');
Route::post('/book-appointment', [AppointmentController::class, 'store'])->middleware('throttle:10,1')->name('booking.store');
Route::post('/chatbot', [ChatbotController::class, 'respond'])->middleware('throttle:30,1')->name('chatbot.respond');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'create'])->name('login');
        Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::get('/content', [ContentController::class, 'index'])->name('content.index');
        Route::get('/content/create', [ContentController::class, 'create'])->name('content.create');
        Route::post('/content', [ContentController::class, 'store'])->name('content.store');
        Route::get('/content/{content}/edit', [ContentController::class, 'edit'])->name('content.edit');
        Route::put('/content/{content}', [ContentController::class, 'update'])->name('content.update');
        Route::delete('/content/{content}', [ContentController::class, 'destroy'])->name('content.destroy');
        Route::resource('gallery', GalleryController::class)->except(['show'])->parameters(['gallery' => 'galleryItem']);
        Route::get('/settings/{group}', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/settings/{group}', [SettingsController::class, 'update'])->name('settings.update');
        Route::get('/appointments', [AdminAppointmentController::class, 'index'])->name('appointments.index');
        Route::patch('/appointments/{appointment}', [AdminAppointmentController::class, 'update'])->name('appointments.update');
        Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{message}', [MessageController::class, 'show'])->name('messages.show');
        Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
    });
});
