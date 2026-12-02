@php
    $tituloPagina = $categoriaId
        ? ($ehSubcategoria ? 'Editar Subcategoria' : 'Editar Categoria')
        : ($ehSubcategoria ? 'Cadastrar Subcategoria' : 'Cadastrar Categoria');
@endphp

@section('title', $tituloPagina)
@section('breadcrumb', 'Painel de Controle / Categorias / ' . ($categoriaId ? 'Editar' : 'Cadastrar'))

<div class="space-y-5">
    <form wire:submit="salvar" class="space-y-5">
        <div class="card">
            <div class="card-header">
                <h2 class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-folder mr-1 text-marca-500"></i>
                    {{ $tituloPagina }}
                </h2>
                <a href="{{ route('categorias.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
            </div>

            <div class="card-body space-y-5">
                @if ($ehSubcategoria && $tituloPai)
                    <p class="rounded-md border border-secundaria-200 bg-secundaria-50 px-4 py-3 text-sm text-secundaria-800">
                        <i class="fas fa-level-up-alt mr-1 rotate-90"></i>
                        Subcategoria de <b>{{ $tituloPai }}</b>.
                    </p>
                @endif

                <div class="grid gap-5 md:grid-cols-3">
                    <div class="md:col-span-2">
                        <label class="form-label" for="titulo">Título da categoria <span class="text-red-500">*</span></label>
                        <input
                            id="titulo"
                            type="text"
                            wire:model="titulo"
                            class="form-input"
                            placeholder="Ex.: Dicas de viagem"
                            autocomplete="off"
                        >
                        @error('titulo')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label" for="tipo">Tipo <span class="text-red-500">*</span></label>
                        @if ($ehSubcategoria)
                            <input id="tipo" type="text" value="{{ $tipoPai }}" class="form-input bg-gray-100 text-gray-500" disabled>
                            <p class="form-help">O tipo é herdado da categoria pai.</p>
                        @else
                            <select id="tipo" wire:model="tipo" class="form-select">
                                <option value="">Selecione</option>
                                <option value="artigo">Artigo</option>
                                <option value="noticia">Notícia</option>
                                <option value="pagina">Página</option>
                            </select>
                        @endif
                        @error('tipo')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid gap-5 md:grid-cols-3">
                    <div>
                        <label class="form-label" for="status">Exibir no site?</label>
                        <select id="status" wire:model="status" class="form-select">
                            <option value="1">Sim</option>
                            <option value="0">Não</option>
                        </select>
                        @error('status')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-gray-200 px-5 py-4">
                <a href="{{ route('categorias.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                    <i class="fas fa-check"></i>
                    {{ $categoriaId ? 'Salvar alterações' : 'Salvar agora' }}
                </button>
            </div>
        </div>
    </form>
</div>
