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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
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
<a
    class="whatsapp-float"
    href="{{ 'https://wa.me/'.config('mixpro.whatsapp_phone').'?text='.rawurlencode(config('mixpro.whatsapp_message')) }}"
    target="_blank"
    rel="noopener noreferrer"
    aria-label="Escríbenos por WhatsApp al +57 310 893 0867"
>
    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2Zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.2-.4.7-1.4.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2c0 1.3.9 2.5 1 2.7.1.2 1.8 2.8 4.4 3.9 1.6.7 2.3.8 3.1.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.6-.3Z"/>
    </svg>
</a>
</body>
</html>
