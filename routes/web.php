<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Livewire\Admin;

Route::view('/', 'welcome');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::view('sewafutsal', 'welcome')
    ->middleware(['auth', 'verified', 'role:customer'])
    ->name('sewafutsal');
    
Route::middleware(['auth', 'verified', 'role:customer'])->group(function () {
    // route pelanggan
});

Route::get('dashboard', function (Request $request) {
    return redirect($request->user()->isAdmin() ? '/admin' : '/');
})->middleware('auth')->name('dashboard');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\Dashboard::class)->name('dashboard');
    Route::get('/lapangan', Admin\Fields::class)->name('fields');
    Route::get('/penutupan', Admin\Maintenances::class)->name('closures');
    Route::get('/pengguna', Admin\Users::class)->name('users');
    Route::get('/booking', Admin\Bookings::class)->name('bookings');
});

require __DIR__.'/auth.php';
