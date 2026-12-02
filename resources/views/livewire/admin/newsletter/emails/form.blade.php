@section('title', $newsletterId ? 'Editar Inscrito' : 'Cadastrar E-mail')
@section('breadcrumb', 'Painel de Controle / Email / ' . ($newsletterId ? 'Editar inscrito' : 'Cadastrar e-mail'))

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
                    {{ $newsletterId ? 'Editar inscrito' : 'Novo e-mail' }}
                </h2>
                <a href="{{ route('listas') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
            </div>

            <div class="card-body space-y-5">
                <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                    <div>
                        <label class="form-label" for="nome">Nome <span class="text-red-500">*</span></label>
                        <input id="nome" type="text" wire:model="nome" class="form-input" placeholder="Nome do inscrito" autocomplete="off">
                        @error('nome')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label" for="email">E-mail <span class="text-red-500">*</span></label>
                        <input id="email" type="email" wire:model="email" class="form-input" placeholder="inscrito@exemplo.com" autocomplete="off">
                        @error('email')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label" for="autorizacao">Autorizado?</label>
                        <select id="autorizacao" wire:model="autorizacao" class="form-select">
                            <option value="1">Sim</option>
                            <option value="0">Não</option>
                        </select>
                        @error('autorizacao')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="form-label" for="categoria">
                            Lista <span class="text-red-500">*</span>
                            <a href="{{ route('listas.create') }}" class="ml-1 text-xs font-normal text-marca-600 hover:underline">
                                (cadastrar lista)
                            </a>
                        </label>
                        <select id="categoria" wire:model="categoria" class="form-select">
                            <option value="">Selecione a lista</option>
                            @foreach ($listas as $lista)
                                <option value="{{ $lista->id }}">{{ $lista->titulo }}</option>
                            @endforeach
                        </select>
                        @error('categoria')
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
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-gray-200 px-5 py-4">
                <a href="{{ route('listas') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                    <i class="fas fa-check"></i>
                    {{ $newsletterId ? 'Salvar alterações' : 'Cadastrar e-mail' }}
                </button>
            </div>
        </div>
    </form>
</div>

@script
<script>
    window.mascaraTelefone ??= function (event) {
        let valor = event.target.value.replace(/\D/g, '').slice(0, 11);

        if (valor.length > 10) {
            valor = valor.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
        } else {
            valor = valor.replace(/(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
        }

        event.target.value = valor;
    };
</script>
@endscript
