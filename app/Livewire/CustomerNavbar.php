<?php

namespace App\Livewire;

use App\Livewire\Actions\Logout;
use Livewire\Component;

class CustomerNavbar extends Component
{
    public function logout(Logout $logout): void
    {
        $logout();
        $this->redirect('/');
    }

    public function render()
    {
        return view('livewire.customer-navbar');
    }
}
