<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ApplicationController extends Controller
{
    public function index()
    {
        return view('applications.index', [
            'applications' => config('mixpro.applications'),
        ]);
    }

    public function show(string $slug)
    {
        $application = collect(config('mixpro.applications'))
            ->firstWhere('slug', $slug);

        abort_if($application === null, 404);

        return view('applications.show', [
            'application' => $application,
            'products' => collect($application['products'])
                ->map(fn (string $code) => Product::active()->where('code', $code)->first())
                ->filter(),
        ]);
    }
}
