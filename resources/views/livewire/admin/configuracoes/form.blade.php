@section('title', 'Configurações')
@section('breadcrumb', 'Painel de Controle / Configurações')

<div x-data="{ aba: 'geral', qrAberto: false }" class="space-y-5">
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

    @if ($errors->any())
        <div class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <p class="mb-1 font-semibold"><i class="fas fa-exclamation-triangle mr-1"></i> Verifique os campos abaixo:</p>
            <ul class="list-inside list-disc space-y-0.5">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form wire:submit="salvar" enctype="multipart/form-data" class="space-y-5">
        <div class="card">
            <div class="card-header">
                <h2 class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-cog mr-1 text-marca-500"></i>
                    Configurações do sistema
                </h2>
                <a href="{{ route('home') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
            </div>

            {{-- Abas sem jQuery --}}
            <div class="border-b border-gray-200 px-5">
                <nav class="-mb-px flex flex-wrap gap-x-4">
                    @foreach ([
                        'geral' => ['label' => 'Informações Gerais', 'icon' => 'fas fa-info-circle'],
                        'redes' => ['label' => 'Redes Sociais', 'icon' => 'fas fa-share-alt'],
                        'contato' => ['label' => 'Contato', 'icon' => 'fas fa-address-book'],
                        'mapas' => ['label' => 'Mapas', 'icon' => 'fas fa-map-marker-alt'],
                        'imagens' => ['label' => 'Imagens', 'icon' => 'fas fa-images'],
                        'seo' => ['label' => 'SEO', 'icon' => 'fas fa-search'],
                        'tema' => ['label' => 'Tema', 'icon' => 'fas fa-palette'],
                    ] as $chave => $item)
                        <button
                            type="button"
                            x-on:click="aba = '{{ $chave }}'"
                            class="border-b-2 px-1 py-3 text-sm font-medium transition"
                            x-bind:class="aba === '{{ $chave }}' ? 'border-marca-500 text-marca-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                        >
                            <i class="{{ $item['icon'] }} mr-1"></i> {{ $item['label'] }}
                        </button>
                    @endforeach
                </nav>
            </div>

            <div class="card-body space-y-6">
                {{-- INFORMAÇÕES GERAIS --}}
                <div x-show="aba === 'geral'" x-cloak class="space-y-6">
                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label class="form-label" for="nomedosite">Nome do site <span class="text-red-500">*</span></label>
                            <input id="nomedosite" type="text" wire:model="nomedosite" class="form-input" placeholder="Nome do site">
                            @error('nomedosite') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="form-label" for="dominio">URL do site</label>
                            <div class="flex gap-2">
                                <input
                                    id="dominio"
                                    type="text"
                                    wire:model="dominio"
                                    class="form-input"
                                    placeholder="https://exemplo.com.br"
                                    @if ((int) (auth()->user()->superadmin ?? 0) !== 1) disabled @endif
                                >
                                <button type="button" x-on:click="qrAberto = true" class="btn btn-secondary" title="Ver QrCode">
                                    <i class="fas fa-qrcode"></i>
                                </button>
                            </div>
                            @if ((int) (auth()->user()->superadmin ?? 0) !== 1)
                                <p class="form-help">Somente Super Administradores podem alterar a URL do site.</p>
                            @endif
                            @error('dominio') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="form-label" for="anoDeInicio">Ano de início</label>
                            <input id="anoDeInicio" type="text" wire:model="anoDeInicio" class="form-input" placeholder="Ex.: 2005" inputmode="numeric" maxlength="4">
                            @error('anoDeInicio') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="form-label" for="cnpj">CNPJ</label>
                            <input id="cnpj" type="text" wire:model="cnpj" class="form-input" placeholder="CNPJ">
                            @error('cnpj') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="form-label" for="ie">Inscrição Estadual</label>
                            <input id="ie" type="text" wire:model="ie" class="form-input" placeholder="Inscrição Estadual">
                            @error('ie') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="rounded-md border border-gray-200 bg-gray-50 p-4">
                        <h3 class="mb-3 text-sm font-semibold text-gray-700"><i class="fas fa-map-marker-alt mr-1 text-marca-500"></i> Endereço</h3>

                        <div class="grid gap-5 md:grid-cols-6">
                            <div class="md:col-span-2">
                                <label class="form-label" for="cep">CEP</label>
                                <input id="cep" type="text" wire:model.blur="cep" oninput="mascaraCep(event)" class="form-input" placeholder="00000-000" inputmode="numeric">
                                <p class="form-help">Preenchido automaticamente pelo ViaCEP.</p>
                                @error('cep') <p class="form-error">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="form-label" for="uf">Estado</label>
                                <input id="uf" type="text" wire:model="uf" class="form-input" placeholder="UF" maxlength="2">
                                @error('uf') <p class="form-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="md:col-span-3">
                                <label class="form-label" for="cidade">Cidade</label>
                                <input id="cidade" type="text" wire:model="cidade" class="form-input" placeholder="Cidade">
                                @error('cidade') <p class="form-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="md:col-span-4">
                                <label class="form-label" for="rua">Rua/Av.</label>
                                <input id="rua" type="text" wire:model="rua" class="form-input" placeholder="Rua/Av.">
                                @error('rua') <p class="form-error">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="form-label" for="num">Número</label>
                                <input id="num" type="text" wire:model="num" class="form-input" placeholder="Nº">
                                @error('num') <p class="form-error">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="form-label" for="bairro">Bairro</label>
                                <input id="bairro" type="text" wire:model="bairro" class="form-input" placeholder="Bairro">
                                @error('bairro') <p class="form-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="md:col-span-6">
                                <label class="form-label" for="complemento">Complemento</label>
                                <input id="complemento" type="text" wire:model="complemento" class="form-input" placeholder="Complemento (opcional)">
                                @error('complemento') <p class="form-error">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="form-label" for="politicasDePrivacidade">Política de Privacidade</label>
                        <x-editor
                            id="politicasDePrivacidade"
                            wire:model="politicasDePrivacidade"
                            placeholder="Texto da política de privacidade..."
                            height="16rem"
                        />
                        <p class="form-help">Use a barra de ferramentas para formatar o texto. O conteúdo é salvo como HTML.</p>
                        @error('politicasDePrivacidade') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- REDES SOCIAIS --}}
                <div x-show="aba === 'redes'" x-cloak class="space-y-6">
                    <div class="grid gap-5 md:grid-cols-2">
                        @foreach ([
                            'facebook' => 'Facebook',
                            'twitter' => 'Twitter',
                            'youtube' => 'YouTube',
                            'fliccr' => 'Flickr',
                            'instagram' => 'Instagram',
                            'vimeo' => 'Vimeo',
                            'linkedin' => 'LinkedIn',
                        ] as $campo => $rotulo)
                            <div>
                                <label class="form-label" for="{{ $campo }}">{{ $rotulo }}</label>
                                <input id="{{ $campo }}" type="text" wire:model="{{ $campo }}" class="form-input" placeholder="{{ $rotulo }}">
                                @error($campo) <p class="form-error">{{ $message }}</p> @enderror
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- CONTATO --}}
                <div x-show="aba === 'contato'" x-cloak class="space-y-6">
                    <div class="grid gap-5 md:grid-cols-3">
                        @foreach ([
                            'telefone1' => ['Telefone 1', '(00) 0000-0000'],
                            'telefone2' => ['Telefone 2', '(00) 00000-0000'],
                            'telefone3' => ['Telefone 3', '(00) 00000-0000'],
                            'whatsapp' => ['WhatsApp', '(00) 00000-0000'],
                        ] as $campo => [$rotulo, $placeholder])
                            <div>
                                <label class="form-label" for="{{ $campo }}">{{ $rotulo }}</label>
                                <input id="{{ $campo }}" type="text" wire:model="{{ $campo }}" oninput="mascaraTelefone(event)" class="form-input" placeholder="{{ $placeholder }}" inputmode="numeric">
                                @error($campo) <p class="form-error">{{ $message }}</p> @enderror
                            </div>
                        @endforeach

                        <div>
                            <label class="form-label" for="email">E-mail</label>
                            <input id="email" type="email" wire:model="email" class="form-input" placeholder="contato@exemplo.com.br">
                            @error('email') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="form-label" for="email1">E-mail adicional</label>
                            <input id="email1" type="email" wire:model="email1" class="form-input" placeholder="alternativo@exemplo.com.br">
                            @error('email1') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="form-label" for="skype">Skype</label>
                            <input id="skype" type="text" wire:model="skype" class="form-input" placeholder="Usuário Skype">
                            @error('skype') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                {{-- MAPAS --}}
                <div x-show="aba === 'mapas'" x-cloak class="space-y-6">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-700"><i class="fas fa-map-marked-alt mr-1 text-marca-500"></i> Mapa do Google</h3>
                        <p class="form-help mb-3">Copie o código de incorporação do Google Maps e cole no campo abaixo.</p>

                        <div class="mb-4 overflow-hidden rounded-md border border-gray-200 bg-gray-50 p-3">
                            @if ($mapaGoogle !== '')
                                {!! $mapaGoogle !!}
                            @else
                                <p class="text-sm text-gray-500">Nenhum mapa configurado.</p>
                            @endif
                        </div>

                        <label class="form-label" for="mapaGoogle">Código de incorporação</label>
                        <textarea id="mapaGoogle" wire:model.blur="mapaGoogle" rows="6" class="form-textarea" placeholder="<iframe src=&quot;...&quot;></iframe>"></textarea>
                        @error('mapaGoogle') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- IMAGENS --}}
                <div x-show="aba === 'imagens'" x-cloak class="space-y-6">
                    <p class="text-sm text-gray-500">Fique atento ao tamanho das imagens para uma melhor experiência no site.</p>

                    <div class="grid gap-5 md:grid-cols-2">
                        {{-- Meta imagem --}}
                        <div>
                            <label class="form-label" for="metaimg">Meta imagem <span class="text-gray-400">(800x418 px)</span></label>
                            <div class="space-y-3 rounded-md border border-dashed border-gray-300 bg-gray-50 p-4">
                                <img
                                    src="{{ $metaimg && $metaimg->isPreviewable() ? $metaimg->temporaryUrl() : $config->getmetaimg() }}"
                                    alt="Meta imagem"
                                    class="mx-auto h-28 w-auto rounded object-contain"
                                >
                                <input id="metaimg" type="file" wire:model="metaimg" accept="image/*" class="block w-full text-sm text-gray-600 file:mr-3 file:rounded-md file:border-0 file:bg-marca-500 file:px-3 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-marca-600">
                                <span wire:loading wire:target="metaimg" class="text-xs text-gray-500"><i class="fas fa-spinner fa-spin mr-1"></i> Enviando...</span>
                                @error('metaimg') <p class="form-error">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- Logomarca do site --}}
                        <div>
                            <label class="form-label" for="logomarca">Logomarca do site <span class="text-gray-400">({{ env('LOGOMARCA_WIDTH') }}x{{ env('LOGOMARCA_HEIGHT') }} px)</span></label>
                            <div class="space-y-3 rounded-md border border-dashed border-gray-300 bg-gray-50 p-4">
                                <img
                                    src="{{ $logomarca && $logomarca->isPreviewable() ? $logomarca->temporaryUrl() : $config->getlogomarca() }}"
                                    alt="Logomarca do site"
                                    class="mx-auto h-28 w-auto rounded object-contain"
                                >
                                <input id="logomarca" type="file" wire:model="logomarca" accept="image/*" class="block w-full text-sm text-gray-600 file:mr-3 file:rounded-md file:border-0 file:bg-marca-500 file:px-3 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-marca-600">
                                <span wire:loading wire:target="logomarca" class="text-xs text-gray-500"><i class="fas fa-spinner fa-spin mr-1"></i> Enviando...</span>
                                @error('logomarca') <p class="form-error">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- Logomarca do gerenciador --}}
                        <div>
                            <label class="form-label" for="logomarcaAdmin">Logomarca do gerenciador <span class="text-gray-400">({{ env('LOGOMARCA_GERENCIADOR_WIDTH') }}x{{ env('LOGOMARCA_GERENCIADOR_HEIGHT') }} px)</span></label>
                            <div class="space-y-3 rounded-md border border-dashed border-gray-300 bg-gray-50 p-4">
                                <img
                                    src="{{ $logomarcaAdmin && $logomarcaAdmin->isPreviewable() ? $logomarcaAdmin->temporaryUrl() : $config->getlogoadmin() }}"
                                    alt="Logomarca do gerenciador"
                                    class="mx-auto h-28 w-auto rounded object-contain"
                                >
                                <input id="logomarcaAdmin" type="file" wire:model="logomarcaAdmin" accept="image/*" class="block w-full text-sm text-gray-600 file:mr-3 file:rounded-md file:border-0 file:bg-marca-500 file:px-3 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-marca-600">
                                <span wire:loading wire:target="logomarcaAdmin" class="text-xs text-gray-500"><i class="fas fa-spinner fa-spin mr-1"></i> Enviando...</span>
                                @error('logomarcaAdmin') <p class="form-error">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- Favicon --}}
                        <div>
                            <label class="form-label" for="favicon">Favicon <span class="text-gray-400">({{ env('FAVEICON_WIDTH') }}x{{ env('FAVEICON_HEIGHT') }} px)</span></label>
                            <div class="space-y-3 rounded-md border border-dashed border-gray-300 bg-gray-50 p-4">
                                <img
                                    src="{{ $favicon && $favicon->isPreviewable() ? $favicon->temporaryUrl() : $config->getfaveicon() }}"
                                    alt="Favicon"
                                    class="mx-auto h-20 w-auto rounded object-contain"
                                >
                                <input id="favicon" type="file" wire:model="favicon" accept="image/*" class="block w-full text-sm text-gray-600 file:mr-3 file:rounded-md file:border-0 file:bg-marca-500 file:px-3 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-marca-600">
                                <span wire:loading wire:target="favicon" class="text-xs text-gray-500"><i class="fas fa-spinner fa-spin mr-1"></i> Enviando...</span>
                                @error('favicon') <p class="form-error">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- Marca d'água --}}
                        <div>
                            <label class="form-label" for="marcadagua">Marca d'água <span class="text-gray-400">({{ env('MARCADAGUA_WIDTH') }}x{{ env('MARCADAGUA_HEIGHT') }} px)</span></label>
                            <div class="space-y-3 rounded-md border border-dashed border-gray-300 bg-gray-50 p-4">
                                <img
                                    src="{{ $marcadagua && $marcadagua->isPreviewable() ? $marcadagua->temporaryUrl() : $config->getmarcadagua() }}"
                                    alt="Marca d'água"
                                    class="mx-auto h-28 w-auto rounded object-contain"
                                >
                                <input id="marcadagua" type="file" wire:model="marcadagua" accept="image/*" class="block w-full text-sm text-gray-600 file:mr-3 file:rounded-md file:border-0 file:bg-marca-500 file:px-3 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-marca-600">
                                <span wire:loading wire:target="marcadagua" class="text-xs text-gray-500"><i class="fas fa-spinner fa-spin mr-1"></i> Enviando...</span>
                                @error('marcadagua') <p class="form-error">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- Topo do site --}}
                        <div>
                            <label class="form-label" for="imgheader">Topo do site <span class="text-gray-400">({{ env('IMGHEADER_WIDTH') }}x{{ env('IMGHEADER_HEIGHT') }} px)</span></label>
                            <div class="space-y-3 rounded-md border border-dashed border-gray-300 bg-gray-50 p-4">
                                <img
                                    src="{{ $imgheader && $imgheader->isPreviewable() ? $imgheader->temporaryUrl() : $config->gettopodosite() }}"
                                    alt="Topo do site"
                                    class="mx-auto h-28 w-auto rounded object-contain"
                                >
                                <input id="imgheader" type="file" wire:model="imgheader" accept="image/*" class="block w-full text-sm text-gray-600 file:mr-3 file:rounded-md file:border-0 file:bg-marca-500 file:px-3 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-marca-600">
                                <span wire:loading wire:target="imgheader" class="text-xs text-gray-500"><i class="fas fa-spinner fa-spin mr-1"></i> Enviando...</span>
                                @error('imgheader') <p class="form-error">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SEO --}}
                <div x-show="aba === 'seo'" x-cloak class="space-y-6">
                    <div class="grid gap-5 md:grid-cols-2">
                        <div class="rounded-md border border-gray-200 bg-gray-50 p-4">
                            <h3 class="text-sm font-semibold text-gray-700"><i class="fas fa-sitemap mr-1 text-marca-500"></i> Sitemap</h3>
                            <p class="mt-1 text-sm text-gray-500">
                                @if (is_null($diasSitemap))
                                    Nunca gerado.
                                @elseif ($diasSitemap >= 30)
                                    <span class="font-medium text-amber-600"><i class="fas fa-exclamation-triangle mr-1"></i> Desatualizado há {{ $diasSitemap }} dias.</span>
                                @else
                                    <span class="font-medium text-emerald-600"><i class="fas fa-check mr-1"></i> Atualizado há {{ $diasSitemap }} dias.</span>
                                @endif
                            </p>

                            @if (! empty($config->sitemap))
                                <a href="{{ $config->sitemap }}" target="_blank" class="mt-2 inline-block break-all text-xs text-marca-600 hover:underline">
                                    {{ $config->sitemap }}
                                </a>
                            @endif

                            @if (is_null($diasSitemap) || $diasSitemap >= 30)
                                <button type="button" wire:click="gerarSitemap" wire:loading.attr="disabled" class="btn btn-primary btn-sm mt-3">
                                    <i class="fas fa-sync"></i>
                                    <span wire:loading.remove wire:target="gerarSitemap">Gerar sitemap</span>
                                    <span wire:loading wire:target="gerarSitemap">Gerando...</span>
                                </button>
                            @endif

                            @error('sitemap') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="rounded-md border border-gray-200 bg-gray-50 p-4">
                            <h3 class="text-sm font-semibold text-gray-700"><i class="fas fa-rss mr-1 text-marca-500"></i> Feed/RSS</h3>
                            <p class="mt-1 text-sm text-gray-500">
                                @if (is_null($diasFeed))
                                    Nunca gerado.
                                @else
                                    Atualizado há {{ $diasFeed }} dias.
                                @endif
                            </p>
                            <a href="{{ route('web.feed') }}" target="_blank" class="mt-2 inline-block break-all text-xs text-marca-600 hover:underline">
                                {{ route('web.feed') }}
                            </a>
                        </div>

                        <div>
                            <label class="form-label" for="analyticsView">Google Analytics (vista da propriedade)</label>
                            <input id="analyticsView" type="text" wire:model="analyticsView" class="form-input" placeholder="Ex.: 123456789">
                            @error('analyticsView') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="form-label" for="tagmanagerId">Google Tag Manager (ID)</label>
                            <input id="tagmanagerId" type="text" wire:model="tagmanagerId" class="form-input" placeholder="GTM-XXXXXXX">
                            @error('tagmanagerId') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="form-label" for="descricao">Descrição do site</label>
                        <textarea id="descricao" wire:model="descricao" rows="5" class="form-textarea" placeholder="Descrição usada por buscadores..."></textarea>
                        @error('descricao') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="form-label" for="metatags">Metatags</label>
                        <input id="metatags" type="text" wire:model="metatags" class="form-input" placeholder="pousada, hospedagem, praia">
                        <p class="form-help">Separe as tags por vírgula.</p>
                        @error('metatags') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- TEMA --}}
                <div x-show="aba === 'tema'" x-cloak class="space-y-6">
                    <p class="text-sm text-gray-500">Escolha o tema visual do site.</p>

                    @if ($templates->isEmpty())
                        <div class="rounded-md border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-500">
                            Nenhum tema disponível.
                        </div>
                    @else
                        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($templates as $template)
                                <label class="cursor-pointer rounded-md border p-3 transition {{ $tema === $template->name ? 'border-marca-500 ring-2 ring-marca-500/30' : 'border-gray-200 hover:border-gray-300' }}">
                                    <div class="mb-3 flex items-center gap-2">
                                        <input type="radio" wire:model="tema" value="{{ $template->name }}" class="h-4 w-4 accent-marca-500">
                                        <span class="text-sm font-medium text-gray-800">{{ $template->name }}</span>
                                    </div>
                                    <img src="{{ $template->getimagem() }}" alt="{{ $template->name }}" class="h-32 w-full rounded object-cover">
                                </label>
                            @endforeach
                        </div>
                    @endif

                    @error('tema') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-gray-200 px-5 py-4">
                <a href="{{ route('home') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                    <i class="fas fa-check"></i> Atualizar configurações
                </button>
            </div>
        </div>
    </form>

    {{-- Modal do QrCode --}}
    <div x-show="qrAberto" x-cloak class="fixed inset-0 z-40 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/50" x-on:click="qrAberto = false"></div>

        <div class="relative z-50 w-full max-w-sm rounded-lg bg-white p-5 shadow-xl">
            <div class="mb-3 flex items-start justify-between gap-4">
                <h3 class="text-sm font-semibold text-gray-900">QrCode do site</h3>
                <button type="button" x-on:click="qrAberto = false" class="text-gray-400 hover:text-gray-600" aria-label="Fechar">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <p class="mb-3 break-all text-xs text-gray-500">{{ $dominio !== '' ? $dominio : config('app.url') }}</p>

            <div class="flex justify-center rounded-md border border-gray-200 bg-white p-3">
                @if ($qrCode !== '')
                    {!! $qrCode !!}
                @else
                    <span class="text-sm text-gray-500">Não foi possível gerar o QrCode.</span>
                @endif
            </div>
        </div>
    </div>
</div>

@script
<script>
    window.mascaraTelefone ??= function (event) {
        let valor = event.target.value.replace(/\D/g, '').slice(0, 11);

        if (valor.length > 10) {
            valor = valor.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
        } else {
            valor = valor.replace(/(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
        }

        event.target.value = valor;
    };

    window.mascaraCep ??= function (event) {
        let valor = event.target.value.replace(/\D/g, '').slice(0, 8);
        valor = valor.replace(/(\d{5})(\d)/, '$1-$2');
        event.target.value = valor;
    };
</script>
@endscript
