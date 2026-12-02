@php
    $tituloPagina = $menuId
        ? ($ehSubLink ? 'Editar Sub Link' : 'Editar Link')
        : ($ehSubLink ? 'Cadastrar Sub Link' : 'Cadastrar Link');
@endphp

@section('title', $tituloPagina)
@section('breadcrumb', 'Painel de Controle / Menus / ' . ($menuId ? 'Editar' : 'Cadastrar'))

<div class="space-y-5">
    <form wire:submit="salvar" class="space-y-5">
        <div class="card">
            <div class="card-header">
                <h2 class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-link mr-1 text-marca-500"></i>
                    {{ $tituloPagina }}
                </h2>
                <a href="{{ route('menus.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
            </div>

            <div class="card-body space-y-5">
                @if ($ehSubLink && $tituloPai)
                    <p class="rounded-md border border-secundaria-200 bg-secundaria-50 px-4 py-3 text-sm text-secundaria-800">
                        <i class="fas fa-level-up-alt mr-1 rotate-90"></i>
                        Sub link de <b>{{ $tituloPai }}</b>.
                    </p>
                @endif

                <div class="grid gap-5 md:grid-cols-4">
                    <div class="md:col-span-2">
                        <label class="form-label" for="titulo">Título do link <span class="text-red-500">*</span></label>
                        <input
                            id="titulo"
                            type="text"
                            wire:model="titulo"
                            class="form-input"
                            placeholder="Ex.: Acomodações"
                            autocomplete="off"
                        >
                        @error('titulo')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label" for="tipo">Tipo <span class="text-red-500">*</span></label>
                        <select id="tipo" wire:model.live="tipo" class="form-select">
                            <option value="">Selecione</option>
                            <option value="pagina">Página</option>
                            <option value="url">URL</option>
                        </select>
                        @error('tipo')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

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

                <div class="grid gap-5 md:grid-cols-4">
                    <div class="md:col-span-2">
                        @if ($tipo === 'pagina')
                            <label class="form-label" for="post">Página <span class="text-red-500">*</span></label>
                            <select id="post" wire:model="post" class="form-select">
                                <option value="">Selecione a página</option>
                                @foreach ($paginas as $pagina)
                                    <option value="{{ $pagina->id }}">{{ $pagina->titulo }}</option>
                                @endforeach
                            </select>
                            @if ($paginas->isEmpty())
                                <p class="form-help">Nenhuma página publicada disponível.</p>
                            @endif
                            @error('post')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        @elseif ($tipo === 'url')
                            <label class="form-label" for="url">URL <span class="text-red-500">*</span></label>
                            <input
                                id="url"
                                type="text"
                                wire:model="url"
                                class="form-input"
                                placeholder="https://www.exemplo.com"
                                autocomplete="off"
                            >
                            @error('url')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        @else
                            <label class="form-label">Destino</label>
                            <p class="rounded-md border border-dashed border-gray-300 bg-gray-50 px-4 py-3 text-sm text-gray-500">
                                Selecione o tipo <b>Página</b> ou <b>URL</b> para definir o destino do link.
                            </p>
                        @endif
                    </div>

                    <div>
                        <label class="form-label" for="target">Destino</label>
                        <select id="target" wire:model="target" class="form-select">
                            <option value="">Selecione</option>
                            <option value="1">Nova janela</option>
                            <option value="0">Mesma janela</option>
                        </select>
                        @error('target')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-gray-200 px-5 py-4">
                <a href="{{ route('menus.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                    <i class="fas fa-check"></i>
                    {{ $menuId ? 'Salvar alterações' : 'Salvar agora' }}
                </button>
            </div>
        </div>
    </form>
</div>
