<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MovieController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'check.active'])->name('dashboard');

Route::middleware(['auth', 'check.active'])->group(function () {
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    
    // Admin user management routes
    Route::middleware('admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::patch('/users/{user}/toggle-active', [UserController::class, 'toggleActive'])
            ->name('users.toggle-active');
    });
    
    
    // Password management routes (accessible by users for their own account or admin for any account)
    Route::get('/users/{user}/change-password', [UserController::class, 'showChangePassword'])
        ->name('users.change-password');
    Route::patch('/users/{user}/update-password', [UserController::class, 'updatePassword'])
        ->name('users.update-password');
    
    
    // Movie routes
    Route::resource('movies', MovieController::class);
    
});

require __DIR__.'/auth.php';
