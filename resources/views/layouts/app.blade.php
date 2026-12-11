<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('seo_title', 'MIXPRO — Soluciones químicas y aditivos')</title>
    <meta name="description" content="@yield('meta_description', 'Aditivos y soluciones químicas para fabricantes de pegantes, morteros, estucos y pinturas.')">
    <meta name="theme-color" content="#0b3446">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@400;500;600;700&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<a class="skip-link" href="#contenido">Saltar al contenido</a>
<div class="site-shell">
    <x-menu />
    <main class="site-main" id="contenido">
        @yield('content')
    </main>
    <x-footer />
</div>
</body>
</html>
