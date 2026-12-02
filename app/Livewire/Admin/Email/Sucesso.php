<?php

namespace App\Livewire\Admin\Email;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('admin.layouts.app')]
class Sucesso extends Component
{
    public function render()
    {
        return view('livewire.admin.email.sucesso');
    }
}
