@extends("web.{$configuracoes->template}.master.master")

@section('content')

    <section class="bg-tie-greenDark py-12 text-white">
        <div class="mx-auto max-w-6xl px-4">
            <h1 class="font-serif text-3xl font-bold md:text-4xl">Atendimento</h1>
            <nav class="tie-breadcrumb mt-3" aria-label="Trilha de navegação">
                <a href="{{ route('web.home') }}">Início</a>
                <i class="fa fa-angle-right text-xs" aria-hidden="true"></i>
                <span class="font-semibold text-tie-yellow">Atendimento</span>
            </nav>
        </div>
    </section>

    <section class="py-12">
        <div class="mx-auto max-w-6xl px-4">
            <div class="mb-10 grid grid-cols-1 gap-6 text-center md:grid-cols-3">
                <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                    <i class="fa fa-map-marker text-3xl text-tie-greenDark" aria-hidden="true"></i>
                    <h2 class="mb-2 mt-3 font-serif text-lg font-bold text-tie-dark">Endereço</h2>
                    <p class="text-sm leading-relaxed text-gray-600">
                        @if ($configuracoes->rua)
                            {{ $configuracoes->rua }}
                            @if ($configuracoes->num), {{ $configuracoes->num }} @endif
                            @if ($configuracoes->bairro), {{ $configuracoes->bairro }} @endif
                            @if ($configuracoes->cidade)
                                <br />{{ $configuracoes->cidade }}/{{ $configuracoes->uf }}
                            @endif
                        @endif
                    </p>
                </div>

                <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                    <i class="fa fa-phone text-3xl text-tie-greenDark" aria-hidden="true"></i>
                    <h2 class="mb-2 mt-3 font-serif text-lg font-bold text-tie-dark">Telefones</h2>
                    <p class="text-sm leading-relaxed text-gray-600">
                        @if ($configuracoes->telefone1) {{ $configuracoes->telefone1 }} @endif
                        @if ($configuracoes->telefone2) <br />{{ $configuracoes->telefone2 }} @endif
                        @if ($configuracoes->telefone3) <br />{{ $configuracoes->telefone3 }} @endif
                    </p>
                </div>

                <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                    <i class="fa fa-envelope text-3xl text-tie-greenDark" aria-hidden="true"></i>
                    <h2 class="mb-2 mt-3 font-serif text-lg font-bold text-tie-dark">E-mail</h2>
                    <p class="break-all text-sm leading-relaxed text-gray-600">
                        @if ($configuracoes->email)
                            <a href="mailto:{{ $configuracoes->email }}" class="tie-link">{{ $configuracoes->email }}</a>
                        @endif
                        @if ($configuracoes->email1)
                            <br /><a href="mailto:{{ $configuracoes->email1 }}" class="tie-link">{{ $configuracoes->email1 }}</a>
                        @endif
                    </p>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm md:p-8">
                <h2 class="mb-6 font-serif text-2xl font-bold text-tie-dark">Envie sua mensagem</h2>
                @livewire('site.contato-form')
            </div>
        </div>
    </section>

@endsection
