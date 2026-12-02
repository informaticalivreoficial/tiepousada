<?php

namespace App\Livewire\Admin\Email;

use App\Mail\Admin\AdminSend;
use App\Models\Configuracoes;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('admin.layouts.app')]
class Enviar extends Component
{
    use WithFileUploads;

    public string $remetenteEmail = '';

    public string $destinatarioEmail = '';

    public string $destinatarioNome = '';

    public string $copiaPara = '';

    public string $assunto = '';

    public string $mensagem = '';

    public array $anexos = [];

    public function mount(): void
    {
        $this->destinatarioNome = (string) request()->query('nome', '');
        $this->destinatarioEmail = (string) request()->query('email', '');
        $this->remetenteEmail = (string) ($this->opcoesRemetente()[0] ?? '');
        $this->mensagem = $this->mensagemPadrao();
    }

    /**
     * @return array<int, string>
     */
    public function opcoesRemetente(): array
    {
        $usuario = auth()->user();
        $config = Configuracoes::find(1);

        $emails = [
            $usuario->email ?? null,
            $usuario->email1 ?? null,
            $config?->email,
            $config?->email1,
        ];

        return array_values(array_unique(array_filter($emails, fn ($email) => ! empty($email))));
    }

    private function mensagemPadrao(): string
    {
        $usuario = auth()->user();
        $config = Configuracoes::find(1);

        $primeiroNome = \App\Helpers\Renato::getPrimeiroNome($usuario->name ?? '');
        $nomeDestinatario = $this->destinatarioNome !== '' ? e($this->destinatarioNome) : 'cliente';
        $nomeUsuario = e($usuario->name ?? '');
        $site = e($config?->nomedosite ?? config('app.name'));

        $assinatura = 'att<br>' . $nomeUsuario;

        if (! empty($usuario->whatsapp)) {
            $assinatura .= '<br>WhatsApp: ' . e($usuario->whatsapp);
        }

        $assinatura .= '<br><b>' . $site . '</b>';

        if (! empty($config?->telefone1)) {
            $assinatura .= '<br>' . e($config->telefone1);
        }

        if (! empty($config?->whatsapp)) {
            $assinatura .= ' - WhatsApp: ' . e($config->whatsapp);
        }

        $links = [];

        if (! empty($config?->dominio)) {
            $links[] = '<a href="' . e($config->dominio) . '">website</a>';
        }

        foreach ([
            'facebook' => 'Facebook',
            'instagram' => 'Instagram',
            'linkedin' => 'LinkedIn',
            'youtube' => 'YouTube',
        ] as $campo => $rotulo) {
            if (! empty($config?->{$campo})) {
                $links[] = '<a href="' . e($config->{$campo}) . '">' . $rotulo . '</a>';
            }
        }

        if (! empty($links)) {
            $assinatura .= '<br>' . implode(' - ', $links);
        }

        return '<p>Olá ' . $nomeDestinatario . ',</p>'
            . '<p>' . e($primeiroNome) . ' digite sua mensagem aqui...</p>'
            . '<p style="font-size:11px;text-align:left;color:#666;margin-top:40px;line-height:1em !important;">'
            . $assinatura
            . '</p>';
    }

    public function rules(): array
    {
        return [
            'remetenteEmail' => 'required|email|max:191',
            'destinatarioEmail' => 'required|email|max:191',
            'destinatarioNome' => 'nullable|string|max:191',
            'copiaPara' => 'nullable|email|max:191',
            'assunto' => 'required|string|max:191',
            'mensagem' => 'nullable|string',
            'anexos' => 'nullable|array',
            'anexos.*' => 'file|max:5120',
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'remetenteEmail' => 'remetente',
            'destinatarioEmail' => 'destinatário',
            'destinatarioNome' => 'nome do destinatário',
            'copiaPara' => 'cópia para',
            'assunto' => 'assunto',
            'mensagem' => 'mensagem',
            'anexos' => 'anexos',
            'anexos.*' => 'anexo',
        ];
    }

    public function updatedAnexos(): void
    {
        $this->validate(['anexos.*' => 'file|max:5120']);
    }

    public function removerAnexo(int $indice): void
    {
        unset($this->anexos[$indice]);
        $this->anexos = array_values($this->anexos);
    }

    public function enviar()
    {
        $this->validate();

        $data = [
            'reply_name' => auth()->user()->name ?? '',
            'reply_email' => $this->remetenteEmail,
            'destinatario_email' => $this->destinatarioEmail,
            'destinatario_nome' => $this->destinatarioNome !== '' ? $this->destinatarioNome : null,
            'sitename' => (string) (Configuracoes::find(1)?->nomedosite ?? config('app.name')),
            'assunto' => $this->assunto,
            'mensagem' => $this->mensagem,
        ];

        if ($this->copiaPara !== '') {
            $data['copiapara'] = $this->copiaPara;
        }

        if (! empty($this->anexos)) {
            $data['anexo'] = $this->anexos;
        }

        try {
            Mail::send(new AdminSend($data));
        } catch (\Throwable $e) {
            $this->addError('envio', 'Não foi possível enviar o e-mail. Verifique as configurações de envio e tente novamente.');

            return null;
        }

        session()->flash('message', 'E-mail enviado com sucesso!');
        session()->flash('color', 'success');

        return redirect()->route('email.success');
    }

    public function render()
    {
        return view('livewire.admin.email.enviar', [
            'opcoesRemetente' => $this->opcoesRemetente(),
            'configuracoes' => Configuracoes::find(1),
        ]);
    }
}
