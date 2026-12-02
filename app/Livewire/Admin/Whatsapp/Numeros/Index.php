<?php

namespace App\Livewire\Admin\Whatsapp\Numeros;

use App\Models\Whatsapp;
use App\Models\WhatsappCat;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.app')]
class Index extends Component
{
    use WithPagination;

    public int $categoria = 0;

    public ?int $listaId = null;

    public string $listaTitulo = '';

    #[Url(except: '')]
    public string $busca = '';

    public ?int $numeroParaExcluir = null;

    public ?string $numeroExcluir = null;

    public bool $modalExclusao = false;

    public ?string $mensagem = null;

    public function mount(string $categoria): void
    {
        $lista = WhatsappCat::find($categoria);

        abort_if(empty($lista), 404);

        $this->categoria = (int) $lista->id;
        $this->listaId = $lista->id;
        $this->listaTitulo = $lista->titulo;
    }

    public function updatingBusca(): void
    {
        $this->resetPage();
    }

    public function alternarStatus(int $id): void
    {
        $numero = Whatsapp::findOrFail($id);
        $novoStatus = ((int) $numero->getRawOriginal('status') === 1) ? 0 : 1;

        $numero->status = $novoStatus;
        $numero->autorizacao = $novoStatus;
        $numero->save();
    }

    public function confirmarExclusao(int $id): void
    {
        $numero = Whatsapp::find($id);

        if (empty($numero)) {
            return;
        }

        $this->numeroParaExcluir = $numero->id;
        $this->numeroExcluir = $numero->numero;
        $this->modalExclusao = true;
    }

    public function cancelarExclusao(): void
    {
        $this->modalExclusao = false;
        $this->numeroParaExcluir = null;
        $this->numeroExcluir = null;
    }

    public function excluir(): void
    {
        if (empty($this->numeroParaExcluir)) {
            $this->cancelarExclusao();

            return;
        }

        $numero = Whatsapp::find($this->numeroParaExcluir);

        if (empty($numero)) {
            $this->cancelarExclusao();

            return;
        }

        $telefone = $numero->numero;
        $numero->delete();

        $this->cancelarExclusao();
        $this->resetPage();

        $this->mensagem = 'O número ' . $telefone . ' foi removido com sucesso!';
    }

    public function render()
    {
        $numeros = Whatsapp::query()
            ->where('categoria', $this->categoria)
            ->when($this->busca !== '', function ($query) {
                $query->where(function ($query) {
                    $query->where('nome', 'like', '%' . $this->busca . '%')
                        ->orWhere('numero', 'like', '%' . $this->busca . '%');
                });
            })
            ->orderBy('created_at', 'DESC')
            ->paginate(25);

        return view('livewire.admin.whatsapp.numeros.index', [
            'numeros' => $numeros,
            'lista' => WhatsappCat::find($this->listaId),
        ]);
    }

    public static function whatsappUrl(Whatsapp $numero): ?string
    {
        return ! empty($numero->numero) ? \App\Helpers\WhatsApp::getNumZap($numero->numero) : null;
    }
}
