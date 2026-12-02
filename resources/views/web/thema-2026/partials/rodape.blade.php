<footer class="mt-16 bg-tie-yellow text-[13px] leading-5 text-[#6f3532]">
    <div class="mx-auto max-w-6xl px-4 py-12">
        {{-- Selos --}}
        @if (!empty($selos) && $selos->count() > 0)
            <div class="mb-10 flex flex-wrap items-center justify-center gap-x-10 gap-y-6 border-b border-tie-greenDark/20 pb-8">
                @foreach ($selos as $selo)
                    <img src="{{ $selo->getimagem() }}" alt="{{ $selo->titulo }}" title="{{ $selo->titulo }}"
                         class="max-h-20 w-auto object-contain" />
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 gap-10 md:grid-cols-12">
            {{-- Contato --}}
            <div class="md:col-span-7">
                <h4 class="mb-4 font-serif text-[1.4em] font-medium text-black">{{ $configuracoes->nomedosite }}</h4>

                <div class="space-y-2.5 leading-relaxed">
                    <p>
                        <i class="fa fa-map-marker mr-1 text-tie-greenDark" aria-hidden="true"></i>
                        @if ($configuracoes->rua)
                            {{ $configuracoes->rua }}
                        @endif
                        @if ($configuracoes->num), {{ $configuracoes->num }} @endif
                        @if ($configuracoes->bairro), {{ $configuracoes->bairro }} @endif
                        @if ($configuracoes->cidade)
                            - {{ $configuracoes->cidade }}/{{ $configuracoes->uf }}
                        @endif
                    </p>

                    <p>
                        <i class="fa fa-phone mr-1 text-tie-greenDark" aria-hidden="true"></i>
                        @if ($configuracoes->telefone1)
                            {{ $configuracoes->telefone1 }}
                        @endif
                        @if ($configuracoes->telefone2)
                            - {{ $configuracoes->telefone2 }}
                        @endif
                        @if ($configuracoes->telefone3)
                            - {{ $configuracoes->telefone3 }}
                        @endif
                    </p>

                    @if ($configuracoes->whatsapp)
                        <p>
                            <a class="sharezap inline-flex items-center gap-1 font-semibold hover:text-tie-maroon"
                               href="#" target="_blank" rel="noopener">
                                <i class="fa fa-whatsapp text-tie-greenDark" aria-hidden="true"></i>
                                {{ $configuracoes->whatsapp }}
                            </a>
                        </p>
                    @endif

                    <p>
                        @if ($configuracoes->email)
                            <i class="fa fa-envelope mr-1 text-tie-greenDark" aria-hidden="true"></i>
                            <a href="mailto:{{ $configuracoes->email }}" class="hover:text-tie-maroon">{{ $configuracoes->email }}</a>
                        @endif
                    </p>

                    @if ($configuracoes->email1)
                        <p>
                            <i class="fa fa-envelope mr-1 text-tie-greenDark" aria-hidden="true"></i>
                            <a href="mailto:{{ $configuracoes->email1 }}" class="hover:text-tie-maroon">{{ $configuracoes->email1 }}</a>
                        </p>
                    @endif
                </div>

                <div class="mt-6 flex flex-wrap items-center gap-4">
                    <img src="{{ url('frontend/'.$configuracoes->template.'/assets/images/wifizone.png') }}"
                         width="71" height="41" alt="Wifi Zone" />

                    <div class="flex flex-wrap items-center gap-3">
                        @if ($configuracoes->facebook)
                            <a href="{{ $configuracoes->facebook }}" target="_blank" rel="noopener" title="Facebook"
                               class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-tie-greenDark text-white hover:bg-tie-maroon">
                                <i class="fa fa-facebook" aria-hidden="true"></i>
                            </a>
                        @endif
                        @if ($configuracoes->instagram)
                            <a href="{{ $configuracoes->instagram }}" target="_blank" rel="noopener" title="Instagram"
                               class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-tie-greenDark text-white hover:bg-tie-maroon">
                                <i class="fa fa-instagram" aria-hidden="true"></i>
                            </a>
                        @endif
                        @if ($configuracoes->twitter)
                            <a href="{{ $configuracoes->twitter }}" target="_blank" rel="noopener" title="Twitter"
                               class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-tie-greenDark text-white hover:bg-tie-maroon">
                                <i class="fa fa-twitter" aria-hidden="true"></i>
                            </a>
                        @endif
                        @if ($configuracoes->youtube)
                            <a href="{{ $configuracoes->youtube }}" target="_blank" rel="noopener" title="Youtube"
                               class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-tie-greenDark text-white hover:bg-tie-maroon">
                                <i class="fa fa-youtube" aria-hidden="true"></i>
                            </a>
                        @endif
                        @if ($configuracoes->linkedin)
                            <a href="{{ $configuracoes->linkedin }}" target="_blank" rel="noopener" title="LinkedIn"
                               class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-tie-greenDark text-white hover:bg-tie-maroon">
                                <i class="fa fa-linkedin" aria-hidden="true"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Navegação --}}
            <div class="md:col-span-5 md:pl-8">
                <h4 class="mb-4 font-serif text-[1.4em] font-medium text-black">Navegação</h4>
                <ul class="grid grid-cols-1 gap-2 sm:grid-cols-2">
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
                                   class="hover:text-tie-maroon">{{ $menuItem->titulo }}</a>
                            </li>
                        @endforeach
                    @endif
                    <li><a href="{{ route('web.reservar') }}" class="hover:text-tie-maroon">Pré-Reserva</a></li>
                    <li><a href="{{ route('web.atendimento') }}" class="hover:text-tie-maroon">Atendimento</a></li>
                    <li><a href="{{ route('web.politica') }}" class="hover:text-tie-maroon">Política de Privacidade</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="border-t border-tie-greenDark/20">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 px-4 py-4 text-center text-xs text-[#6f3532]/90 md:flex-row md:text-left">
            <p>
                &copy; {{ $configuracoes->ano_de_inicio }} - {{ date('Y') }} {{ $configuracoes->nomedosite }} - Todos os direitos reservados.
            </p>
            <p>
                Feito com <i class="fa fa-heart text-red-600" aria-hidden="true"></i> por
                <a href="{{ env('DESENVOLVEDOR_URL') }}" target="_blank" rel="noopener" class="font-semibold hover:text-tie-maroon">
                    {{ env('DESENVOLVEDOR') }}
                </a>
            </p>
        </div>
    </div>
</footer>
