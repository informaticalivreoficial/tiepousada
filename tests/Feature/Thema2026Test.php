<?php

namespace Tests\Feature;

use App\Livewire\Site\AvaliacaoForm;
use App\Livewire\Site\BuscaDisponibilidade;
use App\Livewire\Site\ContatoForm;
use App\Livewire\Site\ReservaForm;
use App\Mail\Admin\AvaliacaoCriada;
use App\Mail\Web\Atendimento;
use App\Mail\Web\ReservaSend;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class Thema2026Test extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        DB::beginTransaction();
    }

    protected function tearDown(): void
    {
        DB::rollBack();
        parent::tearDown();
    }

    public function test_componentes_renderizam(): void
    {
        Livewire::test(BuscaDisponibilidade::class)->assertStatus(200);
        Livewire::test(ContatoForm::class)->assertSee('Seu nome');
        Livewire::test(AvaliacaoForm::class)->assertSee('Limpeza');
        Livewire::test(ReservaForm::class)->assertSee('Seu nome');
    }

    public function test_busca_redireciona_para_reserva(): void
    {
        $checkin = now()->addDays(5)->format('d/m/Y');
        $checkout = now()->addDays(10)->format('d/m/Y');

        Livewire::test(BuscaDisponibilidade::class)
            ->set('checkin', $checkin)
            ->set('checkout', $checkout)
            ->set('adultos', '2')
            ->set('criancas', '0')
            ->call('buscar')
            ->assertRedirect(route('web.reservar', [
                'checkini' => $checkin,
                'checkouti' => $checkout,
                'adultos' => '2',
                'cri_0_5' => '0',
            ]));
    }

    public function test_contato_valida_campos(): void
    {
        Livewire::test(ContatoForm::class)
            ->call('enviar')
            ->assertHasErrors(['nome', 'email', 'mensagem']);
    }

    public function test_contato_envia_email(): void
    {
        Mail::fake();

        Livewire::test(ContatoForm::class)
            ->set('nome', 'Visitante Tema')
            ->set('email', 'visitante-tema-2026@example.com')
            ->set('telefone', '21988887777')
            ->set('mensagem', 'Gostaria de mais informações.')
            ->call('enviar')
            ->assertHasNoErrors()
            ->assertSee('enviada com sucesso');

        Mail::assertSent(Atendimento::class);
    }

    public function test_avaliacao_envia_email(): void
    {
        Mail::fake();

        Livewire::test(AvaliacaoForm::class)
            ->set('nome', 'Hóspede Tema')
            ->set('email', 'hospede-tema-2026@example.com')
            ->set('checkout', now()->subDay()->format('d/m/Y'))
            ->set('questao_1', '4')
            ->set('questao_2', '3')
            ->set('questao_3', '4')
            ->set('questao_4', '4')
            ->set('questao_5', '3')
            ->set('questao_6', '4')
            ->set('questao_7', '1')
            ->set('questao_8', '1')
            ->set('questao_9', '1')
            ->set('questao_10', '1')
            ->set('questao_11', 'Website do Hotel')
            ->set('content', 'Ótima estadia.')
            ->call('enviar')
            ->assertHasNoErrors()
            ->assertSee('avaliação foi enviada');

        Mail::assertSent(AvaliacaoCriada::class);
    }

    public function test_rotas_geram_https_quando_proxy_informa_https(): void
    {
        \App\Models\Configuracoes::where('id', 1)->update(['template' => 'default']);

        $resposta = $this->withHeaders(['X-Forwarded-Proto' => 'https'])
            ->get('/atendimento');

        $resposta->assertOk();
        $this->assertMatchesRegularExpression('/https:\/\/[^"\' ]*sendEmail/', $resposta->getContent());
        $this->assertDoesNotMatchRegularExpression('/http:\/\/[^"\' ]*sendEmail/', $resposta->getContent());
    }

    public function test_rodape_renderiza_sem_html_escapado(): void
    {
        \App\Models\Configuracoes::where('id', 1)->update(['template' => 'thema-2026']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Navegação')
            ->assertDontSee('&lt;p&gt;', false);
    }

    public function test_tema_invalido_cai_para_default(): void
    {
        \App\Models\Configuracoes::where('id', 1)->update(['template' => 'Tema-2024']);

        $this->get('/')->assertOk();
    }

    public function test_reserva_cria_registro_e_envia_email(): void
    {
        Mail::fake();

        $checkin = now()->addDays(5)->format('d/m/Y');
        $checkout = now()->addDays(10)->format('d/m/Y');
        $email = 'cliente-tema-2026-' . uniqid() . '@example.com';

        Livewire::test(ReservaForm::class)
            ->set('nome', 'Cliente Teste Tema')
            ->set('email', $email)
            ->set('telefone', '21999999999')
            ->set('checkin', $checkin)
            ->set('checkout', $checkout)
            ->set('adultos', '2')
            ->set('criancas', '1')
            ->set('mensagem', 'Teste do tema 2026')
            ->call('enviar')
            ->assertHasNoErrors();

        Mail::assertSent(ReservaSend::class);
        $this->assertDatabaseHas('users', ['email' => $email]);
        $this->assertDatabaseHas('reservas', ['adultos' => 2, 'criancas_0_5' => 1]);
    }
}
