<?php

namespace App\Livewire\Admin\Reservas;

use App\Models\Apartamento;
use App\Models\Reservas;
use App\Models\User;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('admin.layouts.app')]
class Form extends Component
{
    public ?int $reservaId = null;

    public ?int $cliente = null;

    public ?int $apartamento = null;

    public int $status = 1;

    public string $checkin = '';

    public string $checkout = '';

    public int $adultos = 1;

    public int $criancas05 = 0;

    public ?string $valorVenda = null;

    public string $notasAdicionais = '';

    public ?string $mensagem = null;

    public function mount(?string $id = null): void
    {
        if (empty($id)) {
            return;
        }

        $reserva = Reservas::find($id);

        if (empty($reserva)) {
            return;
        }

        $this->reservaId = $reserva->id;
        $this->cliente = $reserva->cliente ? (int) $reserva->cliente : null;
        $this->apartamento = $reserva->apartamento ? (int) $reserva->apartamento : null;
        $this->status = (int) $reserva->getRawOriginal('status') === 1 ? 1 : 0;
        $this->checkin = (string) ($reserva->checkin ?? '');
        $this->checkout = (string) ($reserva->checkout ?? '');
        $this->adultos = (int) ($reserva->adultos ?: 1);
        $this->criancas05 = (int) ($reserva->criancas_0_5 ?: 0);
        $this->valorVenda = $reserva->valor_venda ? 'R$ ' . $reserva->valor_venda : null;
        $this->notasAdicionais = (string) ($reserva->notasadicionais ?? '');
    }

    public function rules(): array
    {
        return [
            'cliente' => 'required|integer|exists:users,id',
            'apartamento' => 'nullable|integer|exists:apartamentos,id',
            'status' => 'required|in:0,1',
            'checkin' => 'nullable|date_format:d/m/Y',
            'checkout' => 'nullable|date_format:d/m/Y',
            'adultos' => 'required|integer|min:1|max:5',
            'criancas05' => 'required|integer|min:0|max:5',
            'valorVenda' => 'nullable|string|max:50',
            'notasAdicionais' => 'nullable|string|max:5000',
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'cliente' => 'cliente',
            'apartamento' => 'apartamento',
            'status' => 'status',
            'checkin' => 'check-in',
            'checkout' => 'check-out',
            'adultos' => 'adultos',
            'criancas05' => 'crianças de 0 a 5',
            'valorVenda' => 'valor da venda',
            'notasAdicionais' => 'notas adicionais',
        ];
    }

    public function salvar()
    {
        $this->validate();

        if ($this->checkin !== '' && $this->checkout !== '') {
            $entrada = Carbon::createFromFormat('d/m/Y', $this->checkin);
            $saida = Carbon::createFromFormat('d/m/Y', $this->checkout);

            if ($saida->lte($entrada)) {
                $this->addError('checkout', 'O check-out deve ser posterior ao check-in.');

                return null;
            }
        }

        $dados = [
            'cliente' => $this->cliente,
            'apartamento' => $this->apartamento ?: null,
            'status' => $this->status,
            'adultos' => $this->adultos,
            'criancas_0_5' => $this->criancas05,
            'checkin' => $this->checkin !== '' ? $this->checkin : null,
            'checkout' => $this->checkout !== '' ? $this->checkout : null,
            'valor_venda' => ! empty($this->valorVenda) ? $this->valorVenda : null,
            'notasadicionais' => $this->notasAdicionais !== '' ? $this->notasAdicionais : null,
        ];

        if ($this->reservaId) {
            $reserva = Reservas::findOrFail($this->reservaId);
            $reserva->fill($dados);
            $reserva->save();

            $mensagem = 'Reserva atualizada com sucesso!';
        } else {
            $dados['codigo'] = $this->gerarCodigo();

            $reserva = Reservas::create($dados);

            $mensagem = 'Reserva cadastrada com sucesso!';
        }

        session()->flash('message', $mensagem);
        session()->flash('color', 'success');

        return redirect()->route('reservas.edit', ['id' => $reserva->id]);
    }

    /**
     * Gera um código único no mesmo formato usado pelo formulário público.
     */
    private function gerarCodigo(): string
    {
        do {
            $codigo = '00' . rand(1, 100000);
        } while (Reservas::where('codigo', $codigo)->exists());

        return $codigo;
    }

    public function render()
    {
        $reserva = $this->reservaId
            ? Reservas::with(['userObject', 'apartamentoObject'])->find($this->reservaId)
            : null;

        $clientes = User::query()
            ->where('client', 1)
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        $apartamentos = Apartamento::query()
            ->where(function ($query) use ($reserva) {
                $query->where('status', 1);

                if ($reserva && $reserva->apartamento) {
                    $query->orWhere('id', $reserva->apartamento);
                }
            })
            ->orderBy('titulo')
            ->get();

        return view('livewire.admin.reservas.form', [
            'reserva' => $reserva,
            'clientes' => $clientes,
            'apartamentos' => $apartamentos,
        ]);
    }
}
