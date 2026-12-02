<?php

namespace App\Livewire\Admin\Posts;

use App\Models\CatPost;
use App\Models\Post;
use App\Models\PostGb;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('admin.layouts.app')]
class Form extends Component
{
    use WithFileUploads;

    public ?int $postId = null;

    public string $titulo = '';

    public string $tipo = '';

    public ?int $autor = null;

    public bool $status = true;

    public ?int $categoria = null;

    public bool $comentarios = false;

    public string $publishAt = '';

    public string $tags = '';

    public string $content = '';

    public array $files = [];

    public ?string $mensagem = null;

    public function mount(?string $id = null): void
    {
        if (empty($id)) {
            $this->autor = auth()->id();

            return;
        }

        $post = Post::find($id);

        if (empty($post)) {
            return;
        }

        $this->postId = $post->id;
        $this->titulo = (string) $post->titulo;
        $this->tipo = (string) $post->tipo;
        $this->autor = $post->autor ? (int) $post->autor : null;
        $this->status = (int) $post->getRawOriginal('status') === 1;
        $this->categoria = $post->categoria ? (int) $post->categoria : null;
        $this->comentarios = (int) $post->getRawOriginal('comentarios') === 1;
        $this->publishAt = (string) ($post->publish_at ?? '');
        $this->tags = (string) ($post->tags ?? '');
        $this->content = (string) ($post->content ?? '');
    }

    public function updatedTipo(): void
    {
        // As categorias são específicas de cada tipo de post.
        $this->categoria = null;
    }

    public function updatedFiles(): void
    {
        $this->validate(['files.*' => 'image|max:8192']);
    }

    public function rules(): array
    {
        return [
            'titulo' => 'required|string|min:3|max:191',
            'tipo' => 'required|in:artigo,noticia,pagina',
            'autor' => 'required|integer|exists:users,id',
            'categoria' => 'required|integer|exists:cat_post,id',
            'status' => 'boolean',
            'comentarios' => 'boolean',
            'publishAt' => 'nullable|date_format:d/m/Y',
            'tags' => 'nullable|string|max:1000',
            'content' => 'nullable|string',
            'files' => 'nullable|array',
            'files.*' => 'image|max:8192',
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'titulo' => 'título',
            'tipo' => 'tipo',
            'autor' => 'autor',
            'categoria' => 'categoria',
            'publishAt' => 'data de publicação',
            'tags' => 'metatags',
            'files' => 'imagens',
            'files.*' => 'imagem',
        ];
    }

    public function salvar()
    {
        $this->validate();

        $secao = self::secaoDoTipo($this->tipo);

        $dados = [
            'titulo' => $this->titulo,
            'tipo' => $this->tipo,
            'autor' => $this->autor,
            'categoria' => $this->categoria,
            'status' => $this->status ? 1 : 0,
            'comentarios' => $this->comentarios ? 1 : 0,
            'publish_at' => $this->publishAt !== '' ? $this->publishAt : null,
            'tags' => $this->tags !== '' ? $this->tags : null,
            'content' => $this->content !== '' ? $this->content : null,
        ];

        if ($this->postId) {
            $post = Post::findOrFail($this->postId);
            $post->fill($dados);
            $post->save();
            $post->setSlug();

            $mensagem = 'Post atualizado com sucesso!';
        } else {
            $post = Post::create($dados);
            $post->setSlug();

            $mensagem = 'Post cadastrado com sucesso!';
        }

        $this->armazenarArquivos($post, $secao);

        session()->flash('message', $mensagem);
        session()->flash('color', 'success');

        return redirect()->route('posts.edit', ['id' => $post->id]);
    }

    public function definirCapa(int $imagemId): void
    {
        if (empty($this->postId)) {
            return;
        }

        $imagem = PostGb::where('post', $this->postId)->find($imagemId);

        if (empty($imagem)) {
            return;
        }

        PostGb::where('post', $this->postId)->update(['cover' => null]);

        $imagem->cover = 1;
        $imagem->save();

        $this->mensagem = 'Capa atualizada com sucesso!';
    }

    public function removerImagem(int $imagemId): void
    {
        if (empty($this->postId)) {
            return;
        }

        $imagem = PostGb::where('post', $this->postId)->find($imagemId);

        if (empty($imagem)) {
            return;
        }

        if (! empty($imagem->path)) {
            Storage::delete($imagem->path);
        }

        $imagem->delete();

        $this->mensagem = 'Imagem removida com sucesso!';
    }

    /**
     * Grava as novas imagens no diretório da seção e define a primeira como capa
     * quando o post ainda não possui uma.
     */
    private function armazenarArquivos(Post $post, string $secao): void
    {
        if (empty($this->files)) {
            return;
        }

        $temCapa = PostGb::where('post', $post->id)->where('cover', 1)->exists();

        foreach (array_values($this->files) as $indice => $arquivo) {
            $postGb = new PostGb();
            $postGb->post = $post->id;
            $postGb->path = $arquivo->storeAs(
                config('filesystems.prefixo') . $secao . '/' . $post->id,
                Str::slug($this->titulo) . '-' . str_replace('.', '', microtime(true)) . '-' . $indice . '.' . $arquivo->extension()
            );

            if (! $temCapa) {
                $postGb->cover = 1;
                $temCapa = true;
            }

            $postGb->save();
        }

        $this->files = [];
    }

    public static function secaoDoTipo(?string $tipo): string
    {
        return match ($tipo) {
            'noticia' => 'noticias',
            'pagina' => 'paginas',
            default => 'artigos',
        };
    }

    public function render()
    {
        $post = $this->postId
            ? Post::with(['images', 'categoriaObject'])->find($this->postId)
            : null;

        $categorias = empty($this->tipo)
            ? collect()
            : CatPost::query()
                ->whereNull('id_pai')
                ->where('tipo', $this->tipo)
                ->with(['children' => fn ($query) => $query->orderBy('titulo')])
                ->orderBy('titulo')
                ->get();

        $usuarios = User::query()
            ->where(function ($query) {
                $query->where('admin', 1)->orWhere('editor', 1);
            })
            ->orderBy('name')
            ->get();

        return view('livewire.admin.posts.form', [
            'post' => $post,
            'categorias' => $categorias,
            'usuarios' => $usuarios,
        ]);
    }
}
