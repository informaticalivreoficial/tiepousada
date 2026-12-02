<?php

namespace App\Livewire\Admin\Categorias;

use App\Models\CatPost;
use App\Models\Post;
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

    public ?int $categoriaParaExcluir = null;

    public bool $modalExclusao = false;

    public int $postsVinculados = 0;

    public ?string $mensagem = null;

    public ?string $mensagemErro = null;

    public function updatingBusca(): void
    {
        $this->resetPage();
    }

    public function alternarStatus(int $id): void
    {
        $categoria = CatPost::findOrFail($id);
        $categoria->status = ((int) $categoria->getRawOriginal('status') === 1) ? 0 : 1;
        $categoria->save();
    }

    public function confirmarExclusao(int $id): void
    {
        $categoria = CatPost::find($id);

        if (empty($categoria)) {
            return;
        }

        $this->mensagemErro = null;

        if (CatPost::where('id_pai', $categoria->id)->exists()) {
            $this->mensagemErro = 'A categoria "' . $categoria->titulo . '" possui subcategorias. Exclua-as primeiro.';
            $this->modalExclusao = false;
            $this->categoriaParaExcluir = null;

            return;
        }

        $this->categoriaParaExcluir = $categoria->id;
        $this->postsVinculados = Post::where('categoria', $categoria->id)->count();
        $this->modalExclusao = true;
    }

    public function cancelarExclusao(): void
    {
        $this->modalExclusao = false;
        $this->categoriaParaExcluir = null;
        $this->postsVinculados = 0;
    }

    public function excluir(): void
    {
        if (empty($this->categoriaParaExcluir)) {
            $this->cancelarExclusao();

            return;
        }

        $categoria = CatPost::find($this->categoriaParaExcluir);

        if (empty($categoria)) {
            $this->cancelarExclusao();

            return;
        }

        if (CatPost::where('id_pai', $categoria->id)->exists()) {
            $this->mensagemErro = 'A categoria "' . $categoria->titulo . '" possui subcategorias. Exclua-as primeiro.';
            $this->cancelarExclusao();

            return;
        }

        $titulo = $categoria->titulo;
        $eraSubcategoria = !empty($categoria->id_pai);

        // A chave estrangeira de posts em cat_post usa ON DELETE CASCADE.
        $categoria->delete();

        $this->cancelarExclusao();
        $this->resetPage();

        $this->mensagem = ($eraSubcategoria ? 'A subcategoria ' : 'A categoria ') . $titulo . ' foi removida com sucesso!';
    }

    public function render()
    {
        $categorias = CatPost::query()
            ->whereNull('id_pai')
            ->with(['children' => fn ($query) => $query->orderBy('titulo')])
            ->when($this->busca !== '', function ($query) {
                $query->where(function ($query) {
                    $query->where('titulo', 'like', '%' . $this->busca . '%')
                        ->orWhereHas('children', fn ($query) => $query->where('titulo', 'like', '%' . $this->busca . '%'));
                });
            })
            ->orderBy('tipo', 'ASC')
            ->orderBy('status', 'ASC')
            ->orderBy('created_at', 'DESC')
            ->paginate(15);

        return view('livewire.admin.categorias.index', [
            'categorias' => $categorias,
        ]);
    }
}
