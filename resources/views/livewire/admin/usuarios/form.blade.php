@php
    $tituloPagina = $usuarioId ? 'Editar Usuário' : 'Cadastrar Usuário';
    $atorEhSuperadmin = (int) (auth()->user()->superadmin ?? 0) === 1;
@endphp

@section('title', $tituloPagina)
@section('breadcrumb', 'Painel de Controle / Usuários / ' . ($usuarioId ? 'Editar' : 'Cadastrar'))

<div x-data="{ aba: 'dados' }" class="space-y-5">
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

    <form wire:submit="salvar" enctype="multipart/form-data" class="space-y-5">
        <div class="card">
            <div class="card-header">
                <h2 class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-user mr-1 text-marca-500"></i>
                    {{ $tituloPagina }}
                </h2>
                <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
            </div>

            {{-- Abas sem jQuery --}}
            <div class="border-b border-gray-200 px-5">
                <nav class="-mb-px flex gap-4">
                    <button
                        type="button"
                        x-on:click="aba = 'dados'"
                        class="border-b-2 px-1 py-3 text-sm font-medium transition"
                        x-bind:class="aba === 'dados' ? 'border-marca-500 text-marca-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                    >
                        <i class="fas fa-id-card mr-1"></i> Dados cadastrais
                    </button>
                    <button
                        type="button"
                        x-on:click="aba = 'redes'"
                        class="border-b-2 px-1 py-3 text-sm font-medium transition"
                        x-bind:class="aba === 'redes' ? 'border-marca-500 text-marca-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                    >
                        <i class="fas fa-share-alt mr-1"></i> Redes sociais
                    </button>
                    <button
                        type="button"
                        x-on:click="aba = 'permissoes'"
                        class="border-b-2 px-1 py-3 text-sm font-medium transition"
                        x-bind:class="aba === 'permissoes' ? 'border-marca-500 text-marca-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                    >
                        <i class="fas fa-user-shield mr-1"></i> Permissões
                    </button>
                </nav>
            </div>

            <div class="card-body space-y-6">
                {{-- Aba dados --}}
                <div x-show="aba === 'dados'" x-cloak class="space-y-6">
                    <div class="grid gap-5 lg:grid-cols-4">
                        <div class="lg:col-span-1">
                            <label class="form-label">Avatar</label>
                            <div class="rounded-md border border-dashed border-gray-300 bg-gray-50 p-4 text-center">
                                <img src="{{ $avatarUrl }}" alt="{{ $name }}" class="mx-auto h-32 w-32 rounded-full object-cover ring-1 ring-gray-200">

                                <input
                                    id="avatar"
                                    type="file"
                                    wire:model="avatar"
                                    accept="image/png,image/jpeg,image/webp"
                                    class="mt-3 block w-full text-xs text-gray-600 file:mr-2 file:rounded-md file:border-0 file:bg-marca-500 file:px-2 file:py-1.5 file:text-xs file:font-medium file:text-white hover:file:bg-marca-600"
                                >

                                <div class="mt-2 text-xs text-gray-500">
                                    <span wire:loading wire:target="avatar"><i class="fas fa-spinner fa-spin mr-1"></i> Enviando...</span>
                                    <span>JPG, PNG ou WebP, até 4 MB.</span>
                                </div>

                                @error('avatar')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror

                                @if ($avatarAtual)
                                    <button
                                        type="button"
                                        wire:click="removerAvatar"
                                        wire:loading.attr="disabled"
                                        wire:confirm="Remover o avatar atual?"
                                        class="btn btn-danger btn-sm mt-2"
                                    >
                                        <i class="fas fa-trash"></i> Remover avatar
                                    </button>
                                @endif
                            </div>
                        </div>

                        <div class="space-y-5 lg:col-span-3">
                            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                                <div class="sm:col-span-2">
                                    <label class="form-label" for="name">Nome <span class="text-red-500">*</span></label>
                                    <input id="name" type="text" wire:model="name" class="form-input" placeholder="Nome completo" autocomplete="off">
                                    @error('name')
                                        <p class="form-error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="form-label" for="nasc">Data de nascimento <span class="text-red-500">*</span></label>
                                    <input id="nasc" type="text" wire:model="nasc" class="form-input" placeholder="dd/mm/aaaa" inputmode="numeric">
                                    @error('nasc')
                                        <p class="form-error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="form-label" for="genero">Gênero <span class="text-red-500">*</span></label>
                                    <select id="genero" wire:model="genero" class="form-select">
                                        <option value="masculino">Masculino</option>
                                        <option value="feminino">Feminino</option>
                                    </select>
                                    @error('genero')
                                        <p class="form-error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="form-label" for="estadoCivil">Estado civil <span class="text-red-500">*</span></label>
                                    <select id="estadoCivil" wire:model="estadoCivil" class="form-select">
                                        <option value="casado">Casado(a)</option>
                                        <option value="separado">Separado(a)</option>
                                        <option value="solteiro">Solteiro(a)</option>
                                        <option value="divorciado">Divorciado(a)</option>
                                        <option value="viuvo">Viúvo(a)</option>
                                    </select>
                                    @error('estadoCivil')
                                        <p class="form-error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="form-label" for="cpf">CPF <span class="text-red-500">*</span></label>
                                    <input id="cpf" type="text" wire:model="cpf" oninput="mascaraCpf(event)" class="form-input" placeholder="000.000.000-00" inputmode="numeric">
                                    @error('cpf')
                                        <p class="form-error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="form-label" for="rg">RG</label>
                                    <input id="rg" type="text" wire:model="rg" class="form-input" placeholder="RG">
                                    @error('rg')
                                        <p class="form-error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="form-label" for="rgExpedicao">Órgão expedidor</label>
                                    <input id="rgExpedicao" type="text" wire:model="rgExpedicao" class="form-input" placeholder="Expedição">
                                    @error('rgExpedicao')
                                        <p class="form-error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="form-label" for="naturalidade">Naturalidade</label>
                                    <input id="naturalidade" type="text" wire:model="naturalidade" class="form-input" placeholder="Cidade de nascimento">
                                    @error('naturalidade')
                                        <p class="form-error">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="mb-3 text-sm font-semibold text-gray-900"><i class="fas fa-map-marker-alt mr-1 text-marca-500"></i> Endereço</h3>
                        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                            <div>
                                <label class="form-label" for="cep">CEP</label>
                                <input id="cep" type="text" wire:model.blur="cep" oninput="mascaraCep(event)" class="form-input" placeholder="00000-000" inputmode="numeric">
                                <p class="form-help">Preenche o endereço automaticamente.</p>
                                @error('cep')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="form-label" for="uf">Estado</label>
                                <input id="uf" type="text" wire:model="uf" class="form-input" placeholder="UF" maxlength="2">
                                @error('uf')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label class="form-label" for="cidade">Cidade</label>
                                <input id="cidade" type="text" wire:model="cidade" class="form-input" placeholder="Cidade">
                                @error('cidade')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label class="form-label" for="bairro">Bairro</label>
                                <input id="bairro" type="text" wire:model="bairro" class="form-input" placeholder="Bairro">
                                @error('bairro')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label class="form-label" for="rua">Rua/Av.</label>
                                <input id="rua" type="text" wire:model="rua" class="form-input" placeholder="Rua/Av.">
                                @error('rua')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="form-label" for="num">Número</label>
                                <input id="num" type="text" wire:model="num" class="form-input" placeholder="Número">
                                @error('num')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="form-label" for="complemento">Complemento</label>
                                <input id="complemento" type="text" wire:model="complemento" class="form-input" placeholder="Opcional">
                                @error('complemento')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="mb-3 text-sm font-semibold text-gray-900"><i class="fas fa-phone mr-1 text-marca-500"></i> Contato</h3>
                        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                            <div>
                                <label class="form-label" for="telefone">Telefone</label>
                                <input id="telefone" type="text" wire:model="telefone" oninput="mascaraTelefone(event)" class="form-input" placeholder="(00) 0000-0000" inputmode="numeric">
                                @error('telefone')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="form-label" for="celular">Celular <span class="text-red-500">*</span></label>
                                <input id="celular" type="text" wire:model="celular" oninput="mascaraTelefone(event)" class="form-input" placeholder="(00) 00000-0000" inputmode="numeric">
                                @error('celular')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="form-label" for="whatsapp">WhatsApp</label>
                                <input id="whatsapp" type="text" wire:model="whatsapp" oninput="mascaraTelefone(event)" class="form-input" placeholder="(00) 00000-0000" inputmode="numeric">
                                @error('whatsapp')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="form-label" for="email">E-mail <span class="text-red-500">*</span></label>
                                <input id="email" type="email" wire:model="email" class="form-input" placeholder="melhor@email.com" autocomplete="off">
                                @error('email')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="form-label" for="email1">E-mail alternativo</label>
                                <input id="email1" type="email" wire:model="email1" class="form-input" placeholder="alternativo@email.com" autocomplete="off">
                                @error('email1')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="form-label" for="telegram">Telegram</label>
                                <input id="telegram" type="text" wire:model="telegram" class="form-input" placeholder="Usuário Telegram">
                                @error('telegram')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    @if (! $usuarioId || $atorEhSuperadmin)
                        <div>
                            <h3 class="mb-3 text-sm font-semibold text-gray-900"><i class="fas fa-lock mr-1 text-marca-500"></i> Acesso</h3>
                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label class="form-label" for="password">
                                        {{ $usuarioId ? 'Nova senha' : 'Senha' }}
                                        @if (! $usuarioId)
                                            <span class="text-red-500">*</span>
                                        @endif
                                    </label>
                                    <input id="password" type="password" wire:model="password" class="form-input" placeholder="Mínimo de 6 caracteres" autocomplete="new-password">
                                    @if ($usuarioId)
                                        <p class="form-help">Deixe em branco para manter a senha atual.</p>
                                    @endif
                                    @error('password')
                                        <p class="form-error">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Aba redes sociais --}}
                <div x-show="aba === 'redes'" x-cloak>
                    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ([
                            'facebook' => 'Facebook',
                            'twitter' => 'Twitter',
                            'youtube' => 'YouTube',
                            'fliccr' => 'Flickr',
                            'instagram' => 'Instagram',
                            'vimeo' => 'Vimeo',
                            'linkedin' => 'LinkedIn',
                        ] as $campo => $rotulo)
                            <div>
                                <label class="form-label" for="{{ $campo }}">{{ $rotulo }}</label>
                                <input id="{{ $campo }}" type="text" wire:model="{{ $campo }}" class="form-input" placeholder="{{ $rotulo }}" autocomplete="off">
                                @error($campo)
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Aba permissões --}}
                <div x-show="aba === 'permissoes'" x-cloak>
                    <div class="rounded-md border border-gray-200 bg-gray-50 p-5">
                        <h3 class="text-sm font-semibold text-gray-900">Acesso ao sistema</h3>
                        <p class="form-help mb-4">Se nenhum perfil for marcado, o usuário será salvo como Cliente.</p>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <label class="flex items-center gap-2 rounded-md border border-gray-200 bg-white px-3 py-2 text-sm">
                                <input type="checkbox" wire:model="editor" class="h-4 w-4 rounded border-gray-300 accent-marca-500">
                                <span>
                                    <b class="block text-gray-800">Editor</b>
                                    <span class="text-xs text-gray-500">Pode gerenciar conteúdos.</span>
                                </span>
                            </label>

                            <label class="flex items-center gap-2 rounded-md border border-gray-200 bg-white px-3 py-2 text-sm">
                                <input type="checkbox" wire:model="admin" class="h-4 w-4 rounded border-gray-300 accent-marca-500">
                                <span>
                                    <b class="block text-gray-800">Administrativo</b>
                                    <span class="text-xs text-gray-500">Acesso ao painel administrativo.</span>
                                </span>
                            </label>

                            <label class="flex items-center gap-2 rounded-md border border-gray-200 bg-white px-3 py-2 text-sm">
                                <input type="checkbox" wire:model="client" class="h-4 w-4 rounded border-gray-300 accent-marca-500">
                                <span>
                                    <b class="block text-gray-800">Cliente</b>
                                    <span class="text-xs text-gray-500">Cliente da pousada.</span>
                                </span>
                            </label>

                            @if ($atorEhSuperadmin)
                                <label class="flex items-center gap-2 rounded-md border border-gray-200 bg-white px-3 py-2 text-sm">
                                    <input type="checkbox" wire:model="superadmin" class="h-4 w-4 rounded border-gray-300 accent-marca-500">
                                    <span>
                                        <b class="block text-gray-800">Super Administrador</b>
                                        <span class="text-xs text-gray-500">Acesso total, inclusive a perfis.</span>
                                    </span>
                                </label>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-gray-200 px-5 py-4">
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                    <i class="fas fa-check"></i>
                    {{ $usuarioId ? 'Salvar alterações' : 'Cadastrar usuário' }}
                </button>
            </div>
        </div>
    </form>
</div>

@script
<script>
    window.mascaraCpf ??= function (event) {
        let valor = event.target.value.replace(/\D/g, '').slice(0, 11);
        valor = valor.replace(/(\d{3})(\d)/, '$1.$2');
        valor = valor.replace(/(\d{3})(\d)/, '$1.$2');
        valor = valor.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
        event.target.value = valor;
    };

    window.mascaraTelefone ??= function (event) {
        let valor = event.target.value.replace(/\D/g, '').slice(0, 11);

        if (valor.length > 10) {
            valor = valor.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
        } else {
            valor = valor.replace(/(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
        }

        event.target.value = valor;
    };

    window.mascaraCep ??= function (event) {
        let valor = event.target.value.replace(/\D/g, '').slice(0, 8);
        valor = valor.replace(/(\d{5})(\d)/, '$1-$2');
        event.target.value = valor;
    };
</script>
@endscript
