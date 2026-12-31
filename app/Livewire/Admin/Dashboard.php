<?php

namespace App\Livewire\Admin;

use App\Models\Booking;
use App\Models\Payment;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.admin.dashboard', [
            'total' => Booking::whereDate('play_date', today())
                ->whereIn('status', ['confirmed', 'checked_in', 'awaiting_settlement', 'completed'])->count(),
            'pending' => Booking::where('status', 'pending_payment')->count(),
            'income' => Payment::where('status', 'paid')->whereDate('paid_at', today())->sum('amount'),
        ]);
    }
}
