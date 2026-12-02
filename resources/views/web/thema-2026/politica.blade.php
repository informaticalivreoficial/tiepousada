@extends("web.{$configuracoes->template}.master.master")

@section('content')

    <section class="bg-tie-greenDark py-12 text-white">
        <div class="mx-auto max-w-6xl px-4">
            <h1 class="font-serif text-3xl font-bold md:text-4xl">Política de Privacidade</h1>
            <nav class="tie-breadcrumb mt-3" aria-label="Trilha de navegação">
                <a href="{{ route('web.home') }}">Início</a>
                <i class="fa fa-angle-right text-xs" aria-hidden="true"></i>
                <span class="font-semibold text-tie-yellow">Política de Privacidade</span>
            </nav>
        </div>
    </section>

    <section class="py-12">
        <div class="mx-auto max-w-4xl px-4">
            <div class="tie-conteudo">
                {!! $configuracoes->politicas_de_privacidade !!}
            </div>
        </div>
    </section>

@endsection
