<?php

namespace App\Livewire\Admin\Selos;

use App\Models\Selo;
use Illuminate\Support\Facades\Storage;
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

    public ?int $seloParaExcluir = null;

    public bool $modalExclusao = false;

    public ?string $mensagem = null;

    public function updatingBusca(): void
    {
        $this->resetPage();
    }

    public function alternarStatus(int $id): void
    {
        $selo = Selo::findOrFail($id);
        $selo->status = $selo->status == 1 ? 0 : 1;
        $selo->save();
    }

    public function confirmarExclusao(int $id): void
    {
        $this->seloParaExcluir = $id;
        $this->modalExclusao = true;
    }

    public function cancelarExclusao(): void
    {
        $this->modalExclusao = false;
        $this->seloParaExcluir = null;
    }

    public function excluir(): void
    {
        if (empty($this->seloParaExcluir)) {
            $this->cancelarExclusao();
            return;
        }

        $selo = Selo::find($this->seloParaExcluir);

        if (empty($selo)) {
            $this->cancelarExclusao();
            return;
        }

        $titulo = $selo->titulo;

        if (!empty($selo->imagem)) {
            Storage::delete($selo->imagem);
        }

        $selo->delete();

        $this->cancelarExclusao();
        $this->resetPage();

        $this->mensagem = 'O selo ' . $titulo . ' foi removido com sucesso!';
    }

    public function render()
    {
        $selos = Selo::query()
            ->when($this->busca !== '', function ($query) {
                $query->where('titulo', 'like', '%' . $this->busca . '%');
            })
            ->orderBy('created_at', 'DESC')
            ->paginate(15);

        return view('livewire.admin.selos.index', [
            'selos' => $selos,
        ]);
    }
}
