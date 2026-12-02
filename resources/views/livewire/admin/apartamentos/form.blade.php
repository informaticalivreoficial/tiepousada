@section('title', $apartamento ? 'Editar Apartamento' : 'Cadastrar Apartamento')
@section('breadcrumb', 'Painel de Controle / Apartamentos / ' . ($apartamento ? 'Editar' : 'Cadastrar'))

@php
    $comodidades = [
        'ar_condicionado' => 'Ar Condicionado',
        'cafe_manha' => 'Café da manhã',
        'cofre_individual' => 'Cofre Individual',
        'frigobar' => 'Frigobar',
        'servico_quarto' => 'Serviço de Quarto',
        'telefone' => 'Telefone',
        'estacionamento' => 'Estacionamento',
        'espaco_fitness' => 'Espaço Fitness',
        'lareira' => 'Lareira',
        'elevador' => 'Elevador',
        'vista_para_mar' => 'Vista para o Mar',
        'ventilador_teto' => 'Ventilador de Teto',
        'wifi' => 'Wifi',
        'ducha_com_aquecimento' => 'Ducha com Aquecimento',
    ];
@endphp

<div x-data="{ aba: 'dados', preview: null }" class="space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <a href="{{ route('apartamentos.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Voltar
        </a>

        @if ($apartamento)
            <a
                href="{{ route('web.acomodacao', ['slug' => $apartamento->slug]) }}"
                target="_blank"
                class="btn btn-secondary"
            >
                <i class="fas fa-external-link-alt"></i> Ver no site
            </a>
        @endif
    </div>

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

    <form wire:submit="salvar" enctype="multipart/form-data">
        <div class="card overflow-hidden">
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex gap-1 overflow-x-auto px-3">
                    <button
                        type="button"
                        x-on:click="aba = 'dados'"
                        class="whitespace-nowrap border-b-2 px-4 py-3 text-sm font-medium transition"
                        :class="aba === 'dados' ? 'border-marca-500 text-marca-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                    >
                        <i class="fas fa-info-circle mr-1"></i> Dados
                    </button>
                    <button
                        type="button"
                        x-on:click="aba = 'estrutura'"
                        class="whitespace-nowrap border-b-2 px-4 py-3 text-sm font-medium transition"
                        :class="aba === 'estrutura' ? 'border-marca-500 text-marca-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                    >
                        <i class="fas fa-list-check mr-1"></i> Estrutura
                    </button>
                    <button
                        type="button"
                        x-on:click="aba = 'fotos'"
                        class="whitespace-nowrap border-b-2 px-4 py-3 text-sm font-medium transition"
                        :class="aba === 'fotos' ? 'border-marca-500 text-marca-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                    >
                        <i class="fas fa-images mr-1"></i> Fotos
                    </button>
                    <button
                        type="button"
                        x-on:click="aba = 'seo'"
                        class="whitespace-nowrap border-b-2 px-4 py-3 text-sm font-medium transition"
                        :class="aba === 'seo' ? 'border-marca-500 text-marca-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                    >
                        <i class="fas fa-search mr-1"></i> SEO
                    </button>
                </nav>
            </div>

            <div class="card-body">
                {{-- Dados cadastrais --}}
                <div x-show="aba === 'dados'" x-cloak class="space-y-6">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <div>
                            <label class="form-label" for="titulo"><b>*Título</b></label>
                            <input id="titulo" type="text" wire:model="titulo" class="form-input">
                            @error('titulo') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="form-label" for="dormitorios"><b>Leitos</b></label>
                            <input id="dormitorios" type="text" wire:model="dormitorios" class="form-input">
                            @error('dormitorios') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-3">
                            <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                                <input type="checkbox" wire:model="status" class="h-4 w-4 rounded border-gray-300 accent-marca-500">
                                Apartamento ativo no site
                            </label>
                            <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                                <input type="checkbox" wire:model="exibir_home" class="h-4 w-4 rounded border-gray-300 accent-marca-500">
                                Exibir na Home
                            </label>
                            <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                                <input type="checkbox" wire:model="exibirmarcadagua" class="h-4 w-4 rounded border-gray-300 accent-marca-500">
                                Aplicar marca d'água nas fotos
                            </label>
                        </div>
                    </div>

                    <div class="rounded-lg border border-gray-200 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h2 class="text-sm font-semibold text-gray-900">
                                <i class="fas fa-tags mr-1 text-marca-600"></i> Precificação e Valores
                            </h2>
                            <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                                <input type="checkbox" wire:model="exibir_valores" class="h-4 w-4 rounded border-gray-300 accent-marca-500">
                                Exibir valores no site
                            </label>
                        </div>

                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <div>
                                <label class="form-label" for="valor_cafe">Valor c/ Café da Manhã</label>
                                <input id="valor_cafe" type="text" wire:model="valor_cafe" oninput="mascaraMoeda(event)" placeholder="R$ 0,00" class="form-input">
                            </div>
                            <div>
                                <label class="form-label" for="valor_cafe_almoco">Café da Manhã &amp; Almoço</label>
                                <input id="valor_cafe_almoco" type="text" wire:model="valor_cafe_almoco" oninput="mascaraMoeda(event)" placeholder="R$ 0,00" class="form-input">
                            </div>
                            <div>
                                <label class="form-label" for="valor_cafe_janta">Café &amp; Janta</label>
                                <input id="valor_cafe_janta" type="text" wire:model="valor_cafe_janta" oninput="mascaraMoeda(event)" placeholder="R$ 0,00" class="form-input">
                            </div>
                            <div>
                                <label class="form-label" for="valor_cri_0_5">Criança 0 a 5 anos</label>
                                <input id="valor_cri_0_5" type="text" wire:model="valor_cri_0_5" oninput="mascaraMoeda(event)" placeholder="R$ 0,00" class="form-input">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="form-label" for="descricao"><b>Descrição do Apartamento</b></label>
                        <textarea id="descricao" wire:model="descricao" rows="8" class="form-textarea"></textarea>
                    </div>

                    <div>
                        <label class="form-label" for="notasadicionais"><b>Notas Adicionais</b></label>
                        <textarea id="notasadicionais" wire:model="notasadicionais" rows="3" class="form-textarea"></textarea>
                    </div>
                </div>

                {{-- Estrutura --}}
                <div x-show="aba === 'estrutura'" x-cloak class="space-y-4">
                    <h2 class="text-sm font-semibold text-gray-900">Comodidades disponíveis</h2>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($comodidades as $campo => $rotulo)
                            <label class="flex items-center gap-2 rounded-md border border-gray-200 px-3 py-2 text-sm text-gray-700">
                                <input type="checkbox" wire:model="{{ $campo }}" class="h-4 w-4 rounded border-gray-300 accent-marca-500">
                                {{ $rotulo }}
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Fotos --}}
                <div x-show="aba === 'fotos'" x-cloak class="space-y-6">
                    <div>
                        <label class="form-label" for="files"><b>Adicionar fotos</b></label>
                        <input id="files" type="file" wire:model="files" multiple accept="image/*" class="form-input file:mr-3 file:rounded-md file:border-0 file:bg-marca-500 file:px-3 file:py-1.5 file:text-white">
                        <p class="form-help">Formatos aceitos: jpg, jpeg e png.</p>
                        @error('files.*') <p class="form-error">{{ $message }}</p> @enderror
                        <p wire:loading wire:target="files" class="mt-1 text-xs text-marca-600">Enviando imagens...</p>
                    </div>

                    @if (count($files) > 0)
                        <div>
                            <h3 class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-500">Novas fotos selecionadas</h3>
                            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                                @foreach ($files as $indice => $arquivo)
                                    <div class="group relative overflow-hidden rounded-md border border-gray-200">
                                        <img src="{{ $arquivo->temporaryUrl() }}" alt="" class="h-28 w-full object-cover">
                                        <button
                                            type="button"
                                            wire:click="removerArquivoSelecionado({{ $indice }})"
                                            class="absolute right-1 top-1 flex h-7 w-7 items-center justify-center rounded-full bg-red-600 text-white shadow hover:bg-red-700"
                                            title="Remover seleção"
                                        >
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($apartamento)
                        <div>
                            <h3 class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-500">Fotos cadastradas</h3>

                            @if ($imagens->isEmpty())
                                <p class="text-sm text-gray-500">Nenhuma foto cadastrada ainda.</p>
                            @else
                                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                                    @foreach ($imagens as $imagem)
                                        <div class="group relative overflow-hidden rounded-md border border-gray-200">
                                            <button type="button" x-on:click="preview = '{{ $imagem->url_cropped }}'" class="block w-full">
                                                <img src="{{ $imagem->url_cropped }}" alt="" class="h-28 w-full object-cover">
                                            </button>

                                            @if ($imagem->cover == true)
                                                <span class="badge absolute left-1 top-1 bg-marca-500 text-white">Capa</span>
                                            @endif

                                            <div class="absolute inset-x-1 bottom-1 flex justify-end gap-1">
                                                <button
                                                    type="button"
                                                    wire:click="definirCapa({{ $imagem->id }})"
                                                    wire:loading.attr="disabled"
                                                    class="flex h-7 w-7 items-center justify-center rounded bg-white/90 text-marca-600 shadow hover:bg-white"
                                                    title="Definir como capa"
                                                >
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <button
                                                    type="button"
                                                    wire:click="removerImagem({{ $imagem->id }})"
                                                    wire:confirm="Remover esta imagem?"
                                                    wire:loading.attr="disabled"
                                                    class="flex h-7 w-7 items-center justify-center rounded bg-red-600 text-white shadow hover:bg-red-700"
                                                    title="Remover imagem"
                                                >
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @else
                        <p class="rounded-md border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
                            As fotos selecionadas serão enviadas após cadastrar o apartamento.
                        </p>
                    @endif
                </div>

                {{-- SEO --}}
                <div x-show="aba === 'seo'" x-cloak class="space-y-6">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label class="form-label" for="headline">Headline</label>
                            <input id="headline" type="text" wire:model="headline" class="form-input">
                        </div>
                        <div>
                            <label class="form-label" for="metatags">MetaTags</label>
                            <input id="metatags" type="text" wire:model="metatags" class="form-input">
                            <p class="form-help">Separe as tags por vírgula.</p>
                        </div>
                    </div>

                    <div>
                        <label class="form-label" for="youtube_video">Youtube Vídeo</label>
                        <textarea id="youtube_video" wire:model="youtube_video" rows="4" class="form-textarea"></textarea>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap justify-end gap-2 border-t border-gray-200 bg-gray-50 px-5 py-4">
                <a href="{{ route('apartamentos.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" wire:loading.attr="disabled" class="btn btn-primary">
                    <span wire:loading.remove wire:target="salvar"><i class="fas fa-check"></i> {{ $apartamento ? 'Atualizar Agora' : 'Cadastrar Agora' }}</span>
                    <span wire:loading wire:target="salvar">Salvando...</span>
                </button>
            </div>
        </div>
    </form>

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
