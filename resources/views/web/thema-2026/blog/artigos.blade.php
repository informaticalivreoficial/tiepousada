@extends("web.{$configuracoes->template}.master.master")

@section('content')

    <section class="bg-tie-greenDark py-12 text-white">
        <div class="mx-auto max-w-6xl px-4">
            <h1 class="font-serif text-3xl font-bold md:text-4xl">Blog</h1>
            <p class="mt-2 text-sm text-white/90">Confira aqui algumas de nossas dicas e promoções!</p>
            <nav class="tie-breadcrumb mt-3" aria-label="Trilha de navegação">
                <a href="{{ route('web.home') }}">Início</a>
                <i class="fa fa-angle-right text-xs" aria-hidden="true"></i>
                <span class="font-semibold text-tie-yellow">Blog</span>
            </nav>
        </div>
    </section>

    <section class="py-12">
        <div class="mx-auto max-w-6xl px-4">
            @if (!empty($posts) && $posts->count() > 0)
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    @foreach ($posts as $post)
                        @php
                            $rotaPost = $post->tipo == 'noticia' ? 'web.noticia' : 'web.blog.artigo';
                        @endphp
                        <article class="tie-card group flex flex-col sm:flex-row">
                            <a href="{{ route($rotaPost, ['slug' => $post->slug]) }}"
                               class="block shrink-0 overflow-hidden sm:w-2/5">
                                <img src="{{ $post->cover() }}" alt="{{ $post->titulo }}"
                                     class="h-48 w-full object-cover transition duration-300 group-hover:scale-105 sm:h-full" />
                            </a>
                            <div class="flex flex-1 flex-col p-5">
                                <h2 class="mb-2 text-xl font-bold text-tie-dark">
                                    <a href="{{ route($rotaPost, ['slug' => $post->slug]) }}" class="hover:text-tie-greenDark">
                                        {{ $post->titulo }}
                                    </a>
                                </h2>
                                <div class="mb-4 flex-1 text-sm leading-relaxed text-gray-600">
                                    {!! \App\Helpers\Renato::Words($post->content, 25) !!}
                                </div>
                                <a href="{{ route($rotaPost, ['slug' => $post->slug]) }}"
                                   class="text-sm font-semibold text-tie-greenDark hover:text-tie-maroon">
                                    Ler mais <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if (method_exists($posts, 'links'))
                    <div class="mt-10">
                        {{ $posts->links() }}
                    </div>
                @endif
            @else
                <div class="rounded border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                    Desculpe, não encontramos artigos no Blog.
                </div>
            @endif
        </div>
    </section>

@endsection
