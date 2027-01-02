<?php

namespace App\Livewire;

use App\Models\Booking;
use App\Services\MidtransService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Services\CancellationService;

#[Layout('components.layouts.customer')]
class BookingHistory extends Component
{
    public function pay(int $id, MidtransService $midtrans): void
    {
        $booking = Booking::where('user_id', Auth::id())->findOrFail($id);

        $this->redirect($midtrans->checkoutUrl($booking));
    }
    public array $bank = [];

    public function cancel(int $id, CancellationService $service): void
    {
        Booking::where('user_id', Auth::id())->findOrFail($id);
        $service->cancel($id);
        session()->flash('success', 'Booking dibatalkan.');
    }

    public function saveBank(int $id): void
    {
        $data = $this->validate([
            "bank.$id.bank_name" => ['required', 'string', 'max:50'],
            "bank.$id.account_number" => ['required', 'digits_between:5,20'],
            "bank.$id.account_holder" => ['required', 'string', 'max:100'],
        ], ['required' => 'Wajib diisi.', 'digits_between' => 'Nomor rekening berupa 5 sampai 20 angka.']);

        $booking = Booking::where('user_id', Auth::id())->findOrFail($id);
        $booking->refund()->where('status', 'pending')->first()?->update($data['bank'][$id]);

        unset($this->bank[$id]);
        session()->flash('success', 'Rekening refund disimpan.');
    }

    public function render()
    {
        Booking::releaseExpired();

        return view('livewire.booking-history', [
            'bookings' => Booking::with(['field', 'refund'])
                ->withSum(['payments as paid_total' => fn ($q) => $q->where('status', 'paid')], 'amount')
                ->where('user_id', Auth::id())
                ->latest()
                ->get(),
        ]);
    }
}
