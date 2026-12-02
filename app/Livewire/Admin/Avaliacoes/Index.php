<?php

namespace App\Livewire\Admin\Avaliacoes;

use App\Models\Avaliacoes;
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

    public ?int $avaliacaoParaExcluir = null;

    public bool $modalExclusao = false;

    public ?string $mensagem = null;

    public function updatingBusca(): void
    {
        $this->resetPage();
    }

    public function alternarStatus(int $id): void
    {
        $avaliacao = Avaliacoes::findOrFail($id);
        $avaliacao->status = (int) $avaliacao->status === 1 ? 0 : 1;
        $avaliacao->save();
    }

    public function confirmarExclusao(int $id): void
    {
        $this->avaliacaoParaExcluir = $id;
        $this->modalExclusao = true;
    }

    public function cancelarExclusao(): void
    {
        $this->modalExclusao = false;
        $this->avaliacaoParaExcluir = null;
    }

    public function excluir(): void
    {
        if (empty($this->avaliacaoParaExcluir)) {
            $this->cancelarExclusao();

            return;
        }

        $avaliacao = Avaliacoes::find($this->avaliacaoParaExcluir);

        if (empty($avaliacao)) {
            $this->cancelarExclusao();

            return;
        }

        $nome = $avaliacao->name;
        $avaliacao->delete();

        $this->cancelarExclusao();
        $this->resetPage();

        $this->mensagem = 'A avaliação de ' . $nome . ' foi removida com sucesso!';
    }

    public function render()
    {
        $avaliacoes = Avaliacoes::query()
            ->when($this->busca !== '', function ($query) {
                $query->where(function ($query) {
                    $query->where('name', 'like', '%' . $this->busca . '%')
                        ->orWhere('email', 'like', '%' . $this->busca . '%')
                        ->orWhere('cidade', 'like', '%' . $this->busca . '%')
                        ->orWhere('uf', 'like', '%' . $this->busca . '%');
                });
            })
            ->orderBy('created_at', 'DESC')
            ->paginate(15);

        return view('livewire.admin.avaliacoes.index', [
            'avaliacoes' => $avaliacoes,
        ]);
    }
}
