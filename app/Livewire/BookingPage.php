<?php

namespace App\Livewire;

use App\Models\Field;
use App\Services\BookingService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.customer')]
class BookingPage extends Component
{
    public string $fieldId = '';
    public string $date = '';
    public array $hours = [];
    public string $paymentOption = 'dp';

    public function mount(?string $field = null): void
    {
        // tanpa pilihan: pakai lapangan pertama
        $selected = $field
            ? Field::where('is_active', true)->findOrFail($field)
            : Field::where('is_active', true)->orderBy('id')->firstOrFail();

        $this->fieldId = (string) $selected->id;

        $date = request()->query('date');
        $hour = request()->query('hour');
        $this->date = is_string($date) ? $date : today()->toDateString();
        $this->hours = is_numeric($hour) ? [(string) $hour] : [];
    }

    public function updatedFieldId(): void
    {
        $this->reset('hours');
    }

    public function updatedDate(): void
    {
        $this->reset('hours');
    }

    public function book(BookingService $service): void
    {
        $this->validate([
            'fieldId' => ['required', 'exists:fields,id'],
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today', 'before_or_equal:' . today()->addDays(30)->toDateString()],
            'hours' => ['required', 'array', 'max:3'],
            'paymentOption' => ['required', 'in:dp,full'],
        ], ['hours.required' => 'Pilih minimal satu jam.']);

        $field = Field::where('is_active', true)->findOrFail($this->fieldId);

        $service->create(Auth::user(), $field, $this->date, $this->hours, $this->paymentOption);

        session()->flash('success', 'Booking dibuat. Segera selesaikan pembayaran.');
        $this->redirect(route('bookings.index'));
    }

    public function render(BookingService $service)
    {
        $field = Field::where('is_active', true)->findOrFail($this->fieldId);
        $valid = $this->date >= today()->toDateString() && $this->date <= today()->addDays(30)->toDateString();

        return view('livewire.booking-page', [
            'field' => $field,
            'fields' => Field::where('is_active', true)->orderBy('id')->get(),
            'schedule' => $valid ? $service->schedule($field, $this->date) : [],
        ]);
    }
}