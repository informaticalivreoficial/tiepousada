@extends("web.{$configuracoes->template}.master.master")

@section('content')

    <section class="bg-tie-greenDark py-12 text-white">
        <div class="mx-auto max-w-6xl px-4">
            <h1 class="font-serif text-3xl font-bold md:text-4xl">{{ $post->titulo }}</h1>
            <nav class="tie-breadcrumb mt-3" aria-label="Trilha de navegação">
                <a href="{{ route('web.home') }}">Início</a>
                <i class="fa fa-angle-right text-xs" aria-hidden="true"></i>
                <span class="font-semibold text-tie-yellow">{{ $post->titulo }}</span>
            </nav>
        </div>
    </section>

    <section class="py-12">
        <div class="mx-auto max-w-4xl px-4">
            <div class="tie-conteudo">
                {!! $post->content !!}
            </div>

            @if ($post->images()->get()->count())
                @php
                    $imagens = $post->images()->get()->map(fn ($image) => $image->url_image)->values()->all();
                @endphp

                <div class="mt-10" x-data="{ aberto: false, atual: 0, imagens: @js($imagens), abrir(indice) { this.atual = indice; this.aberto = true }, proximo() { this.atual = (this.atual + 1) % this.imagens.length }, anterior() { this.atual = (this.atual - 1 + this.imagens.length) % this.imagens.length } }">
                    <h2 class="mb-4 border-b border-gray-200 pb-2 font-serif text-xl font-bold text-tie-greenDark">
                        Galeria de fotos
                    </h2>

                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                        @foreach ($imagens as $indice => $url)
                            <button type="button" @click="abrir({{ $indice }})"
                                    class="group overflow-hidden rounded border border-gray-200">
                                <img src="{{ $url }}" alt="{{ $post->titulo }}"
                                     class="h-32 w-full object-cover transition duration-300 group-hover:scale-110" />
                            </button>
                        @endforeach
                    </div>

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
                        <img :src="imagens[atual]" alt="{{ $post->titulo }}" class="max-h-[90vh] max-w-full rounded object-contain" />
                        <button type="button" @click="proximo()"
                                class="absolute right-4 rounded-full bg-white/20 p-3 text-white hover:bg-tie-greenDark"
                                aria-label="Próxima">
                            <i class="fa fa-chevron-right" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </section>

@endsection
