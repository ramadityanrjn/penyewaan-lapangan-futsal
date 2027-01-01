<?php

namespace App\Livewire\Admin;

use App\Models\Booking;
use App\Models\Field;
use App\Models\FieldMaintenance;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

#[Layout('components.layouts.admin')]
class Maintenances extends Component
{
    public ?int $editingId = null;
    public string $field_id = '';
    public string $starts_at = '';
    public string $ends_at = '';
    public string $reason = '';

    public bool $showModal = false;

    public function openModal(): void
    {
        $this->reset([
            'editingId',
            'field_id',
            'starts_at',
            'ends_at',
            'reason',
        ]);

        $this->resetValidation();

        $this->showModal = true;
    }

    public function clear(): void
    {
        $this->reset([
            'editingId',
            'field_id',
            'starts_at',
            'ends_at',
            'reason',
        ]);

        $this->resetValidation();
        $this->showModal = false;
    }

    public function edit(int $id): void
    {
        $closure = FieldMaintenance::findOrFail($id);
        $this->resetValidation();
        $this->editingId = $closure->id;
        $this->field_id = (string) $closure->field_id;
        $this->starts_at = Carbon::parse($closure->starts_at)->format('Y-m-d\TH:i');
        $this->ends_at = Carbon::parse($closure->ends_at)->format('Y-m-d\TH:i');
        $this->reason = (string) $closure->reason;

        $this->showModal = true;
    }

    public function save(): void
    {
        $data = $this->validate([
            'field_id' => ['required', 'exists:fields,id'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $start = Carbon::parse($data['starts_at']);
        $end = Carbon::parse($data['ends_at']);

        $bentrok = Booking::where('field_id', $data['field_id'])
            ->whereIn('status', ['pending_payment', 'confirmed', 'checked_in', 'awaiting_settlement'])
            ->whereDate('play_date', '>=', $start->toDateString())
            ->whereDate('play_date', '<=', $end->toDateString())
            ->get()
            ->contains(function ($booking) use ($start, $end) {
                $date = Carbon::parse($booking->play_date)->toDateString();

                return Carbon::parse("$date {$booking->start_time}") < $end
                    && Carbon::parse("$date {$booking->end_time}") > $start;
            });

        if ($bentrok) {
            $this->addError('starts_at', 'Ada booking aktif pada waktu tersebut.');
            return;
        }

        $closure = $this->editingId ? FieldMaintenance::findOrFail($this->editingId) : new FieldMaintenance;
        $closure->forceFill([
            'field_id' => $data['field_id'],
            'starts_at' => $start,
            'ends_at' => $end,
            'reason' => $data['reason'],
            'created_by' => $closure->created_by ?? Auth::id(),
        ])->save();

        $this->clear();
        session()->flash('success', 'Jadwal penutupan disimpan.');

        $this->showModal = false;

        // $this->reset([
        //     'editingId',
        //     'field_id',
        //     'starts_at',
        //     'ends_at',
        //     'reason',
        // ]);

        // $this->resetValidation();
    }

    public function delete(int $id): void
    {
        FieldMaintenance::findOrFail($id)->delete();
        $this->clear();
        session()->flash('success', 'Jadwal penutupan dihapus.');
    }

    public function render()
    {
        $fields = Field::orderBy('id')->get();

        return view('livewire.admin.maintenances', [
            'fields' => $fields,
            'names' => $fields->pluck('fields_name', 'id'),
            'closures' => FieldMaintenance::orderByDesc('starts_at')->get(),
        ]);
    }
}