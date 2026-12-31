<?php

namespace App\Livewire\Admin;

use App\Livewire\Actions\Logout;
use Livewire\Component;

class Navbar extends Component
{
    public function logout(Logout $logout): void
    {
        $logout();
        $this->redirect('/');
    }

    public function render()
    {
        return view('livewire.admin.navbar');
    }
}
