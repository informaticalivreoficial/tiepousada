@section('title', $listaId ? 'Editar Lista' : 'Cadastrar Lista')
@section('breadcrumb', 'Painel de Controle / Email / Listas / ' . ($listaId ? 'Editar' : 'Cadastrar'))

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

    <form wire:submit="salvar" class="space-y-5">
        <div class="card">
            <div class="card-header">
                <h2 class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-envelope mr-1 text-marca-500"></i>
                    {{ $listaId ? 'Editar lista' : 'Nova lista' }}
                </h2>
                <a href="{{ route('listas') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
            </div>

            <div class="card-body space-y-5">
                <div class="grid gap-5 md:grid-cols-4">
                    <div class="md:col-span-3">
                        <label class="form-label" for="titulo">Título <span class="text-red-500">*</span></label>
                        <input id="titulo" type="text" wire:model="titulo" class="form-input" placeholder="Nome da lista" autocomplete="off">
                        @error('titulo')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label" for="status">Status</label>
                        <select id="status" wire:model="status" class="form-select">
                            <option value="1">Ativa</option>
                            <option value="0">Inativa</option>
                        </select>
                        @error('status')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <h3 class="mb-3 text-sm font-semibold text-gray-900"><i class="fas fa-server mr-1 text-marca-500"></i> Servidor SMTP</h3>
                    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                        <div>
                            <label class="form-label" for="servidorSmtp">Servidor SMTP</label>
                            <input id="servidorSmtp" type="text" wire:model="servidorSmtp" class="form-input" placeholder="smtp.exemplo.com" autocomplete="off">
                            @error('servidorSmtp')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label" for="servidorEmail">Usuário SMTP</label>
                            <input id="servidorEmail" type="email" wire:model="servidorEmail" class="form-input" placeholder="usuario@exemplo.com" autocomplete="off">
                            @error('servidorEmail')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label" for="servidorPorta">Porta SMTP</label>
                            <input id="servidorPorta" type="text" wire:model="servidorPorta" class="form-input" placeholder="587" inputmode="numeric">
                            @error('servidorPorta')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label" for="servidorSenha">Senha SMTP</label>
                            <input id="servidorSenha" type="password" wire:model="servidorSenha" class="form-input" placeholder="{{ $temSenha ? '••••••••' : 'Senha' }}" autocomplete="new-password">
                            @if ($listaId)
                                <p class="form-help">Deixe em branco para manter a senha atual.</p>
                            @endif
                            @error('servidorSenha')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div>
                    <label class="form-label" for="content">Descrição da lista</label>
                    <textarea id="content" wire:model="content" rows="5" class="form-textarea" placeholder="Descrição da lista..."></textarea>
                    @error('content')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-gray-200 px-5 py-4">
                <a href="{{ route('listas') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                    <i class="fas fa-check"></i>
                    {{ $listaId ? 'Salvar alterações' : 'Cadastrar lista' }}
                </button>
            </div>
        </div>
    </form>
</div>
