@extends("web.{$configuracoes->template}.master.master")

@section('content')

    <section class="bg-tie-greenDark py-12 text-white">
        <div class="mx-auto max-w-6xl px-4">
            <h1 class="font-serif text-3xl font-bold md:text-4xl">Reservas</h1>
            <nav class="tie-breadcrumb mt-3" aria-label="Trilha de navegação">
                <a href="{{ route('web.home') }}">Início</a>
                <i class="fa fa-angle-right text-xs" aria-hidden="true"></i>
                <span class="font-semibold text-tie-yellow">Pré-Reserva</span>
            </nav>
        </div>
    </section>

    <section class="py-12">
        <div class="mx-auto max-w-6xl px-4">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-2">
                <div>
                    <h2 class="mb-2 font-serif text-2xl font-bold text-tie-dark">Formulário de Orçamento</h2>
                    <p class="mb-6 text-sm text-gray-600">
                        Preencha os dados abaixo e receba nossa proposta de reserva por e-mail.
                    </p>

                    @livewire('site.reserva-form', [
                        'checkin' => $dadosForm['checkini'] ?? '',
                        'checkout' => $dadosForm['checkouti'] ?? '',
                        'adultos' => $dadosForm['adultos'] ?? '',
                        'criancas' => $dadosForm['cri_0_5'] ?? '',
                        'apartamentoId' => $dadosForm['apart_id'] ?? null,
                    ])

                    <div class="mt-8 rounded-lg border border-tie-green/40 bg-green-50 p-5">
                        <p class="mb-3 text-sm text-gray-700">
                            Se desejar efetuar sua reserva on-line, no site
                            <span class="font-semibold text-tie-greenDark">Booking.com</span>,
                            clique no botão ao lado.
                        </p>
                        <a href="http://www.booking.com/hotel/br/pousada-do-tia-c.html?aid=330843;lang=pt-br"
                           target="_blank" rel="noopener" class="tie-botao w-full sm:w-auto">
                            Booking.com
                        </a>
                    </div>

                    <div class="mt-6 text-center">
                        <img src="{{ url('frontend/'.$configuracoes->template.'/assets/images/visa.jpg') }}"
                             alt="Formas de pagamento" class="mx-auto max-h-12" />
                    </div>
                </div>

                <aside>
                    @if ($politicareserva)
                        <h2 class="mb-4 font-serif text-2xl font-bold text-tie-dark">{{ $politicareserva->titulo }}</h2>
                        <div class="tie-conteudo">
                            {!! $politicareserva->content !!}
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </section>

@endsection
