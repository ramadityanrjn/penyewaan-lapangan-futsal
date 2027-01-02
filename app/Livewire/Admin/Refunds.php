<?php

namespace App\Livewire\Admin;

use App\Models\Refund;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
class Refunds extends Component
{
    use WithPagination;

    public string $status = 'pending';

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    public function process(int $id): void
    {
        $refund = Refund::with('booking')->where('status', 'pending')->findOrFail($id);

        if ($refund->booking->user_id && ! $refund->account_number) {
            session()->flash('error', 'Customer belum mengisi rekening.');
            return;
        }

        $refund->update(['status' => 'processed', 'processed_by' => Auth::id(), 'processed_at' => now()]);
        session()->flash('success', 'Refund ditandai sudah ditransfer.');
    }

    public function render()
    {
        return view('livewire.admin.refunds', [
            'refunds' => Refund::with('booking.user')
                ->when($this->status, fn ($q) => $q->where('status', $this->status))
                ->latest()->paginate(10),
        ]);
    }
}