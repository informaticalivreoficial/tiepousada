<?php

namespace App\Livewire\Admin\Categorias;

use App\Models\CatPost;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('admin.layouts.app')]
class Form extends Component
{
    public ?int $categoriaId = null;

    public string $titulo = '';

    public string $tipo = '';

    public bool $status = true;

    public ?int $idPai = null;

    public ?string $tipoPai = null;

    public ?string $tituloPai = null;

    public bool $ehSubcategoria = false;

    public function mount(?CatPost $categoria = null, ?string $catpai = null): void
    {
        if ($categoria && $categoria->exists) {
            $this->categoriaId = $categoria->id;
            $this->titulo = (string) $categoria->titulo;
            $this->tipo = (string) $categoria->tipo;
            $this->status = (int) $categoria->getRawOriginal('status') === 1;
            $this->idPai = $categoria->id_pai;
            $this->ehSubcategoria = !empty($categoria->id_pai);

            if ($this->ehSubcategoria) {
                $pai = CatPost::find($categoria->id_pai);
                $this->tipoPai = $pai?->tipo;
                $this->tituloPai = $pai?->titulo;
                $this->tipo = (string) $this->tipoPai;
            }

            return;
        }

        if (!empty($catpai) && $catpai !== 'null') {
            $pai = CatPost::find($catpai);

            if ($pai) {
                $this->idPai = $pai->id;
                $this->tipoPai = $pai->tipo;
                $this->tituloPai = $pai->titulo;
                $this->tipo = (string) $pai->tipo;
                $this->ehSubcategoria = true;
            }
        }
    }

    public function rules(): array
    {
        return [
            'titulo' => 'required|string|min:3|max:191',
            'tipo' => $this->ehSubcategoria ? 'nullable' : 'required|in:artigo,noticia,pagina',
            'status' => 'boolean',
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'titulo' => 'título',
            'tipo' => 'tipo',
        ];
    }

    public function salvar()
    {
        $this->validate();

        $dados = [
            'titulo' => $this->titulo,
            'tipo' => $this->ehSubcategoria ? $this->tipoPai : $this->tipo,
            'status' => $this->status ? 1 : 0,
            'id_pai' => $this->ehSubcategoria ? $this->idPai : null,
        ];

        if ($this->categoriaId) {
            $categoria = CatPost::findOrFail($this->categoriaId);
            $categoria->fill($dados);
            $categoria->save();
            $categoria->setSlug();

            $mensagem = $this->ehSubcategoria ? 'Subcategoria atualizada com sucesso!' : 'Categoria atualizada com sucesso!';
        } else {
            $categoria = CatPost::create($dados);
            $categoria->setSlug();

            $mensagem = $this->ehSubcategoria ? 'Subcategoria cadastrada com sucesso!' : 'Categoria cadastrada com sucesso!';
        }

        session()->flash('message', $mensagem);
        session()->flash('color', 'success');

        return redirect()->route('categorias.edit', ['categoria' => $categoria->id]);
    }

    public function render()
    {
        return view('livewire.admin.categorias.form');
    }
}
