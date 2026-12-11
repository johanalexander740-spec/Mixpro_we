<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        return response()
            ->view('sitemap', [
                'products' => Product::active()->get(),
                'applications' => config('mixpro.applications'),
            ])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
