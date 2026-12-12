@extends('layouts.app')

@section('seo_title', $settings['seo_home_title'] ?? 'MIXPRO — Soluciones químicas y aditivos')
@section('meta_description', $settings['seo_home_description'] ?? 'Aditivos para fabricantes de pegantes, morteros, estucos, impermeabilizantes, boquillas y pinturas.')

@section('content')
    @php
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

    <section class="hpmc-grades-section" id="fichas-tecnicas" aria-labelledby="hpmc-grades-title">
        <div class="wrap">
            <div class="section-heading">
                <p class="section-label">02 / Éteres de celulosa</p>
                <h2 class="section-title" id="hpmc-grades-title">HPMC para morteros secos de base cemento</h2>
                <p class="section-intro">Dos grados de alta viscosidad para mejorar retención de agua, espesamiento, trabajabilidad y tiempo abierto. Cada despacho incluye certificado de análisis del lote.</p>
            </div>

            <div class="hpmc-grade-grid">
                <article class="hpmc-grade-card">
                    <div class="visual-slot hpmc-grade-image" role="img" aria-label="Espacio reservado para fotografía del producto MIXPRO HPMC 200A">
                        <span>Fotografía del producto MIXPRO HPMC 200A</span>
                        <small>ESPACIO RESERVADO PARA IMAGEN REAL</small>
                    </div>
                    <div class="hpmc-grade-copy">
                        <p class="product-code">FT-MX-HPMC-200A · REV. 00</p>
                        <h3>MIXPRO HPMC 200A</h3>
                        <p>Hidroxipropil metilcelulosa de muy alta viscosidad para adhesivos, estucos y pañetes.</p>
                        <dl class="grade-facts">
                            <div><dt>Viscosidad nominal</dt><dd>200.000 cP</dd></div>
                            <div><dt>Medición</dt><dd>Solución acuosa 2 % · 20 °C · NDJ-1</dd></div>
                            <div><dt>Presentación</dt><dd>Saco de 25 kg</dd></div>
                        </dl>
                        <a class="btn btn--dark" href="{{ asset('documentos/fichas-tecnicas/Ficha_Tecnica_MIXPRO_HPMC_200.docx') }}" download>
                            Descargar ficha técnica <span aria-hidden="true">↓</span>
                        </a>
                    </div>
                </article>

                <article class="hpmc-grade-card">
                    <div class="visual-slot hpmc-grade-image" role="img" aria-label="Espacio reservado para fotografía del producto MIXPRO HPMC 150B">
                        <span>Fotografía del producto MIXPRO HPMC 150B</span>
                        <small>ESPACIO RESERVADO PARA IMAGEN REAL</small>
                    </div>
                    <div class="hpmc-grade-copy">
                        <p class="product-code">FT-MX-HPMC-150B · REV. 00</p>
                        <h3>MIXPRO HPMC 150B</h3>
                        <p>Hidroxipropil metilcelulosa de alta viscosidad para formulaciones de morteros secos.</p>
                        <dl class="grade-facts">
                            <div><dt>Rango de viscosidad</dt><dd>150.000–200.000 cP</dd></div>
                            <div><dt>Medición</dt><dd>Solución acuosa 2 % · 20 °C · NDJ-1</dd></div>
                            <div><dt>Presentación</dt><dd>Saco de 25 kg</dd></div>
                        </dl>
                        <a class="btn btn--dark" href="{{ asset('documentos/fichas-tecnicas/Ficha_Tecnica_MIXPRO_HPMC_150.docx') }}" download>
                            Descargar ficha técnica <span aria-hidden="true">↓</span>
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="hpmc-technical-section" aria-labelledby="hpmc-specs-title">
        <div class="wrap">
            <div class="section-heading">
                <p class="section-label">03 / Información técnica</p>
                <h2 class="section-title" id="hpmc-specs-title">Especificaciones verificables por lote</h2>
                <p class="section-intro">Valores y métodos según las fichas técnicas MIXPRO HPMC 200A y 150B. La temperatura de gelificación del 150B se declara como valor típico, no como especificación.</p>
            </div>

            <div class="technical-table-wrap">
                <table class="technical-table">
                    <caption>HPMC grado construcción · solución acuosa al 2 %, 20 °C cuando aplica</caption>
                    <thead>
                        <tr>
                            <th scope="col">Propiedad</th>
                            <th scope="col">MIXPRO HPMC 200A</th>
                            <th scope="col">MIXPRO HPMC 150B</th>
                            <th scope="col">Condición / método</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><th scope="row">Apariencia</th><td>Polvo blanco</td><td>Polvo blanco</td><td>Visual</td></tr>
                        <tr><th scope="row">Viscosidad</th><td>200.000 cP (nominal)</td><td>150.000–200.000 cP</td><td>Solución acuosa 2 %, 20 °C, viscosímetro rotacional NDJ-1</td></tr>
                        <tr><th scope="row">pH</th><td>7,0–8,0</td><td>6,0–8,0</td><td>Solución acuosa</td></tr>
                        <tr><th scope="row">Contenido de metoxilo</th><td>19,0–24,0 %</td><td>19,0–24,0 %</td><td>—</td></tr>
                        <tr><th scope="row">Contenido de hidroxipropilo</th><td>7,0–12,0 %</td><td>7,0–12,0 %</td><td>—</td></tr>
                        <tr><th scope="row">Humedad (pérdida por secado)</th><td>≤ 5,0 %</td><td>≤ 5,0 %</td><td>Estufa a 105 °C</td></tr>
                        <tr><th scope="row">Cenizas</th><td>≤ 5,0 %</td><td>≤ 5,0 %</td><td>—</td></tr>
                        <tr><th scope="row">Transmitancia de luz</th><td>No especificada</td><td>&gt; 90 %</td><td>Solución acuosa</td></tr>
                        <tr><th scope="row">Retención de agua</th><td>&gt; 90 %</td><td>&gt; 90 %</td><td>En mortero</td></tr>
                        <tr><th scope="row">Granulometría</th><td>100 % pasa malla 80</td><td>100 % pasa malla 80</td><td>Tamiz de 180 µm</td></tr>
                        <tr><th scope="row">Temperatura de gelificación</th><td>70–90 °C (especificación)</td><td>70–90 °C (valor típico)</td><td>200A: solución acuosa 0,2 % · 150B: típico para HPMC con 19–24 % de metoxilo</td></tr>
                        <tr><th scope="row">Referencia normativa</th><td>JC/T 2190</td><td>No indicada</td><td>Éter de celulosa para morteros secos</td></tr>
                    </tbody>
                </table>
            </div>
            <p class="technical-note">Identificación común: hidroxipropil metilcelulosa · HPMC / MHPC / hipromelosa · CAS 9004-65-3 · éter de celulosa no iónico, soluble en agua fría. Los valores se verifican en cada lote y se reportan en el certificado de análisis MIXPRO.</p>

            <div class="technical-content-grid">
                <article class="technical-content-card">
                    <h3>Funciones en el mortero</h3>
                    <ul>
                        <li><strong>Retención de agua:</strong> favorece la hidratación del cemento y ayuda a reducir fisuras y pérdida de adherencia.</li>
                        <li><strong>Espesamiento y antidescuelgue:</strong> ayuda a sostener la pasta en el muro y evita que la baldosa se deslice.</li>
                        <li><strong>Tiempo abierto y de ajuste:</strong> da más tiempo para colocar y corregir las piezas.</li>
                        <li><strong>Trabajabilidad:</strong> aporta una mezcla cremosa y fácil de extender.</li>
                    </ul>
                </article>

                <article class="technical-content-card">
                    <h3>Aplicaciones y dosis orientativas</h3>
                    <div class="dose-table-wrap">
                        <table class="dose-table">
                            <tbody>
                                <tr><th scope="row">Adhesivos cerámicos y para porcelanato</th><td>0,20–0,40 %</td></tr>
                                <tr><th scope="row">Estucos, masillas y skim coat</th><td>0,30–0,60 %</td></tr>
                                <tr><th scope="row">Pañetes y revoques</th><td>0,10–0,25 %</td></tr>
                                <tr><th scope="row">Morteros de pega para mampostería</th><td>0,05–0,15 %</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <p class="technical-note">Porcentaje sobre el peso de la mezcla seca. La dosis final se define con ensayos para cada formulación y materia prima. No recomendado para morteros autonivelantes ni lechadas fluidas.</p>
                </article>

                <article class="technical-content-card">
                    <h3>Recomendaciones de formulación</h3>
                    <ul>
                        <li>Compatible con polímeros redispersables, éteres de almidón, fibras y otros aditivos usuales en morteros secos.</li>
                        <li>Una sobredosis puede retardar el fraguado, incorporar aire y reducir la resistencia mecánica; ajustar mediante ensayos.</li>
                        <li>En clima cálido o sobre sustratos muy absorbentes, considerar la parte alta del rango recomendado.</li>
                        <li>Al cambiar de lote o referencia, verificar viscosidad y desempeño en una mezcla de control.</li>
                    </ul>
                </article>

                <article class="technical-content-card">
                    <h3>Uso, presentación y almacenamiento</h3>
                    <p>Incorporar en seco con los demás componentes y mezclar hasta homogeneidad antes de agregar agua. Se dispersa en agua fría; no preparar en agua caliente.</p>
                    <ul>
                        <li>Saco de 25 kg.</li>
                        <li>Almacenar bajo techo, sobre estibas, en un lugar seco y fresco, lejos de fuentes de calor.</li>
                        <li>Producto higroscópico: cerrar el empaque después de cada uso.</li>
                        <li>Vida útil: 24 meses desde la fecha de fabricación, en empaque original cerrado.</li>
                    </ul>
                </article>

                <article class="technical-content-card">
                    <h3>Seguridad y manipulación</h3>
                    <ul>
                        <li>Evitar la formación de nubes de polvo y las fuentes de ignición.</li>
                        <li>Usar protección respiratoria para polvos, gafas de seguridad y guantes.</li>
                        <li>El producto húmedo vuelve resbaladizos los pisos; limpiar derrames en seco.</li>
                        <li>Consultar la Hoja de Datos de Seguridad (FDS) antes de manipularlo.</li>
                    </ul>
                </article>

                <article class="technical-content-card">
                    <h3>Control de calidad</h3>
                    <p>Cada despacho se entrega con certificado de análisis MIXPRO del lote, con resultados de apariencia, viscosidad, pH y humedad medidos con los métodos indicados en la ficha.</p>
                    <p class="technical-note">1 mPa·s = 1 cP. La viscosidad depende de la concentración, temperatura y equipo; compare productos solo cuando se midan con el mismo método. La información se basa en ensayos y experiencia práctica; el usuario debe verificar la idoneidad en sus propias formulaciones y condiciones de obra. Verifique que dispone de la versión vigente de la ficha.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="applications-section" id="aplicaciones">
        <div class="wrap">
            <div class="section-heading section-heading--split">
                <div>
                    <p class="section-label">04 / Aplicaciones</p>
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
                <p class="section-label">05 / Experiencia de planta</p>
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
                <p class="section-label">06 / Hablemos de tu mezcla</p>
                <h2 class="section-title">{{ $settings['contact_title'] ?? 'Cuéntanos qué necesitas formular' }}</h2>
                <p>{{ $settings['contact_description'] ?? 'Un asesor técnico te responde con cotización, ficha técnica y muestra.' }}</p>
                <div class="contact-details">
                    <span>Medellín, Antioquia · Despachos a todo Colombia en 2 días hábiles</span>
                    @php($contactEmail = $settings['email'] ?? '')
                    @if (!$contactEmail || str_contains($contactEmail, '['))
                        @php($contactEmail = 'ventas@mixproquimica.com')
                    @endif
                    @if ($contactEmail)
                        <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
                    @endif
                    <a href="{{ 'https://wa.me/'.config('mixpro.whatsapp_phone') }}" target="_blank" rel="noopener noreferrer">WhatsApp: +57 310 893 0867</a>
                    <span>Lunes a viernes 8:00 a. m. – 4:30 p. m. · Sábados 8:00 – 11:00 a. m.</span>
                    <a class="contact-legal" href="{{ route('privacy') }}">Política de tratamiento de datos <span aria-hidden="true">↗</span></a>
                </div>
            </div>
            <x-quote-form :products="$products" />
        </div>
    </section>
@endsection
