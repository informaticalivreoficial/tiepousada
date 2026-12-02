<?php

namespace App\Livewire\Admin\Usuarios;

use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.app')]
class Index extends Component
{
    use WithPagination;

    public string $secao = 'clientes';

    public string $tituloPagina = 'Clientes';

    #[Url(except: '')]
    public string $busca = '';

    public ?int $usuarioParaExcluir = null;

    public ?string $nomeParaExcluir = null;

    public int $postsVinculados = 0;

    public int $reservasVinculadas = 0;

    public bool $modalExclusao = false;

    public ?string $mensagem = null;

    public ?string $mensagemErro = null;

    public function mount(): void
    {
        $rota = request()->route();
        $secao = $rota && isset($rota->defaults['secao']) ? $rota->defaults['secao'] : 'clientes';

        $this->secao = $secao === 'time' ? 'time' : 'clientes';
        $this->tituloPagina = $this->secao === 'time' ? 'Time' : 'Clientes';
    }

    public function updatingBusca(): void
    {
        $this->resetPage();
    }

    public function alternarStatus(int $id): void
    {
        $usuario = User::findOrFail($id);
        $usuario->status = ((int) $usuario->getRawOriginal('status') === 1) ? 0 : 1;
        $usuario->save();
    }

    public function confirmarExclusao(int $id): void
    {
        $this->mensagemErro = null;

        $usuario = User::withCount(['posts', 'reservas'])->find($id);

        if (empty($usuario)) {
            return;
        }

        if ($usuario->id === auth()->id()) {
            $this->mensagemErro = 'Você não pode excluir a sua própria conta.';

            return;
        }

        if ((int) $usuario->superadmin === 1) {
            $this->mensagemErro = 'Você não pode excluir um Super Administrador.';

            return;
        }

        $this->usuarioParaExcluir = $usuario->id;
        $this->nomeParaExcluir = $usuario->name;
        $this->postsVinculados = $usuario->posts_count;
        $this->reservasVinculadas = $usuario->reservas_count;
        $this->modalExclusao = true;
    }

    public function cancelarExclusao(): void
    {
        $this->modalExclusao = false;
        $this->usuarioParaExcluir = null;
        $this->nomeParaExcluir = null;
        $this->postsVinculados = 0;
        $this->reservasVinculadas = 0;
    }

    public function excluir(): void
    {
        if (empty($this->usuarioParaExcluir)) {
            $this->cancelarExclusao();

            return;
        }

        $usuario = User::find($this->usuarioParaExcluir);

        if (empty($usuario)) {
            $this->cancelarExclusao();

            return;
        }

        if ($usuario->id === auth()->id()) {
            $this->mensagemErro = 'Você não pode excluir a sua própria conta.';
            $this->cancelarExclusao();

            return;
        }

        if ((int) $usuario->superadmin === 1) {
            $this->mensagemErro = 'Você não pode excluir um Super Administrador.';
            $this->cancelarExclusao();

            return;
        }

        $nome = $usuario->name;

        if (! empty($usuario->avatar)) {
            Storage::delete($usuario->avatar);
        }

        // Posts (autor) e reservas (cliente) são removidos em cascata pelas FKs.
        $usuario->delete();

        $this->cancelarExclusao();
        $this->resetPage();

        $this->mensagem = 'O usuário ' . $nome . ' foi removido com sucesso!';
    }

    public function render()
    {
        $consulta = $this->secao === 'time'
            ? User::query()->where(function ($query) {
                $query->where('admin', 1)->orWhere('editor', 1);
            })
            : User::query()->where('client', 1);

        $usuarios = $consulta
            ->when($this->busca !== '', function ($query) {
                $query->where(function ($query) {
                    $query->where('name', 'like', '%' . $this->busca . '%')
                        ->orWhere('email', 'like', '%' . $this->busca . '%');
                });
            })
            ->withCount(['posts', 'reservas'])
            ->orderBy($this->secao === 'time' ? 'name' : 'created_at', $this->secao === 'time' ? 'ASC' : 'DESC')
            ->orderBy('status', 'ASC')
            ->paginate($this->secao === 'time' ? 12 : 15);

        return view($this->secao === 'time' ? 'livewire.admin.usuarios.time' : 'livewire.admin.usuarios.index', [
            'usuarios' => $usuarios,
        ]);
    }

    public static function avatarUrl(User $usuario): string
    {
        if (! empty($usuario->avatar) && Storage::disk()->exists($usuario->avatar)) {
            return Storage::url($usuario->avatar);
        }

        return match ($usuario->genero) {
            'masculino' => asset('backend/assets/images/avatar5.png'),
            'feminino' => asset('backend/assets/images/avatar3.png'),
            default => asset('backend/assets/images/image.jpg'),
        };
    }

    public static function whatsappUrl(User $usuario): ?string
    {
        return ! empty($usuario->whatsapp) ? \App\Helpers\WhatsApp::getNumZap($usuario->whatsapp) : null;
    }

    /**
     * Super Administradores só podem ser gerenciados por outro Super Administrador.
     */
    public static function podeGerenciar(User $alvo): bool
    {
        if ((int) $alvo->superadmin === 1 && (int) (auth()->user()->superadmin ?? 0) !== 1) {
            return false;
        }

        return true;
    }
}
