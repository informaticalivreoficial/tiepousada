<?php

namespace App\Livewire\Admin\Apartamentos;

use App\Models\Apartamento;
use App\Models\ApartamentoGb;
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

    public ?int $apartamentoParaExcluir = null;

    public bool $modalExclusao = false;

    public ?string $mensagem = null;

    public function updatingBusca(): void
    {
        $this->resetPage();
    }

    public function alternarStatus(int $id): void
    {
        $apartamento = Apartamento::findOrFail($id);
        $apartamento->status = $apartamento->status == 1 ? 0 : 1;
        $apartamento->save();
    }

    public function confirmarExclusao(int $id): void
    {
        $this->apartamentoParaExcluir = $id;
        $this->modalExclusao = true;
    }

    public function cancelarExclusao(): void
    {
        $this->modalExclusao = false;
        $this->apartamentoParaExcluir = null;
    }

    public function excluir(): void
    {
        if (empty($this->apartamentoParaExcluir)) {
            $this->cancelarExclusao();
            return;
        }

        $apartamento = Apartamento::find($this->apartamentoParaExcluir);

        if (empty($apartamento)) {
            $this->cancelarExclusao();
            return;
        }

        $titulo = $apartamento->titulo;
        $imagens = ApartamentoGb::where('apartamento', $apartamento->id)->get();

        foreach ($imagens as $imagem) {
            !is_null($imagem->path) && Storage::delete($imagem->path);
            $imagem->delete();
        }

        Storage::deleteDirectory(config('filesystems.prefixo') . 'apartamentos/' . $apartamento->id);
        $apartamento->delete();

        $this->cancelarExclusao();
        $this->resetPage();

        $this->mensagem = 'O apartamento ' . $titulo . ' foi removido com sucesso!';
    }

    public function render()
    {
        $apartamentos = Apartamento::query()
            ->when($this->busca !== '', function ($query) {
                $query->where('titulo', 'like', '%' . $this->busca . '%');
            })
            ->orderBy('titulo', 'DESC')
            ->paginate(15);

        return view('livewire.admin.apartamentos.index', [
            'apartamentos' => $apartamentos,
        ]);
    }
}
