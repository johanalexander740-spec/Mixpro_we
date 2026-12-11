@extends('layouts.app')

@section('seo_title', 'Productos MIXPRO | Aditivos para mezclas')
@section('meta_description', 'Conoce las líneas MIXCEL, MIXPOL, MIXKAOL y MIXADD para pegantes, morteros, estucos y pinturas.')

@section('content')
    <section class="wrap page-heading">
        <p class="section-label">Portafolio MIXPRO</p>
        <h1 class="section-title">Productos para que tu mezcla rinda</h1>
        <p class="section-intro">Cuatro líneas de aditivos y materias primas con soporte técnico local.</p>
    </section>
    <section class="wrap page-content">
        <div class="product-grid">
            @forelse ($products as $product)
                <x-product-card :product="$product" />
            @empty
                <p>El catálogo está en preparación. Contáctanos para recibir información.</p>
            @endforelse
        </div>
    </section>
@endsection
