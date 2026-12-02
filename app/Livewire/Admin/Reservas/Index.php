<?php

namespace App\Livewire\Admin\Reservas;

use App\Models\Reservas;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.app')]
class Index extends Component
{
    use WithPagination;

    public int $status = 1;

    public string $secao = 'pendentes';

    public string $tituloPagina = 'Reservas Pendentes';

    #[Url(except: '')]
    public string $busca = '';

    public ?int $reservaParaExcluir = null;

    public bool $modalExclusao = false;

    public ?string $mensagem = null;

    public function mount(): void
    {
        $rota = request()->route();
        $secao = $rota && isset($rota->defaults['secao']) ? $rota->defaults['secao'] : request()->segment(2);

        $this->status = $secao === 'reservas-finalizadas' ? 0 : 1;
        $this->secao = $this->status === 1 ? 'pendentes' : 'finalizadas';
        $this->tituloPagina = $this->status === 1 ? 'Reservas Pendentes' : 'Reservas Finalizadas';
    }

    public function updatingBusca(): void
    {
        $this->resetPage();
    }

    public function alternarStatus(int $id): void
    {
        $reserva = Reservas::findOrFail($id);
        $reserva->status = ((int) $reserva->getRawOriginal('status') === 1) ? 0 : 1;
        $reserva->save();
    }

    public function confirmarExclusao(int $id): void
    {
        $reserva = Reservas::find($id);

        if (empty($reserva)) {
            return;
        }

        $this->reservaParaExcluir = $reserva->id;
        $this->modalExclusao = true;
    }

    public function cancelarExclusao(): void
    {
        $this->modalExclusao = false;
        $this->reservaParaExcluir = null;
    }

    public function excluir(): void
    {
        if (empty($this->reservaParaExcluir)) {
            $this->cancelarExclusao();

            return;
        }

        $reserva = Reservas::find($this->reservaParaExcluir);

        if (empty($reserva)) {
            $this->cancelarExclusao();

            return;
        }

        $codigo = $reserva->codigo;
        $reserva->delete();

        $this->cancelarExclusao();
        $this->resetPage();

        $this->mensagem = 'A reserva ' . $codigo . ' foi removida com sucesso!';
    }

    public function render()
    {
        $reservas = Reservas::query()
            ->where('status', $this->status)
            ->with(['userObject', 'apartamentoObject'])
            ->when($this->busca !== '', function ($query) {
                $query->where(function ($query) {
                    $query->where('codigo', 'like', '%' . $this->busca . '%')
                        ->orWhereHas('userObject', function ($query) {
                            $query->where('name', 'like', '%' . $this->busca . '%')
                                ->orWhere('email', 'like', '%' . $this->busca . '%');
                        });
                });
            })
            ->orderBy('created_at', 'DESC')
            ->paginate(15);

        return view('livewire.admin.reservas.index', [
            'reservas' => $reservas,
        ]);
    }
}
