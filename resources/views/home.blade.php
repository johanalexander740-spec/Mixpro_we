@extends('layouts.app')

@section('seo_title', $settings['seo_home_title'] ?? 'MIXPRO — Soluciones químicas y aditivos')
@section('meta_description', $settings['seo_home_description'] ?? 'Aditivos para fabricantes de pegantes, morteros, estucos, impermeabilizantes, boquillas y pinturas.')

@section('content')
    @php
        $featuredProduct = $products->firstWhere('code', 'MIXCEL');
        $applications = config('mixpro.applications');
    @endphp

    <section class="hero" id="inicio">
        <div class="wrap hero-grid">
            <div class="hero-content">
                <p class="eyebrow"><span class="eyebrow-line"></span> Aditivos para construcción</p>
                <h1>{{ $settings['hero_title'] ?? 'La química detrás de cada mezcla' }}</h1>
                <p class="hero-copy">Éteres de celulosa, polvos redispersables y caolín calcinado para fabricantes.</p>
                <div class="hero-actions">
                    <a class="btn btn--accent" href="{{ route('products.index') }}">Ver productos <span aria-hidden="true">→</span></a>
                    <a class="btn btn--outline" href="{{ route('home') }}#contacto">Solicitar cotización</a>
                </div>
                <p class="hero-note"><span class="hero-note-dot" aria-hidden="true"></span> Soporte técnico de quien sí fabrica</p>
            </div>

            <div class="hero-visual">
                <div class="visual-slot hero-image-slot" role="img" aria-label="Espacio reservado para una fotografía real de materias primas o planta">
                    <span>Fotografía de materias primas o planta</span>
                    <small>ESPACIO RESERVADO PARA IMAGEN REAL</small>
                </div>
            </div>
        </div>
        <div class="hero-index" aria-hidden="true">MIXPRO <span>·</span> MEDELLÍN, COLOMBIA</div>
    </section>

    <section class="data-strip" aria-label="Capacidades MIXPRO">
        <div class="wrap data-strip-inner">
            <div class="data-point"><span class="data-point-index">01</span><div><strong>VISCOSIDAD EN cP</strong><span>Unidades que usa Colombia</span></div></div>
            <div class="data-point"><span class="data-point-index">02</span><div><strong>SACOS DE 25 kg</strong><span>Presentación industrial</span></div></div>
            <div class="data-point"><span class="data-point-index">03</span><div><strong>MEDELLÍN</strong><span>Inventario local</span></div></div>
            <div class="data-point"><span class="data-point-index">04</span><div><strong>EN TU PLANTA</strong><span>Soporte de formulación</span></div></div>
        </div>
    </section>

    <section class="portfolio-section" id="productos">
        <div class="wrap">
            <div class="section-heading section-heading--split">
                <div>
                    <p class="section-label">01 / Portafolio</p>
                    <h2 class="section-title">{{ $settings['portfolio_title'] ?? 'Cuatro líneas. Una mezcla que rinde.' }}</h2>
                </div>
                <a class="text-link" href="{{ route('products.index') }}">Explorar catálogo <span aria-hidden="true">↗</span></a>
            </div>
            <p class="section-intro">{{ $settings['portfolio_description'] ?? 'Aditivos para fabricantes de pegantes, morteros, estucos y pinturas.' }}</p>
            <div class="product-grid">
                @forelse ($products as $product)
                    <x-product-card :product="$product" />
                @empty
                    <p class="empty-catalog">El catálogo se está preparando. <a href="{{ route('contact') }}">Solicita información</a>.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="featured-section" aria-labelledby="featured-title">
        <div class="wrap featured-grid">
            <div class="featured-visual">
                <div class="featured-image-frame">
                    @if ($featuredProduct?->image_path)
                        <img
                            class="featured-image"
                            src="{{ asset('storage/'.$featuredProduct->image_path) }}"
                            alt="{{ $featuredProduct->name }}"
                            loading="lazy"
                        >
                    @else
                        <div class="visual-slot featured-image-slot" role="img" aria-label="Espacio reservado para una fotografía real de MIXCEL HPMC">
                            <span>Fotografía de MIXCEL HPMC</span>
                            <small>ESPACIO RESERVADO PARA IMAGEN REAL</small>
                        </div>
                    @endif
                    <span class="image-index">MATERIA PRIMA / 01</span>
                </div>
                <p class="image-caption">El espacio se actualizará cuando esté disponible una fotografía real del producto.</p>
            </div>

            <div class="featured-copy">
                <p class="section-label">02 / Ficha destacada</p>
                <p class="product-code featured-code">MIXCEL 100K <span>·</span> HPMC</p>
                <h2 class="section-title" id="featured-title">Éteres de celulosa para mezclas cementicias</h2>
                <p class="featured-description">Retención de agua, trabajabilidad y tiempo abierto para pegantes, morteros y estucos.</p>
                <dl class="technical-facts">
                    <div><dt>Presentación</dt><dd>Saco de 25 kg</dd></div>
                    <div><dt>Viscosidad</dt><dd>Solución al 2 % · 20 °C</dd></div>
                </dl>
                <a class="btn btn--dark" href="{{ route('home', ['producto' => 'MIXCEL']) }}#cotizacion">
                    Solicitar ficha técnica <span aria-hidden="true">→</span>
                </a>
                @if ($featuredProduct)
                    <a class="detail-link" href="{{ route('products.show', $featuredProduct->slug) }}">Ver ficha de producto</a>
                @endif
            </div>
        </div>
    </section>

    <section class="applications-section" id="aplicaciones">
        <div class="wrap">
            <div class="section-heading section-heading--split">
                <div>
                    <p class="section-label">03 / Aplicaciones</p>
                    <h2 class="section-title">¿Qué estás fabricando?</h2>
                </div>
                <a class="text-link" href="{{ route('applications.index') }}">Ver aplicaciones <span aria-hidden="true">↗</span></a>
            </div>
            <div class="application-grid">
                @foreach ($applications as $index => $application)
                    <x-application-card :application="$application" :index="$index + 1" />
                @endforeach
            </div>
        </div>
    </section>

    <section class="experience-section" id="soporte">
        <div class="wrap experience-grid">
            <div class="experience-visual">
                <div class="visual-slot experience-image-slot" role="img" aria-label="Espacio reservado para una fotografía real de pruebas de formulación o planta">
                    <span>Fotografía de pruebas o planta</span>
                    <small>ESPACIO RESERVADO PARA IMAGEN REAL</small>
                </div>
            </div>
            <div class="experience-copy">
                <p class="section-label">04 / Experiencia de planta</p>
                <h2 class="section-title">No vendemos un saco. Resolvemos tu formulación.</h2>
                <div class="experience-points">
                    <article class="experience-point" data-reveal>
                        <span class="point-number">01</span>
                        <div><h3>Experiencia en fabricación</h3><p>Nacemos de fabricar morteros y pegantes. Conocemos el proceso desde adentro.</p></div>
                    </article>
                    <article class="experience-point" data-reveal>
                        <span class="point-number">02</span>
                        <div><h3>Pruebas y dosificación</h3><p>Acompañamos pruebas y ajuste en tu fórmula hasta lograr el desempeño que buscas.</p></div>
                    </article>
                    <article class="experience-point" data-reveal>
                        <span class="point-number">03</span>
                        <div><h3>Inventario en Medellín</h3><p>Inventario local y despacho a todo el país.</p></div>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-section" id="contacto">
        <div class="wrap contact-layout">
            <div class="contact-copy">
                <p class="section-label">05 / Hablemos de tu mezcla</p>
                <h2 class="section-title">{{ $settings['contact_title'] ?? 'Cuéntanos qué necesitas formular' }}</h2>
                <p>{{ $settings['contact_description'] ?? 'Un asesor técnico te responde con cotización, ficha técnica y muestra.' }}</p>
                <div class="contact-details">
                    <span>Medellín, Antioquia · Colombia</span>
                    @php($contactEmail = $settings['email'] ?? '')
                    @if ($contactEmail && !str_contains($contactEmail, '['))
                        <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
                    @endif
                    <a class="contact-legal" href="{{ route('privacy') }}">Política de tratamiento de datos <span aria-hidden="true">↗</span></a>
                </div>
            </div>
            <x-quote-form :products="$products" />
        </div>
    </section>
@endsection
