<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\QuoteRequestController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/productos', [ProductController::class, 'index'])->name('products.index');
Route::get('/productos/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/aplicaciones', [ApplicationController::class, 'index'])->name('applications.index');
Route::get('/aplicaciones/{slug}', [ApplicationController::class, 'show'])->name('applications.show');
Route::get('/contacto', ContactController::class)->name('contact');
Route::view('/politica-de-datos', 'privacy')->name('privacy');
Route::post('/cotizaciones', [QuoteRequestController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('quotes.store');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
