<header class="bg-tie-yellow">
    {{-- Barra superior com logomarca centralizada --}}
    <div class="relative border-b border-tie-dark/10">
        <div class="mx-auto flex max-w-6xl items-center justify-center px-4 py-4">
            <a href="{{ route('web.home') }}" class="block">
                <img src="{{ $configuracoes->getLogomarca() }}"
                     alt="{{ $configuracoes->nomedosite }}"
                     class="h-16 w-auto object-contain md:h-20" />
            </a>
        </div>

        @if ($configuracoes->whatsapp)
            <div class="absolute inset-y-0 right-4 hidden items-center md:flex">
                <a class="sharezap inline-flex items-center gap-2 text-sm font-bold text-tie-dark hover:text-tie-maroon"
                   href="#" target="_blank" rel="noopener">
                    <i class="fa fa-whatsapp text-2xl text-tie-greenDark" aria-hidden="true"></i>
                    {{ $configuracoes->whatsapp }}
                </a>
            </div>
        @endif
    </div>

    {{-- Navegação --}}
    <div x-data="{ aberto: false }" class="border-b border-tie-dark/10">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4">
            <nav class="hidden md:block" aria-label="Menu principal">
                <ul class="flex items-center">
                    <li>
                        <a href="{{ route('web.home') }}"
                           class="block px-4 py-4 text-sm font-semibold text-tie-dark hover:text-tie-greenDark">
                            Início
                        </a>
                    </li>

                    @if (!empty($Links) && $Links->count())
                        @foreach ($Links as $menuItem)
                            <li class="group relative">
                                @php
                                    $urlMenu = $menuItem->tipo == 'Página'
                                        ? route('web.pagina', ['slug' => ($menuItem->post != null ? $menuItem->PostObject->slug : '#')])
                                        : $menuItem->url;
                                @endphp
                                <a href="{{ $urlMenu }}"
                                   @if ($menuItem->target == 1) target="_blank" rel="noopener" @endif
                                   class="flex items-center gap-1 px-4 py-4 text-sm font-semibold text-tie-dark hover:text-tie-greenDark">
                                    {{ $menuItem->titulo }}
                                    @if ($menuItem->children && $menuItem->parent)
                                        <i class="fa fa-caret-down text-xs" aria-hidden="true"></i>
                                    @endif
                                </a>

                                @if ($menuItem->children && $menuItem->parent)
                                    <ul class="invisible absolute left-1/2 z-30 w-56 -translate-x-1/2 border-t-4 border-tie-greenDark bg-white py-2 opacity-0 shadow-lg transition-all duration-150 group-hover:visible group-hover:opacity-100">
                                        @foreach ($menuItem->children as $subMenuItem)
                                            @php
                                                $urlSub = $subMenuItem->tipo == 'Página'
                                                    ? route('web.pagina', ['slug' => ($subMenuItem->post != null ? $subMenuItem->PostObject->slug : '#')])
                                                    : $subMenuItem->url;
                                            @endphp
                                            <li>
                                                <a href="{{ $urlSub }}"
                                                   @if ($subMenuItem->target == 1) target="_blank" rel="noopener" @endif
                                                   class="block px-4 py-2 text-sm text-tie-dark hover:bg-tie-maroon hover:text-white">
                                                    {{ $subMenuItem->titulo }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                    @endif

                    <li>
                        <a href="{{ route('web.reservar') }}"
                           class="block px-4 py-4 text-sm font-semibold text-tie-dark hover:text-tie-greenDark">
                            Reservas
                        </a>
                    </li>
                </ul>
            </nav>

            {{-- Botão mobile --}}
            <button type="button" @click="aberto = !aberto"
                    class="my-2 inline-flex h-10 w-10 items-center justify-center rounded bg-tie-greenDark text-white md:hidden"
                    :aria-expanded="aberto.toString()" aria-label="Abrir menu">
                <i class="fa" :class="aberto ? 'fa-times' : 'fa-bars'" aria-hidden="true"></i>
            </button>

            <a class="sharezap inline-flex items-center gap-2 text-sm font-bold text-tie-dark md:hidden"
               href="#" target="_blank" rel="noopener">
                <i class="fa fa-whatsapp text-xl text-tie-greenDark" aria-hidden="true"></i>
            </a>
        </div>

        {{-- Menu mobile --}}
        <nav x-cloak x-show="aberto" x-transition class="border-t border-tie-dark/10 bg-tie-cream md:hidden" aria-label="Menu mobile">
            <ul class="space-y-1 px-4 py-3">
                <li>
                    <a href="{{ route('web.home') }}" class="block rounded px-3 py-2 text-sm font-semibold text-tie-dark hover:bg-white">
                        Início
                    </a>
                </li>

                @if (!empty($Links) && $Links->count())
                    @foreach ($Links as $menuItem)
                        @php
                            $urlMenu = $menuItem->tipo == 'Página'
                                ? route('web.pagina', ['slug' => ($menuItem->post != null ? $menuItem->PostObject->slug : '#')])
                                : $menuItem->url;
                        @endphp
                        <li>
                            <a href="{{ $urlMenu }}"
                               @if ($menuItem->target == 1) target="_blank" rel="noopener" @endif
                               class="block rounded px-3 py-2 text-sm font-semibold text-tie-dark hover:bg-white">
                                {{ $menuItem->titulo }}
                            </a>

                            @if ($menuItem->children && $menuItem->parent)
                                <ul class="ml-4 border-l border-tie-greenDark/30 pl-3">
                                    @foreach ($menuItem->children as $subMenuItem)
                                        @php
                                            $urlSub = $subMenuItem->tipo == 'Página'
                                                ? route('web.pagina', ['slug' => ($subMenuItem->post != null ? $subMenuItem->PostObject->slug : '#')])
                                                : $subMenuItem->url;
                                        @endphp
                                        <li>
                                            <a href="{{ $urlSub }}"
                                               @if ($subMenuItem->target == 1) target="_blank" rel="noopener" @endif
                                               class="block rounded px-3 py-2 text-sm text-tie-dark hover:bg-white">
                                                {{ $subMenuItem->titulo }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                @endif

                <li>
                    <a href="{{ route('web.reservar') }}" class="block rounded px-3 py-2 text-sm font-semibold text-tie-dark hover:bg-white">
                        Reservas
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</header>
