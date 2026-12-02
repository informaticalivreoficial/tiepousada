@section('title', 'Slides')
@section('breadcrumb', 'Painel de Controle / Slides')

<div x-data="{ preview: null }" class="space-y-5">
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

        <a href="{{ route('slides.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Cadastrar Novo
        </a>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-4 py-3">Imagem</th>
                        <th class="px-4 py-3">Título</th>
                        <th class="px-4 py-3 text-center">Criado em</th>
                        <th class="px-4 py-3 text-center">Expira em</th>
                        <th class="px-4 py-3 text-center">Link</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse ($slides as $slide)
                        @php
                            $ativo = (int) $slide->getRawOriginal('status') === 1;
                            $expirou = \App\Livewire\Admin\Slides\Index::expirado($slide->getRawOriginal('expira'));
                        @endphp
                        <tr wire:key="slide-{{ $slide->id }}" class="{{ $ativo ? '' : 'bg-amber-50/60' }}">
                            <td class="px-4 py-3">
                                <button
                                    type="button"
                                    x-on:click="preview = '{{ $slide->getimagem() }}'"
                                    class="block overflow-hidden rounded-md ring-1 ring-gray-200 focus:outline-none focus:ring-2 focus:ring-marca-500"
                                    title="Ampliar imagem"
                                >
                                    <img src="{{ $slide->getimagem() }}" alt="{{ $slide->titulo }}" class="h-12 w-24 object-cover">
                                </button>
                            </td>
                            <td class="px-4 py-3">
                                <span class="font-medium text-gray-900">{{ $slide->titulo }}</span>
                                @if (!empty($slide->categoria))
                                    <span class="mt-0.5 block text-xs text-gray-500">{{ $slide->categoria }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center text-gray-600">{{ $slide->created_at ?? '—' }}</td>
                            <td class="px-4 py-3 text-center">
                                @if (!empty($slide->getRawOriginal('expira')))
                                    <span class="badge {{ $expirou ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }}">
                                        {{ \Illuminate\Support\Carbon::parse($slide->getRawOriginal('expira'))->format('d/m/Y') }}
                                    </span>
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if (!empty($slide->link))
                                    <a href="{{ $slide->link }}" target="_blank" rel="noopener" class="text-marca-600 hover:text-marca-700" title="Abrir link">
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                @else
                                    <span class="text-gray-300"><i class="fas fa-unlink"></i></span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <button
                                    type="button"
                                    wire:click="alternarStatus({{ $slide->id }})"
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
                                    <a
                                        href="{{ route('slides.edit', ['slide' => $slide->id]) }}"
                                        class="btn btn-secondary btn-sm"
                                        title="Editar"
                                    >
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <button
                                        type="button"
                                        wire:click="confirmarExclusao({{ $slide->id }})"
                                        class="btn btn-danger btn-sm"
                                        title="Remover"
                                    >
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-gray-500">
                                <i class="fas fa-inbox mb-2 block text-2xl text-gray-300"></i>
                                Não foram encontrados registros.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($slides->hasPages())
            <div class="border-t border-gray-200 px-4 py-3">
                {{ $slides->links() }}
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
                        <h3 class="text-base font-semibold text-gray-900">Remover slide</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            Tem certeza que deseja excluir este slide? A imagem vinculada também será removida.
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

    {{-- Preview da imagem --}}
    <div
        x-show="preview"
        x-cloak
        x-transition.opacity
        x-on:click.self="preview = null"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4"
    >
        <img :src="preview" alt="Pré-visualização" class="max-h-[85vh] max-w-full rounded-lg shadow-2xl">
        <button
            type="button"
            x-on:click="preview = null"
            class="absolute right-4 top-4 flex h-10 w-10 items-center justify-center rounded-full bg-white/90 text-gray-700 shadow hover:bg-white"
            aria-label="Fechar"
        >
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>
