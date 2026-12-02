@section('title', 'Números da lista')
@section('breadcrumb', 'Painel de Controle / WhatsApp / ' . $listaTitulo)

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
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <a href="{{ route('listas.whatsapp') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Listas
            </a>

            <div class="relative w-full sm:w-72">
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-gray-400">
                    <i class="fas fa-search text-xs"></i>
                </span>
                <input
                    type="search"
                    wire:model.live.debounce.300ms="busca"
                    placeholder="Pesquisar por nome ou número..."
                    class="form-input pl-9"
                >
            </div>
        </div>

        <a href="{{ route('lista.numero.create', ['categoria' => $listaId]) }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Cadastrar Número
        </a>
    </div>

    <div class="card overflow-hidden">
        <div class="card-header">
            <h2 class="text-sm font-semibold text-gray-900">
                <i class="fab fa-whatsapp mr-1 text-emerald-500"></i>
                {{ $listaTitulo }}
            </h2>
            <span class="badge bg-marca-50 text-marca-700">{{ $numeros->total() }} número(s)</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-4 py-3">Nome</th>
                        <th class="px-4 py-3 text-center">Número</th>
                        <th class="px-4 py-3 text-center">Cadastro</th>
                        <th class="px-4 py-3 text-center">Autorizado</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse ($numeros as $numero)
                        @php
                            $ativo = (int) $numero->getRawOriginal('status') === 1;
                            $autorizado = (int) $numero->getRawOriginal('autorizacao') === 1;
                            $whatsapp = \App\Livewire\Admin\Whatsapp\Numeros\Index::whatsappUrl($numero);
                        @endphp
                        <tr wire:key="numero-{{ $numero->id }}" class="{{ $ativo ? '' : 'bg-amber-50/60' }}">
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $numero->nome }}</td>
                            <td class="px-4 py-3 text-center text-gray-600">{{ $numero->numero ?: '—' }}</td>
                            <td class="px-4 py-3 text-center text-gray-600">{{ $numero->created_at ?? '—' }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="badge {{ $autorizado ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $autorizado ? 'Sim' : 'Não' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <button
                                    type="button"
                                    wire:click="alternarStatus({{ $numero->id }})"
                                    wire:loading.attr="disabled"
                                    class="relative inline-flex h-6 w-11 items-center rounded-full transition focus:outline-none focus:ring-2 focus:ring-marca-500 focus:ring-offset-2 {{ $ativo ? 'bg-marca-500' : 'bg-gray-300' }}"
                                    title="{{ $ativo ? 'Desativar' : 'Ativar' }}"
                                >
                                    <span class="sr-only">Alternar status</span>
                                    <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition {{ $ativo ? 'translate-x-6' : 'translate-x-1' }}"></span>
                                </button>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    @if ($whatsapp)
                                        <a
                                            href="{{ $whatsapp }}"
                                            target="_blank"
                                            rel="noopener"
                                            class="btn btn-sm bg-emerald-500 text-white hover:bg-emerald-600"
                                            title="Abrir conversa"
                                        >
                                            <i class="fab fa-whatsapp"></i>
                                        </a>
                                    @endif
                                    <a
                                        href="{{ route('lista.numero.edit', ['id' => $numero->id]) }}"
                                        class="btn btn-secondary btn-sm"
                                        title="Editar número"
                                    >
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <button
                                        type="button"
                                        wire:click="confirmarExclusao({{ $numero->id }})"
                                        class="btn btn-danger btn-sm"
                                        title="Remover número"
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

        @if ($numeros->hasPages())
            <div class="border-t border-gray-200 px-4 py-3">
                {{ $numeros->links() }}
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
                        <h3 class="text-base font-semibold text-gray-900">Remover número</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            Tem certeza que deseja remover <b>{{ $numeroExcluir }}</b> desta lista?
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
