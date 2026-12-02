@extends("web.{$configuracoes->template}.master.master")

@section('content')

    @php
        $imagens = $galeria->images()->get()->map(fn ($gb) => $gb->url_image)->values()->all();
    @endphp

    <section class="bg-tie-greenDark py-12 text-white">
        <div class="mx-auto max-w-6xl px-4">
            <h1 class="font-serif text-3xl font-bold md:text-4xl">{{ $galeria->titulo }}</h1>
            <nav class="tie-breadcrumb mt-3" aria-label="Trilha de navegação">
                <a href="{{ route('web.home') }}">Início</a>
                <i class="fa fa-angle-right text-xs" aria-hidden="true"></i>
                <a href="{{ route('web.galerias') }}">Galerias</a>
                <i class="fa fa-angle-right text-xs" aria-hidden="true"></i>
                <span class="font-semibold text-tie-yellow">{{ $galeria->titulo }}</span>
            </nav>
        </div>
    </section>

    <section class="py-12" x-data="{ aberto: false, atual: 0, imagens: @js($imagens), abrir(indice) { this.atual = indice; this.aberto = true }, proximo() { this.atual = (this.atual + 1) % this.imagens.length }, anterior() { this.atual = (this.atual - 1 + this.imagens.length) % this.imagens.length } }">
        <div class="mx-auto max-w-6xl px-4">
            @if (count($imagens))
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach ($imagens as $indice => $url)
                        <button type="button" @click="abrir({{ $indice }})"
                                class="group relative block overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                            <img src="{{ $url }}" alt="{{ $galeria->titulo }}"
                                 class="h-40 w-full object-cover transition duration-300 group-hover:scale-110" />
                            <span class="absolute inset-0 flex items-center justify-center bg-tie-greenDark/0 text-white opacity-0 transition group-hover:bg-tie-greenDark/50 group-hover:opacity-100">
                                <i class="fa fa-search-plus text-2xl" aria-hidden="true"></i>
                            </span>
                        </button>
                    @endforeach
                </div>
            @else
                <div class="rounded border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                    Desculpe, não existem fotos cadastradas nessa Galeria.
                </div>
            @endif
        </div>

        {{-- Lightbox --}}
        <div x-cloak x-show="aberto" x-transition.opacity
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/85 p-4"
             @keydown.escape.window="aberto = false"
             @keydown.arrow-right.window="proximo()"
             @keydown.arrow-left.window="anterior()">
            <button type="button" @click="aberto = false"
                    class="absolute right-4 top-4 rounded-full bg-white/20 p-3 text-white hover:bg-tie-greenDark"
                    aria-label="Fechar">
                <i class="fa fa-times" aria-hidden="true"></i>
            </button>

            <button type="button" @click="anterior()"
                    class="absolute left-4 rounded-full bg-white/20 p-3 text-white hover:bg-tie-greenDark"
                    aria-label="Anterior">
                <i class="fa fa-chevron-left" aria-hidden="true"></i>
            </button>

            <img :src="imagens[atual]" alt="{{ $galeria->titulo }}"
                 class="max-h-[90vh] max-w-full rounded object-contain" />

            <button type="button" @click="proximo()"
                    class="absolute right-4 rounded-full bg-white/20 p-3 text-white hover:bg-tie-greenDark"
                    aria-label="Próxima">
                <i class="fa fa-chevron-right" aria-hidden="true"></i>
            </button>
        </div>
    </section>

@endsection
