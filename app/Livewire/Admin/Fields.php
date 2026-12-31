<?php

namespace App\Livewire\Admin;

use App\Models\Booking;
use App\Models\Field;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class Fields extends Component
{
    public ?int $editingId = null;
    public string $name = '';
    public string $surface_type = 'synthetic_grass';
    public $price_per_hour = '';
    public bool $is_active = true;

    public function edit(int $id): void
    {
        $field = Field::findOrFail($id);
        $this->resetValidation();
        $this->editingId = $field->id;
        $this->name = $field->name;
        $this->surface_type = $field->surface_type;
        $this->price_per_hour = (int) $field->price_per_hour;
        $this->is_active = (bool) $field->is_active;
    }

    public function save(): void
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'max:100'],
            'surface_type' => ['required', 'in:vinyl,synthetic_grass'],
            'price_per_hour' => ['required', 'integer', 'min:1000'],
            'is_active' => ['boolean'],
        ]);

        $field = $this->editingId ? Field::findOrFail($this->editingId) : new Field;
        $field->forceFill($data)->save();

        $this->clear();
        session()->flash('success', 'Data lapangan disimpan.');
    }

    public function delete(int $id): void
    {
        if (Booking::where('field_id', $id)->exists()) {
            session()->flash('error', 'Lapangan punya riwayat booking. Nonaktifkan saja.');
            return;
        }

        Field::findOrFail($id)->delete();
        $this->clear();
        session()->flash('success', 'Lapangan dihapus.');
    }

    public function clear(): void
    {
        $this->reset();
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.fields', ['fields' => Field::orderBy('id')->get()]);
    }
}
