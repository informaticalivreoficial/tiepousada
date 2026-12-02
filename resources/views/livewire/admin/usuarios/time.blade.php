@section('title', $tituloPagina)
@section('breadcrumb', 'Painel de Controle / ' . $tituloPagina)

<div class="space-y-5">
    @if ($mensagem)
        <div
            x-data="{ visivel: true }"
            x-show="visivel"
            x-cloak
            x-transition
            class="flex items-start justify-between gap-4 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"
        >
            <span>{{ $mensagem }}</span>
            <button type="button" x-on:click="visivel = false" class="shrink-0 opacity-70 hover:opacity-100" aria-label="Fechar">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    @if ($mensagemErro)
        <div
            x-data="{ visivel: true }"
            x-show="visivel"
            x-cloak
            x-transition
            class="flex items-start justify-between gap-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"
        >
            <span>{{ $mensagemErro }}</span>
            <button type="button" x-on:click="visivel = false" class="shrink-0 opacity-70 hover:opacity-100" aria-label="Fechar">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="relative w-full sm:max-w-sm">
            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-gray-400">
                <i class="fas fa-search text-xs"></i>
            </span>
            <input
                type="search"
                wire:model.live.debounce.300ms="busca"
                placeholder="Pesquisar por nome ou e-mail..."
                class="form-input pl-9"
            >
        </div>

        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Cadastrar Usuário
        </a>
    </div>

    @if ($usuarios->isNotEmpty())
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($usuarios as $usuario)
                @php
                    $ativo = (int) $usuario->status === 1;
                    $whatsapp = \App\Livewire\Admin\Usuarios\Index::whatsappUrl($usuario);
                    $podeGerenciar = \App\Livewire\Admin\Usuarios\Index::podeGerenciar($usuario);
                @endphp
                <div wire:key="time-{{ $usuario->id }}" class="card flex flex-col {{ $ativo ? '' : 'bg-amber-50/60' }}">
                    <div class="flex items-start gap-4 p-5">
                        <img
                            src="{{ \App\Livewire\Admin\Usuarios\Index::avatarUrl($usuario) }}"
                            alt="{{ $usuario->name }}"
                            class="h-16 w-16 shrink-0 rounded-full object-cover ring-1 ring-gray-200"
                        >

                        <div class="min-w-0 flex-1">
                            <h3 class="truncate font-semibold text-gray-900">{{ $usuario->name }}</h3>
                            <p class="text-xs text-gray-500">{{ $usuario->funcao() }}</p>

                            @if (! empty($usuario->email))
                                <p class="mt-1 truncate text-xs text-gray-500">
                                    <i class="fas fa-envelope mr-1"></i>{{ $usuario->email }}
                                </p>
                            @endif
                            @if (! empty($usuario->celular))
                                <p class="truncate text-xs text-gray-500">
                                    <i class="fas fa-mobile-alt mr-1"></i>{{ $usuario->celular }}
                                </p>
                            @endif
                            @if (! empty($usuario->cidade))
                                <p class="truncate text-xs text-gray-500">
                                    <i class="fas fa-map-marker-alt mr-1"></i>{{ $usuario->cidade }}{{ $usuario->uf ? '/' . $usuario->uf : '' }}
                                </p>
                            @endif
                        </div>

                        <button
                            type="button"
                            wire:click="alternarStatus({{ $usuario->id }})"
                            wire:loading.attr="disabled"
                            class="relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition focus:outline-none focus:ring-2 focus:ring-marca-500 focus:ring-offset-2 {{ $ativo ? 'bg-marca-500' : 'bg-gray-300' }}"
                            title="{{ $ativo ? 'Desativar' : 'Ativar' }}"
                        >
                            <span class="sr-only">Alternar status</span>
                            <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition {{ $ativo ? 'translate-x-6' : 'translate-x-1' }}"></span>
                        </button>
                    </div>

                    <div class="mt-auto flex items-center justify-end gap-2 border-t border-gray-100 px-4 py-3">
                        @if ($whatsapp)
                            <a
                                href="{{ $whatsapp }}"
                                target="_blank"
                                rel="noopener"
                                class="btn btn-sm bg-emerald-500 text-white hover:bg-emerald-600"
                                title="Chamar no WhatsApp"
                            >
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        @endif
                        @if (! empty($usuario->email) && $usuario->id !== auth()->id())
                            <form action="{{ route('email.send') }}" method="post">
                                @csrf
                                <input type="hidden" name="nome" value="{{ $usuario->name }}">
                                <input type="hidden" name="email" value="{{ $usuario->email }}">
                                <button type="submit" class="btn btn-secondary btn-sm" title="Enviar e-mail">
                                    <i class="fas fa-envelope"></i>
                                </button>
                            </form>
                        @endif
                        <a
                            href="{{ route('users.view', ['id' => $usuario->id]) }}"
                            class="btn btn-secondary btn-sm"
                            title="Ver perfil"
                        >
                            <i class="fas fa-search"></i>
                        </a>
                        @if ($podeGerenciar)
                            <a
                                href="{{ route('users.edit', ['id' => $usuario->id]) }}"
                                class="btn btn-secondary btn-sm"
                                title="Editar"
                            >
                                <i class="fas fa-pen"></i>
                            </a>
                            @if ($usuario->id !== auth()->id())
                                <button
                                    type="button"
                                    wire:click="confirmarExclusao({{ $usuario->id }})"
                                    class="btn btn-danger btn-sm"
                                    title="Remover"
                                >
                                    <i class="fas fa-trash"></i>
                                </button>
                            @endif
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        @if ($usuarios->hasPages())
            <div class="card px-4 py-3">
                {{ $usuarios->links() }}
            </div>
        @endif
    @else
        <div class="card px-4 py-10 text-center text-gray-500">
            <i class="fas fa-inbox mb-2 block text-2xl text-gray-300"></i>
            Não foram encontrados registros.
        </div>
    @endif

    @include('livewire.admin.usuarios._modal-exclusao')
</div>
