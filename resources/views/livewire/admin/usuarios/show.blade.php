@section('title', 'Perfil de ' . $usuario->name)
@section('breadcrumb', 'Painel de Controle / Usuários / Perfil')

@php
    $ativo = (int) $usuario->status === 1;
    $podeGerenciar = \App\Livewire\Admin\Usuarios\Index::podeGerenciar($usuario);
@endphp

<div class="space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Voltar para clientes
        </a>

        @if ($podeGerenciar)
            <a href="{{ route('users.edit', ['id' => $usuario->id]) }}" class="btn btn-primary btn-sm">
                <i class="fas fa-pen"></i> Editar usuário
            </a>
        @endif
    </div>

    <div class="grid gap-5 lg:grid-cols-3">
        {{-- Cartão de perfil --}}
        <div class="card p-6 text-center">
            <img
                src="{{ \App\Livewire\Admin\Usuarios\Index::avatarUrl($usuario) }}"
                alt="{{ $usuario->name }}"
                class="mx-auto h-28 w-28 rounded-full object-cover ring-4 ring-marca-100"
            >

            <h2 class="mt-4 text-lg font-semibold text-gray-900">{{ $usuario->name }}</h2>
            <p class="text-sm text-gray-500">{{ $usuario->funcao() }}</p>

            <span class="badge mt-3 {{ $ativo ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                <i class="fas {{ $ativo ? 'fa-check' : 'fa-exclamation-triangle' }} mr-1"></i>
                {{ $ativo ? 'Ativo' : 'Inativo' }}
            </span>

            <dl class="mt-5 space-y-2 text-left text-sm">
                @if (! empty($usuario->email))
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-envelope w-4 text-center text-gray-400"></i>
                        <span class="truncate">{{ $usuario->email }}</span>
                    </div>
                @endif
                @if (! empty($usuario->celular))
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-mobile-alt w-4 text-center text-gray-400"></i>
                        {{ $usuario->celular }}
                    </div>
                @endif
                @if (! empty($usuario->whatsapp))
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fab fa-whatsapp w-4 text-center text-gray-400"></i>
                        {{ $usuario->whatsapp }}
                    </div>
                @endif
                @if (! empty($usuario->created_at))
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-calendar w-4 text-center text-gray-400"></i>
                        Desde {{ $usuario->created_at }}
                    </div>
                @endif
            </dl>
        </div>

        {{-- Dados --}}
        <div class="space-y-5 lg:col-span-2">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-gray-900"><i class="fas fa-id-card mr-1 text-marca-500"></i> Informações pessoais</h3>
                </div>
                <div class="card-body grid gap-4 sm:grid-cols-2">
                    <div>
                        <span class="text-xs uppercase tracking-wide text-gray-400">CPF</span>
                        <p class="text-sm text-gray-800">{{ $usuario->cpf ?: '—' }}</p>
                    </div>
                    <div>
                        <span class="text-xs uppercase tracking-wide text-gray-400">RG</span>
                        <p class="text-sm text-gray-800">{{ $usuario->rg ?: '—' }}{{ $usuario->rg_expedicao ? ' / ' . $usuario->rg_expedicao : '' }}</p>
                    </div>
                    <div>
                        <span class="text-xs uppercase tracking-wide text-gray-400">Data de nascimento</span>
                        <p class="text-sm text-gray-800">{{ $usuario->nasc ?: '—' }}</p>
                    </div>
                    <div>
                        <span class="text-xs uppercase tracking-wide text-gray-400">Naturalidade</span>
                        <p class="text-sm text-gray-800">{{ $usuario->naturalidade ?: '—' }}</p>
                    </div>
                    <div>
                        <span class="text-xs uppercase tracking-wide text-gray-400">Gênero</span>
                        <p class="text-sm text-gray-800">{{ $usuario->genero ? ucfirst($usuario->genero) : '—' }}</p>
                    </div>
                    <div>
                        <span class="text-xs uppercase tracking-wide text-gray-400">Estado civil</span>
                        <p class="text-sm text-gray-800">{{ $usuario->estado_civil ? ucfirst($usuario->estado_civil) : '—' }}</p>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-gray-900"><i class="fas fa-address-book mr-1 text-marca-500"></i> Contato e endereço</h3>
                </div>
                <div class="card-body grid gap-4 sm:grid-cols-2">
                    <div>
                        <span class="text-xs uppercase tracking-wide text-gray-400">Telefone</span>
                        <p class="text-sm text-gray-800">{{ $usuario->telefone ?: '—' }}</p>
                    </div>
                    <div>
                        <span class="text-xs uppercase tracking-wide text-gray-400">Celular</span>
                        <p class="text-sm text-gray-800">{{ $usuario->celular ?: '—' }}</p>
                    </div>
                    <div>
                        <span class="text-xs uppercase tracking-wide text-gray-400">E-mail alternativo</span>
                        <p class="text-sm text-gray-800">{{ $usuario->email1 ?: '—' }}</p>
                    </div>
                    <div>
                        <span class="text-xs uppercase tracking-wide text-gray-400">Telegram</span>
                        <p class="text-sm text-gray-800">{{ $usuario->telegram ?: '—' }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <span class="text-xs uppercase tracking-wide text-gray-400">Endereço</span>
                        <p class="text-sm text-gray-800">
                            {{ $usuario->rua ?: '—' }}{{ $usuario->num ? ', ' . $usuario->num : '' }}{{ $usuario->complemento ? ' - ' . $usuario->complemento : '' }}
                            @if ($usuario->bairro)
                                <br>{{ $usuario->bairro }}
                            @endif
                            @if ($usuario->cidade || $usuario->uf)
                                <br>{{ $usuario->cidade }}{{ $usuario->uf ? '/' . $usuario->uf : '' }}
                            @endif
                            @if ($usuario->cep)
                                <br>CEP {{ $usuario->cep }}
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            @if ($usuario->facebook || $usuario->instagram || $usuario->linkedin || $usuario->youtube || $usuario->twitter || $usuario->vimeo || $usuario->fliccr)
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-sm font-semibold text-gray-900"><i class="fas fa-share-alt mr-1 text-marca-500"></i> Redes sociais</h3>
                    </div>
                    <div class="card-body flex flex-wrap gap-2">
                        @foreach (['facebook' => 'facebook', 'instagram' => 'instagram', 'linkedin' => 'linkedin', 'youtube' => 'youtube', 'twitter' => 'twitter', 'vimeo' => 'vimeo', 'fliccr' => 'flickr'] as $campo => $icone)
                            @if (! empty($usuario->{$campo}))
                                <span class="badge bg-gray-100 text-gray-700">
                                    <i class="fab fa-{{ $icone }} mr-1"></i>{{ $usuario->{$campo} }}
                                </span>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
