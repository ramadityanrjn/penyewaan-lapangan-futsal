<?php

namespace App\Livewire\Admin;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

#[Layout('components.layouts.admin')]
class Users extends Component
{
    use WithPagination;

    public ?int $editingId = null;
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $role = 'customer';
    public string $password = '';

    public function edit(int $id): void
    {
        $user = User::findOrFail($id);
        $this->resetValidation();
        $this->editingId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = (string) $user->phone;
        $this->role = $user->role;
        $this->password = '';
    }

    public function save(): void
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($this->editingId)],
            'phone' => ['required', 'string', 'max:20'],
            'role' => ['required', 'in:customer,admin'],
            'password' => [$this->editingId ? 'nullable' : 'required', 'min:8'],
        ]);

        if ($this->editingId === Auth::id() && $data['role'] !== 'admin') {
            $this->addError('role', 'Peran akunmu sendiri tidak bisa diubah.');
            return;
        }

        if (blank($data['password'])) {
            unset($data['password']);
        }

        $user = $this->editingId ? User::findOrFail($this->editingId) : new User;
        $user->forceFill($data);
        $user->email_verified_at ??= now();
        $user->save();

        $this->clear();
        session()->flash('success', 'Data pengguna disimpan.');
    }

    public function delete(int $id): void
    {
        if ($id === Auth::id() || Booking::where('user_id', $id)->exists()) {
            session()->flash('error', 'Akun sendiri atau akun yang punya booking tidak bisa dihapus.');
            return;
        }

        User::findOrFail($id)->delete();
        $this->clear();
        session()->flash('success', 'Pengguna dihapus.');
    }

    public function clear(): void
    {
        $this->reset();
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.users', ['users' => User::orderBy('name')->paginate(10)]);
    }
}