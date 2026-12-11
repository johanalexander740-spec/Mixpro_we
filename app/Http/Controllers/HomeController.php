<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'products' => Product::active()->orderBy('code')->get(),
            'settings' => SiteSetting::values(),
        ]);
    }
}
