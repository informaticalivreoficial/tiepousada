<?php

namespace App\Livewire\Admin\Galerias;

use App\Models\Galeria;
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

    public ?int $galeriaParaExcluir = null;

    public bool $modalExclusao = false;

    public int $imagensVinculadas = 0;

    public ?string $mensagem = null;

    public function updatingBusca(): void
    {
        $this->resetPage();
    }

    public function alternarStatus(int $id): void
    {
        $galeria = Galeria::findOrFail($id);
        $galeria->status = ((int) $galeria->getRawOriginal('status') === 1) ? 0 : 1;
        $galeria->save();
    }

    public function confirmarExclusao(int $id): void
    {
        $galeria = Galeria::withCount('images')->find($id);

        if (empty($galeria)) {
            return;
        }

        $this->galeriaParaExcluir = $galeria->id;
        $this->imagensVinculadas = $galeria->images_count;
        $this->modalExclusao = true;
    }

    public function cancelarExclusao(): void
    {
        $this->modalExclusao = false;
        $this->galeriaParaExcluir = null;
        $this->imagensVinculadas = 0;
    }

    public function excluir(): void
    {
        if (empty($this->galeriaParaExcluir)) {
            $this->cancelarExclusao();

            return;
        }

        $galeria = Galeria::with('images')->find($this->galeriaParaExcluir);

        if (empty($galeria)) {
            $this->cancelarExclusao();

            return;
        }

        $titulo = $galeria->titulo;

        foreach ($galeria->images as $imagem) {
            if (!empty($imagem->path)) {
                Storage::delete($imagem->path);
            }
        }

        Storage::deleteDirectory(config('filesystems.prefixo') . 'galerias/' . $galeria->id);

        $galeria->delete();

        $this->cancelarExclusao();
        $this->resetPage();

        $this->mensagem = 'A galeria ' . $titulo . ' foi removida com sucesso!';
    }

    public function render()
    {
        $galerias = Galeria::query()
            ->with('images')
            ->when($this->busca !== '', function ($query) {
                $query->where('titulo', 'like', '%' . $this->busca . '%');
            })
            ->orderBy('status', 'ASC')
            ->orderBy('created_at', 'DESC')
            ->paginate(15);

        return view('livewire.admin.galerias.index', [
            'galerias' => $galerias,
        ]);
    }
}
