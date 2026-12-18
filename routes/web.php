<?php

use App\Http\Controllers\Auth\GoogleLoginController;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\UpcomingEventsController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

// Potongan HTML event mendatang, dimuat ulang landing page saat Supabase Realtime memberi sinyal
Route::get('/acara/mendatang', UpcomingEventsController::class)->name('events.upcoming');

// Pendaftaran komunitas lari
Route::post('/daftar', [RegistrationController::class, 'store'])->name('registration.store');
Route::get('/pendaftaran/berhasil', [RegistrationController::class, 'success'])->name('registration.success');

// Login Google lewat Supabase Auth
Route::get('/masuk/google', [GoogleLoginController::class, 'redirect'])->middleware('guest')->name('google.redirect');
Route::get('/masuk/google/callback', [GoogleLoginController::class, 'callback'])->name('google.callback');

// Dashboard admin: pendaftar (realtime, bisa dihapus) dan CRUD event
Route::get('akun', [AkunController::class, 'show'])->middleware('auth')->name('akun');

Route::middleware(['auth', 'can:manage-registrations'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::delete('dashboard/registrations/{registration}', [DashboardController::class, 'destroy'])
        ->name('dashboard.registrations.destroy');

    Route::resource('dashboard/events', EventController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->names('events');
});

require __DIR__.'/settings.php';
