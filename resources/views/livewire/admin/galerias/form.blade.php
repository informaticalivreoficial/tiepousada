@section('title', $galeriaId ? 'Editar Galeria' : 'Cadastrar Galeria')
@section('breadcrumb', 'Painel de Controle / Galerias / ' . ($galeriaId ? 'Editar' : 'Cadastrar'))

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

    <form wire:submit="salvar" enctype="multipart/form-data" class="space-y-5">
        <div class="card">
            <div class="card-header">
                <h2 class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-images mr-1 text-marca-500"></i>
                    {{ $galeriaId ? 'Editar galeria' : 'Nova galeria' }}
                </h2>
                <a href="{{ route('galerias.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
            </div>

            <div class="card-body space-y-5">
                <div class="grid gap-5 md:grid-cols-4">
                    <div class="md:col-span-3">
                        <label class="form-label" for="titulo">Título <span class="text-red-500">*</span></label>
                        <input
                            id="titulo"
                            type="text"
                            wire:model="titulo"
                            class="form-input"
                            placeholder="Título da galeria"
                            autocomplete="off"
                        >
                        @error('titulo')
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

                <div>
                    <label class="form-label" for="content">Conteúdo</label>
                    <textarea
                        id="content"
                        wire:model="content"
                        rows="5"
                        class="form-textarea"
                        placeholder="Conteúdo da galeria..."
                    ></textarea>
                    <p class="form-help">O editor rico será reavaliado em uma etapa futura; por enquanto, use texto simples.</p>
                    @error('content')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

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

                @if ($galeria && $galeria->images->isNotEmpty())
                    <div>
                        <h3 class="mb-3 text-sm font-semibold text-gray-900">
                            Imagens cadastradas
                            <span class="text-xs font-normal text-gray-500">({{ $galeria->images->count() }})</span>
                        </h3>

                        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                            @foreach ($galeria->images as $imagem)
                                <div class="overflow-hidden rounded-md border border-gray-200 bg-white shadow-sm" wire:key="imagem-{{ $imagem->id }}">
                                    <div class="relative">
                                        <img src="{{ $imagem->url_image }}" alt="Imagem da galeria" class="h-40 w-full object-cover">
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
                                            class="btn btn-secondary btn-sm {{ $imagem->cover ? 'opacity-50' : '' }}"
                                            title="Definir como capa"
                                            {{ $imagem->cover ? 'disabled' : '' }}
                                        >
                                            <i class="fas fa-check"></i> Capa
                                        </button>
                                        <button
                                            type="button"
                                            wire:click="removerImagem({{ $imagem->id }})"
                                            wire:loading.attr="disabled"
                                            wire:confirm="Remover esta imagem da galeria?"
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
                @endif
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-gray-200 px-5 py-4">
                <a href="{{ route('galerias.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                    <i class="fas fa-check"></i>
                    {{ $galeriaId ? 'Salvar alterações' : 'Cadastrar galeria' }}
                </button>
            </div>
        </div>
    </form>
</div>
