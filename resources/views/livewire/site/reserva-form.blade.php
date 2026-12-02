@php
    $opcoesAdultos = range(1, 6);
    $opcoesCriancas = range(0, 6);
@endphp

<form wire:submit.prevent="enviar" class="space-y-5" autocomplete="off">
    {{-- Honeypots anti-spam (ocultos) --}}
    <div class="hidden" aria-hidden="true">
        <input type="text" wire:model="bairro" tabindex="-1" autocomplete="off" />
        <input type="text" wire:model="cidade1" tabindex="-1" autocomplete="off" />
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

    @if ($apartamentoId)
        <input type="hidden" wire:model="apartamentoId" />
    @endif

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label for="reserva-nome" class="tie-label">Seu nome *</label>
            <input id="reserva-nome" type="text" wire:model="nome" class="tie-campo" />
            @error('nome') <p class="tie-erro">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="reserva-email" class="tie-label">Seu e-mail *</label>
            <input id="reserva-email" type="email" wire:model="email" class="tie-campo" />
            @error('email') <p class="tie-erro">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="reserva-telefone" class="tie-label">Seu telefone</label>
            <input id="reserva-telefone" type="tel" wire:model="telefone" class="tie-campo" />
            @error('telefone') <p class="tie-erro">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="reserva-checkin" class="tie-label">Check-in *</label>
                <input id="reserva-checkin" type="text" wire:model="checkin" placeholder="dd/mm/aaaa"
                       class="tie-campo" autocomplete="off" />
                @error('checkin') <p class="tie-erro">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="reserva-checkout" class="tie-label">Check-out *</label>
                <input id="reserva-checkout" type="text" wire:model="checkout" placeholder="dd/mm/aaaa"
                       class="tie-campo" autocomplete="off" />
                @error('checkout') <p class="tie-erro">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label for="reserva-adultos" class="tie-label">Adultos *</label>
            <select id="reserva-adultos" wire:model="adultos" class="tie-campo">
                @foreach($opcoesAdultos as $quantidade)
                    <option value="{{ $quantidade }}">{{ $quantidade }}</option>
                @endforeach
            </select>
            @error('adultos') <p class="tie-erro">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="reserva-criancas" class="tie-label">Crianças 0 a 5</label>
            <select id="reserva-criancas" wire:model="criancas" class="tie-campo">
                @foreach($opcoesCriancas as $quantidade)
                    <option value="{{ $quantidade }}">{{ $quantidade }}</option>
                @endforeach
            </select>
            @error('criancas') <p class="tie-erro">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="reserva-mensagem" class="tie-label">Informações adicionais</label>
        <textarea id="reserva-mensagem" wire:model="mensagem" rows="5" class="tie-campo"></textarea>
        @error('mensagem') <p class="tie-erro">{{ $message }}</p> @enderror
    </div>

    <button type="submit" class="tie-botao w-full" wire:loading.attr="disabled" wire:target="enviar">
        <i class="fa fa-paper-plane" aria-hidden="true"></i>
        <span wire:loading.remove wire:target="enviar">Solicitar Orçamento</span>
        <span wire:loading wire:target="enviar">Enviando...</span>
    </button>

    <p class="text-center text-xs text-gray-500">
        * Campos obrigatórios. Ao enviar, você concorda com nossa
        <a href="{{ route('web.politica') }}" class="tie-link">Política de Privacidade</a>.
    </p>
</form>
