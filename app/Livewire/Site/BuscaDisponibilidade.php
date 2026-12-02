<?php

namespace App\Livewire\Site;

use Carbon\Carbon;
use Livewire\Component;

class BuscaDisponibilidade extends Component
{
    public string $checkin = '';

    public string $checkout = '';

    public string $adultos = '2';

    public string $criancas = '0';

    public ?int $apartamentoId = null;

    public function mount(?int $apartamentoId = null): void
    {
        $this->apartamentoId = $apartamentoId;
    }

    public function rules(): array
    {
        return [
            'checkin' => ['required', 'date_format:d/m/Y'],
            'checkout' => ['required', 'date_format:d/m/Y'],
            'adultos' => ['required', 'integer', 'min:1', 'max:6'],
            'criancas' => ['required', 'integer', 'min:0', 'max:6'],
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'checkin' => 'check-in',
            'checkout' => 'check-out',
            'adultos' => 'adultos',
            'criancas' => 'crianças',
        ];
    }

    protected function messages(): array
    {
        return [
            'checkin.date_format' => 'Informe o check-in no formato dd/mm/aaaa.',
            'checkout.date_format' => 'Informe o check-out no formato dd/mm/aaaa.',
        ];
    }

    public function buscar()
    {
        $this->validate();

        $checkin = Carbon::createFromFormat('d/m/Y', $this->checkin)->startOfDay();
        $checkout = Carbon::createFromFormat('d/m/Y', $this->checkout)->startOfDay();

        if ($checkin->lt(Carbon::today())) {
            $this->addError('checkin', 'A data do check-in não pode ser anterior a hoje.');

            return null;
        }

        if ($checkout->lt($checkin)) {
            $this->addError('checkout', 'A data do check-out deve ser igual ou posterior ao check-in.');

            return null;
        }

        $parametros = [
            'checkini' => $this->checkin,
            'checkouti' => $this->checkout,
            'adultos' => $this->adultos,
            'cri_0_5' => $this->criancas,
        ];

        if ($this->apartamentoId) {
            $parametros['apart_id'] = $this->apartamentoId;
        }

        return $this->redirect(route('web.reservar', $parametros), navigate: false);
    }

    public function render()
    {
        return view('livewire.site.busca-disponibilidade');
    }
}
