@extends('layouts.app')

@section('seo_title', 'Aplicaciones | MIXPRO')
@section('meta_description', 'Soluciones MIXPRO para pegantes cerámicos, morteros, estucos, impermeabilizantes, boquillas y pinturas.')

@section('content')
    <section class="wrap page-heading">
        <p class="section-label">Aplicaciones</p>
        <h1 class="section-title">¿Qué estás fabricando?</h1>
        <p class="section-intro">Explora las aplicaciones y encuentra las líneas MIXPRO que pueden ayudarte a ajustar tu formulación.</p>
    </section>
    <section class="wrap page-content">
        <div class="application-grid">
            @foreach ($applications as $application)
                <x-application-card :application="$application" />
            @endforeach
        </div>
    </section>
@endsection
