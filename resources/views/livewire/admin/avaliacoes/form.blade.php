@section('title', $avaliacaoId ? 'Editar Avaliação' : 'Cadastrar Avaliação')
@section('breadcrumb', 'Painel de Controle / Avaliações / ' . ($avaliacaoId ? 'Editar' : 'Cadastrar'))

<div class="space-y-5">
    <form wire:submit="salvar" class="space-y-5">
        <div class="card">
            <div class="card-header">
                <h2 class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-star mr-1 text-marca-500"></i>
                    {{ $avaliacaoId ? 'Editar avaliação' : 'Nova avaliação' }}
                </h2>
                <a href="{{ route('avaliacoes.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
            </div>

            <div class="card-body space-y-5">
                <div class="grid gap-5 md:grid-cols-3">
                    <div class="md:col-span-2">
                        <label class="form-label" for="name">Nome <span class="text-red-500">*</span></label>
                        <input
                            id="name"
                            type="text"
                            wire:model="name"
                            class="form-input"
                            placeholder="Nome do cliente"
                            autocomplete="off"
                        >
                        @error('name')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label" for="email">E-mail</label>
                        <input
                            id="email"
                            type="email"
                            wire:model="email"
                            class="form-input"
                            placeholder="cliente@exemplo.com"
                            autocomplete="off"
                        >
                        @error('email')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid gap-5 md:grid-cols-4">
                    <div>
                        <label class="form-label" for="regiao">Região</label>
                        <input id="regiao" type="text" wire:model="regiao" class="form-input" placeholder="Ex.: Sudeste">
                        @error('regiao')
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

                    <div>
                        <label class="form-label" for="cidade">Cidade</label>
                        <input id="cidade" type="text" wire:model="cidade" class="form-input" placeholder="Cidade">
                        @error('cidade')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label" for="status">Exibir no site?</label>
                        <select id="status" wire:model="status" class="form-select">
                            <option value="1">Sim</option>
                            <option value="0">Não</option>
                        </select>
                        @error('status')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="form-label" for="questao7Content">Avaliação</label>
                    <textarea
                        id="questao7Content"
                        wire:model="questao7Content"
                        rows="5"
                        class="form-textarea"
                        placeholder="Comentário do cliente..."
                    ></textarea>
                    @error('questao7Content')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                @if ($avaliacaoId)
                    <p class="form-help">
                        As notas das questões e a data de check-out são preenchidas pelo formulário público de avaliação.
                    </p>
                @endif
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-gray-200 px-5 py-4">
                <a href="{{ route('avaliacoes.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                    <i class="fas fa-check"></i>
                    {{ $avaliacaoId ? 'Salvar alterações' : 'Cadastrar agora' }}
                </button>
            </div>
        </div>
    </form>
</div>
