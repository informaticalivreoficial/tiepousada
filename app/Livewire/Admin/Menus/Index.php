<?php

namespace App\Livewire\Admin\Menus;

use App\Models\Menu;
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

    public ?int $menuParaExcluir = null;

    public bool $modalExclusao = false;

    public ?string $mensagem = null;

    public ?string $mensagemErro = null;

    public function updatingBusca(): void
    {
        $this->resetPage();
    }

    public function alternarStatus(int $id): void
    {
        $menu = Menu::findOrFail($id);
        $menu->status = ((int) $menu->getRawOriginal('status') === 1) ? 0 : 1;
        $menu->save();
    }

    public function confirmarExclusao(int $id): void
    {
        $menu = Menu::find($id);

        if (empty($menu)) {
            return;
        }

        $this->mensagemErro = null;

        if (Menu::where('id_pai', $menu->id)->exists()) {
            $this->mensagemErro = 'O link "' . $menu->titulo . '" possui sub links. Exclua-os primeiro.';
            $this->modalExclusao = false;
            $this->menuParaExcluir = null;

            return;
        }

        $this->menuParaExcluir = $menu->id;
        $this->modalExclusao = true;
    }

    public function cancelarExclusao(): void
    {
        $this->modalExclusao = false;
        $this->menuParaExcluir = null;
    }

    public function excluir(): void
    {
        if (empty($this->menuParaExcluir)) {
            $this->cancelarExclusao();

            return;
        }

        $menu = Menu::find($this->menuParaExcluir);

        if (empty($menu)) {
            $this->cancelarExclusao();

            return;
        }

        if (Menu::where('id_pai', $menu->id)->exists()) {
            $this->mensagemErro = 'O link "' . $menu->titulo . '" possui sub links. Exclua-os primeiro.';
            $this->cancelarExclusao();

            return;
        }

        $titulo = $menu->titulo;
        $eraSubLink = !empty($menu->id_pai);

        $menu->delete();

        $this->cancelarExclusao();
        $this->resetPage();

        $this->mensagem = ($eraSubLink ? 'O sub link ' : 'O link ') . $titulo . ' foi removido com sucesso!';
    }

    public function render()
    {
        $menus = Menu::query()
            ->whereNull('id_pai')
            ->with(['PostObject', 'children' => fn ($query) => $query->orderBy('titulo'), 'children.PostObject'])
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

        return view('livewire.admin.menus.index', [
            'menus' => $menus,
        ]);
    }

    /**
     * Monta a URL de destino de um item do menu.
     */
    public static function destino(Menu $menu): ?string
    {
        if ($menu->getRawOriginal('tipo') === 'pagina') {
            $slug = $menu->PostObject?->slug;

            return $slug ? route('web.pagina', ['slug' => $slug]) : null;
        }

        return $menu->url ?: null;
    }
}
