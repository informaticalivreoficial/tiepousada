<?php

namespace App\Livewire\Admin\Slides;

use App\Models\Slide;
use Illuminate\Support\Carbon;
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

    public ?int $slideParaExcluir = null;

    public bool $modalExclusao = false;

    public ?string $mensagem = null;

    public function updatingBusca(): void
    {
        $this->resetPage();
    }

    public function alternarStatus(int $id): void
    {
        $slide = Slide::findOrFail($id);
        $slide->status = ((int) $slide->getRawOriginal('status') === 1) ? 0 : 1;
        $slide->save();
    }

    public function confirmarExclusao(int $id): void
    {
        $this->slideParaExcluir = $id;
        $this->modalExclusao = true;
    }

    public function cancelarExclusao(): void
    {
        $this->modalExclusao = false;
        $this->slideParaExcluir = null;
    }

    public function excluir(): void
    {
        if (empty($this->slideParaExcluir)) {
            $this->cancelarExclusao();

            return;
        }

        $slide = Slide::find($this->slideParaExcluir);

        if (empty($slide)) {
            $this->cancelarExclusao();

            return;
        }

        $titulo = $slide->titulo;

        if (!empty($slide->imagem)) {
            Storage::delete($slide->imagem);
        }

        $slide->delete();

        $this->cancelarExclusao();
        $this->resetPage();

        $this->mensagem = 'O slide ' . $titulo . ' foi removido com sucesso!';
    }

    public function render()
    {
        $slides = Slide::query()
            ->when($this->busca !== '', function ($query) {
                $query->where('titulo', 'like', '%' . $this->busca . '%');
            })
            ->orderBy('created_at', 'DESC')
            ->orderBy('status', 'ASC')
            ->paginate(15);

        return view('livewire.admin.slides.index', [
            'slides' => $slides,
        ]);
    }

    /**
     * Indica se a data de expiração já passou.
     */
    public static function expirado(?string $expira): bool
    {
        return !empty($expira) && Carbon::parse($expira)->isPast();
    }
}
