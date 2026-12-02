<form wire:submit.prevent="enviar" class="space-y-5" autocomplete="off">
    {{-- Honeypots anti-spam (ocultos) --}}
    <div class="hidden" aria-hidden="true">
        <input type="text" wire:model="bairro" tabindex="-1" autocomplete="off" />
        <input type="text" wire:model="cidade" tabindex="-1" autocomplete="off" />
    </div>

    @if ($sucesso)
        <div class="rounded border border-green-200 bg-green-50 px-4 py-3 text-sm font-semibold text-green-800">
            {{ $sucesso }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            Verifique os campos destacados abaixo.
        </div>
    @endif

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div>
            <label for="contato-nome" class="tie-label">Seu nome *</label>
            <input id="contato-nome" type="text" wire:model="nome" class="tie-campo" />
            @error('nome') <p class="tie-erro">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="contato-email" class="tie-label">Seu e-mail *</label>
            <input id="contato-email" type="email" wire:model="email" class="tie-campo" />
            @error('email') <p class="tie-erro">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="contato-telefone" class="tie-label">Seu telefone</label>
            <input id="contato-telefone" type="tel" wire:model="telefone" class="tie-campo" />
            @error('telefone') <p class="tie-erro">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="contato-mensagem" class="tie-label">Digite sua mensagem *</label>
        <textarea id="contato-mensagem" wire:model="mensagem" rows="6" class="tie-campo"></textarea>
        @error('mensagem') <p class="tie-erro">{{ $message }}</p> @enderror
    </div>

    <button type="submit" class="tie-botao" wire:loading.attr="disabled" wire:target="enviar">
        <i class="fa fa-envelope" aria-hidden="true"></i>
        <span wire:loading.remove wire:target="enviar">Enviar Agora</span>
        <span wire:loading wire:target="enviar">Enviando...</span>
    </button>
</form>
