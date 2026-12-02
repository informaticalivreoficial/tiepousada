<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('auth.layouts.app')]
class ForgotPassword extends Component
{
    public string $email = '';

    public string $mensagem = '';

    public bool $enviado = false;

    /**
     * @return array<string, array<int, string>>
     */
    protected function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email', 'max:191'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'email' => 'e-mail',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'email.required' => 'Informe seu e-mail.',
            'email.email' => 'Informe um e-mail válido.',
        ];
    }

    public function enviar()
    {
        $this->validate();

        $status = Password::sendResetLink(['email' => $this->email]);

        if ($status === Password::RESET_LINK_SENT) {
            $this->enviado = true;
            $this->mensagem = 'Se este e-mail estiver cadastrado, enviaremos o link de redefinição em instantes.';
            $this->email = '';

            return null;
        }

        if ($status === Password::RESET_THROTTLED) {
            $this->addError('email', 'Aguarde alguns instantes antes de solicitar outro link.');

            return null;
        }

        $this->addError('email', 'Não encontramos um usuário com esse e-mail.');

        return null;
    }

    public function render()
    {
        return view('livewire.auth.forgot-password');
    }
}
