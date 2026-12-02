@extends("web.{$configuracoes->template}.master.master")

@section('content')

    <section class="bg-tie-greenDark py-12 text-white">
        <div class="mx-auto max-w-6xl px-4">
            <h1 class="font-serif text-3xl font-bold md:text-4xl">Acomodações</h1>
            <nav class="tie-breadcrumb mt-3" aria-label="Trilha de navegação">
                <a href="{{ route('web.home') }}">Início</a>
                <i class="fa fa-angle-right text-xs" aria-hidden="true"></i>
                <span class="font-semibold text-tie-yellow">Acomodações</span>
            </nav>
        </div>
    </section>

    <section class="py-14">
        <div class="mx-auto max-w-6xl px-4">
            @if (!empty($acomodacoes) && $acomodacoes->count() > 0)
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($acomodacoes as $apartamento)
                        <article class="tie-card group flex flex-col">
                            <a href="{{ route('web.acomodacao', ['slug' => $apartamento->slug]) }}" class="block overflow-hidden">
                                <img src="{{ $apartamento->cover() }}" alt="{{ $apartamento->titulo }}"
                                     class="h-52 w-full object-cover transition duration-300 group-hover:scale-105" />
                            </a>

                            <div class="flex flex-1 flex-col p-5">
                                <h2 class="mb-2 text-xl font-bold text-tie-dark">
                                    <a href="{{ route('web.acomodacao', ['slug' => $apartamento->slug]) }}" class="hover:text-tie-greenDark">
                                        {{ $apartamento->titulo }}
                                    </a>
                                </h2>

                                @if ($apartamento->exibir_valores == 1 && !empty($apartamento->valor_cafe))
                                    <p class="mb-3 text-sm text-gray-500">
                                        A partir de
                                        <span class="block font-serif text-2xl font-bold text-tie-greenDark">
                                            R$ {{ number_format((float) $apartamento->valor_cafe, 2, ',', '.') }}
                                        </span>
                                    </p>
                                @endif

                                @if ($apartamento->descricao)
                                    <div class="mb-4 flex-1 text-sm leading-relaxed text-gray-600">
                                        {!! \App\Helpers\Renato::Words($apartamento->descricao, 18) !!}
                                    </div>
                                @else
                                    <div class="mb-4 flex-1"></div>
                                @endif

                                <a href="{{ route('web.acomodacao', ['slug' => $apartamento->slug]) }}"
                                   class="tie-botao-secundario self-start text-sm">
                                    + Detalhes <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if (method_exists($acomodacoes, 'links'))
                    <div class="mt-10">
                        {{ $acomodacoes->links() }}
                    </div>
                @endif
            @else
                <div class="rounded border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                    Desculpe, não encontramos acomodações disponíveis no momento.
                </div>
            @endif
        </div>
    </section>

@endsection
