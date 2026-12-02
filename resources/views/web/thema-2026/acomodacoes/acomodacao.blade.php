@extends("web.{$configuracoes->template}.master.master")

@section('content')

    <section class="bg-tie-greenDark py-12 text-white">
        <div class="mx-auto max-w-6xl px-4">
            <h1 class="font-serif text-3xl font-bold md:text-4xl">{{ $acomodacao->titulo }}</h1>
            <nav class="tie-breadcrumb mt-3" aria-label="Trilha de navegação">
                <a href="{{ route('web.home') }}">Início</a>
                <i class="fa fa-angle-right text-xs" aria-hidden="true"></i>
                <a href="{{ route('web.acomodacoes') }}">Acomodações</a>
                <i class="fa fa-angle-right text-xs" aria-hidden="true"></i>
                <span class="font-semibold text-tie-yellow">{{ $acomodacao->titulo }}</span>
            </nav>
        </div>
    </section>

    <section class="py-12" x-data="{ imagem: null }">
        <div class="mx-auto max-w-6xl px-4">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                {{-- Galeria e descrição --}}
                <div class="lg:col-span-2">
                    <div class="overflow-hidden rounded-lg shadow">
                        <img src="{{ $acomodacao->cover() }}" alt="{{ $acomodacao->titulo }}"
                             class="h-auto w-full object-cover" />
                    </div>

                    @if ($acomodacao->images()->get()->count())
                        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
                            @foreach ($acomodacao->images()->get() as $image)
                                <button type="button" @click="imagem = '{{ $image->url_image }}'"
                                        class="group overflow-hidden rounded border border-gray-200">
                                    <img src="{{ $image->url_image }}" alt="{{ $acomodacao->titulo }}"
                                         class="h-24 w-full object-cover transition duration-300 group-hover:scale-110" />
                                </button>
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-8">
                        <h2 class="mb-4 border-b border-gray-200 pb-2 font-serif text-2xl font-bold text-tie-greenDark">
                            Descrição
                        </h2>
                        <div class="tie-conteudo">
                            {!! $acomodacao->descricao !!}
                        </div>
                    </div>

                    <div class="mt-8">
                        <h2 class="mb-4 border-b border-gray-200 pb-2 font-serif text-2xl font-bold text-tie-greenDark">
                            Comodidades
                        </h2>
                        <ul class="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-3">
                            @php
                                $comodidades = [
                                    'ar_condicionado' => 'Ar Condicionado',
                                    'cafe_manha' => 'Café da manhã',
                                    'telefone' => 'Telefone',
                                    'estacionamento' => 'Estacionamento',
                                    'servico_quarto' => 'Serviço de Quarto',
                                    'frigobar' => 'Frigobar',
                                    'elevador' => 'Elevador',
                                    'vista_para_mar' => 'Vista para o Mar',
                                    'ventilador_teto' => 'Ventilador de Teto',
                                    'cofre_individual' => 'Cofre Individual',
                                    'espaco_fitness' => 'Espaço Fitness',
                                    'wifi' => 'Wi-Fi',
                                    'lareira' => 'Lareira',
                                ];
                            @endphp

                            @foreach ($comodidades as $campo => $rotulo)
                                @if (!empty($acomodacao->{$campo}))
                                    <li class="flex items-center gap-2 text-sm text-gray-700">
                                        <i class="fa fa-check text-tie-greenDark" aria-hidden="true"></i>
                                        {{ $rotulo }}
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>

                {{-- Valores e reserva --}}
                <aside class="lg:col-span-1">
                    <div class="sticky top-4 rounded-lg border border-gray-200 bg-tie-cream p-5 shadow-sm">
                        @if ($acomodacao->exibir_valores == true)
                            <div class="mb-5">
                                <h2 class="mb-3 font-serif text-xl font-bold text-tie-dark">Reserve por apenas</h2>

                                @if (!empty($acomodacao->valor_cafe))
                                    <p class="mb-2 flex items-baseline justify-between border-b border-gray-200 pb-2 text-sm text-gray-600">
                                        <span>Valor c/ Café da Manhã</span>
                                        <span class="font-serif text-lg font-bold text-tie-greenDark">
                                            R$ {{ str_replace(',00', '', $acomodacao->valor_cafe) }}
                                        </span>
                                    </p>
                                @endif
                                @if (!empty($acomodacao->valor_cafe_almoco))
                                    <p class="mb-2 flex items-baseline justify-between border-b border-gray-200 pb-2 text-sm text-gray-600">
                                        <span>Café da Manhã &amp; Almoço</span>
                                        <span class="font-serif text-lg font-bold text-tie-greenDark">
                                            R$ {{ str_replace(',00', '', $acomodacao->valor_cafe_almoco) }}
                                        </span>
                                    </p>
                                @endif
                                @if (!empty($acomodacao->valor_cafe_janta))
                                    <p class="mb-2 flex items-baseline justify-between border-b border-gray-200 pb-2 text-sm text-gray-600">
                                        <span>Café &amp; Janta</span>
                                        <span class="font-serif text-lg font-bold text-tie-greenDark">
                                            R$ {{ str_replace(',00', '', $acomodacao->valor_cafe_janta) }}
                                        </span>
                                    </p>
                                @endif
                                @if (!empty($acomodacao->valor_cri_0_5))
                                    <p class="mb-2 flex items-baseline justify-between border-b border-gray-200 pb-2 text-sm text-gray-600">
                                        <span>Criança 0 a 5 anos</span>
                                        <span class="font-serif text-lg font-bold text-tie-greenDark">
                                            R$ {{ str_replace(',00', '', $acomodacao->valor_cri_0_5) }}
                                        </span>
                                    </p>
                                @endif
                            </div>
                        @endif

                        <h3 class="mb-3 font-serif text-lg font-bold text-tie-dark">Verificar disponibilidade</h3>

                        @livewire('site.busca-disponibilidade', ['apartamentoId' => $acomodacao->id])

                        <a href="{{ route('web.reservar', ['apart_id' => $acomodacao->id]) }}"
                           class="tie-botao mt-4 w-full">
                            Fazer Pré-Reserva
                        </a>
                    </div>
                </aside>
            </div>

            {{-- Outras acomodações --}}
            @if (!empty($acomodacoes) && $acomodacoes->count() > 0)
                <div class="mt-16">
                    <h2 class="tie-titulo">Outras Acomodações</h2>
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($acomodacoes as $aparts)
                            <article class="tie-card group flex flex-col">
                                <a href="{{ route('web.acomodacao', ['slug' => $aparts->slug]) }}" class="block overflow-hidden">
                                    <img src="{{ $aparts->cover() }}" alt="{{ $aparts->titulo }}"
                                         class="h-40 w-full object-cover transition duration-300 group-hover:scale-105" />
                                </a>
                                <div class="flex flex-1 flex-col p-4">
                                    <h3 class="mb-2 text-base font-bold text-tie-dark">
                                        <a href="{{ route('web.acomodacao', ['slug' => $aparts->slug]) }}" class="hover:text-tie-greenDark">
                                            {{ $aparts->titulo }}
                                        </a>
                                    </h3>
                                    <p class="mb-3 flex-1 text-xs leading-relaxed text-gray-600">
                                        {!! \App\Helpers\Renato::Words($aparts->descricao, 12) !!}
                                    </p>
                                    <a href="{{ route('web.acomodacao', ['slug' => $aparts->slug]) }}"
                                       class="text-sm font-semibold text-tie-greenDark hover:text-tie-maroon">
                                        + Detalhes
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Lightbox --}}
        <div x-cloak x-show="imagem" x-transition.opacity
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4"
             @keydown.escape.window="imagem = null" @click.self="imagem = null">
            <button type="button" @click="imagem = null"
                    class="absolute right-4 top-4 rounded-full bg-white/20 p-3 text-white hover:bg-tie-greenDark"
                    aria-label="Fechar imagem">
                <i class="fa fa-times" aria-hidden="true"></i>
            </button>
            <img :src="imagem" alt="{{ $acomodacao->titulo }}" class="max-h-[90vh] max-w-full rounded object-contain" />
        </div>
    </section>

@endsection
