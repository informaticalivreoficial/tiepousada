<?php

namespace App\Livewire\Admin\Whatsapp\Listas;

use App\Models\WhatsappCat;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.app')]
class Index extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $busca = '';

    public ?int $listaParaExcluir = null;

    public bool $modalExclusao = false;

    public int $numerosVinculados = 0;

    public ?string $mensagem = null;

    public function updatingBusca(): void
    {
        $this->resetPage();
    }

    public function alternarStatus(int $id): void
    {
        $lista = WhatsappCat::findOrFail($id);
        $lista->status = ((int) $lista->getRawOriginal('status') === 1) ? 0 : 1;
        $lista->save();
    }

    /**
     * Marca a lista como padrão (única no sistema).
     */
    public function marcarPadrao(int $id): void
    {
        $lista = WhatsappCat::findOrFail($id);

        WhatsappCat::where('id', '!=', $lista->id)->update(['sistema' => null]);

        $lista->sistema = 1;
        $lista->save();

        $this->mensagem = 'A lista "' . $lista->titulo . '" foi definida como padrão.';
    }

    public function confirmarExclusao(int $id): void
    {
        $lista = WhatsappCat::withCount('whatsapp')->find($id);

        if (empty($lista)) {
            return;
        }

        $this->listaParaExcluir = $lista->id;
        $this->numerosVinculados = $lista->whatsapp_count;
        $this->modalExclusao = true;
    }

    public function cancelarExclusao(): void
    {
        $this->modalExclusao = false;
        $this->listaParaExcluir = null;
        $this->numerosVinculados = 0;
    }

    public function excluir(): void
    {
        if (empty($this->listaParaExcluir)) {
            $this->cancelarExclusao();

            return;
        }

        $lista = WhatsappCat::find($this->listaParaExcluir);

        if (empty($lista)) {
            $this->cancelarExclusao();

            return;
        }

        $titulo = $lista->titulo;

        // Os números são removidos em cascata pela FK whatsapps.categoria.
        $lista->delete();

        $this->cancelarExclusao();
        $this->resetPage();

        $this->mensagem = 'A lista "' . $titulo . '" foi removida com sucesso!';
    }

    public function render()
    {
        $listas = WhatsappCat::query()
            ->withCount('whatsapp')
            ->when($this->busca !== '', function ($query) {
                $query->where('titulo', 'like', '%' . $this->busca . '%');
            })
            ->orderBy('created_at', 'DESC')
            ->paginate(15);

        return view('livewire.admin.whatsapp.listas.index', [
            'listas' => $listas,
        ]);
    }
}
