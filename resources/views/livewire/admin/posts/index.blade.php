@section('title', $tituloPagina)
@section('breadcrumb', 'Painel de Controle / ' . $tituloPagina)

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

        <a href="{{ route('posts.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Cadastrar Post
        </a>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-4 py-3 text-center">Capa</th>
                        <th class="px-4 py-3">Título</th>
                        <th class="px-4 py-3">Categoria</th>
                        <th class="px-4 py-3 text-center">Views</th>
                        <th class="px-4 py-3 text-center">Imagens</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse ($posts as $post)
                        @php
                            $ativo = (int) $post->status === 1;
                            $destaque = (int) $post->destaque === 1;
                            $linkPublico = \App\Livewire\Admin\Posts\Index::linkPublico($post);
                        @endphp
                        <tr wire:key="post-{{ $post->id }}" class="{{ $ativo ? '' : 'bg-amber-50/60' }}">
                            <td class="px-4 py-3 text-center">
                                <button
                                    type="button"
                                    x-on:click="preview = '{{ $post->nocover() }}'"
                                    class="inline-block overflow-hidden rounded-md ring-1 ring-gray-200 focus:outline-none focus:ring-2 focus:ring-marca-500"
                                    title="Ampliar capa"
                                >
                                    <img src="{{ $post->cover() }}" alt="{{ $post->titulo }}" class="h-12 w-20 object-cover">
                                </button>
                            </td>
                            <td class="px-4 py-3">
                                <span class="font-medium text-gray-900">
                                    @if ($destaque)
                                        <i class="fas fa-award mr-1 text-amber-500" title="Destaque"></i>
                                    @endif
                                    {{ $post->titulo }}
                                </span>
                                @if (!empty($post->slug))
                                    <span class="mt-0.5 block truncate text-xs text-gray-400">{{ $post->slug }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-600">
                                {{ $post->categoriaObject?->titulo ?? '—' }}
                            </td>
                            <td class="px-4 py-3 text-center text-gray-600">{{ $post->views }}</td>
                            <td class="px-4 py-3 text-center text-gray-600">{{ $post->countimages() }}</td>
                            <td class="px-4 py-3 text-center">
                                <button
                                    type="button"
                                    wire:click="alternarStatus({{ $post->id }})"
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
                                    <button
                                        type="button"
                                        wire:click="marcarDestaque({{ $post->id }})"
                                        wire:loading.attr="disabled"
                                        class="btn {{ $destaque ? 'bg-amber-500 text-white hover:bg-amber-600' : 'btn-secondary' }} btn-sm"
                                        title="Marcar como destaque"
                                    >
                                        <i class="fas fa-award"></i>
                                    </button>
                                    <a
                                        href="{{ route('posts.edit', ['id' => $post->id]) }}"
                                        class="btn btn-secondary btn-sm"
                                        title="Editar"
                                    >
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    @if ($linkPublico)
                                        <a
                                            href="{{ $linkPublico }}"
                                            target="_blank"
                                            rel="noopener"
                                            class="btn btn-secondary btn-sm"
                                            title="Ver no site"
                                        >
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                    @endif
                                    <button
                                        type="button"
                                        wire:click="confirmarExclusao({{ $post->id }})"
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

        @if ($posts->hasPages())
            <div class="border-t border-gray-200 px-4 py-3">
                {{ $posts->links() }}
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
                        <h3 class="text-base font-semibold text-gray-900">Remover post</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            Tem certeza que deseja excluir este post? Essa ação não pode ser desfeita.
                        </p>
                        @if ($imagensVinculadas > 0)
                            <p class="mt-2 rounded-md bg-amber-50 px-3 py-2 text-sm text-amber-800">
                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                Ele possui {{ $imagensVinculadas }} imagem(ns). Todas serão removidas.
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

    {{-- Preview da capa --}}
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
