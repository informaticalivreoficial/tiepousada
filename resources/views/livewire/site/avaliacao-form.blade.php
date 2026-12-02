@php
    $notas = [
        4 => 'Excelente',
        3 => 'Bom',
        2 => 'Suficiente',
        1 => 'Ruim',
        0 => 'Péssimo',
    ];

    $avaliacoes = [
        1 => 'Limpeza',
        2 => 'Limpeza Banheiro',
        3 => 'Geral',
    ];

    $simNao = [
        7 => 'Estava tudo em bom funcionamento no seu quarto?',
        8 => 'O responsável da manutenção foi eficiente?',
        9 => 'Ficaria novamente no hotel?',
        10 => 'Recomendaria o nosso hotel?',
    ];

    $formasReserva = ['---', 'Website do Hotel', 'Agência de Viagem', 'Booking.com', 'Trivago', 'Hoteis.com', 'Expedia', 'Kayak', 'Outros'];
@endphp

<form wire:submit.prevent="enviar" class="space-y-8" autocomplete="off">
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

    <p class="text-sm text-gray-600">
        Nós valorizamos o seu feedback. Por favor avalie a sua experiência e ajude-nos a melhorar os nossos serviços.
    </p>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div>
            <label for="avaliacao-nome" class="tie-label">Nome *</label>
            <input id="avaliacao-nome" type="text" wire:model="nome" class="tie-campo" />
            @error('nome') <p class="tie-erro">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="avaliacao-email" class="tie-label">E-mail *</label>
            <input id="avaliacao-email" type="email" wire:model="email" class="tie-campo" />
            @error('email') <p class="tie-erro">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="avaliacao-checkout" class="tie-label">Check-out *</label>
            <input id="avaliacao-checkout" type="text" wire:model="checkout" placeholder="dd/mm/aaaa"
                   class="tie-campo" autocomplete="off" />
            @error('checkout') <p class="tie-erro">{{ $message }}</p> @enderror
        </div>
    </div>

    <fieldset>
        <legend class="mb-4 border-b border-gray-200 pb-2 font-serif text-xl font-bold text-tie-greenDark">Quarto</legend>
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            @foreach ($avaliacoes as $numero => $rotulo)
                <div>
                    <p class="mb-2 text-sm font-semibold text-tie-dark">{{ $rotulo }}</p>
                    <div class="flex flex-wrap gap-x-4 gap-y-2">
                        @foreach ($notas as $valor => $nota)
                            <label class="inline-flex items-center gap-1 text-sm text-gray-700">
                                <input type="radio" wire:model="questao_{{ $numero }}" value="{{ $valor }}"
                                       class="accent-tie-green" />
                                {{ $nota }}
                            </label>
                        @endforeach
                    </div>
                    @error('questao_' . $numero) <p class="tie-erro">{{ $message }}</p> @enderror
                </div>
            @endforeach
        </div>
    </fieldset>

    <fieldset>
        <legend class="mb-4 border-b border-gray-200 pb-2 font-serif text-xl font-bold text-tie-greenDark">Colaboradores</legend>
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            @foreach ([4 => 'Eficiência', 5 => 'Simpatia', 6 => 'Cortesia'] as $numero => $rotulo)
                <div>
                    <p class="mb-2 text-sm font-semibold text-tie-dark">{{ $rotulo }}</p>
                    <div class="flex flex-wrap gap-x-4 gap-y-2">
                        @foreach ($notas as $valor => $nota)
                            <label class="inline-flex items-center gap-1 text-sm text-gray-700">
                                <input type="radio" wire:model="questao_{{ $numero }}" value="{{ $valor }}"
                                       class="accent-tie-green" />
                                {{ $nota }}
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </fieldset>

    <fieldset>
        <legend class="mb-4 border-b border-gray-200 pb-2 font-serif text-xl font-bold text-tie-greenDark">Considerações</legend>
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            @foreach ($simNao as $numero => $rotulo)
                <div>
                    <p class="mb-2 text-sm font-semibold text-tie-dark">{{ $rotulo }}</p>
                    <div class="flex gap-6">
                        <label class="inline-flex items-center gap-1 text-sm text-gray-700">
                            <input type="radio" wire:model="questao_{{ $numero }}" value="1" class="accent-tie-green" />
                            Sim
                        </label>
                        <label class="inline-flex items-center gap-1 text-sm text-gray-700">
                            <input type="radio" wire:model="questao_{{ $numero }}" value="0" class="accent-tie-green" />
                            Não
                        </label>
                    </div>
                </div>
            @endforeach

            <div class="md:col-span-2">
                <label for="avaliacao-reparo" class="tie-label">
                    Se respondeu “Não” à manutenção, explique o que precisava ser reparado.
                </label>
                <textarea id="avaliacao-reparo" wire:model="questao_7_content" rows="4" class="tie-campo"></textarea>
                @error('questao_7_content') <p class="tie-erro">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="avaliacao-reserva" class="tie-label">Como efetuou a sua reserva?</label>
                <select id="avaliacao-reserva" wire:model="questao_11" class="tie-campo">
                    @foreach ($formasReserva as $forma)
                        <option value="{{ $forma }}">{{ $forma }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </fieldset>

    <div>
        <label for="avaliacao-depoimento" class="tie-label">Gostaria de deixar um depoimento?</label>
        <textarea id="avaliacao-depoimento" wire:model="content" rows="5" class="tie-campo"
                  placeholder="Digite seu depoimento"></textarea>
        @error('content') <p class="tie-erro">{{ $message }}</p> @enderror
    </div>

    <button type="submit" class="tie-botao" wire:loading.attr="disabled" wire:target="enviar">
        <i class="fa fa-check" aria-hidden="true"></i>
        <span wire:loading.remove wire:target="enviar">Enviar Agora</span>
        <span wire:loading wire:target="enviar">Enviando...</span>
    </button>
</form>
