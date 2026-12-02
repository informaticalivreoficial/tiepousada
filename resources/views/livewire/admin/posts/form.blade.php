@php
    $rotulosTipo = [
        'artigo' => 'Artigo',
        'noticia' => 'Notícia',
        'pagina' => 'Página',
    ];
    $tituloPagina = $postId
        ? 'Editar ' . ($rotulosTipo[$tipo] ?? 'Post')
        : 'Cadastrar Post';
@endphp

@section('title', $tituloPagina)
@section('breadcrumb', 'Painel de Controle / Posts / ' . ($postId ? 'Editar' : 'Cadastrar'))

<div x-data="{ aba: 'conteudo' }" class="space-y-5">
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

    <form wire:submit="salvar" enctype="multipart/form-data" class="space-y-5">
        <div class="card">
            <div class="card-header">
                <h2 class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-pen mr-1 text-marca-500"></i>
                    {{ $tituloPagina }}
                </h2>
                <a href="{{ route('posts.' . \App\Livewire\Admin\Posts\Form::secaoDoTipo($tipo)) }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
            </div>

            {{-- Abas sem jQuery --}}
            <div class="border-b border-gray-200 px-5">
                <nav class="-mb-px flex gap-4">
                    <button
                        type="button"
                        x-on:click="aba = 'conteudo'"
                        class="border-b-2 px-1 py-3 text-sm font-medium transition"
                        x-bind:class="aba === 'conteudo' ? 'border-marca-500 text-marca-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                    >
                        <i class="fas fa-file-alt mr-1"></i> Conteúdo
                    </button>
                    <button
                        type="button"
                        x-on:click="aba = 'imagens'"
                        class="border-b-2 px-1 py-3 text-sm font-medium transition"
                        x-bind:class="aba === 'imagens' ? 'border-marca-500 text-marca-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                    >
                        <i class="fas fa-images mr-1"></i> Imagens
                        @if ($post && $post->images->isNotEmpty())
                            <span class="badge ml-1 bg-marca-50 text-marca-700">{{ $post->images->count() }}</span>
                        @endif
                    </button>
                </nav>
            </div>

            <div class="card-body space-y-5">
                {{-- Aba conteúdo --}}
                <div x-show="aba === 'conteudo'" x-cloak class="space-y-5">
                    <div class="grid gap-5 md:grid-cols-4">
                        <div class="md:col-span-2">
                            <label class="form-label" for="titulo">Título <span class="text-red-500">*</span></label>
                            <input
                                id="titulo"
                                type="text"
                                wire:model="titulo"
                                class="form-input"
                                placeholder="Título do post"
                                autocomplete="off"
                            >
                            @error('titulo')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label" for="autor">Autor <span class="text-red-500">*</span></label>
                            <select id="autor" wire:model="autor" class="form-select">
                                <option value="">Selecione o autor</option>
                                @foreach ($usuarios as $usuario)
                                    <option value="{{ $usuario->id }}">{{ $usuario->name }}</option>
                                @endforeach
                            </select>
                            @error('autor')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label" for="status">Status</label>
                            <select id="status" wire:model="status" class="form-select">
                                <option value="1">Publicado</option>
                                <option value="0">Rascunho</option>
                            </select>
                            @error('status')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid gap-5 md:grid-cols-4">
                        <div>
                            <label class="form-label" for="tipo">Tipo <span class="text-red-500">*</span></label>
                            <select id="tipo" wire:model.live="tipo" class="form-select">
                                <option value="">Selecione</option>
                                <option value="artigo">Artigo</option>
                                <option value="noticia">Notícia</option>
                                <option value="pagina">Página</option>
                            </select>
                            @error('tipo')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label" for="categoria">
                                Categoria <span class="text-red-500">*</span>
                                <a href="{{ route('categorias.index') }}" class="ml-1 text-xs font-normal text-marca-600 hover:underline">
                                    (gerenciar categorias)
                                </a>
                            </label>
                            <select
                                id="categoria"
                                wire:model="categoria"
                                class="form-select disabled:bg-gray-100 disabled:text-gray-500"
                                {{ empty($tipo) ? 'disabled' : '' }}
                            >
                                <option value="">
                                    {{ empty($tipo) ? 'Selecione o tipo primeiro' : 'Selecione a categoria' }}
                                </option>
                                @foreach ($categorias as $categoriaRaiz)
                                    @if ($categoriaRaiz->children->isNotEmpty())
                                        <optgroup label="{{ $categoriaRaiz->titulo }}">
                                            @foreach ($categoriaRaiz->children as $subcategoria)
                                                <option value="{{ $subcategoria->id }}">{{ $subcategoria->titulo }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endif
                                @endforeach
                            </select>
                            @if (! empty($tipo) && $categorias->isEmpty())
                                <p class="form-help">Nenhuma categoria cadastrada para este tipo.</p>
                            @endif
                            @error('categoria')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label" for="comentarios">Permitir comentários</label>
                            <select id="comentarios" wire:model="comentarios" class="form-select">
                                <option value="1">Sim</option>
                                <option value="0">Não</option>
                            </select>
                            @error('comentarios')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label" for="publishAt">Agendar publicação</label>
                            <input
                                id="publishAt"
                                type="text"
                                wire:model="publishAt"
                                class="form-input"
                                placeholder="dd/mm/aaaa"
                                inputmode="numeric"
                            >
                            <p class="form-help">Deixe em branco para publicar imediatamente.</p>
                            @error('publishAt')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="form-label" for="tags">MetaTags</label>
                        <input
                            id="tags"
                            type="text"
                            wire:model="tags"
                            class="form-input"
                            placeholder="Separe as tags por vírgula. Ex.: pousada, serra, lazer"
                            autocomplete="off"
                        >
                        @error('tags')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label" for="content">Conteúdo</label>
                        <textarea
                            id="content"
                            wire:model="content"
                            rows="16"
                            class="form-textarea"
                            placeholder="Conteúdo do post..."
                        ></textarea>
                        <p class="form-help">
                            O editor rico (Summernote) saiu junto com o jQuery. Por enquanto, o conteúdo é editado como texto/HTML.
                        </p>
                        @error('content')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Aba imagens --}}
                <div x-show="aba === 'imagens'" x-cloak class="space-y-5">
                    <div>
                        <label class="form-label" for="files">Adicionar imagens</label>

                        <div class="rounded-md border border-dashed border-gray-300 bg-gray-50 p-4">
                            <input
                                id="files"
                                type="file"
                                wire:model="files"
                                multiple
                                accept="image/png,image/jpeg,image/webp"
                                class="block w-full text-sm text-gray-600 file:mr-3 file:rounded-md file:border-0 file:bg-marca-500 file:px-3 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-marca-600"
                            >

                            <div class="mt-3 flex items-center gap-3 text-xs text-gray-500">
                                <span wire:loading wire:target="files"><i class="fas fa-spinner fa-spin mr-1"></i> Enviando...</span>
                                <span>JPG, PNG ou WebP, até 8 MB por imagem.</span>
                            </div>

                            @error('files')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                            @error('files.*')
                                <p class="form-error">{{ $message }}</p>
                            @enderror

                            @if (count($files) > 0)
                                <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
                                    @foreach ($files as $arquivo)
                                        <div class="overflow-hidden rounded-md border border-gray-200 bg-white" wire:key="novo-arquivo-{{ $loop->index }}">
                                            @if ($arquivo->isPreviewable())
                                                <img src="{{ $arquivo->temporaryUrl() }}" alt="Pré-visualização" class="h-28 w-full object-cover">
                                            @else
                                                <div class="flex h-28 w-full items-center justify-center bg-gray-50 px-2 text-center text-xs text-gray-500">
                                                    {{ $arquivo->getClientOriginalName() }}
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    @if ($post && $post->images->isNotEmpty())
                        <div>
                            <h3 class="mb-3 text-sm font-semibold text-gray-900">
                                Imagens cadastradas
                                <span class="text-xs font-normal text-gray-500">({{ $post->images->count() }})</span>
                            </h3>

                            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                                @foreach ($post->images as $imagem)
                                    <div class="overflow-hidden rounded-md border border-gray-200 bg-white shadow-sm" wire:key="imagem-{{ $imagem->id }}">
                                        <div class="relative">
                                            <img src="{{ $imagem->url_image }}" alt="Imagem do post" class="h-40 w-full object-cover">
                                            @if ($imagem->cover)
                                                <span class="absolute left-2 top-2 badge bg-emerald-500 text-white">
                                                    <i class="fas fa-check mr-1"></i> Capa
                                                </span>
                                            @endif
                                        </div>

                                        <div class="flex items-center justify-between gap-2 border-t border-gray-100 px-2 py-2">
                                            <button
                                                type="button"
                                                wire:click="definirCapa({{ $imagem->id }})"
                                                wire:loading.attr="disabled"
                                                class="btn btn-secondary btn-sm"
                                                title="Definir como capa"
                                                {{ $imagem->cover ? 'disabled' : '' }}
                                            >
                                                <i class="fas fa-check"></i> Capa
                                            </button>
                                            <button
                                                type="button"
                                                wire:click="removerImagem({{ $imagem->id }})"
                                                wire:loading.attr="disabled"
                                                wire:confirm="Remover esta imagem do post?"
                                                class="btn btn-danger btn-sm"
                                                title="Remover imagem"
                                            >
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @elseif ($post)
                        <p class="rounded-md border border-dashed border-gray-300 bg-gray-50 px-4 py-3 text-sm text-gray-500">
                            Nenhuma imagem cadastrada ainda.
                        </p>
                    @else
                        <p class="rounded-md border border-dashed border-gray-300 bg-gray-50 px-4 py-3 text-sm text-gray-500">
                            As imagens podem ser enviadas depois de salvar o post.
                        </p>
                    @endif
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-gray-200 px-5 py-4">
                <a href="{{ route('posts.' . \App\Livewire\Admin\Posts\Form::secaoDoTipo($tipo)) }}" class="btn btn-secondary">
                    Cancelar
                </a>
                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                    <i class="fas fa-check"></i>
                    {{ $postId ? 'Salvar alterações' : 'Cadastrar agora' }}
                </button>
            </div>
        </div>
    </form>
</div>
