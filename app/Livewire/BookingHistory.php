<?php

namespace App\Livewire;

use App\Models\Booking;
use App\Services\MidtransService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.customer')]
class BookingHistory extends Component
{
    public function pay(int $id, MidtransService $midtrans): void
    {
        $booking = Booking::where('user_id', Auth::id())->findOrFail($id);

        $this->redirect($midtrans->checkoutUrl($booking));
    }

    public function render()
    {
        Booking::releaseExpired();

        return view('livewire.booking-history', [
            'bookings' => Booking::with('field')
                ->withSum(['payments as paid_total' => fn ($q) => $q->where('status', 'paid')], 'amount')
                ->where('user_id', Auth::id())
                ->latest()
                ->get(),
        ]);
    }
}
