@extends('layouts.app')

@section('seo_title', $application['title'].' | Aplicaciones MIXPRO')
@section('meta_description', $application['description'].' Asesoría de formulación MIXPRO.')

@section('content')
    <section class="wrap page-heading">
        <p class="breadcrumb"><a href="{{ route('applications.index') }}">Aplicaciones</a></p>
        <p class="section-label">Aplicaciones MIXPRO</p>
        <h1 class="section-title">{{ $application['title'] }}</h1>
        <p class="section-intro">{{ $application['description'] }}</p>
    </section>
    <section class="wrap page-content">
        <h2 class="section-title">Líneas relacionadas</h2>
        <div class="product-grid">
            @forelse ($products as $product)
                <x-product-card :product="$product" />
            @empty
                <p>Pronto publicaremos productos para esta aplicación. Solicita asesoría técnica.</p>
            @endforelse
        </div>
        <p style="margin-top: 32px"><a class="btn btn--accent" href="{{ route('contact') }}">Solicitar asesoría</a></p>
    </section>
@endsection
