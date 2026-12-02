<?php

namespace Tests\Feature\Auth;

use App\Livewire\Auth\ConfirmPassword;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\ResetPassword;
use App\Mail\Auth\CodigoAcesso;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword as ResetPasswordNotification;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Livewire\Livewire;
use Tests\TestCase;

class AutenticacaoTest extends TestCase
{
    use DatabaseTransactions;

    private function criarUsuario(string $email = 'autenticacao@example.com'): User
    {
        $usuario = new User();
        $usuario->name = 'Usuário de Teste';
        $usuario->email = $email;
        $usuario->password = 'senha123';
        $usuario->save();

        return $usuario;
    }

    public function test_login_exige_codigo_por_email_e_autentica(): void
    {
        Mail::fake();
        $usuario = $this->criarUsuario();

        $componente = Livewire::test(Login::class)
            ->set('email', $usuario->email)
            ->set('password', 'senha123')
            ->call('autenticar');

        $componente->assertSet('etapa', 'codigo');
        $this->assertGuest();
        Mail::assertSent(CodigoAcesso::class);

        $codigo = null;
        Mail::assertSent(CodigoAcesso::class, function (CodigoAcesso $mail) use (&$codigo) {
            $codigo = $mail->codigo;

            return true;
        });

        $componente->set('codigo', $codigo)->call('validarCodigo');

        $this->assertAuthenticatedAs($usuario);
        $componente->assertRedirect('/admin');
        $this->assertNull($usuario->fresh()->two_factor_code);
    }

    public function test_codigo_invalido_incrementa_tentativas(): void
    {
        Mail::fake();
        $usuario = $this->criarUsuario('invalido@example.com');

        $componente = Livewire::test(Login::class)
            ->set('email', $usuario->email)
            ->set('password', 'senha123')
            ->call('autenticar');

        $codigo = null;
        Mail::assertSent(CodigoAcesso::class, function (CodigoAcesso $mail) use (&$codigo) {
            $codigo = $mail->codigo;

            return true;
        });

        $errado = $codigo === '000000' ? '111111' : '000000';

        $componente->set('codigo', $errado)->call('validarCodigo');

        $componente->assertHasErrors('codigo');
        $this->assertSame(1, $usuario->fresh()->two_factor_attempts);
        $this->assertGuest();
    }

    public function test_reenvio_respeita_intervalo_e_gera_novo_codigo(): void
    {
        Mail::fake();
        $usuario = $this->criarUsuario('reenvio@example.com');

        $componente = Livewire::test(Login::class)
            ->set('email', $usuario->email)
            ->set('password', 'senha123')
            ->call('autenticar');

        $componente->call('reenviarCodigo');
        $componente->assertHasErrors('codigo');
        Mail::assertSent(CodigoAcesso::class, 1);

        $usuario->forceFill(['two_factor_last_sent_at' => now()->subMinutes(2)])->save();
        $componente->call('reenviarCodigo');

        Mail::assertSent(CodigoAcesso::class, 2);
        $componente->assertHasNoErrors();
    }

    public function test_recuperacao_de_senha_envia_link_e_redefine(): void
    {
        Notification::fake();
        $usuario = $this->criarUsuario('recuperacao@example.com');

        Livewire::test(ForgotPassword::class)
            ->set('email', $usuario->email)
            ->call('enviar')
            ->assertSet('enviado', true);

        Notification::assertSentTo($usuario, ResetPasswordNotification::class);

        $token = Password::createToken($usuario);

        Livewire::withQueryParams(['email' => $usuario->email])
            ->test(ResetPassword::class, ['token' => $token])
            ->set('password', 'novaSenha123')
            ->set('password_confirmation', 'novaSenha123')
            ->call('redefinir')
            ->assertRedirect('/login');

        $this->assertTrue(Hash::check('novaSenha123', $usuario->fresh()->password));
    }

    public function test_confirmacao_de_senha(): void
    {
        $usuario = $this->criarUsuario('confirmacao@example.com');

        $this->actingAs($usuario);

        Livewire::test(ConfirmPassword::class)
            ->set('password', 'senha123')
            ->call('confirmar')
            ->assertRedirect('/admin');

        $this->assertNotNull(session('auth.password_confirmed_at'));
    }

    public function test_paginas_de_autenticacao_respondem(): void
    {
        $this->get('/login')->assertOk()->assertSee('Acessar o painel');
        $this->get('/password/reset')->assertOk()->assertSee('Recuperar senha');
        $this->get('/password/reset/token-invalido?email=teste%40example.com')
            ->assertOk()
            ->assertSee('Definir nova senha');
        $this->get('/admin')->assertRedirect('/login');
    }
}
