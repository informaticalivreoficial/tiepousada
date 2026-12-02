@php
    $opcoesAdultos = range(1, 6);
    $opcoesCriancas = range(0, 6);
@endphp

<form wire:submit.prevent="buscar" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
    <div>
        <label for="busca-checkin" class="tie-label">Check-in</label>
        <input id="busca-checkin" type="text" wire:model="checkin" placeholder="dd/mm/aaaa"
               class="tie-campo" autocomplete="off" inputmode="numeric" />
        @error('checkin') <p class="tie-erro">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="busca-checkout" class="tie-label">Check-out</label>
        <input id="busca-checkout" type="text" wire:model="checkout" placeholder="dd/mm/aaaa"
               class="tie-campo" autocomplete="off" inputmode="numeric" />
        @error('checkout') <p class="tie-erro">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="busca-adultos" class="tie-label">Adultos</label>
        <select id="busca-adultos" wire:model="adultos" class="tie-campo">
            @foreach($opcoesAdultos as $quantidade)
                <option value="{{ $quantidade }}">{{ $quantidade }}</option>
            @endforeach
        </select>
        @error('adultos') <p class="tie-erro">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="busca-criancas" class="tie-label">Crianças 0 a 5</label>
        <select id="busca-criancas" wire:model="criancas" class="tie-campo">
            @foreach($opcoesCriancas as $quantidade)
                <option value="{{ $quantidade }}">{{ $quantidade }}</option>
            @endforeach
        </select>
        @error('criancas') <p class="tie-erro">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2 lg:col-span-4">
        <button type="submit" class="tie-botao w-full sm:w-auto" wire:loading.attr="disabled" wire:target="buscar">
            <i class="fa fa-calendar-check-o" aria-hidden="true"></i>
            <span wire:loading.remove wire:target="buscar">Reservar</span>
            <span wire:loading wire:target="buscar">Verificando...</span>
        </button>
    </div>
</form>
