@extends('layouts.app')

@section('seo_title', $product->seo_title ?: $product->name.' | MIXPRO')
@section('meta_description', $product->meta_description ?: $product->short_description)

@section('content')
    <section class="wrap product-detail">
        <div>
            <p class="breadcrumb"><a href="{{ route('products.index') }}">Productos</a> / {{ $product->code }}</p>
            <p class="section-label">{{ $product->code }} · {{ $product->category }}</p>
            <h1 class="section-title">{{ $product->name }}</h1>
            <p class="section-intro">{{ $product->short_description }}</p>
            <div class="product-detail-copy">
                <p>{{ $product->description }}</p>
                @if ($product->uses)
                    <p><strong>Aplicaciones:</strong> {{ $product->uses }}</p>
                @endif
                @if ($product->applications)
                    <h2>Aplicaciones recomendadas</h2>
                    <p>{{ implode(' · ', $product->applications) }}</p>
                @endif
                @if ($product->code === 'MIXCEL')
                    <h2>Grados HPMC disponibles</h2>
                    <div class="product-sheet-links">
                        <a class="btn btn--dark" href="{{ asset('documentos/fichas-tecnicas/Ficha_Tecnica_MIXPRO_HPMC_200.docx') }}" download>
                            MIXPRO HPMC 200A · 200.000 cP <span aria-hidden="true">↓</span>
                        </a>
                        <a class="btn btn--dark" href="{{ asset('documentos/fichas-tecnicas/Ficha_Tecnica_MIXPRO_HPMC_150.docx') }}" download>
                            MIXPRO HPMC 150B · 150.000–200.000 cP <span aria-hidden="true">↓</span>
                        </a>
                    </div>
                    <p><a href="{{ route('home') }}#fichas-tecnicas">Ver especificaciones técnicas completas y dosis recomendadas</a></p>
                @elseif ($product->technical_sheet_path)
                    <p><a class="btn" href="{{ asset('storage/'.$product->technical_sheet_path) }}" target="_blank" rel="noopener">Descargar ficha técnica</a></p>
                @else
                    <p class="pending-note">Ficha técnica descargable: pendiente de publicación.</p>
                @endif
                <a class="btn btn--accent" href="{{ route('contact') }}">Solicitar cotización</a>
            </div>
        </div>
        @if ($product->image_path)
            <img class="product-detail-image" src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">
        @else
            <div class="spec-panel"><p class="pending-note">Imagen de producto pendiente de publicación.</p></div>
        @endif
    </section>
    <section class="wrap page-content">
        <p class="section-label">Ficha técnica</p>
        <h2 class="section-title">Especificaciones</h2>
        @if ($product->code === 'MIXCEL')
            <p class="pending-note">Las especificaciones completas de cada grado están disponibles en las fichas descargables y en la <a href="{{ route('home') }}#fichas-tecnicas">comparación técnica HPMC</a>.</p>
        @elseif ($product->specifications)
            <div class="spec-table-wrap">
                <table class="technical-table">
                    <tbody>
                    @foreach ($product->specifications as $label => $value)
                        <tr><th scope="row">{{ $label }}</th><td>{{ $value }}</td></tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="pending-note">Los datos técnicos están pendientes de confirmación.</p>
        @endif
    </section>
@endsection
