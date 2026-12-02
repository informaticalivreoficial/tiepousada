<?php

namespace App\Livewire\Site;

use App\Mail\Admin\AvaliacaoCriada;
use App\Services\ConfigService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class AvaliacaoForm extends Component
{
    public string $nome = '';

    public string $email = '';

    public string $checkout = '';

    public string $questao_1 = '';

    public string $questao_2 = '';

    public string $questao_3 = '';

    public string $questao_4 = '';

    public string $questao_5 = '';

    public string $questao_6 = '';

    public string $questao_7 = '';

    public string $questao_7_content = '';

    public string $questao_8 = '';

    public string $questao_9 = '';

    public string $questao_10 = '';

    public string $questao_11 = '---';

    public string $content = '';

    /** Honeypot anti-spam. */
    public string $bairro = '';

    public string $cidade = '';

    public ?string $sucesso = null;

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'min:3', 'max:191'],
            'email' => ['required', 'email', 'max:191'],
            'checkout' => ['required', 'string', 'max:20'],
            'questao_1' => ['nullable', 'in:0,1,2,3,4'],
            'questao_2' => ['nullable', 'in:0,1,2,3,4'],
            'questao_3' => ['nullable', 'in:0,1,2,3,4'],
            'questao_4' => ['nullable', 'in:0,1,2,3,4'],
            'questao_5' => ['nullable', 'in:0,1,2,3,4'],
            'questao_6' => ['nullable', 'in:0,1,2,3,4'],
            'questao_7' => ['nullable', 'in:0,1'],
            'questao_7_content' => ['nullable', 'string', 'max:3000'],
            'questao_8' => ['nullable', 'in:0,1'],
            'questao_9' => ['nullable', 'in:0,1'],
            'questao_10' => ['nullable', 'in:0,1'],
            'questao_11' => ['nullable', 'string', 'max:100'],
            'content' => ['nullable', 'string', 'max:5000'],
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'nome' => 'nome',
            'email' => 'e-mail',
            'checkout' => 'check-out',
            'questao_7_content' => 'descrição do reparo',
            'content' => 'depoimento',
        ];
    }

    protected function messages(): array
    {
        return [
            'nome.required' => 'Por favor preencha o campo Nome.',
            'email.required' => 'O campo E-mail está vazio ou não tem um formato válido.',
            'email.email' => 'O campo E-mail está vazio ou não tem um formato válido.',
            'checkout.required' => 'Por favor selecione a Data do seu Check-out.',
        ];
    }

    public function enviar()
    {
        $this->sucesso = null;
        $this->validate();

        if ($this->bairro !== '' || $this->cidade !== '') {
            $this->sucesso = 'Avaliação enviada com sucesso!';

            return;
        }

        $data = [
            'name' => $this->nome,
            'email' => $this->email,
            'checkout' => $this->checkout,
            'questao_1' => $this->questao_1,
            'questao_2' => $this->questao_2,
            'questao_3' => $this->questao_3,
            'questao_4' => $this->questao_4,
            'questao_5' => $this->questao_5,
            'questao_6' => $this->questao_6,
            'questao_7' => $this->questao_7,
            'questao_7_content' => $this->questao_7_content,
            'questao_8' => $this->questao_8,
            'questao_9' => $this->questao_9,
            'questao_10' => $this->questao_10,
            'questao_11' => $this->questao_11,
            'content' => $this->content,
        ];

        $config = app(ConfigService::class)->getConfig();

        try {
            Mail::send(new AvaliacaoCriada($data, $config));
        } catch (\Throwable $e) {
            Log::warning('Falha ao enviar e-mail de avaliação: ' . $e->getMessage());
            $this->addError('content', 'Não foi possível enviar sua avaliação agora. Tente novamente em instantes.');

            return;
        }

        $this->sucesso = "Obrigado {$this->nome}! Sua avaliação foi enviada com sucesso.";
        $this->reset([
            'nome', 'email', 'checkout',
            'questao_1', 'questao_2', 'questao_3', 'questao_4', 'questao_5', 'questao_6',
            'questao_7', 'questao_7_content', 'questao_8', 'questao_9', 'questao_10',
            'content',
        ]);
        $this->questao_11 = '---';
    }

    public function render()
    {
        return view('livewire.site.avaliacao-form');
    }
}
