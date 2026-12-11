@extends('layouts.app')

@section('seo_title', 'Contacto y cotizaciones | MIXPRO')
@section('meta_description', 'Solicita una cotización, una ficha técnica o asesoría de formulación para tus productos.')

@section('content')
    <section class="wrap contact-page">
        <p class="section-label">Contacto</p>
        <h1 class="section-title">Cuéntanos qué necesitas formular</h1>
        <p class="section-intro">Un asesor técnico te responde con cotización, ficha técnica y muestra.</p>
        <x-quote-form :products="$products" />
    </section>
@endsection
