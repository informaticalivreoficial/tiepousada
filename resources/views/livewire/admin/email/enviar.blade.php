@section('title', 'Escrever Mensagem')
@section('breadcrumb', 'Painel de Controle / Email / Escrever Mensagem')

<div x-data="{ copia: {{ $copiaPara !== '' ? 'true' : 'false' }} }" class="space-y-5">
    @if ($errors->any())
        <div class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <p class="mb-1 font-semibold"><i class="fas fa-exclamation-triangle mr-1"></i> Verifique os campos abaixo:</p>
            <ul class="list-inside list-disc space-y-0.5">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form wire:submit="enviar" class="space-y-5">
        <div class="card">
            <div class="card-header">
                <h2 class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-envelope mr-1 text-marca-500"></i>
                    Escrever mensagem
                </h2>
                <a href="{{ route('home') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
            </div>

            <div class="card-body space-y-5">
                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label class="form-label" for="remetenteEmail">Remetente <span class="text-red-500">*</span></label>
                        <select id="remetenteEmail" wire:model="remetenteEmail" class="form-select">
                            <option value="">Selecione um remetente</option>
                            @foreach ($opcoesRemetente as $email)
                                <option value="{{ $email }}">{{ $email }}</option>
                            @endforeach
                        </select>
                        @error('remetenteEmail') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="form-label" for="destinatarioEmail">Para <span class="text-red-500">*</span></label>
                        <input id="destinatarioEmail" type="email" wire:model="destinatarioEmail" class="form-input" placeholder="destinatario@exemplo.com.br">
                        @error('destinatarioEmail') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="form-label" for="destinatarioNome">Nome do destinatário</label>
                    <input id="destinatarioNome" type="text" wire:model="destinatarioNome" class="form-input" placeholder="Opcional">
                    @error('destinatarioNome') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <button type="button" x-on:click="copia = !copia" class="text-sm font-medium text-marca-600 hover:underline">
                        <span x-show="!copia">Com cópia &darr;</span>
                        <span x-show="copia" x-cloak>&uarr; Ocultar cópia</span>
                    </button>

                    <div x-show="copia" x-cloak class="mt-2">
                        <label class="form-label" for="copiaPara">Cópia para</label>
                        <input id="copiaPara" type="email" wire:model="copiaPara" class="form-input" placeholder="copia@exemplo.com.br">
                        @error('copiaPara') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="form-label" for="assunto">Assunto <span class="text-red-500">*</span></label>
                    <input id="assunto" type="text" wire:model="assunto" class="form-input" placeholder="Assunto do e-mail">
                    @error('assunto') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label" for="mensagem">Mensagem</label>
                    <x-editor
                        id="mensagem"
                        wire:model="mensagem"
                        placeholder="Digite sua mensagem..."
                        height="18rem"
                    />
                    @error('mensagem') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label" for="anexos">Anexos</label>

                    <div class="rounded-md border border-dashed border-gray-300 bg-gray-50 p-4">
                        <input
                            id="anexos"
                            type="file"
                            wire:model="anexos"
                            multiple
                            class="block w-full text-sm text-gray-600 file:mr-3 file:rounded-md file:border-0 file:bg-marca-500 file:px-3 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-marca-600"
                        >
                        <p class="form-help">Até 5 MB por arquivo. Você pode selecionar vários.</p>

                        <span wire:loading wire:target="anexos" class="mt-2 block text-xs text-gray-500">
                            <i class="fas fa-spinner fa-spin mr-1"></i> Enviando anexo(s)...
                        </span>

                        @error('anexos.*') <p class="form-error">{{ $message }}</p> @enderror

                        @if (! empty($anexos))
                            <ul class="mt-3 space-y-2">
                                @foreach ($anexos as $indice => $anexo)
                                    <li class="flex items-center justify-between gap-3 rounded-md border border-gray-200 bg-white px-3 py-2 text-sm">
                                        <span class="flex min-w-0 items-center gap-2 text-gray-600">
                                            <i class="fas fa-paperclip text-gray-400"></i>
                                            <span class="truncate">{{ $anexo->getClientOriginalName() }}</span>
                                        </span>
                                        <button
                                            type="button"
                                            wire:click="removerAnexo({{ $indice }})"
                                            class="shrink-0 text-red-500 hover:text-red-700"
                                            title="Remover anexo"
                                        >
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-gray-200 px-5 py-4">
                <a href="{{ route('home') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                    <i class="fas fa-paper-plane"></i>
                    <span wire:loading.remove wire:target="enviar">Enviar agora</span>
                    <span wire:loading wire:target="enviar">Enviando...</span>
                </button>
            </div>
        </div>
    </form>
</div>
