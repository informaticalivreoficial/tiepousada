<?php

namespace App\Livewire\Admin\Menus;

use App\Models\Menu;
use App\Models\Post;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('admin.layouts.app')]
class Form extends Component
{
    public ?int $menuId = null;

    public string $titulo = '';

    public string $tipo = '';

    public bool $status = true;

    public string $target = '';

    public string $post = '';

    public string $url = '';

    public ?int $idPai = null;

    public ?string $tituloPai = null;

    public bool $ehSubLink = false;

    public function mount(?Menu $menu = null, ?string $catpai = null): void
    {
        if ($menu && $menu->exists) {
            $this->menuId = $menu->id;
            $this->titulo = (string) $menu->titulo;
            $this->tipo = (string) $menu->getRawOriginal('tipo');
            $this->status = (int) $menu->getRawOriginal('status') === 1;
            $this->target = $menu->getRawOriginal('target') !== null ? (string) $menu->getRawOriginal('target') : '';
            $this->post = $menu->post !== null ? (string) $menu->post : '';
            $this->url = (string) $menu->url;
            $this->idPai = $menu->id_pai;
            $this->ehSubLink = !empty($menu->id_pai);

            if ($this->ehSubLink) {
                $this->tituloPai = Menu::where('id', $menu->id_pai)->value('titulo');
            }

            return;
        }

        if (!empty($catpai) && $catpai !== 'null') {
            $pai = Menu::find($catpai);

            if ($pai) {
                $this->idPai = $pai->id;
                $this->tituloPai = $pai->titulo;
                $this->ehSubLink = true;
            }
        }
    }

    public function updatedTipo(string $valor): void
    {
        if ($valor === 'pagina') {
            $this->url = '';
        }

        if ($valor === 'url') {
            $this->post = '';
        }
    }

    public function rules(): array
    {
        $rules = [
            'titulo' => 'required|string|min:3|max:191',
            'tipo' => 'required|in:pagina,url',
            'status' => 'boolean',
            'target' => 'nullable|in:0,1',
        ];

        if ($this->tipo === 'pagina') {
            $rules['post'] = 'required|integer';
        }

        if ($this->tipo === 'url') {
            $rules['url'] = 'required|string|max:255';
        }

        return $rules;
    }

    protected function validationAttributes(): array
    {
        return [
            'titulo' => 'título',
            'tipo' => 'tipo',
            'post' => 'página',
            'url' => 'URL',
            'target' => 'destino',
        ];
    }

    public function salvar()
    {
        $this->validate();

        $dados = [
            'titulo' => $this->titulo,
            'tipo' => $this->tipo,
            'status' => $this->status ? 1 : 0,
            'target' => $this->target !== '' ? (int) $this->target : null,
            'post' => $this->tipo === 'pagina' && $this->post !== '' ? (int) $this->post : null,
            'url' => $this->tipo === 'url' && $this->url !== '' ? $this->url : null,
            'id_pai' => $this->ehSubLink ? $this->idPai : null,
        ];

        if ($this->menuId) {
            $menu = Menu::findOrFail($this->menuId);
            $menu->fill($dados);
            $menu->save();

            $mensagem = $this->ehSubLink ? 'Sub link atualizado com sucesso!' : 'Link atualizado com sucesso!';
        } else {
            $menu = Menu::create($dados);

            $mensagem = $this->ehSubLink ? 'Sub link cadastrado com sucesso!' : 'Link cadastrado com sucesso!';
        }

        session()->flash('message', $mensagem);
        session()->flash('color', 'success');

        return redirect()->route('menus.edit', ['menu' => $menu->id]);
    }

    public function render()
    {
        $paginas = Post::where('tipo', 'pagina')->postson()->orderBy('titulo')->get();

        return view('livewire.admin.menus.form', [
            'paginas' => $paginas,
        ]);
    }
}
