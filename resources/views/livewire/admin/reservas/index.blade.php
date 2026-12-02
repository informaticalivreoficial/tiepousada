@section('title', $tituloPagina)
@section('breadcrumb', 'Painel de Controle / ' . $tituloPagina)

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

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="relative w-full sm:max-w-sm">
            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-gray-400">
                <i class="fas fa-search text-xs"></i>
            </span>
            <input
                type="search"
                wire:model.live.debounce.300ms="busca"
                placeholder="Pesquisar por código, nome ou e-mail..."
                class="form-input pl-9"
            >
        </div>

        <a href="{{ route('reservas.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Cadastrar Reserva
        </a>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-4 py-3 text-center">Código</th>
                        <th class="px-4 py-3">Cliente</th>
                        <th class="px-4 py-3">Apartamento</th>
                        <th class="px-4 py-3 text-center">Check-in</th>
                        <th class="px-4 py-3 text-center">Check-out</th>
                        <th class="px-4 py-3 text-center">Hóspedes</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse ($reservas as $reserva)
                        @php $pendente = (int) $reserva->status === 1; @endphp
                        <tr wire:key="reserva-{{ $reserva->id }}" class="{{ $pendente ? '' : 'bg-gray-50/70' }}">
                            <td class="px-4 py-3 text-center">
                                <span class="badge bg-marca-50 font-mono text-marca-700">{{ $reserva->codigo ?: '—' }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="font-medium text-gray-900">{{ $reserva->userObject?->name ?? 'Cliente removido' }}</span>
                                @if (! empty($reserva->userObject?->email))
                                    <span class="mt-0.5 block text-xs text-gray-500">{{ $reserva->userObject->email }}</span>
                                @endif
                                @if (! empty($reserva->userObject?->id))
                                    <a
                                        href="{{ route('users.view', ['id' => $reserva->userObject->id]) }}"
                                        class="mt-0.5 inline-flex items-center gap-1 text-xs text-marca-600 hover:text-marca-700"
                                    >
                                        <i class="fas fa-external-link-alt text-[10px]"></i> Ver cliente
                                    </a>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-600">
                                {{ $reserva->apartamentoObject?->titulo ?? 'Não definido' }}
                            </td>
                            <td class="px-4 py-3 text-center text-gray-600">{{ $reserva->checkin ?: '—' }}</td>
                            <td class="px-4 py-3 text-center text-gray-600">{{ $reserva->checkout ?: '—' }}</td>
                            <td class="px-4 py-3 text-center text-gray-600">
                                {{ $reserva->adultos }} adulto(s)
                                @if ((int) $reserva->criancas_0_5 > 0)
                                    <span class="block text-xs text-gray-400">{{ $reserva->criancas_0_5 }} criança(s) 0–5</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <button
                                    type="button"
                                    wire:click="alternarStatus({{ $reserva->id }})"
                                    wire:loading.attr="disabled"
                                    class="relative inline-flex h-6 w-11 items-center rounded-full transition focus:outline-none focus:ring-2 focus:ring-marca-500 focus:ring-offset-2 {{ $pendente ? 'bg-amber-400' : 'bg-emerald-500' }}"
                                    title="{{ $pendente ? 'Marcar como finalizada' : 'Voltar para pendente' }}"
                                >
                                    <span class="sr-only">Alternar status</span>
                                    <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition {{ $pendente ? 'translate-x-1' : 'translate-x-6' }}"></span>
                                </button>
                                <span class="mt-1 block text-xs {{ $pendente ? 'text-amber-600' : 'text-emerald-600' }}">
                                    {{ $pendente ? 'Pendente' : 'Finalizada' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a
                                        href="{{ route('reservas.edit', ['id' => $reserva->id]) }}"
                                        class="btn btn-secondary btn-sm"
                                        title="Editar reserva"
                                    >
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <button
                                        type="button"
                                        wire:click="confirmarExclusao({{ $reserva->id }})"
                                        class="btn btn-danger btn-sm"
                                        title="Remover reserva"
                                    >
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-gray-500">
                                <i class="fas fa-inbox mb-2 block text-2xl text-gray-300"></i>
                                Não foram encontrados registros.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($reservas->hasPages())
            <div class="border-t border-gray-200 px-4 py-3">
                {{ $reservas->links() }}
            </div>
        @endif
    </div>

    {{-- Modal de exclusão --}}
    @if ($modalExclusao)
        <div
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            wire:click.self="cancelarExclusao"
        >
            <div class="w-full max-w-md rounded-lg bg-white p-6 shadow-xl">
                <div class="flex items-start gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600">
                        <i class="fas fa-exclamation-triangle"></i>
                    </span>
                    <div>
                        <h3 class="text-base font-semibold text-gray-900">Remover reserva</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            Tem certeza que deseja excluir esta reserva? Essa ação não pode ser desfeita.
                        </p>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-2">
                    <button type="button" wire:click="cancelarExclusao" class="btn btn-secondary">
                        Cancelar
                    </button>
                    <button type="button" wire:click="excluir" wire:loading.attr="disabled" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Excluir agora
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
