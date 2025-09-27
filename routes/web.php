<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AppointmentController;

// Halaman utama (landing page)
Route::get('/', function () {
    return view('welcome');
});

// Auth routes (Laravel Breeze handle login/register/forgot password)
require __DIR__ . '/auth.php';

// Dashboard redirect sesuai role
Route::middleware(['auth'])->get('/dashboard', function () {
    $user = auth()->user();
    return $user->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('user.dashboard');
})->name('dashboard');

// Profile routes (semua user bisa akses)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ============================
// Admin routes
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        Route::resource('doctors', DoctorController::class);
        Route::resource('services', ServiceController::class);

        // Route khusus update status janji temu
        Route::post('/appointments/{appointment}/status', [AdminController::class, 'updateAppointmentStatus'])
            ->name('appointments.status');
    });

    // Admin update status janji temu
Route::post('/appointments/{appointment}/status', [AdminController::class, 'updateAppointmentStatus'])->name('appointments.status');

// ============================
// User routes
// ============================
Route::middleware(['auth'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        Route::get('/dashboard', [UserController::class, 'index'])->name('dashboard');
        Route::resource('appointments', AppointmentController::class);
    });
