<?php

namespace App\Livewire\Site;

use App\Mail\Web\Atendimento;
use App\Services\ConfigService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class ContatoForm extends Component
{
    public string $nome = '';

    public string $email = '';

    public string $telefone = '';

    public string $mensagem = '';

    /** Honeypot anti-spam. */
    public string $bairro = '';

    public string $cidade = '';

    public ?string $sucesso = null;

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'min:3', 'max:191'],
            'email' => ['required', 'email', 'max:191'],
            'telefone' => ['nullable', 'string', 'max:30'],
            'mensagem' => ['required', 'string', 'min:3', 'max:3000'],
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'nome' => 'nome',
            'email' => 'e-mail',
            'telefone' => 'telefone',
            'mensagem' => 'mensagem',
        ];
    }

    public function enviar()
    {
        $this->sucesso = null;
        $this->validate();

        if ($this->bairro !== '' || $this->cidade !== '') {
            $this->sucesso = 'Mensagem enviada com sucesso!';

            return;
        }

        $config = app(ConfigService::class)->getConfig();

        $data = [
            'sitename' => $config->nomedosite,
            'siteemail' => env('MAIL_FROM_ADDRESS'),
            'reply_name' => $this->nome,
            'reply_email' => $this->email,
            'reply_telefone' => $this->telefone,
            'mensagem' => $this->mensagem,
        ];

        try {
            Mail::send(new Atendimento($data));
        } catch (\Throwable $e) {
            Log::warning('Falha ao enviar e-mail de atendimento: ' . $e->getMessage());
            $this->addError('mensagem', 'Não foi possível enviar sua mensagem agora. Tente novamente em instantes.');

            return;
        }

        $this->sucesso = "Obrigado {$this->nome}! Sua mensagem foi enviada com sucesso.";
        $this->reset(['nome', 'email', 'telefone', 'mensagem']);
    }

    public function render()
    {
        return view('livewire.site.contato-form');
    }
}
