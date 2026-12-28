<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::view('sewafutsal', 'welcome')
    ->middleware(['auth', 'verified', 'role:customer'])
    ->name('sewafutsal');
    
Route::middleware(['auth', 'verified', 'role:customer'])->group(function () {
    // route pelanggan
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    // check in, pelunasan, jadwal, refund, lapangan, dan laporan
});

require __DIR__.'/auth.php';
