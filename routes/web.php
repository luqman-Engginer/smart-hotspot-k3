<?php

use App\Http\Controllers\HotspotController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [HotspotController::class, 'dashboard'])->name('dashboard');

    // Monitoring Active Users
    Route::get('/active-users', [HotspotController::class, 'activeUsers'])->name('active');
    Route::delete('/active-users/{id}', [HotspotController::class, 'kickUser'])->name('active.kick');

    // CRUD User Management & Durasi
    Route::get('/users', [HotspotController::class, 'users'])->name('users');
    Route::post('/users', [HotspotController::class, 'storeUser'])->name('users.store');
    Route::put('/users/{id}', [HotspotController::class, 'updateUser'])->name('users.update');
    Route::patch('/users/{id}/toggle', [HotspotController::class, 'toggleUser'])->name('users.toggle');
    Route::delete('/users/{id}', [HotspotController::class, 'destroyUser'])->name('users.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', fn() => redirect()->route('admin.dashboard'))->name('dashboard');
    Route::get('/profile', fn() => redirect()->route('admin.dashboard'))->name('profile.edit');
});

require __DIR__.'/auth.php';
