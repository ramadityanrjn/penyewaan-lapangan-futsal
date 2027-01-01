<?php

namespace App\Livewire\Admin;

use App\Models\Payment;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
class Payments extends Component
{
    use WithPagination;

    public string $date = '';
    public string $method = '';
    public string $status = '';

    public function updated(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Payment::query()
            ->when($this->date, fn ($q) => $q->whereDate('created_at', $this->date))
            ->when($this->method, fn ($q) => $q->where('method', $this->method))
            ->when($this->status, fn ($q) => $q->where('status', $this->status));

        return view('livewire.admin.payments', [
            'total' => (clone $query)->where('status', 'paid')->sum('amount'),
            'payments' => $query->with('booking.user')->latest()->paginate(10),
        ]);
    }
}
