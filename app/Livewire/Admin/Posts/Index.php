<?php

namespace App\Livewire\Admin\Posts;

use App\Models\Menu;
use App\Models\Post;
use App\Models\PostGb;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.app')]
class Index extends Component
{
    use WithPagination;

    public string $secao = 'artigos';

    public string $tipo = 'artigo';

    public string $tituloPagina = 'Artigos';

    #[Url(except: '')]
    public string $busca = '';

    public ?int $postParaExcluir = null;

    public bool $modalExclusao = false;

    public int $imagensVinculadas = 0;

    public ?string $mensagem = null;

    public ?string $mensagemErro = null;

    public function mount(): void
    {
        $secoes = [
            'artigos' => ['tipo' => 'artigo', 'titulo' => 'Artigos'],
            'noticias' => ['tipo' => 'noticia', 'titulo' => 'Notícias'],
            'paginas' => ['tipo' => 'pagina', 'titulo' => 'Páginas'],
        ];

        $rota = request()->route();
        $secao = $rota && isset($rota->defaults['secao']) ? $rota->defaults['secao'] : request()->segment(2);

        if (! is_string($secao) || ! array_key_exists($secao, $secoes)) {
            $secao = 'artigos';
        }

        $this->secao = $secao;
        $this->tipo = $secoes[$secao]['tipo'];
        $this->tituloPagina = $secoes[$secao]['titulo'];
    }

    public function updatingBusca(): void
    {
        $this->resetPage();
    }

    public function alternarStatus(int $id): void
    {
        $post = Post::findOrFail($id);
        $post->status = ((int) $post->getRawOriginal('status') === 1) ? 0 : 1;
        $post->save();
    }

    public function marcarDestaque(int $id): void
    {
        $post = Post::findOrFail($id);

        // O destaque é único em todo o site.
        Post::where('id', '!=', $post->id)->update(['destaque' => null]);

        $post->destaque = 1;
        $post->save();

        $this->mensagem = 'O post "' . $post->titulo . '" foi marcado como destaque.';
    }

    public function confirmarExclusao(int $id): void
    {
        $post = Post::find($id);

        if (empty($post)) {
            return;
        }

        $this->mensagemErro = null;

        if (Menu::where('post', $post->id)->exists()) {
            $this->mensagemErro = 'O post "' . $post->titulo . '" está vinculado a um item do menu. Remova o vínculo antes de excluí-lo.';
            $this->modalExclusao = false;
            $this->postParaExcluir = null;

            return;
        }

        $this->postParaExcluir = $post->id;
        $this->imagensVinculadas = PostGb::where('post', $post->id)->count();
        $this->modalExclusao = true;
    }

    public function cancelarExclusao(): void
    {
        $this->modalExclusao = false;
        $this->postParaExcluir = null;
        $this->imagensVinculadas = 0;
    }

    public function excluir(): void
    {
        if (empty($this->postParaExcluir)) {
            $this->cancelarExclusao();

            return;
        }

        $post = Post::with('images')->find($this->postParaExcluir);

        if (empty($post)) {
            $this->cancelarExclusao();

            return;
        }

        if (Menu::where('post', $post->id)->exists()) {
            $this->mensagemErro = 'O post "' . $post->titulo . '" está vinculado a um item do menu. Remova o vínculo antes de excluí-lo.';
            $this->cancelarExclusao();

            return;
        }

        $titulo = $post->titulo;
        $secao = self::secaoDoTipo((string) $post->tipo);

        foreach ($post->images as $imagem) {
            if (! empty($imagem->path)) {
                Storage::delete($imagem->path);
            }
        }

        Storage::deleteDirectory(config('filesystems.prefixo') . $secao . '/' . $post->id);

        $post->delete();

        $this->cancelarExclusao();
        $this->resetPage();

        $this->mensagem = 'O post "' . $titulo . '" foi removido com sucesso!';
    }

    public function render()
    {
        $posts = Post::query()
            ->where('tipo', $this->tipo)
            ->with('categoriaObject')
            ->when($this->busca !== '', function ($query) {
                $query->where('titulo', 'like', '%' . $this->busca . '%');
            })
            ->orderBy('status', 'ASC')
            ->orderBy('created_at', 'DESC')
            ->paginate(15);

        return view('livewire.admin.posts.index', [
            'posts' => $posts,
        ]);
    }

    /**
     * Devolve a seção (pasta/rota) usada por cada tipo de post.
     */
    public static function secaoDoTipo(?string $tipo): string
    {
        return match ($tipo) {
            'noticia' => 'noticias',
            'pagina' => 'paginas',
            default => 'artigos',
        };
    }

    /**
     * Monta a URL pública do post conforme o tipo.
     */
    public static function linkPublico(Post $post): ?string
    {
        if (empty($post->slug)) {
            return null;
        }

        return match ($post->tipo) {
            'artigo' => route('web.blog.artigo', ['slug' => $post->slug]),
            'noticia' => route('web.noticia', ['slug' => $post->slug]),
            'pagina' => route('web.pagina', ['slug' => $post->slug]),
            default => null,
        };
    }
}
