<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="language" content="pt-br" />
    <meta name="author" content="{{ env('DESENVOLVEDOR') }}" />
    <meta name="designer" content="Renato Montanari" />
    <meta name="publisher" content="Renato Montanari" />
    <meta name="url" content="{{ $configuracoes->dominio }}" />
    <meta name="keywords" content="{{ $configuracoes->metatags }}" />
    <meta name="distribution" content="web" />
    <meta name="rating" content="general" />

    {!! $head ?? '' !!}

    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <!-- FAVICON -->
    <link rel="icon" type="image/png" href="{{ $configuracoes->getfaveicon() }}" />
    <link rel="shortcut icon" href="{{ $configuracoes->getfaveicon() }}" type="image/x-icon" />
    <link rel="apple-touch-icon" href="{{ $configuracoes->getfaveicon() }}" />

    <!-- Fontes -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Droid+Sans:wght@400;700&family=Droid+Serif:ital,wght@0,400;0,700;1,400;1,700&family=Yellowtail&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />

    <!-- Tailwind do site (thema-2026) -->
    @vite('resources/css/site.css')

    @livewireStyles

    @hasSection('css')
        @yield('css')
    @endif
</head>
<body class="min-h-screen bg-white">
    <div class="flex min-h-screen flex-col">
        @include('web.thema-2026.partials.cabecalho')

        <main class="flex-1">
            @yield('content')
        </main>

        @include('web.thema-2026.partials.rodape')
    </div>

    <!-- WhatsApp: escolhe web ou app conforme o dispositivo -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var telefone = "{{ \App\Helpers\Renato::limpatelefone($configuracoes->whatsapp) }}";
            var texto = encodeURIComponent("Atendimento {{ $configuracoes->nomedosite }}");
            var isMobile = /Android|BlackBerry|iPhone|iPad|iPod|Opera Mini|IEMobile/i.test(navigator.userAgent);

            document.querySelectorAll('.sharezap').forEach(function (link) {
                link.href = (isMobile ? 'https://api.whatsapp.com/send' : 'https://web.whatsapp.com/send')
                    + '?l=pt_pt&phone=' + telefone + '&text=' + texto;
            });
        });
    </script>

    @if ($configuracoes->tagmanager_id)
        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $configuracoes->tagmanager_id }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag() { dataLayer.push(arguments); }
            gtag('js', new Date());
            gtag('config', '{{ $configuracoes->tagmanager_id }}');
        </script>
    @endif

    @livewireScripts

    @hasSection('js')
        @yield('js')
    @endif
</body>
</html>
