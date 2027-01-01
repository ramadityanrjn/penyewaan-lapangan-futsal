<?php

namespace App\Livewire\Admin;

use App\Models\Booking;
use App\Models\Field;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;

#[Layout('components.layouts.admin')]
class Fields extends Component
{
    use WithFileUploads;   // di dalam class

    public ?int $editingId = null;
    public string $fields_name = '';
    public string $type = 'synthetic_grass';
    public $price_per_hour = '';
    public bool $is_active = true;
    public $photo = null;
    public string $description = '';

    public bool $showModal = false;

    public function openCreate(): void
    {
        $this->clear();
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->clear();
    }

    public function edit(int $id): void
    {
        $field = Field::findOrFail($id);

        $this->resetValidation();

        $this->editingId = $field->id;
        $this->fields_name = $field->fields_name;
        $this->description = $field->description ?? '';
        $this->type = $field->type;
        $this->price_per_hour = $field->price_per_hour;
        $this->is_active = (bool) $field->is_active;
        $this->photo = null;

        $this->showModal = true;
    }

    public function save(): void
    {
        $data = $this->validate([
            'fields_name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'type' => ['required', 'in:vinyl,synthetic_grass'],
            'price_per_hour' => ['required', 'integer', 'min:1000'],
            'is_active' => ['boolean'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $field = $this->editingId
            ? Field::findOrFail($this->editingId)
            : new Field;

        unset($data['photo']);

        if ($this->photo) {
            if ($field->photo) {
                Storage::disk('public')->delete($field->photo);
            }

            $data['photo'] = $this->photo->store('fields', 'public');
        }

        $field->forceFill($data)->save();

        $this->clear();

        session()->flash('success', 'Data lapangan berhasil disimpan.');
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
