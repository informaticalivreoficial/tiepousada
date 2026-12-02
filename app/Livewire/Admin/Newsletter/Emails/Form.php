<?php

namespace App\Livewire\Admin\Newsletter\Emails;

use App\Models\Newsletter;
use App\Models\NewsletterCat;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('admin.layouts.app')]
class Form extends Component
{
    public ?int $newsletterId = null;

    public string $nome = '';

    public string $email = '';

    public int $autorizacao = 1;

    public ?int $categoria = null;

    public string $whatsapp = '';

    public ?string $mensagem = null;

    public function mount(?string $id = null): void
    {
        if (empty($id)) {
            $this->categoria = request()->integer('categoria') ?: null;

            return;
        }

        $newsletter = Newsletter::find($id);

        if (empty($newsletter)) {
            return;
        }

        $this->newsletterId = $newsletter->id;
        $this->nome = (string) $newsletter->nome;
        $this->email = (string) $newsletter->email;
        $this->autorizacao = (int) $newsletter->getRawOriginal('autorizacao') === 1 ? 1 : 0;
        $this->categoria = $newsletter->categoria ? (int) $newsletter->categoria : null;
        $this->whatsapp = (string) ($newsletter->whatsapp ?? '');
    }

    public function rules(): array
    {
        return [
            'nome' => 'required|string|min:3|max:191',
            'email' => 'required|email|max:191|unique:newsletter,email' . ($this->newsletterId ? ',' . $this->newsletterId : ''),
            'autorizacao' => 'required|in:0,1',
            'categoria' => 'required|integer|exists:newsletter_cat,id',
            'whatsapp' => 'nullable|string|max:191',
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'nome' => 'nome',
            'email' => 'e-mail',
            'autorizacao' => 'autorização',
            'categoria' => 'lista',
            'whatsapp' => 'WhatsApp',
        ];
    }

    public function salvar()
    {
        $this->validate();

        $dados = [
            'nome' => $this->nome,
            'email' => $this->email,
            'autorizacao' => $this->autorizacao,
            'categoria' => $this->categoria,
            'whatsapp' => $this->whatsapp !== '' ? $this->whatsapp : null,
        ];

        if ($this->newsletterId) {
            $newsletter = Newsletter::findOrFail($this->newsletterId);
            $newsletter->fill($dados);
            $newsletter->save();

            $mensagem = 'A inscrição de ' . $newsletter->nome . ' foi atualizada com sucesso!';
        } else {
            $newsletter = Newsletter::create($dados);

            $mensagem = 'O e-mail foi cadastrado com sucesso!';
        }

        session()->flash('message', $mensagem);
        session()->flash('color', 'success');

        return redirect()->route('listas.newsletter.edit', ['id' => $newsletter->id]);
    }

    public function render()
    {
        $listas = NewsletterCat::query()
            ->where(function ($query) {
                $query->where('status', 1);

                if ($this->categoria) {
                    $query->orWhere('id', $this->categoria);
                }
            })
            ->orderBy('titulo')
            ->get();

        return view('livewire.admin.newsletter.emails.form', [
            'listas' => $listas,
        ]);
    }
}
