<?php

namespace App\Livewire\Auth;

use App\Mail\Auth\CodigoAcesso;
use App\Models\Configuracoes;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('auth.layouts.app')]
class Login extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    public string $etapa = 'credenciais';

    public string $codigo = '';

    public string $mensagem = '';

    public int $segundosReenvio = 0;

    public function mount(): void
    {
        if ($this->sessaoPendenteValida()) {
            $this->etapa = 'codigo';
            $this->email = (string) session('auth.2fa.email', '');
            $this->segundosReenvio = $this->segundosParaReenvio();

            return;
        }

        session()->forget(['auth.2fa.user_id', 'auth.2fa.email', 'auth.2fa.remember']);
    }

    /**
     * @return array<string, array<int, string>>
     */
    protected function rules(): array
    {
        if ($this->etapa === 'codigo') {
            return [
                'codigo' => ['required', 'digits:6'],
            ];
        }

        return [
            'email' => ['required', 'string', 'email', 'max:191'],
            'password' => ['required', 'string'],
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
            'codigo' => 'código',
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
            'password.required' => 'Informe sua senha.',
            'codigo.required' => 'Informe o código recebido por e-mail.',
            'codigo.digits' => 'O código deve ter exatamente 6 dígitos.',
        ];
    }

    public function autenticar()
    {
        if (Auth::check()) {
            return redirect()->intended(RouteServiceProvider::HOME);
        }

        if ($this->etapa !== 'credenciais') {
            return null;
        }

        $this->email = trim($this->email);

        $this->validate();

        $chave = $this->chaveTentativas();

        if (RateLimiter::tooManyAttempts($chave, 5)) {
            $this->addError('email', 'Muitas tentativas. Tente novamente em ' . RateLimiter::availableIn($chave) . ' segundos.');

            return null;
        }

        $usuario = User::where('email', $this->email)->first();

        if (! $usuario || ! Hash::check($this->password, $usuario->password)) {
            RateLimiter::hit($chave, 60);
            $this->addError('email', 'E-mail ou senha inválidos.');

            return null;
        }

        RateLimiter::clear($chave);

        if (! config('auth.two_factor.enabled', true)) {
            return $this->finalizarLogin($usuario);
        }

        if (! $this->enviarCodigo($usuario)) {
            return null;
        }

        $this->etapa = 'codigo';
        $this->password = '';
        $this->mensagem = 'Enviamos um código de 6 dígitos para ' . $usuario->email . '.';
        $this->segundosReenvio = $this->segundosParaReenvio();

        return null;
    }

    public function validarCodigo()
    {
        if (Auth::check()) {
            return redirect()->intended(RouteServiceProvider::HOME);
        }

        if ($this->etapa !== 'codigo') {
            return null;
        }

        $this->validate();

        $usuario = $this->usuarioPendente();

        if (! $usuario || ! $usuario->two_factor_code || ! $usuario->two_factor_expires_at) {
            $this->cancelarCodigo();
            $this->addError('codigo', 'Sua verificação expirou. Faça login novamente.');

            return null;
        }

        if (now()->greaterThan($usuario->two_factor_expires_at)) {
            $this->limparCodigo($usuario);
            $this->addError('codigo', 'O código expirou. Solicite um novo código.');

            return null;
        }

        if ($usuario->two_factor_attempts >= (int) config('auth.two_factor.max_attempts', 5)) {
            $this->addError('codigo', 'Muitas tentativas inválidas. Solicite um novo código.');

            return null;
        }

        if (! Hash::check($this->codigo, $usuario->two_factor_code)) {
            $usuario->increment('two_factor_attempts');
            $this->addError('codigo', 'Código inválido. Verifique e tente novamente.');

            return null;
        }

        return $this->finalizarLogin($usuario);
    }

    public function reenviarCodigo()
    {
        if ($this->etapa !== 'codigo') {
            return null;
        }

        $usuario = $this->usuarioPendente();

        if (! $usuario) {
            $this->cancelarCodigo();
            $this->addError('codigo', 'Sua verificação expirou. Faça login novamente.');

            return null;
        }

        $segundos = $this->segundosParaReenvio();

        if ($segundos > 0) {
            $this->addError('codigo', 'Aguarde ' . $segundos . ' segundos para reenviar o código.');

            return null;
        }

        if (! $this->enviarCodigo($usuario)) {
            return null;
        }

        $this->resetErrorBag('codigo');
        $this->codigo = '';
        $this->mensagem = 'Um novo código foi enviado para ' . $usuario->email . '.';
        $this->segundosReenvio = $this->segundosParaReenvio();

        return null;
    }

    public function atualizarContador(): void
    {
        $this->segundosReenvio = $this->segundosParaReenvio();
    }

    public function cancelarCodigo(): void
    {
        $usuario = $this->usuarioPendente();

        if ($usuario) {
            $this->limparCodigo($usuario);
        }

        session()->forget(['auth.2fa.user_id', 'auth.2fa.email', 'auth.2fa.remember']);

        $this->reset(['password', 'codigo', 'mensagem', 'segundosReenvio']);
        $this->etapa = 'credenciais';
        $this->resetErrorBag();
    }

    protected function enviarCodigo(User $usuario): bool
    {
        $codigo = (string) random_int(100000, 999999);
        $validade = (int) config('auth.two_factor.expire', 10);

        $usuario->forceFill([
            'two_factor_code' => Hash::make($codigo),
            'two_factor_expires_at' => now()->addMinutes($validade),
            'two_factor_attempts' => 0,
            'two_factor_last_sent_at' => now(),
        ])->save();

        $site = Configuracoes::find(1)?->nomedosite ?? config('app.name');

        try {
            Mail::to($usuario->email)->send(new CodigoAcesso($usuario, $codigo, $validade, $site));
        } catch (\Throwable $e) {
            $usuario->forceFill([
                'two_factor_code' => null,
                'two_factor_expires_at' => null,
                'two_factor_attempts' => 0,
            ])->save();

            $this->addError('email', 'Não foi possível enviar o código de acesso. Verifique o e-mail e tente novamente.');

            return false;
        }

        session([
            'auth.2fa.user_id' => $usuario->id,
            'auth.2fa.email' => $usuario->email,
            'auth.2fa.remember' => $this->remember,
        ]);

        return true;
    }

    protected function finalizarLogin(User $usuario)
    {
        $remember = (bool) session('auth.2fa.remember', $this->remember);

        $this->limparCodigo($usuario);

        Auth::login($usuario, $remember);
        session()->regenerate();

        $usuario->forceFill([
            'last_login_at' => now(),
            'last_login_ip' => request()->ip(),
        ])->save();

        session()->forget(['auth.2fa.user_id', 'auth.2fa.email', 'auth.2fa.remember']);

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    protected function limparCodigo(User $usuario): void
    {
        $usuario->forceFill([
            'two_factor_code' => null,
            'two_factor_expires_at' => null,
            'two_factor_attempts' => 0,
        ])->save();
    }

    protected function usuarioPendente(): ?User
    {
        $id = session('auth.2fa.user_id');

        return $id ? User::find($id) : null;
    }

    protected function sessaoPendenteValida(): bool
    {
        $usuario = $this->usuarioPendente();

        return $usuario
            && $usuario->two_factor_code
            && $usuario->two_factor_expires_at
            && now()->lessThanOrEqualTo($usuario->two_factor_expires_at);
    }

    protected function segundosParaReenvio(): int
    {
        $usuario = $this->usuarioPendente();

        if (! $usuario || ! $usuario->two_factor_last_sent_at) {
            return 0;
        }

        $liberadoEm = $usuario->two_factor_last_sent_at->copy()->addSeconds((int) config('auth.two_factor.resend', 60));

        return max(0, (int) now()->diffInSeconds($liberadoEm, false));
    }

    protected function chaveTentativas(): string
    {
        return 'login:' . Str::lower($this->email) . '|' . request()->ip();
    }

    public function render()
    {
        return view('livewire.auth.login', [
            'validadeMinutos' => (int) config('auth.two_factor.expire', 10),
        ]);
    }
}
