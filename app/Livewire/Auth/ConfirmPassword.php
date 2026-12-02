<?php

namespace App\Livewire\Auth;

use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('auth.layouts.app')]
class ConfirmPassword extends Component
{
    public string $password = '';

    /**
     * @return array<string, array<int, string>>
     */
    protected function rules(): array
    {
        return [
            'password' => ['required', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'password' => 'senha',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'password.required' => 'Informe sua senha para continuar.',
        ];
    }

    public function confirmar()
    {
        $this->validate();

        $usuario = auth()->user();

        if (! $usuario || ! Hash::check($this->password, $usuario->password)) {
            $this->addError('password', 'Senha incorreta.');

            return null;
        }

        session(['auth.password_confirmed_at' => time()]);

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    public function render()
    {
        return view('livewire.auth.confirm-password');
    }
}
