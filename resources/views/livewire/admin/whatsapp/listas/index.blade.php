@section('title', 'Listas de WhatsApp')
@section('breadcrumb', 'Painel de Controle / WhatsApp / Listas')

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
                placeholder="Pesquisar por título..."
                class="form-input pl-9"
            >
        </div>

        <a href="{{ route('lista.whatsapp.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Cadastrar Lista
        </a>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-4 py-3">Lista</th>
                        <th class="px-4 py-3 text-center">Números</th>
                        <th class="px-4 py-3 text-center">Criada em</th>
                        <th class="px-4 py-3 text-center">Padrão</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse ($listas as $lista)
                        @php
                            $ativa = (int) $lista->getRawOriginal('status') === 1;
                            $padrao = (int) $lista->getRawOriginal('sistema') === 1;
                        @endphp
                        <tr wire:key="lista-{{ $lista->id }}" class="{{ $ativa ? '' : 'bg-amber-50/60' }}">
                            <td class="px-4 py-3">
                                <span class="font-medium text-gray-900">
                                    <i class="fab fa-whatsapp mr-2 text-emerald-500"></i>{{ $lista->titulo }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center text-gray-600">{{ $lista->whatsapp_count }}</td>
                            <td class="px-4 py-3 text-center text-gray-600">{{ $lista->created_at ?? '—' }}</td>
                            <td class="px-4 py-3 text-center">
                                <button
                                    type="button"
                                    wire:click="marcarPadrao({{ $lista->id }})"
                                    wire:loading.attr="disabled"
                                    class="btn {{ $padrao ? 'bg-amber-500 text-white hover:bg-amber-600' : 'btn-secondary' }} btn-sm"
                                    title="{{ $padrao ? 'Lista padrão' : 'Marcar como padrão' }}"
                                >
                                    <i class="fas fa-magnet"></i>
                                </button>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <button
                                    type="button"
                                    wire:click="alternarStatus({{ $lista->id }})"
                                    wire:loading.attr="disabled"
                                    class="relative inline-flex h-6 w-11 items-center rounded-full transition focus:outline-none focus:ring-2 focus:ring-marca-500 focus:ring-offset-2 {{ $ativa ? 'bg-marca-500' : 'bg-gray-300' }}"
                                    title="{{ $ativa ? 'Desativar' : 'Ativar' }}"
                                >
                                    <span class="sr-only">Alternar status</span>
                                    <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition {{ $ativa ? 'translate-x-6' : 'translate-x-1' }}"></span>
                                </button>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a
                                        href="{{ route('lista.whatsapp.edit', ['id' => $lista->id]) }}"
                                        class="btn btn-secondary btn-sm"
                                        title="Editar lista"
                                    >
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <a
                                        href="{{ route('lista.numeros', ['categoria' => $lista->id]) }}"
                                        class="btn btn-secondary btn-sm"
                                        title="Ver números"
                                    >
                                        <i class="fas fa-search"></i>
                                    </a>
                                    <button
                                        type="button"
                                        wire:click="confirmarExclusao({{ $lista->id }})"
                                        class="btn btn-danger btn-sm"
                                        title="Remover lista"
                                    >
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-gray-500">
                                <i class="fas fa-inbox mb-2 block text-2xl text-gray-300"></i>
                                Não foram encontrados registros.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($listas->hasPages())
            <div class="border-t border-gray-200 px-4 py-3">
                {{ $listas->links() }}
            </div>
        @endif
    </div>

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
                        <h3 class="text-base font-semibold text-gray-900">Remover lista</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            Tem certeza que deseja excluir esta lista de números?
                        </p>
                        @if ($numerosVinculados > 0)
                            <p class="mt-2 rounded-md bg-amber-50 px-3 py-2 text-sm text-amber-800">
                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                Ela possui {{ $numerosVinculados }} número(s) cadastrado(s). Todos serão removidos.
                            </p>
                        @endif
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
