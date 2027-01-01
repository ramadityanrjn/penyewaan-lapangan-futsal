<?php

namespace App\Livewire;

use App\Models\Booking;
use App\Models\Field;
use App\Services\BookingService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('components.layouts.customer')]
class SchedulePage extends Component
{
    #[Url]
    public string $date = '';

    public function mount(): void
    {
        $this->date = $this->date ?: today()->toDateString();
    }

    public function render(BookingService $service)
    {
        Booking::releaseExpired();

        $valid = $this->date >= today()->toDateString()
            && $this->date <= today()->addDays(30)->toDateString();

        $fields = Field::where('is_active', true)
            ->orderBy('id')
            ->get();

        return view('livewire.schedule-page', [
            'fields' => $fields,
            'schedule' => $valid
                ? $fields->mapWithKeys(fn ($f) => [
                    $f->id => $service->schedule($f, $this->date)
                ])->all()
                : [],
        ]);
    }
}
