<?php

namespace App\Livewire\Admin\Newsletter\Listas;

use App\Models\NewsletterCat;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('admin.layouts.app')]
class Form extends Component
{
    public ?int $listaId = null;

    public string $titulo = '';

    public bool $status = true;

    public string $servidorSmtp = '';

    public string $servidorEmail = '';

    public ?string $servidorPorta = null;

    public string $servidorSenha = '';

    public bool $temSenha = false;

    public string $content = '';

    public ?string $mensagem = null;

    public function mount(?string $id = null): void
    {
        if (empty($id)) {
            return;
        }

        $lista = NewsletterCat::find($id);

        if (empty($lista)) {
            return;
        }

        $this->listaId = $lista->id;
        $this->titulo = (string) $lista->titulo;
        $this->status = (int) $lista->getRawOriginal('status') === 1;
        $this->servidorSmtp = (string) ($lista->servidor_smtp ?? '');
        $this->servidorEmail = (string) ($lista->servidor_email ?? '');
        $this->servidorPorta = $lista->servidor_porta ? (string) $lista->servidor_porta : null;
        $this->temSenha = ! empty($lista->servidor_senha);
        $this->content = (string) ($lista->content ?? '');
    }

    public function rules(): array
    {
        return [
            'titulo' => 'required|string|min:3|max:191',
            'status' => 'boolean',
            'servidorSmtp' => 'nullable|string|max:191',
            'servidorEmail' => 'nullable|email|max:191',
            'servidorPorta' => 'nullable|integer|min:1|max:65535',
            'servidorSenha' => 'nullable|string|max:191',
            'content' => 'nullable|string',
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'titulo' => 'título',
            'servidorSmtp' => 'servidor SMTP',
            'servidorEmail' => 'usuário SMTP',
            'servidorPorta' => 'porta SMTP',
            'servidorSenha' => 'senha SMTP',
            'content' => 'descrição',
        ];
    }

    public function salvar()
    {
        $this->validate();

        $dados = [
            'titulo' => $this->titulo,
            'status' => $this->status ? 1 : 0,
            'servidor_smtp' => $this->servidorSmtp !== '' ? $this->servidorSmtp : null,
            'servidor_email' => $this->servidorEmail !== '' ? $this->servidorEmail : null,
            'servidor_porta' => $this->servidorPorta !== null && $this->servidorPorta !== '' ? (int) $this->servidorPorta : null,
            'content' => $this->content !== '' ? $this->content : null,
        ];

        // Em edição, mantém a senha atual quando o campo é deixado em branco.
        if (! $this->listaId || $this->servidorSenha !== '') {
            $dados['servidor_senha'] = $this->servidorSenha !== '' ? $this->servidorSenha : null;
        }

        if ($this->listaId) {
            $lista = NewsletterCat::findOrFail($this->listaId);
            $lista->fill($dados);
            $lista->save();

            $mensagem = 'Lista atualizada com sucesso!';
        } else {
            $lista = NewsletterCat::create($dados);

            $mensagem = 'Lista cadastrada com sucesso!';
        }

        session()->flash('message', $mensagem);
        session()->flash('color', 'success');

        return redirect()->route('listas.edit', ['id' => $lista->id]);
    }

    public function render()
    {
        return view('livewire.admin.newsletter.listas.form');
    }
}
