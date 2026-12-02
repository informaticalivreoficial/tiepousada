<?php

namespace App\Livewire\Admin\Whatsapp\Numeros;

use App\Models\Whatsapp;
use App\Models\WhatsappCat;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('admin.layouts.app')]
class Form extends Component
{
    public ?int $numeroId = null;

    public string $nome = '';

    public string $numero = '';

    public int $autorizacao = 1;

    public ?int $categoria = null;

    public ?string $mensagem = null;

    public function mount(?string $id = null): void
    {
        if (empty($id)) {
            $this->categoria = request()->integer('categoria') ?: null;

            return;
        }

        $registro = Whatsapp::find($id);

        if (empty($registro)) {
            return;
        }

        $this->numeroId = $registro->id;
        $this->nome = (string) $registro->nome;
        $this->numero = (string) ($registro->numero ?? '');
        $this->autorizacao = (int) $registro->getRawOriginal('autorizacao') === 1 ? 1 : 0;
        $this->categoria = $registro->categoria ? (int) $registro->categoria : null;
    }

    public function rules(): array
    {
        return [
            'nome' => 'required|string|min:3|max:191',
            'numero' => 'required|string|max:191|unique:whatsapps,numero' . ($this->numeroId ? ',' . $this->numeroId : ''),
            'autorizacao' => 'required|in:0,1',
            'categoria' => 'required|integer|exists:whatsapp_cats,id',
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'nome' => 'nome',
            'numero' => 'número',
            'autorizacao' => 'autorização',
            'categoria' => 'lista',
        ];
    }

    public function salvar()
    {
        $this->validate();

        $dados = [
            'nome' => $this->nome,
            'numero' => $this->numero,
            'autorizacao' => $this->autorizacao,
            'categoria' => $this->categoria,
        ];

        if ($this->numeroId) {
            $registro = Whatsapp::findOrFail($this->numeroId);
            $registro->fill($dados);
            $registro->save();

            $mensagem = 'O número de ' . $registro->nome . ' foi atualizado com sucesso!';
        } else {
            $registro = Whatsapp::create($dados);

            $mensagem = 'O número foi cadastrado com sucesso!';
        }

        session()->flash('message', $mensagem);
        session()->flash('color', 'success');

        return redirect()->route('lista.numero.edit', ['id' => $registro->id]);
    }

    public function render()
    {
        $listas = WhatsappCat::query()
            ->where(function ($query) {
                $query->where('status', 1);

                if ($this->categoria) {
                    $query->orWhere('id', $this->categoria);
                }
            })
            ->orderBy('titulo')
            ->get();

        return view('livewire.admin.whatsapp.numeros.form', [
            'listas' => $listas,
        ]);
    }
}
