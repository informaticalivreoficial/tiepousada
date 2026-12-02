@section('title', 'E-mail enviado')
@section('breadcrumb', 'Painel de Controle / Email / E-mail enviado')

<div class="mx-auto max-w-xl">
    <div class="card">
        <div class="card-body flex flex-col items-center gap-4 py-10 text-center">
            <span class="flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-3xl text-emerald-600">
                <i class="fas fa-check"></i>
            </span>

            <div>
                <h2 class="text-lg font-semibold text-gray-900">E-mail enviado com sucesso!</h2>
                <p class="mt-1 text-sm text-gray-500">A mensagem foi entregue ao serviço de e-mail.</p>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-2">
                <a href="{{ route('email.send') }}" class="btn btn-primary">
                    <i class="fas fa-envelope"></i> Enviar um novo e-mail
                </a>
                <a href="{{ route('home') }}" class="btn btn-secondary">
                    <i class="fas fa-tachometer-alt"></i> Voltar ao painel
                </a>
            </div>
        </div>
    </div>
</div>
