<?php

namespace App\Livewire;

use App\Livewire\Actions\Logout;
use App\Models\Field;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.landing')]
class LandingPage extends Component
{
    public string $fieldId = '';
    public string $date = '';

    public function mount(): void
    {
        $user = Auth::user();

        if ($user?->isAdmin()) {
            $this->redirect('/admin');
        }

        $this->date = today()->toDateString();
    }

    public function search(): void
    {
        $this->validate([
            'fieldId' => ['nullable', 'exists:fields,id'],
            'date' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:' . today()->addDays(30)->toDateString()],
        ]);

        $this->redirect($this->fieldId
            ? route('booking.create', ['field' => $this->fieldId, 'date' => $this->date])
            : route('schedule', ['date' => $this->date]));
    }

    public function logout(Logout $logout): void
    {
        $logout();
        $this->redirect('/');
    }

    public function render()
    {
        return view('livewire.landing-page', [
            'fields' => Field::where('is_active', true)->orderBy('id')->get(),
        ]);
    }
}
