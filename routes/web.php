<?php

use App\Livewire\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', \App\Livewire\LandingPage::class)->name('home');
Route::get('/jadwal', \App\Livewire\SchedulePage::class)->name('schedule');

Route::view('profile', 'profile')->middleware('auth')->name('profile');

Route::get('dashboard', function (Request $request) {
    return redirect($request->user()->isAdmin() ? '/admin' : '/');
})->middleware('auth')->name('dashboard');

Route::middleware(['auth', 'role:customer'])->group(function () {
    // Route::get('/profile', \App\Livewire\BookingHistory::class)->name('profile');
    Route::get('/booking/{field?}', \App\Livewire\BookingPage::class)->name('booking.create');
    Route::get('/riwayat', \App\Livewire\BookingHistory::class)->name('bookings.index');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\Dashboard::class)->name('dashboard');
    Route::get('/lapangan', Admin\Fields::class)->name('fields');
    Route::get('/penutupan', Admin\Maintenances::class)->name('closures');
    Route::get('/pengguna', Admin\Users::class)->name('users');
    Route::get('/booking', Admin\Bookings::class)->name('bookings');
    Route::get('/pembayaran', Admin\Payments::class)->name('payments');
    Route::get('/refund', Admin\Refunds::class)->name('refunds');
    Route::get('/laporan', Admin\Reports::class)->name('reports');
});

Route::post('/midtrans/notification', [\App\Http\Controllers\MidtransController::class, 'notification']);

require __DIR__.'/auth.php';