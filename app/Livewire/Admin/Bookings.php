<?php

namespace App\Livewire\Admin;

use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use App\Services\CancellationService;

#[Layout('components.layouts.admin')]
class Bookings extends Component
{
    #[Url]
    public string $q = '';
    use WithPagination;

    public string $status = '';
    public bool $todayOnly = false;
    public ?int $payingId = null;
    public string $method = 'cash';

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    public function updated($property): void
    {
        if (in_array($property, ['status', 'todayOnly'])) {
            $this->resetPage();
        }
    }

    public function checkIn(int $id): void
    {
        $booking = Booking::findOrFail($id);
        $end = $booking->play_date->copy()->setTimeFromTimeString($booking->end_time);

        if ($booking->status !== 'confirmed' || ! $booking->play_date->isToday() || now()->gte($end)) {
            session()->flash('error', 'Check in hanya untuk booking terkonfirmasi pada jam main hari ini.');
            return;
        }

        $booking->update(['status' => 'checked_in', 'checked_in_at' => now()]);
        session()->flash('success', "Check in {$booking->code} berhasil.");
    }

    public function choose(int $id): void
    {
        $this->payingId = $id;
        $this->method = 'cash';
    }

    public function settle(): void
    {
        $this->validate(['method' => ['required', 'in:cash,qris,transfer']]);

        DB::transaction(function () {
            $booking = Booking::lockForUpdate()->findOrFail($this->payingId);
            $amount = $booking->remaining();

            if ($amount === 0 || ! in_array($booking->status, ['confirmed', 'checked_in', 'awaiting_settlement'])) {
                session()->flash('error', 'Booking ini tidak bisa dilunasi.');
                return;
            }

            $booking->payments()->create([
                'type' => 'settlement',
                'method' => $this->method,
                'amount' => $amount,
                'status' => 'paid',
                'paid_at' => now(),
                'received_by' => Auth::id(),
            ]);

            if ($booking->status === 'awaiting_settlement') {
                $booking->update(['status' => 'completed']);
            }

            session()->flash('success', "Pelunasan {$booking->code} dicatat.");
        });

        $this->payingId = null;
    }

    public function cancel(int $id, bool $byVenue, CancellationService $service): void
    {
        $service->cancel($id, $byVenue);
        session()->flash('success', 'Booking dibatalkan.');
    }

    public function noShow(int $id, CancellationService $service): void
    {
        $service->noShow($id);
        session()->flash('success', 'Booking ditandai tidak hadir.');
    }

    public function render()
    {
        Booking::releaseExpired();
        Booking::closeFinished();

        return view('livewire.admin.bookings', [
            'bookings' => Booking::with(['user', 'field'])
                ->withSum(['payments as paid_total' => fn ($q) => $q->where('status', 'paid')], 'amount')
                ->when($this->status, fn ($q) => $q->where('status', $this->status))
                ->when($this->todayOnly, fn ($q) => $q->whereDate('play_date', today()))
                ->when($this->q, fn ($query) => $query->where(fn ($sub) => $sub
                    ->where('code', 'like', "%{$this->q}%")
                    ->orWhere('guest_name', 'like', "%{$this->q}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$this->q}%"))))
                ->orderByDesc('play_date')->orderBy('start_time')
                ->paginate(10),
            'paying' => $this->payingId ? Booking::find($this->payingId) : null,
        ]);
    }
}