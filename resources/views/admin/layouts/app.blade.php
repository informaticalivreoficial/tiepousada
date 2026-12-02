<!DOCTYPE html>
<html lang="pt-BR" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Painel') &middot; {{ config('app.name', 'Pousada do Tié') }}</title>

    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])

    @livewireStyles
</head>
<body class="min-h-full">
    <div x-data="{ sidebarOpen: false }" class="min-h-screen">
        {{-- Overlay do menu no mobile --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            x-transition.opacity
            x-on:click="sidebarOpen = false"
            class="fixed inset-0 z-20 bg-black/40 lg:hidden"
        ></div>

        {{-- Barra lateral --}}
        <aside
            x-cloak
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-30 flex w-64 transform flex-col overflow-y-auto bg-escura-800 px-4 py-5 transition-transform duration-200 lg:translate-x-0"
        >
            <a href="{{ route('home') }}" class="flex items-center gap-3 px-2">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-marca-500 text-white">
                    <i class="fas fa-umbrella-beach"></i>
                </span>
                <span class="leading-tight">
                    <span class="block text-sm font-semibold text-white">{{ config('app.name', 'Pousada do Tié') }}</span>
                    <span class="block text-xs text-slate-400">Painel administrativo</span>
                </span>
            </a>

            @include('admin.layouts.partials.sidebar')
        </aside>

        {{-- Conteúdo --}}
        <div class="flex min-h-screen flex-col lg:pl-64">
            <header class="sticky top-0 z-10 flex h-16 items-center gap-4 border-b border-gray-200 bg-white px-4 sm:px-6 lg:px-8">
                <button
                    type="button"
                    x-on:click="sidebarOpen = true"
                    class="rounded-md p-2 text-gray-500 hover:bg-gray-100 lg:hidden"
                    aria-label="Abrir menu"
                >
                    <i class="fas fa-bars"></i>
                </button>

                <div class="min-w-0">
                    <h1 class="truncate text-lg font-semibold text-gray-900">@yield('title', 'Painel')</h1>
                    @hasSection('breadcrumb')
                        <div class="text-xs text-gray-500">@yield('breadcrumb')</div>
                    @endif
                </div>

                <div class="ml-auto flex items-center gap-3">
                    <span class="hidden text-sm text-gray-600 sm:block">
                        <i class="fas fa-user-circle mr-1"></i>{{ optional(auth()->user())->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm">
                            <i class="fas fa-sign-out-alt"></i> Sair
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @include('admin.layouts.partials.flash')

                {!! $slot !!}
            </main>

            <footer class="px-4 pb-6 text-center text-xs text-gray-400 sm:px-6 lg:px-8">
                {{ config('app.name', 'Pousada do Tié') }} &middot; {{ date('Y') }}
            </footer>
        </div>
    </div>

    <script>
        /**
         * Máscara de moeda em JavaScript puro (sem jQuery).
         * Formata os dígitos digitados como R$ 1.234,56.
         */
        function mascaraMoeda(event) {
            const input = event.target;
            let digitos = input.value.replace(/\D/g, '');

            if (digitos === '') {
                input.value = '';
                return;
            }

            digitos = digitos.padStart(3, '0');

            const centavos = digitos.slice(-2);
            const inteiro = digitos.slice(0, -2).replace(/^0+/, '') || '0';
            const inteiroFormatado = inteiro.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

            input.value = 'R$ ' + inteiroFormatado + ',' + centavos;
        }
    </script>

    @livewireScripts
</body>
</html>
