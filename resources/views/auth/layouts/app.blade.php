<!DOCTYPE html>
<html lang="pt-BR" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Acesso') &middot; {{ config('app.name', 'Pousada do Tié') }}</title>

    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}">
    @vite('resources/css/admin.css')

    @livewireStyles
</head>
<body class="min-h-full bg-gradient-to-br from-escura-900 via-escura-800 to-marca-900">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <a href="{{ route('web.home') }}" class="mb-7 flex items-center gap-3">
            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-marca-500 text-xl text-white shadow-lg">
                <i class="fas fa-umbrella-beach"></i>
            </span>
            <span class="leading-tight">
                <span class="block text-lg font-semibold text-white">{{ config('app.name', 'Pousada do Tié') }}</span>
                <span class="block text-xs text-white/60">Painel administrativo</span>
            </span>
        </a>

        <div class="w-full max-w-md">
            @include('admin.layouts.partials.flash')

            <div class="overflow-hidden rounded-xl border border-white/10 bg-white shadow-2xl">                

                <div class="px-6 py-6 sm:px-8">
                    {{ $slot }}
                </div>
            </div>

            <p class="mt-6 text-center text-xs text-white/50">
                &copy; {{ date('Y') }} {{ config('app.name', 'Pousada do Tié') }} &middot;
                <a href="{{ route('web.home') }}" class="hover:text-white/80 hover:underline">Voltar ao site</a>
            </p>
        </div>
    </div>

    @livewireScripts
</body>
</html>
