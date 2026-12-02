<?php

namespace App\Livewire\Admin\Newsletter\Emails;

use App\Models\Newsletter;
use App\Models\NewsletterCat;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.app')]
class Index extends Component
{
    use WithPagination;

    public int $categoria = 0;

    public ?int $listaId = null;

    public string $listaTitulo = '';

    #[Url(except: '')]
    public string $busca = '';

    public ?int $emailParaExcluir = null;

    public ?string $emailExcluir = null;

    public bool $modalExclusao = false;

    public ?string $mensagem = null;

    public function mount(string $categoria): void
    {
        $lista = NewsletterCat::find($categoria);

        abort_if(empty($lista), 404);

        $this->categoria = (int) $lista->id;
        $this->listaId = $lista->id;
        $this->listaTitulo = $lista->titulo;
    }

    public function updatingBusca(): void
    {
        $this->resetPage();
    }

    public function alternarStatus(int $id): void
    {
        $email = Newsletter::findOrFail($id);
        $novoStatus = ((int) $email->getRawOriginal('status') === 1) ? 0 : 1;

        $email->status = $novoStatus;
        $email->autorizacao = $novoStatus;
        $email->save();
    }

    public function confirmarExclusao(int $id): void
    {
        $email = Newsletter::find($id);

        if (empty($email)) {
            return;
        }

        $this->emailParaExcluir = $email->id;
        $this->emailExcluir = $email->email;
        $this->modalExclusao = true;
    }

    public function cancelarExclusao(): void
    {
        $this->modalExclusao = false;
        $this->emailParaExcluir = null;
        $this->emailExcluir = null;
    }

    public function excluir(): void
    {
        if (empty($this->emailParaExcluir)) {
            $this->cancelarExclusao();

            return;
        }

        $email = Newsletter::find($this->emailParaExcluir);

        if (empty($email)) {
            $this->cancelarExclusao();

            return;
        }

        $endereco = $email->email;
        $email->delete();

        $this->cancelarExclusao();
        $this->resetPage();

        $this->mensagem = 'O e-mail ' . $endereco . ' foi removido com sucesso!';
    }

    public function render()
    {
        $emails = Newsletter::query()
            ->where('categoria', $this->categoria)
            ->when($this->busca !== '', function ($query) {
                $query->where(function ($query) {
                    $query->where('nome', 'like', '%' . $this->busca . '%')
                        ->orWhere('email', 'like', '%' . $this->busca . '%');
                });
            })
            ->orderBy('created_at', 'DESC')
            ->paginate(25);

        return view('livewire.admin.newsletter.emails.index', [
            'emails' => $emails,
            'lista' => NewsletterCat::find($this->listaId),
        ]);
    }
}
