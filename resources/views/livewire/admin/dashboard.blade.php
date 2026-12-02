@section('title', 'Painel de Controle')
@section('breadcrumb', 'Painel de Controle / Início')

<div class="space-y-6">
    {{-- Indicadores --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card">
            <div class="card-body flex items-start gap-4">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-blue-600">
                    <i class="fas fa-store"></i>
                </span>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-gray-900">Reservas</p>
                    <p class="text-xs text-gray-500">Pendentes: <span class="font-medium text-gray-800">{{ $reservasPendentes }}</span></p>
                    <p class="text-xs text-gray-500">Finalizadas: <span class="font-medium text-gray-800">{{ $reservasFinalizadas }}</span></p>
                    <p class="text-xs text-gray-500">Total: <span class="font-medium text-gray-800">{{ $reservasTotal }}</span></p>
                </div>
            </div>
        </div>

        <a href="{{ route('apartamentos.index') }}" class="card transition hover:border-marca-300">
            <div class="card-body flex items-start gap-4">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-marca-100 text-marca-600">
                    <i class="fas fa-building"></i>
                </span>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-gray-900">Apartamentos</p>
                    <p class="text-xs text-gray-500">Publicados: <span class="font-medium text-gray-800">{{ $apartamentosAvailable }}</span></p>
                    <p class="text-xs text-gray-500">Rascunhos: <span class="font-medium text-gray-800">{{ $apartamentosUnavailable }}</span></p>
                    <p class="text-xs text-gray-500">Total: <span class="font-medium text-gray-800">{{ $apartamentosAvailable + $apartamentosUnavailable }}</span></p>
                </div>
            </div>
        </a>

        <a href="{{ route('users.index') }}" class="card transition hover:border-marca-300">
            <div class="card-body flex items-start gap-4">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-600">
                    <i class="fas fa-users"></i>
                </span>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-gray-900">Clientes</p>
                    <p class="text-xs text-gray-500">Ativos: <span class="font-medium text-gray-800">{{ $clientesAvailable }}</span></p>
                    <p class="text-xs text-gray-500">Inativos: <span class="font-medium text-gray-800">{{ $clientesUnavailable }}</span></p>
                    <p class="text-xs text-gray-500">Total: <span class="font-medium text-gray-800">{{ $clientesAvailable + $clientesUnavailable }}</span></p>
                </div>
            </div>
        </a>

        <a href="{{ route('listas') }}" class="card transition hover:border-marca-300">
            <div class="card-body flex items-start gap-4">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-600">
                    <i class="fas fa-envelope"></i>
                </span>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-gray-900">Newsletter</p>
                    <p class="text-xs text-gray-500">Listas: <span class="font-medium text-gray-800">{{ $listas }}</span></p>
                    <p class="text-xs text-gray-500">E-mails: <span class="font-medium text-gray-800">{{ $emails }}</span></p>
                    <p class="text-xs text-gray-500">Envios: <span class="font-medium text-gray-800">{{ $envios }}</span></p>
                </div>
            </div>
        </a>
    </div>

    @if ($analyticsErro)
        <div class="rounded-md border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
            <i class="fas fa-exclamation-triangle mr-1"></i> {{ $analyticsErro }}
        </div>
    @endif

    {{-- Gráficos do Google Analytics --}}
    <div class="grid gap-6 lg:grid-cols-2">
        <div class="card">
            <div class="card-header">
                <h2 class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-chart-bar mr-1 text-marca-500"></i> Visitas nos últimos 6 meses
                </h2>
                <div class="flex items-center gap-3 text-xs text-gray-500">
                    <span class="inline-flex items-center gap-1"><span class="h-2.5 w-2.5 rounded-sm bg-marca-500"></span> Visitantes</span>
                    <span class="inline-flex items-center gap-1"><span class="h-2.5 w-2.5 rounded-sm bg-slate-300"></span> Sessões</span>
                </div>
            </div>

            <div class="card-body">
                @if ($meses->isEmpty())
                    <p class="py-10 text-center text-sm text-gray-500">Sem dados de visitas para o período.</p>
                @else
                    <div class="flex h-56 items-end gap-4 overflow-x-auto">
                        @foreach ($meses as $mes)
                            <div class="flex min-w-[56px] flex-1 flex-col items-center gap-2">
                                <div class="flex h-44 w-full items-end justify-center gap-1">
                                    <div
                                        class="w-3 rounded-t bg-marca-500"
                                        style="height: {{ $mes['alturaUsuarios'] }}%"
                                        title="Visitantes: {{ $mes['usuarios'] }}"
                                    ></div>
                                    <div
                                        class="w-3 rounded-t bg-slate-300"
                                        style="height: {{ $mes['alturaSessoes'] }}%"
                                        title="Sessões: {{ $mes['sessoes'] }}"
                                    ></div>
                                </div>
                                <span class="text-[10px] text-gray-500">{{ $mes['rotulo'] }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-globe mr-1 text-marca-500"></i> Navegadores nos últimos 6 meses
                </h2>
            </div>

            <div class="card-body">
                @if (empty($navegadores))
                    <p class="py-10 text-center text-sm text-gray-500">Sem dados de navegadores para o período.</p>
                @else
                    <div class="flex flex-col items-center gap-6 sm:flex-row">
                        <div class="relative h-40 w-40 shrink-0 rounded-full" style="{{ $gradienteNavegadores }}">
                            <div class="absolute inset-[22%] rounded-full bg-white"></div>
                        </div>

                        <ul class="w-full space-y-2">
                            @foreach ($navegadores as $navegador)
                                <li class="flex items-center justify-between gap-3 text-sm">
                                    <span class="flex min-w-0 items-center gap-2 text-gray-600">
                                        <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background-color: {{ $navegador['cor'] }}"></span>
                                        <span class="truncate">{{ $navegador['rotulo'] }}</span>
                                    </span>
                                    <span class="font-medium text-gray-800">{{ $navegador['valor'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="card">
            <div class="card-header">
                <h2 class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-users mr-1 text-marca-500"></i> Clientes e time
                </h2>
            </div>

            <div class="card-body flex flex-col items-center gap-6 sm:flex-row">
                <div class="relative h-36 w-36 shrink-0 rounded-full" style="{{ $gradienteUsuarios }}">
                    <div class="absolute inset-[22%] rounded-full bg-white"></div>
                </div>

                <ul class="w-full space-y-2">
                    @foreach ($usuarios as $item)
                        <li class="flex items-center justify-between gap-3 text-sm">
                            <span class="flex items-center gap-2 text-gray-600">
                                <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $item['cor'] }}"></span>
                                {{ $item['rotulo'] }}
                            </span>
                            <span class="font-medium text-gray-800">{{ $item['valor'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-pen mr-1 text-marca-500"></i> Publicações
                </h2>
            </div>

            <div class="card-body flex flex-col items-center gap-6 sm:flex-row">
                <div class="relative h-36 w-36 shrink-0 rounded-full" style="{{ $gradientePosts }}">
                    <div class="absolute inset-[22%] rounded-full bg-white"></div>
                </div>

                <ul class="w-full space-y-2">
                    @foreach ($posts as $item)
                        <li class="flex items-center justify-between gap-3 text-sm">
                            <span class="flex items-center gap-2 text-gray-600">
                                <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $item['cor'] }}"></span>
                                {{ $item['rotulo'] }}
                            </span>
                            <span class="font-medium text-gray-800">{{ $item['valor'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    {{-- Mais visitados --}}
    @if ($apartamentosTop->isNotEmpty())
        <div class="card">
            <div class="card-header">
                <h2 class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-building mr-1 text-marca-500"></i> Apartamentos mais visitados
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Foto</th>
                            <th class="px-4 py-3">Título</th>
                            <th class="w-1/5 px-4 py-3"></th>
                            <th class="px-4 py-3 text-center">Visitas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($apartamentosTop as $apartamento)
                            @php
                                $percentual = $apartamentosTotalViews > 0
                                    ? min(100, round(((int) $apartamento->views / $apartamentosTotalViews) * 100, 1))
                                    : 0;
                            @endphp
                            <tr>
                                <td class="px-4 py-2">
                                    <a href="{{ url($apartamento->cover()) }}" target="_blank" title="{{ $apartamento->titulo }}">
                                        <img src="{{ url($apartamento->cover()) }}" alt="{{ $apartamento->titulo }}" class="h-10 w-14 rounded object-cover">
                                    </a>
                                </td>
                                <td class="px-4 py-2 text-gray-700">{{ $apartamento->titulo }}</td>
                                <td class="px-4 py-2">
                                    <div class="h-2 w-full overflow-hidden rounded-full bg-gray-100">
                                        <div class="h-2 rounded-full bg-marca-500" style="width: {{ $percentual }}%"></div>
                                    </div>
                                </td>
                                <td class="px-4 py-2 text-center">
                                    <span class="badge bg-marca-100 text-marca-700">{{ (int) $apartamento->views }}</span>
                                    <a href="{{ route('apartamentos.edit', ['apartamento' => $apartamento->id]) }}" class="btn btn-secondary btn-sm ml-1" title="Editar apartamento">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <a href="{{ route('web.acomodacao', ['slug' => $apartamento->slug]) }}" target="_blank" class="btn btn-secondary btn-sm" title="Ver no site">
                                        <i class="fas fa-search"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if ($artigosTop->isNotEmpty())
        <div class="card">
            <div class="card-header">
                <h2 class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-newspaper mr-1 text-marca-500"></i> Artigos mais visitados
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Foto</th>
                            <th class="px-4 py-3">Título</th>
                            <th class="w-1/5 px-4 py-3"></th>
                            <th class="px-4 py-3 text-center">Visitas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($artigosTop as $artigo)
                            @php
                                $percentual = $artigosTotalViews > 0
                                    ? min(100, round(((int) $artigo->views / $artigosTotalViews) * 100, 1))
                                    : 0;
                            @endphp
                            <tr>
                                <td class="px-4 py-2">
                                    <a href="{{ url($artigo->cover()) }}" target="_blank" title="{{ $artigo->titulo }}">
                                        <img src="{{ url($artigo->cover()) }}" alt="{{ $artigo->titulo }}" class="h-10 w-14 rounded object-cover">
                                    </a>
                                </td>
                                <td class="px-4 py-2 text-gray-700">{{ $artigo->titulo }}</td>
                                <td class="px-4 py-2">
                                    <div class="h-2 w-full overflow-hidden rounded-full bg-gray-100">
                                        <div class="h-2 rounded-full bg-blue-500" style="width: {{ $percentual }}%"></div>
                                    </div>
                                </td>
                                <td class="px-4 py-2 text-center">
                                    <span class="badge bg-blue-100 text-blue-700">{{ (int) $artigo->views }}</span>
                                    <a href="{{ route('posts.edit', ['id' => $artigo->id]) }}" class="btn btn-secondary btn-sm ml-1" title="Editar artigo">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <a href="{{ route('web.blog.artigo', ['slug' => $artigo->slug]) }}" target="_blank" class="btn btn-secondary btn-sm" title="Ver no site">
                                        <i class="fas fa-search"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if ($paginasTop->isNotEmpty())
        <div class="card">
            <div class="card-header">
                <h2 class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-file-alt mr-1 text-marca-500"></i> Páginas mais visitadas
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Foto</th>
                            <th class="px-4 py-3">Título</th>
                            <th class="w-1/5 px-4 py-3"></th>
                            <th class="px-4 py-3 text-center">Visitas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($paginasTop as $pagina)
                            @php
                                $percentual = $paginasTotalViews > 0
                                    ? min(100, round(((int) $pagina->views / $paginasTotalViews) * 100, 1))
                                    : 0;
                            @endphp
                            <tr>
                                <td class="px-4 py-2">
                                    <a href="{{ url($pagina->cover()) }}" target="_blank" title="{{ $pagina->titulo }}">
                                        <img src="{{ url($pagina->cover()) }}" alt="{{ $pagina->titulo }}" class="h-10 w-14 rounded object-cover">
                                    </a>
                                </td>
                                <td class="px-4 py-2 text-gray-700">{{ $pagina->titulo }}</td>
                                <td class="px-4 py-2">
                                    <div class="h-2 w-full overflow-hidden rounded-full bg-gray-100">
                                        <div class="h-2 rounded-full bg-blue-500" style="width: {{ $percentual }}%"></div>
                                    </div>
                                </td>
                                <td class="px-4 py-2 text-center">
                                    <span class="badge bg-blue-100 text-blue-700">{{ (int) $pagina->views }}</span>
                                    <a href="{{ route('posts.edit', ['id' => $pagina->id]) }}" class="btn btn-secondary btn-sm ml-1" title="Editar página">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <a href="{{ route('web.pagina', ['slug' => $pagina->slug]) }}" target="_blank" class="btn btn-secondary btn-sm" title="Ver no site">
                                        <i class="fas fa-search"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
