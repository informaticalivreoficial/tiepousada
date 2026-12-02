@php
    $tituloPagina = $reservaId ? 'Editar Reserva' : 'Cadastrar Reserva';
    $listaVoltar = $status === 1 ? 'reservas.pendentes' : 'reservas.finalizadas';
@endphp

@section('title', $tituloPagina)
@section('breadcrumb', 'Painel de Controle / Reservas / ' . ($reservaId ? 'Editar' : 'Cadastrar'))

<div class="space-y-5">
    @if ($mensagem)
        <div
            x-data="{ visivel: true }"
            x-show="visivel"
            x-cloak
            x-transition
            class="flex items-start justify-between gap-4 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"
        >
            <span>{{ $mensagem }}</span>
            <button type="button" x-on:click="visivel = false" class="shrink-0 opacity-70 hover:opacity-100" aria-label="Fechar">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    <form wire:submit="salvar" class="space-y-5">
        <div class="card">
            <div class="card-header">
                <h2 class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-store mr-1 text-marca-500"></i>
                    {{ $tituloPagina }}
                </h2>
                <a href="{{ route($listaVoltar) }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
            </div>

            <div class="card-body space-y-5">
                @if ($reservaId && $reserva)
                    <p class="rounded-md border border-secundaria-200 bg-secundaria-50 px-4 py-3 text-sm text-secundaria-800">
                        <i class="fas fa-ticket-alt mr-1"></i>
                        Código da reserva:
                        <b class="font-mono">{{ $reserva->codigo ?: '—' }}</b>
                    </p>
                @endif

                <div class="grid gap-5 md:grid-cols-3">
                    <div class="md:col-span-2">
                        <label class="form-label" for="cliente">Cliente <span class="text-red-500">*</span></label>
                        <select id="cliente" wire:model="cliente" class="form-select">
                            <option value="">Selecione o cliente</option>
                            @foreach ($clientes as $clienteCadastrado)
                                <option value="{{ $clienteCadastrado->id }}">
                                    {{ $clienteCadastrado->name }}{{ ! empty($clienteCadastrado->email) ? ' — ' . $clienteCadastrado->email : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('cliente')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label" for="status">Status</label>
                        <select id="status" wire:model="status" class="form-select">
                            <option value="1">Pendente</option>
                            <option value="0">Finalizada</option>
                        </select>
                        @error('status')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid gap-5 md:grid-cols-3">
                    <div>
                        <label class="form-label" for="apartamento">Apartamento</label>
                        <select id="apartamento" wire:model="apartamento" class="form-select">
                            <option value="">Não definido</option>
                            @foreach ($apartamentos as $apartamentoDisponivel)
                                <option value="{{ $apartamentoDisponivel->id }}">{{ $apartamentoDisponivel->titulo }}</option>
                            @endforeach
                        </select>
                        @error('apartamento')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label" for="adultos">Adultos</label>
                        <select id="adultos" wire:model="adultos" class="form-select">
                            @for ($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                        @error('adultos')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label" for="criancas05">Crianças de 0 a 5</label>
                        <select id="criancas05" wire:model="criancas05" class="form-select">
                            @for ($i = 0; $i <= 5; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                        @error('criancas05')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid gap-5 md:grid-cols-3">
                    <div>
                        <label class="form-label" for="checkin">Check-in</label>
                        <input
                            id="checkin"
                            type="text"
                            wire:model="checkin"
                            class="form-input"
                            placeholder="dd/mm/aaaa"
                            inputmode="numeric"
                        >
                        @error('checkin')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label" for="checkout">Check-out</label>
                        <input
                            id="checkout"
                            type="text"
                            wire:model="checkout"
                            class="form-input"
                            placeholder="dd/mm/aaaa"
                            inputmode="numeric"
                        >
                        @error('checkout')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label" for="valorVenda">Valor da venda</label>
                        <input
                            id="valorVenda"
                            type="text"
                            wire:model="valorVenda"
                            oninput="mascaraMoeda(event)"
                            class="form-input"
                            placeholder="R$ 0,00"
                        >
                        @error('valorVenda')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="form-label" for="notasAdicionais">Notas adicionais</label>
                    <textarea
                        id="notasAdicionais"
                        wire:model="notasAdicionais"
                        rows="4"
                        class="form-textarea"
                        placeholder="Observações da reserva..."
                    ></textarea>
                    @error('notasAdicionais')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-gray-200 px-5 py-4">
                <a href="{{ route($listaVoltar) }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                    <i class="fas fa-check"></i>
                    {{ $reservaId ? 'Salvar alterações' : 'Cadastrar reserva' }}
                </button>
            </div>
        </div>
    </form>
</div>
