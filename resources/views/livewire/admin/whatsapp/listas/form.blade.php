@section('title', $listaId ? 'Editar Lista' : 'Cadastrar Lista')
@section('breadcrumb', 'Painel de Controle / WhatsApp / Listas / ' . ($listaId ? 'Editar' : 'Cadastrar'))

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
                    <i class="fab fa-whatsapp mr-1 text-emerald-500"></i>
                    {{ $listaId ? 'Editar lista' : 'Nova lista' }}
                </h2>
                <a href="{{ route('listas.whatsapp') }}" class="btn btn-secondary btn-sm">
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
                    <label class="form-label" for="content">Descrição da lista</label>
                    <textarea id="content" wire:model="content" rows="5" class="form-textarea" placeholder="Descrição da lista..."></textarea>
                    @error('content')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-gray-200 px-5 py-4">
                <a href="{{ route('listas.whatsapp') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                    <i class="fas fa-check"></i>
                    {{ $listaId ? 'Salvar alterações' : 'Cadastrar lista' }}
                </button>
            </div>
        </div>
    </form>
</div>
