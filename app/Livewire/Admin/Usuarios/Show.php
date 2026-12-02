<?php

namespace App\Livewire\Admin\Usuarios;

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('admin.layouts.app')]
class Show extends Component
{
    public ?int $usuarioId = null;

    public function mount(?string $id = null): void
    {
        $this->usuarioId = $id ? (int) $id : null;

        abort_if(empty(User::find($this->usuarioId)), 404);
    }

    public function render()
    {
        $usuario = User::find($this->usuarioId);

        return view('livewire.admin.usuarios.show', [
            'usuario' => $usuario,
        ]);
    }
}
