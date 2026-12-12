<header class="site-header">
    <div class="wrap nav-inner">
        <a class="brand-link" href="{{ route('home') }}" aria-label="MIXPRO inicio">
            <img class="brand-logo" src="{{ asset('images/mixpro-logo.png') }}" alt="MIXPRO — Soluciones químicas y aditivos">
        </a>
        <details class="site-navigation" data-mobile-navigation open>
            <summary>
                <span class="menu-icon" aria-hidden="true"><span></span><span></span></span>
                <span class="menu-label">Menú</span>
            </summary>
            <nav class="site-nav" aria-label="Navegación principal">
                <a href="{{ route('products.index') }}">Productos</a>
                <a href="{{ route('home') }}#fichas-tecnicas">Fichas técnicas</a>
                <a href="{{ route('applications.index') }}">Aplicaciones</a>
                <a href="{{ route('home') }}#soporte">Soporte técnico</a>
                <a class="btn btn--dark" href="{{ route('home') }}#contacto">Solicitar cotización</a>
            </nav>
        </details>
    </div>
</header>
