@extends("web.{$configuracoes->template}.master.master")

@section('content')

    {{-- SLIDER --}}
    @if (!empty($slides) && $slides->count() > 0)
        <section class="relative bg-tie-dark"
                 x-data="{ atual: 0, total: {{ $slides->count() }}, proximo() { this.atual = (this.atual + 1) % this.total }, anterior() { this.atual = (this.atual - 1 + this.total) % this.total } }">
            <div class="relative h-[340px] overflow-hidden sm:h-[440px] lg:h-[560px]">
                @foreach ($slides as $key => $slide)
                    <a href="{{ $slide->link ?: '#' }}"
                       @if ($slide->target == 1) target="_blank" rel="noopener" @endif
                       x-show="atual === {{ $key }}"
                       x-transition.opacity.duration.500ms
                       class="absolute inset-0 block">
                        <img src="{{ $slide->getimagem() }}" alt="{{ $slide->titulo }}"
                             class="h-full w-full object-cover" />
                        @if ($slide->content)
                            <div class="absolute inset-0 flex items-end bg-gradient-to-t from-black/60 via-black/10 to-transparent">
                                <div class="mx-auto w-full max-w-6xl px-4 pb-12">
                                    <h2 class="max-w-2xl font-serif text-2xl font-bold text-white drop-shadow sm:text-4xl">
                                        {!! $slide->content !!}
                                    </h2>
                                </div>
                            </div>
                        @endif
                    </a>
                @endforeach

                @if ($slides->count() > 1)
                    <button type="button" @click="anterior()"
                            class="absolute left-3 top-1/2 z-10 -translate-y-1/2 rounded-full bg-black/40 p-3 text-white hover:bg-tie-greenDark"
                            aria-label="Slide anterior">
                        <i class="fa fa-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button type="button" @click="proximo()"
                            class="absolute right-3 top-1/2 z-10 -translate-y-1/2 rounded-full bg-black/40 p-3 text-white hover:bg-tie-greenDark"
                            aria-label="Próximo slide">
                        <i class="fa fa-chevron-right" aria-hidden="true"></i>
                    </button>

                    <div class="absolute bottom-4 left-1/2 z-10 flex -translate-x-1/2 gap-2">
                        @foreach ($slides as $key => $slide)
                            <button type="button" @click="atual = {{ $key }}"
                                    class="h-2.5 w-2.5 rounded-full transition"
                                    :class="atual === {{ $key }} ? 'bg-tie-yellow' : 'bg-white/60'"
                                    aria-label="Ir para o slide {{ $key + 1 }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @else
        <section class="bg-tie-dark py-16 text-center text-white">
            <div class="mx-auto max-w-4xl px-4">
                <h1 class="font-script text-4xl text-tie-yellow">{{ $configuracoes->nomedosite }}</h1>
            </div>
        </section>
    @endif

    {{-- FORMULÁRIO DE DISPONIBILIDADE --}}
    <section class="relative z-20 -mt-8">
        <div class="mx-auto max-w-6xl px-4">
            <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-lg">
                @livewire('site.busca-disponibilidade')
            </div>
        </div>
    </section>

    {{-- BOAS-VINDAS --}}
    <section class="py-16">
        <div class="mx-auto max-w-4xl px-4">
            <h2 class="tie-titulo">
                <span>Bem Vindo</span> à {{ $configuracoes->nomedosite }}
            </h2>
            <div class="tie-conteudo text-center">
                {!! $configuracoes->descricao !!}
            </div>
        </div>
    </section>

    {{-- SERVIÇOS / PÁGINAS --}}
    @if (!empty($paginas) && $paginas->count() > 0)
        <section class="bg-tie-cream py-16">
            <div class="mx-auto max-w-6xl px-4">
                <h2 class="tie-titulo">
                    <span>Serviços</span> Oferecidos
                </h2>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($paginas as $pagina)
                        <article class="tie-card group flex flex-col">
                            <a href="{{ route('web.pagina', ['slug' => $pagina->slug]) }}" class="block overflow-hidden">
                                <img src="{{ $pagina->cover() }}" alt="{{ $pagina->titulo }}"
                                     class="h-48 w-full object-cover transition duration-300 group-hover:scale-105" />
                            </a>
                            <div class="flex flex-1 flex-col p-5">
                                <h3 class="mb-2 text-xl font-bold text-tie-dark">
                                    <a href="{{ route('web.pagina', ['slug' => $pagina->slug]) }}" class="hover:text-tie-greenDark">
                                        {{ $pagina->titulo }}
                                    </a>
                                </h3>
                                <p class="mb-4 flex-1 text-sm leading-relaxed text-gray-600">
                                    {!! \App\Helpers\Renato::Words($pagina->content, 15) !!}
                                </p>
                                <a href="{{ route('web.pagina', ['slug' => $pagina->slug]) }}"
                                   class="tie-botao-secundario self-start text-sm">
                                    Ver mais <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- DEPOIMENTOS --}}
    @if (!empty($avaliacoes) && $avaliacoes->count() > 0)
        <section class="py-16">
            <div class="mx-auto max-w-6xl px-4">
                <h2 class="tie-titulo">
                    <span>Depoimento</span> de Hóspedes
                </h2>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($avaliacoes as $depoimento)
                        <figure class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                            <div class="mb-3 text-tie-green" aria-hidden="true">
                                <i class="fa fa-quote-left"></i>
                            </div>
                            <blockquote class="mb-4 min-h-[110px] text-sm italic leading-relaxed text-gray-700">
                                "{{ $depoimento->questao_7_content }}"
                            </blockquote>
                            <figcaption class="border-t border-gray-100 pt-3">
                                <span class="block font-serif text-lg font-bold text-tie-dark">{{ $depoimento->name }}</span>
                                <span class="text-xs text-gray-500">{{ $depoimento->cidade }} - {{ $depoimento->uf }}</span>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

@endsection
