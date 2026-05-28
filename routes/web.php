<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin() ? redirect()->route('admin.users.index') : redirect()->route('profile.show');
    }
    return redirect()->route('login');
});

// Ruta para dashboard (requerida por Breeze)
Route::get('/dashboard', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin() ? redirect()->route('admin.users.index') : redirect()->route('profile.show');
    }
    return redirect()->route('login');
})->name('dashboard');

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');

    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });
});