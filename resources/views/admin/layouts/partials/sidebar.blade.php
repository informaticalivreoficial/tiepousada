@php
    $itensMenu = collect(config('adminlte.menu', []))
        ->filter(fn ($item) => !empty($item['text']));

    $urlAtual = url()->current();

    $itemAtivo = function (array $item) use ($urlAtual) {
        if (empty($item['url'])) {
            return false;
        }

        $alvo = url($item['url']);

        return $urlAtual === $alvo || str_starts_with($urlAtual, $alvo . '/');
    };

    $submenuAtivo = function (array $item) use ($itemAtivo) {
        return collect($item['submenu'] ?? [])->contains(fn ($sub) => $itemAtivo($sub));
    };
@endphp

<nav class="mt-6 space-y-1">
    @foreach ($itensMenu as $item)
        @if (!empty($item['submenu']))
            @php $aberto = $submenuAtivo($item); @endphp
            <div x-data="{ aberto: {{ $aberto ? 'true' : 'false' }} }">
                <button
                    type="button"
                    x-on:click="aberto = !aberto"
                    class="nav-link w-full justify-between {{ $aberto ? 'text-white' : '' }}"
                >
                    <span class="flex items-center gap-3">
                        <i class="{{ $item['icon'] ?? 'fas fa-circle' }} w-4 text-center text-xs"></i>
                        <span>{{ $item['text'] }}</span>
                    </span>
                    <i class="fas fa-chevron-down text-[10px] transition-transform" x-bind:class="aberto ? 'rotate-180' : ''"></i>
                </button>

                <div x-show="aberto" x-cloak x-transition class="mt-1 space-y-1 pl-9">
                    @foreach ($item['submenu'] as $sub)
                        <a
                            href="{{ url($sub['url']) }}"
                            class="block rounded-md px-3 py-1.5 text-sm transition {{ $itemAtivo($sub) ? 'bg-marca-500/20 font-semibold text-white' : 'text-slate-400 hover:text-white' }}"
                        >
                            {{ $sub['text'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        @else
            <a href="{{ url($item['url']) }}" class="nav-link {{ $itemAtivo($item) ? 'nav-link-active' : '' }}">
                <i class="{{ $item['icon'] ?? 'fas fa-circle' }} w-4 text-center text-xs"></i>
                <span>{{ $item['text'] }}</span>
            </a>
        @endif
    @endforeach
</nav>
