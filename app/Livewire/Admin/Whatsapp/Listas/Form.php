<?php

namespace App\Livewire\Admin\Whatsapp\Listas;

use App\Models\WhatsappCat;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('admin.layouts.app')]
class Form extends Component
{
    public ?int $listaId = null;

    public string $titulo = '';

    public bool $status = true;

    public string $content = '';

    public ?string $mensagem = null;

    public function mount(?string $id = null): void
    {
        if (empty($id)) {
            return;
        }

        $lista = WhatsappCat::find($id);

        if (empty($lista)) {
            return;
        }

        $this->listaId = $lista->id;
        $this->titulo = (string) $lista->titulo;
        $this->status = (int) $lista->getRawOriginal('status') === 1;
        $this->content = (string) ($lista->content ?? '');
    }

    public function rules(): array
    {
        return [
            'titulo' => 'required|string|min:3|max:191',
            'status' => 'boolean',
            'content' => 'nullable|string',
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'titulo' => 'título',
            'content' => 'descrição',
        ];
    }

    public function salvar()
    {
        $this->validate();

        $dados = [
            'titulo' => $this->titulo,
            'status' => $this->status ? 1 : 0,
            'content' => $this->content !== '' ? $this->content : null,
        ];

        if ($this->listaId) {
            $lista = WhatsappCat::findOrFail($this->listaId);
            $lista->fill($dados);
            $lista->save();

            $mensagem = 'Lista atualizada com sucesso!';
        } else {
            $lista = WhatsappCat::create($dados);

            $mensagem = 'Lista de números cadastrada com sucesso!';
        }

        session()->flash('message', $mensagem);
        session()->flash('color', 'success');

        return redirect()->route('lista.whatsapp.edit', ['id' => $lista->id]);
    }

    public function render()
    {
        return view('livewire.admin.whatsapp.listas.form');
    }
}
