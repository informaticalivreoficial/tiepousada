@extends("web.{$configuracoes->template}.master.master")

@section('content')

    <section class="bg-tie-greenDark py-12 text-white">
        <div class="mx-auto max-w-6xl px-4">
            <h1 class="font-serif text-3xl font-bold md:text-4xl">Galerias</h1>
            <nav class="tie-breadcrumb mt-3" aria-label="Trilha de navegação">
                <a href="{{ route('web.home') }}">Início</a>
                <i class="fa fa-angle-right text-xs" aria-hidden="true"></i>
                <span class="font-semibold text-tie-yellow">Galerias</span>
            </nav>
        </div>
    </section>

    <section class="py-12">
        <div class="mx-auto max-w-6xl px-4">
            @if (!empty($galerias) && $galerias->count() > 0)
                <div x-data="{ aba: {{ $galerias->first()->id }} }">
                    <div class="mb-8 flex flex-wrap gap-2 border-b border-gray-200">
                        @foreach ($galerias as $item)
                            <button type="button" @click="aba = {{ $item->id }}"
                                    class="rounded-t px-4 py-2 text-sm font-semibold transition"
                                    :class="aba === {{ $item->id }} ? 'bg-tie-greenDark text-white' : 'bg-tie-cream text-tie-dark hover:bg-tie-green hover:text-white'">
                                {{ $item->titulo }}
                            </button>
                        @endforeach
                    </div>

                    @foreach ($galerias as $galeria)
                        <div x-show="aba === {{ $galeria->id }}" x-transition>
                            @if ($galeria->images()->get()->count())
                                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                                    @foreach ($galeria->images()->get() as $gb)
                                        <a href="{{ route('web.galeria', ['slug' => $galeria->slug]) }}"
                                           class="group relative block overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                                            <img src="{{ $gb->url_image }}" alt="{{ $galeria->titulo }}"
                                                 title="{{ $galeria->titulo }}"
                                                 class="h-40 w-full object-cover transition duration-300 group-hover:scale-110" />
                                            <span class="absolute inset-0 flex items-center justify-center bg-tie-greenDark/0 text-white opacity-0 transition group-hover:bg-tie-greenDark/50 group-hover:opacity-100">
                                                <i class="fa fa-plus text-2xl" aria-hidden="true"></i>
                                            </span>
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-gray-500">Nenhuma foto cadastrada nesta galeria.</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                    Desculpe, não existem galerias cadastradas no momento.
                </div>
            @endif
        </div>
    </section>

@endsection
