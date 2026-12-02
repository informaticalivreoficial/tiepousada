<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('auth.layouts.app')]
class ResetPassword extends Component
{
    public string $token = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function mount(string $token): void
    {
        $this->token = $token;
        $this->email = (string) request()->query('email', '');
    }

    /**
     * @return array<string, array<int, string>>
     */
    protected function rules(): array
    {
        return [
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email', 'max:191'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'email' => 'e-mail',
            'password' => 'senha',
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
            'password.required' => 'Informe a nova senha.',
            'password.min' => 'A nova senha deve ter pelo menos 8 caracteres.',
            'password.confirmed' => 'A confirmação da senha não confere.',
        ];
    }

    public function redefinir()
    {
        $this->validate();

        $status = Password::reset([
            'token' => $this->token,
            'email' => $this->email,
            'password' => $this->password,
            'password_confirmation' => $this->password_confirmation,
        ], function (User $usuario, string $senha) {
            // O mutator do model aplica o hash e grava a versão legível em "senha".
            $usuario->password = $senha;
            $usuario->setRememberToken(Str::random(60));

            $usuario->forceFill([
                'two_factor_code' => null,
                'two_factor_expires_at' => null,
                'two_factor_attempts' => 0,
            ])->save();
        });

        if ($status === Password::PASSWORD_RESET) {
            session()->flash('message', 'Senha redefinida com sucesso! Faça login com a nova senha.');
            session()->flash('color', 'success');

            return redirect()->route('login');
        }

        $this->addError('email', match ($status) {
            Password::INVALID_TOKEN => 'Este link de redefinição é inválido ou expirou. Solicite um novo link.',
            Password::INVALID_USER => 'Não encontramos um usuário com esse e-mail.',
            Password::RESET_THROTTLED => 'Aguarde alguns instantes antes de tentar novamente.',
            default => 'Não foi possível redefinir a senha. Tente novamente.',
        });

        return null;
    }

    public function render()
    {
        return view('livewire.auth.reset-password');
    }
}
