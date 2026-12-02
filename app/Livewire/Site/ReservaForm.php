<?php

namespace App\Livewire\Site;

use App\Mail\Web\ReservaSend;
use App\Models\Reservas;
use App\Models\User;
use App\Services\ConfigService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Livewire\Component;

class ReservaForm extends Component
{
    public string $nome = '';

    public string $email = '';

    public string $telefone = '';

    public string $checkin = '';

    public string $checkout = '';

    public string $adultos = '2';

    public string $criancas = '0';

    public string $mensagem = '';

    public $apartamentoId = null;

    /** Honeypot anti-spam (deve permanecer vazio). */
    public string $bairro = '';

    public string $cidade1 = '';

    public ?string $sucesso = null;

    public function mount($checkin = '', $checkout = '', $adultos = '', $criancas = '', $apartamentoId = null): void
    {
        $this->checkin = (string) $checkin;
        $this->checkout = (string) $checkout;
        $this->adultos = (string) ($adultos !== '' ? $adultos : '2');
        $this->criancas = (string) ($criancas !== '' ? $criancas : '0');
        $this->apartamentoId = $apartamentoId ?: null;
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'min:3', 'max:191'],
            'email' => ['required', 'email', 'max:191'],
            'telefone' => ['nullable', 'string', 'max:30'],
            'checkin' => ['required', 'date_format:d/m/Y'],
            'checkout' => ['required', 'date_format:d/m/Y'],
            'adultos' => ['required', 'integer', 'min:1', 'max:6'],
            'criancas' => ['required', 'integer', 'min:0', 'max:6'],
            'mensagem' => ['nullable', 'string', 'max:2000'],
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'nome' => 'nome',
            'email' => 'e-mail',
            'telefone' => 'telefone',
            'checkin' => 'check-in',
            'checkout' => 'check-out',
            'adultos' => 'adultos',
            'criancas' => 'crianças',
            'mensagem' => 'mensagem',
        ];
    }

    protected function messages(): array
    {
        return [
            'checkin.date_format' => 'Informe o check-in no formato dd/mm/aaaa.',
            'checkout.date_format' => 'Informe o check-out no formato dd/mm/aaaa.',
        ];
    }

    public function enviar()
    {
        $this->sucesso = null;
        $this->validate();

        // Honeypot preenchido: trata como spam sem gravar nada.
        if ($this->bairro !== '' || $this->cidade1 !== '') {
            $this->sucesso = 'Recebemos sua solicitação! Em breve entraremos em contato.';

            return;
        }

        $checkin = Carbon::createFromFormat('d/m/Y', $this->checkin)->startOfDay();
        $checkout = Carbon::createFromFormat('d/m/Y', $this->checkout)->startOfDay();

        if ($checkin->lt(Carbon::today())) {
            $this->addError('checkin', 'A data do check-in não pode ser anterior a hoje.');

            return;
        }

        if ($checkout->lt($checkin)) {
            $this->addError('checkout', 'A data do check-out deve ser igual ou posterior ao check-in.');

            return;
        }

        $config = app(ConfigService::class)->getConfig();
        $codigo = $this->gerarCodigo();

        $data = [
            'sitename' => $config->nomedosite,
            'siteemail' => env('MAIL_FROM_ADDRESS'),
            'reply_name' => $this->nome,
            'reply_email' => $this->email,
            'telefone' => $this->telefone,
            'checkin' => $this->checkin,
            'checkout' => $this->checkout,
            'adultos' => $this->adultos,
            'criancas' => $this->criancas,
            'codigo' => $codigo,
            'mensagem' => $this->mensagem,
        ];

        $usuario = User::where('email', $this->email)->first();

        if (! $usuario) {
            $usuario = User::create([
                'name' => $this->nome,
                'email' => $this->email,
                'email_verified_at' => Carbon::now(),
                'password' => bcrypt(Carbon::now()),
                'senha' => Str::random(20),
                'remember_token' => Str::random(20),
                'client' => true,
                'status' => 1,
                'notasadicionais' => 'Cliente cadastrado pelo site',
            ]);
        }

        $reserva = Reservas::create([
            'cliente' => $usuario->id,
            'status' => 1,
            'adultos' => $this->adultos,
            'criancas_0_5' => $this->criancas,
            'codigo' => $codigo,
            'checkin' => $this->checkin,
            'checkout' => $this->checkout,
            'notasadicionais' => $this->mensagem,
        ]);

        try {
            Mail::send(new ReservaSend($data));
        } catch (\Throwable $e) {
            Log::warning('Falha ao enviar e-mail de pré-reserva: ' . $e->getMessage());
        }

        $this->sucesso = "Obrigado {$this->nome}! Sua solicitação de pré-reserva (código {$reserva->codigo}) foi enviada com sucesso.";

        $this->reset(['nome', 'email', 'telefone', 'checkin', 'checkout', 'adultos', 'criancas', 'mensagem']);
        $this->adultos = '2';
        $this->criancas = '0';
    }

    protected function gerarCodigo(): string
    {
        do {
            $codigo = '00' . random_int(1, 100000);
        } while (Reservas::where('codigo', $codigo)->exists());

        return $codigo;
    }

    public function render()
    {
        return view('livewire.site.reserva-form');
    }
}
