@section('title', 'Categorias')
@section('breadcrumb', 'Painel de Controle / Categorias')

@php
    $rotulosTipo = [
        'artigo' => 'Artigo',
        'noticia' => 'Notícia',
        'pagina' => 'Página',
    ];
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

        <a href="{{ route('categorias.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Cadastrar Categoria
        </a>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-4 py-3">Categoria</th>
                        <th class="px-4 py-3 text-center">Tipo</th>
                        <th class="px-4 py-3 text-center">Posts</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center">Criada em</th>
                        <th class="px-4 py-3 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse ($categorias as $categoria)
                        @php $categoriaAtiva = (int) $categoria->getRawOriginal('status') === 1; @endphp
                        <tr wire:key="categoria-{{ $categoria->id }}" class="{{ $categoriaAtiva ? '' : 'bg-amber-50/60' }}">
                            <td class="px-4 py-3">
                                <span class="font-semibold text-gray-900">
                                    <i class="fas fa-folder mr-2 text-marca-500"></i>{{ $categoria->titulo }}
                                </span>
                                @if (!empty($categoria->slug))
                                    <span class="mt-0.5 block truncate text-xs text-gray-400">{{ $categoria->slug }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="badge bg-marca-50 text-marca-700">
                                    {{ $rotulosTipo[$categoria->tipo] ?? ucfirst((string) $categoria->tipo) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center text-gray-600">{{ $categoria->countposts() }}</td>
                            <td class="px-4 py-3 text-center">
                                <button
                                    type="button"
                                    wire:click="alternarStatus({{ $categoria->id }})"
                                    wire:loading.attr="disabled"
                                    class="relative inline-flex h-6 w-11 items-center rounded-full transition focus:outline-none focus:ring-2 focus:ring-marca-500 focus:ring-offset-2 {{ $categoriaAtiva ? 'bg-marca-500' : 'bg-gray-300' }}"
                                    title="{{ $categoriaAtiva ? 'Desativar' : 'Ativar' }}"
                                >
                                    <span class="sr-only">Alternar status</span>
                                    <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition {{ $categoriaAtiva ? 'translate-x-6' : 'translate-x-1' }}"></span>
                                </button>
                            </td>
                            <td class="px-4 py-3 text-center text-gray-600">{{ $categoria->created_at?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a
                                        href="{{ route('categorias.create', ['catpai' => $categoria->id]) }}"
                                        class="btn btn-secondary btn-sm"
                                        title="Criar subcategoria"
                                    >
                                        <i class="fas fa-plus"></i>
                                    </a>
                                    <a
                                        href="{{ route('categorias.edit', ['categoria' => $categoria->id]) }}"
                                        class="btn btn-secondary btn-sm"
                                        title="Editar"
                                    >
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <button
                                        type="button"
                                        wire:click="confirmarExclusao({{ $categoria->id }})"
                                        class="btn btn-danger btn-sm"
                                        title="Remover"
                                    >
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        @foreach ($categoria->children as $subcategoria)
                            @php $subcategoriaAtiva = (int) $subcategoria->getRawOriginal('status') === 1; @endphp
                            <tr wire:key="subcategoria-{{ $subcategoria->id }}" class="{{ $subcategoriaAtiva ? 'bg-gray-50/60' : 'bg-amber-50/60' }}">
                                <td class="py-3 pl-10 pr-4">
                                    <span class="text-gray-800">
                                        <i class="fas fa-level-up-alt mr-2 rotate-90 text-xs text-secundaria-500"></i>{{ $subcategoria->titulo }}
                                    </span>
                                    @if (!empty($subcategoria->slug))
                                        <span class="mt-0.5 block truncate pl-6 text-xs text-gray-400">{{ $subcategoria->slug }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="badge bg-gray-100 text-gray-600">
                                        {{ $rotulosTipo[$subcategoria->tipo] ?? ucfirst((string) $subcategoria->tipo) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center text-gray-600">{{ $subcategoria->countposts() }}</td>
                                <td class="px-4 py-3 text-center">
                                    <button
                                        type="button"
                                        wire:click="alternarStatus({{ $subcategoria->id }})"
                                        wire:loading.attr="disabled"
                                        class="relative inline-flex h-6 w-11 items-center rounded-full transition focus:outline-none focus:ring-2 focus:ring-marca-500 focus:ring-offset-2 {{ $subcategoriaAtiva ? 'bg-marca-500' : 'bg-gray-300' }}"
                                        title="{{ $subcategoriaAtiva ? 'Desativar' : 'Ativar' }}"
                                    >
                                        <span class="sr-only">Alternar status</span>
                                        <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition {{ $subcategoriaAtiva ? 'translate-x-6' : 'translate-x-1' }}"></span>
                                    </button>
                                </td>
                                <td class="px-4 py-3 text-center text-gray-600">{{ $subcategoria->created_at?->format('d/m/Y') }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <a
                                            href="{{ route('categorias.edit', ['categoria' => $subcategoria->id]) }}"
                                            class="btn btn-secondary btn-sm"
                                            title="Editar"
                                        >
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <button
                                            type="button"
                                            wire:click="confirmarExclusao({{ $subcategoria->id }})"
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

        @if ($categorias->hasPages())
            <div class="border-t border-gray-200 px-4 py-3">
                {{ $categorias->links() }}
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
                        <h3 class="text-base font-semibold text-gray-900">Remover categoria</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            Tem certeza que deseja excluir esta categoria?
                        </p>
                        @if ($postsVinculados > 0)
                            <p class="mt-2 rounded-md bg-amber-50 px-3 py-2 text-sm text-amber-800">
                                <i class="fas fa-triangle-exclamation mr-1"></i>
                                Ela possui {{ $postsVinculados }} post(s). Ao excluir, os posts vinculados também serão removidos.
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
