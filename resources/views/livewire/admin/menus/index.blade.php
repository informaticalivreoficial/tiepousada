@section('title', 'Menus')
@section('breadcrumb', 'Painel de Controle / Menus')

@php
    $destino = fn ($item) => \App\Livewire\Admin\Menus\Index::destino($item);
    $rotulosTipo = ['pagina' => 'Página', 'url' => 'URL'];
@endphp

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

    @if ($mensagemErro)
        <div
            x-data="{ visivel: true }"
            x-show="visivel"
            x-cloak
            x-transition
            class="flex items-start justify-between gap-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"
        >
            <span>{{ $mensagemErro }}</span>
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

        <a href="{{ route('menus.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Cadastrar Link
        </a>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-4 py-3">Título</th>
                        <th class="px-4 py-3 text-center">Tipo</th>
                        <th class="px-4 py-3 text-center">Destino</th>
                        <th class="px-4 py-3 text-center">Link</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse ($menus as $menu)
                        @php
                            $menuAtivo = (int) $menu->getRawOriginal('status') === 1;
                            $menuDestino = $destino($menu);
                        @endphp
                        <tr wire:key="menu-{{ $menu->id }}" class="{{ $menuAtivo ? '' : 'bg-amber-50/60' }}">
                            <td class="px-4 py-3 font-semibold text-gray-900">
                                <i class="fas fa-link mr-2 text-marca-500"></i>{{ $menu->titulo }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="badge bg-marca-50 text-marca-700">
                                    {{ $rotulosTipo[$menu->getRawOriginal('tipo')] ?? '—' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center text-gray-600">
                                {{ (int) $menu->getRawOriginal('target') === 1 ? 'Nova janela' : 'Mesma janela' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if ($menuDestino)
                                    <a
                                        href="{{ $menuDestino }}"
                                        target="_blank"
                                        rel="noopener"
                                        class="text-marca-600 hover:text-marca-700"
                                        title="Abrir destino"
                                    >
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                @else
                                    <span class="text-gray-300" title="Sem destino"><i class="fas fa-unlink"></i></span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <button
                                    type="button"
                                    wire:click="alternarStatus({{ $menu->id }})"
                                    wire:loading.attr="disabled"
                                    class="relative inline-flex h-6 w-11 items-center rounded-full transition focus:outline-none focus:ring-2 focus:ring-marca-500 focus:ring-offset-2 {{ $menuAtivo ? 'bg-marca-500' : 'bg-gray-300' }}"
                                    title="{{ $menuAtivo ? 'Desativar' : 'Ativar' }}"
                                >
                                    <span class="sr-only">Alternar status</span>
                                    <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition {{ $menuAtivo ? 'translate-x-6' : 'translate-x-1' }}"></span>
                                </button>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a
                                        href="{{ route('menus.create', ['catpai' => $menu->id]) }}"
                                        class="btn btn-secondary btn-sm"
                                        title="Criar sub link"
                                    >
                                        <i class="fas fa-plus"></i>
                                    </a>
                                    <a
                                        href="{{ route('menus.edit', ['menu' => $menu->id]) }}"
                                        class="btn btn-secondary btn-sm"
                                        title="Editar"
                                    >
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <button
                                        type="button"
                                        wire:click="confirmarExclusao({{ $menu->id }})"
                                        class="btn btn-danger btn-sm"
                                        title="Remover"
                                    >
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        @foreach ($menu->children as $submenu)
                            @php
                                $subAtivo = (int) $submenu->getRawOriginal('status') === 1;
                                $subDestino = $destino($submenu);
                            @endphp
                            <tr wire:key="submenu-{{ $submenu->id }}" class="{{ $subAtivo ? 'bg-gray-50/60' : 'bg-amber-50/60' }}">
                                <td class="py-3 pl-10 pr-4 text-gray-800">
                                    <i class="fas fa-level-up-alt mr-2 rotate-90 text-xs text-secundaria-500"></i>{{ $submenu->titulo }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="badge bg-gray-100 text-gray-600">
                                        {{ $rotulosTipo[$submenu->getRawOriginal('tipo')] ?? '—' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center text-gray-600">
                                    {{ (int) $submenu->getRawOriginal('target') === 1 ? 'Nova janela' : 'Mesma janela' }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if ($subDestino)
                                        <a
                                            href="{{ $subDestino }}"
                                            target="_blank"
                                            rel="noopener"
                                            class="text-marca-600 hover:text-marca-700"
                                            title="Abrir destino"
                                        >
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                    @else
                                        <span class="text-gray-300" title="Sem destino"><i class="fas fa-unlink"></i></span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <button
                                        type="button"
                                        wire:click="alternarStatus({{ $submenu->id }})"
                                        wire:loading.attr="disabled"
                                        class="relative inline-flex h-6 w-11 items-center rounded-full transition focus:outline-none focus:ring-2 focus:ring-marca-500 focus:ring-offset-2 {{ $subAtivo ? 'bg-marca-500' : 'bg-gray-300' }}"
                                        title="{{ $subAtivo ? 'Desativar' : 'Ativar' }}"
                                    >
                                        <span class="sr-only">Alternar status</span>
                                        <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition {{ $subAtivo ? 'translate-x-6' : 'translate-x-1' }}"></span>
                                    </button>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <a
                                            href="{{ route('menus.edit', ['menu' => $submenu->id]) }}"
                                            class="btn btn-secondary btn-sm"
                                            title="Editar"
                                        >
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <button
                                            type="button"
                                            wire:click="confirmarExclusao({{ $submenu->id }})"
                                            class="btn btn-danger btn-sm"
                                            title="Remover"
                                        >
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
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

        @if ($menus->hasPages())
            <div class="border-t border-gray-200 px-4 py-3">
                {{ $menus->links() }}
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
                        <h3 class="text-base font-semibold text-gray-900">Remover link</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            Tem certeza que deseja excluir este link do menu?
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
