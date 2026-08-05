<?php

use App\Http\Controllers\InvitationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Invitation Page
Route::get('/', [InvitationController::class, 'show'])->name('invitation');
Route::get('/to/{slug}', [InvitationController::class, 'show'])->name('invitation.slug');

// Admin Authentication
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login']);
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Admin Dashboard & Guest CRM (Protected)
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('/guests', [DashboardController::class, 'storeGuest'])->name('admin.guests.store');
    Route::put('/guests/{guest}', [DashboardController::class, 'updateGuest'])->name('admin.guests.update');
    Route::delete('/guests/{guest}', [DashboardController::class, 'deleteGuest'])->name('admin.guests.delete');
    Route::post('/guests/import', [DashboardController::class, 'importGuests'])->name('admin.guests.import');
    Route::get('/guests/export', [DashboardController::class, 'exportGuests'])->name('admin.guests.export');
    
    // Photo Management
    Route::post('/photos', [DashboardController::class, 'updatePhotos'])->name('admin.photos.update');

    // Wishes Moderation
    Route::put('/wishes/{wish}/toggle', [DashboardController::class, 'toggleWish'])->name('admin.wishes.toggle');
    Route::delete('/wishes/{wish}', [DashboardController::class, 'deleteWish'])->name('admin.wishes.delete');
});
