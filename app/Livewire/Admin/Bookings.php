<?php

namespace App\Livewire\Admin;

use App\Models\Booking;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Url;

#[Layout('components.layouts.admin')]
class Bookings extends Component
{
    #[Url]
    public string $q = '';
    use WithPagination;

    public string $status = '';

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.admin.bookings', [
            'bookings' => Booking::with(['user', 'field'])
                ->when($this->status, fn ($q) => $q->where('status', $this->status))
                ->when($this->q, fn ($query) => $query->where(fn ($sub) => $sub
                ->where('code', 'like', "%{$this->q}%")
                ->orWhere('guest_name', 'like', "%{$this->q}%")
                ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$this->q}%"))))
                ->latest()->paginate(10),
        ]);
    }
}