@section('title', $slideId ? 'Editar Slide' : 'Cadastrar Slide')
@section('breadcrumb', 'Painel de Controle / Slides / ' . ($slideId ? 'Editar' : 'Cadastrar'))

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
                    {{ $slideId ? 'Editar slide' : 'Novo slide' }}
                </h2>
                <a href="{{ route('slides.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
            </div>

            <div class="card-body space-y-5">
                <div class="grid gap-5 md:grid-cols-4">
                    <div class="md:col-span-2">
                        <label class="form-label" for="titulo">Título <span class="text-red-500">*</span></label>
                        <input
                            id="titulo"
                            type="text"
                            wire:model="titulo"
                            class="form-input"
                            placeholder="Título do slide"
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

                    <div>
                        <label class="form-label" for="expira">Expira em</label>
                        <input
                            id="expira"
                            type="text"
                            wire:model="expira"
                            class="form-input"
                            placeholder="dd/mm/aaaa"
                            inputmode="numeric"
                        >
                        <p class="form-help">Deixe em branco para não expirar.</p>
                        @error('expira')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid gap-5 md:grid-cols-4">
                    <div>
                        <label class="form-label" for="categoria">Categoria</label>
                        <input
                            id="categoria"
                            type="text"
                            wire:model="categoria"
                            class="form-input"
                            placeholder="Ex.: Home"
                            autocomplete="off"
                        >
                        @error('categoria')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="form-label" for="link">URL</label>
                        <input
                            id="link"
                            type="text"
                            wire:model="link"
                            class="form-input"
                            placeholder="https://www.exemplo.com"
                            autocomplete="off"
                        >
                        @error('link')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label" for="target">Destino</label>
                        <select id="target" wire:model="target" class="form-select">
                            <option value="1">Nova janela</option>
                            <option value="0">Mesma janela</option>
                        </select>
                        @error('target')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid gap-5 lg:grid-cols-2">
                    <div>
                        <label class="form-label" for="imagem">Imagem</label>

                        <div class="flex flex-col gap-3 rounded-md border border-dashed border-gray-300 bg-gray-50 p-4">
                            <img src="{{ $imagemUrl }}" alt="{{ $titulo }}" class="mx-auto max-h-48 w-auto rounded object-contain">

                            <input
                                id="imagem"
                                type="file"
                                wire:model="imagem"
                                accept="image/png,image/jpeg,image/webp"
                                class="block w-full text-sm text-gray-600 file:mr-3 file:rounded-md file:border-0 file:bg-marca-500 file:px-3 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-marca-600"
                            >

                            <div class="flex items-center gap-3 text-xs text-gray-500">
                                <span wire:loading wire:target="imagem"><i class="fas fa-spinner fa-spin mr-1"></i> Enviando...</span>
                                <span>JPG, PNG ou WebP, até 8 MB. Recomendado 1920x650 px.</span>
                            </div>

                            @error('imagem')
                                <p class="form-error">{{ $message }}</p>
                            @enderror

                            @if ($imagemAtual)
                                <button
                                    type="button"
                                    wire:click="removerImagemAtual"
                                    wire:loading.attr="disabled"
                                    wire:confirm="Remover a imagem atual?"
                                    class="btn btn-danger btn-sm self-start"
                                >
                                    <i class="fas fa-trash"></i> Remover imagem atual
                                </button>
                            @endif
                        </div>
                    </div>

                    <div>
                        <label class="form-label" for="content">Descrição</label>
                        <textarea
                            id="content"
                            wire:model="content"
                            rows="10"
                            class="form-textarea"
                            placeholder="Descrição do slide..."
                        ></textarea>
                        <p class="form-help">O editor rico será reavaliado em uma etapa futura; por enquanto, use texto simples.</p>
                        @error('content')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-gray-200 px-5 py-4">
                <a href="{{ route('slides.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                    <i class="fas fa-check"></i>
                    {{ $slideId ? 'Salvar alterações' : 'Cadastrar slide' }}
                </button>
            </div>
        </div>
    </form>
</div>
