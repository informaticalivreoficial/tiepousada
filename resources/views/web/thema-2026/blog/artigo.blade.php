@extends("web.{$configuracoes->template}.master.master")

@section('content')

    <section class="bg-tie-greenDark py-12 text-white">
        <div class="mx-auto max-w-6xl px-4">
            <h1 class="font-serif text-3xl font-bold md:text-4xl">{{ $post->titulo }}</h1>
            <nav class="tie-breadcrumb mt-3" aria-label="Trilha de navegação">
                <a href="{{ route('web.home') }}">Início</a>
                <i class="fa fa-angle-right text-xs" aria-hidden="true"></i>
                <a href="{{ route('web.blog.artigos') }}">Blog</a>
                <i class="fa fa-angle-right text-xs" aria-hidden="true"></i>
                <span class="font-semibold text-tie-yellow">{{ $post->titulo }}</span>
            </nav>
        </div>
    </section>

    <section class="py-12">
        <div class="mx-auto max-w-6xl px-4">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-3">
                <article class="lg:col-span-2">
                    <div class="mb-6 overflow-hidden rounded-lg shadow">
                        <img src="{{ $post->cover() }}" alt="{{ $post->titulo }}" class="h-auto w-full object-cover" />
                    </div>

                    <p class="mb-6 text-xs uppercase tracking-wide text-gray-500">
                        Publicado em {{ optional($post->created_at)->format('d/m/Y') }}
                    </p>

                    <div class="tie-conteudo">
                        {!! $post->content !!}
                    </div>

                    @if ($post->images()->get()->count())
                        <div class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-3">
                            @foreach ($post->images()->get() as $image)
                                <a href="{{ $image->url_image }}" target="_blank" rel="noopener"
                                   class="overflow-hidden rounded border border-gray-200">
                                    <img src="{{ $image->url_image }}" alt="{{ $post->titulo }}"
                                         class="h-32 w-full object-cover transition hover:scale-105" />
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-8">
                        <a href="{{ route('web.blog.artigos') }}" class="tie-botao-secundario text-sm">
                            <i class="fa fa-long-arrow-left" aria-hidden="true"></i> Voltar para o Blog
                        </a>
                    </div>
                </article>

                @if (!empty($postsMais) && $postsMais->count() > 0)
                    <aside>
                        <h2 class="mb-4 border-b border-gray-200 pb-2 font-serif text-xl font-bold text-tie-greenDark">
                            Mais lidos
                        </h2>
                        <ul class="space-y-4">
                            @foreach ($postsMais as $mais)
                                <li class="flex gap-3">
                                    <a href="{{ route('web.blog.artigo', ['slug' => $mais->slug]) }}" class="shrink-0">
                                        <img src="{{ $mais->cover() }}" alt="{{ $mais->titulo }}"
                                             class="h-16 w-24 rounded object-cover" />
                                    </a>
                                    <a href="{{ route('web.blog.artigo', ['slug' => $mais->slug]) }}"
                                       class="text-sm font-semibold text-tie-dark hover:text-tie-greenDark">
                                        {{ $mais->titulo }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </aside>
                @endif
            </div>
        </div>
    </section>

@endsection
